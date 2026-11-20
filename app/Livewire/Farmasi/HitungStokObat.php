<?php

namespace App\Livewire\Farmasi;

use App\Models\Obat;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class HitungStokObat extends Component
{
    public $stokminus, $stokterbatas, $obataktif;

    public function mount()
    {
        $obats = Obat::select(['id', 'stok_minimum', 'status'])
            ->withSum('stoks', 'jumlah_satuan')
            ->withSum('reseps', 'jumlah')
            ->get();

        $this->stokminus = $obats->filter(function ($obat) {
            return $obat->real_stok < 0;
        })->count();
        $this->stokterbatas = $obats->filter(function ($obat) {
            $stokmin = $obat->stok_minimum ?? 0;
            return $obat->real_stok < $stokmin;
        })->count();
        $this->obataktif = $obats->where('status', 1)->count();
    }
    public function render()
    {
        return view('livewire.farmasi.hitung-stok-obat');
    }
}
