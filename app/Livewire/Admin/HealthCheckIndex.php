<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Health\Commands\DispatchQueueCheckJobsCommand;
use Spatie\Health\Commands\RunHealthChecksCommand;
use Spatie\Health\Enums\Status;
use Spatie\Health\Models\HealthCheckResultHistoryItem;
use Spatie\Health\ResultStores\ResultStore;

class HealthCheckIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $filterStatus = '';

    public string $filterCheck = '';

    public int $perPage = 15;

    public bool $autoRefresh = false;

    public function mount(): void
    {
        $this->authorize('admin');
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterCheck(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->filterStatus = '';
        $this->filterCheck = '';
        $this->perPage = 15;
        $this->resetPage();
    }

    public function runChecksNow(): void
    {
        $this->authorize('admin');

        try {
            Artisan::call(DispatchQueueCheckJobsCommand::class);
            Artisan::call(RunHealthChecksCommand::class, [
                '--no-notification' => true,
            ]);

            flash('Pemeriksaan kesehatan sistem berhasil dijalankan.', 'success');
            $this->dispatch('health-toast', message: 'Pemeriksaan kesehatan sistem berhasil dijalankan.', type: 'success');
        } catch (\Throwable $e) {
            flash('Gagal menjalankan pemeriksaan kesehatan sistem: '.$e->getMessage(), 'danger');
            $this->dispatch('health-toast', message: 'Gagal menjalankan pemeriksaan kesehatan sistem.', type: 'error');
        }
    }

    public function render(): View
    {
        $latestResults = app(ResultStore::class)->latestResults();

        $checkResults = collect($latestResults !== null ? $latestResults->storedCheckResults : []);
        $lastRanAt = $latestResults?->finishedAt
            ? Carbon::instance($latestResults->finishedAt)->timezone(config('app.timezone'))
            : null;

        $summary = [
            'total' => $checkResults->count(),
            'ok' => $checkResults->where('status', Status::ok()->value)->count(),
            'warning' => $checkResults->where('status', Status::warning()->value)->count(),
            'failed' => $checkResults->whereIn('status', [Status::failed()->value, Status::crashed()->value])->count(),
            'skipped' => $checkResults->where('status', Status::skipped()->value)->count(),
        ];

        $checkNames = HealthCheckResultHistoryItem::query()
            ->select('check_name', 'check_label')
            ->distinct()
            ->orderBy('check_label')
            ->get();

        $historyItems = HealthCheckResultHistoryItem::query()
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterCheck !== '', fn ($q) => $q->where('check_name', $this->filterCheck))
            ->latest('ended_at')
            ->latest('id')
            ->paginate($this->perPage);

        return view('livewire.admin.health-check-index', [
            'checkResults' => $checkResults,
            'lastRanAt' => $lastRanAt,
            'summary' => $summary,
            'checkNames' => $checkNames,
            'historyItems' => $historyItems,
        ])->title('Health Check Sistem');
    }
}
