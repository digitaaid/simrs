@extends('print.pdf_layout')
@section('title', 'Slip Gaji ' . $slip->no_slip)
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
                <b>{{ $slip->no_slip }}</b>
            </td>
        </tr>
        <tr style="background: #f2f4f7;">
            <td colspan="3" class="text-center"><b>SLIP GAJI &amp; JASA MEDIS PERIODE {{ $slip->periode }}</b></td>
        </tr>
        <tr>
            <td colspan="3">
                <table class="table-borderless" style="width: 100%; font-size: 10px;">
                    <tr>
                        <td width="20%">Nama Pegawai</td>
                        <td width="2%">:</td>
                        <td width="33%"><b>{{ $slip->nama_pegawai }}</b></td>
                        <td width="18%">Periode</td>
                        <td width="2%">:</td>
                        <td><b>{{ $slip->periode }}</b></td>
                    </tr>
                    <tr>
                        <td>Jabatan / Dept</td>
                        <td>:</td>
                        <td><b>{{ $slip->jabatan }} / {{ $slip->departemen }}</b></td>
                        <td>Hari Hadir</td>
                        <td>:</td>
                        <td><b>{{ $slip->hari_hadir }} hari</b></td>
                    </tr>
                </table>
                <hr style="margin: 6px 0;">
                <table class="table table-sm table-bordered" style="font-size: 10px;">
                    <tr style="background: #e8f5e9; font-weight: bold;">
                        <td>PENERIMAAN</td>
                        <td class="text-right" width="28%">NOMINAL (Rp)</td>
                    </tr>
                    <tr><td>Gaji Pokok</td><td class="text-right">Rp {{ number_format($slip->gaji_pokok, 0, ',', '.') }}</td></tr>
                    <tr><td>Tunjangan</td><td class="text-right">Rp {{ number_format($slip->tunjangan, 0, ',', '.') }}</td></tr>
                    <tr><td>Jasa Medis / Remunerasi</td><td class="text-right">Rp {{ number_format($slip->jasa_medis, 0, ',', '.') }}</td></tr>
                    <tr><td>Lembur &amp; Insentif</td><td class="text-right">Rp {{ number_format($slip->lembur_insentif, 0, ',', '.') }}</td></tr>
                    <tr style="background: #ffebee; font-weight: bold;">
                        <td>POTONGAN</td>
                        <td class="text-right">NOMINAL (Rp)</td>
                    </tr>
                    <tr><td>Potongan BPJS Kesehatan / TK</td><td class="text-right">Rp {{ number_format($slip->potongan_bpjs, 0, ',', '.') }}</td></tr>
                    <tr><td>Potongan PPh21 / Pajak</td><td class="text-right">Rp {{ number_format($slip->potongan_pajak, 0, ',', '.') }}</td></tr>
                    <tr><td>Potongan Lainnya</td><td class="text-right">Rp {{ number_format($slip->potongan_lain, 0, ',', '.') }}</td></tr>
                    <tr style="background: #f2f4f7; font-weight: bold; font-size: 11px;">
                        <td>TOTAL DITERIMA (TAKE HOME PAY)</td>
                        <td class="text-right">Rp {{ number_format($slip->total_terima, 0, ',', '.') }}</td>
                    </tr>
                </table>
                <table class="table-borderless" style="width: 100%; margin-top: 14px; font-size: 10px;">
                    <tr class="text-center">
                        <td width="50%">Penerima<br><br><br><b>({{ $slip->nama_pegawai }})</b></td>
                        <td width="50%">Bagian Keuangan<br><br><br><b>({{ $slip->pic ?: '-' }})</b></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
