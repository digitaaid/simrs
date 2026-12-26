<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Rilt\Bpjs\AntrianRiltController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use ReflectionMethod;
use Tests\TestCase;

class BpjsAntrianSpecFixTest extends TestCase
{
    public function test_endpoint_url_normalizes_trailing_slash(): void
    {
        $controller = new class('https://apijkn.bpjs-kesehatan.go.id/antreanrs') extends AntrianController
        {
            public function __construct(private string $url) {}

            public function api()
            {
                return (object) [
                    'base_url' => $this->url,
                    'user_id' => '123',
                    'user_key' => 'uk',
                    'secret_key' => 'sk',
                ];
            }

            public function callEndpointUrl(string $path): string
            {
                return $this->endpointUrl($path);
            }
        };

        $this->assertSame(
            'https://apijkn.bpjs-kesehatan.go.id/antreanrs/ref/poli',
            $controller->callEndpointUrl('ref/poli')
        );

        $controllerWithSlash = new class extends AntrianController
        {
            public function api()
            {
                return (object) [
                    'base_url' => 'https://apijkn.bpjs-kesehatan.go.id/antreanrs/',
                    'user_id' => '123',
                    'user_key' => 'uk',
                    'secret_key' => 'sk',
                ];
            }

            public function callEndpointUrl(string $path): string
            {
                return $this->endpointUrl($path);
            }
        };

        $this->assertSame(
            'https://apijkn.bpjs-kesehatan.go.id/antreanrs/ref/poli',
            $controllerWithSlash->callEndpointUrl('/ref/poli')
        );
    }

    public function test_tambah_antrean_allows_non_jkn_and_normalizes_payload(): void
    {
        Http::fake([
            'https://bpjs.test/antreanrs/antrean/add' => Http::response([
                'metadata' => ['code' => 200, 'message' => 'Ok'],
            ], 200),
        ]);

        $controller = $this->makeFakeAntrianController('https://bpjs.test/antreanrs');

        $response = $controller->tambah_antrean(new Request([
            'kodebooking' => 'KB001',
            'jenispasien' => 'NON-JKN',
            'nomorkartu' => '',
            'nik' => '3212345678987654',
            'nohp' => '081234567890',
            'kodepoli' => 'ANA',
            'namapoli' => 'Anak',
            'pasienbaru' => 0,
            'norm' => '000123',
            'tanggalperiksa' => '2026-12-26',
            'kodedokter' => 12345,
            'namadokter' => 'Dr. Test',
            'jampraktek' => '08:00-12:00',
            'jeniskunjungan' => 1,
            'nomorreferensi' => '',
            'nomorantrean' => 'A-01',
            'angkaantrean' => 1,
            'estimasidilayani' => 1766710800000,
            'sisakuotajkn' => 10,
            'kuotajkn' => 20,
            'sisakuotanonjkn' => 9,
            'kuotanonjkn' => 10,
            'keterangan' => 'Datang 30 menit lebih awal.',
            'nama' => 'Pasien Umum',
        ]));

        $this->assertSame(200, (int) ($response->metadata->code ?? 0));
        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://bpjs.test/antreanrs/antrean/add'
                && $request['jenispasien'] === 'NON JKN'
                && $request['nomorkartu'] === ''
                && $request['nomorreferensi'] === '';
        });
    }

    public function test_update_jadwal_dokter_uses_no_decrypt_response(): void
    {
        Http::fake([
            'https://bpjs.test/antreanrs/jadwaldokter/updatejadwaldokter' => Http::response([
                'metadata' => ['code' => 200, 'message' => 'Ok'],
            ], 200),
        ]);

        $controller = $this->makeFakeAntrianController('https://bpjs.test/antreanrs/');
        $response = $controller->update_jadwal_dokter(new Request([
            'kodepoli' => 'ANA',
            'kodesubspesialis' => 'ANA',
            'kodedokter' => 12346,
            'jadwal' => [
                ['hari' => '1', 'buka' => '08:00', 'tutup' => '12:00'],
            ],
        ]));

        $this->assertSame(200, (int) ($response->metadata->code ?? 0));
        $this->assertSame('Ok', (string) ($response->metadata->message ?? ''));
    }

    public function test_batal_antrean_handles_http_error_gracefully(): void
    {
        Http::fake(function () {
            throw new \RuntimeException('Connection timeout');
        });

        $controller = $this->makeFakeAntrianController('https://bpjs.test/antreanrs');
        $response = $controller->batal_antrean(new Request([
            'kodebooking' => 'KB001',
            'keterangan' => 'Pasien berhalangan',
        ]));

        $this->assertSame(500, (int) ($response->metadata->code ?? 0));
        $this->assertStringContainsString('Connection timeout', (string) ($response->metadata->message ?? ''));
    }

    public function test_extract_response_list_and_format_tgllahir_bpjs(): void
    {
        $controller = new AntrianRiltController;

        $extract = new ReflectionMethod($controller, 'extractResponseList');
        $extract->setAccessible(true);

        $this->assertSame(
            [['kodepoli' => 'ANA']],
            $extract->invoke($controller, (object) ['list' => [(object) ['kodepoli' => 'ANA']]])
        );
        $this->assertSame(
            [['kodepoli' => 'INT']],
            $extract->invoke($controller, [(object) ['kodepoli' => 'INT']])
        );
        $this->assertSame([], $extract->invoke($controller, null));

        $format = new ReflectionMethod($controller, 'formatTanggalLahirBpjs');
        $format->setAccessible(true);

        $this->assertSame('2000-04-02', $format->invoke($controller, '2000-04-02'));
        $this->assertSame('2000-04-02', $format->invoke($controller, 954633600000));
        $this->assertSame('-', $format->invoke($controller, ''));
    }

    private function makeFakeAntrianController(string $baseUrl): AntrianController
    {
        return new class($baseUrl) extends AntrianController
        {
            public function __construct(private string $url) {}

            public function api()
            {
                return (object) [
                    'base_url' => $this->url,
                    'user_id' => '12345',
                    'user_key' => 'user-key-test',
                    'secret_key' => 'secret-key-test',
                ];
            }
        };
    }
}
