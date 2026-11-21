@extends('print.pdf_layout')
@section('title', 'RM7.22-RI Grafik')

@section('content')
    <style>
        .rm722-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            table-layout: fixed;
        }
        .rm722-table td, .rm722-table th {
            border: 1px solid #000;
            padding: 2px 3px;
            vertical-align: middle;
        }
        .rm722-no-border td {
            border: none !important;
            padding: 1px 3px;
        }
        .rm722-title {
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            background: #e9ecef;
            padding: 3px;
        }
        .page-break {
            page-break-after: always;
        }
        .bp-cell {
            position: relative;
            height: 20px;
            padding: 1px 2px !important;
            font-size: 7.5px;
        }
        .bp-diag {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
    </style>

    @php
        $pasien = $kunjungan->pasien;
        $ruangKelas = trim(
            ($kunjungan->beds->namaruang ?? $kunjungan->units->nama ?? '-') .
            ($kunjungan->beds?->nomorbed ? ' - ' . $kunjungan->beds->nomorbed : '') .
            ($kunjungan->kelas ? ' / Kelas ' . $kunjungan->kelas : '')
        );
        $slots = [6, 12, 18, 24];
    @endphp

    @foreach ($sheets as $sheetIdx => $sheet)
        @php
            $days = $sheet['days'];
            $slotMap = $sheet['slotMap'];
            $dayRows = $sheet['dayRows'];
            $chartPng = $sheet['chartPng'];
        @endphp

        <div class="{{ !$loop->last ? 'page-break' : '' }}">
            <div style="text-align: right; font-size: 9px; font-weight: bold; margin-bottom: 2px;">RM7.22-RI</div>
            <table class="rm722-table">
                <tr>
                    <td colspan="18" style="padding: 4px;">
                        <table class="rm722-no-border" style="width: 100%;">
                            <tr>
                                <td width="22%" style="text-align: center; vertical-align: middle;">
                                    <img src="{{ \App\Models\Pengaturan::resolveLogoKarcisPath() }}" style="height: 32px;">
                                </td>
                                <td width="78%" style="text-align: center; vertical-align: middle;">
                                    <b style="font-size: 10px;">{{ strtoupper(env('APP_NAME_LONG', 'KLINIK UTAMA KITA SEHAT')) }}</b><br>
                                    <span style="font-size: 7.5px;">
                                        Jl. Merdeka Utara, Desa Ciledug Kulon, Kec Ciledug<br>
                                        Email : klinikutamakitasehat@gmail.com / 0231-8844992
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td colspan="15" style="padding: 3px;">
                        <table class="rm722-no-border" style="width: 100%; font-size: 8px;">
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
                    <td colspan="33" class="rm722-title">GRAFIK</td>
                </tr>
                <tr>
                    <td colspan="33" style="padding: 3px 5px;">
                        <table class="rm722-no-border" style="width: 100%; font-size: 8px;">
                            <tr>
                                <td width="52%">
                                    Tgl Masuk : <b>{{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y') : '-' }}</b>
                                </td>
                                <td width="48%">
                                    Jam : <b>{{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('H:i') : '-' }}</b> WIB
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Ruang Rawat/ Kelas : <b>{{ $ruangKelas ?: '-' }}</b>
                                </td>
                                <td>
                                    Dokter DPJP : <b>{{ $kunjungan->dokters->namadokter ?? '-' }}</b>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- TANGGAL Header --}}
                <tr style="background: #f8f9fa;">
                    <th colspan="5" style="text-align: center;">TANGGAL</th>
                    @foreach ($days as $day)
                        <th colspan="4" style="text-align: center; font-size: 7.5px;">
                            {{ \Carbon\Carbon::parse($day)->format('d/m/y') }}
                        </th>
                    @endforeach
                </tr>

                {{-- N | S | 6 12 18 24 --}}
                <tr style="background: #f8f9fa;">
                    <th colspan="2" style="text-align: center;">&nbsp;</th>
                    <th colspan="3" style="text-align: center;">
                        <span style="display:inline-block; width:45%;">N</span>
                        <span style="display:inline-block; width:45%;">S</span>
                    </th>
                    @foreach ($days as $day)
                        @foreach ($slots as $slot)
                            <th style="text-align: center; font-size: 7px; padding: 1px 0;">{{ $slot }}</th>
                        @endforeach
                    @endforeach
                </tr>

                {{-- Chart Grid Area --}}
                <tr>
                    <td colspan="2" style="background: #fafafa; text-align: center; font-size: 7px;">
                        <div style="color: #dc2626; font-weight: bold;">N<br>(Merah)</div>
                        <br>
                        <div style="color: #2563eb; font-weight: bold;">S<br>(Biru)</div>
                    </td>
                    <td colspan="3" style="padding: 0; vertical-align: top;">
                        <table style="width: 100%; border-collapse: collapse; height: 245px; font-size: 7.5px; font-weight: bold;">
                            @foreach ([[180, 42], [160, 41], [140, 40], [120, 39], [100, 38], [80, 37], [60, 36], [40, 35]] as $pair)
                                <tr>
                                    <td style="border: none; text-align: center; width: 50%; height: 30px; vertical-align: top; padding-top: 1px;">{{ $pair[0] }}</td>
                                    <td style="border: none; text-align: center; width: 50%; height: 30px; vertical-align: top; padding-top: 1px;">{{ $pair[1] }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                    <td colspan="28" style="padding: 0; vertical-align: top;">
                        @if ($chartPng)
                            <img src="{{ $chartPng }}" style="width: 100%; height: 245px; display: block;">
                        @endif
                    </td>
                </tr>

                {{-- Pernafasan --}}
                <tr>
                    <td colspan="5" style="font-weight: bold;">Pernafasan</td>
                    @foreach ($days as $day)
                        @foreach ($slots as $slot)
                            @php $row = $slotMap[$day . '|' . $slot] ?? null; @endphp
                            <td style="text-align: center; font-size: 7px; padding: 1px 0;">
                                {{ $row?->pernafasan ?? '' }}
                            </td>
                        @endforeach
                    @endforeach
                </tr>

                {{-- Tekanan Darah --}}
                <tr>
                    <td colspan="5" style="font-weight: bold;">Tekanan Darah</td>
                    @foreach ($days as $day)
                        @php [$bpPagi, $bpSore] = \App\Services\GrafikChartService::getDailyBpPairs($day, $slotMap); @endphp
                        <td colspan="2" class="bp-cell">
                            <div style="text-align: left; font-weight: bold; line-height: 1;">{{ $bpPagi['s'] ?? '' }}</div>
                            <div style="text-align: center; color: #666; line-height: 0.7;">/</div>
                            <div style="text-align: right; font-weight: bold; line-height: 1;">{{ $bpPagi['d'] ?? '' }}</div>
                        </td>
                        <td colspan="2" class="bp-cell">
                            <div style="text-align: left; font-weight: bold; line-height: 1;">{{ $bpSore['s'] ?? '' }}</div>
                            <div style="text-align: center; color: #666; line-height: 0.7;">/</div>
                            <div style="text-align: right; font-weight: bold; line-height: 1;">{{ $bpSore['d'] ?? '' }}</div>
                        </td>
                    @endforeach
                </tr>

                {{-- BB & TB --}}
                <tr>
                    <td colspan="5" style="font-weight: bold;">BB. &amp; TB</td>
                    @foreach ($days as $day)
                        @php
                            $rowsDay = $dayRows[$day] ?? collect();
                            $bb = $rowsDay->pluck('berat_badan')->filter(fn($v) => $v !== null)->last();
                            $tb = $rowsDay->pluck('tinggi_badan')->filter(fn($v) => $v !== null)->last();
                        @endphp
                        <td colspan="4" style="text-align: center; font-size: 7.5px;">
                            @if ($bb !== null || $tb !== null)
                                {{ $bb !== null ? $bb . 'kg' : '-' }}/{{ $tb !== null ? $tb . 'cm' : '-' }}
                            @endif
                        </td>
                    @endforeach
                </tr>

                {{-- Cairan Masuk --}}
                <tr>
                    <td rowspan="6" style="text-align: center; font-weight: bold; font-size: 7.5px;">C<br>a<br>i<br>r<br>a<br>n</td>
                    <td rowspan="3" style="text-align: center; font-weight: bold; font-size: 7.5px;">M<br>a<br>s<br>u<br>k</td>
                    <td colspan="3" style="font-weight: bold;">Per Oral</td>
                    @foreach ($days as $day)
                        @php $sumOral = ($dayRows[$day] ?? collect())->sum('cairan_masuk_oral'); @endphp
                        <td colspan="4" style="text-align: center;">{{ $sumOral > 0 ? $sumOral : '' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td colspan="3" style="font-weight: bold;">Per Enteral</td>
                    @foreach ($days as $day)
                        @php $sumEnteral = ($dayRows[$day] ?? collect())->sum('cairan_masuk_enteral'); @endphp
                        <td colspan="4" style="text-align: center;">{{ $sumEnteral > 0 ? $sumEnteral : '' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td colspan="3" style="font-weight: bold;">Lainnya</td>
                    @foreach ($days as $day)
                        @php $sumMasukLain = ($dayRows[$day] ?? collect())->sum('cairan_masuk_lainnya'); @endphp
                        <td colspan="4" style="text-align: center;">{{ $sumMasukLain > 0 ? $sumMasukLain : '' }}</td>
                    @endforeach
                </tr>

                {{-- Cairan Keluar --}}
                <tr>
                    <td rowspan="3" style="text-align: center; font-weight: bold; font-size: 7.5px;">K<br>e<br>l<br>u<br>a<br>r</td>
                    <td colspan="3" style="font-weight: bold;">Kemih</td>
                    @foreach ($days as $day)
                        @php $sumKemih = ($dayRows[$day] ?? collect())->sum('cairan_keluar_kemih'); @endphp
                        <td colspan="4" style="text-align: center;">{{ $sumKemih > 0 ? $sumKemih : '' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td colspan="3" style="font-weight: bold;">Muntah</td>
                    @foreach ($days as $day)
                        @php $sumMuntah = ($dayRows[$day] ?? collect())->sum('cairan_keluar_muntah'); @endphp
                        <td colspan="4" style="text-align: center;">{{ $sumMuntah > 0 ? $sumMuntah : '' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td colspan="3" style="font-weight: bold;">Lainnya</td>
                    @foreach ($days as $day)
                        @php $sumKeluarLain = ($dayRows[$day] ?? collect())->sum('cairan_keluar_lainnya'); @endphp
                        <td colspan="4" style="text-align: center;">{{ $sumKeluarLain > 0 ? $sumKeluarLain : '' }}</td>
                    @endforeach
                </tr>

                {{-- Defekasi & Berkemih --}}
                <tr>
                    <td colspan="5" style="font-weight: bold;">Defekasi</td>
                    @foreach ($days as $day)
                        @php $def = ($dayRows[$day] ?? collect())->pluck('defekasi')->filter()->implode(', '); @endphp
                        <td colspan="4" style="text-align: center;">{{ $def }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td colspan="5" style="font-weight: bold;">Berkemih</td>
                    @foreach ($days as $day)
                        @php $berk = ($dayRows[$day] ?? collect())->pluck('berkemih')->filter()->implode(', '); @endphp
                        <td colspan="4" style="text-align: center;">{{ $berk }}</td>
                    @endforeach
                </tr>

                {{-- Catatan --}}
                <tr>
                    <td colspan="5" style="font-weight: bold; vertical-align: top; height: 65px;"><u>Catatan</u></td>
                    @foreach ($days as $day)
                        @php
                            $notes = ($dayRows[$day] ?? collect())
                                ->filter(fn($r) => !empty($r->catatan))
                                ->map(fn($r) => '[' . $r->jam_slot . '] ' . $r->catatan)
                                ->implode("\n");
                        @endphp
                        <td colspan="4" style="vertical-align: top; font-size: 7px; white-space: pre-line;">{{ $notes }}</td>
                    @endforeach
                </tr>
            </table>
            <div style="font-size: 7.5px; margin-top: 3px;">
                Keterangan : * Coret yang tidak perlu dengan tanda &#8212;
            </div>
        </div>
    @endforeach
@endsection
