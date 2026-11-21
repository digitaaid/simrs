@extends('print.pdf_layout')
@section('title', 'Asesmen Medis Rajal (' . ($antrian->kodebooking ?? '-') . ')')

@section('content')
    <style>
        @page { margin: 14px 18px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9px; color: #000; }
        table.form-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        table.form-table td, table.form-table th { border: 1px solid #000; padding: 4px 6px; vertical-align: top; }
        .section-title { background-color: #e9ecef; text-align: center; font-weight: bold; font-size: 10px; }
        .sub-title { background-color: #f4f6f9; font-weight: bold; font-size: 9px; }
    </style>

    @php
        $diagList = $asesmen?->diagnosa ? array_filter(explode(';', $asesmen->diagnosa), fn ($v) => trim($v) !== '') : [];
        $icd2List = $asesmen?->icd2 ? array_filter(explode(';', $asesmen->icd2), fn ($v) => trim($v) !== '') : [];
        $icd9List = $asesmen?->icd9 ? array_filter(explode(';', $asesmen->icd9), fn ($v) => trim($v) !== '') : [];
    @endphp

    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 6px;">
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
                        <td width="22%">No. RM</td>
                        <td width="3%">:</td>
                        <td><b>{{ $antrian->norm ?? ($antrian->pasien?->norm ?? '-') }}</b></td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td><b>{{ $antrian->nama ?? ($antrian->pasien?->nama ?? '-') }}</b></td>
                    </tr>
                    <tr>
                        <td>Tgl Lahir / JK</td>
                        <td>:</td>
                        <td>
                            <b>
                                {{ $antrian->pasien?->tgl_lahir ? \Carbon\Carbon::parse($antrian->pasien->tgl_lahir)->format('d-m-Y') : '-' }}
                                / {{ $antrian->pasien?->gender ?? '-' }}
                            </b>
                        </td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td><b>{{ $antrian->pasien?->alamat ?? '-' }}</b></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="form-table">
        <tr>
            <td colspan="4" class="section-title">ASESMEN MEDIS RAWAT JALAN (PEMERIKSAAN DOKTER)</td>
        </tr>
        <tr>
            <td style="width: 22%;"><strong>Kode Booking / Kunjungan</strong></td>
            <td style="width: 28%;">{{ $antrian->kodebooking ?? '-' }} / {{ $kunjungan->kode ?? '-' }}</td>
            <td style="width: 22%;"><strong>Tanggal Periksa</strong></td>
            <td style="width: 28%;">{{ $antrian->tanggalperiksa ? \Carbon\Carbon::parse($antrian->tanggalperiksa)->format('d-m-Y') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Poliklinik</strong></td>
            <td>{{ $antrian->units?->nama ?? ($antrian->namapoli ?? '-') }}</td>
            <td><strong>Dokter DPJP</strong></td>
            <td>{{ $antrian->dokters?->nama ?? ($antrian->namadokter ?? '-') }}</td>
        </tr>
        <tr>
            <td><strong>Waktu Asesmen Dokter</strong></td>
            <td>{{ $asesmen?->waktu_asesmen_dokter ? \Carbon\Carbon::parse($asesmen->waktu_asesmen_dokter)->format('d-m-Y H:i') . ' WIB' : '-' }}</td>
            <td><strong>Dokter Pemeriksa</strong></td>
            <td>{{ $asesmen?->pic_dokter ?: '-' }}</td>
        </tr>
    </table>

    <table class="form-table">
        <tr>
            <td colspan="4" class="sub-title">SUBJECTIVE (S) - KELUHAN UTAMA &amp; RIWAYAT PENYAKIT</td>
        </tr>
        <tr>
            <td style="width: 22%;"><strong>Sumber Data</strong></td>
            <td style="width: 28%;">{{ $asesmen?->sumber_data ?: '-' }}</td>
            <td style="width: 22%;"><strong>Riwayat Pernah Berobat</strong></td>
            <td style="width: 28%;">{{ $asesmen?->pernah_berobat ?: '-' }}</td>
        </tr>
        <tr>
            <td><strong>Keluhan Utama</strong></td>
            <td colspan="3">{!! $asesmen?->keluhan_utama ? nl2br(e($asesmen->keluhan_utama)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Riwayat Pengobatan</strong></td>
            <td colspan="3">{!! $asesmen?->riwayat_pengobatan ? nl2br(e($asesmen->riwayat_pengobatan)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Riwayat Penyakit</strong></td>
            <td colspan="3">{!! $asesmen?->riwayat_penyakit ? nl2br(e($asesmen->riwayat_penyakit)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Riwayat Alergi</strong></td>
            <td colspan="3">{!! $asesmen?->riwayat_alergi ? nl2br(e($asesmen->riwayat_alergi)) : '-' !!}</td>
        </tr>
    </table>

    <table class="form-table">
        <tr>
            <td colspan="4" class="sub-title">OBJECTIVE (O) - PEMERIKSAAN FISIK &amp; TANDA VITAL</td>
        </tr>
        <tr>
            <td style="width: 22%;"><strong>Denyut Jantung</strong></td>
            <td style="width: 28%;">{{ $asesmen?->denyut_jantung ?: '-' }} bpm</td>
            <td style="width: 22%;"><strong>Suhu Tubuh</strong></td>
            <td style="width: 28%;">{{ $asesmen?->suhu ?: '-' }} &deg;C</td>
        </tr>
        <tr>
            <td><strong>Pernapasan</strong></td>
            <td>{{ $asesmen?->pernapasan ?: '-' }} spm</td>
            <td><strong>Berat / Tinggi Badan</strong></td>
            <td>{{ $asesmen?->berat_badan ?: '-' }} kg / {{ $asesmen?->tinggi_badan ?: '-' }} cm</td>
        </tr>
        <tr>
            <td><strong>Tekanan Darah</strong></td>
            <td>{{ $asesmen?->sistole ?: '-' }} / {{ $asesmen?->distole ?: '-' }} mmHg</td>
            <td><strong>Index BSA</strong></td>
            <td>{{ $asesmen?->bsa ?: '-' }} kg/m&sup2;</td>
        </tr>
        <tr>
            <td><strong>Pemeriksaan Fisik Perawat</strong></td>
            <td colspan="3">{!! $asesmen?->pemeriksaan_fisik_perawat ? nl2br(e($asesmen->pemeriksaan_fisik_perawat)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Pemeriksaan Fisik Dokter</strong></td>
            <td colspan="3">{!! $asesmen?->pemeriksaan_fisik_dokter ? nl2br(e($asesmen->pemeriksaan_fisik_dokter)) : '-' !!}</td>
        </tr>
    </table>

    <table class="form-table">
        <tr>
            <td colspan="2" class="sub-title">EXPERTISE LABORATORIUM, RADIOLOGI, &amp; PENUNJANG LAINNYA</td>
        </tr>
        <tr>
            <td style="width: 25%;"><strong>Laboratorium</strong></td>
            <td>{!! $asesmen?->pemeriksaan_lab ? nl2br(e($asesmen->pemeriksaan_lab)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Radiologi</strong></td>
            <td>{!! $asesmen?->pemeriksaan_rad ? nl2br(e($asesmen->pemeriksaan_rad)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Penunjang Lainnya</strong></td>
            <td>{!! $asesmen?->pemeriksaan_penunjang ? nl2br(e($asesmen->pemeriksaan_penunjang)) : '-' !!}</td>
        </tr>
    </table>

    <table class="form-table">
        <tr>
            <td colspan="2" class="sub-title">ASSESSMENT (A) &amp; PLANNING (P)</td>
        </tr>
        <tr>
            <td style="width: 25%;"><strong>Diagnosa</strong></td>
            <td>{{ !empty($diagList) ? implode('; ', $diagList) : '-' }}</td>
        </tr>
        <tr>
            <td><strong>ICD-10 Primer</strong></td>
            <td>{{ $asesmen?->icd1 ?: '-' }}</td>
        </tr>
        <tr>
            <td><strong>ICD-10 Sekunder</strong></td>
            <td>{{ !empty($icd2List) ? implode('; ', $icd2List) : '-' }}</td>
        </tr>
        <tr>
            <td><strong>ICD-9 Procedure</strong></td>
            <td>{{ !empty($icd9List) ? implode('; ', $icd9List) : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Diagnosa Dokter</strong></td>
            <td>{!! $asesmen?->diagnosa_dokter ? nl2br(e($asesmen->diagnosa_dokter)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Rencana Medis Dokter</strong></td>
            <td>{!! $asesmen?->rencana_medis ? nl2br(e($asesmen->rencana_medis)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Tindakan Medis</strong></td>
            <td>{!! $asesmen?->tindakan_medis ? nl2br(e($asesmen->tindakan_medis)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Instruksi Medis</strong></td>
            <td>{!! $asesmen?->instruksi_medis ? nl2br(e($asesmen->instruksi_medis)) : '-' !!}</td>
        </tr>
    </table>

    @if ($resepDetails && $resepDetails->count())
        <table class="form-table">
            <tr>
                <td colspan="5" class="sub-title">RESEP OBAT</td>
            </tr>
            <tr>
                <th style="width: 35%;">Nama Obat</th>
                <th style="width: 10%;">Jumlah</th>
                <th style="width: 20%;">Frekuensi</th>
                <th style="width: 15%;">Waktu</th>
                <th style="width: 20%;">Keterangan</th>
            </tr>
            @foreach ($resepDetails as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->frekuensi ?: '-' }}</td>
                    <td>{{ $item->waktu ?: '-' }}</td>
                    <td>{{ $item->keterangan ?: '-' }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <table class="form-table" style="margin-top: 10px;">
        <tr>
            <td style="width: 60%; border: none;"></td>
            <td style="width: 40%; text-align: center; border: none;">
                Cirebon, {{ $asesmen?->waktu_asesmen_dokter ? \Carbon\Carbon::parse($asesmen->waktu_asesmen_dokter)->format('d-m-Y') : now()->format('d-m-Y') }}<br>
                Dokter Yang Memeriksa<br><br><br><br>
                <strong>( {{ $asesmen?->pic_dokter ?: '................................' }} )</strong>
            </td>
        </tr>
    </table>
@endsection
