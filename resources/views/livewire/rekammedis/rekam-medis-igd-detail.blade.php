<div>
    @php
        $pasien = $kunjungan->pasien;
        $triase = $kunjungan->triaseigd;
        $asesmen = $kunjungan->asesmenigd;
        $askep = $kunjungan->asesmenkeperawatanigd;
        $dp = $kunjungan->dischargeplanningigd;
        $resume = $kunjungan->resumemedisigd;
    @endphp

    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <a href="{{ route('rekammedis.igd') }}" class="btn btn-sm btn-danger">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar RM IGD
            </a>
            <a href="{{ route('print.berkas.igd', $kunjungan->kode) }}" target="_blank" class="btn btn-sm btn-success ml-1">
                <i class="fas fa-print"></i> Cetak Semua Berkas IGD (PDF)
            </a>
        </div>
        <div class="mt-1">
            <span class="badge badge-{{ $triase ? 'success' : 'secondary' }}">Triase</span>
            <span class="badge badge-{{ ($asesmen?->jam_asesmen || $asesmen?->keluhan_utama) ? 'success' : 'secondary' }}">Asesmen Medis</span>
            <span class="badge badge-{{ $askep ? 'success' : 'secondary' }}">Asesmen Keperawatan</span>
            <span class="badge badge-{{ $dp ? 'success' : 'secondary' }}">Discharge Planning</span>
            <span class="badge badge-{{ $resume ? 'success' : 'secondary' }}">Resume Medis</span>
        </div>
    </div>

    {{-- 1. BAGIAN PENDAFTARAN & IDENTITAS PASIEN --}}
    <x-adminlte-card theme="primary" title="1. Data Pendaftaran & Identitas Pasien" icon="fas fa-user-injured" collapsible>
        <div class="row text-sm">
            <div class="col-md-4">
                <h6 class="font-weight-bold text-primary">Identitas Pasien</h6>
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="pl-0" style="width:40%;">No RM</td><td>: <strong>{{ $kunjungan->norm }}</strong></td></tr>
                    <tr><td class="pl-0">Nama Pasien</td><td>: <strong>{{ $kunjungan->nama }}</strong></td></tr>
                    <tr><td class="pl-0">NIK / Paspor</td><td>: {{ $pasien?->nik ?? $kunjungan->nik ?? '-' }}</td></tr>
                    <tr><td class="pl-0">No Kartu BPJS</td><td>: {{ $pasien?->nomorkartu ?? $kunjungan->nomorkartu ?? '-' }}</td></tr>
                    <tr><td class="pl-0">Tgl Lahir / JK</td><td>: {{ $pasien?->tgl_lahir?->format('d-m-Y') ?? '-' }} ({{ $kunjungan->gender }})</td></tr>
                    <tr><td class="pl-0">Alamat</td><td>: {{ $pasien?->alamat ?? '-' }}</td></tr>
                    <tr><td class="pl-0">No HP</td><td>: {{ $pasien?->nohp ?? '-' }}</td></tr>
                    <tr><td class="pl-0">ID SatuSehat</td><td>: {{ $pasien?->idpatient ?? '-' }}</td></tr>
                </table>
            </div>
            <div class="col-md-4">
                <h6 class="font-weight-bold text-primary">Data Kunjungan IGD</h6>
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="pl-0" style="width:40%;">Kode Kunjungan</td><td>: <strong>{{ $kunjungan->kode }}</strong> (Counter: {{ $kunjungan->counter }})</td></tr>
                    <tr><td class="pl-0">Tgl Masuk</td><td>: {{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y H:i') : '-' }}</td></tr>
                    <tr><td class="pl-0">Tgl Pulang</td><td>: {{ $kunjungan->tgl_pulang ? \Carbon\Carbon::parse($kunjungan->tgl_pulang)->format('d-m-Y H:i') : '-' }}</td></tr>
                    <tr><td class="pl-0">Unit / Dokter</td><td>: {{ $kunjungan->units?->nama ?? $kunjungan->unit }} / {{ $kunjungan->dokters?->nama ?? '-' }}</td></tr>
                    <tr><td class="pl-0">Penjamin / SEP</td><td>: {{ $kunjungan->jaminans?->nama ?? $kunjungan->penjamin }} / {{ $kunjungan->sep ?? '-' }}</td></tr>
                    <tr><td class="pl-0">Cara Masuk</td><td>: {{ $kunjungan->cara_masuk ?? '-' }}</td></tr>
                    <tr><td class="pl-0">ID Encounter</td><td>: {{ $kunjungan->idencounter ?? '-' }}</td></tr>
                </table>
            </div>
            <div class="col-md-4">
                <h6 class="font-weight-bold text-primary">Status, Pemulangan &amp; Petugas</h6>
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="pl-0" style="width:42%;">Status Kunjungan</td><td>: {{ $kunjungan->status == 1 ? 'Aktif' : ($kunjungan->status == 2 ? 'Selesai / Pulang' : ($kunjungan->status == 99 ? 'Batal' : $kunjungan->status)) }}</td></tr>
                    <tr><td class="pl-0">Status Pulang</td><td>: {{ $kunjungan->status_pulang ?? '-' }}</td></tr>
                    <tr><td class="pl-0">Alasan / Tujuan</td><td>: {{ $kunjungan->alasan_pulang ?? '-' }}</td></tr>
                    <tr><td class="pl-0">Kode Transfer Ranap</td><td>: {{ $kunjungan->kode_transfer ?? '-' }}</td></tr>
                    <tr><td class="pl-0">User Pendaftaran</td><td>: {{ $kunjungan->pic1?->name ?? '-' }}</td></tr>
                    <tr><td class="pl-0">User Pemulangan</td><td>: {{ $kunjungan->pic2?->name ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </x-adminlte-card>

    {{-- 2. BAGIAN PERAWAT (TRIASE & ASESMEN KEPERAWATAN) --}}
    <x-adminlte-card theme="info" title="2. Isian Perawat (Triase RM2-IGD &amp; Asesmen Keperawatan)" icon="fas fa-user-nurse" collapsible>
        <div class="row text-sm">
            <div class="col-md-6 border-right">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="font-weight-bold text-info mb-0">A. Triase Gawat Darurat (RM2-IGD)</h6>
                    <a href="{{ route('print.triase.igd', $kunjungan->kode) }}" target="_blank" class="btn btn-xs btn-outline-info">
                        <i class="fas fa-print"></i> PDF Triase
                    </a>
                </div>
                @if ($triase)
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td class="pl-0" style="width:36%;">Level Triase</td><td>: <strong>Level {{ $triase->level_triase ?? '-' }}</strong></td></tr>
                        <tr><td class="pl-0">Keluhan Utama</td><td>: {{ $triase->keluhan_utama ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Transportasi / Rujukan</td><td>: {{ $asesmen?->transportasi ?? '-' }} / {{ $asesmen?->rujukan_igd ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Kondisi Tiba</td><td>: {{ $asesmen?->kondisi_datang ?? '-' }}</td></tr>
                        <tr><td class="pl-0">TTV</td><td>: TD {{ $triase->tekanan_darah ?? '-' }} mmHg | N {{ $triase->nadi ?? '-' }} | RR {{ $triase->pernafasan ?? '-' }} | S {{ $triase->suhu ?? '-' }}°C | SpO2 {{ $triase->spo2 ?? '-' }}%</td></tr>
                        <tr><td class="pl-0">GCS</td><td>: E{{ $triase->gcs_e ?? '-' }} V{{ $triase->gcs_v ?? '-' }} M{{ $triase->gcs_m ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Perawat / Dokter</td><td>: {{ $triase->perawat_igd ?? '-' }} / {{ $triase->dokter_igd ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Waktu Asesmen</td><td>: {{ $triase->waktu_asesmen?->format('d-m-Y H:i') ?? '-' }}</td></tr>
                    </table>
                @else
                    <p class="text-muted mb-0">Belum ada data triase IGD.</p>
                @endif
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="font-weight-bold text-info mb-0">B. Asesmen Keperawatan IGD</h6>
                    <a href="{{ route('print.asesmen.keperawatan.igd', $kunjungan->kode) }}" target="_blank" class="btn btn-xs btn-outline-info">
                        <i class="fas fa-print"></i> PDF Keperawatan
                    </a>
                </div>
                @if ($askep)
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td class="pl-0" style="width:36%;">Perawat Pengisi</td><td>: {{ $askep->perawat_igd ?? $askep->pic ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Jam Asesmen</td><td>: {{ $askep->jam_asesmen?->format('d-m-Y H:i') ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Skrining Gizi / BSA</td><td>: {{ $askep->skrining_gizi['hasil'] ?? '-' }} (IMT: {{ $askep->skrining_gizi['imt'] ?? '-' }}, BSA: {{ $askep->bsa_anak ?? '-' }} m²)</td></tr>
                        <tr><td class="pl-0">Risiko Jatuh</td><td>: {{ $askep->risiko_jatuh['kesimpulan'] ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Risiko Decubitus</td><td>: {{ $askep->risiko_decubitus === null ? '-' : ($askep->risiko_decubitus ? 'Berisiko' : 'Tidak Berisiko') }}</td></tr>
                        <tr><td class="pl-0">Nyeri</td><td>: {{ $askep->asesmen_nyeri['nyeri'] ?? '-' }} (Skala: {{ $askep->asesmen_nyeri['skala'] ?? '-' }})</td></tr>
                        <tr><td class="pl-0">Masalah Keperawatan</td><td>: {{ !empty($askep->masalah_keperawatan) ? implode(', ', $askep->masalah_keperawatan) : '-' }}</td></tr>
                    </table>
                @else
                    <p class="text-muted mb-0">Belum ada data asesmen keperawatan IGD.</p>
                @endif
            </div>
        </div>
    </x-adminlte-card>

    {{-- 3. BAGIAN DOKTER (ASESMEN MEDIS, PENUNJANG, TINDAKAN, DISCHARGE, RESUME) --}}
    <x-adminlte-card theme="success" title="3. Isian Dokter (Asesmen Medis RM3-IGD, Penunjang, Tindakan, Discharge &amp; Resume)" icon="fas fa-user-md" collapsible>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="font-weight-bold text-success mb-0">A. Asesmen Awal Medis IGD (RM3-IGD)</h6>
            <div>
                <a href="{{ route('print.asesmen.igd', $kunjungan->kode) }}" target="_blank" class="btn btn-xs btn-outline-success">
                    <i class="fas fa-print"></i> PDF RM3-IGD
                </a>
                <a href="{{ route('print.discharge.planning.igd', $kunjungan->kode) }}" target="_blank" class="btn btn-xs btn-outline-success">
                    <i class="fas fa-print"></i> PDF Discharge
                </a>
                <a href="{{ route('print.resume.medis.igd', $kunjungan->kode) }}" target="_blank" class="btn btn-xs btn-outline-success">
                    <i class="fas fa-print"></i> PDF Resume Medis
                </a>
            </div>
        </div>

        @if ($asesmen)
            <div class="row text-sm mb-3">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td class="pl-0" style="width:36%;">Dokter Jaga</td><td>: <strong>{{ $asesmen->dokter_jaga ?? '-' }}</strong></td></tr>
                        <tr><td class="pl-0">Jenis Kasus</td><td>: {{ !empty($asesmen->jenis_kasus) ? implode(', ', $asesmen->jenis_kasus) : '-' }}</td></tr>
                        <tr><td class="pl-0">Keluhan Utama</td><td>: {{ $asesmen->keluhan_utama ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Keluhan Penyerta</td><td>: {{ $asesmen->keluhan_penyerta ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Alergi</td><td>: {{ $asesmen->status_alergi ?? 'Tidak' }} {{ $asesmen->alergi_keterangan ? '(' . $asesmen->alergi_keterangan . ')' : '' }}</td></tr>
                        <tr><td class="pl-0">Rasional Klinis</td><td>: {{ $asesmen->rasional_klinis ?? '-' }}</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td class="pl-0" style="width:36%;">Diagnosa Kerja</td><td>: <strong>{{ $asesmen->diagnosa_kerja ?? '-' }}</strong></td></tr>
                        <tr><td class="pl-0">Diagnosa Banding</td><td>: {{ $asesmen->diagnosa_banding ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Rencana Asuhan</td><td>: {{ $asesmen->rencana_asuhan ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Instruksi</td><td>: {{ $asesmen->instruksi ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Kondisi Keluar RS</td><td>: {{ $asesmen->kondisi_keluar_rs ?? '-' }}</td></tr>
                        <tr><td class="pl-0">Tindak Lanjut</td><td>: {{ !empty($asesmen->tindak_lanjut) ? implode(', ', $asesmen->tindak_lanjut) : '-' }} {{ $asesmen->rujuk_ke ? '-> ' . $asesmen->rujuk_ke : '' }}</td></tr>
                    </table>
                </div>
            </div>
        @else
            <p class="text-muted text-sm">Belum ada data asesmen awal medis IGD.</p>
        @endif

        @if ($kunjungan->diagnosas->isNotEmpty())
            <h6 class="font-weight-bold text-sm">Diagnosis ICD-10 Terstruktur</h6>
            <table class="table table-bordered table-sm text-sm mb-3">
                <thead class="bg-light">
                    <tr><th>Jenis</th><th>Kode ICD-10</th><th>Nama Diagnosis</th><th>Verifikasi</th></tr>
                </thead>
                <tbody>
                    @foreach ($kunjungan->diagnosas as $diag)
                        <tr>
                            <td>{{ strtoupper($diag->jenis) }}</td>
                            <td><strong>{{ $diag->kode_icd10 }}</strong></td>
                            <td>{{ $diag->nama_icd10 }}</td>
                            <td>{{ $diag->verification_status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="row text-sm">
            <div class="col-md-6">
                <h6 class="font-weight-bold">B. Layanan &amp; Tindakan ({{ $kunjungan->layanans->count() }})</h6>
                <table class="table table-bordered table-sm mb-0">
                    <thead class="bg-light">
                        <tr><th>Tindakan (ICD-9)</th><th>Pelaksana</th><th class="text-right">Qty</th><th class="text-right">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($kunjungan->layanans as $lay)
                            <tr>
                                <td>{{ $lay->nama }} @if($lay->kode_icd9)<small class="text-muted">({{ $lay->kode_icd9 }})</small>@endif</td>
                                <td>{{ $lay->pelaksana ?? $lay->pic }}</td>
                                <td class="text-right">{{ $lay->jumlah }}</td>
                                <td class="text-right">{{ money($lay->subtotal, 'IDR') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada tindakan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="font-weight-bold">C. Order Penunjang Lab / Rad ({{ $kunjungan->penunjangOrders->count() }})</h6>
                <table class="table table-bordered table-sm mb-0">
                    <thead class="bg-light">
                        <tr><th>Jenis</th><th>Pemeriksaan</th><th>Hasil</th><th>Interpretasi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($kunjungan->penunjangOrders as $ord)
                            <tr>
                                <td><span class="badge badge-{{ $ord->jenis === 'LAB' ? 'info' : 'purple' }}">{{ $ord->jenis }}</span></td>
                                <td>{{ $ord->nama_pemeriksaan }}</td>
                                <td>{{ $ord->nilai_hasil ?? '-' }}</td>
                                <td>{{ $ord->interpretasi ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada order penunjang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </x-adminlte-card>

    {{-- 4. BAGIAN FARMASI --}}
    <x-adminlte-card theme="warning" title="4. Isian Farmasi (Resep Dokter &amp; Pelayanan Obat)" icon="fas fa-pills" collapsible>
        <div class="row text-sm">
            <div class="col-md-6">
                <h6 class="font-weight-bold">A. Resep Obat Dokter</h6>
                <table class="table table-bordered table-sm mb-0">
                    <thead class="bg-light">
                        <tr><th>Nama Obat</th><th>Jml</th><th>Aturan Pakai</th><th>Keterangan</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($kunjungan->resepobat?->resepobatdetails ?? [] as $ro)
                            <tr>
                                <td>{{ $ro->nama }}</td>
                                <td>{{ $ro->jumlah }}</td>
                                <td>{{ $ro->frekuensi }} {{ $ro->waktu }}</td>
                                <td>{{ $ro->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada resep dokter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="font-weight-bold">B. Obat Diserahkan Farmasi (PIC: {{ $kunjungan->resepfarmasi?->pic ?? '-' }})</h6>
                <table class="table table-bordered table-sm mb-0">
                    <thead class="bg-light">
                        <tr><th>Nama Obat (KFA)</th><th>Jml</th><th>Aturan Pakai</th><th class="text-right">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($kunjungan->resepfarmasidetails as $rf)
                            <tr>
                                <td>{{ $rf->nama }} @if($rf->kode_kfa)<small class="text-muted">({{ $rf->kode_kfa }})</small>@endif</td>
                                <td>{{ $rf->jumlah }}</td>
                                <td>{{ $rf->frekuensi }} {{ $rf->waktu }}</td>
                                <td class="text-right">{{ money($rf->subtotal ?? 0, 'IDR') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada obat diserahkan farmasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </x-adminlte-card>
</div>
