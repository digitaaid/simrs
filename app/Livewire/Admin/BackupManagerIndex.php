<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Services\Backup\SystemBackupService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupManagerIndex extends Component
{
    public function mount(): void
    {
        $this->authorize('admin');
    }

    public function runBackup(bool $onlyDb = true): void
    {
        $this->authorize('admin');

        $lock = Cache::lock('simrs:system-backup', 600);
        if (! $lock->get()) {
            $message = 'Proses backup atau pembersihan lain sedang berjalan. Silakan tunggu hingga selesai.';
            flash($message, 'warning');
            $this->dispatch('backup-toast', message: $message, type: 'error');

            return;
        }

        try {
            $result = app(SystemBackupService::class)->run($onlyDb);

            $modeLabel = $onlyDb ? 'Database saja' : 'Database & File';
            $methodLabel = $result['method'] === 'pure_php' ? ' (PHP native)' : '';

            activity('BACKUP')
                ->causedBy(auth()->user())
                ->log("Menjalankan backup manual ({$modeLabel}){$methodLabel}");

            flash("Backup ({$modeLabel}){$methodLabel} berhasil dibuat.", 'success');
            $this->dispatch('backup-toast', message: "Backup ({$modeLabel}){$methodLabel} berhasil dibuat.", type: 'success');
        } catch (\Throwable $e) {
            flash('Gagal menjalankan backup: '.$e->getMessage(), 'danger');
            $this->dispatch('backup-toast', message: 'Gagal menjalankan backup.', type: 'error');
        } finally {
            $lock->release();
        }
    }

    public function runCleanup(): void
    {
        $this->authorize('admin');

        try {
            $exitCode = Artisan::call('backup:clean', [
                '--disable-notifications' => true,
            ]);

            if ($exitCode !== 0) {
                throw new \RuntimeException(trim(Artisan::output()) ?: 'Proses pembersihan mengembalikan kode error.');
            }

            activity('BACKUP')
                ->causedBy(auth()->user())
                ->log('Menjalankan pembersihan backup lama (backup:clean)');

            flash('Pembersihan backup lama selesai dijalankan.', 'success');
            $this->dispatch('backup-toast', message: 'Pembersihan backup lama selesai.', type: 'success');
        } catch (\Throwable $e) {
            flash('Gagal membersihkan backup lama: '.$e->getMessage(), 'danger');
            $this->dispatch('backup-toast', message: 'Gagal membersihkan backup lama.', type: 'error');
        }
    }

    public function downloadBackup(string $path): ?StreamedResponse
    {
        $this->authorize('admin');

        $diskName = $this->primaryDisk();
        if (! $this->isValidBackupPath($path) || ! Storage::disk($diskName)->exists($path)) {
            flash('File backup tidak ditemukan.', 'warning');
            $this->dispatch('backup-toast', message: 'File backup tidak ditemukan.', type: 'error');

            return null;
        }

        activity('BACKUP')
            ->causedBy(auth()->user())
            ->log('Mengunduh file backup: '.basename($path));

        return Storage::disk($diskName)->download($path, basename($path));
    }

    public function deleteBackup(string $path): void
    {
        $this->authorize('admin');

        $diskName = $this->primaryDisk();
        if (! $this->isValidBackupPath($path) || ! Storage::disk($diskName)->exists($path)) {
            flash('File backup tidak ditemukan.', 'warning');
            $this->dispatch('backup-toast', message: 'File backup tidak ditemukan.', type: 'error');

            return;
        }

        try {
            Storage::disk($diskName)->delete($path);

            activity('BACKUP')
                ->causedBy(auth()->user())
                ->log('Menghapus file backup: '.basename($path));

            flash('File backup berhasil dihapus.', 'success');
            $this->dispatch('backup-toast', message: 'File backup berhasil dihapus.', type: 'success');
        } catch (\Throwable $e) {
            flash('Gagal menghapus file backup: '.$e->getMessage(), 'danger');
            $this->dispatch('backup-toast', message: 'Gagal menghapus file backup.', type: 'error');
        }
    }

    public function render(): View
    {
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
                    'last_modified' => $lastModified,
                ];
            })
            ->sortByDesc(fn (array $item): int => $item['last_modified']->getTimestamp())
            ->values();

        $totalBytes = (int) $files->sum('size_bytes');
        $latestBackup = $files->first();

        return view('livewire.admin.backup-manager-index', [
            'files' => $files,
            'diskName' => $diskName,
            'backupFolder' => $backupFolder,
            'totalCount' => $files->count(),
            'totalSizeHuman' => $this->formatBytes($totalBytes),
            'latestBackupAt' => $latestBackup ? $latestBackup['last_modified'] : null,
        ])->title('Backup Sistem');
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
