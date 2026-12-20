<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LogViewerController extends Controller
{
    private const TAIL_BYTES = 524288; // 512 KB

    private const MAX_ENTRIES = 300;

    private const MAX_DOWNLOAD_BYTES = 104857600; // 100 MB

    private const LEVELS = ['emergency', 'alert', 'critical', 'error', 'warning', 'notice', 'info', 'debug'];

    public function index(Request $request): Response
    {
        $files = $this->listFiles();
        $selected = (string) $request->query('file', '');
        if ($selected === '' || ! $files->contains('name', $selected)) {
            $selected = (string) ($files->first()['name'] ?? '');
        }
        $level = strtolower((string) $request->query('level', ''));
        $level = in_array($level, self::LEVELS, true) ? $level : '';
        $search = mb_substr(trim((string) $request->query('search', '')), 0, 200);

        $entries = [];
        $truncated = false;
        if ($selected !== '') {
            [$entries, $truncated] = $this->tail($this->path($selected), $level, $search);
        }

        return Inertia::render('admin/LogViewerIndex', [
            'files' => $files->values(),
            'selected' => $selected,
            'entries' => $entries,
            'truncated' => $truncated,
            'levels' => self::LEVELS,
            'filters' => ['level' => $level, 'search' => $search],
            'tailKb' => intdiv(self::TAIL_BYTES, 1024),
        ]);
    }

    public function download(Request $request): BinaryFileResponse
    {
        $name = (string) $request->query('file', '');
        abort_unless($this->validName($name), 404);
        $path = $this->path($name);
        abort_unless(is_file($path), 404);
        abort_if(filesize($path) > self::MAX_DOWNLOAD_BYTES, 413, 'Berkas log terlalu besar untuk diunduh.');

        activity('Log Viewer')->causedBy($request->user())->withProperties(['file' => $name])->log('Mengunduh berkas log');

        return response()->download($path, $name);
    }

    private function validName(string $name): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]{0,100}\.log$/', $name);
    }

    private function path(string $name): string
    {
        return storage_path('logs'.DIRECTORY_SEPARATOR.$name);
    }

    /** @return Collection<int, array{name:string,size:int,modified:string}> */
    private function listFiles()
    {
        $dir = storage_path('logs');
        $rows = [];
        foreach (is_dir($dir) ? (scandir($dir) ?: []) : [] as $f) {
            if (! $this->validName($f) || ! is_file($dir.DIRECTORY_SEPARATOR.$f) || is_link($dir.DIRECTORY_SEPARATOR.$f)) {
                continue;
            }
            $rows[] = ['name' => $f, 'size' => (int) filesize($dir.DIRECTORY_SEPARATOR.$f), 'mtime' => (int) filemtime($dir.DIRECTORY_SEPARATOR.$f)];
        }

        return collect($rows)->sortByDesc('mtime')->map(fn ($r) => [
            'name' => $r['name'], 'size' => $r['size'], 'modified' => date('d/m/Y H:i:s', $r['mtime']),
        ])->values();
    }

    /** @return array{0: array<int, array<string, mixed>>, 1: bool} */
    private function tail(string $path, string $level, string $search): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            return [[], false];
        }
        $size = (int) filesize($path);
        $fh = fopen($path, 'rb');
        if (! $fh) {
            return [[], false];
        }
        $partial = $size > self::TAIL_BYTES;
        if ($partial) {
            fseek($fh, $size - self::TAIL_BYTES);
        }
        $raw = (string) stream_get_contents($fh, self::TAIL_BYTES);
        fclose($fh);
        $raw = mb_convert_encoding($raw, 'UTF-8', 'UTF-8');

        $parts = preg_split('/^(?=\[\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2})/m', $raw) ?: [];
        if ($partial) {
            array_shift($parts); // potongan entri pertama yang tidak utuh
        }

        $entries = [];
        foreach (array_reverse($parts) as $chunk) {
            $chunk = rtrim($chunk);
            if ($chunk === '') {
                continue;
            }
            $lvl = 'other';
            $date = '';
            if (preg_match('/^\[([^\]]+)\]\s+[\w.-]+\.([A-Za-z]+):/', $chunk, $m)) {
                $date = $m[1];
                $lvl = strtolower($m[2]);
            }
            if ($level !== '' && $lvl !== $level) {
                continue;
            }
            if ($search !== '' && stripos($chunk, $search) === false) {
                continue;
            }
            $entries[] = ['date' => $date, 'level' => $lvl, 'text' => mb_substr($chunk, 0, 6000)];
            if (count($entries) >= self::MAX_ENTRIES) {
                break;
            }
        }

        return [$entries, $partial];
    }
}
