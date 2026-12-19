<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Services\Rilt\PemakaianBmhpRajalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PemakaianBmhpRajalController extends Controller
{
    public function __construct(private readonly PemakaianBmhpRajalService $service) {}

    public function index(Request $request): Response
    {
        $tanggal = $request->validate(['tanggal' => ['nullable', 'date']])['tanggal'] ?? now()->toDateString();
        $search = (string) $request->query('search', '');

        return Inertia::render('rajal/PemakaianBmhpRajalIndex', $this->service->getIndexData($tanggal, $search));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kunjungan_id' => ['required', 'integer', 'exists:kunjungans,id'],
            'obat_id' => ['required', 'integer', 'exists:obats,id'],
            'depo' => ['required', 'string', 'in:FARMASI UTAMA,DEPO IGD,DEPO RAWAT INAP,GUDANG FARMASI'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);
        $this->service->simpan($data, (int) $request->user()->id, $request->user()->name);

        return back()->with('success', 'Pemakaian BMHP dicatat dan dikirim ke Farmasi untuk ditelaah.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->service->hapus($id);

        return back()->with('success', 'Pemakaian BMHP dibatalkan. Stok dikoreksi bila sebelumnya sudah ditelaah Farmasi.');
    }
}
