<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UserImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            if (empty($row['username']) || empty($row['email'])) {
                continue;
            }

            $password = $row['password'] ?? Hash::make($row['username']);
            if (!str_starts_with((string) $password, '$2y$') && !str_starts_with((string) $password, '$2a$')) {
                $password = Hash::make($password);
            }

            $user = User::updateOrCreate(
                [
                    'username' => trim($row['username']),
                ],
                [
                    'name' => $row['name'] ?? $row['username'],
                    'email' => trim($row['email']),
                    'phone' => $row['phone'] ?? null,
                    'google_id' => $row['google_id'] ?? null,
                    'avatar' => $row['avatar'] ?? null,
                    'avatar_original' => $row['avatar_original'] ?? null,
                    'password' => $password,
                    'email_verified_at' => $row['email_verified_at'] ?? null,
                    'user_verify' => $row['user_verify'] ?? null,
                    'pic' => $row['pic'] ?? null,
                ]
            );

            if (!empty($row['roles'])) {
                $roles = array_filter(array_map('trim', explode(',', $row['roles'])));
                if (!empty($roles)) {
                    $user->syncRoles($roles);
                }
            }
        }
    }
}
