@extends('print.pdf_layout')
@section('title', 'RM3-IGD - Asesmen Awal Medis IGD (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page {
            margin: 14px 18px;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #000;
        }
        .rm-badge {
            text-align: right;
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 2px;
        }
        table.form-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.form-table td,
        table.form-table th {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: top;
        }
        .section-title {
            background-color: #e9ecef;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
        }
        .chk {
            display: inline-block;
            width: 9px;
            height: 9px;
            border: 1px solid #000;
            text-align: center;
            line-height: 9px;
            font-size: 8px;
            margin-right: 3px;
            font-weight: bold;
            vertical-align: middle;
            background: #fff;
        }
        .chk.checked {
            background: #000;
            color: #fff;
        }
        .page-break {
            page-break-before: always;
        }
        .no-border td {
            border: none !important;
            padding: 1px 3px !important;
        }
    </style>

    @php
        $jk = $asesmen?->jenis_kasus ?? [];
        $gp = $asesmen?->gangguan_perilaku ?? [];
        $tl = $asesmen?->tindak_lanjut ?? [];
        $markers = $asesmen?->pemeriksaan_fisik_gambar ?? [];
    @endphp

    {{-- HALAMAN 1 --}}
    <div class="rm-badge">RM3- IGD</div>
    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 4px;">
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
    <table class="form-table">
        <tr>
            <td colspan="2" class="section-title">Asesmen Awal Medis Pasien Gawat Darurat</td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="font-size: 8px; margin-bottom: 3px;">Petunjuk beri tanda (&radic;) pada kolom yang Anda anggap sesuai dengan kondisi pasien</div>
                <table class="no-border" style="width: 100%;">
                    <tr>
                        <td style="width: 50%;"><strong>Tanggal Masuk :</strong> {{ $asesmen?->tgl_masuk ? $asesmen->tgl_masuk->format('d-m-Y') : '-' }}</td>
                        <td style="width: 50%;"><strong>Jam Asesmen :</strong> {{ $asesmen?->jam_asesmen ? $asesmen->jam_asesmen->format('H:i') : '-' }} WIB</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="width: 22%; font-weight: bold;">Jenis Kasus</td>
            <td style="width: 78%;">
                @foreach ($jenisKasusOptions as $key => $label)
                    <span style="margin-right: 10px; display: inline-block;">
                        @php $isJk = in_array($key, $jk); @endphp
                        <span class="chk {{ $isJk ? 'checked' : '' }}">{{ $isJk ? 'v' : '' }}</span>{{ $label }}
                    </span>
                @endforeach
                @if (in_array('Lainnya', $jk) && $asesmen?->jenis_kasus_lainnya)
                    : {{ $asesmen->jenis_kasus_lainnya }}
                @endif
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Keluhan Utama</td>
            <td style="min-height: 45px;">{!! nl2br(e($asesmen?->keluhan_utama ?? '-')) !!}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Tanda-tanda Vital</td>
            <td>
                <table class="no-border" style="width: 100%;">
                    <tr>
                        <td style="width: 55%;">
                            <strong>GCS :</strong> E {{ $asesmen?->gcs_e ?? '...' }} &nbsp; V {{ $asesmen?->gcs_v ?? '...' }} &nbsp; M {{ $asesmen?->gcs_m ?? '...' }}
                        </td>
                        <td style="width: 45%;">
                            <strong>Reflex Cahaya :</strong> {{ $asesmen?->refleks_cahaya ?? '... / ...' }}
                        </td>
                    </tr>
                    <tr>
                        <td><strong>TD :</strong> {{ $asesmen?->tekanan_darah ?? '... / ...' }} mmHg</td>
                        <td><strong>SpO2 :</strong> {{ $asesmen?->spo2 ?? '...' }} %</td>
                    </tr>
                    <tr>
                        <td><strong>Nadi :</strong> {{ $asesmen?->nadi ?? '...' }} x/menit</td>
                        <td><strong>Pupil :</strong> {{ $asesmen?->pupil_kanan ?? '...' }} mm / {{ $asesmen?->pupil_kiri ?? '...' }} mm</td>
                    </tr>
                    <tr>
                        <td><strong>Pernafasan :</strong> {{ $asesmen?->pernafasan ?? '...' }} x/menit</td>
                        <td><strong>Akral :</strong> {{ $asesmen?->akral ?? '...' }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <strong>Suhu :</strong> {{ $asesmen?->suhu ?? '...' }} &deg;C &nbsp;&nbsp;
                            <strong>BB :</strong> {{ $asesmen?->berat_badan ?? '...' }} kg &nbsp;&nbsp;
                            <strong>TB :</strong> {{ $asesmen?->tinggi_badan ?? '...' }} cm
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Status Alergi</td>
            <td>
                @php $isAlergiTidak = ($asesmen?->status_alergi ?? 'Tidak') === 'Tidak'; @endphp
                @php $isAlergiYa = ($asesmen?->status_alergi ?? '') === 'Ya'; @endphp
                <span class="chk {{ $isAlergiTidak ? 'checked' : '' }}">{{ $isAlergiTidak ? 'v' : '' }}</span> Tidak
                &nbsp;&nbsp;&nbsp;
                <span class="chk {{ $isAlergiYa ? 'checked' : '' }}">{{ $isAlergiYa ? 'v' : '' }}</span> Ya, Sebutkan :
                {{ $asesmen?->status_alergi === 'Ya' ? ($asesmen?->alergi_keterangan ?? '-') : '-' }}
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Gangguan Perilaku</td>
            <td>
                @foreach ($gangguanPerilakuOptions as $key => $label)
                    @php $isGp = in_array($key, $gp); @endphp
                    <span style="display: inline-block; width: 48%; margin-bottom: 2px;">
                        <span class="chk {{ $isGp ? 'checked' : '' }}">{{ $isGp ? 'v' : '' }}</span>{{ $label }}
                    </span>
                @endforeach
                <div style="font-style: italic; font-weight: bold; margin-top: 2px;">
                    Bila ada, lakukan Pengkajian Restrain
                    @if ($asesmen?->pengkajian_restrain)
                        : {{ $asesmen->pengkajian_restrain }}
                    @endif
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="font-weight: bold; margin-bottom: 4px;">Pemeriksaan Fisik (Status Lokalis)</div>
                @if (!empty($markers))
                    <table class="form-table" style="margin-bottom: 5px; font-size: 8px;">
                        <thead>
                            <tr>
                                <th style="width: 25px;">No</th>
                                <th style="width: 110px;">Area Anatomi</th>
                                <th style="width: 130px;">Kode Gambar</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($markers as $i => $m)
                                @php $kd = $m['kode'] ?? 'A'; @endphp
                                <tr>
                                    <td style="text-align: center;">{{ $i + 1 }}</td>
                                    <td>{{ $m['region'] ?? '-' }}</td>
                                    <td><strong>{{ $kd }}</strong> - {{ $kodeGambarOptions[$kd]['label'] ?? '' }}</td>
                                    <td>{{ $m['keterangan'] ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
                <div><strong>Catatan Pemeriksaan Fisik:</strong> {!! nl2br(e($asesmen?->pemeriksaan_fisik_catatan ?? '-')) !!}</div>
                <div style="margin-top: 6px; border: 1px solid #999; padding: 4px; font-size: 8px;">
                    <strong>Kode Gambar:</strong>
                    @foreach ($kodeGambarOptions as $k => $meta)
                        <span style="margin-right: 8px;"><strong>{{ $k }}</strong>: {{ $meta['label'] }}</span>
                    @endforeach
                </div>
            </td>
        </tr>
    </table>

    {{-- HALAMAN 2 --}}
    <div class="page-break"></div>
    <div class="rm-badge">RM3- IGD (Halaman 2)</div>
    <table class="form-table">
        <tr>
            <td style="width: 22%; font-weight: bold;">Subjektif :</td>
            <td style="min-height: 45px;">{!! nl2br(e($asesmen?->subjektif ?? '-')) !!}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Objektif :</td>
            <td style="min-height: 45px;">{!! nl2br(e($asesmen?->objektif ?? '-')) !!}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Pemeriksaan Penunjang :</td>
            <td>
                <div><strong>EKG :</strong> {{ $asesmen?->penunjang_ekg ?? '-' }}</div>
                <div><strong>Radiologi :</strong> {{ $asesmen?->penunjang_radiologi ?? '-' }}</div>
                <div><strong>Laboratorium :</strong> {{ $asesmen?->penunjang_laboratorium ?? '-' }}</div>
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Diagnosis :</td>
            <td>
                <div><strong>Diagnosa Kerja :</strong> {{ $asesmen?->diagnosa_kerja ?? '-' }}</div>
                <div><strong>Diagnosa Banding :</strong> {{ $asesmen?->diagnosa_banding ?? '-' }}</div>
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Sasaran :</td>
            <td>{!! nl2br(e($asesmen?->sasaran ?? '-')) !!}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Rencana Asuhan :</td>
            <td style="min-height: 45px;">{!! nl2br(e($asesmen?->rencana_asuhan ?? '-')) !!}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Instruksi :</td>
            <td style="min-height: 45px;">{!! nl2br(e($asesmen?->instruksi ?? '-')) !!}</td>
        </tr>
        <tr>
            <td colspan="2">
                <div>
                    <strong>Dirawat Konsul Spesialis :</strong> {{ $asesmen?->konsul_spesialis ?? '........................' }}
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <strong>Jam Konsul :</strong> {{ $asesmen?->jam_konsul ?? '............' }}
                </div>
                <div style="margin-top: 4px;">
                    <strong>Pulang :</strong>
                    @php $isIjin = $asesmen?->status_pulang === 'Ijin Dokter'; @endphp
                    @php $isAps = $asesmen?->status_pulang === 'Permintaan Sendiri'; @endphp
                    <span class="chk {{ $isIjin ? 'checked' : '' }}">{{ $isIjin ? 'v' : '' }}</span> Ijin Dokter
                    &nbsp;&nbsp;&nbsp;
                    <span class="chk {{ $isAps ? 'checked' : '' }}">{{ $isAps ? 'v' : '' }}</span> Permintaan Sendiri
                </div>
                <div style="margin-top: 4px;">
                    <strong>Terapi Pulang :</strong> {!! nl2br(e($asesmen?->terapi_pulang ?? '-')) !!}
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <table class="no-border" style="width: 100%;">
                    <tr>
                        <td style="width: 65%; vertical-align: top;">
                            <div style="font-weight: bold; margin-bottom: 3px;">Tindak Lanjut :</div>
                            @php $isKontrol = in_array('Kontrol Ke Poli / Puskesmas', $tl); @endphp
                            @php $isRujuk = in_array('Rujuk', $tl); @endphp
                            @php $isEdukasi = in_array('Edukasi', $tl); @endphp
                            <div>
                                <span class="chk {{ $isKontrol ? 'checked' : '' }}">{{ $isKontrol ? 'v' : '' }}</span>
                                Kontrol Ke Poli / Puskesmas
                            </div>
                            <div style="margin-top: 2px;">
                                <span class="chk {{ $isRujuk ? 'checked' : '' }}">{{ $isRujuk ? 'v' : '' }}</span>
                                Rujuk Ke : {{ $asesmen?->rujuk_ke ?? '..................' }}
                                &nbsp;&nbsp;
                                Alasan Rujuk : {{ $asesmen?->alasan_rujuk ?? '..................' }}
                            </div>
                            <div style="margin-top: 2px;">
                                <span class="chk {{ $isEdukasi ? 'checked' : '' }}">{{ $isEdukasi ? 'v' : '' }}</span>
                                Edukasi : {{ $asesmen?->edukasi_tindak_lanjut ?? '-' }}
                            </div>
                        </td>
                        <td style="width: 35%; text-align: center; vertical-align: bottom;">
                            <div>Dokter Jaga</div>
                            <br><br><br>
                            <div>( {{ $asesmen?->dokter_jaga ?? '..............................' }} )</div>
                            <div style="font-size: 7.5px;">Nama Jelas &amp; Tanda Tangan</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
