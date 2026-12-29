<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Penunjang;

use App\Http\Controllers\Controller;
use App\Models\FileUploadPasien;
use App\Models\Kunjungan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class FileUploadPasienRiltController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->input('search', ''));
        $filterLabel = trim((string) $request->input('label', ''));
        $filterType = trim((string) $request->input('type', ''));

        $items = FileUploadPasien::query()
            ->when($search !== '', function ($q) use ($search): void {
                $like = '%'.$search.'%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('namapasien', 'like', $like)
                        ->orWhere('norm', 'like', $like)
                        ->orWhere('kodekunjungan', 'like', $like)
                        ->orWhere('kodebooking', 'like', $like)
                        ->orWhere('nama', 'like', $like)
                        ->orWhere('label', 'like', $like);
                });
            })
            ->when($filterLabel !== '', fn ($q) => $q->where('label', $filterLabel))
            ->when($filterType === 'pdf', fn ($q) => $q->where('type', 'pdf'))
            ->when($filterType === 'image', fn ($q) => $q->whereIn('type', ['jpg', 'jpeg', 'png', 'webp']))
            ->when($filterType === 'other', fn ($q) => $q->whereNotIn('type', ['pdf', 'jpg', 'jpeg', 'png', 'webp']))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString()
            ->through(function (FileUploadPasien $item): array {
                $resolvedUrl = $this->resolvePublicUrl($item->fileurl);
                $ext = strtolower((string) ($item->type ?? ''));

                return [
                    'id' => $item->id,
                    'kunjungan_id' => $item->kunjungan_id,
                    'kodekunjungan' => $item->kodekunjungan,
                    'kodebooking' => $item->kodebooking,
                    'antrian_id' => $item->antrian_id,
                    'norm' => $item->norm,
                    'namapasien' => $item->namapasien,
                    'nama' => $item->nama,
                    'label' => $item->label,
                    'type' => $ext,
                    'fileurl' => $item->fileurl,
                    'resolved_file_url' => $resolvedUrl,
                    'is_image' => in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true),
                    'is_pdf' => $ext === 'pdf',
                    'created_at' => $item->created_at?->format('Y-m-d H:i'),
                ];
            });

        $labels = FileUploadPasien::query()
            ->whereNotNull('label')
            ->where('label', '!=', '')
            ->distinct()
            ->orderBy('label')
            ->pluck('label')
            ->values();

        return Inertia::render('penunjang/FileUploadPasienIndex', [
            'items' => $items,
            'labels' => $labels,
            'filters' => [
                'search' => $search,
                'label' => $filterLabel,
                'type' => $filterType,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->saveRecord($request, null);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        return $this->saveRecord($request, $id);
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = FileUploadPasien::findOrFail($id);
        if ($item->fileurl && ! Str::startsWith($item->fileurl, ['http://', 'https://'])) {
            Storage::disk('public')->delete($item->fileurl);
        }
        $item->delete();

        return redirect()->back()->with('success', 'Berkas pasien berhasil dihapus.');
    }

    public function cariKunjungan(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        if ($q === '') {
            return response()->json(['items' => []]);
        }

        $like = '%'.$q.'%';
        $items = Kunjungan::with(['units:kode,nama', 'antrian:id,kunjungan_id,kodebooking'])
            ->where(function ($query) use ($like): void {
                $query->where('norm', 'like', $like)
                    ->orWhere('nama', 'like', $like)
                    ->orWhere('kode', 'like', $like);
            })
            ->orderByDesc('tgl_masuk')
            ->limit(10)
            ->get(['id', 'kode', 'norm', 'nama', 'unit', 'tgl_masuk'])
            ->map(fn (Kunjungan $k): array => [
                'id' => $k->id,
                'kode' => $k->kode,
                'norm' => $k->norm,
                'nama' => $k->nama,
                'unit_nama' => $k->units?->nama ?? $k->unit,
                'tgl_masuk' => $k->tgl_masuk ? (string) $k->tgl_masuk : null,
                'antrian_id' => $k->antrian?->id,
                'kodebooking' => $k->antrian?->kodebooking ?? $k->kode,
            ]);

        return response()->json(['items' => $items]);
    }

    private function saveRecord(Request $request, ?int $id): RedirectResponse
    {
        $validated = $request->validate([
            'kunjungan_id' => ['nullable', 'integer'],
            'kodekunjungan' => ['nullable', 'string', 'max:100'],
            'kodebooking' => ['nullable', 'string', 'max:100'],
            'antrian_id' => ['nullable', 'integer'],
            'norm' => ['nullable', 'string', 'max:50'],
            'namapasien' => ['required', 'string', 'max:255'],
            'nama' => ['required', 'string', 'max:255'],
            'label' => ['nullable', 'string', 'max:100'],
            'file' => [
                $id ? 'nullable' : 'required',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp,doc,docx',
                'max:10240',
            ],
        ], [
            'namapasien.required' => 'Nama pasien wajib diisi.',
            'nama.required' => 'Nama berkas wajib diisi.',
            'file.required' => 'File berkas wajib dipilih.',
            'file.mimes' => 'Format file harus PDF, JPG, JPEG, PNG, WEBP, DOC, atau DOCX.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $item = $id ? FileUploadPasien::findOrFail($id) : null;
        $fileUrl = (string) ($item?->fileurl ?? '');
        $fileType = null;

        if ($request->hasFile('file')) {
            $uploaded = $request->file('file');
            $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'doc', 'docx'];
            $detectedExt = strtolower((string) ($uploaded->guessExtension() ?: $uploaded->getClientOriginalExtension()));
            if ($detectedExt === 'jpeg') {
                $detectedExt = 'jpg';
            }
            $ext = in_array($detectedExt, $allowedExtensions, true)
                ? $detectedExt
                : strtolower((string) $uploaded->getClientOriginalExtension());
            $safeName = Str::slug(pathinfo($validated['nama'], PATHINFO_FILENAME)) ?: 'berkas';
            $filename = now()->format('YmdHis').'_'.Str::random(12).'_'.$safeName.'.'.$ext;
            $storedPath = $uploaded->storeAs('file-upload-pasien', $filename, 'public');

            if ($item && $fileUrl !== '' && ! Str::startsWith($fileUrl, ['http://', 'https://'])) {
                Storage::disk('public')->delete($fileUrl);
            }

            $fileUrl = $storedPath;
            $fileType = $ext;
        }

        $payload = [
            'kunjungan_id' => $validated['kunjungan_id'] ?? null,
            'kodekunjungan' => ($validated['kodekunjungan'] ?? '') !== '' ? $validated['kodekunjungan'] : null,
            'kodebooking' => ($validated['kodebooking'] ?? '') !== '' ? $validated['kodebooking'] : null,
            'antrian_id' => $validated['antrian_id'] ?? null,
            'norm' => ($validated['norm'] ?? '') !== '' ? $validated['norm'] : null,
            'namapasien' => $validated['namapasien'],
            'nama' => $validated['nama'],
            'label' => ($validated['label'] ?? '') !== '' ? $validated['label'] : null,
            'fileurl' => $fileUrl,
        ];

        if ($fileType !== null) {
            $payload['type'] = $fileType;
        }

        if ($item) {
            $item->update($payload);
            $msg = 'Berkas pasien berhasil diperbarui.';
        } else {
            $payload['type'] = $fileType ?? 'file';
            FileUploadPasien::create($payload);
            $msg = 'Berkas pasien berhasil diunggah.';
        }

        return redirect()->back()->with('success', $msg);
    }

    private function resolvePublicUrl(?string $fileurl): ?string
    {
        $raw = trim((string) $fileurl);
        if ($raw === '') {
            return null;
        }

        if (Str::startsWith($raw, ['http://', 'https://'])) {
            return $raw;
        }

        return asset('storage/'.ltrim($raw, '/'));
    }
}
