<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Exports\LogAktifitasExport;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LogAktifitasController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $this->extractFilters($request);
        $query = $this->buildFilteredQuery($filters);

        $logs = $query->paginate($filters['per_page'])->withQueryString()->through(function (ActivityLog $a) {
            $changes = $a->attribute_changes?->toArray() ?? [];

            return [
                'id' => $a->id,
                'created_at' => $a->created_at?->format('d/m/Y H:i:s'),
                'created_human' => $a->created_at?->diffForHumans(),
                'causer' => $a->causer?->name ?? 'Sistem / Anonim',
                'log_name' => $a->log_name,
                'event' => $a->event,
                'description' => $a->description,
                'changed' => array_keys($changes['attributes'] ?? $changes['old'] ?? []),
                'ip_address' => $a->ip_address,
                'browser' => $a->browser,
                'platform' => $a->platform,
            ];
        });

        $activityList = ActivityLog::query()->whereNotNull('log_name')->select('log_name')->distinct()->orderBy('log_name')->pluck('log_name');
        $userList = User::query()
            ->whereIn('id', ActivityLog::query()->where('causer_type', User::class)->whereNotNull('causer_id')->select('causer_id')->distinct())
            ->orderBy('name')->get(['id', 'name', 'username']);

        return Inertia::render('admin/LogAktifitasIndex', [
            'logs' => $logs,
            'activityList' => $activityList,
            'userList' => $userList,
            'filters' => $filters,
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $request->validate([
            'format' => ['nullable', 'in:xlsx,csv'],
            'mulai' => ['nullable', 'date_format:Y-m-d'],
            'akhir' => array_filter([
                'nullable',
                'date_format:Y-m-d',
                $request->filled('mulai') ? 'after_or_equal:mulai' : null,
            ]),
        ], [
            'akhir.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal awal.',
        ]);

        $filters = $this->extractFilters($request);
        $format = strtolower((string) $request->query('format', 'xlsx')) === 'csv' ? 'csv' : 'xlsx';
        $writerType = $format === 'csv' ? ExcelWriter::CSV : ExcelWriter::XLSX;
        $filename = 'log-aktifitas-'.now()->format('Ymd-His').'.'.$format;

        $query = $this->buildFilteredQuery($filters);
        $totalExported = (clone $query)->count();

        activity('Export - Log Aktifitas')
            ->causedBy($request->user())
            ->withProperties([
                'format' => $format,
                'total_rows' => $totalExported,
                'has_search' => $filters['search'] !== '',
                'filter_user' => $filters['user'] !== '' ? $filters['user'] : null,
                'filter_activity' => $filters['activity'] !== '' ? $filters['activity'] : null,
                'filter_status' => $filters['status'] !== '' ? $filters['status'] : null,
                'mulai' => $filters['mulai'] !== '' ? $filters['mulai'] : null,
                'akhir' => $filters['akhir'] !== '' ? $filters['akhir'] : null,
            ])
            ->log("Berhasil mengekspor {$totalExported} catatan log aktifitas ({$format})");

        return Excel::download(new LogAktifitasExport($query), $filename, $writerType);
    }

    /**
     * @return array{search: string, user: string, activity: string, status: string, mulai: string, akhir: string, per_page: int}
     */
    private function extractFilters(Request $request): array
    {
        $perPage = (int) $request->query('per_page', 20);

        return [
            'search' => trim((string) $request->query('search', '')),
            'user' => (string) $request->query('user', ''),
            'activity' => (string) $request->query('activity', ''),
            'status' => (string) $request->query('status', ''),
            'mulai' => (string) $request->query('mulai', ''),
            'akhir' => (string) $request->query('akhir', ''),
            'per_page' => in_array($perPage, [10, 20, 50, 100], true) ? $perPage : 20,
        ];
    }

    /**
     * @param  array{search: string, user: string, activity: string, status: string, mulai: string, akhir: string, per_page: int}  $filters
     * @return Builder<ActivityLog>
     */
    private function buildFilteredQuery(array $filters): Builder
    {
        $query = ActivityLog::with('causer')->orderByDesc('created_at');

        if ($filters['search'] !== '') {
            $keyword = '%'.$filters['search'].'%';
            $query->where(function ($q) use ($keyword) {
                $q->where('log_name', 'like', $keyword)
                    ->orWhere('description', 'like', $keyword)
                    ->orWhere('ip_address', 'like', $keyword)
                    ->orWhereHasMorph('causer', [User::class], function ($uq) use ($keyword) {
                        $uq->where('name', 'like', $keyword)->orWhere('username', 'like', $keyword);
                    });
            });
        }

        if ($filters['user'] === '0') {
            $query->whereNull('causer_id');
        } elseif ($filters['user'] !== '') {
            $query->where('causer_type', User::class)->where('causer_id', $filters['user']);
        }

        if ($filters['activity'] === 'MJKN') {
            $query->where('log_name', 'like', 'MJKN -%');
        } elseif ($filters['activity'] === 'AUTH') {
            $query->where(function ($q) {
                $q->where('log_name', 'like', 'Login%')
                    ->orWhere('log_name', 'like', 'Logout%')
                    ->orWhere('log_name', 'like', 'Register%');
            });
        } elseif ($filters['activity'] === 'DB') {
            $query->where('log_name', 'like', 'DB %');
        } elseif ($filters['activity'] !== '') {
            $query->where('log_name', $filters['activity']);
        }

        if ($filters['status'] === 'berhasil') {
            $query->where(fn ($q) => $q->where('description', 'like', 'Berhasil%')->orWhere('log_name', 'like', '%Berhasil'));
        } elseif ($filters['status'] === 'gagal') {
            $query->where(fn ($q) => $q->where('description', 'like', 'Gagal%')->orWhere('log_name', 'like', '%Gagal'));
        }

        if ($filters['mulai'] !== '') {
            $query->whereDate('created_at', '>=', $filters['mulai']);
        }
        if ($filters['akhir'] !== '') {
            $query->whereDate('created_at', '<=', $filters['akhir']);
        }

        return $query;
    }
}
