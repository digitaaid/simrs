<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LocationController extends SatuSehatController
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
     * GET Location by ID: {{base_url}}/Location/:id
     */
    public function location_by_id(Request $request)
    {
        $id = trim((string) $request->input('id', ''));
        $response = $this->sendSatuSehatRequest('GET', '/Location/'.$id);

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * GET Location by Name: {{base_url}}/Location?name={name}
     */
    public function location_search_by_name(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        $response = $this->sendSatuSehatRequest('GET', '/Location?name='.urlencode($name));

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * GET Location by Organization ID: {{base_url}}/Location?organization={{Org_id}}
     */
    public function location_search_by_org(Request $request)
    {
        $api = PengaturanSatuSehat::firstOrFail();
        $orgId = trim((string) ($request->input('organization') ?: $api->kode));
        $response = $this->sendSatuSehatRequest('GET', '/Location?organization='.urlencode($orgId));

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * Bangun payload FHIR Location sesuai referensi Postman collection.
     *
     * @return array<string, mixed>
     */
    protected function buildLocationPayload(Request $request, PengaturanSatuSehat $api, ?string $resourceId = null): array
    {
        $parentOrgId = trim((string) ($request->organization_id ?: $api->kode));
        $physicalCode = trim((string) ($request->input('physical_type_code') ?: 'ro'));
        $physicalDisplay = trim((string) ($request->input('physical_type_display') ?: 'Room'));

        $adminExt = [
            ['url' => 'province', 'valueCode' => (string) $request->province],
            ['url' => 'city', 'valueCode' => (string) $request->city],
            ['url' => 'district', 'valueCode' => (string) $request->district],
            ['url' => 'village', 'valueCode' => (string) $request->village],
        ];
        if (! empty($request->rt)) {
            $adminExt[] = ['url' => 'rt', 'valueCode' => (string) $request->rt];
        }
        if (! empty($request->rw)) {
            $adminExt[] = ['url' => 'rw', 'valueCode' => (string) $request->rw];
        }

        $payload = [
            'resourceType' => 'Location',
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/location/'.trim((string) ($api->kode ?: $parentOrgId)),
                    'value' => (string) $request->identifier,
                ],
            ],
            'status' => (string) ($request->input('status') ?: 'active'),
            'name' => (string) $request->name,
            'description' => (string) $request->description,
            'mode' => 'instance',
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
                'use' => 'work',
                'line' => [
                    (string) $request->address,
                ],
                'city' => trim((string) (Pengaturan::current()->kota ?: $request->city)),
                'postalCode' => (string) $request->postalCode,
                'country' => 'ID',
                'extension' => [
                    [
                        'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode',
                        'extension' => $adminExt,
                    ],
                ],
            ],
            'physicalType' => [
                'coding' => [
                    [
                        'system' => 'http://terminology.hl7.org/CodeSystem/location-physical-type',
                        'code' => $physicalCode,
                        'display' => $physicalDisplay,
                    ],
                ],
            ],
            'position' => [
                'longitude' => (float) ($request->longitude ?? 0),
                'latitude' => (float) ($request->latitude ?? 0),
                'altitude' => (float) ($request->altitude ?? 0),
            ],
            'managingOrganization' => [
                'reference' => 'Organization/'.$parentOrgId,
            ],
        ];

        if ($resourceId !== null && $resourceId !== '') {
            $payload = array_merge(['resourceType' => 'Location', 'id' => $resourceId], $payload);
        }

        return $payload;
    }

    /**
     * POST Create Location: {{base_url}}/Location
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'organization_id' => 'required|string',
            'identifier' => 'required|string',
            'name' => 'required|string',
            'description' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'url' => 'required|string',
            'address' => 'required|string',
            'postalCode' => 'required|string',
            'province' => 'required|string',
            'city' => 'required|string',
            'district' => 'required|string',
            'village' => 'required|string',
            'longitude' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'altitude' => 'nullable|numeric',
        ], [
            'organization_id.required' => 'Organization ID unit belum diisi.',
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
                    'message' => 'Data Belum Lengkap: '.$validator->errors()->first(),
                    'code' => 400,
                ],
            ]));
        }

        $api = PengaturanSatuSehat::firstOrFail();
        $data = $this->buildLocationPayload($request, $api);
        $response = $this->sendSatuSehatRequest('POST', '/Location', $data);

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * Buat Location Unit di Satu Sehat dari PengaturanSatuSehat & Unit lokal.
     */
    public function location_create(Request $request)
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
            'organization_id' => trim((string) ($request->idorganization ?: $unit->idorganization ?: '')),
            'identifier' => (string) $unit->kode,
            'name' => (string) $unit->nama,
            'description' => trim('Unit '.$unit->nama.($unit->lokasi ? ' Lokasi '.$unit->lokasi : '')),
            'status' => 'active',
            'phone' => trim((string) ($api->phone ?: $pengaturan->telepon ?: '')),
            'email' => trim((string) ($api->email ?: $pengaturan->email ?: '')),
            'url' => trim((string) ($api->url ?: $pengaturan->website ?: '')),
            'address' => trim((string) ($api->address ?: $pengaturan->alamat ?: '')),
            'postalCode' => trim((string) ($api->postalCode ?? '')),
            'province' => trim((string) ($api->province ?? '')),
            'city' => trim((string) ($api->city ?? '')),
            'district' => trim((string) ($api->district ?? '')),
            'village' => trim((string) ($api->village ?? '')),
            'longitude' => 0,
            'latitude' => 0,
            'altitude' => 0,
            'physical_type_code' => 'ro',
            'physical_type_display' => 'Room',
        ]);

        $res = $this->store($payload);
        $code = (int) data_get($res, 'metadata.code', 500);
        $resourceType = data_get($res, 'response.resourceType');
        $locId = data_get($res, 'response.id');

        if ($code === 200 && $resourceType === 'Location' && ! empty($locId)) {
            $unit->update(['idlocation' => $locId]);
        }

        return $res;
    }

    /**
     * PUT Update Location: {{base_url}}/Location/:id
     */
    public function location_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'organization_id' => 'required|string',
            'identifier' => 'required|string',
            'name' => 'required|string',
            'description' => 'required|string',
            'status' => 'required|in:active,suspended,inactive',
            'phone' => 'required|string',
            'email' => 'required|email',
            'url' => 'required|string',
            'address' => 'required|string',
            'postalCode' => 'required|string',
            'province' => 'required|string',
            'city' => 'required|string',
            'district' => 'required|string',
            'village' => 'required|string',
            'longitude' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'altitude' => 'nullable|numeric',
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
        $locResourceId = trim((string) $request->input('id'));
        $data = $this->buildLocationPayload($request, $api, $locResourceId);
        $response = $this->sendSatuSehatRequest('PUT', '/Location/'.$locResourceId, $data);

        return $this->formatSatuSehatResponse($response);
    }
}
