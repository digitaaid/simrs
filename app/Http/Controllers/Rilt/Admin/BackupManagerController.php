<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupManagerController extends Controller
{
    public function index(): Response
    {
        $this->authorize('admin');

        $diskName = $this->primaryDisk();
        $backupFolder = $this->backupFolder();
        $disk = Storage::disk($diskName);

        $files = collect($disk->allFiles($backupFolder))
            ->filter(fn (string $file): bool => Str::endsWith(Str::lower($file), '.zip'))
            ->map(function (string $file) use ($disk): array {
                $sizeBytes = $disk->size($file);
                $lastModified = Carbon::createFromTimestamp($disk->lastModified($file))
                    ->timezone(config('app.timezone'));

                return [
                    'path' => $file,
                    'name' => basename($file),
                    'size_bytes' => $sizeBytes,
                    'size_human' => $this->formatBytes($sizeBytes),
                    'last_modified' => $lastModified->format('d/m/Y H:i:s'),
                    'timestamp' => $lastModified->getTimestamp(),
                ];
            })
            ->sortByDesc('timestamp')
            ->values();

        $latest = $files->first();

        return Inertia::render('admin/BackupManager', [
            'files' => $files,
            'diskName' => $diskName,
            'backupFolder' => $backupFolder,
            'totalCount' => $files->count(),
            'totalSizeHuman' => $this->formatBytes((int) $files->sum('size_bytes')),
            'latestBackupAt' => $latest['last_modified'] ?? null,
        ]);
    }

    public function run(Request $request): RedirectResponse
    {
        $this->authorize('admin');

        $onlyDb = $request->boolean('only_db', true);

        return $this->runWithBackupLock(function () use ($onlyDb): RedirectResponse {
            try {
                $options = ['--disable-notifications' => true];
                if ($onlyDb) {
                    $options['--only-db'] = true;
                }

                $exitCode = Artisan::call('backup:run', $options);

                if ($exitCode !== 0) {
                    throw new \RuntimeException(trim(Artisan::output()) ?: 'Proses backup mengembalikan kode error.');
                }

                $modeLabel = $onlyDb ? 'Database saja' : 'Database & File';
                activity('BACKUP')
                    ->causedBy(auth()->user())
                    ->log("Menjalankan backup manual ({$modeLabel})");

                return back()->with('success', "Backup ({$modeLabel}) berhasil dibuat.");
            } catch (\Throwable $e) {
                report($e);

                return back()->with('error', 'Gagal menjalankan backup: '.Str::limit($e->getMessage(), 200));
            }
        });
    }

    public function cleanup(): RedirectResponse
    {
        $this->authorize('admin');

        return $this->runWithBackupLock(function (): RedirectResponse {
            try {
                $exitCode = Artisan::call('backup:clean', ['--disable-notifications' => true]);

                if ($exitCode !== 0) {
                    throw new \RuntimeException(trim(Artisan::output()) ?: 'Proses pembersihan mengembalikan kode error.');
                }

                activity('BACKUP')
                    ->causedBy(auth()->user())
                    ->log('Menjalankan pembersihan backup lama (backup:clean)');

                return back()->with('success', 'Pembersihan backup lama selesai dijalankan.');
            } catch (\Throwable $e) {
                report($e);

                return back()->with('error', 'Gagal membersihkan backup lama: '.Str::limit($e->getMessage(), 200));
            }
        });
    }

    public function download(Request $request): StreamedResponse|RedirectResponse
    {
        $this->authorize('admin');

        $path = (string) $request->query('path', '');
        $diskName = $this->primaryDisk();

        if (! $this->isValidBackupPath($path) || ! Storage::disk($diskName)->exists($path)) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        activity('BACKUP')
            ->causedBy(auth()->user())
            ->log('Mengunduh file backup: '.basename($path));

        return Storage::disk($diskName)->download($path, basename($path));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->authorize('admin');

        $path = (string) $request->input('path', '');
        $diskName = $this->primaryDisk();

        if (! $this->isValidBackupPath($path) || ! Storage::disk($diskName)->exists($path)) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        try {
            Storage::disk($diskName)->delete($path);

            activity('BACKUP')
                ->causedBy(auth()->user())
                ->log('Menghapus file backup: '.basename($path));

            return back()->with('success', 'File backup berhasil dihapus.');
        } catch (\Throwable) {
            return back()->with('error', 'Gagal menghapus file backup.');
        }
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

    private function isValidBackupPath(string $path): bool
    {
        $prefix = $this->backupFolder().'/';

        return Str::startsWith($path, $prefix)
            && ! Str::contains($path, '..')
            && Str::endsWith(Str::lower($path), '.zip');
    }

    /**
     * Jalankan proses backup/cleanup dengan lock agar tidak tumpang tindih pada folder temp.
     *
     * @param  callable(): RedirectResponse  $callback
     */
    private function runWithBackupLock(callable $callback): RedirectResponse
    {
        $lock = Cache::lock('simrs:system-backup', 600);
        if (! $lock->get()) {
            return back()->with('error', 'Proses backup atau pembersihan lain sedang berjalan. Silakan tunggu hingga selesai.');
        }

        try {
            if (function_exists('set_time_limit')) {
                @set_time_limit(0);
            }

            return $callback();
        } finally {
            $lock->release();
        }
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $power = (int) floor(log($bytes, 1024));
        $power = min($power, count($units) - 1);

        return number_format($bytes / (1024 ** $power), $power === 0 ? 0 : 2).' '.$units[$power];
    }
}
