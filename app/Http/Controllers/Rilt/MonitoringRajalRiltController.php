<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MonitoringRajalRiltController extends Controller
{
    public function index(Request $request): Response
    {
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }
        $kodepoli = trim((string) $request->query('kodepoli', ''));

        $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $baseQuery = Antrian::query()
            ->whereBetween('tanggalperiksa', [$start->toDateString(), $end->toDateString()])
            ->when($kodepoli !== '', fn ($q) => $q->where('kodepoli', $kodepoli));

        $summary = [
            'total' => (clone $baseQuery)->count(),
            'selesai' => (clone $baseQuery)->where('taskid', 5)->count(),
            'batal' => (clone $baseQuery)->where('taskid', 99)->count(),
            'proses' => (clone $baseQuery)->whereIn('taskid', [1, 2, 3, 4])->count(),
            'jkn' => (clone $baseQuery)->where('jenispasien', 'JKN')->count(),
            'non_jkn' => (clone $baseQuery)->where('jenispasien', '!=', 'JKN')->count(),
        ];

        $dailyRows = (clone $baseQuery)
            ->selectRaw('tanggalperiksa, COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN taskid = 5 THEN 1 ELSE 0 END) as selesai')
            ->selectRaw('SUM(CASE WHEN taskid = 99 THEN 1 ELSE 0 END) as batal')
            ->selectRaw('SUM(CASE WHEN taskid IN (1,2,3,4) THEN 1 ELSE 0 END) as proses')
            ->selectRaw("SUM(CASE WHEN jenispasien = 'JKN' THEN 1 ELSE 0 END) as jkn")
            ->groupBy('tanggalperiksa')
            ->orderBy('tanggalperiksa')
            ->get()
            ->map(fn ($row): array => [
                'tanggal' => (string) $row->tanggalperiksa,
                'total' => (int) $row->total,
                'selesai' => (int) $row->selesai,
                'batal' => (int) $row->batal,
                'proses' => (int) $row->proses,
                'jkn' => (int) $row->jkn,
                'non_jkn' => max(0, (int) $row->total - (int) $row->jkn),
            ])
            ->values();

        $units = Unit::where('jenis', 'Pelayanan Rawat Jalan')
            ->orderBy('nama')
            ->get(['kode', 'nama']);

        return Inertia::render('rajal/MonitoringRajalIndex', [
            'summary' => $summary,
            'dailyRows' => $dailyRows,
            'units' => $units,
            'filters' => [
                'bulan' => $bulan,
                'kodepoli' => $kodepoli,
            ],
        ]);
    }
}
