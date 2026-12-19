<?php

namespace Database\Seeders;

use App\Models\Integration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IntegrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        Integration::firstOrCreate(
            ['slug' => Str::slug('Vclaim BPJS')],
            [
                'name' => 'Vclaim BPJS',
                'user_id' => '',
                'user_key' => '',
                'secret_key' => '',
                'base_url' => 'https://apijkn.bpjs-kesehatan.go.id/vclaim-rest/',
                'user' => 1,
                'pic' => 'Admin Super',
            ]
        );
        Integration::firstOrCreate(
            ['slug' => Str::slug('Antrian BPJS')],
            [
                'name' => 'Antrian BPJS',
                'user_id' => '',
                'user_key' => '',
                'secret_key' => '',
                'base_url' => 'https://apijkn.bpjs-kesehatan.go.id/antreanrs/',
                'user' => 1,
                'pic' => 'Admin Super',
            ]
        );
        $items = [
            'Apotek BPJS',
            'Satu Sehat',
            'INACBG',
        ];
        foreach ($items as $item) {
            Integration::firstOrCreate(
                ['slug' => Str::slug($item)],
                [
                    'name' => $item,
                    'user' => 1,
                    'pic' => 'Admin Super',
                ]
            );
        }
    }
}
