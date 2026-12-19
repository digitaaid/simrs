<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\AplicaresController;
use App\Http\Controllers\Controller;
use App\Models\Bed;
use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Kamar;
use App\Models\Kunjungan;
use App\Models\KunjunganLokasiHistory;
use App\Models\Pasien;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class PendaftaranRanapController extends Controller
{
    public function index(Request $request): Response
    {
        $date = $request->query('tanggal', now()->toDateString());
        $search = trim((string) $request->query('search', ''));
        $rows = Kunjungan::query()->with(['units', 'dokters', 'pic1', 'beds'])
            ->where('jeniskunjungan', 6)
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('nama', 'like', "%{$search}%")
                ->orWhere('norm', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%")))
            ->when($search === '', fn ($q) => $q->where(fn ($q) => $q->where(fn ($q) => $q->whereDate('tgl_masuk', '<=', $date)->whereDate('tgl_pulang', '>=', $date))->orWhere('status', 1)))
            ->orderByDesc('tgl_masuk')->limit(200)->get()
            ->map(fn (Kunjungan $k) => ['id' => $k->id, 'kode' => $k->kode, 'counter' => $k->counter, 'norm' => $k->norm, 'nama' => $k->nama, 'status' => (int) $k->status, 'tgl_masuk' => (string) $k->tgl_masuk, 'tgl_pulang' => (string) $k->tgl_pulang, 'unit' => $k->units?->nama, 'dokter' => $k->dokters?->nama, 'bed' => $k->beds?->nomorbed]);

        return Inertia::render('ranap/PendaftaranRanapIndex', [
            'rows' => $rows, 'tanggal' => $date, 'search' => $search,
            'summary' => ['aktif' => Kunjungan::where('jeniskunjungan', 6)->where('status', 1)->count(), 'bedKosong' => Bed::where('status', 0)->whereDoesntHave('kunjunganAktif')->count()],
        ]);
    }

    public function show(string $kodebooking): Response
    {
        $visit = $kodebooking === '0' ? null : Kunjungan::with(['pasien', 'beds'])->where('kode', $kodebooking)->where('jeniskunjungan', 6)->firstOrFail();

        return Inertia::render('ranap/PendaftaranRanapProses', [
            'visit' => $visit ? ['kode' => $visit->kode, 'counter' => $visit->counter, 'norm' => $visit->norm, 'nama' => $visit->nama, 'nomorkartu' => $visit->nomorkartu, 'nik' => $visit->pasien?->nik ?? $visit->nik, 'nohp' => $visit->pasien?->nohp, 'tgl_lahir' => optional($visit->tgl_lahir)->format('Y-m-d'), 'gender' => $visit->gender, 'hakkelas' => $visit->kelas, 'jenispeserta' => $visit->penjamin, 'tgl_masuk' => optional($visit->tgl_masuk)->format('Y-m-d\TH:i'), 'unit' => $visit->unit, 'bed' => (string) $visit->bed_id, 'dokter' => $visit->dokter, 'cara_masuk' => $visit->cara_masuk, 'jeniskunjungan' => (string) $visit->jeniskunjungan, 'penjamin' => $visit->jaminan, 'nomorreferensi' => $visit->nomorreferensi, 'sep' => $visit->sep, 'status' => (int) $visit->status] : null,
            'units' => Unit::where('jenis', 'Pelayanan Rawat Inap')->orderBy('nama')->get(['kode', 'nama']),
            'dokters' => Dokter::where('status', 1)->orderBy('nama')->get(['kode', 'nama']),
            'jaminans' => Jaminan::orderBy('nama')->get(['kode', 'nama']),
            'beds' => $visit ? $this->bedOptions((string) $visit->unit, (string) $visit->bed_id) : [],
        ]);
    }

    public function beds(string $unit)
    {
        return response()->json(['beds' => $this->bedOptions($unit)]);
    }

    private function bedOptions(string $unit, ?string $selected = null): array
    {
        return Bed::where('koderuang', $unit)->orderBy('nomorbed')->get()->filter(fn (Bed $b) => (int) $b->status === 0 || (string) $b->id === $selected || ! $b->terisi)->map(fn (Bed $b) => ['id' => (string) $b->id, 'label' => $b->nomorbed.' · '.($b->namaruang ?? ''), 'available' => (int) $b->status === 0 && ! $b->terisi])->values()->all();
    }

    public function store(Request $request, string $kodebooking)
    {
        $data = $request->validate(['norm' => 'required|string', 'nomorkartu' => 'nullable|string', 'nik' => 'nullable|digits:16', 'nama' => 'required|string', 'nohp' => 'nullable|string', 'tgl_lahir' => 'required|date', 'gender' => 'required|string', 'hakkelas' => 'nullable|string', 'jenispeserta' => 'nullable|string', 'tgl_masuk' => 'required|date', 'penjamin' => 'required|string', 'unit' => 'required|string', 'bed' => 'required|integer', 'dokter' => 'required|string', 'cara_masuk' => 'required|string', 'jeniskunjungan' => 'required|in:6', 'nomorreferensi' => 'nullable|string', 'sep' => 'nullable|string']);
        $patient = Pasien::where('norm', $data['norm'])->firstOrFail();
        $visit = $kodebooking === '0' ? null : Kunjungan::where('kode', $kodebooking)->where('jeniskunjungan', 6)->firstOrFail();
        if (! $visit && Kunjungan::where('norm', $data['norm'])->where('status', 1)->exists()) {
            return back()->withErrors(['norm' => 'Pasien masih memiliki kunjungan aktif.']);
        }
        $unit = Unit::where('kode', $data['unit'])->where('jenis', 'Pelayanan Rawat Inap')->firstOrFail();
        try {
            $oldKamarId = null;
            $saved = DB::transaction(function () use ($data, $patient, $visit, $unit, &$oldKamarId) {
                $bed = Bed::whereKey($data['bed'])->lockForUpdate()->firstOrFail();
                if ($bed->koderuang !== $unit->kode || (((int) $bed->status === 1 || $bed->terisi) && (string) $bed->id !== (string) $visit?->bed_id)) {
                    throw new \RuntimeException('Bed tidak tersedia atau bukan milik unit yang dipilih.');
                }
                $patient->update(['nomorkartu' => $data['nomorkartu'] ?? null, 'nik' => $data['nik'] ?? null, 'nama' => $data['nama'], 'nohp' => $data['nohp'] ?? null, 'tgl_lahir' => $data['tgl_lahir'], 'gender' => $data['gender'], 'hakkelas' => $data['hakkelas'] ?? null, 'jenispeserta' => $data['jenispeserta'] ?? null]);
                $saved = Kunjungan::updateOrCreate(['kode' => $visit?->kode ?? strtoupper(bin2hex(random_bytes(8)))], ['counter' => $visit?->counter ?? Kunjungan::nextCounter($data['norm']), 'tgl_masuk' => Carbon::parse($data['tgl_masuk']), 'jaminan' => $data['penjamin'], 'nomorkartu' => $data['nomorkartu'] ?: '-', 'nik' => $data['nik'] ?? null, 'norm' => $data['norm'], 'nama' => $data['nama'], 'tgl_lahir' => $data['tgl_lahir'], 'gender' => $data['gender'], 'kelas' => $data['hakkelas'] ?: '-', 'penjamin' => $data['jenispeserta'] ?: '-', 'unit' => $unit->kode, 'dokter' => $data['dokter'], 'kamar_id' => $bed->kamar_id, 'bed_id' => $bed->id, 'jeniskunjungan' => 6, 'nomorreferensi' => $data['nomorreferensi'] ?? null, 'sep' => $data['sep'] ?? null, 'cara_masuk' => $data['cara_masuk'], 'status' => 1, 'user1' => auth()->id()]);
                $bed->update(['status' => 1, 'user' => auth()->id(), 'pic' => auth()->user()->name]);
                if ($visit?->bed_id && (string) $visit->bed_id !== (string) $bed->id) {
                    $old = Bed::find($visit->bed_id);
                    if ($old && ! Kunjungan::where('bed_id', $old->id)->where('status', 1)->exists()) {
                        $old->update(['status' => 0, 'user' => auth()->id(), 'pic' => auth()->user()->name]);
                        $oldKamarId = $old->kamar_id;
                    }
                }
                if (Schema::hasTable('kunjungan_lokasi_histories') && ! KunjunganLokasiHistory::where('kunjungan_id', $saved->id)->exists()) {
                    KunjunganLokasiHistory::create(['kunjungan_id' => $saved->id, 'kodekunjungan' => $saved->kode, 'unit_id' => $unit->id, 'id_location' => $unit->idlocation, 'nama_lokasi' => $unit->nama, 'status_encounter' => 'arrived', 'waktu_mulai' => Carbon::parse($data['tgl_masuk']), 'user_id' => auth()->id()]);
                }

                return $saved;
            });
            $newKamarId = Kamar::where('unit_id', $unit->id)->value('id');
            foreach (array_unique(array_filter([$oldKamarId, $newKamarId])) as $kamarId) {
                $this->syncAplicaresBed($kamarId);
            }

            return redirect()->route('rilt.pendaftaran.ranap.proses', $saved->kode)->with('success', 'Kunjungan Rawat Inap berhasil disimpan.');
        } catch (\Throwable $e) {
            return back()->withErrors(['bed' => $e->getMessage()]);
        }
    }

    public function cancel(string $kodebooking)
    {
        $visit = Kunjungan::where('kode', $kodebooking)->where('jeniskunjungan', 6)->firstOrFail();
        DB::transaction(function () use ($visit) {
            $visit->update(['status' => 99, 'user1' => auth()->id()]);
            $bed = Bed::whereKey($visit->bed_id)->lockForUpdate()->first();
            if ($bed && ! Kunjungan::where('bed_id', $bed->id)->where('status', 1)->exists()) {
                $bed->update(['status' => 0, 'user' => auth()->id(), 'pic' => auth()->user()->name]);
            }
        });

        return redirect()->route('rilt.pendaftaran.ranap.index')->with('success', 'Pendaftaran Rawat Inap dibatalkan.');
    }

    private function syncAplicaresBed($kamarId): void
    {
        if (! $kamarId) {
            return;
        }
        try {
            $kamar = Kamar::with('beds')->find($kamarId);
            if (! $kamar) {
                return;
            } $tersedia = $kamar->beds->filter(fn ($b) => (int) $b->status === 0 && ! $b->terisi)->count();
            $req = new Request(['data' => ['kodekelas' => (string) $kamar->kodekelas, 'koderuang' => (string) $kamar->koderuang, 'namaruang' => 'RUANG '.$kamar->namaruang, 'kapasitas' => (string) ($kamar->kapasitastotal ?? 0), 'tersedia' => (string) $tersedia, 'tersediapria' => (string) ($kamar->kapasitaspria ?? 0), 'tersediawanita' => (string) ($kamar->kapasitaswanita ?? 0), 'tersediapriawanita' => (string) ($kamar->kapasitaspriawanita ?? 0)]]);
            (new AplicaresController)->update_ketersediaan_kamar($req);
        } catch (\Throwable) {
        }
    }
}
