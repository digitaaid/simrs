<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('PRB (Program Rujuk Balik)')]
class PrbIndex extends Component
{
    use InteractsWithVclaim;

    public string $activeTab = 'list';

    // Filter Data PRB
    public string $tglMulai = '';
    public string $tglAkhir = '';
    public string $cariNoSrb = '';
    public string $cariNoSep = '';

    // Filter Potensi PRB
    public string $tahun = '';
    public string $bulan = '';

    public array $prbList = [];
    public array $potensiList = [];
    public ?array $detailPrb = null;

    // Form Insert / Update PRB
    public bool $openForm = false;
    public bool $isEdit = false;
    public string $noSrb = '';
    public string $noSep = '';
    public string $noKartu = '';
    public string $alamat = '';
    public string $email = '';
    public string $programPRB = '';
    public string $kodeDPJP = '';
    public string $keterangan = '';
    public string $saran = '';

    public array $programPrbOptions = [];
    public array $obatList = [];

    // Pencarian Obat Generik PRB
    public string $cariObat = '';
    public array $obatOptions = [];

    public function mount(): void
    {
        $this->tglMulai = now()->startOfMonth()->format('Y-m-d');
        $this->tglAkhir = now()->format('Y-m-d');
        $this->tahun = now()->format('Y');
        $this->bulan = now()->format('m');
    }

    public function cariByTanggal(): void
    {
        $this->validate([
            'tglMulai' => 'required|date',
            'tglAkhir' => 'required|date|after_or_equal:tglMulai',
        ]);

        $this->prbList = [];
        $res = $this->callVclaim('prb_tanggal', [
            'tglMulai' => $this->tglMulai,
            'tglAkhir' => $this->tglAkhir,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->prbList = $this->toArrayList(data_get($res, 'response.prb.list', []));
        }
    }

    public function cariByNomor(?string $noSrb = null, ?string $noSep = null): void
    {
        $srb = trim($noSrb ?? $this->cariNoSrb);
        $sep = trim($noSep ?? $this->cariNoSep);

        if ($noSrb === null) {
            $this->validate([
                'cariNoSrb' => 'required',
                'cariNoSep' => 'required',
            ]);
        }

        $this->detailPrb = null;
        $res = $this->callVclaim('prb_nomor', [
            'noSrb' => $srb,
            'noSep' => $sep,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $prb = data_get($res, 'response.prb');
            $this->detailPrb = $prb ? json_decode(json_encode($prb), true) : null;
        }
    }

    public function tutupDetail(): void
    {
        $this->detailPrb = null;
    }

    public function cariPotensi(): void
    {
        $this->validate([
            'tahun' => 'required|digits:4',
            'bulan' => 'required',
        ]);

        $this->potensiList = [];
        $res = $this->callVclaim('prb_potensi', [
            'tahun' => $this->tahun,
            'bulan' => $this->bulan,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->potensiList = $this->toArrayList(data_get($res, 'response.list', []));
        }
    }

    public function bukaForm(?string $noSep = null, ?string $noKartu = null): void
    {
        $this->reset(['noSrb', 'noSep', 'noKartu', 'alamat', 'email', 'programPRB', 'kodeDPJP', 'keterangan', 'saran', 'cariObat', 'obatOptions']);
        $this->isEdit = false;
        $this->noSep = $noSep ?? '';
        $this->noKartu = $noKartu ?? '';
        $this->obatList = [
            ['kdObat' => '', 'nmObat' => '', 'signa1' => '1', 'signa2' => '1', 'jmlObat' => '10'],
        ];
        $this->loadProgramPrbOptions();
        $this->openForm = true;
        $this->detailPrb = null;
        $this->activeTab = 'list';
    }

    public function editPrb(string $noSrb, string $noSep): void
    {
        $res = $this->callVclaim('prb_nomor', [
            'noSrb' => $noSrb,
            'noSep' => $noSep,
        ]);

        if (data_get($res, 'metadata.code') != 200) {
            return;
        }

        $prb = data_get($res, 'response.prb');
        $this->isEdit = true;
        $this->noSrb = (string) data_get($prb, 'noSRB', $noSrb);
        $this->noSep = (string) data_get($prb, 'noSEP', $noSep);
        $this->noKartu = (string) data_get($prb, 'peserta.noKartu', '');
        $this->alamat = (string) data_get($prb, 'peserta.alamat', '');
        $this->email = (string) data_get($prb, 'peserta.email', '');
        $this->programPRB = trim((string) data_get($prb, 'programPRB.kode', ''));
        $this->kodeDPJP = (string) data_get($prb, 'DPJP.kode', '');
        $this->keterangan = (string) data_get($prb, 'keterangan', '');
        $this->saran = (string) data_get($prb, 'saran', '');

        $obats = $this->toArrayList(data_get($prb, 'obat.obat', []));
        $this->obatList = collect($obats)->map(fn ($item) => [
            'kdObat' => $item['kdObat'] ?? '',
            'nmObat' => $item['nmObat'] ?? '',
            'signa1' => $item['signa1'] ?? '1',
            'signa2' => $item['signa2'] ?? '1',
            'jmlObat' => $item['jmlObat'] ?? '1',
        ])->values()->toArray();

        if (empty($this->obatList)) {
            $this->obatList = [['kdObat' => '', 'nmObat' => '', 'signa1' => '1', 'signa2' => '1', 'jmlObat' => '10']];
        }

        $this->loadProgramPrbOptions();
        $this->openForm = true;
        $this->detailPrb = null;
    }

    public function tutupForm(): void
    {
        $this->openForm = false;
    }

    public function updatedCariObat(): void
    {
        $keyword = trim($this->cariObat);
        if (mb_strlen($keyword) < 3) {
            $this->obatOptions = [];
            return;
        }

        $res = $this->callVclaim('ref_obat_prb', ['obat' => $keyword], flashSuccess: false, flashError: false);
        if (data_get($res, 'metadata.code') == 200) {
            $this->obatOptions = collect(data_get($res, 'response.list', []))->map(fn ($item) => [
                'kode' => data_get($item, 'kode', ''),
                'nama' => data_get($item, 'nama', ''),
            ])->toArray();
        } else {
            $this->obatOptions = [];
        }
    }

    public function pilihObat(array $obat): void
    {
        // Isi baris kosong pertama atau tambahkan baris baru
        foreach ($this->obatList as $idx => $row) {
            if (trim($row['kdObat'] ?? '') === '') {
                $this->obatList[$idx]['kdObat'] = $obat['kode'];
                $this->obatList[$idx]['nmObat'] = $obat['nama'];
                $this->cariObat = '';
                $this->obatOptions = [];
                return;
            }
        }

        $this->obatList[] = [
            'kdObat' => $obat['kode'],
            'nmObat' => $obat['nama'],
            'signa1' => '1',
            'signa2' => '1',
            'jmlObat' => '10',
        ];
        $this->cariObat = '';
        $this->obatOptions = [];
    }

    public function tambahObat(): void
    {
        $this->obatList[] = ['kdObat' => '', 'nmObat' => '', 'signa1' => '1', 'signa2' => '1', 'jmlObat' => '10'];
    }

    public function hapusObat(int $index): void
    {
        unset($this->obatList[$index]);
        $this->obatList = array_values($this->obatList);
    }

    public function simpanPrb(): void
    {
        $rules = [
            'noSep' => 'required',
            'alamat' => 'required',
            'email' => 'required|email',
            'kodeDPJP' => 'required',
            'keterangan' => 'required',
            'saran' => 'required',
            'obatList' => 'required|array|min:1',
            'obatList.*.kdObat' => 'required',
            'obatList.*.signa1' => 'required',
            'obatList.*.signa2' => 'required',
            'obatList.*.jmlObat' => 'required|numeric|min:1',
        ];

        if ($this->isEdit) {
            $rules['noSrb'] = 'required';
        } else {
            $rules['noKartu'] = 'required';
            $rules['programPRB'] = 'required';
        }

        $this->validate($rules);

        $obatPayload = collect($this->obatList)->map(fn ($item) => [
            'kdObat' => trim($item['kdObat']),
            'signa1' => (string) trim($item['signa1']),
            'signa2' => (string) trim($item['signa2']),
            'jmlObat' => (string) trim($item['jmlObat']),
        ])->values()->toArray();

        $user = (string) (auth()->id() ?? auth()->user()->name ?? '1');

        if ($this->isEdit) {
            $res = $this->callVclaim('prb_update', [
                'noSrb' => trim($this->noSrb),
                'noSep' => trim($this->noSep),
                'alamat' => trim($this->alamat),
                'email' => trim($this->email),
                'kodeDPJP' => trim($this->kodeDPJP),
                'keterangan' => trim($this->keterangan),
                'saran' => trim($this->saran),
                'user' => $user,
                'obat' => $obatPayload,
            ], flashSuccess: true);
        } else {
            $res = $this->callVclaim('prb_insert', [
                'noSep' => trim($this->noSep),
                'noKartu' => trim($this->noKartu),
                'alamat' => trim($this->alamat),
                'email' => trim($this->email),
                'programPRB' => trim($this->programPRB),
                'kodeDPJP' => trim($this->kodeDPJP),
                'keterangan' => trim($this->keterangan),
                'saran' => trim($this->saran),
                'user' => $user,
                'obat' => $obatPayload,
            ], flashSuccess: true);
        }

        if (data_get($res, 'metadata.code') == 200) {
            $this->openForm = false;
            $this->cariByTanggal();
        }
    }

    public function hapusPrb(string $noSrb, string $noSep): void
    {
        $res = $this->callVclaim('prb_delete', [
            'noSrb' => $noSrb,
            'noSep' => $noSep,
            'user' => (string) (auth()->id() ?? auth()->user()->name ?? '1'),
        ]);

        if (data_get($res, 'metadata.code') == 200) {
            $this->prbList = array_values(array_filter(
                $this->prbList,
                fn ($item) => ($item['noSRB'] ?? '') !== $noSrb
            ));
            flash(data_get($res, 'metadata.message', 'Sukses') . ' - Data PRB telah dihapus', 'success');
        }
    }

    private function loadProgramPrbOptions(): void
    {
        if (!empty($this->programPrbOptions)) {
            return;
        }

        $this->programPrbOptions = Cache::remember('vclaim_ref_diagnosa_prb', now()->addDay(), function () {
            $res = $this->callVclaim('ref_diagnosa_prb', [], flashSuccess: false, flashError: false);
            if (data_get($res, 'metadata.code') != 200) {
                return [];
            }
            return collect(data_get($res, 'response.list', []))->map(fn ($item) => [
                'kode' => trim((string) data_get($item, 'kode', '')),
                'nama' => (string) data_get($item, 'nama', ''),
            ])->values()->toArray();
        });
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.prb-index');
    }
}
