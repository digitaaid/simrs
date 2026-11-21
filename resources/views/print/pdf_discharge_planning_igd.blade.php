@extends('print.pdf_layout')
@section('title', 'RM7-IGD - Lembar Discharge Planning (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page { margin: 14px 18px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9px; color: #000; }
        .rm-badge { text-align: right; font-weight: bold; font-size: 10px; margin-bottom: 2px; }
        table.form-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        table.form-table td, table.form-table th { border: 1px solid #000; padding: 4px 6px; vertical-align: top; }
        .section-title { background-color: #e9ecef; text-align: center; font-weight: bold; font-size: 10px; }
        .chk { display: inline-block; width: 9px; height: 9px; border: 1px solid #000; text-align: center; line-height: 9px; font-size: 8px; margin-right: 4px; font-weight: bold; }
        .no-border td { border: none !important; padding: 2px 4px !important; }
    </style>

    @php
        $obat = $discharge?->obat_pulang ?? [];
        $tglTtd = $discharge?->tanggal_ttd ? $discharge->tanggal_ttd->translatedFormat('d F Y') : '........................ 20......';
    @endphp

    <div class="rm-badge">RM7-IGD</div>

    {{-- Kop Surat (Referensi pdf_triase_igd) --}}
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
            <td colspan="2" class="section-title">LEMBAR DISCHARGE PLANNING</td>
        </tr>
        <tr>
            <td style="width: 50%;"><strong>Tanggal Masuk :</strong> {{ $discharge?->tgl_masuk ? $discharge->tgl_masuk->format('d-m-Y') : '-' }}</td>
            <td style="width: 50%;"><strong>Tanggal Keluar :</strong> {{ $discharge?->tgl_keluar ? $discharge->tgl_keluar->format('d-m-Y') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Diagnosa Masuk :</strong> {{ $discharge?->diagnosa_masuk ?? '-' }}</td>
            <td><strong>Diagnosa Keluar :</strong> {{ $discharge?->diagnosa_keluar ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="font-weight: bold; margin-bottom: 4px;">Dipulangkan dari klinik dalam keadaan :</div>
                <table class="no-border" style="width: 100%;">
                    <tr>
                        <td style="width: 50%;">
                            <div><span class="chk">{!! $discharge?->keadaan_pulang === 'Sembuh' ? '&#10003;' : '&nbsp;' !!}</span> Sembuh</div>
                            <div><span class="chk">{!! $discharge?->keadaan_pulang === 'Meneruskan berobat jalan' ? '&#10003;' : '&nbsp;' !!}</span> Meneruskan berobat jalan</div>
                            <div><span class="chk">{!! $discharge?->keadaan_pulang === 'Rujuk' ? '&#10003;' : '&nbsp;' !!}</span> Rujuk</div>
                        </td>
                        <td style="width: 50%;">
                            <div><span class="chk">{!! $discharge?->keadaan_pulang === 'Pulang paksa' ? '&#10003;' : '&nbsp;' !!}</span> Pulang paksa</div>
                            <div><span class="chk">{!! $discharge?->keadaan_pulang === 'Lari' ? '&#10003;' : '&nbsp;' !!}</span> Lari</div>
                            <div><span class="chk">{!! $discharge?->keadaan_pulang === 'Meninggal' ? '&#10003;' : '&nbsp;' !!}</span> Meninggal</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="font-weight: bold;">1. Kontrol</div>
                <div style="margin-left: 14px;">a. Tanggal : {{ $discharge?->kontrol_tanggal ? $discharge->kontrol_tanggal->format('d-m-Y') : '-' }}</div>
                <div style="margin-left: 14px;">b. Waktu : {{ $discharge?->kontrol_waktu ?? '-' }}</div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="font-weight: bold;">2. Lanjutan perawatan di rumah (pengobatan, perawatan luka, dll)</div>
                <div style="margin-left: 14px; min-height: 28px;">{!! nl2br(e($discharge?->lanjutan_perawatan ?? '-')) !!}</div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="font-weight: bold;">3. Aturan diet / nutrisi</div>
                <div style="margin-left: 14px; min-height: 28px;">{!! nl2br(e($discharge?->aturan_diet ?? '-')) !!}</div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="font-weight: bold; margin-bottom: 4px;">4. Obat - obatan yang masih di minum :</div>
                <table class="form-table" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th style="width: 40%;">Nama Obat</th>
                            <th style="width: 25%;">Dosis</th>
                            <th style="width: 35%;">Efek Samping</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($obat as $row)
                            <tr>
                                <td>{{ $row['nama_obat'] ?? '-' }}</td>
                                <td>{{ $row['dosis'] ?? '-' }}</td>
                                <td>{{ $row['efek_samping'] ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
                            <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
                            <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="font-weight: bold;">5. Hasil Lab :</div>
                <div style="min-height: 24px;">{!! nl2br(e($discharge?->hasil_lab ?? '-')) !!}</div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="font-weight: bold;">Lain - lain ( Surat Keterangan Istirahat ) :</div>
                <div style="min-height: 24px;">{!! nl2br(e($discharge?->lain_lain ?? '-')) !!}</div>
            </td>
        </tr>
    </table>

    <table class="no-border" style="width: 100%; margin-top: 10px;">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 50%; text-align: center;">Cirebon, {{ $tglTtd }}</td>
        </tr>
        <tr>
            <td style="text-align: center; padding-top: 8px;">
                <div>Pasien / Keluarga</div>
                <br><br><br>
                <div>( {{ $discharge?->pasien_keluarga ?: '............................................' }} )</div>
            </td>
            <td style="text-align: center; padding-top: 8px;">
                <div>Perawat</div>
                <br><br><br>
                <div>( {{ $discharge?->perawat ?: '............................................' }} )</div>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center; padding-top: 14px;">
                <div>Mengetahui<br>Dokter</div>
                <br><br><br>
                <div>( {{ $discharge?->dokter ?: '............................................' }} )</div>
            </td>
        </tr>
    </table>
@endsection
