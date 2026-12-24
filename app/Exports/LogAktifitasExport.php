<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LogAktifitasExport implements FromQuery, ShouldAutoSize, WithChunkReading, WithHeadings, WithMapping, WithStyles, WithTitle
{
    /**
     * @param  Builder<ActivityLog>  $query
     */
    public function __construct(
        protected Builder $query,
    ) {}

    public function title(): string
    {
        return 'Log Aktifitas';
    }

    /**
     * @return Builder<ActivityLog>
     */
    public function query(): Builder
    {
        return $this->query;
    }

    public function chunkSize(): int
    {
        return 500;
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'ID',
            'Waktu',
            'Pengguna',
            'Kategori',
            'Event',
            'Deskripsi',
            'Field Diubah',
            'IP Address',
            'Browser',
            'Platform',
        ];
    }

    /**
     * @param  ActivityLog  $log
     * @return array<int, int|string>
     */
    public function map($log): array
    {
        $changes = $log->attribute_changes?->toArray() ?? [];
        $changedFields = array_keys($changes['attributes'] ?? $changes['old'] ?? []);

        $causer = $log->causer;
        $causerLabel = $causer
            ? trim($causer->name.($causer->username ? " ({$causer->username})" : ''))
            : 'Sistem / Anonim';

        return [
            $log->id,
            $log->created_at?->format('d/m/Y H:i:s') ?? '-',
            $this->sanitizeFormula($causerLabel),
            $this->sanitizeFormula((string) ($log->log_name ?? '-')),
            $this->sanitizeFormula((string) ($log->event ?? '-')),
            $this->sanitizeFormula((string) ($log->description ?? '')),
            $this->sanitizeFormula($changedFields !== [] ? implode(', ', $changedFields) : '-'),
            (string) ($log->ip_address ?? '-'),
            $this->sanitizeFormula((string) ($log->browser ?? '-')),
            $this->sanitizeFormula((string) ($log->platform ?? '-')),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '343A40'],
                ],
            ],
        ];
    }

    /**
     * Cegah formula injection saat file dibuka di aplikasi spreadsheet.
     */
    protected function sanitizeFormula(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
