<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Health\Commands\DispatchQueueCheckJobsCommand;
use Spatie\Health\Commands\RunHealthChecksCommand;
use Spatie\Health\Enums\Status;
use Spatie\Health\Models\HealthCheckResultHistoryItem;
use Spatie\Health\ResultStores\ResultStore;

class HealthCheckController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('admin');

        $filterStatus = (string) $request->query('filterStatus', '');
        $filterCheck = (string) $request->query('filterCheck', '');
        $perPage = (int) $request->query('perPage', 15);
        $perPage = in_array($perPage, [15, 30, 50, 100], true) ? $perPage : 15;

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
            ->when($filterStatus !== '', fn ($q) => $q->where('status', $filterStatus))
            ->when($filterCheck !== '', fn ($q) => $q->where('check_name', $filterCheck))
            ->latest('ended_at')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn ($item): array => [
                'id' => $item->id,
                'check_label' => $item->check_label,
                'check_name' => $item->check_name,
                'status' => $item->status,
                'short_summary' => $item->short_summary,
                'notification_message' => $item->notification_message,
                'ended_at' => $item->ended_at ? Carbon::parse($item->ended_at)->timezone(config('app.timezone'))->format('d/m/Y H:i:s') : null,
            ]);

        return Inertia::render('admin/HealthCheck', [
            'filters' => ['filterStatus' => $filterStatus, 'filterCheck' => $filterCheck, 'perPage' => $perPage],
            'lastRanAt' => $lastRanAt?->format('d/m/Y H:i:s'),
            'summary' => $summary,
            'checkResults' => $checkResults->map(fn ($r): array => [
                'name' => $r->name,
                'label' => $r->label,
                'status' => $r->status,
                'short_summary' => $r->shortSummary,
                'notification_message' => $r->notificationMessage,
            ])->values(),
            'checkNames' => $checkNames->map(fn ($c): array => [
                'check_name' => $c->check_name,
                'check_label' => $c->check_label,
            ])->values(),
            'historyItems' => $historyItems,
        ]);
    }

    public function run(): RedirectResponse
    {
        $this->authorize('admin');

        try {
            Artisan::call(DispatchQueueCheckJobsCommand::class);
            Artisan::call(RunHealthChecksCommand::class, [
                '--no-notification' => true,
            ]);

            return back()->with('success', 'Pemeriksaan kesehatan sistem berhasil dijalankan.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menjalankan pemeriksaan kesehatan sistem: '.$e->getMessage());
        }
    }
}
