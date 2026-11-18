<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'Admin',
        ];
        foreach ($roles as $item) {
            $permission = Permission::firstOrCreate([
                'name' => Str::slug($item),
                'guard_name' => 'web',
            ]);
            $role = Role::firstOrCreate([
                'name' => $item,
                'guard_name' => 'web',
            ]);
            $role->syncPermissions($permission);
        }
        $permissions = [
            'data-role',
            'data-user',
            'data-aplikasi',
            'data-whatsapp',

            'data-pasien',
            'data-dokter',
            'data-unit',
            'data-jadwaldokter',
            'data-pegawai',
            'data-absensi',
            'data-perawat',
            'data-apoteker',

            'data-tindakan',
            'data-jaminan',
            'data-diagnosa',
            'data-wilayah-indonesia',

            'rajal-pendaftaran',
            'rajal-keperawatan',
            'rajal-pemeriksaan',
            'rajal-farmasi',
            'rajal-kasir',
            'rajal-casemix',

            'igd-pendaftaran',
            'igd-keperawatan',
            'igd-pemeriksaan',
            'igd-farmasi',
            'igd-kasir',

            'ranap-pendaftaran',
            'ranap-keperawatan',
            'ranap-pemeriksaan',
            'ranap-farmasi',
            'ranap-kasir',

            'rekam-medis',

            'inacbg',
            'satusehat',
            'bpjs-antrian',
            'bpjs-vclaim',

            'farmasi',
            'apotek',
            'laboratorium',
            'radiologi',
            'kemoterapi',
            'bank-darah',
            'kasir',
            'keuangan',
        ];
        foreach ($permissions as $item) {
            Permission::firstOrCreate([
                'name' => Str::slug($item),
                'guard_name' => 'web',
            ]);
        }
        $role = Role::firstOrCreate([
            'name' => 'Admin Super',
            'guard_name' => 'web',
        ]);
        $allPermissions = Permission::pluck('id', 'id')->all();
        $role->syncPermissions($allPermissions);
    }
}
