<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\PengaturanSatuSehat;
use Illuminate\Http\Request;

class PractitionerController extends SatuSehatController
{
    /**
     * Normalisasi response HTTP dari Satu Sehat.
     */
    protected function formatSatuSehatResponse($httpResponse)
    {
        $data = $httpResponse->json();
        if (!is_array($data) || !isset($data['resourceType'])) {
            return json_decode(json_encode([
                'response' => $data ?? $httpResponse->body(),
                'metadata' => [
                    'message' => 'Gagal menghubungi server Satu Sehat (HTTP ' . $httpResponse->status() . ')',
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
     * GET Practitioner by NIK:
     * {{base_url}}/Practitioner?identifier=https://fhir.kemkes.go.id/id/nik|{nik}
     */
    public function practitioner_by_nik(Request $request)
    {
        $api = PengaturanSatuSehat::firstOrFail();
        $url = rtrim($api->baseUrl, '/') . '/Practitioner?identifier=https://fhir.kemkes.go.id/id/nik|' . trim((string) $request->nik);
        $response = $this->sendSatuSehatRequest('GET', $url);
        return $this->formatSatuSehatResponse($response);
    }

    /**
     * GET Practitioner by IHS / Nakes HIS Number:
     * {{base_url}}/Practitioner/{id}
     */
    public function practitioner_by_id(Request $request)
    {
        $api = PengaturanSatuSehat::firstOrFail();
        $url = rtrim($api->baseUrl, '/') . '/Practitioner/' . trim((string) $request->idpractitioner);
        $response = $this->sendSatuSehatRequest('GET', $url);
        return $this->formatSatuSehatResponse($response);
    }

    /**
     * Sinkronisasi Practitioner ID (idpractitioner) ke tabel dokters berdasarkan NIK.
     */
    public function get_practitioner_id(Request $request)
    {
        $dokter = Dokter::where('nik', $request->nik)->first();
        $nik = trim((string) ($request->nik ?: $dokter?->nik));

        if (!$nik) {
            return json_decode(json_encode([
                'metadata' => [
                    'message' => 'Dokter belum memiliki NIK',
                    'code' => 404,
                ],
            ]));
        }

        $res = $this->practitioner_by_nik(new Request(['nik' => $nik]));
        if ($res->metadata->code == 200) {
            if (!empty($res->response->entry)) {
                $id = $res->response->entry[0]->resource->id;
                if ($dokter) {
                    $dokter->update([
                        'idpractitioner' => $id,
                    ]);
                }
            } else {
                return json_decode(json_encode([
                    'response' => $res->response,
                    'metadata' => [
                        'message' => 'Data Dokter Tidak Ditemukan Di Server Satu Sehat',
                        'code' => 404,
                    ],
                ]));
            }
        }

        return $res;
    }
}
