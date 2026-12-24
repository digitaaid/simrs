<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\MesoReport;
use App\Models\Obat;
use App\Models\PemesananObat;
use App\Models\ResepObat;
use App\Models\SupplierObat;
use App\Models\TelaahResep;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class FarmasiKlinikUtamaRiltTest extends TestCase
{
    use DatabaseTransactions;

    private function createFarmasiUser(): User
    {
        Permission::firstOrCreate(['name' => 'farmasi', 'guard_name' => 'web']);
        $user = User::factory()->create([
            'username' => 'apt_test_'.uniqid(),
            'phone' => '081234567890',
        ]);
        $user->givePermissionTo('farmasi');

        return $user;
    }

    public function test_monitoring_stok_page_can_be_rendered(): void
    {
        $user = $this->createFarmasiUser();

        $this->actingAs($user)
            ->get('/rilt/farmasi/monitoring-stok?bulan_ed=6')
            ->assertOk();
    }

    public function test_narkotika_sipnap_and_sp_khusus_workflow(): void
    {
        $user = $this->createFarmasiUser();

        $obat = Obat::create([
            'nama' => 'Diazepam 5mg Test',
            'satuan' => 'Tablet',
            'konversi_satuan' => 1,
            'jenisobat' => 'Obat',
            'golongan_obat' => 'Psikotropika',
            'harga_beli' => 1000,
            'harga_jual' => 2000,
            'stok_minimum' => 10,
            'stok_aktual' => 5,
            'status' => 1,
            'user' => (string) $user->id,
            'pic' => $user->name,
        ]);

        $supplier = SupplierObat::create([
            'nama' => 'PBF Test',
            'alamat' => 'Jl. Test',
            'kontak' => '08111',
            'user' => (string) $user->id,
            'pic' => $user->name,
        ]);

        $this->actingAs($user)
            ->get('/rilt/farmasi/narkotika-sipnap')
            ->assertOk();

        $this->actingAs($user)
            ->post('/rilt/farmasi/narkotika-sipnap/sp', [
                'jenis_obat' => 'Psikotropika',
                'supplier_id' => $supplier->id,
                'sipa' => 'SIPA-12345',
                'items' => [['obat_id' => $obat->id, 'jumlah' => 20]],
            ])
            ->assertRedirect();

        $po = PemesananObat::where('supplier_id', $supplier->id)->where('jenis_obat', 'Psikotropika')->latest('id')->first();
        $this->assertNotNull($po);

        $this->actingAs($user)
            ->get("/rilt/farmasi/narkotika-sipnap/sp/{$po->id}/print")
            ->assertOk();
    }

    public function test_farmasi_klinis_telaah_and_meso_workflow(): void
    {
        $user = $this->createFarmasiUser();

        $resep = ResepObat::create([
            'kunjungan_id' => '0',
            'kodekunjungan' => 'KJ-TEST',
            'antrian_id' => '0',
            'kodebooking' => 'KB-TEST',
            'counter' => '1',
            'kode' => 'RSP-TEST-'.uniqid(),
            'waktu' => now(),
            'norm' => '000999',
            'nama' => 'Pasien Uji',
            'tgl_lahir' => '1990-01-01',
            'gender' => 'L',
            'status' => '1',
            'user' => (string) $user->id,
            'pic' => $user->name,
        ]);

        $this->actingAs($user)
            ->post("/rilt/farmasi/penerimaan-resep/{$resep->id}/telaah", [
                'adm_kejelasan_tulisan' => true,
                'adm_identitas_pasien' => true,
                'adm_identitas_dokter' => true,
                'adm_tanggal_resep' => true,
                'far_bentuk_sediaan' => true,
                'far_kekuatan_dosis' => true,
                'far_jumlah_obat' => true,
                'far_stabilitas_kompatibilitas' => true,
                'kli_tepat_indikasi' => true,
                'kli_tepat_dosis' => true,
                'kli_aturan_penggunaan' => true,
                'kli_duplikasi_obat' => true,
                'kli_alergi_obat' => true,
                'kli_interaksi_obat' => true,
                'kli_kontraindikasi' => true,
                'status_telaah' => 'Sesuai',
                'pio_diberikan' => true,
                'pio_materi' => 'Aturan pakai & penyimpanan',
                'penerima_obat' => 'Pasien Uji',
                'apoteker' => 'Apt. Test',
            ])
            ->assertRedirect();

        $this->assertTrue(TelaahResep::where('resep_obat_id', $resep->id)->where('pio_diberikan', true)->exists());

        $this->actingAs($user)
            ->get('/rilt/farmasi/farmasi-klinis')
            ->assertOk();

        $this->actingAs($user)
            ->post('/rilt/farmasi/farmasi-klinis/meso', [
                'nama_obat' => 'Amoxicillin 500mg',
                'norm' => '000999',
                'nama_pasien' => 'Pasien Uji',
                'tanggal_kejadian' => now()->format('Y-m-d'),
                'gejala_reaksi' => 'Ruam ringan di lengan',
                'tingkat_keparahan' => 'Ringan',
                'tindakan_diambil' => 'Hentikan sementara & konsultasi dokter',
                'outcome' => 'Membaik',
                'apoteker' => 'Apt. Test',
            ])
            ->assertRedirect();

        $meso = MesoReport::where('nama_pasien', 'Pasien Uji')->latest('id')->first();
        $this->assertNotNull($meso);
    }
}
