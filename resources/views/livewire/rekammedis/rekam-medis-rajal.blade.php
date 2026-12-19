<div class="row">
    <x-flash-message />

    {{-- Modal Preview & Pilihan Cetak Resep Dokter / Resep Farmasi --}}
    @if ($formPreviewResep && $resepPreview)
        <x-modal-preview-resep :resepPreview="$resepPreview" closeAction="closeModalResep" :resepDokterNewTab="true" :resepFarmasiNewTab="true" />
    @endif

    {{-- Modal Pantau & Edit TaskId BPJS + Tracking Petugas Pelayanan --}}
    @if ($formTaskId && $taskMonitorAntrian)
        @php
            $tm = $taskMonitorAntrian;
            $tmKunj = $tm->kunjungan;
            $tmAsesmen = $tm->asesmenrajal;
            $tmResepDokter = $tm->resepobat ?? $tmKunj?->resepobat;
            $tmResepFarmasi = $tm->resepfarmasi ?? $tmKunj?->resepfarmasi;
            $tmLayanans = $tmKunj?->layanans ?? collect();
            $tmPicKasir = $tmKunj?->pic4?->name ?: ($tmLayanans->pluck('pic')->filter()->unique()->implode(', ') ?: '-');
            $tmTotalLayanan = (float) ($tmLayanans->sum('subtotal') ?: $tmLayanans->sum('harga'));
            $taskLabels = [
                1 => 'TaskId 1 — Mulai Waktu Tunggu Admisi',
                2 => 'TaskId 2 — Akhir Tunggu / Mulai Layan Admisi',
                3 => 'TaskId 3 — Akhir Admisi / Mulai Tunggu Poli',
                4 => 'TaskId 4 — Akhir Tunggu Poli / Mulai Layan Poli',
                5 => 'TaskId 5 — Akhir Layan Poli / Mulai Tunggu Farmasi',
                6 => 'TaskId 6 — Mulai Layan / Racik Farmasi',
                7 => 'TaskId 7 — Akhir Layan Farmasi / Selesai',
            ];
        @endphp
        <x-modal size="xl"
            title="Monitoring TaskId BPJS & Proses Pengisian — {{ $tm->nama }} ({{ $tm->kodebooking }})"
            icon="fas fa-tasks" theme="info" closeAction="closeTaskModal">
            <div class="bg-light border rounded px-3 py-2 mb-3" style="font-size: 0.82rem;">
                <div class="row">
                    <div class="col-md-4 border-right">
                        <div class="text-primary font-weight-bold mb-1"><i class="fas fa-user-injured"></i> Pasien &amp; Poli</div>
                        <div><b>No RM / Nama:</b> {{ $tm->norm }} — <b>{{ $tm->nama }}</b></div>
                        <div><b>Tgl Periksa:</b> {{ $tm->tanggalperiksa }} | <b>Poli:</b> {{ $tmKunj?->units?->nama ?? $tm->namapoli ?? '-' }} ({{ $tm->kodepoli ?: '-' }})</div>
                        <div><b>Dokter:</b> {{ $tmKunj?->dokters?->nama ?? $tm->namadokter ?? '-' }} ({{ $tm->kodedokter ?: '-' }})</div>
                    </div>
                    <div class="col-md-4 border-right">
                        <div class="text-primary font-weight-bold mb-1"><i class="fas fa-ticket-alt"></i> Informasi Antrian</div>
                        <div>
                            <b>Kode Booking:</b> <code class="font-weight-bold">{{ $tm->kodebooking }}</code>
                            <small class="text-muted">(ID: #{{ $tm->id }})</small>
                        </div>
                        <div>
                            <b>No Antrean:</b> {{ $tm->nomorantrean ?: ('#' . $tm->angkaantrean) }}
                            | <b>Method:</b> {{ $tm->method ?: '-' }}
                            | <b>Bridging:</b>
                            <span class="badge {{ $tm->bridgingantrian ? 'badge-success' : 'badge-secondary' }}">
                                {{ $tm->bridgingantrian ? 'Ya' : 'Tidak' }}
                            </span>
                        </div>
                        <div>
                            <b>Jenis Resep:</b> {{ $tm->jenisresep ?: '-' }}
                            | <b>Sync BPJS:</b>
                            <span class="badge {{ $tm->sync_antrian ? 'badge-success' : 'badge-warning' }}">
                                {{ $tm->sync_antrian ? 'Sudah Sync' : 'Belum Sync' }}
                            </span>
                            <span class="badge badge-info">TaskId: {{ $tm->taskid }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-primary font-weight-bold mb-1"><i class="fas fa-hospital-user"></i> Informasi Kunjungan</div>
                        <div>
                            <b>Kode Kunjungan:</b> <code class="font-weight-bold">{{ $tmKunj?->kode ?? $tm->kodekunjungan ?? '-' }}</code>
                            @if ($tmKunj?->id || $tm->kunjungan_id)
                                <small class="text-muted">(ID: #{{ $tmKunj?->id ?? $tm->kunjungan_id }} / Counter: {{ $tmKunj?->counter ?? '-' }})</small>
                            @endif
                        </div>
                        <div>
                            <b>Penjamin:</b>
                            <span class="badge {{ $tm->jenispasien === 'JKN' ? 'badge-primary' : 'badge-secondary' }}">
                                {{ $tm->jenispasien }}
                            </span>
                            | <b>No Kartu:</b> {{ $tm->nomorkartu ?: '-' }}
                        </div>
                        <div>
                            <b>No SEP:</b> <b>{{ $tmKunj?->sep ?: ($tm->sep ?: '-') }}</b>
                            @if ($tm->nomorreferensi)
                                <br><small class="text-muted">Ref: {{ $tm->nomorreferensi }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- Kolom Kiri: Tracking Petugas & Status Proses dari Awal s/d Akhir --}}
                <div class="col-md-6">
                    <h6 class="font-weight-bold text-primary mb-2">
                        <i class="fas fa-user-check"></i> Riwayat Proses &amp; Petugas Pengisi
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0" style="font-size: 0.82rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 30%;">Tahap</th>
                                    <th style="width: 18%;">Status</th>
                                    <th>Petugas / Waktu / Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><b>1. Pendaftaran</b></td>
                                    <td>
                                        <span class="badge {{ $tm->user1 || $tmKunj ? 'badge-success' : 'badge-secondary' }}">
                                            {{ $tm->user1 || $tmKunj ? 'Selesai' : 'Belum' }}
                                        </span>
                                    </td>
                                    <td>
                                        <b>{{ $tm->pic1?->name ?? $tmKunj?->pic1?->name ?? '-' }}</b><br>
                                        <small class="text-muted">
                                            Method: {{ $tm->method ?? '-' }} |
                                            Masuk: {{ $tmKunj?->tgl_masuk ?? $tm->taskid3 ?? '-' }}
                                        </small>
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>2. Keperawatan</b></td>
                                    <td>
                                        <span class="badge {{ !empty($tmAsesmen?->status_asesmen_perawat) ? 'badge-success' : 'badge-warning' }}">
                                            {{ !empty($tmAsesmen?->status_asesmen_perawat) ? 'Selesai' : 'Belum' }}
                                        </span>
                                    </td>
                                    <td>
                                        <b>{{ $tmAsesmen?->pic_perawat ?: ($tm->pic2?->name ?? '-') }}</b><br>
                                        <small class="text-muted">
                                            Waktu: {{ $tmAsesmen?->waktu_asesmen_perawat ?? $tm->taskid4 ?? '-' }}
                                        </small>
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>3. Dokter Poli</b></td>
                                    <td>
                                        <span class="badge {{ !empty($tmAsesmen?->status_asesmen_dokter) ? 'badge-success' : 'badge-warning' }}">
                                            {{ !empty($tmAsesmen?->status_asesmen_dokter) ? 'Selesai' : 'Belum' }}
                                        </span>
                                    </td>
                                    <td>
                                        <b>{{ $tmAsesmen?->pic_dokter ?: ($tm->pic3?->name ?? '-') }}</b><br>
                                        <small class="text-muted">
                                            Waktu: {{ $tmAsesmen?->waktu_asesmen_dokter ?? $tm->taskid5 ?? '-' }}
                                            @if ($tmAsesmen?->icd1)
                                                | ICD-10: <b>{{ $tmAsesmen->icd1 }}</b>
                                            @endif
                                        </small>
                                        @if ($tmResepDokter)
                                            <br><small class="text-info">e-Resep: <b>{{ $tmResepDokter->kode }}</b> ({{ $tmResepDokter->waktu }})</small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>4. Farmasi</b></td>
                                    <td>
                                        @if ($tmResepFarmasi || ($tmResepDokter && (int) $tmResepDokter->status === 3))
                                            <span class="badge {{ (int) ($tmResepDokter?->status ?? $tmResepFarmasi?->status ?? 0) === 3 ? 'badge-success' : 'badge-primary' }}">
                                                {{ (int) ($tmResepDokter?->status ?? $tmResepFarmasi?->status ?? 0) === 3 ? 'Diserahkan' : 'Proses' }}
                                            </span>
                                        @elseif ($tmResepDokter)
                                            <span class="badge badge-warning">Order Baru</span>
                                        @else
                                            <span class="badge badge-light border text-muted">Tanpa Resep</span>
                                        @endif
                                    </td>
                                    <td>
                                        <b>{{ $tmResepFarmasi?->nama_apoteker ?: ($tmResepFarmasi?->pic ?: ($tm->pic4?->name ?? '-')) }}</b><br>
                                        <small class="text-muted">
                                            Terima: {{ $tmResepFarmasi?->waktu_terima ?? $tm->taskid6 ?? '-' }}<br>
                                            Serah: {{ $tmResepFarmasi?->waktu_serah ?? $tm->taskid7 ?? '-' }}
                                        </small>
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>5. Kasir / Billing</b></td>
                                    <td>
                                        <span class="badge {{ (int) ($tmKunj?->status ?? 0) === 2 ? 'badge-success' : 'badge-warning' }}">
                                            {{ (int) ($tmKunj?->status ?? 0) === 2 ? 'Selesai' : 'Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <b>{{ $tmPicKasir }}</b><br>
                                        <small class="text-muted">
                                            {{ $tmLayanans->count() }} tindakan ({{ money($tmTotalLayanan, 'IDR') }})
                                            @if ($tmKunj?->tgl_pulang)
                                                | Pulang: {{ $tmKunj->tgl_pulang }}
                                            @endif
                                        </small>
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>6. Rekam Medis / Auditor</b></td>
                                    <td>
                                        <span class="badge {{ $tm->sync_antrian ? 'badge-success' : 'badge-secondary' }}">
                                            {{ $tm->sync_antrian ? 'Synced' : 'Pending' }}
                                        </span>
                                        @if (!empty($tmAsesmen?->auditor_name))
                                            <br><span class="badge badge-info mt-1">Teraudit</span>
                                        @endif
                                    </td>
                                    <td>
                                        <b>{{ $tmAsesmen?->auditor_name ?: ($tm->pic5?->name ?? '-') }}</b><br>
                                        <small class="text-muted">
                                            Sync BPJS: {{ $tm->pic5?->name ?? '-' }} |
                                            Update: {{ $tm->updated_at ? $tm->updated_at->format('d/m/Y H:i') : '-' }}
                                        </small>
                                        @if (!empty($tmAsesmen?->audit_history) && is_array($tmAsesmen->audit_history))
                                            <div class="mt-1 pt-1 border-top" style="font-size: 0.75rem;">
                                                <b class="text-info">Riwayat Audit:</b>
                                                @foreach (array_reverse($tmAsesmen->audit_history) as $aud)
                                                    <div class="text-muted">
                                                        &bull; <b>{{ $aud['user_name'] ?? '-' }}</b>
                                                        ({{ $aud['role'] ?? 'Auditor' }}) —
                                                        {{ ucfirst($aud['bagian'] ?? 'dokter') }}
                                                        @if (!empty($aud['changed_fields']))
                                                            [<code>{{ implode(', ', $aud['changed_fields']) }}</code>]
                                                        @endif
                                                        <span class="text-nowrap">({{ $aud['waktu'] ?? '-' }})</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Kolom Kanan: Edit Timestamp TaskId BPJS --}}
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="font-weight-bold text-primary mb-0">
                            <i class="fas fa-clock"></i> Monitoring &amp; Koreksi TaskId BPJS
                        </h6>
                        <x-adminlte-button wire:click="autoFillMissingTaskIds" wire:loading.attr="disabled"
                            wire:target="autoFillMissingTaskIds" class="btn-xs" theme="warning"
                            icon="fas fa-magic" label="Auto-Isi TaskId Kosong"
                            title="Lengkapi otomatis TaskId yang kosong berurutan menggunakan waktu pendaftaran, e-resep, & farmasi" />
                    </div>
                    <div class="form-group mb-2">
                        <label class="mb-1 small font-weight-bold">Status TaskId Terakhir</label>
                        <select wire:model="taskForm.taskid" class="form-control form-control-sm">
                            <option value="0">0 - Belum Checkin</option>
                            <option value="1">1 - Tunggu Pendaftaran</option>
                            <option value="2">2 - Proses Pendaftaran</option>
                            <option value="3">3 - Tunggu Poliklinik</option>
                            <option value="4">4 - Pelayanan Poliklinik</option>
                            <option value="5">5 - Tunggu Farmasi</option>
                            <option value="6">6 - Racik Obat Farmasi</option>
                            <option value="7">7 - Selesai Pelayanan</option>
                            <option value="99">99 - Batal</option>
                        </select>
                    </div>

                    @foreach ($taskLabels as $num => $label)
                        <div class="form-group row align-items-center mb-1">
                            <label class="col-sm-6 col-form-label col-form-label-sm py-0" style="font-size: 0.78rem;">
                                {{ $label }}
                            </label>
                            <div class="col-sm-6">
                                <input type="datetime-local" step="1"
                                    wire:model="taskForm.taskid{{ $num }}"
                                    class="form-control form-control-sm">
                            </div>
                        </div>
                    @endforeach

                    <div class="form-group mt-2 mb-0">
                        <label class="mb-1 small font-weight-bold">Keterangan Antrian</label>
                        <input type="text" wire:model="taskForm.keterangan" class="form-control form-control-sm"
                            placeholder="Catatan / keterangan pelayanan...">
                    </div>
                </div>
            </div>

            {{-- Hasil Cek List TaskId Live dari Server BPJS (antrean/getlisttask) --}}
            @if ($bpjsTaskMessage !== null)
                <div class="mt-3 pt-2 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="font-weight-bold text-info mb-0" style="font-size: 0.88rem;">
                            <i class="fas fa-server"></i> Hasil Cek List TaskId BPJS (<code>antrean/getlisttask</code>)
                        </h6>
                        <span class="badge {{ $bpjsTaskCode === 200 ? 'badge-success' : 'badge-warning' }}">
                            HTTP/BPJS {{ $bpjsTaskCode }}: {{ $bpjsTaskMessage }}
                        </span>
                    </div>
                    @if (!empty($bpjsTaskList))
                        <div class="table-responsive">
                            <table class="table table-xs table-bordered table-striped mb-0" style="font-size: 0.8rem;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>TaskId</th>
                                        <th>Nama Task</th>
                                        <th>Waktu RS (Terkirim)</th>
                                        <th>Waktu Server BPJS</th>
                                        <th>Kode Booking</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bpjsTaskList as $bt)
                                        <tr>
                                            <td><span class="badge badge-primary">{{ $bt['taskid'] ?? '-' }}</span></td>
                                            <td>{{ $bt['taskname'] ?? '-' }}</td>
                                            <td><b>{{ $bt['wakturs'] ?? '-' }}</b></td>
                                            <td>{{ $bt['waktu'] ?? '-' }}</td>
                                            <td><code>{{ $bt['kodebooking'] ?? $tm->kodebooking }}</code></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-light border py-1 px-2 mb-0 small text-muted">
                            Belum ada data TaskId yang tercatat di server BPJS untuk kode booking <code>{{ $tm->kodebooking }}</code>.
                        </div>
                    @endif
                </div>
            @endif

            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="cekListTaskIdBpjs" wire:loading.attr="disabled"
                    wire:target="cekListTaskIdBpjs" class="btn-sm mr-auto" theme="info" icon="fas fa-search"
                    label="Cek List TaskId BPJS"
                    title="Ambil & bandingkan daftar TaskId yang tercatat di server BPJS (antrean/getlisttask)" />
                <x-adminlte-button wire:click="saveTaskId" wire:loading.attr="disabled"
                    wire:target="saveTaskId,saveAndSyncTaskId" class="btn-sm" theme="primary" icon="fas fa-save"
                    label="Simpan TaskId" />
                <x-adminlte-button wire:click="saveAndSyncTaskId" wire:loading.attr="disabled"
                    wire:target="saveTaskId,saveAndSyncTaskId" class="btn-sm" theme="success"
                    icon="fas fa-cloud-upload-alt" label="Simpan & Sync BPJS" />
                <x-adminlte-button wire:click="closeTaskModal" class="btn-sm" theme="secondary" icon="fas fa-times"
                    label="Tutup" />
            </x-slot>
        </x-modal>
    @endif

    {{-- Ringkasan KPI (Klik untuk filter cepat) --}}
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6" role="button" wire:click="resetFilters" title="Klik untuk tampilkan semua pasien">
                <x-adminlte-small-box title="{{ $summary['total'] }}" text="Total Kunjungan Rajal"
                    theme="{{ $filterJenisPasien === '' && $filterSync === '' && $filterTaskid === '' && $filterJadwal === '' ? 'dark' : 'success' }}"
                    icon="fas fa-notes-medical" />
            </div>
            <div class="col-lg-3 col-6" role="button" wire:click="setQuickJenisPasien('JKN')"
                title="Klik untuk filter Pasien JKN">
                <x-adminlte-small-box title="{{ $summary['jkn'] }}" text="Pasien JKN / BPJS"
                    theme="{{ $filterJenisPasien === 'JKN' ? 'dark' : 'primary' }}" icon="fas fa-id-card" />
            </div>
            <div class="col-lg-3 col-6" role="button" wire:click="setQuickJenisPasien('NON-JKN')"
                title="Klik untuk filter Pasien NON-JKN">
                <x-adminlte-small-box title="{{ $summary['non_jkn'] }}" text="Pasien NON-JKN / Umum"
                    theme="{{ $filterJenisPasien === 'NON-JKN' ? 'dark' : 'info' }}" icon="fas fa-user-injured" />
            </div>
            <div class="col-lg-3 col-6" role="button" wire:click="setQuickSync('synced')"
                title="Klik untuk filter Tersinkron BPJS">
                <x-adminlte-small-box title="{{ $summary['synced'] }}" text="Tersinkron Antrian BPJS"
                    theme="{{ $filterSync === 'synced' ? 'dark' : 'warning' }}" icon="fas fa-cloud-upload-alt" />
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Data Rekam Medis Rawat Jalan" theme="secondary" icon="fas fa-file-medical-alt">
            {{-- Toolbar Filter & Pencarian --}}
            <div class="row mb-2 align-items-center">
                <div class="col-md-2 col-6 mb-1 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                        <input type="date" wire:model.live="tanggalperiksa" class="form-control"
                            title="Tanggal Periksa (kosongkan untuk cari semua tanggal)">
                        @if ($tanggalperiksa)
                            <div class="input-group-append">
                                <button type="button" wire:click="clearTanggal" class="btn btn-outline-secondary"
                                    title="Kosongkan tanggal (cari lintas tanggal)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-4 col-6 mb-1 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-user-md"></i></span>
                        </div>
                        <select wire:model.live="filterJadwal" class="form-control form-control-sm"
                            title="Filter Jadwal Dokter" @disabled(!$tanggalperiksa)>
                            <option value="">{{ $tanggalperiksa ? 'Semua Jadwal Dokter' : 'Pilih Tanggal untuk Jadwal' }}</option>
                            @foreach ($jadwals as $jadwalItem)
                                <option value="{{ $jadwalItem->id }}">
                                    {{ $jadwalItem->namadokter }} - {{ $jadwalItem->namapoli }} ({{ $jadwalItem->jampraktek }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-4 mb-1 mb-md-0">
                    <select wire:model.live="filterJenisPasien" class="form-control form-control-sm"
                        title="Filter Jenis Pasien">
                        <option value="">Semua Penjamin</option>
                        <option value="JKN">JKN / BPJS</option>
                        <option value="NON-JKN">NON-JKN / Umum</option>
                    </select>
                </div>
                <div class="col-md-2 col-4 mb-1 mb-md-0">
                    <select wire:model.live="filterTaskid" class="form-control form-control-sm"
                        title="Filter Status Pelayanan">
                        <option value="">Semua TaskId</option>
                        <option value="proses">Proses (Task 3-6)</option>
                        <option value="7">Selesai (Task 7)</option>
                    </select>
                </div>
                <div class="col-md-2 col-4 mb-1 mb-md-0">
                    <select wire:model.live="filterSync" class="form-control form-control-sm"
                        title="Filter Status Sync BPJS">
                        <option value="">Semua Sync</option>
                        <option value="synced">Sudah Sync</option>
                        <option value="unsynced">Belum Sync</option>
                    </select>
                </div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-md-2 col-4 mb-1 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Tampil</span>
                        </div>
                        <select wire:model.live="perPage" class="form-control form-control-sm">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 col-8 mb-1 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" wire:model.live.debounce.400ms="search" wire:keydown.enter="caritanggal" class="form-control"
                            placeholder="Cari Nama / No RM / NIK / No Kartu / Kode Booking / SEP...">
                        <div class="input-group-append">
                            @if ($search || $filterJenisPasien !== '' || $filterSync !== '' || $filterTaskid !== '' || $filterJadwal !== '')
                                <button type="button" wire:click="resetFilters" class="btn btn-outline-danger"
                                    title="Reset Filter">
                                    <i class="fas fa-undo"></i>
                                </button>
                            @endif
                            <button type="button" wire:click="caritanggal" wire:loading.attr="disabled"
                                wire:target="caritanggal,search,tanggalperiksa,filterJadwal,resetFilters"
                                class="btn btn-primary" title="Cari riwayat kunjungan semua waktu">
                                Cari
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-12 text-muted text-xs">
                    Menampilkan <b>{{ $antrians->firstItem() ?? 0 }}</b> -
                    <b>{{ $antrians->lastItem() ?? 0 }}</b>
                    dari total <b>{{ $antrians->total() }}</b> data rekam medis
                    @if ($tanggalperiksa)
                        pada tanggal <b>{{ $tanggalperiksa }}</b>
                    @else
                        (lintas tanggal / semua waktu)
                    @endif
                    <span wire:loading
                        wire:target="tanggalperiksa,filterJadwal,filterJenisPasien,filterSync,filterTaskid,search,perPage,setQuickJenisPasien,setQuickSync,resetFilters,clearTanggal,caritanggal,syncantrian,openModalResep,gotoPage,nextPage,previousPage"
                        class="ml-2 text-primary">
                        <i class="fas fa-spinner fa-spin"></i> Memuat...
                    </span>
                </div>
            </div>

            @if (!$tanggalperiksa && trim((string) $search) !== '')
                <div class="alert alert-info py-1 px-2 mb-2 d-flex justify-content-between align-items-center text-xs">
                    <span>
                        <i class="fas fa-history mr-1"></i>
                        Menampilkan riwayat kunjungan pasien semua waktu untuk pencarian:
                        <strong>{{ $search }}</strong>
                    </span>
                    <button type="button" wire:click="resetFilters" wire:loading.attr="disabled"
                        class="btn btn-xs btn-light border">
                        <i class="fas fa-calendar-day mr-1"></i> Kembali ke Hari Ini
                    </button>
                </div>
            @endif

            {{-- Tabel Rekam Medis Livewire Native (Tanpa Konflik DOM DataTables) --}}
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-nowrap mb-2">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>Rekam Medis</th>
                            <th>Sync BPJS</th>
                            <th>Status / TaskId</th>
                            <th>Asesmen / ICD-10</th>
                            <th>Tanggal</th>
                            <th>No RM</th>
                            <th>Nama Pasien</th>
                            <th>Unit / Dokter</th>
                            <th>Penjamin / SEP</th>
                            <th class="text-right">Layanan</th>
                            <th>PIC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($antrians as $item)
                            @php
                                $asesmen = $item->asesmenrajal;
                                $totalLayanan = (float) ($item->layanans_sum_subtotal ?? $item->layanans_sum_harga ?? 0);
                                $hasResep = ($item->resepobat ?? $item->kunjungan?->resepobat ?? $item->resepfarmasi ?? $item->kunjungan?->resepfarmasi) !== null;
                            @endphp
                            <tr wire:key="rm-rajal-row-{{ $item->id }}">
                                <td>{{ $item->angkaantrean ?: ($loop->index + $antrians->firstItem()) }}</td>
                                <td>
                                    <a href="{{ route('rekammedis.rajal.edit', $item->kodebooking) }}">
                                        <x-adminlte-button class="btn-xs" label="Edit" theme="warning"
                                            icon="fas fa-edit" title="Edit Rekam Medis Rawat Jalan" />
                                    </a>
                                    <a href="{{ route('rekammedis.rajal.print', $item->kodebooking) }}"
                                        target="_blank">
                                        <x-adminlte-button class="btn-xs" label="Cetak RM" theme="primary"
                                            icon="fas fa-print"
                                            title="Cetak Berkas Rekam Medis & Nota Rawat Jalan (otomatis realisasi farmasi / resep dokter)" />
                                    </a>
                                    @if ($hasResep)
                                        <x-adminlte-button class="btn-xs"
                                            wire:click="openModalResep('{{ $item->kodebooking }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="openModalResep('{{ $item->kodebooking }}')"
                                            label="Cetak Resep" theme="success" icon="fas fa-file-prescription"
                                            title="Detail & Cetak Resep (Etiket / Resep Dokter / Resep Farmasi / Copy Resep / Nota)" />
                                    @endif
                                </td>
                                <td>
                                    <x-adminlte-button class="btn-xs"
                                        wire:click="syncantrian('{{ $item->kodebooking }}')"
                                        wire:loading.attr="disabled"
                                        wire:target="syncantrian('{{ $item->kodebooking }}')"
                                        label="{{ $item->sync_antrian ? 'Sudah Sync' : 'Belum Sync' }}"
                                        theme="{{ $item->sync_antrian ? 'success' : 'warning' }}"
                                        icon="fas fa-user-clock" title="Kirim / Sinkronkan TaskId 3-7 ke BPJS" />
                                    <x-adminlte-button class="btn-xs"
                                        wire:click="openTaskModal('{{ $item->kodebooking }}')"
                                        wire:loading.attr="disabled"
                                        wire:target="openTaskModal('{{ $item->kodebooking }}')"
                                        theme="info" icon="fas fa-edit"
                                        title="Pantau & Edit TaskId BPJS serta Riwayat Petugas (Pendaftaran → Farmasi → Kasir → RM)" />
                                </td>
                                <td>
                                    @switch($item->taskid)
                                        @case(0)
                                            <span class="badge badge-secondary">0. Belum Checkin</span>
                                        @break

                                        @case(1)
                                            <span class="badge badge-warning">1. Tunggu Pendaftaran</span>
                                        @break

                                        @case(2)
                                            <span class="badge badge-primary">2. Proses Pendaftaran</span>
                                        @break

                                        @case(3)
                                            <span class="badge badge-warning">3. Tunggu Poliklinik</span>
                                        @break

                                        @case(4)
                                            <span class="badge badge-primary">4. Pelayanan Poliklinik</span>
                                        @break

                                        @case(5)
                                            <span class="badge badge-warning">5. Tunggu Farmasi</span>
                                        @break

                                        @case(6)
                                            <span class="badge badge-info">6. Racik Obat</span>
                                        @break

                                        @case(7)
                                            <span class="badge badge-success">7. Selesai</span>
                                        @break

                                        @case(99)
                                            <span class="badge badge-danger">99. Batal</span>
                                        @break

                                        @default
                                            <span class="badge badge-light border">{{ $item->taskid }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <span
                                        class="badge {{ !empty($asesmen?->status_asesmen_perawat) ? 'badge-success' : 'badge-light border text-muted' }}"
                                        title="Status Asesmen Perawat">
                                        Perawat: {{ !empty($asesmen?->status_asesmen_perawat) ? 'OK' : '-' }}
                                    </span>
                                    <span
                                        class="badge {{ !empty($asesmen?->status_asesmen_dokter) ? 'badge-success' : 'badge-light border text-muted' }}"
                                        title="Status Asesmen Dokter">
                                        Dokter: {{ !empty($asesmen?->status_asesmen_dokter) ? 'OK' : '-' }}
                                    </span>
                                    @if (!empty($asesmen?->icd1))
                                        <span class="badge badge-info" title="ICD-10 Primer">{{ $asesmen->icd1 }}</span>
                                    @endif
                                </td>
                                <td>{{ $item->tanggalperiksa }}</td>
                                <td><b>{{ $item->norm }}</b></td>
                                <td>
                                    <b>{{ $item->nama }}</b><br>
                                    <small class="text-muted">{{ $item->kodebooking }}</small>
                                </td>
                                <td>
                                    <b>{{ $item->kunjungan?->units?->nama ?? $item->namapoli }}</b><br>
                                    <small class="text-muted">{{ $item->kunjungan?->dokters?->nama ?? $item->namadokter }}</small>
                                    @if (!empty($item->jampraktek))
                                        <span class="badge badge-light border text-muted ml-1" title="Jam Praktek Dokter">
                                            <i class="far fa-clock mr-1"></i>{{ $item->jampraktek }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span
                                        class="badge {{ $item->jenispasien === 'JKN' ? 'badge-primary' : 'badge-secondary' }}">
                                        {{ $item->jenispasien }}
                                    </span>
                                    @if (!empty($item->kunjungan?->sep))
                                        <br><small class="text-muted">{{ $item->kunjungan->sep }}</small>
                                    @endif
                                </td>
                                <td class="text-right">{{ money($totalLayanan, 'IDR') }}</td>
                                <td>{{ $item->pic1?->name ?? 'Belum Didaftarkan' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted py-3">
                                    @if (!$tanggalperiksa && trim((string) $search) === '')
                                        Pilih tanggal periksa atau ketik Nama / No RM / SEP untuk mencari data rekam medis.
                                    @else
                                        Tidak ada data rekam medis rawat jalan untuk filter yang dipilih.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-2">
                {{ $antrians->links() }}
            </div>
        </x-adminlte-card>
    </div>
</div>
