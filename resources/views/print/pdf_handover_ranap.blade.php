@extends('print.pdf_layout')
@section('title', 'RM3.1-RI - Serah Terima (Hand Over) Pasien (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page {
            size: A4 landscape;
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
            font-size: 11px;
            padding: 4px 0;
            letter-spacing: 0.4px;
        }

        .sub-header-box {
            border: 1px solid #000;
            border-top: 0;
            padding: 4px 6px;
        }

        table.ho-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }

        table.ho-table thead {
            display: table-header-group;
        }

        table.ho-table th,
        table.ho-table td {
            border: 1px solid #000;
            border-top: 0;
            padding: 4px 5px;
            vertical-align: top;
        }

        table.ho-table th {
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            font-size: 8.3px;
            background-color: #f8f9fa;
        }

        .th-sub {
            font-weight: normal;
            font-size: 7.5px;
            margin-top: 2px;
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
        $tglLahir = $kunjungan->pasien?->tgl_lahir ?? $kunjungan->tgl_lahir;
        $hoList = $items ?? collect();
        $minRows = max(6, $hoList->count());
    @endphp

    <div class="rm-badge">RM3.1-RI</div>

    {{-- Header Kop + Identitas Pasien --}}
    <table class="header-box">
        <tr>
            <td width="53%" style="text-align: center; vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKarcisPath() }}" style="height: 30px; margin-bottom: 2px;"><br>
                <span style="font-size: 8px;">Jl. Merdeka Utara, Desa Ciledug Kulon, Kec. Ciledug</span><br>
                <span style="font-size: 8px;">Email : klinikutamakitasehat@gmail.com / 0231 - 8844992</span>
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
                        <td>Tgl.Lahir</td>
                        <td>:</td>
                        <td><b>{{ $tglLahir ? \Carbon\Carbon::parse($tglLahir)->format('d - m - Y') : '-' }}</b></td>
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

    <div class="title-bar">SERAH TERIMA ( HAND OVER ) PASIEN</div>

    {{-- Sub-header Rawat Inap --}}
    <div class="sub-header-box">
        <table class="plain" style="font-size: 8.5px;">
            <tr>
                <td width="16%">Tgl masuk</td>
                <td width="2%">:</td>
                <td width="35%">{{ $tglMasuk }}</td>
                <td width="14%">Jam</td>
                <td width="2%">:</td>
                <td width="31%">{{ $jamMasuk }} WIB</td>
            </tr>
            <tr>
                <td>Ruang Rawat/ Kelas</td>
                <td>:</td>
                <td>{{ $ruangRawat ?: '-' }}</td>
                <td>Dokter DPJP</td>
                <td>:</td>
                <td><b>{{ $namaDpjp }}</b></td>
            </tr>
        </table>
    </div>

    {{-- Tabel Hand Over 7 Kolom (RM3.1-RI) --}}
    <table class="ho-table">
        <thead>
            <tr>
                <th rowspan="2" width="10%">Tanggal / Bulan<br>/ Tahun / Jam</th>
                <th rowspan="2" width="30%">
                    Hal-Hal Kritikal yang dikomunikasikan
                    <div class="th-sub">
                        ( Diisi oleh PPA , Staf Medis,Staf Keperawatan Dan Staf Klinis Lainnya tiap pergantian shift )
                    </div>
                </th>
                <th width="11%">Yang Menyerahkan</th>
                <th width="11%">Yang Menerima</th>
                <th rowspan="2" width="11%">Mengetahui<br>Pasien / keluarga</th>
                <th rowspan="2" width="16%">
                    Evaluasi
                    <div class="th-sub">( Tanggal , Bulan , Tahun , Jam )</div>
                </th>
                <th rowspan="2" width="11%">
                    Verifikasi Oleh<br>KARU / PPJA
                    <div class="th-sub">( Nama &amp; TTD )</div>
                </th>
            </tr>
            <tr>
                <th style="border-top: 1px solid #000; font-size: 7.8px;">Nama &amp; TTD</th>
                <th style="border-top: 1px solid #000; font-size: 7.8px;">Nama &amp; TTD</th>
            </tr>
        </thead>
        <tbody>
            @for ($i = 0; $i < $minRows; $i++)
                @php $row = $hoList[$i] ?? null; @endphp
                <tr>
                    <td style="text-align: center; height: 48px;">
                        @if ($row?->waktu_serah_terima)
                            <div>{{ $row->waktu_serah_terima->format('d/m/Y') }}</div>
                            <div>{{ $row->waktu_serah_terima->format('H.i') }} WIB</div>
                        @endif
                    </td>
                    <td>
                        @if ($row?->hal_kritikal)
                            {!! nl2br(e($row->hal_kritikal)) !!}
                        @endif
                    </td>
                    <td style="text-align: center; vertical-align: bottom;">
                        @if ($row?->yang_menyerahkan)
                            <div style="font-size: 8px; padding-top: 24px;"><b>{{ $row->yang_menyerahkan }}</b></div>
                        @endif
                    </td>
                    <td style="text-align: center; vertical-align: bottom;">
                        @if ($row?->yang_menerima)
                            <div style="font-size: 8px; padding-top: 24px;"><b>{{ $row->yang_menerima }}</b></div>
                        @endif
                    </td>
                    <td style="text-align: center; vertical-align: bottom;">
                        @if ($row?->mengetahui_pasien_keluarga)
                            <div style="font-size: 8px; padding-top: 24px;">{{ $row->mengetahui_pasien_keluarga }}</div>
                        @endif
                    </td>
                    <td>
                        @if ($row)
                            @if ($row->evaluasi)
                                <div>{!! nl2br(e($row->evaluasi)) !!}</div>
                            @endif
                            @if ($row->evaluasi_waktu)
                                <div style="font-size: 7.8px; margin-top: 3px;">
                                    {{ $row->evaluasi_waktu->format('d/m/Y H.i') }} WIB
                                </div>
                            @endif
                        @endif
                    </td>
                    <td style="text-align: center; vertical-align: bottom;">
                        @if ($row?->verifikasi_karu_ppja)
                            <div style="font-size: 8px; padding-top: 24px;"><b>{{ $row->verifikasi_karu_ppja }}</b></div>
                        @endif
                    </td>
                </tr>
            @endfor
        </tbody>
    </table>
@endsection
