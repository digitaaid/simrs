@section('plugins.Select2', true)

<div class="row">
    <x-loading-overlay />
    <x-flash-message />

    {{-- navigasi --}}
    <div class="col-md-3 onepage-nav">
        <x-nav-label-pasien :kunjungan="$kunjungan" />
        <x-adminlte-card theme="secondary" title="Navigasi RM IGD" body-class="p-0">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="#datapasien" class="nav-link">
                        <i class="fas fa-users"></i> Data Pasien (Pendaftaran)
                        @if ($kunjungan)
                            <span class="badge bg-success float-right">{{ $kunjungan->nama }}</span>
                        @else
                            <span class="badge bg-danger float-right">Belum Daftar</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#kunjunganigd" class="nav-link">
                        <i class="fas fa-ambulance"></i> Kunjungan IGD
                        @if ($kunjungan)
                            @switch($kunjungan->status)
                                @case(1)
                                    <span class="badge bg-warning float-right">{{ $kunjungan->status }}. Aktif</span>
                                @break
                                @case(2)
                                    <span class="badge bg-success float-right">{{ $kunjungan->status }}. Selesai</span>
                                @break
                                @case(99)
                                    <span class="badge bg-danger float-right">{{ $kunjungan->status }}. Batal</span>
                                @break
                                @default
                            @endswitch
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#suratkontrol" class="nav-link">
                        <i class="fas fa-file-medical"></i> Surat Kontrol &amp; SPRI
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#modalsep" class="nav-link">
                        <i class="fas fa-file-medical"></i> SEP
                        @if ($kunjungan?->sep)
                            <span class="badge bg-success float-right">{{ $kunjungan->sep }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#identitas" class="nav-link">
                        <i class="fas fa-user-injured"></i> Identitas Pasien
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#triaseigd" class="nav-link">
                        <i class="fas fa-ambulance"></i> Triase Gawat Darurat
                        @if ($kunjungan?->triaseigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#asesmenigd" class="nav-link">
                        <i class="fas fa-file-medical"></i> Asesmen Awal Medis IGD
                        @if ($kunjungan?->asesmenigd?->jam_asesmen || $kunjungan?->asesmenigd?->keluhan_utama)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#asesmenkeperawatanigd" class="nav-link">
                        <i class="fas fa-user-nurse"></i> Asesmen Keperawatan IGD
                        @if ($kunjungan?->asesmenkeperawatanigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#observasiigd" class="nav-link">
                        <i class="fas fa-clipboard-check"></i> Observasi IGD
                        @if ($kunjungan?->observasiigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#grafik" class="nav-link">
                        <i class="fas fa-chart-line"></i> Grafik (RM7.22-RI)
                        <span class="badge bg-info float-right">{{ $kunjungan?->grafik_episode?->count() ?? 0 }} Data</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#implementasievaluasi" class="nav-link">
                        <i class="fas fa-user-nurse"></i> Implementasi &amp; Evaluasi
                        <span class="badge bg-info float-right">{{ $kunjungan?->implementasi_evaluasi_episode?->count() ?? 0 }} Catatan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#handover" class="nav-link">
                        <i class="fas fa-exchange-alt"></i> Hand Over Pasien
                        <span class="badge bg-info float-right">{{ $kunjungan?->hand_over_episode?->count() ?? 0 }} Catatan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#dischargeplanning" class="nav-link">
                        <i class="fas fa-clipboard-check"></i> Discharge Planning
                        @if ($kunjungan?->dischargeplanningigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#resumemedisigd" class="nav-link">
                        <i class="fas fa-file-medical-alt"></i> Resume Medis IGD
                        @if ($kunjungan?->resumemedisigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#spri" class="nav-link">
                        <i class="fas fa-hospital-user"></i> Surat Perintah Rawat Inap
                        @if ($kunjungan?->spri_episode)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#perintahlisan" class="nav-link">
                        <i class="fas fa-phone-volume"></i> SBAR-TBAK / Perintah Lisan
                        <span class="badge bg-info float-right">{{ $kunjungan?->perintah_lisan_episode?->count() ?? 0 }} Catatan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#layanan" class="nav-link">
                        <i class="fas fa-hand-holding-medical"></i> Layanan &amp; Tindakan
                        <span class="badge bg-success float-right">{{ money($kunjungan?->layanans?->sum('subtotal') ?? 0, 'IDR') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#penunjang" class="nav-link">
                        <i class="fas fa-x-ray"></i> Penunjang (Lab / Rad)
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#laboratorium" class="nav-link">
                        <i class="fas fa-flask"></i> Hasil Laboratorium
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#radiologi" class="nav-link">
                        <i class="fas fa-x-ray"></i> Hasil Radiologi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#penunjanglainnya" class="nav-link">
                        <i class="fas fa-file-medical"></i> Penunjang Lainnya
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#resepobat" class="nav-link">
                        <i class="fas fa-prescription-bottle-alt"></i> Resep Obat Dokter
                        <span class="badge bg-success float-right">{{ money($kunjungan?->resepfarmasidetails?->sum('subtotal') ?? 0, 'IDR') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#pemulanganpasien" class="nav-link">
                        <i class="fas fa-ambulance"></i> Pemulangan Pasien
                        @if ($kunjungan?->tgl_pulang)
                            <span class="badge bg-success float-right">{{ $kunjungan->tgl_pulang }}</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum Pulang</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#invoiceigd" class="nav-link">
                        <i class="fas fa-file-invoice-dollar"></i> Invoice IGD
                        <span class="badge bg-success float-right">{{ money(($kunjungan?->layanans?->sum('subtotal') ?? 0) + ($kunjungan?->resepfarmasidetails?->sum('subtotal') ?? 0), 'IDR') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#berkasigd" class="nav-link">
                        <i class="fas fa-folder-open"></i> Berkas IGD
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#satusehatigd" class="nav-link">
                        <i class="fas fa-cloud-upload-alt"></i> SatuSehat &amp; Casemix
                    </a>
                </li>
            </ul>
            <x-slot name="footerSlot">
                <a href="{{ route('rekammedis.igd') }}?tanggal={{ $kunjungan?->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d') }}">
                    <x-adminlte-button class="btn-xs mb-1" label="Kembali" theme="danger" icon="fas fa-arrow-left" />
                </a>
                <a href="{{ route('print.berkas.igd', $kunjungan->kode) }}" target="_blank">
                    <x-adminlte-button class="btn-xs mb-1" label="PDF Berkas" theme="success" icon="fas fa-print" />
                </a>
                @if ($kunjungan && $kunjungan->status == 1)
                    <x-adminlte-button wire:click='batal'
                        wire:confirm='Apakah anda yakin ingin membatalkan kunjungan IGD ini ?' label="Batal"
                        class="btn-xs mb-1" icon="fas fa-times" theme="danger" />
                @endif
            </x-slot>
        </x-adminlte-card>
    </div>

    {{-- form --}}
    <div class="col-md-9 onepage-content">
        <div id="datapasien">
            @livewire('pendaftaran.modal-pasien-rajal', ['lazy' => true])
        </div>
        <div id="kunjunganigd">
            @livewire('igd.modal-kunjungan-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="suratkontrol">
            @livewire('pendaftaran.modal-suratkontrol', ['kunjungan' => $kunjungan, 'lazy' => true])
        </div>
        <div id="modalsep">
            @livewire('pendaftaran.modal-sep', ['kunjungan' => $kunjungan, 'lazy' => true])
        </div>
        <div id="identitas">
            @livewire('igd.modal-identitas-pasien', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="triaseigd">
            @livewire('igd.modal-triase-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="asesmenigd">
            @livewire('igd.modal-asesmen-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="asesmenkeperawatanigd">
            @livewire('igd.modal-asesmen-keperawatan-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="observasiigd">
            @livewire('igd.modal-observasi-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="grafik">
            @livewire('ranap.modal-grafik-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        <div id="implementasievaluasi">
            @livewire('ranap.modal-implementasi-evaluasi-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        <div id="handover">
            @livewire('ranap.modal-hand-over-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        <div id="dischargeplanning">
            @livewire('igd.modal-discharge-planning-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="resumemedisigd">
            @livewire('igd.modal-resume-medis-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="spri">
            @livewire('ranap.modal-spri', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        <div id="perintahlisan">
            @livewire('ranap.modal-perintah-lisan-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        <div id="layanan">
            @livewire('igd.modal-layanan-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="penunjang">
            @livewire('igd.modal-penunjang-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        @include('livewire.partials.hasil-penunjang-modals', ['kunjungan' => $kunjungan])
        <div id="resepobat">
            @livewire('igd.modal-resep-dokter-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="pemulanganpasien">
            @livewire('igd.modal-pemulangan-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="invoiceigd">
            <x-adminlte-card theme="primary" title="Nota Pembayaran Pasien">
                <iframe src="{{ route('print.notarajalf', $kunjungan->kode) }}" width="100%" height="500"
                    frameborder="0"></iframe>
            </x-adminlte-card>
        </div>
        <div id="berkasigd">
            @livewire('igd.modal-berkas-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>

        <div id="satusehatigd">
            @php
                $pasien = $kunjungan->pasien;
                $triase = $kunjungan->triaseigd;
                $asesmen = $kunjungan->asesmenigd;
                $askep = $kunjungan->asesmenkeperawatanigd;
                $dp = $kunjungan->dischargeplanningigd;
                $resume = $kunjungan->resumemedisigd;
            @endphp
            {{-- PENGIRIMAN BUNDLE SATUSEHAT IGD --}}
            <x-adminlte-card theme="dark" title="Pengiriman Bundle SatuSehat &amp; Casemix IGD" icon="fas fa-cloud-upload-alt" collapsible="collapsed">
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
    </div>
</div>
