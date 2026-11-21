@extends('print.pdf_layout')
@section('title', 'RM7-RI Implementasi dan Evaluasi Keperawatan')

@section('content')
    <style>
        .rm7-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        .rm7-table td, .rm7-table th {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: top;
        }
        .rm7-header-title {
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            background: #f2f2f2;
            padding: 5px;
        }
        .rm7-no-border td {
            border: none !important;
            padding: 1px 4px;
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

    <div style="text-align: right; font-size: 10px; font-weight: bold; margin-bottom: 2px;">RM7-RI</div>
    <table class="rm7-table">
        <tr>
            <td colspan="2" width="55%" style="padding: 6px;">
                <table class="rm7-no-border" style="width: 100%;">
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
            <td width="45%" style="padding: 4px;">
                <table class="rm7-no-border" style="width: 100%; font-size: 9.5px;">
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
            <td colspan="3" class="rm7-header-title">IMPLEMENTASI DAN EVALUASI KEPERAWATAN</td>
        </tr>
        <tr>
            <td colspan="3" style="padding: 4px 6px;">
                <table class="rm7-no-border" style="width: 100%; font-size: 9.5px;">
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
                            Ruang Rawat/ Kelas : <b>{{ $ruangKelas ?: '-' }}</b>
                        </td>
                        <td>
                            Dokter DPJP : <b>{{ $kunjungan->dokters->nama ?? '-' }}</b>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr style="background: #f2f2f2; text-align: center;">
            <th width="16%">Tgl/Jam</th>
            <th width="62%">IMPLEMENTASI DAN EVALUASI KEPERAWATAN</th>
            <th width="22%">TTD / NAMA</th>
        </tr>
        @forelse ($items as $row)
            <tr>
                <td style="text-align: center;">
                    {{ $row->tgl_jam ? $row->tgl_jam->format('d-m-Y') : '-' }}<br>
                    {{ $row->tgl_jam ? $row->tgl_jam->format('H:i') . ' WIB' : '' }}
                </td>
                <td>{!! nl2br(e($row->implementasi_evaluasi)) !!}</td>
                <td style="text-align: center;">
                    <br><br>
                    <b>{{ $row->nama_perawat ?: ($row->pic ?? '-') }}</b>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" style="text-align: center; height: 260px; vertical-align: middle; color: #777;">
                    Belum ada catatan implementasi dan evaluasi keperawatan.
                </td>
            </tr>
        @endforelse
    </table>
@endsection
