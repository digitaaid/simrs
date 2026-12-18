<?php

declare(strict_types=1);

namespace App\Livewire\Farmasi;

use App\Models\KartuStokObat;
use App\Models\Obat;
use App\Models\ResepFarmasiDetail;
use App\Models\StokObat;
use App\Models\StokOpnameObat;
use App\Services\KartuStokService;
use App\Traits\WithActionNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class StokObatIndex extends Component
{
    use WithActionNotification;

    public ?Obat $obat = null;
    public $id, $kode, $no_batch = '', $depo = 'FARMASI UTAMA', $obat_id = '', $nama_obat = '', $harga_beli = 0, $konversi_satuan = 1;
    public $diskon_beli = 0, $pajak_ppn = 11, $jumlah_satuan = 0, $jumlah_kemasan = 0, $tgl_input, $tgl_expire;
    public $form = 0, $formedit = 0;

    // Form Retur Obat (Retur Pasien & Retur ke Supplier)
    public $formRetur = false;
    public $retur_jenis = 'RETUR_PASIEN'; // 'RETUR_PASIEN' | 'RETUR_SUPPLIER'
    public $retur_stok_obat_id = '';
    public $retur_jumlah = 1;
    public $retur_layak_pakai = true;
    public $retur_referensi_kode = '';
    public $retur_alasan = '';

    // Filter Kartu Stok
    public $filterMutasi = '';

    public function store()
    {
        if (! $this->obat_id) {
            return $this->notifyError('Silakan pilih obat terlebih dahulu.');
        }

        $this->validateWithNotify([
            'jumlah_satuan' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'tgl_input' => 'required|date',
        ], [
            'jumlah_satuan.min' => 'Jumlah satuan obat masuk minimal 1.',
        ]);

        try {
            DB::transaction(function () {
                $kartuStok = app(KartuStokService::class);

                if ($this->id) {
                    $stok = StokObat::whereKey($this->id)->lockForUpdate()->firstOrFail();
                    $obat = Obat::findOrFail($stok->obat_id);
                    $oldJumlah = (int) $stok->jumlah_satuan;
                    $newJumlah = (int) $this->jumlah_satuan;
                    $delta = $newJumlah - $oldJumlah;
                    $konversi = max(1, (int) ($obat->konversi_satuan ?: 1));

                    $stok->no_batch = $this->no_batch ?: $stok->kode;
                    $stok->depo = $this->depo ?: 'FARMASI UTAMA';
                    $stok->jumlah_kemasan = (int) round($newJumlah / $konversi);
                    $stok->jumlah_satuan = $newJumlah;
                    $stok->sisa_stok = max(0, (int) $stok->sisa_stok + $delta);
                    $stok->harga_beli = (int) $this->harga_beli;
                    $stok->pajak_ppn = (int) $this->pajak_ppn;
                    $stok->diskon_beli = (int) $this->diskon_beli;
                    $stok->tgl_input = $this->tgl_input;
                    $stok->tgl_expire = $this->tgl_expire ?: null;
                    $stok->user = (string) Auth::id();
                    $stok->pic = Auth::user()?->name ?? 'System';
                    $ppnRate = max(0, (float) $this->pajak_ppn);
                    $diskonRate = max(0, min(100, (float) $this->diskon_beli));
                    $hargasatuan = $this->harga_beli / $konversi;
                    $hargatotal = $hargasatuan * $newJumlah;
                    $dpp = $hargatotal - ($hargatotal * $diskonRate / 100);
                    $hargaPajak = $dpp * $ppnRate / 100;
                    $stok->harga_pajak = (int) round($hargaPajak);
                    $stok->total_harga = (int) round($dpp + $hargaPajak);
                    $stok->save();

                    if ($delta !== 0) {
                        $kartuStok->catatMutasi(
                            obatId: (int) $obat->id,
                            jenisMutasi: 'KOREKSI',
                            masuk: $delta > 0 ? $delta : 0,
                            keluar: $delta < 0 ? abs($delta) : 0,
                            stokObatId: $stok->id,
                            referensiTipe: 'StokObat',
                            referensiId: $stok->id,
                            referensiKode: $stok->kode,
                            noBatch: $stok->no_batch,
                            tglExpire: $stok->tgl_expire ? (string) $stok->tgl_expire : null,
                            depo: $stok->depo,
                            keterangan: "Edit Stok Masuk {$stok->kode} ({$oldJumlah} -> {$newJumlah})",
                            enforceNonNegative: false,
                            adjustBatchSisa: false
                        );
                    }
                } else {
                    $now = now()->timestamp;
                    $obat = Obat::findOrFail($this->obat_id);
                    $konversi = max(1, (int) ($obat->konversi_satuan ?: 1));
                    $qty = (int) $this->jumlah_satuan;
                    $ppnRate = max(0, (float) $this->pajak_ppn);
                    $diskonRate = max(0, min(100, (float) $this->diskon_beli));
                    $hargasatuan = $this->harga_beli / $konversi;
                    $hargatotal = $hargasatuan * $qty;
                    $dpp = $hargatotal - ($hargatotal * $diskonRate / 100);
                    $hargaPajak = $dpp * $ppnRate / 100;
                    $totalHarga = $dpp + $hargaPajak;

                    $stok = StokObat::create([
                        'kode' => 'SO' . $now,
                        'no_batch' => $this->no_batch ?: ('BATCH-' . $now),
                        'depo' => $this->depo ?: 'FARMASI UTAMA',
                        'jenis_transaksi' => 'MASUK',
                        'obat_id' => (string) $obat->id,
                        'nama' => $obat->nama,
                        'harga_beli' => (int) $this->harga_beli,
                        'pajak_ppn' => (int) $ppnRate,
                        'diskon_beli' => (int) $diskonRate,
                        'harga_pajak' => (int) round($hargaPajak),
                        'tgl_input' => $this->tgl_input,
                        'tgl_expire' => $this->tgl_expire ?: null,
                        'user' => (string) Auth::id(),
                        'pic' => Auth::user()?->name ?? 'System',
                        'jumlah_kemasan' => (int) round($qty / $konversi),
                        'jumlah_satuan' => $qty,
                        'sisa_stok' => $qty,
                        'total_harga' => (int) round($totalHarga),
                        'status' => '1',
                    ]);

                    $kartuStok->catatMutasi(
                        obatId: (int) $obat->id,
                        jenisMutasi: 'MASUK',
                        masuk: $qty,
                        keluar: 0,
                        stokObatId: $stok->id,
                        referensiTipe: 'StokObat',
                        referensiId: $stok->id,
                        referensiKode: $stok->kode,
                        noBatch: $stok->no_batch,
                        tglExpire: $stok->tgl_expire ? (string) $stok->tgl_expire : null,
                        depo: $stok->depo,
                        keterangan: 'Input Stok Masuk Manual (' . $stok->kode . ')',
                        enforceNonNegative: false,
                        adjustBatchSisa: false
                    );
                }
            });

            $this->form = 0;
            $this->reset(['id', 'kode', 'no_batch', 'jumlah_satuan', 'tgl_expire']);
            $this->obat?->refresh();

            return $this->notifySuccess('Berhasil menyimpan stok masuk & memperbarui Kartu Stok.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan stok masuk: ' . $e->getMessage());
        }
    }

    public function openFormRetur(): void
    {
        $this->formRetur = !$this->formRetur;
        $this->reset(['retur_stok_obat_id', 'retur_referensi_kode', 'retur_alasan']);
        $this->retur_jenis = 'RETUR_PASIEN';
        $this->retur_jumlah = 1;
        $this->retur_layak_pakai = true;
        $this->resetValidation();
    }

    public function simpanRetur()
    {
        if (! $this->obat_id) {
            return $this->notifyError('Silakan pilih obat terlebih dahulu.');
        }

        $this->validateWithNotify([
            'retur_jenis' => 'required|in:RETUR_PASIEN,RETUR_SUPPLIER',
            'retur_jumlah' => 'required|integer|min:1',
            'retur_alasan' => 'required|string|max:255',
        ], [
            'retur_jumlah.min' => 'Jumlah retur minimal 1.',
            'retur_alasan.required' => 'Alasan retur wajib diisi untuk jejak audit.',
        ]);

        try {
            $kartuStok = app(KartuStokService::class);
            $batch = $this->retur_stok_obat_id ? StokObat::find($this->retur_stok_obat_id) : null;

            if ($this->retur_jenis === 'RETUR_PASIEN') {
                $kartuStok->returPasien(
                    obatId: (int) $this->obat_id,
                    qty: (int) $this->retur_jumlah,
                    layakPakai: (bool) $this->retur_layak_pakai,
                    stokObatId: $batch?->id,
                    referensiKode: $this->retur_referensi_kode ?: null,
                    noBatch: $batch?->no_batch ?: $batch?->kode,
                    tglExpire: $batch?->tgl_expire ? (string) $batch->tgl_expire : null,
                    depo: $batch?->depo ?: 'FARMASI UTAMA',
                    alasan: $this->retur_alasan
                );
                $msg = $this->retur_layak_pakai
                    ? "Retur Pasien (+{$this->retur_jumlah}) berhasil dicatat & stok telah ditambahkan kembali ke Kartu Stok."
                    : "Retur Pasien ({$this->retur_jumlah} - Tidak Layak Pakai) berhasil dicatat di Kartu Stok tanpa menambah stok jual.";
            } else {
                $kartuStok->returSupplier(
                    obatId: (int) $this->obat_id,
                    qty: (int) $this->retur_jumlah,
                    stokObatId: $batch?->id,
                    referensiKode: $this->retur_referensi_kode ?: null,
                    noBatch: $batch?->no_batch ?: $batch?->kode,
                    tglExpire: $batch?->tgl_expire ? (string) $batch->tgl_expire : null,
                    depo: $batch?->depo ?: 'FARMASI UTAMA',
                    alasan: $this->retur_alasan
                );
                $msg = "Retur ke Supplier (-{$this->retur_jumlah}) berhasil dicatat & stok telah dikurangi di Kartu Stok.";
            }

            $this->formRetur = false;
            $this->obat?->refresh();

            return $this->notifySuccess($msg);
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal memproses retur obat: ' . $e->getMessage());
        }
    }

    public function tambah(): void
    {
        $this->form = $this->form ? 0 : 1;
        $this->reset(['id', 'kode', 'no_batch', 'jumlah_satuan', 'tgl_expire']);
        $this->tgl_input = now()->format('Y-m-d');
    }

    public function edit(int $id): void
    {
        $stok = StokObat::findOrFail($id);
        if ($stok->jenis_transaksi === 'OPNAME' || StokOpnameObat::where('stok_obat_id', $stok->id)->exists()) {
            $this->notifyWarning('Catatan penyesuaian Stok Opname tidak dapat diedit dari sini. Silakan kelola melalui menu Stok Opname Obat.');
            return;
        }

        $this->form = 1;
        $this->kode = $stok->kode;
        $this->no_batch = $stok->no_batch;
        $this->depo = $stok->depo ?: 'FARMASI UTAMA';
        $this->id = $stok->id;
        $this->harga_beli = $stok->harga_beli;
        $this->diskon_beli = $stok->diskon_beli;
        $this->jumlah_kemasan = $stok->jumlah_kemasan;
        $this->jumlah_satuan = $stok->jumlah_satuan;
        $this->tgl_input = $stok->tgl_input;
        $this->tgl_expire = $stok->tgl_expire;
    }

    public function hapus(int $id)
    {
        try {
            $stokCheck = StokObat::findOrFail($id);
            if ($stokCheck->jenis_transaksi === 'OPNAME' || StokOpnameObat::where('stok_obat_id', $stokCheck->id)->exists()) {
                return $this->notifyWarning('Catatan penyesuaian Stok Opname harus dibatalkan melalui menu Stok Opname Obat agar riwayat opname dan stok tetap sinkron.');
            }

            DB::transaction(function () use ($id) {
                $stok = StokObat::whereKey($id)->lockForUpdate()->firstOrFail();
                $qty = (int) $stok->jumlah_satuan;

                if ($qty !== 0) {
                    app(KartuStokService::class)->catatMutasi(
                        obatId: (int) $stok->obat_id,
                        jenisMutasi: 'KOREKSI',
                        masuk: $qty < 0 ? abs($qty) : 0,
                        keluar: $qty > 0 ? $qty : 0,
                        stokObatId: $stok->id,
                        referensiTipe: 'StokObat',
                        referensiId: $stok->id,
                        referensiKode: $stok->kode,
                        noBatch: $stok->no_batch,
                        tglExpire: $stok->tgl_expire ? (string) $stok->tgl_expire : null,
                        depo: $stok->depo ?: 'FARMASI UTAMA',
                        keterangan: 'Hapus catatan Stok Masuk ' . $stok->kode,
                        enforceNonNegative: false,
                        adjustBatchSisa: false
                    );
                }

                $stok->delete();
            });

            $this->obat?->refresh();
            return $this->notifySuccess('Catatan stok masuk berhasil dihapus & Kartu Stok telah dikoreksi.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menghapus stok: ' . $e->getMessage());
        }
    }

    public function updatedObatId($value): void
    {
        $this->selectObat($value ?: null);
    }

    public function selectObat($obatId): void
    {
        $this->reset(['id', 'kode', 'no_batch', 'jumlah_satuan', 'tgl_expire', 'filterMutasi']);
        $this->formRetur = false;
        $this->resetValidation();

        if (! $obatId) {
            $this->obat = null;
            $this->obat_id = '';
            $this->nama_obat = '';
            $this->harga_beli = 0;
            $this->konversi_satuan = 1;
            $this->form = 0;
            return;
        }

        $obat = Obat::find($obatId);
        if (! $obat) {
            $this->obat = null;
            $this->obat_id = '';
            $this->notifyError('Data obat tidak ditemukan.');
            return;
        }

        $this->obat = $obat;
        $this->obat_id = (string) $obat->id;
        $this->nama_obat = $obat->nama;
        $this->harga_beli = $obat->harga_beli ?? 0;
        $this->pajak_ppn = $obat->ppn ?? 11;
        $this->diskon_beli = $obat->diskon_beli ?? 0;
        $this->konversi_satuan = max(1, (int) ($obat->konversi_satuan ?: 1));
        $this->tgl_input = $this->tgl_input ?: now()->format('Y-m-d');
    }

    public function mount(Request $request): void
    {
        $this->tgl_input = now()->format('Y-m-d');

        if ($request->filled('kode')) {
            $this->obat = Obat::findOrFail($request->kode);
            $this->obat_id = (string) $this->obat->id;
            $this->nama_obat = $this->obat->nama;
            $this->harga_beli = $this->obat->harga_beli ?? 0;
            $this->pajak_ppn = $this->obat->ppn ?? 11;
            $this->diskon_beli = $this->obat->diskon_beli ?? 0;
            $this->konversi_satuan = max(1, (int) ($this->obat->konversi_satuan ?: 1));
        }
    }

    public function render()
    {
        $obats = Obat::query()
            ->orderBy('nama')
            ->get(['id', 'nama', 'satuan', 'stok_aktual', 'harga_beli', 'konversi_satuan']);

        if ($this->obat) {
            $this->obat->refresh();

            $stoks = StokObat::where('obat_id', $this->obat_id)
                ->orderByDesc('tgl_input')
                ->orderByDesc('id')
                ->get();

            $kartuStoks = KartuStokObat::where('obat_id', $this->obat_id)
                ->when($this->filterMutasi !== '', fn ($q) => $q->where('jenis_mutasi', $this->filterMutasi))
                ->orderByDesc('id')
                ->limit(200)
                ->get();

            $resepfarmasidetails = ResepFarmasiDetail::with(['resep'])
                ->where('obat_id', $this->obat_id)
                ->latest()
                ->limit(200)
                ->get();

            $totalPemakaianJumlah = (int) ResepFarmasiDetail::where('obat_id', $this->obat_id)->sum('jumlah');
            $totalPemakaianSubtotal = (float) ResepFarmasiDetail::where('obat_id', $this->obat_id)->sum('subtotal');
            $stokOpnames = StokOpnameObat::where('obat_id', $this->obat_id)
                ->orderByDesc('tgl_opname')
                ->orderByDesc('id')
                ->limit(50)
                ->get();
            $recentStoks = collect();
        } else {
            $stoks = collect();
            $kartuStoks = collect();
            $resepfarmasidetails = collect();
            $stokOpnames = collect();
            $totalPemakaianJumlah = 0;
            $totalPemakaianSubtotal = 0;
            $recentStoks = StokObat::with('obat:id,nama,satuan')
                ->orderByDesc('tgl_input')
                ->orderByDesc('id')
                ->limit(50)
                ->get();
        }

        $title = $this->obat
            ? 'Kartu Stok & Batch - ' . $this->obat->nama
            : 'Stok Masuk Obat & Kartu Stok';

        return view('livewire.farmasi.stok-obat-index', compact(
            'obats',
            'stoks',
            'kartuStoks',
            'resepfarmasidetails',
            'stokOpnames',
            'totalPemakaianJumlah',
            'totalPemakaianSubtotal',
            'recentStoks'
        ))->title($title);
    }
}
