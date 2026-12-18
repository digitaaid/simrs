<?php

namespace App\Exports;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class HasilExport extends DefaultValueBinder implements FromCollection, WithHeadings, WithMapping, WithCustomValueBinder
{
    /** @var array<int, string> */
    protected array $columns = [];

    public function __construct(protected string $modelClass)
    {
        $table = (new $this->modelClass)->getTable();
        $this->columns = Schema::getColumnListing($table);
    }

    public function bindValue(Cell $cell, $value)
    {
        if (is_string($value) && $value !== '') {
            $isLongDigits = ctype_digit($value) && strlen($value) >= 12;
            $hasLeadingZero = strlen($value) > 1 && str_starts_with($value, '0') && ctype_digit($value);
            if ($isLongDigits || $hasLeadingZero) {
                $cell->setValueExplicit($value, DataType::TYPE_STRING);
                return true;
            }
        }

        return parent::bindValue($cell, $value);
    }

    public function collection()
    {
        $model = $this->modelClass;
        return $model::orderBy('id')->get();
    }

    public function headings(): array
    {
        return $this->columns;
    }

    public function map($row): array
    {
        $mapped = [];

        foreach ($this->columns as $column) {
            $value = $row->getAttribute($column);

            if ($value instanceof CarbonInterface) {
                $value = in_array($column, ['created_at', 'updated_at', 'deleted_at'], true)
                    ? $value->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s')
                    : $value->format('Y-m-d');
            }

            $mapped[] = $value;
        }

        return $mapped;
    }
}
