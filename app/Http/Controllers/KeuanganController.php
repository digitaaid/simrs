<?php

namespace App\Http\Controllers;

use App\Models\KeuanganPayroll;
use App\Models\KeuanganPembayaran;
use App\Models\KeuanganTransaksi;
use App\Services\KeuanganService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class KeuanganController extends Controller
{
    public function printKwitansi(int $id)
    {
        $pembayaran = KeuanganPembayaran::findOrFail($id);
        $qrRaw = QrCode::format('png')->size(110)->generate($pembayaran->no_kwitansi . ' | Rp ' . number_format((float) $pembayaran->total_tagihan, 0, ',', '.'));
        $qrDataUri = 'data:image/png;base64,' . base64_encode($qrRaw);

        $pdf = Pdf::loadView('print.pdf_kwitansi_keuangan', compact('pembayaran', 'qrDataUri'));
        return $pdf->stream('kwitansi-' . $pembayaran->no_kwitansi . '.pdf');
    }

    public function printSlipGaji(int $id)
    {
        $slip = KeuanganPayroll::findOrFail($id);
        $qrRaw = QrCode::format('png')->size(110)->generate($slip->no_slip . ' | ' . $slip->nama_pegawai . ' | ' . $slip->periode);
        $qrDataUri = 'data:image/png;base64,' . base64_encode($qrRaw);

        $pdf = Pdf::loadView('print.pdf_slip_gaji', compact('slip', 'qrDataUri'));
        return $pdf->stream('slip-gaji-' . $slip->no_slip . '.pdf');
    }

    public function printLaporan(Request $request, KeuanganService $service)
    {
        $tglAwal = (string) ($request->query('tgl_awal') ?: now()->startOfMonth()->toDateString());
        $tglAkhir = (string) ($request->query('tgl_akhir') ?: now()->toDateString());

        $summary = $service->ringkasanPeriode($tglAwal, $tglAkhir);
        $bebanPerAkun = KeuanganTransaksi::with('akun')
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->where('status', 'POSTED')
            ->where('jenis', 'PENGELUARAN')
            ->selectRaw('akun_id, COALESCE(SUM(nominal), 0) as total, COUNT(*) as jml')
            ->groupBy('akun_id')
            ->orderByDesc('total')
            ->get();

        $pdf = Pdf::loadView('print.pdf_laporan_keuangan', compact('tglAwal', 'tglAkhir', 'summary', 'bebanPerAkun'));
        return $pdf->stream('laporan-keuangan-' . $tglAwal . '-sd-' . $tglAkhir . '.pdf');
    }

    public function exportCsv(Request $request)
    {
        $tglAwal = (string) ($request->query('tgl_awal') ?: now()->startOfMonth()->toDateString());
        $tglAkhir = (string) ($request->query('tgl_akhir') ?: now()->toDateString());

        $rows = KeuanganTransaksi::with('akun')
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->where('status', 'POSTED')
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $filename = "laporan-keuangan-{$tglAwal}-sd-{$tglAkhir}.csv";

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No Bukti', 'Tanggal', 'Jenis', 'Kode Akun', 'Nama Akun', 'Kategori', 'Deskripsi', 'Pihak Terkait', 'Metode', 'Nominal', 'PIC']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->no_bukti,
                    $r->tanggal?->format('Y-m-d'),
                    $r->jenis,
                    $r->akun?->kode,
                    $r->akun?->nama,
                    $r->kategori,
                    $r->deskripsi,
                    $r->pihak_terkait,
                    $r->metode_bayar,
                    $r->nominal,
                    $r->pic,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
