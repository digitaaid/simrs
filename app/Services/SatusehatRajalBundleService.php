<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Controllers\SatuSehatController;
use App\Models\Kunjungan;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\SatusehatLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SatusehatRajalBundleService
{
    public function getOrganizationId(): ?string
    {
        return PengaturanSatuSehat::first()?->kode ?: Pengaturan::first()?->idorganization;
    }

    public function checkReadiness(Kunjungan $kunjungan): array
    {
        $kunjungan->loadMissing([
            'pasien',
            'dokters',
            'units',
            'asesmenrajal',
            'diagnosas',
            'layanans',
            'penunjangOrders',
            'resepfarmasi',
            'resepfarmasidetails',
        ]);

        $orgId = $this->getOrganizationId();
        $checks = [
            'organization' => [
                'label' => 'Organization ID',
                'ok' => ! empty($orgId),
                'value' => $orgId ?: 'Belum diisi di Pengaturan SatuSehat',
            ],
            'patient' => [
                'label' => 'Patient ID (IHS)',
                'ok' => ! empty($kunjungan->pasien?->idpatient),
                'value' => $kunjungan->pasien?->idpatient ?: 'Pasien belum sync SatuSehat',
            ],
            'practitioner' => [
                'label' => 'Practitioner ID Dokter',
                'ok' => ! empty($kunjungan->dokters?->idpractitioner),
                'value' => $kunjungan->dokters?->idpractitioner ?: 'Dokter belum memiliki idpractitioner',
            ],
            'location' => [
                'label' => 'Location ID Unit',
                'ok' => ! empty($kunjungan->units?->idlocation),
                'value' => $kunjungan->units?->idlocation ?: 'Unit belum memiliki idlocation',
            ],
        ];

        return [
            'ready' => collect($checks)->every(fn ($c) => $c['ok']),
            'checks' => $checks,
        ];
    }

    public function buildBundle(Kunjungan $kunjungan, string $duplicateRetrySuffix = '', array $ignoredKfaCodes = []): array
    {
        $kunjungan->loadMissing([
            'pasien',
            'dokters',
            'units',
            'asesmenrajal',
            'diagnosas',
            'layanans',
            'penunjangOrders',
            'resepfarmasi',
            'resepfarmasidetails',
        ]);

        $orgId = $this->getOrganizationId() ?? '{{Org_id}}';
        $patientId = $kunjungan->pasien?->idpatient ?? '{{Patient_id}}';
        $patientName = $kunjungan->nama;
        $practitionerId = $kunjungan->dokters?->idpractitioner ?? '{{Practitioner_id}}';
        $practitionerName = $kunjungan->dokters?->nama ?? 'Dokter Rajal';
        $locationId = $kunjungan->units?->idlocation ?? '{{Location_id}}';
        $locationName = $kunjungan->units?->nama ?? 'Poliklinik Rawat Jalan';

        $rajal = $kunjungan->asesmenrajal;
        $startIso = Carbon::parse($kunjungan->tgl_masuk ?? now())->toIso8601String();
        $endSource = $kunjungan->tgl_pulang ?: $rajal?->waktu_pulang;
        $endIso = $endSource ? Carbon::parse($endSource)->toIso8601String() : null;
        $recordedIso = $endIso ?? $startIso;

        $entries = [];
        $encounterUuid = Str::uuid()->toString();
        $encounterRef = $kunjungan->idencounter
            ? 'Encounter/'.$kunjungan->idencounter
            : 'urn:uuid:'.$encounterUuid;

        // 1. Siapkan Condition (Diagnosis ICD-10, Keluhan Utama/Penyerta SNOMED-CT, Riwayat Penyakit, Kondisi Keluar)
        $conditionEntries = [];
        $encounterDiagnoses = [];

        foreach ($kunjungan->diagnosas as $diag) {
            if (empty($diag->kode_icd10)) {
                continue;
            }
            [$diagCode, $diagDisplay] = $this->parseIcd10CodeAndDisplay((string) $diag->kode_icd10, $diag->nama_icd10);
            if ($diagCode === '') {
                continue;
            }
            $condUuid = 'urn:uuid:'.Str::uuid()->toString();
            $conditionEntries[] = $this->makeConditionEntry(
                $condUuid,
                $patientId,
                $patientName,
                $encounterRef,
                $practitionerId,
                'http://hl7.org/fhir/sid/icd-10',
                $diagCode,
                $diagDisplay,
                $recordedIso
            );
            $encounterDiagnoses[] = [
                'condition' => ['reference' => $condUuid],
                'use' => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                        'code' => strtolower((string) $diag->jenis) === 'sekunder' ? 'CM' : 'DD',
                        'display' => strtolower((string) $diag->jenis) === 'sekunder' ? 'Comorbidity' : 'Discharge diagnosis',
                    ]],
                ],
                'rank' => count($encounterDiagnoses) + 1,
            ];
        }

        if (empty($encounterDiagnoses) && ! empty($rajal?->icd1)) {
            [$icd1Code, $icd1Display] = $this->parseIcd10CodeAndDisplay((string) $rajal->icd1, $rajal->idc1_text);
            if ($icd1Code !== '') {
                $condUuid = 'urn:uuid:'.Str::uuid()->toString();
                $conditionEntries[] = $this->makeConditionEntry(
                    $condUuid,
                    $patientId,
                    $patientName,
                    $encounterRef,
                    $practitionerId,
                    'http://hl7.org/fhir/sid/icd-10',
                    $icd1Code,
                    $icd1Display,
                    $recordedIso
                );
                $encounterDiagnoses[] = [
                    'condition' => ['reference' => $condUuid],
                    'use' => [
                        'coding' => [[
                            'system' => 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                            'code' => 'DD',
                            'display' => 'Discharge diagnosis',
                        ]],
                    ],
                    'rank' => 1,
                ];
            }

            if (! empty($rajal?->icd2)) {
                [$icd2Code, $icd2Display] = $this->parseIcd10CodeAndDisplay((string) $rajal->icd2, $rajal->icd2_text);
                if ($icd2Code !== '') {
                    $cond2Uuid = 'urn:uuid:'.Str::uuid()->toString();
                    $conditionEntries[] = $this->makeConditionEntry(
                        $cond2Uuid,
                        $patientId,
                        $patientName,
                        $encounterRef,
                        $practitionerId,
                        'http://hl7.org/fhir/sid/icd-10',
                        $icd2Code,
                        $icd2Display,
                        $recordedIso
                    );
                    $encounterDiagnoses[] = [
                        'condition' => ['reference' => $cond2Uuid],
                        'use' => [
                            'coding' => [[
                                'system' => 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                                'code' => 'CM',
                                'display' => 'Comorbidity',
                            ]],
                        ],
                        'rank' => 2,
                    ];
                }
            }
        } elseif (empty($encounterDiagnoses) && ! empty($kunjungan->diagnosa1) && str_contains((string) $kunjungan->diagnosa1, ' - ')) {
            [$diagCode, $diagName] = $this->parseIcd10CodeAndDisplay((string) $kunjungan->diagnosa1);
            if ($diagCode !== '') {
                $condUuid = 'urn:uuid:'.Str::uuid()->toString();
                $conditionEntries[] = $this->makeConditionEntry(
                    $condUuid,
                    $patientId,
                    $patientName,
                    $encounterRef,
                    $practitionerId,
                    'http://hl7.org/fhir/sid/icd-10',
                    $diagCode,
                    $diagName,
                    $recordedIso
                );
                $encounterDiagnoses[] = [
                    'condition' => ['reference' => $condUuid],
                    'rank' => 1,
                ];
            }
        }

        if (! empty($rajal?->keluhan_utama_snomed_code)) {
            $keluhanUuid = 'urn:uuid:'.Str::uuid()->toString();
            $conditionEntries[] = $this->makeConditionEntry(
                $keluhanUuid,
                $patientId,
                $patientName,
                $encounterRef,
                $practitionerId,
                'http://snomed.info/sct',
                (string) $rajal->keluhan_utama_snomed_code,
                (string) ($rajal->keluhan_utama_snomed_term ?: $rajal->keluhan_utama ?: $rajal->keluhan_utama_snomed_code),
                $startIso,
                'problem-list-item',
                'Problem List Item'
            );
        }

        $penyertaItems = is_array($rajal?->keluhan_penyerta_snomed_items)
            ? collect($rajal->keluhan_penyerta_snomed_items)
                ->map(fn ($item) => [
                    'code' => trim((string) ($item['code'] ?? '')),
                    'term' => trim((string) ($item['term'] ?? '')),
                ])
                ->filter(fn ($item) => $item['code'] !== '')
                ->unique('code')
                ->values()
                ->all()
            : [];

        if (empty($penyertaItems) && ! empty($rajal?->keluhan_penyerta_snomed_code)) {
            $penyertaItems = [[
                'code' => trim((string) $rajal->keluhan_penyerta_snomed_code),
                'term' => trim((string) ($rajal->keluhan_penyerta_snomed_term ?: $rajal->keluhan_penyerta_snomed_code)),
            ]];
        }

        foreach ($penyertaItems as $penyertaItem) {
            $penyertaUuid = 'urn:uuid:'.Str::uuid()->toString();
            $conditionEntries[] = $this->makeConditionEntry(
                $penyertaUuid,
                $patientId,
                $patientName,
                $encounterRef,
                $practitionerId,
                'http://snomed.info/sct',
                $penyertaItem['code'],
                $penyertaItem['term'] !== '' ? $penyertaItem['term'] : $penyertaItem['code'],
                $startIso,
                'problem-list-item',
                'Problem List Item'
            );
        }

        if (! empty($rajal?->riwayat_penyakit_snomed_code)) {
            $riwayatUuid = 'urn:uuid:'.Str::uuid()->toString();
            $isPastDisease = str_contains(mb_strtolower((string) $rajal->riwayat_penyakit_jenis), 'dahulu');
            $conditionEntries[] = $this->makeConditionEntry(
                $riwayatUuid,
                $patientId,
                $patientName,
                $encounterRef,
                $practitionerId,
                'http://snomed.info/sct',
                (string) $rajal->riwayat_penyakit_snomed_code,
                (string) ($rajal->riwayat_penyakit_snomed_term ?: $rajal->riwayat_penyakit ?: $rajal->riwayat_penyakit_snomed_code),
                $startIso,
                'problem-list-item',
                'Problem List Item',
                $isPastDisease ? 'inactive' : 'active',
                $isPastDisease ? 'Inactive' : 'Active'
            );
        }

        if (! empty($rajal?->kondisi_saat_keluar)) {
            [$kondisiCode, $kondisiDisplay] = $this->mapKondisiKeluarSnomed((string) $rajal->kondisi_saat_keluar);
            $conditionEntries[] = $this->makeConditionEntry(
                'urn:uuid:'.Str::uuid()->toString(),
                $patientId,
                $patientName,
                $encounterRef,
                $practitionerId,
                'http://snomed.info/sct',
                $kondisiCode,
                $kondisiDisplay,
                $recordedIso,
                'problem-list-item',
                'Problem List Item'
            );
        }

        // 2. Encounter (AMB)
        $statusHistory = [
            [
                'status' => 'arrived',
                'period' => ['start' => $startIso, 'end' => $startIso],
            ],
            [
                'status' => 'in-progress',
                'period' => [
                    'start' => $startIso,
                    'end' => $endIso ?: $startIso,
                ],
            ],
        ];
        if ($endIso) {
            $statusHistory[] = [
                'status' => 'finished',
                'period' => ['start' => $endIso, 'end' => $endIso],
            ];
        }

        $encounterResource = [
            'resourceType' => 'Encounter',
            'identifier' => [[
                'system' => 'http://sys-ids.kemkes.go.id/encounter/'.$orgId,
                'value' => $kunjungan->kode,
            ]],
            'status' => $endIso ? 'finished' : 'in-progress',
            'class' => [
                'system' => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                'code' => 'AMB',
                'display' => 'ambulatory',
            ],
            'subject' => [
                'reference' => 'Patient/'.$patientId,
                'display' => $patientName,
            ],
            'participant' => [[
                'type' => [[
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                        'code' => 'ATND',
                        'display' => 'attender',
                    ]],
                ]],
                'individual' => [
                    'reference' => 'Practitioner/'.$practitionerId,
                    'display' => $practitionerName,
                ],
            ]],
            'period' => array_filter([
                'start' => $startIso,
                'end' => $endIso,
            ]),
            'location' => [[
                'location' => [
                    'reference' => 'Location/'.$locationId,
                    'display' => $locationName,
                ],
            ]],
            'statusHistory' => $statusHistory,
            'serviceProvider' => [
                'reference' => 'Organization/'.$orgId,
            ],
        ];

        if (! empty($rajal?->cara_pulang)) {
            [$dispCode, $dispDisplay] = $this->mapDischargeDisposition((string) $rajal->cara_pulang);
            $encounterResource['hospitalization'] = [
                'dischargeDisposition' => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/discharge-disposition',
                        'code' => $dispCode,
                        'display' => $dispDisplay,
                    ]],
                    'text' => (string) $rajal->cara_pulang,
                ],
            ];
        }

        if (! empty($encounterDiagnoses)) {
            $encounterResource['diagnosis'] = $encounterDiagnoses;
        }

        if ($kunjungan->idencounter) {
            $encounterResource['id'] = $kunjungan->idencounter;
            $entries[] = [
                'fullUrl' => 'Encounter/'.$kunjungan->idencounter,
                'resource' => $encounterResource,
                'request' => ['method' => 'PUT', 'url' => 'Encounter/'.$kunjungan->idencounter],
            ];
        } else {
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.$encounterUuid,
                'resource' => $encounterResource,
                'request' => ['method' => 'POST', 'url' => 'Encounter'],
            ];
        }

        foreach ($conditionEntries as $condEntry) {
            $entries[] = $condEntry;
        }

        // 2b. FamilyMemberHistory (Riwayat Penyakit Keluarga)
        if (! empty($rajal?->riwayat_penyakit_keluarga_snomed_code) || ! empty($rajal?->riwayat_penyakit_keluarga)) {
            [$relCode, $relDisplay] = $this->mapFamilyRelationship((string) ($rajal->riwayat_penyakit_keluarga_hubungan ?? ''));
            $fmhCondition = [
                'code' => [
                    'text' => (string) ($rajal->riwayat_penyakit_keluarga ?: $rajal->riwayat_penyakit_keluarga_snomed_term),
                ],
            ];
            if (! empty($rajal->riwayat_penyakit_keluarga_snomed_code)) {
                $fmhCondition['code']['coding'] = [[
                    'system' => 'http://snomed.info/sct',
                    'code' => (string) $rajal->riwayat_penyakit_keluarga_snomed_code,
                    'display' => (string) ($rajal->riwayat_penyakit_keluarga_snomed_term ?: $rajal->riwayat_penyakit_keluarga ?: $rajal->riwayat_penyakit_keluarga_snomed_code),
                ]];
            }
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'FamilyMemberHistory',
                    'status' => 'completed',
                    'patient' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                    'date' => $startIso,
                    'relationship' => [
                        'coding' => [[
                            'system' => 'http://terminology.hl7.org/CodeSystem/v3-RoleCode',
                            'code' => $relCode,
                            'display' => $relDisplay,
                        ]],
                    ],
                    'condition' => [$fmhCondition],
                ],
                'request' => ['method' => 'POST', 'url' => 'FamilyMemberHistory'],
            ];
        }

        // 3. AllergyIntolerance
        if (! empty($rajal?->riwayat_alergi)) {
            $alergiText = trim((string) $rajal->riwayat_alergi);
            [$alergiCode, $alergiDisplay] = $this->mapAllergySnomed($alergiText);
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'AllergyIntolerance',
                    'clinicalStatus' => [
                        'coding' => [[
                            'system' => 'http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical',
                            'code' => 'active',
                            'display' => 'Active',
                        ]],
                    ],
                    'verificationStatus' => [
                        'coding' => [[
                            'system' => 'http://terminology.hl7.org/CodeSystem/allergyintolerance-verification',
                            'code' => 'confirmed',
                            'display' => 'Confirmed',
                        ]],
                    ],
                    'category' => [$this->mapAllergyCategory($alergiText)],
                    'code' => [
                        'coding' => [[
                            'system' => 'http://snomed.info/sct',
                            'code' => $alergiCode,
                            'display' => $alergiDisplay,
                        ]],
                        'text' => $alergiText,
                    ],
                    'patient' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'recordedDate' => $startIso,
                    'recorder' => ['reference' => 'Practitioner/'.$practitionerId],
                ],
                'request' => ['method' => 'POST', 'url' => 'AllergyIntolerance'],
            ];
        }

        // 3b. MedicationStatement (Riwayat Pengobatan)
        if (! empty($rajal?->riwayat_pengobatan)) {
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'MedicationStatement',
                    'status' => 'active',
                    'medicationCodeableConcept' => [
                        'text' => (string) $rajal->riwayat_pengobatan,
                    ],
                    'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                    'context' => ['reference' => $encounterRef],
                    'effectiveDateTime' => $startIso,
                    'dateAsserted' => $startIso,
                    'informationSource' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                ],
                'request' => ['method' => 'POST', 'url' => 'MedicationStatement'],
            ];
        }

        $bmiValue = $rajal?->bmi;
        if (($bmiValue === null || $bmiValue === '') && is_numeric($rajal?->berat_badan) && is_numeric($rajal?->tinggi_badan) && (float) $rajal->tinggi_badan > 0) {
            $tinggiM = (float) $rajal->tinggi_badan / 100;
            $bmiValue = number_format((float) $rajal->berat_badan / ($tinggiM * $tinggiM), 2, '.', '');
        }

        // 4. Observations (Tanda Vital & Antropometri)
        $vitalObservations = [
            ['val' => $rajal?->sistole, 'code' => '8480-6', 'display' => 'Systolic blood pressure', 'unit' => 'mm[Hg]', 'ucum' => 'mm[Hg]'],
            ['val' => $rajal?->distole, 'code' => '8462-4', 'display' => 'Diastolic blood pressure', 'unit' => 'mm[Hg]', 'ucum' => 'mm[Hg]'],
            ['val' => $rajal?->denyut_jantung, 'code' => '8867-4', 'display' => 'Heart rate', 'unit' => '/min', 'ucum' => '/min'],
            ['val' => $rajal?->pernapasan, 'code' => '9279-1', 'display' => 'Respiratory rate', 'unit' => '/min', 'ucum' => '/min'],
            ['val' => $rajal?->suhu, 'code' => '8310-5', 'display' => 'Body temperature', 'unit' => 'Cel', 'ucum' => 'Cel'],
            ['val' => $rajal?->spo2, 'code' => '2708-6', 'display' => 'Oxygen saturation in Arterial blood', 'unit' => '%', 'ucum' => '%'],
            ['val' => $rajal?->tinggi_badan, 'code' => '8302-2', 'display' => 'Body height', 'unit' => 'cm', 'ucum' => 'cm'],
            ['val' => $rajal?->berat_badan, 'code' => '29463-7', 'display' => 'Body weight', 'unit' => 'kg', 'ucum' => 'kg'],
            ['val' => $bmiValue, 'code' => '39156-5', 'display' => 'Body mass index (BMI) [Ratio]', 'unit' => 'kg/m2', 'ucum' => 'kg/m2'],
        ];

        foreach ($vitalObservations as $obs) {
            if ($obs['val'] === null || $obs['val'] === '' || ! is_numeric($obs['val'])) {
                continue;
            }
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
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
                    'code' => [
                        'coding' => [[
                            'system' => 'http://loinc.org',
                            'code' => $obs['code'],
                            'display' => $obs['display'],
                        ]],
                    ],
                    'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'effectiveDateTime' => $startIso,
                    'issued' => $startIso,
                    'performer' => [['reference' => 'Practitioner/'.$practitionerId]],
                    'valueQuantity' => [
                        'value' => (float) $obs['val'],
                        'unit' => $obs['unit'],
                        'system' => 'http://unitsofmeasure.org',
                        'code' => $obs['ucum'],
                    ],
                ],
                'request' => ['method' => 'POST', 'url' => 'Observation'],
            ];
        }

        // 4b. Observation - Tingkat Kesadaran, Status Psikologis & Pemeriksaan Fisik
        if (! empty($rajal?->tingkat_kesadaran)) {
            [$kesadaranCode, $kesadaranDisplay] = $this->mapTingkatKesadaranSnomed((string) $rajal->tingkat_kesadaran);
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'Observation',
                    'status' => 'final',
                    'category' => [[
                        'coding' => [[
                            'system' => 'http://terminology.hl7.org/CodeSystem/observation-category',
                            'code' => 'exam',
                            'display' => 'Exam',
                        ]],
                    ]],
                    'code' => [
                        'coding' => [[
                            'system' => 'http://loinc.org',
                            'code' => '67775-7',
                            'display' => 'Level of responsiveness',
                        ]],
                    ],
                    'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'effectiveDateTime' => $startIso,
                    'issued' => $startIso,
                    'performer' => [['reference' => 'Practitioner/'.$practitionerId]],
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system' => 'http://snomed.info/sct',
                            'code' => $kesadaranCode,
                            'display' => $kesadaranDisplay,
                        ]],
                        'text' => (string) $rajal->tingkat_kesadaran,
                    ],
                ],
                'request' => ['method' => 'POST', 'url' => 'Observation'],
            ];
        }

        if (! empty($rajal?->status_psikologi) || ! empty($rajal?->status_psikologi_snomed_code)) {
            $psikoValue = ['text' => (string) ($rajal->status_psikologi ?: $rajal->status_psikologi_snomed_term)];
            if (! empty($rajal->status_psikologi_snomed_code)) {
                $psikoValue['coding'] = [[
                    'system' => 'http://snomed.info/sct',
                    'code' => (string) $rajal->status_psikologi_snomed_code,
                    'display' => (string) ($rajal->status_psikologi_snomed_term ?: $rajal->status_psikologi ?: $rajal->status_psikologi_snomed_code),
                ]];
            }
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'Observation',
                    'status' => 'final',
                    'category' => [[
                        'coding' => [[
                            'system' => 'http://terminology.hl7.org/CodeSystem/observation-category',
                            'code' => 'survey',
                            'display' => 'Survey',
                        ]],
                    ]],
                    'code' => [
                        'coding' => [[
                            'system' => 'http://loinc.org',
                            'code' => '8693-4',
                            'display' => 'Mental status',
                        ]],
                    ],
                    'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'effectiveDateTime' => $startIso,
                    'issued' => $startIso,
                    'performer' => [['reference' => 'Practitioner/'.$practitionerId]],
                    'valueCodeableConcept' => $psikoValue,
                ],
                'request' => ['method' => 'POST', 'url' => 'Observation'],
            ];
        }

        $pemeriksaanFisikText = collect([
            $rajal?->pemeriksaan_fisik_perawat ? 'Perawat: '.$rajal->pemeriksaan_fisik_perawat : null,
            $rajal?->pemeriksaan_fisik_dokter ? 'Dokter: '.$rajal->pemeriksaan_fisik_dokter : null,
        ])->filter()->implode(' | ');

        if ($pemeriksaanFisikText !== '') {
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'Observation',
                    'status' => 'final',
                    'category' => [[
                        'coding' => [[
                            'system' => 'http://terminology.hl7.org/CodeSystem/observation-category',
                            'code' => 'exam',
                            'display' => 'Exam',
                        ]],
                    ]],
                    'code' => [
                        'coding' => [[
                            'system' => 'http://loinc.org',
                            'code' => '29545-1',
                            'display' => 'Physical findings',
                        ]],
                    ],
                    'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'effectiveDateTime' => $startIso,
                    'issued' => $startIso,
                    'performer' => [['reference' => 'Practitioner/'.$practitionerId]],
                    'valueString' => $pemeriksaanFisikText,
                ],
                'request' => ['method' => 'POST', 'url' => 'Observation'],
            ];
        }

        // 5. Procedures (ICD-9-CM & Edukasi SNOMED-CT)
        $hasProcedure = false;
        foreach ($kunjungan->layanans as $layanan) {
            if (empty($layanan->kode_icd9)) {
                continue;
            }
            $hasProcedure = true;
            $entries[] = $this->makeProcedureEntry(
                $patientId,
                $patientName,
                $encounterRef,
                $practitionerId,
                (string) $layanan->kode_icd9,
                (string) ($layanan->nama ?: $layanan->kode_icd9),
                $recordedIso,
                'http://hl7.org/fhir/sid/icd-9-cm',
                $layanan->id_procedure ?: null
            );
        }

        if (! $hasProcedure && ! empty($rajal?->icd9)) {
            $entries[] = $this->makeProcedureEntry(
                $patientId,
                $patientName,
                $encounterRef,
                $practitionerId,
                (string) $rajal->icd9,
                (string) ($rajal->icd9_text ?: $rajal->icd9),
                $recordedIso
            );
        }

        if ($rajal?->ada_edukasi && (! empty($rajal->edukasi_snomed_code) || ! empty($rajal->edukasi))) {
            $entries[] = $this->makeProcedureEntry(
                $patientId,
                $patientName,
                $encounterRef,
                $practitionerId,
                (string) ($rajal->edukasi_snomed_code ?: '61310001'),
                (string) ($rajal->edukasi_snomed_term ?: $rajal->edukasi ?: 'Nutrition education'),
                $recordedIso,
                'http://snomed.info/sct'
            );
        }

        // 5b. NutritionOrder (Diet)
        if ($rajal?->ada_diet && (! empty($rajal->diet_snomed_code) || ! empty($rajal->diet_instruksi))) {
            $oralDiet = [];
            if (! empty($rajal->diet_snomed_code)) {
                $oralDiet['type'] = [[
                    'coding' => [[
                        'system' => 'http://snomed.info/sct',
                        'code' => (string) $rajal->diet_snomed_code,
                        'display' => (string) ($rajal->diet_snomed_term ?: $rajal->diet_instruksi ?: $rajal->diet_snomed_code),
                    ]],
                ]];
            }
            if (! empty($rajal->diet_instruksi)) {
                $oralDiet['instruction'] = (string) $rajal->diet_instruksi;
            }
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'NutritionOrder',
                    'status' => 'active',
                    'intent' => 'order',
                    'patient' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'dateTime' => $recordedIso,
                    'orderer' => ['reference' => 'Practitioner/'.$practitionerId],
                    'oralDiet' => $oralDiet,
                ],
                'request' => ['method' => 'POST', 'url' => 'NutritionOrder'],
            ];
        }

        // 5c. ServiceRequest + Observation + DiagnosticReport (Penunjang Lab & Radiologi)
        foreach ($kunjungan->penunjangOrders as $ord) {
            $srId = $ord->id_servicerequest ?: null;
            $srRef = $srId ? ('ServiceRequest/'.$srId) : ('urn:uuid:'.Str::uuid()->toString());
            $loincCode = $ord->kode_loinc ?: ($ord->jenis === 'LAB' ? '58410-2' : '36643-5');
            $ordTime = $ord->waktu_permintaan ? Carbon::parse($ord->waktu_permintaan)->toIso8601String() : $startIso;

            $srResource = [
                'resourceType' => 'ServiceRequest',
                'identifier' => [['system' => 'http://sys-ids.kemkes.go.id/servicerequest/'.$orgId, 'value' => $ord->no_permintaan ?? ('SR-'.$ord->id)]],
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
                'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                'encounter' => ['reference' => $encounterRef],
                'occurrenceDateTime' => $ordTime,
                'authoredOn' => $ordTime,
                'requester' => ['reference' => 'Practitioner/'.$practitionerId, 'display' => $practitionerName],
                'performer' => [['reference' => 'Practitioner/'.$practitionerId, 'display' => $practitionerName]],
            ];
            if ($srId) {
                $srResource['id'] = $srId;
            }
            $entries[] = [
                'fullUrl' => $srRef,
                'resource' => $srResource,
                'request' => $srId
                    ? ['method' => 'PUT', 'url' => 'ServiceRequest/'.$srId]
                    : ['method' => 'POST', 'url' => 'ServiceRequest'],
            ];

            if (! empty($ord->nilai_hasil)) {
                $obsId = $ord->id_observation ?: null;
                $obsRef = $obsId ? ('Observation/'.$obsId) : ('urn:uuid:'.Str::uuid()->toString());
                $hasilIso = $ord->waktu_hasil ? Carbon::parse($ord->waktu_hasil)->toIso8601String() : $ordTime;
                $obsResource = [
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
                    'subject' => ['reference' => 'Patient/'.$patientId],
                    'encounter' => ['reference' => $encounterRef],
                    'effectiveDateTime' => $hasilIso,
                    'issued' => $hasilIso,
                    'performer' => [['reference' => 'Practitioner/'.$practitionerId], ['reference' => 'Organization/'.$orgId]],
                    'basedOn' => [['reference' => $srRef]],
                    'valueString' => $ord->nilai_hasil.($ord->interpretasi ? ' ('.$ord->interpretasi.')' : ''),
                ];
                if ($obsId) {
                    $obsResource['id'] = $obsId;
                }
                $entries[] = [
                    'fullUrl' => $obsRef,
                    'resource' => $obsResource,
                    'request' => $obsId
                        ? ['method' => 'PUT', 'url' => 'Observation/'.$obsId]
                        : ['method' => 'POST', 'url' => 'Observation'],
                ];

                $entries[] = [
                    'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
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
                        'subject' => ['reference' => 'Patient/'.$patientId],
                        'encounter' => ['reference' => $encounterRef],
                        'effectiveDateTime' => $hasilIso,
                        'issued' => $hasilIso,
                        'performer' => [['reference' => 'Practitioner/'.$practitionerId], ['reference' => 'Organization/'.$orgId]],
                        'result' => [['reference' => $obsRef]],
                        'basedOn' => [['reference' => $srRef]],
                        'conclusion' => $ord->interpretasi ?: $ord->nilai_hasil,
                    ],
                    'request' => ['method' => 'POST', 'url' => 'DiagnosticReport'],
                ];
            }
        }

        // 5d. Medication + MedicationRequest + MedicationDispense (Resep Obat dengan kode_kfa)
        foreach ($kunjungan->resepfarmasidetails as $rf) {
            $kodeKfa = trim((string) $rf->kode_kfa);
            if ($kodeKfa === '' || in_array($kodeKfa, $ignoredKfaCodes, true)) {
                continue;
            }
            $medId = $rf->id_medication ?: null;
            $medRef = $medId ? ('Medication/'.$medId) : ('urn:uuid:'.Str::uuid()->toString());
            $medTypeCode = $rf->is_racikan ? 'SD' : 'NC';
            $medTypeDisplay = $rf->is_racikan ? 'Give of Such Doses' : 'Non-compound';
            $medIdentValue = $rf->koderesep.'-'.$rf->id.($medId ? '' : $duplicateRetrySuffix);
            $medResource = [
                'resourceType' => 'Medication',
                'meta' => ['profile' => ['https://fhir.kemkes.go.id/r4/StructureDefinition/Medication']],
                'identifier' => [['system' => 'http://sys-ids.kemkes.go.id/medication/'.$orgId, 'use' => 'official', 'value' => $medIdentValue]],
                'code' => ['coding' => [['system' => 'http://sys-ids.kemkes.go.id/kfa', 'code' => $rf->kode_kfa, 'display' => $rf->nama]]],
                'status' => 'active',
                'extension' => [[
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system' => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                            'code' => $medTypeCode,
                            'display' => $medTypeDisplay,
                        ]],
                    ],
                ]],
            ];
            if ($medId) {
                $medResource['id'] = $medId;
            }
            $entries[] = [
                'fullUrl' => $medRef,
                'resource' => $medResource,
                'request' => $medId
                    ? ['method' => 'PUT', 'url' => 'Medication/'.$medId]
                    : ['method' => 'POST', 'url' => 'Medication'],
            ];

            $medReqId = $rf->id_medication_request ?: null;
            $medReqRef = $medReqId ? ('MedicationRequest/'.$medReqId) : ('urn:uuid:'.Str::uuid()->toString());
            $medReqIdentValue = $rf->koderesep.'-'.$rf->id.($medReqId ? '' : $duplicateRetrySuffix);
            $medReqResource = [
                'resourceType' => 'MedicationRequest',
                'identifier' => [
                    ['system' => 'http://sys-ids.kemkes.go.id/prescription/'.$orgId, 'use' => 'official', 'value' => $rf->koderesep],
                    ['system' => 'http://sys-ids.kemkes.go.id/prescription-item/'.$orgId, 'use' => 'official', 'value' => $medReqIdentValue],
                ],
                'status' => 'completed',
                'intent' => 'order',
                'category' => [['coding' => [['system' => 'http://terminology.hl7.org/CodeSystem/medicationrequest-category', 'code' => 'outpatient', 'display' => 'Outpatient']]]],
                'medicationReference' => ['reference' => $medRef, 'display' => $rf->nama],
                'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                'encounter' => ['reference' => $encounterRef],
                'authoredOn' => $startIso,
                'requester' => ['reference' => 'Practitioner/'.$practitionerId, 'display' => $practitionerName],
            ];
            if ($medReqId) {
                $medReqResource['id'] = $medReqId;
            }
            $entries[] = [
                'fullUrl' => $medReqRef,
                'resource' => $medReqResource,
                'request' => $medReqId
                    ? ['method' => 'PUT', 'url' => 'MedicationRequest/'.$medReqId]
                    : ['method' => 'POST', 'url' => 'MedicationRequest'],
            ];

            $drugFormCode = $this->mapDrugFormCode((string) ($rf->dosis_unit ?: 'TAB'));
            $medDispId = $rf->id_medication_dispense ?: null;
            $medDispRef = $medDispId ? ('MedicationDispense/'.$medDispId) : ('urn:uuid:'.Str::uuid()->toString());
            $medDispIdentValue = $rf->koderesep.'-D'.$rf->id.($medDispId ? '' : $duplicateRetrySuffix);
            $medDispResource = [
                'resourceType' => 'MedicationDispense',
                'identifier' => [
                    ['system' => 'http://sys-ids.kemkes.go.id/prescription/'.$orgId, 'use' => 'official', 'value' => $rf->koderesep.'-D'],
                    ['system' => 'http://sys-ids.kemkes.go.id/prescription-item/'.$orgId, 'use' => 'official', 'value' => $medDispIdentValue],
                ],
                'status' => 'completed',
                'category' => ['coding' => [['system' => 'http://terminology.hl7.org/fhir/CodeSystem/medicationdispense-category', 'code' => 'outpatient', 'display' => 'Outpatient']]],
                'medicationReference' => ['reference' => $medRef, 'display' => $rf->nama],
                'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                'context' => ['reference' => $encounterRef],
                'performer' => [['actor' => ['reference' => 'Practitioner/'.$practitionerId, 'display' => $practitionerName]]],
                'authorizingPrescription' => [['reference' => $medReqRef]],
                'quantity' => [
                    'value' => (float) ($rf->jumlah ?: 1),
                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm',
                    'code' => $drugFormCode,
                ],
                'whenPrepared' => $recordedIso,
                'whenHandedOver' => $recordedIso,
            ];
            if ($medDispId) {
                $medDispResource['id'] = $medDispId;
            }
            $entries[] = [
                'fullUrl' => $medDispRef,
                'resource' => $medDispResource,
                'request' => $medDispId
                    ? ['method' => 'PUT', 'url' => 'MedicationDispense/'.$medDispId]
                    : ['method' => 'POST', 'url' => 'MedicationDispense'],
            ];
        }

        // 6. ClinicalImpression (Rasional Klinis, Riwayat Perjalanan Penyakit & Prognosis)
        $ciSummary = $rajal?->rasional_klinis ?: $rajal?->riwayat_perjalanan_penyakit;
        if (! empty($ciSummary) || ! empty($rajal?->prognosis) || ! empty($rajal?->prognosis_snomed_code)) {
            $ciResource = [
                'resourceType' => 'ClinicalImpression',
                'status' => 'completed',
                'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                'encounter' => ['reference' => $encounterRef],
                'effectiveDateTime' => $recordedIso,
                'assessor' => ['reference' => 'Practitioner/'.$practitionerId],
            ];
            if (! empty($ciSummary)) {
                $ciResource['summary'] = (string) $ciSummary;
            }
            if (! empty($rajal->prognosis_snomed_code) || ! empty($rajal->prognosis)) {
                $ciResource['prognosisCodeableConcept'] = [[
                    'coding' => $rajal->prognosis_snomed_code ? [[
                        'system' => 'http://snomed.info/sct',
                        'code' => (string) $rajal->prognosis_snomed_code,
                        'display' => (string) ($rajal->prognosis_snomed_term ?: $rajal->prognosis ?: $rajal->prognosis_snomed_code),
                    ]] : [],
                    'text' => (string) ($rajal->prognosis ?: $rajal->prognosis_snomed_term),
                ]];
            }
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => $ciResource,
                'request' => ['method' => 'POST', 'url' => 'ClinicalImpression'],
            ];
        }

        // 7. CarePlan (Rencana Medis, Tindakan, Instruksi, Diet, Edukasi & Tindak Lanjut)
        $carePlanNotes = collect([
            $rajal?->rencana_medis ? 'Rencana Medis: '.$rajal->rencana_medis : null,
            $rajal?->tindakan_medis ? 'Tindakan Medis: '.$rajal->tindakan_medis : null,
            $rajal?->instruksi_medis ? 'Instruksi Medis: '.$rajal->instruksi_medis : null,
            $rajal?->diet_instruksi ? 'Diet: '.$rajal->diet_instruksi : null,
            $rajal?->edukasi ? 'Edukasi: '.$rajal->edukasi : null,
            $rajal?->uraian_tindak_lanjut ? 'Tindak Lanjut: '.$rajal->uraian_tindak_lanjut : null,
        ])->filter()->implode(' | ');

        if ($carePlanNotes !== '') {
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => [
                    'resourceType' => 'CarePlan',
                    'status' => 'active',
                    'intent' => 'plan',
                    'category' => [[
                        'coding' => [[
                            'system' => 'http://snomed.info/sct',
                            'code' => '736372004',
                            'display' => 'Discharge care plan',
                        ]],
                    ]],
                    'title' => 'Rencana Pelayanan & Tindak Lanjut Rawat Jalan',
                    'description' => $carePlanNotes,
                    'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                    'encounter' => ['reference' => $encounterRef],
                    'created' => $recordedIso,
                    'author' => ['reference' => 'Practitioner/'.$practitionerId],
                ],
                'request' => ['method' => 'POST', 'url' => 'CarePlan'],
            ];
        }

        // 8. ServiceRequest - Rencana Tindak Lanjut / Kontrol Kembali & Rujukan
        if ($rajal?->ada_rencana_tindak_lanjut && ($rajal->jadwal_kontrol || $rajal->uraian_tindak_lanjut || $rajal->instruksi_tindak_lanjut)) {
            $kontrolResource = [
                'resourceType' => 'ServiceRequest',
                'identifier' => [[
                    'system' => 'http://sys-ids.kemkes.go.id/servicerequest/'.$orgId,
                    'value' => $kunjungan->kode.'-KONTROL',
                ]],
                'status' => 'active',
                'intent' => 'order',
                'category' => [[
                    'coding' => [[
                        'system' => 'http://snomed.info/sct',
                        'code' => '390840006',
                        'display' => 'Follow-up visit',
                    ]],
                ]],
                'code' => [
                    'coding' => [[
                        'system' => 'http://snomed.info/sct',
                        'code' => '185389009',
                        'display' => 'Follow-up visit',
                    ]],
                    'text' => (string) ($rajal->uraian_tindak_lanjut ?: 'Kontrol Kembali Rawat Jalan'),
                ],
                'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                'encounter' => ['reference' => $encounterRef],
                'authoredOn' => $recordedIso,
                'requester' => ['reference' => 'Practitioner/'.$practitionerId, 'display' => $practitionerName],
                'performer' => [['reference' => 'Practitioner/'.$practitionerId, 'display' => $practitionerName]],
            ];
            if ($rajal->jadwal_kontrol) {
                $kontrolResource['occurrenceDateTime'] = Carbon::parse($rajal->jadwal_kontrol)->toIso8601String();
            }
            if (! empty($rajal->instruksi_tindak_lanjut)) {
                $kontrolResource['patientInstruction'] = (string) $rajal->instruksi_tindak_lanjut;
            }
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => $kontrolResource,
                'request' => ['method' => 'POST', 'url' => 'ServiceRequest'],
            ];
        }

        if ($rajal?->ada_rujukan_faskes && (! empty($rajal->rujukan_snomed_code) || ! empty($rajal->rujukan_uraian))) {
            $rujukanResource = [
                'resourceType' => 'ServiceRequest',
                'identifier' => [[
                    'system' => 'http://sys-ids.kemkes.go.id/servicerequest/'.$orgId,
                    'value' => $kunjungan->kode.'-RUJUKAN',
                ]],
                'status' => 'active',
                'intent' => 'order',
                'category' => [[
                    'coding' => [[
                        'system' => 'http://snomed.info/sct',
                        'code' => '3457005',
                        'display' => 'Patient referral',
                    ]],
                ]],
                'code' => [
                    'coding' => [[
                        'system' => 'http://snomed.info/sct',
                        'code' => (string) ($rajal->rujukan_snomed_code ?: '3457005'),
                        'display' => (string) ($rajal->rujukan_snomed_term ?: $rajal->rujukan_uraian ?: 'Patient referral'),
                    ]],
                    'text' => (string) ($rajal->rujukan_uraian ?: $rajal->rujukan_snomed_term ?: 'Rujukan Faskes'),
                ],
                'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                'encounter' => ['reference' => $encounterRef],
                'authoredOn' => $recordedIso,
                'requester' => ['reference' => 'Practitioner/'.$practitionerId, 'display' => $practitionerName],
                'performer' => [['reference' => 'Practitioner/'.$practitionerId, 'display' => $practitionerName]],
            ];
            if (! empty($rajal->rujukan_instruksi)) {
                $rujukanResource['patientInstruction'] = (string) $rajal->rujukan_instruksi;
            }
            $entries[] = [
                'fullUrl' => 'urn:uuid:'.Str::uuid()->toString(),
                'resource' => $rujukanResource,
                'request' => ['method' => 'POST', 'url' => 'ServiceRequest'],
            ];
        }

        // 9. Composition (Resume Medis Rawat Jalan)
        $entries[] = $this->makeCompositionEntry(
            $kunjungan,
            $orgId,
            $patientId,
            $patientName,
            $encounterRef,
            $practitionerId,
            $practitionerName,
            $recordedIso,
            $entries
        );

        return [
            'resourceType' => 'Bundle',
            'type' => 'transaction',
            'entry' => $entries,
        ];
    }

    public function sendBundle(Kunjungan $kunjungan): array
    {
        $readiness = $this->checkReadiness($kunjungan);
        if (! $readiness['ready']) {
            return [
                'ok' => false,
                'message' => 'Data ID SatuSehat belum lengkap. Lengkapi Organization / Patient / Practitioner / Location terlebih dahulu.',
            ];
        }

        $client = new SatuSehatController;
        $retrySuffix = '';
        $ignoredKfaCodes = [];
        $bundle = $this->buildBundle($kunjungan);
        $response = $client->sendSatuSehatRequest('POST', '', $bundle);
        $res = $response->json();

        $success = $response->successful() && (($res['resourceType'] ?? null) === 'Bundle');

        for ($attempt = 0; $attempt < 2 && ! $success; $attempt++) {
            $shouldRetry = false;

            $invalidKfas = $this->extractInvalidKfaCodes($res);
            if (! empty($invalidKfas)) {
                $newIgnored = array_values(array_unique(array_merge($ignoredKfaCodes, $invalidKfas)));
                if (count($newIgnored) > count($ignoredKfaCodes)) {
                    $ignoredKfaCodes = $newIgnored;
                    $shouldRetry = true;
                }
            }

            if ($this->isDuplicateError($res)) {
                $orgId = $this->getOrganizationId();
                if ($orgId) {
                    $this->resolveExistingResourceIds($kunjungan, $client, $orgId);
                }
                if ($retrySuffix === '') {
                    $retrySuffix = '-R'.substr(md5((string) microtime(true)), 0, 4);
                }
                $shouldRetry = true;
            }

            if (! $shouldRetry) {
                break;
            }

            $bundle = $this->buildBundle($kunjungan->fresh(), $retrySuffix, $ignoredKfaCodes);
            $response = $client->sendSatuSehatRequest('POST', '', $bundle);
            $res = $response->json();
            $success = $response->successful() && (($res['resourceType'] ?? null) === 'Bundle');
        }

        $errorMessage = null;
        if (! $success) {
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

        if ($success) {
            $this->persistReturnedResourceIds($kunjungan, $bundle, $res);
        }

        $skippedNote = ! empty($ignoredKfaCodes)
            ? ' (Catatan: kode KFA tidak ditemukan di SatuSehat dan dilewati: '.implode(', ', $ignoredKfaCodes).')'
            : '';

        return [
            'ok' => $success,
            'total_entries' => count($bundle['entry']),
            'message' => $success
                ? ('Bundle Pelayanan Rawat Jalan berhasil dikirim ke SatuSehat ('.count($bundle['entry']).' resource).'.$skippedNote)
                : ('Gagal kirim Bundle Rawat Jalan: '.($errorMessage ?: 'Unknown error')),
        ];
    }

    protected function extractInvalidKfaCodes(?array $res): array
    {
        $codes = [];
        foreach ($res['issue'] ?? [] as $issue) {
            $text = (string) ($issue['details']['text'] ?? $issue['diagnostics'] ?? '');
            if (preg_match("/Code not found:\s*'([^']+)'\s+in system http:\/\/sys-ids\.kemkes\.go\.id\/kfa/", $text, $m)) {
                $codes[] = trim($m[1]);
            }
        }

        return array_values(array_unique(array_filter($codes)));
    }

    protected function isDuplicateError(?array $res): bool
    {
        foreach ($res['issue'] ?? [] as $issue) {
            if (($issue['code'] ?? null) === 'duplicate') {
                return true;
            }
        }

        return false;
    }

    protected function resolveExistingResourceIds(Kunjungan $kunjungan, SatuSehatController $client, string $orgId): bool
    {
        $resolved = false;
        $kunjungan->loadMissing(['resepfarmasidetails']);

        foreach ($kunjungan->resepfarmasidetails as $rf) {
            if (empty($rf->kode_kfa)) {
                continue;
            }
            $updates = [];

            if (empty($rf->id_medication)) {
                $id = $this->findResourceIdByIdentifier($client, 'Medication', 'http://sys-ids.kemkes.go.id/medication/'.$orgId, $rf->koderesep.'-'.$rf->id);
                if ($id) {
                    $updates['id_medication'] = $id;
                }
            }
            if (empty($rf->id_medication_request)) {
                $id = $this->findResourceIdByIdentifier($client, 'MedicationRequest', 'http://sys-ids.kemkes.go.id/prescription-item/'.$orgId, $rf->koderesep.'-'.$rf->id);
                if ($id) {
                    $updates['id_medication_request'] = $id;
                }
            }
            if (empty($rf->id_medication_dispense)) {
                $id = $this->findResourceIdByIdentifier($client, 'MedicationDispense', 'http://sys-ids.kemkes.go.id/prescription-item/'.$orgId, $rf->koderesep.'-D'.$rf->id);
                if ($id) {
                    $updates['id_medication_dispense'] = $id;
                }
            }

            if (! empty($updates)) {
                $rf->update($updates);
                $resolved = true;
            }
        }

        if (! $this->getSavedCompositionId($kunjungan)) {
            $compId = $this->findResourceIdByIdentifier($client, 'Composition', 'http://sys-ids.kemkes.go.id/composition/'.$orgId, (string) $kunjungan->kode);
            if ($compId) {
                SatusehatLog::create([
                    'kunjungan_id' => $kunjungan->id,
                    'kodekunjungan' => $kunjungan->kode,
                    'resource_type' => 'Composition',
                    'local_table' => 'kunjungans',
                    'local_id' => $kunjungan->id,
                    'satusehat_id' => $compId,
                    'method' => 'GET',
                    'status' => 'success',
                    'synced_at' => now(),
                ]);
                $resolved = true;
            }
        }

        return $resolved;
    }

    protected function findResourceIdByIdentifier(SatuSehatController $client, string $resourceType, string $system, string $value): ?string
    {
        $response = $client->sendSatuSehatRequest('GET', $resourceType.'?identifier='.urlencode($system.'|'.$value));
        if (! $response->successful()) {
            return null;
        }
        $json = $response->json();

        return $json['entry'][0]['resource']['id'] ?? null;
    }

    protected function getSavedCompositionId(Kunjungan $kunjungan): ?string
    {
        return SatusehatLog::where('kunjungan_id', $kunjungan->id)
            ->where('resource_type', 'Composition')
            ->where('status', 'success')
            ->whereNotNull('satusehat_id')
            ->latest('id')
            ->value('satusehat_id');
    }

    protected function persistReturnedResourceIds(Kunjungan $kunjungan, array $bundle, array $res): void
    {
        $updates = [];
        if (empty($kunjungan->idencounter) && ! empty($res['entry'][0]['response']['location'])) {
            $loc = $res['entry'][0]['response']['location'];
            if (preg_match('/Encounter\/([^\/]+)/', $loc, $m)) {
                $updates['idencounter'] = $m[1];
            }
        }

        $condColumn = Schema::hasColumn('kunjungans', 'idconditition')
            ? 'idconditition'
            : (Schema::hasColumn('kunjungans', 'idcondititon') ? 'idcondititon' : null);

        if ($condColumn && empty($kunjungan->{$condColumn}) && ! empty($res['entry']) && is_array($res['entry'])) {
            foreach ($res['entry'] as $entryResp) {
                $loc = $entryResp['response']['location'] ?? '';
                if (preg_match('/Condition\/([^\/]+)/', $loc, $m)) {
                    $updates[$condColumn] = $m[1];
                    break;
                }
            }
        }

        if (! empty($updates)) {
            $kunjungan->update($updates);
        }

        $respEntries = $res['entry'] ?? [];
        $reqEntries = $bundle['entry'] ?? [];
        if (! is_array($respEntries) || ! is_array($reqEntries)) {
            return;
        }

        $medDetailsByIdent = [];
        foreach ($kunjungan->resepfarmasidetails as $rf) {
            if (! empty($rf->kode_kfa)) {
                $medDetailsByIdent[$rf->koderesep.'-'.$rf->id] = $rf;
            }
        }

        foreach ($reqEntries as $idx => $reqEntry) {
            $loc = $respEntries[$idx]['response']['location'] ?? '';
            $resource = $reqEntry['resource'] ?? [];
            $type = $resource['resourceType'] ?? null;

            if (! $type || ! $loc || ! preg_match('/'.preg_quote($type, '/').'\/([^\/]+)/', $loc, $m)) {
                continue;
            }
            $satusehatId = $m[1];

            if ($type === 'Medication') {
                $identVal = preg_replace('/-R[0-9a-f]{4}$/', '', (string) ($resource['identifier'][0]['value'] ?? ''));
                if ($identVal !== '' && isset($medDetailsByIdent[$identVal]) && empty($medDetailsByIdent[$identVal]->id_medication)) {
                    $medDetailsByIdent[$identVal]->update(['id_medication' => $satusehatId]);
                }
            } elseif ($type === 'MedicationRequest') {
                $identVal = preg_replace('/-R[0-9a-f]{4}$/', '', (string) ($resource['identifier'][1]['value'] ?? ''));
                if ($identVal !== '' && isset($medDetailsByIdent[$identVal]) && empty($medDetailsByIdent[$identVal]->id_medication_request)) {
                    $medDetailsByIdent[$identVal]->update(['id_medication_request' => $satusehatId]);
                }
            } elseif ($type === 'MedicationDispense') {
                $identVal = preg_replace('/-R[0-9a-f]{4}$/', '', (string) ($resource['identifier'][1]['value'] ?? ''));
                if ($identVal !== '' && preg_match('/^(.+)-D(\d+)$/', $identVal, $dm)) {
                    $key = $dm[1].'-'.$dm[2];
                    if (isset($medDetailsByIdent[$key]) && empty($medDetailsByIdent[$key]->id_medication_dispense)) {
                        $medDetailsByIdent[$key]->update(['id_medication_dispense' => $satusehatId]);
                    }
                }
            } elseif ($type === 'Composition' && ! $this->getSavedCompositionId($kunjungan)) {
                SatusehatLog::create([
                    'kunjungan_id' => $kunjungan->id,
                    'kodekunjungan' => $kunjungan->kode,
                    'resource_type' => 'Composition',
                    'local_table' => 'kunjungans',
                    'local_id' => $kunjungan->id,
                    'satusehat_id' => $satusehatId,
                    'method' => 'POST',
                    'status' => 'success',
                    'synced_at' => now(),
                ]);
            }
        }
    }

    protected function makeConditionEntry(
        string $fullUrl,
        string $patientId,
        string $patientName,
        string $encounterRef,
        string $practitionerId,
        string $system,
        string $code,
        string $display,
        string $recordedIso,
        string $categoryCode = 'encounter-diagnosis',
        string $categoryDisplay = 'Encounter Diagnosis',
        string $clinicalCode = 'active',
        string $clinicalDisplay = 'Active'
    ): array {
        return [
            'fullUrl' => $fullUrl,
            'resource' => [
                'resourceType' => 'Condition',
                'clinicalStatus' => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                        'code' => $clinicalCode,
                        'display' => $clinicalDisplay,
                    ]],
                ],
                'category' => [[
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/condition-category',
                        'code' => $categoryCode,
                        'display' => $categoryDisplay,
                    ]],
                ]],
                'code' => [
                    'coding' => [[
                        'system' => $system,
                        'code' => $code,
                        'display' => $display,
                    ]],
                ],
                'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
                'encounter' => ['reference' => $encounterRef],
                'recordedDate' => $recordedIso,
                'recorder' => ['reference' => 'Practitioner/'.$practitionerId],
            ],
            'request' => ['method' => 'POST', 'url' => 'Condition'],
        ];
    }

    protected function makeProcedureEntry(
        string $patientId,
        string $patientName,
        string $encounterRef,
        string $practitionerId,
        string $code,
        string $display,
        string $performedIso,
        string $system = 'http://hl7.org/fhir/sid/icd-9-cm',
        ?string $procedureId = null
    ): array {
        $resource = [
            'resourceType' => 'Procedure',
            'status' => 'completed',
            'code' => [
                'coding' => [[
                    'system' => $system,
                    'code' => $code,
                    'display' => $display,
                ]],
            ],
            'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
            'encounter' => ['reference' => $encounterRef],
            'performedDateTime' => $performedIso,
            'performer' => [[
                'actor' => ['reference' => 'Practitioner/'.$practitionerId],
            ]],
        ];
        if ($procedureId) {
            $resource['id'] = $procedureId;
        }

        return [
            'fullUrl' => $procedureId ? ('Procedure/'.$procedureId) : ('urn:uuid:'.Str::uuid()->toString()),
            'resource' => $resource,
            'request' => $procedureId
                ? ['method' => 'PUT', 'url' => 'Procedure/'.$procedureId]
                : ['method' => 'POST', 'url' => 'Procedure'],
        ];
    }

    protected function mapTingkatKesadaranSnomed(string $kesadaran): array
    {
        $norm = mb_strtolower(trim($kesadaran));

        return match (true) {
            str_contains($norm, 'compos') || str_contains($norm, 'alert') => ['248234008', 'Mentally alert'],
            str_contains($norm, 'somnolen') => ['271782001', 'Drowsy'],
            str_contains($norm, 'sopor') || str_contains($norm, 'stupor') => ['422768004', 'Unresponsive'],
            str_contains($norm, 'koma') || str_contains($norm, 'coma') => ['371632003', 'Coma'],
            default => ['248234008', $kesadaran],
        };
    }

    protected function mapKondisiKeluarSnomed(string $kondisi): array
    {
        $norm = mb_strtolower(trim($kondisi));

        return match (true) {
            str_contains($norm, 'sembuh') => ['271594007', 'Recovery'],
            str_contains($norm, 'membaik') || str_contains($norm, 'stabil') => ['359746009', "Patient's condition stable"],
            str_contains($norm, 'buruk') || str_contains($norm, 'belum') => ['271299001', "Patient's condition worsened"],
            str_contains($norm, 'meninggal') => ['419099009', 'Dead'],
            default => ['359746009', $kondisi],
        };
    }

    protected function mapDischargeDisposition(string $caraPulang): array
    {
        $norm = mb_strtolower(trim($caraPulang));

        return match (true) {
            str_contains($norm, 'persetujuan') || str_contains($norm, 'sembuh') || str_contains($norm, 'pulang') => ['home', 'Home'],
            str_contains($norm, 'rujuk') => ['hosp', 'Other healthcare facility'],
            str_contains($norm, 'paksa') || str_contains($norm, 'permintaan') => ['aadvice', 'Left against advice'],
            str_contains($norm, 'meninggal') => ['exp', 'Expired'],
            default => ['oth', 'Other'],
        };
    }

    protected function mapFamilyRelationship(string $hubungan): array
    {
        $norm = mb_strtolower(trim($hubungan));

        return match (true) {
            str_contains($norm, 'ayah') || str_contains($norm, 'bapak') => ['FTH', 'father'],
            str_contains($norm, 'ibu') => ['MTH', 'mother'],
            str_contains($norm, 'saudara') || str_contains($norm, 'kakak') || str_contains($norm, 'adik') => ['SIB', 'sibling'],
            str_contains($norm, 'anak') => ['CHILD', 'child'],
            default => ['FAMMEMB', 'family member'],
        };
    }

    protected function parseIcd10CodeAndDisplay(string $rawCode, ?string $rawDisplay = null): array
    {
        $code = trim($rawCode);
        $display = trim((string) $rawDisplay);

        if (str_contains($code, ' - ')) {
            [$parsedCode, $parsedDisplay] = array_map('trim', explode(' - ', $code, 2));
            $code = $parsedCode;
            if ($display === '') {
                $display = $parsedDisplay;
            }
        }

        if ($code === '' || in_array(strtolower($code), ['null', 'undefined', '-', 'n/a', 'none'], true)) {
            return ['', ''];
        }

        return [$code, $display !== '' ? $display : $code];
    }

    protected function mapAllergyCategory(string $alergiText): string
    {
        $norm = mb_strtolower($alergiText);

        return match (true) {
            str_contains($norm, 'makan') || str_contains($norm, 'udang') || str_contains($norm, 'seafood') || str_contains($norm, 'telur') || str_contains($norm, 'kacang') || str_contains($norm, 'susu') || str_contains($norm, 'ikan') => 'food',
            str_contains($norm, 'debu') || str_contains($norm, 'dingin') || str_contains($norm, 'cuaca') || str_contains($norm, 'serbuk') || str_contains($norm, 'bulu') || str_contains($norm, 'lingkungan') => 'environment',
            default => 'medication',
        };
    }

    protected function mapAllergySnomed(string $alergiText): array
    {
        $norm = mb_strtolower(trim($alergiText));

        if ($norm === '-' || str_contains($norm, 'tidak ada') || str_contains($norm, 'nkda') || $norm === 'none') {
            return ['716186003', 'No known allergy'];
        }

        return ['419199007', 'Allergy to substance'];
    }

    protected function mapDrugFormCode(string $unit): string
    {
        $norm = strtoupper(trim($unit));

        return match ($norm) {
            'TAB', 'TABLET', 'TBL', 'KAPLET', 'CAPL' => 'TAB',
            'CAP', 'KAPSUL', 'CAPSULE' => 'CAP',
            'SYR', 'SIRUP', 'SYRUP' => 'SYR',
            'SUSP', 'SUSPENSI', 'SUSPENSION' => 'SUSP',
            'SOL', 'LARUTAN', 'SOLUTION', 'BOTOL', 'BTL' => 'SOL',
            'INJ', 'INJEKSI', 'INJECTION' => 'INJ',
            'AMP', 'AMPUL', 'AMPULE' => 'AMP',
            'VIAL' => 'VIAL',
            'OINT', 'SALEP', 'OINTMENT' => 'OINT',
            'CRM', 'KRIM', 'CREAM' => 'CRM',
            'GEL' => 'GEL',
            'DROP', 'TETES', 'DROPS' => 'DROP',
            'SUPP', 'SUPPOSITORIA', 'SUPPOSITORY' => 'SUPP',
            'POWD', 'SERBUK', 'PUYER', 'POWDER' => 'POWD',
            'SPRAY', 'SEMPROT' => 'SPRAY',
            default => 'TAB',
        };
    }

    protected function makeCompositionEntry(
        Kunjungan $kunjungan,
        string $orgId,
        string $patientId,
        string $patientName,
        string $encounterRef,
        string $practitionerId,
        string $practitionerName,
        string $recordedIso,
        array $entries
    ): array {
        $refsByType = [];
        foreach ($entries as $entry) {
            $type = $entry['resource']['resourceType'] ?? null;
            $fullUrl = $entry['fullUrl'] ?? null;
            if ($type && $fullUrl) {
                $refsByType[$type][] = ['reference' => $fullUrl];
            }
        }

        $sectionDefs = [
            [
                'title' => 'Keluhan & Diagnosis',
                'code' => '11450-4',
                'display' => 'Problem list - Reported',
                'types' => ['Condition'],
            ],
            [
                'title' => 'Riwayat Alergi',
                'code' => '48765-2',
                'display' => 'Allergies and adverse reactions Document',
                'types' => ['AllergyIntolerance'],
            ],
            [
                'title' => 'Tanda Vital & Pemeriksaan Fisik',
                'code' => '8716-3',
                'display' => 'Vital signs',
                'types' => ['Observation'],
            ],
            [
                'title' => 'Tindakan & Prosedur',
                'code' => '47519-4',
                'display' => 'History of Procedures Document',
                'types' => ['Procedure'],
            ],
            [
                'title' => 'Terapi & Obat',
                'code' => '10160-0',
                'display' => 'History of Medication use Narrative',
                'types' => ['MedicationRequest', 'MedicationDispense', 'MedicationStatement'],
            ],
            [
                'title' => 'Hasil Penunjang',
                'code' => '30954-2',
                'display' => 'Relevant diagnostic tests/laboratory data Narrative',
                'types' => ['DiagnosticReport'],
            ],
            [
                'title' => 'Rencana Pelayanan & Tindak Lanjut',
                'code' => '18776-5',
                'display' => 'Plan of care note',
                'types' => ['ClinicalImpression', 'CarePlan', 'NutritionOrder', 'ServiceRequest'],
            ],
        ];

        $sections = [];
        foreach ($sectionDefs as $def) {
            $sectionEntries = [];
            foreach ($def['types'] as $type) {
                foreach ($refsByType[$type] ?? [] as $ref) {
                    $sectionEntries[] = $ref;
                }
            }
            if (! empty($sectionEntries)) {
                $sections[] = [
                    'title' => $def['title'],
                    'code' => [
                        'coding' => [[
                            'system' => 'http://loinc.org',
                            'code' => $def['code'],
                            'display' => $def['display'],
                        ]],
                    ],
                    'entry' => $sectionEntries,
                ];
            }
        }

        if (empty($sections)) {
            $sections[] = [
                'title' => 'Ringkasan Kunjungan Rawat Jalan',
                'code' => [
                    'coding' => [[
                        'system' => 'http://loinc.org',
                        'code' => '11450-4',
                        'display' => 'Problem list - Reported',
                    ]],
                ],
                'text' => [
                    'status' => 'additional',
                    'div' => '<div xmlns="http://www.w3.org/1999/xhtml">Ringkasan pelayanan rawat jalan kunjungan '.e((string) $kunjungan->kode).'</div>',
                ],
            ];
        }

        $compositionId = $this->getSavedCompositionId($kunjungan);
        $compositionResource = [
            'resourceType' => 'Composition',
            'identifier' => [
                'system' => 'http://sys-ids.kemkes.go.id/composition/'.$orgId,
                'value' => (string) $kunjungan->kode,
            ],
            'status' => 'final',
            'type' => [
                'coding' => [[
                    'system' => 'http://loinc.org',
                    'code' => '18842-5',
                    'display' => 'Discharge summary',
                ]],
            ],
            'category' => [[
                'coding' => [[
                    'system' => 'http://loinc.org',
                    'code' => 'LP173421-1',
                    'display' => 'Report',
                ]],
            ]],
            'subject' => ['reference' => 'Patient/'.$patientId, 'display' => $patientName],
            'encounter' => ['reference' => $encounterRef],
            'date' => $recordedIso,
            'author' => [[
                'reference' => 'Practitioner/'.$practitionerId,
                'display' => $practitionerName,
            ]],
            'title' => 'Resume Medis Rawat Jalan - '.$kunjungan->kode,
            'custodian' => ['reference' => 'Organization/'.$orgId],
            'section' => $sections,
        ];
        if ($compositionId) {
            $compositionResource['id'] = $compositionId;
        }

        return [
            'fullUrl' => $compositionId ? ('Composition/'.$compositionId) : ('urn:uuid:'.Str::uuid()->toString()),
            'resource' => $compositionResource,
            'request' => $compositionId
                ? ['method' => 'PUT', 'url' => 'Composition/'.$compositionId]
                : ['method' => 'POST', 'url' => 'Composition'],
        ];
    }
}
