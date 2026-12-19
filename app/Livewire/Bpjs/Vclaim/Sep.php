<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('SEP Kunjungan')]
class Sep extends Component
{
    use InteractsWithVclaim;

    public string $tanggal = '';
    public string $jenispelayanan = '2';
    public string $search = '';
    public string $cariNoSep = '';

    public array $kunjungans = [];
    public ?array $detailSep = null;
    public bool $openModalDetail = false;
    public bool $openModalPulang = false;

    // Update tanggal pulang
    public string $pulangNoSep = '';
    public string $statusPulang = '1';
    public string $tglPulang = '';
    public string $noSuratMeninggal = '';
    public string $tglMeninggal = '';
    public string $noLPManual = '';

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
        $this->tglPulang = now()->format('Y-m-d');
    }

    public function cari(): void
    {
        $this->validate([
            'tanggal' => 'required|date',
            'jenispelayanan' => 'required|in:1,2',
        ]);

        $this->kunjungans = [];
        $res = $this->callVclaim('monitoring_data_kunjungan', [
            'jenispelayanan' => $this->jenispelayanan,
            'tanggal' => $this->tanggal,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->kunjungans = $this->toArrayList(data_get($res, 'response.sep', []));
        }
    }

    public function lihatDetail(?string $noSep = null): void
    {
        $target = trim($noSep ?? $this->cariNoSep);
        if ($target === '') {
            $this->validate(['cariNoSep' => 'required']);
        }

        $this->detailSep = null;
        $res = $this->callVclaim('sep_nomor', ['noSep' => $target], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $data = data_get($res, 'response');
            $this->detailSep = $data ? json_decode(json_encode($data), true) : null;
            $this->openModalDetail = true;
            $this->openModalPulang = false;
        }
    }

    public function tutupDetail(): void
    {
        $this->openModalDetail = false;
        $this->detailSep = null;
    }

    public function bukaModalPulang(string $noSep): void
    {
        $this->pulangNoSep = $noSep;
        $this->statusPulang = '1';
        $this->tglPulang = now()->format('Y-m-d');
        $this->reset(['noSuratMeninggal', 'tglMeninggal', 'noLPManual']);
        $this->openModalPulang = true;
        $this->openModalDetail = false;
    }

    public function tutupModalPulang(): void
    {
        $this->openModalPulang = false;
    }

    public function updateTanggalPulang(): void
    {
        $rules = [
            'pulangNoSep' => 'required',
            'statusPulang' => 'required|in:1,3,4,5',
            'tglPulang' => 'required|date',
        ];
        if ($this->statusPulang === '4') {
            $rules['noSuratMeninggal'] = 'required';
            $rules['tglMeninggal'] = 'required|date';
        }
        $this->validate($rules);

        $res = $this->callVclaim('sep_update_tanggal_pulang', [
            'noSep' => $this->pulangNoSep,
            'statusPulang' => $this->statusPulang,
            'tglPulang' => $this->tglPulang,
            'noSuratMeninggal' => $this->noSuratMeninggal,
            'tglMeninggal' => $this->tglMeninggal,
            'noLPManual' => $this->noLPManual,
            'user' => auth()->user()->name ?? 'admin',
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->openModalPulang = false;
            $this->cari();
        }
    }

    public function hapusSep(string $noSep): void
    {
        $res = $this->callVclaim('sep_delete', [
            'noSep' => $noSep,
            'user' => auth()->user()->name ?? 'admin',
        ]);

        if (data_get($res, 'metadata.code') == 200) {
            $this->kunjungans = array_values(array_filter(
                $this->kunjungans,
                fn ($item) => ($item['noSep'] ?? '') !== $noSep
            ));
            flash(data_get($res, 'metadata.message', 'Berhasil') . ' - SEP telah dihapus', 'success');
        }
    }

    #[Computed]
    public function filteredKunjungans(): array
    {
        if (trim($this->search) === '') {
            return $this->kunjungans;
        }

        $q = mb_strtolower(trim($this->search));
        return array_values(array_filter($this->kunjungans, function ($item) use ($q) {
            return str_contains(mb_strtolower($item['noSep'] ?? ''), $q)
                || str_contains(mb_strtolower($item['noKartu'] ?? ''), $q)
                || str_contains(mb_strtolower($item['nama'] ?? ''), $q)
                || str_contains(mb_strtolower($item['poli'] ?? ''), $q);
        }));
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.sep');
    }
}
