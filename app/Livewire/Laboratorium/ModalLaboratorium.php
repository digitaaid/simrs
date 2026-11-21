<?php

namespace App\Livewire\Laboratorium;

use App\Livewire\Concerns\HandlesHasilUploadModal;
use App\Models\HasilLaboratorium;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalLaboratorium extends Component
{
    use HandlesHasilUploadModal;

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

    public function render()
    {
        $labs = $this->fetchPaginatedHasil();

        return view('livewire.laboratorium.modal-laboratorium', compact('labs'));
    }
}
