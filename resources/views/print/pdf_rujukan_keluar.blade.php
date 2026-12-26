@extends('print.pdf_layout')
@section('title', 'Print Rujukan Keluar RS BPJS')

@section('content')
    @php
        $noRujukan = $rujukan['noRujukan'] ?? '-';
        $noSep = $rujukan['noSep'] ?? '-';
        $noKartu = $rujukan['noKartu'] ?? '-';
        $nama = $rujukan['nama'] ?? '-';
        $kelamin = $rujukan['kelamin'] ?? null;
        $tglLahir = $rujukan['tglLahir'] ?? null;
        $tglRujukan = $rujukan['tglRujukan'] ?? null;
        $tglRencana = $rujukan['tglRencanaKunjungan'] ?? null;
        $tglBerlaku = $rujukan['tglBerlakuKunjungan'] ?? ($tglRujukan ? \Carbon\Carbon::parse($tglRujukan)->addDays(90)->format('Y-m-d') : null);
        $ppkDirujuk = $rujukan['ppkDirujuk'] ?? '-';
        $namaPpkDirujuk = $rujukan['namaPpkDirujuk'] ?? '-';
        $jnsPelayananRaw = (string) ($rujukan['jnsPelayanan'] ?? '');
        $jnsPelayanan = $jnsPelayananRaw === '1' ? 'Rawat Inap' : ($jnsPelayananRaw === '2' ? 'Rawat Jalan' : ($jnsPelayananRaw !== '' ? $jnsPelayananRaw : '-'));
        $diagKode = $rujukan['diagRujukan'] ?? '';
        $diagNama = $rujukan['namaDiagRujukan'] ?? '';
        $diagnosa = trim($diagKode . ($diagNama !== '' ? ' - ' . $diagNama : '')) ?: '-';
        $tipeRaw = (string) ($rujukan['tipeRujukan'] ?? '');
        $tipeLabel = $rujukan['namaTipeRujukan'] ?? match ($tipeRaw) {
            '0' => 'Penuh',
            '1' => 'Partial',
            '2' => 'Balik PRB',
            default => $tipeRaw !== '' ? $tipeRaw : '-',
        };
        $poliKode = $rujukan['poliRujukan'] ?? '';
        $poliNama = $rujukan['namaPoliRujukan'] ?? '';
        $poli = trim($poliNama . ($poliKode !== '' ? ' (' . $poliKode . ')' : '')) ?: '-';
        $catatan = $rujukan['catatan'] ?? '-';
        $namaRs = \App\Models\Pengaturan::current()->namaKop();
        $logoBpjs = \App\Models\Pengaturan::resolveLogoBpjsSrc();
        $logoRs = \App\Models\Pengaturan::resolveLogoKarcisPath();
    @endphp

    <table class="table table-sm" style="font-size: 11px; border-bottom: 2px solid black !important; margin-bottom: 6px;">
        <tr>
            <td width="12%" class="text-center" style="vertical-align: middle;">
                @if ($logoBpjs)
                    <img src="{{ $logoBpjs }}" style="height: 25px; width: auto;">
                @endif
            </td>
            <td width="40%" style="vertical-align: middle;">
                <b>SURAT RUJUKAN KELUAR RS</b><br>
                <b>{{ $namaRs }}</b>
            </td>
            <td width="38%" style="vertical-align: middle;">
                <b>NO. {{ $noRujukan }}</b><br>
                <span>Tgl. {{ $tglRujukan ? \Carbon\Carbon::parse($tglRujukan)->translatedFormat('d F Y') : '-' }}</span>
            </td>
            <td width="10%" class="text-center" style="vertical-align: middle;">
                @if ($logoRs && file_exists($logoRs))
                    <img src="{{ $logoRs }}" style="height: 30px; width: auto;">
                @endif
            </td>
        </tr>
    </table>

    <table class="table table-sm table-borderless" style="font-size: 11px; margin-bottom: 4px;">
        <tr>
            <td width="55%" style="padding: 2px 4px;">
                Kepada Yth. Ts. Dokter<br>
                <b>{{ $namaPpkDirujuk }}</b> ({{ $ppkDirujuk }})<br>
                @if ($poli !== '-')
                    Poli / Spesialis: <b>{{ $poli }}</b><br>
                @endif
                <br>
                Mohon pemeriksaan dan penanganan lebih lanjut :
            </td>
            <td width="45%" style="padding: 2px 4px; vertical-align: top;">
                <table class="table-borderless" style="width: 100%; font-size: 10.5px;">
                    <tr>
                        <td width="42%">No. SEP Asal</td>
                        <td width="4%">:</td>
                        <td><b>{{ $noSep }}</b></td>
                    </tr>
                    <tr>
                        <td>Tipe Rujukan</td>
                        <td>:</td>
                        <td><b>{{ $tipeLabel }}</b></td>
                    </tr>
                    <tr>
                        <td>Jenis Pelayanan</td>
                        <td>:</td>
                        <td><b>{{ $jnsPelayanan }}</b></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="table table-sm table-borderless" style="font-size: 11px; margin-bottom: 4px;">
        <tr>
            <td width="52%" style="padding: 2px 4px; vertical-align: top;">
                <table class="table-borderless" style="width: 100%;">
                    <tr>
                        <td width="38%">No. Kartu BPJS</td>
                        <td width="4%">:</td>
                        <td><b>{{ $noKartu }}</b></td>
                    </tr>
                    <tr>
                        <td>Nama Peserta</td>
                        <td>:</td>
                        <td><b>{{ $nama }}@if ($kelamin) ({{ $kelamin }})@endif</b></td>
                    </tr>
                    <tr>
                        <td>Tanggal Lahir</td>
                        <td>:</td>
                        <td><b>{{ $tglLahir ? \Carbon\Carbon::parse($tglLahir)->translatedFormat('d F Y') : '-' }}</b></td>
                    </tr>
                    <tr>
                        <td>Diagnosa</td>
                        <td>:</td>
                        <td><b>{{ $diagnosa }}</b></td>
                    </tr>
                    <tr>
                        <td>Catatan</td>
                        <td>:</td>
                        <td>{{ $catatan }}</td>
                    </tr>
                </table>
            </td>
            <td width="48%" style="padding: 2px 4px; vertical-align: top;">
                <table class="table-borderless" style="width: 100%;">
                    <tr>
                        <td width="44%">Tgl. Rencana Kunj.</td>
                        <td width="4%">:</td>
                        <td><b>{{ $tglRencana ? \Carbon\Carbon::parse($tglRencana)->translatedFormat('d F Y') : '-' }}</b></td>
                    </tr>
                    <tr>
                        <td>Berlaku s/d</td>
                        <td>:</td>
                        <td><b>{{ $tglBerlaku ? \Carbon\Carbon::parse($tglBerlaku)->translatedFormat('d F Y') : '-' }}</b></td>
                    </tr>
                    <tr>
                        <td>Faskes Perujuk</td>
                        <td>:</td>
                        <td><b>{{ $namaRs }}</b></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="table table-sm table-borderless" style="font-size: 10.5px; margin-top: 8px;">
        <tr>
            <td width="60%" style="vertical-align: bottom;">
                Demikian atas bantuannya diucapkan terima kasih.<br>
                <i>
                    * Surat rujukan berlaku 1 (satu) kali kunjungan sesuai tanggal berlaku.<br>
                    * Dicetak pada {{ now()->translatedFormat('d F Y H:i') }} WIB.
                </i>
            </td>
            <td width="40%" class="text-center" style="vertical-align: top;">
                Mengetahui,<br>
                <br><br><br>
                ( ........................................ )<br>
                <span>Petugas / DPJP {{ $namaRs }}</span>
            </td>
        </tr>
    </table>

    <style>
        @page {
            size: 241mm 115mm;
            margin: 10mm 15mm 8mm 20mm;
        }
    </style>
@endsection
