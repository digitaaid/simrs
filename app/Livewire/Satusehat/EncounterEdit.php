<?php

namespace App\Livewire\Satusehat;

use App\Http\Controllers\CondititionController;
use App\Http\Controllers\EncounterController;
use App\Http\Controllers\PatientController;
use App\Models\Kunjungan;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Services\SatusehatIgdBundleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

class EncounterEdit extends Component
{
    public string $idencounter;
    public ?Kunjungan $kunjungan = null;

    public function mount(string $idencounter): void
    {
        $this->idencounter = $idencounter;
        $this->loadKunjungan();
    }

    #[On('refreshPage')]
    public function loadKunjungan(): void
    {
        $this->kunjungan = Kunjungan::with([
            'antrian',
            'pasien',
            'dokters',
            'units',
            'jaminans',
            'diagnosas',
            'layanans',
            'penunjangOrders',
            'resepfarmasidetails',
            'satusehatLogs' => fn ($q) => $q->latest('id')->limit(20),
            'asesmenrajal',
            'triaseigd',
            'asesmenigd',
            'asesmenkeperawatanigd',
            'dischargeplanningigd',
            'lokasiHistories',
            'beds',
            'asesmenranap',
            'resume_ranap',
            'discharge_planning_ranap',
            'cppt_ranap',
            'grafik_ranap',
        ])->firstWhere('idencounter', $this->idencounter);
    }

    public function syncPatientIhs(): void
    {
        if (!$this->kunjungan?->pasien || empty($this->kunjungan->pasien->nik)) {
            $this->notify('danger', 'Gagal', 'Pasien tidak ditemukan atau belum memiliki NIK.');
            return;
        }

        try {
            $api = new PatientController();
            $res = $api->get_patient_id(new Request(['nik' => $this->kunjungan->pasien->nik]));

            if (($res->metadata->code ?? null) == 200) {
                $this->loadKunjungan();
                $this->notify('success', 'Berhasil', 'Patient IHS Number berhasil disinkronkan.');
            } else {
                $this->notify('danger', 'Gagal Sync IHS', $res->metadata->message ?? 'Patient tidak ditemukan di SatuSehat.');
            }
        } catch (\Throwable $e) {
            $this->notify('danger', 'Error', 'Gagal sync Patient IHS: ' . $e->getMessage());
        }
    }

    public function syncCondition(): void
    {
        if (!$this->kunjungan) {
            return;
        }

        if (!$this->kunjungan->pasien?->idpatient) {
            $this->notify('warning', 'Belum Lengkap', 'Patient ID (IHS) belum tersedia.');
            return;
        }

        [$code, $name] = $this->resolvePrimaryDiagnosis($this->kunjungan);
        if (!$code || !$name) {
            $this->notify('warning', 'Diagnosa Kosong', 'Diagnosa primer ICD-10 belum diisi.');
            return;
        }

        try {
            $request = new Request([
                'patient_id' => $this->kunjungan->pasien->idpatient,
                'patient_name' => $this->kunjungan->pasien->nama,
                'encounter_id' => $this->kunjungan->idencounter,
                'code_idc10' => $code,
                'name_icd10' => $name,
            ]);

            $api = new CondititionController();
            $res = $api->conditition_create($request);

            if (($res->metadata->code ?? null) == 200) {
                $this->kunjungan->update(['idconditition' => $res->response->id]);
                $this->loadKunjungan();
                $this->notify('success', 'Berhasil', $res->metadata->message ?? 'Condition berhasil dikirim ke SatuSehat.');
            } else {
                $this->notify('danger', 'Gagal', $res->metadata->message ?? 'Gagal mengirim Condition ke SatuSehat.');
            }
        } catch (\Throwable $e) {
            $this->notify('danger', 'Error', 'Gagal mengirim Condition: ' . $e->getMessage());
        }
    }

    public function syncEncounterIgd(): void
    {
        if (!$this->kunjungan || (string) $this->kunjungan->jeniskunjungan !== '5') {
            return;
        }

        try {
            $status = $this->kunjungan->tgl_pulang ? 'finished' : 'in-progress';
            $result = (new EncounterController())->syncEncounterIgd($this->kunjungan, $status);
            $this->loadKunjungan();
            $this->notify($result['ok'] ? 'success' : 'danger', $result['ok'] ? 'Berhasil' : 'Gagal', $result['message']);
        } catch (\Throwable $e) {
            $this->notify('danger', 'Error', 'Gagal sync Encounter IGD: ' . $e->getMessage());
        }
    }

    public function sendIgdBundle(): void
    {
        if (!$this->kunjungan || (string) $this->kunjungan->jeniskunjungan !== '5') {
            return;
        }

        try {
            $service = new SatusehatIgdBundleService();
            $result = $service->sendBundle($this->kunjungan);
            $this->loadKunjungan();
            $this->notify($result['ok'] ? 'success' : 'danger', $result['ok'] ? 'Berhasil' : 'Gagal', $result['message']);
        } catch (\Throwable $e) {
            $this->notify('danger', 'Error', 'Gagal mengirim Bundle IGD: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $serviceType = $this->resolveServiceType();
        $readiness = $this->buildReadiness();
        $checklist = $this->buildChecklist($serviceType, $readiness['ready']);

        return view('livewire.satusehat.encounter-edit', [
            'serviceType' => $serviceType,
            'readiness' => $readiness,
            'checklist' => $checklist,
        ])->title('Detail Encounter SatuSehat');
    }

    protected function resolveServiceType(): string
    {
        if (!$this->kunjungan) {
            return 'rajal';
        }

        return match ((string) $this->kunjungan->jeniskunjungan) {
            '5' => 'igd',
            '6' => 'ranap',
            default => 'rajal',
        };
    }

    protected function resolveOrganizationId(): ?string
    {
        return PengaturanSatuSehat::first()?->kode ?: Pengaturan::first()?->idorganization;
    }

    protected function buildReadiness(): array
    {
        $orgId = $this->resolveOrganizationId();
        $k = $this->kunjungan;

        $checks = [
            'organization' => [
                'label' => 'Organization ID',
                'ok' => !empty($orgId),
                'value' => $orgId ?: 'Belum diisi di Pengaturan SatuSehat',
            ],
            'patient' => [
                'label' => 'Patient ID (IHS)',
                'ok' => !empty($k?->pasien?->idpatient),
                'value' => $k?->pasien?->idpatient ?: 'Pasien belum sync SatuSehat',
            ],
            'practitioner' => [
                'label' => 'Practitioner ID Dokter',
                'ok' => !empty($k?->dokters?->idpractitioner),
                'value' => $k?->dokters?->idpractitioner ?: 'Dokter belum memiliki idpractitioner',
            ],
            'location' => [
                'label' => 'Location ID Unit',
                'ok' => !empty($k?->units?->idlocation),
                'value' => $k?->units?->idlocation ?: 'Unit belum memiliki idlocation',
            ],
        ];

        return [
            'ready' => collect($checks)->every(fn ($c) => $c['ok']),
            'checks' => $checks,
        ];
    }

    protected function buildChecklist(string $serviceType, bool $isReady): array
    {
        if (!$this->kunjungan) {
            return [];
        }

        if ($serviceType === 'igd') {
            return (new SatusehatIgdBundleService())->getBundleChecklist($this->kunjungan);
        }

        if ($serviceType === 'ranap') {
            return $this->buildRanapChecklist($isReady);
        }

        return $this->buildRajalChecklist($isReady);
    }

    protected function buildRajalChecklist(bool $isReady): array
    {
        $k = $this->kunjungan;
        $a = $k->asesmenrajal;
        $diagList = $k->diagnosas->map(fn ($d) => strtoupper($d->jenis) . ': ' . $d->kode_icd10 . ' - ' . $d->nama_icd10)->toArray();
        if (empty($diagList) && $a?->icd1) {
            $diagList[] = 'Primer: ' . $a->icd1;
        }
        if ($a?->icd2) {
            $diagList[] = 'Sekunder: ' . $a->icd2;
        }

        $vitals = collect([
            $a?->sistole ? "TD: {$a->sistole}/{$a->distole} mmHg" : null,
            $a?->denyut_jantung ? "Nadi: {$a->denyut_jantung} x/m" : null,
            $a?->pernapasan ? "RR: {$a->pernapasan} x/m" : null,
            $a?->suhu ? "Suhu: {$a->suhu} °C" : null,
            $a?->spo2 ? "SpO2: {$a->spo2} %" : null,
            $a?->berat_badan ? "BB: {$a->berat_badan} kg" : null,
            $a?->tinggi_badan ? "TB: {$a->tinggi_badan} cm" : null,
        ])->filter()->implode(' | ');

        $tindakanIcd9 = $k->layanans->filter(fn ($l) => !empty($l->kode_icd9));
        $obatKfa = $k->resepfarmasidetails->filter(fn ($r) => !empty($r->kode_kfa));

        return [
            [
                'no' => 1,
                'resource' => 'Encounter',
                'bagian' => 'Pendaftaran & Poli',
                'judul' => 'Kunjungan Rawat Jalan (AMB)',
                'isi' => 'Kode: ' . $k->kode
                    . ' | Masuk: ' . ($k->tgl_masuk ? Carbon::parse($k->tgl_masuk)->format('d/m/Y H:i') : '-')
                    . ' | Pulang: ' . ($k->tgl_pulang ? Carbon::parse($k->tgl_pulang)->format('d/m/Y H:i') : ($a?->waktu_pulang ? Carbon::parse($a->waktu_pulang)->format('d/m/Y H:i') : 'Belum Pulang')),
                'status' => $isReady ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 2,
                'resource' => 'Condition / AllergyIntolerance',
                'bagian' => 'Perawat / Dokter',
                'judul' => 'Keluhan Utama (SNOMED-CT) & Riwayat Alergi',
                'isi' => collect([
                    $a?->keluhan_utama ? 'Keluhan: ' . Str::limit($a->keluhan_utama, 70) : null,
                    $a?->keluhan_utama_snomed_code ? "SNOMED: {$a->keluhan_utama_snomed_code}" : null,
                    $a?->riwayat_alergi ? 'Alergi: ' . Str::limit($a->riwayat_alergi, 50) : null,
                ])->filter()->implode(' | ') ?: 'Belum diisi',
                'status' => $a?->keluhan_utama ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 3,
                'resource' => 'Observation',
                'bagian' => 'Perawat (Asesmen Rajal)',
                'judul' => 'Tanda Vital, Kesadaran & Antropometri',
                'isi' => $vitals ?: 'Belum diisi',
                'status' => $vitals ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 4,
                'resource' => 'Condition',
                'bagian' => 'Dokter (Asesmen Rajal)',
                'judul' => 'Diagnosis ICD-10' . ($k->idconditition ? " (ID: {$k->idconditition})" : ''),
                'isi' => !empty($diagList) ? implode(' ; ', $diagList) : ($a?->diagnosa_dokter ?: 'Belum diisi'),
                'status' => !empty($diagList) ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 5,
                'resource' => 'Procedure',
                'bagian' => 'Dokter / Poli',
                'judul' => 'Tindakan / Prosedur Medis (ICD-9-CM)',
                'isi' => $tindakanIcd9->isNotEmpty()
                    ? $tindakanIcd9->map(fn ($l) => $l->kode_icd9 . ' - ' . $l->nama)->implode('; ')
                    : ($a?->icd9 ?: ($k->layanans->isNotEmpty() ? $k->layanans->count() . ' layanan ada, belum ada kode ICD-9' : 'Tidak ada tindakan')),
                'status' => ($tindakanIcd9->isNotEmpty() || !empty($a?->icd9)) ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 6,
                'resource' => 'CarePlan / ServiceRequest',
                'bagian' => 'Dokter (Tindak Lanjut)',
                'judul' => 'Rencana Medis, Diet, Edukasi & Kontrol',
                'isi' => collect([
                    $a?->rencana_medis ? 'Rencana: ' . Str::limit($a->rencana_medis, 60) : null,
                    $a?->ada_diet ? 'Diet: ' . ($a->diet_snomed_code ?: $a->diet_instruksi ?: 'Ya') : null,
                    $a?->ada_edukasi ? 'Edukasi: ' . ($a->edukasi_snomed_code ?: 'Ya') : null,
                    $a?->jadwal_kontrol ? 'Kontrol: ' . Carbon::parse($a->jadwal_kontrol)->format('d/m/Y') : null,
                    $a?->cara_pulang ? 'Cara Pulang: ' . $a->cara_pulang : null,
                ])->filter()->implode(' | ') ?: 'Belum diisi',
                'status' => ($a?->rencana_medis || $a?->cara_pulang || $a?->jadwal_kontrol) ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 7,
                'resource' => 'ServiceRequest / DiagnosticReport',
                'bagian' => 'Dokter (Penunjang)',
                'judul' => 'Pemeriksaan Penunjang (Lab & Radiologi)',
                'isi' => $k->penunjangOrders->isNotEmpty()
                    ? $k->penunjangOrders->map(fn ($o) => "[{$o->jenis}] {$o->nama_pemeriksaan}")->implode('; ')
                    : 'Tidak ada order penunjang',
                'status' => $k->penunjangOrders->isNotEmpty() ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 8,
                'resource' => 'MedicationRequest / MedicationDispense',
                'bagian' => 'Farmasi',
                'judul' => 'Resep & Penyerahan Obat (Kode KFA)',
                'isi' => $k->resepfarmasidetails->isNotEmpty()
                    ? $k->resepfarmasidetails->count() . ' item obat (' . $obatKfa->count() . ' punya kode KFA)'
                    : 'Tidak ada resep obat',
                'status' => $obatKfa->isNotEmpty() ? 'ready' : ($k->resepfarmasidetails->isNotEmpty() ? 'missing' : 'empty'),
                'required' => false,
            ],
        ];
    }

    protected function buildRanapChecklist(bool $isReady): array
    {
        $k = $this->kunjungan;
        $asesmen = $k->asesmenranap;
        $resume = $k->resume_ranap;
        $dp = $k->discharge_planning_ranap;
        $latestGrafik = $k->grafik_ranap->sortByDesc('id')->first();

        $diagList = $k->diagnosas->map(fn ($d) => strtoupper($d->jenis) . ': ' . $d->kode_icd10 . ' - ' . $d->nama_icd10)->toArray();
        if (empty($diagList) && $k->diagnosa1) {
            $diagList[] = 'Primer: ' . $k->diagnosa1;
        }
        if ($k->diagnosa_awal) {
            $diagList[] = 'Awal: ' . $k->diagnosa_awal;
        }

        $tindakanIcd9 = $k->layanans->filter(fn ($l) => !empty($l->kode_icd9));
        $obatKfa = $k->resepfarmasidetails->filter(fn ($r) => !empty($r->kode_kfa));

        return [
            [
                'no' => 1,
                'resource' => 'Encounter',
                'bagian' => 'Pendaftaran & Ruangan',
                'judul' => 'Kunjungan Rawat Inap (IMP) & Kamar/Bed',
                'isi' => 'Kode: ' . $k->kode
                    . ' | Bed: ' . ($k->beds?->nomorbed ? $k->beds->namaruang . ' / Bed ' . $k->beds->nomorbed : ($k->bed_id ?: '-'))
                    . ' | Masuk: ' . ($k->tgl_masuk ? Carbon::parse($k->tgl_masuk)->format('d/m/Y H:i') : '-')
                    . ' | Pulang: ' . ($k->tgl_pulang ? Carbon::parse($k->tgl_pulang)->format('d/m/Y H:i') : 'Masih Dirawat'),
                'status' => $isReady ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 2,
                'resource' => 'ClinicalImpression / Condition',
                'bagian' => 'Dokter / Perawat (Asesmen Ranap)',
                'judul' => 'Asesmen Awal Rawat Inap',
                'isi' => $asesmen
                    ? collect([
                        $asesmen->keluhan_utama ?? null ? 'Keluhan: ' . Str::limit($asesmen->keluhan_utama, 60) : null,
                        $asesmen->diagnosa_masuk ?? null ? 'Diag Masuk: ' . Str::limit($asesmen->diagnosa_masuk, 50) : null,
                    ])->filter()->implode(' | ') ?: 'Asesmen awal tersimpan'
                    : 'Belum diisi',
                'status' => $asesmen ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 3,
                'resource' => 'Observation',
                'bagian' => 'Perawat (Grafik Ranap)',
                'judul' => 'Observasi & Grafik Tanda Vital',
                'isi' => $k->grafik_ranap->isNotEmpty()
                    ? $k->grafik_ranap->count() . ' catatan grafik' . ($latestGrafik ? ' (Terakhir TD: ' . ($latestGrafik->tekanan_darah ?? '-') . ', Nadi: ' . ($latestGrafik->nadi ?? '-') . ', Suhu: ' . ($latestGrafik->suhu ?? '-') . ')' : '')
                    : 'Belum ada catatan grafik',
                'status' => $k->grafik_ranap->isNotEmpty() ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 4,
                'resource' => 'ClinicalImpression',
                'bagian' => 'Dokter / Perawat (CPPT)',
                'judul' => 'Catatan Perkembangan Pasien Terintegrasi (CPPT)',
                'isi' => $k->cppt_ranap->isNotEmpty()
                    ? $k->cppt_ranap->count() . ' entri CPPT tercatat'
                    : 'Belum ada entri CPPT',
                'status' => $k->cppt_ranap->isNotEmpty() ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 5,
                'resource' => 'Condition',
                'bagian' => 'Dokter (Diagnosa)',
                'judul' => 'Diagnosis ICD-10' . ($k->idconditition ? " (ID: {$k->idconditition})" : ''),
                'isi' => !empty($diagList) ? implode(' ; ', $diagList) : ($resume?->diagnosis_primer ?: 'Belum diisi'),
                'status' => (!empty($diagList) || !empty($resume?->diagnosis_primer)) ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 6,
                'resource' => 'Procedure',
                'bagian' => 'Dokter / Perawat',
                'judul' => 'Tindakan / Operasi (ICD-9-CM)',
                'isi' => $tindakanIcd9->isNotEmpty()
                    ? $tindakanIcd9->map(fn ($l) => $l->kode_icd9 . ' - ' . $l->nama)->implode('; ')
                    : ($resume?->tindakan_operasi ?: ($k->layanans->isNotEmpty() ? $k->layanans->count() . ' layanan ada, belum ada kode ICD-9' : 'Tidak ada tindakan')),
                'status' => ($tindakanIcd9->isNotEmpty() || !empty($resume?->tindakan_operasi)) ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 7,
                'resource' => 'ServiceRequest / DiagnosticReport',
                'bagian' => 'Dokter (Penunjang)',
                'judul' => 'Pemeriksaan Penunjang (Lab & Radiologi)',
                'isi' => $k->penunjangOrders->isNotEmpty()
                    ? $k->penunjangOrders->map(fn ($o) => "[{$o->jenis}] {$o->nama_pemeriksaan}")->implode('; ')
                    : 'Tidak ada order penunjang',
                'status' => $k->penunjangOrders->isNotEmpty() ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 8,
                'resource' => 'MedicationRequest / MedicationDispense',
                'bagian' => 'Farmasi',
                'judul' => 'Resep & Obat Rawat Inap (Kode KFA)',
                'isi' => $k->resepfarmasidetails->isNotEmpty()
                    ? $k->resepfarmasidetails->count() . ' item obat (' . $obatKfa->count() . ' punya kode KFA)'
                    : 'Tidak ada resep obat',
                'status' => $obatKfa->isNotEmpty() ? 'ready' : ($k->resepfarmasidetails->isNotEmpty() ? 'missing' : 'empty'),
                'required' => false,
            ],
            [
                'no' => 9,
                'resource' => 'Composition / Encounter (Discharge)',
                'bagian' => 'Dokter & Perawat (Pemulangan)',
                'judul' => 'Resume Medis & Discharge Planning Ranap',
                'isi' => collect([
                    $resume?->kondisi_pulang ? 'Kondisi: ' . $resume->kondisi_pulang : null,
                    $resume?->cara_pulang ? 'Cara Pulang: ' . $resume->cara_pulang : null,
                    $dp ? 'Discharge Planning: Tersedia' : null,
                ])->filter()->implode(' | ') ?: 'Belum diisi',
                'status' => ($resume || $dp) ? 'ready' : 'empty',
                'required' => false,
            ],
        ];
    }

    protected function resolvePrimaryDiagnosis(Kunjungan $kunjungan): array
    {
        $icdText = $kunjungan->asesmenrajal?->icd1;
        if ($icdText && str_contains($icdText, ' - ')) {
            $parts = explode(' - ', $icdText, 2);
            return [trim($parts[0]), trim($parts[1])];
        }

        $firstDiag = $kunjungan->diagnosas->first();
        if ($firstDiag && $firstDiag->kode_icd10 && $firstDiag->nama_icd10) {
            return [trim($firstDiag->kode_icd10), trim($firstDiag->nama_icd10)];
        }

        if ($kunjungan->diagnosa1 && str_contains($kunjungan->diagnosa1, ' - ')) {
            $parts = explode(' - ', $kunjungan->diagnosa1, 2);
            return [trim($parts[0]), trim($parts[1])];
        }

        return [null, null];
    }

    protected function notify(string $type, string $title, string $message): void
    {
        flash($message, $type);
        $this->dispatch('app-notify', type: $type, title: $title, message: $message);
    }
}
