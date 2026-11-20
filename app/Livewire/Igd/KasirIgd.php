<?php

namespace App\Livewire\Igd;

use App\Models\Kunjungan;
use Livewire\Component;

class KasirIgd extends Component
{
    public $unitType = 'igd';
    public $tanggal;
    public $search = '';

    public function mount()
    {
        if (request()->routeIs('kasir.ranap*')) {
            $this->unitType = 'ranap';
        } elseif (request()->routeIs('kasir.rajal*')) {
            $this->unitType = 'rajal';
        }
        $this->tanggal = request('tanggal', now()->format('Y-m-d'));
    }

    public function getPageTitleProperty(): string
    {
        return match ($this->unitType) {
            'ranap' => 'Kasir Rawat Inap',
            'rajal' => 'Kasir Rawat Jalan',
            default => 'Kasir IGD',
        };
    }

    public function getProsesRouteNameProperty(): string
    {
        return match ($this->unitType) {
            'ranap' => 'kasir.ranap.proses',
            'rajal' => 'kasir.rajal.proses',
            default => 'kasir.igd.proses',
        };
    }

    public function render()
    {
        $this->tanggal = $this->tanggal ?: now()->format('Y-m-d');

        $query = Kunjungan::with(['units', 'dokters', 'jaminans', 'pic1', 'pic4', 'layanans', 'resepfarmasidetails']);

        if ($this->unitType === 'ranap') {
            $query->where('jeniskunjungan', 6);
        } elseif ($this->unitType === 'rajal') {
            $query->whereIn('jeniskunjungan', [1, 2, 3, 4]);
        } else {
            $query->where('jeniskunjungan', 5);
        }

        if (trim($this->search) !== '') {
            $search = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', $search)
                    ->orWhere('norm', 'like', $search)
                    ->orWhere('kode', 'like', $search)
                    ->orWhere('sep', 'like', $search)
                    ->orWhere('nomorkartu', 'like', $search);
            })->limit(100);
        } elseif ($this->tanggal) {
            if ($this->unitType === 'rajal') {
                $query->whereDate('tgl_masuk', $this->tanggal);
            } else {
                $query->where(function ($q) {
                    $q->whereDate('tgl_masuk', $this->tanggal)
                        ->orWhere(function ($sub) {
                            $sub->whereDate('tgl_masuk', '<=', $this->tanggal)
                                ->whereDate('tgl_pulang', '>=', $this->tanggal);
                        })
                        ->orWhere('status', 1);
                });
            }
        }

        $kunjungans = $query->orderByDesc('tgl_masuk')->get();

        return view('livewire.igd.kasir-igd', compact('kunjungans'))->title($this->pageTitle);
    }
}
