<?php

namespace App\Services;

use App\Http\Controllers\SatuSehatController;
use App\Models\Kunjungan;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\SatusehatLog;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SatusehatIgdBundleService
{
    public function getOrganizationId(): ?string
    {
        return PengaturanSatuSehat::first()?->kode ?: Pengaturan::first()?->idorganization;
    }

    public function checkReadiness(Kunjungan $kunjungan): array
    {
        $kunjungan->loadMissing([
            'pasien', 'dokters', 'units', 'triaseigd', 'asesmenigd',
            'asesmenkeperawatanigd', 'dischargeplanningigd', 'diagnosas',
            'lokasiHistories', 'penunjangOrders', 'layanans',
            'resepfarmasi', 'resepfarmasidetails',
        ]);

        $orgId = $this->getOrganizationId();
        $checks = [
            'organization' => [
                'label' => 'Organization ID',
                'ok' => !empty($orgId),
                'value' => $orgId ?: 'Belum diisi di Pengaturan SatuSehat',
            ],
            'patient' => [
                'label' => 'Patient ID',
                'ok' => !empty($kunjungan->pasien?->idpatient),
                'value' => $kunjungan->pasien?->idpatient ?: 'Pasien belum sync SatuSehat',
            ],
            'practitioner' => [
                'label' => 'Practitioner ID Dokter',
                'ok' => !empty($kunjungan->dokters?->idpractitioner),
                'value' => $kunjungan->dokters?->idpractitioner ?: 'Dokter belum punya idpractitioner',
            ],
            'location' => [
                'label' => 'Location ID Unit IGD',
                'ok' => !empty($kunjungan->units?->idlocation),
                'value' => $kunjungan->units?->idlocation ?: 'Unit belum punya idlocation',
            ],
        ];

        $ready = collect($checks)->every(fn ($c) => $c['ok']);

        return [
            'ready' => $ready,
            'checks' => $checks,
        ];
    }

    /**
     * Ringkasan isi setiap komponen Bundle IGD dari data SIMRS (Pendaftaran, Perawat, Dokter, Farmasi).
     */
    public function getBundleChecklist(Kunjungan $kunjungan): array
    {
        $kunjungan->loadMissing([
            'pasien', 'dokters', 'units', 'triaseigd', 'asesmenigd',
            'asesmenkeperawatanigd', 'dischargeplanningigd', 'diagnosas',
            'lokasiHistories', 'penunjangOrders', 'layanans',
            'resepfarmasi', 'resepfarmasidetails',
        ]);

        $triase = $kunjungan->triaseigd;
        $asesmen = $kunjungan->asesmenigd;
        $askep = $kunjungan->asesmenkeperawatanigd;
        $dp = $kunjungan->dischargeplanningigd;

        $diagList = $kunjungan->diagnosas->map(fn ($d) => strtoupper($d->jenis) . ': ' . $d->kode_icd10 . ' - ' . $d->nama_icd10)->toArray();
        $vitalSummary = collect([
            $triase?->sistole ? "TD: {$triase->sistole}/{$triase->diastole} mmHg" : ($asesmen?->tekanan_darah ? "TD: {$asesmen->tekanan_darah}" : null),
            ($triase?->nadi ?? $asesmen?->nadi) ? 'Nadi: ' . ($triase?->nadi ?? $asesmen?->nadi) . ' x/m' : null,
            ($triase?->pernafasan ?? $asesmen?->pernafasan) ? 'RR: ' . ($triase?->pernafasan ?? $asesmen?->pernafasan) . ' x/m' : null,
            ($triase?->suhu ?? $asesmen?->suhu) ? 'Suhu: ' . ($triase?->suhu ?? $asesmen?->suhu) . ' °C' : null,
            ($triase?->gcs_e ?? $asesmen?->gcs_e) ? 'GCS: E' . ($triase?->gcs_e ?? $asesmen?->gcs_e) . ' V' . ($triase?->gcs_v ?? $asesmen?->gcs_v) . ' M' . ($triase?->gcs_m ?? $asesmen?->gcs_m) : null,
        ])->filter()->implode(' | ');

        $tindakanIcd9 = $kunjungan->layanans->filter(fn ($l) => !empty($l->kode_icd9));
        $obatKfa = $kunjungan->resepfarmasidetails->filter(fn ($r) => !empty($r->kode_kfa));

        $readiness = $this->checkReadiness($kunjungan);

        return [
            [
                'no' => 1,
                'resource' => 'Encounter',
                'bagian' => 'Pendaftaran & Pemulangan',
                'judul' => 'Kunjungan IGD (EMER), Lokasi & Status History',
                'isi' => 'Kode: ' . $kunjungan->kode
                    . ' | Masuk: ' . ($kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('d/m/Y H:i') : '-')
                    . ' | Pulang: ' . ($kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->format('d/m/Y H:i') : 'Belum Pulang')
                    . ' | Riwayat Lokasi: ' . $kunjungan->lokasiHistories->count() . ' titik',
                'status' => $readiness['ready'] ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 2,
                'resource' => 'Condition',
                'bagian' => 'Dokter (Asesmen)',
                'judul' => 'Diagnosis Awal, Kerja & Banding (ICD-10)',
                'isi' => !empty($diagList) ? implode(' ; ', $diagList) : ($asesmen?->diagnosa_kerja ? 'Teks: ' . $asesmen->diagnosa_kerja . ' (belum ada kode ICD-10 terstruktur)' : 'Belum diisi'),
                'status' => !empty($diagList) ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 3,
                'resource' => 'Observation',
                'bagian' => 'Perawat / Triase',
                'judul' => 'Kesadaran (GCS) & Tanda Vital (TD, Nadi, RR, Suhu)',
                'isi' => $vitalSummary ?: 'Belum diisi',
                'status' => $vitalSummary ? 'ready' : 'missing',
                'required' => true,
            ],
            [
                'no' => 4,
                'resource' => 'Observation',
                'bagian' => 'Perawat (Keperawatan)',
                'judul' => 'Kajian Risiko Jatuh',
                'isi' => $askep?->risiko_jatuh['kesimpulan'] ?? 'Belum diisi',
                'status' => !empty($askep?->risiko_jatuh['kesimpulan']) ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 5,
                'resource' => 'CarePlan',
                'bagian' => 'Dokter (Asesmen)',
                'judul' => 'Rencana Rawat & Instruksi Medik/Keperawatan',
                'isi' => collect([
                    $asesmen?->rencana_asuhan ? 'Rencana: ' . Str::limit($asesmen->rencana_asuhan, 80) : null,
                    $asesmen?->instruksi ? 'Instruksi: ' . Str::limit($asesmen->instruksi, 80) : null,
                ])->filter()->implode(' | ') ?: 'Belum diisi',
                'status' => ($asesmen?->rencana_asuhan || $asesmen?->instruksi) ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 6,
                'resource' => 'Procedure',
                'bagian' => 'Dokter / Perawat',
                'judul' => 'Tindakan / Prosedur Medis (ICD-9-CM)',
                'isi' => $tindakanIcd9->isNotEmpty()
                    ? $tindakanIcd9->map(fn ($l) => $l->kode_icd9 . ' - ' . $l->nama)->implode('; ')
                    : ($kunjungan->layanans->isNotEmpty() ? $kunjungan->layanans->count() . ' layanan ada, belum ada kode ICD-9' : 'Tidak ada tindakan'),
                'status' => $tindakanIcd9->isNotEmpty() ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 7,
                'resource' => 'ServiceRequest / Observation / DiagnosticReport',
                'bagian' => 'Dokter (Penunjang)',
                'judul' => 'Pemeriksaan Penunjang (Lab & Radiologi)',
                'isi' => $kunjungan->penunjangOrders->isNotEmpty()
                    ? $kunjungan->penunjangOrders->map(fn ($o) => "[{$o->jenis}] {$o->nama_pemeriksaan}" . ($o->nilai_hasil ? " = {$o->nilai_hasil}" : ''))->implode('; ')
                    : 'Tidak ada order penunjang',
                'status' => $kunjungan->penunjangOrders->isNotEmpty() ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 8,
                'resource' => 'Medication / MedicationRequest / MedicationDispense',
                'bagian' => 'Farmasi',
                'judul' => 'Obat & Pengeluaran Obat (Kode KFA)',
                'isi' => $obatKfa->isNotEmpty()
                    ? $obatKfa->map(fn ($r) => "{$r->nama} (KFA: {$r->kode_kfa}, Qty: {$r->jumlah})")->implode('; ')
                    : ($kunjungan->resepfarmasidetails->isNotEmpty() ? $kunjungan->resepfarmasidetails->count() . ' obat ada, belum ada kode KFA' : 'Tidak ada obat'),
                'status' => $obatKfa->isNotEmpty() ? 'ready' : 'empty',
                'required' => false,
            ],
            [
                'no' => 9,
                'resource' => 'Observation & CarePlan',
                'bagian' => 'Discharge Planning',
                'judul' => 'Kriteria & Perencanaan Pemulangan Pasien',
                'isi' => collect([
                    $dp?->kriteria_pemulangan ? 'Kriteria: ' . $dp->kriteria_pemulangan : null,
                    $dp?->lanjutan_perawatan ? 'Rencana: ' . Str::limit($dp->lanjutan_perawatan, 80) : null,
                    $dp?->kontrol_tanggal ? 'Kontrol: ' . $dp->kontrol_tanggal->format('d/m/Y') . ' ' . ($dp->kontrol_unit ?? '') : null,
                ])->filter()->implode(' | ') ?: 'Belum diisi',
                'status' => $dp ? 'ready' : 'empty',
                'required' => false,
            ],
        ];
    }

    public function buildBundle(Kunjungan $kunjungan): array
    {
        $kunjungan->loadMissing([
            'pasien', 'dokters', 'units', 'triaseigd', 'asesmenigd',
            'asesmenkeperawatanigd', 'dischargeplanningigd', 'diagnosas',
            'lokasiHistories', 'penunjangOrders', 'layanans',
            'resepfarmasi', 'resepfarmasidetails',
        ]);

        $orgId = $this->getOrganizationId() ?? '{{Org_id}}';
        $patientId = $kunjungan->pasien?->idpatient ?? '{{Patient_id}}';
        $patientName = $kunjungan->nama;
        $practitionerId = $kunjungan->dokters?->idpractitioner ?? '{{Practitioner_id}}';
        $practitionerName = $kunjungan->dokters?->nama ?? 'Dokter IGD';
        $locationId = $kunjungan->units?->idlocation ?? '{{Location_id}}';
        $locationName = $kunjungan->units?->nama ?? 'Instalasi Gawat Darurat';

        $startIso = Carbon::parse($kunjungan->tgl_masuk)->toIso8601String();
        $endIso = $kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->toIso8601String() : null;

        $entries = [];
        $encounterUuid = Str::uuid()->toString();
        $encounterRef = $kunjungan->idencounter
            ? 'Encounter/' . $kunjungan->idencounter
            : 'urn:uuid:' . $encounterUuid;

        // Siapkan Condition (Diagnosis Awal, Kerja, Banding) lebih dulu agar bisa direferensikan di Encounter.diagnosis
        $conditionEntries = [];
        $encounterDiagnoses = [];
        $firstConditionRef = null;
        foreach ($kunjungan->diagnosas as $diag) {
            if (empty($diag->kode_icd10)) {
                continue;
            }
            $condUuid = 'urn:uuid:' . Str::uuid()->toString();
            $firstConditionRef ??= $condUuid;
            $verCode = $diag->verification_status ?: ($diag->jenis === 'banding' ? 'differential' : ($diag->jenis === 'kerja' ? 'provisional' : 'confirmed'));

            $condResource = [
                'resourceType' => 'Condition',
                'clinicalStatus' => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                        'code' => 'active',
                        'display' => 'Active',
                    ]],
                ],
                'category' => [[
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/condition-category',
                        'code' => 'encounter-diagnosis',
                        'display' => 'Encounter Diagnosis',
                    ]],
                ]],
                'verificationStatus' => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/condition-ver-status',
                        'code' => $verCode,
                    ]],
                ],
                'code' => [
                    'coding' => [[
                        'system' => 'http://hl7.org/fhir/sid/icd-10',
                        'code' => $diag->kode_icd10,
                        'display' => $diag->nama_icd10 ?: $diag->kode_icd10,
                    ]],
                ],
                'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                'encounter' => ['reference' => $encounterRef],
                'onsetDateTime' => $startIso,
                'recordedDate' => $startIso,
            ];

            $conditionEntries[] = [
                'fullUrl' => $condUuid,
                'resource' => $condResource,
                'request' => ['method' => 'POST', 'url' => 'Condition'],
            ];

            $useCode = $diag->jenis === 'awal' ? 'AD' : ($diag->jenis === 'kerja' ? 'DD' : 'CM');
            $useDisplay = $diag->jenis === 'awal' ? 'Admission diagnosis' : ($diag->jenis === 'kerja' ? 'Discharge diagnosis' : 'Comorbidity diagnosis');
            $encounterDiagnoses[] = [
                'condition' => ['reference' => $condUuid, 'display' => $diag->nama_icd10 ?: $diag->kode_icd10],
                'use' => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                        'code' => $useCode,
                        'display' => $useDisplay,
                    ]],
                ],
            ];
        }

        // 1. Encounter (class EMER + ServiceClass extension + diagnosis + statusHistory + hospitalization)
        $serviceClassExt = [[
            'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/ServiceClass',
            'extension' => [
                [
                    'url' => 'value',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system' => 'http://terminology.kemkes.go.id/CodeSystem/locationServiceClass-Outpatient',
                            'code' => 'reguler',
                            'display' => 'Kelas Reguler',
                        ]],
                    ],
                ],
                [
                    'url' => 'upgradeClassIndicator',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system' => 'http://terminology.kemkes.go.id/CodeSystem/locationUpgradeClass',
                            'code' => 'kelas-tetap',
                            'display' => 'Kelas Tetap Perawatan',
                        ]],
                    ],
                ],
            ],
        ]];

        $locations = [];
        $statusHistory = [];
        foreach ($kunjungan->lokasiHistories as $hist) {
            if ($hist->id_location) {
                $loc = [
                    'location' => ['reference' => 'Location/' . $hist->id_location, 'display' => $hist->nama_lokasi],
                    'period' => ['start' => Carbon::parse($hist->waktu_mulai)->toIso8601String()],
                    'extension' => $serviceClassExt,
                ];
                if ($hist->waktu_selesai) {
                    $loc['period']['end'] = Carbon::parse($hist->waktu_selesai)->toIso8601String();
                }
                $locations[] = $loc;
            }
            $stStart = Carbon::parse($hist->waktu_mulai)->toIso8601String();
            $st = [
                'status' => $hist->status_encounter,
                'period' => [
                    'start' => $stStart,
                    'end' => $hist->waktu_selesai
                        ? Carbon::parse($hist->waktu_selesai)->toIso8601String()
                        : ($endIso ?: $stStart),
                ],
            ];
            $statusHistory[] = $st;
        }
        if (empty($locations)) {
            $locations[] = [
                'location' => ['reference' => 'Location/' . $locationId, 'display' => $locationName],
                'period' => array_filter(['start' => $startIso, 'end' => $endIso]),
                'extension' => $serviceClassExt,
            ];
        }
        if (empty($statusHistory)) {
            $statusHistory[] = [
                'status' => $endIso ? 'finished' : 'in-progress',
                'period' => [
                    'start' => $startIso,
                    'end' => $endIso ?: $startIso,
                ],
            ];
        }

        $encounterResource = [
            'resourceType' => 'Encounter',
            'identifier' => [[
                'system' => 'http://sys-ids.kemkes.go.id/encounter/' . $orgId,
                'value' => $kunjungan->kode,
            ]],
            'status' => $endIso ? 'finished' : 'in-progress',
            'class' => [
                'system' => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                'code' => 'EMER',
                'display' => 'emergency',
            ],
            'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
            'participant' => [[
                'type' => [[
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                        'code' => 'ATND',
                        'display' => 'attender',
                    ]],
                ]],
                'individual' => ['reference' => 'Practitioner/' . $practitionerId, 'display' => $practitionerName],
            ]],
            'period' => array_filter(['start' => $startIso, 'end' => $endIso]),
            'location' => $locations,
            'statusHistory' => $statusHistory,
            'serviceProvider' => ['reference' => 'Organization/' . $orgId],
        ];
        if (!empty($encounterDiagnoses)) {
            $encounterResource['diagnosis'] = $encounterDiagnoses;
        }

        $dischargeDisposition = match ((string) $kunjungan->status_pulang) {
            '1' => ['code' => 'home', 'display' => 'Home'],
            '2' => ['code' => 'other-hcf', 'display' => 'Other healthcare facility'],
            '3' => ['code' => 'aadvice', 'display' => 'Left against advice'],
            '4' => ['code' => 'exp', 'display' => 'Expired'],
            '5' => ['code' => 'oth', 'display' => 'Other'],
            '6' => ['code' => 'hosp', 'display' => 'Alternative inpatient care'],
            default => null,
        };
        if ($endIso && $dischargeDisposition) {
            $encounterResource['hospitalization'] = [
                'dischargeDisposition' => array_filter([
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/discharge-disposition',
                        'code' => $dischargeDisposition['code'],
                        'display' => $dischargeDisposition['display'],
                    ]],
                    'text' => $kunjungan->alasan_pulang,
                ]),
            ];
        }

        if ($kunjungan->idencounter) {
            $encounterResource['id'] = $kunjungan->idencounter;
            $entries[] = [
                'fullUrl' => $encounterRef,
                'resource' => $encounterResource,
                'request' => ['method' => 'PUT', 'url' => 'Encounter/' . $kunjungan->idencounter],
            ];
        } else {
            $entries[] = [
                'fullUrl' => $encounterRef,
                'resource' => $encounterResource,
                'request' => ['method' => 'POST', 'url' => 'Encounter'],
            ];
        }

        // 2. Masukkan Condition entries
        foreach ($conditionEntries as $ce) {
            $entries[] = $ce;
        }

        // 3. Procedure - Tindakan ICD-9-CM
        foreach ($kunjungan->layanans as $lay) {
            if (empty($lay->kode_icd9)) {
                continue;
            }
            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'Procedure',
                    'status' => 'completed',
                    'category' => [
                        'coding' => [[
                            'system' => 'http://snomed.info/sct',
                            'code' => '373110003',
                            'display' => 'Emergency procedure',
                        ]],
                    ],
                    'code' => [
                        'coding' => [[
                            'system' => 'http://hl7.org/fhir/sid/icd-9-cm',
                            'code' => $lay->kode_icd9,
                            'display' => $lay->nama,
                        ]],
                    ],
                    'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'performedPeriod' => [
                        'start' => $lay->waktu_mulai ? Carbon::parse($lay->waktu_mulai)->toIso8601String() : $startIso,
                        'end' => $lay->waktu_selesai ? Carbon::parse($lay->waktu_selesai)->toIso8601String() : ($endIso ?? $startIso),
                    ],
                    'performer' => [['actor' => ['reference' => 'Practitioner/' . $practitionerId, 'display' => $practitionerName]]],
                ],
                'request' => ['method' => 'POST', 'url' => 'Procedure'],
            ];
        }

        // 4. Observation - Vital Signs
        $triase = $kunjungan->triaseigd;
        $asesmen = $kunjungan->asesmenigd;
        $vitals = [
            ['val' => $triase?->sistole ?? $asesmen?->sistole, 'code' => '8480-6', 'display' => 'Systolic blood pressure', 'unit' => 'mm[Hg]'],
            ['val' => $triase?->diastole ?? $asesmen?->diastole, 'code' => '8462-4', 'display' => 'Diastolic blood pressure', 'unit' => 'mm[Hg]'],
            ['val' => $triase?->nadi ?? $asesmen?->nadi, 'code' => '8867-4', 'display' => 'Heart rate', 'unit' => '/min'],
            ['val' => $triase?->pernafasan ?? $asesmen?->pernafasan, 'code' => '9279-1', 'display' => 'Respiratory rate', 'unit' => '/min'],
            ['val' => $triase?->suhu ?? $asesmen?->suhu, 'code' => '8310-5', 'display' => 'Body temperature', 'unit' => 'Cel'],
        ];
        foreach ($vitals as $v) {
            if (!is_numeric($v['val'])) {
                continue;
            }
            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'Observation',
                    'status' => 'final',
                    'category' => [[
                        'coding' => [[
                            'system' => 'http://terminology.hl7.org/CodeSystem/observation-category',
                            'code' => 'vital-signs',
                            'display' => 'Vital Signs',
                        ]],
                    ]],
                    'code' => ['coding' => [['system' => 'http://loinc.org', 'code' => $v['code'], 'display' => $v['display']]]],
                    'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                    'performer' => [['reference' => 'Practitioner/' . $practitionerId]],
                    'encounter' => ['reference' => $encounterRef],
                    'effectiveDateTime' => $startIso,
                    'issued' => $startIso,
                    'valueQuantity' => [
                        'value' => (float) $v['val'],
                        'unit' => $v['unit'],
                        'system' => 'http://unitsofmeasure.org',
                        'code' => $v['unit'],
                    ],
                ],
                'request' => ['method' => 'POST', 'url' => 'Observation'],
            ];
        }

        // 5. CarePlan - Rencana Rawat & Instruksi Medik/Keperawatan
        if ($asesmen?->rencana_asuhan) {
            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'CarePlan',
                    'title' => 'Rencana Rawat',
                    'status' => 'active',
                    'category' => [['coding' => [['system' => 'http://snomed.info/sct', 'code' => '702779007', 'display' => 'Emergency health care plan agreed']]]],
                    'intent' => 'plan',
                    'description' => $asesmen->rencana_asuhan,
                    'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'created' => $startIso,
                    'author' => ['reference' => 'Practitioner/' . $practitionerId],
                ],
                'request' => ['method' => 'POST', 'url' => 'CarePlan'],
            ];
        }
        if ($asesmen?->instruksi) {
            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'CarePlan',
                    'title' => 'Instruksi Medik dan Keperawatan',
                    'status' => 'active',
                    'category' => [['coding' => [['system' => 'http://snomed.info/sct', 'code' => '702779007', 'display' => 'Emergency health care plan agreed']]]],
                    'intent' => 'plan',
                    'description' => $asesmen->instruksi,
                    'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'created' => $startIso,
                    'author' => ['reference' => 'Practitioner/' . $practitionerId],
                ],
                'request' => ['method' => 'POST', 'url' => 'CarePlan'],
            ];
        }

        // 6. ServiceRequest + Observation + DiagnosticReport - Penunjang Lab / Rad
        foreach ($kunjungan->penunjangOrders as $ord) {
            $srRef = 'urn:uuid:' . Str::uuid()->toString();
            $loincCode = $ord->kode_loinc ?: ($ord->jenis === 'LAB' ? '58410-2' : '36643-5');
            $ordTime = $ord->waktu_permintaan ? Carbon::parse($ord->waktu_permintaan)->toIso8601String() : $startIso;

            $entries[] = [
                'fullUrl' => $srRef,
                'resource' => [
                    'resourceType' => 'ServiceRequest',
                    'identifier' => [['system' => 'http://sys-ids.kemkes.go.id/servicerequest/' . $orgId, 'value' => $ord->no_permintaan ?? ('SR-' . $ord->id)]],
                    'status' => 'active',
                    'intent' => 'original-order',
                    'priority' => $ord->prioritas === 'urgent' ? 'stat' : 'routine',
                    'category' => [[
                        'coding' => [[
                            'system' => 'http://snomed.info/sct',
                            'code' => $ord->jenis === 'LAB' ? '108252007' : '363679005',
                            'display' => $ord->jenis === 'LAB' ? 'Laboratory procedure' : 'Imaging',
                        ]],
                    ]],
                    'code' => ['coding' => [['system' => 'http://loinc.org', 'code' => $loincCode, 'display' => $ord->nama_pemeriksaan]]],
                    'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'occurrenceDateTime' => $ordTime,
                    'authoredOn' => $ordTime,
                    'requester' => ['reference' => 'Practitioner/' . $practitionerId, 'display' => $practitionerName],
                ],
                'request' => ['method' => 'POST', 'url' => 'ServiceRequest'],
            ];

            if (!empty($ord->nilai_hasil)) {
                $obsRef = 'urn:uuid:' . Str::uuid()->toString();
                $entries[] = [
                    'fullUrl' => $obsRef,
                    'resource' => [
                        'resourceType' => 'Observation',
                        'status' => 'final',
                        'category' => [[
                            'coding' => [[
                                'system' => 'http://terminology.hl7.org/CodeSystem/observation-category',
                                'code' => $ord->jenis === 'LAB' ? 'laboratory' : 'imaging',
                                'display' => $ord->jenis === 'LAB' ? 'Laboratory' : 'Imaging',
                            ]],
                        ]],
                        'code' => ['coding' => [['system' => 'http://loinc.org', 'code' => $loincCode, 'display' => $ord->nama_pemeriksaan]]],
                        'subject' => ['reference' => 'Patient/' . $patientId],
                        'encounter' => ['reference' => $encounterRef],
                        'effectiveDateTime' => $ord->waktu_hasil ? Carbon::parse($ord->waktu_hasil)->toIso8601String() : $ordTime,
                        'issued' => $ord->waktu_hasil ? Carbon::parse($ord->waktu_hasil)->toIso8601String() : $ordTime,
                        'performer' => [['reference' => 'Practitioner/' . $practitionerId], ['reference' => 'Organization/' . $orgId]],
                        'basedOn' => [['reference' => $srRef]],
                        'valueString' => $ord->nilai_hasil . ($ord->interpretasi ? ' (' . $ord->interpretasi . ')' : ''),
                    ],
                    'request' => ['method' => 'POST', 'url' => 'Observation'],
                ];

                $entries[] = [
                    'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                    'resource' => [
                        'resourceType' => 'DiagnosticReport',
                        'status' => 'final',
                        'category' => [[
                            'coding' => [[
                                'system' => 'http://terminology.hl7.org/CodeSystem/v2-0074',
                                'code' => $ord->jenis === 'LAB' ? 'LAB' : 'RAD',
                            ]],
                        ]],
                        'code' => ['coding' => [['system' => 'http://loinc.org', 'code' => $loincCode, 'display' => $ord->nama_pemeriksaan]]],
                        'subject' => ['reference' => 'Patient/' . $patientId],
                        'encounter' => ['reference' => $encounterRef],
                        'effectiveDateTime' => $ord->waktu_hasil ? Carbon::parse($ord->waktu_hasil)->toIso8601String() : $ordTime,
                        'issued' => $ord->waktu_hasil ? Carbon::parse($ord->waktu_hasil)->toIso8601String() : $ordTime,
                        'performer' => [['reference' => 'Practitioner/' . $practitionerId], ['reference' => 'Organization/' . $orgId]],
                        'result' => [['reference' => $obsRef]],
                        'basedOn' => [['reference' => $srRef]],
                        'conclusion' => $ord->interpretasi ?: $ord->nilai_hasil,
                    ],
                    'request' => ['method' => 'POST', 'url' => 'DiagnosticReport'],
                ];
            }
        }

        // 7. Medication + MedicationRequest + MedicationDispense (Obat dengan kode_kfa)
        foreach ($kunjungan->resepfarmasidetails as $rf) {
            if (empty($rf->kode_kfa)) {
                continue;
            }
            $medRef = 'urn:uuid:' . Str::uuid()->toString();
            $entries[] = [
                'fullUrl' => $medRef,
                'resource' => [
                    'resourceType' => 'Medication',
                    'meta' => ['profile' => ['https://fhir.kemkes.go.id/r4/StructureDefinition/Medication']],
                    'identifier' => [['system' => 'http://sys-ids.kemkes.go.id/medication/' . $orgId, 'use' => 'official', 'value' => $rf->koderesep . '-' . $rf->id]],
                    'code' => ['coding' => [['system' => 'http://sys-ids.kemkes.go.id/kfa', 'code' => $rf->kode_kfa, 'display' => $rf->nama]]],
                    'status' => 'active',
                ],
                'request' => ['method' => 'POST', 'url' => 'Medication'],
            ];

            $medReqRef = 'urn:uuid:' . Str::uuid()->toString();
            $entries[] = [
                'fullUrl' => $medReqRef,
                'resource' => [
                    'resourceType' => 'MedicationRequest',
                    'identifier' => [
                        ['system' => 'http://sys-ids.kemkes.go.id/prescription/' . $orgId, 'use' => 'official', 'value' => $rf->koderesep],
                        ['system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $orgId, 'use' => 'official', 'value' => $rf->koderesep . '-' . $rf->id],
                    ],
                    'status' => 'completed',
                    'intent' => 'order',
                    'category' => [['coding' => [['system' => 'http://terminology.hl7.org/CodeSystem/medicationrequest-category', 'code' => 'outpatient', 'display' => 'Outpatient']]]],
                    'medicationReference' => ['reference' => $medRef, 'display' => $rf->nama],
                    'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'authoredOn' => $startIso,
                    'requester' => ['reference' => 'Practitioner/' . $practitionerId, 'display' => $practitionerName],
                ],
                'request' => ['method' => 'POST', 'url' => 'MedicationRequest'],
            ];

            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'MedicationDispense',
                    'identifier' => [
                        ['system' => 'http://sys-ids.kemkes.go.id/prescription/' . $orgId, 'use' => 'official', 'value' => $rf->koderesep . '-D'],
                        ['system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $orgId, 'use' => 'official', 'value' => $rf->koderesep . '-D' . $rf->id],
                    ],
                    'status' => 'completed',
                    'category' => ['coding' => [['system' => 'http://terminology.hl7.org/CodeSystem/medicationdispense-category', 'code' => 'outpatient', 'display' => 'Outpatient']]],
                    'medicationReference' => ['reference' => $medRef, 'display' => $rf->nama],
                    'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                    'context' => ['reference' => $encounterRef],
                    'performer' => [['actor' => ['reference' => 'Practitioner/' . $practitionerId, 'display' => $practitionerName]]],
                    'authorizingPrescription' => [['reference' => $medReqRef]],
                    'quantity' => ['value' => (float) $rf->jumlah],
                    'whenPrepared' => $endIso ?? $startIso,
                    'whenHandedOver' => $endIso ?? $startIso,
                ],
                'request' => ['method' => 'POST', 'url' => 'MedicationDispense'],
            ];
        }

        // 8. Observation & CarePlan - Perencanaan Pemulangan Pasien
        $dp = $kunjungan->dischargeplanningigd;
        if ($dp?->kriteria_pemulangan) {
            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'Observation',
                    'status' => 'final',
                    'category' => [['coding' => [['system' => 'http://terminology.hl7.org/CodeSystem/observation-category', 'code' => 'survey', 'display' => 'Survey']]]],
                    'code' => ['coding' => [['system' => 'http://terminology.kemkes.go.id/CodeSystem/clinical-term', 'code' => 'OC000055', 'display' => 'Kriteria Pasien yang dilakukan Rencana Pemulangan']]],
                    'subject' => ['reference' => 'Patient/' . $patientId],
                    'encounter' => ['reference' => $encounterRef],
                    'effectiveDateTime' => $endIso ?? $startIso,
                    'issued' => $endIso ?? $startIso,
                    'performer' => [['reference' => 'Practitioner/' . $practitionerId]],
                    'valueString' => $dp->kriteria_pemulangan,
                ],
                'request' => ['method' => 'POST', 'url' => 'Observation'],
            ];
        }
        if ($dp?->lanjutan_perawatan) {
            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'CarePlan',
                    'title' => 'Perencanaan Pemulangan Pasien',
                    'status' => 'active',
                    'category' => [['coding' => [['system' => 'http://snomed.info/sct', 'code' => '736372004', 'display' => 'Discharge care plan']]]],
                    'intent' => 'plan',
                    'description' => $dp->lanjutan_perawatan,
                    'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'created' => $endIso ?? $startIso,
                    'author' => ['reference' => 'Practitioner/' . $practitionerId],
                ],
                'request' => ['method' => 'POST', 'url' => 'CarePlan'],
            ];
        }

        return [
            'resourceType' => 'Bundle',
            'type' => 'transaction',
            'entry' => $entries,
        ];
    }

    public function sendBundle(Kunjungan $kunjungan): array
    {
        $readiness = $this->checkReadiness($kunjungan);
        if (!$readiness['ready']) {
            return [
                'ok' => false,
                'message' => 'Data ID SatuSehat belum lengkap. Lengkapi Organization / Patient / Practitioner / Location terlebih dahulu.',
            ];
        }

        $bundle = $this->buildBundle($kunjungan);
        $client = new SatuSehatController();
        $response = $client->sendSatuSehatRequest('POST', '', $bundle);
        $res = $response->json();

        $success = $response->successful() && (($res['resourceType'] ?? null) === 'Bundle');
        $errorMessage = null;
        if (!$success) {
            $errorMessage = $res['issue'][0]['diagnostics'] ?? $res['fault']['faultstring'] ?? $response->body();
        }

        SatusehatLog::create([
            'kunjungan_id' => $kunjungan->id,
            'kodekunjungan' => $kunjungan->kode,
            'resource_type' => 'Bundle',
            'local_table' => 'kunjungans',
            'local_id' => $kunjungan->id,
            'satusehat_id' => $res['id'] ?? null,
            'method' => 'POST',
            'status' => $success ? 'success' : 'failed',
            'request_payload' => json_encode($bundle),
            'response_payload' => json_encode($res),
            'error_message' => $errorMessage,
            'synced_at' => $success ? now() : null,
        ]);

        if ($success && empty($kunjungan->idencounter) && !empty($res['entry'][0]['response']['location'])) {
            $loc = $res['entry'][0]['response']['location'];
            if (preg_match('/Encounter\/([^\/]+)/', $loc, $m)) {
                $kunjungan->update(['idencounter' => $m[1]]);
            }
        }

        return [
            'ok' => $success,
            'total_entries' => count($bundle['entry']),
            'message' => $success
                ? 'Bundle Pelayanan IGD berhasil dikirim ke SatuSehat (' . count($bundle['entry']) . ' resource).'
                : ('Gagal kirim Bundle SatuSehat: ' . ($errorMessage ?: 'Unknown error')),
        ];
    }
}
