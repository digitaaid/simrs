<?php

namespace App\Livewire\Penunjang;

use App\Livewire\Concerns\HandlesHasilIndex;
use App\Models\HasilPenunjang;
use Livewire\Component;

class HasilPenunjangIndex extends Component
{
    use HandlesHasilIndex;

    protected function hasilModelClass(): string
    {
        return HasilPenunjang::class;
    }

    protected function hasilStorageFolder(): string
    {
        return 'penunjang';
    }

    protected function hasilFilePrefix(): string
    {
        return 'FILE';
    }

    protected function hasilLabel(): string
    {
        return 'Hasil Penunjang';
    }

    protected function hasilExportSlug(): string
    {
        return 'hasil_penunjang';
    }

    public function render()
    {
        $items = $this->fetchPaginatedHasil();

        return view('livewire.penunjang.hasil-penunjang-index', compact('items'))
            ->title('Penunjang Lainnya');
    }
}
