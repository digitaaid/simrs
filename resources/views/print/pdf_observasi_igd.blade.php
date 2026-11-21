@extends('print.pdf_layout')
@section('title', 'RM6-IGD - Formulir Observasi IGD (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page { margin: 14px 18px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 8.5px; color: #000; }
        .rm-badge { text-align: right; font-weight: bold; font-size: 10px; margin-bottom: 2px; }
        table.form-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
        table.form-table td, table.form-table th { border: 1px solid #000; padding: 4px 5px; vertical-align: top; }
        .section-title { background-color: #e9ecef; text-align: center; font-weight: bold; font-size: 10px; letter-spacing: 0.4px; }
        .no-border td { border: none !important; padding: 1px 3px !important; }
        .obs-table th { background-color: #f4f6f9; text-align: center; vertical-align: middle !important; font-size: 8.5px; }
        .obs-table td { height: 22px; font-size: 8.5px; }
    </style>

    @php
        $gender = strtoupper((string) ($kunjungan->pasien?->gender ?? $kunjungan->gender ?? ''));
        $isL = str_starts_with($gender, 'L');
        $isP = str_starts_with($gender, 'P');
        $tglMasuk = $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y') : '-';
        $jamMasuk = $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('H:i') : '-';
        $minRows = 12;
        $emptyRows = max(0, $minRows - $observasis->count());
    @endphp

    <div class="rm-badge">RM6-IGD</div>

    {{-- Kop Surat --}}
    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 0; width: 100%; border-collapse: collapse;">
        <tr>
            <td width="8%" class="text-center" style="vertical-align: middle; border: 1px solid #000;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKarcisPath() }}" style="height: 36px;">
            </td>
            <td width="47%" style="vertical-align: middle; border: 1px solid #000; padding: 3px 6px;">
                <b style="font-size: 10px;">{{ strtoupper(env('APP_NAME_LONG', 'KLINIK UTAMA KITA SEHAT')) }}</b><br>
                Jl. Raya Merdeka Utama Ciledug Desa Ciledug Kulon,<br>
                Kec. Ciledug, Kabupaten Cirebon, Jawa Barat 45682<br>
                www.klinikkitasehat.com - 0812-2087-7566 (Whatsapp)
            </td>
            <td width="45%" style="vertical-align: top; border: 1px solid #000; padding: 3px 6px;">
                <table class="no-border" style="width: 100%; font-size: 8px;">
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

    {{-- Judul & Info Kunjungan --}}
    <table class="form-table">
        <tr>
            <td colspan="3" class="section-title">FORMULIR OBSERVASI INSTALASI GAWAT DARURAT</td>
        </tr>
        <tr>
            <td style="width: 35%; border-right: none;">
                <table class="no-border" style="width: 100%; font-size: 8.5px;">
                    <tr>
                        <td style="width: 85px;">Jenis kelamin</td>
                        <td style="width: 8px;">:</td>
                        <td>
                            <span style="{{ $isL ? 'font-weight:bold; text-decoration:underline;' : '' }}">L</span>
                            /
                            <span style="{{ $isP ? 'font-weight:bold; text-decoration:underline;' : '' }}">P</span>
                        </td>
                    </tr>
                    <tr>
                        <td>Tgl masuk</td>
                        <td>:</td>
                        <td>{{ $tglMasuk }}</td>
                    </tr>
                    <tr>
                        <td>Dokter DPJP</td>
                        <td>:</td>
                        <td>{{ $kunjungan->dokters?->nama ?? '-' }}</td>
                    </tr>
                </table>
            </td>
            <td style="width: 30%; border-left: none; border-right: none; vertical-align: middle;">
                Jam : <b>{{ $jamMasuk }}</b> wib
            </td>
            <td style="width: 35%; border-left: none;"></td>
        </tr>
    </table>

    {{-- Tabel Observasi --}}
    <table class="form-table obs-table">
        <thead>
            <tr>
                <th rowspan="2" style="width: 9%;">Tgl<br>/<br>Jam</th>
                <th colspan="4" style="width: 22%;">TANDA - TANDA VITAL</th>
                <th rowspan="2" style="width: 10%;">Keadaan<br>Umum</th>
                <th rowspan="2" style="width: 7%;">GCS</th>
                <th rowspan="2" style="width: 16%;">Tindakan</th>
                <th rowspan="2" style="width: 12%;">Lateralisasi<br>(Refleks<br>Cahaya)</th>
                <th rowspan="2" style="width: 13%;">Keterangan</th>
                <th rowspan="2" style="width: 11%;">TTD<br>dan<br>Nama</th>
            </tr>
            <tr>
                <th style="width: 6%;">Tensi</th>
                <th style="width: 5%;">Nadi</th>
                <th style="width: 5%;">Suhu</th>
                <th style="width: 6%;">Pernafasan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($observasis as $row)
                <tr>
                    <td style="text-align: center;">
                        {{ $row->waktu_observasi ? $row->waktu_observasi->format('d-m-Y') : '-' }}<br>
                        {{ $row->waktu_observasi ? $row->waktu_observasi->format('H:i') : '' }}
                    </td>
                    <td style="text-align: center;">{{ $row->tensi ?? '' }}</td>
                    <td style="text-align: center;">{{ $row->nadi ?? '' }}</td>
                    <td style="text-align: center;">{{ $row->suhu ?? '' }}</td>
                    <td style="text-align: center;">{{ $row->pernafasan ?? '' }}</td>
                    <td>{{ $row->keadaan_umum ?? '' }}</td>
                    <td style="text-align: center;">{{ $row->gcs ?? '' }}</td>
                    <td>{!! $row->tindakan ? nl2br(e($row->tindakan)) : '' !!}</td>
                    <td>{{ $row->lateralisasi ?? '' }}</td>
                    <td>{!! $row->keterangan ? nl2br(e($row->keterangan)) : '' !!}</td>
                    <td style="text-align: center;">{{ $row->ttd_nama ?? '' }}</td>
                </tr>
            @endforeach

            @for ($i = 0; $i < $emptyRows; $i++)
                <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endfor
        </tbody>
    </table>
@endsection
