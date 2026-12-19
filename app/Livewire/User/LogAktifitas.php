<?php

namespace App\Livewire\User;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class LogAktifitas extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';

    public string $filterUser = '';

    public string $filterActivity = '';

    public string $filterStatus = '';

    public string $tanggalMulai = '';

    public string $tanggalAkhir = '';

    public int $perPage = 20;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterUser(): void
    {
        $this->resetPage();
    }

    public function updatingFilterActivity(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingTanggalMulai(): void
    {
        $this->resetPage();
    }

    public function updatingTanggalAkhir(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function setHariIni(): void
    {
        $today = Carbon::today()->format('Y-m-d');
        $this->tanggalMulai = $today;
        $this->tanggalAkhir = $today;
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->reset([
            'search',
            'filterUser',
            'filterActivity',
            'filterStatus',
            'tanggalMulai',
            'tanggalAkhir',
        ]);
        $this->perPage = 20;
        $this->resetPage();
    }

    public function render()
    {
        $query = ActivityLog::with('causer')->orderByDesc('created_at');

        if ($this->search !== '') {
            $keyword = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($keyword) {
                $q->where('log_name', 'like', $keyword)
                    ->orWhere('description', 'like', $keyword)
                    ->orWhere('ip_address', 'like', $keyword)
                    ->orWhereHasMorph('causer', [User::class], function ($uq) use ($keyword) {
                        $uq->where('name', 'like', $keyword)
                            ->orWhere('username', 'like', $keyword);
                    });
            });
        }

        if ($this->filterUser === '0') {
            $query->whereNull('causer_id');
        } elseif ($this->filterUser !== '') {
            $query->where('causer_type', User::class)
                ->where('causer_id', $this->filterUser);
        }

        if ($this->filterActivity === 'MJKN') {
            $query->where('log_name', 'like', 'MJKN -%');
        } elseif ($this->filterActivity === 'AUTH') {
            $query->where(function ($q) {
                $q->where('log_name', 'like', 'Login%')
                    ->orWhere('log_name', 'like', 'Logout%')
                    ->orWhere('log_name', 'like', 'Register%');
            });
        } elseif ($this->filterActivity === 'DB') {
            $query->where('log_name', 'like', 'DB %');
        } elseif ($this->filterActivity !== '') {
            $query->where('log_name', $this->filterActivity);
        }

        if ($this->filterStatus === 'berhasil') {
            $query->where(function ($q) {
                $q->where('description', 'like', 'Berhasil%')
                    ->orWhere('log_name', 'like', '%Berhasil');
            });
        } elseif ($this->filterStatus === 'gagal') {
            $query->where(function ($q) {
                $q->where('description', 'like', 'Gagal%')
                    ->orWhere('log_name', 'like', '%Gagal');
            });
        }

        if ($this->tanggalMulai !== '') {
            $query->whereDate('created_at', '>=', $this->tanggalMulai);
        }

        if ($this->tanggalAkhir !== '') {
            $query->whereDate('created_at', '<=', $this->tanggalAkhir);
        }

        $logs = $query->paginate($this->perPage);

        $activityList = ActivityLog::query()
            ->whereNotNull('log_name')
            ->select('log_name')
            ->distinct()
            ->orderBy('log_name')
            ->pluck('log_name');

        $userList = User::query()
            ->whereIn(
                'id',
                ActivityLog::query()
                    ->where('causer_type', User::class)
                    ->whereNotNull('causer_id')
                    ->select('causer_id')
                    ->distinct()
            )
            ->orderBy('name')
            ->get(['id', 'name', 'username']);

        return view('livewire.user.log-aktifitas', [
            'logs' => $logs,
            'activityList' => $activityList,
            'userList' => $userList,
        ])->title('Log Aktifitas');
    }
}
