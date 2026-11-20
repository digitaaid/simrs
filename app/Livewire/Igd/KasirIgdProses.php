<?php

namespace App\Livewire\Igd;

use App\Models\Kunjungan;
use App\Models\Layanan;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class KasirIgdProses extends Component
{
    public $kunjungan;
    public $unitType = 'igd';
    protected $listeners = ['refreshPage' => '$refresh'];

    public function mount($kodebooking)
    {
        if (request()->routeIs('kasir.ranap*')) {
            $this->unitType = 'ranap';
        } elseif (request()->routeIs('kasir.rajal*')) {
            $this->unitType = 'rajal';
        }

        $this->kunjungan = Kunjungan::with([
            'pasien',
            'jaminans',
            'units',
            'dokters',
            'pic1',
            'pic4',
            'antrian',
        ])->where('kode', $kodebooking)->firstOrFail();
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

        $routeName = match ($this->unitType) {
            'ranap' => 'kasir.ranap',
            'rajal' => 'kasir.rajal.index',
            default => 'kasir.igd',
        };

        return route($routeName) . '?tanggal=' . $tanggal;
    }

    public function verifikasiKasir()
    {
        if (!$this->kunjungan) {
            return;
        }

        $now = now();
        $userId = auth()->id();
        $episodeIds = $this->kunjungan->resolveEpisodeKunjunganIds();

        Kunjungan::whereIn('id', $episodeIds)->update([
            'user4' => $userId,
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
