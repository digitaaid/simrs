<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Rujukan VClaim BPJS')]
class Rujukan extends Component
{
    use InteractsWithVclaim;

    public string $asalFaskes = '1'; // 1 = FKTP, 2 = RS (FKTL)
    public string $nomorrujukan = '';
    public string $nomorkartu = '';
    public string $tglMulai = '';
    public string $tglAkhir = '';

    public array $rujukans = [];
    public array $rujukanKeluars = [];
    public ?int $jumlahSep = null;
    public string $selectedNoRujukan = '';

    public function mount(): void
    {
        $this->tglMulai = now()->startOfMonth()->format('Y-m-d');
        $this->tglAkhir = now()->format('Y-m-d');
    }

    public function cariByNomor(): void
    {
        $this->validate([
            'asalFaskes' => 'required|in:1,2',
            'nomorrujukan' => 'required',
        ]);

        $this->rujukans = [];
        $this->jumlahSep = null;
        $endpoint = $this->asalFaskes === '1' ? 'rujukan_nomor' : 'rujukan_rs_nomor';
        $res = $this->callVclaim($endpoint, ['nomorrujukan' => trim($this->nomorrujukan)], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $rujukan = data_get($res, 'response.rujukan');
            if ($rujukan) {
                $this->rujukans = [json_decode(json_encode($rujukan), true)];
            }
        }
    }

    public function cariByKartu(): void
    {
        $this->validate([
            'asalFaskes' => 'required|in:1,2',
            'nomorkartu' => 'required|digits:13',
        ]);

        $this->rujukans = [];
        $this->jumlahSep = null;
        $endpoint = $this->asalFaskes === '1' ? 'rujukan_peserta' : 'rujukan_rs_peserta';
        $res = $this->callVclaim($endpoint, ['nomorkartu' => trim($this->nomorkartu)], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->rujukans = $this->toArrayList(data_get($res, 'response.rujukan', []));
        }
    }

    public function cekJumlahSep(string $noRujukan): void
    {
        $this->selectedNoRujukan = $noRujukan;
        $this->jumlahSep = null;
        $res = $this->callVclaim('rujukan_jumlah_sep', [
            'jenisRujukan' => $this->asalFaskes,
            'nomorRujukan' => $noRujukan,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->jumlahSep = (int) data_get($res, 'response.jumlahSEP', 0);
        }
    }

    public function cariRujukanKeluar(): void
    {
        $this->validate([
            'tglMulai' => 'required|date',
            'tglAkhir' => 'required|date|after_or_equal:tglMulai',
        ]);

        $this->rujukanKeluars = [];
        $res = $this->callVclaim('list_rujukan_keluar', [
            'tglMulai' => $this->tglMulai,
            'tglAkhir' => $this->tglAkhir,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->rujukanKeluars = $this->toArrayList(data_get($res, 'response.list', []));
        }
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.rujukan');
    }
}
