<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Unit;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RajalMasterController extends Controller
{
    public function pemeriksaan(Request $request): Response
    {
        $date = $request->query('tanggalperiksa', now()->toDateString());
        $search = trim((string) $request->query('search', ''));
        $rows = Antrian::with(['kunjungan.units', 'kunjungan.dokters', 'asesmenrajal', 'pic1'])
            ->where('taskid', '>=', 3)->where('taskid', '!=', 99)->whereNotNull('kunjungan_id')->whereHas('kunjungan')
            ->when($date !== '', fn ($q) => $q->where('tanggalperiksa', $date))
            ->when($search !== '', fn ($q) => $q->filterSearchKeyword($search))
            ->orderBy('taskid')->limit(200)->get()->map(fn ($a) => ['id' => $a->id, 'kode' => $a->kodebooking, 'nomor' => $a->nomorantrean, 'tanggal' => $a->tanggalperiksa, 'nama' => $a->kunjungan?->nama, 'norm' => $a->kunjungan?->norm, 'unit' => $a->kunjungan?->units?->nama, 'dokter' => $a->kunjungan?->dokters?->nama, 'taskid' => (int) $a->taskid, 'asesmen' => $a->asesmenrajal?->status_asesmen_dokter, 'pic' => $a->pic1?->name]);

        return Inertia::render('rajal/PemeriksaanRajalIndex', ['rows' => $rows, 'tanggal' => $date, 'search' => $search]);
    }

    public function units(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));

        return Inertia::render('rajal/UnitIndex', ['units' => Unit::when($search !== '', fn ($q) => $q->where('nama', 'like', "%{$search}%"))->orderBy('nama')->paginate(30)->withQueryString(), 'search' => $search]);
    }

    public function saveUnit(Request $request)
    {
        $d = $request->validate(['id' => ['nullable', 'integer', 'exists:units,id'], 'nama' => ['required', 'string', 'max:255'], 'kode' => ['required', 'string', 'max:50'], 'kodejkn' => ['nullable', 'string', 'max:50'], 'jenis' => ['nullable', 'string', 'max:100'], 'lokasi' => ['nullable', 'string', 'max:255']]);
        $unit = isset($d['id']) ? Unit::findOrFail($d['id']) : new Unit;
        $unit->fill($d);
        $unit->status = 1;
        $unit->user = (string) $request->user()->id;
        $unit->pic = $request->user()->name;
        $unit->save();

        return back()->with('success', 'Data unit tersimpan.');
    }

    public function deleteUnit(Unit $unit)
    {
        $unit->delete();

        return back()->with('success', 'Data unit dihapus.');
    }

    public function schedules(Request $request): Response
    {
        $rows = JadwalDokter::with(['dokter', 'unit'])->orderBy('hari')->paginate(30)->withQueryString();

        return Inertia::render('rajal/JadwalDokterIndex', ['rows' => $rows, 'dokters' => Dokter::orderBy('nama')->get(['kode', 'nama']), 'units' => Unit::where('jenis', 'Pelayanan Rawat Jalan')->orderBy('nama')->get(['kode', 'nama'])]);
    }

    public function saveSchedule(Request $request)
    {
        $d = $request->validate(['id' => ['nullable', 'integer', 'exists:jadwal_dokters,id'], 'hari' => ['required', 'integer', 'between:0,6'], 'kodedokter' => ['required', 'exists:dokters,kode'], 'kodepoli' => ['required', 'exists:units,kode'], 'mulai' => ['required', 'date_format:H:i'], 'selesai' => ['required', 'date_format:H:i', 'after:mulai'], 'kuota_jkn' => ['required', 'integer', 'min:0'], 'kuota_nonjkn' => ['required', 'integer', 'min:0'], 'huruf' => ['required', 'string', 'max:10']]);
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $dokter = Dokter::where('kode', $d['kodedokter'])->firstOrFail();
        $unit = Unit::where('kode', $d['kodepoli'])->firstOrFail();
        $jadwal = isset($d['id']) ? JadwalDokter::findOrFail($d['id']) : new JadwalDokter;
        $jadwal->fill(['hari' => (string) $d['hari'], 'namahari' => $hari[$d['hari']], 'kodedokter' => $dokter->kode, 'namadokter' => $dokter->nama, 'kodepoli' => $unit->kode, 'kodesubspesialis' => $unit->kode, 'namapoli' => $unit->nama, 'namasubspesialis' => $unit->nama, 'jampraktek' => $d['mulai'].'-'.$d['selesai'], 'kuota_jkn' => $d['kuota_jkn'], 'kuota_nonjkn' => $d['kuota_nonjkn'], 'kapasitas' => $d['kuota_jkn'] + $d['kuota_nonjkn'], 'huruf' => strtoupper($d['huruf']), 'user' => (string) $request->user()->id, 'pic' => $request->user()->name]);
        $jadwal->save();

        return back()->with('success', 'Jadwal dokter tersimpan.');
    }

    public function deleteSchedule(JadwalDokter $jadwal)
    {
        $jadwal->delete();

        return back()->with('success','Jadwal dokter dinonaktifkan.');
    }
}
