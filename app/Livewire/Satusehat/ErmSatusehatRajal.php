<?php

declare(strict_types=1);

namespace App\Livewire\Satusehat;

use App\Models\Antrian;
use App\Models\AsesmenRajal;
use App\Models\Kunjungan;
use App\Services\SatusehatRajalBundleService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class ErmSatusehatRajal extends Component
{
    public ?Kunjungan $kunjungan = null;

    public ?Antrian $antrian = null;

    public ?AsesmenRajal $asesmen = null;

    // 1. Anamnesis & SNOMED-CT
    public ?string $keluhan_utama = null;

    public ?string $keluhan_utama_snomed_code = null;

    public ?string $keluhan_utama_snomed_term = null;

    public ?string $keluhan_penyerta_snomed_code = null;

    public ?string $keluhan_penyerta_snomed_term = null;

    public ?string $riwayat_penyakit = null;

    public ?string $riwayat_penyakit_snomed_code = null;

    public ?string $riwayat_penyakit_snomed_term = null;

    public ?string $riwayat_alergi = null;

    public ?string $riwayat_pengobatan = null;

    public ?string $status_psikologi = null;

    public ?string $status_psikologi_snomed_code = null;

    public ?string $status_psikologi_snomed_term = null;

    // 2. Tanda Vital, Kesadaran & Antropometri (Observation LOINC)
    public ?string $tingkat_kesadaran = null;

    public ?string $sistole = null;

    public ?string $distole = null;

    public ?string $denyut_jantung = null;

    public ?string $pernapasan = null;

    public ?string $suhu = null;

    public ?string $spo2 = null;

    public ?string $berat_badan = null;

    public ?string $tinggi_badan = null;

    public ?string $bmi = null;

    public ?string $pemeriksaan_fisik_perawat = null;

    public ?string $pemeriksaan_fisik_dokter = null;

    // 3. Diagnosis, Rasional Klinis & Prognosis
    public ?string $icd1 = null;

    public ?string $idc1_text = null;

    public ?string $icd2 = null;

    public ?string $icd2_text = null;

    public ?string $diagnosa_dokter = null;

    public ?string $rasional_klinis = null;

    public ?string $prognosis = null;

    public ?string $prognosis_snomed_code = null;

    public ?string $prognosis_snomed_term = null;

    // 4. Tindakan, Rencana, Diet, Edukasi & Tindak Lanjut (Procedure & CarePlan)
    public ?string $icd9 = null;

    public ?string $icd9_text = null;

    public ?string $rencana_medis = null;

    public ?string $tindakan_medis = null;

    public ?string $instruksi_medis = null;

    public bool $ada_diet = false;

    public ?string $diet_snomed_code = null;

    public ?string $diet_snomed_term = null;

    public ?string $diet_instruksi = null;

    public bool $ada_edukasi = false;

    public ?string $edukasi_snomed_code = null;

    public ?string $edukasi_snomed_term = null;

    public ?string $edukasi = null;

    public bool $ada_rencana_tindak_lanjut = false;

    public ?string $jadwal_kontrol = null;

    public ?string $poli_tujuan_kontrol = null;

    public ?string $uraian_tindak_lanjut = null;

    public ?string $instruksi_tindak_lanjut = null;

    // 5. Pemulangan & Kondisi Keluar
    public ?string $waktu_pulang = null;

    public ?string $cara_pulang = null;

    public ?string $kondisi_saat_keluar = null;

    public ?string $keterangan_pulang = null;

    public function mount(?Kunjungan $kunjungan = null): void
    {
        $this->kunjungan = $kunjungan;
        $this->refreshData();
    }

    #[On('refreshPage')]
    public function refreshData(): void
    {
        if (! $this->kunjungan) {
            $this->antrian = null;
            $this->asesmen = null;

            return;
        }

        $this->kunjungan->loadMissing(['antrian', 'asesmenrajal', 'diagnosas', 'layanans']);
        $this->antrian = $this->kunjungan->antrian;
        $this->asesmen = $this->antrian
            ? AsesmenRajal::where('antrian_id', (string) $this->antrian->id)->first()
            : $this->kunjungan->asesmenrajal;

        $this->hydrateForm();
    }

    protected function hydrateForm(): void
    {
        $a = $this->asesmen;

        $this->keluhan_utama = $a?->keluhan_utama;
        $this->keluhan_utama_snomed_code = $a?->keluhan_utama_snomed_code;
        $this->keluhan_utama_snomed_term = $a?->keluhan_utama_snomed_term;
        $this->keluhan_penyerta_snomed_code = $a?->keluhan_penyerta_snomed_code;
        $this->keluhan_penyerta_snomed_term = $a?->keluhan_penyerta_snomed_term;
        $this->riwayat_penyakit = $a?->riwayat_penyakit;
        $this->riwayat_penyakit_snomed_code = $a?->riwayat_penyakit_snomed_code;
        $this->riwayat_penyakit_snomed_term = $a?->riwayat_penyakit_snomed_term;
        $this->riwayat_alergi = $a?->riwayat_alergi;
        $this->riwayat_pengobatan = $a?->riwayat_pengobatan;
        $this->status_psikologi = $a?->status_psikologi;
        $this->status_psikologi_snomed_code = $a?->status_psikologi_snomed_code;
        $this->status_psikologi_snomed_term = $a?->status_psikologi_snomed_term;

        $this->tingkat_kesadaran = $a?->tingkat_kesadaran;
        $this->sistole = $a?->sistole !== null ? (string) $a->sistole : null;
        $this->distole = $a?->distole !== null ? (string) $a->distole : null;
        $this->denyut_jantung = $a?->denyut_jantung !== null ? (string) $a->denyut_jantung : null;
        $this->pernapasan = $a?->pernapasan !== null ? (string) $a->pernapasan : null;
        $this->suhu = $a?->suhu !== null ? (string) $a->suhu : null;
        $this->spo2 = $a?->spo2 !== null ? (string) $a->spo2 : null;
        $this->berat_badan = $a?->berat_badan !== null ? (string) $a->berat_badan : null;
        $this->tinggi_badan = $a?->tinggi_badan !== null ? (string) $a->tinggi_badan : null;
        $this->bmi = null;
        $this->calculateBmi();
        $this->pemeriksaan_fisik_perawat = $a?->pemeriksaan_fisik_perawat;
        $this->pemeriksaan_fisik_dokter = $a?->pemeriksaan_fisik_dokter;

        $this->icd1 = $a?->icd1;
        $this->idc1_text = $a?->idc1_text;
        $this->icd2 = $a?->icd2;
        $this->icd2_text = $a?->icd2_text;
        $this->diagnosa_dokter = $a?->diagnosa_dokter;
        $this->rasional_klinis = $a?->rasional_klinis;
        $this->prognosis = $a?->prognosis;
        $this->prognosis_snomed_code = $a?->prognosis_snomed_code;
        $this->prognosis_snomed_term = $a?->prognosis_snomed_term;

        $this->icd9 = $a?->icd9;
        $this->icd9_text = $a?->icd9_text;
        $this->rencana_medis = $a?->rencana_medis;
        $this->tindakan_medis = $a?->tindakan_medis;
        $this->instruksi_medis = $a?->instruksi_medis;
        $this->ada_diet = (bool) ($a?->ada_diet ?? false);
        $this->diet_snomed_code = $a?->diet_snomed_code;
        $this->diet_snomed_term = $a?->diet_snomed_term;
        $this->diet_instruksi = $a?->diet_instruksi;
        $this->ada_edukasi = (bool) ($a?->ada_edukasi ?? false);
        $this->edukasi_snomed_code = $a?->edukasi_snomed_code;
        $this->edukasi_snomed_term = $a?->edukasi_snomed_term;
        $this->edukasi = $a?->edukasi;
        $this->ada_rencana_tindak_lanjut = (bool) ($a?->ada_rencana_tindak_lanjut ?? false);
        $this->jadwal_kontrol = $a?->jadwal_kontrol ? Carbon::parse($a->jadwal_kontrol)->format('Y-m-d') : null;
        $this->poli_tujuan_kontrol = $a?->poli_tujuan_kontrol;
        $this->uraian_tindak_lanjut = $a?->uraian_tindak_lanjut;
        $this->instruksi_tindak_lanjut = $a?->instruksi_tindak_lanjut;

        $waktuPulang = $a?->waktu_pulang ?? $this->kunjungan?->tgl_pulang;
        $this->waktu_pulang = $waktuPulang ? Carbon::parse($waktuPulang)->format('Y-m-d\TH:i') : null;
        $this->cara_pulang = $a?->cara_pulang;
        $this->kondisi_saat_keluar = $a?->kondisi_saat_keluar;
        $this->keterangan_pulang = $a?->keterangan_pulang;
    }

    public function updatedBeratBadan(): void
    {
        $this->calculateBmi();
    }

    public function updatedTinggiBadan(): void
    {
        $this->calculateBmi();
    }

    protected function calculateBmi(): void
    {
        if (is_numeric($this->berat_badan) && is_numeric($this->tinggi_badan) && (float) $this->tinggi_badan > 0) {
            $tinggiMeter = (float) $this->tinggi_badan / 100;
            $this->bmi = number_format((float) $this->berat_badan / ($tinggiMeter * $tinggiMeter), 2, '.', '');
        }
    }

    public function simpanErm(): void
    {
        if (! $this->kunjungan) {
            $this->dispatch('app-notify', type: 'error', title: 'Gagal', message: 'Data kunjungan tidak ditemukan.');

            return;
        }

        try {
            $this->validate([
                'keluhan_utama' => 'required|string',
                'sistole' => 'nullable|numeric',
                'distole' => 'nullable|numeric',
                'denyut_jantung' => 'nullable|numeric',
                'pernapasan' => 'nullable|numeric',
                'suhu' => 'nullable|numeric',
                'spo2' => 'nullable|numeric',
                'berat_badan' => 'nullable|numeric',
                'tinggi_badan' => 'nullable|numeric',
                'jadwal_kontrol' => 'nullable|date',
            ], [
                'keluhan_utama.required' => 'Keluhan utama wajib diisi.',
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?: 'Periksa kembali isian form.';
            $this->dispatch('app-notify', type: 'error', title: 'Validasi Gagal', message: $firstError);
            throw $e;
        }

        try {
            $this->calculateBmi();

            $payload = [
                'kunjungan_id' => (string) $this->kunjungan->id,
                'kodekunjungan' => (string) $this->kunjungan->kode,
                'antrian_id' => (string) ($this->antrian?->id ?? $this->asesmen?->antrian_id ?? ''),
                'kodebooking' => (string) ($this->antrian?->kodebooking ?? $this->kunjungan->kode),
                'counter' => (string) ($this->kunjungan->counter ?? 1),
                'norm' => (string) $this->kunjungan->norm,
                'nama' => (string) $this->kunjungan->nama,
                'tgl_lahir' => (string) ($this->kunjungan->tgl_lahir ?? '1990-01-01'),
                'gender' => (string) ($this->kunjungan->gender ?? 'L'),
                'keluhan_utama' => $this->keluhan_utama,
                'keluhan_utama_snomed_code' => $this->keluhan_utama_snomed_code,
                'keluhan_utama_snomed_term' => $this->keluhan_utama_snomed_term,
                'keluhan_penyerta_snomed_code' => $this->keluhan_penyerta_snomed_code,
                'keluhan_penyerta_snomed_term' => $this->keluhan_penyerta_snomed_term,
                'riwayat_penyakit' => $this->riwayat_penyakit,
                'riwayat_penyakit_snomed_code' => $this->riwayat_penyakit_snomed_code,
                'riwayat_penyakit_snomed_term' => $this->riwayat_penyakit_snomed_term,
                'riwayat_alergi' => $this->riwayat_alergi,
                'riwayat_pengobatan' => $this->riwayat_pengobatan,
                'status_psikologi' => $this->status_psikologi,
                'status_psikologi_snomed_code' => $this->status_psikologi_snomed_code,
                'status_psikologi_snomed_term' => $this->status_psikologi_snomed_term,
                'tingkat_kesadaran' => $this->tingkat_kesadaran,
                'sistole' => $this->sistole !== '' ? $this->sistole : null,
                'distole' => $this->distole !== '' ? $this->distole : null,
                'denyut_jantung' => $this->denyut_jantung !== '' ? $this->denyut_jantung : null,
                'pernapasan' => $this->pernapasan !== '' ? $this->pernapasan : null,
                'suhu' => $this->suhu !== '' ? $this->suhu : null,
                'spo2' => $this->spo2 !== '' && $this->spo2 !== null ? (float) $this->spo2 : null,
                'berat_badan' => $this->berat_badan !== '' ? $this->berat_badan : null,
                'tinggi_badan' => $this->tinggi_badan !== '' ? $this->tinggi_badan : null,
                'pemeriksaan_fisik_perawat' => $this->pemeriksaan_fisik_perawat,
                'pemeriksaan_fisik_dokter' => $this->pemeriksaan_fisik_dokter,
                'icd1' => $this->icd1,
                'idc1_text' => $this->idc1_text,
                'icd2' => $this->icd2,
                'icd2_text' => $this->icd2_text,
                'diagnosa_dokter' => $this->diagnosa_dokter,
                'rasional_klinis' => $this->rasional_klinis,
                'prognosis' => $this->prognosis,
                'prognosis_snomed_code' => $this->prognosis_snomed_code,
                'prognosis_snomed_term' => $this->prognosis_snomed_term,
                'icd9' => $this->icd9,
                'icd9_text' => $this->icd9_text,
                'rencana_medis' => $this->rencana_medis,
                'tindakan_medis' => $this->tindakan_medis,
                'instruksi_medis' => $this->instruksi_medis,
                'ada_diet' => $this->ada_diet,
                'diet_snomed_code' => $this->diet_snomed_code,
                'diet_snomed_term' => $this->diet_snomed_term,
                'diet_instruksi' => $this->diet_instruksi,
                'ada_edukasi' => $this->ada_edukasi,
                'edukasi_snomed_code' => $this->edukasi_snomed_code,
                'edukasi_snomed_term' => $this->edukasi_snomed_term,
                'edukasi' => $this->edukasi,
                'ada_rencana_tindak_lanjut' => $this->ada_rencana_tindak_lanjut,
                'jadwal_kontrol' => $this->jadwal_kontrol ?: null,
                'poli_tujuan_kontrol' => $this->poli_tujuan_kontrol,
                'uraian_tindak_lanjut' => $this->uraian_tindak_lanjut,
                'instruksi_tindak_lanjut' => $this->instruksi_tindak_lanjut,
                'waktu_pulang' => $this->waktu_pulang ? Carbon::parse($this->waktu_pulang) : null,
                'cara_pulang' => $this->cara_pulang,
                'kondisi_saat_keluar' => $this->kondisi_saat_keluar,
                'keterangan_pulang' => $this->keterangan_pulang,
            ];

            if ($this->asesmen) {
                $this->asesmen->update($payload);
            } else {
                $payload['status_asesmen_perawat'] = '1';
                $payload['waktu_asesmen_perawat'] = now();
                $payload['pic_perawat'] = auth()->user()?->name;
                $payload['user_perawat'] = auth()->id() ? (string) auth()->id() : null;
                $payload['status_asesmen_dokter'] = '1';
                $payload['waktu_asesmen_dokter'] = now();
                $payload['pic_dokter'] = auth()->user()?->name;
                $payload['user_dokter'] = auth()->id() ? (string) auth()->id() : null;
                $this->asesmen = AsesmenRajal::create($payload);
            }

            if ($this->waktu_pulang) {
                $this->kunjungan->update(['tgl_pulang' => Carbon::parse($this->waktu_pulang)]);
            }

            activity('Update ERM SatuSehat Rajal')->log((auth()->user()?->name ?? 'System').' menyimpan form ERM SatuSehat Rajal untuk kunjungan '.$this->kunjungan->kode);

            $this->dispatch('app-notify', type: 'success', title: 'Tersimpan', message: 'Form ERM SatuSehat Rawat Jalan berhasil disimpan.');
            $this->dispatch('refreshPage');
        } catch (\Throwable $e) {
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Menyimpan', message: 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    public function kirimBundleRajal(): void
    {
        if (! $this->kunjungan) {
            $this->dispatch('app-notify', type: 'error', title: 'Gagal', message: 'Data kunjungan tidak ditemukan.');

            return;
        }

        try {
            $service = new SatusehatRajalBundleService;
            $result = $service->sendBundle($this->kunjungan);

            $this->dispatch(
                'app-notify',
                type: $result['ok'] ? 'success' : 'error',
                title: $result['ok'] ? 'Berhasil' : 'Gagal Kirim Bundle',
                message: $result['message']
            );
            $this->dispatch('refreshPage');
        } catch (\Throwable $e) {
            $this->dispatch('app-notify', type: 'error', title: 'Error', message: 'Gagal mengirim Bundle Rawat Jalan: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.satusehat.erm-satusehat-rajal');
    }
}
