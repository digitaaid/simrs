<?php

namespace Tests\Feature;

use App\Http\Controllers\AplicaresController;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AplicaresControllerTest extends TestCase
{
    private function makeController(): AplicaresController
    {
        return new class extends AplicaresController {
            public function api()
            {
                return json_decode(json_encode([
                    'base_url' => $this->resolveBaseUrl('https://apijkn-dev.bpjs-kesehatan.go.id/vclaim-rest/'),
                    'user_id' => '12345',
                    'user_key' => 'user-key-test',
                    'secret_key' => 'secret-key-test',
                    'kode_ppk' => '0125S007',
                ]));
            }
        };
    }

    public function test_referensi_kamar_matches_trustmark_spec(): void
    {
        Http::fake([
            'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/ref/kelas' => Http::response([
                'metadata' => ['code' => 1, 'message' => 'OK', 'totalitems' => 2],
                'response' => [
                    'list' => [
                        ['kodekelas' => 'NON', 'namakelas' => '-'],
                        ['kodekelas' => 'VVP', 'namakelas' => 'VVIP'],
                    ],
                ],
            ], 200),
        ]);

        $res = $this->makeController()->referensi_kamar();

        $this->assertEquals(1, $res->metadata->code);
        $this->assertEquals(2, $res->metadata->totalitems);
        $this->assertCount(2, $res->response->list);

        Http::assertSent(function (HttpRequest $request) {
            return $request->method() === 'GET'
                && $request->url() === 'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/ref/kelas'
                && $request->hasHeader('X-cons-id', '12345')
                && $request->hasHeader('user_key', 'user-key-test');
        });
    }

    public function test_update_ketersediaan_kamar_matches_trustmark_spec(): void
    {
        Http::fake([
            'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/bed/update/0125S007' => Http::response([
                'metadata' => ['code' => 1, 'message' => 'Data berhasil diupdate'],
            ], 200),
        ]);

        $request = new Request([
            'data' => [
                'kodekelas' => 'VIP',
                'koderuang' => 'RG01',
                'namaruang' => 'Ruang Anggrek VIP',
                'kapasitas' => 20,
                'tersedia' => 10,
            ],
        ]);

        $res = $this->makeController()->update_ketersediaan_kamar($request);

        $this->assertEquals(1, $res->metadata->code);

        Http::assertSent(function (HttpRequest $request) {
            return $request->method() === 'POST'
                && $request->url() === 'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/bed/update/0125S007'
                && $request['kodekelas'] === 'VIP'
                && $request['koderuang'] === 'RG01'
                && $request['kapasitas'] === '20'
                && $request['tersedia'] === '10'
                && $request['tersediapria'] === '0'
                && $request['tersediawanita'] === '0'
                && $request['tersediapriawanita'] === '0';
        });
    }

    public function test_ruangan_baru_matches_trustmark_spec(): void
    {
        Http::fake([
            'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/bed/create/0125S007' => Http::response([
                'metadata' => ['code' => 1, 'message' => 'Data berhasil disimpan'],
            ], 200),
        ]);

        $request = new Request([
            'kodekelas' => 'VIP',
            'koderuang' => 'RG01',
            'namaruang' => 'Ruang Anggrek VIP',
            'kapasitas' => 20,
            'tersedia' => 10,
            'tersediapria' => 0,
            'tersediawanita' => 0,
            'tersediapriawanita' => 0,
        ]);

        $res = $this->makeController()->ruangan_baru($request);

        $this->assertEquals(1, $res->metadata->code);

        Http::assertSent(function (HttpRequest $request) {
            return $request->method() === 'POST'
                && $request->url() === 'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/bed/create/0125S007'
                && $request['kodekelas'] === 'VIP'
                && $request['koderuang'] === 'RG01';
        });
    }

    public function test_ketersediaan_kamar_read_supports_start_limit_and_kodeppk(): void
    {
        Http::fake([
            'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/bed/read/0125S007/1/10' => Http::response([
                'metadata' => ['code' => 1, 'message' => 'OK', 'totalitems' => 1],
                'response' => [
                    'list' => [
                        ['kodekelas' => 'VIP', 'koderuang' => 'RG01', 'namaruang' => 'Ruang Anggrek VIP'],
                    ],
                ],
            ], 200),
        ]);

        $request = new Request(['start' => 1, 'limit' => 10, 'kodeppk' => '0125S007']);
        $res = $this->makeController()->ketersediaan_kamar($request);

        $this->assertEquals(1, $res->metadata->code);
        $this->assertCount(1, $res->response->list);

        Http::assertSent(function (HttpRequest $request) {
            return $request->method() === 'GET'
                && $request->url() === 'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/bed/read/0125S007/1/10'
                && $request->hasHeader('Accept', 'application/json');
        });
    }

    public function test_hapus_ruangan_matches_trustmark_spec(): void
    {
        Http::fake([
            'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/bed/delete/0125S007' => Http::response([
                'metadata' => ['code' => 1, 'message' => 'Data berhasil dihapus'],
            ], 200),
        ]);

        $request = new Request([
            'kodeppk' => '0125S007',
            'kodekelas' => 'VIP',
            'koderuang' => 'RG01',
        ]);

        $res = $this->makeController()->hapus_ruangan($request);

        $this->assertEquals(1, $res->metadata->code);

        Http::assertSent(function (HttpRequest $request) {
            return $request->method() === 'POST'
                && $request->url() === 'https://apijkn-dev.bpjs-kesehatan.go.id/aplicaresws/rest/bed/delete/0125S007'
                && $request['kodekelas'] === 'VIP'
                && $request['koderuang'] === 'RG01';
        });
    }
}
