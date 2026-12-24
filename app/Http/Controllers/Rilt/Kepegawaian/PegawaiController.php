<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Models\Apoteker;
use App\Models\Dokter;
use App\Models\Perawat;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PegawaiController extends Controller
{
    private const SORTABLE = ['name', 'email', 'created_at', 'updated_at'];

    private const PER_PAGE_OPTIONS = [15, 25, 50, 100];

    /**
     * Tampilkan daftar pegawai beserta data profil kepegawaian dan tautan ID Practitioner.
     */
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $filterStatus = (string) $request->query('status', '');
        $sortBy = in_array($request->query('sort'), self::SORTABLE, true) ? (string) $request->query('sort') : 'name';
        $sortDirection = $request->query('direction') === 'desc' ? 'desc' : 'asc';
        $perPageRaw = (int) $request->query('per_page', 20);
        $perPage = in_array($perPageRaw, self::PER_PAGE_OPTIONS, true) ? $perPageRaw : 20;

        $paginator = User::with('pegawai')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhereHas('pegawai', function ($p) use ($search) {
                            $p->where('nik', 'like', "%{$search}%")
                                ->orWhere('nohp', 'like', "%{$search}%")
                                ->orWhere('departemen', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filterStatus !== '', function ($q) use ($filterStatus) {
                $q->whereHas('pegawai', fn ($p) => $p->where('status', $filterStatus));
            })
            ->orderBy($sortBy, $sortDirection)
            ->paginate($perPage)
            ->withQueryString();

        $niks = $paginator->getCollection()
            ->map(fn (User $u) => trim((string) ($u->pegawai?->nik ?? '')))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $practitionerMap = $this->resolvePractitionerMap($niks);

        $pegawais = $paginator->through(function (User $u) use ($practitionerMap) {
            $nik = trim((string) ($u->pegawai?->nik ?? ''));
            $prac = $nik !== '' ? ($practitionerMap[$nik] ?? null) : null;

            return [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'email' => $u->email,
                'phone' => $u->phone,
                'nik' => $u->pegawai?->nik,
                'idpractitioner' => $prac['id'] ?? null,
                'practitioner_source' => $prac['source'] ?? null,
                'nohp' => $u->pegawai?->nohp,
                'departemen' => $u->pegawai?->departemen,
                'pendidikan' => $u->pegawai?->pendidikan,
                'sip' => $u->pegawai?->sip,
                'str' => $u->pegawai?->str,
                'status' => $u->pegawai ? (string) $u->pegawai->status : '1',
                'updated_at' => $u->updated_at?->format('Y-m-d H:i'),
            ];
        });

        return Inertia::render('kepegawaian/PegawaiIndex', [
            'pegawais' => $pegawais,
            'filters' => [
                'search' => $search,
                'status' => $filterStatus,
                'sort' => $sortBy,
                'direction' => $sortDirection,
                'per_page' => $perPage,
            ],
        ]);
    }

    /**
     * Tampilkan form tambah pegawai baru.
     */
    public function create(): Response
    {
        return Inertia::render('kepegawaian/PegawaiForm', [
            'pegawai' => null,
        ]);
    }

    /**
     * Tampilkan form edit data pegawai.
     */
    public function edit(User $user): Response
    {
        $user->load('pegawai');
        $nik = trim((string) ($user->pegawai?->nik ?? ''));
        $prac = $nik !== '' ? ($this->resolvePractitionerMap([$nik])[$nik] ?? null) : null;

        return Inertia::render('kepegawaian/PegawaiForm', [
            'pegawai' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'nik' => $user->pegawai?->nik ?? '',
                'idpractitioner' => $prac['id'] ?? '',
                'practitioner_source' => $prac['source'] ?? '',
                'nohp' => $user->pegawai?->nohp ?? $user->phone ?? '',
                'alamat' => $user->pegawai?->alamat ?? '',
                'departemen' => $user->pegawai?->departemen ?? '',
                'awal_kerja' => $user->pegawai?->awal_kerja?->format('Y-m-d') ?? '',
                'pendidikan' => $user->pegawai?->pendidikan ?? '',
                'sekolah' => $user->pegawai?->sekolah ?? '',
                'jurusan' => $user->pegawai?->jurusan ?? '',
                'sip' => $user->pegawai?->sip ?? '',
                'sip_expire' => $user->pegawai?->sip_expire ?? '',
                'str' => $user->pegawai?->str ?? '',
                'status' => $user->pegawai ? (string) $user->pegawai->status : '1',
            ],
        ]);
    }

    /**
     * Cari ID Practitioner dari master Dokter, Perawat, dan Apoteker berdasarkan NIK.
     *
     * @param  array<int, string>  $niks
     * @return array<string, array{id: string, source: string}>
     */
    private function resolvePractitionerMap(array $niks): array
    {
        if ($niks === []) {
            return [];
        }

        $map = [];
        $sources = [
            'Apoteker' => Apoteker::class,
            'Perawat' => Perawat::class,
            'Dokter' => Dokter::class,
        ];

        foreach ($sources as $label => $modelClass) {
            $rows = $modelClass::query()
                ->whereIn('nik', $niks)
                ->whereNotNull('idpractitioner')
                ->where('idpractitioner', '!=', '')
                ->get(['nik', 'idpractitioner']);

            foreach ($rows as $row) {
                $nik = trim((string) $row->nik);
                $id = trim((string) $row->idpractitioner);
                if ($nik !== '' && $id !== '') {
                    $map[$nik] = ['id' => $id, 'source' => $label];
                }
            }
        }

        return $map;
    }

    /**
     * Simpan atau perbarui data akun user dan detail pegawai.
     */
    public function save(Request $request): RedirectResponse
    {
        $userId = $request->input('id') ? (int) $request->input('id') : null;
        $isEdit = $userId !== null;

        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:users,id'],
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'username' => ['nullable', 'alpha_dash', 'max:100', Rule::unique('users', 'username')->ignore($userId)],
            'password' => [$isEdit ? 'nullable' : 'nullable', 'string', 'min:6'],
            'nik' => ['nullable', 'digits:16'],
            'nohp' => ['required', 'numeric'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'departemen' => ['nullable', 'string', 'max:100'],
            'awal_kerja' => ['nullable', 'date'],
            'pendidikan' => ['nullable', 'string', 'max:100'],
            'sekolah' => ['nullable', 'string', 'max:150'],
            'jurusan' => ['nullable', 'string', 'max:150'],
            'sip' => ['nullable', 'string', 'max:100'],
            'sip_expire' => ['nullable', 'string', 'max:50'],
            'str' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        $actor = $request->user();

        DB::transaction(function () use ($data, $userId, $isEdit, $actor): void {
            $user = $isEdit ? User::findOrFail($userId) : new User;
            $user->name = trim($data['name']);
            $user->email = trim($data['email']);
            $user->phone = trim((string) $data['nohp']);

            if (! empty($data['username'])) {
                $user->username = trim((string) $data['username']);
            } elseif (! $isEdit) {
                $baseUsername = Str::slug(Str::before($user->email, '@'), '_');
                $user->username = $baseUsername.'_'.Str::lower(Str::random(4));
            }

            if (! empty($data['password'])) {
                $user->password = Hash::make((string) $data['password']);
            } elseif (! $isEdit) {
                $user->password = Hash::make(Str::random(16));
            }

            $user->pic = $actor->name;
            $user->save();

            $user->pegawai()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nik' => $data['nik'] ?? null,
                    'nohp' => trim((string) $data['nohp']),
                    'alamat' => $data['alamat'] ?? null,
                    'departemen' => $data['departemen'] ?? null,
                    'awal_kerja' => ! empty($data['awal_kerja']) ? $data['awal_kerja'] : null,
                    'pendidikan' => $data['pendidikan'] ?? null,
                    'sekolah' => $data['sekolah'] ?? null,
                    'jurusan' => $data['jurusan'] ?? null,
                    'sip' => $data['sip'] ?? null,
                    'sip_expire' => $data['sip_expire'] ?? null,
                    'str' => $data['str'] ?? null,
                    'status' => (string) ($data['status'] ?? '1'),
                    'user' => (string) $actor->id,
                    'pic' => $actor->name,
                ]
            );
        });

        return redirect()->route('rilt.pegawai.index')
            ->with('success', $isEdit ? 'Data pegawai berhasil diperbarui.' : 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Hapus profil pegawai (soft delete pada tabel pegawais).
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->pegawai) {
            $user->pegawai->delete();
        }

        return back()->with('success', 'Data pegawai '.$user->name.' berhasil dihapus.');
    }
}
