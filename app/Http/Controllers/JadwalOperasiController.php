<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JadwalOperasiController extends ApiController
{
    public function jadwal_operasi_rs(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "tanggalawal" => "required|date",
            "tanggalakhir" => "required|date",
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $this->logMjknActivity(
                'MJKN - Jadwal Operasi RS',
                "Gagal ambil jadwal operasi RS (validasi): {$error}"
            );
            return $this->sendError($error, 201);
        }
        // $wa = new WhatsappController();
        // $request['number'] = "089529909036";
        // $request['message'] = "get jadwal operasi rs " . now();
        // $res = $wa->send_message($request);
        $jadwals = [];
        for ($i = 1; $i < 3; $i++) {
            $jadwals[] = [
                "kodebooking" => 'OK' . Carbon::now()->format('Ymd') . $i,
                "tanggaloperasi" => Carbon::now()->format('Y-m-d'),
                "jenistindakan" => 'test briding jadwal operasi',
                "kodepoli" => 'ANA',
                "namapoli" =>  "ANAK",
                "terlaksana" =>  0,
                "nopeserta" =>  '0000067026778',
                "lastupdate" => Carbon::parse("2024-10-17 07:00:00")->timestamp * 1000,
            ];
        }
        $this->logMjknActivity(
            'MJKN - Jadwal Operasi RS',
            "Ambil jadwal operasi RS periode {$request->tanggalawal} s/d {$request->tanggalakhir} | Jumlah: " . count($jadwals)
        );
        $response = [
            "list" => $jadwals
        ];
        return $this->sendResponse($response,  200);
    }
    public function jadwal_operasi_pasien(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "nopeserta" => "required|digits:13",
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $this->logMjknActivity(
                'MJKN - Jadwal Operasi Pasien',
                "Gagal ambil jadwal operasi pasien (validasi): {$error}"
            );
            return $this->sendError($error, 201);
        }
        // $wa = new WhatsappController();
        // $request['number'] = "089529909036";
        // $request['message'] = "get jadwal operasi pasiem nobpjs : " . $request->nopeserta . " \nwaktu: " . now();
        // $res = $wa->send_message($request);
        $jadwals = [];
        for ($i = 1; $i < 3; $i++) {
            $jadwals[] = [
                "kodebooking" => 'OK' . Carbon::now()->format('Ymd') . $i,
                "tanggaloperasi" => Carbon::now()->format('Y-m-d'),
                "jenistindakan" => 'test briding jadwal operasi',
                "kodepoli" => 'ANA',
                "namapoli" =>  "ANAK",
                "terlaksana" => 0,
            ];
        }
        $maskedNoKartu = str_repeat('*', 9) . substr($request->nopeserta, -4);
        $this->logMjknActivity(
            'MJKN - Jadwal Operasi Pasien',
            "Ambil jadwal operasi pasien ({$maskedNoKartu}) | Jumlah: " . count($jadwals)
        );
        $response = [
            "list" => $jadwals
        ];
        return $this->sendResponse($response,  200);
    }
}
