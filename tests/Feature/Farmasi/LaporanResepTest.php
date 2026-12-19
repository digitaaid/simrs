<?php

declare(strict_types=1);

namespace Tests\Feature\Farmasi;

use App\Livewire\Farmasi\LaporanResepIndex;
use App\Models\Antrian;
use App\Models\Kunjungan;
use App\Models\ResepFarmasi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class LaporanResepTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unauthorized_user_cannot_access_laporan_resep(): void
    {
        $user = User::factory()->create([
            'username' => 'testuser_' . uniqid(),
            'phone' => '0812' . rand(1000000, 9999999),
        ]);

        $this->actingAs($user)
            ->get(route('laporan.resep'))
            ->assertForbidden();
    }

    public function test_farmasi_user_can_view_bpjs_and_non_bpjs_summary_and_filter(): void
    {
        Permission::findOrCreate('farmasi', 'web');
        $user = User::factory()->create([
            'username' => 'testuser_' . uniqid(),
            'phone' => '0812' . rand(1000000, 9999999),
        ]);
        $user->givePermissionTo('farmasi');

        $targetDate = '2026-10-15';

        $kunjunganBpjs = Kunjungan::create([
            'kode' => 'KJ-BPJS-' . uniqid(),
            'counter' => 1,
            'tgl_masuk' => $targetDate . ' 08:00:00',
            'jaminan' => '00003',
            'nomorkartu' => '0001234567890',
            'norm' => '001101',
            'nama' => 'PASIEN BPJS TEST',
            'tgl_lahir' => '1990-01-01',
            'gender' => 'L',
            'kelas' => '3',
            'penjamin' => 'BPJS',
            'unit' => 'POLI-1',
            'dokter' => 'DOK-1',
            'jeniskunjungan' => '1',
            'cara_masuk' => 'gp',
            'sep' => '0123R0011026V000001',
            'status' => '1',
        ]);

        $kunjunganUmum = Kunjungan::create([
            'kode' => 'KJ-UMUM-' . uniqid(),
            'counter' => 1,
            'tgl_masuk' => $targetDate . ' 09:00:00',
            'jaminan' => '00001',
            'nomorkartu' => '-',
            'norm' => '001102',
            'nama' => 'PASIEN UMUM TEST',
            'tgl_lahir' => '1992-02-02',
            'gender' => 'P',
            'kelas' => '3',
            'penjamin' => 'UMUM',
            'unit' => 'POLI-1',
            'dokter' => 'DOK-1',
            'jeniskunjungan' => '1',
            'cara_masuk' => 'gp',
            'status' => '1',
        ]);

        $antrianBpjs = Antrian::create([
            'kodebooking' => 'KB-BPJS-' . uniqid(),
            'kunjungan_id' => (string) $kunjunganBpjs->id,
            'kodekunjungan' => $kunjunganBpjs->kode,
            'jenispasien' => 'JKN',
            'nomorkartu' => '0001234567890',
            'nik' => '3201010101900001',
            'norm' => '001101',
            'nohp' => '08123456789',
            'kodepoli' => 'INT',
            'pasienbaru' => '0',
            'tanggalperiksa' => $targetDate,
            'kodedokter' => '12345',
            'jeniskunjungan' => '1',
            'nomorantrean' => 'A-1',
            'angkaantrean' => '1',
            'nama' => 'PASIEN BPJS TEST',
            'jadwal_id' => '1',
            'method' => 'Offline',
            'taskid' => 7,
            'status' => true,
            'bridgingantrian' => '1',
            'sync_antrian' => true,
            'sync_inacbg' => false,
            'panggil' => false,
        ]);

        ResepFarmasi::create([
            'kunjungan_id' => (string) $kunjunganBpjs->id,
            'kodekunjungan' => $kunjunganBpjs->kode,
            'antrian_id' => (string) $antrianBpjs->id,
            'kodebooking' => $antrianBpjs->kodebooking,
            'counter' => '1',
            'norm' => '001101',
            'nama' => 'PASIEN BPJS TEST',
            'tgl_lahir' => '1990-01-01',
            'gender' => 'L',
            'kode' => 'RSP-BPJS-001',
            'waktu' => $targetDate . ' 08:30:00',
            'dokter' => 'DOK-1',
            'namadokter' => 'dr. Andi',
            'unit' => 'POLI-1',
            'namaunit' => 'Poli Penyakit Dalam',
            'status' => '1',
        ]);

        ResepFarmasi::create([
            'kunjungan_id' => (string) $kunjunganUmum->id,
            'kodekunjungan' => $kunjunganUmum->kode,
            'antrian_id' => '999991',
            'kodebooking' => 'KB-UMUM-' . uniqid(),
            'counter' => '1',
            'norm' => '001102',
            'nama' => 'PASIEN UMUM TEST',
            'tgl_lahir' => '1992-02-02',
            'gender' => 'P',
            'kode' => 'RSP-UMUM-001',
            'waktu' => $targetDate . ' 09:30:00',
            'dokter' => 'DOK-1',
            'namadokter' => 'dr. Andi',
            'unit' => 'POLI-1',
            'namaunit' => 'Poli Umum',
            'status' => '1',
        ]);

        // Cancelled prescription should be excluded
        ResepFarmasi::create([
            'kunjungan_id' => (string) $kunjunganUmum->id,
            'kodekunjungan' => $kunjunganUmum->kode,
            'antrian_id' => '999992',
            'kodebooking' => 'KB-BATAL-' . uniqid(),
            'counter' => '1',
            'norm' => '001103',
            'nama' => 'PASIEN BATAL TEST',
            'tgl_lahir' => '1995-03-03',
            'gender' => 'L',
            'kode' => 'RSP-BATAL-001',
            'waktu' => $targetDate . ' 10:00:00',
            'status' => '99',
        ]);

        $this->actingAs($user);

        Livewire::test(LaporanResepIndex::class)
            ->set('tgl_awal', '2026-10-01')
            ->set('tgl_akhir', '2026-10-31')
            ->assertViewHas('summary', function (array $summary): bool {
                return $summary['total_resep'] >= 2
                    && $summary['total_bpjs'] >= 1
                    && $summary['total_non_bpjs'] >= 1;
            })
            ->assertSee('PASIEN BPJS TEST')
            ->assertSee('PASIEN UMUM TEST')
            ->assertDontSee('PASIEN BATAL TEST')
            ->call('setFilterJenisPasien', 'JKN')
            ->assertSee('PASIEN BPJS TEST')
            ->assertDontSee('PASIEN UMUM TEST')
            ->call('setFilterJenisPasien', 'NON-JKN')
            ->assertSee('PASIEN UMUM TEST')
            ->assertDontSee('PASIEN BPJS TEST');
    }
}
