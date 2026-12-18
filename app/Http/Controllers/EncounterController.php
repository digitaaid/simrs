<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pengaturan;
use App\Models\SatusehatLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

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
            "organization_id" => "required",
            "patient_id" => "required",
            "patient_name" => "required",
            "practitioner_id" => "required",
            "practitioner_name" => "required",
            "location_id" => "required",
            "location_name" => "required",
            "encounter_id" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError('Data Belum Lengkap ' . $validator->errors()->first(), 400);
        }
        $classCode = $request->input('class_code', 'AMB');
        $classDisplay = $request->input('class_display', $classCode === 'EMER' ? 'emergency' : 'ambulatory');
        $status = $request->input('status', 'arrived');
        $startIso = $request->start;
        $endIso = $request->input('end') ?: $startIso;

        $statusHistory = [
            [
                "status" => "arrived",
                "period" => [
                    "start" => $startIso,
                    "end" => $startIso,
                ],
            ],
        ];
        if (in_array($status, ['triaged', 'in-progress', 'onleave', 'finished'], true)) {
            $statusHistory[] = [
                "status" => $status === 'finished' ? 'in-progress' : $status,
                "period" => [
                    "start" => $startIso,
                    "end" => $endIso,
                ],
            ];
        }
        if ($status === 'finished') {
            $statusHistory[] = [
                "status" => "finished",
                "period" => [
                    "start" => $endIso,
                    "end" => $endIso,
                ],
            ];
        }

        $data = [
            "resourceType" => "Encounter",
            "status" => $status,
            "class" => [
                "system" => "http://terminology.hl7.org/CodeSystem/v3-ActCode",
                "code" => $classCode,
                "display" => $classDisplay
            ],
            "subject" => [
                "reference" => "Patient/" . $request->patient_id,
                "display" => $request->patient_name,
            ],
            "participant" => [
                [
                    "type" => [
                        [
                            "coding" => [
                                [
                                    "system" => "http://terminology.hl7.org/CodeSystem/v3-ParticipationType",
                                    "code" => "ATND",
                                    "display" => "attender"
                                ]
                            ]
                        ]
                    ],
                    "individual" => [
                        "reference" => "Practitioner/" . $request->practitioner_id,
                        "display" => $request->practitioner_name,
                    ]
                ]
            ],
            "period" => array_filter([
                "start" => $startIso,
                "end" => $request->input('end') ?: ($status === 'finished' ? $startIso : null),
            ]),
            "location" => [
                [
                    "location" => [
                        "reference" => "Location/" . $request->location_id,
                        "display" => $request->location_name,
                    ]
                ]
            ],
            "statusHistory" => $statusHistory,
            "serviceProvider" => [
                "reference" => "Organization/" . $request->organization_id
            ],
            "identifier" => [
                [
                    "system" => "http://sys-ids.kemkes.go.id/encounter/" . $request->organization_id,
                    "value" => $request->encounter_id
                ]
            ]
        ];
        $response = $this->sendSatuSehatRequest('POST', '/Encounter', $data);
        $res = $response->json();
        return $this->responseSatuSehat($res);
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

        if (!$orgId || !$patientId || !$practitionerId || !$locationId) {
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
                            'reference' => 'Location/' . $hist->id_location,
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
                    'reference' => 'Location/' . $locationId,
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
                    'system' => 'http://sys-ids.kemkes.go.id/encounter/' . $orgId,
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
                'reference' => 'Patient/' . $patientId,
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
                        'reference' => 'Practitioner/' . $practitionerId,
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
                'reference' => 'Organization/' . $orgId,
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

        $isUpdate = !empty($kunjungan->idencounter);
        $method = $isUpdate ? 'PUT' : 'POST';
        $endpoint = $isUpdate ? '/Encounter/' . $kunjungan->idencounter : '/Encounter';
        if ($isUpdate) {
            $payload['id'] = $kunjungan->idencounter;
        }

        $response = $this->sendSatuSehatRequest($method, $endpoint, $payload);
        $res = $response->json();
        $satusehatId = $res['id'] ?? $kunjungan->idencounter;
        $success = $response->successful() && !empty($satusehatId);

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
                ? 'Encounter berhasil disinkronkan (' . $satusehatId . ').'
                : ($res['issue'][0]['diagnostics'] ?? 'Gagal sinkronisasi Encounter ke SatuSehat.'),
        ];
    }
}
