<?php

namespace App\Livewire\Rekammedis;

use App\Http\Controllers\PatientController;
use App\Http\Controllers\VclaimController;
use App\Livewire\Dokter\ModalDokterRajal as BaseModalDokterRajal;
use App\Models\Antrian;
use App\Models\AsesmenRajal;
use App\Models\DataDiagnosa;
use App\Models\FrekuensiObat;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\User;
use App\Models\WaktuObat;
use App\Services\SatusehatRajalBundleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Laravolt\Indonesia\Models\Kabupaten;
use Laravolt\Indonesia\Models\Kecamatan;
use Laravolt\Indonesia\Models\Kelurahan;
use Laravolt\Indonesia\Models\Provinsi;

class ModalRekammedisRajal extends BaseModalDokterRajal
{
    public array $icd9 = [];

    public string $icd9Query = '';

    public array $icd9Results = [];

    public ?string $icd9Error = null;

    // Form Data Kunjungan (Encounter SatuSehat)
    public string $ssEncounterId = '';

    public string $ssOrganizationId = '';

    public string $ssPatientId = '';

    public string $ssPatientName = '';

    public string $ssPractitionerId = '';

    public string $ssPractitionerName = '';

    public string $ssLocationId = '';

    public string $ssLocationName = '';

    public string $ssClassCode = 'AMB';

    public string $ssEncounterStatus = 'in-progress';

    public string $ssPeriodStart = '';

    public string $ssPeriodEnd = '';

    // Form Daftar Patient SatuSehat (jika data pasien/wilayah belum lengkap)
    public bool $showRegisterPatientForm = false;

    public string $regNik = '';

    public string $regNama = '';

    public string $regGender = 'L';

    public string $regTglLahir = '';

    public string $regAlamat = '';

    public string $regProvinceCode = '';

    public string $regCityCode = '';

    public string $regDistrictCode = '';

    public string $regVillageCode = '';

    public function mount(Antrian $antrian)
    {
        parent::mount($antrian);

        $this->icd9 = $this->asesmen?->icd9
            ? array_values(array_filter(array_map('trim', explode(';', (string) $this->asesmen->icd9))))
            : [];

        $this->loadEncounterFormData();
    }

    protected function loadEncounterFormData(): void
    {
        $kunjungan = $this->kunjungan_id
            ? Kunjungan::with(['pasien', 'dokters', 'units', 'asesmenrajal'])->find($this->kunjungan_id)
            : ($this->kodekunjungan ? Kunjungan::with(['pasien', 'dokters', 'units', 'asesmenrajal'])->firstWhere('kode', $this->kodekunjungan) : null);

        $orgId = PengaturanSatuSehat::first()?->kode ?: (Pengaturan::first()?->idorganization ?? '');
        $this->ssOrganizationId = trim((string) $orgId);

        if (! $kunjungan) {
            return;
        }

        $this->ssEncounterId = (string) ($kunjungan->idencounter ?? '');
        $this->ssPatientId = (string) ($kunjungan->pasien?->idpatient ?? '');
        $this->ssPatientName = (string) ($kunjungan->pasien?->nama ?? $kunjungan->nama ?? '');
        $this->ssPractitionerId = (string) ($kunjungan->dokters?->idpractitioner ?? '');
        $this->ssPractitionerName = (string) ($kunjungan->dokters?->nama ?? '');
        $this->ssLocationId = (string) ($kunjungan->units?->idlocation ?? '');
        $this->ssLocationName = (string) ($kunjungan->units?->nama ?? '');
        $this->ssClassCode = match ((string) $kunjungan->jeniskunjungan) {
            '5' => 'EMER',
            '6' => 'IMP',
            default => 'AMB',
        };

        $tglMasuk = $kunjungan->tgl_masuk ?? now();
        $tglPulang = $kunjungan->tgl_pulang ?? $this->asesmen?->waktu_pulang;
        $this->ssPeriodStart = Carbon::parse($tglMasuk)->format('Y-m-d\TH:i');
        $this->ssPeriodEnd = $tglPulang ? Carbon::parse($tglPulang)->format('Y-m-d\TH:i') : '';
        $this->ssEncounterStatus = $tglPulang ? 'finished' : ($this->ssEncounterId !== '' ? 'in-progress' : 'arrived');
    }

    public function render()
    {
        $dokters = User::orderBy('name')->pluck('name', 'id');
        $obats = Cache::remember(
            'modal_dokter_rajal:obats',
            300,
            fn () => Obat::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'satuan', 'kode_kfa', 'harga_jual'])
        );
        $frekuensiObats = Cache::remember('modal_dokter_rajal:frekuensi_obats', 300, fn () => FrekuensiObat::pluck('nama'));
        $waktuObats = Cache::remember('modal_dokter_rajal:waktu_obats', 300, fn () => WaktuObat::pluck('nama'));
        $diagnosas = Cache::remember('modal_dokter_rajal:diagnosas', 300, fn () => DataDiagnosa::pluck('nama'));

        $provinsis = Cache::remember('wilayah:provinsis', 3600, fn () => Provinsi::orderBy('name')->get(['code', 'name']));
        $regCities = $this->regProvinceCode !== ''
            ? Kabupaten::where('province_code', $this->regProvinceCode)->orderBy('name')->get(['code', 'name'])
            : collect();
        $regDistricts = $this->regCityCode !== ''
            ? Kecamatan::where('city_code', $this->regCityCode)->orderBy('name')->get(['code', 'name'])
            : collect();
        $regVillages = $this->regDistrictCode !== ''
            ? Kelurahan::where('district_code', $this->regDistrictCode)->orderBy('name')->get(['code', 'name'])
            : collect();

        return view('livewire.rekammedis.modal-rekammedis-rajal', compact(
            'dokters',
            'obats',
            'frekuensiObats',
            'waktuObats',
            'diagnosas',
            'provinsis',
            'regCities',
            'regDistricts',
            'regVillages'
        ));
    }

    public function updatedIcd9Query(string $value): void
    {
        if (mb_strlen(trim($value)) >= 3) {
            $this->cariIcd9();

            return;
        }

        $this->icd9Results = [];
        $this->icd9Error = null;
    }

    public function cariIcd9(): void
    {
        $keyword = trim($this->icd9Query);
        $this->icd9Error = null;

        if ($keyword === '') {
            $this->icd9Results = [];

            return;
        }

        if (mb_strlen($keyword) < 3) {
            $this->icd9Results = [];
            $this->icd9Error = 'Masukkan minimal 3 huruf atau kode untuk mencari prosedur ICD-9.';

            return;
        }

        try {
            $api = new VclaimController;
            $res = $api->ref_procedure(new Request(['procedure' => $keyword]));
            $this->icd9Results = [];

            if (($res->metadata->code ?? null) == 200) {
                foreach (($res->response->procedure ?? []) as $procedure) {
                    $this->icd9Results[] = [
                        'kode' => (string) ($procedure->kode ?? ''),
                        'nama' => (string) ($procedure->nama ?? ''),
                    ];
                }

                if (empty($this->icd9Results)) {
                    $this->icd9Error = 'Prosedur ICD-9 tidak ditemukan. Periksa kembali kode atau nama prosedur.';
                }
            } else {
                $this->icd9Error = $res->metadata->message ?? 'Pencarian prosedur ICD-9 gagal.';
            }
        } catch (\Throwable $th) {
            $this->icd9Results = [];
            $this->icd9Error = 'Pencarian prosedur ICD-9 gagal: '.$th->getMessage();
        }
    }

    public function pilihIcd9(string $kode, string $nama): void
    {
        $formatted = trim($nama) !== '' ? trim($nama) : trim($kode);
        if ($formatted === '') {
            return;
        }

        if (! in_array($formatted, $this->icd9, true)) {
            $this->icd9[] = $formatted;
        }

        $this->icd9Query = '';
        $this->icd9Results = [];
        $this->icd9Error = null;
    }

    public function removeIcd9(int $index): void
    {
        unset($this->icd9[$index]);
        $this->icd9 = array_values($this->icd9);
    }

    public function simpanAsesmen()
    {
        $result = parent::simpanAsesmen();

        $asesmen = AsesmenRajal::where('kodebooking', $this->kodebooking)
            ->where('antrian_id', $this->antrian_id)
            ->first();

        if ($asesmen) {
            $icd9Str = ! empty($this->icd9) ? implode(';', $this->icd9) : null;
            $asesmen->update(['icd9' => $icd9Str]);
            $this->asesmen = $asesmen->fresh();
        }

        return $result;
    }

    public function syncPatientIhs(): void
    {
        try {
            $kunjungan = $this->kunjungan_id
                ? Kunjungan::with('pasien')->find($this->kunjungan_id)
                : ($this->kodekunjungan ? Kunjungan::with('pasien')->firstWhere('kode', $this->kodekunjungan) : null);

            $pasien = $kunjungan?->pasien;
            if (! $pasien || empty($pasien->nik)) {
                $this->notifyError('Data pasien tidak ditemukan atau pasien belum memiliki NIK.');

                return;
            }

            $api = new PatientController;
            $res = $api->get_patient_id(new Request(['nik' => $pasien->nik]));

            if (($res->metadata->code ?? null) == 200) {
                $pasien->refresh();
                $this->ssPatientId = (string) ($pasien->idpatient ?? '');
                $this->resetValidation('ssPatientId');
                $this->notifySuccess('Patient IHS Number berhasil disinkronkan ('.$this->ssPatientId.').');
            } else {
                $this->notifyError($res->metadata->message ?? 'Patient tidak ditemukan di SatuSehat.');
            }
        } catch (\Throwable $th) {
            $this->notifyError('Gagal sync Patient IHS: '.$th->getMessage());
        }
    }

    public function updatedRegProvinceCode(): void
    {
        $this->regCityCode = '';
        $this->regDistrictCode = '';
        $this->regVillageCode = '';
    }

    public function updatedRegCityCode(): void
    {
        $this->regDistrictCode = '';
        $this->regVillageCode = '';
    }

    public function updatedRegDistrictCode(): void
    {
        $this->regVillageCode = '';
    }

    public function closeRegisterPatientForm(): void
    {
        $this->showRegisterPatientForm = false;
        $this->resetValidation([
            'regNik',
            'regNama',
            'regGender',
            'regTglLahir',
            'regAlamat',
            'regProvinceCode',
            'regCityCode',
            'regDistrictCode',
            'regVillageCode',
        ]);
    }

    public function registerPatientSatuSehat(): void
    {
        try {
            $kunjungan = $this->kunjungan_id
                ? Kunjungan::with('pasien')->find($this->kunjungan_id)
                : ($this->kodekunjungan ? Kunjungan::with('pasien')->firstWhere('kode', $this->kodekunjungan) : null);

            $pasien = $kunjungan?->pasien;
            if (! $pasien) {
                $this->notifyError('Data pasien tidak ditemukan.');

                return;
            }

            $admin = PatientController::resolveAdministrativeCodes(
                $pasien->provinsi_id,
                $pasien->kabupaten_id,
                $pasien->kecamatan_id,
                $pasien->desa_id
            );

            $this->regNik = (string) ($pasien->nik ?? '');
            $this->regNama = (string) ($pasien->nama ?? '');
            $this->regGender = (string) ($pasien->gender ?: 'L');
            $this->regTglLahir = $pasien->tgl_lahir ? Carbon::parse($pasien->tgl_lahir)->format('Y-m-d') : '';
            $this->regAlamat = (string) ($pasien->alamat ?? '');
            $this->regProvinceCode = (string) ($admin['province'] ?? '');
            $this->regCityCode = (string) ($admin['city'] ?? '');
            $this->regDistrictCode = (string) ($admin['district'] ?? '');
            $this->regVillageCode = (string) ($admin['village'] ?? '');

            $nikDigits = preg_replace('/\D/', '', $this->regNik);
            if ($this->regProvinceCode === '' && strlen($nikDigits) >= 2) {
                $nikProv = substr($nikDigits, 0, 2);
                if (Provinsi::where('code', $nikProv)->exists()) {
                    $this->regProvinceCode = $nikProv;
                }
            }
            if ($this->regCityCode === '' && strlen($nikDigits) >= 4) {
                $nikCity = substr($nikDigits, 0, 4);
                if (Kabupaten::where('code', $nikCity)->exists()) {
                    $this->regCityCode = $nikCity;
                }
            }
            if ($this->regDistrictCode === '' && strlen($nikDigits) >= 6) {
                $nikDist = substr($nikDigits, 0, 6);
                if (Kecamatan::where('code', $nikDist)->exists()) {
                    $this->regDistrictCode = $nikDist;
                }
            }

            if (
                $this->regNik === '' ||
                $this->regNama === '' ||
                $this->regTglLahir === '' ||
                $this->regAlamat === '' ||
                $this->regProvinceCode === '' ||
                $this->regCityCode === '' ||
                $this->regDistrictCode === '' ||
                $this->regVillageCode === ''
            ) {
                $this->showRegisterPatientForm = true;
                $msg = 'Data alamat / wilayah pasien belum lengkap. Silakan lengkapi form di bawah lalu klik Daftarkan Pasien ke SatuSehat.';
                flash($msg, 'warning');
                $this->dispatch('app-notify', type: 'warning', title: 'Lengkapi Data Pasien', message: $msg);

                return;
            }

            $this->submitRegisterPatientSatuSehat();
        } catch (\Throwable $th) {
            $this->notifyError('Terjadi kesalahan saat menyiapkan pendaftaran pasien: '.$th->getMessage());
        }
    }

    public function submitRegisterPatientSatuSehat(): void
    {
        $this->validate([
            'regNik' => 'required|string',
            'regNama' => 'required|string',
            'regGender' => 'required|string',
            'regTglLahir' => 'required|date',
            'regAlamat' => 'required|string',
            'regProvinceCode' => 'required|string',
            'regCityCode' => 'required|string',
            'regDistrictCode' => 'required|string',
            'regVillageCode' => 'required|string',
        ], [
            'regNik.required' => 'NIK pasien wajib diisi.',
            'regNama.required' => 'Nama pasien wajib diisi.',
            'regTglLahir.required' => 'Tanggal lahir pasien wajib diisi.',
            'regAlamat.required' => 'Alamat pasien wajib diisi.',
            'regProvinceCode.required' => 'Provinsi pasien wajib dipilih.',
            'regCityCode.required' => 'Kabupaten/Kota pasien wajib dipilih.',
            'regDistrictCode.required' => 'Kecamatan pasien wajib dipilih.',
            'regVillageCode.required' => 'Kelurahan/Desa pasien wajib dipilih.',
        ]);

        try {
            $kunjungan = $this->kunjungan_id
                ? Kunjungan::with('pasien')->find($this->kunjungan_id)
                : ($this->kodekunjungan ? Kunjungan::with('pasien')->firstWhere('kode', $this->kodekunjungan) : null);

            $pasien = $kunjungan?->pasien;
            if (! $pasien) {
                $this->notifyError('Data pasien tidak ditemukan.');

                return;
            }

            $cityName = Kabupaten::where('code', $this->regCityCode)->value('name') ?: $this->regCityCode;

            $pasien->update([
                'nik' => trim($this->regNik),
                'nama' => trim($this->regNama),
                'gender' => $this->regGender ?: 'L',
                'tgl_lahir' => Carbon::parse($this->regTglLahir)->format('Y-m-d'),
                'alamat' => trim($this->regAlamat),
                'provinsi_id' => $this->regProvinceCode,
                'kabupaten_id' => $this->regCityCode,
                'kecamatan_id' => $this->regDistrictCode,
                'desa_id' => $this->regVillageCode,
            ]);

            $payloadRequest = new Request([
                'norm' => $pasien->norm,
                'nik' => trim($this->regNik),
                'nama' => trim($this->regNama),
                'gender' => $this->regGender ?: 'L',
                'tgl_lahir' => Carbon::parse($this->regTglLahir)->format('Y-m-d'),
                'alamat' => trim($this->regAlamat),
                'city_name' => $cityName,
                'province_code' => $this->regProvinceCode,
                'city_code' => $this->regCityCode,
                'district_code' => $this->regDistrictCode,
                'village_code' => $this->regVillageCode,
                'marital_status' => 'U',
                'multiple_birth' => 0,
                'deceased' => false,
            ]);

            $api = new PatientController;
            $res = $api->patient_create($payloadRequest);

            if (($res->metadata->code ?? null) == 200) {
                $newId = $res->response->id ?? $res->response->data->patient_id ?? null;
                if ($newId) {
                    $pasien->update(['idpatient' => $newId]);
                    $this->ssPatientId = (string) $newId;
                    $this->resetValidation('ssPatientId');
                }
                $this->showRegisterPatientForm = false;
                activity('Daftar Patient SatuSehat')->log((auth()->user()?->name ?? 'System').' mendaftarkan pasien RM '.$pasien->norm.' ke SatuSehat');
                $this->notifySuccess('Pasien '.$pasien->nama.' berhasil didaftarkan ke SatuSehat.');
            } else {
                $this->notifyError($res->metadata->message ?? 'Gagal mendaftarkan pasien ke SatuSehat.');
            }
        } catch (\Throwable $th) {
            $this->notifyError('Terjadi kesalahan saat mendaftarkan pasien: '.$th->getMessage());
        }
    }

    protected function syncKunjunganEncounterData(Kunjungan $kunjungan): void
    {
        $kunjungan->loadMissing(['pasien', 'dokters', 'units']);

        if ($kunjungan->pasien && trim($this->ssPatientId) !== '' && $kunjungan->pasien->idpatient !== trim($this->ssPatientId)) {
            $kunjungan->pasien->update(['idpatient' => trim($this->ssPatientId)]);
        }

        if ($kunjungan->dokters && trim($this->ssPractitionerId) !== '' && $kunjungan->dokters->idpractitioner !== trim($this->ssPractitionerId)) {
            $kunjungan->dokters->update(['idpractitioner' => trim($this->ssPractitionerId)]);
        }

        if ($kunjungan->units && trim($this->ssLocationId) !== '' && $kunjungan->units->idlocation !== trim($this->ssLocationId)) {
            $kunjungan->units->update(['idlocation' => trim($this->ssLocationId)]);
        }

        $kunjunganUpdates = [];
        if (trim($this->ssPeriodStart) !== '') {
            $kunjunganUpdates['tgl_masuk'] = Carbon::parse($this->ssPeriodStart);
        }
        if (trim($this->ssPeriodEnd) !== '') {
            $kunjunganUpdates['tgl_pulang'] = Carbon::parse($this->ssPeriodEnd);
        }
        if (! empty($kunjunganUpdates)) {
            $kunjungan->update($kunjunganUpdates);
        }
    }

    protected function syncAsesmenBeforeBundle(Kunjungan $kunjungan): void
    {
        $hasFullAsesmenInput = filled($this->sumber_data)
            && filled($this->keluhan_utama)
            && filled($this->pemeriksaan_fisik_dokter)
            && (! empty($this->diagnosa) || filled($this->diagnosa_dokter));

        if ($hasFullAsesmenInput) {
            $this->simpanAsesmen();

            return;
        }

        $asesmen = AsesmenRajal::where('kodebooking', $this->kodebooking)
            ->where('kunjungan_id', (string) $kunjungan->id)
            ->first();

        if (! $asesmen) {
            return;
        }

        $icd2Clean = array_values(array_filter(
            is_array($this->icd2) ? $this->icd2 : [],
            fn ($item) => trim((string) $item) !== ''
        ));

        $this->syncKeluhanPenyertaSnomedFields();

        $asesmen->update([
            'sumber_data' => $this->sumber_data ?: $asesmen->sumber_data,
            'keluhan_utama' => filled($this->keluhan_utama) ? $this->keluhan_utama : $asesmen->keluhan_utama,
            'keluhan_utama_snomed_code' => $this->keluhan_utama_snomed_code ?: null,
            'keluhan_utama_snomed_term' => $this->keluhan_utama_snomed_term ?: null,
            'keluhan_penyerta_snomed_code' => $this->keluhan_penyerta_snomed_code ?: null,
            'keluhan_penyerta_snomed_term' => $this->keluhan_penyerta_snomed_term ?: null,
            'keluhan_penyerta_snomed_items' => ! empty($this->keluhan_penyerta_snomed_items) ? array_values($this->keluhan_penyerta_snomed_items) : null,
            'riwayat_perjalanan_penyakit' => filled($this->riwayat_perjalanan_penyakit) ? trim((string) $this->riwayat_perjalanan_penyakit) : $asesmen->riwayat_perjalanan_penyakit,
            'riwayat_penyakit' => filled($this->riwayat_penyakit) ? $this->riwayat_penyakit : $asesmen->riwayat_penyakit,
            'riwayat_penyakit_jenis' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit_jenis : $asesmen->riwayat_penyakit_jenis,
            'riwayat_penyakit_snomed_code' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit_snomed_code : $asesmen->riwayat_penyakit_snomed_code,
            'riwayat_penyakit_snomed_term' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit_snomed_term : $asesmen->riwayat_penyakit_snomed_term,
            'riwayat_penyakit_keluarga' => $this->ada_riwayat_penyakit_keluarga ? $this->riwayat_penyakit_keluarga : $asesmen->riwayat_penyakit_keluarga,
            'riwayat_penyakit_keluarga_hubungan' => $this->ada_riwayat_penyakit_keluarga ? $this->riwayat_penyakit_keluarga_hubungan : $asesmen->riwayat_penyakit_keluarga_hubungan,
            'riwayat_penyakit_keluarga_snomed_code' => $this->ada_riwayat_penyakit_keluarga ? $this->riwayat_penyakit_keluarga_snomed_code : $asesmen->riwayat_penyakit_keluarga_snomed_code,
            'riwayat_penyakit_keluarga_snomed_term' => $this->ada_riwayat_penyakit_keluarga ? $this->riwayat_penyakit_keluarga_snomed_term : $asesmen->riwayat_penyakit_keluarga_snomed_term,
            'status_psikologi' => $this->ada_status_psikologis ? $this->status_psikologi : $asesmen->status_psikologi,
            'status_psikologi_snomed_code' => $this->ada_status_psikologis ? $this->status_psikologi_snomed_code : $asesmen->status_psikologi_snomed_code,
            'status_psikologi_snomed_term' => $this->ada_status_psikologis ? $this->status_psikologi_snomed_term : $asesmen->status_psikologi_snomed_term,
            'denyut_jantung' => filled($this->denyut_jantung) ? $this->denyut_jantung : $asesmen->denyut_jantung,
            'pernapasan' => filled($this->pernapasan) ? $this->pernapasan : $asesmen->pernapasan,
            'spo2' => filled($this->spo2) ? $this->spo2 : $asesmen->spo2,
            'sistole' => filled($this->sistole) ? $this->sistole : $asesmen->sistole,
            'distole' => filled($this->distole) ? $this->distole : $asesmen->distole,
            'suhu' => filled($this->suhu) ? $this->suhu : $asesmen->suhu,
            'berat_badan' => filled($this->berat_badan) ? $this->berat_badan : $asesmen->berat_badan,
            'tinggi_badan' => filled($this->tinggi_badan) ? $this->tinggi_badan : $asesmen->tinggi_badan,
            'bmi' => filled($this->bmi) ? $this->bmi : $asesmen->bmi,
            'tingkat_kesadaran' => filled($this->tingkat_kesadaran) ? $this->tingkat_kesadaran : $asesmen->tingkat_kesadaran,
            'pemeriksaan_fisik_dokter' => filled($this->pemeriksaan_fisik_dokter) ? $this->pemeriksaan_fisik_dokter : $asesmen->pemeriksaan_fisik_dokter,
            'icd1' => filled($this->icd1) ? trim((string) $this->icd1) : $asesmen->icd1,
            'icd2' => ! empty($icd2Clean) ? implode(';', $icd2Clean) : $asesmen->icd2,
            'icd9' => ! empty($this->icd9) ? implode(';', $this->icd9) : $asesmen->icd9,
            'rasional_klinis' => filled($this->rasional_klinis) ? trim((string) $this->rasional_klinis) : $asesmen->rasional_klinis,
            'prognosis' => filled($this->prognosis) ? trim((string) $this->prognosis) : $asesmen->prognosis,
            'prognosis_snomed_code' => filled($this->prognosis_snomed_code) ? $this->prognosis_snomed_code : $asesmen->prognosis_snomed_code,
            'rencana_medis' => filled($this->rencana_medis) ? $this->rencana_medis : $asesmen->rencana_medis,
            'tindakan_medis' => filled($this->tindakan_medis) ? $this->tindakan_medis : $asesmen->tindakan_medis,
            'instruksi_medis' => filled($this->instruksi_medis) ? $this->instruksi_medis : $asesmen->instruksi_medis,
            'diet_snomed_code' => $this->ada_diet ? $this->diet_snomed_code : $asesmen->diet_snomed_code,
            'diet_snomed_term' => $this->ada_diet ? $this->diet_snomed_term : $asesmen->diet_snomed_term,
            'diet_instruksi' => $this->ada_diet && filled($this->diet_instruksi) ? trim((string) $this->diet_instruksi) : $asesmen->diet_instruksi,
            'edukasi_snomed_code' => $this->ada_edukasi ? $this->edukasi_snomed_code : $asesmen->edukasi_snomed_code,
            'edukasi_snomed_term' => $this->ada_edukasi ? $this->edukasi_snomed_term : $asesmen->edukasi_snomed_term,
            'edukasi' => $this->ada_edukasi && filled($this->edukasi) ? $this->edukasi : $asesmen->edukasi,
            'kondisi_saat_keluar' => filled($this->kondisi_saat_keluar) ? $this->kondisi_saat_keluar : $asesmen->kondisi_saat_keluar,
            'cara_pulang' => filled($this->cara_pulang) ? $this->cara_pulang : $asesmen->cara_pulang,
        ]);

        $this->asesmen = $asesmen->fresh();
    }

    public function kirimBundleSatusehat(): void
    {
        $this->validate([
            'ssOrganizationId' => 'required|string',
            'ssPatientId' => 'required|string',
            'ssPractitionerId' => 'required|string',
            'ssLocationId' => 'required|string',
            'ssPeriodStart' => 'required|date',
            'ssPeriodEnd' => 'nullable|date',
        ], [
            'ssOrganizationId.required' => 'Organization ID SatuSehat wajib diisi.',
            'ssPatientId.required' => 'Patient ID (IHS) wajib diisi atau disinkronkan.',
            'ssPractitionerId.required' => 'Practitioner ID (IHS) dokter wajib diisi.',
            'ssLocationId.required' => 'Location ID unit wajib diisi.',
            'ssPeriodStart.required' => 'Waktu masuk (Period Start) wajib diisi.',
        ]);

        try {
            $kunjungan = $this->kunjungan_id
                ? Kunjungan::find($this->kunjungan_id)
                : ($this->kodekunjungan ? Kunjungan::firstWhere('kode', $this->kodekunjungan) : null);

            if (! $kunjungan) {
                $this->notifyError('Data kunjungan pasien tidak ditemukan.');

                return;
            }

            $this->syncKunjunganEncounterData($kunjungan);
            $this->syncAsesmenBeforeBundle($kunjungan);

            $service = new SatusehatRajalBundleService;
            $result = $service->sendBundle($kunjungan->fresh());

            if ($result['ok']) {
                $this->ssEncounterId = (string) ($kunjungan->fresh()->idencounter ?? $this->ssEncounterId);
                activity('Kirim Bundle SatuSehat Rajal')->log((auth()->user()?->name ?? 'System').' mengirim Bundle Rawat Jalan SatuSehat dari Rekam Medis untuk kunjungan '.$kunjungan->kode);
                $this->notifySuccess($result['message']);
                $this->dispatch('refreshPage');
            } else {
                $this->notifyError($result['message']);
            }
        } catch (\Throwable $th) {
            $this->notifyError('Gagal mengirim Bundle Rawat Jalan ke SatuSehat: '.$th->getMessage());
        }
    }
}
