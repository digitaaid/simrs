<?php

namespace App\Livewire\Antrian;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\VclaimController;
use App\Models\Antrian;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Attributes\Url;
use Livewire\Component;

class AnjunganAntrianCreate extends Component
{
    #[Url]
    public $pasienbaru;
    #[Url]
    public $tanggalperiksa;
    public $hari;
    public $inputidentitas = 'nik';
    #[Url]
    public $jenispasien;
    #[Url]
    public $jeniskunjungan;
    #[Url]
    public $nomorreferensi;
    public $nik, $nomorkartu, $norm, $nohp, $nama, $poliklinik, $kodepoli, $jadwaldokter, $estimasidilayani;
    public $polikliniks = [], $jadwals = [];
    public $rujukans = [], $suratkontrols = [], $rujukanrs = [];
    public function ambilantrian($jadwal)
    {
        $jadwal = JadwalDokter::find($jadwal);
        $api = new AntrianController();
        $request = new Request([
            "kodepoli" => $jadwal->kodepoli,
            "kodedokter" => $jadwal->kodedokter,
            "tanggalperiksa" => $this->tanggalperiksa,
            "jampraktek" => $jadwal->jampraktek

        ]);
        $res = $api->status_antrian($request);
        if ($res->metadata->code == 200) {
            $timestamp = $this->tanggalperiksa . ' ' . explode('-', $jadwal->jampraktek)[0] . ':00';
            $jadwal_estimasi = Carbon::createFromFormat('Y-m-d H:i:s', $timestamp, 'Asia/Jakarta')->addMinutes(6 * ($res->response->totalantrean + 1));
            $this->estimasidilayani = $jadwal_estimasi->timestamp * 1000;
        }
        $antrian = Antrian::createWithNomorAntrean($this->tanggalperiksa, $jadwal, function () use ($jadwal) {
            return [
                'jadwal_id' => $jadwal->id,
                'jenispasien' => $this->jenispasien,
                'tanggalperiksa' => $this->tanggalperiksa,
                'nomorkartu' => '',
                'nik' => '',
                'norm' => '',
                'nohp' => '',
                'nama' => '',
                'jeniskunjungan' => '',
                'pasienbaru' => $this->pasienbaru,
                'taskid' => 1,
                'taskid1' => now(),
                'method' => 'Offline',
                'kodepoli' => $jadwal->kodepoli,
                'namapoli' => $jadwal->namapoli,
                'kodedokter' => $jadwal->kodedokter,
                'namadokter' => $jadwal->namadokter,
                'jampraktek' => $jadwal->jampraktek,
                'estimasidilayani' => $this->estimasidilayani,
                'kodebooking' => strtoupper(uniqid()),
            ];
        });
        return redirect()->route('anjunganantrian.print', $antrian->kodebooking);
    }
    public function cariPasien()
    {
        $this->nomorreferensi = null;
        $this->kodepoli = null;
        $this->jadwals = [];
        $this->rujukans = [];
        $this->suratkontrols = [];
        $this->rujukanrs = [];
        if ($this->nik) {
            $pasien = Pasien::firstWhere('nik', $this->nik);
        } else if ($this->nomorkartu) {
            $pasien = Pasien::firstWhere('nomorkartu', $this->nomorkartu);
        } else {
            return flash("Mohon maaf, Silahkan isi salah satu nik atau nomor BPJS", 'danger');
        }
        if ($pasien) {
            $this->nomorkartu = $pasien->nomorkartu;
            $this->nik = $pasien->nik;
            $this->norm = $pasien->norm;
            $this->nohp = $pasien->nohp;
            $this->nama = $pasien->nama;
            $api = new VclaimController();
            $request = new Request([
                'nik' => $pasien->nik,
                'tanggal' => now()->format('Y-m-d'),
            ]);
            $res = $api->peserta_nik($request);
            if ($res->metadata->code == 200) {
                $peserta = $res->response->peserta;
                $status = $peserta->statusPeserta->kode;
                if ($status == 0) {
                    $request = new Request([
                        'nomorkartu' =>  $peserta->noKartu,
                        'tanggal' => now()->format('Y-m-d'),
                    ]);
                    $res = $api->suratkontrol_peserta($request);
                    if ($res->metadata->code == 200) {
                        $this->suratkontrols = $res->response->list;
                    }
                    $res = $api->rujukan_peserta($request);
                    if ($res->metadata->code == 200) {
                        $threeMonthsAgo = Carbon::now()->subMonths(3);
                        $this->rujukans = collect($res->response->rujukan)->filter(function ($rujukan) use ($threeMonthsAgo) {
                            return Carbon::parse($rujukan->tglKunjungan)->greaterThanOrEqualTo($threeMonthsAgo);
                        });
                    }
                    $res = $api->rujukan_rs_peserta($request);
                    if ($res->metadata->code == 200) {
                        $threeMonthsAgo = Carbon::now()->subMonths(3);
                        $this->rujukans = collect($res->response->rujukan)->filter(function ($rujukan) use ($threeMonthsAgo) {
                            return Carbon::parse($rujukan->tglKunjungan)->greaterThanOrEqualTo($threeMonthsAgo);
                        });
                    }
                    flash("Pasien Ditemukan atas nama " . $pasien->nama, 'success');
                } else {
                    return flash("Mohon maaf, Status Peserta BPJS " . $peserta->statusPeserta->keterangan, 'danger');
                }
            } else {
                return flash($res->metadata->message, 'danger');
            }
        } else {
            return flash("Mohon maaf, NIK atau Nomor Kartu Pasien Tidak Ditemukan", 'danger');
        }
    }
    public function pilihSurat($nomorreferensi, $jeniskunjungan)
    {
        $this->jadwals = [];
        $this->nomorreferensi = $nomorreferensi;
        $this->jeniskunjungan = $jeniskunjungan;
    }
    public function updatedInputidentitas()
    {
        $this->reset(['rujukanrs', 'rujukans', 'suratkontrols', 'nik', 'nomorkartu', 'norm', 'nohp', 'nama', 'nomorreferensi']);
    }
    public function updatedKodepoli()
    {
        $this->jadwaldokter = null;
        $this->jadwals = [];
        $this->jadwals = JadwalDokter::where('hari', now()->dayOfWeek)->where('kodesubspesialis', $this->kodepoli)->get();
    }
    public function daftar()
    {
        $jadwal = JadwalDokter::find($this->jadwaldokter);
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
                'jeniskunjungan' => $this->jeniskunjungan,
                'pasienbaru' => $this->pasienbaru,
                'nomorreferensi' => $this->nomorreferensi,
                'taskid' => 1,
                'taskid1' => now(),
                'method' => 'Offline',
                'kodepoli' => $jadwal->kodepoli,
                'namapoli' => $jadwal->namapoli,
                'kodedokter' => $jadwal->kodedokter,
                'namadokter' => $jadwal->namadokter,
                'jampraktek' => $jadwal->jampraktek,
                'kodebooking' => strtoupper(uniqid()),
            ];
        });
        return redirect()->route('anjunganantrian.print', $antrian->kodebooking);
    }
    public function mount()
    {
        // $this->tanggalperiksa = $tanggalperiksa;
        // $this->jenispasien = $jenispasien;
        $this->hari = Carbon::parse($this->tanggalperiksa)->dayOfWeek;
    }
    public function render()
    {
        $this->jadwals = JadwalDokter::where('hari', $this->hari)->get();
        return view('livewire.antrian.anjungan-antrian-create')->layout('components.layouts.layout_anjungan');
    }
}
