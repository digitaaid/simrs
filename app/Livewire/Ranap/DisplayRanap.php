<?php

namespace App\Livewire\Ranap;

use App\Models\Bed;
use App\Models\Kamar;
use Livewire\Component;

class DisplayRanap extends Component
{
    public $kamars, $beds, $ranaps;

    public function render()
    {
        $this->kamars = Kamar::with('beds')->get();
        $this->beds = Bed::get();

        return view('livewire.ranap.display-ranap')
            ->layout('components.layouts.layout_display', [
                'title' => 'Display Rawat Inap',
            ]);
    }
}
