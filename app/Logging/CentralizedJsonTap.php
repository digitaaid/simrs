<?php

declare(strict_types=1);

namespace App\Logging;

use Illuminate\Log\Logger;
use Monolog\Formatter\JsonFormatter;
use Monolog\Handler\FormattableHandlerInterface;
use Monolog\Handler\ProcessableHandlerInterface;

class CentralizedJsonTap
{
    /**
     * Konfigurasi handler Monolog agar menghasilkan NDJSON tersanitasi
     * siap kirim ke SIEM / ELK / Grafana Loki / Cloud Logging.
     */
    public function __invoke(Logger $logger): void
    {
        $processor = new SanitizeSensitiveContextProcessor;
        $formatter = new JsonFormatter(JsonFormatter::BATCH_MODE_NEWLINES, true);
        $formatter->includeStacktraces(true);

        foreach ($logger->getHandlers() as $handler) {
            if ($handler instanceof FormattableHandlerInterface) {
                $handler->setFormatter($formatter);
            }

            if ($handler instanceof ProcessableHandlerInterface) {
                $handler->pushProcessor($processor);
            }
        }
    }
}
