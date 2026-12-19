@extends('print.pdf_layout')
@section('title', 'Resep Penjualan Obat ' . $resep->nama)

@section('content')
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
                        <td><b>{{ $resep->norm ?? '-' }}</b></td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td><b>{{ $resep->nama ?? '-' }}</b></td>
                    </tr>
                    <tr>
                        <td>Tgl Lahir</td>
                        <td>:</td>
                        <td>
                            <b>
                                {{ \Carbon\Carbon::parse($resep->tgl_lahir)->format('d F Y') }}
                                ({{ \Carbon\Carbon::parse($resep->tgl_lahir)->age }} tahun)
                            </b>
                        </td>
                    </tr>
                    <tr>
                        <td>Sex</td>
                        <td>:</td>
                        <td>
                            <b>
                                @if ($resep)
                                    @if ($resep->gender == 'P')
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
                <b>RESEP PENJUALAN OBAT FARMASI
                </b>
            </td>
        </tr>
        <tr>
            <td class="text-center">
                <img src="{{ $url }}" width="40px">
            </td>
            <td>
                <table class="table-borderless">
                    <tr>
                        <td>Tanggal</td>
                        <td>:</td>
                        <td><b>
                                {{ $resep->waktu ? \Carbon\Carbon::parse($resep->waktu)->format('d F Y H:i') : '-' }}
                            </b></td>
                    </tr>
                    <tr>
                        <td>Unit / Layanan</td>
                        <td>:</td>
                        <td><b>{{ $resep->namaunit ?? '-' }}</b></td>
                    </tr>
                    <tr>
                        <td>Dokter / Sumber</td>
                        <td>:</td>
                        <td><b>{{ $resep->namadokter ?? '-' }}</b></td>
                    </tr>
                </table>
            </td>
            <td>
                <table class="table-borderless">
                    <tr>
                        <td>Jenis Pelayanan</td>
                        <td>:</td>
                        <td><b>
                                Pembelian Obat
                            </b></td>
                    </tr>
                    <tr>
                        <td>Penjamin</td>
                        <td>:</td>
                        <td>
                            <b>
                                BAYAR PRIBADI
                            </b>
                        </td>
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
                        <td>
                            {{-- <b>{{ $resep->pasien->alamat ?? '-' }}</b>
                            @if ($resep->pasien)
                                <b>{{ $kunjungan->pasien->kabupaten ?? '' }}</b>
                                <b>{{ $kunjungan->pasien->kecamatan ?? '' }}</b>
                                <b>{{ $kunjungan->pasien->desa ?? '' }}</b>
                            @endif --}}
                        </td>
                    </tr>
                </table>
                <br>
                RESEP OBAT NO. {{ $resep->kode }}<br>
                <div style="font-size: 10px">
                    @foreach ($resepobatdetails as $item)
                        <b>R/ {{ $item->nama }}</b> ({{ $item->jumlah }}) {{ $item->frekuensi }} {{ $item->waktu }}
                        {{ $item->keterangan }}<br>
                    @endforeach
                </div>
            </td>
            <td>
                @php
                    $pengkajian = is_array($resep->pengkajian_resep) ? $resep->pengkajian_resep : [];
                    $adm = $pengkajian['administrasi'] ?? [];
                    $far = $pengkajian['farmasetik'] ?? [];
                    $kli = $pengkajian['klinis'] ?? [];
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
                        <td>3. Jenis Kelamin & BB/TB</td>
                        <td class="text-center">{{ $chk($adm, 'gender_bb_tb') ? 'V' : '' }}</td>
                        <td class="text-center">{{ !$chk($adm, 'gender_bb_tb') ? 'V' : '' }}</td>
                    </tr>
                    <tr>
                        <td>4. Paraf & Nama Dokter</td>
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
                        <td>2. Dosis & Jumlah Obat</td>
                        <td class="text-center">{{ $chk($far, 'dosis_jumlah') ? 'V' : '' }}</td>
                        <td class="text-center">{{ !$chk($far, 'dosis_jumlah') ? 'V' : '' }}</td>
                    </tr>
                    <tr>
                        <td>3. Aturan & Cara Penggunaan</td>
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
                            <b>Apoteker / Petugas Farmasi</b>
                            <br>
                            <br>
                            <br>
                            {{ $resep->nama_apoteker ?: ($resep->pic ?? '-') }}
                        </td>
                        <td>
                            <b>Menerima Obat Beserta Informasi (PIO)</b>
                            <br>
                            <br>
                            <br>
                            ({{ $resep->penerima_obat ?: ($resep->nama ?? 'Pasien/Keluarga') }})
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <style>
        @page {
            size: "A4";
            /* Misalnya ukuran A4 */
        }
    </style>
@endsection
