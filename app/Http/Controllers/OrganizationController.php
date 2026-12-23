<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrganizationController extends SatuSehatController
{
    /**
     * Normalisasi response HTTP dari Satu Sehat agar aman bila terjadi error jaringan / OperationOutcome.
     */
    protected function formatSatuSehatResponse($httpResponse)
    {
        $data = $httpResponse->json();
        if (! is_array($data) || ! isset($data['resourceType'])) {
            return json_decode(json_encode([
                'response' => $data ?? $httpResponse->body(),
                'metadata' => [
                    'message' => 'Gagal menghubungi server Satu Sehat (HTTP '.$httpResponse->status().')',
                    'code' => $httpResponse->status() ?: 500,
                ],
            ]));
        }

        if ($data['resourceType'] === 'OperationOutcome') {
            $msg = $data['issue'][0]['diagnostics']
                ?? $data['issue'][0]['details']['text']
                ?? $data['issue'][0]['code']
                ?? 'OperationOutcome error';

            return json_decode(json_encode([
                'response' => $data,
                'metadata' => [
                    'message' => $msg,
                    'code' => $httpResponse->status() >= 400 ? $httpResponse->status() : 500,
                ],
            ]));
        }

        return $this->responseSatuSehat($data);
    }

    /**
     * GET Organization by ID: {{base_url}}/Organization/{id}
     */
    public function organization_by_id(Request $request)
    {
        $id = trim((string) $request->input('id', ''));
        $response = $this->sendSatuSehatRequest('GET', '/Organization/'.$id);

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * GET Organization by Name: {{base_url}}/Organization?name={name}
     */
    public function organization_search_by_name(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        $response = $this->sendSatuSehatRequest('GET', '/Organization?name='.urlencode($name));

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * GET Organization by PartOf: {{base_url}}/Organization?partof={{Org_id}}
     */
    public function organization_search_by_partof(Request $request)
    {
        $api = PengaturanSatuSehat::firstOrFail();
        $partOf = trim((string) ($request->input('partof') ?: $api->kode));
        $response = $this->sendSatuSehatRequest('GET', '/Organization?partof='.urlencode($partOf));

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * POST Create Organization: {{base_url}}/Organization
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'organization_id' => 'required|string',
            'identifier' => 'required|string',
            'name' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'url' => 'required|string',
            'address' => 'required|string',
            'postalCode' => 'required|string',
            'province' => 'required|string',
            'city' => 'required|string',
            'district' => 'required|string',
            'village' => 'required|string',
        ], [
            'organization_id.required' => 'Organization ID induk (kode faskes Satu Sehat) belum diisi pada Pengaturan Satu Sehat.',
            'phone.required' => 'Nomor telepon faskes wajib diisi pada Pengaturan Satu Sehat.',
            'email.required' => 'Email faskes wajib diisi pada Pengaturan Satu Sehat.',
            'url.required' => 'Website/URL faskes wajib diisi pada Pengaturan Satu Sehat.',
            'address.required' => 'Alamat faskes wajib diisi pada Pengaturan Satu Sehat.',
            'postalCode.required' => 'Kode pos faskes wajib diisi pada Pengaturan Satu Sehat.',
            'province.required' => 'Kode provinsi faskes wajib diisi pada Pengaturan Satu Sehat.',
            'city.required' => 'Kode kabupaten/kota faskes wajib diisi pada Pengaturan Satu Sehat.',
            'district.required' => 'Kode kecamatan faskes wajib diisi pada Pengaturan Satu Sehat.',
            'village.required' => 'Kode kelurahan/desa faskes wajib diisi pada Pengaturan Satu Sehat.',
        ]);

        if ($validator->fails()) {
            return json_decode(json_encode([
                'metadata' => [
                    'message' => $validator->errors()->first(),
                    'code' => 400,
                ],
            ]));
        }

        $api = PengaturanSatuSehat::firstOrFail();
        $parentOrgId = trim((string) ($request->organization_id ?: $api->kode));
        $typeCode = trim((string) ($request->input('type_code') ?: 'dept'));
        $typeDisplay = trim((string) ($request->input('type_display') ?: 'Hospital Department'));

        $data = [
            'resourceType' => 'Organization',
            'active' => true,
            'identifier' => [
                [
                    'use' => 'official',
                    'system' => 'http://sys-ids.kemkes.go.id/organization/'.$parentOrgId,
                    'value' => (string) $request->identifier,
                ],
            ],
            'type' => [
                [
                    'coding' => [
                        [
                            'system' => 'http://terminology.hl7.org/CodeSystem/organization-type',
                            'code' => $typeCode,
                            'display' => $typeDisplay,
                        ],
                    ],
                ],
            ],
            'name' => (string) $request->name,
            'telecom' => [
                [
                    'system' => 'phone',
                    'value' => (string) $request->phone,
                    'use' => 'work',
                ],
                [
                    'system' => 'email',
                    'value' => (string) $request->email,
                    'use' => 'work',
                ],
                [
                    'system' => 'url',
                    'value' => (string) $request->url,
                    'use' => 'work',
                ],
            ],
            'address' => [
                [
                    'use' => 'work',
                    'type' => 'both',
                    'line' => [
                        (string) $request->address,
                    ],
                    'city' => trim((string) (Pengaturan::current()->kota ?: $request->city)),
                    'postalCode' => (string) $request->postalCode,
                    'country' => 'ID',
                    'extension' => [
                        [
                            'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode',
                            'extension' => [
                                [
                                    'url' => 'province',
                                    'valueCode' => (string) $request->province,
                                ],
                                [
                                    'url' => 'city',
                                    'valueCode' => (string) $request->city,
                                ],
                                [
                                    'url' => 'district',
                                    'valueCode' => (string) $request->district,
                                ],
                                [
                                    'url' => 'village',
                                    'valueCode' => (string) $request->village,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'partOf' => [
                'reference' => 'Organization/'.$parentOrgId,
            ],
        ];

        $response = $this->sendSatuSehatRequest('POST', '/Organization', $data);

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * Buat Organization Unit di Satu Sehat dari PengaturanSatuSehat & Unit lokal.
     */
    public function organization_create(Request $request)
    {
        $unit = Unit::query()->where('kode', $request->kode)->first();
        if (! $unit) {
            return json_decode(json_encode([
                'metadata' => [
                    'message' => 'Unit tidak ditemukan.',
                    'code' => 404,
                ],
            ]));
        }

        $api = PengaturanSatuSehat::firstOrFail();
        $pengaturan = Pengaturan::current();

        $payload = new Request([
            'organization_id' => trim((string) ($api->kode ?? '')),
            'identifier' => (string) $unit->nama,
            'name' => (string) $unit->nama,
            'phone' => trim((string) ($api->phone ?: $pengaturan->telepon ?: '')),
            'email' => trim((string) ($api->email ?: $pengaturan->email ?: '')),
            'url' => trim((string) ($api->url ?: $pengaturan->website ?: '')),
            'address' => trim((string) ($api->address ?: $pengaturan->alamat ?: '')),
            'postalCode' => trim((string) ($api->postalCode ?? '')),
            'province' => trim((string) ($api->province ?? '')),
            'city' => trim((string) ($api->city ?? '')),
            'district' => trim((string) ($api->district ?? '')),
            'village' => trim((string) ($api->village ?? '')),
            'type_code' => 'dept',
            'type_display' => 'Hospital Department',
        ]);

        $res = $this->store($payload);
        $code = (int) data_get($res, 'metadata.code', 500);
        $resourceType = data_get($res, 'response.resourceType');
        $orgId = data_get($res, 'response.id');

        if ($code === 200 && $resourceType === 'Organization' && ! empty($orgId)) {
            $unit->update(['idorganization' => $orgId]);
        }

        return $res;
    }

    /**
     * PUT Update Organization: {{base_url}}/Organization/:id
     */
    public function organization_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'organization_id' => 'required|string',
            'identifier' => 'required|string',
            'name' => 'required|string',
            'active' => 'nullable|boolean',
            'phone' => 'required|string',
            'email' => 'required|email',
            'url' => 'required|string',
            'address' => 'required|string',
            'postalCode' => 'required|string',
            'province' => 'required|string',
            'city' => 'required|string',
            'district' => 'required|string',
            'village' => 'required|string',
        ]);

        if ($validator->fails()) {
            return json_decode(json_encode([
                'metadata' => [
                    'message' => $validator->errors()->first(),
                    'code' => 400,
                ],
            ]));
        }

        $api = PengaturanSatuSehat::firstOrFail();
        $orgResourceId = trim((string) $request->input('id'));
        $parentOrgId = trim((string) ($request->organization_id ?: $api->kode));
        $typeCode = trim((string) ($request->input('type_code') ?: 'dept'));
        $typeDisplay = trim((string) ($request->input('type_display') ?: 'Hospital Department'));

        $data = [
            'resourceType' => 'Organization',
            'id' => $orgResourceId,
            'active' => (bool) $request->input('active', true),
            'identifier' => [
                [
                    'use' => 'official',
                    'system' => 'http://sys-ids.kemkes.go.id/organization/'.$parentOrgId,
                    'value' => (string) $request->identifier,
                ],
            ],
            'type' => [
                [
                    'coding' => [
                        [
                            'system' => 'http://terminology.hl7.org/CodeSystem/organization-type',
                            'code' => $typeCode,
                            'display' => $typeDisplay,
                        ],
                    ],
                ],
            ],
            'name' => (string) $request->name,
            'telecom' => [
                [
                    'system' => 'phone',
                    'value' => (string) $request->phone,
                    'use' => 'work',
                ],
                [
                    'system' => 'email',
                    'value' => (string) $request->email,
                    'use' => 'work',
                ],
                [
                    'system' => 'url',
                    'value' => (string) $request->url,
                    'use' => 'work',
                ],
            ],
            'address' => [
                [
                    'use' => 'work',
                    'type' => 'both',
                    'line' => [
                        (string) $request->address,
                    ],
                    'city' => trim((string) (Pengaturan::current()->kota ?: $request->city)),
                    'postalCode' => (string) $request->postalCode,
                    'country' => 'ID',
                    'extension' => [
                        [
                            'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode',
                            'extension' => [
                                [
                                    'url' => 'province',
                                    'valueCode' => (string) $request->province,
                                ],
                                [
                                    'url' => 'city',
                                    'valueCode' => (string) $request->city,
                                ],
                                [
                                    'url' => 'district',
                                    'valueCode' => (string) $request->district,
                                ],
                                [
                                    'url' => 'village',
                                    'valueCode' => (string) $request->village,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'partOf' => [
                'reference' => 'Organization/'.$parentOrgId,
            ],
        ];

        $response = $this->sendSatuSehatRequest('PUT', '/Organization/'.$orgResourceId, $data);

        return $this->formatSatuSehatResponse($response);
    }
}
