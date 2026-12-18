<?php

namespace App\Livewire\Radiologi;

use App\Livewire\Concerns\HandlesHasilIndex;
use App\Models\HasilRadiologi;
use Livewire\Component;

class HasilRadiologiIndex extends Component
{
    use HandlesHasilIndex;

    protected function hasilModelClass(): string
    {
        return HasilRadiologi::class;
    }

    protected function hasilStorageFolder(): string
    {
        return 'radiologi';
    }

    protected function hasilFilePrefix(): string
    {
        return 'RAD';
    }

    protected function hasilLabel(): string
    {
        return 'Hasil Radiologi';
    }

    protected function hasilExportSlug(): string
    {
        return 'hasil_radiologi';
    }

    public function render()
    {
        $items = $this->fetchPaginatedHasil();

        return view('livewire.radiologi.hasil-radiologi-index', compact('items'))
            ->title('Hasil Radiologi');
    }
}
