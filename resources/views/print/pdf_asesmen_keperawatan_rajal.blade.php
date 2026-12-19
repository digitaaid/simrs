@extends('print.pdf_layout')
@section('title', 'Asesmen Keperawatan Rajal (' . ($antrian->kodebooking ?? '-') . ')')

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
        $kesadaranMap = [
            '1' => 'Sadar Baik/Alert',
            '2' => 'Berespon dengan kata-kata/Voice',
            '3' => 'Hanya berespons jika dirangsang nyeri/pain',
            '4' => 'Pasien tidak sadar/unresponsive',
            '5' => 'Gelisah atau bingung',
            '6' => 'Acute Confusional States',
        ];
        $kesadaranLabel = $asesmen?->tingkat_kesadaran
            ? ($kesadaranMap[(string) $asesmen->tingkat_kesadaran] ?? $asesmen->tingkat_kesadaran)
            : '-';
    @endphp

    <table class="table table-sm table-bordered" style="font-size: 8.5px; margin-bottom: 6px;">
        <tr>
            <td width="8%" class="text-center" style="vertical-align: middle;">
                <img src="{{ \App\Models\Pengaturan::resolveLogoKopPath() }}" style="height: 36px;">
            </td>
            <td width="47%" style="vertical-align: middle;">
                <b style="font-size: 10px;">{{ \App\Models\Pengaturan::current()->namaKop() }}</b><br>
                {!! \App\Models\Pengaturan::current()->kopAlamatHtml() !!}<br>
                {{ \App\Models\Pengaturan::current()->kontakKop() }}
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
            <td colspan="4" class="section-title">ASESMEN KEPERAWATAN RAWAT JALAN (PEMERIKSAAN PERAWAT)</td>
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
            <td><strong>Waktu Asesmen Perawat</strong></td>
            <td>{{ $asesmen?->waktu_asesmen_perawat ? \Carbon\Carbon::parse($asesmen->waktu_asesmen_perawat)->format('d-m-Y H:i') . ' WIB' : '-' }}</td>
            <td><strong>Perawat Pemeriksa</strong></td>
            <td>{{ $asesmen?->pic_perawat ?: '-' }}</td>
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
            <td><strong>Keluhan Utama (SNOMED CT)</strong></td>
            <td colspan="3">
                @if ($asesmen?->keluhan_utama_snomed_code)
                    {{ $asesmen->keluhan_utama_snomed_code }} - {{ $asesmen->keluhan_utama_snomed_term ?: '-' }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>Keluhan Penyerta (SNOMED CT)</strong></td>
            <td colspan="3">
                @php
                    $penyertaPrintItems = is_array($asesmen?->keluhan_penyerta_snomed_items)
                        ? collect($asesmen->keluhan_penyerta_snomed_items)
                            ->filter(fn ($item) => !empty($item['code']))
                            ->values()
                            ->all()
                        : [];
                @endphp
                @if (!empty($penyertaPrintItems))
                    @foreach ($penyertaPrintItems as $item)
                        {{ $item['code'] }} - {{ $item['term'] ?? '-' }}@if (!$loop->last)<br>@endif
                    @endforeach
                @elseif ($asesmen?->keluhan_penyerta_snomed_code)
                    {{ $asesmen->keluhan_penyerta_snomed_code }} - {{ $asesmen->keluhan_penyerta_snomed_term ?: '-' }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>Narasi Perjalanan Penyakit</strong></td>
            <td colspan="3">{!! $asesmen?->riwayat_perjalanan_penyakit ? nl2br(e($asesmen->riwayat_perjalanan_penyakit)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Riwayat Alergi</strong></td>
            <td colspan="3">
                @php
                    $keparahanMap = [
                        'low' => 'Ringan',
                        'high' => 'Berat / Mengancam Jiwa',
                        'unable-to-assess' => 'Belum Dapat Dinilai',
                    ];
                    $hasStructuredAlergi = $asesmen?->alergi_makanan || $asesmen?->alergi_obat || $asesmen?->alergi_lingkungan;
                @endphp
                @if ($hasStructuredAlergi)
                    @foreach (['makanan' => 'Makanan', 'obat' => 'Obat', 'lingkungan' => 'Lingkungan'] as $kat => $lbl)
                        @if ($asesmen?->{"alergi_{$kat}"})
                            @php
                                $kCode = $asesmen->{"alergi_{$kat}_snomed_code"};
                                $kTerm = $asesmen->{"alergi_{$kat}_snomed_term"};
                                $kSev = $asesmen->{"alergi_{$kat}_keparahan"};
                                $sevText = $keparahanMap[$kSev] ?? '-';
                            @endphp
                            <strong>{{ $lbl }}:</strong> {{ $kCode ?: '-' }} - {{ $kTerm ?: '-' }} ({{ $sevText }})<br>
                        @endif
                    @endforeach
                @else
                    {!! $asesmen?->riwayat_alergi ? nl2br(e($asesmen->riwayat_alergi)) : 'Tidak Ada Alergi' !!}
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>Riwayat Penyakit</strong></td>
            <td colspan="3">
                @if ($asesmen?->ada_riwayat_penyakit)
                    <strong>Jenis:</strong> {{ $asesmen->riwayat_penyakit_jenis === 'terdahulu' ? 'Terdahulu — sudah sembuh' : 'Sekarang — masih berjalan' }} |
                    <strong>Penyakit (SNOMED CT):</strong>
                    @if ($asesmen->riwayat_penyakit_snomed_code)
                        {{ $asesmen->riwayat_penyakit_snomed_code }} - {{ $asesmen->riwayat_penyakit_snomed_term ?: '-' }}
                    @else
                        -
                    @endif
                    @if ($asesmen->riwayat_penyakit_jenis === 'terdahulu')
                        | <strong>Usia Saat Menderita:</strong> {{ $asesmen->riwayat_penyakit_usia !== null ? $asesmen->riwayat_penyakit_usia . ' tahun' : '-' }}
                    @else
                        | <strong>Mulai Diderita:</strong> {{ $asesmen->riwayat_penyakit_mulai ? \Carbon\Carbon::parse($asesmen->riwayat_penyakit_mulai)->format('d-m-Y') : '-' }}
                    @endif
                    @if ($asesmen->riwayat_penyakit)
                        <br><strong>Catatan:</strong> {!! nl2br(e($asesmen->riwayat_penyakit)) !!}
                    @endif
                @else
                    {!! $asesmen?->riwayat_penyakit ? nl2br(e($asesmen->riwayat_penyakit)) : 'Tidak Ada' !!}
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>Riwayat Penyakit Keluarga</strong></td>
            <td colspan="3">
                @if ($asesmen?->ada_riwayat_penyakit_keluarga)
                    <strong>Hubungan:</strong> {{ $asesmen->riwayat_penyakit_keluarga_hubungan ?: '-' }} |
                    <strong>Penyakit (SNOMED CT):</strong>
                    @if ($asesmen->riwayat_penyakit_keluarga_snomed_code)
                        {{ $asesmen->riwayat_penyakit_keluarga_snomed_code }} - {{ $asesmen->riwayat_penyakit_keluarga_snomed_term ?: '-' }}
                    @else
                        -
                    @endif
                    @if ($asesmen->riwayat_penyakit_keluarga)
                        <br><strong>Keterangan:</strong> {!! nl2br(e($asesmen->riwayat_penyakit_keluarga)) !!}
                    @endif
                @else
                    Tidak Ada
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>Riwayat Pengobatan</strong></td>
            <td colspan="3">
                @if ($asesmen?->ada_riwayat_pengobatan)
                    @php
                        $pengobatanStatusMap = [
                            'active' => 'Masih dikonsumsi',
                            'completed' => 'Sudah selesai',
                            'stopped' => 'Dihentikan',
                        ];
                        $pStatusText = $pengobatanStatusMap[$asesmen->riwayat_pengobatan_status] ?? '-';
                    @endphp
                    <strong>Status:</strong> {{ $pStatusText }}
                    @if ($asesmen->riwayat_pengobatan_kfa_code)
                        | <strong>Obat (KFA):</strong> {{ $asesmen->riwayat_pengobatan_kfa_code }} - {{ $asesmen->riwayat_pengobatan_kfa_name ?: '-' }}
                    @endif
                    @if ($asesmen->riwayat_pengobatan)
                        <br><strong>Aturan Pakai / Catatan:</strong> {!! nl2br(e($asesmen->riwayat_pengobatan)) !!}
                    @endif
                @else
                    {!! $asesmen?->riwayat_pengobatan ? nl2br(e($asesmen->riwayat_pengobatan)) : 'Tidak Ada' !!}
                @endif
            </td>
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
            <td><strong>Index BSA / BMI</strong></td>
            <td>{{ $asesmen?->bsa ?: '-' }} kg/m&sup2; / {{ $asesmen?->bmi ?: '-' }} m/kg</td>
        </tr>
        <tr>
            <td><strong>Tingkat Kesadaran</strong></td>
            <td colspan="3">{{ $kesadaranLabel }}</td>
        </tr>
        <tr>
            <td><strong>Pemeriksaan Fisik Perawat</strong></td>
            <td colspan="3">{!! $asesmen?->pemeriksaan_fisik_perawat ? nl2br(e($asesmen->pemeriksaan_fisik_perawat)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Status Psikologis</strong></td>
            <td colspan="3">
                @if ($asesmen?->ada_status_psikologis)
                    @if ($asesmen->status_psikologi_snomed_code)
                        {{ $asesmen->status_psikologi_snomed_code }} - {{ $asesmen->status_psikologi_snomed_term ?: '-' }}
                    @else
                        -
                    @endif
                    @if ($asesmen->status_psikologi)
                        <br><strong>Catatan:</strong> {!! nl2br(e($asesmen->status_psikologi)) !!}
                    @endif
                @else
                    -
                @endif
            </td>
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
            <td style="width: 25%;"><strong>Diagnosa Keperawatan</strong></td>
            <td>{!! $asesmen?->diagnosa_keperawatan ? nl2br(e($asesmen->diagnosa_keperawatan)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Tujuan Perawatan</strong></td>
            <td>
                @php
                    $tujuanStatusMap = [
                        'planned' => 'Direncanakan',
                        'active' => 'Sedang Berjalan',
                        'achieved' => 'Tercapai',
                    ];
                @endphp
                @if ($asesmen?->tujuan_perawatan_deskripsi)
                    [{{ $tujuanStatusMap[$asesmen->tujuan_perawatan_status] ?? ($asesmen->tujuan_perawatan_status ?: '-') }}]
                    {!! nl2br(e($asesmen->tujuan_perawatan_deskripsi)) !!}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>Rencana Keperawatan</strong></td>
            <td>{!! $asesmen?->rencana_keperawatan ? nl2br(e($asesmen->rencana_keperawatan)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Instruksi Medik &amp; Keperawatan / Tindakan</strong></td>
            <td>{!! ($asesmen?->instruksi_keperawatan ?: $asesmen?->tindakan_keperawatan) ? nl2br(e($asesmen->instruksi_keperawatan ?: $asesmen->tindakan_keperawatan)) : '-' !!}</td>
        </tr>
        <tr>
            <td><strong>Evaluasi Keperawatan</strong></td>
            <td>{!! $asesmen?->evaluasi_keperawatan ? nl2br(e($asesmen->evaluasi_keperawatan)) : '-' !!}</td>
        </tr>
    </table>

    <table class="form-table" style="margin-top: 10px;">
        <tr>
            <td style="width: 60%; border: none;"></td>
            <td style="width: 40%; text-align: center; border: none;">
                {{ \App\Models\Pengaturan::current()->kotaTtd() }}, {{ $asesmen?->waktu_asesmen_perawat ? \Carbon\Carbon::parse($asesmen->waktu_asesmen_perawat)->format('d-m-Y') : now()->format('d-m-Y') }}<br>
                Perawat Yang Memeriksa<br><br><br><br>
                <strong>( {{ $asesmen?->pic_perawat ?: '................................' }} )</strong>
            </td>
        </tr>
    </table>
@endsection
