<?php

namespace App\Livewire\Rajal;

use App\Http\Controllers\AntrianController;
use App\Models\Antrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;

class PemeriksaanRajalProses extends Component
{
    use WithPagination;
    public $kunjungan;
    public $antrianId, $kodebooking, $nomorkartu, $nik, $norm, $nama, $nohp, $tanggalperiksa, $kodepoli, $kodedokter, $jenispasien;
    public $kunjunganId, $tgl_lahir, $gender, $hakkelas, $jenispeserta, $kodekunjungan, $counter, $jaminan, $unit, $dokter, $caramasuk, $diagAwal, $jenisKunjungan;
    public $antrian, $pasien;
    public $polikliniks, $dokters, $jaminans;
    public $openmodalCppt = false;
    public $openmodalLayanan = false;
    public $openmodalAsesmenRajal = false;
    public $openmodalPerawat = false;
    public $openmodalDokter = false;
    protected $listeners = ['modalCppt', 'modalAsesmenRajal',  'modalPemeriksaanPerawat', 'modalPemeriksaanDokter', 'refreshPage' => '$refresh'];
    public function panggilPemeriksaanMute()
    {
        $now = now();
        $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
        if ($antrian->taskid <= 4) {
            $antrian->taskid = 4;
            $antrian->taskid4 = $now;
            $antrian->panggil = 1;
            $antrian->user3 = auth()->user()->id;
            $antrian->update();
            if ($antrian->bridgingantrian) {
                $request = new Request([
                    'kodebooking' => $this->kodebooking,
                    'waktu' => $now,
                    'taskid' => 4,
                ]);
                $api = new AntrianController();
                $res = $api->update_antrean($request);
                if ($res->metadata->code != 200) {
                    return flash($res->metadata->message, 'danger');
                }
            }
            flash('Nomor antrian ' . $antrian->nomorantrean . ' dipanggil.', 'success');
        } else {
            flash('Nomor antrian ' . $antrian->nomorantrean . ' sudah mendapatkan pelayanan.', 'danger');
        }
        $this->dispatch('refreshPage');
    }
    public function panggilPemeriksaan()
    {
        $now = now();
        $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
        if ($antrian->taskid <= 4) {
            $antrian->taskid = 4;
            $antrian->taskid4 = $now;
            $antrian->panggil = 0;
            $antrian->user3 = auth()->user()->id;
            $antrian->update();
            if ($antrian->bridgingantrian) {
                $request = new Request([
                    'kodebooking' => $this->kodebooking,
                    'waktu' => $now,
                    'taskid' => 4,
                ]);
                $api = new AntrianController();
                $res = $api->update_antrean($request);
                if ($res->metadata->code != 200) {
                    return flash($res->metadata->message, 'danger');
                }
            }
            flash('Nomor antrian ' . $antrian->nomorantrean . ' dipanggil.', 'success');
        } else {
            flash('Nomor antrian ' . $antrian->nomorantrean . ' sudah mendapatkan pelayanan.', 'danger');
        }
        $this->dispatch('refreshPage');
    }
    protected function completeTask5AndCloseKunjungan(int $panggil, int $status, string $successMessage)
    {
        $now = now();
        $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
        if (!$antrian) {
            return flash('Antrian tidak ditemukan.', 'danger');
        }

        if ($antrian->taskid <= 4) {
            if ($antrian->bridgingantrian) {
                $request = new Request([
                    'kodebooking' => $this->kodebooking,
                    'waktu' => $now,
                    'taskid' => 5,
                ]);
                $api = new AntrianController();
                $res = $api->update_antrean($request);
                if ($res->metadata->code != 200 && $res->metadata->message != "TaskId=5 sudah ada") {
                    return flash($res->metadata->message, 'danger');
                }
            }

            $antrian->taskid = 5;
            $antrian->taskid5 = $now;
            $antrian->panggil = $panggil;
            $antrian->status = $status;
            $antrian->user3 = auth()->user()->id;
            $antrian->update();

            if ($antrian->kunjungan) {
                $kunjunganData = [
                    'status' => 2,
                    'tgl_pulang' => $antrian->kunjungan->tgl_pulang ?? $now,
                    'user3' => auth()->user()->id,
                ];
                if (Schema::hasColumn('kunjungans', 'status_pulang')) {
                    $kunjunganData['status_pulang'] = $antrian->kunjungan->status_pulang ?? '1';
                }
                $antrian->kunjungan->update($kunjunganData);
            }

            flash('Nomor antrian ' . $antrian->nomorantrean . ' ' . $successMessage, 'success');
            return redirect()->to(route('pemeriksaan.rajal.index') . "?tanggalperiksa=" . $antrian->tanggalperiksa . "&jadwal=" . $antrian->jadwal_id);
        }

        flash('Nomor antrian ' . $antrian->nomorantrean . ' sudah mendapatkan obat.', 'danger');
        $this->dispatch('refreshPage');
    }

    public function selesaiPelayanan()
    {
        return $this->completeTask5AndCloseKunjungan(1, 1, 'telah selesai pelayanan.');
    }

    public function lanjutFarmasi()
    {
        return $this->completeTask5AndCloseKunjungan(0, 0, 'telah dilanjutkan ke farmasi.');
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
        $antrian = Antrian::where('kodebooking', $kodebooking)
            ->first();
        if ($antrian) {
            $this->kunjungan = $antrian->kunjungan;
            $this->antrian = $antrian;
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
            $this->pasien =  $antrian->pasien;
            $this->openmodalCppt = true;
        } else {
            flash('Antrian tidak ditemukan.', 'danger');
            return redirect()->route('pendaftaran.rajal.index');
        }
    }
    public function render()
    {
        return view('livewire.rajal.pemeriksaan-rajal-proses')->title('Pemeriksaan Dokter ' . $this->antrian->nama);
    }
}
