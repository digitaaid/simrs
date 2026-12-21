<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Igd;

use App\Http\Controllers\Controller;
use App\Models\AsesmenIgd;
use App\Models\AsesmenKeperawatanIgd;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\PemakaianBmhp;
use App\Models\TriaseIgd;
use App\Services\Rilt\PemakaianBmhpRajalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class IgdRiltController extends Controller
{
    public function pendaftaran(Request $request): Response
    {
        return $this->renderQueue($request, 'Pendaftaran IGD', 'pendaftaran');
    }

    public function keperawatan(Request $request): Response
    {
        return $this->renderQueue($request, 'Keperawatan IGD', 'keperawatan');
    }

    public function pemeriksaan(Request $request): Response
    {
        return $this->renderQueue($request, 'Pemeriksaan IGD', 'pemeriksaan');
    }

    public function pendaftaranProses(string $kodebooking): Response
    {
        $kunjungan = Kunjungan::with(['pasien', 'jaminans', 'units', 'dokters', 'layanans', 'resepfarmasidetails'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        return Inertia::render('igd/IgdProses', [
            'mode' => 'pendaftaran',
            'title' => 'Proses Pendaftaran IGD',
            'backUrl' => '/rilt/igd/pendaftaran',
            'kunjungan' => $this->mapKunjungan($kunjungan),
            'asesmen' => null,
            'layanans' => $kunjungan->layanans->map(fn ($l) => ['id' => $l->id, 'nama' => $l->nama, 'jumlah' => (int) ($l->jumlah ?? 1), 'harga' => (float) ($l->harga ?? 0)]),
            'obats' => $kunjungan->resepfarmasidetails->map(fn ($r) => ['id' => $r->id, 'nama' => $r->nama, 'jumlah' => $r->jumlah]),
        ]);
    }

    public function batalPendaftaran(Request $request, string $kodebooking): RedirectResponse
    {
        $kunjungan = Kunjungan::where('kode', $kodebooking)->firstOrFail();
        $kunjungan->update(['status' => 99, 'user1' => $request->user()->id]);

        return redirect()->route('rilt.igd.pendaftaran.index')
            ->with('success', "Kunjungan IGD {$kunjungan->nama} dibatalkan.");
    }

    public function keperawatanProses(string $kodebooking): Response
    {
        $kunjungan = Kunjungan::with(['pasien', 'jaminans', 'units', 'dokters', 'triaseigd', 'asesmenkeperawatanigd', 'layanans', 'resepfarmasidetails'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        return Inertia::render('igd/IgdProses', [
            'mode' => 'keperawatan',
            'title' => 'Proses Keperawatan IGD',
            'backUrl' => '/rilt/igd/keperawatan',
            'kunjungan' => $this->mapKunjungan($kunjungan),
            'asesmen' => [
                'keluhan_utama' => $kunjungan->asesmenkeperawatanigd?->keluhan_utama ?? $kunjungan->triaseigd?->keluhan_utama ?? '',
                'sistole' => (string) ($kunjungan->triaseigd?->sistole ?? ''),
                'diastole' => (string) ($kunjungan->triaseigd?->diastole ?? ''),
                'nadi' => (string) ($kunjungan->triaseigd?->nadi ?? ''),
                'pernafasan' => (string) ($kunjungan->triaseigd?->pernafasan ?? ''),
                'suhu' => (string) ($kunjungan->triaseigd?->suhu ?? ''),
                'catatan' => (string) ($kunjungan->asesmenkeperawatanigd?->masalah_keperawatan ?? ''),
            ],
            'layanans' => $kunjungan->layanans->map(fn ($l) => ['id' => $l->id, 'nama' => $l->nama, 'jumlah' => (int) ($l->jumlah ?? 1), 'harga' => (float) ($l->harga ?? 0)]),
            'obats' => $kunjungan->resepfarmasidetails->map(fn ($r) => ['id' => $r->id, 'nama' => $r->nama, 'jumlah' => $r->jumlah]),
        ]);
    }

    public function saveKeperawatan(Request $request, string $kodebooking): RedirectResponse
    {
        $kunjungan = Kunjungan::where('kode', $kodebooking)->firstOrFail();
        $data = $request->validate([
            'keluhan_utama' => ['nullable', 'string'],
            'sistole' => ['nullable', 'string', 'max:20'],
            'diastole' => ['nullable', 'string', 'max:20'],
            'nadi' => ['nullable', 'string', 'max:20'],
            'pernafasan' => ['nullable', 'string', 'max:20'],
            'suhu' => ['nullable', 'string', 'max:20'],
            'catatan' => ['nullable', 'string'],
        ]);

        if (Schema::hasTable('triase_igds')) {
            TriaseIgd::updateOrCreate(
                ['kunjungan_id' => $kunjungan->id],
                [
                    'kodekunjungan' => $kunjungan->kode,
                    'keluhan_utama' => $data['keluhan_utama'] ?? null,
                    'sistole' => $data['sistole'] ?? null,
                    'diastole' => $data['diastole'] ?? null,
                    'nadi' => $data['nadi'] ?? null,
                    'pernafasan' => $data['pernafasan'] ?? null,
                    'suhu' => $data['suhu'] ?? null,
                    'user_id' => $request->user()->id,
                ]
            );
        }

        if (Schema::hasTable('asesmen_keperawatan_igds')) {
            AsesmenKeperawatanIgd::updateOrCreate(
                ['kunjungan_id' => $kunjungan->id],
                [
                    'kodekunjungan' => $kunjungan->kode,
                    'keluhan_utama' => $data['keluhan_utama'] ?? null,
                    'masalah_keperawatan' => $data['catatan'] ?? null,
                    'user_id' => $request->user()->id,
                ]
            );
        }

        return back()->with('success', 'Data keperawatan & triase IGD berhasil disimpan.');
    }

    public function pemeriksaanProses(string $kodebooking): Response
    {
        $kunjungan = Kunjungan::with(['pasien', 'jaminans', 'units', 'dokters', 'triaseigd', 'asesmenigd', 'layanans', 'resepfarmasidetails'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        return Inertia::render('igd/IgdProses', [
            'mode' => 'pemeriksaan',
            'title' => 'Proses Pemeriksaan Dokter IGD',
            'backUrl' => '/rilt/igd/pemeriksaan',
            'kunjungan' => $this->mapKunjungan($kunjungan),
            'asesmen' => [
                'keluhan_utama' => $kunjungan->asesmenigd?->keluhan_utama ?? $kunjungan->triaseigd?->keluhan_utama ?? '',
                'diagnosa_kerja' => $kunjungan->asesmenigd?->diagnosa_kerja ?? '',
                'rencana_asuhan' => $kunjungan->asesmenigd?->rencana_asuhan ?? '',
                'instruksi' => $kunjungan->asesmenigd?->instruksi ?? '',
            ],
            'layanans' => $kunjungan->layanans->map(fn ($l) => ['id' => $l->id, 'nama' => $l->nama, 'jumlah' => (int) ($l->jumlah ?? 1), 'harga' => (float) ($l->harga ?? 0)]),
            'obats' => $kunjungan->resepfarmasidetails->map(fn ($r) => ['id' => $r->id, 'nama' => $r->nama, 'jumlah' => $r->jumlah]),
        ]);
    }

    public function savePemeriksaan(Request $request, string $kodebooking): RedirectResponse
    {
        $kunjungan = Kunjungan::where('kode', $kodebooking)->firstOrFail();
        $data = $request->validate([
            'keluhan_utama' => ['nullable', 'string'],
            'diagnosa_kerja' => ['nullable', 'string'],
            'rencana_asuhan' => ['nullable', 'string'],
            'instruksi' => ['nullable', 'string'],
        ]);

        if (Schema::hasTable('asesmen_igds')) {
            AsesmenIgd::updateOrCreate(
                ['kunjungan_id' => $kunjungan->id],
                [
                    'kodekunjungan' => $kunjungan->kode,
                    'keluhan_utama' => $data['keluhan_utama'] ?? null,
                    'diagnosa_kerja' => $data['diagnosa_kerja'] ?? null,
                    'rencana_asuhan' => $data['rencana_asuhan'] ?? null,
                    'instruksi' => $data['instruksi'] ?? null,
                    'user_id' => $request->user()->id,
                ]
            );
        }

        return back()->with('success', 'Asesmen pemeriksaan dokter IGD berhasil disimpan.');
    }

    public function bmhp(Request $request): Response
    {
        $tanggal = (string) $request->query('tanggal', now()->toDateString());

        $kunjungans = Kunjungan::where('jeniskunjungan', 5)
            ->where(fn ($q) => $q->whereDate('tgl_masuk', $tanggal)->orWhere('status', 1))
            ->orderByDesc('tgl_masuk')
            ->limit(100)
            ->get(['id', 'kode', 'norm', 'nama']);

        $records = Schema::hasTable('pemakaian_bmhps')
            ? PemakaianBmhp::with(['kunjungan', 'obat'])
                ->whereHas('kunjungan', fn ($q) => $q->where('jeniskunjungan', 5))
                ->whereDate('created_at', $tanggal)
                ->orderByDesc('id')
                ->get()
                ->map(fn (PemakaianBmhp $b) => [
                    'id' => $b->id,
                    'pasien' => $b->kunjungan?->nama ?? '-',
                    'norm' => $b->kunjungan?->norm ?? '-',
                    'obat' => $b->obat?->nama ?? '-',
                    'depo' => $b->depo,
                    'jumlah' => (int) $b->jumlah,
                    'status' => $b->status,
                ])
            : [];

        return Inertia::render('igd/IgdBmhp', [
            'tanggal' => $tanggal,
            'kunjungans' => $kunjungans,
            'obats' => Obat::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'satuan', 'stok_aktual']),
            'records' => $records,
        ]);
    }

    public function storeBmhp(Request $request, PemakaianBmhpRajalService $service): RedirectResponse
    {
        $data = $request->validate([
            'kunjungan_id' => ['required', 'integer', 'exists:kunjungans,id'],
            'obat_id' => ['required', 'integer', 'exists:obats,id'],
            'depo' => ['required', 'string', 'in:FARMASI UTAMA,DEPO IGD,DEPO RAWAT INAP,GUDANG FARMASI'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $service->simpan($data, (int) $request->user()->id, $request->user()->name);

        return back()->with('success', 'Pemakaian BMHP IGD dicatat.');
    }

    public function destroyBmhp(int $id, PemakaianBmhpRajalService $service): RedirectResponse
    {
        $service->hapus($id);

        return back()->with('success', 'Pemakaian BMHP IGD dibatalkan.');
    }

    private function renderQueue(Request $request, string $title, string $kind): Response
    {
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));

        $query = Kunjungan::with(['units', 'dokters', 'jaminans'])
            ->where('jeniskunjungan', 5);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('norm', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhereHas('pasien', fn ($p) => $p->where('nik', 'like', "%{$search}%"));
            })->limit(100);
        } elseif ($tanggal !== '') {
            $query->where(function ($q) use ($tanggal) {
                $q->where(function ($sub) use ($tanggal) {
                    $sub->whereDate('tgl_masuk', '<=', $tanggal)
                        ->whereDate('tgl_pulang', '>=', $tanggal);
                })->orWhere('status', 1);
            });
        }

        $rows = $query->orderByDesc('tgl_masuk')->get()->map(fn (Kunjungan $k) => [
            'id' => $k->id,
            'kode' => $k->kode,
            'norm' => $k->norm,
            'nama' => $k->nama,
            'tgl_masuk' => $k->tgl_masuk?->format('Y-m-d H:i'),
            'unit' => $k->units?->nama ?? $k->unit,
            'dokter' => $k->dokters?->nama ?? $k->dokter,
            'jaminan' => $k->jaminans?->nama ?? $k->jaminan,
            'status' => (string) $k->status,
        ]);

        return Inertia::render('igd/IgdQueue', [
            'title' => $title,
            'kind' => $kind,
            'rows' => $rows,
            'filters' => ['tanggal' => $tanggal, 'search' => $search],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function mapKunjungan(Kunjungan $k): array
    {
        return [
            'id' => $k->id,
            'kode' => $k->kode,
            'norm' => $k->norm,
            'nama' => $k->nama,
            'nik' => $k->pasien?->nik,
            'tgl_masuk' => $k->tgl_masuk?->format('Y-m-d H:i'),
            'unit' => $k->units?->nama ?? $k->unit,
            'dokter' => $k->dokters?->nama ?? $k->dokter,
            'jaminan' => $k->jaminans?->nama ?? $k->jaminan,
            'status' => (string) $k->status,
        ];
    }
}
