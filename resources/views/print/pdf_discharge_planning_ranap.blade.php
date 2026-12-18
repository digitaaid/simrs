@extends('print.pdf_layout')
@section('title', 'RM11-RI - Rencana Pemulangan Pasien / Discharge Planning (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page {
            size: A4 portrait;
            margin: 12px 18px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5px;
            color: #000;
            line-height: 1.28;
        }

        .rm-badge {
            text-align: right;
            font-weight: bold;
            font-size: 9.5px;
            margin-bottom: 2px;
        }

        table.header-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        table.header-box td {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: top;
        }

        table.plain {
            width: 100%;
            border-collapse: collapse;
        }

        table.plain td {
            border: 0;
            padding: 1.5px 3px;
            vertical-align: top;
        }

        .title-bar {
            border: 1px solid #000;
            border-top: 0;
            text-align: center;
            font-weight: bold;
            font-size: 10.5px;
            padding: 3px 0;
            letter-spacing: 0.4px;
        }

        .sub-header-box {
            border: 1px solid #000;
            border-top: 0;
            padding: 3px 6px;
        }

        .section-bar {
            border: 1px solid #000;
            border-top: 0;
            text-align: center;
            font-weight: bold;
            font-size: 9px;
            padding: 2.5px 0;
            background-color: #f8f9fa;
        }

        .content-box {
            border: 1px solid #000;
            border-top: 0;
            padding: 4px 6px;
        }

        .cb {
            display: inline-block;
            width: 9px;
            height: 9px;
            border: 1px solid #000;
            text-align: center;
            line-height: 9px;
            font-size: 8px;
            font-family: 'DejaVu Sans', sans-serif;
            vertical-align: middle;
            margin-right: 2px;
        }

        .q-item {
            margin-bottom: 4px;
        }

        .q-ans {
            padding-left: 14px;
            margin-top: 1px;
        }

        .dot-fill {
            border-bottom: 1px dotted #444;
            display: inline-block;
            min-width: 180px;
            padding: 0 3px;
        }
    </style>

    @php
        $p = $planning;
        $tglMasuk = $p?->tgl_masuk
            ? $p->tgl_masuk->format('d - m - Y')
            : ($kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d - m - Y') : '.... - .... - 20....');
        $jamMasuk = $p?->jam_masuk
            ?: ($kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('H.i') : '........');
        $ruangRawat = $p?->ruang_rawat
            ?: trim(implode(' / ', array_filter([$kunjungan->units?->nama, $kunjungan->beds?->nomorbed ? 'Bed ' . $kunjungan->beds->nomorbed : null])));
        $namaDpjp = $p?->dokter_dpjp
            ?: ($kunjungan->asesmenranap?->dokter_dpjp ?? $kunjungan->dokters?->nama ?? '....................................');
        $bantuanSelected = is_array($p?->bantuan_diperlukan) ? $p->bantuan_diperlukan : [];
        $tglTtdText = $p?->tgl_ttd
            ? $p->tgl_ttd->translatedFormat('d F Y')
            : '........................ 20......';
    @endphp

    <div class="rm-badge">RM11-RI</div>

    {{-- Header Kop + Identitas Pasien --}}
    <table class="header-box">
        <tr>
            <td width="53%" style="text-align: center; vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 28px; margin-bottom: 2px;"><br>
                <span style="font-size: 7.8px;">{{ \App\Models\Pengaturan::current()->alamatLengkap() }}</span><br>
                <span style="font-size: 7.8px;">{{ \App\Models\Pengaturan::current()->kontakKop() }}</span>
            </td>
            <td width="47%" style="vertical-align: middle;">
                <table class="plain" style="font-size: 8.3px;">
                    <tr>
                        <td width="20%">Nama</td>
                        <td width="4%">:</td>
                        <td><b>{{ $kunjungan->nama ?? ($kunjungan->pasien?->nama ?? '-') }}</b></td>
                    </tr>
                    <tr>
                        <td>No.RM</td>
                        <td>:</td>
                        <td><b>{{ $kunjungan->norm ?? ($kunjungan->pasien?->norm ?? '-') }}</b></td>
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

    <div class="title-bar">
        RENCANA PEMULANGAN PASIEN<br>
        <span style="font-size: 9.5px;">(DISCHARGE PLANING)</span>
    </div>

    <div class="sub-header-box">
        <table class="plain" style="font-size: 8.3px;">
            <tr>
                <td width="20%">Tgl masuk</td>
                <td width="2%">:</td>
                <td width="33%">{{ $tglMasuk }}</td>
                <td width="15%">Jam</td>
                <td width="2%">:</td>
                <td width="28%">{{ $jamMasuk }} WIB</td>
            </tr>
            <tr>
                <td>Ruang Rawat/ Kelas</td>
                <td>:</td>
                <td>{{ $ruangRawat ?: '-' }}</td>
                <td>Dokter DPJP</td>
                <td>:</td>
                <td><b>{{ $namaDpjp }}</b></td>
            </tr>
        </table>
    </div>

    <div class="section-bar">SAAT MASUK RUMAH SAKIT</div>
    <div class="content-box">
        <table class="plain" style="font-size: 8.3px;">
            <tr>
                <td width="28%">Alasan Masuk Klinik</td>
                <td width="2%">:</td>
                <td>{!! $p?->alasan_masuk_klinik ? nl2br(e($p->alasan_masuk_klinik)) : '........................................................................................' !!}</td>
            </tr>
            <tr>
                <td>Diagnosa Medis</td>
                <td>:</td>
                <td>{!! $p?->diagnosa_medis ? nl2br(e($p->diagnosa_medis)) : '........................................................................................' !!}</td>
            </tr>
            <tr>
                <td>Estimasi / Rencana Pemulangan Pasien</td>
                <td>:</td>
                <td>{!! $p?->estimasi_rencana_pemulangan ? nl2br(e($p->estimasi_rencana_pemulangan)) : '........................................................................................' !!}</td>
            </tr>
        </table>
    </div>

    <div class="section-bar">KETERANGAN RENCANA PEMULANGAN</div>
    <div class="content-box">
        {{-- 1 --}}
        <div class="q-item">
            <div>1. Pengaruh Rawat Inap terhadap :</div>
            <div class="q-ans">
                <table class="plain" style="font-size: 8.2px;">
                    <tr>
                        <td width="34%">• Pasien dan Keluarga Pasien</td>
                        <td width="14%"><span class="cb">{!! $p?->pengaruh_pasien_keluarga === 'Tidak' ? '&#10003;' : '&nbsp;' !!}</span> Tidak</td>
                        <td width="52%"><span class="cb">{!! $p?->pengaruh_pasien_keluarga === 'Ya' ? '&#10003;' : '&nbsp;' !!}</span> Ya, <span class="dot-fill">{{ $p?->pengaruh_pasien_keluarga_ket ?? '' }}</span></td>
                    </tr>
                    <tr>
                        <td>• Pekerjaan / Sekolah</td>
                        <td><span class="cb">{!! $p?->pengaruh_pekerjaan === 'Tidak' ? '&#10003;' : '&nbsp;' !!}</span> Tidak</td>
                        <td><span class="cb">{!! $p?->pengaruh_pekerjaan === 'Ya' ? '&#10003;' : '&nbsp;' !!}</span> Ya, <span class="dot-fill">{{ $p?->pengaruh_pekerjaan_ket ?? '' }}</span></td>
                    </tr>
                    <tr>
                        <td>• Keuangan</td>
                        <td><span class="cb">{!! $p?->pengaruh_keuangan === 'Tidak' ? '&#10003;' : '&nbsp;' !!}</span> Tidak</td>
                        <td><span class="cb">{!! $p?->pengaruh_keuangan === 'Ya' ? '&#10003;' : '&nbsp;' !!}</span> Ya, <span class="dot-fill">{{ $p?->pengaruh_keuangan_ket ?? '' }}</span></td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- 2 --}}
        <div class="q-item">
            <div>2. Antisipasi terhadap masalah saat pulang :</div>
            <div class="q-ans">
                <span class="cb">{!! $p?->antisipasi_masalah === 'Tidak' ? '&#10003;' : '&nbsp;' !!}</span> Tidak &nbsp;&nbsp;&nbsp;
                <span class="cb">{!! $p?->antisipasi_masalah === 'Ya' ? '&#10003;' : '&nbsp;' !!}</span> Ya, jelaskan <span class="dot-fill" style="min-width: 260px;">{{ $p?->antisipasi_masalah_ket ?? '' }}</span>
            </div>
        </div>

        {{-- 3 --}}
        <div class="q-item">
            <div>3. Bantuan diperlukan dalam hal :</div>
            <div class="q-ans">
                <table class="plain" style="font-size: 8.1px;">
                    <tr>
                        <td width="22%"><span class="cb">{!! in_array('Menyiapkan Makanan', $bantuanSelected) ? '&#10003;' : '&nbsp;' !!}</span> Menyiapkan Makanan</td>
                        <td width="16%"><span class="cb">{!! in_array('Makan', $bantuanSelected) ? '&#10003;' : '&nbsp;' !!}</span> Makan</td>
                        <td width="14%"><span class="cb">{!! in_array('Diet', $bantuanSelected) ? '&#10003;' : '&nbsp;' !!}</span> Diet</td>
                        <td width="24%"><span class="cb">{!! in_array('Menyiapkan Obat', $bantuanSelected) ? '&#10003;' : '&nbsp;' !!}</span> Menyiapkan Obat</td>
                        <td width="24%"><span class="cb">{!! in_array('Minum Obat', $bantuanSelected) ? '&#10003;' : '&nbsp;' !!}</span> Minum Obat</td>
                    </tr>
                    <tr>
                        <td><span class="cb">{!! in_array('Mandi', $bantuanSelected) ? '&#10003;' : '&nbsp;' !!}</span> Mandi</td>
                        <td><span class="cb">{!! in_array('Berpakaian', $bantuanSelected) ? '&#10003;' : '&nbsp;' !!}</span> Berpakaian</td>
                        <td><span class="cb">{!! in_array('Transportasi', $bantuanSelected) ? '&#10003;' : '&nbsp;' !!}</span> Transportasi</td>
                        <td><span class="cb">{!! in_array('Edukasi Kesehatan', $bantuanSelected) ? '&#10003;' : '&nbsp;' !!}</span> Edukasi Kesehatan</td>
                        <td><span class="cb">{!! !empty($p?->bantuan_lainnya) ? '&#10003;' : '&nbsp;' !!}</span> {{ $p?->bantuan_lainnya ?: '....................' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- 4 --}}
        <div class="q-item">
            <div>4. Adakah yang membantu keperluan diatas</div>
            <div class="q-ans">
                <span class="cb">{!! $p?->ada_yang_membantu === 'Ada' ? '&#10003;' : '&nbsp;' !!}</span> Ada &nbsp;&nbsp;&nbsp;
                <span class="cb">{!! $p?->ada_yang_membantu === 'Tidak' ? '&#10003;' : '&nbsp;' !!}</span> Tidak, jelaskan <span class="dot-fill" style="min-width: 260px;">{{ $p?->ada_yang_membantu_ket ?? '' }}</span>
            </div>
        </div>

        {{-- 5 - 12 --}}
        @php
            $pertanyaanPdf = [
                ['no' => 5, 'field' => 'tinggal_sendiri', 'text' => 'Apakah pasien tinggal sendiri setelah keluar dari Rumah sakit ?', 'ya_label' => 'Ya, jelaskan orang yang akan merawat'],
                ['no' => 6, 'field' => 'peralatan_medis', 'text' => 'Apakah pasien mengunakan peralatan medis di rumah setelah keluar Rumah Sakit ? ( Cateter, NGT, Doudle Lumen, Oksigen, dll)', 'ya_label' => 'Ya, jelaskan'],
                ['no' => 7, 'field' => 'alat_bantu', 'text' => 'Apakah pasien memerlukan alat bantu setelah keluar dari Rumah Sakit ? (Tongkat, Kursi Roda, Walker,dll)', 'ya_label' => 'Ya, jelaskan'],
                ['no' => 8, 'field' => 'perawatan_khusus', 'text' => 'Apakah memerlukan bantuan /perawatan khusus di rumah setelah keluar dari Rumah Sakit ? ( Home Care, Home Visit)', 'ya_label' => 'Ya, jelaskan'],
                ['no' => 9, 'field' => 'masalah_kebutuhan_pribadi', 'text' => 'Apakah bermasalah dalam memenuhi kebutuhan pribadinya setelah keluar dari Rumah Sakit ? ( Makan / Minum, BAB / BAK, dll )', 'ya_label' => 'Ya, jelaskan'],
                ['no' => 10, 'field' => 'nyeri_kronis', 'text' => 'Apakah pasien memiliki nyeri kronis dan kelelahan setelah keluar dari Rumah sakit ?', 'ya_label' => 'Ya, jelaskan'],
                ['no' => 11, 'field' => 'edukasi_kesehatan', 'text' => 'Apakah pasien dan Keluarga memerlukan edukasi kesehatan setelah keluar dari Rumah Sakit ? (Obat-obatan, Efek samping Obat, Nyeri, Diet, Mencari pertolongan, Follow Up, dll )', 'ya_label' => 'Ya, jelaskan'],
                ['no' => 12, 'field' => 'ketrampilan_khusus', 'text' => 'Apakah pasien dan Keluarga memerlukan ketrampilan khusus setelah keluar dari Rumah Sakit ? ( Perawatan Luka , Injeksi, Perawatan Bayi, dll )', 'ya_label' => 'Ya, jelaskan'],
            ];
        @endphp

        @foreach ($pertanyaanPdf as $q)
            @php
                $val = $p?->{$q['field']} ?? null;
                $ket = $p?->{$q['field'] . '_ket'} ?? '';
            @endphp
            <div class="q-item">
                <div>{{ $q['no'] }}. {{ $q['text'] }}</div>
                <div class="q-ans">
                    <span class="cb">{!! $val === 'Tidak' ? '&#10003;' : '&nbsp;' !!}</span> Tidak &nbsp;&nbsp;&nbsp;
                    <span class="cb">{!! $val === 'Ya' ? '&#10003;' : '&nbsp;' !!}</span> {{ $q['ya_label'] }}
                    <span class="dot-fill" style="min-width: 240px;">{{ $ket }}</span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Footer Tanda Tangan Perawat --}}
    <table class="plain" style="margin-top: 10px;">
        <tr>
            <td width="58%"></td>
            <td width="42%" style="text-align: center; font-size: 8.5px;">
                <div>{{ \App\Models\Pengaturan::current()->kotaTtd() }}, {{ $tglTtdText }}</div>
                <div>Perawat</div>
                <div style="height: 40px;"></div>
                <div>( <b>{{ $p?->nama_perawat ?: '......................................' }}</b> )</div>
                <div style="font-size: 7.8px; border-top: 1px solid #000; display: inline-block; padding: 1px 16px 0 16px; margin-top: 2px;">
                    Tanda tangan dan Nama Terang
                </div>
            </td>
        </tr>
    </table>
@endsection
