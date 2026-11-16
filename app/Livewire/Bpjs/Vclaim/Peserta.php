<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Peserta BPJS')]
class Peserta extends Component
{
    use InteractsWithVclaim;

    public string $tanggal = '';
    public string $nomorkartu = '';
    public string $nik = '';
    public ?array $peserta = null;

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function cariNIK(): void
    {
        $this->validate([
            'nik' => 'required|digits:16',
            'tanggal' => 'required|date',
        ]);

        $this->cariPeserta('peserta_nik', [
            'nik' => trim($this->nik),
            'tanggal' => $this->tanggal,
        ]);
    }

    public function cariNomorKartu(): void
    {
        $this->validate([
            'nomorkartu' => 'required|digits:13',
            'tanggal' => 'required|date',
        ]);

        $this->cariPeserta('peserta_nomorkartu', [
            'nomorkartu' => trim($this->nomorkartu),
            'tanggal' => $this->tanggal,
        ]);
    }

    private function cariPeserta(string $endpoint, array $params): void
    {
        $this->peserta = null;
        $res = $this->callVclaim($endpoint, $params, flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $data = data_get($res, 'response.peserta');
            $this->peserta = $data ? json_decode(json_encode($data), true) : null;
        }
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.peserta');
    }
}
