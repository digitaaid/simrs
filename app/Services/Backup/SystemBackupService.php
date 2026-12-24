<?php

declare(strict_types=1);

namespace App\Services\Backup;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PDO;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;
use ZipArchive;

class SystemBackupService
{
    /**
     * Jalankan backup sistem menggunakan spatie/laravel-backup jika `proc_open`
     * tersedia, atau otomatis fallback ke dump pure PHP (PDO + ZipArchive) bila
     * `proc_open` dinonaktifkan oleh hosting.
     *
     * @return array{method: string, path: ?string}
     */
    public function run(bool $onlyDb = true, bool $forcePurePhp = false): array
    {
        if (! $forcePurePhp && $this->canUseProcOpen()) {
            $options = ['--disable-notifications' => true];
            if ($onlyDb) {
                $options['--only-db'] = true;
            }

            $exitCode = Artisan::call('backup:run', $options);

            if ($exitCode === 0) {
                return [
                    'method' => 'spatie',
                    'path' => null,
                ];
            }

            $output = trim(Artisan::output());

            if (! $this->isProcOpenUnavailableError($output)) {
                throw new RuntimeException($output !== '' ? $output : 'Proses backup mengembalikan kode error.');
            }
        }

        return [
            'method' => 'pure_php',
            'path' => $this->runPurePhpBackup($onlyDb),
        ];
    }

    /**
     * Cek apakah fungsi `proc_open` tersedia dan tidak masuk `disable_functions`.
     */
    public function canUseProcOpen(): bool
    {
        if (! function_exists('proc_open')) {
            return false;
        }

        $disabled = (string) ini_get('disable_functions');
        if ($disabled === '') {
            return true;
        }

        $disabledFunctions = array_map(
            static fn (string $item): string => strtolower(trim($item)),
            explode(',', $disabled)
        );

        return ! in_array('proc_open', $disabledFunctions, true);
    }

    /**
     * Jalankan backup database (dan opsional file) murni dengan PHP (tanpa proc_open / mysqldump).
     */
    public function runPurePhpBackup(bool $onlyDb = true): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak tersedia pada server.');
        }

        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $tempDir = rtrim((string) config('backup.backup.temporary_directory', storage_path('app/backup-temp')), '/\\')
            .DIRECTORY_SEPARATOR.'pure-php-'.Str::random(10);

        if (! is_dir($tempDir) && ! mkdir($tempDir, 0755, true) && ! is_dir($tempDir)) {
            throw new RuntimeException('Gagal membuat direktori sementara untuk backup.');
        }

        $zipFileName = $this->generateArchiveFileName();
        $zipTempPath = $tempDir.DIRECTORY_SEPARATOR.$zipFileName;
        $dumpPaths = [];

        try {
            $zip = new ZipArchive;
            $openResult = $zip->open($zipTempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
            if ($openResult !== true) {
                throw new RuntimeException('Gagal membuat arsip ZIP backup (kode: '.$openResult.').');
            }

            $password = config('backup.backup.password');
            $hasPassword = is_string($password) && $password !== '';
            if ($hasPassword) {
                $zip->setPassword($password);
            }

            $connections = (array) config('backup.backup.source.databases', [config('database.default', 'mysql')]);
            foreach ($connections as $connectionName) {
                $connectionName = (string) $connectionName;
                if ($connectionName === '') {
                    continue;
                }

                $dumpInfo = $this->dumpDatabaseConnection($connectionName, $tempDir);
                $dumpPaths[] = $dumpInfo['path'];

                $entryName = 'db-dumps/'.$dumpInfo['filename'];
                if (! $zip->addFile($dumpInfo['path'], $entryName)) {
                    $zip->close();
                    throw new RuntimeException("Gagal menambahkan file dump {$dumpInfo['filename']} ke arsip ZIP.");
                }

                if ($hasPassword && defined('ZipArchive::EM_AES_256')) {
                    $zip->setEncryptionName($entryName, ZipArchive::EM_AES_256);
                }
            }

            if (! $onlyDb) {
                $this->addSourceFilesToZip($zip, $hasPassword);
            }

            if (! $zip->close()) {
                throw new RuntimeException('Gagal menyelesaikan penulisan arsip ZIP backup.');
            }

            $diskName = $this->primaryDisk();
            $destinationPath = $this->backupFolder().'/'.$zipFileName;
            $stream = fopen($zipTempPath, 'rb');
            if ($stream === false) {
                throw new RuntimeException('Gagal membaca arsip ZIP sementara.');
            }

            try {
                $stored = Storage::disk($diskName)->writeStream($destinationPath, $stream);
            } finally {
                fclose($stream);
            }

            if (! $stored) {
                throw new RuntimeException("Gagal menyimpan file backup ke disk {$diskName}.");
            }

            return $destinationPath;
        } finally {
            foreach ($dumpPaths as $dumpPath) {
                if (is_file($dumpPath)) {
                    @unlink($dumpPath);
                }
            }

            if (is_file($zipTempPath)) {
                @unlink($zipTempPath);
            }

            if (is_dir($tempDir)) {
                @rmdir($tempDir);
            }
        }
    }

    /**
     * @return array{path: string, filename: string}
     */
    private function dumpDatabaseConnection(string $connectionName, string $tempDir): array
    {
        $connection = DB::connection($connectionName);
        $driver = strtolower($connection->getDriverName());
        $databaseName = (string) ($connection->getDatabaseName() ?: $connectionName);
        $safeDbName = preg_replace('/[^A-Za-z0-9._-]+/', '_', basename($databaseName)) ?: $connectionName;

        $extension = trim((string) config('backup.backup.database_dump_file_extension', ''), '.');
        if ($extension === '') {
            $extension = 'sql';
        }

        $filenameBase = config('backup.backup.database_dump_filename_base', 'database') === 'connection'
            ? $connectionName
            : $safeDbName;

        $timestampFormat = config('backup.backup.database_dump_file_timestamp_format');
        $timestampSuffix = is_string($timestampFormat) && $timestampFormat !== ''
            ? '-'.Carbon::now(config('app.timezone'))->format($timestampFormat)
            : '';

        $filename = "{$driver}-{$filenameBase}{$timestampSuffix}.{$extension}";
        $dumpPath = $tempDir.DIRECTORY_SEPARATOR.$filename;

        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            throw new RuntimeException("Fallback backup pure PHP belum mendukung driver database '{$driver}'.");
        }

        $this->dumpMysqlWithPdo($connection->getPdo(), $databaseName, $dumpPath, $connectionName);

        return [
            'path' => $dumpPath,
            'filename' => $filename,
        ];
    }

    private function dumpMysqlWithPdo(PDO $pdo, string $databaseName, string $dumpPath, string $connectionName): void
    {
        $handle = fopen($dumpPath, 'wb');
        if ($handle === false) {
            throw new RuntimeException("Gagal membuat file dump sementara: {$dumpPath}");
        }

        $excludeTables = array_map(
            'strval',
            (array) config("database.connections.{$connectionName}.dump.exclude_tables", [])
        );

        try {
            $generatedAt = Carbon::now(config('app.timezone'))->toDateTimeString();
            fwrite($handle, "-- SIMRS Pure PHP Database Backup\n");
            fwrite($handle, "-- Database: {$databaseName}\n");
            fwrite($handle, "-- Generated at: {$generatedAt}\n\n");
            fwrite($handle, "SET NAMES utf8mb4;\n");
            fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n");
            fwrite($handle, "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n");

            $tablesStmt = $pdo->query('SHOW FULL TABLES');
            if ($tablesStmt === false) {
                throw new RuntimeException('Gagal membaca daftar tabel database.');
            }

            $baseTables = [];
            $views = [];

            while ($row = $tablesStmt->fetch(PDO::FETCH_NUM)) {
                $name = (string) ($row[0] ?? '');
                $type = strtoupper((string) ($row[1] ?? 'BASE TABLE'));

                if ($name === '' || in_array($name, $excludeTables, true)) {
                    continue;
                }

                if ($type === 'VIEW') {
                    $views[] = $name;
                } else {
                    $baseTables[] = $name;
                }
            }
            $tablesStmt->closeCursor();

            foreach ($baseTables as $table) {
                $quotedTable = $this->quoteIdentifier($table);

                fwrite($handle, "-- --------------------------------------------------------\n");
                fwrite($handle, "-- Table structure for table {$quotedTable}\n");
                fwrite($handle, "-- --------------------------------------------------------\n\n");
                fwrite($handle, "DROP TABLE IF EXISTS {$quotedTable};\n");

                $createStmt = $pdo->query("SHOW CREATE TABLE {$quotedTable}");
                if ($createStmt === false) {
                    throw new RuntimeException("Gagal membaca struktur tabel {$table}.");
                }

                $createRow = $createStmt->fetch(PDO::FETCH_NUM);
                $createStmt->closeCursor();

                $createSql = (string) ($createRow[1] ?? '');
                if ($createSql !== '') {
                    fwrite($handle, $createSql.";\n\n");
                }

                $this->dumpTableData($pdo, $table, $quotedTable, $handle);
            }

            foreach ($views as $view) {
                $quotedView = $this->quoteIdentifier($view);

                fwrite($handle, "-- --------------------------------------------------------\n");
                fwrite($handle, "-- Structure for view {$quotedView}\n");
                fwrite($handle, "-- --------------------------------------------------------\n\n");
                fwrite($handle, "DROP VIEW IF EXISTS {$quotedView};\n");

                $createViewStmt = $pdo->query("SHOW CREATE VIEW {$quotedView}");
                if ($createViewStmt === false) {
                    continue;
                }

                $createViewRow = $createViewStmt->fetch(PDO::FETCH_NUM);
                $createViewStmt->closeCursor();

                $createViewSql = (string) ($createViewRow[1] ?? '');
                if ($createViewSql !== '') {
                    fwrite($handle, $createViewSql.";\n\n");
                }
            }

            fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        } finally {
            fclose($handle);
        }
    }

    /**
     * @param  resource  $handle
     */
    private function dumpTableData(PDO $pdo, string $table, string $quotedTable, $handle): void
    {
        $selectStmt = $pdo->query("SELECT * FROM {$quotedTable}");
        if ($selectStmt === false) {
            throw new RuntimeException("Gagal membaca data tabel {$table}.");
        }

        $columnCount = $selectStmt->columnCount();
        $columns = [];
        for ($i = 0; $i < $columnCount; $i++) {
            $meta = $selectStmt->getColumnMeta($i);
            $columns[] = $this->quoteIdentifier((string) ($meta['name'] ?? "col_{$i}"));
        }
        $columnList = implode(', ', $columns);

        $batchSize = 100;
        $batch = [];
        $hasRows = false;

        try {
            while ($row = $selectStmt->fetch(PDO::FETCH_NUM)) {
                if (! $hasRows) {
                    fwrite($handle, "-- Dumping data for table {$quotedTable}\n\n");
                    $hasRows = true;
                }

                $escapedValues = [];
                foreach ($row as $value) {
                    $escapedValues[] = $this->formatSqlValue($pdo, $value);
                }

                $batch[] = '('.implode(', ', $escapedValues).')';

                if (count($batch) >= $batchSize) {
                    fwrite($handle, "INSERT INTO {$quotedTable} ({$columnList}) VALUES\n".implode(",\n", $batch).";\n");
                    $batch = [];
                }
            }

            if ($batch !== []) {
                fwrite($handle, "INSERT INTO {$quotedTable} ({$columnList}) VALUES\n".implode(",\n", $batch).";\n");
            }

            if ($hasRows) {
                fwrite($handle, "\n");
            }
        } finally {
            $selectStmt->closeCursor();
        }
    }

    private function addSourceFilesToZip(ZipArchive $zip, bool $hasPassword): void
    {
        $includeDirs = (array) config('backup.backup.source.files.include', [storage_path('app/public')]);
        $excludePaths = array_map(
            static fn (string $path): string => rtrim(str_replace('\\', '/', $path), '/'),
            (array) config('backup.backup.source.files.exclude', [])
        );

        $basePath = rtrim(str_replace('\\', '/', base_path()), '/');

        foreach ($includeDirs as $includePath) {
            $includePath = (string) $includePath;
            if (! is_dir($includePath) || ! is_readable($includePath)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($includePath, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::SELF_FIRST
            );

            /** @var SplFileInfo $file */
            foreach ($iterator as $file) {
                $realPath = str_replace('\\', '/', $file->getPathname());

                if ($this->isExcludedPath($realPath, $excludePaths) || $file->isDir() || ! $file->isReadable()) {
                    continue;
                }

                $entryName = ltrim(Str::after($realPath, $basePath), '/');
                if ($entryName === '' || $entryName === $realPath) {
                    $entryName = ltrim(str_replace(':', '', $realPath), '/');
                }

                if ($zip->addFile($file->getPathname(), $entryName) && $hasPassword && defined('ZipArchive::EM_AES_256')) {
                    $zip->setEncryptionName($entryName, ZipArchive::EM_AES_256);
                }
            }
        }
    }

    /**
     * @param  array<int, string>  $excludePaths
     */
    private function isExcludedPath(string $path, array $excludePaths): bool
    {
        foreach ($excludePaths as $exclude) {
            if ($exclude !== '' && ($path === $exclude || Str::startsWith($path, $exclude.'/'))) {
                return true;
            }
        }

        return false;
    }

    private function formatSqlValue(PDO $pdo, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        $quoted = $pdo->quote((string) $value);
        if ($quoted !== false) {
            return $quoted;
        }

        return "'".addslashes((string) $value)."'";
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '`'.str_replace('`', '``', $identifier).'`';
    }

    private function isProcOpenUnavailableError(string $message): bool
    {
        $lower = strtolower($message);

        return str_contains($lower, 'proc_open') && (
            str_contains($lower, 'not available')
            || str_contains($lower, 'disabled')
            || str_contains($lower, 'undefined function')
        );
    }

    private function generateArchiveFileName(): string
    {
        $prefix = (string) config('backup.backup.destination.filename_prefix', '');
        $timestamp = Carbon::now(config('app.timezone'))->format('Y-m-d-H-i-s');

        return "{$prefix}{$timestamp}.zip";
    }

    private function primaryDisk(): string
    {
        $disks = config('backup.backup.destination.disks', ['local']);

        return (string) ($disks[0] ?? 'local');
    }

    private function backupFolder(): string
    {
        return trim((string) config('backup.backup.name', 'laravel-backup'), '/');
    }
}
