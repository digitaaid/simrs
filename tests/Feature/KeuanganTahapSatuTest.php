<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\KeuanganAkun;
use App\Models\KeuanganPayroll;
use App\Models\KeuanganPembayaran;
use App\Models\KeuanganTransaksi;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\ResepFarmasiDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class KeuanganTahapSatuTest extends TestCase
{
    use DatabaseTransactions;

    protected function makeKeuanganUser(): User
    {
        Permission::findOrCreate('keuangan', 'web');
        Permission::findOrCreate('kasir', 'web');

        /** @var User $user */
        $user = User::factory()->create([
            'username' => 'test_keu_'.uniqid(),
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);
        $user->givePermissionTo(['keuangan', 'kasir']);

        return $user;
    }

    public function test_keuangan_and_kasir_index_pages_render_ok(): void
    {
        $user = $this->makeKeuanganUser();

        $this->actingAs($user)
            ->get(route('rilt.keuangan.transaksi-kasir'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('rilt.pelayanan-kasir.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('rilt.keuangan.dashboard'))
            ->assertOk();
    }

    public function test_simpan_pembayaran_recalculates_totals_and_blocks_duplicate_payment(): void
    {
        $user = $this->makeKeuanganUser();

        $kunjungan = Kunjungan::create([
            'kode' => 'KJTEST'.uniqid(),
            'counter' => 1,
            'norm' => '999901',
            'nomorkartu' => '0000000000000',
            'nama' => 'Pasien Uji Keuangan',
            'tgl_lahir' => '1990-01-01',
            'gender' => 'L',
            'kelas' => '3',
            'penjamin' => 'UMUM',
            'tgl_masuk' => now(),
            'jeniskunjungan' => 1,
            'cara_masuk' => 'gp',
            'status' => 1,
            'unit' => 'INT',
            'dokter' => 'DR01',
            'jaminan' => 'UMUM',
        ]);

        Layanan::create([
            'kunjungan_id' => (string) $kunjungan->id,
            'kode' => 'T01',
            'nama' => 'Konsultasi Uji',
            'harga' => 100000,
            'jumlah' => 1,
            'subtotal' => 100000,
            'klasifikasi' => 'RAJAL',
            'jaminan' => 'UMUM',
            'pic' => $user->name,
            'user' => (string) $user->id,
            'tgl_input' => now(),
        ]);

        ResepFarmasiDetail::create([
            'kunjungan_id' => (string) $kunjungan->id,
            'antrian_id' => '0',
            'resep_id' => '0',
            'koderesep' => 'RSP'.uniqid(),
            'jaminan' => 'UMUM',
            'nama' => 'Obat Uji',
            'harga' => 25000,
            'jumlah' => 2,
            'subtotal' => 50000,
        ]);

        // Kirim angka palsu dari client (1000 + 1000), server wajib menghitung 100000 + 50000
        $this->actingAs($user)
            ->post(route('rilt.keuangan.transaksi-kasir.bayar'), [
                'kunjungan_id' => $kunjungan->id,
                'sumber' => 'rajal',
                'nama_pasien' => 'Spoofed Name',
                'total_layanan' => 1000,
                'total_farmasi' => 1000,
                'diskon' => 0,
                'jumlah_bayar' => 150000,
                'metode_bayar' => 'TUNAI',
            ])
            ->assertRedirect();

        $pembayaran = KeuanganPembayaran::where('kunjungan_id', $kunjungan->id)->firstOrFail();
        $this->assertEquals(100000.0, (float) $pembayaran->total_layanan);
        $this->assertEquals(50000.0, (float) $pembayaran->total_farmasi);
        $this->assertEquals(150000.0, (float) $pembayaran->total_tagihan);
        $this->assertSame('Pasien Uji Keuangan', $pembayaran->nama_pasien);
        $this->assertSame('LUNAS', $pembayaran->status);

        // Pembayaran kedua untuk kunjungan yang sama wajib ditolak
        $this->actingAs($user)
            ->post(route('rilt.keuangan.transaksi-kasir.bayar'), [
                'kunjungan_id' => $kunjungan->id,
                'sumber' => 'rajal',
                'nama_pasien' => 'Pasien Uji Keuangan',
                'total_layanan' => 100000,
                'total_farmasi' => 50000,
                'diskon' => 0,
                'jumlah_bayar' => 150000,
                'metode_bayar' => 'TUNAI',
            ])
            ->assertSessionHas('error');

        $this->assertSame(1, KeuanganPembayaran::where('kunjungan_id', $kunjungan->id)->where('status', '!=', 'BATAL')->count());
    }

    public function test_pelunasan_guards_batal_and_lunas_and_batal_cancels_all_related_journals(): void
    {
        $user = $this->makeKeuanganUser();

        $pembayaran = KeuanganPembayaran::create([
            'no_kwitansi' => 'KW-TST-'.uniqid(),
            'tanggal_bayar' => now(),
            'sumber' => 'rajal',
            'nama_pasien' => 'Pasien Piutang Uji',
            'total_layanan' => 100000,
            'total_farmasi' => 0,
            'diskon' => 0,
            'total_tagihan' => 100000,
            'jumlah_bayar' => 0,
            'kembalian' => 0,
            'sisa_piutang' => 100000,
            'metode_bayar' => 'PIUTANG',
            'status' => 'PIUTANG',
            'user_id' => $user->id,
            'pic' => $user->name,
        ]);

        // Cicilan pertama 40.000
        $this->actingAs($user)
            ->post(route('rilt.keuangan.transaksi-kasir.pelunasan', $pembayaran), [
                'nominal' => 40000,
                'metode' => 'TRANSFER',
            ])
            ->assertSessionHas('success');

        $pembayaran->refresh();
        $this->assertSame('SEBAGIAN', $pembayaran->status);
        $this->assertEquals(60000.0, (float) $pembayaran->sisa_piutang);

        // Pembatalan wajib membatalkan transaksi pelunasan_piutang terkait
        $this->actingAs($user)
            ->post(route('rilt.keuangan.transaksi-kasir.batal', $pembayaran))
            ->assertSessionHas('success');

        $pembayaran->refresh();
        $this->assertSame('BATAL', $pembayaran->status);
        $this->assertSame(
            0,
            KeuanganTransaksi::where('referensi_type', 'pelunasan_piutang')
                ->where('referensi_id', $pembayaran->id)
                ->where('status', '!=', 'BATAL')
                ->count()
        );

        // Pelunasan pada kwitansi BATAL wajib ditolak
        $this->actingAs($user)
            ->post(route('rilt.keuangan.transaksi-kasir.pelunasan', $pembayaran), [
                'nominal' => 10000,
                'metode' => 'TUNAI',
            ])
            ->assertSessionHas('error');
    }

    public function test_bayar_slip_posts_to_bank_account_and_blocks_double_pay(): void
    {
        $user = $this->makeKeuanganUser();
        $akunBank = KeuanganAkun::where('kode', '1-102')->firstOrFail();

        $payroll = KeuanganPayroll::create([
            'no_slip' => 'SLIP-TST-'.uniqid(),
            'periode' => now()->format('Y-m'),
            'user_id' => $user->id,
            'nama_pegawai' => 'Pegawai Uji',
            'jabatan' => 'Staff',
            'gaji_pokok' => 3000000,
            'tunjangan' => 0,
            'jasa_medis' => 0,
            'lembur_insentif' => 0,
            'potongan_bpjs' => 0,
            'potongan_pajak' => 0,
            'potongan_lain' => 0,
            'total_terima' => 3000000,
            'status' => 'DISETUJUI',
            'created_by' => $user->id,
            'pic' => $user->name,
        ]);

        $this->actingAs($user)
            ->post(route('rilt.keuangan.kepegawaian.bayar', $payroll))
            ->assertSessionHas('success');

        $tx = KeuanganTransaksi::where('referensi_type', 'payroll')
            ->where('referensi_id', $payroll->id)
            ->firstOrFail();

        $this->assertSame($akunBank->id, $tx->akun_lawan_id);
        $this->assertSame('TRANSFER', $tx->metode_bayar);

        // Klik bayar kedua wajib ditolak dan tidak membuat jurnal ganda
        $this->actingAs($user)
            ->post(route('rilt.keuangan.kepegawaian.bayar', $payroll))
            ->assertSessionHas('error');

        $this->assertSame(
            1,
            KeuanganTransaksi::where('referensi_type', 'payroll')
                ->where('referensi_id', $payroll->id)
                ->count()
        );
    }
}
