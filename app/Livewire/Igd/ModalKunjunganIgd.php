<?php

namespace App\Livewire\Igd;

use App\Http\Controllers\VclaimController;
use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Kunjungan;
use App\Models\KunjunganLokasiHistory;
use App\Models\Pasien;
use App\Models\Unit;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

#[Lazy(bundle: true)]
class ModalKunjunganIgd extends Component
{
    use WithActionNotification;

    public $kunjungan;
    public $jaminans, $units, $dokters;
    public $norm, $nohp, $nomorkartu, $nama, $nik, $tgl_lahir, $jenispeserta, $fktp, $hakkelas, $gender;
    public $id, $kode, $counter, $tgl_masuk, $unit, $dokter, $cara_masuk, $pengirim, $jeniskunjungan, $penjamin, $nomorreferensi, $sep;
    public mixed $pesertaBpjs = null;
    public bool $modalPesertaBpjs = false;

    #[On('pilihPasien')]
    public function onPilihPasien($norm)
    {
        $this->norm = $norm;
        $this->cariNoRM();
    }

    public function editKunjungan()
    {
        $this->validateWithNotify([
            'norm' => 'required',
            'nomorkartu' => 'nullable',
            'nik' => 'nullable|digits:16',
            'nama' => 'required',
            'tgl_lahir' => 'required|date',
            'gender' => 'required',
            'hakkelas' => 'nullable',
            'jenispeserta' => 'nullable',
            'tgl_masuk' => 'required',
            'penjamin' => 'required',
            'unit' => 'required',
            'dokter' => 'required',
            'cara_masuk' => 'required',
            'pengirim' => 'nullable|string|max:255',
            'jeniskunjungan' => 'required',
        ]);
        $kunjunganaktif = Kunjungan::with('units')
            ->where('norm', $this->norm)
            ->where('status', 1)
            ->first();
        if ($kunjunganaktif && $this->id == null) {
            return $this->notifyError('Pasien atas nama ' . $kunjunganaktif->nama . ' masih memiliki kunjungan aktif ke ' . ($kunjunganaktif->units?->nama ?? '-') . ' (' . $kunjunganaktif->tgl_masuk . ')');
        }
        $pasien = Pasien::firstWhere('norm', $this->norm);
        if (!$pasien) {
            return $this->notifyError('Pasien dengan No RM ' . $this->norm . ' belum terdaftar. Silakan daftarkan pada menu Data Pasien terlebih dahulu.');
        }
        if (!$this->kode && !$this->counter) {
            $this->counter = Kunjungan::nextCounter($this->norm);
            $this->kode = strtoupper(uniqid());
        }
        try {
            // update pasien
            $pasien->update([
                'nomorkartu' => $this->nomorkartu,
                'nik' => $this->nik,
                'nama' => $this->nama,
                'nohp' => $this->nohp,
                'tgl_lahir' => $this->tgl_lahir,
                'gender' => $this->gender,
                'hakkelas' => $this->hakkelas,
                'jenispeserta' => $this->jenispeserta,
            ]);
            $kunjungan = Kunjungan::updateOrCreate([
                'kode' => $this->kode,
            ], [
                'counter' => $this->counter,
                'tgl_masuk' => Carbon::parse($this->tgl_masuk),
                'jaminan' => $this->penjamin,
                'nomorkartu' => $this->nomorkartu ?: '-',
                'nik' => $this->nik,
                'norm' => $this->norm,
                'nama' => $this->nama,
                'tgl_lahir' => $this->tgl_lahir,
                'gender' => $this->gender,
                'kelas' => $this->hakkelas ?: '-',
                'penjamin' => $this->jenispeserta ?: '-',
                'unit' => $this->unit,
                'dokter' => $this->dokter,
                'jeniskunjungan' => $this->jeniskunjungan,
                'nomorreferensi' => $this->nomorreferensi,
                'sep' => $this->sep,
                'cara_masuk' => $this->cara_masuk,
                'pengirim' => filled($this->pengirim) ? trim((string) $this->pengirim) : null,
                'status' => 1,
                'user1' => auth()->user()->id,
            ]);

            if (!KunjunganLokasiHistory::where('kunjungan_id', $kunjungan->id)->exists()) {
                $unitModel = Unit::where('kode', $this->unit)->first();
                KunjunganLokasiHistory::create([
                    'kunjungan_id' => $kunjungan->id,
                    'kodekunjungan' => $kunjungan->kode,
                    'unit_id' => $unitModel?->id,
                    'id_location' => $unitModel?->idlocation,
                    'nama_lokasi' => $unitModel?->nama ?? 'Instalasi Gawat Darurat',
                    'status_encounter' => 'arrived',
                    'waktu_mulai' => Carbon::parse($this->tgl_masuk),
                    'user_id' => auth()->id(),
                ]);
            }

            Alert::success('Success', 'Kunjungan berhasil disimpan');
            $url = route('pendaftaran.igd.proses', $kunjungan->kode);
            return redirect()->to($url);
        } catch (\Throwable $th) {
            return $this->notifyError('Gagal menyimpan kunjungan: ' . $th->getMessage());
        }
    }
    protected function formatTanggalLahir($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $th) {
            return null;
        }
    }

    protected function fillFromPasien(Pasien $pasien): void
    {
        $this->nomorkartu = $pasien->nomorkartu;
        $this->nik = $pasien->nik;
        $this->norm = $pasien->norm;
        $this->nama = $pasien->nama;
        $this->nohp = $pasien->nohp;
        $this->hakkelas = $pasien->hakkelas;
        $this->tgl_lahir = $this->formatTanggalLahir($pasien->tgl_lahir);
        $this->gender = $pasien->gender;
        $this->jenispeserta = $pasien->jenispeserta;
        $this->fktp = $pasien->fktp ?? $this->fktp;
    }

    protected function applyBpjsPesertaResult(mixed $res, ?Pasien $pasien): void
    {
        if (($res->metadata->code ?? null) == 200 && isset($res->response->peserta)) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik ?? $pasien?->nik;
            $this->tgl_lahir = $this->formatTanggalLahir($peserta->tglLahir ?? null) ?? $this->tgl_lahir;
            $this->fktp = $peserta->provUmum->nmProvider ?? $this->fktp;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan ?? $this->jenispeserta;
            $this->hakkelas = $peserta->hakKelas->kode ?? $this->hakkelas;
            $this->gender = $peserta->sex ?? $this->gender;
            $this->pesertaBpjs = $peserta;
            $this->modalPesertaBpjs = true;
            $this->notifySuccess($res->metadata->message ?? 'Data peserta BPJS ditemukan.');
            return;
        }

        $this->pesertaBpjs = null;
        $this->modalPesertaBpjs = false;

        if ($pasien) {
            $this->notifyWarning('Data pasien ' . $pasien->nama . ' ditemukan dari database. (' . ($res->metadata->message ?? 'VClaim BPJS tidak terhubung') . ')');
        } else {
            $this->notifyError($res->metadata->message ?? 'Gagal terhubung ke VClaim BPJS.');
        }
    }

    public function cariNomorKartu()
    {
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'tanggal' => now()->format('Y-m-d'),
        ]);
        $pasien = Pasien::where('nomorkartu', $this->nomorkartu)->first();
        if ($pasien) {
            $this->fillFromPasien($pasien);
        }
        $api = new VclaimController();
        $res = $api->peserta_nomorkartu($request);
        $this->applyBpjsPesertaResult($res, $pasien);
    }

    public function cariNIK()
    {
        $request = new Request([
            'nik' => $this->nik,
            'tanggal' => now()->format('Y-m-d'),
        ]);
        $pasien = Pasien::where('nik', $this->nik)->first();
        if ($pasien) {
            $this->fillFromPasien($pasien);
        }
        $api = new VclaimController();
        $res = $api->peserta_nik($request);
        $this->applyBpjsPesertaResult($res, $pasien);
    }

    public function tutupModalPesertaBpjs(): void
    {
        $this->modalPesertaBpjs = false;
    }

    public function cariNoRM()
    {
        $pasien = Pasien::where('norm', $this->norm)->first();
        if ($pasien) {
            $this->fillFromPasien($pasien);
            $this->pesertaBpjs = null;
            $this->modalPesertaBpjs = false;
            $this->notifySuccess('Data pasien ' . $pasien->nama . ' ditemukan.');
        } else {
            $this->pesertaBpjs = null;
            $this->modalPesertaBpjs = false;
            $this->notifyError('Pasien dengan No RM ' . $this->norm . ' tidak ditemukan.');
        }
    }
    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->jaminans = Jaminan::pluck('nama', 'kode');
        $this->units = Unit::where("jenis", "Pelayanan IGD")->pluck('nama', 'kode');
        $this->dokters = Dokter::where("status", 1)->pluck('nama', 'kode');

        if ($kunjungan) {
            $this->id = $kunjungan->id;
            $this->nomorkartu = $kunjungan->nomorkartu;
            $this->nik = $kunjungan->pasien?->nik ?? $kunjungan->nik;
            $this->nohp = $kunjungan->pasien?->nohp;
            $this->norm = $kunjungan->norm;
            $this->nama = $kunjungan->nama;
            $this->tgl_lahir = $this->formatTanggalLahir($kunjungan->tgl_lahir);
            $this->gender = $kunjungan->gender;
            $this->hakkelas = $kunjungan->kelas;
            $this->jenispeserta = $kunjungan->penjamin;
            $this->kode = $kunjungan->kode;
            $this->counter = $kunjungan->counter;
            $this->tgl_masuk = $kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i');
            $this->unit = $kunjungan->unit;
            $this->dokter = $kunjungan->dokter;
            $this->cara_masuk = $kunjungan->cara_masuk;
            $this->pengirim = $kunjungan->pengirim;
            $this->jeniskunjungan = $kunjungan->jeniskunjungan;
            $this->penjamin = $kunjungan->jaminan;
            $this->nomorreferensi = $kunjungan->nomorreferensi;
            $this->sep = $kunjungan->sep;
        } else {
            $this->tgl_masuk = now()->format('Y-m-d\TH:i');
            $this->jeniskunjungan = '5';
            if ($this->units->count() === 1) {
                $this->unit = $this->units->keys()->first();
            }
        }
    }
    public function render()
    {
        return view('livewire.igd.modal-kunjungan-igd');
    }
}
