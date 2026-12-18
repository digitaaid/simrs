<?php

namespace App\Livewire\Pendaftaran;

use App\Http\Controllers\VclaimController;
use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Attributes\Lazy;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

#[Lazy(bundle: true)]
class ModalKunjunganRajal extends Component
{
    public $searchingDiagnosa = false;
    public $antrian, $jaminans, $polikliniks, $dokters;
    public $diagnosas = [];
    public $antrianId, $kodebooking, $nomorkartu, $nik, $norm, $nama, $tgl_lahir, $nohp, $fktp, $gender, $hakkelas, $jenispeserta, $kode, $counter, $jaminan, $tgl_masuk, $unit, $dokter, $caramasuk, $diagnosa, $jeniskunjungan, $nomorreferensi, $sep;
    public bool $frista = false, $fingerprint = false, $kessan = false;
    public function updatedDiagnosa()
    {
        $this->validate([
            'diagnosa' => 'required|min:3',
        ]);
        $this->searchingDiagnosa = true; // Tandai bahwa pencarian telah dilakukan
        try {
            $api = new VclaimController();
            $request = new Request([
                'diagnosa' => $this->diagnosa,
            ]);
            $res = $api->ref_diagnosa($request);
            if ($res->metadata->code == 200 && !empty($res->response->diagnosa)) {
                $this->diagnosas = [];
                foreach ($res->response->diagnosa as $value) {
                    $this->diagnosas[] = [
                        'kode' => $value->kode,
                        'nama' => $value->nama,
                    ];
                }
                return flash($res->metadata->message, 'success');
            } else {
                $this->diagnosas = []; // Kosongkan jika tidak ada data
                $this->searchingDiagnosa = false; // Tandai bahwa pencarian telah dilakukan
            }
        } catch (\Throwable $th) {
            $this->diagnosas = []; // Kosongkan jika terjadi error
        }
    }
    public function selectDiagnosa($item)
    {
        $this->diagnosa = $item['kode'];
        $this->searchingDiagnosa = false;
    }
    public function editKunjungan()
    {
        $this->validate([
            'kodebooking' => 'required',
            'nomorkartu' => 'required',
            'nik' => 'required|digits:16',
            'norm' => 'required',
            'nama' => 'required',
            'tgl_lahir' => 'required|date',
            'gender' => 'required',
            'hakkelas' => 'required',
            'jenispeserta' => 'required',
            'tgl_masuk' => 'required',
            'jaminan' => 'required',
            'unit' => 'required',
            'dokter' => 'required',
            'caramasuk' => 'required',
            'jeniskunjungan' => 'required',
        ]);
        try {
            $antrian = Antrian::find($this->antrianId);
            $normTarget = $this->norm ?: $antrian->norm;
            $existingKunjungan = Kunjungan::where('kode', $antrian->kodebooking)->first();
            if (!$existingKunjungan || !$this->counter) {
                $this->counter = Kunjungan::nextCounter($normTarget);
            } elseif ((int) $this->counter === 1) {
                $hasOlderCounter1 = Kunjungan::where('norm', $normTarget)
                    ->where('id', '<', $existingKunjungan->id)
                    ->where('counter', 1)
                    ->exists();
                if ($hasOlderCounter1) {
                    $this->counter = Kunjungan::nextCounter($normTarget);
                }
            }
            // update pasien
            $pasien = Pasien::firstWhere('norm', $this->norm);
            $pasien->update([
                'nomorkartu' => $this->nomorkartu,
                'nik' => $this->nik,
                'nama' => $this->nama,
                'tgl_lahir' => $this->tgl_lahir,
                'gender' => $this->gender,
                'hakkelas' => $this->hakkelas,
                'jenispeserta' => $this->jenispeserta,
            ]);
            // simpan kunjungan
            $kunjungan = Kunjungan::updateOrCreate([
                'kode' => $antrian->kodebooking,
            ], [
                'counter' => $this->counter,
                'tgl_masuk' => Carbon::parse($this->tgl_masuk),
                'jaminan' => $this->jaminan,
                'nomorkartu' => $this->nomorkartu,
                'nik' => $this->nik,
                'norm' => $this->norm,
                'nama' => $this->nama,
                'tgl_lahir' => $this->tgl_lahir,
                'gender' => $this->gender,
                'kelas' => $this->hakkelas,
                'penjamin' => $this->jenispeserta,
                'unit' => $this->unit,
                'dokter' => $this->dokter,
                'jeniskunjungan' => $this->jeniskunjungan,
                'nomorreferensi' => $this->nomorreferensi,
                'sep' => $this->sep,
                'frista' => $this->frista,
                'fingerprint' => $this->fingerprint,
                'kessan' => $this->kessan,
                'status' => 1,
                'diagnosa_awal' => $this->diagnosa,
                'cara_masuk' => $this->caramasuk,
                'user1' => auth()->user()->id,
            ]);
            // update antrian
            $antrian->update([
                'kunjungan_id' => $kunjungan->id,
                'kodekunjungan' => $kunjungan->kode,
                'sep' => $this->sep,
                'user1' => auth()->user()->id,
            ]);
            // masukan tarif
            Alert::success('Success', 'Kunjungan atas nama pasien ' . $antrian->nama .  ' saved successfully.', 'success');
        } catch (\Throwable $th) {
            Alert::error('Mohon Maaf', $th->getMessage());
        }
        $url = route('pendaftaran.rajal.proses', $this->kodebooking);
        return redirect()->to($url);
    }
    public function cariNomorKartu()
    {
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'tanggal' => now()->format('Y-m-d'),
        ]);
        $pasien = Pasien::where('nomorkartu', $this->nomorkartu)->first();
        if ($pasien) {
            $this->norm = $pasien->norm;
            $this->nohp = $pasien->nohp;
        }
        $api = new VclaimController();
        $res =  $api->peserta_nomorkartu($request);
        if ($res->metadata->code == 200) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik;
            $this->tgl_lahir = $peserta->tglLahir;
            $this->fktp = $peserta->provUmum->nmProvider;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan;
            $this->hakkelas = $peserta->hakKelas->kode;
            $this->gender = $peserta->sex;
            flash($res->metadata->message, 'success');
        } else {
            flash($res->metadata->message, 'danger');
        }
    }
    public function cariNIK()
    {
        $request = new Request([
            'nik' => $this->nik,
            'tanggal' => now()->format('Y-m-d'),
        ]);
        $pasien = Pasien::where('nik', $this->nik)->first();
        if ($pasien) {
            $this->norm = $pasien->norm;
            $this->nohp = $pasien->nohp;
        }
        $api = new VclaimController();
        $res =  $api->peserta_nik($request);
        if ($res->metadata->code == 200) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik;
            $this->tgl_lahir = $peserta->tglLahir;
            $this->fktp = $peserta->provUmum->nmProvider;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan;
            $this->hakkelas = $peserta->hakKelas->kode;
            $this->gender = $peserta->sex;
            flash($res->metadata->message, 'success');
        } else {
            flash($res->metadata->message, 'danger');
        }
    }
    public function cariNoRM()
    {
        $pasien = Pasien::where('norm', $this->norm)->first();
        if ($pasien) {
            $this->nomorkartu = $pasien->nomorkartu;
            $this->nik = $pasien->nik;
            $this->norm = $pasien->norm;
            $this->nama = $pasien->nama;
            $this->nohp = $pasien->nohp;
            $this->hakkelas = $pasien->hakkelas;
            $this->tgl_lahir = $pasien->tgl_lahir;
            $this->gender = $pasien->gender;
            $this->jenispeserta = $pasien->jenispeserta;
        }
    }
    public function formKunjungan()
    {
        $this->dispatch('formKunjungan');
    }
    public function mount(Antrian $antrian)
    {
        $this->antrian = $antrian;
        $this->antrianId = $antrian->id;
        $this->kodebooking = $antrian->kodebooking;
        $this->nomorkartu = $antrian->kunjungan?->nomorkartu ?? $antrian->nomorkartu;
        $this->nik = $antrian->kunjungan?->nik ?? $antrian->nik;
        $this->norm = $antrian->kunjungan?->norm ?? $antrian->norm;
        $this->nama = $antrian->kunjungan?->nama ?? $antrian->nama;
        $this->tgl_lahir = $antrian->kunjungan?->tgl_lahir;
        $this->gender = $antrian->kunjungan?->gender;
        $this->hakkelas = $antrian->kunjungan?->kelas;
        $this->jenispeserta = $antrian->kunjungan?->penjamin;
        $this->kode = $antrian->kunjungan?->kode;
        $this->counter = $antrian->kunjungan?->counter;
        $this->tgl_masuk = $antrian->kunjungan?->tgl_masuk;
        if ($antrian->jenispasien == 'JKN') {
            $jaminan = "00003";
        } else {
            $jaminan = "00001";
        }
        $this->jaminan = $antrian->kunjungan?->jaminan ?? $jaminan;
        $this->unit = $antrian->kunjungan?->unit ?? $antrian->kodepoli;
        $this->dokter = $antrian->kunjungan?->dokter ?? $antrian->kodedokter;
        $this->caramasuk = $antrian->kunjungan?->cara_masuk;
        $this->diagnosa = $antrian->kunjungan?->diagnosa_awal;
        $this->nomorreferensi = $antrian->kunjungan?->nomorreferensi ?? $antrian->nomorreferensi;
        $this->sep = $antrian->kunjungan?->sep;
        $this->frista = (bool) ($antrian->kunjungan?->frista ?? false);
        $this->fingerprint = (bool) ($antrian->kunjungan?->fingerprint ?? false);
        $this->kessan = (bool) ($antrian->kunjungan?->kessan ?? false);
        $this->jeniskunjungan =  $antrian->kunjungan?->jeniskunjungan ?? $antrian->jeniskunjungan;
        $antrian->loadMissing('kunjungan');
        $this->polikliniks = Unit::whereIn('jenis', ['Pelayanan Rawat Jalan', 'Rawat Jalan'])->pluck('nama', 'kode');
        $this->dokters = Dokter::pluck('nama', 'kode');
        $this->jaminans = Jaminan::pluck('nama', 'kode');
    }
    public function render()
    {
        return view('livewire.pendaftaran.modal-kunjungan-rajal');
    }
}
