<?php

namespace App\Livewire\Igd;

use App\Models\KeuanganPembayaran;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Services\KasirShiftService;
use App\Services\KeuanganService;
use App\Traits\WithActionNotification;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class KasirIgdProses extends Component
{
    use WithActionNotification;

    public $kunjungan;
    public $unitType = 'igd';
    protected $listeners = ['refreshPage' => '$refresh'];

    public function mount($kodebooking)
    {
        $this->kunjungan = Kunjungan::with([
            'pasien',
            'jaminans',
            'units',
            'dokters',
            'pic1',
            'pic4',
            'antrian',
        ])->where('kode', $kodebooking)->firstOrFail();

        if (request()->routeIs('kasir.ranap*')) {
            $this->unitType = 'ranap';
        } elseif (request()->routeIs('kasir.rajal*')) {
            $this->unitType = 'rajal';
        } elseif (request()->routeIs('kasir.proses')) {
            $this->unitType = match ((string) $this->kunjungan->jeniskunjungan) {
                '5' => 'igd',
                '6' => 'ranap',
                default => 'rajal',
            };
        }
    }

    public function getPageTitleProperty(): string
    {
        return match ($this->unitType) {
            'ranap' => 'Proses Kasir Rawat Inap',
            'rajal' => 'Proses Kasir Rawat Jalan',
            default => 'Proses Kasir IGD',
        };
    }

    public function getBackRouteProperty(): string
    {
        $tanggal = $this->kunjungan?->tgl_masuk
            ? \Carbon\Carbon::parse($this->kunjungan->tgl_masuk)->format('Y-m-d')
            : now()->format('Y-m-d');

        if (request()->routeIs('kasir.proses')) {
            return route('pelayanan-kasir.index', ['tanggal' => $tanggal]);
        }

        $routeName = match ($this->unitType) {
            'ranap' => 'kasir.ranap',
            'rajal' => 'kasir.rajal.index',
            default => 'kasir.igd',
        };

        return route($routeName) . '?tanggal=' . $tanggal;
    }

    public function verifikasiKasir(KasirShiftService $shiftService, KeuanganService $keuanganService)
    {
        if (!$this->kunjungan) {
            return;
        }

        $activeShift = $shiftService->getActiveShift();
        if (! $activeShift) {
            $this->notifyError('Kasir masih CLOSED. Silakan lakukan Open Kasir terlebih dahulu di menu Pelayanan Kasir.');
            return;
        }

        $now = now();
        $userId = auth()->id();
        $episodeIds = $this->kunjungan->resolveEpisodeKunjunganIds();

        DB::transaction(function () use ($now, $userId, $episodeIds, $activeShift, $keuanganService) {
            Kunjungan::whereIn('id', $episodeIds)->update([
                'user4' => $userId,
                'kasir_shift_id' => $activeShift->id,
            ]);

            if ($this->kunjungan->antrian) {
                $this->kunjungan->antrian->update([
                    'user4' => $userId,
                ]);
            }

            Layanan::whereIn('kunjungan_id', $episodeIds)
                ->whereNull('tgl_verifikasi')
                ->update([
                    'tgl_verifikasi' => $now,
                    'tgl_transaksi' => $now,
                ]);

            $alreadyPaid = KeuanganPembayaran::where('kunjungan_id', $this->kunjungan->id)
                ->where('status', '!=', 'BATAL')
                ->exists();

            if (! $alreadyPaid) {
                $totalLayanan = (float) $this->kunjungan->episodeLayanans()->sum('subtotal');
                $totalFarmasi = (float) $this->kunjungan->episodeResepDetails()->sum('subtotal');
                $grandTotal = $totalLayanan + $totalFarmasi;
                $sumber = match ((string) $this->kunjungan->jeniskunjungan) {
                    '5' => 'igd',
                    '6' => 'ranap',
                    default => 'rajal',
                };
                $namaJaminan = (string) ($this->kunjungan->jaminans?->nama ?? $this->kunjungan->penjamin ?? 'Umum');
                $isBpjs = stripos($namaJaminan, 'bpjs') !== false || stripos($namaJaminan, 'jkn') !== false;
                $metode = $isBpjs ? 'BPJS' : 'TUNAI';
                $jumlahBayar = $isBpjs ? 0 : $grandTotal;

                $pembayaran = KeuanganPembayaran::create([
                    'no_kwitansi' => KeuanganPembayaran::generateNoKwitansi($sumber),
                    'tanggal_bayar' => $now,
                    'sumber' => $sumber,
                    'kunjungan_id' => $this->kunjungan->id,
                    'kode_kunjungan' => $this->kunjungan->kode,
                    'norm' => $this->kunjungan->norm,
                    'nama_pasien' => $this->kunjungan->nama ?? '-',
                    'jaminan_kode' => $this->kunjungan->jaminan,
                    'nama_jaminan' => $namaJaminan,
                    'unit_nama' => $this->kunjungan->units?->nama ?? strtoupper($sumber),
                    'total_layanan' => $totalLayanan,
                    'total_farmasi' => $totalFarmasi,
                    'diskon' => 0,
                    'total_tagihan' => $grandTotal,
                    'jumlah_bayar' => $jumlahBayar,
                    'kembalian' => 0,
                    'sisa_piutang' => $isBpjs ? $grandTotal : 0,
                    'metode_bayar' => $metode,
                    'status' => $isBpjs ? 'PIUTANG' : 'LUNAS',
                    'no_referensi' => $this->kunjungan->sep,
                    'user_id' => $userId,
                    'kasir_shift_id' => $activeShift->id,
                    'pic' => auth()->user()?->name,
                ]);

                $keuanganService->postingPembayaranKeJurnal($pembayaran);
            }
        });

        $message = 'Tagihan & nota pembayaran pasien ' . $this->kunjungan->nama . ' berhasil diverifikasi oleh Kasir (' . auth()->user()->name . ').';
        Alert::success('Success', $message);
        flash($message, 'success');

        return redirect()->to($this->backRoute);
    }

    public function render()
    {
        $episodeLayanans = $this->kunjungan ? $this->kunjungan->episodeLayanans() : collect();
        $episodeResepDetails = $this->kunjungan ? $this->kunjungan->episodeResepDetails() : collect();

        $totalLayanan = floatval($episodeLayanans->sum('subtotal'));
        $totalFarmasi = floatval($episodeResepDetails->sum('subtotal'));
        $grandTotal = $totalLayanan + $totalFarmasi;

        return view('livewire.igd.kasir-igd-proses', [
            'episodeLayanans' => $episodeLayanans,
            'episodeResepDetails' => $episodeResepDetails,
            'totalLayanan' => $totalLayanan,
            'totalFarmasi' => $totalFarmasi,
            'grandTotal' => $grandTotal,
        ])->title($this->pageTitle);
    }
}
