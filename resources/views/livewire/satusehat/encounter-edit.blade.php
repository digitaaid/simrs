<div class="row">
    <div class="col-md-12">
        <x-flash-message />
    </div>

    @if (!$kunjungan)
        <div class="col-md-12">
            <x-adminlte-card title="Encounter Tidak Ditemukan" theme="warning" icon="fas fa-exclamation-triangle">
                <p class="mb-3">
                    Data kunjungan dengan Encounter ID <code>{{ $idencounter }}</code> tidak ditemukan di database lokal.
                </p>
                <a href="{{ route('satusehat.encounter') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Encounter
                </a>
            </x-adminlte-card>
        </div>
    @else
        @php
            $serviceMeta = match ($serviceType) {
                'igd' => ['label' => 'IGD (EMER)', 'badge' => 'badge-danger', 'icon' => 'fas fa-ambulance', 'theme' => 'danger'],
                'ranap' => ['label' => 'Rawat Inap (IMP)', 'badge' => 'badge-info', 'icon' => 'fas fa-procedures', 'theme' => 'info'],
                default => ['label' => 'Rawat Jalan (AMB)', 'badge' => 'badge-primary', 'icon' => 'fas fa-walking', 'theme' => 'primary'],
            };
            $readyCount = collect($checklist)->where('status', 'ready')->count();
            $totalChecklist = count($checklist);
        @endphp

        {{-- Navigasi Kiri (Onepage Nav) --}}
        <div class="col-md-3 onepage-nav">
            <x-nav-label-pasien :antrian="$kunjungan->antrian" :kunjungan="$kunjungan" />

            <x-adminlte-card theme="secondary" title="Navigasi SatuSehat" body-class="p-0">
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="#encounter-master" class="nav-link">
                            <i class="fas fa-id-card"></i> Identitas & Master ID
                            <span class="badge {{ $readiness['ready'] ? 'bg-success' : 'bg-danger' }} float-right">
                                {{ $readiness['ready'] ? 'Siap' : 'Belum' }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#kelengkapan" class="nav-link">
                            <i class="fas fa-tasks"></i> Checklist FHIR
                            <span class="badge bg-primary float-right">
                                {{ $readyCount }}/{{ $totalChecklist }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#detail-pelayanan" class="nav-link">
                            <i class="{{ $serviceMeta['icon'] }}"></i> Variabel {{ strtoupper($serviceType) }}
                            <span class="badge {{ $serviceMeta['badge'] }} float-right">
                                {{ $serviceMeta['label'] }}
                            </span>
                        </a>
                    </li>
                    @if ($serviceType === 'rajal')
                        <li class="nav-item">
                            <a href="#erm-satusehat-rajal" class="nav-link">
                                <i class="fas fa-file-medical-alt"></i> ERM SatuSehat Rajal
                                <span class="badge {{ $kunjungan->asesmenrajal?->status_asesmen_dokter ? 'bg-success' : 'bg-warning' }} float-right">
                                    {{ $kunjungan->asesmenrajal?->status_asesmen_dokter ? 'Lengkap' : 'Isi ERM' }}
                                </span>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a href="#diagnosa" class="nav-link">
                            <i class="fas fa-notes-medical"></i> Diagnosis (Condition)
                            @if ($kunjungan->idconditition)
                                <span class="badge bg-success float-right">Synced</span>
                            @else
                                <span class="badge bg-info float-right">{{ $kunjungan->diagnosas->count() }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tindakan" class="nav-link">
                            <i class="fas fa-procedures"></i> Tindakan (Procedure)
                            <span class="badge bg-info float-right">{{ $kunjungan->layanans->count() }} Item</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#penunjang" class="nav-link">
                            <i class="fas fa-flask"></i> Penunjang (Lab/Rad)
                            <span class="badge bg-info float-right">{{ $kunjungan->penunjangOrders->count() }} Order</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#farmasi" class="nav-link">
                            <i class="fas fa-pills"></i> Farmasi & Obat (KFA)
                            <span class="badge bg-info float-right">{{ $kunjungan->resepfarmasidetails->count() }} Item</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#log-satusehat" class="nav-link">
                            <i class="fas fa-history"></i> Riwayat Log
                            <span class="badge bg-secondary float-right">{{ $kunjungan->satusehatLogs->count() }}</span>
                        </a>
                    </li>
                </ul>

                <x-slot name="footerSlot">
                    <a href="{{ route('satusehat.encounter') }}" class="btn btn-xs btn-danger mb-1">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    @if (!$kunjungan->idconditition)
                        <button type="button" wire:click="syncCondition" wire:loading.attr="disabled"
                            wire:target="syncCondition" class="btn btn-xs btn-warning mb-1">
                            <i class="fas fa-notes-medical mr-1"></i> Kirim Condition
                        </button>
                    @endif
                    @if ($serviceType === 'igd')
                        <button type="button" wire:click="syncEncounterIgd" wire:loading.attr="disabled"
                            wire:target="syncEncounterIgd" class="btn btn-xs btn-info mb-1">
                            <i class="fas fa-sync mr-1"></i> Update Encounter IGD
                        </button>
                        <button type="button" wire:click="sendIgdBundle" wire:loading.attr="disabled"
                            wire:target="sendIgdBundle" class="btn btn-xs btn-primary mb-1">
                            <i class="fas fa-paper-plane mr-1"></i> Kirim Bundle IGD
                        </button>
                    @endif
                    <div wire:loading class="mt-1 small text-primary">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        Memproses...
                    </div>
                </x-slot>
            </x-adminlte-card>
        </div>

        {{-- Konten Kanan (Onepage Content Sections) --}}
        <div class="col-md-9 onepage-content">
            {{-- Section 1: Identitas & Master ID --}}
            <div id="encounter-master">
                <x-adminlte-card title="Identitas Encounter & Kesiapan Master ID" theme="secondary"
                    icon="fas fa-id-card">
                    <x-slot name="toolsSlot">
                        <span class="badge {{ $serviceMeta['badge'] }}">{{ $serviceMeta['label'] }}</span>
                    </x-slot>

                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th width="145">Encounter ID</th>
                                    <td><code>{{ $kunjungan->idencounter }}</code></td>
                                </tr>
                                <tr>
                                    <th>Kode Kunjungan</th>
                                    <td><strong>{{ $kunjungan->kode }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Unit / Poli</th>
                                    <td>{{ $kunjungan->units?->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Dokter (DPJP)</th>
                                    <td>{{ $kunjungan->dokters?->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Waktu Kunjungan</th>
                                    <td>
                                        Masuk: {{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d/m/Y H:i') : '-' }}
                                        <br>
                                        Pulang: {{ $kunjungan->tgl_pulang ? \Carbon\Carbon::parse($kunjungan->tgl_pulang)->format('d/m/Y H:i') : 'Belum Pulang' }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-2 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="small text-uppercase">Kesiapan Master ID SatuSehat</strong>
                                    @if ($readiness['ready'])
                                        <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Siap</span>
                                    @else
                                        <span class="badge badge-danger"><i class="fas fa-exclamation-circle mr-1"></i> Belum Lengkap</span>
                                    @endif
                                </div>
                                @foreach ($readiness['checks'] as $key => $check)
                                    <div class="d-flex justify-content-between align-items-center border-top py-1 small">
                                        <span>{{ $check['label'] }}</span>
                                        <span class="text-right">
                                            @if ($check['ok'])
                                                <span class="badge badge-success">{{ $check['value'] }}</span>
                                            @else
                                                <span class="badge badge-warning">{{ $check['value'] }}</span>
                                                @if ($key === 'patient' && $kunjungan->pasien?->nik)
                                                    <button type="button" wire:click="syncPatientIhs"
                                                        wire:loading.attr="disabled" wire:target="syncPatientIhs"
                                                        class="btn btn-xs btn-info ml-1">
                                                        <i class="fas fa-sync"></i> Sync IHS
                                                    </button>
                                                @endif
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </x-adminlte-card>
            </div>

            {{-- Section 2: Checklist Resource FHIR --}}
            <div id="kelengkapan">
                <x-adminlte-card title="Kelengkapan Variabel & Resource SatuSehat ({{ strtoupper($serviceType) }})"
                    theme="primary" icon="fas fa-tasks">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th width="40" class="text-center">#</th>
                                    <th width="170">Resource FHIR</th>
                                    <th width="140">Sumber Data</th>
                                    <th width="200">Variabel / Komponen</th>
                                    <th>Data SIMRS Saat Ini</th>
                                    <th width="105" class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($checklist as $row)
                                    @php
                                        $statusBadge = match ($row['status'] ?? 'empty') {
                                            'ready' => ['Siap / Terisi', 'badge-success'],
                                            'missing' => ['Wajib Diisi', 'badge-danger'],
                                            default => ['Opsional', 'badge-secondary'],
                                        };
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $row['no'] }}</td>
                                        <td><code>{{ $row['resource'] }}</code></td>
                                        <td>{{ $row['bagian'] }}</td>
                                        <td>
                                            <strong>{{ $row['judul'] }}</strong>
                                            @if (!empty($row['required']))
                                                <span class="badge badge-light border ml-1">Wajib</span>
                                            @endif
                                        </td>
                                        <td>{{ $row['isi'] }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $statusBadge[1] }}">{{ $statusBadge[0] }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-adminlte-card>
            </div>

            {{-- Section 3: Detail Variabel Pelayanan (IGD / Rawat Jalan / Rawat Inap) --}}
            <div id="detail-pelayanan">
                @if ($serviceType === 'igd')
                    @php
                        $triase = $kunjungan->triaseigd;
                        $asesmenIgd = $kunjungan->asesmenigd;
                    @endphp
                    <x-adminlte-card title="Detail Variabel IGD (Triase, Asesmen & Riwayat Lokasi)" theme="danger"
                        icon="fas fa-ambulance">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <h6 class="font-weight-bold border-bottom pb-1">Triase IGD</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="110">Level Triase</th><td>{{ $triase?->level_triase ?? '-' }}</td></tr>
                                    <tr><th>Keluhan Utama</th><td>{{ $triase?->keluhan_utama ?? '-' }}</td></tr>
                                    <tr><th>GCS</th><td>{{ $triase?->gcs_e ? "E{$triase->gcs_e} V{$triase->gcs_v} M{$triase->gcs_m}" : '-' }}</td></tr>
                                    <tr><th>Tanda Vital</th><td>TD: {{ $triase?->sistole ? "{$triase->sistole}/{$triase->diastole}" : '-' }}, Nadi: {{ $triase?->nadi ?? '-' }}, RR: {{ $triase?->pernafasan ?? '-' }}, Suhu: {{ $triase?->suhu ?? '-' }}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-4 mb-2">
                                <h6 class="font-weight-bold border-bottom pb-1">Asesmen Dokter IGD</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="110">Diagnosa Kerja</th><td>{{ $asesmenIgd?->diagnosa_kerja ?? '-' }}</td></tr>
                                    <tr><th>Rencana Asuhan</th><td>{{ $asesmenIgd?->rencana_asuhan ?? '-' }}</td></tr>
                                    <tr><th>Instruksi</th><td>{{ $asesmenIgd?->instruksi ?? '-' }}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-4 mb-2">
                                <h6 class="font-weight-bold border-bottom pb-1">Riwayat Lokasi IGD ({{ $kunjungan->lokasiHistories->count() }})</h6>
                                @forelse ($kunjungan->lokasiHistories as $hist)
                                    <div class="small border-bottom py-1">
                                        <strong>{{ $hist->nama_lokasi }}</strong>
                                        <span class="text-muted">({{ $hist->id_location ?: 'No Location ID' }})</span><br>
                                        <span class="text-muted">
                                            {{ $hist->waktu_mulai ? \Carbon\Carbon::parse($hist->waktu_mulai)->format('d/m H:i') : '-' }}
                                            &ndash;
                                            {{ $hist->waktu_selesai ? \Carbon\Carbon::parse($hist->waktu_selesai)->format('d/m H:i') : 'Aktif' }}
                                        </span>
                                    </div>
                                @empty
                                    <div class="small text-muted">Belum ada riwayat perpindahan lokasi IGD.</div>
                                @endforelse
                            </div>
                        </div>
                    </x-adminlte-card>
                @elseif ($serviceType === 'ranap')
                    @php
                        $asesmenRanap = $kunjungan->asesmenranap;
                        $resumeRanap = $kunjungan->resume_ranap;
                    @endphp
                    <x-adminlte-card title="Detail Variabel Rawat Inap (Ruangan, Asesmen, CPPT & Resume)" theme="info"
                        icon="fas fa-procedures">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <h6 class="font-weight-bold border-bottom pb-1">Ruangan & Tempat Tidur</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="110">Ruangan</th><td>{{ $kunjungan->beds?->namaruang ?? ($kunjungan->units?->nama ?? '-') }}</td></tr>
                                    <tr><th>Nomor Bed</th><td>{{ $kunjungan->beds?->nomorbed ?? ($kunjungan->bed_id ?: '-') }}</td></tr>
                                    <tr><th>Kelas</th><td>{{ $kunjungan->kelas ?: '-' }}</td></tr>
                                    <tr><th>Status Pulang</th><td>{{ $kunjungan->status_pulang ?: '-' }}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-4 mb-2">
                                <h6 class="font-weight-bold border-bottom pb-1">Asesmen & Monitoring</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="110">Asesmen Awal</th><td>{{ $asesmenRanap ? 'Tersedia' : 'Belum diisi' }}</td></tr>
                                    <tr><th>Jumlah CPPT</th><td>{{ $kunjungan->cppt_ranap->count() }} entri</td></tr>
                                    <tr><th>Grafik TTV</th><td>{{ $kunjungan->grafik_ranap->count() }} catatan</td></tr>
                                    <tr><th>Discharge Plan</th><td>{{ $kunjungan->discharge_planning_ranap ? 'Tersedia' : 'Belum diisi' }}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-4 mb-2">
                                <h6 class="font-weight-bold border-bottom pb-1">Resume Medis Ranap</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="110">Diag Primer</th><td>{{ $resumeRanap?->diagnosis_primer ?? ($kunjungan->diagnosa1 ?? '-') }}</td></tr>
                                    <tr><th>Tindakan/Op</th><td>{{ $resumeRanap?->tindakan_operasi ?? '-' }}</td></tr>
                                    <tr><th>Kondisi Pulang</th><td>{{ $resumeRanap?->kondisi_pulang ?? '-' }}</td></tr>
                                    <tr><th>Cara Pulang</th><td>{{ $resumeRanap?->cara_pulang ?? '-' }}</td></tr>
                                </table>
                            </div>
                        </div>
                    </x-adminlte-card>
                @else
                    @php
                        $rajal = $kunjungan->asesmenrajal;
                    @endphp
                    <x-adminlte-card title="Detail Variabel Rawat Jalan (Asesmen Rajal, SNOMED & Tindak Lanjut)"
                        theme="primary" icon="fas fa-walking">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <h6 class="font-weight-bold border-bottom pb-1">Anamnesis & SNOMED-CT</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="120">Keluhan Utama</th><td>{{ $rajal?->keluhan_utama ?? '-' }}</td></tr>
                                    <tr><th>SNOMED Keluhan</th><td>{{ $rajal?->keluhan_utama_snomed_code ? "{$rajal->keluhan_utama_snomed_code} ({$rajal->keluhan_utama_snomed_term})" : '-' }}</td></tr>
                                    <tr><th>Riwayat Penyakit</th><td>{{ $rajal?->riwayat_penyakit ?? '-' }}</td></tr>
                                    <tr><th>Riwayat Alergi</th><td>{{ $rajal?->riwayat_alergi ?? '-' }}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-4 mb-2">
                                <h6 class="font-weight-bold border-bottom pb-1">Tanda Vital & Antropometri</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="120">Tekanan Darah</th><td>{{ $rajal?->sistole ? "{$rajal->sistole}/{$rajal->distole} mmHg" : '-' }}</td></tr>
                                    <tr><th>Nadi / RR</th><td>{{ $rajal?->denyut_jantung ?? '-' }} x/m | {{ $rajal?->pernapasan ?? '-' }} x/m</td></tr>
                                    <tr><th>Suhu / SpO2</th><td>{{ $rajal?->suhu ?? '-' }} °C | {{ $rajal?->spo2 ?? '-' }} %</td></tr>
                                    <tr><th>BB / TB / BMI</th><td>{{ $rajal?->berat_badan ?? '-' }} kg / {{ $rajal?->tinggi_badan ?? '-' }} cm / {{ $rajal?->bmi ?? '-' }}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-4 mb-2">
                                <h6 class="font-weight-bold border-bottom pb-1">Rencana & Tindak Lanjut</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="120">Rencana Medis</th><td>{{ $rajal?->rencana_medis ?? '-' }}</td></tr>
                                    <tr><th>Diet / Edukasi</th><td>{{ $rajal?->ada_diet ? ($rajal->diet_snomed_code ?: 'Ya') : '-' }} / {{ $rajal?->ada_edukasi ? ($rajal->edukasi_snomed_code ?: 'Ya') : '-' }}</td></tr>
                                    <tr><th>Jadwal Kontrol</th><td>{{ $rajal?->jadwal_kontrol ? \Carbon\Carbon::parse($rajal->jadwal_kontrol)->format('d/m/Y') : '-' }}</td></tr>
                                    <tr><th>Cara Pulang</th><td>{{ $rajal?->cara_pulang ?? '-' }} ({{ $rajal?->kondisi_saat_keluar ?? '-' }})</td></tr>
                                </table>
                            </div>
                        </div>
                    </x-adminlte-card>
                @endif
            </div>

            @if ($serviceType === 'rajal')
                {{-- Section 3b: Modul ERM SatuSehat Rawat Jalan --}}
                <div id="erm-satusehat-rajal">
                    @livewire('satusehat.erm-satusehat-rajal', ['kunjungan' => $kunjungan], key('erm-satusehat-rajal-' . $kunjungan->id))
                </div>
            @endif

            {{-- Section 4: Diagnosis (Condition) --}}
            <div id="diagnosa">
                <x-adminlte-card title="Diagnosis ICD-10 (Condition)" theme="secondary" icon="fas fa-notes-medical">
                    <x-slot name="toolsSlot">
                        @if ($kunjungan->idconditition)
                            <span class="badge badge-success">Condition ID: {{ $kunjungan->idconditition }}</span>
                        @else
                            <button type="button" wire:click="syncCondition" wire:loading.attr="disabled"
                                wire:target="syncCondition" class="btn btn-xs btn-warning">
                                <i class="fas fa-sync mr-1"></i> Kirim Condition
                            </button>
                        @endif
                    </x-slot>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Jenis</th>
                                    <th>Kode ICD-10</th>
                                    <th>Nama Diagnosa</th>
                                    <th>Condition ID</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kunjungan->diagnosas as $diag)
                                    <tr>
                                        <td><span class="badge badge-info">{{ strtoupper($diag->jenis) }}</span></td>
                                        <td><code>{{ $diag->kode_icd10 }}</code></td>
                                        <td>{{ $diag->nama_icd10 }}</td>
                                        <td><code>{{ $diag->id_condition ?: '-' }}</code></td>
                                    </tr>
                                @empty
                                    @if ($kunjungan->asesmenrajal?->icd1 || $kunjungan->diagnosa1)
                                        <tr>
                                            <td><span class="badge badge-primary">PRIMER</span></td>
                                            <td colspan="2">{{ $kunjungan->asesmenrajal?->icd1 ?? $kunjungan->diagnosa1 }}</td>
                                            <td><code>{{ $kunjungan->idconditition ?: '-' }}</code></td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-2">Belum ada diagnosis ICD-10 tercatat.</td>
                                        </tr>
                                    @endif
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-adminlte-card>
            </div>

            {{-- Section 5: Tindakan / Procedure --}}
            <div id="tindakan">
                <x-adminlte-card title="Tindakan & Prosedur Medis (Procedure - ICD-9-CM)" theme="secondary"
                    icon="fas fa-procedures">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama Layanan / Tindakan</th>
                                    <th>Kode ICD-9-CM</th>
                                    <th>Klasifikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kunjungan->layanans as $layanan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $layanan->nama }}</td>
                                        <td><code>{{ $layanan->kode_icd9 ?: '-' }}</code></td>
                                        <td>{{ $layanan->klasifikasi ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-2">Tidak ada tindakan / layanan tercatat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-adminlte-card>
            </div>

            {{-- Section 6: Pemeriksaan Penunjang --}}
            <div id="penunjang">
                <x-adminlte-card title="Pemeriksaan Penunjang (Lab & Radiologi)" theme="secondary" icon="fas fa-flask">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Jenis</th>
                                    <th>Nama Pemeriksaan</th>
                                    <th>Hasil</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kunjungan->penunjangOrders as $order)
                                    <tr>
                                        <td><span class="badge badge-info">{{ $order->jenis }}</span></td>
                                        <td>{{ $order->nama_pemeriksaan }}</td>
                                        <td>{{ $order->nilai_hasil ?: '-' }}</td>
                                        <td>{{ $order->status ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-2">Tidak ada order pemeriksaan penunjang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-adminlte-card>
            </div>

            {{-- Section 7: Farmasi & Obat (KFA) --}}
            <div id="farmasi">
                <x-adminlte-card title="Farmasi & Obat (Medication - Kode KFA)" theme="secondary" icon="fas fa-pills">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode Resep</th>
                                    <th>Nama Obat</th>
                                    <th>Kode KFA</th>
                                    <th>Jumlah</th>
                                    <th>Aturan Pakai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kunjungan->resepfarmasidetails as $obat)
                                    <tr>
                                        <td>{{ $obat->koderesep }}</td>
                                        <td>{{ $obat->nama }}</td>
                                        <td>
                                            @if ($obat->kode_kfa)
                                                <code>{{ $obat->kode_kfa }}</code>
                                            @else
                                                <span class="badge badge-warning">Belum Ada KFA</span>
                                            @endif
                                        </td>
                                        <td>{{ $obat->jumlah }} {{ $obat->satuan }}</td>
                                        <td>{{ $obat->aturanpakai ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-2">Tidak ada resep obat tercatat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-adminlte-card>
            </div>

            {{-- Section 8: Riwayat Log Pengiriman SatuSehat --}}
            <div id="log-satusehat">
                <x-adminlte-card title="Riwayat Log Pengiriman SatuSehat" theme="secondary" icon="fas fa-history">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover mb-0">
                            <thead class="thead-light">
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
                                @forelse ($kunjungan->satusehatLogs as $log)
                                    <tr>
                                        <td>{{ $log->synced_at ? $log->synced_at->format('d/m/Y H:i:s') : ($log->created_at?->format('d/m/Y H:i:s') ?? '-') }}</td>
                                        <td><code>{{ $log->resource_type }}</code></td>
                                        <td><span class="badge badge-light border">{{ $log->method }}</span></td>
                                        <td>
                                            <span class="badge {{ $log->status === 'success' ? 'badge-success' : 'badge-danger' }}">
                                                {{ $log->status }}
                                            </span>
                                        </td>
                                        <td><code>{{ $log->satusehat_id ?: '-' }}</code></td>
                                        <td>{{ $log->error_message ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            Belum ada riwayat log pengiriman SatuSehat untuk kunjungan ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-adminlte-card>
            </div>
        </div>
    @endif
</div>
