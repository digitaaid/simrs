<?php

namespace App\Livewire\Dashboard;

use App\Models\ActivityLog;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class LogIndex extends Component
{
    public function render()
    {
        $logs = ActivityLog::where('user_id', auth()->user()->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return view('livewire.dashboard.log-index', compact('logs'));
    }
}
