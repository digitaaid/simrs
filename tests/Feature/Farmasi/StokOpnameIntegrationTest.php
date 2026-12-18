<?php

declare(strict_types=1);

namespace Tests\Feature\Farmasi;

use App\Livewire\Farmasi\StokObatIndex;
use App\Livewire\Farmasi\StokOpnameIndex;
use App\Models\KartuStokObat;
use App\Models\Obat;
use App\Models\StokObat;
use App\Models\StokOpnameObat;
use App\Models\User;
use App\Services\MutasiObatService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class StokOpnameIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    private function createFarmasiUser(): User
    {
        Permission::findOrCreate('farmasi', 'web');
        $user = User::factory()->create([
            'username' => 'farmasi_opn_' . uniqid(),
            'phone' => '0812' . rand(1000000, 9999999),
        ]);
        $user->givePermissionTo('farmasi');

        return $user;
    }

    public function test_stok_opname_mengurangi_sisa_batch_dan_terhubung_ke_kartu_stok(): void
    {
        $user = $this->createFarmasiUser();
        $this->actingAs($user);

        $obat = Obat::create([
            'nama' => 'Obat Test Opname ' . uniqid(),
            'jenisobat' => 'Obat',
            'konversi_satuan' => 10,
            'satuan' => 'TAB',
            'stok_minimum' => 5,
            'stok_aktual' => 0,
            'harga_beli' => 10000,
            'harga_jual' => 1500,
            'user' => (string) $user->id,
            'pic' => $user->name,
            'status' => '1',
        ]);

        // 1. Input stok masuk via StokObatIndex (100 TAB)
        Livewire::test(StokObatIndex::class)
            ->set('obat_id', (string) $obat->id)
            ->set('no_batch', 'BATCH-TEST-01')
            ->set('jumlah_satuan', 100)
            ->set('harga_beli', 10000)
            ->set('tgl_input', now()->format('Y-m-d'))
            ->call('store');

        $obat->refresh();
        $this->assertSame(100, (int) $obat->stok_aktual);

        $batch = StokObat::where('obat_id', $obat->id)
            ->where('jenis_transaksi', 'MASUK')
            ->firstOrFail();
        $this->assertSame(100, (int) $batch->sisa_stok);

        // 2. Lakukan Stok Opname fisik = 80 (selisih -20) pada batch tersebut
        Livewire::test(StokOpnameIndex::class)
            ->set('form', true)
            ->set('obat_id', (string) $obat->id)
            ->set('selected_batch_id', (string) $batch->id)
            ->set('stok_fisik', 80)
            ->set('alasan', 'Obat Rusak / Pecah')
            ->call('simpan')
            ->assertDispatched('refreshStokWidget');

        $obat->refresh();
        $batch->refresh();

        $this->assertSame(80, (int) $obat->stok_aktual);
        $this->assertSame(80, (int) $batch->sisa_stok);

        $opname = StokOpnameObat::where('obat_id', $obat->id)->firstOrFail();
        $this->assertSame(-20, (int) $opname->selisih);
        $this->assertNotNull($opname->stok_obat_id);

        $kartu = KartuStokObat::where('obat_id', $obat->id)
            ->where('jenis_mutasi', 'OPNAME')
            ->firstOrFail();
        $this->assertSame($opname->id, (int) $kartu->referensi_id);
        $this->assertSame(20, (int) $kartu->keluar);
        $this->assertSame(80, (int) $kartu->stok_akhir);

        // 3. Menghapus baris OPNAME langsung dari StokObatIndex harus ditolak agar tetap sinkron
        Livewire::test(StokObatIndex::class)
            ->set('obat_id', (string) $obat->id)
            ->call('hapus', (int) $opname->stok_obat_id);

        $this->assertDatabaseHas('stok_opname_obats', ['id' => $opname->id, 'deleted_at' => null]);

        // 4. Pembatalan via StokOpnameIndex::hapus mengembalikan stok_aktual dan sisa_stok batch
        Livewire::test(StokOpnameIndex::class)
            ->call('hapus', $opname->id)
            ->assertDispatched('refreshStokWidget');

        $obat->refresh();
        $batch->refresh();

        $this->assertSame(100, (int) $obat->stok_aktual);
        $this->assertSame(100, (int) $batch->sisa_stok);
        $this->assertSoftDeleted('stok_opname_obats', ['id' => $opname->id]);
    }

    public function test_mutasi_depo_terhubung_dengan_stok_per_depo_batch_dan_kartu_stok(): void
    {
        $user = $this->createFarmasiUser();
        $this->actingAs($user);

        $obat = Obat::create([
            'nama' => 'Obat Test Mutasi ' . uniqid(),
            'jenisobat' => 'Obat',
            'konversi_satuan' => 10,
            'satuan' => 'TAB',
            'stok_minimum' => 5,
            'stok_aktual' => 0,
            'harga_beli' => 20000,
            'harga_jual' => 3000,
            'user' => (string) $user->id,
            'pic' => $user->name,
            'status' => '1',
        ]);

        Livewire::test(StokObatIndex::class)
            ->set('obat_id', (string) $obat->id)
            ->set('depo', 'FARMASI UTAMA')
            ->set('no_batch', 'BATCH-MUT-01')
            ->set('jumlah_satuan', 50)
            ->set('harga_beli', 20000)
            ->set('pajak_ppn', 11)
            ->set('diskon_beli', 10)
            ->set('tgl_input', now()->format('Y-m-d'))
            ->call('store');

        $obat->refresh();
        $this->assertSame(50, $obat->getStokByDepo('FARMASI'));
        $this->assertSame(50, $obat->getStokByDepo('FARMASI UTAMA'));

        $mutasiService = app(MutasiObatService::class);
        $mutasi = $mutasiService->createRequest(
            depoAsal: StokObat::DEPO_FARMASI,
            depoTujuan: StokObat::DEPO_IGD,
            items: [['obat_id' => $obat->id, 'qty_request' => 15]],
            keterangan: 'Pengisian depo IGD',
            userId: $user->id,
            userName: $user->name
        );

        $detail = $mutasi->details->firstOrFail();
        $mutasiService->approve(
            mutasi: $mutasi,
            approvalInputs: [$detail->id => ['qty_approved' => 15]],
            catatanApproval: 'OK',
            userId: $user->id,
            userName: $user->name
        );

        $obat->refresh();
        $this->assertSame(50, (int) $obat->stok_aktual);
        $this->assertSame(35, $obat->getStokByDepo('FARMASI'));
        $this->assertSame(15, $obat->getStokByDepo('IGD'));
        $this->assertSame(15, $obat->getStokByDepo('DEPO IGD'));

        $batchAsal = StokObat::where('obat_id', $obat->id)->where('jenis_transaksi', 'MASUK')->firstOrFail();
        $batchIgd = StokObat::where('obat_id', $obat->id)->where('jenis_transaksi', 'MUTASI_MASUK')->firstOrFail();
        $this->assertSame(35, (int) $batchAsal->sisa_stok);
        $this->assertSame(15, (int) $batchIgd->sisa_stok);

        $this->assertDatabaseHas('kartu_stok_obats', [
            'obat_id' => $obat->id,
            'jenis_mutasi' => 'MUTASI_KELUAR',
            'keluar' => 15,
            'referensi_kode' => $mutasi->kode,
        ]);
        $this->assertDatabaseHas('kartu_stok_obats', [
            'obat_id' => $obat->id,
            'jenis_mutasi' => 'MUTASI_MASUK',
            'masuk' => 15,
            'referensi_kode' => $mutasi->kode,
        ]);
    }
}
