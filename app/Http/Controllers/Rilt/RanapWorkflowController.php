<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Models\Bed;
use App\Models\Kamar;
use App\Models\Kunjungan;
use App\Models\Unit;
use App\Services\Rilt\PemakaianBmhpRajalService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RanapWorkflowController extends Controller
{
    private function visits(Request $request): array
    {
        $search = trim((string) $request->query('search', ''));

        return Kunjungan::with(['units', 'dokters', 'beds'])->where('jeniskunjungan', 6)
            ->where(function ($q) {
                $q->where('status', 1)->orWhereDate('tgl_masuk', now()->toDateString());
            })
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('norm', 'like', "%{$search}%")))
            ->orderByDesc('tgl_masuk')->limit(150)->get()->map(fn ($v) => ['id' => $v->id, 'kode' => $v->kode, 'nama' => $v->nama, 'norm' => $v->norm, 'unit' => $v->units?->nama, 'dokter' => $v->dokters?->nama, 'bed' => $v->beds?->nomorbed, 'tgl_masuk' => (string) $v->tgl_masuk])->all();
    }

    public function keperawatan(Request $request): Response
    {
        return Inertia::render('ranap/RanapQueue', ['title' => 'Keperawatan Rawat Inap', 'kind' => 'keperawatan', 'rows' => $this->visits($request)]);
    }

    public function pemeriksaan(Request $request): Response
    {
        return Inertia::render('ranap/RanapQueue', ['title' => 'Pemeriksaan Rawat Inap', 'kind' => 'pemeriksaan', 'rows' => $this->visits($request)]);
    }

    public function bmhp(Request $request): Response
    {
        $date = $request->query('tanggal', now()->toDateString());

        return Inertia::render('ranap/RanapBmhp', app(PemakaianBmhpRajalService::class)->getRanapIndexData($date));
    }

    public function storeBmhp(Request $request)
    {
        $data = $request->validate(['kunjungan_id' => ['required', 'integer', 'exists:kunjungans,id'], 'obat_id' => ['required', 'integer', 'exists:obats,id'], 'jumlah' => ['required', 'integer', 'min:1'], 'keterangan' => ['nullable', 'string', 'max:1000']]);
        app(PemakaianBmhpRajalService::class)->simpanRanap($data, (int) $request->user()->id, $request->user()->name);

        return back()->with('success', 'Pemakaian BMHP dicatat dan dikirim ke Farmasi untuk ditelaah.');
    }

    public function destroyBmhp(int $id)
    {
        app(PemakaianBmhpRajalService::class)->hapusRanap($id);

        return back()->with('success', 'Pemakaian BMHP dibatalkan. Stok dikoreksi bila sudah ditelaah.');
    }

    public function display(): Response
    {
        $rooms = Kamar::with(['beds' => fn ($q) => $q->with('kunjunganAktif')])->get()->map(fn ($k) => ['nama' => $k->namaruang, 'kelas' => $k->kodekelas, 'beds' => $k->beds->map(fn ($b) => ['nomor' => $b->nomorbed, 'status' => (int) $b->status, 'terisi' => $b->kunjunganAktif?->nama])->all()]);

        return Inertia::render('ranap/DisplayRanap', ['rooms' => $rooms, 'totalBed' => $rooms->sum(fn ($r) => count($r['beds'])), 'updatedAt' => now()->toIso8601String()]);
    }

    public function beds(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));

        return Inertia::render('ranap/KamarBedIndex', ['rooms' => Kamar::with('units')->withCount('beds')->when($search !== '', fn ($q) => $q->where('namaruang', 'like', "%{$search}%"))->orderBy('namaruang')->get(), 'beds' => Bed::with('kunjunganAktif')->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('nomorbed', 'like', "%{$search}%")->orWhere('namaruang', 'like', "%{$search}%")))->orderBy('namaruang')->limit(400)->get(), 'units' => Unit::where('jenis', 'Pelayanan Rawat Inap')->orderBy('nama')->get(['id', 'nama'])]);
    }

    public function storeRoom(Request $request)
    {
        $d = $request->validate(['unit_id' => ['required', 'exists:units,id'], 'kodekelas' => ['required', 'string', 'max:30'], 'kapasitastotal' => ['required', 'integer', 'min:0'], 'kapasitaspria' => ['nullable', 'integer', 'min:0'], 'kapasitaswanita' => ['nullable', 'integer', 'min:0'], 'kapasitaspriawanita' => ['nullable', 'integer', 'min:0']]);
        $unit = Unit::findOrFail($d['unit_id']);
        Kamar::updateOrCreate(['unit_id' => $unit->id, 'koderuang' => $unit->kode], ['namaruang' => $unit->nama, 'kodekelas' => $d['kodekelas'], 'kapasitastotal' => $d['kapasitastotal'], 'kapasitaspria' => $d['kapasitaspria'] ?? 0, 'kapasitaswanita' => $d['kapasitaswanita'] ?? 0, 'kapasitaspriawanita' => $d['kapasitaspriawanita'] ?? 0, 'status' => 1, 'user' => $request->user()->id, 'pic' => $request->user()->name]);

        return back()->with('success', 'Data kamar tersimpan.');
    }

    public function storeBed(Request $request)
    {
        $d = $request->validate(['kamar_id' => ['required', 'exists:kamars,id'], 'nomorbed' => ['required', 'string', 'max:50'], 'bedpria' => ['nullable', 'boolean'], 'bedwanita' => ['nullable', 'boolean']]);
        $room = Kamar::findOrFail($d['kamar_id']);
        Bed::updateOrCreate(['id' => $request->integer('id') ?: null], ['nomorbed' => $d['nomorbed'], 'koderuang' => $room->koderuang, 'namaruang' => $room->namaruang, 'unit_id' => $room->unit_id, 'kamar_id' => $room->id, 'bedpria' => $d['bedpria'] ?? 1, 'bedwanita' => $d['bedwanita'] ?? 1, 'status' => 0, 'user' => $request->user()->id, 'pic' => $request->user()->name]);

        return back()->with('success', 'Data bed tersimpan.');
    }

    public function deleteBed(Bed $bed)
    {
        abort_if($bed->kunjunganAktif()->exists(), 409, 'Bed sedang digunakan pasien aktif.');
        $bed->delete();

        return back()->with('success','Data bed dihapus.');
    }
}
