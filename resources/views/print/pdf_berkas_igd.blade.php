@extends('print.pdf_layout')
@section('title', 'Berkas IGD Lengkap (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page { margin: 12px 16px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 8.5px; color: #000; }
        .rm-badge { text-align: right; font-weight: bold; font-size: 9.5px; margin-bottom: 2px; }
        table.form-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        table.form-table td, table.form-table th { border: 1px solid #000; padding: 3px 5px; vertical-align: top; }
        .section-title { background-color: #e9ecef; text-align: center; font-weight: bold; font-size: 9.5px; }
        .chk { display: inline-block; width: 8px; height: 8px; border: 1px solid #000; text-align: center; line-height: 8px; font-size: 7.5px; margin-right: 2px; font-weight: bold; }
        .no-border td { border: none !important; padding: 1px 3px !important; }
        .page-break { page-break-before: always; }
        .ats-table { width: 100%; border-collapse: collapse; margin-top: 4px; font-size: 6.8px; }
        .ats-table th, .ats-table td { border: 1px solid #000; padding: 2px 3px; vertical-align: top; }
        .chk-box { display: inline-block; width: 7px; height: 7px; border: 1px solid #000; text-align: center; line-height: 7px; font-size: 6.5px; margin-right: 2px; font-weight: bold; }
    </style>

    @php
        // Macro helper data
        $kopHtml = function() use ($kunjungan) {
            return '
            <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 4px; width: 100%; border-collapse: collapse;">
                <tr>
                    <td width="8%" style="text-align: center; vertical-align: middle; border: 1px solid #000; padding: 3px;">
                        <img src="' . \App\Models\Pengaturan::resolveLogoKarcisPath() . '" style="height: 36px;">
                    </td>
                    <td width="47%" style="vertical-align: middle; border: 1px solid #000; padding: 3px 5px;">
                        <b style="font-size: 10px;">' . strtoupper(env('APP_NAME_LONG', 'KLINIK UTAMA KITA SEHAT')) . '</b><br>
                        Jl. Raya Merdeka Utama Ciledug Desa Ciledug Kulon,<br>
                        Kec. Ciledug, Kabupaten Cirebon, Jawa Barat 45682<br>
                        www.klinikkitasehat.com - 0812-2087-7566 (Whatsapp)
                    </td>
                    <td width="45%" style="vertical-align: top; border: 1px solid #000; padding: 3px 5px;">
                        <table class="no-border" style="width: 100%; font-size: 8px;">
                            <tr><td width="20%">No. RM</td><td width="4%">:</td><td><b>' . e($kunjungan->norm ?? ($kunjungan->pasien?->norm ?? '-')) . '</b></td></tr>
                            <tr><td>Nama</td><td>:</td><td><b>' . e($kunjungan->nama ?? ($kunjungan->pasien?->nama ?? '-')) . '</b></td></tr>
                            <tr><td>NIK</td><td>:</td><td><b>' . e($kunjungan->nik ?? ($kunjungan->pasien?->nik ?? '-')) . '</b></td></tr>
                            <tr><td>Alamat</td><td>:</td><td><b>' . e($kunjungan->pasien?->alamat ?? '-') . '</b></td></tr>
                        </table>
                    </td>
                </tr>
            </table>';
        };
    @endphp

    {{-- ===================================================================== --}}
    {{-- 1. TRIASE IGD (RM2-IGD)                                               --}}
    {{-- ===================================================================== --}}
    @php
        $atsItems = $triase?->ats_items ?? [];
        $tdText = ($triase?->sistole || $triase?->diastole)
            ? trim(($triase->sistole ?? '-') . ' / ' . ($triase->diastole ?? '-'))
            : ($triase?->tekanan_darah ?? '-');
        $waktuTriase = $triase?->waktu_asesmen ? \Carbon\Carbon::parse($triase->waktu_asesmen) : null;
    @endphp
    <div class="rm-badge">RM2-IGD</div>
    {!! $kopHtml() !!}
    <table class="form-table">
        <tr><td class="section-title">TRIASE GAWAT DARURAT — ATS (AUSTRALIAN TRIAGE SCALE)</td></tr>
        <tr>
            <td>
                <strong>Keluhan Utama:</strong> {{ $triase?->keluhan_utama ?? '-' }}
                @if ($triase?->level_triase && isset($levelMeta[$triase->level_triase]))
                    @php $lm = $levelMeta[$triase->level_triase]; @endphp
                    <span style="float: right; font-weight: bold; padding: 1px 6px; background: {{ $lm['hex'] }}; color: {{ $lm['text'] }}; border: 1px solid #000;">
                        HASIL TRIASE : {{ $lm['label'] }} ({{ $lm['title'] }} - {{ $lm['time'] }})
                    </span>
                @endif
            </td>
        </tr>
    </table>
    <table class="ats-table">
        <thead>
            <tr>
                <th width="5%" style="background:#2f2f2f; color:#fff; text-align:center;">KAT</th>
                @foreach ($levelMeta as $lvl => $meta)
                    <th width="15%" style="background:{{ $meta['hex'] }}; color:{{ $meta['text'] }}; text-align:center;">{{ $meta['label'] }}</th>
                @endforeach
                <th width="20%" style="background:#e9ecef; text-align:center;">TANDA VITAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($atsMatrix as $kategori => $levels)
                <tr>
                    <td style="text-align:center; font-weight:bold;">{{ $kategori }}</td>
                    @foreach (range(1, 5) as $lvl)
                        @php $cell = $levels[$lvl] ?? []; @endphp
                        <td>
                            @if (!empty($cell['items']))
                                @foreach ($cell['items'] as $key => $label)
                                    @php $isChecked = !empty($atsItems[$key]); @endphp
                                    <div><span class="chk-box">{{ $isChecked ? 'v' : '' }}</span>{{ $label }}</div>
                                @endforeach
                            @endif
                            @if (!empty($cell['groups']))
                                @foreach ($cell['groups'] as $gTitle => $gItems)
                                    <div style="font-weight:bold; margin-top:2px;">{{ $gTitle }}</div>
                                    @foreach ($gItems as $key => $label)
                                        @php $isChecked = !empty($atsItems[$key]); @endphp
                                        <div><span class="chk-box">{{ $isChecked ? 'v' : '' }}</span>{{ $label }}</div>
                                    @endforeach
                                @endforeach
                            @endif
                        </td>
                    @endforeach
                    @if ($loop->first)
                        <td rowspan="{{ count($atsMatrix) }}">
                            <div><strong>TD:</strong> {{ $tdText }} mmHg</div>
                            <div><strong>Nadi:</strong> {{ $triase?->nadi ?? '-' }} x/mnt</div>
                            <div><strong>RR:</strong> {{ $triase?->pernafasan ?? '-' }} x/mnt</div>
                            <div><strong>Suhu:</strong> {{ $triase?->suhu ?? '-' }} &deg;C</div>
                            <div><strong>SpO2:</strong> {{ $triase?->spo2 ?? '-' }} %</div>
                            <div><strong>GCS:</strong> E{{ $triase?->gcs_e ?? '-' }} V{{ $triase?->gcs_v ?? '-' }} M{{ $triase?->gcs_m ?? '-' }}</div>
                            <div><strong>Pupil:</strong> {{ $triase?->pupil_kanan ?? '-' }}/{{ $triase?->pupil_kiri ?? '-' }} mm</div>
                            <div><strong>Reflek Cahaya:</strong> {{ $triase?->refleks_cahaya ?? '-' }}</div>
                            <div><strong>Akral:</strong> {{ $triase?->akral ?? '-' }}</div>
                            <div><strong>BB/TB:</strong> {{ $triase?->berat_badan ?? '-' }} kg / {{ $triase?->tinggi_badan ?? '-' }} cm</div>
                            <div><strong>Alergi:</strong> {{ $triase?->alergi_obat ?: ($triase?->alergi_makanan ?: '-') }}</div>
                            <div><strong>Gol. Darah:</strong> {{ $triase?->golongan_darah ?? '-' }} {{ $triase?->rhesus ?? '' }}</div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
    <table class="no-border" style="width:100%; margin-top:8px;">
        <tr>
            <td width="33%" style="text-align:center;">Dokter IGD<br><br><br>( {{ $triase?->dokter_igd ?? '....................' }} )</td>
            <td width="33%" style="text-align:center;">Perawat IGD<br><br><br>( {{ $triase?->perawat_igd ?? '....................' }} )</td>
            <td width="34%" style="text-align:center;">Waktu Triase<br>{{ $waktuTriase ? $waktuTriase->format('d-m-Y H:i') : '-' }} WIB</td>
        </tr>
    </table>

    {{-- ===================================================================== --}}
    {{-- 2. ASESMEN AWAL MEDIS IGD (RM3-IGD)                                   --}}
    {{-- ===================================================================== --}}
    <div class="page-break"></div>
    @php
        $jk = $asesmen?->jenis_kasus ?? [];
        $gp = $asesmen?->gangguan_perilaku ?? [];
        $tl = $asesmen?->tindak_lanjut ?? [];
        $markers = $asesmen?->pemeriksaan_fisik_gambar ?? [];
    @endphp
    <div class="rm-badge">RM3-IGD</div>
    {!! $kopHtml() !!}
    <table class="form-table">
        <tr><td colspan="2" class="section-title">ASESMEN AWAL MEDIS PASIEN GAWAT DARURAT</td></tr>
        <tr>
            <td width="50%"><strong>Tanggal Masuk:</strong> {{ $asesmen?->tgl_masuk ? $asesmen->tgl_masuk->format('d-m-Y') : '-' }}</td>
            <td width="50%"><strong>Jam Asesmen:</strong> {{ $asesmen?->jam_asesmen ? $asesmen->jam_asesmen->format('H:i') : '-' }} WIB</td>
        </tr>
        <tr>
            <td width="22%"><strong>Jenis Kasus</strong></td>
            <td width="78%">
                @foreach ($jenisKasusOptions as $key => $label)
                    <span style="margin-right:8px;"><span class="chk">{!! in_array($key, $jk) ? 'v' : '&nbsp;' !!}</span>{{ $label }}</span>
                @endforeach
                {{ !empty($asesmen?->jenis_kasus_lainnya) ? ': ' . $asesmen->jenis_kasus_lainnya : '' }}
            </td>
        </tr>
        <tr><td><strong>Keluhan Utama</strong></td><td>{!! nl2br(e($asesmen?->keluhan_utama ?? '-')) !!}</td></tr>
        <tr>
            <td><strong>Tanda-tanda Vital</strong></td>
            <td>
                GCS: E{{ $asesmen?->gcs_e ?? '-' }} V{{ $asesmen?->gcs_v ?? '-' }} M{{ $asesmen?->gcs_m ?? '-' }} |
                TD: {{ $asesmen?->tekanan_darah ?? '-' }} mmHg | Nadi: {{ $asesmen?->nadi ?? '-' }} x/mnt |
                RR: {{ $asesmen?->pernafasan ?? '-' }} x/mnt | Suhu: {{ $asesmen?->suhu ?? '-' }} &deg;C |
                SpO2: {{ $asesmen?->spo2 ?? '-' }}% | BB/TB: {{ $asesmen?->berat_badan ?? '-' }} kg / {{ $asesmen?->tinggi_badan ?? '-' }} cm |
                Pupil: {{ $asesmen?->pupil_kanan ?? '-' }}/{{ $asesmen?->pupil_kiri ?? '-' }} mm | Reflek: {{ $asesmen?->refleks_cahaya ?? '-' }} | Akral: {{ $asesmen?->akral ?? '-' }}
            </td>
        </tr>
        <tr>
            <td><strong>Status Alergi</strong></td>
            <td>{{ $asesmen?->status_alergi ?? 'Tidak' }} {{ $asesmen?->status_alergi === 'Ya' ? ': ' . ($asesmen?->alergi_keterangan ?? '-') : '' }}</td>
        </tr>
        <tr>
            <td><strong>Gangguan Perilaku</strong></td>
            <td>{{ implode(', ', $gp) ?: '-' }} {{ !empty($asesmen?->pengkajian_restrain) ? ' | Restrain: ' . $asesmen->pengkajian_restrain : '' }}</td>
        </tr>
        <tr>
            <td><strong>Pemeriksaan Fisik</strong></td>
            <td>
                @if (!empty($markers))
                    @foreach ($markers as $m)
                        <div>[{{ $m['region'] ?? '-' }}] <strong>{{ $m['kode'] ?? '' }}</strong> ({{ $kodeGambarOptions[$m['kode'] ?? '']['label'] ?? '' }}): {{ $m['keterangan'] ?? '-' }}</div>
                    @endforeach
                @endif
                {!! nl2br(e($asesmen?->pemeriksaan_fisik_catatan ?? '-')) !!}
            </td>
        </tr>
        <tr><td><strong>Subjektif / Objektif</strong></td><td><strong>S:</strong> {{ $asesmen?->subjektif ?? '-' }}<br><strong>O:</strong> {{ $asesmen?->objektif ?? '-' }}</td></tr>
        <tr><td><strong>Penunjang</strong></td><td>EKG: {{ $asesmen?->penunjang_ekg ?? '-' }} | Rad: {{ $asesmen?->penunjang_radiologi ?? '-' }} | Lab: {{ $asesmen?->penunjang_laboratorium ?? '-' }}</td></tr>
        <tr><td><strong>Diagnosis</strong></td><td>Kerja: {{ $asesmen?->diagnosa_kerja ?? '-' }} | Banding: {{ $asesmen?->diagnosa_banding ?? '-' }}</td></tr>
        <tr><td><strong>Sasaran / Rencana / Instruksi</strong></td><td>Sasaran: {{ $asesmen?->sasaran ?? '-' }}<br>Rencana: {{ $asesmen?->rencana_asuhan ?? '-' }}<br>Instruksi: {{ $asesmen?->instruksi ?? '-' }}</td></tr>
        <tr>
            <td><strong>Disposisi &amp; Tindak Lanjut</strong></td>
            <td>
                Konsul Spesialis: {{ $asesmen?->konsul_spesialis ?? '-' }} ({{ $asesmen?->jam_konsul ?? '-' }}) |
                Pulang: {{ $asesmen?->status_pulang ?? '-' }} | Terapi Pulang: {{ $asesmen?->terapi_pulang ?? '-' }}<br>
                Tindak Lanjut: {{ implode(', ', $tl) ?: '-' }}
                {{ !empty($asesmen?->rujuk_ke) ? ' | Rujuk Ke: ' . $asesmen->rujuk_ke . ' (' . ($asesmen->alasan_rujuk ?? '-') . ')' : '' }}
                {{ !empty($asesmen?->edukasi_tindak_lanjut) ? ' | Edukasi: ' . $asesmen->edukasi_tindak_lanjut : '' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:right; padding-top:8px;">
                Dokter Jaga<br><br><br>( {{ $asesmen?->dokter_jaga ?? '....................' }} )
            </td>
        </tr>
    </table>

    {{-- ===================================================================== --}}
    {{-- 3. ASESMEN KEPERAWATAN IGD                                            --}}
    {{-- ===================================================================== --}}
    <div class="page-break"></div>
    @php
        $hk = $asesmenKep?->header_kedatangan ?? [];
        $rp = $asesmenKep?->riwayat_penyakit ?? [];
        $pf = $asesmenKep?->pengkajian_fisik ?? [];
        $sg = $asesmenKep?->skrining_gizi ?? [];
        $ny = $asesmenKep?->asesmen_nyeri ?? [];
        $rj = $asesmenKep?->risiko_jatuh ?? [];
        $ps = $asesmenKep?->psikososial_spiritual ?? [];
        $mk = $asesmenKep?->masalah_keperawatan ?? [];
        $imp = $asesmenKep?->implementasi_keperawatan ?? [];
        $obatKep = $asesmenKep?->tindakan_kolaborasi_obat ?? [];
        $tkt = $asesmenKep?->tindakan_kolaborasi_tindakan ?? [];
        $kp = $asesmenKep?->kondisi_pulang ?? [];
    @endphp
    {!! $kopHtml() !!}
    <table class="form-table">
        <tr><td colspan="2" class="section-title">ASESMEN AWAL KEPERAWATAN PASIEN GAWAT DARURAT</td></tr>
        <tr>
            <td width="50%"><strong>Tanggal Masuk:</strong> {{ $asesmenKep?->tgl_masuk ? $asesmenKep->tgl_masuk->format('d-m-Y') : '-' }}</td>
            <td width="50%"><strong>Jam Asesmen:</strong> {{ $asesmenKep?->jam_asesmen ? $asesmenKep->jam_asesmen->format('H:i') : '-' }} WIB</td>
        </tr>
        <tr><td width="24%"><strong>Kedatangan</strong></td><td>Info: {{ implode(', ', $hk['informasi_dari'] ?? []) ?: '-' }} | Transportasi: {{ implode(', ', $hk['transportasi'] ?? []) ?: '-' }} | Cara Masuk: {{ implode(', ', $hk['cara_masuk'] ?? []) ?: '-' }} | Asal: {{ $hk['asal_masuk'] ?? '-' }}</td></tr>
        <tr><td><strong>Riwayat Penyakit</strong></td><td>Sekarang: {{ $rp['penyakit_sekarang'] ?? '-' }} | Dahulu: {{ $rp['penyakit_dahulu'] ?? '-' }} | Alergi: {{ $rp['alergi'] ?? '-' }} {{ $rp['alergi_ket'] ?? '' }}</td></tr>
        <tr>
            <td><strong>Pengkajian Fisik</strong></td>
            <td>
                TD: {{ $pf['td'] ?? '-' }} | Nadi: {{ $pf['nadi'] ?? '-' }} | RR: {{ $pf['rr'] ?? '-' }} | Suhu: {{ $pf['suhu'] ?? '-' }} | SpO2: {{ $pf['spo2'] ?? '-' }}% | Kesadaran: {{ $pf['kesadaran'] ?? '-' }}<br>
                Airway: {{ implode(', ', $pf['airway'] ?? []) ?: '-' }} | Pola Napas: {{ implode(', ', $pf['pola_napas'] ?? []) ?: '-' }} | Suara: {{ implode(', ', $pf['suara_napas'] ?? []) ?: '-' }}<br>
                Abdomen: {{ implode(', ', $pf['abdomen'] ?? []) ?: '-' }} | BAB: {{ implode(', ', $pf['bab'] ?? []) ?: '-' }} | BAK: {{ implode(', ', $pf['bak'] ?? []) ?: '-' }}
            </td>
        </tr>
        <tr><td><strong>Gizi, Nyeri &amp; Jatuh</strong></td><td>Gizi: IMT {{ $sg['imt'] ?? '-' }} ({{ $sg['hasil'] ?? '-' }}) | Nyeri: {{ $ny['nyeri'] ?? 'Tidak' }} {{ ($ny['nyeri'] ?? '') === 'Ya' ? '(Skala ' . ($ny['skala'] ?? '-') . ')' : '' }} | Risiko Jatuh: {{ $rj['kesimpulan'] ?? '-' }}</td></tr>
        <tr><td><strong>Psikososial &amp; Spiritual</strong></td><td>Psikologis: {{ implode(', ', $ps['psikologis'] ?? []) ?: '-' }} | Pembiayaan: {{ $ps['pembiayaan'] ?? '-' }} | Agama: {{ $ps['agama'] ?? '-' }} | Budaya: {{ $ps['budaya'] ?? '-' }}</td></tr>
        <tr><td><strong>Masalah Keperawatan</strong></td><td>{{ implode(', ', $mk) ?: '-' }}</td></tr>
        <tr>
            <td><strong>Implementasi</strong></td>
            <td>
                @foreach ($implementasiOptions as $key => $label)
                    @if (!empty($imp[$key]['checked']))
                        <div>v [{{ $imp[$key]['jam'] ?? '--:--' }}] {{ $label }} {{ !empty($imp[$key]['keterangan']) ? '(' . $imp[$key]['keterangan'] . ')' : '' }}</div>
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td><strong>Tindakan Kolaborasi</strong></td>
            <td>
                @foreach ($obatKep as $o)
                    <div>Obat [{{ $o['jam'] ?? '-' }}]: {{ $o['nama_obat'] ?? '-' }} ({{ $o['dosis'] ?? '-' }} {{ $o['rute'] ?? '' }})</div>
                @endforeach
                Tindakan [{{ $tkt['jam'] ?? '-' }}]: {{ implode(', ', $tkt['items'] ?? []) ?: '-' }}
            </td>
        </tr>
        <tr>
            <td><strong>Kondisi Pindah / Pulang</strong></td>
            <td>
                Tanggal/Jam: {{ $kp['tanggal'] ?? '-' }} {{ $kp['jam'] ?? '' }} | Ranap: {{ $kp['ranap_ruang'] ?? '-' }} | Dirujuk: {{ $kp['dirujuk_rs'] ?? '-' }} | Transportasi: {{ $kp['transportasi_pulang'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:right; padding-top:8px;">
                Perawat IGD<br><br><br>( {{ $asesmenKep?->perawat_igd ?? '....................' }} )
            </td>
        </tr>
    </table>

    {{-- ===================================================================== --}}
    {{-- 4. OBSERVASI IGD (RM6-IGD)                                            --}}
    {{-- ===================================================================== --}}
    <div class="page-break"></div>
    @php
        $obsGender = strtoupper((string) ($kunjungan->pasien?->gender ?? $kunjungan->gender ?? ''));
        $obsIsL = str_starts_with($obsGender, 'L');
        $obsIsP = str_starts_with($obsGender, 'P');
        $obsTglMasuk = $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y') : '-';
        $obsJamMasuk = $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('H:i') : '-';
        $obsList = $observasis ?? collect();
    @endphp
    <div class="rm-badge">RM6-IGD</div>
    {!! $kopHtml() !!}
    <table class="form-table">
        <tr><td colspan="2" class="section-title">FORMULIR OBSERVASI INSTALASI GAWAT DARURAT</td></tr>
        <tr>
            <td width="55%">
                <strong>Jenis kelamin :</strong>
                <span style="{{ $obsIsL ? 'font-weight:bold; text-decoration:underline;' : '' }}">L</span> /
                <span style="{{ $obsIsP ? 'font-weight:bold; text-decoration:underline;' : '' }}">P</span><br>
                <strong>Tgl masuk :</strong> {{ $obsTglMasuk }} &nbsp;&nbsp; <strong>Jam :</strong> {{ $obsJamMasuk }} wib
            </td>
            <td width="45%">
                <strong>Dokter DPJP :</strong> {{ $kunjungan->dokters?->nama ?? '-' }}
            </td>
        </tr>
    </table>
    <table class="form-table" style="font-size: 7.5px;">
        <thead>
            <tr style="background-color: #f4f6f9; text-align: center;">
                <th rowspan="2" style="width: 10%;">Tgl / Jam</th>
                <th colspan="4" style="width: 22%;">TANDA - TANDA VITAL</th>
                <th rowspan="2" style="width: 10%;">Keadaan Umum</th>
                <th rowspan="2" style="width: 7%;">GCS</th>
                <th rowspan="2" style="width: 16%;">Tindakan</th>
                <th rowspan="2" style="width: 12%;">Lateralisasi (Refleks Cahaya)</th>
                <th rowspan="2" style="width: 13%;">Keterangan</th>
                <th rowspan="2" style="width: 10%;">TTD dan Nama</th>
            </tr>
            <tr style="background-color: #f4f6f9; text-align: center;">
                <th>Tensi</th>
                <th>Nadi</th>
                <th>Suhu</th>
                <th>Pernafasan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($obsList as $obsRow)
                <tr>
                    <td style="text-align: center;">
                        {{ $obsRow->waktu_observasi ? $obsRow->waktu_observasi->format('d-m-Y H:i') : '-' }}
                    </td>
                    <td style="text-align: center;">{{ $obsRow->tensi ?? '' }}</td>
                    <td style="text-align: center;">{{ $obsRow->nadi ?? '' }}</td>
                    <td style="text-align: center;">{{ $obsRow->suhu ?? '' }}</td>
                    <td style="text-align: center;">{{ $obsRow->pernafasan ?? '' }}</td>
                    <td>{{ $obsRow->keadaan_umum ?? '' }}</td>
                    <td style="text-align: center;">{{ $obsRow->gcs ?? '' }}</td>
                    <td>{!! $obsRow->tindakan ? nl2br(e($obsRow->tindakan)) : '' !!}</td>
                    <td>{{ $obsRow->lateralisasi ?? '' }}</td>
                    <td>{!! $obsRow->keterangan ? nl2br(e($obsRow->keterangan)) : '' !!}</td>
                    <td style="text-align: center;">{{ $obsRow->ttd_nama ?? '' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center;">Belum ada catatan observasi IGD.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ===================================================================== --}}
    {{-- 5. DISCHARGE PLANNING (RM7-IGD)                                       --}}
    {{-- ===================================================================== --}}
    <div class="page-break"></div>
    @php
        $obatDp = $discharge?->obat_pulang ?? [];
        $tglTtdDp = $discharge?->tanggal_ttd ? $discharge->tanggal_ttd->translatedFormat('d F Y') : '................ 20....';
    @endphp
    <div class="rm-badge">RM7-IGD</div>
    {!! $kopHtml() !!}
    <table class="form-table">
        <tr><td colspan="2" class="section-title">LEMBAR DISCHARGE PLANNING</td></tr>
        <tr>
            <td width="50%"><strong>Tanggal Masuk :</strong> {{ $discharge?->tgl_masuk ? $discharge->tgl_masuk->format('d-m-Y') : '-' }}</td>
            <td width="50%"><strong>Tanggal Keluar :</strong> {{ $discharge?->tgl_keluar ? $discharge->tgl_keluar->format('d-m-Y') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Diagnosa Masuk :</strong> {{ $discharge?->diagnosa_masuk ?? '-' }}</td>
            <td><strong>Diagnosa Keluar :</strong> {{ $discharge?->diagnosa_keluar ?? '-' }}</td>
        </tr>
        <tr><td colspan="2"><strong>Dipulangkan dari klinik dalam keadaan :</strong> {{ $discharge?->keadaan_pulang ?? '-' }}</td></tr>
        <tr><td colspan="2"><strong>1. Kontrol :</strong> Tanggal {{ $discharge?->kontrol_tanggal ? $discharge->kontrol_tanggal->format('d-m-Y') : '-' }} | Waktu {{ $discharge?->kontrol_waktu ?? '-' }}</td></tr>
        <tr><td colspan="2"><strong>2. Lanjutan perawatan di rumah :</strong> {!! nl2br(e($discharge?->lanjutan_perawatan ?? '-')) !!}</td></tr>
        <tr><td colspan="2"><strong>3. Aturan diet / nutrisi :</strong> {!! nl2br(e($discharge?->aturan_diet ?? '-')) !!}</td></tr>
        <tr>
            <td colspan="2">
                <strong>4. Obat-obatan yang masih diminum :</strong>
                <table class="form-table" style="margin-top:3px; margin-bottom:0;">
                    <thead><tr><th>Nama Obat</th><th>Dosis</th><th>Efek Samping</th></tr></thead>
                    <tbody>
                        @forelse ($obatDp as $row)
                            <tr><td>{{ $row['nama_obat'] ?? '-' }}</td><td>{{ $row['dosis'] ?? '-' }}</td><td>{{ $row['efek_samping'] ?? '-' }}</td></tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center;">-</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </td>
        </tr>
        <tr><td colspan="2"><strong>5. Hasil Lab :</strong> {!! nl2br(e($discharge?->hasil_lab ?? '-')) !!}</td></tr>
        <tr><td colspan="2"><strong>Lain-lain (Surat Keterangan Istirahat) :</strong> {!! nl2br(e($discharge?->lain_lain ?? '-')) !!}</td></tr>
    </table>
    <table class="no-border" style="width:100%; margin-top:8px;">
        <tr>
            <td width="33%" style="text-align:center;">Pasien / Keluarga<br><br><br>( {{ $discharge?->pasien_keluarga ?: '....................' }} )</td>
            <td width="33%" style="text-align:center;">Mengetahui Dokter<br><br><br>( {{ $discharge?->dokter ?: '....................' }} )</td>
            <td width="34%" style="text-align:center;">Cirebon, {{ $tglTtdDp }}<br>Perawat<br><br><br>( {{ $discharge?->perawat ?: '....................' }} )</td>
        </tr>
    </table>

    {{-- ===================================================================== --}}
    {{-- 5. RESUME MEDIS IGD (RM8-IGD)                                         --}}
    {{-- ===================================================================== --}}
    <div class="page-break"></div>
    @php
        $tglTtdRm = $resume?->tanggal_ttd ? $resume->tanggal_ttd->translatedFormat('d F Y') : '................ 20....';
        $icd10Items = $resume?->kode_icd_x ? array_filter(array_map('trim', explode(';', $resume->kode_icd_x))) : [];
        $icd9Items = $resume?->kode_icd_9_cm ? array_filter(array_map('trim', explode(';', $resume->kode_icd_9_cm))) : [];
    @endphp
    <div class="rm-badge">RM8-IGD</div>
    {!! $kopHtml() !!}
    <div style="border: 1px solid #000; padding: 8px 12px;">
        <div style="text-align: center; font-weight: bold; font-size: 11px; margin-bottom: 10px;">RESUME MEDIS RAWAT JALAN</div>
        <table class="no-border" style="width: 100%;">
            <tr><td width="24%">Tanggal pemeriksaan</td><td width="3%">:</td><td>{{ $resume?->tgl_pemeriksaan ? $resume->tgl_pemeriksaan->format('d-m-Y') : '-' }}</td></tr>
            <tr><td>Anamnesa</td><td>:</td><td>{!! nl2br(e($resume?->anamnesa ?? '-')) !!}</td></tr>
            <tr><td>Pemeriksaan Fisik</td><td>:</td><td>{!! nl2br(e($resume?->pemeriksaan_fisik ?? '-')) !!}</td></tr>
            <tr><td>Diagnosa</td><td>:</td><td>{!! nl2br(e($resume?->diagnosa ?? '-')) !!}</td></tr>
            <tr>
                <td>Kode ICD 10</td><td>:</td>
                <td>@forelse ($icd10Items as $item) <div>{{ $item }}</div> @empty - @endforelse</td>
            </tr>
            <tr>
                <td>Kode ICD 9 CM</td><td>:</td>
                <td>@forelse ($icd9Items as $item) <div>{{ $item }}</div> @empty - @endforelse</td>
            </tr>
            <tr><td>Therapie Masuk</td><td>:</td><td>{!! nl2br(e($resume?->therapie_masuk ?? '-')) !!}</td></tr>
            <tr><td>Tanggal Masuk</td><td>:</td><td>{{ $resume?->tgl_masuk ? $resume->tgl_masuk->format('d-m-Y') : '-' }}</td></tr>
            <tr><td>Keterangan</td><td>:</td><td>{!! nl2br(e($resume?->keterangan ?? '-')) !!}</td></tr>
        </table>
        <table class="no-border" style="width: 100%; margin-top: 16px;">
            <tr>
                <td width="55%"></td>
                <td width="45%" style="text-align: center;">
                    Cirebon, {{ $tglTtdRm }}<br>Dokter Yang Memeriksa<br><br><br><br>
                    ( {{ $resume?->dokter ?: '....................' }} )
                </td>
            </tr>
        </table>
    </div>
@endsection
