<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Services\DashboardKpiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardKpiController extends Controller
{
    public function index(Request $request, DashboardKpiService $service): Response
    {
        $startRaw = (string) $request->query('start_date', now()->startOfMonth()->toDateString());
        $endRaw = (string) $request->query('end_date', now()->toDateString());

        $startDate = $this->parseDateOrDefault($startRaw, now()->startOfMonth());
        $endDate = $this->parseDateOrDefault($endRaw, now());

        return Inertia::render('portal/DashboardKpi', [
            'kpi' => $service->build($startDate, $endDate),
        ]);
    }

    private function parseDateOrDefault(string $value, Carbon $fallback): Carbon
    {
        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
