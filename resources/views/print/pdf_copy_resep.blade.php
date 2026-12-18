@extends('print.pdf_layout')
@section('title', 'Salinan Resep (Copy Resep) ' . ($kunjungan->nama ?? $kodeCetak))

@section('content')
    <style>
        @page {
            size: A5 portrait;
            margin: 10mm 10mm 10mm 10mm;
        }

        .copy-header {
            border-bottom: 2px solid #000;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }

        .copy-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
            background: #f4f6f9;
            border: 1px solid #000;
            padding: 4px 6px;
            margin-bottom: 8px;
        }

        .rx-item {
            border-bottom: 1px dashed #bbb;
            padding: 5px 2px;
            font-size: 10px;
        }

        .signa-badge {
            display: inline-block;
            border: 1px solid #000;
            padding: 1px 6px;
            font-weight: bold;
            font-size: 9.5px;
        }

        .signa-nedet {
            border-color: #b71c1c;
            color: #b71c1c;
            background: #ffebee;
        }

        .signa-sebagian {
            border-color: #e65100;
            color: #e65100;
            background: #fff3e0;
        }

        .signa-det {
            border-color: #1b5e20;
            color: #1b5e20;
            background: #e8f5e9;
        }
    </style>

    @php
        $tglResep = $resepDokter?->waktu ?? $resepFarmasi?->waktu ?? $kunjungan->tgl_masuk;
        $tglSalinan = now();
        $tglLahir = $kunjungan->tgl_lahir ?: ($resepDokter?->tgl_lahir ?? $resepFarmasi?->tgl_lahir);
        $dokterNama = $resepDokter?->namadokter ?: ($resepFarmasi?->namadokter ?: ($kunjungan->dokters?->nama ?? '-'));
        $unitNama = $resepDokter?->namaunit ?: ($resepFarmasi?->namaunit ?: ($kunjungan->units?->nama ?? '-'));
        $items = $resepFarmasiDetails->isNotEmpty() ? $resepFarmasiDetails : $resepDokterDetails;
        $isFromFarmasi = $resepFarmasiDetails->isNotEmpty();
    @endphp

    <table class="table table-borderless copy-header" style="font-size: 9.5px;">
        <tr>
            <td width="15%" class="text-center" style="vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 36px;">
            </td>
            <td width="67%" style="vertical-align: middle;">
                <div style="font-size: 11px; font-weight: bold;">INSTALASI FARMASI {{ strtoupper(\App\Models\Pengaturan::current()->namaKop()) }}</div>
                <div>{!! \App\Models\Pengaturan::current()->kopAlamatHtml() !!}</div>
                <div>{{ \App\Models\Pengaturan::current()->kontakKop() }}</div>
            </td>
            <td width="18%" class="text-right" style="vertical-align: middle;">
                <img src="{{ $url }}" width="46px">
            </td>
        </tr>
    </table>

    <div class="copy-title">
        SALINAN RESEP (COPY RESEP / APOGRAPH)
    </div>

    <table class="table table-borderless" style="font-size: 9.5px; margin-bottom: 8px;">
        <tr>
            <td width="22%">No. Resep</td>
            <td width="3%">:</td>
            <td width="32%"><b>{{ $kodeCetak }}</b></td>
            <td width="18%">Tgl. Salinan</td>
            <td width="3%">:</td>
            <td width="22%"><b>{{ $tglSalinan->format('d/m/Y') }}</b></td>
        </tr>
        <tr>
            <td>Dari Dokter</td>
            <td>:</td>
            <td><b>{{ $dokterNama }}</b></td>
            <td>Tgl. Resep</td>
            <td>:</td>
            <td>{{ $tglResep ? \Carbon\Carbon::parse($tglResep)->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td>Asal Klinik/Unit</td>
            <td>:</td>
            <td>{{ $unitNama }}</td>
            <td>No. RM</td>
            <td>:</td>
            <td><b>{{ $kunjungan->norm ?? '-' }}</b></td>
        </tr>
        <tr>
            <td>Untuk Pasien</td>
            <td>:</td>
            <td colspan="4">
                <b>{{ $kunjungan->nama ?? '-' }}</b>
                @if ($tglLahir)
                    ({{ \Carbon\Carbon::parse($tglLahir)->format('d/m/Y') }} / {{ \Carbon\Carbon::parse($tglLahir)->age }} th)
                @endif
            </td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td colspan="4">
                {{ $kunjungan->pasien?->alamat ?? '-' }}
                {{ $kunjungan->pasien?->desa ?? '' }}
                {{ $kunjungan->pasien?->kecamatan ?? '' }}
                {{ $kunjungan->pasien?->kabupaten ?? '' }}
            </td>
        </tr>
    </table>

    @if (($resepDokter?->iterasi ?? 0) > 0)
        <div style="font-size: 9.5px; font-weight: bold; margin-bottom: 6px; padding: 3px 6px; border: 1px solid #333; display: inline-block;">
            ITER {{ $resepDokter->iterasi }}x
            @if (($resepDokter?->iterasi_ke ?? 0) > 0)
                (Pengambilan ke-{{ $resepDokter->iterasi_ke }})
            @endif
        </div>
    @endif

    <div style="border-top: 1.5px solid #000; border-bottom: 1.5px solid #000; padding: 4px 0; min-height: 160px;">
        @forelse ($items as $item)
            @php
                $statusSerah = $isFromFarmasi
                    ? ($item->status_serah ?? \App\Models\ResepFarmasiDetail::STATUS_DIBERIKAN)
                    : \App\Models\ResepFarmasiDetail::STATUS_TEBUS_LUAR;
                $diminta = (int) ($isFromFarmasi ? ($item->jumlah_diminta ?: $item->jumlah) : $item->jumlah);
                $diberikan = $isFromFarmasi ? max(0, (int) $item->jumlah) : 0;
                $sisa = max(0, $diminta - $diberikan);

                if ($statusSerah === \App\Models\ResepFarmasiDetail::STATUS_TEBUS_LUAR || $diberikan <= 0) {
                    $signaLabel = 'ne det';
                    $signaClass = 'signa-nedet';
                    $ketStatus = 'Belum diberikan (Tebus di apotek luar sejumlah ' . $diminta . ')';
                } elseif ($statusSerah === \App\Models\ResepFarmasiDetail::STATUS_SEBAGIAN) {
                    $signaLabel = 'det ' . $diberikan;
                    $signaClass = 'signa-sebagian';
                    $ketStatus = 'Sudah diberikan ' . $diberikan . ' dari ' . $diminta . ' (Sisa tebus luar: ' . $sisa . ')';
                } elseif ($statusSerah === \App\Models\ResepFarmasiDetail::STATUS_SUBSTITUSI) {
                    $signaLabel = 'det (substitusi)';
                    $signaClass = 'signa-det';
                    $ketStatus = 'Sudah diberikan seluruhnya (obat pengganti sesuai konfirmasi dokter)';
                } else {
                    $signaLabel = 'det';
                    $signaClass = 'signa-det';
                    $ketStatus = 'Sudah diberikan seluruhnya';
                }
            @endphp
            <div class="rx-item">
                <table class="table table-borderless" style="margin: 0;">
                    <tr>
                        <td width="76%" style="vertical-align: top;">
                            <b>R/ {{ $item->nama }}</b>
                            &nbsp;—&nbsp; No. <b>{{ $diminta }}</b>
                            @if (!empty($item->is_racikan))
                                <i>[{{ $item->kelompok_racikan ?: 'R1' }}: {{ $item->nama_racikan }} - {{ $item->bentuk_racikan }} {{ $item->jumlah_racikan }} bks]</i>
                            @endif
                            <br>
                            <span style="padding-left: 14px;">
                                S {{ trim(($item->frekuensi ?? '') . ' ' . ($item->waktu ?? '')) ?: '-' }}
                                @if (!empty($item->keterangan))
                                    ({{ $item->keterangan }})
                                @endif
                            </span>
                            <br>
                            <small style="padding-left: 14px; color: #444;">
                                {{ $ketStatus }}
                                @if (!empty($item->alasan_tidak_diberikan))
                                    — <i>Catatan: {{ $item->alasan_tidak_diberikan }}</i>
                                @endif
                            </small>
                        </td>
                        <td width="24%" class="text-right" style="vertical-align: middle;">
                            <span class="signa-badge {{ $signaClass }}">{{ $signaLabel }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        @empty
            <div style="padding: 16px; text-align: center; color: #666; font-size: 10px;">
                Tidak ada rincian obat pada resep ini.
            </div>
        @endforelse
    </div>

    <div style="font-size: 8.5px; color: #444; margin-top: 6px;">
        <b>Keterangan:</b>
        <code>det</code> = sudah diberikan seluruhnya;
        <code>det X</code> = sudah diberikan sejumlah X (sisa dapat ditebus di apotek lain);
        <code>ne det</code> = belum diberikan (dapat ditebus di apotek lain).
    </div>

    @if (!empty($resepFarmasi?->catatan_pio))
        <div style="font-size: 9px; margin-top: 4px;">
            <b>Catatan Farmasi (PIO):</b> {{ $resepFarmasi->catatan_pio }}
        </div>
    @endif

    <table class="table table-borderless" style="font-size: 9px; margin-top: 14px;">
        <tr>
            <td width="52%" style="vertical-align: bottom;">
                <div style="border: 1px dashed #666; padding: 6px; width: 150px; text-align: center; font-size: 8.5px;">
                    <b>CAP / STEMPEL</b><br>
                    INSTALASI FARMASI
                </div>
            </td>
            <td width="48%" class="text-center" style="vertical-align: top;">
                <b>p.c.c. (Pro Copie Conform)</b><br>
                Apoteker Penanggung Jawab,<br>
                <img src="{{ $ttdApoteker }}" width="62px" style="margin: 3px 0;"><br>
                <b>{{ $namaApoteker }}</b>
                @if (!empty($sipaApoteker))
                    <br><small>SIPA: {{ $sipaApoteker }}</small>
                @endif
            </td>
        </tr>
    </table>
@endsection
