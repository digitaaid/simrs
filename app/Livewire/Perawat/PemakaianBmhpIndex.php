<?php

declare(strict_types=1);

namespace App\Livewire\Perawat;

use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Obat;
use App\Services\KartuStokService;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class PemakaianBmhpIndex extends Component
{
    use WithActionNotification;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $unitType = 'rajal';
    public string $tanggal = '';
    public string $search = '';

    public $kunjungan_id = '';
    public $obat_id = '';
    public $depo = 'FARMASI UTAMA';
    public $jumlah = 1;
    public $keterangan = '';

    public function mount(): void
    {
        if (request()->routeIs('ranap.pemakaian-bmhp*')) {
            $this->unitType = 'ranap';
            $this->depo = 'DEPO RAWAT INAP';
        } elseif (request()->routeIs('igd.pemakaian-bmhp*')) {
            $this->unitType = 'igd';
            $this->depo = 'DEPO IGD';
        } else {
            $this->unitType = 'rajal';
            $this->depo = 'FARMASI UTAMA';
        }

        $this->tanggal = now()->format('Y-m-d');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTanggal(): void
    {
        $this->resetPage();
    }

    public function getPageTitleProperty(): string
    {
        return match ($this->unitType) {
            'ranap' => 'Pemakaian BMHP Perawat Rawat Inap',
            'igd' => 'Pemakaian BMHP Perawat IGD',
            default => 'Pemakaian BMHP Perawat Rawat Jalan',
        };
    }

    public function simpanBmhp()
    {
        $this->validateWithNotify([
            'kunjungan_id' => 'required|integer|exists:kunjungans,id',
            'obat_id' => 'required|integer|exists:obats,id',
            'depo' => 'required|string|max:50',
            'jumlah' => 'required|integer|min:1',
        ], [
            'kunjungan_id.required' => 'Pilih pasien / kunjungan terlebih dahulu.',
            'obat_id.required' => 'Pilih item BMHP / Alkes terlebih dahulu.',
            'jumlah.min' => 'Jumlah pemakaian minimal 1.',
        ]);

        try {
            $qty = (int) $this->jumlah;
            $depo = $this->depo ?: 'FARMASI UTAMA';

            DB::transaction(function () use ($qty, $depo): void {
                $kunjungan = Kunjungan::findOrFail($this->kunjungan_id);
                $obat = Obat::findOrFail($this->obat_id);
                $user = auth()->user();

                $isBpjs = in_array((string) $kunjungan->jaminan, ['00002', 'BPJS', 'JKN'], true);
                $harga = (float) ($isBpjs && $obat->harga_bpjs ? $obat->harga_bpjs : ($obat->harga_jual ?? 0));

                Layanan::create([
                    'kodekunjungan' => $kunjungan->kode,
                    'kunjungan_id' => $kunjungan->id,
                    'kodebooking' => $kunjungan->kode,
                    'antrian_id' => $kunjungan->id,
                    'obat_id' => $obat->id,
                    'depo' => $depo,
                    'nama' => $obat->nama,
                    'harga' => $harga,
                    'jumlah' => $qty,
                    'diskon' => 0,
                    'subtotal' => $harga * $qty,
                    'klasifikasi' => 'BMHP',
                    'jaminan' => $kunjungan->jaminan ?? '00001',
                    'status' => '1',
                    'pelaksana' => $user?->name,
                    'pic' => $user?->name ?? 'System',
                    'user' => (string) ($user?->id ?? '0'),
                    'keterangan' => trim((string) $this->keterangan) ?: ('Pemakaian BMHP (' . $depo . ')'),
                    'tgl_input' => now(),
                    'waktu_mulai' => now(),
                    'waktu_selesai' => now(),
                ]);
            });

            $this->reset(['obat_id', 'keterangan']);
            $this->jumlah = 1;

            return $this->notifySuccess('Pemakaian BMHP berhasil dicatat & dikirim ke Farmasi untuk ditelaah/potong stok.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal mencatat pemakaian BMHP: ' . $e->getMessage());
        }
    }

    public function hapusBmhp(int $id)
    {
        try {
            $layanan = Layanan::where('klasifikasi', 'BMHP')->findOrFail($id);

            DB::transaction(function () use ($layanan): void {
                if (! empty($layanan->bmhp_ditelaah_at) && ! empty($layanan->obat_id) && (int) $layanan->jumlah > 0) {
                    app(KartuStokService::class)->catatMutasi(
                        obatId: (int) $layanan->obat_id,
                        jenisMutasi: 'KOREKSI',
                        masuk: (int) $layanan->jumlah,
                        stokObatId: $layanan->stok_obat_id ? (int) $layanan->stok_obat_id : null,
                        referensiTipe: 'Layanan',
                        referensiId: $layanan->id,
                        referensiKode: $layanan->kodekunjungan,
                        depo: $layanan->depo ?: 'FARMASI UTAMA',
                        keterangan: 'Batal pemakaian BMHP (' . $layanan->nama . ')',
                        enforceNonNegative: false,
                        adjustBatchSisa: true
                    );
                }

                $layanan->delete();
            });

            return $this->notifySuccess('Pemakaian BMHP berhasil dibatalkan & stok dikembalikan.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menghapus pemakaian BMHP: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $start = $this->tanggal ? Carbon::parse($this->tanggal)->startOfDay() : now()->startOfDay();
        $end = $this->tanggal ? Carbon::parse($this->tanggal)->endOfDay() : now()->endOfDay();

        $kunjungansQuery = Kunjungan::with('units:kode,nama')
            ->when($this->unitType === 'ranap', fn ($q) => $q->where('jeniskunjungan', 6)->where(function ($sub) use ($start, $end) {
                $sub->where('status', 1)->orWhereBetween('tgl_masuk', [$start, $end]);
            }))
            ->when($this->unitType === 'igd', fn ($q) => $q->where('jeniskunjungan', 5)->whereBetween('tgl_masuk', [$start, $end]))
            ->when($this->unitType === 'rajal', fn ($q) => $q->whereIn('jeniskunjungan', [1, 2, 3, 4])->whereBetween('tgl_masuk', [$start, $end]))
            ->orderByDesc('tgl_masuk')
            ->limit(150);

        $kunjungans = $kunjungansQuery->get(['id', 'kode', 'norm', 'nama', 'unit', 'jeniskunjungan']);

        $bmhpItems = Obat::where('status', 1)
            ->whereIn('jenisobat', ['BMHP', 'Alkes'])
            ->orderBy('nama')
            ->get(['id', 'nama', 'satuan', 'stok_aktual', 'harga_jual']);

        $keyword = trim($this->search);
        $riwayatBmhp = Layanan::with(['kunjungan:id,kode,norm,nama,jeniskunjungan,unit', 'kunjungan.units:kode,nama'])
            ->where('klasifikasi', 'BMHP')
            ->whereBetween('tgl_input', [$start, $end])
            ->when($this->unitType === 'ranap', fn ($q) => $q->whereHas('kunjungan', fn ($sub) => $sub->where('jeniskunjungan', 6)))
            ->when($this->unitType === 'igd', fn ($q) => $q->whereHas('kunjungan', fn ($sub) => $sub->where('jeniskunjungan', 5)))
            ->when($this->unitType === 'rajal', fn ($q) => $q->whereHas('kunjungan', fn ($sub) => $sub->whereIn('jeniskunjungan', [1, 2, 3, 4])))
            ->when($keyword !== '', function ($q) use ($keyword): void {
                $like = '%' . $keyword . '%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('nama', 'like', $like)
                        ->orWhere('kodekunjungan', 'like', $like)
                        ->orWhereHas('kunjungan', fn ($k) => $k->where('nama', 'like', $like)->orWhere('norm', 'like', $like));
                });
            })
            ->orderByDesc('tgl_input')
            ->paginate(20);

        return view('livewire.perawat.pemakaian-bmhp-index', [
            'kunjungans' => $kunjungans,
            'bmhpItems' => $bmhpItems,
            'riwayatBmhp' => $riwayatBmhp,
        ])->title($this->pageTitle);
    }
}
