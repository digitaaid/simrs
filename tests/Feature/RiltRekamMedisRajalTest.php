<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Antrian;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RiltRekamMedisRajalTest extends TestCase
{
    use DatabaseTransactions;

    private function createUserWithPermission(?string $permission = 'rekam-medis'): User
    {
        $suffix = Str::lower(Str::random(6));
        $user = User::factory()->create([
            'username' => 'rm_rilt_'.$suffix,
            'phone' => '0812'.random_int(10000000, 99999999),
        ]);

        if ($permission !== null) {
            $perm = Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            $user->givePermissionTo($perm);
        }

        return $user;
    }

    public function test_unauthorized_user_cannot_access_rilt_rekam_medis_rajal(): void
    {
        $user = $this->createUserWithPermission(null);

        $this->actingAs($user)
            ->get(route('rilt.rekammedis.rajal'))
            ->assertForbidden();
    }

    public function test_rilt_rekam_medis_rajal_renders_inertia_page_with_summary_and_filters(): void
    {
        $user = $this->createUserWithPermission('rekam-medis');
        $today = now()->format('Y-m-d');

        $this->actingAs($user)
            ->get(route('rilt.rekammedis.rajal', ['tanggalperiksa' => $today]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('rekammedis/RekamMedisRajal')
                ->has('rows.data')
                ->has('summary', fn (Assert $summary) => $summary
                    ->hasAll(['total', 'jkn', 'non_jkn', 'synced']))
                ->has('jadwals')
                ->where('filters.tanggalperiksa', $today)
                ->where('filters.per_page', 15));
    }

    public function test_rilt_rekam_medis_rajal_supports_cross_date_empty_tanggal_filter(): void
    {
        $user = $this->createUserWithPermission('rekam-medis');

        $this->actingAs($user)
            ->get(route('rilt.rekammedis.rajal', ['tanggalperiksa' => '', 'search' => 'ZZZNONEXISTENT999']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('rekammedis/RekamMedisRajal')
                ->where('filters.tanggalperiksa', '')
                ->where('filters.search', 'ZZZNONEXISTENT999'));
    }

    public function test_task_monitor_and_resep_preview_endpoints_return_expected_json(): void
    {
        $user = $this->createUserWithPermission('rekam-medis');
        $antrian = Antrian::query()->where('taskid', '>=', 3)->where('taskid', '!=', 99)->first();

        if (! $antrian) {
            $this->markTestSkipped('Tidak ada data antrian dengan taskid >= 3 di database.');
        }

        $this->actingAs($user)
            ->getJson(route('rilt.rekammedis.rajal.task-monitor', $antrian->kodebooking))
            ->assertOk()
            ->assertJsonStructure([
                'info' => ['kodebooking', 'norm', 'nama', 'taskid', 'sync_antrian'],
                'stages' => ['pendaftaran', 'keperawatan', 'dokter', 'farmasi', 'kasir', 'rekammedis'],
                'task_form' => ['taskid', 'taskid1', 'taskid2', 'taskid3', 'taskid4', 'taskid5', 'taskid6', 'taskid7', 'keterangan'],
                'anchors' => ['resep_waktu', 'tgl_masuk'],
            ]);

        $this->actingAs($user)
            ->getJson(route('rilt.rekammedis.rajal.resep-preview', 'KODE_TIDAK_ADA_XYZ'))
            ->assertNotFound();
    }

    public function test_rilt_rekam_medis_rajal_edit_includes_complete_cppt_and_medication_history(): void
    {
        $user = $this->createUserWithPermission('rekam-medis');
        $antrian = Antrian::query()
            ->whereHas('kunjungan')
            ->whereHas('pasien')
            ->orderByDesc('id')
            ->first();

        if (! $antrian) {
            $this->markTestSkipped('Tidak ada data antrian dengan kunjungan dan pasien di database.');
        }

        $this->actingAs($user)
            ->get(route('rilt.rekammedis.rajal.edit', $antrian->kodebooking))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('rekammedis/RekamMedisRajalEdit')
                ->has('cppts.0', fn (Assert $cppt) => $cppt
                    ->hasAll([
                        'id',
                        'kode',
                        'status',
                        'tgl_masuk',
                        'unit',
                        'dokter',
                        'keluhan_utama',
                        'riwayat_pengobatan',
                        'riwayat_penyakit',
                        'riwayat_alergi',
                        'denyut_jantung',
                        'pernapasan',
                        'sistole',
                        'distole',
                        'suhu',
                        'berat_badan',
                        'tinggi_badan',
                        'bsa',
                        'tingkat_kesadaran',
                        'pemeriksaan_fisik_perawat',
                        'diagnosa_keperawatan',
                        'rencana_keperawatan',
                        'tindakan_keperawatan',
                        'evaluasi_keperawatan',
                        'pic_perawat',
                        'waktu_asesmen_perawat',
                        'pemeriksaan_fisik_dokter',
                        'diagnosa',
                        'icd1',
                        'icd2',
                        'icd9',
                        'diagnosa_dokter',
                        'rencana_medis',
                        'tindakan_medis',
                        'instruksi_medis',
                        'pic_dokter',
                        'waktu_asesmen_dokter',
                        'resep_obat_kode',
                        'resep_obat_details',
                        'pemeriksaan_lab',
                        'pemeriksaan_rad',
                        'pemeriksaan_penunjang',
                        'resep_farmasi_kode',
                        'resep_farmasi_details',
                    ])
                    ->etc()));
    }
}
