<div>
    @php
        $asesmen = $antrian?->asesmenrajal;
        $kunjungan = $antrian?->kunjungan;
        $pasien = $antrian?->pasien;
        $resepDetails = ($antrian?->resepfarmasidetails && $antrian->resepfarmasidetails->count())
            ? $antrian->resepfarmasidetails
            : ($antrian?->resepobatdetails ?? collect());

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

        $diagList = $asesmen?->diagnosa
            ? array_filter(explode(';', $asesmen->diagnosa), fn ($v) => trim($v) !== '')
            : [];
        $icd2List = $asesmen?->icd2
            ? array_filter(explode(';', $asesmen->icd2), fn ($v) => trim($v) !== '')
            : [];
        $icd9List = $asesmen?->icd9
            ? array_filter(explode(';', $asesmen->icd9), fn ($v) => trim($v) !== '')
            : [];

        $statusPerawat = (bool) ($asesmen?->status_asesmen_perawat || $asesmen?->waktu_asesmen_perawat);
        $statusDokter = (bool) ($asesmen?->status_asesmen_dokter || $asesmen?->waktu_asesmen_dokter);
    @endphp

    <x-adminlte-card theme="primary" title="Resume Rawat Jalan" icon="fas fa-file-medical">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <span class="badge {{ $statusPerawat ? 'badge-success' : 'badge-secondary' }}">
                    Perawat: {{ $statusPerawat ? 'Sudah Diisi' : 'Belum Diisi' }}
                </span>
                <span class="badge {{ $statusDokter ? 'badge-success' : 'badge-secondary' }} ml-1">
                    Dokter: {{ $statusDokter ? 'Sudah Diisi' : 'Belum Diisi' }}
                </span>
            </div>
            <div>
                @if ($antrian?->kodebooking)
                    <a href="{{ route('resume.rajalf', $antrian->kodebooking) }}" target="_blank"
                        class="btn btn-info btn-sm">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <th colspan="4" class="text-center bg-light">RESUME RAWAT JALAN</th>
                </tr>
                <tr>
                    <td style="width: 22%;"><strong>Tanggal Masuk</strong></td>
                    <td style="width: 28%;">
                        {{ $kunjungan?->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y H:i') : ($antrian?->tanggalperiksa ? \Carbon\Carbon::parse($antrian->tanggalperiksa)->format('d-m-Y') : '-') }}
                    </td>
                    <td style="width: 20%;"><strong>Poliklinik</strong></td>
                    <td style="width: 30%;">{{ $kunjungan?->units?->nama ?? ($antrian?->units?->nama ?? ($antrian?->namapoli ?? '-')) }}</td>
                </tr>
                <tr>
                    <td><strong>Dokter DPJP</strong></td>
                    <td>{{ $kunjungan?->dokters?->nama ?? ($antrian?->dokters?->nama ?? ($antrian?->namadokter ?? '-')) }}</td>
                    <td><strong>Perawat Pemeriksa</strong></td>
                    <td>{{ $asesmen?->pic_perawat ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Subjective (S)</strong></td>
                    <td colspan="3">
                        <strong>Keluhan Utama:</strong> {{ $asesmen?->keluhan_utama ?: '-' }}<br>
                        <strong>Sumber Data:</strong> {{ $asesmen?->sumber_data ?: '-' }} |
                        <strong>Pernah Berobat:</strong> {{ $asesmen?->pernah_berobat ?: '-' }}<br>
                        <strong>Riwayat Penyakit:</strong> {{ $asesmen?->riwayat_penyakit ?: '-' }} |
                        <strong>Riwayat Pengobatan:</strong> {{ $asesmen?->riwayat_pengobatan ?: '-' }} |
                        <strong>Riwayat Alergi:</strong> {{ $asesmen?->riwayat_alergi ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Objective (O) - TTV</strong></td>
                    <td colspan="3">
                        TD: {{ $asesmen?->sistole ?: '-' }}/{{ $asesmen?->distole ?: '-' }} mmHg |
                        Nadi: {{ $asesmen?->denyut_jantung ?: '-' }} bpm |
                        RR: {{ $asesmen?->pernapasan ?: '-' }} spm |
                        Suhu: {{ $asesmen?->suhu ?: '-' }} &deg;C |
                        BB/TB: {{ $asesmen?->berat_badan ?: '-' }} kg / {{ $asesmen?->tinggi_badan ?: '-' }} cm |
                        BSA/BMI: {{ $asesmen?->bsa ?: '-' }} / {{ $asesmen?->bmi ?: '-' }} |
                        Kesadaran: {{ $kesadaranLabel }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Pemeriksaan Fisik</strong></td>
                    <td colspan="3">
                        <strong>Perawat:</strong> {!! $asesmen?->pemeriksaan_fisik_perawat ? nl2br(e($asesmen->pemeriksaan_fisik_perawat)) : '-' !!}<br>
                        <strong>Dokter:</strong> {!! $asesmen?->pemeriksaan_fisik_dokter ? nl2br(e($asesmen->pemeriksaan_fisik_dokter)) : '-' !!}
                    </td>
                </tr>
                <tr>
                    <td><strong>Penunjang</strong></td>
                    <td colspan="3">
                        <strong>Lab:</strong> {{ $asesmen?->pemeriksaan_lab ?: '-' }} |
                        <strong>Rad:</strong> {{ $asesmen?->pemeriksaan_rad ?: '-' }} |
                        <strong>Lainnya:</strong> {{ $asesmen?->pemeriksaan_penunjang ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Assessment (A)</strong></td>
                    <td colspan="3">
                        <strong>Diagnosa:</strong> {{ !empty($diagList) ? implode('; ', $diagList) : '-' }}<br>
                        <strong>ICD-10 Primer:</strong> {{ $asesmen?->icd1 ?: '-' }} |
                        <strong>ICD-10 Sekunder:</strong> {{ !empty($icd2List) ? implode('; ', $icd2List) : '-' }} |
                        <strong>ICD-9:</strong> {{ !empty($icd9List) ? implode('; ', $icd9List) : '-' }}<br>
                        <strong>Diagnosa Dokter:</strong> {!! $asesmen?->diagnosa_dokter ? nl2br(e($asesmen->diagnosa_dokter)) : '-' !!}<br>
                        <strong>Diagnosa Keperawatan:</strong> {!! $asesmen?->diagnosa_keperawatan ? nl2br(e($asesmen->diagnosa_keperawatan)) : '-' !!}
                    </td>
                </tr>
                <tr>
                    <td><strong>Planning (P)</strong></td>
                    <td colspan="3">
                        <strong>Rencana Medis:</strong> {{ $asesmen?->rencana_medis ?: '-' }} |
                        <strong>Tindakan Medis:</strong> {{ $asesmen?->tindakan_medis ?: '-' }} |
                        <strong>Instruksi Medis:</strong> {{ $asesmen?->instruksi_medis ?: '-' }}<br>
                        <strong>Rencana Keperawatan:</strong> {{ $asesmen?->rencana_keperawatan ?: '-' }} |
                        <strong>Tindakan Keperawatan:</strong> {{ $asesmen?->tindakan_keperawatan ?: '-' }} |
                        <strong>Evaluasi Keperawatan:</strong> {{ $asesmen?->evaluasi_keperawatan ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Pengobatan / Resep</strong></td>
                    <td colspan="3">
                        @if ($resepDetails->count())
                            @foreach ($resepDetails as $item)
                                <b>R/ {{ $item->nama }}</b> ({{ $item->jumlah }})
                                {{ $item->frekuensi }} {{ $item->waktu }} {{ $item->keterangan }}<br>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <x-slot name="footerSlot">
            @if ($antrian?->kodebooking)
                <a href="{{ route('resume.rajalf', $antrian->kodebooking) }}" target="_blank"
                    class="btn btn-info btn-sm">
                    <i class="fas fa-print"></i> Print Resume Rawat Jalan (PDF)
                </a>
            @endif
        </x-slot>
    </x-adminlte-card>
</div>
