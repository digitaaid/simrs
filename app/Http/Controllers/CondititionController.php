<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CondititionController extends SatuSehatController
{
    public const CLINICAL_STATUS_DISPLAY = [
        'active' => 'Active',
        'recurrence' => 'Recurrence',
        'relapse' => 'Relapse',
        'inactive' => 'Inactive',
        'remission' => 'Remission',
        'resolved' => 'Resolved',
    ];

    public const CATEGORY_DISPLAY = [
        'encounter-diagnosis' => 'Encounter Diagnosis',
        'problem-list-item' => 'Problem List Item',
    ];

    public const CODE_SYSTEMS = [
        'icd-10' => 'http://hl7.org/fhir/sid/icd-10',
        'snomed' => 'http://snomed.info/sct',
    ];

    public function conditition_create(Request $request)
    {
        return $this->condition_create($request);
    }

    public function condition_create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code_idc10' => 'required|string',
            'name_icd10' => 'required|string',
            'patient_id' => 'required|string',
            'patient_name' => 'required|string',
            'encounter_id' => 'required|string',
            'clinical_status' => 'nullable|string|in:active,recurrence,relapse,inactive,remission,resolved',
            'category' => 'nullable|string|in:encounter-diagnosis,problem-list-item',
            'code_system' => 'nullable|string|in:icd-10,snomed',
            'encounter_display' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Data Belum Lengkap '.$validator->errors()->first(), 400);
        }

        $clinicalStatus = (string) ($request->input('clinical_status') ?: 'active');
        $categoryCode = (string) ($request->input('category') ?: 'encounter-diagnosis');
        $codeSystemKey = (string) ($request->input('code_system') ?: 'icd-10');
        $codeSystemUrl = self::CODE_SYSTEMS[$codeSystemKey] ?? self::CODE_SYSTEMS['icd-10'];
        $encounterDisplay = trim((string) ($request->input('encounter_display') ?: ('Kunjungan '.$request->input('patient_name'))));

        $data = [
            'resourceType' => 'Condition',
            'clinicalStatus' => [
                'coding' => [
                    [
                        'system' => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                        'code' => $clinicalStatus,
                        'display' => self::CLINICAL_STATUS_DISPLAY[$clinicalStatus] ?? 'Active',
                    ],
                ],
            ],
            'category' => [
                [
                    'coding' => [
                        [
                            'system' => 'http://terminology.hl7.org/CodeSystem/condition-category',
                            'code' => $categoryCode,
                            'display' => self::CATEGORY_DISPLAY[$categoryCode] ?? 'Encounter Diagnosis',
                        ],
                    ],
                ],
            ],
            'code' => [
                'coding' => [
                    [
                        'system' => $codeSystemUrl,
                        'code' => trim((string) $request->input('code_idc10')),
                        'display' => trim((string) $request->input('name_icd10')),
                    ],
                ],
            ],
            'subject' => [
                'reference' => 'Patient/'.trim((string) $request->input('patient_id')),
                'display' => trim((string) $request->input('patient_name')),
            ],
            'encounter' => [
                'reference' => 'Encounter/'.trim((string) $request->input('encounter_id')),
                'display' => $encounterDisplay,
            ],
        ];

        $response = $this->sendSatuSehatRequest('POST', '/Condition', $data);
        $res = $response->json();

        return $this->responseSatuSehat($res);
    }

    public function condition_search(Request $request)
    {
        $patientId = trim((string) $request->input('subject', ''));
        $encounterId = trim((string) $request->input('encounter', ''));

        $params = [];
        if ($patientId !== '') {
            $params['subject'] = $patientId;
        }
        if ($encounterId !== '') {
            $params['encounter'] = $encounterId;
        }

        if ($params === []) {
            return $this->sendError('Minimal isi Subject (Patient IHS) atau Encounter ID untuk pencarian.', 400);
        }

        $query = http_build_query($params);
        $response = $this->sendSatuSehatRequest('GET', '/Condition?'.$query);
        $res = $response->json();

        return $this->responseSatuSehat($res);
    }
}
