<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Kunjungan;
use App\Models\ResepFarmasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class FarmasiController extends Controller
{
    public function print_resep($kodebooking)
    {
        return $this->renderResepGabungan($kodebooking, true);
    }

    public function print_resepfarmasi($kodebooking)
    {
        return $this->renderResepGabungan($kodebooking, false);
    }

    public function print_copy_resep(string $kodebooking)
    {
        $resepDokter = \App\Models\ResepObat::with('resepobatdetails')->where('kode', $kodebooking)->first();
        $resepFarmasi = ResepFarmasi::with('resepfarmasidetails')->where('kode', $kodebooking)->first();

        $kunjungan = $resepDokter?->kunjungan
            ?? $resepFarmasi?->kunjungan
            ?? Kunjungan::where('kode', $kodebooking)->firstOrFail();

        $resepDokter = $resepDokter ?? $kunjungan->resepobat;
        $resepFarmasi = $resepFarmasi ?? $kunjungan->resepfarmasi;

        $resepDokterDetails = $resepDokter
            ? $resepDokter->resepobatdetails
            : ($kunjungan->resepobatdetails ?? collect());

        $resepFarmasiDetails = $resepFarmasi
            ? $resepFarmasi->resepfarmasidetails
            : ($kunjungan->resepfarmasidetails ?? collect());

        $kodeCetak = $resepDokter?->kode ?? $resepFarmasi?->kode ?? $kunjungan->kode;
        $qrurl = QrCode::format('png')->size(130)->generate(route('print.copy_resep', $kodeCetak));
        $url = 'data:image/png;base64,' . base64_encode($qrurl);

        $namaApoteker = $resepFarmasi?->nama_apoteker ?? auth()->user()?->name ?? '-';
        $apotekerModel = $resepFarmasi?->apoteker;
        $sipaApoteker = $apotekerModel?->sipa ?? $apotekerModel?->sip ?? null;

        $qrApoteker = QrCode::format('png')->size(130)->generate('PCC: ' . $namaApoteker . ' | ' . $kodeCetak);
        $ttdApoteker = 'data:image/png;base64,' . base64_encode($qrApoteker);

        $pdf = Pdf::loadView('print.pdf_copy_resep', compact(
            'resepDokter',
            'resepDokterDetails',
            'resepFarmasi',
            'resepFarmasiDetails',
            'kunjungan',
            'kodeCetak',
            'namaApoteker',
            'sipaApoteker',
            'url',
            'ttdApoteker'
        ));

        return $pdf->stream('copy-resep-' . $kodeCetak . '.pdf');
    }

    protected function renderResepGabungan(string $kodebooking, bool $hanyaResepDokter = false)
    {
        $resepDokter = \App\Models\ResepObat::with('resepobatdetails')->where('kode', $kodebooking)->first();
        $resepFarmasi = ResepFarmasi::with('resepfarmasidetails')->where('kode', $kodebooking)->first();

        $kunjungan = $resepDokter?->kunjungan
            ?? $resepFarmasi?->kunjungan
            ?? Kunjungan::where('kode', $kodebooking)->firstOrFail();

        $antrian = $kunjungan->antrian;
        $resepDokter = $resepDokter ?? $kunjungan->resepobat;
        $resepFarmasi = $resepFarmasi ?? $kunjungan->resepfarmasi;

        $resepDokterDetails = $resepDokter
            ? $resepDokter->resepobatdetails
            : ($kunjungan->resepobatdetails ?? collect());

        $resepFarmasiDetails = $resepFarmasi
            ? $resepFarmasi->resepfarmasidetails
            : ($kunjungan->resepfarmasidetails ?? collect());

        // Tetap sediakan $resepobat & $resepobatdetails untuk kompatibilitas view
        if ($hanyaResepDokter) {
            $resepobat = $resepDokter ?? $resepFarmasi;
            $resepobatdetails = $resepDokterDetails;
        } else {
            $resepobat = $resepFarmasi ?? $resepDokter;
            $resepobatdetails = $resepFarmasiDetails->count() ? $resepFarmasiDetails : $resepDokterDetails;
        }

        $pengkajian = is_array($resepFarmasi?->pengkajian_resep) ? $resepFarmasi->pengkajian_resep : [];

        $kodeCetak = $resepDokter?->kode ?? $resepFarmasi?->kode ?? $kunjungan->kode;
        $qrurl = QrCode::format('png')->size(150)->generate(route('print.resep', $kodeCetak));
        $url = 'data:image/png;base64,' . base64_encode($qrurl);

        $penerimaObat = $resepFarmasi?->penerima_obat ?: $kunjungan->nama;
        $qrttdpasien = QrCode::format('png')->size(150)->generate($penerimaObat);
        $ttdpasien = 'data:image/png;base64,' . base64_encode($qrttdpasien);

        $namaPetugas = $resepFarmasi?->nama_apoteker ?? $kunjungan->pic4?->name ?? auth()->user()?->name ?? '-';
        $ttdpetugas = QrCode::format('png')->size(150)->generate($namaPetugas);
        $ttdpetugas = 'data:image/png;base64,' . base64_encode($ttdpetugas);

        $pdf = Pdf::loadView('print.pdf_resep_obat', compact(
            'resepDokter',
            'resepDokterDetails',
            'resepFarmasi',
            'resepFarmasiDetails',
            'resepobatdetails',
            'resepobat',
            'kunjungan',
            'antrian',
            'pengkajian',
            'namaPetugas',
            'penerimaObat',
            'url',
            'ttdpasien',
            'ttdpetugas',
            'hanyaResepDokter'
        ));

        $noSep = trim((string) ($kunjungan->sep ?: ($antrian?->sep ?? '')));
        $safeNoSep = $noSep !== '' ? str_replace(['/', '\\'], '-', $noSep) : '';

        $filename = $safeNoSep !== ''
            ? $safeNoSep . '.pdf'
            : ($hanyaResepDokter ? 'resep-obat-dokter-' : 'resep-obat-farmasi-') . $kodeCetak . '.pdf';

        return $pdf->stream($filename);
    }
    public function print_penjualan_obat($kode)
    {
        $resep = ResepFarmasi::firstWhere('kode', $kode);
        $resepobatdetails = $resep->resepfarmasidetails;
        $qrurl = QrCode::format('png')->size(150)->generate(route('print.penjualanobat', $resep->kode));
        $url = "data:image/png;base64," . base64_encode($qrurl);
        // return view('print.pdf_penjualan_obat', compact('resepobatdetails', 'resep', 'url'));
        $pdf = Pdf::loadView('print.pdf_penjualan_obat', compact('resepobatdetails', 'resep',  'url'));
        return $pdf->stream('etiket.pdf');
        // return view('livewire.farmasi.print_resep_obat', compact('antrian', 'resepobat', 'resepobatdetails'));
    }
    public function print_etiket(Request $request)
    {
        $sumberEtiket = match ($request->query('sumber')) {
            'dokter' => 'dokter',
            'farmasi' => 'farmasi',
            default => null,
        };

        $resepFarmasi = ResepFarmasi::with('resepfarmasidetails')->where('kode', $request->kode)->first();
        $resepDokter = \App\Models\ResepObat::with('resepobatdetails')->where('kode', $request->kode)->first();
        $antrian = Antrian::where('kodebooking', $request->kode)->first();
        $kunjungan = $resepFarmasi?->kunjungan
            ?? $resepDokter?->kunjungan
            ?? $antrian?->kunjungan
            ?? Kunjungan::where('kode', $request->kode)->first();

        if ($sumberEtiket === 'dokter') {
            $resepobatdetails = $resepDokter?->resepobatdetails?->count()
                ? $resepDokter->resepobatdetails
                : ($kunjungan?->resepobatdetails ?? collect());
        } elseif ($sumberEtiket === 'farmasi') {
            $resepobatdetails = $resepFarmasi?->resepfarmasidetails?->count()
                ? $resepFarmasi->resepfarmasidetails->filter(fn ($d) => !$d->isTebusLuar())->values()
                : ($kunjungan?->resepfarmasidetails?->count()
                    ? $kunjungan->resepfarmasidetails->filter(fn ($d) => !$d->isTebusLuar())->values()
                    : collect());
        } elseif ($resepFarmasi && $resepFarmasi->resepfarmasidetails->count()) {
            $resepobatdetails = $resepFarmasi->resepfarmasidetails
                ->filter(fn ($d) => !$d->isTebusLuar())
                ->values();
        } elseif ($resepDokter && $resepDokter->resepobatdetails->count()) {
            $resepobatdetails = $resepDokter->resepobatdetails;
        } else {
            $resepobatdetails = $kunjungan?->resepfarmasidetails?->count()
                ? $kunjungan->resepfarmasidetails->filter(fn ($d) => !$d->isTebusLuar())->values()
                : ($kunjungan?->resepobatdetails ?? collect());
        }

        if ($resepobatdetails->isEmpty()) {
            $pesanKosong = $sumberEtiket === 'dokter'
                ? '<p>Tidak ada item obat pada resep dokter untuk resep ini.</p>'
                : '<p>Belum ada realisasi obat farmasi atau seluruh obat berstatus <b>Tebus Luar (ne det)</b>. Silakan cetak <b>Copy Resep</b> untuk diberikan kepada pasien.</p>';

            return response(
                '<div style="font-family:Arial,sans-serif;padding:24px;text-align:center;">'
                . '<h3>Tidak ada obat untuk dicetak etiketnya</h3>'
                . $pesanKosong
                . '</div>',
                200
            );
        }

        // Ukuran label etiket 6cm x 4cm (170.08pt x 113.39pt)
        $pdf = Pdf::loadView('livewire.farmasi.etiket-obat', compact('resepobatdetails', 'kunjungan', 'resepFarmasi', 'sumberEtiket'))
            ->setPaper([0, 0, 170.08, 113.39]);
        $filename = match ($sumberEtiket) {
            'dokter' => 'etiket-resep-dokter-' . $request->kode . '.pdf',
            'farmasi' => 'etiket-resep-farmasi-' . $request->kode . '.pdf',
            default => 'etiket.pdf',
        };
        return $pdf->stream($filename);
    }
    public function print_gelang()
    {
        $pdf = Pdf::loadView('livewire.farmasi.etiket-obat');
        return $pdf->stream('etiket.pdf');
    }
}
