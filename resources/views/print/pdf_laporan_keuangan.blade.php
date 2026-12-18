@extends('print.pdf_layout')
@section('title', 'Laporan Keuangan ' . $tglAwal . ' sd ' . $tglAkhir)
@section('content')
    @php $sumber = $summary['pendapatan_per_sumber']; @endphp
    <table class="table table-sm table-bordered" style="font-size: 10px;">
        <tr>
            <td width="12%" class="text-center">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 36px;">
            </td>
            <td width="88%">
                <b>{{ \App\Models\Pengaturan::current()->namaKop() }}</b><br>
                {!! \App\Models\Pengaturan::current()->kopAlamatHtml() !!}<br>
                {{ \App\Models\Pengaturan::current()->kontakKop() }}
            </td>
        </tr>
        <tr style="background: #f2f4f7;">
            <td colspan="2" class="text-center">
                <b>LAPORAN KEUANGAN (LABA RUGI &amp; RINGKASAN KAS)</b><br>
                Periode: {{ \Carbon\Carbon::parse($tglAwal)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($tglAkhir)->format('d F Y') }}
            </td>
        </tr>
    </table>

    <table class="table table-sm table-bordered" style="font-size: 10px;">
        <thead>
            <tr style="background: #f2f4f7;">
                <th>Uraian</th>
                <th class="text-right" width="28%">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background: #e3f2fd; font-weight: bold;"><td colspan="2">A. PENDAPATAN</td></tr>
            <tr><td>4-101 Pendapatan Rawat Jalan</td><td class="text-right">Rp {{ number_format($sumber['rajal'], 0, ',', '.') }}</td></tr>
            <tr><td>4-102 Pendapatan IGD</td><td class="text-right">Rp {{ number_format($sumber['igd'], 0, ',', '.') }}</td></tr>
            <tr><td>4-103 Pendapatan Rawat Inap</td><td class="text-right">Rp {{ number_format($sumber['ranap'], 0, ',', '.') }}</td></tr>
            <tr><td>4-104 Pendapatan Farmasi / Apotek</td><td class="text-right">Rp {{ number_format($sumber['apotek'], 0, ',', '.') }}</td></tr>
            <tr><td>4-201 Pendapatan Lain-Lain</td><td class="text-right">Rp {{ number_format($summary['total_pemasukan_non_kasir'], 0, ',', '.') }}</td></tr>
            <tr style="font-weight: bold; background: #f8f9fa;"><td>TOTAL PENDAPATAN</td><td class="text-right">Rp {{ number_format($summary['pendapatan_bruto'], 0, ',', '.') }}</td></tr>

            <tr style="background: #ffebee; font-weight: bold;"><td colspan="2">B. BEBAN OPERASIONAL &amp; SDM</td></tr>
            @forelse ($bebanPerAkun as $b)
                <tr>
                    <td>{{ $b->akun?->kode }} {{ $b->akun?->nama ?? 'Beban' }} ({{ $b->jml }} trx)</td>
                    <td class="text-right">Rp {{ number_format($b->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="2">Belum ada beban tercatat.</td></tr>
            @endforelse
            <tr style="font-weight: bold; background: #f8f9fa;"><td>TOTAL BEBAN</td><td class="text-right">Rp {{ number_format($summary['total_beban'], 0, ',', '.') }}</td></tr>

            <tr style="font-weight: bold; background: #e8f5e9; font-size: 11px;">
                <td>SURPLUS / (DEFISIT) BERSIH</td>
                <td class="text-right">Rp {{ number_format($summary['surplus_defisit'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Piutang &amp; Klaim Belum Cair (Aktif)</td>
                <td class="text-right">Rp {{ number_format($summary['total_piutang_aktif'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
@endsection
