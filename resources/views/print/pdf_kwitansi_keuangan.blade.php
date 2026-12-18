@extends('print.pdf_layout')
@section('title', 'Kwitansi ' . $pembayaran->no_kwitansi)
@section('content')
    <table class="table table-sm table-bordered" style="font-size: 10px;">
        <tr>
            <td width="12%" class="text-center">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 36px;">
            </td>
            <td width="63%">
                <b>{{ \App\Models\Pengaturan::current()->namaKop() }}</b><br>
                {!! \App\Models\Pengaturan::current()->kopAlamatHtml() !!}<br>
                {{ \App\Models\Pengaturan::current()->kontakKop() }}
            </td>
            <td width="25%" class="text-center">
                <img src="{{ $qrDataUri }}" width="55px"><br>
                <b>{{ $pembayaran->no_kwitansi }}</b>
            </td>
        </tr>
        <tr style="background: #f2f4f7;">
            <td colspan="3" class="text-center"><b>KWITANSI PEMBAYARAN KASIR ({{ strtoupper($pembayaran->sumber) }})</b></td>
        </tr>
        <tr>
            <td colspan="3">
                <table class="table-borderless" style="width: 100%; font-size: 10px;">
                    <tr>
                        <td width="22%">Tanggal Bayar</td>
                        <td width="2%">:</td>
                        <td width="28%"><b>{{ $pembayaran->tanggal_bayar?->format('d F Y H:i') }}</b></td>
                        <td width="18%">No. RM</td>
                        <td width="2%">:</td>
                        <td><b>{{ $pembayaran->norm ?: '-' }}</b></td>
                    </tr>
                    <tr>
                        <td>Nama Pasien</td>
                        <td>:</td>
                        <td><b>{{ $pembayaran->nama_pasien }}</b></td>
                        <td>Unit / Layanan</td>
                        <td>:</td>
                        <td><b>{{ $pembayaran->unit_nama ?: strtoupper($pembayaran->sumber) }}</b></td>
                    </tr>
                    <tr>
                        <td>Penjamin</td>
                        <td>:</td>
                        <td><b>{{ $pembayaran->nama_jaminan ?: 'Umum' }}</b></td>
                        <td>Metode Bayar</td>
                        <td>:</td>
                        <td><b>{{ $pembayaran->metode_bayar }} ({{ $pembayaran->status }})</b></td>
                    </tr>
                </table>
                <hr style="margin: 6px 0;">
                <table class="table table-sm table-bordered" style="font-size: 10px; margin-bottom: 6px;">
                    <tr>
                        <td>Biaya Layanan &amp; Tindakan Medis</td>
                        <td class="text-right" width="30%">Rp {{ number_format($pembayaran->total_layanan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Biaya Farmasi &amp; Obat</td>
                        <td class="text-right">Rp {{ number_format($pembayaran->total_farmasi, 0, ',', '.') }}</td>
                    </tr>
                    @if ($pembayaran->diskon > 0)
                        <tr>
                            <td>Diskon / Potongan</td>
                            <td class="text-right">- Rp {{ number_format($pembayaran->diskon, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr style="background: #f8f9fa; font-weight: bold;">
                        <td>TOTAL TAGIHAN</td>
                        <td class="text-right">Rp {{ number_format($pembayaran->total_tagihan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Jumlah Dibayar</td>
                        <td class="text-right">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                    </tr>
                    @if ($pembayaran->kembalian > 0)
                        <tr>
                            <td>Kembalian</td>
                            <td class="text-right">Rp {{ number_format($pembayaran->kembalian, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if ($pembayaran->sisa_piutang > 0)
                        <tr style="font-weight: bold; color: #b71c1c;">
                            <td>Sisa Piutang / Klaim</td>
                            <td class="text-right">Rp {{ number_format($pembayaran->sisa_piutang, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                </table>
                <table class="table-borderless" style="width: 100%; margin-top: 12px; font-size: 10px;">
                    <tr class="text-center">
                        <td width="50%">Pasien / Pembayar<br><br><br><b>({{ $pembayaran->nama_pasien }})</b></td>
                        <td width="50%">Petugas Kasir<br><br><br><b>({{ $pembayaran->pic ?: '-' }})</b></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
