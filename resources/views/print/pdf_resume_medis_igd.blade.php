@extends('print.pdf_layout')
@section('title', 'RM8-IGD - Resume Medis IGD (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page { margin: 16px 20px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9.5px; color: #000; }
        .rm-badge { text-align: right; font-weight: bold; font-size: 10px; margin-bottom: 2px; }
        .main-box { border: 1px solid #000; padding: 10px 14px; }
        .title-resume { text-align: center; font-weight: bold; font-size: 12px; margin-bottom: 12px; }
        table.isi-table { width: 100%; border-collapse: collapse; }
        table.isi-table td { padding: 5px 4px; vertical-align: top; }
        .ttd-box { width: 100%; margin-top: 24px; }
        .catatan-kaki { margin-top: 14px; font-size: 8.5px; font-style: italic; line-height: 1.45; }
    </style>

    @php
        $tglTtd = $resume?->tanggal_ttd ? $resume->tanggal_ttd->translatedFormat('d F Y') : '........................ 20......';
    @endphp

    <div class="rm-badge">RM8- IGD</div>

    {{-- Kop Surat (Referensi pdf_triase_igd) --}}
    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 0;">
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

    <div class="main-box" style="border-top: 0;">
        <div class="title-resume">RESUME MEDIS RAWAT JALAN</div>

        <table class="isi-table">
            <tr>
                <td style="width: 24%;">Tanggal pemeriksaan</td>
                <td style="width: 3%;">:</td>
                <td>{{ $resume?->tgl_pemeriksaan ? $resume->tgl_pemeriksaan->format('d-m-Y') : '-' }}</td>
            </tr>
            <tr>
                <td>Anamnesa</td>
                <td>:</td>
                <td style="min-height: 34px;">{!! nl2br(e($resume?->anamnesa ?? '-')) !!}</td>
            </tr>
            <tr>
                <td>Pemeriksaan Fisik</td>
                <td>:</td>
                <td style="min-height: 34px;">{!! nl2br(e($resume?->pemeriksaan_fisik ?? '-')) !!}</td>
            </tr>
            <tr>
                <td>Diagnosa</td>
                <td>:</td>
                <td>{!! nl2br(e($resume?->diagnosa ?? '-')) !!}</td>
            </tr>
            <tr>
                <td>Kode ICD 10</td>
                <td>:</td>
                <td>
                    @php
                        $icd10Items = $resume?->kode_icd_x ? array_filter(array_map('trim', explode(';', $resume->kode_icd_x))) : [];
                    @endphp
                    @forelse ($icd10Items as $item)
                        <div>{{ $item }}</div>
                    @empty
                        -
                    @endforelse
                </td>
            </tr>
            <tr>
                <td>Kode ICD 9 CM</td>
                <td>:</td>
                <td>
                    @php
                        $icd9Items = $resume?->kode_icd_9_cm ? array_filter(array_map('trim', explode(';', $resume->kode_icd_9_cm))) : [];
                    @endphp
                    @forelse ($icd9Items as $item)
                        <div>{{ $item }}</div>
                    @empty
                        -
                    @endforelse
                </td>
            </tr>
            <tr>
                <td>Therapie Masuk</td>
                <td>:</td>
                <td style="min-height: 30px;">{!! nl2br(e($resume?->therapie_masuk ?? '-')) !!}</td>
            </tr>
            <tr>
                <td>Tanggal Masuk</td>
                <td>:</td>
                <td>{{ $resume?->tgl_masuk ? $resume->tgl_masuk->format('d-m-Y') : '-' }}</td>
            </tr>
            <tr>
                <td>Keterangan</td>
                <td>:</td>
                <td>{!! nl2br(e($resume?->keterangan ?? '-')) !!}</td>
            </tr>
        </table>

        <table class="ttd-box">
            <tr>
                <td style="width: 55%;"></td>
                <td style="width: 45%; text-align: center;">
                    <div>Cirebon, {{ $tglTtd }}</div>
                    <div>Dokter Yang Memeriksa</div>
                    <br><br><br><br>
                    <div>( {{ $resume?->dokter ?: '............................................' }} )</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="catatan-kaki">
        <div>Keterangan :</div>
        <div>1. Lembar 1 : pasien</div>
        <div>2. Lembar 2 : Rekam Medis</div>
        <div>3. Lembar 3 : Penjamin</div>
        <div>4. Lembar 4 : Fasilitas Kesehatan lanjutan</div>
        <div>*) harap diisi dengan jelas dan lengkap oleh dokter yang merawat</div>
        <div>Penulisan diagnose harus mengacu pada ICD 10, penulisan tindakan operasi harus mengacu pada ICD 9 CM</div>
        <div>Kode ICD 10 &amp; ICD 9 CM diisi oleh petugas Rekam Medis</div>
    </div>
@endsection
