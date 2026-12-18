<?php

namespace App\Livewire\Rajal;

use App\Models\Antrian;
use App\Models\AsesmenRajal;
use App\Models\Kunjungan;
use App\Models\Layanan;
use Livewire\Component;

class KeperawatanRajalProses extends Component
{
    public $kunjungan;
    public $antrianId, $kodebooking, $nomorkartu, $nik, $norm, $nama, $nohp, $tanggalperiksa, $kodepoli, $kodedokter, $jenispasien;
    public $kunjunganId, $tgl_lahir, $gender, $hakkelas, $jenispeserta, $kodekunjungan, $counter, $jaminan, $unit, $dokter, $caramasuk, $diagAwal, $jenisKunjungan;
    public $antrian, $pasien;
    public $polikliniks, $dokters, $jaminans;
    public int $kunjunganCount = 0;
    public int $layananCount = 0;
    public $openmodalCppt = false;
    public $openmodalLayanan = false;
    public $openmodalAsesmenRajal = false;
    public $openmodalPerawat = false;
    public $openmodalDokter = false;
    protected $listeners = ['modalAsesmenRajal', 'modalCppt', 'modalPemeriksaanPerawat', 'modalPemeriksaanDokter', 'refreshPage' => 'refreshSummary'];
    public function render()
    {
        return view('livewire.rajal.keperawatan-rajal-proses')->title('Pemeriksaan Perawat ' . $this->antrian->nama);
    }
    public function refreshSummary(): void
    {
        if (!$this->antrian) {
            return;
        }

        $this->antrian->setRelation(
            'asesmenrajal',
            AsesmenRajal::where('antrian_id', (string) $this->antrian->id)->first()
        );

        $this->layananCount = $this->kunjungan
            ? Layanan::where('kunjungan_id', (string) $this->kunjungan->id)->count()
            : 0;
    }
    public function selesaiPerawat()
    {
        $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
        if ($antrian->taskid <= 4) {
            $antrian->user2 = auth()->user()->id;
            $antrian->update();
            flash('Nomor antrian ' . $antrian->nomorantrean . ' telah selesai pemeriksaan perawat.', 'success');
            return redirect()->to(route('keperawatan.rajal.index') . "?tanggalperiksa=" . $antrian->tanggalperiksa);
        } else {
            flash('Nomor antrian ' . $antrian->nomorantrean . ' sudah mendapatkan obat.', 'danger');
        }
    }
    public function modalCppt()
    {
        $this->openmodalCppt = $this->openmodalCppt ? false : true;
    }
    public function modalLayanan()
    {
        $this->openmodalLayanan = $this->openmodalLayanan ? false : true;
    }
    public function modalAsesmenRajal()
    {
        $this->openmodalAsesmenRajal = $this->openmodalAsesmenRajal ? false : true;
    }
    public function modalPemeriksaanPerawat()
    {
        $this->openmodalPerawat = $this->openmodalPerawat ? false : true;
    }
    public function modalPemeriksaanDokter()
    {
        $this->openmodalDokter =  $this->openmodalDokter ? false : true;
    }
    public function mount($kodebooking)
    {
        $antrian = Antrian::with(['kunjungan.spriAsal', 'kunjungan.suratKontrol', 'pasien', 'spri'])
            ->firstWhere('kodebooking', $kodebooking);
        if ($antrian) {
            $antrian->setRelation(
                'asesmenrajal',
                AsesmenRajal::where('antrian_id', (string) $antrian->id)->first()
            );

            $this->kunjungan = $antrian->kunjungan;
            $this->antrian = $antrian;
            $this->pasien = $antrian->pasien;
            $this->kodebooking = $kodebooking;
            $this->antrianId = $antrian->id;
            $this->nomorkartu = $antrian->nomorkartu;
            $this->nik = $antrian->nik;
            $this->norm = $antrian->norm;
            $this->nama = $antrian->nama;
            $this->nohp = $antrian->nohp;
            $this->tanggalperiksa = $antrian->tanggalperiksa;
            $this->jenispasien = $antrian->jenispasien;
            $this->kodepoli = $antrian->kodepoli;
            $this->kodedokter = $antrian->kodedokter;
            $this->kunjunganCount = $antrian->norm
                ? Kunjungan::where('norm', $antrian->norm)->count()
                : 0;
            $this->layananCount = $this->kunjungan
                ? Layanan::where('kunjungan_id', (string) $this->kunjungan->id)->count()
                : 0;
        } else {
            flash('Antrian tidak ditemukan.', 'danger');
            return redirect()->route('pendaftaran.rajal.index');
        }
    }
}
