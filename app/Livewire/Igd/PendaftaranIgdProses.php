<?php

namespace App\Livewire\Igd;

use App\Models\Kunjungan;
use App\Traits\WithActionNotification;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class PendaftaranIgdProses extends Component
{
    use WithActionNotification;

    public $kunjungan;
    protected $listeners = ['refreshPage' => '$refresh'];
    public function render()
    {
        return view('livewire.igd.pendaftaran-igd-proses')->title('Pendaftaran IGD');
    }
    public function mount($kodebooking)
    {
        if ($kodebooking && $kodebooking !== '0') {
            $this->kunjungan = Kunjungan::with([
                'pasien',
                'jaminans',
                'units',
                'dokters',
                'pic1',
                'pic2',
                'pic3',
                'layanans',
                'resepfarmasidetails',
            ])->where('kode', $kodebooking)->first();
        }
    }
    public function batal()
    {
        $kunjungan = $this->kunjungan;
        if (!$kunjungan) {
            return $this->notifyError('Kunjungan belum dipilih atau belum didaftarkan.');
        }
        try {
            $kunjungan->update([
                'status' => 99,
                'user1' => auth()->user()->id,
            ]);
            Alert::success('Success', 'Kunjungan Pasien ' . $kunjungan->nama . ' telah dibatalkan pendaftaran.');
            return redirect()->to(route('pendaftaran.igd') . "?tanggal=" . \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d'));
        } catch (\Throwable $th) {
            return $this->notifyError('Gagal membatalkan kunjungan: ' . $th->getMessage());
        }
    }
}
