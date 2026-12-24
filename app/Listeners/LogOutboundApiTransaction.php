<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Support\ApiAuditLogger;
use Illuminate\Http\Client\Events\ResponseReceived;

class LogOutboundApiTransaction
{
    /**
     * Catat setiap transaksi HTTP Client (outbound API) secara terpusat tanpa payload sensitif atau kredensial.
     */
    public function handle(ResponseReceived $event): void
    {
        $request = $event->request;
        $response = $event->response;

        $url = $request->url();
        $provider = ApiAuditLogger::resolveProvider($url);

        $clientId = $request->header('x-cons-id')[0]
            ?? $request->header('X-cons-id')[0]
            ?? $request->header('x-username')[0]
            ?? null;

        $transferStats = $response->transferStats;
        $durationMs = $transferStats !== null
            ? round($transferStats->getTransferTime() * 1000, 2)
            : null;

        ApiAuditLogger::log(
            provider: $provider['key'],
            method: $request->method(),
            endpoint: $url,
            statusCode: $response->status(),
            clientId: is_string($clientId) ? $clientId : null,
            durationMs: $durationMs,
        );
    }
}
