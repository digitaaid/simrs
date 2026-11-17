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

    {{-- 5. PENGIRIMAN BUNDLE SATUSEHAT IGD --}}
    <x-adminlte-card theme="dark" title="5. Pengiriman Bundle SatuSehat IGD (Semua Resource IGD)" icon="fas fa-cloud-upload-alt">
        @if (flash()->message)
            <div class="alert alert-{{ flash()->class }} py-2 text-sm">
                {{ flash()->message }}
            </div>
        @endif

        <h6 class="font-weight-bold text-sm mb-2">A. Prasyarat ID SatuSehat</h6>
        <div class="row text-sm mb-3">
            @foreach ($readiness['checks'] ?? [] as $check)
                <div class="col-md-3 mb-2">
                    <div class="border rounded p-2 h-100 {{ $check['ok'] ? 'border-success bg-light' : 'border-danger bg-light' }}">
                        <div class="font-weight-bold">
                            <i class="fas {{ $check['ok'] ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }}"></i>
                            {{ $check['label'] }}
                        </div>
                        <small class="text-muted text-break">{{ $check['value'] }}</small>
                    </div>
                </div>
            @endforeach
        </div>

        <h6 class="font-weight-bold text-sm mb-2">B. Form Kelengkapan &amp; Edit Data Bundle IGD (Dapat Diubah / Dilengkapi oleh Rekam Medis)</h6>

        {{-- 1. ENCOUNTER --}}
        <div class="card card-outline {{ ($readiness['ready'] ?? false) ? 'card-success' : 'card-danger' }} mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">
                    1. <code>Encounter</code> — Kunjungan IGD (EMER) <span class="badge badge-danger">Wajib</span>
                </h6>
                <span class="badge badge-{{ ($readiness['ready'] ?? false) ? 'success' : 'danger' }}">
                    {{ ($readiness['ready'] ?? false) ? 'Siap' : 'Belum Lengkap' }}
                </span>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="row">
                    <div class="col-md-3 form-group mb-2">
                        <label class="mb-0"><code>identifier.value</code> (Kode Kunjungan)</label>
                        <input type="text" class="form-control form-control-sm" value="{{ $kunjungan->kode }}" readonly>
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="mb-0"><code>class</code> &amp; <code>status</code></label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">EMER</span></div>
                            <select class="form-control" wire:model="encounter_status">
                                <option value="arrived">arrived</option>
                                <option value="triaged">triaged</option>
                                <option value="in-progress">in-progress</option>
                                <option value="finished">finished</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="mb-0"><code>subject</code> (Patient / ID SatuSehat)</label>
                        <input type="text" class="form-control form-control-sm {{ $pasien?->idpatient ? '' : 'is-invalid' }}"
                            value="{{ $kunjungan->nama }} ({{ $pasien?->idpatient ?? 'Belum Sync' }})" readonly>
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="mb-0"><code>serviceProvider</code> (Organization ID)</label>
                        <input type="text" class="form-control form-control-sm"
                            value="{{ $readiness['checks']['organization']['value'] ?? '-' }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group mb-2">
                        <label class="mb-0"><code>participant[ATND]</code> (Dokter / Practitioner)</label>
                        <select class="form-control form-control-sm {{ $kunjungan->dokters?->idpractitioner ? '' : 'is-invalid' }}" wire:model="dokter">
                            <option value="">-- Pilih Dokter --</option>
                            @foreach ($dokters as $kodeDok => $namaDok)
                                <option value="{{ $kodeDok }}">{{ $namaDok }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Practitioner ID: {{ $kunjungan->dokters?->idpractitioner ?? 'Belum ada' }}</small>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="mb-0"><code>location</code> (Unit IGD / Location ID)</label>
                        <select class="form-control form-control-sm {{ $kunjungan->units?->idlocation ? '' : 'is-invalid' }}" wire:model="unit">
                            <option value="">-- Pilih Unit IGD --</option>
                            @foreach ($units as $kodeUnit => $namaUnit)
                                <option value="{{ $kodeUnit }}">{{ $namaUnit }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Location ID: {{ $kunjungan->units?->idlocation ?? 'Belum ada' }} | History: {{ $kunjungan->lokasiHistories->count() }} titik</small>
                    </div>
                    <div class="col-md-2 form-group mb-2">
                        <label class="mb-0"><code>period.start</code> (Tgl Masuk)</label>
                        <input type="datetime-local" class="form-control form-control-sm {{ $tgl_masuk ? '' : 'is-invalid' }}" wire:model="tgl_masuk">
                    </div>
                    <div class="col-md-2 form-group mb-2">
                        <label class="mb-0"><code>period.end</code> (Tgl Pulang)</label>
                        <input type="datetime-local" class="form-control form-control-sm" wire:model="tgl_pulang">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 form-group mb-1">
                        <label class="mb-0">Cara Masuk</label>
                        <select class="form-control form-control-sm" wire:model="cara_masuk">
                            <option value="">-- Pilih Cara Masuk --</option>
                            <option value="gp">Rujukan FKTP (gp)</option>
                            <option value="hosp-trans">Rujukan FKRTL (hosp-trans)</option>
                            <option value="mp">Rujukan Spesialis (mp)</option>
                            <option value="outp">Dari Rawat Jalan (outp)</option>
                            <option value="inp">Dari Rawat Inap (inp)</option>
                            <option value="emd">Dari Rawat Darurat (emd)</option>
                            <option value="born">Lahir di RS (born)</option>
                            <option value="other">Datang Sendiri / Lainnya (other)</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group mb-1">
                        <label class="mb-0">Penjamin &amp; No. SEP</label>
                        <div class="input-group input-group-sm">
                            <select class="form-control" wire:model="jaminan">
                                <option value="">-- Penjamin --</option>
                                @foreach ($jaminans as $kodeJam => $namaJam)
                                    <option value="{{ $kodeJam }}">{{ $namaJam }}</option>
                                @endforeach
                            </select>
                            <input type="text" class="form-control" wire:model="sep" placeholder="No. SEP">
                        </div>
                    </div>
                    <div class="col-md-3 form-group mb-1">
                        <label class="mb-0"><code>hospitalization.dischargeDisposition</code></label>
                        <select class="form-control form-control-sm" wire:model="status_pulang">
                            <option value="">-- Belum Pulang --</option>
                            <option value="1">1 - home (Persetujuan Dokter)</option>
                            <option value="2">2 - other-hcf (Dirujuk)</option>
                            <option value="3">3 - aadvice (APS)</option>
                            <option value="4">4 - exp (Meninggal)</option>
                            <option value="5">5 - oth (Lain-lain)</option>
                            <option value="6">6 - hosp (Transfer Rawat Inap)</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group mb-1">
                        <label class="mb-0"><code>dischargeDisposition.text</code></label>
                        <input type="text" class="form-control form-control-sm" wire:model="alasan_pulang" placeholder="Keterangan keluar RS / transfer...">
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. CONDITION (DIAGNOSIS) --}}
        <div class="card card-outline {{ $kunjungan->diagnosas->isNotEmpty() ? 'card-success' : 'card-danger' }} mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">
                    2. <code>Condition</code> — Diagnosis Awal, Kerja &amp; Banding (ICD-10) <span class="badge badge-danger">Wajib</span>
                </h6>
                <div>
                    <button type="button" class="btn btn-xs btn-primary mr-1" wire:click="tambahDiagnosa">
                        <i class="fas fa-plus"></i> Tambah Diagnosis
                    </button>
                    <span class="badge badge-{{ $kunjungan->diagnosas->isNotEmpty() ? 'success' : 'danger' }}">
                        {{ $kunjungan->diagnosas->isNotEmpty() ? 'Siap (' . $kunjungan->diagnosas->count() . ')' : 'Belum Disimpan' }}
                    </span>
                </div>
            </div>
            <div class="card-body py-2 text-sm">
                @foreach ($diagnosas_edit as $idx => $diag)
                    <div class="row mb-1 align-items-end">
                        <div class="col-md-2 form-group mb-1">
                            <label class="mb-0">Jenis</label>
                            <select class="form-control form-control-sm" wire:model="diagnosas_edit.{{ $idx }}.jenis">
                                <option value="awal">Awal / Masuk</option>
                                <option value="kerja">Kerja</option>
                                <option value="banding">Banding</option>
                                <option value="sekunder">Sekunder</option>
                            </select>
                        </div>
                        <div class="col-md-2 form-group mb-1">
                            <label class="mb-0">Kode ICD-10</label>
                            <input type="text" class="form-control form-control-sm {{ !empty($diag['kode_icd10']) ? '' : 'is-invalid' }}"
                                wire:model="diagnosas_edit.{{ $idx }}.kode_icd10" placeholder="cth: A09">
                        </div>
                        <div class="col-md-5 form-group mb-1">
                            <label class="mb-0">Nama Diagnosis</label>
                            <input type="text" class="form-control form-control-sm {{ !empty($diag['nama_icd10']) ? '' : 'is-invalid' }}"
                                wire:model="diagnosas_edit.{{ $idx }}.nama_icd10" placeholder="Nama diagnosis ICD-10...">
                        </div>
                        <div class="col-md-2 form-group mb-1">
                            <label class="mb-0">Verifikasi</label>
                            <select class="form-control form-control-sm" wire:model="diagnosas_edit.{{ $idx }}.verification_status">
                                <option value="confirmed">Confirmed</option>
                                <option value="provisional">Provisional</option>
                                <option value="differential">Differential</option>
                            </select>
                        </div>
                        <div class="col-md-1 form-group mb-1 text-center">
                            <button type="button" class="btn btn-xs btn-danger" wire:click="hapusDiagnosa({{ $idx }})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 3. OBSERVATION (VITAL SIGN & RISIKO JATUH) --}}
        @php $vitalOk = $sistole || $nadi || $pernafasan || $suhu; @endphp
        <div class="card card-outline {{ $vitalOk ? 'card-success' : 'card-danger' }} mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">
                    3. <code>Observation</code> — Kesadaran, Tanda Vital &amp; Risiko Jatuh <span class="badge badge-danger">Wajib</span>
                </h6>
                <span class="badge badge-{{ $vitalOk ? 'success' : 'danger' }}">{{ $vitalOk ? 'Siap' : 'Belum Diisi' }}</span>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="row">
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">Sistole (mmHg)</label>
                        <input type="text" class="form-control form-control-sm {{ $sistole ? '' : 'is-invalid' }}" wire:model="sistole" placeholder="120">
                    </div>
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">Diastole (mmHg)</label>
                        <input type="text" class="form-control form-control-sm {{ $diastole ? '' : 'is-invalid' }}" wire:model="diastole" placeholder="80">
                    </div>
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">Nadi (x/mnt)</label>
                        <input type="text" class="form-control form-control-sm {{ $nadi ? '' : 'is-invalid' }}" wire:model="nadi" placeholder="80">
                    </div>
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">Pernafasan (x/mnt)</label>
                        <input type="text" class="form-control form-control-sm {{ $pernafasan ? '' : 'is-invalid' }}" wire:model="pernafasan" placeholder="20">
                    </div>
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">Suhu (&deg;C)</label>
                        <input type="text" class="form-control form-control-sm {{ $suhu ? '' : 'is-invalid' }}" wire:model="suhu" placeholder="36.5">
                    </div>
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">Risiko Jatuh</label>
                        <select class="form-control form-control-sm" wire:model="risiko_jatuh_kesimpulan">
                            <option value="">-- Pilih --</option>
                            <option value="Resiko Rendah">Resiko Rendah</option>
                            <option value="Resiko Sedang">Resiko Sedang</option>
                            <option value="Resiko Tinggi">Resiko Tinggi</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-1">
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">GCS E</label>
                        <input type="text" class="form-control form-control-sm" wire:model="gcs_e" placeholder="4">
                    </div>
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">GCS V</label>
                        <input type="text" class="form-control form-control-sm" wire:model="gcs_v" placeholder="5">
                    </div>
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">GCS M</label>
                        <input type="text" class="form-control form-control-sm" wire:model="gcs_m" placeholder="6">
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. CAREPLAN (RENCANA RAWAT & INSTRUKSI) --}}
        <div class="card card-outline {{ ($rencana_asuhan || $instruksi) ? 'card-success' : 'card-secondary' }} mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">4. <code>CarePlan</code> — Rencana Rawat &amp; Instruksi Medik/Keperawatan</h6>
                <span class="badge badge-{{ ($rencana_asuhan || $instruksi) ? 'success' : 'secondary' }}">
                    {{ ($rencana_asuhan || $instruksi) ? 'Siap' : 'Kosong' }}
                </span>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="row">
                    <div class="col-md-6 form-group mb-1">
                        <label class="mb-0">Rencana Rawat / Asuhan</label>
                        <textarea rows="2" class="form-control form-control-sm" wire:model="rencana_asuhan" placeholder="Belum diisi di Asesmen Medis"></textarea>
                    </div>
                    <div class="col-md-6 form-group mb-1">
                        <label class="mb-0">Instruksi Medik &amp; Keperawatan</label>
                        <textarea rows="2" class="form-control form-control-sm" wire:model="instruksi" placeholder="Belum diisi di Asesmen Medis"></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5. PROCEDURE (TINDAKAN) --}}
        @php $tindakanIcd9 = $kunjungan->layanans->filter(fn ($l) => !empty($l->kode_icd9)); @endphp
        <div class="card card-outline {{ $tindakanIcd9->isNotEmpty() ? 'card-success' : 'card-secondary' }} mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">5. <code>Procedure</code> — Tindakan / Prosedur Medis (ICD-9-CM)</h6>
                <span class="badge badge-{{ $tindakanIcd9->isNotEmpty() ? 'success' : 'secondary' }}">
                    {{ $tindakanIcd9->isNotEmpty() ? 'Siap (' . $tindakanIcd9->count() . ')' : 'Kosong' }}
                </span>
            </div>
            <div class="card-body py-2 text-sm">
                @forelse ($layanans_edit as $idx => $lay)
                    <div class="row mb-1">
                        <div class="col-md-2 form-group mb-1">
                            <label class="mb-0">Kode ICD-9-CM</label>
                            <input type="text" class="form-control form-control-sm {{ !empty($lay['kode_icd9']) ? '' : 'border-warning' }}"
                                wire:model="layanans_edit.{{ $idx }}.kode_icd9" placeholder="cth: 99.29">
                        </div>
                        <div class="col-md-6 form-group mb-1">
                            <label class="mb-0">Nama Tindakan</label>
                            <input type="text" class="form-control form-control-sm" wire:model="layanans_edit.{{ $idx }}.nama">
                        </div>
                        <div class="col-md-4 form-group mb-1">
                            <label class="mb-0">Pelaksana</label>
                            <input type="text" class="form-control form-control-sm" wire:model="layanans_edit.{{ $idx }}.pelaksana">
                        </div>
                    </div>
                @empty
                    <input type="text" class="form-control form-control-sm" value="" placeholder="Tidak ada tindakan / layanan diinput" readonly>
                @endforelse
            </div>
        </div>

        {{-- 6. PENUNJANG (LAB / RADIOLOGI) --}}
        <div class="card card-outline {{ $kunjungan->penunjangOrders->isNotEmpty() ? 'card-success' : 'card-secondary' }} mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">6. <code>ServiceRequest / Observation / DiagnosticReport</code> — Penunjang Lab &amp; Radiologi</h6>
                <span class="badge badge-{{ $kunjungan->penunjangOrders->isNotEmpty() ? 'success' : 'secondary' }}">
                    {{ $kunjungan->penunjangOrders->isNotEmpty() ? 'Siap (' . $kunjungan->penunjangOrders->count() . ')' : 'Kosong' }}
                </span>
            </div>
            <div class="card-body py-2 text-sm">
                @forelse ($penunjang_edit as $idx => $ord)
                    <div class="row mb-1">
                        <div class="col-md-2 form-group mb-1">
                            <label class="mb-0">Kode LOINC ({{ $ord['jenis'] }})</label>
                            <input type="text" class="form-control form-control-sm" wire:model="penunjang_edit.{{ $idx }}.kode_loinc" placeholder="58410-2">
                        </div>
                        <div class="col-md-4 form-group mb-1">
                            <label class="mb-0">Pemeriksaan</label>
                            <input type="text" class="form-control form-control-sm" wire:model="penunjang_edit.{{ $idx }}.nama_pemeriksaan">
                        </div>
                        <div class="col-md-3 form-group mb-1">
                            <label class="mb-0">Hasil</label>
                            <input type="text" class="form-control form-control-sm" wire:model="penunjang_edit.{{ $idx }}.nilai_hasil" placeholder="Nilai hasil...">
                        </div>
                        <div class="col-md-3 form-group mb-1">
                            <label class="mb-0">Interpretasi</label>
                            <input type="text" class="form-control form-control-sm" wire:model="penunjang_edit.{{ $idx }}.interpretasi" placeholder="Normal / Kesan...">
                        </div>
                    </div>
                @empty
                    <input type="text" class="form-control form-control-sm" value="" placeholder="Tidak ada order penunjang Lab / Radiologi" readonly>
                @endforelse
            </div>
        </div>

        {{-- 7. MEDICATION (FARMASI) --}}
        @php $obatKfa = $kunjungan->resepfarmasidetails->filter(fn ($r) => !empty($r->kode_kfa)); @endphp
        <div class="card card-outline {{ $obatKfa->isNotEmpty() ? 'card-success' : 'card-secondary' }} mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">7. <code>Medication / MedicationRequest / MedicationDispense</code> — Obat Farmasi (KFA)</h6>
                <span class="badge badge-{{ $obatKfa->isNotEmpty() ? 'success' : 'secondary' }}">
                    {{ $obatKfa->isNotEmpty() ? 'Siap (' . $obatKfa->count() . ')' : 'Kosong' }}
                </span>
            </div>
            <div class="card-body py-2 text-sm">
                @forelse ($obat_edit as $idx => $rf)
                    <div class="row mb-1">
                        <div class="col-md-2 form-group mb-1">
                            <label class="mb-0">Kode KFA</label>
                            <input type="text" class="form-control form-control-sm {{ !empty($rf['kode_kfa']) ? '' : 'border-warning' }}"
                                wire:model="obat_edit.{{ $idx }}.kode_kfa" placeholder="Kode KFA...">
                        </div>
                        <div class="col-md-4 form-group mb-1">
                            <label class="mb-0">Nama Obat</label>
                            <input type="text" class="form-control form-control-sm" wire:model="obat_edit.{{ $idx }}.nama">
                        </div>
                        <div class="col-md-2 form-group mb-1">
                            <label class="mb-0">Jumlah</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $rf['jumlah'] }}" readonly>
                        </div>
                        <div class="col-md-2 form-group mb-1">
                            <label class="mb-0">Frekuensi</label>
                            <input type="text" class="form-control form-control-sm" wire:model="obat_edit.{{ $idx }}.frekuensi">
                        </div>
                        <div class="col-md-2 form-group mb-1">
                            <label class="mb-0">Waktu</label>
                            <input type="text" class="form-control form-control-sm" wire:model="obat_edit.{{ $idx }}.waktu">
                        </div>
                    </div>
                @empty
                    <input type="text" class="form-control form-control-sm" value="" placeholder="Tidak ada obat diserahkan farmasi" readonly>
                @endforelse
            </div>
        </div>

        {{-- 8. DISCHARGE PLANNING (RENCANA PULANG) --}}
        <div class="card card-outline {{ $dp ? 'card-success' : 'card-secondary' }} mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">8. <code>Observation &amp; CarePlan</code> — Perencanaan Pemulangan Pasien</h6>
                <span class="badge badge-{{ $dp ? 'success' : 'secondary' }}">{{ $dp ? 'Siap' : 'Kosong' }}</span>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="row">
                    <div class="col-md-4 form-group mb-1">
                        <label class="mb-0">Kriteria Pemulangan</label>
                        <input type="text" class="form-control form-control-sm" wire:model="kriteria_pemulangan" placeholder="Belum diisi">
                    </div>
                    <div class="col-md-4 form-group mb-1">
                        <label class="mb-0">Rencana Lanjutan Perawatan</label>
                        <input type="text" class="form-control form-control-sm" wire:model="lanjutan_perawatan" placeholder="Belum diisi">
                    </div>
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">Tgl Kontrol</label>
                        <input type="date" class="form-control form-control-sm" wire:model="kontrol_tanggal">
                    </div>
                    <div class="col-md-2 form-group mb-1">
                        <label class="mb-0">Unit Kontrol</label>
                        <input type="text" class="form-control form-control-sm" wire:model="kontrol_unit" placeholder="Poli tujuan...">
                    </div>
                </div>
            </div>
        </div>

        @php
            $mandatoryMissing = collect($bundleChecklist)->where('required', true)->where('status', 'missing')->isNotEmpty();
        @endphp

        <div class="mb-3 d-flex align-items-center flex-wrap">
            <button type="button" class="btn btn-sm btn-primary" wire:click="simpanPerubahanRmIgd"
                wire:confirm="Simpan perubahan data RM IGD?">
                <i class="fas fa-save"></i> Simpan Perubahan RM IGD
            </button>
            <button type="button" class="btn btn-sm btn-success ml-2" wire:click="kirimBundleSatuSehat"
                wire:confirm="Kirim Bundle Pelayanan IGD ke SatuSehat sekarang?"
                @if (!($readiness['ready'] ?? false) || $mandatoryMissing) disabled title="Lengkapi ID SatuSehat & data wajib terlebih dahulu" @endif>
                <i class="fas fa-paper-plane"></i> Kirim Bundle SatuSehat IGD
            </button>
            <button type="button" class="btn btn-sm btn-outline-info ml-2" wire:click="toggleBundlePreview">
                <i class="fas fa-code"></i> {{ $showBundlePreview ? 'Tutup Preview JSON' : 'Preview JSON Bundle' }}
            </button>
            @if (!($readiness['ready'] ?? false) || $mandatoryMissing)
                <small class="text-danger ml-2">
                    <i class="fas fa-exclamation-triangle"></i> Lengkapi prasyarat ID SatuSehat &amp; komponen wajib, lalu klik Simpan sebelum mengirim Bundle.
                </small>
            @endif
            <div wire:loading wire:target="simpanPerubahanRmIgd,kirimBundleSatuSehat,toggleBundlePreview" class="d-inline-block ml-2 text-sm">
                <span class="spinner-border spinner-border-sm text-primary"></span> Memproses...
            </div>
        </div>

        @if ($showBundlePreview)
            <div class="mb-3">
                <pre class="bg-dark text-light p-3 rounded text-xs" style="max-height: 360px; overflow-y: auto;">{{ $bundlePreviewJson }}</pre>
            </div>
        @endif

        <h6 class="font-weight-bold text-sm">Riwayat Pengiriman SatuSehat ({{ $kunjungan->satusehatLogs->count() }})</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Resource</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>SatuSehat ID</th>
                        <th>Keterangan / Error</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjungan->satusehatLogs->sortByDesc('created_at') as $log)
                        <tr>
                            <td>{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td><strong>{{ $log->resource_type }}</strong></td>
                            <td>{{ $log->method }}</td>
                            <td>
                                <span class="badge badge-{{ $log->status === 'success' ? 'success' : ($log->status === 'failed' ? 'danger' : 'secondary') }}">
                                    {{ strtoupper($log->status) }}
                                </span>
                            </td>
                            <td>{{ $log->satusehat_id ?? '-' }}</td>
                            <td>{{ $log->error_message ?? ($log->synced_at ? 'Tersinkronisasi' : '-') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada riwayat pengiriman SatuSehat untuk kunjungan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-adminlte-card>
</div>
