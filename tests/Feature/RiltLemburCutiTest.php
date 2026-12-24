<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Cuti;
use App\Models\Lembur;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RiltLemburCutiTest extends TestCase
{
    use DatabaseTransactions;

    private function createTestUser(string $suffix, bool $withAbsensiPermission = false): User
    {
        $user = User::factory()->create([
            'username' => 'test_lc_'.$suffix.'_'.uniqid(),
            'phone' => '0812345'.random_int(10000, 99999),
        ]);

        if ($withAbsensiPermission) {
            Permission::firstOrCreate(['name' => 'data-absensi', 'guard_name' => 'web']);
            $user->givePermissionTo('data-absensi');
        }

        return $user;
    }

    public function test_pegawai_dapat_mengajukan_dan_membatalkan_lembur_lintas_malam(): void
    {
        $pegawai = $this->createTestUser('peg');

        $this->actingAs($pegawai)
            ->get('/lembur-index')
            ->assertOk();

        $this->actingAs($pegawai)
            ->post('/lembur-index', [
                'tanggal' => '2026-12-24',
                'jam_mulai' => '22:00',
                'jam_selesai' => '02:00',
                'alasan' => 'Lembur operasional shift malam sistem',
            ])
            ->assertRedirect();

        $lembur = Lembur::where('user_id', $pegawai->id)->first();
        $this->assertNotNull($lembur);
        $this->assertSame(240, $lembur->durasi_menit);
        $this->assertSame(Lembur::STATUS_MENUNGGU, $lembur->status);

        $this->actingAs($pegawai)
            ->delete('/lembur-index/'.$lembur->id)
            ->assertRedirect();

        $this->assertDatabaseMissing('lemburs', ['id' => $lembur->id]);
    }

    public function test_admin_dapat_menyetujui_lembur_dan_pegawai_biasa_ditolak(): void
    {
        $pegawai = $this->createTestUser('emp');
        $otherPegawai = $this->createTestUser('other');
        $admin = $this->createTestUser('adm', true);

        $lembur = Lembur::create([
            'user_id' => $pegawai->id,
            'tanggal' => '2026-12-24',
            'jam_mulai' => '17:00:00',
            'jam_selesai' => '19:30:00',
            'durasi_menit' => 150,
            'alasan' => 'Penyelesaian laporan harian',
            'status' => Lembur::STATUS_MENUNGGU,
        ]);

        // Non-admin tidak boleh akses halaman approval atau hapus punya orang lain
        $this->actingAs($otherPegawai)
            ->get('/lembur-pegawai')
            ->assertForbidden();

        $this->actingAs($otherPegawai)
            ->delete('/lembur-index/'.$lembur->id)
            ->assertForbidden();

        // Admin dapat melihat dan menyetujui
        $this->actingAs($admin)
            ->get('/lembur-pegawai')
            ->assertOk();

        $this->actingAs($admin)
            ->post('/lembur-pegawai/'.$lembur->id.'/approve', [
                'catatan_approval' => 'Disetujui HRD',
            ])
            ->assertRedirect();

        $lembur->refresh();
        $this->assertSame(Lembur::STATUS_DISETUJUI, $lembur->status);
        $this->assertSame($admin->id, $lembur->approved_by);
    }

    public function test_pegawai_dapat_mengajukan_cuti_dan_deteksi_tumpang_tindih(): void
    {
        $pegawai = $this->createTestUser('cuti');
        $admin = $this->createTestUser('adm_cuti', true);

        $this->actingAs($pegawai)
            ->get('/cuti-index')
            ->assertOk();

        $this->actingAs($pegawai)
            ->post('/cuti-index', [
                'jenis_cuti' => 'TAHUNAN',
                'tanggal_mulai' => '2026-12-28',
                'tanggal_selesai' => '2026-12-30',
                'alasan' => 'Keperluan keluarga akhir tahun',
            ])
            ->assertRedirect();

        $cuti = Cuti::where('user_id', $pegawai->id)->first();
        $this->assertNotNull($cuti);
        $this->assertSame(3, $cuti->jumlah_hari);

        // Pengajuan tumpang tindih harus ditolak dengan flash error
        $this->actingAs($pegawai)
            ->post('/cuti-index', [
                'jenis_cuti' => 'IZIN',
                'tanggal_mulai' => '2026-12-29',
                'tanggal_selesai' => '2026-12-31',
                'alasan' => 'Coba pengajuan tumpang tindih',
            ])
            ->assertSessionHas('error');

        $this->assertSame(1, Cuti::where('user_id', $pegawai->id)->count());

        // Admin dapat menolak
        $this->actingAs($admin)
            ->post('/cuti-pegawai/'.$cuti->id.'/reject', [
                'catatan_approval' => 'Jadwal padat',
            ])
            ->assertRedirect();

        $cuti->refresh();
        $this->assertSame(Cuti::STATUS_DITOLAK, $cuti->status);
    }
}
