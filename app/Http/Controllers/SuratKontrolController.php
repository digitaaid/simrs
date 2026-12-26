<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SuratKontrolController extends Controller
{
    public function suratkontrol_print(Request $request)
    {
        $api = new VclaimController;
        $res = $api->suratkontrol_nomor($request);
        if ($res->metadata->code == 200) {
            activity('bpjs-vclaim')
                ->causedBy(auth()->user())
                ->event('success')
                ->withProperties([
                    'action' => 'suratkontrol_print',
                    'status' => 'berhasil',
                    'code' => (int) ($res->metadata->code ?? 200),
                ])
                ->log('Berhasil mencetak PDF Surat Kontrol VClaim');

            $suratkontrol = $res->response;
            $sep = $res->response->sep;
            $peserta = $res->response->sep->peserta;
            $pdf = Pdf::loadView('print.pdf_suratkontrol', compact(
                'suratkontrol',
                'sep',
                'peserta',
            ));

            return $pdf->stream('pdf_surat_kontrol.pdf');
        } else {
            activity('bpjs-vclaim')
                ->causedBy(auth()->user())
                ->event('failed')
                ->withProperties([
                    'action' => 'suratkontrol_print',
                    'status' => 'gagal',
                    'code' => (int) ($res->metadata->code ?? 500),
                ])
                ->log('Gagal mencetak PDF Surat Kontrol VClaim');

            return $res->metadata->message;
        }
    }

    public function spri_print(Request $request)
    {
        $api = new VclaimController;
        $res = $api->suratkontrol_nomor($request);
        $peserta = Pasien::firstWhere('nomorkartu', $request->noKartu);
        if ($res->metadata->code == 200) {
            activity('bpjs-vclaim')
                ->causedBy(auth()->user())
                ->event('success')
                ->withProperties([
                    'action' => 'spri_print',
                    'status' => 'berhasil',
                    'code' => (int) ($res->metadata->code ?? 200),
                ])
                ->log('Berhasil mencetak PDF SPRI VClaim');

            $suratkontrol = $res->response;
            $pdf = Pdf::loadView('print.pdf_spri', compact(
                'suratkontrol',
                'peserta'
            ));

            return $pdf->stream('pdf_spri.pdf');
        } else {
            activity('bpjs-vclaim')
                ->causedBy(auth()->user())
                ->event('failed')
                ->withProperties([
                    'action' => 'spri_print',
                    'status' => 'gagal',
                    'code' => (int) ($res->metadata->code ?? 500),
                ])
                ->log('Gagal mencetak PDF SPRI VClaim');

            return $res->metadata->message;
        }
    }
}
