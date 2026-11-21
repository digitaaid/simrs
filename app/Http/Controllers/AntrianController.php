<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Antrian;
use App\Models\Integration;
use App\Models\JadwalDokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\PengaturanAntrian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class AntrianController extends ApiController
{
    public function displayantrian()
    {
        try {
            $jadwals = JadwalDokter::where('hari', now()->dayOfWeek)->get();
            return view('livewire.antrian.display-antrian', compact('jadwals'));
        } catch (\Throwable $th) {
            //throw $th;
            $jadwals = JadwalDokter::where('hari', now()->dayOfWeek)->get();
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
            "pendaftaran" => $antrianpendaftaran ?  substr($antrianpendaftaran->nomorantrean, 1) : "-",
            "pendaftaranhuruf" =>  $antrianpendaftaran ? substr($antrianpendaftaran->nomorantrean, 0, 1)  : "-",
            "pendaftarankodebooking" =>  $antrianpendaftaran ? $antrianpendaftaran->kodebooking : "-",
            "pendaftaranstatus" =>  $antrianpendaftaran ? $antrianpendaftaran->panggil : "-",
            "pendaftaranpoli" => $antrianpendaftaran ? ($antrianpendaftaran->namapoli ?? "-") : "-",
            "pendaftaranmenunggu" => $pendaftaranMenunggu->count(),
            "pendaftaranselanjutnya" => $pendaftaranMenunggu->pluck('kodebooking', 'nomorantrean'),

            "poliklinik" => $antriandokter ? substr($antriandokter->nomorantrean, 1) : "-",
            "poliklinikhuruf" => $antriandokter ? substr($antriandokter->nomorantrean, 0, 1) : "-",
            "poliklinikkode" => $antriandokter ?  $antriandokter->kodepoli : "-",
            "polikliniknama" => $antriandokter ?  $antriandokter->nama : "-",
            "poliklinikpoli" => $antriandokter ?  $antriandokter->namapoli : "",
            "poliklinikkodebooking" => $antriandokter ?  $antriandokter->kodebooking : "-",
            "poliklinikstatus" => $antriandokter ?  $antriandokter->panggil : "-",
            "poliklinikmenunggu" => $poliklinikMenunggu->count(),
            "poliklinikselanjutnya" => $poliklinikMenunggu->values(),

            "totalantrian" => $antrian->where('taskid', '!=', 99)->count(),
            "selesaiantrian" => $antrian->whereIn('taskid', [5, 6, 7])->count(),
        ];
        return $this->sendResponse($data, 200);
    }
    public function displayantrianfarmasi()
    {
        try {
            //code...
            $jadwals = JadwalDokter::where('hari', now()->dayOfWeek)->get();
            return view('livewire.antrian.display-antrian-farmasi', compact('jadwals'));
        } catch (\Throwable $th) {
            //throw $th;
            $jadwals = JadwalDokter::where('hari', now()->dayOfWeek)->get();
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

            "poliklinik" => $antriandokter ? substr($antriandokter->nomorantrean, 1) : "-",
            "poliklinikhuruf" => $antriandokter ? substr($antriandokter->nomorantrean, 0, 1) : "-",
            "poliklinikkode" => $antriandokter ? $antriandokter->kodepoli : "-",
            "polikliniknama" => $antriandokter ? $antriandokter->namapoli : "-",
            "poliklinikpasien" => $antriandokter ? $antriandokter->nama : "-",
            "poliklinikkodebooking" => $antriandokter ? $antriandokter->kodebooking : "-",
            "poliklinikstatus" => $antriandokter ? $antriandokter->panggil : "-",
            "poliklinikmenunggu" => $antrian->where('taskid', 3)->count(),
            "poliklinikselanjutnya" => $antrian->where('taskid', 3)->values(),

            "farmasi" => $antrianfarmasi ? substr($antrianfarmasi->nomorantrean, 1) : "-",
            "farmasihuruf" => $antrianfarmasi ? substr($antrianfarmasi->nomorantrean, 0, 1) : "-",
            "farmasinama" => $antrianfarmasi ? $antrianfarmasi->nama : "-",
            "farmasipoli" => $antrianfarmasi ? ($antrianfarmasi->namapoli ?? "-") : "-",
            "farmasistatus" => $antrianfarmasi ? $antrianfarmasi->panggil : "-",
            "farmasikodebooking" => $antrianfarmasi ? $antrianfarmasi->kodebooking : "-",
            "farmasimenunggu" => $antrian->where('taskid', '>=', 5)->where('taskid', '<=', 6)->count(),
            "farmasiselanjutnya" => $antrian->where('taskid', '>=', 5)->where('taskid', '<=', 6)->values(),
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
        $data['base_url'] =  $api->baseUrl ?? null;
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
        $tStamp = strval(time());
        $signature = hash_hmac('sha256', $cons_id . "&" . $tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);
        $data['user_key'] = $userkey;
        $data['x-cons-id'] = $cons_id;
        $data['x-timestamp'] = $tStamp;
        $data['x-signature'] = $encodedSignature;
        $data['decrypt_key'] = $cons_id . $secretKey . $tStamp;
        return $data;
    }
    public function stringDecrypt($key, $string)
    {
        $encrypt_method = 'AES-256-CBC';
        $key_hash = hex2bin(hash('sha256', $key));
        $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);
        $output = \LZCompressor\LZString::decompressFromEncodedURIComponent($output);
        return $output;
    }
    public function response_decrypt($response, $signature)
    {
        $decoded = json_decode($response->body());
        if (!$decoded || !isset($decoded->metadata)) {
            return $this->sendError('Respons server BPJS tidak valid atau gagal terhubung (HTTP ' . $response->status() . ').', 500);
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
        $decoded = json_decode($response->body());
        if (!$decoded || !isset($decoded->metadata)) {
            return $this->sendError('Respons server BPJS tidak valid atau gagal terhubung (HTTP ' . $response->status() . ').', 500);
        }
        return $decoded;
    }
    // API BPJS
    public function ref_poli()
    {
        try {
            $url = $this->api()->base_url . "ref/poli";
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
            $url = $this->api()->base_url . "ref/dokter";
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
                "kodepoli" => "required",
                "tanggal" => "required|date",
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->errors()->first(), 400);
            }
            $url = $this->api()->base_url . "jadwaldokter/kodepoli/" . $request->kodepoli . "/tanggal/" . $request->tanggal;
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
            $url = $this->api()->base_url . "ref/poli/fp";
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
            "kodepoli" =>  "required",
            "kodesubspesialis" =>  "required",
            "kodedokter" =>  "required",
            "jadwal" =>  "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(),  400);
        }
        try {
            $url = $this->api()->base_url . "jadwaldokter/updatejadwaldokter";
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->post(
                $url,
                $request->all()
            );
            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }
    public function ref_pasien_fingerprint(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "identitas" => "required",
            "noidentitas" =>  "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->api()->base_url . "ref/pasien/fp/identitas/" . $request->identitas . "/noidentitas/" . $request->noidentitas;
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->get($url);
            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage(), 500);
        }
    }
    public function tambah_antrean(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
            "jenispasien" =>  "required",
            "nomorkartu" =>  "required|digits:13|numeric",
            "nik" =>  "required|digits:16|numeric",
            "nohp" => "required|numeric",
            "kodepoli" =>  "required",
            "namapoli" =>  "required",
            "pasienbaru" =>  "required",
            "norm" =>  "required",
            "tanggalperiksa" =>  "required|date|date_format:Y-m-d",
            "kodedokter" =>  "required",
            "namadokter" =>  "required",
            "jampraktek" =>  "required",
            "jeniskunjungan" => "required",
            // "nomorreferensi" =>  "required",
            "nomorantrean" =>  "required",
            "angkaantrean" =>  "required",
            "estimasidilayani" =>  "required",
            "sisakuotajkn" =>  "required",
            "kuotajkn" => "required",
            "sisakuotanonjkn" => "required",
            "kuotanonjkn" => "required",
            "keterangan" =>  "required",
            "nama" =>  "required",

        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(),  400);
        }
        try {
            $url =  $this->api()->base_url .  "antrean/add";
            $signature = $this->signature();
            $data =   [
                "kodebooking" => $request->kodebooking,
                "jenispasien" => $request->jenispasien,
                "nomorkartu" => $request->nomorkartu,
                "nik" => $request->nik,
                "nohp" => $request->nohp,
                "kodepoli" => $request->kodepoli,
                "namapoli" => $request->namapoli,
                "pasienbaru" => $request->pasienbaru,
                "norm" => $request->norm,
                "tanggalperiksa" => $request->tanggalperiksa,
                "kodedokter" => $request->kodedokter,
                "namadokter" => $request->namadokter,
                "jampraktek" => $request->jampraktek,
                "jeniskunjungan" => $request->jeniskunjungan,
                "nomorreferensi" => $request->nomorreferensi,
                "nomorantrean" => $request->nomorantrean,
                "angkaantrean" => $request->angkaantrean,
                "estimasidilayani" => $request->estimasidilayani,
                "sisakuotajkn" => $request->sisakuotajkn,
                "kuotajkn" => $request->kuotajkn,
                "sisakuotanonjkn" => $request->sisakuotanonjkn,
                "kuotanonjkn" => $request->kuotanonjkn,
                "keterangan" => $request->keterangan,
            ];
            $response = Http::timeout(15)->withHeaders($signature)->post(
                $url,
                $data
            );
            return $this->response_decrypt($response, $signature);
        } catch (\Throwable $th) {
            return $this->sendError('Tidak terhubung ke jaringan ' . $th->getMessage(), 500);
        }
    }
    public function tambah_antrean_farmasi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
            "jenisresep" =>  "required",
            "nomorantrean" =>  "required",
            "keterangan" =>  "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->api()->base_url . "antrean/farmasi/add";
        $signature = $this->signature();
        $response = Http::timeout(15)->withHeaders($signature)->post(
            $url,
            [
                "kodebooking" => $request->kodebooking,
                "jenisresep" => $request->jenisresep,
                "nomorantrean" => $request->nomorantrean,
                "keterangan" => $request->keterangan,
            ]
        );
        return $this->response_decrypt($response, $signature);
    }
    public function update_antrean(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
            "taskid" =>  "required",
            "waktu" =>  "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(),  400);
        }
        $url =  $this->api()->base_url .  "antrean/updatewaktu";
        $signature = $this->signature();
        $response = Http::timeout(15)->withHeaders($signature)->post(
            $url,
            [
                "kodebooking" => $request->kodebooking,
                "taskid" => $request->taskid,
                "waktu" => $request->waktu,
                "jenisresep" => $request->jenisresep,
            ]
        );
        return $this->response_decrypt($response, $signature);
    }
    public function batal_antrean(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
            "keterangan" =>  "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(),  400);
        }
        $url =  $this->api()->base_url .  "antrean/batal";
        $signature = $this->signature();
        $response = Http::timeout(15)->withHeaders($signature)->post(
            $url,
            [
                "kodebooking" => $request->kodebooking,
                "keterangan" => $request->keterangan,
            ]
        );
        return $this->response_decrypt($response, $signature);
    }
    public function taskid_antrean(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->api()->base_url . "antrean/getlisttask";
            $signature = $this->signature();
            $response = Http::timeout(15)->withHeaders($signature)->post(
                $url,
                [
                    "kodebooking" => $request->kodebooking,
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
            "tanggal" =>  "required|date|date_format:Y-m-d",
            "waktu" => "required|in:rs,server",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->api()->base_url . "dashboard/waktutunggu/tanggal/" . $request->tanggal . "/waktu/" . $request->waktu;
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
            "bulan" =>  "required|date_format:m",
            "tahun" =>  "required|date_format:Y",
            "waktu" => "required|in:rs,server",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->api()->base_url . "dashboard/waktutunggu/bulan/" . $request->bulan . "/tahun/" . $request->tahun . "/waktu/" . $request->waktu;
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
            "tanggal" =>  "required|date",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->api()->base_url . "antrean/pendaftaran/tanggal/" . $request->tanggal;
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
            "kodebooking" =>  "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->api()->base_url . "antrean/pendaftaran/kodebooking/" . $request->kodebooking;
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
            $url = $this->api()->base_url . "antrean/pendaftaran/aktif";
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
            "kodepoli" =>  "required",
            "kodedokter" =>  "required",
            "hari" =>  "required",
            "jampraktek" =>  "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        try {
            $url = $this->api()->base_url . "antrean/pendaftaran/kodepoli/" . $request->kodepoli . "/kodedokter/" . $request->kodedokter . "/hari/" . $request->hari . "/jampraktek/" . $request->jampraktek;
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
        ActivityLog::createLog(
            'Get Token Antrean',
            'Get Token Antrean'
        );
        if (Auth::attempt(['username' => $request->header('x-username'), 'password' => $request->header('x-password')])) {
            $user = Auth::user();
            $data['token'] =  $user->createToken('MyApp')->plainTextToken;
            return $this->sendResponse($data, 200);
        } else {
            return $this->sendError("Unauthorized (Username dan Password Salah)",  201);
        }
    }
    public function status_antrian(Request $request)
    {
        ActivityLog::createLog(
            'Status Antrean',
            'Status Antrean'
        );
        // validator
        $validator = Validator::make($request->all(), [
            "kodepoli" => "required",
            "kodedokter" => "required",
            "tanggalperiksa" => "required|date|date_format:Y-m-d",
            "jampraktek" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 201);
        }
        // check tanggal backdate
        // $request['tanggal'] = $request->tanggalperiksa;
        // if (Carbon::parse($request->tanggalperiksa)->endOfDay()->isPast()) {
        //     return $this->sendError("Tanggal periksa tidak berlaku", 201);
        // }
        // get jadwal poliklinik dari simrs
        $jadwal = JadwalDokter::where("hari",  Carbon::parse($request->tanggalperiksa)->dayOfWeek)
            ->where("kodepoli", $request->kodepoli)
            ->where('kodedokter', $request->kodedokter)
            ->where("jampraktek", $request->jampraktek)
            ->first();
        // tidak ada jadwal
        if (!isset($jadwal)) {
            return $this->sendError("Jadwal dokter poliklinik tidak ditemukan", 201);
        }
        if ($jadwal->libur == 1) {
            return $this->sendError("Jadwal Dokter dihari tersebut sedang diliburkan.",  201);
        }
        if ($jadwal) {
            $jamPraktek = $jadwal->jampraktek; // Jadwal praktek poliklinik
            $tanggalPeriksa = $request->tanggalperiksa; // Tanggal periksa yang diminta
            list($jamMulai, $jamSelesai) = explode("-", $jamPraktek);
            $jamMulaiTimestamp = strtotime($tanggalPeriksa . " " . $jamMulai);
            $jamSelesaiTimestamp = strtotime($tanggalPeriksa . " " . $jamSelesai);
            $currentTimestamp = time();
            if ($currentTimestamp > $jamSelesaiTimestamp && Carbon::parse($tanggalPeriksa)->isToday()) {
                return $this->sendError("Pendaftaran jadwal Poliklinik " . $jadwal->namapoli    . " " . $jadwal->namadokter . " telah tutup jam " . $jamSelesai,  201);
            }
        }
        // get hitungan antrian
        $antrians = Antrian::where('tanggalperiksa', $request->tanggalperiksa)
            ->where('kodepoli', $request->kodepoli)
            ->where('kodedokter', $request->kodedokter)
            ->where('jampraktek', $request->jampraktek)
            ->where('taskid', '!=', 99)
            ->count();
        // cek kapasitas pasien
        if ($antrians >= $jadwal->kapasitas) {
            return $this->sendError("Kuota Dokter Telah Penuh",  201);
        }
        //  get nomor antrian
        $antreanpanggil =  Antrian::where('kodepoli', $request->kodepoli)
            ->where('tanggalperiksa', $request->tanggalperiksa)
            ->where('taskid', 4)
            ->first();
        // get jumlah antrian jkn dan non-jkn
        $antrianjkn = Antrian::where('kodepoli', $request->kodepoli)
            ->where('tanggalperiksa', $request->tanggalperiksa)
            ->where('taskid', '!=', 99)
            ->where('kodedokter', $request->kodedokter)
            ->where('jenispasien', "JKN")->count();
        $antriannonjkn = Antrian::where('kodepoli', $request->kodepoli)
            ->where('tanggalperiksa', $request->tanggalperiksa)
            ->where('tanggalperiksa', $request->tanggalperiksa)
            ->where('kodedokter', $request->kodedokter)
            ->where('taskid', '!=', 99)
            ->where('jenispasien', "NON-JKN")->count();
        $response = [
            "namapoli" => $jadwal->namapoli,
            "namadokter" => $jadwal->namadokter,
            "totalantrean" => $antrians,
            "sisaantrean" => $jadwal->kapasitas - $antrians,
            "antreanpanggil" => $antreanpanggil->nomorantrean ?? 0,
            "sisakuotajkn" => round($jadwal->kapasitas * 80 / 100) -  $antrianjkn,
            "kuotajkn" => round($jadwal->kapasitas * 80 / 100),
            "sisakuotanonjkn" => round($jadwal->kapasitas * 20 / 100) - $antriannonjkn,
            "kuotanonjkn" =>  round($jadwal->kapasitas * 20 / 100),
            "keterangan" => "Informasi antrian poliklinik",
            "jadwal_id" => $jadwal->id,
        ];
        return $this->sendResponse($response, 200);
    }
    public function ambil_antrian(Request $request)
    {
        ActivityLog::createLog(
            'Ambil Antrean Antrean',
            'Ambil Antrean Antrean'
        );
        $validator = Validator::make($request->all(), [
            "nomorkartu" => "required|numeric|digits:13",
            "nik" => "required|numeric|digits:16",
            "nohp" => "required",
            "kodepoli" => "required",
            // "norm" => "required",
            "tanggalperiksa" => "required",
            "kodedokter" => "required",
            "jampraktek" => "required",
            "jeniskunjungan" => "required|numeric",
            // "nomorreferensi" => "numeric",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        // check tanggal backdate
        if (Carbon::parse($request->tanggalperiksa)->endOfDay()->isPast()) {
            // return $this->sendError("Tanggal periksa sudah terlewat", 400);
        }
        // cek duplikasi nik antrian
        $antrian_nik = Antrian::where('tanggalperiksa', $request->tanggalperiksa)
            ->where('nik', $request->nik)
            ->where('taskid', '<=', 5)
            ->first();
        if ($antrian_nik) {
            return $this->sendError("Nomor antrian hanya dapat diambil 1 kali. Anda telah memiliki antrian dengan kode booking " . $antrian_nik->kodebooking,  201);
        }
        // cek pasien baru
        $pasien = Pasien::where('nomorkartu',  $request->nomorkartu)->first();
        if (empty($pasien)) {
            return $this->sendError("Data pasien ini tidak ditemukan. Silahkan melakukan registrasi pasien baru",  202);
        }
        // cek no kartu sesuai tidak
        if ($pasien->nik != $request->nik) {
            return $this->sendError("NIK anda yang terdaftar di BPJS dengan berbeda. Silahkan perbaiki melalui pendaftaran offline",  201);
        }
        $statusantrian = $this->status_antrian($request);
        if ($statusantrian->metadata->code == 200) {
            $request['sisakuotajkn']  = $statusantrian->response->sisakuotajkn;
            $request['kuotajkn']  = $statusantrian->response->kuotajkn;
            $request['sisakuotanonjkn']  = $statusantrian->response->sisakuotanonjkn;
            $request['kuotanonjkn']  = $statusantrian->response->kuotanonjkn;
            $request['namapoli']  = $statusantrian->response->namapoli;
            $request['namadokter']  = $statusantrian->response->namadokter;
            $request['jadwal_id']  = $statusantrian->response->jadwal_id;
        } else {
            return $this->sendError($statusantrian->metadata->message, $statusantrian->metadata->code);
        }
        $request['kodebooking'] = strtoupper(uniqid());
        $jadwal = JadwalDokter::find($request->jadwal_id);
        $antiranhari = Antrian::where('tanggalperiksa', $request->tanggalperiksa)->count();
        $antrianpoli = Antrian::where('tanggalperiksa', $request->tanggalperiksa)->where('jadwal_id', $jadwal->id)->where('taskid', '<=', 5)->count();
        $request['nomorantrean'] = $jadwal->huruf . $antrianpoli + 1;
        $request['angkaantrean'] =  $antiranhari + 1;
        $timestamp = $request->tanggalperiksa . ' ' . explode('-', $request->jampraktek)[0] . ':00';
        $jadwal_estimasi = Carbon::createFromFormat('Y-m-d H:i:s', $timestamp, 'Asia/Jakarta')->addMinutes(3 * ($antrianpoli + 1));
        $request['estimasidilayani'] = $jadwal_estimasi->timestamp * 1000;
        $request['jenispasien'] =  $request->nomorreferensi  ? "JKN" : "NON-JKN";
        $request['nomorreferensi'] =  $request->nomorreferensi;
        if ($request->jeniskunjungan == 3) {
            $request['nomorsuratkontrol'] =  $request->nomorreferensi;
        } else {
            $request['nomorrujukan'] =  $request->nomorreferensi;
        }
        $request['keterangan'] = 'Silahkan datang sebelum jam praktek dokter untuk checkin fingerprint atau face-recognition. Terimkasih.';
        $request['pasienbaru'] =  $pasien ? 0 : 1;
        $request['nama'] =  $pasien ? $pasien->nama : 'Pasien Baru';
        $request['norm'] = $pasien->norm;
        $request['method'] =  $request->method ??  'Mobile JKN';
        $request['status'] = 1;
        $antrian = Antrian::create($request->all());
        ActivityLog::create([
            'user_id' => 0,
            'activity' => 'Ambil Antrian BPJS',
            'description' =>  'Berhasil ambil antrian atas nama pasien ' . $antrian->nama . ' dengan kodebooking ' . $antrian->kodebooking . ' untuk tanggal ' . $antrian->tanggalperiksa . ' dan nomorantrean ' . $antrian->nomorantrean,
        ]);
        // try {
        //     $wa = new WhatsappController();
        //     $request['message'] = "Antrian berhasil melalui *" . $antrian->method . "*\nNama : *" . $antrian->nama . "* \nNo HP : " . $antrian->nohp . "\nNo BPJS : " . $antrian->nomorkartu . "\nKodebooking : " . $antrian->kodebooking . "\nNomor Antrian : " . $antrian->nomorantrean . "\nTanggal : " . $antrian->tanggalperiksa . "\nDokter : " . $antrian->namadokter . "\nJam Praktek : " . $antrian->jampraktek;
        //     $request['number'] = $antrian->nohp;
        //     $wa->send_message($request);
        //     $request['number'] = "120363344588087064@g.us";
        //     $wa->send_message_group($request);
        // } catch (\Throwable $th) {
        //     //throw $th;
        // }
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
    public function ambil_antrian_mjkn(Request $request)
    {
        ActivityLog::createLog(
            'Ambil Antrean Antrean MJKN',
            'Ambil Antrean Antrean MJKN'
        );
        $validator = Validator::make($request->all(), [
            "nomorkartu" => "required|numeric|digits:13",
            "nik" => "required|numeric|digits:16",
            "nohp" => "required",
            "kodepoli" => "required",
            // "norm" => "required",
            "tanggalperiksa" => "required",
            "kodedokter" => "required",
            "jampraktek" => "required",
            "jeniskunjungan" => "required|numeric",
            // "nomorreferensi" => "numeric",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        // check tanggal backdate
        if (Carbon::parse($request->tanggalperiksa)->endOfDay()->isPast()) {
            return $this->sendError("Tanggal periksa sudah terlewat", 400);
        }
        // cek duplikasi nik antrian
        $antrian_nik = Antrian::where('tanggalperiksa', $request->tanggalperiksa)
            ->where('nik', $request->nik)
            ->where('taskid', '<=', 5)
            ->first();
        if ($antrian_nik) {
            return $this->sendError("Nomor antrian hanya dapat diambil 1 kali. Anda telah memiliki antrian dengan kode booking " . $antrian_nik->kodebooking,  201);
        }
        // cek pasien baru
        $pasien = Pasien::where('nomorkartu',  $request->nomorkartu)->first();
        if (empty($pasien)) {
            return $this->sendError("Data pasien ini tidak ditemukan. Silahkan melakukan registrasi pasien baru",  202);
        }
        // cek no kartu sesuai tidak
        if ($pasien->nik != $request->nik) {
            return $this->sendError("NIK anda yang terdaftar di BPJS dengan berbeda. Silahkan perbaiki melalui pendaftaran offline",  201);
        }
        $statusantrian = $this->status_antrian($request);
        if ($statusantrian->metadata->code == 200) {
            $request['sisakuotajkn']  = $statusantrian->response->sisakuotajkn;
            $request['kuotajkn']  = $statusantrian->response->kuotajkn;
            $request['sisakuotanonjkn']  = $statusantrian->response->sisakuotanonjkn;
            $request['kuotanonjkn']  = $statusantrian->response->kuotanonjkn;
            $request['namapoli']  = $statusantrian->response->namapoli;
            $request['namadokter']  = $statusantrian->response->namadokter;
            $request['jadwal_id']  = $statusantrian->response->jadwal_id;
        } else {
            return $this->sendError($statusantrian->metadata->message, $statusantrian->metadata->code);
        }
        $request['kodebooking'] = strtoupper(uniqid());
        $jadwal = JadwalDokter::find($request->jadwal_id);
        $antiranhari = Antrian::where('tanggalperiksa', $request->tanggalperiksa)->count();
        $antrianpoli = Antrian::where('tanggalperiksa', $request->tanggalperiksa)->where('jadwal_id', $jadwal->id)->count();
        $request['nomorantrean'] = $jadwal->huruf . $antrianpoli + 1;
        $request['angkaantrean'] =  $antiranhari + 1;
        $timestamp = $request->tanggalperiksa . ' ' . explode('-', $request->jampraktek)[0] . ':00';
        $jadwal_estimasi = Carbon::createFromFormat('Y-m-d H:i:s', $timestamp, 'Asia/Jakarta')->addMinutes(3 * ($antiranhari + 1));
        $request['estimasidilayani'] = $jadwal_estimasi->timestamp * 1000;
        $request['jenispasien'] =  $request->nomorreferensi  ? "JKN" : "NON-JKN";
        $request['nomorreferensi'] =  $request->nomorreferensi;
        if ($request->jeniskunjungan == 3) {
            $request['nomorsuratkontrol'] =  $request->nomorreferensi;
        } else {
            $request['nomorrujukan'] =  $request->nomorreferensi;
        }
        $request['keterangan'] = 'Silahkan datang sebelum jam praktek dokter untuk checkin fingerprint atau face-recognition. Terimkasih.';
        $request['pasienbaru'] =  $pasien ? 0 : 1;
        $request['nama'] =  $pasien ? $pasien->nama : 'Pasien Baru';
        $request['norm'] = $pasien->norm;
        $request['method'] =  $request->method ??  'Mobile JKN';
        $request['status'] = 1;
        $antrian = Antrian::create($request->all());
        ActivityLog::create([
            'user_id' => 0,
            'activity' => 'Ambil Antrian BPJS',
            'description' =>  'Berhasil ambil antrian atas nama pasien ' . $antrian->nama . ' dengan kodebooking ' . $antrian->kodebooking . ' untuk tanggal ' . $antrian->tanggalperiksa . ' dan nomorantrean ' . $antrian->nomorantrean,
        ]);
        // try {
        //     $wa = new WhatsappController();
        //     $request['message'] = "Antrian berhasil melalui *" . $antrian->method . "*\nNama : *" . $antrian->nama . "* \nNo HP : " . $antrian->nohp . "\nNo BPJS : " . $antrian->nomorkartu . "\nKodebooking : " . $antrian->kodebooking . "\nNomor Antrian : " . $antrian->nomorantrean . "\nTanggal : " . $antrian->tanggalperiksa . "\nDokter : " . $antrian->namadokter . "\nJam Praktek : " . $antrian->jampraktek;
        //     $request['number'] = $antrian->nohp;
        //     $wa->send_message($request);
        //     $request['number'] = "120363344588087064@g.us";
        //     $wa->send_message_group($request);
        // } catch (\Throwable $th) {
        //     //throw $th;
        // }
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
    public function sisa_antrian(Request $request)
    {
        ActivityLog::createLog(
            'Sisa Antrean',
            'Sisa Antrean'
        );
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $antrian = Antrian::where('kodebooking', $request->kodebooking)->first();
        if (!$antrian) {
            return $this->sendError("Kodebooking antrian tidak ditemukan", 201);
        }
        $sisaantrian = Antrian::where('tanggalperiksa', $antrian->tanggalperiksa)->where('taskid', "<=", 3)->count();
        $antreanpanggil = Antrian::where('tanggalperiksa', $antrian->tanggalperiksa)->where('taskid', 4)->first()->nomorantrean ?? '-';
        $waktutunggu = 300 +  300 * ($sisaantrian - 1);
        $data = [
            'nomorantrean' => $antrian->nomorantrean,
            'namapoli' => $antrian->namapoli,
            'namadokter' => $antrian->namadokter,
            'sisaantrean' => $sisaantrian,
            'antreanpanggil' => $antreanpanggil,
            'waktutunggu' => $waktutunggu,
            'keterangan' => $antrian->keterangan,
        ];
        return $this->sendResponse($data, 200);
    }
    public function batal_antrian(Request $request)
    {
        ActivityLog::createLog(
            'Batal Antrian',
            'Batal Antrian'
        );
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
            "keterangan" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $antrian = Antrian::firstWhere('kodebooking', $request->kodebooking);
        if (isset($antrian)) {
            if ($antrian->taskid == 99) {
                return $this->sendError('Antrian sudah dibatalkan sebelumnya', 201);
            }
            if ($antrian->taskid >= 5) {
                return $this->sendError('Pasien sudah dilayani, antrian tidak bisa dibatalkan', 201);
            }
            $response = $this->batal_antrean($request);
            if ($response->metadata->code = 200) {
                $antrian->update([
                    "taskid" => 99,
                    "keterangan" => $request->keterangan,
                ]);
                $kunjungan = $antrian->kunjungan;
                if ($kunjungan) {
                    $kunjungan->status = 99;
                    $kunjungan->update();
                }
                ActivityLog::create([
                    'user_id' => 0,
                    'activity' => 'Batal Antrian BPJS',
                    'description' =>  'Berhasil batal antrian atas nama pasien ' . $antrian->nama . ' dengan kodebooking ' . $antrian->kodebooking . ' untuk tanggal ' . $antrian->tanggalperiksa . ' dan nomorantrean ' . $antrian->nomorantrean . ' dengan keterangan ' . $request->keterangan,
                ]);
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
            }
            return $this->sendError($response->metadata->message, 200);
        } else {
            $response = $this->batal_antrean($request);
            return $this->sendError($response->metadata->message,  $response->metadata->code);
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
        ActivityLog::createLog(
            'Checkin Antrian',
            'Checkin Antrian'
        );
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
            "waktu" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(),  201);
        }
        $antrian = Antrian::firstWhere('kodebooking', $request->kodebooking);
        if ($antrian->taskid == 99) {
            return $this->sendError('Antrian sudah dibatalkan sebelumnya', 201);
        }
        if ($antrian->taskid >= 4) {
            return $this->sendError('Pasien sudah mendapatkan pelayanan', 201);
        }
        $now = now();
        if ($antrian) {
            // crate sep
            // $api = new VclaimController();
            // if ($antrian->jeniskunjungan == 3) {
            //     $this->tujuanKunj = "2";
            //     $this->flagProcedure = "";
            //     $this->kdPenunjang = "";
            //     $this->assesmentPel = "2";
            //     $request = new Request([
            //         "noSuratKontrol" => $antrian->nomorreferensi,
            //     ]);
            //     $res = $api->suratkontrol_nomor($request);
            //     if ($res->metadata->code == 200) {
            //         $this->diagAwal =  explode(' - ', $res->response->sep->diagnosa)[0];
            //         $rujukan = $res->response->sep->provPerujuk;
            //         $this->asalRujukan = $rujukan->asalRujukan;
            //         $this->noRujukan = $rujukan->noRujukan;
            //         $this->tglRujukan = $rujukan->tglRujukan;
            //         $this->ppkRujukan = $rujukan->kdProviderPerujuk;
            //     } else {
            //         return $this->sendError($res->metadata->message, 400);
            //     }
            //     $this->noSurat = $antrian->nomorreferensi;
            // } else {
            //     $this->noRujukan = $antrian->nomorreferensi;
            //     $request = new Request([
            //         "nomorrujukan" => $this->noRujukan,
            //     ]);
            //     if ($antrian->jeniskunjungan == 1) {
            //         $res = $api->rujukan_nomor($request);
            //         $this->asalRujukan = 1;
            //     } else {
            //         $res = $api->rujukan_rs_nomor($request);
            //         $this->asalRujukan = 2;
            //     }
            //     if ($res->metadata->code == 200) {
            //         $rujukan = $res->response->rujukan;
            //         $this->asalRujukan = $this->asalRujukan;
            //         $this->noRujukan = $rujukan->noKunjungan;
            //         $this->tglRujukan = $rujukan->tglKunjungan;
            //         $this->ppkRujukan = $rujukan->provPerujuk->kode;
            //     } else {
            //         return $this->sendError($res->metadata->message, 400);
            //     }
            //     $this->tujuanKunj = "0";
            //     $this->flagProcedure = "";
            //     $this->kdPenunjang = "";
            //     $this->assesmentPel = "";
            //     $this->diagAwal =  $res->response->rujukan->diagnosa->kode;
            // }
            // $this->tujuan = $antrian->kodepoli;
            // $this->dpjpLayan = $antrian->kodedokter;
            // $request = new Request([
            //     "noKartu" => $antrian->nomorkartu,
            //     "tglSep" => $antrian->tanggalperiksa,
            //     "nama" => $antrian->nama,
            //     "noMR" => $antrian->norm,
            //     "noTelp" => $antrian->nohp,
            //     'noRujukan' => $this->noRujukan,
            //     'asalRujukan' => $this->asalRujukan,
            //     'tglRujukan' => $this->tglRujukan,
            //     'ppkRujukan' => $this->ppkRujukan,
            //     'noSurat' => $this->noSurat,
            //     "jnsPelayanan" => 2,
            //     "tujuan" => $this->tujuan,
            //     "dpjpLayan" => $this->dpjpLayan,
            //     "diagAwal" => $this->diagAwal,
            //     "catatan" => 'SEP Anjungan Pelayanan Mandiri',
            //     "tujuanKunj" => $this->tujuanKunj,
            //     "flagProcedure" => $this->flagProcedure,
            //     "kdPenunjang" => $this->kdPenunjang,
            //     "assesmentPel" => $this->assesmentPel,
            //     "eksekutif" =>  0,
            //     "ppkPelayanan" => "0125S007",
            //     "klsRawatHak" => "3",
            //     "user" => 'Briding Antrian',
            // ]);
            // $res = $api->sep_insert($request);
            // if ($res->metadata->code != 200) {
            //     return $this->sendError($res->metadata->message, 400);
            // }
            // $antrian->sep = $res->response->sep->noSep ?? null;
            // $antrian->sep = $antrian->sep;
            // create or update kunjungan
            $pasien = Pasien::firstWhere('norm', $antrian->norm);
            $existingKunjungan = Kunjungan::where('kode', $antrian->kodebooking)->first();
            $counter = $existingKunjungan?->counter ?: Kunjungan::nextCounter($antrian->norm);
            switch ($antrian->jeniskunjungan) {
                case '1':
                    $caramasuk = 'gp';
                    break;

                case '3':
                    $caramasuk = 'outp';
                    break;

                case '4':
                    $caramasuk = 'hosp-trans';
                    break;

                default:
                    $caramasuk = 'other';
                    break;
            }
            $kunjungan = Kunjungan::updateOrCreate(
                ['kode' => $antrian->kodebooking], // condition to check for update
                [
                    'counter' => $counter,
                    'tgl_masuk' => $now,
                    'jaminan' => "00003",
                    'nomorkartu' => $antrian->nomorkartu,
                    'norm' => $antrian->norm,
                    'nama' => $antrian->nama,
                    'tgl_lahir' => $pasien->tgl_lahir ?? "1990-01-01",
                    'gender' => $pasien->gender ?? "P",
                    'kelas' => $pasien->hakkelas ?? "3",
                    'penjamin' => $pasien->jenispeserta ?? "JKN",
                    'unit' => $antrian->kodesubspesialis ?? "INT",
                    'dokter' => $antrian->kodedokter,
                    'jeniskunjungan' => $antrian->jeniskunjungan,
                    'nomorreferensi' => $antrian->nomorreferensi,
                    'sep' => $antrian->sep,
                    'diagnosa_awal' => $antrian->diagAwal,
                    'cara_masuk' => $caramasuk,
                    'status' => 1,
                    'user1' => 2
                ]
            );
            // update antrian
            $antrian->kunjungan_id = $kunjungan->id;
            $antrian->kodekunjungan = $kunjungan->kode;
            $antrian->save();
            if (env('ANTRIAN_REALTIME')) {
                $request['kodebooking'] = $antrian->kodebooking;
                $request['taskid'] = 3;
                $request['waktu'] = $now;
                $res = $this->update_antrean($request);
                if ($res->metadata->code != 200) {
                    if ($res->metadata->message != "TaskId=3 sudah ada") {
                        return $this->sendError($res->metadata->message, 201);
                    }
                }
            }
            $antrian->update([
                'taskid' => 3,
                'taskid1' => $now,
                'user1' => 2,
                'keterangan' => 'Telah checkin pada ' . $now . ' Silahkan lakukan proses selanjutnya',
            ]);
            ActivityLog::create([
                'user_id' => 0,
                'activity' => 'Checkin Antrian BPJS',
                'description' =>  'Berhasil checkin antrian atas nama pasien ' . $antrian->nama . ' dengan kodebooking ' . $antrian->kodebooking . ' untuk tanggal ' . $antrian->tanggalperiksa . ' dan nomorantrean ' . $antrian->nomorantrean,
            ]);
            return $this->sendError("Ok", 200);
        } else {
            return $this->sendError("Kodebooking tidak ditemukan.", 404);
        }
    }
    public function info_pasien_baru(Request $request)
    {
        ActivityLog::createLog(
            'Info Pasien Baru Antrian',
            'Info Pasien Baru Antrian'
        );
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
            return $this->sendError($validator->errors()->first(),  201);
        }
        $pasienlama = Pasien::where('nik', $request->nik)->first();
        if (!$pasienlama) {
            $pasien = new Pasien();
            $pasiensebelumnya  = Pasien::orderBy('norm', 'desc')->first()?->norm;
            if ($pasiensebelumnya) {
                $norm = sprintf("%06d", $pasiensebelumnya + 1);
            } else {
                $norm = "000001";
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
            $data = [
                'norm' => $norm,
            ];
            return $this->sendResponse($data, 200);
        } else {
            return $this->sendError("Data Peserta Sudah Pernah Dientrikan", 201);
        }
    }
    public function ambil_antrian_farmasi(Request $request)
    {
        ActivityLog::createLog(
            'Ambil Farmasi Antrian',
            'Ambil Farmasi Antrian'
        );
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $antrian = Antrian::firstWhere('kodebooking', $request->kodebooking);
        if (empty($antrian)) {
            return $this->sendError("Kode booking tidak ditemukan",  201);
        }
        $request['nomorantrean'] = $antrian->angkaantrean;
        $request['keterangan'] = "resep sistem antrian";
        $request['jenisresep'] = "Racikan/Non Racikan";
        $res = $this->tambah_antrean_farmasi($request);
        $responses = [
            "jenisresep" => $request->jenisresep,
            "nomorantrean" => $request->nomorantrean,
            "keterangan" => $request->keterangan,
        ];
        return $this->sendResponse($responses, 200);
    }
    public function status_antrian_farmasi(Request $request)
    {
        ActivityLog::createLog(
            'Status Farmasi Antrian',
            'Status Farmasi Antrian'
        );
        $validator = Validator::make($request->all(), [
            "kodebooking" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $antrian = Antrian::firstWhere('kodebooking', $request->kodebooking);
        if (empty($antrian)) {
            return $this->sendError("Kode booking tidak ditemukan",  201);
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
        $request['jenisresep'] = "Racikan/Non Racikan";
        $responses = [
            "jenisresep" => $request->jenisresep,
            "totalantrean" => $request->totalantrean,
            "sisaantrean" => $request->sisaantrean,
            "antreanpanggil" => $request->antreanpanggil,
            "keterangan" => $request->keterangan,
        ];
        return $this->sendResponse($responses, 200);
    }
}
