<?php

namespace App\Livewire\Ranap;

use App\Models\Bed;
use App\Models\Kamar;
use Livewire\Component;

class DisplayRanap extends Component
{
    public function render()
    {
        $kamars = Kamar::with('beds')->get();
        $beds = $kamars->pluck('beds')->flatten();

        return view('livewire.ranap.display-ranap', compact('kamars', 'beds'))
            ->layout('components.layouts.layout_display', [
                'title' => 'Display Rawat Inap',
            ]);
    }
}
