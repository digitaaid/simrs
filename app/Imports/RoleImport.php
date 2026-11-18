<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['name'])) {
                continue;
            }
            $role = Role::updateOrCreate([
                'name' => trim($row['name']),
            ], [
                'guard_name' => !empty($row['guard_name']) ? trim($row['guard_name']) : 'web',
            ]);

            if (!empty($row['permissions'])) {
                $permNames = array_filter(array_map('trim', explode(',', $row['permissions'])));
                $validPerms = [];
                foreach ($permNames as $permName) {
                    $perm = Permission::firstOrCreate(['name' => $permName, 'guard_name' => $role->guard_name]);
                    $validPerms[] = $perm->name;
                }
                $role->syncPermissions($validPerms);
            }
        }
    }
}
