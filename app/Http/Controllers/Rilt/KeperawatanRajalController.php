<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Services\Rilt\KeperawatanRajalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KeperawatanRajalController extends Controller
{
    public function __construct(
        protected KeperawatanRajalService $service
    ) {}

    /**
     * Tampilkan halaman daftar antrian Keperawatan Rawat Jalan (RILT).
     */
    public function index(Request $request): Response
    {
        $data = $this->service->getIndexData([
            'tanggalperiksa' => $request->query('tanggalperiksa'),
            'jadwal' => $request->query('jadwal'),
            'search' => $request->query('search'),
        ]);

        return Inertia::render('rajal/KeperawatanRajalIndex', $data);
    }

    /**
     * Tampilkan halaman proses pemeriksaan perawat Rawat Jalan (RILT).
     */
    public function proses(string $kodebooking): Response
    {
        return Inertia::render(
            'rajal/KeperawatanRajalProses',
            $this->service->getProsesData($kodebooking)
        );
    }

    /**
     * Tandai antrian telah selesai pemeriksaan perawat.
     */
    public function selesaiPerawat(string $kodebooking): RedirectResponse
    {
        $res = $this->service->selesaiPerawat($kodebooking, (int) auth()->id());

        if (! $res['ok']) {
            return back()->with('error', $res['message']);
        }

        $params = array_filter([
            'tanggalperiksa' => $res['tanggalperiksa'],
            'jadwal' => $res['jadwal'],
        ], fn (mixed $v): bool => $v !== null && $v !== '');

        return redirect()
            ->route('rilt.keperawatan.rajal.index', $params)
            ->with('success', $res['message']);
    }
}
