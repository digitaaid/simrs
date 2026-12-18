@extends('print.pdf_layout')
@section('title', 'Riwayat Pengeluaran Obat - ' . $obat->nama)

@section('content')
    @php
        $klinik = \App\Models\Pengaturan::current();
    @endphp
    <style>
        @page { margin: 14px 18px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 8.5px; color: #000; }
        table.rep-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.rep-table th, table.rep-table td { border: 1px solid #000; padding: 4px 5px; vertical-align: top; }
        table.rep-table th { background-color: #e9ecef; text-align: center; }
    </style>

    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 8px;">
        <tr>
            <td width="8%" class="text-center" style="vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 36px;">
            </td>
            <td width="92%" style="vertical-align: middle;">
                <b style="font-size: 11px;">{{ $klinik->namaKop() }}</b><br>
                {!! $klinik->kopAlamatHtml() !!}<br>
                {{ $klinik->kontakKop() }}
            </td>
        </tr>
    </table>

    <div class="text-center" style="margin-bottom: 6px;">
        <b style="font-size: 11px;">RIWAYAT DETAIL PENGELUARAN OBAT</b><br>
        <span>Obat: <b>{{ $obat->nama }}</b> ({{ $obat->satuan ?: $obat->kemasan ?: '-' }}) | Periode: <b>{{ $tanggalMulai }} s/d {{ $tanggalSelesai }}</b></span>
        @if ($depo !== '')
            <span> | Depo: <b>{{ \App\Models\StokObat::depoLabel($depo) }}</b></span>
        @endif
    </div>

    <table class="rep-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="11%">Waktu</th>
                <th width="12%">No. Resep</th>
                <th width="10%">Depo</th>
                <th width="16%">Pasien (RM)</th>
                <th width="13%">Unit / Dokter</th>
                <th width="14%">Aturan Pakai / Batch</th>
                <th width="6%">Qty</th>
                <th width="14%">Subtotal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $idx => $row)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->waktu)->format('d-m-Y H:i') }}</td>
                    <td>{{ $row->kode_resep }}</td>
                    <td>{{ \App\Models\StokObat::depoLabel($row->depo ?: 'FARMASI') }}</td>
                    <td><b>{{ $row->nama_pasien }}</b><br>RM: {{ $row->norm }}</td>
                    <td>{{ $row->unit_kunjungan ?: ($row->namaunit ?: '-') }}<br>{{ $row->namadokter ?: '-' }}</td>
                    <td>
                        {{ trim(($row->frekuensi ?: '') . ' ' . ($row->cara_pakai ?: '')) ?: '-' }}
                        @if ($row->no_batch)
                            <br>Batch: {{ $row->no_batch }}
                        @endif
                    </td>
                    <td class="text-right"><b>{{ number_format((int) $row->jumlah) }}</b></td>
                    <td class="text-right">{{ money((float) $row->subtotal, 'IDR') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data pengeluaran obat pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f4f6f9; font-weight: bold;">
                <td colspan="7" class="text-right">TOTAL ({{ number_format($summary['total_transaksi']) }} Transaksi)</td>
                <td class="text-right">{{ number_format($summary['total_qty']) }}</td>
                <td class="text-right">{{ money($summary['total_nilai'], 'IDR') }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="table table-borderless" style="margin-top: 18px; font-size: 9px;">
        <tr>
            <td width="65%"></td>
            <td width="35%" class="text-center">
                {{ $klinik->kotaTtd() }}, {{ now()->translatedFormat('d F Y') }}<br>
                Penanggung Jawab Farmasi
                <br><br><br><br>
                ( ........................................ )
            </td>
        </tr>
    </table>
@endsection
