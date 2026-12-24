<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Logging\CentralizedJsonTap;
use App\Support\ApiAuditLogger;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class CentralizedJsonLoggingTest extends TestCase
{
    public function test_centralized_logging_channels_have_at_least_90_days_retention(): void
    {
        $this->assertGreaterThanOrEqual(90, (int) config('logging.channels.centralized_json.days'));
        $this->assertGreaterThanOrEqual(90, (int) config('logging.channels.security_daily.days'));
        $this->assertContains(CentralizedJsonTap::class, (array) config('logging.channels.centralized_json.tap'));
        $this->assertContains(CentralizedJsonTap::class, (array) config('logging.channels.security_daily.tap'));
        $this->assertContains(CentralizedJsonTap::class, (array) config('logging.channels.centralized_stderr.tap'));
    }

    public function test_centralized_json_tap_formats_valid_json_and_redacts_sensitive_context(): void
    {
        $tempLogPath = storage_path('logs/test-centralized-'.uniqid().'.json.log');

        try {
            Config::set('logging.channels.test_centralized_json', [
                'driver' => 'single',
                'path' => $tempLogPath,
                'level' => 'info',
                'tap' => [CentralizedJsonTap::class],
            ]);

            $logger = Log::channel('test_centralized_json');

            $logger->info('Audit test event', [
                'nik' => '3209020905980007',
                'no_rm' => '001122',
                'client_secret' => 'super-secret-value',
                'nested' => [
                    'authorization' => 'Bearer abcdef123456',
                    'endpoint' => '/fhir-r4/v1/Encounter',
                ],
            ]);

            $this->assertFileExists($tempLogPath);
            $lines = array_values(array_filter(explode("\n", trim((string) File::get($tempLogPath)))));
            $this->assertCount(1, $lines);

            $decoded = json_decode($lines[0], true, 512, JSON_THROW_ON_ERROR);
            $this->assertSame('Audit test event', $decoded['message']);
            $this->assertSame('[REDACTED]', $decoded['context']['nik']);
            $this->assertSame('[REDACTED]', $decoded['context']['no_rm']);
            $this->assertSame('[REDACTED]', $decoded['context']['client_secret']);
            $this->assertSame('[REDACTED]', $decoded['context']['nested']['authorization']);
            $this->assertSame('/fhir-r4/v1/Encounter', $decoded['context']['nested']['endpoint']);
            $this->assertSame('testing', $decoded['extra']['environment']);
        } finally {
            Log::forgetChannel('test_centralized_json');
            File::delete($tempLogPath);
        }
    }

    public function test_api_audit_logger_writes_structured_sanitized_transaction(): void
    {
        $tempLogPath = storage_path('logs/test-api-audit-'.uniqid().'.json.log');

        try {
            Config::set('logging.channels.test_api_json', [
                'driver' => 'single',
                'path' => $tempLogPath,
                'level' => 'info',
                'tap' => [CentralizedJsonTap::class],
            ]);
            Config::set('logging.channels.api_audit.channels', ['test_api_json']);
            Log::forgetChannel('api_audit');

            ApiAuditLogger::log(
                provider: 'satusehat',
                method: 'post',
                endpoint: '/fhir-r4/v1/Encounter',
                statusCode: 201,
                clientId: 'simrs-client-01',
                durationMs: 124.567,
                extra: [
                    'nik' => '3209020905980007',
                    'resource_type' => 'Encounter',
                ],
            );

            $this->assertFileExists($tempLogPath);
            $decoded = json_decode(trim((string) File::get($tempLogPath)), true, 512, JSON_THROW_ON_ERROR);

            $this->assertSame('api_transaction', $decoded['context']['event']);
            $this->assertSame('satusehat', $decoded['context']['provider']);
            $this->assertSame('POST', $decoded['context']['method']);
            $this->assertSame('/fhir-r4/v1/Encounter', $decoded['context']['endpoint']);
            $this->assertSame('sim*********-01', $decoded['context']['client_id']);
            $this->assertSame(201, $decoded['context']['status_response']);
            $this->assertSame(124.57, $decoded['context']['duration_ms']);
            $this->assertSame('Encounter', $decoded['context']['resource_type']);
            $this->assertSame('[REDACTED]', $decoded['context']['nik']);
        } finally {
            Log::forgetChannel('api_audit');
            Log::forgetChannel('test_api_json');
            File::delete($tempLogPath);
        }
    }
}
