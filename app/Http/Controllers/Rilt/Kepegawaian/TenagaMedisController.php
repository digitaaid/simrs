<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Kepegawaian;

use App\Exports\DokterExport;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PractitionerController;
use App\Imports\DokterImport;
use App\Models\Apoteker;
use App\Models\Dokter;
use App\Models\Perawat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TenagaMedisController extends Controller
{
    private const SORTABLE = ['kode', 'nama', 'kodejkn', 'nik', 'idpractitioner', 'status', 'updated_at'];

    /**
     * Tampilkan halaman master Dokter.
     */
    public function dokter(Request $request): Response
    {
        return $this->renderList($request, Dokter::class, 'kepegawaian/DokterIndex', ['kode', 'nama', 'kodejkn', 'nik', 'idpractitioner', 'sip', 'title', 'gender', 'status']);
    }

    /**
     * Simpan atau perbarui data Dokter.
     */
    public function saveDokter(Request $request): RedirectResponse
    {
        return $this->saveModel($request, Dokter::class, 'dokters', 'Dokter', hasKodeJkn: true, licenseField: 'sip');
    }

    /**
     * Ubah status aktif/nonaktif Dokter.
     */
    public function toggleDokterStatus(Request $request, Dokter $dokter): RedirectResponse
    {
        return $this->toggleModelStatus($request, $dokter, 'Dokter');
    }

    /**
     * Hapus data Dokter.
     */
    public function destroyDokter(Dokter $dokter): RedirectResponse
    {
        $nama = $dokter->nama;
        $dokter->delete();

        return back()->with('success', "Data dokter {$nama} berhasil dihapus.");
    }

    /**
     * Sinkronisasi SatuSehat untuk satu atau semua Dokter.
     */
    public function syncDokterSatuSehat(Request $request): RedirectResponse
    {
        return $this->syncModelSatuSehat($request, Dokter::class, 'dokter');
    }

    /**
     * Import data Dokter dari Excel (.xlsx).
     */
    public function importDokter(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'mimes:xlsx', 'max:10240'],
        ], [
            'file.required' => 'File Excel wajib dipilih.',
            'file.mimes' => 'Format file harus .xlsx.',
        ]);

        Excel::import(new DokterImport, $request->file('file')->getRealPath());

        return back()->with('success', 'Import data dokter berhasil.');
    }

    /**
     * Export data Dokter ke Excel (.xlsx).
     */
    public function exportDokter(): BinaryFileResponse
    {
        return Excel::download(new DokterExport, 'dokter_backup_'.now()->format('Y-m-d').'.xlsx');
    }

    /**
     * Tampilkan halaman master Perawat.
     */
    public function perawat(Request $request): Response
    {
        return $this->renderList($request, Perawat::class, 'kepegawaian/PerawatIndex', ['kode', 'nama', 'nik', 'idpractitioner', 'title', 'gender', 'status']);
    }

    /**
     * Simpan atau perbarui data Perawat.
     */
    public function savePerawat(Request $request): RedirectResponse
    {
        return $this->saveModel($request, Perawat::class, 'perawats', 'Perawat');
    }

    /**
     * Ubah status aktif/nonaktif Perawat.
     */
    public function togglePerawatStatus(Request $request, Perawat $perawat): RedirectResponse
    {
        return $this->toggleModelStatus($request, $perawat, 'Perawat');
    }

    /**
     * Hapus data Perawat.
     */
    public function destroyPerawat(Perawat $perawat): RedirectResponse
    {
        $nama = $perawat->nama;
        $perawat->delete();

        return back()->with('success', "Data perawat {$nama} berhasil dihapus.");
    }

    /**
     * Sinkronisasi SatuSehat untuk satu atau semua Perawat.
     */
    public function syncPerawatSatuSehat(Request $request): RedirectResponse
    {
        return $this->syncModelSatuSehat($request, Perawat::class, 'perawat');
    }

    /**
     * Tampilkan halaman master Apoteker.
     */
    public function apoteker(Request $request): Response
    {
        return $this->renderList($request, Apoteker::class, 'kepegawaian/ApotekerIndex', ['kode', 'nama', 'nik', 'idpractitioner', 'sipa', 'title', 'gender', 'status']);
    }

    /**
     * Simpan atau perbarui data Apoteker.
     */
    public function saveApoteker(Request $request): RedirectResponse
    {
        return $this->saveModel($request, Apoteker::class, 'apotekers', 'Apoteker', licenseField: 'sipa');
    }

    /**
     * Ubah status aktif/nonaktif Apoteker.
     */
    public function toggleApotekerStatus(Request $request, Apoteker $apoteker): RedirectResponse
    {
        return $this->toggleModelStatus($request, $apoteker, 'Apoteker');
    }

    /**
     * Hapus data Apoteker.
     */
    public function destroyApoteker(Apoteker $apoteker): RedirectResponse
    {
        $nama = $apoteker->nama;
        $apoteker->delete();

        return back()->with('success', "Data apoteker {$nama} berhasil dihapus.");
    }

    /**
     * Sinkronisasi SatuSehat untuk satu atau semua Apoteker.
     */
    public function syncApotekerSatuSehat(Request $request): RedirectResponse
    {
        return $this->syncModelSatuSehat($request, Apoteker::class, 'apoteker');
    }

    /**
     * Lookup ID Practitioner SatuSehat berdasarkan NIK untuk isian modal.
     */
    public function lookupPractitioner(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nik' => ['required', 'string', 'max:20'],
        ]);

        try {
            $result = $this->fetchPractitionerByNik(trim($data['nik']));
            if (! $result['found']) {
                return response()->json([
                    'ok' => false,
                    'message' => $result['message'],
                ], $result['ok'] ? 404 : 422);
            }

            $resource = $result['resource'];

            return response()->json([
                'ok' => true,
                'idpractitioner' => $result['id'],
                'nama' => $resource->name[0]->text ?? null,
                'gender' => isset($resource->gender) ? ($resource->gender === 'female' ? 'P' : 'L') : null,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'ok' => false,
                'message' => 'Gagal menghubungi SatuSehat: '.$th->getMessage(),
            ], 500);
        }
    }

    /**
     * Helper seragam untuk menampilkan daftar tenaga medis dengan filter, sort, dan pagination.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<int, string>  $fields
     */
    private function renderList(Request $request, string $modelClass, string $component, array $fields): Response
    {
        $search = trim((string) $request->query('search', ''));
        $filterStatus = (string) $request->query('status', '');
        $filterSatuSehat = (string) $request->query('satusehat', '');
        $sortBy = in_array($request->query('sort'), self::SORTABLE, true) ? (string) $request->query('sort') : 'nama';
        $sortDirection = $request->query('direction') === 'desc' ? 'desc' : 'asc';
        $perPage = min(max((int) $request->query('per_page', 15), 10), 100);

        $rows = $modelClass::query()
            ->when($search !== '', function ($q) use ($search, $fields) {
                $q->where(function ($sub) use ($search, $fields) {
                    foreach (['nama', 'kode', 'kodejkn', 'nik', 'idpractitioner', 'title', 'sip', 'sipa'] as $col) {
                        if (in_array($col, $fields, true)) {
                            $sub->orWhere($col, 'like', "%{$search}%");
                        }
                    }
                });
            })
            ->when($filterStatus !== '', fn ($q) => $q->where('status', (int) $filterStatus))
            ->when($filterSatuSehat === 'synced', fn ($q) => $q->whereNotNull('idpractitioner')->where('idpractitioner', '!=', ''))
            ->when($filterSatuSehat === 'unsynced', function ($q) {
                $q->where(fn ($sub) => $sub->whereNull('idpractitioner')->orWhere('idpractitioner', ''));
            })
            ->orderBy($sortBy, $sortDirection)
            ->paginate($perPage)
            ->withQueryString()
            ->through(function (Model $item) use ($fields) {
                $row = ['id' => $item->getKey()];
                foreach ($fields as $field) {
                    $row[$field] = $field === 'status' ? (int) $item->getAttribute($field) : $item->getAttribute($field);
                }
                $row['updated_at'] = $item->getAttribute('updated_at')?->format('Y-m-d H:i:s');

                return $row;
            });

        return Inertia::render($component, [
            'rows' => $rows,
            'filters' => [
                'search' => $search,
                'status' => $filterStatus,
                'satusehat' => $filterSatuSehat,
                'sort' => $sortBy,
                'direction' => $sortDirection,
                'per_page' => $perPage,
            ],
        ]);
    }

    /**
     * Helper seragam untuk menyimpan/memperbarui data tenaga medis.
     *
     * @param  class-string<Model>  $modelClass
     */
    private function saveModel(
        Request $request,
        string $modelClass,
        string $table,
        string $label,
        bool $hasKodeJkn = false,
        ?string $licenseField = null,
    ): RedirectResponse {
        $id = $request->input('id') ? (int) $request->input('id') : null;

        $rules = [
            'id' => ['nullable', 'integer', "exists:{$table},id"],
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['required', 'string', 'max:50', Rule::unique($table, 'kode')->ignore($id)],
            'nik' => ['nullable', 'string', 'max:20'],
            'idpractitioner' => ['nullable', 'string', 'max:100'],
            'title' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:L,P'],
            'status' => ['nullable', 'in:0,1'],
        ];

        if ($hasKodeJkn) {
            $rules['kodejkn'] = ['nullable', 'string', 'max:50'];
        }
        if ($licenseField !== null) {
            $rules[$licenseField] = ['nullable', 'string', 'max:100'];
        }

        $data = $request->validate($rules);
        $actor = $request->user();

        /** @var Model $record */
        $record = $id ? $modelClass::findOrFail($id) : new $modelClass;
        $record->setAttribute('kode', trim($data['kode']));
        $record->setAttribute('nama', trim($data['nama']));
        $record->setAttribute('nik', ! empty($data['nik']) ? trim((string) $data['nik']) : null);
        $record->setAttribute('idpractitioner', ! empty($data['idpractitioner']) ? trim((string) $data['idpractitioner']) : null);
        $record->setAttribute('title', ! empty($data['title']) ? trim((string) $data['title']) : null);
        $record->setAttribute('gender', $data['gender']);
        $record->setAttribute('status', $id ? (int) ($data['status'] ?? 1) : 1);
        $record->setAttribute('user', (string) $actor->id);
        $record->setAttribute('pic', $actor->name);

        if ($hasKodeJkn) {
            $record->setAttribute('kodejkn', ! empty($data['kodejkn']) ? trim((string) $data['kodejkn']) : null);
        }
        if ($licenseField !== null) {
            $record->setAttribute($licenseField, ! empty($data[$licenseField]) ? trim((string) $data[$licenseField]) : null);
        }

        $record->save();

        return back()->with('success', "Data {$label} {$record->getAttribute('nama')} berhasil disimpan.");
    }

    /**
     * Helper seragam untuk mengubah status aktif/nonaktif tenaga medis.
     */
    private function toggleModelStatus(Request $request, Model $record, string $label): RedirectResponse
    {
        $actor = $request->user();
        $nextStatus = $record->getAttribute('status') ? 0 : 1;
        $record->setAttribute('status', $nextStatus);
        $record->setAttribute('user', (string) $actor->id);
        $record->setAttribute('pic', $actor->name);
        $record->save();

        $statusLabel = $nextStatus ? 'Aktif' : 'Nonaktif';

        return back()->with('success', "Status {$label} {$record->getAttribute('nama')} diubah menjadi {$statusLabel}.");
    }

    /**
     * Helper seragam untuk sinkronisasi SatuSehat (satuan atau massal).
     *
     * @param  class-string<Model>  $modelClass
     */
    private function syncModelSatuSehat(Request $request, string $modelClass, string $label): RedirectResponse
    {
        $actor = $request->user();
        $id = $request->input('id') ? (int) $request->input('id') : null;

        if ($id !== null) {
            $record = $modelClass::findOrFail($id);
            $nik = trim((string) $record->getAttribute('nik'));
            if ($nik === '') {
                return back()->with('error', "NIK {$label} {$record->getAttribute('nama')} belum diisi.");
            }

            try {
                $result = $this->fetchPractitionerByNik($nik);
                if ($result['found']) {
                    $record->update([
                        'idpractitioner' => $result['id'],
                        'user' => (string) $actor->id,
                        'pic' => $actor->name,
                    ]);

                    return back()->with('success', ucfirst($label)." {$record->getAttribute('nama')} berhasil disinkronkan SatuSehat (ID: {$result['id']}).");
                }

                return back()->with($result['ok'] ? 'warning' : 'error', $result['message']);
            } catch (\Throwable $th) {
                return back()->with('error', 'Gagal sinkronisasi SatuSehat: '.$th->getMessage());
            }
        }

        $records = $modelClass::query()
            ->whereNotNull('nik')
            ->where('nik', '!=', '')
            ->where(fn ($q) => $q->whereNull('idpractitioner')->orWhere('idpractitioner', ''))
            ->get();

        if ($records->isEmpty()) {
            return back()->with('info', "Semua {$label} yang memiliki NIK sudah tersinkronisasi dengan SatuSehat.");
        }

        $synced = 0;
        $notFound = 0;
        $failed = 0;

        foreach ($records as $record) {
            try {
                $result = $this->fetchPractitionerByNik(trim((string) $record->getAttribute('nik')));
                if ($result['found']) {
                    $record->update([
                        'idpractitioner' => $result['id'],
                        'user' => (string) $actor->id,
                        'pic' => $actor->name,
                    ]);
                    $synced++;
                } elseif ($result['ok']) {
                    $notFound++;
                } else {
                    $failed++;
                }
            } catch (\Throwable) {
                $failed++;
            }
        }

        $flashType = $synced > 0 ? 'success' : ($notFound > 0 && $failed === 0 ? 'warning' : 'error');

        return back()->with($flashType, "Sinkronisasi SatuSehat selesai: {$synced} berhasil, {$notFound} tidak ditemukan, {$failed} gagal.");
    }

    /**
     * Ambil dan normalisasi data Practitioner dari SatuSehat berdasarkan NIK.
     *
     * @return array{ok: bool, found: bool, id?: string, resource?: object|null, message?: string}
     */
    private function fetchPractitionerByNik(string $nik): array
    {
        $api = new PractitionerController;
        $res = $api->practitioner_by_nik(new Request(['nik' => $nik]));

        if (($res->metadata->code ?? 500) != 200) {
            return [
                'ok' => false,
                'found' => false,
                'message' => $res->metadata->message ?? 'Gagal menghubungi server SatuSehat.',
            ];
        }

        if (empty($res->response->entry)) {
            return [
                'ok' => true,
                'found' => false,
                'message' => 'Data Practitioner tidak ditemukan di SatuSehat.',
            ];
        }

        $resource = $res->response->entry[0]->resource ?? null;
        $practitionerId = $resource->id ?? null;

        if (! $practitionerId) {
            return [
                'ok' => true,
                'found' => false,
                'message' => 'ID Practitioner tidak tersedia pada response SatuSehat.',
            ];
        }

        return [
            'ok' => true,
            'found' => true,
            'id' => (string) $practitionerId,
            'resource' => $resource,
        ];
    }
}
