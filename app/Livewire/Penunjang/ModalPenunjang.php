<?php

namespace App\Livewire\Penunjang;

use App\Livewire\Concerns\HandlesHasilUploadModal;
use App\Models\HasilPenunjang;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalPenunjang extends Component
{
    use HandlesHasilUploadModal;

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

    public function render()
    {
        $rads = $this->fetchPaginatedHasil();

        return view('livewire.penunjang.modal-penunjang', compact('rads'));
    }
}
