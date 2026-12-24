@extends('print.pdf_layout')
@section('title', 'Berkas Rawat Jalan')

@section('content')
    @php
        $pengaturan = \App\Models\Pengaturan::current();
        $logoKop = \App\Models\Pengaturan::resolveLogoKopPath();
        $logoBpjs = \App\Models\Pengaturan::resolveLogoBpjsSrc();
        $noSepDisplay = $kunjungan?->sep ?: ($antrian->sep ?: null);
        $hasPageBefore = false;
    @endphp

    {{-- HALAMAN 1: SURAT ELEGIBILITAS PESERTA (SEP) --}}
    @if ($sep)
        @php $hasPageBefore = true; @endphp
        <table class="table table-sm table-borderless" style="font-size: 10px; margin-bottom: 6px;">
            <tr>
                <td width="22%" style="vertical-align: middle;">
                    @if ($logoBpjs)
                        <img src="{{ $logoBpjs }}" style="height: 26px; width: auto;">
                    @endif
                </td>
                <td width="53%" style="vertical-align: middle; line-height: 1.25;">
                    <b style="font-size: 11px;">SURAT ELEGIBILITAS PESERTA</b><br>
                    <b style="font-size: 10px;">{{ $pengaturan->namaKop() }}</b>
                </td>
                <td width="25%" class="text-right" style="vertical-align: middle;">
                    <img src="{{ $logoKop }}" style="height: 28px; width: auto;"><br>
                </td>
            </tr>
            <tr>
                <td colspan="3" class="text-center" style="font-size: 9px; padding-top: 2px;">
                    @if (!empty($sep->peserta->potensiPRB) && $sep->peserta->potensiPRB == 'True')
                        <b>PASIEN POTENSI PRB</b> &nbsp;|&nbsp;
                    @endif
                    <b>E-SEP NO. {{ $sep->noSep ?? '-' }}</b>
                </td>
            </tr>
        </table>

        <table class="table table-sm table-borderless" style="font-size: 9px; line-height: 1.3;">
            <tr>
                <td width="52%" style="vertical-align: top; padding: 0 6px 0 0;">
                    <table class="table-borderless" style="width: 100%; font-size: 9px;">
                        <tr><td width="34%">No SEP</td><td width="4%">:</td><td><b>{{ $sep->noSep ?? '-' }}</b></td></tr>
                        <tr><td>Tgl SEP</td><td>:</td><td><b>{{ !empty($sep->tglSep) ? \Carbon\Carbon::parse($sep->tglSep)->translatedFormat('d F Y') : '-' }}</b></td></tr>
                        <tr><td>No Kartu</td><td>:</td><td><b>{{ $sep->peserta->noKartu ?? '-' }} (MR. {{ $sep->peserta->noMr ?? ($kunjungan?->norm ?? '-') }})</b></td></tr>
                        <tr><td>Nama</td><td>:</td><td><b>{{ $sep->peserta->nama ?? '-' }} ({{ $sep->peserta->kelamin ?? '-' }})</b></td></tr>
                        <tr><td>Tgl Lahir</td><td>:</td><td><b>{{ !empty($sep->peserta->tglLahir) ? \Carbon\Carbon::parse($sep->peserta->tglLahir)->translatedFormat('d F Y') : '-' }}</b></td></tr>
                        <tr><td>No Telp</td><td>:</td><td><b>{{ $peserta->mr->noTelepon ?? ($kunjungan?->nohp ?? '-') }}</b></td></tr>
                        <tr><td>Sub/Spesialis</td><td>:</td><td><b>{{ $sep->poli ?? '-' }}</b></td></tr>
                        <tr><td>Dokter</td><td>:</td><td><b>{{ $sep->dpjp->nmDPJP ?? ($sep->kontrol->nmDokter ?? '-') }}</b></td></tr>
                        <tr><td>Faskes Perujuk</td><td>:</td><td><b>{{ $peserta->provUmum->nmProvider ?? '-' }}</b></td></tr>
                        <tr><td>Diagnosa Awal</td><td>:</td><td><b>{{ $sep->diagnosa ?? '-' }}</b></td></tr>
                        <tr><td>Catatan</td><td>:</td><td><b>{{ $sep->catatan ?? '-' }}</b></td></tr>
                    </table>
                </td>
                <td width="48%" style="vertical-align: top; padding: 0 0 0 6px;">
                    <table class="table-borderless" style="width: 100%; font-size: 9px;">
                        <tr><td width="38%">Jenis Peserta</td><td width="4%">:</td><td><b>{{ $sep->peserta->jnsPeserta ?? '-' }}</b></td></tr>
                        <tr><td>Jns Pelayanan</td><td>:</td><td><b>{{ $sep->jnsPelayanan ?? '-' }}</b></td></tr>
                        <tr>
                            <td style="vertical-align: top;">Jns Kunjungan</td>
                            <td style="vertical-align: top;">:</td>
                            <td>
                                <b>
                                    @if (!empty($sep->tujuanKunj->nama))
                                        - {{ $sep->tujuanKunj->nama }}<br>
                                    @endif
                                    @if (!empty($sep->flagProcedure->nama))
                                        - {{ $sep->flagProcedure->nama }}
                                    @endif
                                    @if (empty($sep->tujuanKunj->nama) && empty($sep->flagProcedure->nama))
                                        -
                                    @endif
                                </b>
                            </td>
                        </tr>
                        <tr><td>Poli Perujuk</td><td>:</td><td><b>{{ $sep->poliPerujuk ?? '-' }}</b></td></tr>
                        <tr><td>Kelas Hak</td><td>:</td><td><b>{{ $sep->peserta->hakKelas ?? '-' }}</b></td></tr>
                        <tr><td>Kelas Rawat</td><td>:</td><td><b>{{ $sep->kelasRawat ?? '-' }}</b></td></tr>
                        <tr><td>Penjamin</td><td>:</td><td><b>{{ $sep->penjamin ?? '-' }}</b></td></tr>
                        <tr><td>No Rujukan</td><td>:</td><td><b>{{ $sep->noRujukan ?? '-' }}</b></td></tr>
                        <tr><td>No Surat Kontrol</td><td>:</td><td><b>{{ $sep->kontrol->noSurat ?? '-' }}</b></td></tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="table table-sm table-borderless" style="font-size: 7px; margin-top: 8px;">
            <tr>
                <td width="60%" style="vertical-align: top; line-height: 1.3;">
                    *Saya menyetujui BPJS Kesehatan untuk :<br>
                    1. Membuka dan atau menggunakan informasi medis pasien untuk keperluan administrasi, pembayaran asuransi atau jaminan pembiayaan kesehatan<br>
                    2. Memberikan akses informasi medis atau riwayat pelayanan kepada dokter/tenaga medis untuk kepentingan pemeliharaan kesehatan, pengobatan, penyembuhan, dan perawatan pasien<br>
                    *Saya mengetahui dan memahami :<br>
                    1. Rumah Sakit dapat melakukan koordinasi dengan PT Jasa Raharja / PT Taspen / PT ASABRI / BPJS Ketenagakerjaan atau penjamin lainnya, jika peserta merupakan pasien yang mengalami kecelakaan lalulintas dan atau kecelakaan kerja<br>
                    2. SEP bukan sebagai bukti penjaminan peserta<br>
                    **Dengan tampilnya luaran SEP Elektronik ini merupakan hasil validasi terhadap elegibilitas Pasien secara elektronik (validasi fingerprint atau biometrik / sistem validasi lain). Kebenaran dan keaslian atas informasi data pasien menjadi tanggungjawab penuh FKRTL<br>
                    <span style="font-size: 7px; color: #555;">Waktu Cetak : {{ now()->translatedFormat('d F Y H:i:s') }}</span>
                </td>
                <td width="20%" class="text-center" style="vertical-align: top;">
                    <b>Pasien/<br>Keluarga Pasien</b><br>
                    <img src="{{ $ttdpasien }}" width="58px" style="margin-top: 4px;">
                </td>
                <td width="20%" class="text-center" style="vertical-align: top;">
                    <b>Petugas</b><br><br>
                    <img src="{{ $ttdpetugas }}" width="58px" style="margin-top: 4px;">
                </td>
            </tr>
        </table>
    @endif

    {{-- HALAMAN 2: RESEP OBAT FARMASI RAWAT JALAN (identik dengan print_resepfarmasi) --}}
    @if ($resepobatdetails->count() > 0 && $kunjungan)
        @if ($hasPageBefore)
            <div class="page-break"></div>
        @endif
        @php
            $hasPageBefore = true;
            $resepDokter = $kunjungan->resepobat ?? $antrian->resepobat;
        @endphp
        @include('print.partials.lembar_resep_obat', [
            'kunjungan' => $kunjungan,
            'antrian' => $antrian,
            'resepobat' => $resepobat,
            'resepDokter' => $resepDokter,
            'resepFarmasi' => $resepFarmasi,
            'resepobatdetails' => $resepobatdetails,
            'pengkajian' => is_array($resepFarmasi?->pengkajian_resep) ? $resepFarmasi->pengkajian_resep : [],
            'hanyaResepDokter' => false,
            'urlResep' => $qrUrl,
            'url' => $qrUrl,
            'ttdpetugas' => $ttdfarmasi,
            'ttdpasien' => $ttdpasien,
            'namaPetugas' => $namaFarmasi,
            'penerimaObat' => $resepFarmasi?->penerima_obat ?: ($kunjungan->nama ?? 'Pasien/Keluarga'),
        ])
    @endif

    {{-- HALAMAN 3: NOTA PEMBAYARAN RAWAT JALAN --}}
    @if ($hasPageBefore)
        <div class="page-break"></div>
    @endif
    @php
        $hasPageBefore = true;
        $totalLayanan = 0;
        $totalFarmasi = 0;
    @endphp
    <table class="table table-sm table-bordered" style="font-size: 9px;">
        <tr>
            <td width="12%" class="text-center" style="vertical-align: top;">
                <img src="{{ $logoKop }}" style="height: 30px;">
            </td>
            <td width="50%" style="vertical-align: top;">
                <b>{{ $pengaturan->namaKop() }}</b><br>
                {!! $pengaturan->kopAlamatHtml() !!}<br>
                {{ $pengaturan->kontakKop() }}
            </td>
            <td width="38%" style="vertical-align: top;">
                <table class="table-borderless" style="font-size: 8.5px;">
                    <tr><td>No RM</td><td>:</td><td><b>{{ $kunjungan?->norm ?? $antrian->norm ?? '-' }}</b></td></tr>
                    <tr><td>Nama</td><td>:</td><td><b>{{ $kunjungan?->nama ?? $antrian->nama ?? '-' }}</b></td></tr>
                    <tr>
                        <td>Tgl Lahir</td><td>:</td>
                        <td>
                            <b>
                                @if ($pasien?->tgl_lahir)
                                    {{ \Carbon\Carbon::parse($pasien->tgl_lahir)->format('d F Y') }}
                                    ({{ \Carbon\Carbon::parse($pasien->tgl_lahir)->age }} tahun)
                                @else
                                    -
                                @endif
                            </b>
                        </td>
                    </tr>
                    <tr>
                        <td>Sex</td><td>:</td>
                        <td><b>{{ ($pasien?->gender ?? $kunjungan?->gender) === 'P' ? 'Perempuan' : 'Laki-laki' }}</b></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr class="text-center" style="background: yellow;">
            <td colspan="3"><b>NOTA PEMBAYARAN RAWAT JALAN</b></td>
        </tr>
        <tr>
            <td class="text-center" style="vertical-align: middle;">
                <img src="{{ $qrUrl }}" width="46px">
            </td>
            <td>
                <table class="table-borderless" style="font-size: 8.5px;">
                    <tr>
                        <td>Tanggal Masuk</td><td>:</td>
                        <td><b>{{ $kunjungan?->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d F Y H:i') : ($antrian->tanggalperiksa ?? '-') }}</b></td>
                    </tr>
                    <tr>
                        <td>Unit / Ruangan</td><td>:</td>
                        <td><b>{{ $kunjungan?->units?->nama ?? $antrian->units?->nama ?? $antrian->namapoli ?? '-' }}</b></td>
                    </tr>
                    <tr><td>Dokter</td><td>:</td><td><b>{{ $namaDokter }}</b></td></tr>
                </table>
            </td>
            <td>
                <table class="table-borderless" style="font-size: 8.5px;">
                    <tr><td>Penjamin</td><td>:</td><td><b>{{ $antrian->jenispasien === 'JKN' ? 'JKN' : 'UMUM / NON-JKN' }}</b></td></tr>
                    <tr><td>Jenis Pelayanan</td><td>:</td><td><b>Rawat Jalan</b></td></tr>
                    <tr><td>Kode Kunjungan</td><td>:</td><td><b>{{ $kunjungan?->kode ?? $antrian->kodebooking }}</b></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-top: 4px;">
        <thead>
            <tr style="background: #f1f5f9;">
                <th colspan="6">PELAYANAN RAWAT JALAN</th>
            </tr>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="45%">Tindakan Pelayanan</th>
                <th width="10%" class="text-center">Jumlah</th>
                <th width="15%" class="text-right">Harga</th>
                <th width="10%" class="text-center">Diskon</th>
                <th width="15%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($layanans as $idx => $lay)
                @php
                    $sub = (float) ($lay->subtotal ?? ((float) ($lay->harga ?? 0) * (int) ($lay->jumlah ?? 1)));
                    $totalLayanan += $sub;
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $lay->nama }}</td>
                    <td class="text-center">{{ $lay->jumlah ?? 1 }}</td>
                    <td class="text-right">Rp {{ number_format((float) ($lay->harga ?? 0), 2, ',', '.') }}</td>
                    <td class="text-center">{{ (float) ($lay->diskon ?? 0) }}%</td>
                    <td class="text-right">Rp {{ number_format($sub, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada tindakan/pelayanan.</td></tr>
            @endforelse
            <tr style="background: #f8fafc;">
                <td colspan="5" class="text-right"><b>Total</b></td>
                <td class="text-right"><b>Rp {{ number_format($totalLayanan, 2, ',', '.') }}</b></td>
            </tr>
        </tbody>
        <thead>
            <tr style="background: #f1f5f9;">
                <th colspan="6">FARMASI RAWAT JALAN</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($resepobatdetails as $idx => $ob)
                @php
                    $hargaOb = (float) ($ob->harga ?? 0);
                    $qtyOb = (int) ($ob->jumlah ?? 1);
                    $subOb = (float) ($ob->subtotal ?? ($hargaOb * $qtyOb));
                    $totalFarmasi += $subOb;
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $ob->nama }}</td>
                    <td class="text-center">{{ $qtyOb }}</td>
                    <td class="text-right">Rp {{ number_format($hargaOb, 2, ',', '.') }}</td>
                    <td class="text-center">0%</td>
                    <td class="text-right">Rp {{ number_format($subOb, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada item farmasi.</td></tr>
            @endforelse
            <tr style="background: #f8fafc;">
                <td colspan="5" class="text-right"><b>Total</b></td>
                <td class="text-right"><b>Rp {{ number_format($totalFarmasi, 2, ',', '.') }}</b></td>
            </tr>
        </tbody>
        <thead>
            <tr style="background: #f1f5f9;">
                <th colspan="6">TOTAL PEMBAYARAN PASIEN</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="5" class="text-right"><b>Biaya Tindakan / Layanan</b></td>
                <td class="text-right"><b>Rp {{ number_format($totalLayanan, 2, ',', '.') }}</b></td>
            </tr>
            <tr>
                <td colspan="5" class="text-right"><b>Biaya Farmasi</b></td>
                <td class="text-right"><b>Rp {{ number_format($totalFarmasi, 2, ',', '.') }}</b></td>
            </tr>
            <tr style="background: #eef2f7;">
                <td colspan="5" class="text-right"><b>Total Biaya Pasien</b></td>
                <td class="text-right"><b>Rp {{ number_format($totalLayanan + $totalFarmasi, 2, ',', '.') }}</b></td>
            </tr>
        </tbody>
    </table>

    <table class="table-borderless" style="width: 100%; font-size: 8.5px; margin-top: 16px;">
        <tr>
            <td width="50%" class="text-center">
                <b>Petugas Kasir</b><br>
                <img src="{{ $ttdpetugas }}" width="58px"><br>
                ({{ $namaPetugas }})
            </td>
            <td width="50%" class="text-center">
                <b>Menerima Obat Beserta Informasi</b><br>
                <img src="{{ $ttdpasien }}" width="58px"><br>
                (Pasien/Keluarga)
            </td>
        </tr>
    </table>

    {{-- HALAMAN 4: HASIL PEMERIKSAAN LABORATORIUM / PENUNJANG --}}
    @if ($penunjangs->count() > 0)
        <div class="page-break"></div>
        <table class="table table-sm table-borderless" style="font-size: 9px; border-bottom: 2px solid #000; margin-bottom: 8px;">
            <tr>
                <td width="16%" style="vertical-align: middle;">
                    <img src="{{ $logoKop }}" style="height: 34px;">
                </td>
                <td width="84%" class="text-center" style="vertical-align: middle;">
                    <b style="font-size: 13px;">{{ $pengaturan->namaKop() }}</b><br>
                    {!! $pengaturan->kopAlamatHtml() !!}<br>
                    {{ $pengaturan->kontakKop() }}
                </td>
            </tr>
        </table>

        <div class="text-center" style="margin-bottom: 8px;">
            <b style="font-size: 11px;">HASIL PEMERIKSAAN LABORATORIUM / PENUNJANG</b>
        </div>

        <table class="table table-sm table-borderless" style="font-size: 9px; margin-bottom: 8px;">
            <tr>
                <td width="52%" style="vertical-align: top;">
                    <table class="table-borderless" style="width: 100%; font-size: 9px;">
                        <tr><td width="30%">No. RM</td><td width="4%">:</td><td><b>{{ $kunjungan?->norm ?? $antrian->norm ?? '-' }}</b></td></tr>
                        <tr><td>Nama</td><td>:</td><td><b>{{ $kunjungan?->nama ?? $antrian->nama ?? '-' }}</b></td></tr>
                        <tr><td>Tgl Lahir / JK</td><td>:</td><td>{{ $pasien?->tgl_lahir ? \Carbon\Carbon::parse($pasien->tgl_lahir)->format('Y-m-d') : '-' }} / {{ ($pasien?->gender ?? $kunjungan?->gender) === 'P' ? 'Perempuan' : 'Laki-Laki' }}</td></tr>
                        <tr><td>Alamat</td><td>:</td><td>{{ $pasien?->alamat ?? '-' }}</td></tr>
                    </table>
                </td>
                <td width="48%" style="vertical-align: top;">
                    <table class="table-borderless" style="width: 100%; font-size: 9px;">
                        <tr><td width="30%">Dokter</td><td width="4%">:</td><td>{{ $namaDokter }}</td></tr>
                        <tr><td>Diagnosa</td><td>:</td><td>{{ $asesmen?->diagnosa_dokter ?? ($kunjungan?->diagnosa_awal ?? '-') }}</td></tr>
                        <tr><td>Penjamin</td><td>:</td><td>{{ $antrian->jenispasien === 'JKN' ? 'BPJS / JKN' : 'UMUM / NON-JKN' }}</td></tr>
                        <tr><td>Ruangan</td><td>:</td><td>{{ $kunjungan?->units?->nama ?? $antrian->namapoli ?? '-' }}</td></tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="table table-sm table-bordered" style="font-size: 8.5px;">
            <thead>
                <tr style="background: #f1f5f9;">
                    <th width="14%">JENIS</th>
                    <th width="36%">PEMERIKSAAN</th>
                    <th width="20%" class="text-center">HASIL</th>
                    <th width="18%" class="text-center">NILAI RUJUKAN / INTERPRETASI</th>
                    <th width="12%" class="text-center">SATUAN</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penunjangs as $p)
                    <tr>
                        <td style="text-transform: uppercase;">{{ $p->jenis ?? '-' }}</td>
                        <td><b>{{ $p->nama_pemeriksaan ?? '-' }}</b></td>
                        <td class="text-center">{{ $p->nilai_hasil ?? '-' }}</td>
                        <td class="text-center">{{ $p->nilai_rujukan ?? ($p->interpretasi ?? '-') }}</td>
                        <td class="text-center">{{ $p->satuan ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="table-borderless" style="width: 100%; font-size: 8.5px; margin-top: 20px;">
            <tr>
                <td width="60%"></td>
                <td width="40%" class="text-center">
                    {{ \Carbon\Carbon::parse($antrian->tanggalperiksa ?? now())->translatedFormat('d F Y') }}<br>
                    Petugas Laboratorium / Penunjang<br>
                    <img src="{{ $ttdpetugas }}" width="52px"><br>
                    {{ $namaPetugas }}
                </td>
            </tr>
        </table>
    @endif

    <style>
        .page-break {
            page-break-after: always;
        }
    </style>
@endsection
