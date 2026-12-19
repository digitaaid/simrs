<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\KasirLaporan;
use App\Models\KeuanganPembayaran;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\ResepObat;
use Barryvdh\DomPDF\Facade\Pdf;
use DefectiveCode\QrCode\Laravel\Facades\QrCode;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function print_notarajal($kodebooking)
    {
        return $this->print_notarajalf($kodebooking);
    }

    public function print_notarajalf($kodebooking)
    {
        $kunjungan = Kunjungan::where('kode', $kodebooking)->first()
            ?? Antrian::where('kodebooking', $kodebooking)->first()?->kunjungan
            ?? ResepFarmasi::where('kode', $kodebooking)->first()?->kunjungan;

        abort_if(! $kunjungan, 404, 'Data kunjungan tidak ditemukan.');

        $sep = null;
        $peserta = null;
        if ($kunjungan->sep) {
            $vclaim = new VclaimController;
            $request = new Request([
                'noSep' => $kunjungan->sep,
            ]);
            $res = $vclaim->sep_nomor($request);
            if ($res->metadata->code == 200) {
                $sep = $res->response;
                $peserta = $sep->peserta;
                $request['nomorkartu'] = $peserta->noKartu;
                $request['tanggal'] = $sep->tglSep;
                $res = $vclaim->peserta_nomorkartu($request);
                if ($res->metadata->code == 200) {
                    $peserta = $res->response->peserta;
                }
            } else {
                return $res->metadata->message;
            }
        }
        $episodeIds = $kunjungan->resolveEpisodeKunjunganIds();
        $episodeKunjungans = Kunjungan::with(['units', 'dokters', 'pic4'])
            ->whereIn('id', $episodeIds)
            ->orderBy('tgl_masuk')
            ->orderBy('id')
            ->get();

        $episodeLayanans = Layanan::with(['kunjungan.units'])
            ->whereIn('kunjungan_id', $episodeIds)
            ->orderBy('tgl_input')
            ->orderBy('id')
            ->get();
        $episodeResepDetails = ResepFarmasiDetail::with(['kunjungan.units'])
            ->whereIn('kunjungan_id', $episodeIds)
            ->where('jumlah', '>', 0)
            ->orderBy('koderesep')
            ->orderBy('id')
            ->get();

        $invoiceSections = $this->buildInvoiceSections($kunjungan, $episodeKunjungans, $episodeLayanans, $episodeResepDetails);

        $antrian = $kunjungan->antrian;
        $resepDokter = ResepObat::with('resepobatdetails')->where('kode', $kodebooking)->first()
            ?? $kunjungan->resepobat;
        $resepFarmasi = ResepFarmasi::with('resepfarmasidetails')->where('kode', $kodebooking)->first()
            ?? $kunjungan->resepfarmasi;

        $resepDokterDetails = $resepDokter
            ? $resepDokter->resepobatdetails
            : ($kunjungan->resepobatdetails ?? collect());
        $resepFarmasiDetails = $episodeResepDetails->isNotEmpty()
            ? $episodeResepDetails
            : ($resepFarmasi ? $resepFarmasi->resepfarmasidetails : ($kunjungan->resepfarmasidetails ?? collect()));

        $resepobat = $resepFarmasi ?? $resepDokter;
        $resepobatdetails = $resepFarmasiDetails->isNotEmpty()
            ? $resepFarmasiDetails
            : $resepDokterDetails;
        $pengkajian = is_array($resepFarmasi?->pengkajian_resep) ? $resepFarmasi->pengkajian_resep : [];

        $qrurl = QrCode::format('png')->size(100)->generate(route('print.notarajalf', $kunjungan->kode));
        $url = 'data:image/png;base64,'.base64_encode($qrurl);

        $kodeResepCetak = $resepDokter?->kode ?? $resepFarmasi?->kode ?? $kunjungan->kode;
        $qrResep = QrCode::format('png')->size(100)->generate(route('print.resep', $kodeResepCetak));
        $urlResep = 'data:image/png;base64,'.base64_encode($qrResep);

        $verifikatorKasir = $kunjungan->pic4 ?? $episodeKunjungans->first(fn ($k) => ! empty($k->pic4))?->pic4;
        $ttdkasir = null;
        if ($verifikatorKasir) {
            $qrKasir = QrCode::format('png')->size(150)->generate($verifikatorKasir->name);
            $ttdkasir = 'data:image/png;base64,'.base64_encode($qrKasir);
        }

        // ttd petugas (untuk SEP / Farmasi)
        $namaPetugas = $resepFarmasi?->nama_apoteker ?? $verifikatorKasir?->name ?? $kunjungan->pic1?->name ?? '-';
        $ttdpetugas = QrCode::format('png')->size(150)->generate($namaPetugas);
        $ttdpetugas = 'data:image/png;base64,'.base64_encode($ttdpetugas);
        // ttd pasien / penerima obat
        $penerimaObat = $resepFarmasi?->penerima_obat ?: $kunjungan->nama;
        $qrttdpasien = QrCode::format('png')->size(150)->generate($penerimaObat);
        $ttdpasien = 'data:image/png;base64,'.base64_encode($qrttdpasien);

        $pdf = Pdf::loadView('print.pdf_notarajal', compact(
            'antrian',
            'resepDokter',
            'resepDokterDetails',
            'resepFarmasi',
            'resepFarmasiDetails',
            'resepobatdetails',
            'episodeLayanans',
            'episodeResepDetails',
            'invoiceSections',
            'pengkajian',
            'namaPetugas',
            'penerimaObat',
            'verifikatorKasir',
            'ttdkasir',
            'sep',
            'peserta',
            'resepobat',
            'kunjungan',
            'url',
            'urlResep',
            'ttdpetugas',
            'ttdpasien'
        ));

        return $pdf->stream($kunjungan->sep ?? $kunjungan->nama.'.pdf');
    }

    protected function buildInvoiceSections(Kunjungan $mainKunjungan, $episodeKunjungans, $episodeLayanans, $episodeResepDetails): array
    {
        $sections = [];

        foreach ($episodeKunjungans as $kunj) {
            $unitLayanans = $episodeLayanans->where('kunjungan_id', $kunj->id);
            $unitFarmasi = $episodeResepDetails->where('kunjungan_id', $kunj->id);

            if ($unitLayanans->isEmpty() && $unitFarmasi->isEmpty() && $kunj->id !== $mainKunjungan->id) {
                continue;
            }

            $jenisLabel = match ((string) $kunj->jeniskunjungan) {
                '5' => 'IGD',
                '6' => 'RAWAT INAP',
                default => 'RAWAT JALAN',
            };
            $unitName = $kunj->units?->nama;
            $title = $unitName ? $jenisLabel.' ('.$unitName.')' : $jenisLabel;

            $categories = [];

            foreach ($unitLayanans->groupBy(fn ($item) => $item->klasifikasi ?: 'Lainnya') as $kat => $items) {
                $mappedItems = $items->map(fn ($item) => [
                    'nama' => $item->nama,
                    'tanggal' => $item->tgl_input ?? $item->created_at,
                    'harga' => floatval($item->harga ?? 0),
                    'qty' => (int) ($item->jumlah ?? 0),
                    'diskon' => (int) ($item->diskon ?? 0),
                    'subtotal' => floatval($item->subtotal ?? 0),
                    'koderesep' => null,
                ])->values()->all();

                $categories[] = [
                    'name' => $kat,
                    'total' => $items->sum(fn ($i) => floatval($i->subtotal ?? 0)),
                    'items' => $mappedItems,
                ];
            }

            foreach ($unitFarmasi->groupBy(fn ($item) => $item->klasifikasi ?: 'Obat') as $kat => $items) {
                $mappedItems = $items->map(fn ($item) => [
                    'nama' => $item->nama,
                    'tanggal' => $item->created_at,
                    'harga' => floatval($item->harga ?? 0),
                    'qty' => (int) ($item->jumlah ?? 0),
                    'diskon' => (int) ($item->diskon ?? 0),
                    'subtotal' => floatval($item->subtotal ?? 0),
                    'koderesep' => $item->koderesep,
                ])->values()->all();

                $categories[] = [
                    'name' => $kat,
                    'total' => $items->sum(fn ($i) => floatval($i->subtotal ?? 0)),
                    'items' => $mappedItems,
                ];
            }

            $sections[] = [
                'title' => $title,
                'jenis_label' => $jenisLabel,
                'total' => collect($categories)->sum('total'),
                'categories' => $categories,
            ];
        }

        return $sections;
    }

    public function print_nota_penjualanobat($kode)
    {
        $resep = ResepFarmasi::firstWhere('kode', $kode);
        $resepobatdetails = $resep->resepfarmasidetails;
        $qrurl = QrCode::format('png')->size(100)->generate(route('print.notapenjualanobat', $resep->kode));
        $url = 'data:image/png;base64,'.base64_encode($qrurl);
        // return view('print.pdf_nota_penjualanobat', compact('resepobatdetails', 'resep', 'antrian','url));
        $pdf = Pdf::loadView('print.pdf_nota_penjualanobat', compact('resepobatdetails', 'resep', 'url'));

        return $pdf->stream('PENJUALAN OBAT-'.$resep->kode.'.pdf');
    }

    public function printLaporanKasir($id)
    {
        $laporan = KasirLaporan::with(['shift', 'user'])->findOrFail($id);
        $pembayarans = KeuanganPembayaran::where('kasir_shift_id', $laporan->kasir_shift_id)
            ->where('status', '!=', 'BATAL')
            ->orderBy('tanggal_bayar')
            ->get();

        $pdf = Pdf::loadView('print.laporan_kasir', compact('laporan', 'pembayarans'));

        return $pdf->stream('LAPORAN-KASIR-'.$laporan->kode_laporan.'.pdf');
    }
}
