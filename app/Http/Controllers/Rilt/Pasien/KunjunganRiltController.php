<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class KunjunganRiltController extends Controller
{
    private const SORTABLE = ['tgl_masuk', 'kode', 'norm', 'nama', 'status'];

    private const PER_PAGE_OPTIONS = [15, 25, 50, 100];

    /**
     * Halaman daftar kunjungan pasien dengan filter tanggal, unit, jenis, dan status.
     */
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $tanggal = (string) $request->query('tanggal', '');
        $jenis = (string) $request->query('jenis', '');
        $status = (string) $request->query('status', '');
        $unit = (string) $request->query('unit', '');
        $sortBy = in_array($request->query('sort'), self::SORTABLE, true) ? (string) $request->query('sort') : 'tgl_masuk';
        $sortDirection = $request->query('direction') === 'asc' ? 'asc' : 'desc';
        $perPageRaw = (int) $request->query('per_page', 15);
        $perPage = in_array($perPageRaw, self::PER_PAGE_OPTIONS, true) ? $perPageRaw : 15;

        $kunjungans = Kunjungan::with(['units', 'dokters'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode', 'like', "%{$search}%")
                        ->orWhere('norm', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('nomorkartu', 'like', "%{$search}%")
                        ->orWhere('sep', 'like', "%{$search}%")
                        ->orWhere('nomorreferensi', 'like', "%{$search}%");
                });
            })
            ->when($tanggal !== '', fn ($q) => $q->whereDate('tgl_masuk', $tanggal))
            ->when($jenis !== '', fn ($q) => $q->where('jeniskunjungan', $jenis))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($unit !== '', fn ($q) => $q->where('unit', $unit))
            ->orderBy($sortBy, $sortDirection)
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (Kunjungan $k) => [
                'id' => $k->id,
                'kode' => $k->kode,
                'counter' => $k->counter,
                'tgl_masuk' => $this->formatDateTime($k->tgl_masuk),
                'tgl_pulang' => $this->formatDateTime($k->tgl_pulang),
                'norm' => $k->norm,
                'nama' => $k->nama,
                'gender' => $k->gender,
                'tgl_lahir' => $this->formatDateOnly($k->tgl_lahir),
                'nomorkartu' => $k->nomorkartu,
                'kelas' => $k->kelas,
                'penjamin' => $k->penjamin,
                'unit_nama' => $k->units?->nama ?? $k->unit,
                'dokter_nama' => $k->dokters?->nama ?? $k->dokter,
                'jaminan' => $k->jaminan,
                'cara_masuk' => $k->cara_masuk,
                'nomorreferensi' => $k->nomorreferensi,
                'sep' => $k->sep,
                'diagnosa_awal' => $k->diagnosa_awal,
                'diagnosa1' => $k->diagnosa1,
                'diagnosa2' => $k->diagnosa2,
                'jeniskunjungan' => (string) $k->jeniskunjungan,
                'status' => (string) $k->status,
                'status_pulang' => $k->status_pulang,
                'alasan_pulang' => $k->alasan_pulang,
                'keterangan' => $k->keterangan,
                'catatan' => $k->catatan,
            ]);

        return Inertia::render('pasien/KunjunganIndex', [
            'kunjungans' => $kunjungans,
            'filters' => [
                'search' => $search,
                'tanggal' => $tanggal,
                'jenis' => $jenis,
                'status' => $status,
                'unit' => $unit,
                'sort' => $sortBy,
                'direction' => $sortDirection,
                'per_page' => $perPage,
            ],
            'units' => Unit::orderBy('nama')->get(['kode', 'nama']),
            'jaminans' => Jaminan::pluck('nama', 'kode'),
        ]);
    }

    /**
     * Halaman tambah kunjungan pasien baru.
     */
    public function create(): Response
    {
        $jaminans = Jaminan::orderBy('nama')->get(['kode', 'nama']);

        return Inertia::render('pasien/KunjunganForm', [
            'kunjungan' => null,
            'units' => Unit::orderBy('nama')->get(['kode', 'nama']),
            'dokters' => Dokter::orderBy('nama')->get(['kode', 'nama']),
            'jaminans' => $jaminans,
            'defaultTglMasuk' => now()->format('Y-m-d\TH:i'),
        ]);
    }

    /**
     * Halaman edit kunjungan pasien.
     */
    public function edit(Kunjungan $kunjungan): Response
    {
        return Inertia::render('pasien/KunjunganForm', [
            'kunjungan' => [
                'id' => $kunjungan->id,
                'kode' => $kunjungan->kode,
                'counter' => $kunjungan->counter,
                'tgl_masuk' => $kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d\TH:i') : '',
                'tgl_pulang' => $kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->format('Y-m-d\TH:i') : '',
                'jaminan' => $kunjungan->jaminan,
                'nomorkartu' => $kunjungan->nomorkartu ?? '-',
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'tgl_lahir' => $kunjungan->tgl_lahir ? Carbon::parse($kunjungan->tgl_lahir)->format('Y-m-d') : '',
                'gender' => $kunjungan->gender ?? 'L',
                'kelas' => $kunjungan->kelas ?? '3',
                'penjamin' => $kunjungan->penjamin ?? '-',
                'unit' => $kunjungan->unit,
                'dokter' => $kunjungan->dokter,
                'jeniskunjungan' => (string) $kunjungan->jeniskunjungan,
                'cara_masuk' => $kunjungan->cara_masuk ?? 'gp',
                'nomorreferensi' => $kunjungan->nomorreferensi ?? '',
                'sep' => $kunjungan->sep ?? '',
                'diagnosa_awal' => $kunjungan->diagnosa_awal ?? '',
                'diagnosa1' => $kunjungan->diagnosa1 ?? '',
                'diagnosa2' => $kunjungan->diagnosa2 ?? '',
                'status' => (string) $kunjungan->status,
                'status_pulang' => $kunjungan->status_pulang ?? '',
                'alasan_pulang' => $kunjungan->alasan_pulang ?? '',
                'keterangan' => $kunjungan->keterangan ?? '',
                'catatan' => $kunjungan->catatan ?? '',
            ],
            'units' => Unit::orderBy('nama')->get(['kode', 'nama']),
            'dokters' => Dokter::orderBy('nama')->get(['kode', 'nama']),
            'jaminans' => Jaminan::orderBy('nama')->get(['kode', 'nama']),
            'defaultTglMasuk' => now()->format('Y-m-d\TH:i'),
        ]);
    }

    /**
     * Simpan atau perbarui data kunjungan pasien.
     */
    public function save(Request $request): RedirectResponse
    {
        $id = $request->input('id') ? (int) $request->input('id') : null;

        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:kunjungans,id'],
            'kode' => ['nullable', 'string', 'max:100', Rule::unique('kunjungans', 'kode')->ignore($id)],
            'counter' => ['required', 'integer', 'min:1'],
            'tgl_masuk' => ['required', 'date'],
            'tgl_pulang' => ['nullable', 'date', 'after_or_equal:tgl_masuk'],
            'jaminan' => ['required', 'string', 'max:50'],
            'nomorkartu' => ['required', 'string', 'max:50'],
            'norm' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'tgl_lahir' => ['required', 'date'],
            'gender' => ['required', 'in:L,P'],
            'kelas' => ['required', 'string', 'max:50'],
            'penjamin' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
            'dokter' => ['required', 'string', 'max:50'],
            'jeniskunjungan' => ['required', 'in:1,2,3,4,5,6'],
            'cara_masuk' => ['required', 'string', 'max:50'],
            'nomorreferensi' => ['nullable', 'string', 'max:100'],
            'sep' => ['nullable', 'string', 'max:100'],
            'diagnosa_awal' => ['nullable', 'string', 'max:100'],
            'diagnosa1' => ['nullable', 'string', 'max:100'],
            'diagnosa2' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:1,2,99'],
            'status_pulang' => ['nullable', 'string', 'max:50'],
            'alasan_pulang' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
        ]);

        if ($id !== null) {
            $kunjungan = Kunjungan::findOrFail($id);
            $kode = trim((string) ($data['kode'] ?? '')) ?: $kunjungan->kode;
        } else {
            $kunjungan = new Kunjungan;
            $kode = trim((string) ($data['kode'] ?? ''));
            if ($kode === '') {
                $kode = 'KJ'.now()->format('YmdHis').strtoupper(Str::random(4));
            }
            $kunjungan->user1 = $request->user()->name ?? (string) $request->user()->id;
        }

        $kunjungan->fill([
            'kode' => $kode,
            'counter' => (int) $data['counter'],
            'tgl_masuk' => Carbon::parse($data['tgl_masuk']),
            'tgl_pulang' => ! empty($data['tgl_pulang']) ? Carbon::parse($data['tgl_pulang']) : null,
            'jaminan' => $data['jaminan'],
            'nomorkartu' => $data['nomorkartu'] ?: '-',
            'norm' => $data['norm'],
            'nama' => $data['nama'],
            'tgl_lahir' => $data['tgl_lahir'],
            'gender' => $data['gender'],
            'kelas' => $data['kelas'] ?: '3',
            'penjamin' => $data['penjamin'] ?: '-',
            'unit' => $data['unit'],
            'dokter' => $data['dokter'],
            'jeniskunjungan' => $data['jeniskunjungan'],
            'cara_masuk' => $data['cara_masuk'],
            'nomorreferensi' => $data['nomorreferensi'] ?: null,
            'sep' => $data['sep'] ?: null,
            'diagnosa_awal' => $data['diagnosa_awal'] ?: null,
            'diagnosa1' => $data['diagnosa1'] ?: null,
            'diagnosa2' => $data['diagnosa2'] ?: null,
            'status' => $data['status'],
            'status_pulang' => $data['status_pulang'] ?: null,
            'alasan_pulang' => $data['alasan_pulang'] ?: null,
            'keterangan' => $data['keterangan'] ?: null,
            'catatan' => $data['catatan'] ?: null,
        ]);
        $kunjungan->save();

        return redirect()->route('rilt.kunjungan-pasien.index')
            ->with('success', "Data kunjungan {$kunjungan->kode} ({$kunjungan->nama}) berhasil disimpan.");
    }

    /**
     * Hapus data kunjungan pasien.
     */
    public function destroy(Kunjungan $kunjungan): RedirectResponse
    {
        $kode = $kunjungan->kode;
        $kunjungan->delete();

        return back()->with('success', "Data kunjungan {$kode} berhasil dihapus.");
    }

    /**
     * Cari pasien berdasarkan No RM, NIK, nama, atau nomor kartu untuk form kunjungan.
     */
    public function cariPasien(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $items = Pasien::where('norm', 'like', "%{$q}%")
            ->orWhere('nama', 'like', "%{$q}%")
            ->orWhere('nik', 'like', "%{$q}%")
            ->orWhere('nomorkartu', 'like', "%{$q}%")
            ->limit(10)
            ->get(['id', 'norm', 'nama', 'nik', 'nomorkartu', 'tgl_lahir', 'gender', 'hakkelas', 'jenispeserta'])
            ->map(fn (Pasien $p) => [
                'id' => $p->id,
                'norm' => $p->norm,
                'nama' => $p->nama,
                'nik' => $p->nik,
                'nomorkartu' => $p->nomorkartu ?: '-',
                'tgl_lahir' => $p->tgl_lahir?->format('Y-m-d') ?? '',
                'gender' => $p->gender ?: 'L',
                'kelas' => $p->hakkelas ?: '3',
                'penjamin' => $p->jenispeserta ?: '-',
                'next_counter' => Kunjungan::nextCounter($p->norm),
            ]);

        return response()->json($items);
    }

    private function formatDateOnly(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        return substr((string) $value, 0, 10);
    }

    private function formatDateTime(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i');
        }

        return substr(str_replace('T', ' ', (string) $value), 0, 16);
    }
}
