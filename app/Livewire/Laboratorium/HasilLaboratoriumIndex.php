<?php

namespace App\Livewire\Laboratorium;

use App\Livewire\Concerns\HandlesHasilIndex;
use App\Models\HasilLaboratorium;
use Livewire\Component;

class HasilLaboratoriumIndex extends Component
{
    use HandlesHasilIndex;

    protected function hasilModelClass(): string
    {
        return HasilLaboratorium::class;
    }

    protected function hasilStorageFolder(): string
    {
        return 'laboratorium';
    }

    protected function hasilFilePrefix(): string
    {
        return 'LAB';
    }

    protected function hasilLabel(): string
    {
        return 'Hasil Laboratorium';
    }

    protected function hasilExportSlug(): string
    {
        return 'hasil_laboratorium';
    }

    public function render()
    {
        $items = $this->fetchPaginatedHasil();

        return view('livewire.laboratorium.hasil-laboratorium-index', compact('items'))
            ->title('Hasil Laboratorium');
    }
}
