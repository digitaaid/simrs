<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\Controller;
use App\Models\PagePerformanceLog;
use App\Services\PerformanceMonitorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class MonitoringPerformaController extends Controller
{
    public function index(Request $request, PerformanceMonitorService $service): Response
    {
        $this->authorize('admin');

        $tab = in_array($request->query('tab'), ['ranking', 'logs'], true) ? (string) $request->query('tab') : 'ranking';
        $chartMinutes = (int) $request->query('chartMinutes', 60);
        $chartMinutes = in_array($chartMinutes, [30, 60, 120, 360], true) ? $chartMinutes : 60;
        $perPage = (int) $request->query('perPage', 15);
        $perPage = in_array($perPage, [15, 30, 50, 100], true) ? $perPage : 15;

        $sortBy = (string) $request->query('sortBy', 'avg_duration_ms');
        $allowedSorts = ['avg_duration_ms', 'max_duration_ms', 'total_duration_ms', 'avg_query_count', 'slow_hits', 'avg_memory_mb', 'total_hits'];
        $sortBy = in_array($sortBy, $allowedSorts, true) ? $sortBy : 'avg_duration_ms';

        $tanggalMulai = $this->validDate($request->query('tanggalMulai')) ?? Carbon::now()->subDays(6)->format('Y-m-d');
        $tanggalAkhir = $this->validDate($request->query('tanggalAkhir')) ?? Carbon::today()->format('Y-m-d');

        $filterState = [
            'search' => trim((string) $request->query('search', '')),
            'filterType' => (string) $request->query('filterType', ''),
            'filterCategory' => (string) $request->query('filterCategory', ''),
            'filterUser' => (string) $request->query('filterUser', ''),
            'tanggalMulai' => $tanggalMulai,
            'tanggalAkhir' => $tanggalAkhir,
        ];

        $filters = [
            'search' => $filterState['search'],
            'request_type' => $filterState['filterType'],
            'category' => $filterState['filterCategory'],
            'user_id' => $filterState['filterUser'],
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir,
        ];

        $heavyPages = $tab === 'ranking'
            ? $service->getHeavyPages($filters, $sortBy, $perPage)->withQueryString()
            : null;
        $requestLogs = $tab === 'logs'
            ? $service->getRequestLogs($filters, $perPage)->withQueryString()
            : null;

        return Inertia::render('admin/MonitoringPerforma', [
            'tab' => $tab,
            'filters' => $filterState + [
                'sortBy' => $sortBy,
                'perPage' => $perPage,
                'chartMinutes' => $chartMinutes,
            ],
            'summary' => $service->getSummary($filters),
            'chartData' => $service->getPerMinuteChartData($filters, $chartMinutes),
            'heavyPages' => $heavyPages,
            'requestLogs' => $requestLogs?->through(fn (PagePerformanceLog $log): array => [
                'id' => $log->id,
                'created_at' => $log->created_at?->format('d/m/Y H:i:s'),
                'user' => $log->user ? "{$log->user->name} ({$log->user->username})" : 'Guest / Sistem',
                'request_type' => $log->request_type,
                'method' => $log->method,
                'path' => $log->path,
                'livewire_component' => $log->livewire_component,
                'livewire_action' => $log->livewire_action,
                'status_code' => $log->status_code,
                'duration_ms' => $log->duration_ms,
                'query_count' => $log->query_count,
                'memory_mb' => $log->memory_mb,
            ]),
            'userList' => $service->getTrackedUsers()->map(fn ($u): array => [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
            ])->values(),
            'warningMs' => $service->warningThresholdMs(),
            'slowMs' => $service->slowThresholdMs(),
            'highQueryThreshold' => $service->highQueryThreshold(),
            'isEnabled' => (bool) config('performance.enabled', true),
        ]);
    }

    public function show(int $log): JsonResponse
    {
        $this->authorize('admin');

        $record = PagePerformanceLog::with('user:id,name,username')->find($log);
        if (! $record) {
            return response()->json(['message' => 'Data log performa tidak ditemukan.'], 404);
        }

        return response()->json([
            'id' => $record->id,
            'created_at' => $record->created_at?->format('d/m/Y H:i:s'),
            'user' => $record->user ? "{$record->user->name} ({$record->user->username})" : 'Guest / Sistem',
            'request_type' => $record->request_type,
            'method' => $record->method,
            'route_name' => $record->route_name ?: '-',
            'path' => $record->path,
            'livewire_component' => $record->livewire_component ?: '-',
            'livewire_action' => $record->livewire_action ?: '-',
            'status_code' => $record->status_code,
            'duration_ms' => $record->duration_ms,
            'query_count' => $record->query_count,
            'query_time_ms' => $record->query_time_ms,
            'slowest_query_ms' => $record->slowest_query_ms,
            'slowest_query_sql' => $record->slowest_query_sql,
            'memory_mb' => $record->memory_mb,
            'ip_address' => $record->ip_address ?: '-',
        ]);
    }

    public function prune(Request $request, PerformanceMonitorService $service): RedirectResponse
    {
        $this->authorize('admin');

        $days = (int) $request->input('days', 7);
        $days = max(1, min($days, 365));

        try {
            $deleted = $service->pruneOlderThan($days);

            activity('DB Delete - Log Performa Halaman')->log("Berhasil menghapus {$deleted} log performa halaman lebih lama dari {$days} hari.");

            $message = $deleted > 0
                ? "Berhasil menghapus {$deleted} log performa yang lebih lama dari {$days} hari."
                : "Tidak ada log performa yang lebih lama dari {$days} hari.";

            return back()->with('success', $message);
        } catch (\Throwable) {
            return back()->with('error', 'Gagal membersihkan log performa lama.');
        }
    }

    public function clear(PerformanceMonitorService $service): RedirectResponse
    {
        $this->authorize('admin');

        try {
            $deleted = $service->clearAll();

            activity('DB Delete - Log Performa Halaman')->log("Berhasil menghapus seluruh log performa halaman ({$deleted} baris).");

            return back()->with('success', "Berhasil menghapus seluruh log performa ({$deleted} baris).");
        } catch (\Throwable) {
            return back()->with('error', 'Gagal menghapus seluruh log performa.');
        }
    }

    private function validDate(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }
}
