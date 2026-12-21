<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Penunjang;

use App\Exports\HasilExport;
use App\Http\Controllers\Controller;
use App\Imports\HasilImport;
use App\Models\HasilLaboratorium;
use App\Models\HasilPenunjang;
use App\Models\HasilRadiologi;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HasilPenunjangRiltController extends Controller
{
    /**
     * @var array<string, array{
     *     model: class-string,
     *     folder: string,
     *     prefix: string,
     *     label: string,
     *     title: string,
     *     exportSlug: string,
     *     basePath: string
     * }>
     */
    private const TYPES = [
        'laboratorium' => [
            'model' => HasilLaboratorium::class,
            'folder' => 'laboratorium',
            'prefix' => 'LAB',
            'label' => 'Hasil Laboratorium',
            'title' => 'Hasil Laboratorium',
            'exportSlug' => 'hasil_laboratorium',
            'basePath' => '/rilt/laboratorium',
        ],
        'radiologi' => [
            'model' => HasilRadiologi::class,
            'folder' => 'radiologi',
            'prefix' => 'RAD',
            'label' => 'Hasil Radiologi',
            'title' => 'Hasil Radiologi',
            'exportSlug' => 'hasil_radiologi',
            'basePath' => '/rilt/radiologi',
        ],
        'penunjang-lainnya' => [
            'model' => HasilPenunjang::class,
            'folder' => 'penunjang',
            'prefix' => 'FILE',
            'label' => 'Hasil Penunjang',
            'title' => 'Penunjang Lainnya',
            'exportSlug' => 'hasil_penunjang',
            'basePath' => '/rilt/penunjang-lainnya',
        ],
    ];

    public function index(Request $request, string $type): Response
    {
        $cfg = $this->resolveType($type);
        $modelClass = $cfg['model'];

        $search = trim((string) $request->input('search', ''));
        $filterTanggal = trim((string) $request->input('tanggal', ''));
        $allowedSorts = ['tanggal', 'norm', 'nama', 'pemeriksaan', 'pic', 'id'];
        $sortBy = in_array($request->input('sort'), $allowedSorts, true) ? (string) $request->input('sort') : 'tanggal';
        $sortDirection = $request->input('direction') === 'asc' ? 'asc' : 'desc';

        $items = $modelClass::query()
            ->when($search !== '', function ($q) use ($search): void {
                $like = '%'.$search.'%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('norm', 'like', $like)
                        ->orWhere('nama', 'like', $like)
                        ->orWhere('nik', 'like', $like)
                        ->orWhere('nomorkartu', 'like', $like)
                        ->orWhere('pemeriksaan', 'like', $like)
                        ->orWhere('hasil', 'like', $like)
                        ->orWhere('pic', 'like', $like);
                });
            })
            ->when($filterTanggal !== '', function ($q) use ($filterTanggal): void {
                $q->whereDate('tanggal', $filterTanggal);
            })
            ->orderBy($sortBy, $sortDirection)
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString()
            ->through(function ($item) use ($cfg, $request): array {
                $resolvedUrl = $this->resolveFileUrl($item, $cfg['folder'], $request);

                return [
                    'id' => $item->id,
                    'norm' => $item->norm,
                    'nama' => $item->nama,
                    'nik' => $item->nik,
                    'nomorkartu' => $item->nomorkartu,
                    'tanggal' => $item->tanggal ? Carbon::parse($item->tanggal)->format('Y-m-d') : null,
                    'pemeriksaan' => $item->pemeriksaan,
                    'hasil' => $item->hasil,
                    'filename' => $item->filename,
                    'fileurl' => $item->fileurl,
                    'resolved_file_url' => $resolvedUrl,
                    'is_image' => $this->isImageFile($item->filename, $resolvedUrl),
                    'pic' => $item->pic,
                ];
            });

        return Inertia::render('penunjang/HasilPenunjangIndex', [
            'items' => $items,
            'config' => [
                'type' => $type,
                'title' => $cfg['title'],
                'label' => $cfg['label'],
                'basePath' => $cfg['basePath'],
            ],
            'filters' => [
                'search' => $search,
                'tanggal' => $filterTanggal,
                'sort' => $sortBy,
                'direction' => $sortDirection,
            ],
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        return $this->saveRecord($request, $type, null);
    }

    public function update(Request $request, int $id, string $type): RedirectResponse
    {
        return $this->saveRecord($request, $type, $id);
    }

    public function destroy(int $id, string $type): RedirectResponse
    {
        $cfg = $this->resolveType($type);
        $modelClass = $cfg['model'];

        $record = $modelClass::findOrFail($id);
        $nama = $record->nama;
        $record->delete();

        return redirect()->back()->with('success', 'Data '.strtolower($cfg['label']).' '.$nama.' berhasil dihapus.');
    }

    public function cariPasien(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->input('q', ''));
        if ($keyword === '') {
            return response()->json(['items' => []]);
        }

        $exact = Pasien::where('norm', $keyword)
            ->first(['id', 'norm', 'nama', 'nik', 'nomorkartu']);

        if ($exact) {
            return response()->json(['items' => [$exact], 'exact' => true]);
        }

        $items = Pasien::where('norm', 'like', '%'.$keyword.'%')
            ->orWhere('nama', 'like', '%'.$keyword.'%')
            ->orWhere('nik', 'like', '%'.$keyword.'%')
            ->orWhere('nomorkartu', 'like', '%'.$keyword.'%')
            ->limit(10)
            ->get(['id', 'norm', 'nama', 'nik', 'nomorkartu']);

        return response()->json(['items' => $items, 'exact' => false]);
    }

    public function export(string $type): BinaryFileResponse|RedirectResponse
    {
        $cfg = $this->resolveType($type);

        try {
            $time = now()->format('Y-m-d');

            return Excel::download(
                new HasilExport($cfg['model']),
                $cfg['exportSlug'].'_backup_'.$time.'.xlsx'
            );
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal export: '.$th->getMessage());
        }
    }

    public function import(Request $request, string $type): RedirectResponse
    {
        $cfg = $this->resolveType($type);

        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ], [
            'file.required' => 'File Excel wajib dipilih.',
            'file.mimes' => 'Format file harus xlsx, xls, atau csv.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        try {
            Excel::import(new HasilImport($cfg['model']), $request->file('file')->getRealPath());

            return redirect()->back()->with('success', 'Import '.strtolower($cfg['label']).' berhasil.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal import: '.$th->getMessage());
        }
    }

    private function saveRecord(Request $request, string $type, ?int $id): RedirectResponse
    {
        $cfg = $this->resolveType($type);
        $modelClass = $cfg['model'];

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'norm' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'max:50'],
            'nomorkartu' => ['nullable', 'string', 'max:50'],
            'pemeriksaan' => ['required', 'string'],
            'hasil' => ['required', 'string'],
            'file' => ['nullable', 'file', 'max:10240'],
        ], [
            'tanggal.required' => 'Tanggal pemeriksaan wajib diisi.',
            'norm.required' => 'No RM pasien wajib diisi.',
            'nama.required' => 'Nama pasien wajib diisi.',
            'pemeriksaan.required' => 'Nama pemeriksaan wajib diisi.',
            'hasil.required' => 'Hasil pemeriksaan wajib diisi.',
        ]);

        $record = $id ? $modelClass::findOrFail($id) : null;
        $filename = $record?->filename ?? '';
        $fileurl = $record?->fileurl ?? '';

        if ($request->hasFile('file')) {
            $uploaded = $request->file('file');
            $safeNama = str_replace(['/', '\\', '?', '#', '%'], '_', (string) $validated['nama']);
            $ext = $uploaded->getClientOriginalExtension();
            $filename = $validated['norm'].'_'.$safeNama.'_'.$cfg['prefix'].'_'.$validated['tanggal'].now()->format('dmY_His').($ext ? '.'.$ext : '');
            $uploaded->storeAs($cfg['folder'], $filename, 'public');
            $fileurl = asset('storage/'.$cfg['folder'].'/'.rawurlencode($filename));
        }

        $payload = [
            'nama' => $validated['nama'],
            'norm' => $validated['norm'],
            'nik' => ($validated['nik'] ?? '') !== '' ? $validated['nik'] : null,
            'nomorkartu' => ($validated['nomorkartu'] ?? '') !== '' ? $validated['nomorkartu'] : null,
            'tanggal' => $validated['tanggal'],
            'filename' => $filename,
            'fileurl' => $fileurl,
            'pemeriksaan' => $validated['pemeriksaan'],
            'hasil' => $validated['hasil'],
            'user' => Auth::id(),
            'pic' => Auth::user()?->name,
        ];

        if ($record) {
            $record->update($payload);
        } else {
            $record = $modelClass::create($payload);
        }

        return redirect()->back()->with('success', 'Data '.strtolower($cfg['label']).' '.$record->nama.' berhasil disimpan.');
    }

    /**
     * @return array{
     *     model: class-string,
     *     folder: string,
     *     prefix: string,
     *     label: string,
     *     title: string,
     *     exportSlug: string,
     *     basePath: string
     * }
     */
    private function resolveType(string $type): array
    {
        if (! isset(self::TYPES[$type])) {
            abort(404);
        }

        return self::TYPES[$type];
    }

    private function resolveFileUrl(object $item, string $folder, Request $request): ?string
    {
        $filename = ltrim(trim((string) ($item->filename ?? '')), '/');
        $rawFileUrl = trim((string) ($item->fileurl ?? ''));

        if ($filename !== '' && Storage::disk('public')->exists($folder.'/'.$filename)) {
            return asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        if ($filename !== '' && Storage::disk('public')->exists('public/'.$folder.'/'.$filename)) {
            return asset('storage/public/'.$folder.'/'.rawurlencode($filename));
        }

        if ($rawFileUrl !== '') {
            $normalizedUrl = str_replace(['/public/storage/', ' '], ['/storage/', '%20'], $rawFileUrl);
            $parsed = parse_url($normalizedUrl);
            $reqHost = preg_replace('/^www\./i', '', (string) $request->getHost());
            $urlHost = preg_replace('/^www\./i', '', (string) ($parsed['host'] ?? ''));

            if ($urlHost !== '' && strcasecmp($reqHost, $urlHost) === 0) {
                $path = $parsed['path'] ?? '';
                $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';

                return $request->getSchemeAndHttpHost().$path.$query;
            }

            return $normalizedUrl;
        }

        if ($filename !== '') {
            return asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        return null;
    }

    private function isImageFile(?string $filename, ?string $url): bool
    {
        $source = (string) ($filename ?: parse_url((string) $url, PHP_URL_PATH));
        $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true);
    }
}
