<div class="row">
    <x-flash-message />

    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6" style="cursor: pointer;" wire:click="setJenisPelayanan('')">
                <div class="{{ $jenisPelayanan === '' ? 'border border-success rounded shadow-sm' : '' }}">
                    <x-adminlte-small-box title="{{ $summary->total ?? 0 }}" text="Total Kunjungan" theme="success"
                        icon="fas fa-hospital-user" />
                </div>
            </div>
            <div class="col-lg-3 col-6" style="cursor: pointer;" wire:click="setJenisPelayanan('rajal')">
                <div class="{{ $jenisPelayanan === 'rajal' ? 'border border-primary rounded shadow-sm' : '' }}">
                    <x-adminlte-small-box title="{{ $summary->rajal ?? 0 }}" text="Rawat Jalan" theme="primary"
                        icon="fas fa-walking" />
                </div>
            </div>
            <div class="col-lg-3 col-6" style="cursor: pointer;" wire:click="setJenisPelayanan('ranap')">
                <div class="{{ $jenisPelayanan === 'ranap' ? 'border border-info rounded shadow-sm' : '' }}">
                    <x-adminlte-small-box title="{{ $summary->ranap ?? 0 }}" text="Rawat Inap" theme="info"
                        icon="fas fa-procedures" />
                </div>
            </div>
            <div class="col-lg-3 col-6" style="cursor: pointer;" wire:click="setJenisPelayanan('igd')">
                <div class="{{ $jenisPelayanan === 'igd' ? 'border border-danger rounded shadow-sm' : '' }}">
                    <x-adminlte-small-box title="{{ $summary->igd ?? 0 }}" text="IGD" theme="danger"
                        icon="fas fa-ambulance" />
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Data Kunjungan Encounter SatuSehat" theme="secondary" icon="fas fa-notes-medical">
            <x-slot name="toolsSlot">
                <span wire:loading class="badge badge-warning mr-2">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Memuat...
                </span>
                <span class="badge badge-light mr-2">
                    {{ $kunjungans->total() }} Kunjungan
                </span>
                <button type="button" wire:click="openSendModal()" class="btn btn-xs btn-primary mr-1"
                    title="Buka modal kirim Encounter ke SatuSehat">
                    <i class="fas fa-paper-plane mr-1"></i> Kirim Encounter
                </button>
                <button type="button" wire:click="setHariIni" class="btn btn-xs btn-info mr-1"
                    title="Tampilkan kunjungan hari ini">
                    <i class="fas fa-calendar-day mr-1"></i> Hari Ini
                </button>
                <button type="button" wire:click="resetFilter" class="btn btn-xs btn-default"
                    title="Reset semua filter">
                    <i class="fas fa-undo mr-1"></i> Reset
                </button>
            </x-slot>

            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold mb-1">Cari Kunjungan</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" wire:model.live.debounce.400ms="search" class="form-control"
                            placeholder="Nama / No RM / Kode Kunjungan / NIK / SEP">
                    </div>
                </div>

                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold mb-1">Jenis Pelayanan</label>
                    <select wire:model.live="jenisPelayanan" class="form-control form-control-sm">
                        <option value="">Semua Pelayanan</option>
                        <option value="rajal">Rawat Jalan</option>
                        <option value="ranap">Rawat Inap</option>
                        <option value="igd">IGD</option>
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold mb-1">Tanggal Kunjungan</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                        <input type="date" wire:model.live="tanggalperiksa" class="form-control">
                        @if ($tanggalperiksa)
                            <div class="input-group-append">
                                <button type="button" wire:click="clearTanggal" class="btn btn-default"
                                    title="Cari semua tanggal">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold mb-1">Status Encounter</label>
                    <select wire:model.live="filterSync" class="form-control form-control-sm">
                        <option value="">Semua Status</option>
                        <option value="synced">Sudah Sync Encounter</option>
                        <option value="unsynced">Belum Sync Encounter</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-nowrap">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Jenis</th>
                            <th>Tgl Masuk</th>
                            <th>Kode</th>
                            <th>EncounterId</th>
                            <th>No RM</th>
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>PatientId</th>
                            <th>Dokter</th>
                            <th>PractitionerId</th>
                            <th>Unit</th>
                            <th>LocationId</th>
                            <th>Diag 1</th>
                            <th>Condition</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kunjungans as $item)
                            @php
                                $jenisBadge = match ((string) $item->jeniskunjungan) {
                                    '5' => ['IGD', 'badge-danger'],
                                    '6' => ['Rawat Inap', 'badge-info'],
                                    default => ['Rawat Jalan', 'badge-primary'],
                                };
                                $diagDisplay = $item->asesmenrajal?->icd1;
                                if (!$diagDisplay && $item->diagnosas->isNotEmpty()) {
                                    $firstDiag = $item->diagnosas->first();
                                    $diagDisplay = trim(($firstDiag->kode_icd10 ?? '') . ' - ' . ($firstDiag->nama_icd10 ?? ''), ' -');
                                }
                                if (!$diagDisplay) {
                                    $diagDisplay = $item->diagnosa1;
                                }
                            @endphp
                            <tr>
                                <td>{{ $kunjungans->firstItem() + $loop->index }}</td>
                                <td>
                                    <span class="badge {{ $jenisBadge[1] }}">{{ $jenisBadge[0] }}</span>
                                </td>
                                <td>{{ $item->tgl_masuk ? \Carbon\Carbon::parse($item->tgl_masuk)->format('Y-m-d H:i') : '-' }}</td>
                                <td>{{ $item->kode }}</td>
                                <td>
                                    @if ($item->idencounter)
                                        <a class="badge badge-primary"
                                            href="{{ route('satusehat.encounter.edit', $item->idencounter) }}">
                                            {{ $item->idencounter }}
                                        </a>
                                        @if (!in_array((string) $item->jeniskunjungan, ['5', '6'], true))
                                            <button type="button" wire:click="openSendModal('{{ $item->kode }}')"
                                                wire:loading.attr="disabled"
                                                wire:target="openSendModal('{{ $item->kode }}')"
                                                class="btn btn-xs btn-success" title="Kirim / Update Bundle Rawat Jalan ke SatuSehat">
                                                <i class="fas fa-layer-group"></i>
                                            </button>
                                        @endif
                                    @else
                                        <span class="badge badge-secondary">Belum Sync</span>
                                        <button type="button" wire:click="openSendModal('{{ $item->kode }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="openSendModal('{{ $item->kode }}')"
                                            class="btn btn-xs btn-warning" title="Kirim Encounter / Bundle ke SatuSehat">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    @endif
                                </td>
                                <td>{{ $item->norm }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->pasien?->nik ?? '-' }}</td>
                                <td>
                                    @if ($item->pasien?->idpatient)
                                        <span class="badge badge-success">{{ $item->pasien->idpatient }}</span>
                                    @else
                                        <span class="badge badge-warning">Belum Sync</span>
                                    @endif
                                    @if ($item->norm)
                                        <button type="button" wire:click="syncPatientIhs('{{ $item->norm }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="syncPatientIhs('{{ $item->norm }}')"
                                            class="btn btn-xs btn-info" title="Sync IHS Number (GET by NIK)">
                                            <i class="fas fa-sync"></i>
                                        </button>
                                        @if (!$item->pasien?->idpatient)
                                            <button type="button" wire:click="registerPatientSatuSehat('{{ $item->norm }}')"
                                                wire:loading.attr="disabled"
                                                wire:target="registerPatientSatuSehat('{{ $item->norm }}')"
                                                class="btn btn-xs btn-success" title="Daftarkan Patient ke SatuSehat">
                                                <i class="fas fa-user-plus"></i>
                                            </button>
                                        @endif
                                    @endif
                                </td>
                                <td>{{ $item->dokters?->nama ?? '-' }}</td>
                                <td>{{ $item->dokters?->idpractitioner ?? '-' }}</td>
                                <td>{{ $item->units?->nama ?? '-' }}</td>
                                <td>{{ $item->units?->idlocation ?? '-' }}</td>
                                <td>{{ $diagDisplay ?: '-' }}</td>
                                <td>
                                    @if ($item->idconditition)
                                        <span class="badge badge-success">{{ $item->idconditition }}</span>
                                    @else
                                        <span class="badge badge-secondary">-</span>
                                    @endif
                                    <button type="button" wire:click="createConditition('{{ $item->kode }}')"
                                        wire:loading.attr="disabled"
                                        wire:target="createConditition('{{ $item->kode }}')"
                                        class="btn btn-xs btn-warning" title="Sync Condition ke SatuSehat">
                                        <i class="fas fa-sync"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Tidak ada data kunjungan yang sesuai dengan filter.
                                    <div class="mt-2">
                                        <button type="button" wire:click="resetFilter" class="btn btn-xs btn-primary">
                                            <i class="fas fa-undo mr-1"></i> Reset Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($kunjungans->hasPages())
                <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap">
                    <div class="small text-muted mb-2">
                        Menampilkan {{ $kunjungans->firstItem() }} - {{ $kunjungans->lastItem() }} dari {{ $kunjungans->total() }} kunjungan
                    </div>
                    <div>
                        {{ $kunjungans->links() }}
                    </div>
                </div>
            @endif
        </x-adminlte-card>
    </div>

    @if ($showSendModal)
        <x-modal size="xl" title="Kirim Data Encounter ke SatuSehat" icon="fas fa-paper-plane" theme="primary"
            closeAction="closeSendModal">
            @if ($selectedKode === '')
                <div class="form-group mb-2">
                    <label class="small font-weight-bold mb-1">Pilih Kunjungan (Belum Sync Encounter / Rawat Jalan)</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" wire:model.live.debounce.300ms="modalKunjunganSearch" class="form-control"
                            placeholder="Cari Kode Kunjungan, No RM, atau Nama Pasien...">
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                    <table class="table table-sm table-bordered table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Kode</th>
                                <th>Jenis</th>
                                <th>Status</th>
                                <th>Tgl Masuk</th>
                                <th>No RM</th>
                                <th>Pasien</th>
                                <th>Unit / Dokter</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($modalKunjungans as $mk)
                                @php
                                    $mkJenis = match ((string) $mk->jeniskunjungan) {
                                        '5' => ['IGD', 'badge-danger'],
                                        '6' => ['Rawat Inap', 'badge-info'],
                                        default => ['Rawat Jalan', 'badge-primary'],
                                    };
                                @endphp
                                <tr>
                                    <td>{{ $mk->kode }}</td>
                                    <td><span class="badge {{ $mkJenis[1] }}">{{ $mkJenis[0] }}</span></td>
                                    <td>
                                        @if ($mk->idencounter)
                                            <span class="badge badge-success">Encounter OK</span>
                                        @else
                                            <span class="badge badge-secondary">Belum Sync</span>
                                        @endif
                                    </td>
                                    <td>{{ $mk->tgl_masuk ? \Carbon\Carbon::parse($mk->tgl_masuk)->format('Y-m-d H:i') : '-' }}</td>
                                    <td>{{ $mk->norm }}</td>
                                    <td>{{ $mk->nama }}</td>
                                    <td>
                                        <div>{{ $mk->units?->nama ?? '-' }}</div>
                                        <small class="text-muted">{{ $mk->dokters?->nama ?? '-' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" wire:click="selectKunjunganForModal('{{ $mk->kode }}')"
                                            class="btn btn-xs btn-primary">
                                            <i class="fas fa-check mr-1"></i> Pilih
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">
                                        Tidak ada kunjungan yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-light border d-flex justify-content-between align-items-center py-2 px-3 mb-2">
                    <div>
                        <span class="badge badge-primary mr-1">{{ $modalJenisLabel }}</span>
                        <strong>{{ $selectedKode }}</strong> &mdash; {{ $modalPasienNama }} (RM: {{ $modalNorm }})
                        @if ($modalHasEncounter)
                            <span class="badge badge-success ml-1">Encounter Sudah Sync</span>
                        @endif
                    </div>
                    <button type="button" wire:click="clearSelectedKunjungan" class="btn btn-xs btn-outline-secondary">
                        <i class="fas fa-exchange-alt mr-1"></i> Ganti Kunjungan
                    </button>
                </div>

                @if ($modalClassCode === 'AMB')
                    <div class="form-group mb-2">
                        <label class="small font-weight-bold mb-1">Metode Pengiriman Rawat Jalan</label>
                        <div class="btn-group btn-group-sm btn-block" role="group">
                            <button type="button" wire:click="$set('modalSendMode', 'bundle')"
                                class="btn {{ $modalSendMode === 'bundle' ? 'btn-primary' : 'btn-outline-primary' }}">
                                <i class="fas fa-layer-group mr-1"></i> Bundle Rawat Jalan Lengkap (Encounter + Asesmen Rajal)
                            </button>
                            <button type="button" wire:click="$set('modalSendMode', 'encounter')"
                                class="btn {{ $modalSendMode === 'encounter' ? 'btn-primary' : 'btn-outline-primary' }}">
                                <i class="fas fa-paper-plane mr-1"></i> Encounter Saja
                            </button>
                        </div>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-4 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Class Encounter</label>
                        <select wire:model="modalClassCode" class="form-control form-control-sm @error('modalClassCode') is-invalid @enderror">
                            <option value="AMB">AMB - Ambulatory (Rawat Jalan)</option>
                            <option value="IMP">IMP - Inpatient (Rawat Inap)</option>
                            <option value="EMER">EMER - Emergency (IGD)</option>
                        </select>
                        @error('modalClassCode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Status Encounter</label>
                        <select wire:model="modalEncounterStatus" class="form-control form-control-sm @error('modalEncounterStatus') is-invalid @enderror">
                            <option value="arrived">arrived</option>
                            <option value="triaged">triaged</option>
                            <option value="in-progress">in-progress</option>
                            <option value="onleave">onleave</option>
                            <option value="finished">finished</option>
                        </select>
                        @error('modalEncounterStatus') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Waktu Mulai (Period Start)</label>
                        <input type="datetime-local" wire:model="modalStart"
                            class="form-control form-control-sm @error('modalStart') is-invalid @enderror">
                        @error('modalStart') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Organization ID</label>
                        <input type="text" wire:model="modalOrganizationId"
                            class="form-control form-control-sm @error('modalOrganizationId') is-invalid @enderror"
                            placeholder="Organization ID SatuSehat">
                        @error('modalOrganizationId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Patient ID (IHS)</label>
                        <div class="input-group input-group-sm">
                            <input type="text" wire:model="modalPatientId"
                                class="form-control @error('modalPatientId') is-invalid @enderror"
                                placeholder="Patient ID SatuSehat">
                            @if ($modalNorm)
                                <div class="input-group-append">
                                    <button type="button" wire:click="syncPatientIhs('{{ $modalNorm }}')"
                                        wire:loading.attr="disabled"
                                        wire:target="syncPatientIhs('{{ $modalNorm }}')"
                                        class="btn btn-info" title="Sync IHS Number dari SatuSehat berdasarkan NIK">
                                        <span wire:loading.remove wire:target="syncPatientIhs('{{ $modalNorm }}')">
                                            <i class="fas fa-sync mr-1"></i> Sync IHS
                                        </span>
                                        <span wire:loading wire:target="syncPatientIhs('{{ $modalNorm }}')">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </span>
                                    </button>
                                    @if (empty($modalPatientId))
                                        <button type="button" wire:click="registerPatientSatuSehat('{{ $modalNorm }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="registerPatientSatuSehat('{{ $modalNorm }}')"
                                            class="btn btn-success" title="Daftarkan pasien baru ke SatuSehat">
                                            <span wire:loading.remove wire:target="registerPatientSatuSehat('{{ $modalNorm }}')">
                                                <i class="fas fa-user-plus mr-1"></i> Daftar
                                            </span>
                                            <span wire:loading wire:target="registerPatientSatuSehat('{{ $modalNorm }}')">
                                                <i class="fas fa-spinner fa-spin"></i>
                                            </span>
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                        @error('modalPatientId') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Practitioner ID (IHS)</label>
                        <input type="text" wire:model="modalPractitionerId"
                            class="form-control form-control-sm @error('modalPractitionerId') is-invalid @enderror"
                            placeholder="Practitioner ID SatuSehat">
                        @error('modalPractitionerId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Nama Dokter (Practitioner)</label>
                        <input type="text" wire:model="modalPractitionerName"
                            class="form-control form-control-sm @error('modalPractitionerName') is-invalid @enderror">
                        @error('modalPractitionerName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Location ID</label>
                        <input type="text" wire:model="modalLocationId"
                            class="form-control form-control-sm @error('modalLocationId') is-invalid @enderror"
                            placeholder="Location ID SatuSehat">
                        @error('modalLocationId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Nama Lokasi</label>
                        <input type="text" wire:model="modalLocationName"
                            class="form-control form-control-sm @error('modalLocationName') is-invalid @enderror">
                        @error('modalLocationName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                @if ($modalClassCode === 'AMB' && $modalSendMode === 'bundle')
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                        <div class="small font-weight-bold text-primary">
                            <i class="fas fa-notes-medical mr-1"></i> Data Asesmen Rawat Jalan &amp; Kelengkapan Bundle SatuSehat
                        </div>
                        <div>
                            <span class="badge {{ $rajalStats['has_asesmen'] ? 'badge-success' : 'badge-warning' }}">
                                {{ $rajalStats['has_asesmen'] ? 'Asesmen Rajal Tersedia' : 'Asesmen Baru (Isi di sini)' }}
                            </span>
                            <span class="badge badge-info">Diagnosa: {{ $rajalStats['diagnosas'] }}</span>
                            <span class="badge badge-info">ICD-9: {{ $rajalStats['layanans_icd9'] }}</span>
                            <span class="badge badge-info">Penunjang: {{ $rajalStats['penunjang'] }}</span>
                            <span class="badge badge-info">Obat KFA: {{ $rajalStats['obat_kfa'] }}</span>
                        </div>
                    </div>

                    <div style="max-height: 360px; overflow-y: auto;" class="pr-1">
                        {{-- 1. Anamnesis & SNOMED-CT --}}
                        <div class="card card-outline card-info mb-2">
                            <div class="card-header py-1 px-2">
                                <span class="small font-weight-bold text-info">
                                    <i class="fas fa-comment-medical mr-1"></i> 1. Anamnesis, Keluhan Utama (SNOMED-CT) &amp; Riwayat
                                </span>
                            </div>
                            <div class="card-body py-2 px-2">
                                <div class="row">
                                    <div class="col-md-6 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Keluhan Utama <span class="text-danger">*</span></label>
                                        <input type="text" wire:model="rajalKeluhanUtama"
                                            class="form-control form-control-sm @error('rajalKeluhanUtama') is-invalid @enderror"
                                            placeholder="Contoh: Demam dan batuk sejak 3 hari">
                                        @error('rajalKeluhanUtama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-3 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Kode SNOMED Keluhan</label>
                                        <input type="text" wire:model="rajalKeluhanUtamaSnomedCode"
                                            class="form-control form-control-sm" placeholder="386661006">
                                    </div>
                                    <div class="col-md-3 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Term SNOMED Keluhan</label>
                                        <input type="text" wire:model="rajalKeluhanUtamaSnomedTerm"
                                            class="form-control form-control-sm" placeholder="Fever">
                                    </div>

                                    <div class="col-md-3 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">SNOMED Keluhan Penyerta</label>
                                        <input type="text" wire:model="rajalKeluhanPenyertaSnomedCode"
                                            class="form-control form-control-sm" placeholder="Kode SNOMED">
                                    </div>
                                    <div class="col-md-3 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Term Keluhan Penyerta</label>
                                        <input type="text" wire:model="rajalKeluhanPenyertaSnomedTerm"
                                            class="form-control form-control-sm" placeholder="Term SNOMED">
                                    </div>
                                    <div class="col-md-3 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Riwayat Alergi</label>
                                        <input type="text" wire:model="rajalRiwayatAlergi"
                                            class="form-control form-control-sm" placeholder="Tidak ada / Nama alergi">
                                    </div>
                                    <div class="col-md-3 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Riwayat Pengobatan</label>
                                        <input type="text" wire:model="rajalRiwayatPengobatan"
                                            class="form-control form-control-sm" placeholder="Obat yang dikonsumsi">
                                    </div>

                                    <div class="col-md-4 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Riwayat Penyakit</label>
                                        <input type="text" wire:model="rajalRiwayatPenyakit"
                                            class="form-control form-control-sm" placeholder="Riwayat penyakit">
                                    </div>
                                    <div class="col-md-2 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">SNOMED Penyakit</label>
                                        <input type="text" wire:model="rajalRiwayatPenyakitSnomedCode"
                                            class="form-control form-control-sm" placeholder="Kode">
                                    </div>
                                    <div class="col-md-3 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Term SNOMED Penyakit</label>
                                        <input type="text" wire:model="rajalRiwayatPenyakitSnomedTerm"
                                            class="form-control form-control-sm" placeholder="Term">
                                    </div>
                                    <div class="col-md-3 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Status Psikologis</label>
                                        <input type="text" wire:model="rajalStatusPsikologi"
                                            class="form-control form-control-sm" placeholder="Tenang / Cemas">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Tanda Vital, Kesadaran & Pemeriksaan Fisik --}}
                        <div class="card card-outline card-success mb-2">
                            <div class="card-header py-1 px-2">
                                <span class="small font-weight-bold text-success">
                                    <i class="fas fa-heartbeat mr-1"></i> 2. Tanda Vital, Kesadaran &amp; Antropometri (Observation LOINC)
                                </span>
                            </div>
                            <div class="card-body py-2 px-2">
                                <div class="row">
                                    <div class="col-md-3 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Kesadaran</label>
                                        <select wire:model="rajalTingkatKesadaran" class="form-control form-control-sm">
                                            <option value="">-- Pilih --</option>
                                            <option value="Composmentis">Composmentis</option>
                                            <option value="Somnolens">Somnolens</option>
                                            <option value="Sopor / Stupor">Sopor / Stupor</option>
                                            <option value="Koma">Koma</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Sistole</label>
                                        <input type="number" step="any" wire:model="rajalSistole" class="form-control form-control-sm" placeholder="120">
                                    </div>
                                    <div class="col-md-2 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Diastole</label>
                                        <input type="number" step="any" wire:model="rajalDistole" class="form-control form-control-sm" placeholder="80">
                                    </div>
                                    <div class="col-md-2 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Nadi (/m)</label>
                                        <input type="number" step="any" wire:model="rajalDenyutJantung" class="form-control form-control-sm" placeholder="80">
                                    </div>
                                    <div class="col-md-3 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Pernapasan (/m)</label>
                                        <input type="number" step="any" wire:model="rajalPernapasan" class="form-control form-control-sm" placeholder="20">
                                    </div>
                                    <div class="col-md-2 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Suhu (°C)</label>
                                        <input type="number" step="any" wire:model="rajalSuhu" class="form-control form-control-sm" placeholder="36.5">
                                    </div>
                                    <div class="col-md-2 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">SpO2 (%)</label>
                                        <input type="number" step="any" wire:model="rajalSpo2" class="form-control form-control-sm" placeholder="98">
                                    </div>
                                    <div class="col-md-2 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">BB (kg)</label>
                                        <input type="number" step="any" wire:model="rajalBeratBadan" class="form-control form-control-sm" placeholder="60">
                                    </div>
                                    <div class="col-md-2 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">TB (cm)</label>
                                        <input type="number" step="any" wire:model="rajalTinggiBadan" class="form-control form-control-sm" placeholder="165">
                                    </div>
                                    <div class="col-md-4 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Pemeriksaan Fisik</label>
                                        <input type="text" wire:model="rajalPemeriksaanFisik" class="form-control form-control-sm" placeholder="Temuan pemeriksaan fisik">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Diagnosis ICD-10, Rasional Klinis & Prognosis --}}
                        <div class="card card-outline card-warning mb-2">
                            <div class="card-header py-1 px-2">
                                <span class="small font-weight-bold text-warning">
                                    <i class="fas fa-stethoscope mr-1"></i> 3. Diagnosis (ICD-10), Rasional Klinis &amp; Prognosis
                                </span>
                            </div>
                            <div class="card-body py-2 px-2">
                                <div class="row">
                                    <div class="col-md-2 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">ICD-10 Primer</label>
                                        <input type="text" wire:model="rajalIcd1" class="form-control form-control-sm" placeholder="J06.9">
                                    </div>
                                    <div class="col-md-4 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Nama Diagnosa Primer</label>
                                        <input type="text" wire:model="rajalIcd1Text" class="form-control form-control-sm" placeholder="Acute upper respiratory infection">
                                    </div>
                                    <div class="col-md-2 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">ICD-10 Sekunder</label>
                                        <input type="text" wire:model="rajalIcd2" class="form-control form-control-sm" placeholder="Opsional">
                                    </div>
                                    <div class="col-md-4 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Nama Diagnosa Sekunder</label>
                                        <input type="text" wire:model="rajalIcd2Text" class="form-control form-control-sm" placeholder="Opsional">
                                    </div>
                                    <div class="col-md-6 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Rasional Klinis (ClinicalImpression)</label>
                                        <input type="text" wire:model="rajalRasionalKlinis" class="form-control form-control-sm" placeholder="Ringkasan klinis dokter">
                                    </div>
                                    <div class="col-md-2 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Prognosis</label>
                                        <input type="text" wire:model="rajalPrognosis" class="form-control form-control-sm" placeholder="Baik">
                                    </div>
                                    <div class="col-md-2 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">SNOMED Prognosis</label>
                                        <input type="text" wire:model="rajalPrognosisSnomedCode" class="form-control form-control-sm" placeholder="170968001">
                                    </div>
                                    <div class="col-md-2 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Term Prognosis</label>
                                        <input type="text" wire:model="rajalPrognosisSnomedTerm" class="form-control form-control-sm" placeholder="Prognosis good">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 4. Tindakan, Rencana Medis & Pemulangan --}}
                        <div class="card card-outline card-primary mb-0">
                            <div class="card-header py-1 px-2">
                                <span class="small font-weight-bold text-primary">
                                    <i class="fas fa-clipboard-list mr-1"></i> 4. Tindakan (ICD-9-CM), Rencana Medis (CarePlan) &amp; Pemulangan
                                </span>
                            </div>
                            <div class="card-body py-2 px-2">
                                <div class="row">
                                    <div class="col-md-2 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Kode ICD-9-CM</label>
                                        <input type="text" wire:model="rajalIcd9" class="form-control form-control-sm" placeholder="89.03">
                                    </div>
                                    <div class="col-md-4 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Nama Tindakan</label>
                                        <input type="text" wire:model="rajalIcd9Text" class="form-control form-control-sm" placeholder="Interview and evaluation">
                                    </div>
                                    <div class="col-md-6 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Rencana Medis (CarePlan)</label>
                                        <input type="text" wire:model="rajalRencanaMedis" class="form-control form-control-sm" placeholder="Rencana terapi / tindak lanjut">
                                    </div>
                                    <div class="col-md-6 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Tindakan / Instruksi Medis</label>
                                        <input type="text" wire:model="rajalInstruksiMedis" class="form-control form-control-sm" placeholder="Instruksi medis">
                                    </div>
                                    <div class="col-md-6 form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Edukasi Pasien</label>
                                        <input type="text" wire:model="rajalEdukasi" class="form-control form-control-sm" placeholder="Edukasi kepada pasien">
                                    </div>
                                    <div class="col-md-4 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Waktu Pulang</label>
                                        <input type="datetime-local" wire:model="rajalWaktuPulang" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-4 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Cara Pulang</label>
                                        <select wire:model="rajalCaraPulang" class="form-control form-control-sm">
                                            <option value="">-- Pilih --</option>
                                            <option value="Atas Persetujuan Dokter">Atas Persetujuan Dokter</option>
                                            <option value="Pulang Atas Permintaan Sendiri">Pulang Atas Permintaan Sendiri</option>
                                            <option value="Rujuk">Rujuk</option>
                                            <option value="Meninggal">Meninggal</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group mb-1">
                                        <label class="small font-weight-bold mb-1">Kondisi Saat Keluar</label>
                                        <select wire:model="rajalKondisiSaatKeluar" class="form-control form-control-sm">
                                            <option value="">-- Pilih --</option>
                                            <option value="Sembuh">Sembuh</option>
                                            <option value="Membaik">Membaik / Stabil</option>
                                            <option value="Belum Sembuh">Belum Sembuh</option>
                                            <option value="Meninggal">Meninggal</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <x-slot name="footerSlot">
                <button type="button" wire:click="closeSendModal" class="btn btn-sm btn-secondary">
                    Tutup
                </button>
                @if ($selectedKode !== '')
                    <button type="button" wire:click="submitSendEncounter" wire:loading.attr="disabled"
                        wire:target="submitSendEncounter" class="btn btn-sm {{ $modalClassCode === 'AMB' && $modalSendMode === 'bundle' ? 'btn-success' : 'btn-primary' }}">
                        <span wire:loading.remove wire:target="submitSendEncounter">
                            @if ($modalClassCode === 'AMB' && $modalSendMode === 'bundle')
                                <i class="fas fa-layer-group mr-1"></i> Kirim Bundle Rawat Jalan ke SatuSehat
                            @else
                                <i class="fas fa-paper-plane mr-1"></i> Kirim ke SatuSehat
                            @endif
                        </span>
                        <span wire:loading wire:target="submitSendEncounter">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Mengirim...
                        </span>
                    </button>
                @endif
            </x-slot>
        </x-modal>
    @endif
</div>
