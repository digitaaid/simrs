<?php

namespace App\Livewire\Radiologi;

use App\Livewire\Concerns\HandlesHasilUploadModal;
use App\Models\HasilRadiologi;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalRadiologi extends Component
{
    use HandlesHasilUploadModal;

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

    public function render()
    {
        $rads = $this->fetchPaginatedHasil();

        return view('livewire.radiologi.modal-radiologi', compact('rads'));
    }
}
