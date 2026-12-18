@extends('print.pdf_layout')
@section('title', 'RM11.1-RI - Resume Medis Rawat Inap (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page {
            margin: 14px 18px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #000;
            line-height: 1.3;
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

        .title-bar {
            border: 1px solid #000;
            border-top: 0;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            padding: 3px 0;
            letter-spacing: 0.5px;
        }

        .sub-header-box {
            border: 1px solid #000;
            border-top: 0;
            padding: 4px 6px;
        }

        .main-box {
            border: 1px solid #000;
            border-top: 0;
            padding: 5px 6px;
        }

        table.plain {
            width: 100%;
            border-collapse: collapse;
        }

        table.plain td {
            border: 0;
            padding: 2px 3px;
            vertical-align: top;
        }

        table.isi-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.isi-table td {
            border: 0;
            padding: 3px 2px;
            vertical-align: top;
        }

        .dotted-line {
            border-bottom: 1px dotted #666;
            min-height: 13px;
        }

        .circle-num {
            display: inline-block;
            border: 1px solid #000;
            border-radius: 50%;
            padding: 0 4px;
            font-weight: bold;
        }

        .obat-title {
            text-align: center;
            font-weight: bold;
            font-size: 9.5px;
            border: 1px solid #000;
            border-top: 0;
            padding: 2px 0;
        }

        table.obat-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.obat-table th,
        table.obat-table td {
            border: 1px solid #000;
            padding: 3px 4px;
            vertical-align: middle;
        }

        table.obat-table th {
            text-align: center;
            font-weight: bold;
            background-color: #f8f9fa;
        }

        .footer-wrap {
            width: 100%;
            margin-top: 8px;
        }

        .keterangan-kaki {
            font-size: 7.8px;
            font-style: italic;
            line-height: 1.35;
        }
    </style>

    @php
        $tglMasuk = $resume?->tgl_masuk
            ? $resume->tgl_masuk->format('d - m - Y')
            : ($kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d - m - Y') : '.... - .... - 20....');
        $jamMasuk = $resume?->jam_masuk
            ?: ($kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('H.i') : '........');

        $tglKeluar = $resume?->tgl_keluar
            ? $resume->tgl_keluar->format('d - m - Y')
            : ($kunjungan->tgl_pulang ? \Carbon\Carbon::parse($kunjungan->tgl_pulang)->format('d - m - Y') : '.... - .... - 20....');
        $jamKeluar = $resume?->jam_keluar
            ?: ($kunjungan->tgl_pulang ? \Carbon\Carbon::parse($kunjungan->tgl_pulang)->format('H.i') : '........');

        $ruangRawat = $resume?->ruang_rawat
            ?: trim(implode(' / ', array_filter([$kunjungan->units?->nama, $kunjungan->beds?->nomorbed ? 'Bed ' . $kunjungan->beds->nomorbed : null])));

        $namaDpjp = $resume?->dokter_dpjp ?: ($dokterDpjp?->nama ?? $kunjungan->dokters?->nama ?? '....................................');
        $sipDpjp = $dokterDpjp?->sip ?? '....................................';

        $sekunderList = is_array($resume?->diagnosis_sekunder_list) ? $resume->diagnosis_sekunder_list : [];
        if (empty($sekunderList) && !empty($resume?->diagnosis_sekunder)) {
            $sekunderList = [['diagnosa' => $resume->diagnosis_sekunder, 'kode_icd10' => '']];
        }
        while (count($sekunderList) < 2) {
            $sekunderList[] = ['diagnosa' => '', 'kode_icd10' => ''];
        }

        $tindakanList = is_array($resume?->tindakan_list) ? $resume->tindakan_list : [];
        if (empty($tindakanList) && !empty($resume?->tindakan_operasi)) {
            $tindakanList = [['tindakan' => $resume->tindakan_operasi, 'tanggal' => '', 'kode_icd9' => '']];
        }
        while (count($tindakanList) < 2) {
            $tindakanList[] = ['tindakan' => '', 'tanggal' => '', 'kode_icd9' => ''];
        }

        $kondisiVal = strtolower(trim((string) ($resume?->kondisi_pulang ?? '')));
        $isKondisi = function (string $num, array $matches) use ($kondisiVal) {
            if ($kondisiVal === $num) {
                return true;
            }
            foreach ($matches as $m) {
                if ($kondisiVal === strtolower($m)) {
                    return true;
                }
            }
            return false;
        };

        $caraVal = trim((string) ($resume?->cara_pulang ?? ''));

        $obatList = is_array($resume?->obat_pulang) ? $resume->obat_pulang : [];
        $minObatRows = max(5, count($obatList));

        $tglResumeText = $resume?->tgl_resume
            ? $resume->tgl_resume->format('d - m - Y')
            : '........ - ........ - 20....';
    @endphp

    <div class="rm-badge">RM11.1-RI</div>

    {{-- Header Kop + Identitas Pasien --}}
    <table class="header-box">
        <tr>
            <td width="53%" style="text-align: center; vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 30px; margin-bottom: 2px;"><br>
                <span style="font-size: 8px;">{{ \App\Models\Pengaturan::current()->alamatLengkap() }}</span><br>
                <span style="font-size: 8px;">{{ \App\Models\Pengaturan::current()->kontakKop() }}</span>
            </td>
            <td width="47%" style="vertical-align: middle;">
                <table class="plain" style="font-size: 8.5px;">
                    <tr>
                        <td width="22%">No. RM</td>
                        <td width="4%">:</td>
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

    <div class="title-bar">RESUME MEDIS RAWAT INAP</div>

    {{-- Sub-header Rawat Inap --}}
    <div class="sub-header-box">
        <table class="plain" style="font-size: 8.8px;">
            <tr>
                <td width="19%">Tgl masuk</td>
                <td width="2%">:</td>
                <td width="31%">{{ $tglMasuk }}</td>
                <td width="16%">Jam</td>
                <td width="2%">:</td>
                <td width="30%">{{ $jamMasuk }} WIB</td>
            </tr>
            <tr>
                <td>Tgl keluar</td>
                <td>:</td>
                <td>{{ $tglKeluar }}</td>
                <td>Jam</td>
                <td>:</td>
                <td>{{ $jamKeluar }} WIB</td>
            </tr>
            <tr>
                <td>Ruang rawat/ Kelas</td>
                <td>:</td>
                <td>{{ $ruangRawat ?: '-' }}</td>
                <td>Dokter DPJP</td>
                <td>:</td>
                <td><b>{{ $namaDpjp }}</b></td>
            </tr>
        </table>
    </div>

    {{-- Isi Resume --}}
    <div class="main-box">
        <table class="isi-table">
            <tr>
                <td width="25%">DIAGNOSIS MASUK</td>
                <td width="2%">:</td>
                <td>{!! $resume?->diagnosis_masuk ? nl2br(e($resume->diagnosis_masuk)) : '-' !!}</td>
            </tr>
            <tr>
                <td>ANAMNESIS/Pemeriksaan Fisik</td>
                <td>:</td>
                <td>
                    @if ($resume?->anamnesis)
                        <div>{!! nl2br(e($resume->anamnesis)) !!}</div>
                    @endif
                    @if ($resume?->pemeriksaan_fisik)
                        <div>{!! nl2br(e($resume->pemeriksaan_fisik)) !!}</div>
                    @endif
                    @if (!$resume?->anamnesis && !$resume?->pemeriksaan_fisik)
                        <div>-</div>
                    @endif
                    <div style="text-align: right; margin-top: 2px;">
                        Alergi : {{ $resume?->riwayat_alergi ?: '-' }}
                    </div>
                </td>
            </tr>
            <tr>
                <td>ALASAN PASIEN DIRAWAT</td>
                <td>:</td>
                <td>{!! $resume?->alasan_dirawat ? nl2br(e($resume->alasan_dirawat)) : '-' !!}</td>
            </tr>
            <tr>
                <td>PEMERIKSAAN PENUNJANG<br><span style="font-size: 8px;">(Lab, Rontgen, dll )</span></td>
                <td>:</td>
                <td>{!! $resume?->pemeriksaan_penunjang ? nl2br(e($resume->pemeriksaan_penunjang)) : '-' !!}</td>
            </tr>
            <tr>
                <td>DIAGNOSIS AKHIR / UTAMA</td>
                <td>:</td>
                <td>
                    <table class="plain">
                        <tr>
                            <td width="68%" style="padding: 0;">{!! $resume?->diagnosis_primer ? nl2br(e($resume->diagnosis_primer)) : '-' !!}</td>
                            <td width="32%" style="padding: 0;">Kode ICD-10: <b>{{ $resume?->kode_icd10_utama ?: '........' }}</b></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td>DIAGNOSIS SEKUNDER</td>
                <td>:</td>
                <td>
                    <table class="plain">
                        @foreach ($sekunderList as $sek)
                            <tr>
                                <td width="68%" style="padding: 0 0 2px 0;">{{ $sek['diagnosa'] ?: '................................................................' }}</td>
                                <td width="32%" style="padding: 0 0 2px 0;">Kode ICD-10: <b>{{ !empty($sek['kode_icd10']) ? $sek['kode_icd10'] : '........' }}</b></td>
                            </tr>
                        @endforeach
                    </table>
                </td>
            </tr>
            <tr>
                <td>TINDAKAN / OPERASI</td>
                <td>:</td>
                <td>
                    <table class="plain">
                        @foreach ($tindakanList as $tind)
                            @php
                                $tglTind = !empty($tind['tanggal'])
                                    ? \Carbon\Carbon::parse($tind['tanggal'])->format('d/m/Y')
                                    : '..........';
                            @endphp
                            <tr>
                                <td width="42%" style="padding: 0 0 2px 0;">{{ $tind['tindakan'] ?: '....................................' }}</td>
                                <td width="26%" style="padding: 0 0 2px 0;">Tanggal: {{ $tglTind }}</td>
                                <td width="32%" style="padding: 0 0 2px 0;">Kode ICD-9 CM: <b>{{ !empty($tind['kode_icd9']) ? $tind['kode_icd9'] : '........' }}</b></td>
                            </tr>
                        @endforeach
                    </table>
                </td>
            </tr>
            <tr>
                <td>PENGOBATAN selama di klinik</td>
                <td>:</td>
                <td>{!! $resume?->pengobatan ? nl2br(e($resume->pengobatan)) : '-' !!}</td>
            </tr>
            <tr>
                <td>KONDISI SAAT PULANG</td>
                <td>:</td>
                <td>
                    <span class="{{ $isKondisi('1', ['Sembuh']) ? 'circle-num' : '' }}">1.</span> Sembuh &nbsp;&nbsp;
                    <span class="{{ $isKondisi('2', ['Membaik']) ? 'circle-num' : '' }}">2.</span> Membaik &nbsp;&nbsp;
                    <span class="{{ $isKondisi('3', ['Belum Sembuh']) ? 'circle-num' : '' }}">3.</span> Belum Sembuh &nbsp;&nbsp;
                    <span class="{{ $isKondisi('4', ['Mati < 48 Jam', 'Meninggal < 48 Jam']) ? 'circle-num' : '' }}">4.</span> Mati &lt; 48 Jam &nbsp;&nbsp;
                    <span class="{{ $isKondisi('5', ['Mati > 48 Jam', 'Meninggal > 48 Jam']) ? 'circle-num' : '' }}">5.</span> Mati &gt; 48 Jam
                </td>
            </tr>
            <tr>
                <td>CARA PULANG</td>
                <td>:</td>
                <td>
                    <div>
                        <span class="{{ $caraVal === '1' ? 'circle-num' : '' }}">1.</span> Diijinkan Pulang &nbsp;&nbsp;
                        <span class="{{ $caraVal === '2' ? 'circle-num' : '' }}">2.</span> Pulang Paksa &nbsp;&nbsp;
                        <span class="{{ $caraVal === '3' ? 'circle-num' : '' }}">3.</span> Dirujuk Ke {{ $caraVal === '3' && $resume?->dirujukke ? $resume->dirujukke : '........................' }}
                    </div>
                    <div style="margin-top: 2px;">
                        <span class="{{ $caraVal === '4' ? 'circle-num' : '' }}">4.</span> Lari &nbsp;&nbsp;
                        <span class="{{ $caraVal === '5' ? 'circle-num' : '' }}">5.</span> Pindah &nbsp;&nbsp;
                        <span class="{{ $caraVal === '6' ? 'circle-num' : '' }}">6.</span> {{ $caraVal === '6' && $resume?->cara_pulang_lainnya ? $resume->cara_pulang_lainnya : '........................' }}
                    </div>
                </td>
            </tr>
            <tr>
                <td>ANJURAN SETELAH PULANG</td>
                <td>:</td>
                <td>
                    Kontrol Poliklinik : <b>{{ $resume?->anjuran_kontrol_poli ?: '....................' }}</b> &nbsp;&nbsp;
                    Tanggal : <b>{{ $resume?->tgl_kontrol ? $resume->tgl_kontrol->format('d / m / Y') : '.... / .... / 20....' }}</b> &nbsp;&nbsp;
                    Jam <b>{{ $resume?->jam_kontrol ?: '........' }}</b> WIB
                </td>
            </tr>
        </table>
        <div style="font-size: 8.2px; margin-top: 2px;">
            Bila kondisi menurun kunjungi fasilitas terdekat ( Puskesmas / PPK I /Dokter Keluarga /IGD {{ \App\Models\Pengaturan::current()->namaPanjang() }} )
        </div>
    </div>

    {{-- Tabel Obat Yang Dibawa Pulang --}}
    <div class="obat-title">OBAT YANG DIBAWA PULANG</div>
    <table class="obat-table">
        <thead>
            <tr>
                <th width="5%">NO</th>
                <th width="30%">Nama Obat</th>
                <th width="13%">Dosis</th>
                <th width="20%">Aturan Pakai</th>
                <th width="12%">Jumlah</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @for ($i = 0; $i < $minObatRows; $i++)
                @php $obat = $obatList[$i] ?? null; @endphp
                <tr>
                    <td style="text-align: center; height: 16px;">{{ $obat ? $i + 1 : '' }}</td>
                    <td>{{ $obat['nama_obat'] ?? '' }}</td>
                    <td style="text-align: center;">{{ $obat['dosis'] ?? '' }}</td>
                    <td style="text-align: center;">{{ $obat['aturan_pakai'] ?? '' }}</td>
                    <td style="text-align: center;">{{ $obat['jumlah'] ?? '' }}</td>
                    <td>{{ $obat['keterangan'] ?? '' }}</td>
                </tr>
            @endfor
        </tbody>
    </table>

    {{-- Footer Keterangan & TTD DPJP --}}
    <table class="plain footer-wrap">
        <tr>
            <td width="58%" class="keterangan-kaki" style="padding-top: 8px;">
                Keterangan :<br>
                1. Lembar 1 : pasien<br>
                2. Lembar 2 : Rekam Medis<br>
                3. Lembar 3 : Penjamin<br>
                4. Lembar 4 : Fasilitas Kesehatan lanjutan<br>
                *) harap diisi dengan jelas dan lengkap oleh dokter yang merawat<br>
                Penulisan diagnose harus mengacu pada ICD X, penulisan tindakan operasi harus mengacu pada ICD 9 CM<br>
                Kode ICD X &amp; ICD 9 CM diisi oleh petugas Rekam Medis
            </td>
            <td width="42%" style="text-align: center; padding-top: 6px; font-size: 9px;">
                <div>{{ \App\Models\Pengaturan::current()->kotaTtd() }}, {{ $tglResumeText }}</div>
                <div>DPJP,</div>
                <div style="height: 44px;"></div>
                <div style="font-weight: bold; text-decoration: underline;">{{ $namaDpjp }}</div>
                <div style="font-size: 8px;">SIP : {{ $sipDpjp }}</div>
                <div style="font-size: 8px;">Tanda tangan dan Nama terang</div>
            </td>
        </tr>
    </table>
@endsection
