<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\PagePerformanceLog;
use App\Services\PerformanceMonitorService;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class MonitoringPerforma extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $activeTab = 'ranking';

    public string $search = '';

    public string $filterType = '';

    public string $filterCategory = '';

    public string $filterUser = '';

    public string $tanggalMulai = '';

    public string $tanggalAkhir = '';

    public string $sortBy = 'avg_duration_ms';

    public int $perPage = 15;

    public int $chartMinutes = 60;

    public bool $autoRefresh = false;

    public ?int $selectedLogId = null;

    /** @var array<string, mixed>|null */
    public ?array $selectedLogDetail = null;

    public function mount(): void
    {
        $this->authorize('admin');

        $this->tanggalMulai = Carbon::now()->subDays(6)->format('Y-m-d');
        $this->tanggalAkhir = Carbon::today()->format('Y-m-d');
    }

    public function updatingSearch(): void
    {
        $this->resetAllPages();
    }

    public function updatingFilterType(): void
    {
        $this->resetAllPages();
    }

    public function updatingFilterCategory(): void
    {
        $this->resetAllPages();
    }

    public function updatingFilterUser(): void
    {
        $this->resetAllPages();
    }

    public function updatingTanggalMulai(): void
    {
        $this->resetAllPages();
    }

    public function updatingTanggalAkhir(): void
    {
        $this->resetAllPages();
    }

    public function updatingSortBy(): void
    {
        $this->resetPage('pagesPage');
    }

    public function updatingPerPage(): void
    {
        $this->resetAllPages();
    }

    public function updatedChartMinutes(int $value): void
    {
        $this->chartMinutes = in_array($value, [30, 60, 120, 360], true) ? $value : 60;
    }

    public function toggleAutoRefresh(): void
    {
        $this->autoRefresh = ! $this->autoRefresh;
    }

    public function switchTab(string $tab): void
    {
        if (in_array($tab, ['ranking', 'logs'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function setRentangHari(int $days): void
    {
        $days = max(0, min($days, 90));
        $this->tanggalMulai = Carbon::today()->subDays($days)->format('Y-m-d');
        $this->tanggalAkhir = Carbon::today()->format('Y-m-d');
        $this->resetAllPages();
    }

    public function resetFilter(): void
    {
        $this->reset([
            'search',
            'filterType',
            'filterCategory',
            'filterUser',
        ]);
        $this->sortBy = 'avg_duration_ms';
        $this->perPage = 15;
        $this->tanggalMulai = Carbon::now()->subDays(6)->format('Y-m-d');
        $this->tanggalAkhir = Carbon::today()->format('Y-m-d');
        $this->resetAllPages();
    }

    public function inspectPath(string $path, ?string $component = null): void
    {
        $this->search = $component ?: $path;
        $this->activeTab = 'logs';
        $this->resetPage('logsPage');
    }

    public function showLogDetail(int $logId): void
    {
        $this->authorize('admin');

        $log = PagePerformanceLog::with('user:id,name,username')->find($logId);
        if (! $log) {
            $this->dispatch('performance-toast', type: 'warning', message: 'Data log performa tidak ditemukan.');

            return;
        }

        $this->selectedLogId = $log->id;
        $this->selectedLogDetail = [
            'id' => $log->id,
            'created_at' => $log->created_at?->format('d/m/Y H:i:s'),
            'user' => $log->user ? "{$log->user->name} ({$log->user->username})" : 'Guest / Sistem',
            'request_type' => $log->request_type,
            'method' => $log->method,
            'route_name' => $log->route_name ?: '-',
            'path' => $log->path,
            'livewire_component' => $log->livewire_component ?: '-',
            'livewire_action' => $log->livewire_action ?: '-',
            'status_code' => $log->status_code,
            'duration_ms' => $log->duration_ms,
            'query_count' => $log->query_count,
            'query_time_ms' => $log->query_time_ms,
            'slowest_query_ms' => $log->slowest_query_ms,
            'slowest_query_sql' => $log->slowest_query_sql,
            'memory_mb' => $log->memory_mb,
            'ip_address' => $log->ip_address ?: '-',
        ];
    }

    public function closeLogDetail(): void
    {
        $this->selectedLogId = null;
        $this->selectedLogDetail = null;
    }

    public function pruneOldLogs(PerformanceMonitorService $service, int $days = 7): void
    {
        $this->authorize('admin');

        try {
            $deleted = $service->pruneOlderThan($days);

            activity('DB Delete - Log Performa Halaman')->log("Berhasil menghapus {$deleted} log performa halaman lebih lama dari {$days} hari.");

            $message = $deleted > 0
                ? "Berhasil menghapus {$deleted} log performa yang lebih lama dari {$days} hari."
                : "Tidak ada log performa yang lebih lama dari {$days} hari.";

            flash($message, 'success');
            $this->dispatch('performance-toast', type: 'success', message: $message);
            $this->resetAllPages();
        } catch (\Throwable $e) {
            flash('Gagal membersihkan log performa lama.', 'danger');
            $this->dispatch('performance-toast', type: 'error', message: 'Gagal membersihkan log performa lama.');
        }
    }

    public function clearAllLogs(PerformanceMonitorService $service): void
    {
        $this->authorize('admin');

        try {
            $deleted = $service->clearAll();

            activity('DB Delete - Log Performa Halaman')->log("Berhasil menghapus seluruh log performa halaman ({$deleted} baris).");

            $message = "Berhasil menghapus seluruh log performa ({$deleted} baris).";
            flash($message, 'success');
            $this->dispatch('performance-toast', type: 'success', message: $message);
            $this->closeLogDetail();
            $this->resetAllPages();
        } catch (\Throwable $e) {
            flash('Gagal menghapus seluruh log performa.', 'danger');
            $this->dispatch('performance-toast', type: 'error', message: 'Gagal menghapus seluruh log performa.');
        }
    }

    public function render(PerformanceMonitorService $service)
    {
        $filters = [
            'search' => $this->search,
            'request_type' => $this->filterType,
            'category' => $this->filterCategory,
            'user_id' => $this->filterUser,
            'tanggal_mulai' => $this->tanggalMulai,
            'tanggal_akhir' => $this->tanggalAkhir,
        ];

        $summary = $service->getSummary($filters);
        $chartData = $service->getPerMinuteChartData($filters, $this->chartMinutes);
        $heavyPages = $this->activeTab === 'ranking'
            ? $service->getHeavyPages($filters, $this->sortBy, $this->perPage)
            : null;
        $requestLogs = $this->activeTab === 'logs'
            ? $service->getRequestLogs($filters, $this->perPage)
            : null;

        return view('livewire.admin.monitoring-performa', [
            'summary' => $summary,
            'chartData' => $chartData,
            'heavyPages' => $heavyPages,
            'requestLogs' => $requestLogs,
            'userList' => $service->getTrackedUsers(),
            'warningMs' => $service->warningThresholdMs(),
            'slowMs' => $service->slowThresholdMs(),
            'highQueryThreshold' => $service->highQueryThreshold(),
            'isEnabled' => (bool) config('performance.enabled', true),
        ])->title('Monitoring Performa Halaman');
    }

    private function resetAllPages(): void
    {
        $this->resetPage('pagesPage');
        $this->resetPage('logsPage');
    }
}
