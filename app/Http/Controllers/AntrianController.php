<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\PengaturanAntrian;
use App\Models\SuratKontrol;
use App\Support\BpjsTimestamp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use LZCompressor\LZString;

class AntrianController extends ApiController
{
    public function displayantrian()
    {
        try {
            $jadwals = JadwalDokter::where('hari', now()->dayOfWeekIso)->get();

            return view('livewire.antrian.display-antrian', compact('jadwals'));
        } catch (\Throwable $th) {
            // throw $th;
            $jadwals = JadwalDokter::where('hari', now()->dayOfWeekIso)->get();

            return view('livewire.antrian.display-antrian', compact('jadwals'));
        }
    }

    public function displaynomor()
    {
        $antrian = Antrian::where('tanggalperiksa', now()->format('Y-m-d'))->where('kodepoli', '!=', 'FAR')->get(['kodebooking', 'nomorantrean', 'taskid', 'nama', 'namapoli', 'kodepoli']);
        $antrianpendaftaran = Antrian::where('tanggalperiksa', now()->format('Y-m-d'))->where('taskid', 2)->orderBy('updated_at', 'desc')->first();
        $antriandokter = Antrian::where('tanggalperiksa', now()->format('Y-m-d'))->where('taskid', 4)->orderBy('updated_at', 'desc')->first();
        $pendaftaranMenunggu = $antrian->where('taskid', 1);
        $poliklinikMenunggu = $antrian->where('taskid', 3);
        $data = [
            'pendaftaran' => $antrianpendaftaran ? substr($antrianpendaftaran->nomorantrean, 1) : '-',
            'pendaftaranhuruf' => $antrianpendaftaran ? substr($antrianpendaftaran->nomorantrean, 0, 1) : '-',
            'pendaftarankodebooking' => $antrianpendaftaran ? $antrianpendaftaran->kodebooking : '-',
            'pendaftaranstatus' => $antrianpendaftaran ? $antrianpendaftaran->panggil : '-',
            'pendaftaranpoli' => $antrianpendaftaran ? ($antrianpendaftaran->namapoli ?? '-') : '-',
            'pendaftaranmenunggu' => $pendaftaranMenunggu->count(),
            'pendaftaranselanjutnya' => $pendaftaranMenunggu->pluck('kodebooking', 'nomorantrean'),

            'poliklinik' => $antriandokter ? substr($antriandokter->nomorantrean, 1) : '-',
            'poliklinikhuruf' => $antriandokter ? substr($antriandokter->nomorantrean, 0, 1) : '-',
            'poliklinikkode' => $antriandokter ? $antriandokter->kodepoli : '-',
            'polikliniknama' => $antriandokter ? $antriandokter->nama : '-',
            'poliklinikpoli' => $antriandokter ? $antriandokter->namapoli : '',
            'poliklinikkodebooking' => $antriandokter ? $antriandokter->kodebooking : '-',
            'poliklinikstatus' => $antriandokter ? $antriandokter->panggil : '-',
            'poliklinikmenunggu' => $poliklinikMenunggu->count(),
            'poliklinikselanjutnya' => $poliklinikMenunggu->values(),

            'totalantrian' => $antrian->where('taskid', '!=', 99)->count(),
            'selesaiantrian' => $antrian->whereIn('taskid', [5, 6, 7])->count(),
        ];

        return $this->sendResponse($data, 200);
    }

    public function displayantrianfarmasi()
    {
        try {
            // code...
            $jadwals = JadwalDokter::where('hari', now()->dayOfWeekIso)->get();

            return view('livewire.antrian.display-antrian-farmasi', compact('jadwals'));
        } catch (\Throwable $th) {
            // throw $th;
            $jadwals = JadwalDokter::where('hari', now()->dayOfWeekIso)->get();

            return view('livewire.antrian.display-antrian-farmasi', compact('jadwals'));
        }
    }

    public function displaynomorfarmasi()
    {
        $antrian = Antrian::where('tanggalperiksa', now()->format('Y-m-d'))->where('kodepoli', '!=', 'FAR')->get(['kodebooking', 'nomorantrean', 'taskid', 'nama', 'namapoli', 'kodepoli']);
        $antrianpendaftaran = Antrian::where('tanggalperiksa', now()->format('Y-m-d'))->where('taskid', 2)->orderBy('updated_at', 'desc')->first();
        $antriandokter = Antrian::where('tanggalperiksa', now()->format('Y-m-d'))->where('taskid', 4)->orderBy('updated_at', 'desc')->first();
        $antrianfarmasi = Antrian::where('tanggalperiksa', now()->format('Y-m-d'))->where('taskid', 7)->orderBy('updated_at', 'desc')->first();
        $data = [
            // "pendaftaran" => $antrianpendaftaran ? substr($antrianpendaftaran->nomorantrean, 1) : "-",
            // "pendaftaranhuruf" => $antrianpendaftaran ? substr($antrianpendaftaran->nomorantrean, 0, 1) : "-",
            // "pendaftarankodebooking" => $antrianpendaftaran ? $antrianpendaftaran->kodebooking : "-",
            // "pendaftaranstatus" => $antrianpendaftaran ? $antrianpendaftaran->panggil : "-",
            // "pendaftaranselanjutnya" => $antrian->where('taskid', 1)->pluck('kodebooking', 'nomorantrean'),

            'poliklinik' => $antriandokter ? substr($antriandokter->nomorantrean, 1) : '-',
            'poliklinikhuruf' => $antriandokter ? substr($antriandokter->nomorantrean, 0, 1) : '-',
            'poliklinikkode' => $antriandokter ? $antriandokter->kodepoli : '-',
            'polikliniknama' => $antriandokter ? $antriandokter->namapoli : '-',
            'poliklinikpasien' => $antriandokter ? $antriandokter->nama : '-',
            'poliklinikkodebooking' => $antriandokter ? $antriandokter->kodebooking : '-',
            'poliklinikstatus' => $antriandokter ? $antriandokter->panggil : '-',
            'poliklinikmenunggu' => $antrian->where('taskid', 3)->count(),
            'poliklinikselanjutnya' => $antrian->where('taskid', 3)->values(),

            'farmasi' => $antrianfarmasi ? substr($antrianfarmasi->nomorantrean, 1) : '-',
            'farmasihuruf' => $antrianfarmasi ? substr($antrianfarmasi->nomorantrean, 0, 1) : '-',
            'farmasinama' => $antrianfarmasi ? $antrianfarmasi->nama : '-',
            'farmasipoli' => $antrianfarmasi ? ($antrianfarmasi->namapoli ?? '-') : '-',
            'farmasistatus' => $antrianfarmasi ? $antrianfarmasi->panggil : '-',
            'farmasikodebooking' => $antrianfarmasi ? $antrianfarmasi->kodebooking : '-',
            'farmasimenunggu' => $antrian->where('taskid', '>=', 5)->where('taskid', '<=', 6)->count(),
            'farmasiselanjutnya' => $antrian->where('taskid', '>=', 5)->where('taskid', '<=', 6)->values(),
        ];

        return $this->sendResponse($data, 200);
    }

    public function updatenomorantrean(Request $request)
    {
        $antrian = Antrian::where('kodebooking', $request->kodebooking)->first();
        if ($antrian) {
            $antrian->update([
                'panggil' => 1,
            ]);

            return $this->sendResponse('Antrian telah dipanggil', 200);
        } else {
            return $this->sendError('Antrian tidak ditemukan', 400);
        }
    }

    // API FUNCTION
    public function api()
    {
        $api = PengaturanAntrian::first();
        $data['base_url'] = $api->baseUrl ?? null;
        $data['user_id'] = $api->kode ?? null;
        $data['user_key'] = $api->userKey ?? null;
        $data['secret_key'] = $api->secretKey ?? null;

        return json_decode(json_encode($data));
    }

    public function signature()
    {
        $cons_id = $this->api()->user_id;
        $secretKey = $this->api()->secret_key;
        $userkey = $this->api()->user_key;
        $tStamp = strval(BpjsTimestamp::nowTimestamp($this->api()->base_url ?? null));
        $signature = hash_hmac('sha256', $cons_id.'&'.$tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);
        $data['user_key'] = $userkey;
        $data['x-cons-id'] = $cons_id;
        $data['x-timestamp'] = $tStamp;
        $data['x-signature'] = $encodedSignature;
        $data['decrypt_key'] = $cons_id.$secretKey.$tStamp;

        return $data;
    }

    public function stringDecrypt($key, $string)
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
        $decoded = json_decode($response->body());
        if (! $decoded || ! isset($decoded->metadata)) {
            return $this->sendError('Respons server BPJS tidak valid atau gagal terhubung (HTTP '.$response->status().').', 500);
        }
        $code = $decoded->metadata->code ?? 500;
        if ($code == 200 || $code == 1) {
            $encrypted = $decoded->response ?? null;
            $data = $encrypted ? json_decode($this->stringDecrypt($signature['decrypt_key'], $encrypted)) : null;
            if ($code == 1) {
                $code = 200;
            }

            return $this->sendResponse($data, $code);
        }

        return $decoded;
    }

    public function response_no_decrypt($response)
    {
        BpjsTimestamp::syncFromResponse($response);
        $decoded = json_decode($response->body());
        if (! $decoded || ! isset($decoded->metadata)) {
            return $this->sendError('Respons server BPJS tidak valid atau gagal terhubung (HTTP '.$response->status().').', 500);
        }

        return $decoded;
    }

    // API BPJS
    protected function endpointUrl(string $path): string
    {
        return rtrim((string) ($this->api()->base_url ?? ''), '/').'/'.ltrim($path, '/');
    }

    public function ref_poli()
    {
        try {
            $url = $this->endpointUrl('ref/poli');
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function ref_dokter()
    {
        try {
            $url = $this->endpointUrl('ref/dokter');
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function ref_jadwal_dokter(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'kodepoli' => 'required',
                'tanggal' => 'required|date',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->endpointUrl('jadwaldokter/kodepoli/'.$request->kodepoli.'/tanggal/'.$request->tanggal);
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function ref_poli_fingerprint()
    {
        try {
            $url = $this->endpointUrl('ref/poli/fp');
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function update_jadwal_dokter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodepoli' => 'required',
            'kodesubspesialis' => 'required',
            'kodedokter' => 'required',
            'jadwal' => 'required|array',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('jadwaldokter/updatejadwaldokter');
            $signature = $this->signature();
            $payload = [
                'kodepoli' => (string) $request->kodepoli,
                'kodesubspesialis' => (string) $request->kodesubspesialis,
                'kodedokter' => (int) $request->kodedokter,
                'jadwal' => $request->jadwal,
            ];
            $response = Http::timeout(15)->withHeaders($signature)->post($url, $payload);

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function ref_pasien_fingerprint(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'identitas' => 'required',
            'noidentitas' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('ref/pasien/fp/identitas/'.$request->identitas.'/noidentitas/'.$request->noidentitas);
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function tambah_antrean(Request $request)
    {
        $jenisPasienNormalized = strtoupper(trim((string) $request->jenispasien));
        if ($jenisPasienNormalized === 'NON-JKN') {
            $jenisPasienNormalized = 'NON JKN';
        }
        $isJkn = $jenisPasienNormalized === 'JKN';

        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
            'jenispasien' => 'required',
            'nomorkartu' => $isJkn ? 'required|digits:13|numeric' : 'nullable|string',
            'nik' => 'required|digits:16|numeric',
            'nohp' => 'required|numeric',
            'kodepoli' => 'required',
            'namapoli' => 'required',
            'pasienbaru' => 'required',
            'norm' => 'required',
            'tanggalperiksa' => 'required|date|date_format:Y-m-d',
            'kodedokter' => 'required',
            'namadokter' => 'required',
            'jampraktek' => 'required',
            'jeniskunjungan' => 'required',
            'nomorreferensi' => 'nullable|string',
            'nomorantrean' => 'required',
            'angkaantrean' => 'required',
            'estimasidilayani' => 'required',
            'sisakuotajkn' => 'required',
            'kuotajkn' => 'required',
            'sisakuotanonjkn' => 'required',
            'kuotanonjkn' => 'required',
            'keterangan' => 'required',
            'nama' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('antrean/add');
            $signature = $this->signature();
            $data = [
                'kodebooking' => $request->kodebooking,
                'jenispasien' => $jenisPasienNormalized,
                'nomorkartu' => $isJkn ? (string) $request->nomorkartu : '',
                'nik' => $request->nik,
                'nohp' => $request->nohp,
                'kodepoli' => $request->kodepoli,
                'namapoli' => $request->namapoli,
                'pasienbaru' => (int) $request->pasienbaru,
                'norm' => $request->norm,
                'tanggalperiksa' => $request->tanggalperiksa,
                'kodedokter' => (int) $request->kodedokter,
                'namadokter' => $request->namadokter,
                'jampraktek' => $request->jampraktek,
                'jeniskunjungan' => (int) $request->jeniskunjungan,
                'nomorreferensi' => $isJkn ? (string) ($request->nomorreferensi ?? '') : '',
                'nomorantrean' => $request->nomorantrean,
                'angkaantrean' => (int) $request->angkaantrean,
                'estimasidilayani' => $this->normalizeWaktuMs($request->estimasidilayani),
                'sisakuotajkn' => (int) $request->sisakuotajkn,
                'kuotajkn' => (int) $request->kuotajkn,
                'sisakuotanonjkn' => (int) $request->sisakuotanonjkn,
                'kuotanonjkn' => (int) $request->kuotanonjkn,
                'keterangan' => $request->keterangan,
            ];
            $response = Http::timeout(15)->withHeaders($signature)->post($url, $data);

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError('Tidak terhubung ke jaringan '.$th->getMessage(), 500);
        }
    }

    public function tambah_antrean_farmasi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
            'jenisresep' => 'required',
            'nomorantrean' => 'required',
            'keterangan' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('antrean/farmasi/add');
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->post(
                $url,
                [
                    'kodebooking' => $request->kodebooking,
                    'jenisresep' => $request->jenisresep,
                    'nomorantrean' => (int) $request->nomorantrean,
                    'keterangan' => (string) ($request->keterangan ?? ''),
                ]
            );

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError('Tidak terhubung ke jaringan BPJS: '.$th->getMessage(), 500);
        }
    }

    protected function normalizeWaktuMs($waktu): int
    {
        if (is_numeric($waktu)) {
            $num = (int) $waktu;

            return $num < 100000000000 ? ($num * 1000) : $num;
        }

        if ($waktu instanceof \DateTimeInterface) {
            return Carbon::instance($waktu)->getTimestampMs();
        }

        return Carbon::parse((string) $waktu, 'Asia/Jakarta')->getTimestampMs();
    }

    public function update_antrean(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
            'taskid' => 'required',
            'waktu' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        try {
            $url = $this->endpointUrl('antrean/updatewaktu');
            $signature = $this->signature();
            $taskId = (int) $request->taskid;
            $payload = [
                'kodebooking' => (string) $request->kodebooking,
                'taskid' => $taskId,
                'waktu' => $this->normalizeWaktuMs($request->waktu),
            ];
            if ($taskId === 5 && filled($request->jenisresep)) {
                $payload['jenisresep'] = (string) $request->jenisresep;
            }

            $response = Http::timeout(15)->withHeaders($signature)->post($url, $payload);

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError('Tidak terhubung ke jaringan BPJS: '.$th->getMessage(), 500);
        }
    }

    public function batal_antrean(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
            'keterangan' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('antrean/batal');
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->post(
                $url,
                [
                    'kodebooking' => $request->kodebooking,
                    'keterangan' => $request->keterangan,
                ]
            );

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError('Tidak terhubung ke jaringan BPJS: '.$th->getMessage(), 500);
        }
    }

    public function taskid_antrean(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('antrean/getlisttask');
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->post(
                $url,
                [
                    'kodebooking' => $request->kodebooking,
                ]
            );

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function dashboard_tanggal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date|date_format:Y-m-d',
            'waktu' => 'required|in:rs,server',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('dashboard/waktutunggu/tanggal/'.$request->tanggal.'/waktu/'.$request->waktu);
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function dashboard_bulan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bulan' => 'required|date_format:m',
            'tahun' => 'required|date_format:Y',
            'waktu' => 'required|in:rs,server',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('dashboard/waktutunggu/bulan/'.$request->bulan.'/tahun/'.$request->tahun.'/waktu/'.$request->waktu);
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function antrian_tanggal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('antrean/pendaftaran/tanggal/'.$request->tanggal);
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function antrian_kodebooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('antrean/pendaftaran/kodebooking/'.$request->kodebooking);
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function antrian_belum_dilayani(Request $request)
    {
        try {
            $url = $this->endpointUrl('antrean/pendaftaran/aktif');
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    public function antrian_poliklinik(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodepoli' => 'required',
            'kodedokter' => 'required',
            'hari' => 'required',
            'jampraktek' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->endpointUrl('antrean/pendaftaran/kodepoli/'.$request->kodepoli.'/kodedokter/'.$request->kodedokter.'/hari/'.$request->hari.'/jampraktek/'.$request->jampraktek);
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);

            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }

    // WS BPJS
    public function token(Request $request)
    {
        $username = $request->header('x-username') ?: '-';
        if (Auth::attempt(['username' => $request->header('x-username'), 'password' => $request->header('x-password')])) {
            $user = Auth::user();
            $user->tokens()->where('expires_at', '<', now())->delete();
            $data['token'] = $user->createToken('mjkn-api', ['*'], now()->addHours(24))->plainTextToken;
            $this->logMjknActivity(
                'MJKN - Get Token',
                "Berhasil generate token API MJKN untuk username: {$username}",
                $user->id
            );

            return $this->sendResponse($data, 200);
        } else {
            $this->logMjknActivity(
                'MJKN - Get Token',
                "Gagal generate token API MJKN untuk username: {$username} (Unauthorized)"
            );

            return $this->sendError('Unauthorized (Username dan Password Salah)', 201);
        }
    }

    public function status_antrian(Request $request, bool $writeLog = true)
    {
        // validator
        $validator = Validator::make($request->all(), [
            'kodepoli' => 'required',
            'kodedokter' => 'required',
            'tanggalperiksa' => 'required|date|date_format:Y-m-d',
            'jampraktek' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            if ($writeLog) {
                $this->logMjknActivity(
                    'MJKN - Status Antrean',
                    "Gagal cek status antrean (validasi): {$error}"
                );
            }

            return $this->sendError($error, 201);
        }
        // check tanggal backdate
        // $request['tanggal'] = $request->tanggalperiksa;
        // if (Carbon::parse($request->tanggalperiksa)->endOfDay()->isPast()) {
        //     return $this->sendError("Tanggal periksa tidak berlaku", 201);
        // }
        // get jadwal poliklinik dari simrs
        $jadwal = JadwalDokter::where('hari', Carbon::parse($request->tanggalperiksa)->dayOfWeekIso)
            ->where('kodepoli', $request->kodepoli)
            ->where('kodedokter', $request->kodedokter)
            ->where('jampraktek', $request->jampraktek)
            ->first();
        // tidak ada jadwal
        if (! isset($jadwal)) {
            if ($writeLog) {
                $this->logMjknActivity(
                    'MJKN - Status Antrean',
                    "Gagal cek status antrean poli {$request->kodepoli} dokter {$request->kodedokter} tgl {$request->tanggalperiksa}: Jadwal dokter tidak ditemukan"
                );
            }

            return $this->sendError('Jadwal dokter poliklinik tidak ditemukan', 201);
        }
        if ($jadwal->libur == 1) {
            if ($writeLog) {
                $this->logMjknActivity(
                    'MJKN - Status Antrean',
                    "Gagal cek status antrean poli {$jadwal->namapoli} ({$request->kodepoli}) tgl {$request->tanggalperiksa}: Jadwal dokter libur"
                );
            }

            return $this->sendError('Jadwal Dokter dihari tersebut sedang diliburkan.', 201);
        }
        if ($jadwal) {
            $jamPraktek = $jadwal->jampraktek; // Jadwal praktek poliklinik
            $tanggalPeriksa = $request->tanggalperiksa; // Tanggal periksa yang diminta
            [$jamMulai, $jamSelesai] = explode('-', $jamPraktek);
            $jamMulaiTimestamp = strtotime($tanggalPeriksa.' '.$jamMulai);
            $jamSelesaiTimestamp = strtotime($tanggalPeriksa.' '.$jamSelesai);
            $currentTimestamp = time();
            if ($currentTimestamp > $jamSelesaiTimestamp && Carbon::parse($tanggalPeriksa)->isToday()) {
                $msg = 'Pendaftaran jadwal Poliklinik '.$jadwal->namapoli.' '.$jadwal->namadokter.' telah tutup jam '.$jamSelesai;
                if ($writeLog) {
                    $this->logMjknActivity(
                        'MJKN - Status Antrean',
                        "Gagal cek status antrean poli {$jadwal->namapoli} ({$request->kodepoli}) tgl {$request->tanggalperiksa}: Pendaftaran tutup jam {$jamSelesai}"
                    );
                }

                return $this->sendError($msg, 201);
            }
        }
        // get hitungan antrian
        $kapasitas = $jadwal->getEffectiveKapasitas();
        $kuotaJkn = $jadwal->getEffectiveKuotaJkn();
        $kuotaNonJkn = $jadwal->getEffectiveKuotaNonJkn();
        $tanggalFormatted = Carbon::parse($request->tanggalperiksa)->locale('id')->translatedFormat('d F Y');

        $antrians = Antrian::where('tanggalperiksa', $request->tanggalperiksa)
            ->where('kodepoli', $request->kodepoli)
            ->where('kodedokter', $request->kodedokter)
            ->where('jampraktek', $request->jampraktek)
            ->where('taskid', '!=', 99)
            ->count();
        // cek kapasitas total pasien
        if ($antrians >= $kapasitas) {
            if ($writeLog) {
                $this->logMjknActivity(
                    'MJKN - Status Antrean',
                    "Gagal cek status antrean poli {$jadwal->namapoli} ({$request->kodepoli}) tgl {$request->tanggalperiksa}: Kuota dokter penuh ({$antrians}/{$kapasitas})"
                );
            }

            return $this->sendError(
                "Mohon maaf, kuota pelayanan {$jadwal->namapoli} dengan {$jadwal->namadokter} pada tanggal {$tanggalFormatted} ({$jadwal->jampraktek}) telah terpenuhi ({$antrians}/{$kapasitas}). Silakan memilih jadwal atau hari periksa lainnya. Terima kasih.",
                201
            );
        }
        //  get nomor antrian
        $antreanpanggil = Antrian::where('kodepoli', $request->kodepoli)
            ->where('tanggalperiksa', $request->tanggalperiksa)
            ->where('taskid', 4)
            ->first();
        // get jumlah antrian jkn dan non-jkn pada jadwal terkait
        $antrianjkn = Antrian::where('kodepoli', $request->kodepoli)
            ->where('tanggalperiksa', $request->tanggalperiksa)
            ->where('kodedokter', $request->kodedokter)
            ->where('jampraktek', $request->jampraktek)
            ->where('taskid', '!=', 99)
            ->where('jenispasien', 'JKN')
            ->count();
        $antriannonjkn = Antrian::where('kodepoli', $request->kodepoli)
            ->where('tanggalperiksa', $request->tanggalperiksa)
            ->where('kodedokter', $request->kodedokter)
            ->where('jampraktek', $request->jampraktek)
            ->where('taskid', '!=', 99)
            ->where('jenispasien', 'NON-JKN')
            ->count();

        $sisaKuotaJkn = max(0, $kuotaJkn - $antrianjkn);
        $sisaKuotaNonJkn = max(0, $kuotaNonJkn - $antriannonjkn);

        if ($request->filled('jenispasien')) {
            $jenisPasien = strtoupper((string) $request->jenispasien);
            if ($jenisPasien === 'JKN' && $antrianjkn >= $kuotaJkn) {
                return $this->sendError(
                    "Mohon maaf, kuota pasien JKN untuk {$jadwal->namapoli} dengan {$jadwal->namadokter} pada tanggal {$tanggalFormatted} ({$jadwal->jampraktek}) telah terpenuhi ({$antrianjkn}/{$kuotaJkn}). Silakan memilih jadwal atau hari periksa lainnya, atau hubungi petugas pendaftaran untuk informasi lebih lanjut. Terima kasih.",
                    201
                );
            }
            if ($jenisPasien === 'NON-JKN' && $antriannonjkn >= $kuotaNonJkn) {
                return $this->sendError(
                    "Mohon maaf, kuota pasien Non-JKN untuk {$jadwal->namapoli} dengan {$jadwal->namadokter} pada tanggal {$tanggalFormatted} ({$jadwal->jampraktek}) telah terpenuhi ({$antriannonjkn}/{$kuotaNonJkn}). Silakan memilih jadwal atau hari periksa lainnya, atau hubungi petugas pendaftaran untuk informasi lebih lanjut. Terima kasih.",
                    201
                );
            }
        }

        $sisaAntrean = max(0, $kapasitas - $antrians);
        $response = [
            'namapoli' => $jadwal->namapoli,
            'namadokter' => $jadwal->namadokter,
            'totalantrean' => $antrians,
            'sisaantrean' => $sisaAntrean,
            'antreanpanggil' => $antreanpanggil->nomorantrean ?? 0,
            'sisakuotajkn' => $sisaKuotaJkn,
            'kuotajkn' => $kuotaJkn,
            'sisakuotanonjkn' => $sisaKuotaNonJkn,
            'kuotanonjkn' => $kuotaNonJkn,
            'keterangan' => 'Informasi antrian poliklinik',
            'jadwal_id' => $jadwal->id,
        ];
        if ($writeLog) {
            $this->logMjknActivity(
                'MJKN - Status Antrean',
                "Cek status antrean poli {$jadwal->namapoli} ({$request->kodepoli}) dokter {$jadwal->namadokter} tgl {$request->tanggalperiksa} | Total: {$antrians}, Sisa: {$sisaAntrean}"
            );
        }

        return $this->sendResponse($response, 200);
    }

    public function ambil_antrian(Request $request)
    {
        return $this->prosesAmbilAntrian($request, 'Offline - Ambil Antrean');
    }

    public function ambil_antrian_mjkn(Request $request)
    {
        return $this->prosesAmbilAntrian($request, 'MJKN - Ambil Antrean');
    }

    /**
     * Proses inti pengambilan antrean (offline maupun MJKN).
     */
    private function prosesAmbilAntrian(Request $request, string $logLabel = 'MJKN - Ambil Antrean')
    {
        $validator = Validator::make($request->all(), [
            'nomorkartu' => 'required|numeric|digits:13',
            'nik' => 'required|numeric|digits:16',
            'nohp' => 'required',
            'kodepoli' => 'required',
            'tanggalperiksa' => 'required',
            'kodedokter' => 'required',
            'jampraktek' => 'required',
            'jeniskunjungan' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $this->logMjknActivity(
                $logLabel,
                "Gagal ambil antrean poli {$request->kodepoli} tgl {$request->tanggalperiksa}: {$error}"
            );

            return $this->sendError($error, 400);
        }
        // check tanggal backdate
        if (Carbon::parse($request->tanggalperiksa)->endOfDay()->isPast()) {
            $this->logMjknActivity(
                $logLabel,
                "Gagal ambil antrean poli {$request->kodepoli} tgl {$request->tanggalperiksa}: Tanggal periksa sudah terlewat"
            );

            return $this->sendError('Tanggal periksa sudah terlewat', 400);
        }
        // cek duplikasi nik antrian
        $antrian_nik = Antrian::where('tanggalperiksa', $request->tanggalperiksa)
            ->where('nik', $request->nik)
            ->where('taskid', '<=', 5)
            ->first();
        if ($antrian_nik) {
            $this->logMjknActivity(
                $logLabel,
                "Gagal ambil antrean poli {$request->kodepoli} tgl {$request->tanggalperiksa}: Duplikasi antrean aktif (kodebooking: {$antrian_nik->kodebooking})"
            );

            return $this->sendError('Nomor antrian hanya dapat diambil 1 kali. Anda telah memiliki antrian dengan kode booking '.$antrian_nik->kodebooking, 201);
        }
        // cek pasien baru
        $pasien = Pasien::where('nomorkartu', $request->nomorkartu)->first();
        if (empty($pasien)) {
            $this->logMjknActivity(
                $logLabel,
                "Gagal ambil antrean poli {$request->kodepoli} tgl {$request->tanggalperiksa}: Data pasien tidak ditemukan (pasien baru)"
            );

            return $this->sendError('Data pasien ini tidak ditemukan. Silahkan melakukan registrasi pasien baru', 202);
        }
        // cek no kartu sesuai tidak
        if ($pasien->nik != $request->nik) {
            $this->logMjknActivity(
                $logLabel,
                "Gagal ambil antrean poli {$request->kodepoli} tgl {$request->tanggalperiksa}: NIK tidak sesuai data BPJS"
            );

            return $this->sendError('NIK anda yang terdaftar di BPJS dengan berbeda. Silahkan perbaiki melalui pendaftaran offline', 201);
        }
        // cek kesesuaian tanggal periksa dengan tanggal kontrol untuk kunjungan kontrol (jeniskunjungan == 3)
        if ($validasiKontrol = $this->validasiTanggalKontrol($request)) {
            $msg = $validasiKontrol->metadata->message ?? 'Validasi tanggal kontrol gagal';
            $this->logMjknActivity(
                $logLabel,
                "Gagal ambil antrean poli {$request->kodepoli} tgl {$request->tanggalperiksa}: {$msg}"
            );

            return $validasiKontrol;
        }
        $request['jenispasien'] = $request->nomorreferensi ? 'JKN' : 'NON-JKN';
        $statusantrian = $this->status_antrian($request, false);
        if ($statusantrian->metadata->code == 200) {
            $request['sisakuotajkn'] = $statusantrian->response->sisakuotajkn;
            $request['kuotajkn'] = $statusantrian->response->kuotajkn;
            $request['sisakuotanonjkn'] = $statusantrian->response->sisakuotanonjkn;
            $request['kuotanonjkn'] = $statusantrian->response->kuotanonjkn;
            $request['namapoli'] = $statusantrian->response->namapoli;
            $request['namadokter'] = $statusantrian->response->namadokter;
            $request['jadwal_id'] = $statusantrian->response->jadwal_id;
        } else {
            $this->logMjknActivity(
                $logLabel,
                "Gagal ambil antrean poli {$request->kodepoli} tgl {$request->tanggalperiksa}: {$statusantrian->metadata->message}"
            );

            return $this->sendError($statusantrian->metadata->message, $statusantrian->metadata->code);
        }
        $jadwal = JadwalDokter::find($request->jadwal_id);
        $jamMulai = trim(explode('-', $request->jampraktek)[0]);
        $sekarang = Carbon::now('Asia/Jakarta');
        $request['jenispasien'] = $request->nomorreferensi ? 'JKN' : 'NON-JKN';
        $request['nomorreferensi'] = $request->nomorreferensi;
        if ($request->jeniskunjungan == 3) {
            $request['nomorsuratkontrol'] = $request->nomorreferensi;
        } else {
            $request['nomorrujukan'] = $request->nomorreferensi;
        }
        $request['keterangan'] = 'Silahkan datang sebelum jam praktek dokter untuk checkin fingerprint atau face-recognition. Terimkasih.';
        $request['pasienbaru'] = $pasien ? 0 : 1;
        $request['nama'] = $pasien ? $pasien->nama : 'Pasien Baru';
        $request['norm'] = $pasien->norm;
        $request['method'] = $request->method ?? 'Mobile JKN';
        $request['status'] = 1;

        $antrian = Antrian::createWithNomorAntrean($request->tanggalperiksa, $jadwal, function (array $numbers) use ($request, $jamMulai, $sekarang) {
            $jadwal_estimasi = Carbon::parse($request->tanggalperiksa.' '.$jamMulai, 'Asia/Jakarta')
                ->addMinutes(3 * $numbers['nomor_poli']);
            if ($jadwal_estimasi->lt($sekarang)) {
                $jadwal_estimasi = $sekarang->copy()->addMinutes(3);
            }

            $payload = $request->all();
            $payload['kodebooking'] = strtoupper(uniqid());
            $payload['estimasidilayani'] = (int) $jadwal_estimasi->getTimestampMs();

            return $payload;
        });

        $request['kodebooking'] = $antrian->kodebooking;
        $request['nomorantrean'] = $antrian->nomorantrean;
        $request['angkaantrean'] = $antrian->angkaantrean;
        $request['estimasidilayani'] = $antrian->estimasidilayani;
        $this->logMjknActivity(
            $logLabel,
            "Berhasil ambil antrean ({$antrian->method}) | Kodebooking: {$antrian->kodebooking} | No: {$antrian->nomorantrean} | Poli: {$antrian->namapoli} | Tgl: {$antrian->tanggalperiksa}"
        );
        $data = [
            'nomorantrean' => $request->nomorantrean,
            'angkaantrean' => $request->angkaantrean,
            'kodebooking' => $request->kodebooking,
            'norm' => $request->norm,
            'namapoli' => $request->namapoli,
            'namadokter' => $request->namadokter,
            'estimasidilayani' => $request->estimasidilayani,
            'sisakuotajkn' => $request->sisakuotajkn,
            'kuotajkn' => $request->kuotajkn,
            'sisakuotanonjkn' => $request->sisakuotanonjkn,
            'kuotanonjkn' => $request->kuotanonjkn,
            'keterangan' => $request->keterangan,
        ];

        return $this->sendResponse($data, 200);
    }

    /**
     * Validasi kesesuaian tanggal periksa dengan tanggal rencana kontrol untuk kunjungan kontrol (jeniskunjungan == 3).
     */
    private function validasiTanggalKontrol(Request $request)
    {
        if ((int) $request->jeniskunjungan !== 3) {
            return null;
        }
        if (empty($request->nomorreferensi)) {
            return $this->sendError('Nomor surat kontrol wajib diisi untuk kunjungan kontrol.', 201);
        }

        $tglKontrol = null;
        try {
            $vclaim = new VclaimController;
            $res = $vclaim->suratkontrol_nomor(new Request([
                'noSuratKontrol' => $request->nomorreferensi,
            ]));
            if ($res && isset($res->metadata->code) && $res->metadata->code == 200 && isset($res->response->tglRencanaKontrol)) {
                $tglKontrol = Carbon::parse($res->response->tglRencanaKontrol)->format('Y-m-d');
            } else {
                return $this->sendError($res->metadata->message ?? 'Surat kontrol tidak ditemukan.', $res->metadata->code ?? 201);
            }
        } catch (\Throwable $th) {
            $suratKontrol = SuratKontrol::where('noSuratKontrol', $request->nomorreferensi)->first();
            if ($suratKontrol && $suratKontrol->tglRencanaKontrol) {
                $tglKontrol = Carbon::parse($suratKontrol->tglRencanaKontrol)->format('Y-m-d');
            } else {
                return $this->sendError('Gagal memvalidasi tanggal kontrol: '.$th->getMessage(), 500);
            }
        }

        $tglPeriksa = Carbon::parse($request->tanggalperiksa)->format('Y-m-d');
        if ($tglPeriksa !== $tglKontrol) {
            return $this->sendError('Berobat harus sesuai dengan tanggal kontrol ('.$tglKontrol.').', 201);
        }

        return null;
    }

    public function sisa_antrian(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $this->logMjknActivity('MJKN - Sisa Antrean', "Gagal cek sisa antrean (validasi): {$error}");

            return $this->sendError($error, 400);
        }
        $antrian = Antrian::where('kodebooking', $request->kodebooking)->first();
        if (! $antrian) {
            $this->logMjknActivity(
                'MJKN - Sisa Antrean',
                "Gagal cek sisa antrean kodebooking {$request->kodebooking}: Kodebooking tidak ditemukan"
            );

            return $this->sendError('Kodebooking antrian tidak ditemukan', 201);
        }
        $baseQuery = Antrian::query()
            ->where('tanggalperiksa', $antrian->tanggalperiksa)
            ->when(filled($antrian->kodepoli), fn ($q) => $q->where('kodepoli', $antrian->kodepoli))
            ->when(filled($antrian->kodedokter), fn ($q) => $q->where('kodedokter', $antrian->kodedokter))
            ->when(filled($antrian->jampraktek), fn ($q) => $q->where('jampraktek', $antrian->jampraktek));

        $sisaantrian = (clone $baseQuery)->where('taskid', '<=', 3)->count();
        $antreanpanggil = (clone $baseQuery)->where('taskid', 4)->first()?->nomorantrean ?? '-';
        $waktutunggu = max(0, 300 * ($sisaantrian - 1));
        $data = [
            'nomorantrean' => $antrian->nomorantrean,
            'namapoli' => $antrian->namapoli,
            'namadokter' => $antrian->namadokter,
            'sisaantrean' => $sisaantrian,
            'antreanpanggil' => $antreanpanggil,
            'waktutunggu' => $waktutunggu,
            'keterangan' => $antrian->keterangan,
        ];
        $this->logMjknActivity(
            'MJKN - Sisa Antrean',
            "Cek sisa antrean kodebooking {$antrian->kodebooking} ({$antrian->nomorantrean}) poli {$antrian->namapoli} | Sisa: {$sisaantrian}, Dipanggil: {$antreanpanggil}"
        );

        return $this->sendResponse($data, 200);
    }

    public function batal_antrian(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
            'keterangan' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $this->logMjknActivity('MJKN - Batal Antrean', "Gagal batal antrean (validasi): {$error}");

            return $this->sendError($error, 400);
        }
        $antrian = Antrian::firstWhere('kodebooking', $request->kodebooking);
        if (isset($antrian)) {
            if ($antrian->taskid == 99) {
                $this->logMjknActivity(
                    'MJKN - Batal Antrean',
                    "Gagal batal antrean kodebooking {$antrian->kodebooking} ({$antrian->nomorantrean}): Antrean sudah dibatalkan sebelumnya"
                );

                return $this->sendError('Antrian sudah dibatalkan sebelumnya', 201);
            }
            if ($antrian->taskid >= 5) {
                $this->logMjknActivity(
                    'MJKN - Batal Antrean',
                    "Gagal batal antrean kodebooking {$antrian->kodebooking} ({$antrian->nomorantrean}): Pasien sudah dilayani (taskid {$antrian->taskid})"
                );

                return $this->sendError('Pasien sudah dilayani, antrian tidak bisa dibatalkan', 201);
            }
            $response = $this->batal_antrean($request);
            $code = (int) ($response->metadata->code ?? 201);
            $message = (string) ($response->metadata->message ?? 'Gagal membatalkan antrean.');
            if ($code === 200) {
                $antrian->update([
                    'taskid' => 99,
                    'keterangan' => $request->keterangan,
                ]);
                $kunjungan = $antrian->kunjungan;
                if ($kunjungan) {
                    $kunjungan->status = 99;
                    $kunjungan->update();
                }
                $this->logMjknActivity(
                    'MJKN - Batal Antrean',
                    "Berhasil batal antrean kodebooking {$antrian->kodebooking} ({$antrian->nomorantrean}) poli {$antrian->namapoli} tgl {$antrian->tanggalperiksa} | Alasan: {$request->keterangan}"
                );
                // try {
                //     $wa = new WhatsappController();
                //     $request['number'] = $antrian->nohp;
                //     $request['message'] = "Antrian atas nama pasien " . $antrian->nama . " dengan kode booking " . $antrian->kodebooking . " telah dibatalkan dengan keterangan " . $request->keterangan . ". Terimakasih.";
                //     $wa->send_message($request);
                //     $request['number'] = "120363344588087064@g.us";
                //     $wa->send_message_group($request);
                // } catch (\Throwable $th) {
                //     //throw $th;
                // }

                return $this->sendError($message, 200);
            }

            $this->logMjknActivity(
                'MJKN - Batal Antrean',
                "Gagal batal antrean kodebooking {$antrian->kodebooking}: {$message}"
            );

            return $this->sendError($message, $code);
        } else {
            $response = $this->batal_antrean($request);
            $this->logMjknActivity(
                'MJKN - Batal Antrean',
                "Gagal batal antrean kodebooking {$request->kodebooking}: {$response->metadata->message}"
            );

            return $this->sendError($response->metadata->message, $response->metadata->code);
        }
    }

    public $asalRujukan;

    public $noRujukan;

    public $tglRujukan;

    public $ppkRujukan;

    public $noSurat;

    public $tujuan;

    public $dpjpLayan;

    public $diagAwal;

    public $tujuanKunj;

    public $flagProcedure;

    public $kdPenunjang;

    public $assesmentPel;

    public function checkin_antrian(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
            'waktu' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $this->logMjknActivity('MJKN - Check-in Antrean', "Gagal check-in antrean (validasi): {$error}");

            return $this->sendError($error, 201);
        }
        $antrian = Antrian::firstWhere('kodebooking', $request->kodebooking);
        if (! $antrian) {
            $this->logMjknActivity(
                'MJKN - Check-in Antrean',
                "Gagal check-in antrean kodebooking {$request->kodebooking}: Kodebooking tidak ditemukan"
            );

            return $this->sendError('Kodebooking tidak ditemukan.', 404);
        }
        if ($antrian->taskid == 99) {
            $this->logMjknActivity(
                'MJKN - Check-in Antrean',
                "Gagal check-in antrean kodebooking {$antrian->kodebooking} ({$antrian->nomorantrean}): Antrean sudah dibatalkan"
            );

            return $this->sendError('Antrian sudah dibatalkan sebelumnya', 201);
        }
        if ($antrian->taskid >= 2) {
            $this->logMjknActivity(
                'MJKN - Check-in Antrean',
                "Gagal check-in antrean kodebooking {$antrian->kodebooking} ({$antrian->nomorantrean}): Pasien sudah mendapatkan pelayanan (taskid {$antrian->taskid})"
            );

            return $this->sendError('Pasien sudah mendapatkan pelayanan', 201);
        }

        $now = now();
        $isRealtime = (bool) (PengaturanAntrian::query()->value('syncron_antrian') ?? config('services.bpjs.antrian_realtime', false));
        if ($isRealtime) {
            $updateReq = new Request([
                'kodebooking' => $antrian->kodebooking,
                'taskid' => 1,
                'waktu' => $now,
            ]);
            $res = $this->update_antrean($updateReq);
            if (($res->metadata->code ?? null) != 200) {
                if (($res->metadata->message ?? '') != 'TaskId=1 sudah ada') {
                    return $this->sendError($res->metadata->message ?? 'Gagal update antrean BPJS', 201);
                }
            }
        }

        $antrian->update([
            'taskid' => 1,
            'taskid1' => $antrian->taskid1 ?? $now,
            'user1' => 2,
            'keterangan' => 'Telah checkin pada '.$now.'. Silahkan menunggu panggilan di loket pendaftaran.',
        ]);

        $this->logMjknActivity(
            'MJKN - Check-in Antrean',
            "Berhasil check-in antrean kodebooking {$antrian->kodebooking} ({$antrian->nomorantrean}) poli {$antrian->namapoli} tgl {$antrian->tanggalperiksa} (TaskId 1)"
        );

        return $this->sendError('Ok', 200);
    }

    public function info_pasien_baru(Request $request)
    {
        // return $this->sendError("Anda belum memiliki No RM (Pasien Baru). Silahkan daftar secara langsung ditempat.", 400);
        $validator = Validator::make($request->all(), [
            'nomorkartu' => 'required|numeric|digits:13',
            'nik' => 'required|numeric|digits:16',
            'nomorkk' => 'required|numeric',
            'nama' => 'required',
            'jeniskelamin' => 'required',
            'tanggallahir' => 'required|date|date_format:Y-m-d|before_or_equal:today',
            'nohp' => 'required',
            'alamat' => 'required',
            'kodeprop' => 'required',
            'namaprop' => 'required',
            'kodedati2' => 'required',
            'namadati2' => 'required',
            'kodekec' => 'required',
            'namakec' => 'required',
            'kodekel' => 'required',
            'namakel' => 'required',
            'rw' => 'required',
            'rt' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $this->logMjknActivity('MJKN - Info Pasien Baru', "Gagal registrasi pasien baru MJKN (validasi): {$error}");

            return $this->sendError($error, 201);
        }
        $pasienlama = Pasien::where('nik', $request->nik)->first();
        if (! $pasienlama) {
            $pasien = new Pasien;
            $pasiensebelumnya = Pasien::orderBy('norm', 'desc')->first()?->norm;
            if ($pasiensebelumnya) {
                $norm = sprintf('%06d', $pasiensebelumnya + 1);
            } else {
                $norm = '000001';
            }
            $pasien->norm = $norm;
            $pasien->nomorkartu = $request->nomorkartu;
            $pasien->nik = $request->nik;
            $pasien->nama = $request->nama;
            $pasien->nohp = $request->nohp;
            $pasien->gender = $request->jeniskelamin;
            $pasien->tgl_lahir = $request->tanggallahir;
            $pasien->alamat = $request->alamat;
            $pasien->desa_id = $request->namakel;
            $pasien->kecamatan_id = $request->namakec;
            $pasien->kabupaten_id = $request->namadati2;
            $pasien->provinsi_id = $request->namaprop;
            $pasien->status = 1;
            $pasien->user = 1;
            $pasien->pic = 'Mobile JKN';
            $pasien->updated_at = now();
            $pasien->save();
            $this->logMjknActivity(
                'MJKN - Info Pasien Baru',
                "Berhasil registrasi pasien baru via Mobile JKN ({$request->namakec}, {$request->namadati2})"
            );
            $data = [
                'norm' => $norm,
            ];

            return $this->sendResponse($data, 200);
        } else {
            $this->logMjknActivity(
                'MJKN - Info Pasien Baru',
                'Gagal registrasi pasien baru MJKN: Data peserta sudah pernah dientrikan'
            );

            return $this->sendError('Data Peserta Sudah Pernah Dientrikan', 201);
        }
    }

    public function ambil_antrian_farmasi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $this->logMjknActivity('MJKN - Ambil Antrean Farmasi', "Gagal ambil antrean farmasi (validasi): {$error}");

            return $this->sendError($error, 400);
        }
        $antrian = Antrian::firstWhere('kodebooking', $request->kodebooking);
        if (empty($antrian)) {
            $this->logMjknActivity(
                'MJKN - Ambil Antrean Farmasi',
                "Gagal ambil antrean farmasi kodebooking {$request->kodebooking}: Kodebooking tidak ditemukan"
            );

            return $this->sendError('Kode booking tidak ditemukan', 201);
        }
        $request['nomorantrean'] = $antrian->angkaantrean;
        $request['keterangan'] = 'resep sistem antrian';
        $request['jenisresep'] = 'Racikan/Non Racikan';
        $res = $this->tambah_antrean_farmasi($request);
        $responses = [
            'jenisresep' => $request->jenisresep,
            'nomorantrean' => $request->nomorantrean,
            'keterangan' => $request->keterangan,
        ];
        $this->logMjknActivity(
            'MJKN - Ambil Antrean Farmasi',
            "Berhasil ambil antrean farmasi kodebooking {$antrian->kodebooking} | No: {$request->nomorantrean} | Jenis: {$request->jenisresep}"
        );

        return $this->sendResponse($responses, 200);
    }

    public function status_antrian_farmasi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodebooking' => 'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $this->logMjknActivity('MJKN - Status Antrean Farmasi', "Gagal cek status antrean farmasi (validasi): {$error}");

            return $this->sendError($error, 400);
        }
        $antrian = Antrian::firstWhere('kodebooking', $request->kodebooking);
        if (empty($antrian)) {
            $this->logMjknActivity(
                'MJKN - Status Antrean Farmasi',
                "Gagal cek status antrean farmasi kodebooking {$request->kodebooking}: Kodebooking tidak ditemukan"
            );

            return $this->sendError('Kode booking tidak ditemukan', 201);
        }
        $totalantrean = Antrian::whereDate('tanggalperiksa', $antrian->tanggalperiksa)
            ->where('taskid', '!=', 99)
            ->count();
        $antreanpanggil = Antrian::whereDate('tanggalperiksa', $antrian->tanggalperiksa)
            ->whereIn('taskid', [4, 6])
            ->first();
        $antreansudah = Antrian::whereDate('tanggalperiksa', $antrian->tanggalperiksa)
            ->count();
        $request['totalantrean'] = $totalantrean ?? 0;
        $request['sisaantrean'] = $totalantrean ?? 0;
        $request['antreanpanggil'] = $antreanpanggil->angkaantrean ?? 0;
        $request['keterangan'] = $antrian->keterangan;
        $request['jenisresep'] = 'Racikan/Non Racikan';
        $responses = [
            'jenisresep' => $request->jenisresep,
            'totalantrean' => $request->totalantrean,
            'sisaantrean' => $request->sisaantrean,
            'antreanpanggil' => $request->antreanpanggil,
            'keterangan' => $request->keterangan,
        ];
        $this->logMjknActivity(
            'MJKN - Status Antrean Farmasi',
            "Cek status antrean farmasi kodebooking {$antrian->kodebooking} | Total: {$request['totalantrean']}, Dipanggil: {$request['antreanpanggil']}"
        );

        return $this->sendResponse($responses, 200);
    }
}
