<?php

namespace App\Livewire\Antrian;

use App\Models\Antrian;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use Carbon\Carbon;
use Livewire\Component;

class DaftarAntrian extends Component
{
    public $pasien, $jadwals = [], $jadwal;
    public $nohp, $nik, $tanggalperiksa, $norm, $nama, $nomorkartu, $jenispasien;
    public function daftarAntrian()
    {
        $jadwal = JadwalDokter::find($this->jadwal);
        $antrian = Antrian::createWithNomorAntrean($this->tanggalperiksa, $jadwal, function () use ($jadwal) {
            return [
                'jadwal_id' => $jadwal->id,
                'jenispasien' => $this->jenispasien,
                'tanggalperiksa' => $this->tanggalperiksa,
                'nomorkartu' => $this->nomorkartu,
                'nik' => $this->nik,
                'norm' => $this->norm,
                'nohp' => $this->nohp,
                'nama' => $this->nama,
                'jeniskunjungan' => '',
                'pasienbaru' => 0,
                'taskid' => 1,
                'taskid1' => now(),
                'method' => 'Web',
                'kodepoli' => $jadwal->kodepoli,
                'namapoli' => $jadwal->namapoli,
                'kodedokter' => $jadwal->kodedokter,
                'namadokter' => $jadwal->namadokter,
                'jampraktek' => $jadwal->jampraktek,
                'kodebooking' => strtoupper(uniqid()),
            ];
        });
        return redirect()->route('antrianonline', $antrian->kodebooking);
    }
    public function cekPasien()
    {
        $this->pasien = Pasien::where('nik', $this->nik)->first();
        if ($this->pasien) {
            $this->norm = $this->pasien->norm;
            $this->nama = $this->pasien->nama;
            $this->nomorkartu = $this->pasien->nomorkartu;
            $this->nik = $this->pasien->nik;
            flash("Pasien Ditemukan", 'success');
        } else {
            flash("NIK Pasien Tidak Ditemukan", 'danger');
        }
    }
    public function cekJadwal()
    {
        $this->jadwals = JadwalDokter::where('hari', Carbon::parse($this->tanggalperiksa)->dayOfWeek)->get();
        if (count($this->jadwals)) {
            flash(count($this->jadwals) . " Jadwal Dokter Ditemukan", 'success');
        } else {
            flash("Jadwal Dihari tersebut tidak ditemukan", 'danger');
        }
    }
    public function render()
    {
        return view('livewire.antrian.daftar-antrian')->layout('components.layouts.layout_medico');
    }
}
