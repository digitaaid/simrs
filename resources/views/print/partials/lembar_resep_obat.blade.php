<table class="table table-sm table-bordered" style="font-size: 9px;">
    <tr>
        <td width="10%" class="text-center" style="vertical-align: top;">
            <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 30px;">
        </td>
        <td width="50%" style="vertical-align: top;">
            <b>{{ \App\Models\Pengaturan::current()->namaKop() }}</b><br>
            {!! \App\Models\Pengaturan::current()->kopAlamatHtml() !!}<br>
            {{ \App\Models\Pengaturan::current()->kontakKop() }}
        </td>
        <td width="40%" style="vertical-align: top;">
            <table class="table-borderless">
                <tr>
                    <td>No RM</td>
                    <td>:</td>
                    <td><b>{{ $kunjungan->norm ?? '-' }}</b></td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td><b>{{ $kunjungan->nama ?? '-' }}</b></td>
                </tr>
                <tr>
                    <td>Tgl Lahir</td>
                    <td>:</td>
                    <td>
                        <b>
                            {{ \Carbon\Carbon::parse($kunjungan->tgl_lahir)->format('d F Y') }}
                            ({{ \Carbon\Carbon::parse($kunjungan->tgl_lahir)->age }} tahun)
                        </b>
                    </td>
                </tr>
                <tr>
                    <td>Sex</td>
                    <td>:</td>
                    <td>
                        <b>
                            @if ($kunjungan)
                                @if ($kunjungan->gender == 'P')
                                    Perempuan
                                @else
                                    Laki-laki
                                @endif
                            @endif
                        </b>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr class="text-center" style="background: yellow">
        <td colspan="3">
            <b>RESEP OBAT</b>
        </td>
    </tr>
    <tr>
        <td class="text-center">
            <img src="{{ $urlResep ?? $url }}" width="40px">
        </td>
        <td>
            <table class="table-borderless">
                <tr>
                    <td>Tanggal Masuk</td>
                    <td>:</td>
                    <td><b>
                            {{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d F Y H:i') : '-' }}
                        </b></td>
                </tr>
                <tr>
                    <td>Unit / Ruangan</td>
                    <td>:</td>
                    <td><b>{{ $kunjungan->units->nama ?? '-' }}</b></td>
                </tr>
                <tr>
                    <td>Dokter</td>
                    <td>:</td>
                    <td><b>{{ $kunjungan->dokters->nama ?? '-' }}</b></td>
                </tr>
            </table>
        </td>
        <td>
            <table class="table-borderless">
                <tr>
                    <td>Jenis Pelayanan</td>
                    <td>:</td>
                    <td><b>
                            @switch($kunjungan->jeniskunjungan)
                                @case(1)
                                    Rawat Jalan (FKTP)
                                @break

                                @case(2)
                                    Rawat Jalan (Umum)
                                @break

                                @case(3)
                                    Rawat Jalan (Kontrol)
                                @break

                                @case(4)
                                    Rawat Jalan (RS)
                                @break

                                @case(5)
                                    IGD
                                @break

                                @case(6)
                                    Rawat Inap
                                @break

                                @default
                            @endswitch
                        </b></td>
                </tr>
                <tr>
                    <td>Penjamin</td>
                    <td>:</td>
                    <td>
                        <b>
                            {{ $kunjungan->jaminans?->nama }}
                        </b>
                    </td>
                </tr>
                <tr>
                    <td>No. SEP</td>
                    <td>:</td>
                    <td><b>{{ $kunjungan->sep ?? '-' }}</b></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <table class="table-borderless">
                <tr>
                    <td>Alamat Pasien</td>
                    <td>:</td>
                    <td><b>{{ $kunjungan->pasien->alamat ?? '-' }}</b>
                        @if ($kunjungan->pasien)
                            <b>{{ $kunjungan->pasien->kabupaten ?? '' }}</b>
                            <b>{{ $kunjungan->pasien->kecamatan ?? '' }}</b>
                            <b>{{ $kunjungan->pasien->desa ?? '' }}</b>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Riwayat Alergi</td>
                    <td>:</td>
                    <td><b>{{ $antrian?->asesmenrajal?->riwayat_alergi ?? $kunjungan?->asesmenrajal?->riwayat_alergi ?? $kunjungan?->asesmenigd?->alergi_keterangan ?? '-' }}</b></td>
                </tr>
                <tr>
                    <td>Riwayat Penyakit</td>
                    <td>:</td>
                    <td><b>{{ $antrian?->asesmenrajal?->riwayat_penyakit ?? $kunjungan?->asesmenrajal?->riwayat_penyakit ?? $kunjungan?->asesmenigd?->riwayat_penyakit ?? '-' }}</b></td>
                </tr>
                <tr>
                    <td>BB / TB</td>
                    <td>:</td>
                    <td><b>{{ $resepobat?->berat_badan ?? $resepDokter?->berat_badan ?? $antrian?->asesmenrajal?->berat_badan ?? $kunjungan?->asesmenrajal?->berat_badan ?? '-' }} kg /
                            {{ $resepobat?->tinggi_badan ?? $resepDokter?->tinggi_badan ?? $antrian?->asesmenrajal?->tinggi_badan ?? $kunjungan?->asesmenrajal?->tinggi_badan ?? '-' }} cm</b></td>
                </tr>
            </table>
            <br>
            <b>NO. RESEP: {{ $resepDokter?->kode ?? $resepFarmasi?->kode ?? $kunjungan->kode }}</b>
            ({{ $resepDokter?->jenis_resep ?? $resepFarmasi?->jenis_resep ?? 'Non Racikan' }})
            @if (($resepobat?->iterasi_ke ?? 0) > 0)
                <b>— ITERASI KE-{{ $resepobat->iterasi_ke }} DARI {{ $resepobat->iterasi }} (Ref: {{ $resepobat->parent_kode_resep }})</b>
            @elseif (($resepobat?->iterasi ?? 0) > 0)
                <b>— ITER {{ $resepobat->iterasi }}x</b>
            @endif

            <div style="font-size: 9.5px; padding: 6px 2px;">
                @forelse ($resepobatdetails ?? collect() as $item)
                    <b>R/ {{ $item->nama }}</b> ({{ $item->jumlah }}) {{ $item->frekuensi }} {{ $item->waktu }}
                    {{ $item->keterangan }}
                    @if (!empty($item->is_racikan))
                        <i>[{{ $item->kelompok_racikan ?: 'R1' }}: {{ $item->nama_racikan }} - {{ $item->bentuk_racikan }} {{ $item->jumlah_racikan }} bks]</i>
                    @endif
                    <br>
                @empty
                    <i style="color: #666;">Tidak ada item obat.</i><br>
                @endforelse
                @if (!empty($resepDokter?->catatan_resep) && !empty($hanyaResepDokter))
                    <small><b>Catatan:</b> {{ $resepDokter->catatan_resep }}</small><br>
                @elseif (!empty($resepFarmasi?->catatan_pio) && empty($hanyaResepDokter))
                    <small><b>Catatan:</b> {{ $resepFarmasi->catatan_pio }}</small><br>
                @endif
            </div>
        </td>
        <td>
            @php
                $adm = ($pengkajian ?? [])['administrasi'] ?? [];
                $far = ($pengkajian ?? [])['farmasetik'] ?? [];
                $kli = ($pengkajian ?? [])['klinis'] ?? [];
                $chk = fn ($arr, $key) => (!array_key_exists($key, $arr) || !empty($arr[$key]));
            @endphp
            <table class="table table-xs table-bordered" style="font-size: 8px">
                <tr>
                    <th>A. Telaah Administrasi</th>
                    <th class="text-center">Ya</th>
                    <th class="text-center">Tidak</th>
                </tr>
                <tr>
                    <td>1. Nama Pasien</td>
                    <td class="text-center">{{ $chk($adm, 'nama_pasien') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($adm, 'nama_pasien') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>2. Umur Pasien</td>
                    <td class="text-center">{{ $chk($adm, 'umur_pasien') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($adm, 'umur_pasien') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>3. Jenis Kelamin &amp; BB/TB</td>
                    <td class="text-center">{{ $chk($adm, 'gender_bb_tb') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($adm, 'gender_bb_tb') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>4. Paraf &amp; Nama Dokter</td>
                    <td class="text-center">{{ $chk($adm, 'paraf_dokter') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($adm, 'paraf_dokter') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>5. Tanggal Resep</td>
                    <td class="text-center">{{ $chk($adm, 'tgl_resep') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($adm, 'tgl_resep') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>6. Asal Ruangan / Klinik</td>
                    <td class="text-center">{{ $chk($adm, 'asal_ruangan') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($adm, 'asal_ruangan') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <th>B. Telaah Farmasetik</th>
                    <th class="text-center">Ya</th>
                    <th class="text-center">Tidak</th>
                </tr>
                <tr>
                    <td>1. Nama, Bentuk, Kekuatan Sediaan</td>
                    <td class="text-center">{{ $chk($far, 'nama_bentuk_kekuatan') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($far, 'nama_bentuk_kekuatan') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>2. Dosis &amp; Jumlah Obat</td>
                    <td class="text-center">{{ $chk($far, 'dosis_jumlah') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($far, 'dosis_jumlah') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>3. Aturan &amp; Cara Penggunaan</td>
                    <td class="text-center">{{ $chk($far, 'aturan_cara') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($far, 'aturan_cara') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <th>C. Telaah Klinis</th>
                    <th class="text-center">Ya</th>
                    <th class="text-center">Tidak</th>
                </tr>
                <tr>
                    <td>1. Indikasi, Dosis, Waktu, Durasi Penggunaan</td>
                    <td class="text-center">{{ $chk($kli, 'indikasi_dosis_waktu') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($kli, 'indikasi_dosis_waktu') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>2. Duplikasi Pengobatan</td>
                    <td class="text-center">{{ $chk($kli, 'duplikasi') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($kli, 'duplikasi') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>3. Alergi &amp; ROTD</td>
                    <td class="text-center">{{ $chk($kli, 'alergi_rotd') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($kli, 'alergi_rotd') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>4. Kontraindikasi</td>
                    <td class="text-center">{{ $chk($kli, 'kontraindikasi') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($kli, 'kontraindikasi') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>5. Interaksi Obat</td>
                    <td class="text-center">{{ $chk($kli, 'interaksi_obat') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($kli, 'interaksi_obat') ? 'V' : '' }}</td>
                </tr>
                <tr>
                    <td>6. Kesesuaian Resep dengan Formularium</td>
                    <td class="text-center">{{ $chk($kli, 'formularium') ? 'V' : '' }}</td>
                    <td class="text-center">{{ !$chk($kli, 'formularium') ? 'V' : '' }}</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="3">
            <table class="table table-borderless" style="font-size: 8px">
                <tr class="text-center">
                    <td>
                        <b>Apoteker / Petugas Farmasi</b><br>
                        <img src="{{ $ttdpetugas }}" width="70px"><br>
                        {{ $namaPetugas ?? $antrian?->pic4?->name ?? '-' }}
                    </td>
                    <td>
                        <b>Menerima Obat Beserta Informasi (PIO)</b> <br>
                        <img src="{{ $ttdpasien }}" width="70px"><br>
                        ({{ $penerimaObat ?? ($resepobat?->penerima_obat ?: ($kunjungan->nama ?? 'Pasien/Keluarga')) }})
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
