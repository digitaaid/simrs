@extends('print.pdf_layout')
@section('title', 'RM2-RI Asesmen Awal Medis Rawat Inap')

@section('content')
    <style>
        .rm2-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        .rm2-table td, .rm2-table th {
            border: 1px solid #000;
            padding: 2px 4px;
            vertical-align: top;
        }
        .rm2-header-title {
            text-align: center;
            font-weight: bold;
            font-size: 10.5px;
            background: #f2f2f2;
            padding: 3px;
        }
        .rm2-section-title {
            text-align: center;
            font-weight: bold;
            font-size: 9.5px;
            background: #f2f2f2;
            padding: 2px;
        }
        .rm2-no-border td {
            border: none !important;
            padding: 1px 3px;
        }
        .page-break {
            page-break-before: always;
        }
        .check-box {
            display: inline-block;
            width: 9px;
            height: 9px;
            border: 1px solid #000;
            text-align: center;
            line-height: 9px;
            font-size: 8px;
            margin-right: 3px;
        }
        .circle-choice {
            border: 1px solid #000;
            border-radius: 8px;
            padding: 0 4px;
            font-weight: bold;
        }
        .cek {
            font-family: 'DejaVu Sans', sans-serif;
            font-weight: bold;
        }
    </style>

    @php
        $pasien = $kunjungan->pasien;
        $organs = $asesmen?->pemeriksaan_organ ?? [];
        $dpList = $asesmen?->discharge_perawatan_lanjutan ?? [];
        $td = ($asesmen?->sistole || $asesmen?->diastole)
            ? ($asesmen->sistole ?? '-') . ' / ' . ($asesmen->diastole ?? '-')
            : '..... / .....';
    @endphp

    {{-- PAGE 1: RM2-RI --}}
    <div style="text-align: right; font-size: 9px; font-weight: bold; margin-bottom: 2px;">RM2 -RI</div>
    <table class="rm2-table">
        <tr>
            <td width="55%" style="padding: 6px;">
                <table class="rm2-no-border" style="width: 100%;">
                    <tr>
                        <td width="22%" style="text-align: center;">
                            <img src="{{ \App\Models\Pengaturan::resolveLogoKarcisPath() }}" style="height: 36px;">
                        </td>
                        <td width="78%" style="text-align: center;">
                            <b style="font-size: 11px;">{{ strtoupper(env('APP_NAME_LONG', 'KLINIK UTAMA KITA SEHAT')) }}</b><br>
                            <span style="font-size: 8.5px;">
                                Jl. Merdeka Utara Desa Ciledug Kulon Kec. Ciledug<br>
                                Email : klinikutamakitasehat@gmail.com / 0231 - 8844992
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
            <td width="45%" style="padding: 4px;">
                <table class="rm2-no-border" style="width: 100%; font-size: 9px;">
                    <tr>
                        <td width="24%">No RM</td>
                        <td width="5%">:</td>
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
                        <td>{{ $pasien?->nik ?? $kunjungan->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td>{{ $pasien?->alamat ?? '-' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="rm2-header-title">ASSESMEN AWAL MEDIS RAWAT INAP</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 4px 6px;">
                <table class="rm2-no-border" style="width: 100%;">
                    <tr>
                        <td width="35%">
                            Tgl masuk : <b>{{ $asesmen?->tgl_masuk ? $asesmen->tgl_masuk->format('d-m-Y') : '............' }}</b>
                        </td>
                        <td width="30%">
                            Jam : <b>{{ $asesmen?->jam_asesmen ?? '......' }}</b> WIB
                        </td>
                        <td width="35%">
                            Ruang rawat : <b>{{ $asesmen?->ruang_rawat ?? '............' }}</b>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            Dokter DPJP : <b>{{ $asesmen?->dokter_dpjp ?? ($kunjungan->dokters->nama ?? '....................') }}</b>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="rm2-section-title">ANAMNESIS</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 4px 6px; line-height: 1.3;">
                <b>KELUHAN UTAMA :</b> {{ $asesmen?->keluhan_utama ?: '-' }}<br>
                <b>RIWAYAT PENYAKIT SEKARANG :</b>
                {!! $asesmen?->riwayat_penyakit_sekarang ? nl2br(e($asesmen->riwayat_penyakit_sekarang)) : '-' !!}<br>

                <b>RIWAYAT PENGOBATAN SEBELUM MASUK KLINIK :</b>
                (<span class="{{ $asesmen?->status_pengobatan === 'Ada' ? 'circle-choice' : '' }}">Ada</span> /
                <span class="{{ $asesmen?->status_pengobatan !== 'Ada' ? 'circle-choice' : '' }}">Tidak Ada</span>)
                bila ada : {{ $asesmen?->riwayat_pengobatan ?: '..................................................................................' }}<br>

                <b>RIWAYAT PENYAKIT DAHULU :</b>
                (<span class="{{ $asesmen?->status_penyakit_dahulu === 'Ada' ? 'circle-choice' : '' }}">Ada</span> /
                <span class="{{ $asesmen?->status_penyakit_dahulu !== 'Ada' ? 'circle-choice' : '' }}">Tidak Ada</span>),
                bila ada : {{ $asesmen?->riwayat_penyakit_terdahulu ?: '..........................................................' }}<br>

                <b>RIWAYAT PENYAKIT KELUARGA :</b>
                (<span class="{{ $asesmen?->status_penyakit_keluarga === 'Ada' ? 'circle-choice' : '' }}">Ada</span> /
                <span class="{{ $asesmen?->status_penyakit_keluarga !== 'Ada' ? 'circle-choice' : '' }}">Tidak Ada</span>),
                bila ada : {{ $asesmen?->riwayat_penyakit_keluarga ?: '..........................................................' }}<br>

                <b>RIWAYAT ALERGI :</b>
                (<span class="{{ $asesmen?->status_alergi === 'Ada' ? 'circle-choice' : '' }}">Ada</span> /
                <span class="{{ $asesmen?->status_alergi !== 'Ada' ? 'circle-choice' : '' }}">Tidak Ada</span>),
                bila ada : {{ $asesmen?->alergi_keterangan ?: '...................................................................' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" class="rm2-section-title">PEMERIKSAAN FISIK</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 5px 6px;">
                <table class="rm2-no-border" style="width: 100%; margin-bottom: 4px;">
                    <tr>
                        <td colspan="4"><b>KEADAAN UMUM :</b> {{ $asesmen?->keadaan_umum ?: '............' }}</td>
                    </tr>
                    <tr>
                        <td width="35%">
                            <b>GCS :</b> E {{ $asesmen?->gcs_e ?: '...' }} V {{ $asesmen?->gcs_v ?: '...' }} M {{ $asesmen?->gcs_m ?: '...' }}
                        </td>
                        <td width="30%">
                            Berat Badan : {{ $asesmen?->berat_badan ?: '......' }} kg
                        </td>
                        <td width="35%" colspan="2">
                            Tinggi Badan : {{ $asesmen?->tinggi_badan ?: '......' }} cm
                        </td>
                    </tr>
                    <tr>
                        <td><b>VITAL SIGN :</b> Kesadaran : {{ $asesmen?->kesadaran ?: '......' }}</td>
                        <td>TD : {{ $td }} mmHg</td>
                        <td>HR : {{ $asesmen?->nadi ?: '....' }} x/menit</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>RR : {{ $asesmen?->pernafasan ?: '....' }} x/Menit</td>
                        <td>T : {{ $asesmen?->suhu ?: '....' }} °C</td>
                        <td colspan="2">SpO2 : {{ $asesmen?->spo2 ?: '....' }} %</td>
                    </tr>
                </table>

                <table style="width: 100%; border-collapse: collapse; margin-top: 4px;">
                    <tr>
                        <td width="48%" style="border: none; padding: 0 6px 0 0; vertical-align: top;">
                            <table class="rm2-table" style="font-size: 9px;">
                                <tr>
                                    <th width="65%"></th>
                                    <th width="35%" style="text-align: center;">Normal (<span class="cek">&#10003;</span>)</th>
                                </tr>
                                @foreach ($organKiri as $key => $label)
                                    @php $val = $organs[$key] ?? ''; @endphp
                                    <tr>
                                        <td>{{ $label }}</td>
                                        <td style="text-align: center;">
                                            @if ($val === 'Normal')
                                                <span class="cek">&#10003;</span>
                                            @elseif ($val)
                                                {{ $val }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </td>
                        <td width="4%" style="border: none;"></td>
                        <td width="48%" style="border: none; padding: 0; vertical-align: top;">
                            <table class="rm2-table" style="font-size: 9px;">
                                <tr>
                                    <th width="65%"></th>
                                    <th width="35%" style="text-align: center;">Normal (<span class="cek">&#10003;</span>)</th>
                                </tr>
                                @foreach ($organKanan as $key => $label)
                                    @php $val = $organs[$key] ?? ''; @endphp
                                    <tr>
                                        <td>{{ $label }}</td>
                                        <td style="text-align: center;">
                                            @if ($val === 'Normal')
                                                <span class="cek">&#10003;</span>
                                            @elseif ($val)
                                                {{ $val }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>
                </table>

                <div style="border: 1px solid #000; margin-top: 4px; padding: 3px 5px; min-height: 22px;">
                    <b>Bila terdapat kelainan / temuan :</b><br>
                    {!! $asesmen?->pemeriksaan_fisik ? nl2br(e($asesmen->pemeriksaan_fisik)) : '-' !!}
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 4px 6px;">
                <b>STATUS LOKALIS</b> (Kanan / Kiri) :
                {!! $asesmen?->status_lokalis ? nl2br(e($asesmen->status_lokalis)) : '-' !!}
            </td>
        </tr>
        <tr>
            <td colspan="2" class="rm2-section-title">ASSESMEN NYERI</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 4px 6px;">
                Adakah nyeri :
                <span class="check-box cek">{!! $asesmen?->nyeri_ada === 'Ada' ? '&#10003;' : '' !!}</span> Ada &nbsp;&nbsp;&nbsp;
                <span class="check-box cek">{!! $asesmen?->nyeri_ada !== 'Ada' ? '&#10003;' : '' !!}</span> Tidak &nbsp;&nbsp;&nbsp;
                Skala : <b>{{ $asesmen?->nyeri_skala ?? '......' }}</b><br>

                <table class="rm2-table" style="text-align: center; font-size: 8px; margin: 3px 0;">
                    <tr>
                        <td>0<br>Tidak sakit</td>
                        <td>2<br>Sedikit sakit</td>
                        <td>4<br>Agak mengganggu</td>
                        <td>6<br>Mengganggu aktivitas</td>
                        <td>8<br>Sangat mengganggu</td>
                        <td>10<br>Tak tertahankan</td>
                    </tr>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3px;">
                            Skala Numerik:
                            @for ($n = 0; $n <= 10; $n++)
                                <span style="display: inline-block; width: 16px; {{ (string)($asesmen?->nyeri_skala) === (string)$n ? 'border: 1px solid #000; font-weight: bold; background: #eee;' : '' }}">{{ $n }}</span>
                            @endfor
                        </td>
                    </tr>
                </table>

                2. Frekuensi nyeri :
                <span class="check-box cek">{!! $asesmen?->nyeri_frekuensi === 'Jarang' ? '&#10003;' : '' !!}</span> Jarang &nbsp;&nbsp;
                <span class="check-box cek">{!! $asesmen?->nyeri_frekuensi === 'Hilang timbul' ? '&#10003;' : '' !!}</span> Hilang timbul &nbsp;&nbsp;
                <span class="check-box cek">{!! $asesmen?->nyeri_frekuensi === 'Terus menerus' ? '&#10003;' : '' !!}</span> Terus menerus<br>
                3. Lama Nyeri : {{ $asesmen?->nyeri_lama ?: '-' }}<br>
                4. Menjalar :
                <span class="check-box cek">{!! $asesmen?->nyeri_menjalar !== 'Ya' ? '&#10003;' : '' !!}</span> Tidak &nbsp;&nbsp;
                <span class="check-box cek">{!! $asesmen?->nyeri_menjalar === 'Ya' ? '&#10003;' : '' !!}</span> Ya, Ke : {{ $asesmen?->nyeri_menjalar_ke ?: '..................' }}<br>
                5. Kualitas Nyeri :
                <span class="check-box cek">{!! $asesmen?->nyeri_kualitas === 'Nyeri Tumpul' ? '&#10003;' : '' !!}</span> Nyeri Tumpul &nbsp;&nbsp;
                <span class="check-box cek">{!! $asesmen?->nyeri_kualitas === 'Nyeri Tajam' ? '&#10003;' : '' !!}</span> Nyeri Tajam &nbsp;&nbsp;
                <span class="check-box cek">{!! $asesmen?->nyeri_kualitas === 'Panas / Terbakar' ? '&#10003;' : '' !!}</span> Panas / Terbakar
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 5px 6px;">
                <b>RENCANA PEMERIKSAAN PENUNJANG:</b><br>
                1. Laboratorium : {{ $asesmen?->penunjang_lab ?: '-' }}<br>
                2. Radiologi : {{ $asesmen?->penunjang_rad ?: '-' }}<br>
                3. Pemeriksaan lainnya : {{ $asesmen?->penunjang_lainnya ?: '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 4px 6px;">
                <b>DIAGNOSA KERJA :</b> {!! $asesmen?->diagnosa_masuk ? nl2br(e($asesmen->diagnosa_masuk)) : '-' !!}<br>
                <b>DIAGNOSA BANDING :</b> {!! $asesmen?->diagnosa_banding ? nl2br(e($asesmen->diagnosa_banding)) : '-' !!}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 4px 6px;">
                <b>RENCANA ASUHAN MEDIS :</b><br>
                1. Operatif : {{ $asesmen?->rencana_operatif ?: '-' }} &nbsp;&nbsp;|&nbsp;&nbsp;
                2. Non Operatif : {{ $asesmen?->rencana_non_operatif ?: '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 4px 6px;">
                <b>PENGOBATAN/TERAPI :</b><br>
                {!! $asesmen?->rencana_terapi ? nl2br(e($asesmen->rencana_terapi)) : '-' !!}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 5px 6px;">
                <b>PERENCANAAN PULANG/ DISCHARGE PLANNING</b><br>
                1. Pasien/ Keluarga diberikan informasi tentang perkiraan lama rawat :
                <span class="{{ $asesmen?->discharge_info_lama_rawat !== 'Tidak' ? 'circle-choice' : '' }}">1. ya</span> &nbsp;&nbsp;
                <span class="{{ $asesmen?->discharge_info_lama_rawat === 'Tidak' ? 'circle-choice' : '' }}">2. Tidak</span><br>
                2. Perawatan lanjutan yang diberikan di rumah<br>
                <table class="rm2-no-border" style="width: 100%; margin-top: 2px;">
                    @foreach (array_chunk($dischargeOptions, 2) as $pair)
                        <tr>
                            @foreach ($pair as $opt)
                                <td width="50%">
                                    <span class="check-box cek">{!! in_array($opt, $dpList) ? '&#10003;' : '' !!}</span> {{ $opt }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
                <br>
                <table class="rm2-no-border" style="width: 100%;">
                    <tr>
                        <td width="55%" style="vertical-align: bottom;">
                            Tanggal : {{ $asesmen?->tgl_ttd ? $asesmen->tgl_ttd->format('d/m/Y') : '..../..../......' }}
                            &nbsp;&nbsp; Jam : {{ $asesmen?->jam_ttd ?? '......' }} WIB
                        </td>
                        <td width="45%" style="text-align: center;">
                            Mengetahui<br>
                            Dokter DPJP,<br><br><br><br>
                            <b>( {{ $asesmen?->dokter_dpjp ?? ($kunjungan->dokters->nama ?? '..................................') }} )</b><br>
                            <span style="font-size: 8px;">(Nama &amp; Tanda Tangan)</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
