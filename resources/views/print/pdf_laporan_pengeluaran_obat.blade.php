@extends('print.pdf_layout')
@section('title', 'Laporan Pengeluaran Obat - ' . $periodeLabel)

@section('content')
    @php
        $klinik = \App\Models\Pengaturan::current();
    @endphp
    <style>
        @page { margin: 16px 20px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9px; color: #000; }
        table.rep-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.rep-table th, table.rep-table td { border: 1px solid #000; padding: 4px 5px; }
        table.rep-table th { background-color: #e9ecef; text-align: center; }
    </style>

    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 8px;">
        <tr>
            <td width="10%" class="text-center" style="vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 36px;">
            </td>
            <td width="90%" style="vertical-align: middle;">
                <b style="font-size: 11px;">{{ $klinik->namaKop() }}</b><br>
                {!! $klinik->kopAlamatHtml() !!}<br>
                {{ $klinik->kontakKop() }}
            </td>
        </tr>
    </table>

    <div class="text-center" style="margin-bottom: 8px;">
        <b style="font-size: 11px;">LAPORAN PENGELUARAN OBAT BULANAN</b><br>
        <span>Periode: <b>{{ $periodeLabel }}</b></span>
        @if ($depo !== '')
            <span> | Depo: <b>{{ \App\Models\StokObat::depoLabel($depo) }}</b></span>
        @endif
        @if ($unitType !== '')
            <span> | Unit: <b>{{ strtoupper($unitType) }}</b></span>
        @endif
    </div>

    <table class="rep-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="34%">Nama Obat</th>
                <th width="10%">Satuan</th>
                <th width="15%">Depo</th>
                <th width="8%">Resep</th>
                <th width="10%">Qty Keluar</th>
                <th width="18%">Total Nilai (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $idx => $row)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $row->nama_obat }}</td>
                    <td class="text-center">{{ $row->satuan }}</td>
                    <td>{{ \App\Models\StokObat::depoLabel($row->depo) }}</td>
                    <td class="text-right">{{ number_format((int) $row->jumlah_resep) }}</td>
                    <td class="text-right"><b>{{ number_format((int) $row->total_qty) }}</b></td>
                    <td class="text-right">{{ money((float) $row->total_nilai, 'IDR') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data pengeluaran obat pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f4f6f9; font-weight: bold;">
                <td colspan="4" class="text-right">TOTAL KESELURUHAN</td>
                <td class="text-right">{{ number_format($summary['total_resep']) }}</td>
                <td class="text-right">{{ number_format($summary['total_qty']) }}</td>
                <td class="text-right">{{ money($summary['total_nilai'], 'IDR') }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="table table-borderless" style="margin-top: 20px; font-size: 9px;">
        <tr>
            <td width="60%"></td>
            <td width="40%" class="text-center">
                {{ $klinik->kotaTtd() }}, {{ now()->translatedFormat('d F Y') }}<br>
                Penanggung Jawab Farmasi
                <br><br><br><br>
                ( ........................................ )
            </td>
        </tr>
    </table>
@endsection
