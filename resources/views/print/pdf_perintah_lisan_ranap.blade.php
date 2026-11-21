@extends('print.pdf_layout')
@section('title', 'RM2.1-RI Catatan Perintah Lisan / Telepon / Pelaporan Hasil Pemeriksaan Kritis')

@section('content')
    <style>
        .rm21-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
        }
        .rm21-table td, .rm21-table th {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: top;
        }
        .rm21-header-title {
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            background: #f2f2f2;
            padding: 4px;
        }
        .rm21-no-border td {
            border: none !important;
            padding: 1px 4px;
        }
        .cek {
            font-family: 'DejaVu Sans', sans-serif;
            font-weight: bold;
        }
    </style>

    @php
        $pasien = $kunjungan->pasien;
        $ruangKelas = trim(
            ($kunjungan->beds->namaruang ?? $kunjungan->units->nama ?? '-') .
            ($kunjungan->beds?->nomorbed ? ' - ' . $kunjungan->beds->nomorbed : '') .
            ($kunjungan->kelas ? ' / Kelas ' . $kunjungan->kelas : '')
        );
    @endphp

    <div style="text-align: right; font-size: 10px; font-weight: bold; margin-bottom: 2px;">RM2.1-RI</div>
    <table class="rm21-table">
        <tr>
            <td colspan="2" width="55%" style="padding: 6px;">
                <table class="rm21-no-border" style="width: 100%;">
                    <tr>
                        <td width="22%" style="text-align: center; vertical-align: middle;">
                            <img src="{{ \App\Models\Pengaturan::resolveLogoKarcisPath() }}" style="height: 36px;">
                        </td>
                        <td width="78%" style="text-align: center; vertical-align: middle;">
                            <b style="font-size: 11px;">{{ strtoupper(env('APP_NAME_LONG', 'KLINIK UTAMA KITA SEHAT')) }}</b><br>
                            <span style="font-size: 8.5px;">
                                Jl. Merdeka Utara Desa Ciledug Kulon Kec. Ciledug<br>
                                Email : klinikutamakitasehat@gmail.com / 0231 - 8844992
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
            <td colspan="2" width="45%" style="padding: 4px;">
                <table class="rm21-no-border" style="width: 100%; font-size: 9.5px;">
                    <tr>
                        <td width="22%">No RM</td>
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
            <td colspan="4" class="rm21-header-title">
                CATATAN LENGKAP PERINTAH LISAN / MELALUI TELEPON /<br>
                PELAPORAN HASIL PEMERIKSAAN KRITIS
            </td>
        </tr>
        <tr>
            <td colspan="4" style="padding: 4px 6px;">
                <table class="rm21-no-border" style="width: 100%; font-size: 9.5px;">
                    <tr>
                        <td width="50%">
                            Tgl masuk : <b>{{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y') : '-' }}</b>
                        </td>
                        <td width="50%">
                            Jam : <b>{{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('H:i') : '-' }}</b> WIB
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Ruang Rawat / Kelas : <b>{{ $ruangKelas ?: '-' }}</b>
                        </td>
                        <td>
                            Dokter DPJP : <b>{{ $kunjungan->dokters->nama ?? '-' }}</b>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr style="background: #f2f2f2; text-align: center;">
            <th width="14%">Tanggal /<br>Jam</th>
            <th width="48%">Isi Perintah</th>
            <th width="19%">Pemberi Perintah<br>(Nama &amp; Tanda Tangan)</th>
            <th width="19%">Penerima Perintah<br>(Nama &amp; Tanda Tangan)</th>
        </tr>
        @forelse ($items as $row)
            <tr>
                <td style="text-align: center;">
                    {{ $row->tgl_jam ? $row->tgl_jam->format('d-m-Y') : '-' }}<br>
                    {{ $row->tgl_jam ? $row->tgl_jam->format('H:i') . ' WIB' : '' }}<br>
                    <span style="font-size: 8px;">({{ $row->jenis_komunikasi }})</span>
                </td>
                <td>
                    @if ($row->situation || $row->background || $row->assessment || $row->recommendation)
                        <div style="margin-bottom: 4px; font-size: 8.5px;">
                            @if ($row->situation) <b>S:</b> {{ $row->situation }}<br> @endif
                            @if ($row->background) <b>B:</b> {{ $row->background }}<br> @endif
                            @if ($row->assessment) <b>A:</b> {{ $row->assessment }}<br> @endif
                            @if ($row->recommendation) <b>R:</b> {{ $row->recommendation }} @endif
                        </div>
                    @endif
                    <div>{!! nl2br(e($row->isi_perintah)) !!}</div>
                    <div style="margin-top: 4px; font-size: 8.5px; border-top: 1px dashed #999; padding-top: 2px;">
                        TBAK:
                        <span class="cek">{!! $row->tbak_tulis ? '&#10003;' : '&#9744;' !!}</span> Tulis &nbsp;
                        <span class="cek">{!! $row->tbak_baca ? '&#10003;' : '&#9744;' !!}</span> Baca Kembali &nbsp;
                        <span class="cek">{!! $row->tbak_konfirmasi ? '&#10003;' : '&#9744;' !!}</span> Konfirmasi
                        @if ($row->tbak_konfirmasi && $row->waktu_konfirmasi)
                            ({{ $row->waktu_konfirmasi->format('d-m-Y H:i') }})
                        @endif
                    </div>
                </td>
                <td style="text-align: center;">
                    <br><br>
                    <b>{{ $row->pemberi_perintah ?: '-' }}</b>
                </td>
                <td style="text-align: center;">
                    <br><br>
                    <b>{{ $row->penerima_perintah ?: ($row->pic ?? '-') }}</b>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align: center; height: 240px; vertical-align: middle; color: #777;">
                    Belum ada catatan perintah lisan / telepon / pelaporan hasil pemeriksaan kritis.
                </td>
            </tr>
        @endforelse
    </table>
@endsection
