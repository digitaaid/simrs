<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Lembar Pengajuan Klaim (LPK)')]
class LembarPengajuanKlaim extends Component
{
    use InteractsWithVclaim;

    public string $tanggal = '';
    public string $jenispelayanan = '2';
    public array $lpks = [];

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function cari(): void
    {
        $this->validate([
            'tanggal' => 'required|date',
            'jenispelayanan' => 'required|in:1,2',
        ]);

        $this->lpks = [];
        $res = $this->callVclaim('data_lpk', [
            'tanggal' => $this->tanggal,
            'jenispelayanan' => $this->jenispelayanan,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $items = data_get($res, 'response.lpk.list') ?? data_get($res, 'response.list', []);
            $this->lpks = $this->toArrayList($items);
        }
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.lembar-pengajuan-klaim');
    }
}
