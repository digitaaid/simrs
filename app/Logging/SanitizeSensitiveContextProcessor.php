<?php

declare(strict_types=1);

namespace App\Logging;

use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;

class SanitizeSensitiveContextProcessor implements ProcessorInterface
{
    /**
     * Atribut tambahan terkait header/token API yang wajib disensor di log.
     *
     * @var array<int, string>
     */
    private const EXTRA_SENSITIVE_KEYS = [
        'authorization',
        'cookie',
        'set-cookie',
        'x-cons-id',
        'x-signature',
        'x-timestamp',
        'access_token',
        'refresh_token',
        'bearer',
        'password_confirmation',
    ];

    /**
     * @var array<string, true>
     */
    private array $sensitiveKeys;

    public function __construct()
    {
        $configured = (array) config('activitylog.default_except_attributes', []);
        $keys = array_merge($configured, self::EXTRA_SENSITIVE_KEYS);

        $normalized = [];
        foreach ($keys as $key) {
            if (is_string($key) && $key !== '') {
                $normalized[strtolower($key)] = true;
            }
        }

        $this->sensitiveKeys = $normalized;
    }

    public function __invoke(LogRecord $record): LogRecord
    {
        return $record->with(
            context: $this->redactArray($record->context),
            extra: array_merge($this->redactArray($record->extra), [
                'app' => config('app.name', 'SIMRS'),
                'environment' => app()->environment(),
            ]),
        );
    }

    /**
     * Sensor nilai sensitif secara rekursif pada array context/extra.
     *
     * @param  array<mixed, mixed>  $data
     * @return array<mixed, mixed>
     */
    private function redactArray(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (is_string($key) && isset($this->sensitiveKeys[strtolower($key)])) {
                $sanitized[$key] = '[REDACTED]';

                continue;
            }

            if (is_array($value)) {
                $sanitized[$key] = $this->redactArray($value);

                continue;
            }

            $sanitized[$key] = $value;
        }

        return $sanitized;
    }
}
