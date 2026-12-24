<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Keuangan;

use App\Exports\JaminanExport;
use App\Exports\TindakanExport;
use App\Http\Controllers\Controller;
use App\Imports\JaminanImport;
use App\Imports\TindakanImport;
use App\Models\Jaminan;
use App\Models\Tindakan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MasterKeuanganRiltController extends Controller
{
    /**
     * Halaman Data Tarif Tindakan.
     */
    public function tindakan(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $tindakans = Tindakan::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('nama', 'like', "%{$search}%")
                ->orWhere('klasifikasi', 'like', "%{$search}%")
                ->orWhere('jenispasien', 'like', "%{$search}%")
                ->orWhere('kode_icd9', 'like', "%{$search}%")
                ->orWhere('nama_icd9', 'like', "%{$search}%")
                ->orWhere('kode_snomed', 'like', "%{$search}%")
                ->orWhere('pic', 'like', "%{$search}%")))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Tindakan $t) => [
                'id' => $t->id,
                'nama' => $t->nama,
                'klasifikasi' => $t->klasifikasi,
                'jenispasien' => $t->jenispasien,
                'jasa_rs' => (float) $t->jasa_rs,
                'jasa_pelayanan' => (float) $t->jasa_pelayanan,
                'jasa_dokter' => (float) $t->jasa_dokter,
                'harga' => (float) $t->harga,
                'kode_icd9' => $t->kode_icd9,
                'nama_icd9' => $t->nama_icd9,
                'kode_snomed' => $t->kode_snomed,
                'status' => (int) $t->status,
                'pic' => $t->pic,
                'updated_at' => $t->updated_at?->format('Y-m-d H:i'),
            ]);

        return Inertia::render('keuangan/TindakanIndex', [
            'tindakans' => $tindakans,
            'search' => $search,
        ]);
    }

    /**
     * Simpan atau perbarui Data Tarif Tindakan.
     */
    public function saveTindakan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:tindakans,id'],
            'nama' => ['required', 'string', 'max:255'],
            'klasifikasi' => ['required', 'string', 'max:255'],
            'jenispasien' => ['required', 'in:SEMUA,JKN,NON-JKN'],
            'jasa_rs' => ['required', 'numeric', 'min:0'],
            'jasa_pelayanan' => ['required', 'numeric', 'min:0'],
            'jasa_dokter' => ['required', 'numeric', 'min:0'],
            'kode_icd9' => ['nullable', 'string', 'max:50'],
            'nama_icd9' => ['nullable', 'string', 'max:255'],
            'kode_snomed' => ['nullable', 'string', 'max:100'],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        $totalKomponen = (float) $data['jasa_rs'] + (float) $data['jasa_pelayanan'] + (float) $data['jasa_dokter'];
        $harga = $totalKomponen > 0 ? $totalKomponen : (float) ($data['harga'] ?? 0);
        $tindakan = ! empty($data['id']) ? Tindakan::findOrFail($data['id']) : new Tindakan;
        $tindakan->fill([
            'nama' => trim($data['nama']),
            'klasifikasi' => trim($data['klasifikasi']),
            'jenispasien' => $data['jenispasien'],
            'jasa_rs' => $data['jasa_rs'],
            'jasa_pelayanan' => $data['jasa_pelayanan'],
            'jasa_dokter' => $data['jasa_dokter'],
            'harga' => $harga,
            'kode_icd9' => $data['kode_icd9'] ?? null,
            'nama_icd9' => $data['nama_icd9'] ?? null,
            'kode_snomed' => $data['kode_snomed'] ?? null,
            'status' => (int) ($data['status'] ?? 1),
            'user' => (string) $request->user()->id,
            'pic' => $request->user()->name,
        ]);
        $tindakan->save();

        return back()->with('success', "Tarif tindakan {$tindakan->nama} berhasil disimpan.");
    }

    public function destroyTindakan(Tindakan $tindakan): RedirectResponse
    {
        $tindakan->delete();

        return back()->with('success', 'Tarif tindakan berhasil dihapus.');
    }

    public function importTindakan(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'mimes:xlsx', 'max:10240']]);
        Excel::import(new TindakanImport, $request->file('file')->getRealPath());

        return back()->with('success', 'Import tarif tindakan berhasil.');
    }

    public function exportTindakan(): BinaryFileResponse
    {
        return Excel::download(new TindakanExport, 'tindakan_backup_'.now()->format('Y-m-d').'.xlsx');
    }

    /**
     * Halaman Data Jaminan.
     */
    public function jaminan(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $jaminans = Jaminan::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%")))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Jaminan $j) => [
                'id' => $j->id,
                'kode' => $j->kode,
                'nama' => $j->nama,
                'slug' => $j->slug,
                'status' => (int) ($j->status ?? 1),
                'pic' => $j->pic,
                'updated_at' => $j->updated_at?->format('Y-m-d H:i'),
            ]);

        return Inertia::render('keuangan/JaminanIndex', [
            'jaminans' => $jaminans,
            'search' => $search,
        ]);
    }

    public function saveJaminan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:jaminans,id'],
            'kode' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        $jaminan = ! empty($data['id']) ? Jaminan::findOrFail($data['id']) : new Jaminan;
        $jaminan->fill([
            'kode' => trim($data['kode']),
            'nama' => trim($data['nama']),
            'slug' => trim((string) ($data['slug'] ?? '')) ?: str($data['nama'])->slug()->toString(),
            'status' => (int) ($data['status'] ?? 1),
            'user' => (string) $request->user()->id,
            'pic' => $request->user()->name,
        ]);
        $jaminan->save();

        return back()->with('success', "Data jaminan {$jaminan->nama} berhasil disimpan.");
    }

    public function destroyJaminan(Jaminan $jaminan): RedirectResponse
    {
        $jaminan->delete();

        return back()->with('success', 'Data jaminan berhasil dihapus.');
    }

    public function importJaminan(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'mimes:xlsx', 'max:10240']]);
        Excel::import(new JaminanImport, $request->file('file')->getRealPath());

        return back()->with('success', 'Import data jaminan berhasil.');
    }

    public function exportJaminan(): BinaryFileResponse
    {
        return Excel::download(new JaminanExport, 'jaminan_backup_'.now()->format('Y-m-d').'.xlsx');
    }
}
