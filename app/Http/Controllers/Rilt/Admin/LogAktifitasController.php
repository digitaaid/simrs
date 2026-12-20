<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LogAktifitasController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $filterUser = (string) $request->query('user', '');
        $filterActivity = (string) $request->query('activity', '');
        $filterStatus = (string) $request->query('status', '');
        $mulai = (string) $request->query('mulai', '');
        $akhir = (string) $request->query('akhir', '');
        $perPage = in_array((int) $request->query('per_page', 20), [10, 20, 50, 100], true) ? (int) $request->query('per_page', 20) : 20;

        $query = ActivityLog::with('causer')->orderByDesc('created_at');

        if ($search !== '') {
            $keyword = '%'.$search.'%';
            $query->where(function ($q) use ($keyword) {
                $q->where('log_name', 'like', $keyword)
                    ->orWhere('description', 'like', $keyword)
                    ->orWhere('ip_address', 'like', $keyword)
                    ->orWhereHasMorph('causer', [User::class], function ($uq) use ($keyword) {
                        $uq->where('name', 'like', $keyword)->orWhere('username', 'like', $keyword);
                    });
            });
        }

        if ($filterUser === '0') {
            $query->whereNull('causer_id');
        } elseif ($filterUser !== '') {
            $query->where('causer_type', User::class)->where('causer_id', $filterUser);
        }

        if ($filterActivity === 'MJKN') {
            $query->where('log_name', 'like', 'MJKN -%');
        } elseif ($filterActivity === 'AUTH') {
            $query->where(function ($q) {
                $q->where('log_name', 'like', 'Login%')
                    ->orWhere('log_name', 'like', 'Logout%')
                    ->orWhere('log_name', 'like', 'Register%');
            });
        } elseif ($filterActivity === 'DB') {
            $query->where('log_name', 'like', 'DB %');
        } elseif ($filterActivity !== '') {
            $query->where('log_name', $filterActivity);
        }

        if ($filterStatus === 'berhasil') {
            $query->where(fn ($q) => $q->where('description', 'like', 'Berhasil%')->orWhere('log_name', 'like', '%Berhasil'));
        } elseif ($filterStatus === 'gagal') {
            $query->where(fn ($q) => $q->where('description', 'like', 'Gagal%')->orWhere('log_name', 'like', '%Gagal'));
        }

        if ($mulai !== '') {
            $query->whereDate('created_at', '>=', $mulai);
        }
        if ($akhir !== '') {
            $query->whereDate('created_at', '<=', $akhir);
        }

        $logs = $query->paginate($perPage)->withQueryString()->through(function (ActivityLog $a) {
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
            'filters' => ['search' => $search, 'user' => $filterUser, 'activity' => $filterActivity, 'status' => $filterStatus, 'mulai' => $mulai, 'akhir' => $akhir, 'per_page' => $perPage],
        ]);
    }
}
