<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use DefectiveCode\QrCode\Laravel\Facades\QrCode;
use Illuminate\Http\Request;

class SepController extends Controller
{
    public function sep_print(Request $request)
    {
        $vclaim = new VclaimController;
        $res = $vclaim->sep_nomor($request);
        if ($res->metadata->code == 200) {
            activity('bpjs-vclaim')
                ->causedBy(auth()->user())
                ->event('success')
                ->withProperties([
                    'action' => 'sep_print',
                    'status' => 'berhasil',
                    'code' => (int) ($res->metadata->code ?? 200),
                ])
                ->log('Berhasil mencetak PDF SEP VClaim');

            $sep = $res->response;
            $peserta = $sep->peserta;
            $request['nomorkartu'] = $peserta->noKartu;
            $request['tanggal'] = $sep->tglSep;
            $res = $vclaim->peserta_nomorkartu($request);
            if ($res->metadata->code == 200) {
                $peserta = $res->response->peserta;
            }
            $qrurl = QrCode::format('png')->size(150)->generate($peserta->noKartu);
            $qrpasien = 'data:image/png;base64,'.base64_encode($qrurl);
            $qrurl = QrCode::format('png')->size(150)->generate(auth()->user()->name);
            $qrpetugas = 'data:image/png;base64,'.base64_encode($qrurl);
            // return view('print.pdf_sep', compact('sep'));
            $pdf = Pdf::loadView('print.pdf_sep', compact('sep', 'peserta', 'qrpasien', 'qrpetugas'));

            return $pdf->stream($sep->noSep.'.pdf');
        }

        activity('bpjs-vclaim')
            ->causedBy(auth()->user())
            ->event('failed')
            ->withProperties([
                'action' => 'sep_print',
                'status' => 'gagal',
                'code' => (int) ($res->metadata->code ?? 500),
            ])
            ->log('Gagal mencetak PDF SEP VClaim');
    }
}
