<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kasir {{ $laporan->kode_laporan }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #222; }
        h2, h4 { margin: 0 0 6px 0; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #bbb; padding: 5px 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .no-border td, .no-border th { border: none; padding: 2px 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN TUTUP SHIFT KASIR</h2>
        <div>No. Laporan: <strong>{{ $laporan->kode_laporan }}</strong> &bull; Kode Shift: <strong>{{ $laporan->shift?->kode_shift ?? '-' }}</strong></div>
    </div>

    <table class="no-border">
        <tr>
            <th width="20%">Petugas Kasir</th>
            <td width="30%">: {{ $laporan->nama_kasir }}</td>
            <th width="20%">Waktu Buka</th>
            <td width="30%">: {{ $laporan->waktu_buka?->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <th>Jumlah Transaksi</th>
            <td>: {{ $laporan->jumlah_transaksi }} (Rajal: {{ $laporan->jumlah_rajal }}, Ranap: {{ $laporan->jumlah_ranap }}, IGD: {{ $laporan->jumlah_igd }})</td>
            <th>Waktu Tutup</th>
            <td>: {{ $laporan->waktu_tutup?->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <h4>Ringkasan Penerimaan &amp; Kas</h4>
    <table>
        <tr>
            <th width="35%">Modal Awal Shift</th>
            <td class="text-right" width="15%">Rp {{ number_format((float) $laporan->modal_awal, 0, ',', '.') }}</td>
            <th width="35%">Total Layanan &amp; Farmasi</th>
            <td class="text-right" width="15%">Rp {{ number_format((float) $laporan->total_tagihan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Penerimaan Tunai</th>
            <td class="text-right">Rp {{ number_format((float) $laporan->total_tunai, 0, ',', '.') }}</td>
            <th>Penerimaan Non-Tunai (QRIS/Transfer/Debit)</th>
            <td class="text-right">Rp {{ number_format((float) $laporan->total_non_tunai, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Klaim BPJS / JKN</th>
            <td class="text-right">Rp {{ number_format((float) $laporan->total_bpjs, 0, ',', '.') }}</td>
            <th>Asuransi / Piutang</th>
            <td class="text-right">Rp {{ number_format((float) $laporan->total_asuransi_piutang, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Saldo Kas Sistem (Modal + Tunai)</th>
            <td class="text-right"><strong>Rp {{ number_format((float) $laporan->saldo_sistem, 0, ',', '.') }}</strong></td>
            <th>Saldo Aktual Kas Fisik</th>
            <td class="text-right"><strong>Rp {{ number_format((float) $laporan->saldo_aktual_kas, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <th>Total Penerimaan (Tunai + Non-Tunai)</th>
            <td class="text-right"><strong>Rp {{ number_format((float) $laporan->total_penerimaan, 0, ',', '.') }}</strong></td>
            <th>Selisih Kas</th>
            <td class="text-right"><strong>Rp {{ number_format((float) $laporan->selisih_kas, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    @if ($laporan->catatan)
        <p><strong>Catatan Tutup Shift:</strong> {{ $laporan->catatan }}</p>
    @endif

    <h4>Rincian Transaksi Shift</h4>
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>No Kwitansi</th>
                <th>Waktu</th>
                <th>Sumber</th>
                <th>Kode Kunjungan</th>
                <th>Pasien</th>
                <th>Metode</th>
                <th class="text-right">Tagihan</th>
                <th class="text-right">Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pembayarans as $p)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $p->no_kwitansi }}</td>
                    <td>{{ $p->tanggal_bayar?->format('d/m/Y H:i') }}</td>
                    <td>{{ strtoupper($p->sumber) }}</td>
                    <td>{{ $p->kode_kunjungan }}</td>
                    <td>{{ $p->nama_pasien }}</td>
                    <td>{{ $p->metode_bayar }}</td>
                    <td class="text-right">Rp {{ number_format((float) $p->total_tagihan, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format((float) $p->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada transaksi pembayaran pada shift ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
