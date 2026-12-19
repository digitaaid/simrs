<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Integration;
use App\Models\Jaminan;
use App\Models\Pengaturan;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\IntegrationSeeder;
use Database\Seeders\JaminanSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class SimrsInstall extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'simrs:install
                            {--force : Jalankan instalasi tanpa konfirmasi tambahan}
                            {--skip-env : Lewati konfigurasi interaktif file .env}
                            {--skip-seed : Lewati seeder master dasar}
                            {--skip-wilayah : Lewati seeder data wilayah Indonesia (laravolt:indonesia:seed)}
                            {--skip-admin : Lewati pembuatan akun Admin Super}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Wizard instalasi SIMRS untuk deployment multi-instance di server FKRTL baru';

    public function handle(): int
    {
        $this->newLine();
        $this->info('============================================================');
        $this->info('           INSTALASI SIMRS FKRTL (MULTI-INSTANCE)           ');
        $this->info('============================================================');

        if (! $this->checkPrerequisites()) {
            return self::FAILURE;
        }

        if (! $this->setupEnvironment()) {
            return self::FAILURE;
        }

        if (! $this->testDatabaseConnection()) {
            return self::FAILURE;
        }

        $this->runMigrations();

        if (! $this->option('skip-seed')) {
            $this->runBaseSeeders();
        }

        $this->setupPengaturanFaskes();

        if (! $this->option('skip-admin')) {
            $this->setupAdminUser();
        }

        $this->finalizeInstallation();

        $this->newLine();
        $this->info('============================================================');
        $this->info('  Instalasi SIMRS selesai! Silakan login melalui browser.   ');
        $this->info('============================================================');

        return self::SUCCESS;
    }

    protected function checkPrerequisites(): bool
    {
        $this->components->task('Memeriksa prasyarat PHP, ekstensi, dan permission direktori', function () {
            return true;
        });

        $errors = [];

        if (PHP_VERSION_ID < 80300) {
            $this->warn('Versi PHP saat ini ' . PHP_VERSION . '. Direkomendasikan minimal PHP 8.3+.');
        }

        $requiredExtensions = ['pdo_mysql', 'mbstring', 'openssl', 'curl', 'gd', 'zip', 'bcmath', 'intl'];
        foreach ($requiredExtensions as $ext) {
            if (! extension_loaded($ext)) {
                $errors[] = "Ekstensi PHP '{$ext}' belum aktif.";
            }
        }

        $writablePaths = [
            storage_path(),
            storage_path('logs'),
            storage_path('framework'),
            base_path('bootstrap/cache'),
        ];

        foreach ($writablePaths as $path) {
            if (! is_dir($path) || ! is_writable($path)) {
                $errors[] = "Direktori tidak dapat ditulis: {$path}";
            }
        }

        if ($errors !== []) {
            foreach ($errors as $error) {
                $this->error(" - {$error}");
            }

            return false;
        }

        $this->info('Prasyarat server terpenuhi (PHP ' . PHP_VERSION . ').');

        return true;
    }

    protected function setupEnvironment(): bool
    {
        $envPath = base_path('.env');
        $examplePath = base_path('.env.example');
        $createdNewEnv = false;

        if (! File::exists($envPath)) {
            if (! File::exists($examplePath)) {
                $this->error('File .env dan .env.example tidak ditemukan.');

                return false;
            }

            File::copy($examplePath, $envPath);
            $createdNewEnv = true;
            $this->info('File .env dibuat dari .env.example.');
        }

        if (! $this->option('skip-env') && ($createdNewEnv || $this->confirm('Apakah Anda ingin mengonfigurasi file .env sekarang?', false))) {
            $currentEnv = $this->parseEnvFile($envPath);

            $appName = (string) $this->ask('Nama singkat FKRTL (APP_NAME)', $currentEnv['APP_NAME'] ?? 'Klinik Utama');
            $appNameLong = (string) $this->ask('Nama lengkap FKRTL untuk kop cetak (APP_NAME_LONG)', $currentEnv['APP_NAME_LONG'] ?? $appName);
            $appEnv = (string) $this->choice('Environment aplikasi (APP_ENV)', ['production', 'local'], ($currentEnv['APP_ENV'] ?? 'local') === 'production' ? 0 : 1);
            $appUrl = rtrim((string) $this->ask('URL aplikasi tanpa "/" di akhir (APP_URL)', $currentEnv['APP_URL'] ?? 'http://localhost'), '/');

            $dbHost = (string) $this->ask('Database Host (DB_HOST)', $currentEnv['DB_HOST'] ?? '127.0.0.1');
            $dbPort = (string) $this->ask('Database Port (DB_PORT)', $currentEnv['DB_PORT'] ?? '3306');
            $dbName = (string) $this->ask('Nama Database (DB_DATABASE)', $currentEnv['DB_DATABASE'] ?? 'simrs');
            $dbUser = (string) $this->ask('Username Database (DB_USERNAME)', $currentEnv['DB_USERNAME'] ?? 'root');
            $dbPass = (string) ($this->secret('Password Database (DB_PASSWORD, kosongkan jika tidak ada)') ?? ($currentEnv['DB_PASSWORD'] ?? ''));

            $kodePpk = (string) $this->ask('Kode PPK BPJS FKRTL (BPJS_KODE_PPK, opsional)', $currentEnv['BPJS_KODE_PPK'] ?? '');

            $updates = [
                'APP_NAME' => $appName,
                'APP_NAME_LONG' => $appNameLong,
                'APP_ENV' => $appEnv,
                'APP_DEBUG' => $appEnv === 'production' ? 'false' : 'true',
                'DEBUGBAR_ENABLED' => $appEnv === 'production' ? 'false' : 'true',
                'APP_URL' => $appUrl,
                'LOG_LEVEL' => $appEnv === 'production' ? 'error' : 'debug',
                'DB_HOST' => $dbHost,
                'DB_PORT' => $dbPort,
                'DB_DATABASE' => $dbName,
                'DB_USERNAME' => $dbUser,
                'DB_PASSWORD' => $dbPass,
                'BPJS_KODE_PPK' => $kodePpk,
            ];

            $this->writeEnvValues($envPath, $updates);

            config([
                'app.name' => $appName,
                'app.env' => $appEnv,
                'app.url' => $appUrl,
                'bpjs.kode_ppk' => $kodePpk,
                'database.connections.mysql.host' => $dbHost,
                'database.connections.mysql.port' => $dbPort,
                'database.connections.mysql.database' => $dbName,
                'database.connections.mysql.username' => $dbUser,
                'database.connections.mysql.password' => $dbPass,
            ]);

            DB::purge('mysql');
            $this->info('Konfigurasi .env berhasil diperbarui.');
        }

        $envValues = $this->parseEnvFile($envPath);
        if (empty($envValues['APP_KEY'])) {
            $this->call('key:generate', ['--force' => true]);
        }

        return true;
    }

    protected function testDatabaseConnection(): bool
    {
        try {
            DB::connection()->getPdo();
            $dbName = DB::connection()->getDatabaseName();
            $this->info("Koneksi database berhasil ({$dbName}).");

            return true;
        } catch (\Throwable $e) {
            $this->error('Gagal terhubung ke database: ' . $e->getMessage());
            $this->line('Pastikan database sudah dibuat dan kredensial DB_* di .env sudah benar.');

            return false;
        }
    }

    protected function runMigrations(): void
    {
        $this->info('Menjalankan migrasi database...');
        $this->call('migrate', ['--force' => true]);
    }

    protected function runBaseSeeders(): void
    {
        $this->info('Menjalankan seeder master dasar...');

        if (Schema::hasTable('roles') && Role::query()->count() === 0) {
            $this->call('db:seed', ['--class' => RoleSeeder::class, '--force' => true]);
        } else {
            $this->line(' - RoleSeeder dilewati (data role sudah ada).');
        }

        if (Schema::hasTable('jaminans') && Jaminan::query()->count() === 0) {
            $this->call('db:seed', ['--class' => JaminanSeeder::class, '--force' => true]);
        } else {
            $this->line(' - JaminanSeeder dilewati (data jaminan sudah ada).');
        }

        if (Schema::hasTable('integrations') && Integration::query()->count() === 0) {
            $this->call('db:seed', ['--class' => IntegrationSeeder::class, '--force' => true]);
        } else {
            $this->line(' - IntegrationSeeder dilewati (data integrasi sudah ada).');
        }

        if (Schema::hasTable('units') && Unit::query()->count() === 0) {
            if ($this->option('force') || $this->confirm('Isi data awal Unit/Poli standar (UnitSeeder)?', true)) {
                $this->call('db:seed', ['--class' => UnitSeeder::class, '--force' => true]);
            }
        }

        if (! $this->option('skip-wilayah')) {
            $this->seedWilayahIndonesia();
        }
    }

    protected function seedWilayahIndonesia(): void
    {
        $prefix = (string) config('laravolt.indonesia.table_prefix', 'indonesia_');
        $provincesTable = $prefix . 'provinces';

        if (! Schema::hasTable($provincesTable)) {
            $this->line(" - laravolt:indonesia:seed dilewati (tabel {$provincesTable} belum tersedia).");

            return;
        }

        if (DB::table($provincesTable)->count() > 0) {
            $this->line(' - laravolt:indonesia:seed dilewati (data wilayah sudah ada).');

            return;
        }

        if ($this->option('force') || $this->confirm('Isi data wilayah Indonesia provinsi/kota/kecamatan/desa (laravolt:indonesia:seed)?', true)) {
            $this->info('Menjalankan laravolt:indonesia:seed (mohon tunggu)...');
            $this->call('laravolt:indonesia:seed');
        }
    }

    protected function setupPengaturanFaskes(): void
    {
        if (! Schema::hasTable('pengaturans')) {
            return;
        }

        $existing = Pengaturan::query()->first();
        if ($existing && ! $this->option('force')) {
            if (! $this->confirm("Profil FKRTL '{$existing->nama}' sudah ada. Ingin memperbarui?", false)) {
                return;
            }
        }

        $nama = (string) $this->ask('Nama singkat FKRTL', $existing->nama ?? config('app.name', 'Klinik Utama'));
        $namaPanjang = (string) $this->ask('Nama lengkap FKRTL (untuk kop surat/PDF)', $existing->nama_panjang ?? $nama);
        $kodeFaskes = (string) $this->ask('Kode PPK BPJS / Faskes', $existing->kode_faskes ?? (string) config('bpjs.kode_ppk', ''));
        $alamat = (string) $this->ask('Alamat baris 1', $existing->alamat ?? 'Jl. Raya Faskes No. 1');
        $alamatBaris2 = (string) $this->ask('Alamat baris 2 (Kecamatan, Kab/Kota, Provinsi, Kode Pos)', $existing->alamat_baris_2 ?? '');
        $kota = (string) $this->ask('Kota / Kabupaten (untuk tanda tangan & SatuSehat)', $existing->kota ?? '');
        $telepon = (string) $this->ask('Nomor Telepon', $existing->telepon ?? '-');
        $whatsapp = (string) $this->ask('Nomor WhatsApp', $existing->whatsapp ?? '-');
        $email = (string) $this->ask('Email resmi FKRTL', $existing->email ?? '-');

        $payload = [
            'nama' => $nama,
            'nama_panjang' => $namaPanjang,
            'kode_faskes' => $kodeFaskes !== '' ? $kodeFaskes : null,
            'tagline' => $existing->tagline ?? 'Layanan Kesehatan Terpadu',
            'alamat' => $alamat,
            'alamat_baris_2' => $alamatBaris2,
            'kota' => $kota,
            'telepon' => $telepon,
            'whatsapp' => $whatsapp,
            'email' => $email,
            'website' => $existing->website ?? config('app.url', '-'),
            'anjungan_color' => $existing->anjungan_color ?? 'green',
        ];

        if ($existing) {
            $existing->update($payload);
        } else {
            Pengaturan::query()->create($payload);
        }

        Pengaturan::clearCache();
        $this->info('Profil FKRTL berhasil disimpan.');
    }

    protected function setupAdminUser(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $hasSuperAdmin = User::query()
            ->whereHas('roles', static fn ($q) => $q->where('name', 'Admin Super'))
            ->exists();

        if ($hasSuperAdmin) {
            if ($this->option('force') || ! $this->confirm('Akun Admin Super sudah ada. Buat akun Admin Super baru?', false)) {
                return;
            }
        }

        $this->info('Pembuatan Akun Admin Super Pertama:');
        $name = (string) $this->ask('Nama Lengkap', 'Administrator SIMRS');

        do {
            $username = trim((string) $this->ask('Username', 'admin'));
            $usernameExists = $username === '' || User::query()->where('username', $username)->exists();
            if ($usernameExists) {
                $this->warn('Username kosong atau sudah digunakan. Gunakan username lain.');
            }
        } while ($usernameExists);

        do {
            $email = trim((string) $this->ask('Email', 'admin@example.com'));
            $emailExists = ! filter_var($email, FILTER_VALIDATE_EMAIL) || User::query()->where('email', $email)->exists();
            if ($emailExists) {
                $this->warn('Format email tidak valid atau sudah terdaftar.');
            }
        } while ($emailExists);

        $phone = (string) $this->ask('No. HP / WhatsApp', '081234567890');

        do {
            $password = (string) $this->secret('Password (minimal 8 karakter)');
            $confirm = (string) $this->secret('Ulangi Password');

            $invalidPassword = strlen($password) < 8 || $password !== $confirm;
            if ($invalidPassword) {
                $this->warn('Password minimal 8 karakter dan harus sama dengan konfirmasi.');
            }
        } while ($invalidPassword);

        $user = User::query()->create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'phone' => $phone,
            'password' => bcrypt($password),
            'email_verified_at' => now(),
        ]);

        if (Role::query()->where('name', 'Admin Super')->exists()) {
            $user->assignRole('Admin Super');
        }

        $this->info("Akun Admin Super '{$username}' berhasil dibuat.");
    }

    protected function finalizeInstallation(): void
    {
        $publicStorage = public_path('storage');
        if (! File::exists($publicStorage)) {
            $this->call('storage:link');
        } else {
            $this->line(' - Symlink public/storage sudah ada.');
        }

        $this->call('optimize:clear');

        if (config('app.env') === 'production') {
            if ($this->option('force') || $this->confirm('Mode production terdeteksi. Jalankan config/route/view cache?', true)) {
                $this->call('config:cache');
                $this->call('route:cache');
                $this->call('view:cache');
            }
        }
    }

    /**
     * @return array<string, string>
     */
    protected function parseEnvFile(string $path): array
    {
        $result = [];
        $lines = File::lines($path);

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || ! str_contains($trimmed, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $trimmed, 2);
            $key = trim($key);
            $value = trim($value);

            if (str_contains($value, ' #')) {
                $value = trim(explode(' #', $value, 2)[0]);
            }

            $value = trim($value, "\"'");
            $result[$key] = $value;
        }

        return $result;
    }

    /**
     * @param  array<string, string>  $values
     */
    protected function writeEnvValues(string $path, array $values): void
    {
        $content = File::get($path);

        foreach ($values as $key => $value) {
            $formatted = $this->formatEnvValue($value);
            $pattern = "/^{$key}=.*$/m";

            if (preg_match($pattern, $content) === 1) {
                $content = (string) preg_replace($pattern, "{$key}={$formatted}", $content);
            } else {
                $content .= PHP_EOL . "{$key}={$formatted}";
            }
        }

        File::put($path, $content);
    }

    protected function formatEnvValue(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (preg_match('/[\s#"\'\\\\]/', $value) === 1) {
            $escaped = str_replace(['\\', '"'], ['\\\\', '\\"'], $value);

            return "\"{$escaped}\"";
        }

        return $value;
    }
}
