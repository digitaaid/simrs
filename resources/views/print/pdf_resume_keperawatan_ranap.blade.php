@extends('print.pdf_layout')
@section('title', 'RM12-RI Resume Keperawatan Pasien Pulang Rawat Inap')

@section('content')
    <style>
        .rm12-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
        }
        .rm12-table td, .rm12-table th {
            border: 1px solid #000;
            padding: 2.5px 5px;
            vertical-align: top;
        }
        .rm12-header-title {
            text-align: center;
            font-weight: bold;
            font-size: 10.5px;
            background: #f2f2f2;
            padding: 4px;
        }
        .rm12-no-border td {
            border: none !important;
            padding: 1px 3px;
        }
        .chk-box {
            display: inline-block;
            width: 8px;
            height: 8px;
            border: 1px solid #000;
            text-align: center;
            line-height: 8px;
            font-size: 7.5px;
            font-family: 'DejaVu Sans', sans-serif;
            font-weight: bold;
            margin-right: 2px;
        }
    </style>

    @php
        $pasien = $kunjungan->pasien;
        $ruangKelas = $resume?->ruang_rawat ?: trim(
            ($kunjungan->beds->namaruang ?? $kunjungan->units->nama ?? '-') .
            ($kunjungan->beds?->nomorbed ? ' - ' . $kunjungan->beds->nomorbed : '') .
            ($kunjungan->kelas ? ' / Kelas ' . $kunjungan->kelas : '')
        );
        $diet = $resume?->diet_nutrisi ?? [];
        $bab = $resume?->bab ?? [];
        $bak = $resume?->bak ?? [];
        $luka = $resume?->luka_operasi ?? [];
        $mob = $resume?->transfer_mobilisasi ?? [];
        $alat = $resume?->alat_bantu ?? [];
        $vulva = $resume?->vulva ?? [];
        $edu = $resume?->edukasi ?? [];
        $diag = $resume?->diagnosa_keperawatan ?? [];
        $anj = $resume?->anjuran_perawatan ?? [];
        $brg = $resume?->barang_diserahkan ?? [];
        $kontrols = $resume?->rencana_kontrol ?? [];
    @endphp

    <div style="text-align: right; font-size: 9px; font-weight: bold; margin-bottom: 2px;">RM12-RI</div>
    <table class="rm12-table">
        <tr>
            <td width="55%" style="padding: 5px;">
                <table class="rm12-no-border" style="width: 100%;">
                    <tr>
                        <td width="22%" style="text-align: center; vertical-align: middle;">
                            <img src="{{ \App\Models\Pengaturan::resolveLogoKarcisPath() }}" style="height: 32px;">
                        </td>
                        <td width="78%" style="text-align: center; vertical-align: middle;">
                            <b style="font-size: 10.5px;">{{ strtoupper(env('APP_NAME_LONG', 'KLINIK UTAMA KITA SEHAT')) }}</b><br>
                            <span style="font-size: 8px;">
                                Jl. Merdeka Utara Desa Ciledug Kulon Kec. Ciledug<br>
                                Email : klinikutamakitasehat@gmail.com / 0231 - 8844992
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
            <td width="45%" style="padding: 4px;">
                <table class="rm12-no-border" style="width: 100%; font-size: 8.5px;">
                    <tr><td width="22%">No RM</td><td width="5%">:</td><td><b>{{ $kunjungan->norm ?? '-' }}</b></td></tr>
                    <tr><td>Nama</td><td>:</td><td><b>{{ $kunjungan->nama ?? '-' }}</b></td></tr>
                    <tr><td>NIK</td><td>:</td><td>{{ $pasien?->nik ?? $kunjungan->nik ?? '-' }}</td></tr>
                    <tr><td>Alamat</td><td>:</td><td>{{ $pasien?->alamat ?? '-' }}</td></tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="rm12-header-title">RESUME KEPERAWATAN PASIEN PULANG RAWAT INAP</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 3px 5px;">
                <table class="rm12-no-border" style="width: 100%; font-size: 8.5px;">
                    <tr>
                        <td width="50%">Tgl masuk : <b>{{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y') : '-' }}</b></td>
                        <td width="50%">Jam : <b>{{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('H:i') : '-' }}</b> WIB</td>
                    </tr>
                    <tr>
                        <td>Ruang rawat/ Kelas : <b>{{ $ruangKelas ?: '-' }}</b></td>
                        <td>Dokter DPJP : <b>{{ $resume?->dokter_dpjp ?? ($kunjungan->dokters->nama ?? '-') }}</b></td>
                    </tr>
                    <tr>
                        <td>Tgl Keluar : <b>{{ $resume?->tgl_keluar ? $resume->tgl_keluar->format('d-m-Y') : '-' }}</b></td>
                        <td>Jam : <b>{{ $resume?->jam_keluar ?: '-' }}</b> WIB</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 4px 6px; line-height: 1.35;">
                <i>Diisi oleh Perawat / Bidan :</i><br>
                <b>1. KEADAAN UMUM</b><br>
                <table class="rm12-no-border" style="width: 100%; font-size: 8.3px;">
                    <tr>
                        <td width="24%">&#8226; Keadaan saat pulang</td>
                        <td>: Suhu {{ $resume?->suhu ?: '......' }} °C &nbsp; Nadi {{ $resume?->nadi ?: '......' }} x/mnt &nbsp; RR {{ $resume?->rr ?: '......' }} x/mnt &nbsp; TD {{ $resume?->td ?: '......' }} mmHG</td>
                    </tr>
                    <tr>
                        <td>&#8226; Diet/Nutrisi</td>
                        <td>:
                            <span class="chk-box">{!! in_array('Oral', $diet) ? '&#10003;' : '' !!}</span> Oral &nbsp;
                            <span class="chk-box">{!! in_array('NGT', $diet) ? '&#10003;' : '' !!}</span> NGT &nbsp;
                            <span class="chk-box">{!! in_array('Diet Khusus', $diet) ? '&#10003;' : '' !!}</span> Diet Khusus, jelaskan {{ $resume?->diet_khusus_ket ?: '...........' }} &nbsp;
                            <span class="chk-box">{!! in_array('Batasan Cairan', $diet) ? '&#10003;' : '' !!}</span> Batasan Cairan
                        </td>
                    </tr>
                    <tr>
                        <td>&#8226; BAB</td>
                        <td>:
                            <span class="chk-box">{!! in_array('Normal', $bab) ? '&#10003;' : '' !!}</span> Normal &nbsp;
                            <span class="chk-box">{!! in_array('Ileostomy/Colostomy', $bab) ? '&#10003;' : '' !!}</span> Ileostomy/Colostomy &nbsp;
                            <span class="chk-box">{!! in_array('Inkotensia Urine', $bab) ? '&#10003;' : '' !!}</span> Inkotensia Urine &nbsp;
                            <span class="chk-box">{!! in_array('Inkotensia Alvi', $bab) ? '&#10003;' : '' !!}</span> Inkotensia Alvi
                        </td>
                    </tr>
                    <tr>
                        <td>&#8226; BAK</td>
                        <td>:
                            <span class="chk-box">{!! in_array('Normal', $bak) ? '&#10003;' : '' !!}</span> Normal &nbsp;
                            <span class="chk-box">{!! in_array('Kateter', $bak) ? '&#10003;' : '' !!}</span> Kateter, tanggal pemasangan terakhir {{ $resume?->kateter_tgl ?: '....................' }}
                        </td>
                    </tr>
                    <tr>
                        <td>&#8226; Luka / Luka Operasi</td>
                        <td>:
                            <span class="chk-box">{!! in_array('Bersih', $luka) ? '&#10003;' : '' !!}</span> Bersih &nbsp;
                            <span class="chk-box">{!! in_array('Kering', $luka) ? '&#10003;' : '' !!}</span> Kering &nbsp;
                            <span class="chk-box">{!! in_array('Ada cairan luka', $luka) ? '&#10003;' : '' !!}</span> Ada cairan luka, jelaskan {{ $resume?->luka_cairan_ket ?: '....................' }}
                        </td>
                    </tr>
                    <tr>
                        <td>&#8226; Transfer &amp; Mobilisasi</td>
                        <td>:
                            <span class="chk-box">{!! in_array('Mandiri', $mob) ? '&#10003;' : '' !!}</span> Mandiri &nbsp;
                            <span class="chk-box">{!! in_array('Dibantu sebagian', $mob) ? '&#10003;' : '' !!}</span> Dibantu sebagian &nbsp;
                            <span class="chk-box">{!! in_array('Dibantu penuh', $mob) ? '&#10003;' : '' !!}</span> Dibantu penuh
                        </td>
                    </tr>
                    <tr>
                        <td>&#8226; Alat bantu</td>
                        <td>:
                            <span class="chk-box">{!! in_array('Tongkat', $alat) ? '&#10003;' : '' !!}</span> Tongkat &nbsp;
                            <span class="chk-box">{!! in_array('Kursi Roda', $alat) ? '&#10003;' : '' !!}</span> Kursi Roda &nbsp;
                            <span class="chk-box">{!! in_array('Trolley/kereta dorong', $alat) ? '&#10003;' : '' !!}</span> Trolley/kereta dorong &nbsp;
                            <span class="chk-box">{!! in_array('Lain-lain', $alat) ? '&#10003;' : '' !!}</span> Lain-lain {{ $resume?->alat_bantu_lain ?: '...........' }}
                        </td>
                    </tr>
                </table>

                <i>Diisi oleh Bidan (Khusus Pasien Kebidanan)</i><br>
                <table class="rm12-no-border" style="width: 100%; font-size: 8.3px;">
                    <tr>
                        <td width="24%">&#8226; Kontra Uterus</td>
                        <td>:
                            <span class="chk-box">{!! $resume?->kontra_uterus === 'Tidak' ? '&#10003;' : '' !!}</span> Tidak &nbsp;
                            <span class="chk-box">{!! $resume?->kontra_uterus === 'Ya' ? '&#10003;' : '' !!}</span> Ya, Tinggi fundus uteri {{ $resume?->tinggi_fundus_uteri ?: '....................' }}
                        </td>
                    </tr>
                    <tr>
                        <td>&#8226; Vulva</td>
                        <td>:
                            <span class="chk-box">{!! in_array('Bersih', $vulva) ? '&#10003;' : '' !!}</span> Bersih &nbsp;
                            <span class="chk-box">{!! in_array('Kotor', $vulva) ? '&#10003;' : '' !!}</span> Kotor &nbsp;
                            <span class="chk-box">{!! in_array('Bengkak', $vulva) ? '&#10003;' : '' !!}</span> Bengkak &nbsp;
                            Luka Perineum :
                            <span class="chk-box">{!! $resume?->luka_perineum === 'Kering' ? '&#10003;' : '' !!}</span> Kering &nbsp;
                            <span class="chk-box">{!! $resume?->luka_perineum === 'Basah' ? '&#10003;' : '' !!}</span> Basah
                        </td>
                    </tr>
                    <tr>
                        <td>&#8226; Lochea</td>
                        <td>:
                            <span class="chk-box">{!! $resume?->lochea_jumlah === 'Banyak' ? '&#10003;' : '' !!}</span> Banyak &nbsp;
                            <span class="chk-box">{!! $resume?->lochea_jumlah === 'Sedikit' ? '&#10003;' : '' !!}</span> Sedikit, warna {{ $resume?->lochea_warna ?: '..........' }} &nbsp;
                            Bau {{ $resume?->lochea_bau ?: '..........' }}
                        </td>
                    </tr>
                </table>

                <b>2. EDUKASI / PENYULUHAN KESEHATAN YANG DIBERIKAN</b><br>
                <table class="rm12-no-border" style="width: 100%; font-size: 8.2px;">
                    @foreach (array_chunk($edukasiOptions, 3) as $rowEdu)
                        <tr>
                            @foreach ($rowEdu as $opt)
                                <td width="33%"><span class="chk-box">{!! in_array($opt, $edu) ? '&#10003;' : '' !!}</span> {{ $opt }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>

                <b>3. DIAGNOSA KEPERAWATAN SELAMA DIRAWAT</b>
                <table class="rm12-no-border" style="width: 100%; font-size: 8.3px;">
                    <tr>
                        <td width="50%">a. {{ $diag['a'] ?? '..................................................' }}</td>
                        <td width="50%">c. {{ $diag['c'] ?? '..................................................' }}</td>
                    </tr>
                    <tr>
                        <td>b. {{ $diag['b'] ?? '..................................................' }}</td>
                        <td>d. {{ $diag['d'] ?? '..................................................' }}</td>
                    </tr>
                </table>

                <b>4. ANJURAN PERAWATAN KHUSUS SETELAH PULANG</b>
                <table class="rm12-no-border" style="width: 100%; font-size: 8.3px;">
                    <tr>
                        <td width="50%">a. {{ $anj['a'] ?? '..................................................' }}</td>
                        <td width="50%">c. {{ $anj['c'] ?? '..................................................' }}</td>
                    </tr>
                    <tr>
                        <td>b. {{ $anj['b'] ?? '..................................................' }}</td>
                        <td>d. {{ $anj['d'] ?? '..................................................' }}</td>
                    </tr>
                </table>

                <b>5. MANAJEMEN NYERI</b>
                <table class="rm12-no-border" style="width: 100%; font-size: 8.3px;">
                    <tr><td width="38%">&#8226; Obat yang diminum / anti nyeri</td><td>: {{ $resume?->nyeri_obat ?: '........................................................................' }}</td></tr>
                    <tr><td>&#8226; Efek samping yang diminum timbul</td><td>: {{ $resume?->nyeri_efek_samping ?: '........................................................................' }}</td></tr>
                    <tr><td>&#8226; Bila nyeri bertambah berat segera ke RS</td><td>: {{ $resume?->nyeri_bertambah ?: '........................................................................' }}</td></tr>
                </table>

                <b>6. BARANG DAN HASIL PEMERIKSAAN YANG DISERAHKAN PADA PASIEN ATAU KELUARGA</b>
                <table class="rm12-no-border" style="width: 100%; font-size: 8.2px;">
                    <tr>
                        <td width="50%">
                            a. Hasil Lab : {{ $brg['lab'] ?? '......' }} Lembar<br>
                            b. Foto Rontgen : {{ $brg['rontgen'] ?? '......' }} Lembar<br>
                            &nbsp;&nbsp;&nbsp;CT Scan : {{ $brg['ct_scan'] ?? '......' }} Lembar<br>
                            &nbsp;&nbsp;&nbsp;MRI / MRA : {{ $brg['mri_mra'] ?? '......' }} Lembar<br>
                            c. Hasil USG : {{ $brg['usg'] ?? '......' }} Lembar<br>
                            d. Surat Keterangan Sakit : {{ $brg['surat_sakit'] ?? '......' }} Lembar<br>
                            e. Lainnya : {{ $brg['lainnya'] ?? '....................................' }}
                        </td>
                        <td width="50%">
                            @foreach ([
                                'surat_asuransi' => 'f. Surat Asuransi',
                                'resume_pulang' => 'g. Resume Pasien Pulang',
                                'buku_bayi' => 'h. Buku Bayi',
                                'kartu_gol_darah_bayi' => 'i. Kartu Gol. Darah Bayi',
                                'surat_lahir' => 'j. Surat Keterangan Lahir',
                            ] as $f => $lbl)
                                {{ $lbl }} :
                                <span class="chk-box">{!! ($brg[$f] ?? '') === 'Tidak' ? '&#10003;' : '' !!}</span> Tidak &nbsp;
                                <span class="chk-box">{!! ($brg[$f] ?? '') === 'Ya' ? '&#10003;' : '' !!}</span> Ya<br>
                            @endforeach
                            k. Bayi diserahkan oleh : {{ $brg['bayi_diserahkan_oleh'] ?? '.................................' }}
                        </td>
                    </tr>
                </table>

                <b>7. RENCANA KONTROL SELANJUTNYA</b>
                <table class="rm12-table" style="font-size: 8px; margin-top: 2px;">
                    <tr style="background: #f2f2f2; text-align: center;">
                        <th width="18%">Tanggal</th>
                        <th width="14%">Hari</th>
                        <th width="13%">Jam</th>
                        <th width="30%">Poliklinik yang dituju</th>
                        <th width="25%">Bagian</th>
                    </tr>
                    @forelse ($kontrols as $rk)
                        <tr>
                            <td style="text-align: center;">{{ !empty($rk['tanggal']) ? \Carbon\Carbon::parse($rk['tanggal'])->format('d-m-Y') : '-' }}</td>
                            <td style="text-align: center;">{{ $rk['hari'] ?: '-' }}</td>
                            <td style="text-align: center;">{{ $rk['jam'] ?: '-' }}</td>
                            <td>{{ $rk['poliklinik'] ?: '-' }}</td>
                            <td>{{ $rk['bagian'] ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align: center;">-</td></tr>
                    @endforelse
                </table>

                <table class="rm12-no-border" style="width: 100%; font-size: 8.5px; margin-top: 6px;">
                    <tr>
                        <td width="50%" style="text-align: center;">
                            Tanggal : {{ $resume?->tgl_penyerahan ? $resume->tgl_penyerahan->format('d-m-Y') : '............' }}
                            &nbsp; Jam : {{ $resume?->jam_penyerahan ?: '......' }}<br>
                            Diserahkan<br>
                            Perawat/ Bidan<br><br><br>
                            <b>( {{ $resume?->perawat_bidan ?: '........................' }} )</b>
                        </td>
                        <td width="50%" style="text-align: center;">
                            <br>
                            Diterima<br>
                            Pasien / Penanggung Jawab<br><br><br>
                            <b>( {{ $resume?->penerima_keluarga ?: '........................' }} )</b>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
