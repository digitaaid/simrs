@extends('print.pdf_layout')
@section('title', 'RM6-RI - Catatan Perkembangan Pasien Terintegrasi (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page {
            margin: 14px 18px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.8px;
            color: #000;
            line-height: 1.3;
        }

        .rm-badge {
            text-align: right;
            font-weight: bold;
            font-size: 9.5px;
            margin-bottom: 2px;
        }

        table.header-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        table.header-box td {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: top;
        }

        table.plain {
            width: 100%;
            border-collapse: collapse;
        }

        table.plain td {
            border: 0;
            padding: 1.5px 3px;
            vertical-align: top;
        }

        .title-bar {
            border: 1px solid #000;
            border-top: 0;
            text-align: center;
            font-weight: bold;
            font-size: 10.5px;
            padding: 4px 0;
            letter-spacing: 0.4px;
        }

        .sub-header-box {
            border: 1px solid #000;
            border-top: 0;
            padding: 4px 6px;
        }

        table.cppt-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }

        table.cppt-table thead {
            display: table-header-group;
        }

        table.cppt-table th,
        table.cppt-table td {
            border: 1px solid #000;
            border-top: 0;
            padding: 4px 5px;
            vertical-align: top;
        }

        table.cppt-table th {
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            font-size: 8.2px;
            background-color: #f8f9fa;
        }

        .th-sub {
            font-weight: normal;
            font-style: italic;
            font-size: 7.4px;
            margin-top: 2px;
        }

        .ppa-sign {
            margin-top: 6px;
            padding-top: 3px;
            border-top: 1px dotted #999;
            font-size: 8px;
        }
    </style>

    @php
        $tglMasuk = $kunjungan->tgl_masuk
            ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d - m - Y')
            : '.... - .... - 20....';
        $jamMasuk = $kunjungan->tgl_masuk
            ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('H.i')
            : '........';
        $ruangRawat = trim(implode(' / ', array_filter([
            $kunjungan->units?->nama,
            $kunjungan->beds?->nomorbed ? 'Bed ' . $kunjungan->beds->nomorbed : null,
        ])));
        $namaDpjp = $kunjungan->asesmenranap?->dokter_dpjp
            ?? $kunjungan->dokters?->nama
            ?? '....................................';
        $cpptList = $inputs ?? collect();
        $minRows = max(6, $cpptList->count());
    @endphp

    <div class="rm-badge">RM6-RI</div>

    {{-- Header Kop + Identitas Pasien --}}
    <table class="header-box">
        <tr>
            <td width="53%" style="text-align: center; vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 30px; margin-bottom: 2px;"><br>
                <span style="font-size: 8px;">{{ \App\Models\Pengaturan::current()->alamatLengkap() }}</span><br>
                <span style="font-size: 8px;">{{ \App\Models\Pengaturan::current()->kontakKop() }}</span>
            </td>
            <td width="47%" style="vertical-align: middle;">
                <table class="plain" style="font-size: 8.5px;">
                    <tr>
                        <td width="22%">No RM</td>
                        <td width="4%">:</td>
                        <td><b>{{ $kunjungan->norm ?? ($kunjungan->pasien?->norm ?? '-') }}</b></td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td><b>{{ $kunjungan->nama ?? ($kunjungan->pasien?->nama ?? '-') }}</b></td>
                    </tr>
                    <tr>
                        <td>NIK</td>
                        <td>:</td>
                        <td><b>{{ $kunjungan->nik ?? ($kunjungan->pasien?->nik ?? '-') }}</b></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td><b>{{ $kunjungan->pasien?->alamat ?? '-' }}</b></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="title-bar">CATATAN PERKEMBANGAN PASIEN TERINTEGRASI</div>

    {{-- Sub-header Rawat Inap --}}
    <div class="sub-header-box">
        <table class="plain" style="font-size: 8.5px;">
            <tr>
                <td width="19%">Tgl masuk</td>
                <td width="2%">:</td>
                <td width="32%">{{ $tglMasuk }}</td>
                <td width="15%">Jam</td>
                <td width="2%">:</td>
                <td width="30%">{{ $jamMasuk }} wib</td>
            </tr>
            <tr>
                <td>Ruang rawat/ kelas</td>
                <td>:</td>
                <td>{{ $ruangRawat ?: '-' }}</td>
                <td>Dokter DPJP</td>
                <td>:</td>
                <td><b>{{ $namaDpjp }}</b></td>
            </tr>
        </table>
    </div>

    {{-- Tabel CPPT 5 Kolom (RM6-RI) --}}
    <table class="cppt-table">
        <thead>
            <tr>
                <th width="11%">Tanggal,<br>Jam</th>
                <th width="13%">Profesional<br>Pemberi<br>Asuhan</th>
                <th width="35%">
                    HASIL ASESMEN PASIEN DAN PEMBERIAN PELAYANAN
                    <div class="th-sub">
                        (Tulis dengan format SOAP, disertai sasaran. Tulis nama, beri paraf pada akhir catatan)
                    </div>
                </th>
                <th width="22%">
                    INSTRUKSI PPA TERMASUK PASCA BEDAH/ PROSEDUR
                    <div class="th-sub">
                        (Instruksi ditulis dengan rinci dan jelas)
                    </div>
                </th>
                <th width="19%">
                    REVIEW &amp; VERIFIKASI DPJP
                    <div class="th-sub">
                        (Tulis nama, beri paraf, tanggal, jam)
                    </div>
                </th>
            </tr>
        </thead>
        <tbody>
            @for ($i = 0; $i < $minRows; $i++)
                @php $item = $cpptList[$i] ?? null; @endphp
                <tr>
                    <td style="text-align: center; height: 52px;">
                        @if ($item?->tgl_input)
                            <div>{{ \Carbon\Carbon::parse($item->tgl_input)->format('d/m/Y') }}</div>
                            <div>{{ \Carbon\Carbon::parse($item->tgl_input)->format('H.i') }} wib</div>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if ($item)
                            <div><b>{{ $item->profesi }}</b></div>
                            <div style="font-size: 8px; margin-top: 2px;">{{ $item->nama_ppa ?: $item->pic }}</div>
                        @endif
                    </td>
                    <td>
                        @if ($item)
                            @if ($item->subjective)
                                <div><b>S :</b> {!! nl2br(e($item->subjective)) !!}</div>
                            @endif
                            @if ($item->objective)
                                <div><b>O :</b> {!! nl2br(e($item->objective)) !!}</div>
                            @endif
                            @if ($item->assessment)
                                <div><b>A :</b> {!! nl2br(e($item->assessment)) !!}</div>
                            @endif
                            @if ($item->plan)
                                <div><b>P :</b> {!! nl2br(e($item->plan)) !!}</div>
                            @endif
                            @if ($item->sasaran)
                                <div style="margin-top: 2px;"><b>Sasaran :</b> {!! nl2br(e($item->sasaran)) !!}</div>
                            @endif
                            <div class="ppa-sign">
                                Nama &amp; Paraf: <b>{{ $item->nama_ppa ?: $item->pic }}</b>
                            </div>
                        @endif
                    </td>
                    <td>
                        @if ($item?->instruksi)
                            {!! nl2br(e($item->instruksi)) !!}
                        @endif
                    </td>
                    <td>
                        @if ($item)
                            @if ($item->review_dpjp)
                                <div style="margin-bottom: 3px;">{!! nl2br(e($item->review_dpjp)) !!}</div>
                            @endif
                            @if ($item->dokter_dpjp)
                                <div><b>{{ $item->dokter_dpjp }}</b></div>
                            @endif
                            @if ($item->verifikasi_dpjp_tgl)
                                <div style="font-size: 7.8px; margin-top: 2px;">
                                    Tgl: {{ \Carbon\Carbon::parse($item->verifikasi_dpjp_tgl)->format('d/m/Y H.i') }} wib
                                </div>
                            @endif
                        @endif
                    </td>
                </tr>
            @endfor
        </tbody>
    </table>
@endsection
