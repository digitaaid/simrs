<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;

class RefPesertaFingerprint extends Component
{
    public $identitas = 'noka', $noidentitas;
    public $nik, $nomorkartu, $tgllahir, $daftarfp;

    public function cari()
    {
        $this->validate([
            'identitas' => 'required|in:nik,noka',
            'noidentitas' => 'required',
        ]);

        $api = new AntrianController();
        $request = new Request([
            'identitas' => $this->identitas,
            'noidentitas' => $this->noidentitas,
        ]);
        $this->reset(['nik', 'nomorkartu', 'tgllahir', 'daftarfp']);
        $res = $api->ref_pasien_fingerprint($request);
        if (($res->metadata->code ?? null) == 200 && isset($res->response)) {
            $this->nik = $res->response->nik ?? '-';
            $this->nomorkartu = $res->response->nomorkartu ?? '-';
            $this->tgllahir = !empty($res->response->tgllahir)
                ? Carbon::createFromTimestampMsUTC($res->response->tgllahir)
                    ->setTimezone('Asia/Jakarta')
                    ->format('Y-m-d')
                : '-';
            $this->daftarfp = $res->response->daftarfp ?? '-';
            flash($res->metadata->message ?? 'Data ditemukan.', 'success');
        } else {
            flash($res->metadata->message ?? 'Data peserta fingerprint tidak ditemukan.', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.ref-peserta-fingerprint')->title('Peserta Fingerprint');
    }
}
