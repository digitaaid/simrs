<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Surat Kontrol & SPRI')]
class SuratKontrol extends Component
{
    use InteractsWithVclaim;

    public string $formatfilter = '2';
    public string $tanggalAwal = '';
    public string $tanggalAkhir = '';

    // Form Surat Kontrol
    public string $nomorkartu = '';
    public string $noSEP = '';
    public string $tglRencanaKontrol = '';
    public string $poliKontrol = '';
    public string $kodeDokter = '';
    public string $noSuratKontrol = '';

    // Form SPRI
    public string $noSPRI = '';
    public string $spriNoKartu = '';
    public string $spriTglRencanaKontrol = '';
    public string $spriPoliKontrol = '';
    public string $spriKodeDokter = '';

    public array $suratkontrols = [];
    public array $seps = [];
    public array $polis = [];
    public array $dokters = [];

    public bool $openmodalSK = false;
    public bool $openmodalSPRI = false;

    public function mount(): void
    {
        $this->tanggalAwal = now()->startOfMonth()->format('Y-m-d');
        $this->tanggalAkhir = now()->format('Y-m-d');
        $this->tglRencanaKontrol = now()->format('Y-m-d');
        $this->spriTglRencanaKontrol = now()->format('Y-m-d');
    }

    public function modalSK(): void
    {
        if ($this->openmodalSK) {
            $this->openmodalSK = false;
            return;
        }
        $this->reset(['nomorkartu', 'noSEP', 'poliKontrol', 'kodeDokter', 'noSuratKontrol', 'seps', 'polis', 'dokters']);
        $this->tglRencanaKontrol = now()->format('Y-m-d');
        $this->openmodalSPRI = false;
        $this->openmodalSK = true;
    }

    public function modalSPRI(): void
    {
        if ($this->openmodalSPRI) {
            $this->openmodalSPRI = false;
            return;
        }
        $this->reset(['noSPRI', 'spriNoKartu', 'spriPoliKontrol', 'spriKodeDokter', 'polis', 'dokters']);
        $this->spriTglRencanaKontrol = now()->format('Y-m-d');
        $this->openmodalSK = false;
        $this->openmodalSPRI = true;
    }

    public function editSurat(string $noSurat): void
    {
        $res = $this->callVclaim('suratkontrol_nomor', ['noSuratKontrol' => $noSurat]);
        if (data_get($res, 'metadata.code') != 200) {
            return;
        }

        $data = data_get($res, 'response');
        $jnsKontrol = (string) data_get($data, 'jnsKontrol', '2');

        if ($jnsKontrol === '1') {
            $this->noSPRI = (string) data_get($data, 'noSuratKontrol', '');
            $this->spriNoKartu = (string) data_get($data, 'sep.peserta.noKartu', '');
            $this->spriTglRencanaKontrol = (string) data_get($data, 'tglRencanaKontrol', '');
            $this->spriPoliKontrol = (string) data_get($data, 'poliTujuan', '');
            $this->spriKodeDokter = (string) data_get($data, 'kodeDokter', '');
            $this->openmodalSK = false;
            $this->openmodalSPRI = true;
        } else {
            $this->noSuratKontrol = (string) data_get($data, 'noSuratKontrol', '');
            $this->nomorkartu = (string) data_get($data, 'sep.peserta.noKartu', '');
            $this->noSEP = (string) data_get($data, 'sep.noSep', '');
            $this->tglRencanaKontrol = (string) data_get($data, 'tglRencanaKontrol', '');
            $this->poliKontrol = (string) data_get($data, 'poliTujuan', '');
            $this->kodeDokter = (string) data_get($data, 'kodeDokter', '');
            $this->openmodalSPRI = false;
            $this->openmodalSK = true;
        }
    }

    public function hapusSurat(string $noSurat): void
    {
        $res = $this->callVclaim('suratkontrol_delete', [
            'user' => auth()->user()->name ?? 'admin',
            'noSuratKontrol' => $noSurat,
        ]);

        if (data_get($res, 'metadata.code') == 200) {
            $this->suratkontrols = array_values(array_filter(
                $this->suratkontrols,
                fn ($item) => ($item['noSuratKontrol'] ?? '') !== $noSurat
            ));
            flash(data_get($res, 'metadata.message', 'Berhasil') . ' - Surat telah dihapus', 'success');
        }
    }

    public function buatSuratKontrol(): void
    {
        $this->validate([
            'noSEP' => 'required',
            'tglRencanaKontrol' => 'required|date',
            'poliKontrol' => 'required',
            'kodeDokter' => 'required',
        ]);

        $user = auth()->user()->name ?? 'admin';
        if ($this->noSuratKontrol !== '') {
            $res = $this->callVclaim('suratkontrol_update', [
                'noSuratKontrol' => $this->noSuratKontrol,
                'user' => $user,
                'noSEP' => $this->noSEP,
                'poliKontrol' => $this->poliKontrol,
                'tglRencanaKontrol' => $this->tglRencanaKontrol,
                'kodeDokter' => $this->kodeDokter,
            ], flashSuccess: true);
        } else {
            $res = $this->callVclaim('suratkontrol_insert', [
                'user' => $user,
                'noSEP' => $this->noSEP,
                'poliKontrol' => $this->poliKontrol,
                'tglRencanaKontrol' => $this->tglRencanaKontrol,
                'kodeDokter' => $this->kodeDokter,
            ], flashSuccess: true);
        }

        if (data_get($res, 'metadata.code') == 200) {
            $this->openmodalSK = false;
            $this->cariDataSuratKontrol(silent: true);
        }
    }

    public function buatSPRI(): void
    {
        $this->validate([
            'spriNoKartu' => 'required',
            'spriTglRencanaKontrol' => 'required|date',
            'spriPoliKontrol' => 'required',
            'spriKodeDokter' => 'required',
        ]);

        $user = auth()->user()->name ?? 'admin';
        if ($this->noSPRI !== '') {
            $res = $this->callVclaim('spri_update', [
                'noSPRI' => $this->noSPRI,
                'kodeDokter' => $this->spriKodeDokter,
                'poliKontrol' => $this->spriPoliKontrol,
                'tglRencanaKontrol' => $this->spriTglRencanaKontrol,
                'user' => $user,
            ], flashSuccess: true);
        } else {
            $res = $this->callVclaim('spri_insert', [
                'noKartu' => $this->spriNoKartu,
                'kodeDokter' => $this->spriKodeDokter,
                'poliKontrol' => $this->spriPoliKontrol,
                'tglRencanaKontrol' => $this->spriTglRencanaKontrol,
                'user' => $user,
            ], flashSuccess: true);
        }

        if (data_get($res, 'metadata.code') == 200) {
            $this->openmodalSPRI = false;
            $this->cariDataSuratKontrol(silent: true);
        }
    }

    public function cariSEP(): void
    {
        $this->validate(['nomorkartu' => 'required']);
        $this->seps = [];
        $res = $this->callVclaim('monitoring_pelayanan_peserta', [
            'nomorkartu' => trim($this->nomorkartu),
            'tanggalMulai' => now()->subDays(90)->format('Y-m-d'),
            'tanggalAkhir' => now()->format('Y-m-d'),
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->seps = collect(data_get($res, 'response.histori', []))->map(fn ($item, $key) => [
                'no' => $key + 1,
                'noSep' => data_get($item, 'noSep', ''),
                'tglSep' => data_get($item, 'tglSep', ''),
                'poli' => data_get($item, 'poli', ''),
                'ppkPelayanan' => data_get($item, 'ppkPelayanan', ''),
            ])->toArray();
        }
    }

    public function cariPoli(int $jenisKontrol = 2): void
    {
        if ($jenisKontrol === 1) {
            $this->validate([
                'spriNoKartu' => 'required',
                'spriTglRencanaKontrol' => 'required|date',
            ]);
            $nomor = $this->spriNoKartu;
            $tgl = $this->spriTglRencanaKontrol;
        } else {
            $this->validate([
                'noSEP' => 'required',
                'tglRencanaKontrol' => 'required|date',
            ]);
            $nomor = $this->noSEP;
            $tgl = $this->tglRencanaKontrol;
        }

        $this->polis = [];
        $res = $this->callVclaim('suratkontrol_poli', [
            'nomor' => $nomor,
            'jenisKontrol' => $jenisKontrol,
            'tglRencanaKontrol' => $tgl,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->polis = collect(data_get($res, 'response.list', []))->map(fn ($item, $key) => [
                'no' => $key + 1,
                'kodePoli' => data_get($item, 'kodePoli', ''),
                'namaPoli' => data_get($item, 'namaPoli', ''),
                'persentase' => data_get($item, 'persentase', ''),
            ])->toArray();
        }
    }

    public function cariDokter(int $jenisKontrol = 2): void
    {
        if ($jenisKontrol === 1) {
            $this->validate([
                'spriPoliKontrol' => 'required',
                'spriTglRencanaKontrol' => 'required|date',
            ]);
            $kodePoli = $this->spriPoliKontrol;
            $tgl = $this->spriTglRencanaKontrol;
        } else {
            $this->validate([
                'poliKontrol' => 'required',
                'tglRencanaKontrol' => 'required|date',
            ]);
            $kodePoli = $this->poliKontrol;
            $tgl = $this->tglRencanaKontrol;
        }

        $this->dokters = [];
        $res = $this->callVclaim('suratkontrol_dokter', [
            'kodePoli' => $kodePoli,
            'tglRencanaKontrol' => $tgl,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->dokters = collect(data_get($res, 'response.list', []))->map(fn ($item, $key) => [
                'no' => $key + 1,
                'kodeDokter' => data_get($item, 'kodeDokter', ''),
                'namaDokter' => data_get($item, 'namaDokter', ''),
                'jadwalPraktek' => data_get($item, 'jadwalPraktek', ''),
            ])->toArray();
        }
    }

    public function cariDataSuratKontrol(bool $silent = false): void
    {
        $this->validate([
            'formatfilter' => 'required|in:1,2',
            'tanggalAwal' => 'required|date',
            'tanggalAkhir' => 'required|date|after_or_equal:tanggalAwal',
        ]);

        $this->suratkontrols = [];
        $res = $this->callVclaim('suratkontrol_tanggal', [
            'formatfilter' => $this->formatfilter,
            'tglawal' => $this->tanggalAwal,
            'tglakhir' => $this->tanggalAkhir,
        ], flashSuccess: !$silent, flashError: !$silent);

        if (data_get($res, 'metadata.code') == 200) {
            $this->suratkontrols = $this->toArrayList(data_get($res, 'response.list', []));
        }
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.surat-kontrol');
    }
}
