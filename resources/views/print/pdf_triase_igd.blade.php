@extends('print.pdf_layout')
@section('title', 'RM2-IGD - Triase IGD (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page {
            margin: 12px 15px;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
            color: #000;
        }
        .rm-badge {
            text-align: right;
            font-weight: bold;
            font-size: 9px;
            margin-bottom: 2px;
        }
        .ats-title {
            background-color: #d9d9d9;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
            padding: 3px;
            border: 1px solid #000;
            border-top: 0;
        }
        .keluhan-box {
            border: 1px solid #000;
            border-top: 0;
            padding: 3px 5px;
            min-height: 18px;
            font-size: 8px;
        }
        .ats-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            font-size: 7.2px;
        }
        .ats-table th,
        .ats-table td {
            border: 1px solid #000;
            padding: 2px 3px;
            vertical-align: top;
        }
        .ats-item {
            margin-bottom: 1.5px;
            line-height: 1.2;
        }
        .chk-box {
            display: inline-block;
            width: 7px;
            height: 7px;
            border: 1px solid #000;
            text-align: center;
            line-height: 7px;
            font-size: 7px;
            font-weight: bold;
            margin-right: 2px;
            vertical-align: middle;
            background: #fff;
        }
        .chk-box.checked {
            background: #000;
            color: #fff;
        }
        .ttv-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5px;
        }
        .ttv-table td {
            border: 0 !important;
            padding: 1.5px 1px;
            vertical-align: top;
        }
        .ttv-line {
            border-bottom: 1px dotted #000 !important;
        }
        .footer-sign {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 8.5px;
        }
        .footer-sign td {
            border: 0 !important;
            vertical-align: top;
            padding: 2px 4px;
        }
    </style>

    @php
        $atsItems = $triase?->ats_items ?? [];
        $tdText = ($triase?->sistole || $triase?->diastole)
            ? trim(($triase->sistole ?? '-') . ' / ' . ($triase->diastole ?? '-'))
            : ($triase?->tekanan_darah ?? '-');
        $waktuAsesmen = $triase?->waktu_asesmen
            ? \Carbon\Carbon::parse($triase->waktu_asesmen)
            : null;
    @endphp

    <div class="rm-badge">RM2-IGD</div>

    {{-- Kop Surat (Referensi pdf_notarajal) --}}
    <table class="table table-sm table-bordered" style="font-size: 8.5px;">
        <tr>
            <td width="8%" class="text-center" style="vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKarcisPath() }}" style="height: 36px;">
            </td>
            <td width="47%" style="vertical-align: middle;">
                <b style="font-size: 10px;">{{ strtoupper(env('APP_NAME_LONG', 'KLINIK UTAMA KITA SEHAT')) }}</b><br>
                Jl. Raya Merdeka Utama Ciledug Desa Ciledug Kulon,<br>
                Kec. Ciledug, Kabupaten Cirebon, Jawa Barat 45682<br>
                www.klinikkitasehat.com - 0812-2087-7566 (Whatsapp)
            </td>
            <td width="45%" style="vertical-align: top;">
                <table class="table-borderless" style="width: 100%; font-size: 8px;">
                    <tr>
                        <td width="18%">No. RM</td>
                        <td width="3%">:</td>
                        <td><b>{{ $kunjungan->norm ?? '-' }}</b></td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td><b>{{ $kunjungan->nama ?? '-' }}</b></td>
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

    <div class="ats-title">ATS (AUSTRALIAN TRIAGE SCALE)</div>
    <div class="keluhan-box">
        <b>Keluhan :</b> {{ $triase?->keluhan_utama ?? '-' }}
        @if ($triase?->level_triase && isset($levelMeta[$triase->level_triase]))
            @php $lm = $levelMeta[$triase->level_triase]; @endphp
            <span style="float: right; font-weight: bold; padding: 1px 6px; background: {{ $lm['hex'] }}; color: {{ $lm['text'] }}; border: 1px solid #000;">
                HASIL TRIASE : {{ $lm['label'] }} ({{ $lm['title'] }} - {{ $lm['time'] }})
            </span>
        @endif
    </div>

    <table class="ats-table">
        <thead>
            <tr>
                <th width="5%" class="text-center" style="background: #2f2f2f; color: #fff;">KATEGORI</th>
                @foreach ($levelMeta as $lvl => $meta)
                    <th width="15%" class="text-center" style="background: {{ $meta['hex'] }}; color: {{ $meta['text'] }};">
                        {{ $meta['label'] }}
                    </th>
                @endforeach
                <th width="20%" class="text-center" style="background: #e9ecef; color: #000;">TANDA TANDA VITAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($atsMatrix as $kategori => $levels)
                <tr>
                    <td class="text-center" style="font-weight: bold; vertical-align: middle; font-size: 9px;">
                        {{ $kategori }}
                    </td>
                    @foreach (range(1, 5) as $lvl)
                        @php $cell = $levels[$lvl] ?? []; @endphp
                        <td>
                            @if (!empty($cell['items']))
                                @foreach ($cell['items'] as $key => $label)
                                    @php $isChecked = !empty($atsItems[$key]); @endphp
                                    <div class="ats-item">
                                        <span class="chk-box {{ $isChecked ? 'checked' : '' }}">{{ $isChecked ? 'v' : '' }}</span>
                                        {{ $label }}
                                    </div>
                                @endforeach
                            @endif

                            @if (!empty($cell['groups']))
                                @foreach ($cell['groups'] as $groupTitle => $groupItems)
                                    <div style="font-weight: bold; margin-top: 3px; margin-bottom: 1px;">{{ $groupTitle }}</div>
                                    @foreach ($groupItems as $key => $label)
                                        @php $isChecked = !empty($atsItems[$key]); @endphp
                                        <div class="ats-item">
                                            <span class="chk-box {{ $isChecked ? 'checked' : '' }}">{{ $isChecked ? 'v' : '' }}</span>
                                            {{ $label }}
                                        </div>
                                    @endforeach
                                @endforeach
                            @endif

                            @if (!empty($cell['footer']))
                                <div style="margin-top: 4px; padding-top: 2px; border-top: 1px solid #999; font-weight: bold; text-align: center;">
                                    {!! nl2br(e($cell['footer'])) !!}
                                </div>
                            @endif
                        </td>
                    @endforeach

                    @if ($loop->first)
                        <td rowspan="5" style="vertical-align: top;">
                            <table class="ttv-table">
                                <tr>
                                    <td width="38%">TD</td>
                                    <td width="5%">:</td>
                                    <td class="ttv-line"><b>{{ $tdText }}</b> mmHg</td>
                                </tr>
                                <tr>
                                    <td>Nadi</td>
                                    <td>:</td>
                                    <td class="ttv-line"><b>{{ $triase?->nadi ?? '-' }}</b> x/mnt</td>
                                </tr>
                                <tr>
                                    <td>Pernafasan</td>
                                    <td>:</td>
                                    <td class="ttv-line"><b>{{ $triase?->pernafasan ?? '-' }}</b> x/mnt</td>
                                </tr>
                                <tr>
                                    <td>Suhu</td>
                                    <td>:</td>
                                    <td class="ttv-line"><b>{{ $triase?->suhu ?? '-' }}</b> &deg;C</td>
                                </tr>
                                <tr>
                                    <td>Sp.O2</td>
                                    <td>:</td>
                                    <td class="ttv-line"><b>{{ $triase?->spo2 ?? '-' }}</b> %</td>
                                </tr>
                                <tr>
                                    <td colspan="3" style="padding-top: 5px;">
                                        <b>GCS :</b>
                                        E: <u>{{ $triase?->gcs_e ?? '...' }}</u>
                                        &nbsp; V: <u>{{ $triase?->gcs_v ?? '...' }}</u>
                                        &nbsp; M: <u>{{ $triase?->gcs_m ?? '...' }}</u>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pupil</td>
                                    <td>:</td>
                                    <td class="ttv-line">
                                        <b>{{ $triase?->pupil_kanan ?? '...' }}</b> mm /
                                        <b>{{ $triase?->pupil_kiri ?? '...' }}</b> mm
                                    </td>
                                </tr>
                                <tr>
                                    <td>Reflek Cahaya</td>
                                    <td>:</td>
                                    <td class="ttv-line"><b>{{ $triase?->refleks_cahaya ?? '-' }}</b></td>
                                </tr>
                                <tr>
                                    <td>Akral</td>
                                    <td>:</td>
                                    <td class="ttv-line"><b>{{ $triase?->akral ?? '-' }}</b></td>
                                </tr>
                                <tr>
                                    <td>TB</td>
                                    <td>:</td>
                                    <td class="ttv-line"><b>{{ $triase?->tinggi_badan ?? '-' }}</b> cm</td>
                                </tr>
                                <tr>
                                    <td>BB</td>
                                    <td>:</td>
                                    <td class="ttv-line"><b>{{ $triase?->berat_badan ?? '-' }}</b> kg</td>
                                </tr>
                                <tr>
                                    <td colspan="3" style="padding-top: 6px;">
                                        <b>Alergi Obat :</b> {{ $triase?->alergi_obat ?? '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" style="padding-top: 4px;">
                                        <b>Alergi Makanan :</b> {{ $triase?->alergi_makanan ?? '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" style="padding-top: 4px;">
                                        <b>Alergi Lainnya :</b> {{ $triase?->alergi_lainnya ?? '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top: 6px;">Gol. Darah</td>
                                    <td style="padding-top: 6px;">:</td>
                                    <td class="ttv-line" style="padding-top: 6px;"><b>{{ $triase?->golongan_darah ?? '-' }}</b></td>
                                </tr>
                                <tr>
                                    <td>Rhesus</td>
                                    <td>:</td>
                                    <td class="ttv-line"><b>{{ $triase?->rhesus ?? '-' }}</b></td>
                                </tr>
                            </table>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="footer-sign">
        <tr>
            <td width="35%" class="text-center">
                <u>Dokter IGD</u>
                <br><br><br><br>
                ( {{ $triase?->dokter_igd ?? ($kunjungan->dokters?->nama ?? '..............................') }} )
            </td>
            <td width="35%" class="text-center">
                <u>Perawat IGD</u>
                <br><br><br><br>
                ( {{ $triase?->perawat_igd ?? '..............................' }} )
            </td>
            <td width="30%">
                <u>Waktu Assessment</u><br>
                <table class="table-borderless" style="width: 100%; font-size: 8.5px; margin-top: 3px;">
                    <tr>
                        <td width="35%">Tanggal</td>
                        <td width="5%">:</td>
                        <td>{{ $waktuAsesmen ? $waktuAsesmen->translatedFormat('d F Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <td>Pukul</td>
                        <td>:</td>
                        <td>{{ $waktuAsesmen ? $waktuAsesmen->format('H:i') . ' WIB' : '-' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
