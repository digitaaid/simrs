@extends('print.pdf_layout')
@section('title', $spri->kode_rm . ' - ' . $spri->judul_surat . ' (' . ($spri->norm ?? '-') . ')')

@section('content')
    <style>
        @page {
            margin: 24px 36px;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
            color: #000;
            line-height: 1.5;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1.5px solid #1b4f72;
            padding-bottom: 6px;
            margin-bottom: 14px;
        }
        .header-table td {
            vertical-align: top;
        }
        .rm-code {
            text-align: right;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bold;
            font-size: 12px;
        }
        .clinic-name {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            font-weight: bold;
            color: #1b4f72;
        }
        .clinic-sub {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #333;
            line-height: 1.3;
        }
        .doc-title {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            text-decoration: underline;
            margin-top: 8px;
            margin-bottom: 24px;
            letter-spacing: 0.3px;
        }
        .intro-text {
            font-weight: bold;
            margin-bottom: 16px;
            font-size: 12px;
        }
        .form-rows {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
        }
        .form-rows td {
            padding: 5px 2px;
            vertical-align: top;
            font-size: 12px;
        }
        .label-col {
            width: 150px;
        }
        .colon-col {
            width: 14px;
            text-align: center;
        }
        .dotted-val {
            border-bottom: 1px dotted #000;
            padding-bottom: 2px;
        }
        .signature-wrap {
            width: 100%;
            margin-top: 24px;
        }
        .signature-box {
            width: 260px;
            margin-left: auto;
            text-align: center;
            font-size: 12px;
        }
        .signature-space {
            height: 62px;
        }
        .signature-name {
            font-weight: bold;
            border-bottom: 1px dotted #000;
            display: inline-block;
            min-width: 190px;
            padding-bottom: 2px;
        }
        .signature-sip {
            font-size: 10px;
            color: #333;
            margin-top: 2px;
        }
    </style>

    @php
        $isIgd = $spri->asal_masuk === 'IGD';
        $tglSurat = $spri->tanggal_surat
            ? $spri->tanggal_surat->format('d - m - Y')
            : '...... - ...... - 20......';
    @endphp

    {{-- Kop Surat --}}
    <table class="header-table">
        <tr>
            <td style="width: 70%;">
                <table style="border-collapse: collapse;">
                    <tr>
                        <td style="padding-right: 8px; vertical-align: middle;">
                            <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 38px;">
                        </td>
                        <td style="vertical-align: middle;">
                            <div class="clinic-name">{{ \App\Models\Pengaturan::current()->namaKop() }}</div>
                            <div class="clinic-sub">
                                {{ \App\Models\Pengaturan::current()->alamatLengkap() }}<br>
                                {{ \App\Models\Pengaturan::current()->kontakKop() }}
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 30%;" class="rm-code">
                {{ $spri->kode_rm }}
            </td>
        </tr>
    </table>

    {{-- Judul Surat --}}
    <div class="doc-title">{{ $spri->judul_surat }}</div>

    <div class="intro-text">Mohon Rawat Inap</div>

    {{-- Isi Surat --}}
    <table class="form-rows">
        <tr>
            <td class="label-col">Nama</td>
            <td class="colon-col">:</td>
            <td class="dotted-val" style="width: 48%;">{{ $spri->nama ?: '-' }}</td>
            <td style="width: 65px; padding-left: 12px;">No. RM</td>
            <td class="colon-col">:</td>
            <td class="dotted-val">{{ $spri->norm ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Umur</td>
            <td class="colon-col">:</td>
            <td colspan="4" class="dotted-val">{{ $spri->umur ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Jenis Kelamin</td>
            <td class="colon-col">:</td>
            <td colspan="4" class="dotted-val">{{ $spri->jenis_kelamin ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Alamat</td>
            <td class="colon-col">:</td>
            <td colspan="4" class="dotted-val">{{ $spri->alamat ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Diagnosa</td>
            <td class="colon-col">:</td>
            <td colspan="4" class="dotted-val">{!! $spri->diagnosa ? nl2br(e($spri->diagnosa)) : '-' !!}</td>
        </tr>

        @if ($isIgd)
            <tr>
                <td class="label-col">Terapi IGD</td>
                <td class="colon-col">:</td>
                <td colspan="4" class="dotted-val">{!! $spri->terapi_igd ? nl2br(e($spri->terapi_igd)) : '-' !!}</td>
            </tr>
            <tr>
                <td class="label-col">Dokter yang merawat</td>
                <td class="colon-col">:</td>
                <td colspan="4" class="dotted-val">{{ $spri->dokter_merawat ?: '-' }}</td>
            </tr>
        @else
            <tr>
                <td class="label-col">Nama Poliklinik</td>
                <td class="colon-col">:</td>
                <td colspan="4" class="dotted-val">{{ $spri->nama_poliklinik ?: '-' }}</td>
            </tr>
        @endif
    </table>

    <div style="margin-bottom: 24px;">Terima Kasih</div>

    {{-- Tanda Tangan --}}
    <div class="signature-wrap">
        <div class="signature-box">
            <div>{{ \App\Models\Pengaturan::current()->kotaTtd() }}, {{ $tglSurat }}</div>
            <div style="margin-top: 2px;">{{ $isIgd ? 'Dokter' : 'Dokter Pengirim' }}</div>
            <div class="signature-space"></div>
            <div class="signature-name">{{ $spri->dokter_pengirim ?: '........................................' }}</div>
            @if ($spri->dokter_pengirim_sip)
                <div class="signature-sip">SIP : {{ $spri->dokter_pengirim_sip }}</div>
            @endif
        </div>
    </div>
@endsection
