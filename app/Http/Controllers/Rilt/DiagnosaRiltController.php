<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Models\DataDiagnosa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DiagnosaRiltController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));

        $items = DataDiagnosa::query()
            ->when($search !== '', fn ($q) => $q->where('nama', 'like', '%'.$search.'%'))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('rajal/DiagnosaIndex', [
            'items' => $items,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:data_diagnosas,id'],
            'nama' => ['required', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama diagnosa wajib diisi.',
        ]);

        if (! empty($validated['id'])) {
            $record = DataDiagnosa::findOrFail((int) $validated['id']);
            $record->update(['nama' => trim($validated['nama'])]);
            $msg = 'Data diagnosa berhasil diperbarui.';
        } else {
            DataDiagnosa::create(['nama' => trim($validated['nama'])]);
            $msg = 'Data diagnosa berhasil ditambahkan.';
        }

        return redirect()->back()->with('success', $msg);
    }

    public function destroy(DataDiagnosa $diagnosa): RedirectResponse
    {
        $diagnosa->delete();

        return redirect()->back()->with('success', 'Data diagnosa berhasil dihapus.');
    }
}
