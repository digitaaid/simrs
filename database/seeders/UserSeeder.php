<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['username' => env('SEED_ADMIN_USERNAME', 'superadmin')],
            [
                'name' => env('SEED_ADMIN_NAME', 'Super Administrator'),
                'email' => env('SEED_ADMIN_EMAIL', 'superadmin@faskes.local'),
                'phone' => env('SEED_ADMIN_PHONE', '080000000000'),
                'password' => bcrypt(env('SEED_ADMIN_PASSWORD', 'ChangeMe123!')),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('Admin Super');

        User::firstOrCreate(
            ['username' => 'antrianbpjs'],
            [
                'name' => 'Bridging Antrian BPJS',
                'email' => 'antrianbpjs@faskes.local',
                'phone' => '080000000000',
                'password' => bcrypt(env('SEED_ANTREAN_PASSWORD', 'ChangeMeAntrian123!')),
                'email_verified_at' => now(),
            ]
        );

        $roles = [
            'Admin',
        ];
        foreach ($roles as $value) {
            $slug = Str::slug($value);
            $user = User::firstOrCreate(
                ['username' => $slug],
                [
                    'name' => $value,
                    'email' => $slug . '@faskes.local',
                    'phone' => '080000000000',
                    'password' => bcrypt(env('SEED_ADMIN_PASSWORD', 'ChangeMe123!')),
                    'email_verified_at' => now(),
                ]
            );
            $user->assignRole($value);
        }
    }
}
