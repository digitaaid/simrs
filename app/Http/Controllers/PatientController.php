<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\PengaturanSatuSehat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Laravolt\Indonesia\Models\Kabupaten;
use Laravolt\Indonesia\Models\Kecamatan;
use Laravolt\Indonesia\Models\Kelurahan;
use Laravolt\Indonesia\Models\Provinsi;

class PatientController extends SatuSehatController
{
    /**
     * Normalisasi response HTTP dari Satu Sehat agar aman jika terjadi error jaringan / non-JSON.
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

        // Tangani OperationOutcome dengan detail pesan diagnostics jika ada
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
     * GET Patient by NIK: {{base_url}}/Patient?identifier=https://fhir.kemkes.go.id/id/nik|{nik}
     */
    public function patient_by_nik(Request $request)
    {
        $api = PengaturanSatuSehat::firstOrFail();
        $url = rtrim($api->baseUrl, '/').'/Patient?identifier=https://fhir.kemkes.go.id/id/nik|'.trim($request->nik);
        $response = $this->sendSatuSehatRequest('GET', $url);

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * GET Patient by IHS Number: {{base_url}}/Patient/{id}
     */
    public function patient_by_id(Request $request)
    {
        $api = PengaturanSatuSehat::firstOrFail();
        $url = rtrim($api->baseUrl, '/').'/Patient/'.trim($request->idpatient);
        $response = $this->sendSatuSehatRequest('GET', $url);

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * Sinkronisasi IHS Number (idpatient) ke database lokal berdasarkan NIK.
     */
    public function get_patient_id(Request $request)
    {
        $norm = trim((string) ($request->norm ?? ''));
        $nikInput = trim((string) ($request->nik ?? ''));

        $pasien = $norm !== ''
            ? Pasien::where('norm', $norm)->first()
            : ($nikInput !== '' ? Pasien::where('nik', $nikInput)->first() : null);

        $nik = $nikInput !== '' ? $nikInput : trim((string) ($pasien?->nik ?? ''));

        if ($nik === '') {
            return json_decode(json_encode([
                'metadata' => [
                    'message' => 'Pasien belum memiliki NIK',
                    'code' => 404,
                ],
            ]));
        }

        $res = $this->patient_by_nik(new Request(['nik' => $nik]));
        if ($res->metadata->code == 200) {
            if (! empty($res->response->entry)) {
                $id = $res->response->entry[0]->resource->id ?? null;
                if ($id && $pasien) {
                    $pasien->update([
                        'idpatient' => $id,
                    ]);
                }
            } else {
                return json_decode(json_encode([
                    'response' => $res->response,
                    'metadata' => [
                        'message' => 'Data Pasien Tidak Ditemukan Di Server Satu Sehat',
                        'code' => 404,
                    ],
                ]));
            }
        }

        return $res;
    }

    /**
     * POST Create Patient by NIK: {{base_url}}/Patient
     */
    public function patient_create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required|string',
            'nama' => 'required|string',
            'gender' => 'required|string',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required|string',
            'province_code' => 'required|string',
            'city_code' => 'required|string',
            'district_code' => 'required|string',
            'village_code' => 'required|string',
        ], [
            'province_code.required' => 'Kode wilayah provinsi pasien wajib diisi untuk pendaftaran Patient SatuSehat.',
            'city_code.required' => 'Kode wilayah kabupaten/kota pasien wajib diisi untuk pendaftaran Patient SatuSehat.',
            'district_code.required' => 'Kode wilayah kecamatan pasien wajib diisi untuk pendaftaran Patient SatuSehat.',
            'village_code.required' => 'Kode wilayah kelurahan/desa pasien wajib diisi untuk pendaftaran Patient SatuSehat.',
        ]);

        if ($validator->fails()) {
            return json_decode(json_encode([
                'metadata' => [
                    'message' => $validator->errors()->first(),
                    'code' => 400,
                ],
            ]));
        }

        $gender = $this->mapGender($request->gender);
        $marital = $this->mapMaritalStatus($request->marital_status ?? 'U');
        $adminExt = $this->buildAdministrativeExtension($request);

        $payload = [
            'resourceType' => 'Patient',
            'meta' => [
                'profile' => [
                    'https://fhir.kemkes.go.id/r4/StructureDefinition/Patient',
                ],
            ],
            'identifier' => [
                [
                    'use' => 'official',
                    'system' => 'https://fhir.kemkes.go.id/id/nik',
                    'value' => (string) $request->nik,
                ],
            ],
            'active' => true,
            'name' => [
                [
                    'use' => 'official',
                    'text' => (string) $request->nama,
                ],
            ],
            'gender' => $gender,
            'birthDate' => date('Y-m-d', strtotime($request->tgl_lahir)),
            'deceasedBoolean' => (bool) ($request->deceased ?? false),
            'address' => [
                array_filter([
                    'use' => 'home',
                    'line' => [(string) $request->alamat],
                    'city' => $request->city_name ?: ($request->kabupaten_id ?: '-'),
                    'postalCode' => (string) ($request->postal_code ?? ''),
                    'country' => 'ID',
                    'extension' => $adminExt,
                ], fn ($v) => $v !== null && $v !== ''),
            ],
            'maritalStatus' => $marital,
            'multipleBirthInteger' => (int) ($request->multiple_birth ?? 0),
            'communication' => [
                [
                    'language' => [
                        'coding' => [
                            [
                                'system' => 'urn:ietf:bcp:47',
                                'code' => 'id-ID',
                                'display' => 'Indonesian',
                            ],
                        ],
                        'text' => 'Indonesian',
                    ],
                    'preferred' => true,
                ],
            ],
        ];

        if (! empty($request->contact_name) || ! empty($request->contact_phone)) {
            $contact = [
                'relationship' => [
                    [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/v2-0131',
                                'code' => 'C',
                            ],
                        ],
                    ],
                ],
            ];
            if (! empty($request->contact_name)) {
                $contact['name'] = [
                    'use' => 'official',
                    'text' => (string) $request->contact_name,
                ];
            }
            if (! empty($request->contact_phone)) {
                $contact['telecom'] = [
                    [
                        'system' => 'phone',
                        'value' => (string) $request->contact_phone,
                        'use' => 'mobile',
                    ],
                ];
            }
            $payload['contact'] = [$contact];
        }

        $api = PengaturanSatuSehat::firstOrFail();
        $url = rtrim($api->baseUrl, '/').'/Patient';
        $response = $this->sendSatuSehatRequest('POST', $url, $payload);

        $res = $this->formatSatuSehatResponse($response);

        // Simpan idpatient jika berhasil create di Satu Sehat
        if ($res->metadata->code == 200) {
            $newId = $res->response->id
                ?? $res->response->data->patient_id
                ?? null;

            if ($newId && $request->norm) {
                Pasien::where('norm', $request->norm)->update([
                    'idpatient' => $newId,
                ]);
            } elseif ($newId && $request->nik) {
                Pasien::where('nik', $request->nik)->update([
                    'idpatient' => $newId,
                ]);
            }
        }

        return $res;
    }

    /**
     * PATCH Update Patient: {{base_url}}/Patient/{idpatient}
     */
    public function patient_patch(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idpatient' => 'required|string',
            'nik' => 'required|string',
            'nama' => 'required|string',
            'gender' => 'required|string',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required|string',
        ]);

        if ($validator->fails()) {
            return json_decode(json_encode([
                'metadata' => [
                    'message' => $validator->errors()->first(),
                    'code' => 400,
                ],
            ]));
        }

        $gender = $this->mapGender($request->gender);
        $birthDate = date('Y-m-d', strtotime($request->tgl_lahir));
        $marital = $this->mapMaritalStatus($request->marital_status ?? 'U');
        $adminExt = $this->buildAdministrativeExtension($request);

        // Nilai untuk op "test": gunakan nilai eksisting dari server jika dikirim, jika tidak gunakan nilai baru
        $testName = $request->existing_nama ?: (string) $request->nama;
        $testGender = $request->existing_gender ? $this->mapGender($request->existing_gender) : $gender;
        $testBirthDate = $request->existing_tgl_lahir ? date('Y-m-d', strtotime($request->existing_tgl_lahir)) : $birthDate;

        $patchOps = [
            [
                'op' => 'test',
                'path' => '/name',
                'value' => [
                    [
                        'use' => 'official',
                        'text' => $testName,
                    ],
                ],
            ],
            [
                'op' => 'replace',
                'path' => '/name',
                'value' => [
                    [
                        'use' => 'official',
                        'text' => (string) $request->nama,
                    ],
                ],
            ],
            [
                'op' => 'test',
                'path' => '/gender',
                'value' => $testGender,
            ],
            [
                'op' => 'replace',
                'path' => '/gender',
                'value' => $gender,
            ],
            [
                'op' => 'test',
                'path' => '/birthDate',
                'value' => $testBirthDate,
            ],
            [
                'op' => 'replace',
                'path' => '/birthDate',
                'value' => $birthDate,
            ],
            [
                'op' => 'replace',
                'path' => '/identifier',
                'value' => [
                    [
                        'system' => 'https://fhir.kemkes.go.id/id/nik',
                        'use' => 'official',
                        'value' => (string) $request->nik,
                    ],
                    [
                        'system' => 'https://fhir.kemkes.go.id/id/ihs-number',
                        'use' => 'official',
                        'value' => (string) $request->idpatient,
                    ],
                ],
            ],
            [
                'op' => 'replace',
                'path' => '/maritalStatus',
                'value' => $marital,
            ],
            [
                'op' => 'replace',
                'path' => '/address',
                'value' => [
                    array_filter([
                        'use' => 'home',
                        'line' => [(string) $request->alamat],
                        'city' => $request->city_name ?: ($request->kabupaten_id ?: '-'),
                        'postalCode' => (string) ($request->postal_code ?? ''),
                        'country' => 'ID',
                        'extension' => $adminExt,
                    ], fn ($v) => $v !== null && $v !== ''),
                ],
            ],
        ];

        $api = PengaturanSatuSehat::firstOrFail();
        $url = rtrim($api->baseUrl, '/').'/Patient/'.trim($request->idpatient);
        $response = $this->sendSatuSehatRequest(
            'PATCH',
            $url,
            $patchOps,
            ['Content-Type' => 'application/json-patch+json']
        );

        return $this->formatSatuSehatResponse($response);
    }

    /**
     * Resolve kode wilayah (province, city, district, village) dari Laravolt Indonesia.
     */
    public static function resolveAdministrativeCodes(?string $provinsi, ?string $kabupaten, ?string $kecamatan, ?string $desa): array
    {
        $provinsi = trim((string) $provinsi);
        $kabupaten = trim((string) $kabupaten);
        $kecamatan = trim((string) $kecamatan);
        $desa = trim((string) $desa);

        $provCode = '';
        $cityCode = '';
        $cityName = $kabupaten;
        $distCode = '';
        $villCode = '';

        if ($provinsi !== '') {
            $prov = Provinsi::where('code', $provinsi)
                ->orWhere('name', $provinsi)
                ->first();
            if ($prov) {
                $provCode = $prov->code;
            }
        }

        if ($kabupaten !== '') {
            $kab = Kabupaten::where('code', $kabupaten)
                ->orWhere('name', $kabupaten)
                ->first();

            if (! $kab) {
                $normalizedKab = preg_replace('/^KAB\.?\s+/i', 'KABUPATEN ', $kabupaten);
                $kabQuery = Kabupaten::query();
                if ($provCode !== '') {
                    $kabQuery->where('province_code', $provCode);
                }
                $kab = (clone $kabQuery)->where('name', $normalizedKab)->first()
                    ?? (clone $kabQuery)->where('name', 'KABUPATEN '.$kabupaten)->first()
                    ?? (clone $kabQuery)->where('name', 'KOTA '.$kabupaten)->first()
                    ?? $kabQuery->where('name', 'like', '%'.$kabupaten.'%')->first();
            }

            if ($kab) {
                $cityCode = $kab->code;
                $cityName = $kab->name;
                if ($provCode === '') {
                    $provCode = $kab->province_code;
                }
            }
        }

        if ($kecamatan !== '') {
            $kecQuery = Kecamatan::query();
            if ($cityCode !== '') {
                $kec = (clone $kecQuery)->where('city_code', $cityCode)
                    ->where(fn ($q) => $q->where('code', $kecamatan)->orWhere('name', $kecamatan))
                    ->first();
            } else {
                $kec = null;
            }

            if (! $kec) {
                $kec = Kecamatan::where('code', $kecamatan)->orWhere('name', $kecamatan)->first();
            }

            if ($kec) {
                $distCode = $kec->code;
                if ($cityCode === '') {
                    $cityCode = $kec->city_code;
                }
            }
        }

        if ($desa !== '') {
            $desQuery = Kelurahan::query();
            if ($distCode !== '') {
                $des = (clone $desQuery)->where('district_code', $distCode)
                    ->where(fn ($q) => $q->where('code', $desa)->orWhere('name', $desa))
                    ->first();
            } else {
                $des = null;
            }

            if (! $des) {
                $des = Kelurahan::where('code', $desa)->orWhere('name', $desa)->first();
            }

            if ($des) {
                $villCode = $des->code;
                if ($distCode === '') {
                    $distCode = $des->district_code;
                }
            }
        }

        // Back-fill hierarki ke atas jika hanya level bawah yang terisi/cocok
        if ($distCode !== '' && $cityCode === '') {
            $kec = Kecamatan::where('code', $distCode)->first();
            if ($kec) {
                $cityCode = $kec->city_code;
            }
        }

        if ($cityCode !== '' && ($provCode === '' || $cityName === '')) {
            $kab = Kabupaten::where('code', $cityCode)->first();
            if ($kab) {
                if ($provCode === '') {
                    $provCode = $kab->province_code;
                }
                if ($cityName === '') {
                    $cityName = $kab->name;
                }
            }
        }

        return [
            'province' => $provCode,
            'city' => $cityCode,
            'city_name' => $cityName,
            'district' => $distCode,
            'village' => $villCode,
        ];
    }

    protected function buildAdministrativeExtension(Request $request): ?array
    {
        $extItems = [];
        if (! empty($request->province_code)) {
            $extItems[] = ['url' => 'province', 'valueCode' => (string) $request->province_code];
        }
        if (! empty($request->city_code)) {
            $extItems[] = ['url' => 'city', 'valueCode' => (string) $request->city_code];
        }
        if (! empty($request->district_code)) {
            $extItems[] = ['url' => 'district', 'valueCode' => (string) $request->district_code];
        }
        if (! empty($request->village_code)) {
            $extItems[] = ['url' => 'village', 'valueCode' => (string) $request->village_code];
        }
        if (! empty($request->rw)) {
            $extItems[] = ['url' => 'rw', 'valueCode' => (string) $request->rw];
        }
        if (! empty($request->rt)) {
            $extItems[] = ['url' => 'rt', 'valueCode' => (string) $request->rt];
        }

        if (empty($extItems)) {
            return null;
        }

        return [
            [
                'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode',
                'extension' => $extItems,
            ],
        ];
    }

    protected function mapGender(?string $gender): string
    {
        $g = strtolower((string) $gender);

        return match ($g) {
            'l', 'laki-laki', 'male', 'm' => 'male',
            'p', 'perempuan', 'female', 'f' => 'female',
            default => 'unknown',
        };
    }

    protected function mapMaritalStatus(?string $code): array
    {
        $map = [
            'S' => 'Single',
            'M' => 'Married',
            'U' => 'Unmarried',
            'D' => 'Divorced',
            'W' => 'Widowed',
        ];
        $upper = strtoupper((string) $code);
        $selectedCode = array_key_exists($upper, $map) ? $upper : 'U';
        $display = $map[$selectedCode];

        return [
            'coding' => [
                [
                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-MaritalStatus',
                    'code' => $selectedCode,
                    'display' => $display,
                ],
            ],
            'text' => $display,
        ];
    }
}
