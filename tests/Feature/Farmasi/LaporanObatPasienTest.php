<?php

declare(strict_types=1);

namespace Tests\Feature\Farmasi;

use App\Livewire\Farmasi\LaporanObatPasienIndex;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\ResepObat;
use App\Models\ResepObatDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class LaporanObatPasienTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unauthorized_user_cannot_access_laporan_obat_pasien(): void
    {
        $user = User::factory()->create([
            'username' => 'testuser_' . uniqid(),
            'phone' => '0812' . rand(1000000, 9999999),
        ]);

        $this->actingAs($user)
            ->get(route('laporan.obat.pasien'))
            ->assertForbidden();
    }

    public function test_farmasi_user_can_search_patient_medication_history_across_resep_obat_and_resep_farmasi(): void
    {
        Permission::findOrCreate('farmasi', 'web');
        $user = User::factory()->create([
            'username' => 'testuser_' . uniqid(),
            'phone' => '0812' . rand(1000000, 9999999),
        ]);
        $user->givePermissionTo('farmasi');

        // Historical prescription only in ResepObat (before ResepFarmasi existed)
        $resepLama = ResepObat::create([
            'kunjungan_id' => 999900,
            'kodekunjungan' => 'KJ-TEST-000',
            'antrian_id' => 999900,
            'kodebooking' => 'KB-TEST-000',
            'counter' => 1,
            'norm' => '009988',
            'nama' => 'AMANAH TEST',
            'tgl_lahir' => '1990-01-01',
            'gender' => 'P',
            'kode' => 'RSP-TEST-000',
            'waktu' => now()->subMonths(6),
            'dokter' => 'DOK-1',
            'namadokter' => 'dr. Budi',
            'unit' => 'POLI-1',
            'namaunit' => 'Poli Umum',
            'status' => '1',
        ]);

        ResepObatDetail::create([
            'kunjungan_id' => 999900,
            'antrian_id' => 999900,
            'resep_id' => $resepLama->id,
            'koderesep' => 'RSP-TEST-000',
            'jaminan' => 'UMUM',
            'nama' => 'Amoxicillin 500 mg',
            'jumlah' => 15,
            'frekuensi' => '3x1',
            'waktu' => 'Sesudah Makan',
        ]);

        // Newer prescription in ResepFarmasi
        $resepAmanah = ResepFarmasi::create([
            'kunjungan_id' => 999901,
            'kodekunjungan' => 'KJ-TEST-001',
            'antrian_id' => 999901,
            'kodebooking' => 'KB-TEST-001',
            'counter' => 1,
            'norm' => '009988',
            'nama' => 'AMANAH TEST',
            'tgl_lahir' => '1990-01-01',
            'gender' => 'P',
            'kode' => 'RSP-TEST-001',
            'waktu' => now()->subDays(5),
            'dokter' => 'DOK-1',
            'namadokter' => 'dr. Budi',
            'unit' => 'POLI-1',
            'namaunit' => 'Poli Umum',
            'status' => '1',
        ]);

        ResepFarmasiDetail::create([
            'kunjungan_id' => 999901,
            'antrian_id' => 999901,
            'resep_id' => $resepAmanah->id,
            'koderesep' => 'RSP-TEST-001',
            'jaminan' => 'UMUM',
            'nama' => 'Paracetamol 500 mg',
            'jumlah' => 10,
            'frekuensi' => '3x1',
            'waktu' => 'Sesudah Makan',
            'keterangan' => 'Jika demam',
        ]);

        // Another patient today
        ResepFarmasi::create([
            'kunjungan_id' => 999902,
            'kodekunjungan' => 'KJ-TEST-002',
            'antrian_id' => 999902,
            'kodebooking' => 'KB-TEST-002',
            'counter' => 1,
            'norm' => '009989',
            'nama' => 'PASIEN LAIN',
            'tgl_lahir' => '1992-02-02',
            'gender' => 'L',
            'kode' => 'RSP-TEST-002',
            'waktu' => now(),
            'dokter' => 'DOK-1',
            'namadokter' => 'dr. Budi',
            'unit' => 'POLI-1',
            'namaunit' => 'Poli Umum',
            'status' => '1',
        ]);

        $this->actingAs($user)
            ->get(route('laporan.obat.pasien', ['pencarian' => 'AMANAH TEST']))
            ->assertOk()
            ->assertSee('AMANAH TEST')
            ->assertSee('Amoxicillin 500 mg')
            ->assertSee('Paracetamol 500 mg')
            ->assertDontSee('PASIEN LAIN');

        Livewire::actingAs($user)
            ->test(LaporanObatPasienIndex::class)
            ->assertSee('PASIEN LAIN')
            ->set('pencarian', '009988')
            ->assertSee('AMANAH TEST')
            ->assertSee('RSP-TEST-000')
            ->assertSee('RSP-TEST-001')
            ->assertDontSee('PASIEN LAIN');
    }
}
