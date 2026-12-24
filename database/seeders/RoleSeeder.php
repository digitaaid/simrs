<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'admin',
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

            'kasir',
            'keuangan',
            'keuangan-dashboard',
            'keuangan-transaksi',
            'keuangan-jurnal',
            'keuangan-coa',
            'keuangan-void',
            'keuangan-payroll',
            'keuangan-payroll-approve',
            'keuangan-laporan',
            'perawat',
            'dokter',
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
        ];

        // Hapus permission lama yang sudah tidak digunakan di aplikasi
        Permission::where('guard_name', 'web')
            ->whereNotIn('name', $permissions)
            ->delete();

        foreach ($permissions as $item) {
            Permission::firstOrCreate([
                'name' => Str::slug($item),
                'guard_name' => 'web',
            ]);
        }

        $rolePermissions = [
            'Admin' => [
                'admin',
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
                'satusehat',
                'bpjs-antrian',
                'bpjs-vclaim',
                'inacbg',
            ],
            'Pendaftaran' => [
                'rajal-pendaftaran',
                'igd-pendaftaran',
                'ranap-pendaftaran',
                'data-pasien',
                'data-jadwaldokter',
                'data-unit',
                'data-dokter',
                'data-jaminan',
                'bpjs-antrian',
                'bpjs-vclaim',
            ],
            'Perawat' => [
                'perawat',
                'rajal-keperawatan',
                'igd-keperawatan',
                'ranap-keperawatan',
                'kemoterapi',
                'data-pasien',
                'data-tindakan',
            ],
            'Dokter' => [
                'dokter',
                'rajal-pemeriksaan',
                'igd-pemeriksaan',
                'ranap-pemeriksaan',
                'kemoterapi',
                'data-pasien',
                'data-tindakan',
                'data-diagnosa',
            ],
            'Farmasi' => [
                'farmasi',
                'rajal-farmasi',
                'igd-farmasi',
                'ranap-farmasi',
                'kemoterapi',
            ],
            'Apoteker' => [
                'apotek',
                'farmasi',
                'rajal-farmasi',
                'igd-farmasi',
                'ranap-farmasi',
                'kemoterapi',
                'data-apoteker',
            ],
            'Kasir' => [
                'kasir',
                'rajal-kasir',
                'igd-kasir',
                'ranap-kasir',
            ],
            'Keuangan' => [
                'keuangan',
                'keuangan-dashboard',
                'keuangan-transaksi',
                'keuangan-jurnal',
                'keuangan-coa',
                'keuangan-void',
                'keuangan-payroll',
                'keuangan-payroll-approve',
                'keuangan-laporan',
                'kasir',
                'rajal-kasir',
                'igd-kasir',
                'ranap-kasir',
                'data-jaminan',
                'data-tindakan',
                'farmasi',
                'apotek',
                'rajal-farmasi',
                'igd-farmasi',
                'ranap-farmasi',
            ],
            'Rekam Medis' => [
                'rekam-medis',
                'data-pasien',
                'data-diagnosa',
                'satusehat',
            ],
            'Casemix' => [
                'rajal-casemix',
                'inacbg',
                'bpjs-vclaim',
                'rekam-medis',
                'data-diagnosa',
            ],
            'Laboratorium' => [
                'laboratorium',
                'data-pasien',
            ],
            'Radiologi' => [
                'radiologi',
                'data-pasien',
            ],
            'Kemoterapi' => [
                'kemoterapi',
                'data-pasien',
            ],
            'Bank Darah' => [
                'bank-darah',
                'data-pasien',
            ],
            'Kepegawaian' => [
                'data-pegawai',
                'data-absensi',
                'data-dokter',
                'data-perawat',
                'data-apoteker',
                'data-unit',
                'data-jadwaldokter',
            ],
            'BPJS' => [
                'bpjs-antrian',
                'bpjs-vclaim',
                'inacbg',
            ],
            'Satu Sehat' => [
                'satusehat',
            ],
        ];

        foreach ($rolePermissions as $roleName => $perms) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
            $role->syncPermissions($perms);
        }

        $superAdmin = Role::firstOrCreate([
            'name' => 'Admin Super',
            'guard_name' => 'web',
        ]);
        $allPermissions = Permission::pluck('id', 'id')->all();
        $superAdmin->syncPermissions($allPermissions);
    }
}
