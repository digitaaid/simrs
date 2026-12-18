<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Spatie\Permission\Models\Permission;

class PermissionImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['name'])) {
                continue;
            }
            Permission::updateOrCreate([
                'name' => Str::slug(trim($row['name'])),
            ], [
                'guard_name' => !empty($row['guard_name']) ? trim($row['guard_name']) : 'web',
            ]);
        }
    }
}
