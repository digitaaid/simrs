@extends('print.pdf_layout')
@section('title', 'Asesmen Keperawatan IGD (' . ($kunjungan->kode ?? '-') . ')')

@section('content')
    <style>
        @page { margin: 12px 16px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 8.5px; color: #000; }
        table.form-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        table.form-table td, table.form-table th { border: 1px solid #000; padding: 3px 5px; vertical-align: top; }
        .section-title { background-color: #e9ecef; text-align: center; font-weight: bold; font-size: 9.5px; }
        .chk { display: inline-block; width: 8px; height: 8px; border: 1px solid #000; text-align: center; line-height: 8px; font-size: 7.5px; margin-right: 2px; font-weight: bold; }
        .page-break { page-break-before: always; }
        .no-border td { border: none !important; padding: 1px 3px !important; }
    </style>

    @php
        $hk = $asesmen?->header_kedatangan ?? [];
        $rp = $asesmen?->riwayat_penyakit ?? [];
        $pf = $asesmen?->pengkajian_fisik ?? [];
        $doa = $asesmen?->doa ?? [];
        $sg = $asesmen?->skrining_gizi ?? [];
        $ny = $asesmen?->asesmen_nyeri ?? [];
        $rj = $asesmen?->risiko_jatuh ?? [];
        $ak = $asesmen?->asesmen_anak ?? [];
        $ps = $asesmen?->psikososial_spiritual ?? [];
        $fg = $asesmen?->asesmen_fungsional ?? [];
        $ed = $asesmen?->edukasi ?? [];
        $mk = $asesmen?->masalah_keperawatan ?? [];
        $imp = $asesmen?->implementasi_keperawatan ?? [];
        $obat = $asesmen?->tindakan_kolaborasi_obat ?? [];
        $tkt = $asesmen?->tindakan_kolaborasi_tindakan ?? [];
        $kp = $asesmen?->kondisi_pulang ?? [];
    @endphp

    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 4px;">
        <tr>
            <td width="8%" class="text-center" style="vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKarcisPath() }}" style="height: 36px;">
            </td>
            <td width="47%" style="vertical-align: middle;">
                <b style="font-size: 10px;">{{ strtoupper(env('APP_NAME_LONG', 'KLINIK UTAMA KITA SEHAT')) }}</b><br>
                Jl. Raya Merdeka Utama Ciledug Desa Ciledug Kulon,<br>
                Kec. Ciledug, Kabupaten Cirebon, Jawa Barat 45682<br>
                www.klinikkitasehat.com - 0812-2087-7566 (Whatsapp)
            </td>
            <td width="45%" style="vertical-align: top;">
                <table class="table-borderless" style="width: 100%; font-size: 8px;">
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
    <table class="form-table">
        <tr>
            <td colspan="2" class="section-title">ASESMEN AWAL KEPERAWATAN PASIEN GAWAT DARURAT</td>
        </tr>
        <tr>
            <td style="width: 50%;">
                <strong>Tanggal Masuk:</strong> {{ $asesmen?->tgl_masuk ? $asesmen->tgl_masuk->format('d-m-Y') : '-' }}
            </td>
            <td style="width: 50%;">
                <strong>Jam Asesmen:</strong> {{ $asesmen?->jam_asesmen ? $asesmen->jam_asesmen->format('H:i') : '-' }} WIB
            </td>
        </tr>
        <tr>
            <td><strong>1. Informasi didapat dari</strong></td>
            <td>{{ implode(', ', $hk['informasi_dari'] ?? []) ?: '-' }}
                @if (!empty($hk['nama_pengantar'])) (Nama: {{ $hk['nama_pengantar'] }}, Hub: {{ $hk['hubungan'] ?? '-' }}) @endif
            </td>
        </tr>
        <tr>
            <td><strong>2. Transportasi ke IGD</strong></td>
            <td>{{ implode(', ', $hk['transportasi'] ?? []) ?: '-' }} {{ !empty($hk['transportasi_lain']) ? '(' . $hk['transportasi_lain'] . ')' : '' }}</td>
        </tr>
        <tr>
            <td><strong>3. Cara Masuk</strong></td>
            <td>{{ implode(', ', $hk['cara_masuk'] ?? []) ?: '-' }} {{ !empty($hk['cara_masuk_bantuan']) ? '(' . $hk['cara_masuk_bantuan'] . ')' : '' }}</td>
        </tr>
        <tr>
            <td><strong>4. Asal Masuk &amp; 5. Status Pasien</strong></td>
            <td>Asal: {{ $hk['asal_masuk'] ?? '-' }} {{ !empty($hk['rujukan_dari']) ? '(' . $hk['rujukan_dari'] . ')' : '' }} | Status: {{ $hk['status_pasien'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="2" class="section-title">RIWAYAT PENYAKIT</td>
        </tr>
        <tr>
            <td><strong>Penyakit Sekarang</strong></td>
            <td>{{ $rp['penyakit_sekarang'] ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Penyakit Dahulu</strong></td>
            <td>{{ $rp['penyakit_dahulu'] ?? '-' }} {{ !empty($rp['penyakit_dahulu_ket']) ? ': ' . $rp['penyakit_dahulu_ket'] : '' }} | Dokter: {{ $rp['dokter_merawat'] ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Riwayat Alergi</strong></td>
            <td>{{ $rp['alergi'] ?? '-' }} {{ !empty($rp['alergi_ket']) ? ': ' . $rp['alergi_ket'] : '' }}</td>
        </tr>
        <tr>
            <td><strong>Riwayat Pengobatan Sebelumnya</strong></td>
            <td>{{ $rp['pengobatan_sebelumnya'] ?? '-' }} {{ !empty($rp['pengobatan_ket']) ? ': ' . $rp['pengobatan_ket'] : '' }}</td>
        </tr>
        <tr>
            <td colspan="2" class="section-title">PENGKAJIAN FISIK</td>
        </tr>
        <tr>
            <td colspan="2">
                <strong>A. Keadaan Umum:</strong>
                TD: {{ $pf['td'] ?? '-' }} mmHg | Nadi: {{ $pf['nadi'] ?? '-' }} x/mnt | RR: {{ $pf['rr'] ?? '-' }} x/mnt | Suhu: {{ $pf['suhu'] ?? '-' }} &deg;C | SpO2: {{ $pf['spo2'] ?? '-' }} %
                <br><strong>Airway:</strong> {{ implode(', ', $pf['airway'] ?? []) ?: '-' }}
                <br><strong>Breathing:</strong> Pengembangan {{ $pf['pengembangan_paru'] ?? '-' }} | Pola: {{ implode(', ', $pf['pola_napas'] ?? []) ?: '-' }} | Suara: {{ implode(', ', $pf['suara_napas'] ?? []) ?: '-' }} | Krepitasi: {{ $pf['krepitasi'] ?? '-' }} {{ $pf['krepitasi_ket'] ?? '' }}
                <br><strong>Circulation:</strong> Irama {{ $pf['irama_nadi'] ?? '-' }}, Denyut {{ $pf['denyut_nadi'] ?? '-' }}, Akral {{ $pf['akral'] ?? '-' }}, Mukosa {{ $pf['kulit_mukosa'] ?? '-' }}, Warna {{ $pf['warna_kulit'] ?? '-' }}, Turgor {{ $pf['turgor_kulit'] ?? '-' }}, Kapiler {{ $pf['pengisian_kapiler'] ?? '-' }}, Edema {{ $pf['edema'] ?? '-' }} {{ implode(', ', $pf['edema_lokasi'] ?? []) }}, Bunyi Dada: {{ implode(', ', $pf['bunyi_dada'] ?? []) ?: '-' }}
                <br><strong>Disability:</strong> Kesadaran {{ $pf['kesadaran'] ?? '-' }}, GCS {{ $pf['gcs_total'] ?? '' }} (E{{ $pf['gcs_e'] ?? '-' }} M{{ $pf['gcs_m'] ?? '-' }} V{{ $pf['gcs_v'] ?? '-' }}), Reflek Cahaya {{ $pf['reflek_cahaya'] ?? '-' }}, Pupil {{ $pf['pupil'] ?? '-' }} ({{ $pf['pupil_ukuran'] ?? '-' }}), Kejang: {{ $pf['kejang'] ?? '-' }}, Hemiparese: {{ $pf['hemiparese'] ?? '-' }}, Plegi: {{ $pf['plegi'] ?? '-' }}
                <br><strong>Exposure &amp; Abdomen:</strong> Jejas: {{ $pf['jejas'] ?? '-' }} {{ $pf['jejas_di'] ?? '' }} | Fraktur: {{ $pf['fraktur'] ?? '-' }} {{ $pf['fraktur_di'] ?? '' }} | Luka: {{ $pf['luka'] ?? '-' }} {{ $pf['luka_di'] ?? '' }} | Abdomen: {{ implode(', ', $pf['abdomen'] ?? []) ?: '-' }} | Bising Usus: {{ $pf['bising_usus'] ?? '-' }} x/mnt | BAB: {{ implode(', ', $pf['bab'] ?? []) ?: '-' }} | BAK: {{ implode(', ', $pf['bak'] ?? []) ?: '-' }}
            </td>
        </tr>
        <tr>
            <td><strong>Death On Arrival (DOA)</strong></td>
            <td>{{ implode(', ', $doa['tanda_kehidupan'] ?? []) ?: '-' }} | Jam Kematian: {{ $doa['jam_kematian'] ?? '-' }} WIB</td>
        </tr>
        <tr>
            <td><strong>Skrining Gizi</strong></td>
            <td>BB: {{ $sg['bb'] ?? '-' }} kg | TB: {{ $sg['tb'] ?? '-' }} cm | IMT: {{ $sg['imt'] ?? '-' }} | Hasil: {{ $sg['hasil'] ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Asesmen Nyeri</strong></td>
            <td>Nyeri: {{ $ny['nyeri'] ?? 'Tidak' }}
                @if (($ny['nyeri'] ?? '') === 'Ya')
                    | Onset: {{ $ny['onset_kapan'] ?? '-' }} ({{ $ny['onset_sifat'] ?? '-' }}) | Lokasi: {{ $ny['lokasi'] ?? '-' }} | Skala: {{ $ny['skala'] ?? '-' }}
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>Penilaian Risiko Jatuh</strong></td>
            <td>Kesimpulan: <strong>{{ $rj['kesimpulan'] ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td><strong>Psikososial, Spiritual &amp; Budaya</strong></td>
            <td>Psikologis: {{ implode(', ', $ps['psikologis'] ?? []) ?: '-' }} | Nikah: {{ $ps['pernikahan'] ?? '-' }} | Pekerjaan: {{ $ps['pekerjaan'] ?? '-' }} | Pembiayaan: {{ $ps['pembiayaan'] ?? '-' }} | Agama: {{ $ps['agama'] ?? '-' }} | Budaya: {{ $ps['budaya'] ?? '-' }}</td>
        </tr>
    </table>

    <div class="page-break"></div>
    <table class="form-table">
        <tr>
            <td colspan="2" class="section-title">MASALAH &amp; IMPLEMENTASI KEPERAWATAN</td>
        </tr>
        <tr>
            <td style="width: 24%;"><strong>Masalah Keperawatan</strong></td>
            <td>{{ implode(', ', $mk) ?: '-' }}</td>
        </tr>
        <tr>
            <td><strong>Implementasi Keperawatan</strong></td>
            <td>
                @forelse ($implementasiOptions as $key => $label)
                    @if (!empty($imp[$key]['checked']))
                        <div>&radic; [{{ $imp[$key]['jam'] ?? '--:--' }}] {{ $label }} {{ !empty($imp[$key]['keterangan']) ? '(' . $imp[$key]['keterangan'] . ')' : '' }}</div>
                    @endif
                @empty
                    -
                @endforelse
            </td>
        </tr>
        <tr>
            <td colspan="2" class="section-title">TINDAKAN KOLABORASI</td>
        </tr>
        <tr>
            <td colspan="2">
                @if (!empty($obat))
                    <table class="form-table" style="margin-bottom: 4px;">
                        <thead>
                            <tr>
                                <th>Jam</th><th>Nama Obat / Infus</th><th>Dosis</th><th>Rute</th><th>Diperiksa</th><th>Diberikan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($obat as $row)
                                <tr>
                                    <td>{{ $row['jam'] ?? '-' }}</td>
                                    <td>{{ $row['nama_obat'] ?? '-' }}</td>
                                    <td>{{ $row['dosis'] ?? '-' }}</td>
                                    <td>{{ $row['rute'] ?? '-' }}</td>
                                    <td>{{ $row['diperiksa_oleh'] ?? '-' }}</td>
                                    <td>{{ $row['diberikan_oleh'] ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
                <strong>Tindakan [{{ $tkt['jam'] ?? '--:--' }}]:</strong> {{ implode(', ', $tkt['items'] ?? []) ?: '-' }}
                {{ !empty($tkt['keterangan']) ? ' | Ket: ' . $tkt['keterangan'] : '' }}
                {{ !empty($tkt['petugas']) ? ' | Petugas: ' . $tkt['petugas'] : '' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" class="section-title">KONDISI PASIEN SAAT PINDAH / PULANG DARI IGD</td>
        </tr>
        <tr>
            <td colspan="2">
                <strong>Tanggal/Jam:</strong> {{ $kp['tanggal'] ?? '-' }} {{ $kp['jam'] ?? '' }} |
                <strong>GCS:</strong> E{{ $kp['gcs_e'] ?? '-' }} V{{ $kp['gcs_v'] ?? '-' }} M{{ $kp['gcs_m'] ?? '-' }} |
                <strong>TD:</strong> {{ $kp['td'] ?? '-' }} mmHg | <strong>Suhu:</strong> {{ $kp['suhu'] ?? '-' }} &deg;C |
                <strong>Nadi:</strong> {{ $kp['nadi'] ?? '-' }} ({{ $kp['nadi_irama'] ?? '-' }}) | <strong>RR:</strong> {{ $kp['rr'] ?? '-' }} | <strong>SpO2:</strong> {{ $kp['spo2'] ?? '-' }}%
                <br><strong>Rawat Inap Ruang:</strong> {{ $kp['ranap_ruang'] ?? '-' }} (Penerima: {{ $kp['petugas_menerima'] ?? '-' }})
                <br><strong>Tindakan Lanjutan:</strong> {{ implode(', ', $kp['tindakan_lanjutan'] ?? []) ?: '-' }} | <strong>Dirujuk RS:</strong> {{ $kp['dirujuk_rs'] ?? '-' }}
                <br><strong>Dipulangkan Pkl:</strong> {{ $kp['pulang_pukul'] ?? '-' }} | <strong>Meninggal Pkl:</strong> {{ $kp['meninggal_pukul'] ?? '-' }} | <strong>Transportasi:</strong> {{ $kp['transportasi_pulang'] ?? '-' }}
                <br><strong>Follow Up:</strong> {{ $kp['follow_up'] ?? '-' }} {{ $kp['follow_up_tanggal'] ?? '' }} | <strong>Hasil:</strong> {{ $kp['follow_up_hasil'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right; padding-top: 10px;">
                <div>Nama / Tanda tangan Perawat :</div>
                <br><br>
                <div>( {{ $asesmen?->perawat_igd ?? '..............................' }} )</div>
            </td>
        </tr>
    </table>
@endsection
