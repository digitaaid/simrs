<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\BpjsTimestamp;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BpjsTimestampTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget(BpjsTimestamp::CACHE_KEY);
    }

    public function test_probes_and_caches_clock_offset_from_bpjs_date_header(): void
    {
        $serverTime = time() + 600;
        $dateHeader = gmdate('D, d M Y H:i:s', $serverTime) . ' GMT';

        Http::fake([
            'https://apijkn.bpjs-kesehatan.go.id/*' => Http::response('', 200, ['Date' => $dateHeader]),
        ]);

        $timestamp = BpjsTimestamp::nowTimestamp('https://apijkn.bpjs-kesehatan.go.id/vclaim-rest/');

        $this->assertEqualsWithDelta($serverTime, $timestamp, 2);
        $this->assertEqualsWithDelta(600, Cache::get(BpjsTimestamp::CACHE_KEY), 2);

        Http::assertSentCount(1);

        // Panggilan berikutnya harus memakai cache tanpa HTTP probe ulang.
        $cachedTimestamp = BpjsTimestamp::nowTimestamp('https://apijkn.bpjs-kesehatan.go.id/vclaim-rest/');
        $this->assertEqualsWithDelta($serverTime, $cachedTimestamp, 2);
        Http::assertSentCount(1);
    }

    public function test_sync_from_response_updates_and_resets_offset(): void
    {
        $aheadTime = time() + 540;
        Http::fake([
            'https://bpjs.test/ahead' => Http::response('', 200, [
                'Date' => gmdate('D, d M Y H:i:s', $aheadTime) . ' GMT',
            ]),
            'https://bpjs.test/synced' => Http::response('', 200, [
                'Date' => gmdate('D, d M Y H:i:s', time()) . ' GMT',
            ]),
        ]);

        $aheadResponse = Http::get('https://bpjs.test/ahead');
        BpjsTimestamp::syncFromResponse($aheadResponse);
        $this->assertEqualsWithDelta(540, Cache::get(BpjsTimestamp::CACHE_KEY), 2);

        $syncedResponse = Http::get('https://bpjs.test/synced');
        BpjsTimestamp::syncFromResponse($syncedResponse);
        $this->assertSame(0, Cache::get(BpjsTimestamp::CACHE_KEY));
    }

    public function test_probe_failure_falls_back_gracefully_to_local_time(): void
    {
        Http::fake([
            'https://apijkn.bpjs-kesehatan.go.id/*' => function () {
                throw new \RuntimeException('Connection timed out');
            },
        ]);

        $timestamp = BpjsTimestamp::nowTimestamp('https://apijkn.bpjs-kesehatan.go.id/vclaim-rest/');

        $this->assertEqualsWithDelta(time(), $timestamp, 2);
        $this->assertNull(Cache::get(BpjsTimestamp::CACHE_KEY));
    }
}
