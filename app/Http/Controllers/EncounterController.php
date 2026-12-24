<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pengaturan;
use App\Models\SatusehatLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EncounterController extends SatuSehatController
{
    // public function encounter_sync(Request $request)
    // {
    //     $antrian = Antrian::firstWhere('kodebooking', $request->kodebooking);
    //     $pasien = $antrian->pasien;
    //     $kunjungan = $antrian->kunjungan;
    //     $unit = $kunjungan->units;
    //     $dokter = $kunjungan->dokters;
    //     $request['patient_id'] = $pasien->idpatient;
    //     if ($pasien->idpatient == null) {
    //         $request['norm'] = $pasien->norm;
    //         $api = new PatientController();
    //         $res = $api->patient_get_id($request);
    //         if ($res->metadata->code == 200) {
    //             $id = $res->response->entry[0]->resource->id;
    //             $request['patient_id'] = $id;
    //         } else {
    //             Alert::error('Mohon Maaf', $res->metadata->message);
    //             return redirect()->back();
    //         }
    //     }
    //     $pengaturan = Pengaturan::firstOrFail();
    //     $request['organization_id'] =  $pengaturan->idorganization;
    //     $request['patient_name'] = $pasien->nama;
    //     $request['practitioner_id'] = $dokter->idpractitioner;
    //     $request['practitioner_name'] = $dokter->namadokter;
    //     $request['location_id'] = $unit->idlocation;
    //     $request['location_name'] = 'Lokasi poliklinik ' . $unit->nama;
    //     $request['encounter_id'] = $kunjungan->kode;
    //     $request['start'] = Carbon::parse($kunjungan->tgl_masuk);
    //     if (!$kunjungan->id_satusehat) {
    //         $res = $this->encounter_create($request);
    //         if ($res->metadata->code == 200) {
    //             $id = $res->response->id;
    //             $kunjungan->update([
    //                 'idencounter' => $id,
    //             ]);
    //             Alert::success('Success', 'Kunjungan telah syncron dengan satusehat id ' . $kunjungan->idencounter);
    //         } else {
    //             Alert::error('Mohon Maaf', $res->metadata->message);
    //         }
    //     } else {
    //         Alert::error('Mohon Maaf', 'Kunjungan telah syncron dengan satusehat id ' . $kunjungan->idencounter);
    //     }
    //     return redirect()->back();
    // }
    public function encounter_create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'organization_id' => 'required',
            'patient_id' => 'required',
            'patient_name' => 'required',
            'practitioner_id' => 'required',
            'practitioner_name' => 'required',
            'location_id' => 'required',
            'location_name' => 'required',
            'encounter_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError('Data Belum Lengkap '.$validator->errors()->first(), 400);
        }
        $classCode = $request->input('class_code', 'AMB');
        $classDisplay = $request->input('class_display', $classCode === 'EMER' ? 'emergency' : 'ambulatory');
        $status = $request->input('status', 'arrived');
        $startIso = $request->start;
        $endIso = $request->input('end') ?: $startIso;

        $statusHistory = [
            [
                'status' => 'arrived',
                'period' => [
                    'start' => $startIso,
                    'end' => $startIso,
                ],
            ],
        ];
        if (in_array($status, ['triaged', 'in-progress', 'onleave', 'finished'], true)) {
            $statusHistory[] = [
                'status' => $status === 'finished' ? 'in-progress' : $status,
                'period' => [
                    'start' => $startIso,
                    'end' => $endIso,
                ],
            ];
        }
        if ($status === 'finished') {
            $statusHistory[] = [
                'status' => 'finished',
                'period' => [
                    'start' => $endIso,
                    'end' => $endIso,
                ],
            ];
        }

        $data = [
            'resourceType' => 'Encounter',
            'status' => $status,
            'class' => [
                'system' => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                'code' => $classCode,
                'display' => $classDisplay,
            ],
            'subject' => [
                'reference' => 'Patient/'.$request->patient_id,
                'display' => $request->patient_name,
            ],
            'participant' => [
                [
                    'type' => [
                        [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                    'code' => 'ATND',
                                    'display' => 'attender',
                                ],
                            ],
                        ],
                    ],
                    'individual' => [
                        'reference' => 'Practitioner/'.$request->practitioner_id,
                        'display' => $request->practitioner_name,
                    ],
                ],
            ],
            'period' => array_filter([
                'start' => $startIso,
                'end' => $request->input('end') ?: ($status === 'finished' ? $startIso : null),
            ]),
            'location' => [
                [
                    'location' => [
                        'reference' => 'Location/'.$request->location_id,
                        'display' => $request->location_name,
                    ],
                ],
            ],
            'statusHistory' => $statusHistory,
            'serviceProvider' => [
                'reference' => 'Organization/'.$request->organization_id,
            ],
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/encounter/'.$request->organization_id,
                    'value' => $request->encounter_id,
                ],
            ],
        ];
        $response = $this->sendSatuSehatRequest('POST', '/Encounter', $data);
        $res = $response->json();

        return $this->responseSatuSehat($res);
    }

    /**
     * Kirim Encounter + Condition(s) sekaligus dalam 1 FHIR R4 Bundle transaction.
     *
     * @return array<string, mixed>
     */
    public function encounter_bundle_send(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'organization_id' => 'required|string',
            'patient_id' => 'required|string',
            'patient_name' => 'required|string',
            'practitioner_id' => 'required|string',
            'practitioner_name' => 'required|string',
            'location_id' => 'required|string',
            'location_name' => 'required|string',
            'encounter_id' => 'required|string',
            'start' => 'required|string',
        ]);
        if ($validator->fails()) {
            return [
                'ok' => false,
                'code' => 400,
                'message' => 'Data Belum Lengkap '.$validator->errors()->first(),
                'response' => null,
            ];
        }

        $encUuid = 'urn:uuid:'.(string) Str::uuid();
        $classCode = (string) $request->input('class_code', 'AMB');
        $classDisplay = (string) $request->input('class_display', match ($classCode) {
            'EMER' => 'emergency',
            'IMP' => 'inpatient encounter',
            default => 'ambulatory',
        });
        $status = (string) $request->input('status', 'arrived');
        $startIso = (string) $request->input('start');
        $endIso = (string) ($request->input('end') ?: '');
        $orgId = (string) $request->input('organization_id');
        $patientId = (string) $request->input('patient_id');
        $patientName = (string) $request->input('patient_name');

        $statusHistory = [
            [
                'status' => 'arrived',
                'period' => array_filter([
                    'start' => $startIso,
                    'end' => $endIso !== '' ? $endIso : $startIso,
                ]),
            ],
        ];
        if (in_array($status, ['triaged', 'in-progress', 'onleave', 'finished'], true)) {
            $statusHistory[] = [
                'status' => $status === 'finished' ? 'in-progress' : $status,
                'period' => array_filter([
                    'start' => $startIso,
                    'end' => $endIso !== '' ? $endIso : $startIso,
                ]),
            ];
        }
        if ($status === 'finished') {
            $finishAt = $endIso !== '' ? $endIso : $startIso;
            $statusHistory[] = [
                'status' => 'finished',
                'period' => [
                    'start' => $finishAt,
                    'end' => $finishAt,
                ],
            ];
        }

        $encounterDiagnosis = [];
        $conditionEntries = [];
        $conditionMeta = [];
        $rawDiagnosis = $request->input('diagnosis', []);
        $rank = 1;

        if (is_array($rawDiagnosis)) {
            foreach ($rawDiagnosis as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $existingCondId = trim((string) ($item['condition_id'] ?? ''));
                if (str_starts_with($existingCondId, 'Condition/')) {
                    $existingCondId = substr($existingCondId, strlen('Condition/'));
                }
                $icdCode = trim((string) ($item['icd_code'] ?? ''));
                $display = trim((string) ($item['display'] ?? ''));
                $useCode = trim((string) ($item['use_code'] ?? 'DD')) ?: 'DD';
                $useDisplay = trim((string) ($item['use_display'] ?? '')) ?: match ($useCode) {
                    'AD' => 'Admission diagnosis',
                    'CC' => 'Chief complaint',
                    'CM' => 'Comorbidity diagnosis',
                    default => 'Discharge diagnosis',
                };
                $itemRank = (int) ($item['rank'] ?? $rank);
                if ($itemRank < 1) {
                    $itemRank = $rank;
                }

                if ($existingCondId !== '') {
                    $conditionRef = 'Condition/'.$existingCondId;
                    $encounterDiagnosis[] = [
                        'condition' => array_filter([
                            'reference' => $conditionRef,
                            'display' => $display !== '' ? $display : null,
                        ]),
                        'use' => [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                                    'code' => $useCode,
                                    'display' => $useDisplay,
                                ],
                            ],
                        ],
                        'rank' => $itemRank,
                    ];
                    $rank++;

                    continue;
                }

                if ($icdCode === '') {
                    continue;
                }

                $condUuid = 'urn:uuid:'.(string) Str::uuid();
                $finalDisplay = $display !== '' ? $display : $icdCode;

                $encounterDiagnosis[] = [
                    'condition' => [
                        'reference' => $condUuid,
                        'display' => $finalDisplay,
                    ],
                    'use' => [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                                'code' => $useCode,
                                'display' => $useDisplay,
                            ],
                        ],
                    ],
                    'rank' => $itemRank,
                ];

                $conditionEntries[] = [
                    'fullUrl' => $condUuid,
                    'resource' => [
                        'resourceType' => 'Condition',
                        'clinicalStatus' => [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                                    'code' => 'active',
                                    'display' => 'Active',
                                ],
                            ],
                        ],
                        'category' => [
                            [
                                'coding' => [
                                    [
                                        'system' => 'http://terminology.hl7.org/CodeSystem/condition-category',
                                        'code' => 'encounter-diagnosis',
                                        'display' => 'Encounter Diagnosis',
                                    ],
                                ],
                            ],
                        ],
                        'code' => [
                            'coding' => [
                                [
                                    'system' => 'http://hl7.org/fhir/sid/icd-10',
                                    'code' => $icdCode,
                                    'display' => $finalDisplay,
                                ],
                            ],
                        ],
                        'subject' => [
                            'reference' => 'Patient/'.$patientId,
                            'display' => $patientName,
                        ],
                        'encounter' => [
                            'reference' => $encUuid,
                        ],
                        'onsetDateTime' => $startIso,
                        'recordedDate' => $startIso,
                    ],
                    'request' => [
                        'method' => 'POST',
                        'url' => 'Condition',
                    ],
                ];

                $conditionMeta[] = [
                    'icd_code' => $icdCode,
                    'display' => $finalDisplay,
                    'use_code' => $useCode,
                ];
                $rank++;
            }
        }

        $encounterResource = [
            'resourceType' => 'Encounter',
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/encounter/'.$orgId,
                    'value' => (string) $request->input('encounter_id'),
                ],
            ],
            'status' => $status,
            'class' => [
                'system' => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                'code' => $classCode,
                'display' => $classDisplay,
            ],
            'subject' => [
                'reference' => 'Patient/'.$patientId,
                'display' => $patientName,
            ],
            'participant' => [
                [
                    'type' => [
                        [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                    'code' => 'ATND',
                                    'display' => 'attender',
                                ],
                            ],
                        ],
                    ],
                    'individual' => [
                        'reference' => 'Practitioner/'.$request->input('practitioner_id'),
                        'display' => (string) $request->input('practitioner_name'),
                    ],
                ],
            ],
            'period' => array_filter([
                'start' => $startIso,
                'end' => $endIso !== '' ? $endIso : ($status === 'finished' ? $startIso : null),
            ]),
            'location' => [
                [
                    'location' => [
                        'reference' => 'Location/'.$request->input('location_id'),
                        'display' => (string) $request->input('location_name'),
                    ],
                ],
            ],
            'statusHistory' => $statusHistory,
            'serviceProvider' => [
                'reference' => 'Organization/'.$orgId,
            ],
        ];

        if ($encounterDiagnosis !== []) {
            $encounterResource['diagnosis'] = $encounterDiagnosis;
        }

        $bundle = [
            'resourceType' => 'Bundle',
            'type' => 'transaction',
            'entry' => array_merge(
                [
                    [
                        'fullUrl' => $encUuid,
                        'resource' => $encounterResource,
                        'request' => [
                            'method' => 'POST',
                            'url' => 'Encounter',
                        ],
                    ],
                ],
                $conditionEntries,
            ),
        ];

        $response = $this->sendSatuSehatRequest('POST', '', $bundle);
        $res = $response->json();

        if (! $response->successful()) {
            $diag = (string) (data_get($res, 'issue.0.diagnostics')
                ?? data_get($res, 'issue.0.details.text')
                ?? 'Gagal mengirim Bundle Encounter + Condition ke Satu Sehat.');

            return [
                'ok' => false,
                'code' => $response->status(),
                'message' => $diag,
                'response' => $res,
                'bundle' => $bundle,
            ];
        }

        $returnedEncounterId = '';
        $returnedConditions = [];
        $entries = (array) data_get($res, 'entry', []);
        $condIdx = 0;

        foreach ($entries as $entry) {
            $resourceType = (string) data_get($entry, 'response.resourceType', '');
            $resourceId = (string) data_get($entry, 'response.resourceID', '');
            $location = (string) data_get($entry, 'response.location', '');

            if ($resourceId === '' && $location !== '') {
                if (preg_match('#(Encounter|Condition)/([^/]+)#', $location, $m)) {
                    $resourceType = $resourceType !== '' ? $resourceType : $m[1];
                    $resourceId = $m[2];
                }
            }

            if ($resourceType === 'Encounter' && $resourceId !== '') {
                $returnedEncounterId = $resourceId;
            } elseif ($resourceType === 'Condition' && $resourceId !== '') {
                $meta = $conditionMeta[$condIdx] ?? ['icd_code' => '', 'display' => ''];
                $returnedConditions[] = [
                    'id_condition' => $resourceId,
                    'icd_code' => $meta['icd_code'],
                    'display' => $meta['display'],
                    'use_code' => $meta['use_code'] ?? 'DD',
                ];
                $condIdx++;
            }
        }

        return [
            'ok' => $returnedEncounterId !== '',
            'code' => $returnedEncounterId !== '' ? 200 : 422,
            'message' => $returnedEncounterId !== ''
                ? "Bundle berhasil dikirim: Encounter ({$returnedEncounterId})".(count($returnedConditions) > 0 ? ' + '.count($returnedConditions).' Condition.' : '.')
                : 'Bundle diproses namun Encounter ID tidak ditemukan pada response Satu Sehat.',
            'encounter_id' => $returnedEncounterId,
            'conditions' => $returnedConditions,
            'response' => $res,
            'bundle' => $bundle,
        ];
    }

    public function encounter_get_id(string $id)
    {
        $response = $this->sendSatuSehatRequest('GET', '/Encounter/'.$id);
        $res = $response->json();

        return $this->responseSatuSehat($res);
    }

    public function encounter_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'organization_id' => 'required|string',
            'patient_id' => 'required|string',
            'patient_name' => 'required|string',
            'practitioner_id' => 'required|string',
            'practitioner_name' => 'required|string',
            'location_id' => 'required|string',
            'location_name' => 'required|string',
            'encounter_id' => 'required|string',
            'start' => 'required|string',
        ]);
        if ($validator->fails()) {
            return $this->sendError('Data Belum Lengkap '.$validator->errors()->first(), 400);
        }

        $classCode = (string) $request->input('class_code', 'AMB');
        $classDisplay = (string) $request->input('class_display', match ($classCode) {
            'EMER' => 'emergency',
            'IMP' => 'inpatient encounter',
            default => 'ambulatory',
        });
        $status = (string) $request->input('status', 'in-progress');
        $startIso = (string) $request->input('start');
        $endIso = (string) ($request->input('end') ?: '');

        $statusHistory = [];
        $statusHistory[] = [
            'status' => 'arrived',
            'period' => array_filter([
                'start' => $startIso,
                'end' => $endIso !== '' ? $endIso : ($status !== 'arrived' ? $startIso : null),
            ]),
        ];
        if (in_array($status, ['triaged', 'in-progress', 'onleave', 'finished'], true)) {
            $statusHistory[] = [
                'status' => $status === 'finished' ? 'in-progress' : $status,
                'period' => array_filter([
                    'start' => $startIso,
                    'end' => $endIso !== '' ? $endIso : ($status === 'finished' ? $startIso : null),
                ]),
            ];
        }
        if ($status === 'finished') {
            $finishTime = $endIso !== '' ? $endIso : $startIso;
            $statusHistory[] = [
                'status' => 'finished',
                'period' => [
                    'start' => $finishTime,
                    'end' => $finishTime,
                ],
            ];
        }

        $data = [
            'resourceType' => 'Encounter',
            'id' => (string) $request->input('id'),
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/encounter/'.$request->input('organization_id'),
                    'value' => (string) $request->input('encounter_id'),
                ],
            ],
            'status' => $status,
            'class' => [
                'system' => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                'code' => $classCode,
                'display' => $classDisplay,
            ],
            'subject' => [
                'reference' => 'Patient/'.$request->input('patient_id'),
                'display' => (string) $request->input('patient_name'),
            ],
            'participant' => [
                [
                    'type' => [
                        [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                    'code' => 'ATND',
                                    'display' => 'attender',
                                ],
                            ],
                        ],
                    ],
                    'individual' => [
                        'reference' => 'Practitioner/'.$request->input('practitioner_id'),
                        'display' => (string) $request->input('practitioner_name'),
                    ],
                ],
            ],
            'period' => array_filter([
                'start' => $startIso,
                'end' => $endIso !== '' ? $endIso : ($status === 'finished' ? $startIso : null),
            ]),
            'location' => [
                [
                    'location' => [
                        'reference' => 'Location/'.$request->input('location_id'),
                        'display' => (string) $request->input('location_name'),
                    ],
                ],
            ],
            'statusHistory' => $statusHistory,
            'serviceProvider' => [
                'reference' => 'Organization/'.$request->input('organization_id'),
            ],
        ];

        $diagnosisPayload = $this->formatEncounterDiagnosis($request->input('diagnosis', []));
        if ($diagnosisPayload !== []) {
            $data['diagnosis'] = $diagnosisPayload;
        }

        $response = $this->sendSatuSehatRequest('PUT', '/Encounter/'.$request->input('id'), $data);
        $res = $response->json();

        return $this->responseSatuSehat($res);
    }

    /**
     * Format array diagnosis menjadi struktur FHIR R4 Encounter.diagnosis.
     *
     * @param  array<int, array<string, mixed>>|mixed  $items
     * @return array<int, array<string, mixed>>
     */
    private function formatEncounterDiagnosis(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $result = [];
        $fallbackRank = 1;

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $conditionId = trim((string) ($item['condition_id'] ?? ''));
            if ($conditionId === '') {
                continue;
            }
            if (str_starts_with($conditionId, 'Condition/')) {
                $conditionId = substr($conditionId, strlen('Condition/'));
            }
            $display = trim((string) ($item['display'] ?? ''));
            $useCode = trim((string) ($item['use_code'] ?? 'DD')) ?: 'DD';
            $useDisplay = trim((string) ($item['use_display'] ?? '')) ?: match ($useCode) {
                'AD' => 'Admission diagnosis',
                'CC' => 'Chief complaint',
                'CM' => 'Comorbidity diagnosis',
                'pre-op' => 'pre-op diagnosis',
                'post-op' => 'post-op diagnosis',
                'billing' => 'Billing',
                default => 'Discharge diagnosis',
            };
            $rank = (int) ($item['rank'] ?? $fallbackRank);
            if ($rank < 1) {
                $rank = $fallbackRank;
            }

            $condition = ['reference' => 'Condition/'.$conditionId];
            if ($display !== '') {
                $condition['display'] = $display;
            }

            $result[] = [
                'condition' => $condition,
                'use' => [
                    'coding' => [
                        [
                            'system' => 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                            'code' => $useCode,
                            'display' => $useDisplay,
                        ],
                    ],
                ],
                'rank' => $rank,
            ];

            $fallbackRank++;
        }

        return $result;
    }

    /**
     * Sinkronisasi Encounter IGD (POST saat belum punya idencounter, PUT saat update status/lokasi).
     */
    public function syncEncounterIgd(Kunjungan $kunjungan, string $status = 'arrived', ?string $dischargeDisposition = null): array
    {
        $kunjungan->loadMissing(['pasien', 'dokters', 'units', 'lokasiHistories', 'diagnosas']);
        $pengaturan = Pengaturan::first();
        $orgId = $pengaturan?->idorganization;
        $patientId = $kunjungan->pasien?->idpatient;
        $practitionerId = $kunjungan->dokters?->idpractitioner;
        $unit = $kunjungan->units;
        $locationId = $unit?->idlocation;

        if (! $orgId || ! $patientId || ! $practitionerId || ! $locationId) {
            return [
                'ok' => false,
                'message' => 'Data ID SatuSehat belum lengkap (Organization / Patient / Practitioner / Location).',
            ];
        }

        $startIso = Carbon::parse($kunjungan->tgl_masuk)->toIso8601String();
        $histories = $kunjungan->lokasiHistories;

        $locations = [];
        $statusHistory = [];
        if ($histories->isNotEmpty()) {
            foreach ($histories as $hist) {
                if ($hist->id_location) {
                    $locItem = [
                        'location' => [
                            'reference' => 'Location/'.$hist->id_location,
                            'display' => $hist->nama_lokasi,
                        ],
                        'period' => [
                            'start' => Carbon::parse($hist->waktu_mulai)->toIso8601String(),
                        ],
                    ];
                    if ($hist->waktu_selesai) {
                        $locItem['period']['end'] = Carbon::parse($hist->waktu_selesai)->toIso8601String();
                    }
                    $locations[] = $locItem;
                }

                $stStart = Carbon::parse($hist->waktu_mulai)->toIso8601String();
                $stEnd = $hist->waktu_selesai
                    ? Carbon::parse($hist->waktu_selesai)->toIso8601String()
                    : ($kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->toIso8601String() : $stStart);
                $stItem = [
                    'status' => $hist->status_encounter,
                    'period' => [
                        'start' => $stStart,
                        'end' => $stEnd,
                    ],
                ];
                $statusHistory[] = $stItem;
            }
        }

        if (empty($locations)) {
            $locations[] = [
                'location' => [
                    'reference' => 'Location/'.$locationId,
                    'display' => $unit?->nama ?? 'Instalasi Gawat Darurat',
                ],
                'period' => ['start' => $startIso],
            ];
        }

        if (empty($statusHistory)) {
            $endIso = $kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->toIso8601String() : $startIso;
            $statusHistory[] = [
                'status' => $status,
                'period' => [
                    'start' => $startIso,
                    'end' => $endIso,
                ],
            ];
        }

        $payload = [
            'resourceType' => 'Encounter',
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/encounter/'.$orgId,
                    'value' => $kunjungan->kode,
                ],
            ],
            'status' => $status,
            'class' => [
                'system' => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                'code' => 'EMER',
                'display' => 'emergency',
            ],
            'subject' => [
                'reference' => 'Patient/'.$patientId,
                'display' => $kunjungan->nama,
            ],
            'participant' => [
                [
                    'type' => [
                        [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                    'code' => 'ATND',
                                    'display' => 'attender',
                                ],
                            ],
                        ],
                    ],
                    'individual' => [
                        'reference' => 'Practitioner/'.$practitionerId,
                        'display' => $kunjungan->dokters?->nama,
                    ],
                ],
            ],
            'period' => array_filter([
                'start' => $startIso,
                'end' => $kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->toIso8601String() : null,
            ]),
            'location' => $locations,
            'statusHistory' => $statusHistory,
            'serviceProvider' => [
                'reference' => 'Organization/'.$orgId,
            ],
        ];

        if ($status === 'finished' && $dischargeDisposition) {
            $payload['hospitalization'] = [
                'dischargeDisposition' => [
                    'coding' => [
                        [
                            'system' => 'http://terminology.hl7.org/CodeSystem/discharge-disposition',
                            'code' => $dischargeDisposition,
                        ],
                    ],
                ],
            ];
        }

        $isUpdate = ! empty($kunjungan->idencounter);
        $method = $isUpdate ? 'PUT' : 'POST';
        $endpoint = $isUpdate ? '/Encounter/'.$kunjungan->idencounter : '/Encounter';
        if ($isUpdate) {
            $payload['id'] = $kunjungan->idencounter;
        }

        $response = $this->sendSatuSehatRequest($method, $endpoint, $payload);
        $res = $response->json();
        $satusehatId = $res['id'] ?? $kunjungan->idencounter;
        $success = $response->successful() && ! empty($satusehatId);

        SatusehatLog::create([
            'kunjungan_id' => $kunjungan->id,
            'kodekunjungan' => $kunjungan->kode,
            'resource_type' => 'Encounter',
            'local_table' => 'kunjungans',
            'local_id' => $kunjungan->id,
            'satusehat_id' => $satusehatId,
            'method' => $method,
            'status' => $success ? 'success' : 'failed',
            'request_payload' => json_encode($payload),
            'response_payload' => json_encode($res),
            'error_message' => $success ? null : ($res['issue'][0]['diagnostics'] ?? $response->body()),
            'synced_at' => $success ? now() : null,
        ]);

        if ($success && empty($kunjungan->idencounter)) {
            $kunjungan->update(['idencounter' => $satusehatId]);
        }

        return [
            'ok' => $success,
            'id' => $satusehatId,
            'message' => $success
                ? 'Encounter berhasil disinkronkan ('.$satusehatId.').'
                : ($res['issue'][0]['diagnostics'] ?? 'Gagal sinkronisasi Encounter ke SatuSehat.'),
        ];
    }
}
