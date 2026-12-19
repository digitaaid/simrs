<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateLegacyDatabase extends Command
{
    protected $signature = 'simrs:migrate-legacy
        {--connection=legacy : Nama koneksi database sumber di config/database.php}
        {--only= : Daftar modul/tabel dipisahkan koma (misal: pasiens,kunjungans,resep_kemoterapis)}
        {--chunk=500 : Jumlah baris per batch}
        {--dry-run : Simulasi tanpa menulis ke database target}';

    protected $description = 'Migrasi data dari database klinik legacy (seperti luthfime_klinik) ke struktur SIMRS terbaru secara aman dan idempotent';

    /** @var array<int, string> */
    protected array $steps = [
        'users',
        'pengaturans',
        'pengaturan_antrians',
        'pengaturan_vclaims',
        'jaminans',
        'units',
        'dokters',
        'jadwal_dokters',
        'jadwal_liburs',
        'tindakans',
        'obats',
        'stok_obats',
        'pasiens',
        'antrians',
        'kunjungans',
        'asesmen_rajals',
        'layanans',
        'resep_obats',
        'resep_obat_details',
        'resep_kemoterapis',
        'seps',
        'surat_kontrols',
        'file_upload_pasiens',
        'sbar_tbaks',
    ];

    public function handle(): int
    {
        $sourceConn = (string) $this->option('connection');
        $chunkSize = max(50, (int) $this->option('chunk'));
        $dryRun = (bool) $this->option('dry-run');

        $onlyOpt = trim((string) $this->option('only'));
        $selectedSteps = $onlyOpt !== ''
            ? array_values(array_intersect($this->steps, array_map('trim', explode(',', $onlyOpt))))
            : $this->steps;

        if ($selectedSteps === []) {
            $this->error('Tidak ada modul yang valid pada --only. Pilihan: ' . implode(', ', $this->steps));

            return self::FAILURE;
        }

        try {
            $src = DB::connection($sourceConn);
            $src->getPdo();
            $srcDbName = $src->getDatabaseName();
        } catch (\Throwable $th) {
            $this->error("Gagal terhubung ke koneksi sumber [{$sourceConn}]: " . $th->getMessage());
            $this->line('Pastikan LEGACY_DB_HOST, LEGACY_DB_DATABASE, LEGACY_DB_USERNAME, LEGACY_DB_PASSWORD sudah diatur di .env');

            return self::FAILURE;
        }

        $targetDbName = DB::connection()->getDatabaseName();
        $this->info("Sumber  : {$sourceConn} ({$srcDbName})");
        $this->info("Target  : default ({$targetDbName})");
        $this->info('Mode    : ' . ($dryRun ? 'DRY-RUN (tidak menulis data)' : 'EXECUTE (menulis/upsert ke target)'));
        $this->newLine();

        $summary = [];
        if (! $dryRun) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }

        try {
            foreach ($selectedSteps as $step) {
                $method = 'migrate_' . $step;
                if (! method_exists($this, $method)) {
                    continue;
                }

                $count = $this->{$method}($src, $chunkSize, $dryRun);
                $summary[] = [$step, $count, $dryRun ? 'Simulated' : 'Done'];
            }
        } finally {
            if (! $dryRun) {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }
        }

        $this->newLine();
        $this->table(['Modul / Tabel Target', 'Jumlah Baris', 'Status'], $summary);
        $this->info($dryRun ? 'Simulasi selesai.' : 'Migrasi selesai!');

        return self::SUCCESS;
    }

    protected function hasSourceTable($src, string $table): bool
    {
        return Schema::connection($src->getName())->hasTable($table);
    }

    protected function upsertChunk(string $table, array $rows, array $uniqueBy, bool $dryRun): void
    {
        if ($dryRun || $rows === []) {
            return;
        }

        $updateColumns = array_values(array_diff(array_keys($rows[0]), $uniqueBy));
        DB::table($table)->upsert($rows, $uniqueBy, $updateColumns);
    }

    protected function cleanStatus(?string $status, string $default = '1'): string
    {
        $cleaned = trim((string) $status, " \t\n\r\0\x0B'\"");

        return $cleaned !== '' ? $cleaned : $default;
    }

    protected function cleanNullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (int) $value : null;
    }

    protected function migrate_users($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'users')) {
            return 0;
        }

        $total = 0;
        $src->table('users')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'name' => $row->name,
                    'username' => $row->username ?: ('user_' . $row->id),
                    'email' => $row->email,
                    'phone' => $row->phone ?? '',
                    'google_id' => $row->google_id ?? null,
                    'avatar' => $row->avatar ?? null,
                    'avatar_original' => $row->avatar_original ?? null,
                    'password' => $row->password,
                    'email_verified_at' => $row->email_verified_at,
                    'user_verify' => $row->user_verify ?? null,
                    'remember_token' => $row->remember_token ?? null,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('users', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_pengaturans($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'pengaturans')) {
            return 0;
        }

        $row = $src->table('pengaturans')->orderBy('id')->first();
        if (! $row) {
            return 0;
        }

        if (! $dryRun) {
            $nama = $row->name ?? $row->nama ?? config('app.name', 'SIMRS');
            DB::table('pengaturans')->updateOrInsert(
                ['id' => 1],
                [
                    'nama' => $nama,
                    'nama_panjang' => $nama,
                    'alamat' => $row->address ?? null,
                    'telepon' => $row->phone ?? null,
                    'whatsapp' => $row->phone ?? null,
                    'email' => $row->email ?? null,
                    'website' => $row->website ?? null,
                    'updated_at' => now(),
                    'created_at' => $row->created_at ?? now(),
                ]
            );

            if (! empty($row->idorganization) && Schema::hasTable('pengaturan_satu_sehats')) {
                DB::table('pengaturan_satu_sehats')->updateOrInsert(
                    ['kode' => $row->idorganization],
                    [
                        'nama' => $nama,
                        'phone' => $row->phone ?? null,
                        'email' => $row->email ?? null,
                        'url' => $row->website ?? null,
                        'address' => $row->address ?? null,
                        'postalCode' => $row->postalCode ?? null,
                        'province' => $row->province ?? null,
                        'city' => $row->city ?? null,
                        'district' => $row->district ?? null,
                        'village' => $row->village ?? null,
                        'updated_at' => now(),
                        'created_at' => $row->created_at ?? now(),
                    ]
                );
            }
        }

        return 1;
    }

    protected function migrate_pengaturan_antrians($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'pengaturan_antrians')) {
            return 0;
        }

        $rows = $src->table('pengaturan_antrians')->get();
        $batch = [];
        foreach ($rows as $row) {
            $batch[] = [
                'id' => $row->id,
                'nama' => $row->nama,
                'kode' => $row->kode,
                'baseUrl' => $row->baseUrl,
                'authUrl' => $row->authUrl,
                'userKey' => $row->userKey,
                'secretKey' => $row->secretKey,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ];
        }
        $this->upsertChunk('pengaturan_antrians', $batch, ['kode'], $dryRun);

        return count($batch);
    }

    protected function migrate_pengaturan_vclaims($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'pengaturan_vclaims')) {
            return 0;
        }

        $rows = $src->table('pengaturan_vclaims')->get();
        $batch = [];
        foreach ($rows as $row) {
            $batch[] = [
                'id' => $row->id,
                'nama' => $row->nama,
                'kode' => $row->kode,
                'baseUrl' => $row->baseUrl,
                'authUrl' => $row->authUrl,
                'userKey' => $row->userKey,
                'secretKey' => $row->secretKey,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ];
        }
        $this->upsertChunk('pengaturan_vclaims', $batch, ['kode'], $dryRun);

        return count($batch);
    }

    protected function migrate_jaminans($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'jaminans')) {
            return 0;
        }

        $rows = $src->table('jaminans')->get();
        $batch = [];
        foreach ($rows as $row) {
            $batch[] = [
                'id' => $row->id,
                'kode' => $row->kode,
                'slug' => $row->slug,
                'nama' => $row->nama,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ];
        }
        $this->upsertChunk('jaminans', $batch, ['kode'], $dryRun);

        return count($batch);
    }

    protected function migrate_units($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'units')) {
            return 0;
        }

        $rows = $src->table('units')->get();
        $batch = [];
        foreach ($rows as $row) {
            $batch[] = [
                'id' => $row->id,
                'kode' => $row->kode,
                'nama' => $row->nama,
                'kodejkn' => $row->kodejkn,
                'idorganization' => $row->idorganization,
                'idlocation' => $row->idlocation,
                'jenis' => $row->jenis,
                'lokasi' => $row->lokasi,
                'status' => $this->cleanStatus($row->status, '1'),
                'user' => $row->user ?? '1',
                'pic' => $row->pic ?? 'migrasi',
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ];
        }
        $this->upsertChunk('units', $batch, ['kode'], $dryRun);

        return count($batch);
    }

    protected function migrate_dokters($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'dokters')) {
            return 0;
        }

        $rows = $src->table('dokters')->get();
        $batch = [];
        foreach ($rows as $row) {
            $batch[] = [
                'id' => $row->id,
                'nama' => $row->namadokter ?? $row->nama,
                'kode' => $row->kodedokter ?? $row->kode,
                'kodejkn' => $row->kodejkn,
                'nik' => $row->nik,
                'idpractitioner' => $row->idpractitioner,
                'title' => $row->subtitle ?? ($row->title ?? null),
                'gender' => $row->gender ?? 'L',
                'sip' => $row->sip,
                'image' => $row->image,
                'status' => $this->cleanStatus((string) $row->status, '1'),
                'user' => $row->user ?? '1',
                'pic' => $row->pic ?? 'migrasi',
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ];
        }
        $this->upsertChunk('dokters', $batch, ['kode'], $dryRun);

        return count($batch);
    }

    protected function migrate_jadwal_dokters($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'jadwal_dokters')) {
            return 0;
        }

        $rows = $src->table('jadwal_dokters')->get();
        $batch = [];
        foreach ($rows as $row) {
            $batch[] = [
                'id' => $row->id,
                'hari' => $row->hari,
                'namahari' => $row->namahari,
                'kodepoli' => $row->kodepoli ?? '',
                'kodesubspesialis' => $row->kodesubspesialis ?? '',
                'namapoli' => $row->namapoli,
                'namasubspesialis' => $row->namasubspesialis,
                'kodedokter' => $row->kodedokter,
                'namadokter' => $row->namadokter,
                'jampraktek' => $row->jadwal ?? $row->jampraktek ?? '',
                'kapasitas' => (int) ($row->kapasitaspasien ?? $row->kapasitas ?? 20),
                'huruf' => $row->huruf ?? 'A',
                'libur' => (int) ($row->libur ?? 0),
                'user' => $row->user ?? '1',
                'pic' => $row->pic ?? 'migrasi',
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ];
        }
        $this->upsertChunk('jadwal_dokters', $batch, ['id'], $dryRun);

        return count($batch);
    }

    protected function migrate_jadwal_liburs($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'jadwal_liburs')) {
            return 0;
        }

        $rows = $src->table('jadwal_liburs')->get();
        $batch = [];
        foreach ($rows as $row) {
            $batch[] = [
                'id' => $row->id,
                'kodepoli' => $row->kodepoli,
                'namapoli' => $row->namapoli,
                'kodedokter' => $row->kodedokter,
                'namadokter' => $row->namadokter,
                'tanggalawal' => $row->tanggalawal,
                'tanggalakhir' => $row->tanggalakhir,
                'keterangan' => $row->keterangan,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ];
        }
        $this->upsertChunk('jadwal_liburs', $batch, ['id'], $dryRun);

        return count($batch);
    }

    protected function migrate_tindakans($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'tarifs')) {
            return 0;
        }

        $total = 0;
        $src->table('tarifs')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'nama' => $row->nama,
                    'klasifikasi' => $row->klasifikasi ?? 'Tindakan',
                    'jenispasien' => $row->jenispasien ?? 'SEMUA',
                    'harga' => (int) $row->harga,
                    'user' => $row->user ?? '1',
                    'pic' => 'migrasi',
                    'status' => '1',
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('tindakans', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_obats($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'obats')) {
            return 0;
        }

        $total = 0;
        $src->table('obats')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'nama' => $row->nama ?? '-',
                    'bpom' => $row->bpom,
                    'barcode' => $row->barcode,
                    'stok_minimum' => $row->stok_minimum ?? 0,
                    'kemasan' => $row->kemasan,
                    'konversi_satuan' => (int) ($row->konversi_satuan ?? 1),
                    'satuan' => $row->satuan ?? $row->kemasan,
                    'harga_beli' => (int) ($row->harga_beli ?? 0),
                    'diskon_beli' => (int) ($row->diskon_beli ?? 0),
                    'harga_jual' => (int) ($row->harga_jual ?? 0),
                    'jenisobat' => trim((string) ($row->jenisobat ?? '')) ?: 'Obat',
                    'tipeobat' => $row->tipeobat,
                    'merk' => $row->merk,
                    'distributor' => $row->distributor,
                    'status' => $this->cleanStatus($row->status, '1'),
                    'user' => $row->user ?? '1',
                    'pic' => 'migrasi',
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('obats', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_stok_obats($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'stok_obats')) {
            return 0;
        }

        $total = 0;
        $src->table('stok_obats')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'kode' => $row->kode,
                    'obat_id' => $row->obat_id,
                    'nama' => $row->nama,
                    'jumlah_kemasan' => 0,
                    'jumlah_satuan' => (int) ($row->jumlah ?? 0),
                    'harga_beli' => (int) ($row->harga_beli ?? 0),
                    'diskon_beli' => (int) ($row->diskon_beli ?? 0),
                    'total_harga' => (int) ($row->harga_total ?? 0),
                    'tgl_input' => $row->tgl_input,
                    'tgl_expire' => $row->tgl_expire,
                    'status' => $this->cleanStatus($row->status, '1'),
                    'user' => $row->user_id ?? '1',
                    'pic' => $row->pic ?? 'migrasi',
                    'keterangan' => $row->keterangan,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('stok_obats', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_pasiens($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'pasiens')) {
            return 0;
        }

        $total = 0;
        $src->table('pasiens')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'norm' => trim((string) $row->norm),
                    'nomorkartu' => $row->nomorkartu,
                    'nik' => $row->nik,
                    'idpatient' => $row->idpatient,
                    'nama' => $row->nama ?? '-',
                    'nohp' => $row->nohp,
                    'gender' => $row->gender,
                    'tempat_lahir' => $row->tempat_lahir,
                    'tgl_lahir' => $row->tgl_lahir,
                    'desa_id' => $row->desa_id,
                    'kecamatan_id' => $row->kecamatan_id,
                    'kabupaten_id' => $row->kabupaten_id,
                    'provinsi_id' => $row->provinsi_id,
                    'alamat' => $row->alamat,
                    'status' => $this->cleanStatus($row->status, '1'),
                    'keterangan' => $row->keterangan,
                    'user' => $row->user ?? '1',
                    'pic' => 'migrasi',
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('pasiens', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_antrians($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'antrians')) {
            return 0;
        }

        $total = 0;
        $src->table('antrians')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'kodebooking' => $row->kodebooking,
                    'kunjungan_id' => $row->kunjungan_id,
                    'kodekunjungan' => $row->kodekunjungan,
                    'jenispasien' => $row->jenispasien,
                    'nomorkartu' => $row->nomorkartu,
                    'nik' => $row->nik,
                    'norm' => $row->norm,
                    'nohp' => $row->nohp,
                    'kodepoli' => $row->kodepoli,
                    'namapoli' => $row->namapoli,
                    'pasienbaru' => $row->pasienbaru,
                    'tanggalperiksa' => $row->tanggalperiksa,
                    'kodedokter' => $row->kodedokter,
                    'namadokter' => $row->namadokter,
                    'jampraktek' => $row->jampraktek,
                    'jeniskunjungan' => $row->jeniskunjungan,
                    'nomorreferensi' => $row->nomorreferensi,
                    'nomorantrean' => $row->nomorantrean,
                    'angkaantrean' => $row->angkaantrean,
                    'estimasidilayani' => $row->estimasidilayani,
                    'keterangan' => $row->keterangan,
                    'jenisresep' => $row->jenisresep,
                    'catatan' => $row->catatan,
                    'nama' => $row->nama,
                    'sep_id' => $row->sep_id,
                    'sep' => $row->sep,
                    'nomorrujukan' => $row->nomorrujukan,
                    'nomorsuratkontrol' => $row->nomorsuratkontrol,
                    'perujuk' => $row->perujuk,
                    'jadwal_id' => $row->jadwal_id,
                    'method' => $row->method,
                    'taskid' => (int) ($row->taskid ?? 0),
                    'status' => (int) ($row->status ?? 0),
                    'sync_antrian' => (int) ($row->sync_antrian ?? 0),
                    'panggil' => (int) ($row->panggil ?? 0),
                    'taskid1' => $row->taskid1,
                    'taskid2' => $row->taskid2,
                    'taskid3' => $row->taskid3,
                    'taskid4' => $row->taskid4,
                    'taskid5' => $row->taskid5,
                    'taskid6' => $row->taskid6,
                    'taskid7' => $row->taskid7,
                    'user1' => $row->user1,
                    'user2' => $row->user2,
                    'user3' => $row->user3,
                    'user4' => $row->user4,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('antrians', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_kunjungans($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'kunjungans')) {
            return 0;
        }

        $total = 0;
        $src->table('kunjungans')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'kode' => $row->kode,
                    'counter' => (int) $row->counter,
                    'tgl_masuk' => $row->tgl_masuk,
                    'tgl_pulang' => $row->tgl_pulang,
                    'jaminan' => $row->jaminan,
                    'nomorkartu' => $row->nomorkartu,
                    'norm' => $row->norm,
                    'nama' => $row->nama,
                    'tgl_lahir' => $row->tgl_lahir,
                    'gender' => $row->gender,
                    'kelas' => $row->kelas,
                    'penjamin' => $row->penjamin,
                    'jeniskunjungan' => $row->jeniskunjungan,
                    'nomorreferensi' => $row->nomorreferensi,
                    'sep' => $row->sep,
                    'unit' => $row->unit,
                    'dokter' => $row->dokter,
                    'diagnosa_awal' => $row->diagnosa_awal,
                    'diagnosa1' => $row->diagnosa1,
                    'diagnosa2' => $row->diagnosa2,
                    'cara_masuk' => $row->cara_masuk,
                    'alasan_pulang' => $row->alasan_pulang,
                    'keterangan' => $row->keterangan,
                    'catatan' => $row->catatan,
                    'status' => $this->cleanStatus($row->status, '1'),
                    'idencounter' => $row->idencounter,
                    'idconditition' => $row->idconditition,
                    'user1' => $row->user1,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('kunjungans', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_asesmen_rajals($src, int $chunkSize, bool $dryRun): int
    {
        $hasPerawat = $this->hasSourceTable($src, 'asesmen_perawats');
        $hasDokter = $this->hasSourceTable($src, 'asesmen_dokters');

        if (! $hasPerawat && ! $hasDokter) {
            return 0;
        }

        $total = 0;

        if ($hasPerawat) {
            $src->table('asesmen_perawats')->orderBy('id')->chunk($chunkSize, function ($rows) use ($src, $hasDokter, &$total, $dryRun): void {
                $kunjunganIds = $rows->pluck('kunjungan_id')->filter()->unique()->values()->all();
                $dokterMap = $hasDokter && $kunjunganIds !== []
                    ? $src->table('asesmen_dokters')->whereIn('kunjungan_id', $kunjunganIds)->get()->keyBy('kunjungan_id')
                    : collect();

                $batch = [];
                foreach ($rows as $p) {
                    $d = $dokterMap->get($p->kunjungan_id);
                    $batch[] = [
                        'kunjungan_id' => $this->cleanNullableInt($p->kunjungan_id),
                        'kodekunjungan' => $p->kodekunjungan ?? '',
                        'antrian_id' => $this->cleanNullableInt($p->antrian_id),
                        'kodebooking' => $p->kodebooking ?? '',
                        'counter' => $p->counter ?? '1',
                        'norm' => $p->norm ?? '',
                        'nama' => $p->nama ?? '-',
                        'tgl_lahir' => $p->tgl_lahir ?? '',
                        'gender' => $p->gender ?? '-',
                        'sumber_data' => $p->sumber_data,
                        'keluhan_utama' => $p->keluhan_utama,
                        'riwayat_penyakit' => $p->riwayat_penyakit,
                        'riwayat_penyakit_keluarga' => $p->riwayat_penyakit_keluarga,
                        'riwayat_alergi' => $p->riwayat_alergi,
                        'pernah_berobat' => $p->pernah_berobat,
                        'riwayat_pengobatan' => $d?->riwayat_pengobatan ?: $p->riwayat_pengobatan,
                        'skala_nyeri' => $p->skala_nyeri,
                        'keluhan_nyeri' => $p->keluhan_nyeri,
                        'respon_buka_mata' => $p->respon_buka_mata,
                        'respon_verbal' => $p->respon_verbal,
                        'respon_motorik' => $p->respon_motorik,
                        'resiko_jatuh' => $p->resiko_jatuh,
                        'alat_bantu' => $p->alat_bantu,
                        'alat_bantu_text' => $p->alat_bantu_text,
                        'cacat_fisik' => $p->cacat_fisik,
                        'cacat_fisik_text' => $p->cacat_fisik_text,
                        'status_psikologi' => $p->status_psikologi,
                        'tinggal_dengan' => $p->tinggal_dengan,
                        'hubungan_keluarga' => $p->hubungan_keluarga,
                        'ekonomi' => $p->ekonomi,
                        'edukasi' => $p->edukasi,
                        'penurunan_berat_badan' => $p->penurunan_berat_badan,
                        'asupan_berkurang' => $p->asupan_berkurang,
                        'apakah_diagnosa_khusus' => $p->apakah_diagnosa_khusus,
                        'denyut_jantung' => $p->denyut_jantung,
                        'pernapasan' => $p->pernapasan,
                        'sistole' => $p->sistole,
                        'distole' => $p->distole,
                        'suhu' => $p->suhu,
                        'berat_badan' => $p->berat_badan,
                        'tinggi_badan' => $p->tinggi_badan,
                        'bsa' => $p->bsa,
                        'tingkat_kesadaran' => $p->tingkat_kesadaran,
                        'pemeriksaan_fisik_perawat' => $p->keadaan_tubuh,
                        'diagnosa_keperawatan' => $p->diagnosa_keperawatan,
                        'rencana_keperawatan' => $p->rencana_keperawatan,
                        'tindakan_keperawatan' => $p->tindakan_keperawatan,
                        'evaluasi_keperawatan' => $p->evaluasi_keperawatan,
                        'waktu_asesmen_perawat' => $p->waktu,
                        'status_asesmen_perawat' => $this->cleanStatus($p->status, '0'),
                        'pic_perawat' => $p->pic,
                        'user_perawat' => $p->user,
                        'pemeriksaan_fisik_dokter' => $d?->pemeriksaan_fisik,
                        'diagnosa_dokter' => $d?->catatan_diagnosa,
                        'diagnosa' => $d?->diagnosa,
                        'icd1' => $d?->diagnosa1,
                        'icd2' => $d?->diagnosa2,
                        'rencana_medis' => $d?->rencana_perawatan,
                        'tindakan_medis' => $d?->tindakan_medis,
                        'instruksi_medis' => $d?->instruksi_medis,
                        'pemeriksaan_lab' => $d?->catatan_lab,
                        'pemeriksaan_rad' => $d?->catatan_rad,
                        'waktu_asesmen_dokter' => $d?->waktu,
                        'status_asesmen_dokter' => $this->cleanStatus($d?->status, '0'),
                        'user_dokter' => $d?->user,
                        'created_at' => $p->created_at,
                        'updated_at' => $d?->updated_at ?? $p->updated_at,
                    ];
                }

                if (! $dryRun) {
                    foreach ($batch as $item) {
                        DB::table('asesmen_rajals')->updateOrInsert(
                            ['kunjungan_id' => $item['kunjungan_id']],
                            $item
                        );
                    }
                }
                $total += count($batch);
            });
        }

        return $total;
    }

    protected function migrate_layanans($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'layanans')) {
            return 0;
        }

        $total = 0;
        $src->table('layanans')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'kodekunjungan' => $row->kodekunjungan,
                    'kunjungan_id' => $row->kunjungan_id,
                    'kodebooking' => $row->kodebooking,
                    'antrian_id' => $row->antrian_id,
                    'nama' => $row->nama,
                    'tarif_id' => $row->tarif_id,
                    'harga' => $row->harga,
                    'jumlah' => (int) $row->jumlah,
                    'diskon' => (int) $row->diskon,
                    'subtotal' => (int) ($row->subtotal ?? 0),
                    'klasifikasi' => $row->klasifikasi ?? 'Tindakan',
                    'jaminan' => $row->jaminan ?? 'UMUM',
                    'status' => $this->cleanStatus($row->status, '1'),
                    'pic' => $row->pic ?? 'migrasi',
                    'user' => $row->user ?? '1',
                    'keterangan' => $row->keterangan,
                    'tgl_input' => $row->tgl_input,
                    'tgl_transaksi' => $row->tgl_transaksi,
                    'tgl_verifikasi' => $row->tgl_verifikasi,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('layanans', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_resep_obats($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'resep_obats')) {
            return 0;
        }

        $total = 0;
        $src->table('resep_obats')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'kunjungan_id' => $this->cleanNullableInt($row->kunjungan_id),
                    'kodekunjungan' => $row->kodekunjungan ?? '',
                    'antrian_id' => $this->cleanNullableInt($row->antrian_id),
                    'kodebooking' => $row->kodebooking ?? '',
                    'counter' => (string) ($row->counter ?? '1'),
                    'kode' => $row->kode,
                    'berat_badan' => $row->berat_badan,
                    'tinggi_badan' => $row->tinggi_badan,
                    'bsa' => $row->bsa,
                    'waktu' => $row->waktu ?? $row->created_at ?? now(),
                    'norm' => $row->norm ?? '',
                    'nama' => $row->nama ?? '-',
                    'tgl_lahir' => $row->tgl_lahir ?? '',
                    'gender' => $row->gender ?? '-',
                    'user' => $row->user ?? '1',
                    'status' => $this->cleanStatus($row->status, '1'),
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('resep_obats', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_resep_obat_details($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'resep_obat_details')) {
            return 0;
        }

        $total = 0;
        $src->table('resep_obat_details')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'koderesep' => $row->koderesep ?? '',
                    'resep_id' => $row->resep_id ?? '',
                    'kunjungan_id' => $this->cleanNullableInt($row->kunjungan_id),
                    'antrian_id' => $this->cleanNullableInt($row->antrian_id),
                    'jaminan' => $row->jaminan ?? 'UMUM',
                    'obat_id' => $this->cleanNullableInt($row->obat_id),
                    'nama' => $row->nama,
                    'jumlah' => (int) $row->jumlah,
                    'frekuensi' => $row->interval ?? null,
                    'waktu' => $row->waktu,
                    'keterangan' => $row->keterangan,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('resep_obat_details', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_resep_kemoterapis($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'resep_kemoterapis')) {
            return 0;
        }

        $total = 0;
        $src->table('resep_kemoterapis')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'kode' => $row->kode,
                    'waktu' => $row->waktu ?? $row->created_at ?? now(),
                    'norm' => $row->norm ?? '',
                    'nama' => $row->nama ?? '-',
                    'diagnosa' => $row->diagnosa ?? null,
                    'diagnosa_icd10' => $row->diagnosa_icd10 ?? null,
                    'regimen' => $row->regimen ?? null,
                    'siklus_ke' => $row->siklus_ke ?? null,
                    'berat_badan' => $row->berat_badan ?? null,
                    'tinggi_badan' => $row->tinggi_badan ?? null,
                    'bsa' => $row->bsa ?? null,
                    'premedikasi' => $row->premedikasi ?? null,
                    'protokol_obat' => $row->protokol_obat ?? null,
                    'instruksi_pemberian' => $row->instruksi_pemberian ?? null,
                    'catatan' => $row->catatan ?? null,
                    'dpjp' => $row->dpjp ?? null,
                    'user' => $row->user ?? '1',
                    'pic' => $row->pic ?? 'migrasi',
                    'status' => $this->cleanStatus($row->status, '1'),
                    'kunjungan_id' => $row->kunjungan_id ?? null,
                    'kodekunjungan' => $row->kodekunjungan ?? null,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('resep_kemoterapis', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_seps($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'seps')) {
            return 0;
        }

        $total = 0;
        $src->table('seps')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'noSep' => $row->noSep ?? '',
                    'tglSep' => $row->tglSep ?: date('Y-m-d'),
                    'jnsPelayanan' => $row->jnsPelayanan ?? '',
                    'kelasRawat' => $row->kelasRawat ?? '',
                    'noRujukan' => $row->noRujukan ?? '',
                    'noSurat' => $row->noSurat ?? '',
                    'nomorkartu' => $row->nomorkartu ?? '',
                    'nama' => $row->nama ?? '-',
                    'norm' => $row->norm ?? '',
                    'nohp' => $row->nohp ?? '',
                    'tglLahir' => $row->tglLahir ?: '1900-01-01',
                    'kelamin' => $row->kelamin ?? '',
                    'jnsPeserta' => $row->jnsPeserta ?? '',
                    'hakKelas' => $row->hakKelas ?? '',
                    'kodepoli' => $row->kodepoli ?? '',
                    'namapoli' => $row->namapoli ?? '',
                    'kodedokter' => $row->kodedokter ?? '',
                    'namadokter' => $row->namadokter ?? '',
                    'diagnosa' => $row->diagnosa ?? '',
                    'tujuanKunj' => $row->tujuanKunj ?? '',
                    'assestmenPel' => $row->assestmenPel ?? '',
                    'flagProcedure' => $row->flagProcedure ?? '',
                    'kdPenunjang' => $row->kdPenunjang ?? '',
                    'eSEP' => $row->eSEP ?? '',
                    'catatan' => $row->catatan ?? '',
                    'status' => $this->cleanStatus($row->status ?? null, '1'),
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('seps', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_surat_kontrols($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'surat_kontrols')) {
            return 0;
        }

        $total = 0;
        $src->table('surat_kontrols')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'noSuratKontrol' => $row->noSuratKontrol ?? '',
                    'noSepAsalKontrol' => $row->noSepAsalKontrol ?? '',
                    'tglRencanaKontrol' => $row->tglRencanaKontrol ?: date('Y-m-d'),
                    'tglTerbitKontrol' => $row->tglTerbitKontrol ?: date('Y-m-d'),
                    'nomorkartu' => $row->nomorkartu ?? '',
                    'norm' => $row->norm ?? null,
                    'nama' => $row->nama ?? null,
                    'nohp' => $row->nohp ?? null,
                    'kelamin' => $row->kelamin ?? null,
                    'tglLahir' => $row->tglLahir ?? null,
                    'poliKontrol' => $row->poliKontrol ?? '',
                    'namaPoliTujuan' => $row->namaPoliTujuan ?? null,
                    'kodeDokter' => $row->kodeDokter ?? '',
                    'namaDokter' => $row->namaDokter ?? null,
                    'catatan' => $row->catatan ?? null,
                    'user' => $row->user ?? '1',
                    'kodebooking' => $row->kodebooking ?? null,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('surat_kontrols', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_file_upload_pasiens($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'file_upload_pasiens')) {
            return 0;
        }

        $total = 0;
        $src->table('file_upload_pasiens')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'kodebooking' => $row->kodebooking ?? null,
                    'antrian_id' => $row->antrian_id ?? null,
                    'kodekunjungan' => $row->kodekunjungan ?? null,
                    'kunjungan_id' => $row->kunjungan_id ?? null,
                    'norm' => $row->norm ?? null,
                    'namapasien' => $row->namapasien ?? null,
                    'nama' => $row->nama ?? '-',
                    'label' => $row->label ?? null,
                    'type' => $row->type ?? 'file',
                    'fileurl' => $row->fileurl ?? '',
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('file_upload_pasiens', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }

    protected function migrate_sbar_tbaks($src, int $chunkSize, bool $dryRun): int
    {
        if (! $this->hasSourceTable($src, 'sbar_tbaks')) {
            return 0;
        }

        $total = 0;
        $src->table('sbar_tbaks')->orderBy('id')->chunk($chunkSize, function ($rows) use (&$total, $dryRun): void {
            $batch = [];
            foreach ($rows as $row) {
                $batch[] = [
                    'id' => $row->id,
                    'kunjungan_id' => $row->kunjungan_id ?? '',
                    'kodekunjungan' => $row->kodekunjungan ?? '',
                    'antrian_id' => $row->antrian_id ?? null,
                    'kodebooking' => $row->kodebooking ?? null,
                    'counter' => $row->counter ?? null,
                    'norm' => $row->norm ?? '',
                    'nama' => $row->nama ?? '-',
                    'tgl_lahir' => $row->tgl_lahir ?? null,
                    'gender' => $row->gender ?? null,
                    'situation' => $row->situation ?? null,
                    'background' => $row->background ?? null,
                    'assessment' => $row->assessment ?? null,
                    'recomendation' => $row->recomendation ?? null,
                    'tulis' => $row->tulis ?? null,
                    'baca' => $row->baca ?? null,
                    'konfirmasi' => $row->konfirmasi ?? null,
                    'waktu_sbar' => $row->waktu_sbar ?? null,
                    'pengirim' => $row->pengirim ?? null,
                    'no_pengirim' => $row->no_pengirim ?? null,
                    'user_pengirim' => $row->user_pengirim ?? null,
                    'waktu_tbak' => $row->waktu_tbak ?? null,
                    'penerima' => $row->penerima ?? null,
                    'no_penerima' => $row->no_penerima ?? null,
                    'user_penerima' => $row->user_penerima ?? null,
                    'status' => $this->cleanStatus($row->status ?? null, '1'),
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $this->upsertChunk('sbar_tbaks', $batch, ['id'], $dryRun);
            $total += count($batch);
        });

        return $total;
    }
}
