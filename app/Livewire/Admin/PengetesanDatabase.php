<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Antrian;
use App\Models\Apoteker;
use App\Models\AsesmenRajal;
use App\Models\Bed;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Jaminan;
use App\Models\Kamar;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pegawai;
use App\Models\Pengaturan;
use App\Models\Perawat;
use App\Models\ResepObat;
use App\Models\ResepObatDetail;
use App\Models\StokObat;
use App\Models\Tindakan;
use App\Models\Unit;
use App\Models\User;
use App\Services\SidebarPermissionAuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

#[Title('Pengetesan Database SIMRS')]
class PengetesanDatabase extends Component
{
    /** @var array<int, array<string, mixed>> */
    public array $databaseChecks = [];

    /** @var array<int, array<string, mixed>> */
    public array $masterChecks = [];

    /** @var array<int, array<string, mixed>> */
    public array $clinicalChecks = [];

    /** @var array<int, array<string, mixed>> */
    public array $kunjunganByDateUnit = [];

    /** @var array<int, array<string, mixed>> */
    public array $databaseTables = [];

    /** @var array<string, mixed> */
    public array $databaseSummary = [
        'database' => '-',
        'total_tables' => 0,
        'populated_tables' => 0,
        'empty_tables' => 0,
        'total_size_mb' => '0.00',
    ];

    public string $tableSearch = '';

    public string $tableFilter = 'all';

    /** @var array<string, array<string, mixed>> */
    public array $transactionCheck = [];

    public ?string $lastRunAt = null;

    public function mount(): void
    {
        $this->authorize('admin');
        $this->initTransactionPlaceholder();
        $this->runDatabaseChecks();
    }

    public function runDatabaseChecks(): void
    {
        $this->authorize('admin');

        $this->evaluateAllDatabaseTables();
        $this->databaseChecks = $this->evaluateDatabaseConnectionChecks();
        $this->masterChecks = $this->evaluateMasterChecks();
        $this->clinicalChecks = $this->evaluateClinicalChecks();
        $this->kunjunganByDateUnit = $this->evaluateKunjunganByDateUnit();
        $this->lastRunAt = now()->format('d/m/Y H:i:s');
    }

    public function runAllDatabaseTests(): void
    {
        $this->authorize('admin');

        $this->runDatabaseChecks();
        $this->testDatabaseTransactionRollback();
        $this->lastRunAt = now()->format('d/m/Y H:i:s');

        $this->notify('Seluruh pengetesan database selesai dijalankan.', 'success');
    }

    public function testDatabaseTransactionRollback(): void
    {
        $this->authorize('admin');
        $start = microtime(true);

        DB::beginTransaction();
        try {
            $suffix = Str::upper(Str::random(6));
            $norm = 'TST' . $suffix;
            $userId = (string) (auth()->id() ?? 1);

            $pasien = Pasien::query()->create([
                'norm' => $norm,
                'nama' => 'PASIEN UJI SIMULASI ' . $suffix,
                'gender' => 'L',
                'tgl_lahir' => '1990-01-01',
                'nohp' => '080000000000',
                'user' => $userId,
            ]);

            $unit = Unit::query()->first();
            $dokter = Dokter::query()->first();

            $antrian = Antrian::query()->create([
                'kodebooking' => 'TSTBK' . $suffix,
                'tanggalperiksa' => now()->format('Y-m-d'),
                'jenispasien' => 'NON JKN',
                'nomorkartu' => '0000000000000',
                'nik' => '0000000000000000',
                'norm' => $pasien->norm,
                'nama' => $pasien->nama,
                'nohp' => $pasien->nohp ?? '080000000000',
                'kodepoli' => $unit->kode ?? 'UMU',
                'namapoli' => $unit->nama ?? 'POLI UMUM',
                'pasienbaru' => 0,
                'kodedokter' => $dokter->kode ?? '000',
                'namadokter' => $dokter->nama ?? 'DOKTER UJI',
                'jeniskunjungan' => 1,
                'nomorantrean' => 'A001',
                'angkaantrean' => 1,
                'jadwal_id' => 0,
                'method' => 'SIMULASI',
                'taskid' => 3,
                'status' => 1,
            ]);

            $kunjungan = Kunjungan::query()->create([
                'kode' => $antrian->kodebooking,
                'counter' => 1,
                'tgl_masuk' => now(),
                'jaminan' => '00001',
                'nomorkartu' => '0000000000000',
                'norm' => $pasien->norm,
                'nama' => $pasien->nama,
                'tgl_lahir' => $pasien->tgl_lahir,
                'gender' => $pasien->gender,
                'kelas' => '3',
                'penjamin' => 'UMUM',
                'jeniskunjungan' => '1',
                'unit' => $unit->kode ?? 'UMU',
                'dokter' => $dokter->kode ?? '000',
                'cara_masuk' => 'gp',
                'status' => 1,
            ]);

            $asesmen = AsesmenRajal::query()->create([
                'kodekunjungan' => $kunjungan->kode,
                'kunjungan_id' => $kunjungan->id,
                'kodebooking' => $antrian->kodebooking,
                'counter' => (string) $kunjungan->counter,
                'norm' => $pasien->norm,
                'nama' => $pasien->nama,
                'tgl_lahir' => $pasien->tgl_lahir,
                'gender' => $pasien->gender,
                'keluhan_utama' => 'Simulasi uji alur sistem',
            ]);

            $obat = Obat::query()->first();
            $resep = ResepObat::query()->create([
                'kodebooking' => $antrian->kodebooking,
                'antrian_id' => $antrian->id,
                'kodekunjungan' => $kunjungan->kode,
                'kunjungan_id' => $kunjungan->id,
                'kode' => $kunjungan->kode,
                'counter' => (string) $kunjungan->counter,
                'norm' => $pasien->norm,
                'nama' => $pasien->nama,
                'tgl_lahir' => $pasien->tgl_lahir,
                'gender' => $pasien->gender,
                'waktu' => now(),
                'dokter' => $dokter->kode ?? '000',
                'namadokter' => $dokter->nama ?? 'DOKTER UJI',
                'unit' => $unit->kode ?? 'UMU',
                'namaunit' => $unit->nama ?? 'POLI UMUM',
                'status' => '1',
                'jenis_resep' => 'Non Racikan',
            ]);

            $resepDetail = ResepObatDetail::query()->create([
                'kunjungan_id' => $kunjungan->id,
                'antrian_id' => $antrian->id,
                'resep_id' => (string) $resep->id,
                'koderesep' => $resep->kode,
                'jaminan' => '00001',
                'obat_id' => $obat?->id,
                'nama' => $obat->nama ?? 'OBAT UJI SIMULASI',
                'jumlah' => 10,
                'frekuensi' => '3x1',
                'waktu' => 'Sesudah Makan',
                'harga' => (float) ($obat->harga_jual ?? 0),
                'diskon' => 0,
                'subtotal' => (float) ($obat->harga_jual ?? 0) * 10,
            ]);

            $verified = Pasien::query()->whereKey($pasien->id)->exists()
                && Antrian::query()->whereKey($antrian->id)->exists()
                && Kunjungan::query()->whereKey($kunjungan->id)->exists()
                && AsesmenRajal::query()->whereKey($asesmen->id)->exists()
                && ResepObat::query()->whereKey($resep->id)->exists()
                && ResepObatDetail::query()->whereKey($resepDetail->id)->exists();

            DB::rollBack();

            if ($verified && ! Pasien::query()->where('norm', $norm)->exists()) {
                $this->setTransactionResult('sandbox', 'pass', 'Alur Pasien -> Antrian -> Kunjungan -> Asesmen -> Order Resep Obat sukses & ter-rollback bersih (0 data tersisa).', $start);
                $this->notify('Simulasi alur transaksi database berhasil & ter-rollback bersih.', 'success');
            } else {
                $this->setTransactionResult('sandbox', 'fail', 'Verifikasi simulasi atau rollback tidak konsisten.', $start);
                $this->notify('Simulasi alur transaksi gagal diverifikasi.', 'danger');
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->setTransactionResult('sandbox', 'fail', 'Exception: ' . $e->getMessage(), $start);
            $this->notify('Simulasi alur transaksi gagal: ' . $e->getMessage(), 'danger');
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function evaluateDatabaseConnectionChecks(): array
    {
        $checks = [];

        try {
            DB::connection()->getPdo();
            $dbName = DB::connection()->getDatabaseName();
            $pendingCount = $this->countPendingMigrations();
            $checks[] = [
                'name' => 'Koneksi Database & Migrasi',
                'status' => $pendingCount > 0 ? 'warning' : 'pass',
                'detail' => "Terhubung ke '{$dbName}'" . ($pendingCount > 0 ? " ({$pendingCount} migrasi belum dijalankan)" : ' (Semua migrasi sudah sinkron)'),
            ];

            $totalTables = (int) ($this->databaseSummary['total_tables'] ?? 0);
            $populatedTables = (int) ($this->databaseSummary['populated_tables'] ?? 0);
            $emptyTables = (int) ($this->databaseSummary['empty_tables'] ?? 0);
            $totalSizeMb = (string) ($this->databaseSummary['total_size_mb'] ?? '0.00');
            $checks[] = [
                'name' => 'Ringkasan Tabel & Kapasitas',
                'status' => $totalTables > 0 ? 'pass' : 'fail',
                'detail' => "{$totalTables} tabel di '{$dbName}' ({$populatedTables} terisi, {$emptyTables} kosong, total {$totalSizeMb} MB)",
            ];
        } catch (\Throwable $e) {
            $checks[] = [
                'name' => 'Koneksi Database & Migrasi',
                'status' => 'fail',
                'detail' => 'Gagal konek DB: ' . $e->getMessage(),
            ];
        }

        return $checks;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function evaluateMasterChecks(): array
    {
        $checks = [];

        try {
            $pengaturan = Schema::hasTable('pengaturans') ? Pengaturan::query()->first() : null;
            $missingProfile = [];
            if (! $pengaturan) {
                $missingProfile[] = 'baris pengaturan kosong';
            } else {
                if (trim((string) $pengaturan->nama) === '') {
                    $missingProfile[] = 'nama';
                }
                if ($pengaturan->kodeFaskes() === '') {
                    $missingProfile[] = 'kode_faskes / BPJS_KODE_PPK';
                }
                if (trim((string) $pengaturan->kota) === '') {
                    $missingProfile[] = 'kota';
                }
                if (trim((string) $pengaturan->alamat) === '') {
                    $missingProfile[] = 'alamat';
                }
            }
            $checks[] = [
                'name' => 'Profil FKRTL (Pengaturan Aplikasi)',
                'status' => $missingProfile === [] ? 'pass' : 'warning',
                'detail' => $missingProfile === []
                    ? "{$pengaturan->namaPanjang()} (PPK: {$pengaturan->kodeFaskes()})"
                    : 'Belum lengkap: ' . implode(', ', $missingProfile),
            ];
        } catch (\Throwable $e) {
            $checks[] = [
                'name' => 'Profil FKRTL (Pengaturan Aplikasi)',
                'status' => 'fail',
                'detail' => 'Error cek pengaturan: ' . $e->getMessage(),
            ];
        }

        try {
            $wilayahTable = config('laravolt.indonesia.table_prefix', 'indonesia_') . 'provinces';
            $provCount = Schema::hasTable($wilayahTable) ? DB::table($wilayahTable)->count() : 0;
            $checks[] = [
                'name' => 'Data Wilayah Indonesia (Laravolt)',
                'status' => $provCount > 0 ? 'pass' : 'warning',
                'detail' => $provCount > 0 ? "{$provCount} provinsi tersedia" : 'Kosong. Jalankan php artisan laravolt:indonesia:seed',
            ];

            $roleCount = Schema::hasTable('roles') ? Role::query()->count() : 0;
            $permCount = Schema::hasTable('permissions') ? Permission::query()->count() : 0;
            $sidebarAudit = app(SidebarPermissionAuditService::class)->audit();
            $sidebarSummary = $sidebarAudit['summary'] ?? [];
            $missingSidebarPerms = (int) ($sidebarSummary['missing_db_count'] ?? 0);
            $sidebarUniquePerms = (int) ($sidebarSummary['unique_sidebar_permissions'] ?? 0);
            $rolePermStatus = ($roleCount === 0 || $permCount === 0)
                ? 'fail'
                : ($missingSidebarPerms > 0 ? 'warning' : 'pass');
            $checks[] = [
                'name' => 'Role & Permission',
                'status' => $rolePermStatus,
                'detail' => "{$roleCount} role, {$permCount} permission" . ($sidebarUniquePerms > 0 ? " ({$missingSidebarPerms} dari {$sidebarUniquePerms} permission sidebar belum ada di DB)" : ''),
            ];

            $userCount = Schema::hasTable('users') ? User::query()->count() : 0;
            $pegawaiCount = Schema::hasTable('pegawais') ? Pegawai::query()->count() : 0;
            $perawatCount = Schema::hasTable('perawats') ? Perawat::query()->count() : 0;
            $apotekerCount = Schema::hasTable('apotekers') ? Apoteker::query()->count() : 0;
            $checks[] = [
                'name' => 'Master User & SDM',
                'status' => $userCount > 0 ? 'pass' : 'fail',
                'detail' => "{$userCount} user, {$pegawaiCount} pegawai, {$perawatCount} perawat, {$apotekerCount} apoteker",
            ];

            $pasienCount = Schema::hasTable('pasiens') ? Pasien::query()->count() : 0;
            $checks[] = [
                'name' => 'Master Pasien',
                'status' => $pasienCount > 0 ? 'pass' : 'warning',
                'detail' => number_format($pasienCount) . ' data pasien terdaftar',
            ];

            $jaminanCount = Schema::hasTable('jaminans') ? Jaminan::query()->count() : 0;
            $unitCount = Schema::hasTable('units') ? Unit::query()->count() : 0;
            $poliCount = Schema::hasTable('polikliniks') ? DB::table('polikliniks')->count() : 0;
            $checks[] = [
                'name' => 'Master Jaminan, Unit & Poliklinik',
                'status' => ($jaminanCount > 0 && $unitCount > 0) ? 'pass' : 'warning',
                'detail' => "{$jaminanCount} jaminan, {$unitCount} unit, {$poliCount} poliklinik",
            ];

            $dokterCount = Schema::hasTable('dokters') ? Dokter::query()->count() : 0;
            $jadwalCount = Schema::hasTable('jadwal_dokters') ? JadwalDokter::query()->count() : 0;
            $checks[] = [
                'name' => 'Master Dokter & Jadwal Praktik',
                'status' => ($dokterCount > 0 && $jadwalCount > 0) ? 'pass' : 'warning',
                'detail' => "{$dokterCount} dokter, {$jadwalCount} jadwal praktik",
            ];

            $tindakanCount = Schema::hasTable('tindakans') ? Tindakan::query()->count() : 0;
            $tarifCount = Schema::hasTable('tarifs') ? DB::table('tarifs')->count() : 0;
            $diagnosaCount = Schema::hasTable('diagnosas') ? DB::table('diagnosas')->count() : 0;
            $checks[] = [
                'name' => 'Master Tarif, Tindakan & Diagnosa',
                'status' => ($tarifCount > 0 || $tindakanCount > 0) ? 'pass' : 'warning',
                'detail' => "{$tarifCount} tarif, {$tindakanCount} tindakan, {$diagnosaCount} diagnosa",
            ];

            $obatCount = Schema::hasTable('obats') ? Obat::query()->count() : 0;
            $stokObatCount = Schema::hasTable('stok_obats') ? StokObat::query()->count() : 0;
            $jenisObatCount = Schema::hasTable('jenis_obats') ? DB::table('jenis_obats')->count() : 0;
            $satuanObatCount = Schema::hasTable('satuan_obats') ? DB::table('satuan_obats')->count() : 0;
            $checks[] = [
                'name' => 'Master Obat & Stok Farmasi',
                'status' => $obatCount > 0 ? 'pass' : 'warning',
                'detail' => "{$obatCount} item obat, {$stokObatCount} batch stok, {$jenisObatCount} jenis, {$satuanObatCount} satuan",
            ];

            $kamarCount = Schema::hasTable('kamars') ? Kamar::query()->count() : 0;
            $bedCount = Schema::hasTable('beds') ? Bed::query()->count() : 0;
            $checks[] = [
                'name' => 'Master Kamar & Bed Ranap',
                'status' => ($kamarCount > 0 && $bedCount > 0) ? 'pass' : 'warning',
                'detail' => "{$kamarCount} kamar, {$bedCount} tempat tidur",
            ];

            $pemLabCount = Schema::hasTable('pemeriksaan_labs') ? DB::table('pemeriksaan_labs')->count() : 0;
            $paramLabCount = Schema::hasTable('parameter_labs') ? DB::table('parameter_labs')->count() : 0;
            $checks[] = [
                'name' => 'Master Laboratorium',
                'status' => ($pemLabCount > 0 || $paramLabCount > 0) ? 'pass' : 'warning',
                'detail' => "{$pemLabCount} pemeriksaan lab, {$paramLabCount} parameter lab",
            ];
        } catch (\Throwable $e) {
            $checks[] = [
                'name' => 'Audit Data Master',
                'status' => 'fail',
                'detail' => 'Error cek master: ' . $e->getMessage(),
            ];
        }

        return $checks;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function evaluateClinicalChecks(): array
    {
        $checks = [];
        $today = now()->toDateString();

        try {
            if (Schema::hasTable('antrians')) {
                $totalAntrian = Antrian::query()->count();
                $todayAntrian = Antrian::query()->whereDate('tanggalperiksa', $today)->count();
                $activeAntrian = Antrian::query()->where('status', 1)->count();
                $invalidAntrian = Antrian::query()
                    ->where(static fn ($q) => $q->whereNull('kodebooking')->orWhere('kodebooking', ''))
                    ->count();

                $checks[] = [
                    'name' => 'Data Antrian (antrians)',
                    'status' => $invalidAntrian > 0 ? 'warning' : ($totalAntrian > 0 ? 'pass' : 'warning'),
                    'detail' => number_format($totalAntrian) . " total | {$todayAntrian} hari ini | " . number_format($activeAntrian) . ' status aktif'
                        . ($invalidAntrian > 0 ? " ({$invalidAntrian} tanpa kodebooking)" : ''),
                ];
            } else {
                $checks[] = [
                    'name' => 'Data Antrian (antrians)',
                    'status' => 'fail',
                    'detail' => 'Tabel antrians tidak ditemukan di database.',
                ];
            }

            if (Schema::hasTable('kunjungans')) {
                $totalKunjungan = Kunjungan::query()->count();
                $todayKunjungan = Kunjungan::query()->whereDate('tgl_masuk', $today)->count();
                $activeKunjungan = Kunjungan::query()->where('status', '1')->count();
                $invalidKunjungan = Kunjungan::query()
                    ->where(static fn ($q) => $q->whereNull('norm')->orWhere('norm', ''))
                    ->count();

                $checks[] = [
                    'name' => 'Data Kunjungan (kunjungans)',
                    'status' => $invalidKunjungan > 0 ? 'warning' : ($totalKunjungan > 0 ? 'pass' : 'warning'),
                    'detail' => number_format($totalKunjungan) . " total | {$todayKunjungan} hari ini | " . number_format($activeKunjungan) . ' kunjungan aktif'
                        . ($invalidKunjungan > 0 ? " ({$invalidKunjungan} tanpa No RM)" : ''),
                ];
            } else {
                $checks[] = [
                    'name' => 'Data Kunjungan (kunjungans)',
                    'status' => 'fail',
                    'detail' => 'Tabel kunjungans tidak ditemukan di database.',
                ];
            }

            if (Schema::hasTable('resep_obats') && Schema::hasTable('resep_obat_details')) {
                $totalResep = ResepObat::query()->count();
                $totalDetail = ResepObatDetail::query()->count();
                $todayResep = ResepObat::query()->whereDate('waktu', $today)->count();
                $pendingResep = ResepObat::query()->where('status', '1')->count();
                $emptyResep = ResepObat::query()->doesntHave('resepobatdetails')->count();

                $checks[] = [
                    'name' => 'Order Resep Obat Dokter (resep_obats)',
                    'status' => $emptyResep > 0 ? 'warning' : ($totalResep > 0 ? 'pass' : 'warning'),
                    'detail' => number_format($totalResep) . ' resep (' . number_format($totalDetail) . " item detail) | {$todayResep} hari ini | {$pendingResep} status order"
                        . ($emptyResep > 0 ? " | {$emptyResep} resep tanpa detail obat" : ''),
                ];
            } else {
                $checks[] = [
                    'name' => 'Order Resep Obat Dokter (resep_obats)',
                    'status' => 'fail',
                    'detail' => 'Tabel resep_obats atau resep_obat_details tidak ditemukan.',
                ];
            }

            $orderObatCount = Schema::hasTable('order_obats') ? DB::table('order_obats')->count() : 0;
            $orderObatDetailCount = Schema::hasTable('order_obat_details') ? DB::table('order_obat_details')->count() : 0;
            $kemoCount = Schema::hasTable('resep_kemoterapis') ? DB::table('resep_kemoterapis')->count() : 0;
            $farmasiCount = Schema::hasTable('resep_farmasis') ? DB::table('resep_farmasis')->count() : 0;
            $checks[] = [
                'name' => 'Order Obat & Resep Terkait Lainnya',
                'status' => ($orderObatCount > 0 || $kemoCount > 0 || $farmasiCount > 0) ? 'pass' : 'warning',
                'detail' => number_format($orderObatCount) . ' order_obats (' . number_format($orderObatDetailCount) . ' detail) | '
                    . number_format($kemoCount) . ' resep kemoterapi | '
                    . number_format($farmasiCount) . ' resep farmasi',
            ];
        } catch (\Throwable $e) {
            $checks[] = [
                'name' => 'Audit Data Klinis',
                'status' => 'fail',
                'detail' => 'Error cek data klinis: ' . $e->getMessage(),
            ];
        }

        return $checks;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function evaluateKunjunganByDateUnit(): array
    {
        if (! Schema::hasTable('kunjungans')) {
            return [];
        }

        try {
            $rows = Kunjungan::query()
                ->selectRaw("DATE(tgl_masuk) AS tgl_masuk_date, COALESCE(NULLIF(unit, ''), '-') AS unit_kode, MAX(namaunit) AS namaunit, COUNT(*) AS total_kunjungan, SUM(CASE WHEN status = '1' THEN 1 ELSE 0 END) AS aktif")
                ->groupByRaw("DATE(tgl_masuk), COALESCE(NULLIF(unit, ''), '-')")
                ->orderByRaw('tgl_masuk_date DESC, unit_kode ASC')
                ->limit(25)
                ->get();

            return $rows->map(static function ($row): array {
                return [
                    'tgl_masuk' => $row->tgl_masuk_date ? \Carbon\Carbon::parse($row->tgl_masuk_date)->format('d/m/Y') : '-',
                    'unit' => (string) $row->unit_kode,
                    'namaunit' => (string) ($row->namaunit ?? '-'),
                    'total' => (int) $row->total_kunjungan,
                    'aktif' => (int) $row->aktif,
                ];
            })->all();
        } catch (\Throwable) {
            return [];
        }
    }

    protected function evaluateAllDatabaseTables(): void
    {
        try {
            $dbName = DB::connection()->getDatabaseName();
            $rows = DB::select(
                'SELECT TABLE_NAME, ENGINE, TABLE_ROWS, (DATA_LENGTH + INDEX_LENGTH) AS size_bytes
                 FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = ?
                 ORDER BY TABLE_NAME ASC',
                [$dbName]
            );

            $tables = [];
            $populated = 0;
            $empty = 0;
            $totalBytes = 0;

            foreach ($rows as $row) {
                $rowCount = (int) ($row->TABLE_ROWS ?? 0);
                $sizeBytes = (int) ($row->size_bytes ?? 0);
                $totalBytes += $sizeBytes;

                if ($rowCount > 0) {
                    $populated++;
                } else {
                    $empty++;
                }

                $tables[] = [
                    'name' => (string) $row->TABLE_NAME,
                    'engine' => (string) ($row->ENGINE ?? '-'),
                    'rows' => $rowCount,
                    'size_kb' => round($sizeBytes / 1024, 1),
                    'status' => $rowCount > 0 ? 'populated' : 'empty',
                ];
            }

            $this->databaseTables = $tables;
            $this->databaseSummary = [
                'database' => $dbName,
                'total_tables' => count($tables),
                'populated_tables' => $populated,
                'empty_tables' => $empty,
                'total_size_mb' => number_format($totalBytes / (1024 * 1024), 2),
            ];
        } catch (\Throwable) {
            $this->databaseTables = [];
            $this->databaseSummary = [
                'database' => '-',
                'total_tables' => 0,
                'populated_tables' => 0,
                'empty_tables' => 0,
                'total_size_mb' => '0.00',
            ];
        }
    }

    protected function countPendingMigrations(): int
    {
        if (! Schema::hasTable('migrations')) {
            return count(File::glob(database_path('migrations/*.php')) ?: []);
        }

        $ran = DB::table('migrations')->pluck('migration')->all();
        $files = array_map(
            static fn (string $path): string => pathinfo($path, PATHINFO_FILENAME),
            File::glob(database_path('migrations/*.php')) ?: []
        );

        return count(array_diff($files, $ran));
    }

    protected function initTransactionPlaceholder(): void
    {
        $this->transactionCheck = [
            'sandbox' => [
                'label' => 'Simulasi Alur Transaksi (DB Rollback Aman)',
                'status' => 'idle',
                'detail' => 'Belum dites',
                'duration_ms' => null,
                'method' => 'testDatabaseTransactionRollback',
            ],
        ];
    }

    protected function setTransactionResult(string $key, string $status, string $detail, float $start): void
    {
        $this->transactionCheck[$key]['status'] = $status;
        $this->transactionCheck[$key]['detail'] = $detail;
        $this->transactionCheck[$key]['duration_ms'] = (int) round((microtime(true) - $start) * 1000);
    }

    protected function notify(string $message, string $type = 'success'): void
    {
        flash($message, $type);
        $this->dispatch('toast', message: $message, type: $type);
    }

    public function render()
    {
        $allItems = array_merge(
            $this->databaseChecks,
            $this->masterChecks,
            $this->clinicalChecks,
            array_values($this->transactionCheck)
        );

        $summary = [
            'pass' => count(array_filter($allItems, static fn (array $i): bool => ($i['status'] ?? '') === 'pass')),
            'warning' => count(array_filter($allItems, static fn (array $i): bool => ($i['status'] ?? '') === 'warning')),
            'fail' => count(array_filter($allItems, static fn (array $i): bool => ($i['status'] ?? '') === 'fail')),
            'idle' => count(array_filter($allItems, static fn (array $i): bool => ($i['status'] ?? '') === 'idle')),
        ];

        $search = Str::lower(trim($this->tableSearch));
        $filteredDatabaseTables = array_values(array_filter($this->databaseTables, function (array $table) use ($search): bool {
            if ($this->tableFilter !== 'all' && $table['status'] !== $this->tableFilter) {
                return false;
            }
            if ($search !== '' && ! str_contains(Str::lower($table['name']), $search)) {
                return false;
            }

            return true;
        }));

        return view('livewire.admin.pengetesan-database', compact(
            'summary',
            'filteredDatabaseTables'
        ));
    }
}
