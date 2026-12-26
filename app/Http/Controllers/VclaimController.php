<?php

namespace App\Http\Controllers;

use App\Models\PengaturanVclaim;
use App\Support\BpjsTimestamp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use LZCompressor\LZString;

class VclaimController extends ApiController
{
    private ?string $lastDecryptKey = null;

    // API VCLAIM
    public function api()
    {
        $api = PengaturanVclaim::first();
        $data['base_url'] = $api->baseUrl ?? null;
        $data['user_id'] = $api->kode ?? null;
        $data['user_key'] = $api->userKey ?? null;
        $data['secret_key'] = $api->secretKey ?? null;

        return json_decode(json_encode($data));
    }

    public function signature()
    {
        $api = $this->api();
        $cons_id = $api->user_id;
        $secretKey = $api->secret_key;
        $userkey = $api->user_key;
        $tStamp = strval(BpjsTimestamp::nowTimestamp($api->base_url ?? null));
        $signature = hash_hmac('sha256', $cons_id.'&'.$tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);
        $data['user_key'] = $userkey;
        $data['x-cons-id'] = $cons_id;
        $data['x-timestamp'] = $tStamp;
        $data['x-signature'] = $encodedSignature;
        $this->lastDecryptKey = $cons_id.$secretKey.$tStamp;

        return $data;
    }

    public static function stringDecrypt($key, $string)
    {
        $encrypt_method = 'AES-256-CBC';
        $key_hash = hex2bin(hash('sha256', $key));
        $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);
        $output = LZString::decompressFromEncodedURIComponent($output);

        return $output;
    }

    public function response_decrypt($response, $signature)
    {
        BpjsTimestamp::syncFromResponse($response);
        $body = json_decode($response->body());
        if (! $body || ! isset($body->metaData)) {
            return $this->sendError('Response dari server BPJS tidak valid (HTTP '.$response->status().')', $response->status() ?: 500);
        }
        $code = $body->metaData->code;
        $message = $body->metaData->message ?? 'Terjadi kesalahan';
        if ($code == 200 || $code == 1) {
            $encrypted = $body->response ?? null;
            $decryptKey = $this->lastDecryptKey ?? ($signature['decrypt_key'] ?? '');
            $data = $encrypted ? json_decode($this->stringDecrypt($decryptKey, $encrypted)) : null;
            if ($code == 1) {
                $code = 200;
            }

            return $this->sendResponse($data, $code);
        } else {
            return $this->sendError($message, $code);
        }
    }

    public function response_no_decrypt($response)
    {
        BpjsTimestamp::syncFromResponse($response);
        $body = json_decode($response->body());
        if (! $body || ! isset($body->metaData)) {
            return $this->sendError('Response dari server BPJS tidak valid (HTTP '.$response->status().')', $response->status() ?: 500);
        }
        $code = $body->metaData->code;
        $message = $body->metaData->message ?? 'Terjadi kesalahan';
        $resData = $body->metaData->response ?? ($body->response ?? null);
        $result = [
            'response' => $resData,
            'metadata' => [
                'message' => $message,
                'code' => $code,
            ],
        ];

        return json_decode(json_encode($result));
    }

    // MONITORING
    public function monitoring_data_kunjungan(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'tanggal' => 'required|date',
                'jenispelayanan' => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'Monitoring/Kunjungan/Tanggal/'.$request->tanggal.'/JnsPelayanan/'.$request->jenispelayanan;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function monitoring_data_klaim(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'tanggalPulang' => 'required|date',
                'jenisPelayanan' => 'required',
                'statusKlaim' => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'Monitoring/Klaim/Tanggal/'.$request->tanggalPulang.'/JnsPelayanan/'.$request->jenisPelayanan.'/Status/'.$request->statusKlaim;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function monitoring_pelayanan_peserta(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nomorkartu' => 'required',
                'tanggalMulai' => 'required|date',
                'tanggalAkhir' => 'required|date',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'monitoring/HistoriPelayanan/NoKartu/'.$request->nomorkartu.'/tglMulai/'.$request->tanggalMulai.'/tglAkhir/'.$request->tanggalAkhir;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function monitoring_klaim_jasaraharja(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'jenisPelayanan' => 'required',
                'tanggalMulai' => 'required|date',
                'tanggalAkhir' => 'required|date',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'monitoring/JasaRaharja/JnsPelayanan/'.$request->jenisPelayanan.'/tglMulai/'.$request->tanggalMulai.'/tglAkhir/'.$request->tanggalAkhir;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    // PESERTA
    public function peserta_nomorkartu(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nomorkartu' => 'required',
                'tanggal' => 'required|date',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'Peserta/nokartu/'.$request->nomorkartu.'/tglSEP/'.$request->tanggal;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 400);
        }
    }

    public function peserta_nik(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nik' => 'required',
                'tanggal' => 'required|date',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'Peserta/nik/'.$request->nik.'/tglSEP/'.$request->tanggal;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 400);
        }
    }

    // REFERENSI
    public function ref_diagnosa(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'diagnosa' => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'referensi/diagnosa/'.$request->diagnosa;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            // throw $th;
            return $this->sendError($th->getMessage(), 400);
        }
    }

    public function ref_procedure(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'procedure' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'referensi/procedure/'.$request->procedure;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_poliklinik(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'poliklinik' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'referensi/poli/'.$request->poliklinik;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_faskes(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'jenisfaskes' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'referensi/faskes/'.$request->nama.'/'.$request->jenisfaskes;

        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_dpjp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenispelayanan' => 'required',
            'tanggal' => 'required|date',
            'kodespesialis' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'referensi/dokter/pelayanan/'.$request->jenispelayanan.'/tglPelayanan/'.$request->tanggal.'/Spesialis/'.$request->kodespesialis;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_provinsi(Request $request)
    {
        $url = $this->api()->base_url.'referensi/propinsi';
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_kabupaten(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodeprovinsi' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'referensi/kabupaten/propinsi/'.$request->kodeprovinsi;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_kecamatan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodekabupaten' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'referensi/kecamatan/kabupaten/'.$request->kodekabupaten;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_diagnosa_prb(Request $request)
    {
        try {
            $url = $this->api()->base_url.'referensi/diagnosaprb';
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function ref_obat_prb(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'obat' => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'referensi/obatprb/'.$request->obat;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function ref_tindakan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tindakan' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'referensi/procedure/'.$request->tindakan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_kelas_rawat(Request $request)
    {
        $url = $this->api()->base_url.'referensi/kelasrawat';
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_dokter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dokter' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'referensi/dokter/'.$request->dokter;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_spesialistik(Request $request)
    {
        $url = $this->api()->base_url.'referensi/spesialistik';
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_ruang_rawat(Request $request)
    {
        $url = $this->api()->base_url.'referensi/ruangrawat';
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_cara_keluar(Request $request)
    {
        $url = $this->api()->base_url.'referensi/carakeluar';
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function ref_pasca_pulang(Request $request)
    {
        $url = $this->api()->base_url.'referensi/pascapulang';
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    // RENCANA KONTROL
    public function suratkontrol_insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSEP' => 'required',
            'tglRencanaKontrol' => 'required|date',
            'kodeDokter' => 'required',
            'poliKontrol' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/insert';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                'noSEP' => $request->noSEP,
                'tglRencanaKontrol' => $request->tglRencanaKontrol,
                'poliKontrol' => $request->poliKontrol,
                'kodeDokter' => $request->kodeDokter,
                'user' => $request->user,
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_insert_v2(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSEP' => 'required',
            'tglRencanaKontrol' => 'required|date',
            'kodeDokter' => 'required',
            'poliKontrol' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/v2/Insert';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $payload = [
            'noSEP' => $request->noSEP,
            'tglRencanaKontrol' => $request->tglRencanaKontrol,
            'poliKontrol' => $request->poliKontrol,
            'kodeDokter' => $request->kodeDokter,
            'user' => $request->user,
        ];
        if (! empty($request->formPRB)) {
            $payload['formPRB'] = $request->formPRB;
        }
        $data = ['request' => $payload];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSuratKontrol' => 'required',
            'noSEP' => 'required',
            'kodeDokter' => 'required',
            'poliKontrol' => 'required',
            'tglRencanaKontrol' => 'required|date',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/Update';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                'noSuratKontrol' => $request->noSuratKontrol,
                'noSEP' => $request->noSEP,
                'kodeDokter' => $request->kodeDokter,
                'poliKontrol' => $request->poliKontrol,
                'tglRencanaKontrol' => $request->tglRencanaKontrol,
                'user' => $request->user,
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->put($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_update_v2(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSuratKontrol' => 'required',
            'noSEP' => 'required',
            'kodeDokter' => 'required',
            'poliKontrol' => 'required',
            'tglRencanaKontrol' => 'required|date',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/v2/Update';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $payload = [
            'noSuratKontrol' => $request->noSuratKontrol,
            'noSEP' => $request->noSEP,
            'kodeDokter' => $request->kodeDokter,
            'poliKontrol' => $request->poliKontrol,
            'tglRencanaKontrol' => $request->tglRencanaKontrol,
            'user' => $request->user,
        ];
        if (! empty($request->formPRB)) {
            $payload['formPRB'] = $request->formPRB;
        }
        $data = ['request' => $payload];
        $response = Http::withHeaders($signature)->timeout(15)->put($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSuratKontrol' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/Delete';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_suratkontrol' => [
                    'noSuratKontrol' => $request->noSuratKontrol,
                    'user' => $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->delete($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_nomor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSuratKontrol' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/noSuratKontrol/'.$request->noSuratKontrol;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_sep(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomorkartu' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/nosep/'.$request->nomorkartu;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_peserta(Request $request)
    {
        if ($request->tanggal) {
            $request['bulan'] = Carbon::parse($request->tanggal)->month;
            $request['tahun'] = Carbon::parse($request->tanggal)->year;
            $request['formatfilter'] = 2;
        }
        $validator = Validator::make($request->all(), [
            'bulan' => 'required',
            'tahun' => 'required',
            'nomorkartu' => 'required',
            'formatfilter' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/ListRencanaKontrol/Bulan/'.sprintf('%02d', $request->bulan).'/Tahun/'.$request->tahun.'/Nokartu/'.$request->nomorkartu.'/filter/'.$request->formatfilter;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_tanggal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tglawal' => 'required|date',
            'tglakhir' => 'required|date',
            'formatfilter' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/ListRencanaKontrol/tglAwal/'.$request->tglawal.'/tglAkhir/'.$request->tglakhir.'/filter/'.$request->formatfilter;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_poli(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor' => 'required',
            'jenisKontrol' => 'required',
            'tglRencanaKontrol' => 'required|date',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/ListSpesialistik/JnsKontrol/'.$request->jenisKontrol.'/nomor/'.$request->nomor.'/TglRencanaKontrol/'.$request->tglRencanaKontrol;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function suratkontrol_dokter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodePoli' => 'required',
            'tglRencanaKontrol' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $jenisKontrol = in_array((string) ($request->jenisKontrol ?? '2'), ['1', '2'], true)
            ? (string) ($request->jenisKontrol ?? '2')
            : '2';
        $url = $this->api()->base_url.'RencanaKontrol/JadwalPraktekDokter/JnsKontrol/'.$jenisKontrol.'/KdPoli/'.$request->kodePoli.'/TglRencanaKontrol/'.$request->tglRencanaKontrol;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    // SPRI
    public function spri_insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noKartu' => 'required',
            'kodeDokter' => 'required',
            'poliKontrol' => 'required',
            'tglRencanaKontrol' => 'required|date',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/InsertSPRI';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                'noKartu' => $request->noKartu,
                'kodeDokter' => $request->kodeDokter,
                'poliKontrol' => $request->poliKontrol,
                'tglRencanaKontrol' => $request->tglRencanaKontrol,
                'user' => $request->user,
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function spri_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSPRI' => 'required',
            'kodeDokter' => 'required',
            'poliKontrol' => 'required',
            'tglRencanaKontrol' => 'required|date',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'RencanaKontrol/UpdateSPRI';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                'noSPRI' => $request->noSPRI,
                'kodeDokter' => $request->kodeDokter,
                'poliKontrol' => $request->poliKontrol,
                'tglRencanaKontrol' => $request->tglRencanaKontrol,
                'user' => $request->user,
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->put($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    // RUJUKAN
    public function rujukan_nomor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomorrujukan' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/'.$request->nomorrujukan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_peserta(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomorkartu' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/List/Peserta/'.$request->nomorkartu;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_peserta_single(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomorkartu' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/Peserta/'.$request->nomorkartu;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_rs_nomor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomorrujukan' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/RS/'.$request->nomorrujukan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_rs_peserta(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomorkartu' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/RS/List/Peserta/'.$request->nomorkartu;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_rs_peserta_single(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomorkartu' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/RS/Peserta/'.$request->nomorkartu;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_jumlah_sep(Request $request)
    {
        // checking request
        $validator = Validator::make($request->all(), [
            'jenisRujukan' => 'required',
            'nomorRujukan' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/JumlahSEP/'.$request->jenisRujukan.'/'.$request->nomorRujukan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function list_rujukan_keluar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tglMulai' => 'required|date',
            'tglAkhir' => 'required|date',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/Keluar/List/tglMulai/'.$request->tglMulai.'/tglAkhir/'.$request->tglAkhir;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_keluar_detail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noRujukan' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/Keluar/'.$request->noRujukan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSep' => 'required',
            'tglRujukan' => 'required|date',
            'tglRencanaKunjungan' => 'required|date',
            'ppkDirujuk' => 'required',
            'jnsPelayanan' => 'required|in:1,2',
            'catatan' => 'nullable|string',
            'diagRujukan' => 'required',
            'tipeRujukan' => 'required|in:0,1,2',
            'poliRujukan' => 'nullable|string',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'Rujukan/2.0/insert';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_rujukan' => [
                    'noSep' => (string) $request->noSep,
                    'tglRujukan' => (string) $request->tglRujukan,
                    'tglRencanaKunjungan' => (string) $request->tglRencanaKunjungan,
                    'ppkDirujuk' => (string) $request->ppkDirujuk,
                    'jnsPelayanan' => (string) $request->jnsPelayanan,
                    'catatan' => (string) ($request->catatan ?? ''),
                    'diagRujukan' => (string) $request->diagRujukan,
                    'tipeRujukan' => (string) $request->tipeRujukan,
                    'poliRujukan' => (string) $request->tipeRujukan === '2' ? '' : (string) ($request->poliRujukan ?? ''),
                    'user' => (string) $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noRujukan' => 'required',
            'tglRujukan' => 'required|date',
            'tglRencanaKunjungan' => 'required|date',
            'ppkDirujuk' => 'required',
            'jnsPelayanan' => 'required|in:1,2',
            'catatan' => 'nullable|string',
            'diagRujukan' => 'required',
            'tipeRujukan' => 'required|in:0,1,2',
            'poliRujukan' => 'nullable|string',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'Rujukan/2.0/Update';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_rujukan' => [
                    'noRujukan' => (string) $request->noRujukan,
                    'tglRujukan' => (string) $request->tglRujukan,
                    'tglRencanaKunjungan' => (string) $request->tglRencanaKunjungan,
                    'ppkDirujuk' => (string) $request->ppkDirujuk,
                    'jnsPelayanan' => (string) $request->jnsPelayanan,
                    'catatan' => (string) ($request->catatan ?? ''),
                    'diagRujukan' => (string) $request->diagRujukan,
                    'tipeRujukan' => (string) $request->tipeRujukan,
                    'poliRujukan' => (string) $request->tipeRujukan === '2' ? '' : (string) ($request->poliRujukan ?? ''),
                    'user' => (string) $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->put($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noRujukan' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'Rujukan/delete';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_rujukan' => [
                    'noRujukan' => (string) $request->noRujukan,
                    'user' => (string) $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->delete($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_khusus_list(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000|max:2100',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $bulan = str_pad((string) $request->bulan, 2, '0', STR_PAD_LEFT);
        $url = $this->api()->base_url.'Rujukan/Khusus/List/Bulan/'.$bulan.'/Tahun/'.$request->tahun;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_khusus_insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noRujukan' => 'required|string',
            'diagnosa' => 'required|array|min:1',
            'diagnosa.*.kode' => 'required|string',
            'procedure' => 'nullable|array',
            'procedure.*.kode' => 'required_with:procedure|string',
            'user' => 'required|string',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'Rujukan/Khusus/insert';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'noRujukan' => (string) $request->noRujukan,
            'diagnosa' => array_values(array_map(fn ($d) => ['kode' => (string) ($d['kode'] ?? '')], (array) $request->diagnosa)),
            'procedure' => array_values(array_map(fn ($p) => ['kode' => (string) ($p['kode'] ?? '')], (array) ($request->procedure ?? []))),
            'user' => (string) $request->user,
        ];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_khusus_delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idRujukan' => 'required',
            'noRujukan' => 'required|string',
            'user' => 'required|string',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'Rujukan/Khusus/delete';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_rujukan' => [
                    'idRujukan' => (string) $request->idRujukan,
                    'noRujukan' => (string) $request->noRujukan,
                    'user' => (string) $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_list_spesialistik(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ppkRujukan' => 'required|string',
            'tglRujukan' => 'required|date',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'Rujukan/ListSpesialistik/PPKRujukan/'.$request->ppkRujukan.'/TglRujukan/'.$request->tglRujukan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function rujukan_list_sarana(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ppkRujukan' => 'required|string',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'Rujukan/ListSarana/PPKRujukan/'.$request->ppkRujukan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    // SEP
    public function sep_insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noKartu' => 'required',
            'noMR' => 'required',
            'tglSep' => 'required',
            'ppkPelayanan' => 'required',
            'jnsPelayanan' => 'required',
            'klsRawatHak' => 'required',
            'asalRujukan' => 'required',
            'tglRujukan' => 'required',
            'noRujukan' => 'required',
            'ppkRujukan' => 'required',
            'catatan' => 'required',
            'diagAwal' => 'required',
            // "tujuan" => "required",
            'eksekutif' => 'required',
            'tujuanKunj' => 'required',
            // "flagProcedure" => "required",
            // "kdPenunjang" => "required",
            // "assesmentPel" => "required",
            // "noSurat" => "required",
            // "kodeDPJP" => "required",
            // "dpjpLayan" => "required",
            'noTelp' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'SEP/2.0/insert';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_sep' => [
                    'noKartu' => $request->noKartu,
                    'tglSep' => $request->tglSep,
                    'ppkPelayanan' => $request->ppkPelayanan,
                    'jnsPelayanan' => $request->jnsPelayanan,
                    'klsRawat' => [
                        'klsRawatHak' => $request->klsRawatHak,
                        'klsRawatNaik' => (string) $request->input('klsRawatNaik', ''),
                        'pembiayaan' => (string) $request->input('pembiayaan', ''),
                        'penanggungJawab' => (string) $request->input('penanggungJawab', ''),
                    ],
                    'noMR' => $request->noMR,
                    'rujukan' => [
                        'asalRujukan' => $request->asalRujukan,
                        'tglRujukan' => $request->tglRujukan,
                        'noRujukan' => $request->noRujukan,
                        'ppkRujukan' => $request->ppkRujukan,
                    ],
                    'catatan' => $request->catatan,
                    'diagAwal' => $request->diagAwal,
                    'poli' => [
                        'tujuan' => (string) $request->input('tujuan', ''),
                        'eksekutif' => (string) $request->input('eksekutif', '0'),
                    ],
                    'cob' => [
                        'cob' => (string) $request->input('cob', '0'),
                    ],
                    'katarak' => [
                        'katarak' => (string) $request->input('katarak', '0'),
                    ],
                    'jaminan' => [
                        'lakaLantas' => (string) $request->input('lakaLantas', '0'),
                        'noLP' => (string) $request->input('noLP', ''),
                        'penjamin' => [
                            'tglKejadian' => (string) $request->input('tglKejadian', ''),
                            'keterangan' => (string) $request->input('keteranganLaka', ''),
                            'suplesi' => [
                                'suplesi' => (string) $request->input('suplesi', '0'),
                                'noSepSuplesi' => (string) $request->input('noSepSuplesi', ''),
                                'lokasiLaka' => [
                                    'kdPropinsi' => (string) $request->input('kdPropinsi', ''),
                                    'kdKabupaten' => (string) $request->input('kdKabupaten', ''),
                                    'kdKecamatan' => (string) $request->input('kdKecamatan', ''),
                                ],
                            ],
                        ],
                    ],
                    'tujuanKunj' => $request->tujuanKunj,
                    'flagProcedure' => (string) $request->input('flagProcedure', ''),
                    'kdPenunjang' => (string) $request->input('kdPenunjang', ''),
                    'assesmentPel' => (string) $request->input('assesmentPel', ''),
                    'skdp' => [
                        'noSurat' => (string) $request->input('noSurat', ''),
                        'kodeDPJP' => (string) $request->input('kodeDPJP', ''),
                    ],
                    'dpjpLayan' => (string) $request->input('dpjpLayan', ''),
                    'noTelp' => $request->noTelp,
                    'user' => $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSep' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'SEP/2.0/delete';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_sep' => [
                    'noSep' => $request->noSep,
                    'user' => $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->delete($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_nomor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSep' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'SEP/'.$request->noSep;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_update(Request|array $request)
    {
        $payload = $request instanceof Request ? $request->all() : $request;
        $noSep = data_get($payload, 'request.t_sep.noSep');
        if (empty($noSep)) {
            return $this->sendError('Nomor SEP wajib diisi.', 400);
        }

        $url = $this->api()->base_url.'SEP/2.0/update';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $response = Http::withHeaders($signature)->timeout(15)->put($url, $payload);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_internal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSep' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'SEP/Internal/'.$request->noSep;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_internal_delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSep' => 'required',
            'noSurat' => 'required',
            'tglRujukanInternal' => 'required',
            'kdPoliTuj' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        $url = $this->api()->base_url.'SEP/Internal/delete';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_sep' => [
                    'noSep' => $request->noSep,
                    'noSurat' => $request->noSurat,
                    'tglRujukanInternal' => $request->tglRujukanInternal,
                    'kdPoliTuj' => $request->kdPoliTuj,
                    'user' => $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->delete($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_update_tanggal_pulang(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSep' => 'required',
            'statusPulang' => 'required',
            'tglPulang' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'SEP/2.0/updtglplg';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_sep' => [
                    'noSep' => $request->noSep,
                    'statusPulang' => $request->statusPulang,
                    'noSuratMeninggal' => $request->noSuratMeninggal,
                    'tglMeninggal' => $request->tglMeninggal,
                    'tglPulang' => $request->tglPulang,
                    'noLPManual' => $request->noLPManual,
                    'user' => $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->put($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function list_approval_sep(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bulan' => 'required',
            'tahun' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Sep/persetujuanSEP/list/bulan/'.$request->bulan.'/tahun/'.$request->tahun;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function pengajuan_approval_sep(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noKartu' => 'required',
            'tglSep' => 'required',
            'jnsPelayanan' => 'required',
            'jnsPengajuan' => 'required',
            'keterangan' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Sep/pengajuanSEP';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_sep' => [
                    'noKartu' => $request->noKartu,
                    'tglSep' => $request->tglSep,
                    'jnsPelayanan' => $request->jnsPelayanan,
                    'jnsPengajuan' => $request->jnsPengajuan,
                    'keterangan' => $request->keterangan,
                    'user' => $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function approval_sep(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noKartu' => 'required',
            'tglSep' => 'required',
            'jnsPelayanan' => 'required',
            'jnsPengajuan' => 'required',
            'keterangan' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Sep/aprovalSEP';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_sep' => [
                    'noKartu' => $request->noKartu,
                    'tglSep' => $request->tglSep,
                    'jnsPelayanan' => $request->jnsPelayanan,
                    'jnsPengajuan' => $request->jnsPengajuan,
                    'keterangan' => $request->keterangan,
                    'user' => $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_last_by_rujukan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noRujukan' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'Rujukan/lastsep/norujukan/'.$request->noRujukan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_suplesi_jr(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noKartu' => 'required',
            'tglPelayanan' => 'required|date',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'sep/JasaRaharja/Suplesi/'.$request->noKartu.'/tglPelayanan/'.$request->tglPelayanan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_kll_induk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noKartu' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'sep/KllInduk/List/'.$request->noKartu;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_list_updtglplg(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bulan' => 'required',
            'tahun' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $filter = trim((string) $request->input('filter', ''));
        $url = $this->api()->base_url.'Sep/updtglplg/list/bulan/'.$request->bulan.'/tahun/'.$request->tahun.'/'.urlencode($filter);
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_inacbg(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noSep' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'sep/cbg/'.$request->noSep;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_fp_get(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noKartu' => 'required',
            'tglPelayanan' => 'required|date',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'SEP/FingerPrint/Peserta/'.$request->noKartu.'/TglPelayanan/'.$request->tglPelayanan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_fp_list(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tglPelayanan' => 'required|date',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'SEP/FingerPrint/List/Peserta/TglPelayanan/'.$request->tglPelayanan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_random_question(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noKartu' => 'required',
            'tglSEP' => 'required|date',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'SEP/FingerPrint/randomquestion/faskesterdaftar/nokapst/'.$request->noKartu.'/tglsep/'.$request->tglSEP;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function sep_random_answer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'noKartu' => 'required',
            'tglSep' => 'required|date',
            'jenPel' => 'required',
            'ppkPelSep' => 'required',
            'user' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'SEP/FingerPrint/randomanswer';
        $signature = $this->signature();
        $signature['Content-Type'] = 'application/x-www-form-urlencoded';
        $data = [
            'request' => [
                't_sep' => [
                    'noKartu' => $request->noKartu,
                    'tglSep' => $request->tglSep,
                    'jenPel' => $request->jenPel,
                    'ppkPelSep' => $request->ppkPelSep,
                    'tglLahir' => (string) $request->input('tglLahir', ''),
                    'ppkPst' => (string) $request->input('ppkPst', ''),
                    'user' => $request->user,
                ],
            ],
        ];
        $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

        return $this->response_decrypt($response, $signature);
    }

    // LPK
    public function data_lpk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
            'jenispelayanan' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url.'LPK/TglMasuk/'.$request->tanggal.'/JnsPelayanan/'.$request->jenispelayanan;
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->timeout(15)->get($url);

        return $this->response_decrypt($response, $signature);
    }

    public function lpk_insert(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'noSep' => 'required|string',
                'tglMasuk' => 'required|date',
                'tglKeluar' => 'required|date',
                'jaminan' => 'required|string',
                'poli' => 'nullable|string',
                'ruangRawat' => 'required|string',
                'kelasRawat' => 'required|string',
                'spesialistik' => 'required|string',
                'caraKeluar' => 'required|string',
                'kondisiPulang' => 'required|string',
                'diagnosa' => 'required|array|min:1',
                'procedure' => 'nullable|array',
                'tindakLanjut' => 'required|string',
                'kodePPK' => 'nullable|string',
                'tglKontrol' => 'nullable|string',
                'poliKontrol' => 'nullable|string',
                'DPJP' => 'required|string',
                'user' => 'required|string',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'LPK/insert';
            $signature = $this->signature();
            $signature['Content-Type'] = 'application/x-www-form-urlencoded';
            $data = [
                'request' => [
                    't_lpk' => [
                        'noSep' => (string) $request->noSep,
                        'tglMasuk' => (string) $request->tglMasuk,
                        'tglKeluar' => (string) $request->tglKeluar,
                        'jaminan' => (string) $request->jaminan,
                        'poli' => [
                            'poli' => (string) ($request->poli ?? ''),
                        ],
                        'perawatan' => [
                            'ruangRawat' => (string) $request->ruangRawat,
                            'kelasRawat' => (string) $request->kelasRawat,
                            'spesialistik' => (string) $request->spesialistik,
                            'caraKeluar' => (string) $request->caraKeluar,
                            'kondisiPulang' => (string) $request->kondisiPulang,
                        ],
                        'diagnosa' => array_values((array) $request->diagnosa),
                        'procedure' => array_values((array) ($request->procedure ?? [])),
                        'rencanaTL' => [
                            'tindakLanjut' => (string) $request->tindakLanjut,
                            'dirujukKe' => [
                                'kodePPK' => (string) ($request->kodePPK ?? ''),
                            ],
                            'kontrolKembali' => [
                                'tglKontrol' => (string) ($request->tglKontrol ?? ''),
                                'poli' => (string) ($request->poliKontrol ?? ''),
                            ],
                        ],
                        'DPJP' => (string) $request->DPJP,
                        'user' => (string) $request->user,
                    ],
                ],
            ];
            $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function lpk_update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'noSep' => 'required|string',
                'tglMasuk' => 'required|date',
                'tglKeluar' => 'required|date',
                'jaminan' => 'required|string',
                'poli' => 'nullable|string',
                'ruangRawat' => 'required|string',
                'kelasRawat' => 'required|string',
                'spesialistik' => 'required|string',
                'caraKeluar' => 'required|string',
                'kondisiPulang' => 'required|string',
                'diagnosa' => 'required|array|min:1',
                'procedure' => 'nullable|array',
                'tindakLanjut' => 'required|string',
                'kodePPK' => 'nullable|string',
                'tglKontrol' => 'nullable|string',
                'poliKontrol' => 'nullable|string',
                'DPJP' => 'required|string',
                'user' => 'required|string',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'LPK/update';
            $signature = $this->signature();
            $signature['Content-Type'] = 'application/x-www-form-urlencoded';
            $data = [
                'request' => [
                    't_lpk' => [
                        'noSep' => (string) $request->noSep,
                        'tglMasuk' => (string) $request->tglMasuk,
                        'tglKeluar' => (string) $request->tglKeluar,
                        'jaminan' => (string) $request->jaminan,
                        'poli' => [
                            'poli' => (string) ($request->poli ?? ''),
                        ],
                        'perawatan' => [
                            'ruangRawat' => (string) $request->ruangRawat,
                            'kelasRawat' => (string) $request->kelasRawat,
                            'spesialistik' => (string) $request->spesialistik,
                            'caraKeluar' => (string) $request->caraKeluar,
                            'kondisiPulang' => (string) $request->kondisiPulang,
                        ],
                        'diagnosa' => array_values((array) $request->diagnosa),
                        'procedure' => array_values((array) ($request->procedure ?? [])),
                        'rencanaTL' => [
                            'tindakLanjut' => (string) $request->tindakLanjut,
                            'dirujukKe' => [
                                'kodePPK' => (string) ($request->kodePPK ?? ''),
                            ],
                            'kontrolKembali' => [
                                'tglKontrol' => (string) ($request->tglKontrol ?? ''),
                                'poli' => (string) ($request->poliKontrol ?? ''),
                            ],
                        ],
                        'DPJP' => (string) $request->DPJP,
                        'user' => (string) $request->user,
                    ],
                ],
            ];
            $response = Http::withHeaders($signature)->timeout(15)->put($url, $data);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function lpk_delete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'noSep' => 'required|string',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'LPK/delete';
            $signature = $this->signature();
            $signature['Content-Type'] = 'application/x-www-form-urlencoded';
            $data = [
                'request' => [
                    't_lpk' => [
                        'noSep' => (string) $request->noSep,
                    ],
                ],
            ];
            $response = Http::withHeaders($signature)->timeout(15)->delete($url, $data);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    // PRB (Program Rujuk Balik)
    public function prb_insert(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'noSep' => 'required',
                'noKartu' => 'required',
                'alamat' => 'required',
                'email' => 'required|email',
                'programPRB' => 'required',
                'kodeDPJP' => 'required',
                'keterangan' => 'required',
                'saran' => 'required',
                'user' => 'required',
                'obat' => 'required|array|min:1',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'PRB/insert';
            $signature = $this->signature();
            $signature['Content-Type'] = 'application/x-www-form-urlencoded';
            $data = [
                'request' => [
                    't_prb' => [
                        'noSep' => $request->noSep,
                        'noKartu' => $request->noKartu,
                        'alamat' => $request->alamat,
                        'email' => $request->email,
                        'programPRB' => $request->programPRB,
                        'kodeDPJP' => $request->kodeDPJP,
                        'keterangan' => $request->keterangan,
                        'saran' => $request->saran,
                        'user' => (string) $request->user,
                        'obat' => $request->obat,
                    ],
                ],
            ];
            $response = Http::withHeaders($signature)->timeout(15)->post($url, $data);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function prb_update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'noSrb' => 'required',
                'noSep' => 'required',
                'alamat' => 'required',
                'email' => 'required|email',
                'kodeDPJP' => 'required',
                'keterangan' => 'required',
                'saran' => 'required',
                'user' => 'required',
                'obat' => 'required|array|min:1',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'PRB/Update';
            $signature = $this->signature();
            $signature['Content-Type'] = 'application/x-www-form-urlencoded';
            $data = [
                'request' => [
                    't_prb' => [
                        'noSrb' => $request->noSrb,
                        'noSep' => $request->noSep,
                        'alamat' => $request->alamat,
                        'email' => $request->email,
                        'kodeDPJP' => $request->kodeDPJP,
                        'keterangan' => $request->keterangan,
                        'saran' => $request->saran,
                        'user' => (string) $request->user,
                        'obat' => $request->obat,
                    ],
                ],
            ];
            $response = Http::withHeaders($signature)->timeout(15)->put($url, $data);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function prb_delete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'noSrb' => 'required',
                'noSep' => 'required',
                'user' => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'PRB/Delete';
            $signature = $this->signature();
            $signature['Content-Type'] = 'application/x-www-form-urlencoded';
            $data = [
                'request' => [
                    't_prb' => [
                        'noSrb' => $request->noSrb,
                        'noSep' => $request->noSep,
                        'user' => (string) $request->user,
                    ],
                ],
            ];
            $response = Http::withHeaders($signature)->timeout(15)->delete($url, $data);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function prb_nomor(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'noSrb' => 'required',
                'noSep' => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'prb/'.$request->noSrb.'/nosep/'.$request->noSep;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function prb_tanggal(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'tglMulai' => 'required|date',
                'tglAkhir' => 'required|date',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'prb/tglMulai/'.$request->tglMulai.'/tglAkhir/'.$request->tglAkhir;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function prb_potensi(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'tahun' => 'required|digits:4',
                'bulan' => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url.'prbpotensi/tahun/'.$request->tahun.'/bulan/'.$request->bulan;
            $signature = $this->signature();
            $response = Http::withHeaders($signature)->timeout(15)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }
}
