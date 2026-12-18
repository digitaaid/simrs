@extends('print.pdf_layout')
@section('title', 'Resep Kemoterapi ' . $resep->kode)

@section('content')
    @php
        $klinik = \App\Models\Pengaturan::current();
        $tglOrder = $resep->waktu ? \Carbon\Carbon::parse($resep->waktu)->translatedFormat('d F Y H:i') . ' WIB' : '-';
        $tglTtd = $resep->waktu ? \Carbon\Carbon::parse($resep->waktu)->translatedFormat('d F Y') : now()->translatedFormat('d F Y');
    @endphp
    <style>
        @page { margin: 16px 20px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9.5px; color: #000; }
        table.kemo-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.kemo-table th, table.kemo-table td { border: 1px solid #000; padding: 5px 6px; vertical-align: top; }
        .kemo-title { background-color: #e9ecef; text-align: center; font-weight: bold; font-size: 11px; letter-spacing: 0.4px; }
        .kemo-sub { background-color: #f4f6f9; font-weight: bold; font-size: 9.5px; }
    </style>

    {{-- Kop Surat + Identitas Pasien --}}
    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 8px;">
        <tr>
            <td width="10%" class="text-center" style="vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 38px;">
            </td>
            <td width="47%" style="vertical-align: middle;">
                <b style="font-size: 10.5px;">{{ $klinik->namaKop() }}</b><br>
                {!! $klinik->kopAlamatHtml() !!}<br>
                {{ $klinik->kontakKop() }}
            </td>
            <td width="43%" style="vertical-align: top;">
                <table class="table-borderless" style="width: 100%; font-size: 8.5px;">
                    <tr>
                        <td width="28%">No. RM</td>
                        <td width="4%">:</td>
                        <td><b>{{ $resep->norm }}</b></td>
                    </tr>
                    <tr>
                        <td>Nama Pasien</td>
                        <td>:</td>
                        <td><b>{{ $resep->nama }}</b></td>
                    </tr>
                    <tr>
                        <td>Tgl Lahir / JK</td>
                        <td>:</td>
                        <td>
                            <b>
                                {{ $pasien?->tgl_lahir ? \Carbon\Carbon::parse($pasien->tgl_lahir)->format('d-m-Y') : ($kunjungan?->tgl_lahir ? \Carbon\Carbon::parse($kunjungan->tgl_lahir)->format('d-m-Y') : '-') }}
                                / {{ $pasien?->gender ?? ($kunjungan?->gender ?? '-') }}
                            </b>
                        </td>
                    </tr>
                    <tr>
                        <td>Kode Order</td>
                        <td>:</td>
                        <td><b>{{ $resep->kode }}</b></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="kemo-table">
        <tr>
            <td colspan="4" class="kemo-title">RESEP &amp; PROTOKOL KEMOTERAPI</td>
        </tr>
        <tr>
            <td width="20%"><b>Waktu Order</b></td>
            <td width="30%">{{ $tglOrder }}</td>
            <td width="20%"><b>Kode Kunjungan</b></td>
            <td width="30%">{{ $resep->kodekunjungan ?: '-' }}</td>
        </tr>
        <tr>
            <td><b>DPJP / Dokter</b></td>
            <td>{{ $resep->dpjp ?: '-' }}</td>
            <td><b>Status</b></td>
            <td>{{ $resep->statusLabel() }}</td>
        </tr>
        <tr>
            <td><b>Diagnosa</b></td>
            <td>{{ $resep->diagnosa ?: '-' }}</td>
            <td><b>Kode ICD-10</b></td>
            <td>{{ $resep->diagnosa_icd10 ?: '-' }}</td>
        </tr>
        <tr>
            <td><b>Regimen</b></td>
            <td><b>{{ $resep->regimen ?: '-' }}</b></td>
            <td><b>Siklus Ke</b></td>
            <td>{{ $resep->siklus_ke ?: '-' }}</td>
        </tr>
    </table>

    {{-- Antropometri & BSA --}}
    <table class="kemo-table">
        <tr>
            <td colspan="3" class="kemo-sub">DATA ANTROPOMETRI &amp; LUAS PERMUKAAN TUBUH (BSA)</td>
        </tr>
        <tr class="text-center">
            <td width="33%"><b>Berat Badan (BB)</b><br>{{ $resep->berat_badan ? $resep->berat_badan . ' kg' : '-' }}</td>
            <td width="33%"><b>Tinggi Badan (TB)</b><br>{{ $resep->tinggi_badan ? $resep->tinggi_badan . ' cm' : '-' }}</td>
            <td width="34%"><b>BSA (Mosteller)</b><br><b>{{ $resep->bsa ? $resep->bsa . ' m²' : '-' }}</b></td>
        </tr>
    </table>

    {{-- Daftar Item Obat Kemoterapi & Penunjang --}}
    <table class="kemo-table">
        <tr>
            <td colspan="6" class="kemo-sub">DAFTAR OBAT KEMOTERAPI &amp; PENUNJANG</td>
        </tr>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td width="6%" class="text-center">No</td>
            <td width="39%">Nama Obat</td>
            <td width="18%">Kategori</td>
            <td width="10%" class="text-center">Jumlah</td>
            <td width="12%" class="text-center">Satuan</td>
            <td width="15%">Depo</td>
        </tr>
        @forelse ($resep->details as $det)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td><b>{{ $det->nama }}</b></td>
                <td>{{ $det->obat?->jenisobat ?: '-' }}</td>
                <td class="text-center"><b>{{ number_format((int) $det->jumlah, 0, ',', '.') }}</b></td>
                <td class="text-center">{{ $det->satuan ?: '-' }}</td>
                <td>{{ $det->depo ?: 'FARMASI UTAMA' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada item obat terlampir.</td>
            </tr>
        @endforelse
    </table>

    {{-- Premedikasi & Protokol Obat --}}
    <table class="kemo-table">
        <tr>
            <td class="kemo-sub">PREMEDIKASI</td>
        </tr>
        <tr>
            <td style="min-height: 45px;">{!! $resep->premedikasi ? nl2br(e($resep->premedikasi)) : '-' !!}</td>
        </tr>
        <tr>
            <td class="kemo-sub">PROTOKOL OBAT KEMOTERAPI &amp; DOSIS</td>
        </tr>
        <tr>
            <td style="min-height: 75px;">{!! $resep->protokol_obat ? nl2br(e($resep->protokol_obat)) : '-' !!}</td>
        </tr>
        <tr>
            <td class="kemo-sub">INSTRUKSI PEMBERIAN &amp; MONITORING</td>
        </tr>
        <tr>
            <td style="min-height: 45px;">{!! $resep->instruksi_pemberian ? nl2br(e($resep->instruksi_pemberian)) : '-' !!}</td>
        </tr>
        @if ($resep->catatan)
            <tr>
                <td class="kemo-sub">CATATAN TAMBAHAN</td>
            </tr>
            <tr>
                <td>{!! nl2br(e($resep->catatan)) !!}</td>
            </tr>
        @endif
    </table>

    <table class="table table-borderless" style="margin-top: 18px; font-size: 9.5px;">
        <tr>
            <td width="50%" class="text-center">
                Apoteker / Farmasi Kemoterapi
                <br><br><br><br>
                <b>( {{ $resep->apoteker ?: '........................................' }} )</b>
            </td>
            <td width="50%" class="text-center">
                {{ $klinik->kotaTtd() }}, {{ $tglTtd }}<br>
                Dokter Penanggung Jawab (DPJP)
                <br><br><br><br>
                <b>( {{ $resep->dpjp ?: '........................................' }} )</b>
            </td>
        </tr>
    </table>
@endsection
