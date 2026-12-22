<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Exports\PengaturanAplikasiExport;
use App\Models\ActivityLog;
use App\Models\PengaturanVclaim;
use App\Support\ApiAuditLogger;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApiAuditLoggerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_sanitize_endpoint_strips_query_string_and_masks_identifiers(): void
    {
        $sanitized = ApiAuditLogger::sanitizeEndpoint(
            'https://apijkn.bpjs-kesehatan.go.id/vclaim-rest/Peserta/nokartu/0001234567890/tglSEP/2026-12-22?nik=3201010101010001&secret=abc'
        );

        $this->assertSame('/vclaim-rest/Peserta/nokartu/{param}/tglSEP/{param}', $sanitized);
        $this->assertStringNotContainsString('0001234567890', $sanitized);
        $this->assertStringNotContainsString('3201010101010001', $sanitized);
        $this->assertStringNotContainsString('secret', $sanitized);
    }

    public function test_mask_identifier_redacts_client_id(): void
    {
        $this->assertSame('123***789', ApiAuditLogger::maskIdentifier('123456789'));
        $this->assertSame('***', ApiAuditLogger::maskIdentifier('12345'));
        $this->assertSame('system', ApiAuditLogger::maskIdentifier(null));
    }

    public function test_outbound_http_request_logs_to_api_audit_and_activity_log_without_sensitive_payload(): void
    {
        $channelLogger = \Mockery::mock();
        $channelLogger->shouldReceive('info')
            ->once()
            ->withArgs(function (string $message, array $context): bool {
                return $message === 'API transaction recorded'
                    && $context['provider'] === 'bpjs_vclaim'
                    && $context['method'] === 'GET'
                    && $context['endpoint'] === '/vclaim-rest/Peserta/nokartu/{param}'
                    && $context['client_id'] === '998****655'
                    && $context['status_response'] === 200;
            });

        Log::shouldReceive('channel')
            ->with('api_audit')
            ->once()
            ->andReturn($channelLogger);

        Http::fake([
            'https://apijkn.bpjs-kesehatan.go.id/*' => Http::response([
                'response' => ['nama' => 'Pasien Rahasia', 'nik' => '3201999999999999'],
                'metaData' => ['code' => 200, 'message' => 'OK'],
            ], 200),
        ]);

        Http::withHeaders([
            'x-cons-id' => '9988776655',
            'user_key' => 'SECRET_USER_KEY_DO_NOT_LOG',
            'x-signature' => 'SECRET_SIGNATURE_DO_NOT_LOG',
        ])->get('https://apijkn.bpjs-kesehatan.go.id/vclaim-rest/Peserta/nokartu/0001234567890?debug=1');

        if (! Schema::hasTable('activity_log')) {
            $this->markTestSkipped('Tabel activity_log tidak tersedia di environment test ini.');
        }

        $activity = ActivityLog::query()
            ->where('log_name', 'API - BPJS VClaim')
            ->latest('id')
            ->first();

        $this->assertNotNull($activity);
        $this->assertSame('GET /vclaim-rest/Peserta/nokartu/{param} (HTTP 200)', $activity->description);

        $serialized = json_encode($activity->toArray()) ?: '';
        $this->assertStringNotContainsString('Pasien Rahasia', $serialized);
        $this->assertStringNotContainsString('3201999999999999', $serialized);
        $this->assertStringNotContainsString('0001234567890', $serialized);
        $this->assertStringNotContainsString('9988776655', $serialized);
        $this->assertStringNotContainsString('SECRET_USER_KEY_DO_NOT_LOG', $serialized);
        $this->assertStringNotContainsString('SECRET_SIGNATURE_DO_NOT_LOG', $serialized);
        $this->assertStringContainsString('998****655', $serialized);
    }

    public function test_pengaturan_export_masks_secret_keys(): void
    {
        if (! Schema::hasTable('pengaturan_vclaims')) {
            $this->markTestSkipped('Tabel pengaturan_vclaims tidak tersedia di environment test ini.');
        }

        PengaturanVclaim::query()->delete();
        PengaturanVclaim::create([
            'nama' => 'VClaim Test',
            'kode' => '12345',
            'baseUrl' => 'https://example.test/vclaim',
            'userKey' => 'REAL_USER_KEY_XYZ',
            'secretKey' => 'REAL_SECRET_KEY_ABC',
        ]);

        $export = new PengaturanAplikasiExport;
        $row = $export->collection()->first();
        $headings = $export->headings();
        $mapped = array_combine($headings, $row);

        $this->assertSame(PengaturanAplikasiExport::MASKED_VALUE, $mapped['vclaim-userKey']);
        $this->assertSame(PengaturanAplikasiExport::MASKED_VALUE, $mapped['vclaim-secretKey']);
        $this->assertNotSame('REAL_USER_KEY_XYZ', $mapped['vclaim-userKey']);
        $this->assertNotSame('REAL_SECRET_KEY_ABC', $mapped['vclaim-secretKey']);
    }
}
