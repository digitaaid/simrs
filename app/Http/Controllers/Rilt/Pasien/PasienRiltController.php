<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Pasien;

use App\Exports\PasienExport;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SatuSehatController;
use App\Http\Controllers\VclaimController;
use App\Imports\PasienImport;
use App\Models\Pasien;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Laravolt\Indonesia\Models\Kabupaten;
use Laravolt\Indonesia\Models\Kecamatan;
use Laravolt\Indonesia\Models\Kelurahan;
use Laravolt\Indonesia\Models\Provinsi;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PasienRiltController extends Controller
{
    private const SORTABLE = ['norm', 'nama', 'nik', 'nomorkartu', 'tgl_lahir', 'updated_at'];

    private const PER_PAGE_OPTIONS = [15, 25, 50, 100];

    /**
     * Halaman daftar pasien dengan pencarian, filter, sort, dan pagination.
     */
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $sortBy = in_array($request->query('sort'), self::SORTABLE, true) ? (string) $request->query('sort') : 'norm';
        $sortDirection = $request->query('direction') === 'asc' ? 'asc' : 'desc';
        $status = (string) $request->query('status', 'all');
        $status = in_array($status, ['all', 'aktif', 'nonaktif', 'meninggal'], true) ? $status : 'all';
        $satusehat = (string) $request->query('satusehat', 'all');
        $satusehat = in_array($satusehat, ['all', 'synced', 'unsynced'], true) ? $satusehat : 'all';
        $perPageRaw = (int) $request->query('per_page', 15);
        $perPage = in_array($perPageRaw, self::PER_PAGE_OPTIONS, true) ? $perPageRaw : 15;

        $paginator = Pasien::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('norm', 'like', "%{$search}%")
                        ->orWhere('nomorkartu', 'like', "%{$search}%")
                        ->orWhere('nohp', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->when($status === 'aktif', fn ($q) => $q->where('status', 1)->where(fn ($sub) => $sub->whereNull('is_meninggal')->orWhere('is_meninggal', false)))
            ->when($status === 'nonaktif', fn ($q) => $q->where('status', '!=', 1)->where(fn ($sub) => $sub->whereNull('is_meninggal')->orWhere('is_meninggal', false)))
            ->when($status === 'meninggal', fn ($q) => $q->where('is_meninggal', true))
            ->when($satusehat === 'synced', fn ($q) => $q->whereNotNull('idpatient')->where('idpatient', '!=', ''))
            ->when($satusehat === 'unsynced', fn ($q) => $q->where(fn ($sub) => $sub->whereNull('idpatient')->orWhere('idpatient', '')))
            ->orderBy($sortBy, $sortDirection)
            ->paginate($perPage)
            ->withQueryString();

        $collection = $paginator->getCollection();
        $provMap = $this->resolveWilayahMap(Provinsi::class, $collection->pluck('provinsi_id')->all());
        $kabMap = $this->resolveWilayahMap(Kabupaten::class, $collection->pluck('kabupaten_id')->all());
        $kecMap = $this->resolveWilayahMap(Kecamatan::class, $collection->pluck('kecamatan_id')->all());
        $desaMap = $this->resolveWilayahMap(Kelurahan::class, $collection->pluck('desa_id')->all());

        $pasiens = $paginator->through(fn (Pasien $p) => [
            'id' => $p->id,
            'norm' => $p->norm,
            'nama' => $p->nama,
            'nik' => $p->nik,
            'nomorkartu' => $p->nomorkartu,
            'jenis_identitas' => $p->jenis_identitas ?? 'NIK',
            'no_paspor' => $p->no_paspor,
            'nik_ibu' => $p->nik_ibu,
            'idpatient' => $p->idpatient,
            'gender' => $p->gender ?? 'L',
            'bahasa' => $p->bahasa ?? 'id-ID',
            'status_pernikahan' => $p->status_pernikahan,
            'tempat_lahir' => $p->tempat_lahir,
            'tgl_lahir' => $p->tgl_lahir?->format('Y-m-d'),
            'multiple_birth' => (int) ($p->multiple_birth ?? 0),
            'nohp' => $p->nohp,
            'no_telp_rumah' => $p->no_telp_rumah,
            'email' => $p->email,
            'hakkelas' => $p->hakkelas,
            'jenispeserta' => $p->jenispeserta,
            'fktp' => $p->fktp,
            'provinsi_id' => $p->provinsi_id,
            'kabupaten_id' => $p->kabupaten_id,
            'kecamatan_id' => $p->kecamatan_id,
            'desa_id' => $p->desa_id,
            'provinsi_nama' => $p->provinsi_id ? ($provMap[$p->provinsi_id] ?? null) : null,
            'kabupaten_nama' => $p->kabupaten_id ? ($kabMap[$p->kabupaten_id] ?? null) : null,
            'kecamatan_nama' => $p->kecamatan_id ? ($kecMap[$p->kecamatan_id] ?? null) : null,
            'desa_nama' => $p->desa_id ? ($desaMap[$p->desa_id] ?? null) : null,
            'alamat' => $p->alamat,
            'rt' => $p->rt,
            'rw' => $p->rw,
            'kode_pos' => $p->kode_pos,
            'negara' => $p->negara ?? 'ID',
            'nama_ibu_kandung' => $p->nama_ibu_kandung,
            'nama_kontak' => $p->nama_kontak,
            'no_hp_kontak' => $p->no_hp_kontak,
            'hubungan_kontak' => $p->hubungan_kontak ?? 'C',
            'status' => (int) ($p->status ?? 1),
            'is_meninggal' => (bool) $p->is_meninggal,
            'tgl_meninggal' => $p->tgl_meninggal?->format('Y-m-d\TH:i'),
            'keterangan' => $p->keterangan,
            'pic' => $p->pic,
            'updated_at' => $p->updated_at?->format('Y-m-d H:i'),
        ]);

        return Inertia::render('pasien/PasienIndex', [
            'pasiens' => $pasiens,
            'provinsis' => Provinsi::orderBy('name')->get(['code', 'name']),
            'filters' => [
                'search' => $search,
                'sort' => $sortBy,
                'direction' => $sortDirection,
                'status' => $status,
                'satusehat' => $satusehat,
                'per_page' => $perPage,
            ],
        ]);
    }

    /**
     * Halaman tambah pasien baru.
     */
    public function create(): Response
    {
        return Inertia::render('pasien/PasienForm', [
            'pasien' => null,
            'provinsis' => Provinsi::orderBy('name')->get(['code', 'name']),
        ]);
    }

    /**
     * Halaman edit pasien berdasarkan No RM.
     */
    public function edit(string $norm): Response
    {
        $pasien = Pasien::where('norm', $norm)->firstOrFail();

        return Inertia::render('pasien/PasienForm', [
            'pasien' => [
                'id' => $pasien->id,
                'norm' => $pasien->norm,
                'nama' => $pasien->nama,
                'nomorkartu' => $pasien->nomorkartu ?? '',
                'nik' => $pasien->nik ?? '',
                'jenis_identitas' => $pasien->jenis_identitas ?? 'NIK',
                'no_paspor' => $pasien->no_paspor ?? '',
                'nik_ibu' => $pasien->nik_ibu ?? '',
                'idpatient' => $pasien->idpatient ?? '',
                'nohp' => $pasien->nohp ?? '',
                'no_telp_rumah' => $pasien->no_telp_rumah ?? '',
                'email' => $pasien->email ?? '',
                'gender' => $pasien->gender ?? 'L',
                'bahasa' => $pasien->bahasa ?? 'id-ID',
                'status_pernikahan' => $pasien->status_pernikahan ?? '',
                'tempat_lahir' => $pasien->tempat_lahir ?? '',
                'tgl_lahir' => $pasien->tgl_lahir?->format('Y-m-d') ?? '',
                'multiple_birth' => (int) ($pasien->multiple_birth ?? 0),
                'hakkelas' => $pasien->hakkelas ?? '',
                'jenispeserta' => $pasien->jenispeserta ?? '',
                'fktp' => $pasien->fktp ?? '',
                'provinsi_id' => $pasien->provinsi_id ?? '',
                'kabupaten_id' => $pasien->kabupaten_id ?? '',
                'kecamatan_id' => $pasien->kecamatan_id ?? '',
                'desa_id' => $pasien->desa_id ?? '',
                'alamat' => $pasien->alamat ?? '',
                'rt' => $pasien->rt ?? '',
                'rw' => $pasien->rw ?? '',
                'kode_pos' => $pasien->kode_pos ?? '',
                'negara' => $pasien->negara ?? 'ID',
                'nama_ibu_kandung' => $pasien->nama_ibu_kandung ?? '',
                'nama_kontak' => $pasien->nama_kontak ?? '',
                'no_hp_kontak' => $pasien->no_hp_kontak ?? '',
                'hubungan_kontak' => $pasien->hubungan_kontak ?? 'C',
                'status' => (int) ($pasien->status ?? 1),
                'is_meninggal' => (bool) $pasien->is_meninggal,
                'tgl_meninggal' => $pasien->tgl_meninggal?->format('Y-m-d\TH:i') ?? '',
                'keterangan' => $pasien->keterangan ?? '',
            ],
            'provinsis' => Provinsi::orderBy('name')->get(['code', 'name']),
        ]);
    }

    /**
     * Simpan atau perbarui data pasien.
     */
    public function save(Request $request): RedirectResponse
    {
        $id = $request->input('id') ? (int) $request->input('id') : null;

        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:pasiens,id'],
            'norm' => ['nullable', 'string', 'max:50', Rule::unique('pasiens', 'norm')->ignore($id)],
            'nama' => ['required', 'string', 'max:255'],
            'nomorkartu' => ['nullable', 'string', 'max:50'],
            'nik' => ['nullable', 'string', 'max:20'],
            'jenis_identitas' => ['nullable', 'string', 'max:20'],
            'no_paspor' => ['nullable', 'string', 'max:50'],
            'nik_ibu' => ['nullable', 'string', 'max:20'],
            'idpatient' => ['nullable', 'string', 'max:100'],
            'nohp' => ['required', 'string', 'max:30'],
            'no_telp_rumah' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'bahasa' => ['nullable', 'string', 'max:20'],
            'status_pernikahan' => ['nullable', 'string', 'max:20'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tgl_lahir' => ['required', 'date'],
            'multiple_birth' => ['nullable', 'integer', 'min:0'],
            'hakkelas' => ['nullable', 'string', 'max:20'],
            'jenispeserta' => ['nullable', 'string', 'max:100'],
            'fktp' => ['nullable', 'string', 'max:255'],
            'provinsi_id' => ['nullable', 'string', 'max:50'],
            'kabupaten_id' => ['nullable', 'string', 'max:50'],
            'kecamatan_id' => ['nullable', 'string', 'max:50'],
            'desa_id' => ['nullable', 'string', 'max:50'],
            'alamat' => ['required', 'string'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
            'kode_pos' => ['nullable', 'string', 'max:20'],
            'negara' => ['nullable', 'string', 'max:10'],
            'nama_ibu_kandung' => ['nullable', 'string', 'max:255'],
            'nama_kontak' => ['nullable', 'string', 'max:255'],
            'no_hp_kontak' => ['nullable', 'string', 'max:30'],
            'hubungan_kontak' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', 'integer'],
            'is_meninggal' => ['nullable', 'boolean'],
            'tgl_meninggal' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $actor = $request->user();

        if ($id !== null) {
            $pasien = Pasien::findOrFail($id);
            if (! empty($data['norm'])) {
                $pasien->norm = trim((string) $data['norm']);
            }
        } else {
            $pasien = new Pasien;
            if (! empty($data['norm'])) {
                $pasien->norm = trim((string) $data['norm']);
            } else {
                $lastNorm = Pasien::withTrashed()->orderByDesc('id')->value('norm');
                $nextNumber = is_numeric($lastNorm) ? ((int) $lastNorm + 1) : (Pasien::withTrashed()->count() + 1);
                $pasien->norm = sprintf('%06d', $nextNumber);
            }
        }

        $pasien->fill([
            'nomorkartu' => $data['nomorkartu'] ?? null,
            'nik' => $data['nik'] ?? null,
            'jenis_identitas' => $data['jenis_identitas'] ?? 'NIK',
            'no_paspor' => $data['no_paspor'] ?? null,
            'nik_ibu' => $data['nik_ibu'] ?? null,
            'idpatient' => $data['idpatient'] ?? null,
            'nama' => trim($data['nama']),
            'nohp' => trim($data['nohp']),
            'no_telp_rumah' => $data['no_telp_rumah'] ?? null,
            'email' => $data['email'] ?? null,
            'gender' => $data['gender'],
            'bahasa' => $data['bahasa'] ?? 'id-ID',
            'status_pernikahan' => $data['status_pernikahan'] ?: null,
            'tempat_lahir' => trim($data['tempat_lahir']),
            'tgl_lahir' => $data['tgl_lahir'],
            'multiple_birth' => (int) ($data['multiple_birth'] ?? 0),
            'hakkelas' => $data['hakkelas'] ?? null,
            'jenispeserta' => $data['jenispeserta'] ?? null,
            'fktp' => $data['fktp'] ?? null,
            'provinsi_id' => $data['provinsi_id'] ?? null,
            'kabupaten_id' => $data['kabupaten_id'] ?? null,
            'kecamatan_id' => $data['kecamatan_id'] ?? null,
            'desa_id' => $data['desa_id'] ?? null,
            'alamat' => trim($data['alamat']),
            'rt' => $data['rt'] ?? null,
            'rw' => $data['rw'] ?? null,
            'kode_pos' => $data['kode_pos'] ?? null,
            'negara' => $data['negara'] ?? 'ID',
            'nama_ibu_kandung' => $data['nama_ibu_kandung'] ?? null,
            'nama_kontak' => $data['nama_kontak'] ?? null,
            'no_hp_kontak' => $data['no_hp_kontak'] ?? null,
            'hubungan_kontak' => $data['hubungan_kontak'] ?? 'C',
            'status' => (int) ($data['status'] ?? 1),
            'is_meninggal' => (bool) ($data['is_meninggal'] ?? false),
            'tgl_meninggal' => ! empty($data['is_meninggal']) && ! empty($data['tgl_meninggal']) ? $data['tgl_meninggal'] : null,
            'keterangan' => $data['keterangan'] ?? null,
            'user' => (string) $actor->id,
            'pic' => $actor->name,
        ]);
        $pasien->save();

        return redirect()->route('rilt.pasien.index')
            ->with('success', "Data pasien {$pasien->nama} ({$pasien->norm}) berhasil disimpan.");
    }

    /**
     * Hapus data pasien.
     */
    public function destroy(Pasien $pasien): RedirectResponse
    {
        $nama = $pasien->nama;
        $pasien->delete();

        return back()->with('success', "Data pasien {$nama} berhasil dihapus.");
    }

    /**
     * Lookup data peserta BPJS berdasarkan NIK atau nomor kartu.
     */
    public function lookupBpjs(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:nik,nomorkartu'],
            'value' => ['required', 'string', 'max:30'],
        ]);

        try {
            $api = new VclaimController;
            $subReq = new Request([
                $data['type'] => trim($data['value']),
                'tanggal' => now()->format('Y-m-d'),
            ]);
            $res = $data['type'] === 'nik'
                ? $api->peserta_nik($subReq)
                : $api->peserta_nomorkartu($subReq);

            if (($res->metadata->code ?? 500) != 200) {
                return response()->json([
                    'ok' => false,
                    'message' => $res->metadata->message ?? 'Peserta tidak ditemukan.',
                ], 404);
            }

            $p = $res->response->peserta;

            return response()->json([
                'ok' => true,
                'peserta' => [
                    'nama' => $p->nama ?? '',
                    'nomorkartu' => $p->noKartu ?? '',
                    'nik' => $p->nik ?? '',
                    'tgl_lahir' => $p->tglLahir ?? '',
                    'fktp' => $p->provUmum->nmProvider ?? '',
                    'jenispeserta' => $p->jenisPeserta->keterangan ?? '',
                    'hakkelas' => $p->hakKelas->kode ?? '',
                    'gender' => $p->sex ?? 'L',
                ],
            ]);
        } catch (\Throwable $th) {
            return response()->json(['ok' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Lookup ID Patient SatuSehat berdasarkan NIK.
     */
    public function lookupSatuSehat(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nik' => ['required', 'string', 'max:20'],
        ]);

        try {
            $nik = trim($data['nik']);
            $api = new SatuSehatController;
            $response = $api->sendSatuSehatRequest('GET', '/Patient?identifier=https://fhir.kemkes.go.id/id/nik|'.$nik);
            $res = $api->responseSatuSehat($response->json());

            if (($res->metadata->code ?? 500) != 200 || empty($res->response->entry)) {
                return response()->json([
                    'ok' => false,
                    'message' => $res->metadata->message ?? 'Data Patient tidak ditemukan di SatuSehat.',
                ], 404);
            }

            $id = $res->response->entry[0]->resource->id ?? null;
            if (! $id) {
                return response()->json(['ok' => false, 'message' => 'ID Patient tidak ditemukan.'], 404);
            }

            Pasien::where('nik', $nik)->update(['idpatient' => $id]);

            return response()->json(['ok' => true, 'idpatient' => $id]);
        } catch (\Throwable $th) {
            return response()->json(['ok' => false, 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Ambil daftar wilayah cascading (kabupaten, kecamatan, kelurahan).
     */
    public function wilayah(Request $request): JsonResponse
    {
        $level = (string) $request->query('level', 'kabupaten');
        $parent = (string) $request->query('parent', '');

        if ($parent === '') {
            return response()->json([]);
        }

        if ($level === 'kabupaten') {
            $prov = Provinsi::where('code', $parent)->orWhere('name', $parent)->first();

            return response()->json($prov ? Kabupaten::where('province_code', $prov->code)->orderBy('name')->get(['code', 'name']) : []);
        }
        if ($level === 'kecamatan') {
            $kab = Kabupaten::where('code', $parent)->orWhere('name', $parent)->first();

            return response()->json($kab ? Kecamatan::where('city_code', $kab->code)->orderBy('name')->get(['code', 'name']) : []);
        }
        if ($level === 'desa') {
            $kec = Kecamatan::where('code', $parent)->orWhere('name', $parent)->first();

            return response()->json($kec ? Kelurahan::where('district_code', $kec->code)->orderBy('name')->get(['code', 'name']) : []);
        }

        return response()->json([]);
    }

    /**
     * Resolve peta kode/nama wilayah ke nama tampilan dalam satu query batch.
     *
     * @param  class-string<Provinsi|Kabupaten|Kecamatan|Kelurahan>  $modelClass
     * @param  array<int, mixed>  $values
     * @return array<string, string>
     */
    private function resolveWilayahMap(string $modelClass, array $values): array
    {
        $ids = array_values(array_unique(array_filter(array_map(
            fn ($v) => trim((string) $v),
            $values
        ))));

        if ($ids === []) {
            return [];
        }

        $rows = $modelClass::query()
            ->whereIn('code', $ids)
            ->orWhereIn('name', $ids)
            ->get(['code', 'name']);

        $map = [];
        foreach ($rows as $row) {
            $map[(string) $row->code] = (string) $row->name;
            $map[(string) $row->name] = (string) $row->name;
        }

        return $map;
    }

    /**
     * Import data pasien dari Excel (.xlsx).
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'mimes:xlsx', 'max:10240']]);
        Excel::import(new PasienImport, $request->file('file')->getRealPath());

        return back()->with('success', 'Import data pasien berhasil.');
    }

    /**
     * Export data pasien ke Excel (.xlsx).
     */
    public function export(): BinaryFileResponse
    {
        return Excel::download(new PasienExport, 'pasien_backup_'.now()->format('Y-m-d').'.xlsx');
    }

    /**
     * Halaman pencarian & cetak label pasien.
     */
    public function label(Request $request): Response
    {
        $identitas = (string) $request->query('identitas', 'norm');
        $noidentitas = trim((string) $request->query('noidentitas', ''));
        $pasien = null;

        if ($noidentitas !== '') {
            $query = Pasien::query();
            if ($identitas === 'nik') {
                $query->where('nik', $noidentitas);
            } elseif ($identitas === 'noka') {
                $query->where('nomorkartu', $noidentitas);
            } else {
                $query->where('norm', $noidentitas);
            }
            $found = $query->first();
            if ($found) {
                $pasien = [
                    'norm' => $found->norm,
                    'nama' => $found->nama,
                    'nik' => $found->nik,
                    'nomorkartu' => $found->nomorkartu,
                    'tgl_lahir' => $found->tgl_lahir?->format('Y-m-d'),
                    'gender' => $found->gender,
                    'alamat' => $found->alamat,
                ];
            }
        }

        return Inertia::render('pasien/PasienLabel', [
            'identitas' => $identitas,
            'noidentitas' => $noidentitas,
            'pasien' => $pasien,
        ]);
    }

    /**
     * Cetak PDF label pasien.
     */
    public function printLabel(Request $request): HttpResponse
    {
        $pasien = Pasien::where('norm', $request->query('norm'))->firstOrFail();
        $pdf = Pdf::loadView('livewire.pasien.label-pasien', compact('pasien'));

        return $pdf->stream('labelpasien.pdf');
    }
}
