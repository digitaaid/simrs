<div class="row">
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ count($kunjungans) }}" text="Total Kunjungan IGD" theme="primary"
                    icon="fas fa-ambulance" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ collect($kunjungans)->where('status', 1)->count() }}"
                    text="Masih Aktif di IGD" theme="warning" icon="fas fa-procedures" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ collect($kunjungans)->where('status', 2)->count() }}"
                    text="Sudah Pulang / Transfer" theme="success" icon="fas fa-check-circle" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ collect($kunjungans)->where('status', 99)->count() }}"
                    text="Batal" theme="danger" icon="fas fa-times-circle" />
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Rekam Medis & Casemix IGD" theme="primary" icon="fas fa-file-medical">
            <div class="row mb-3">
                <div class="col-md-3">
                    <x-adminlte-input wire:model.live="tanggal" type="date" name="tanggal" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary"><i class="fas fa-calendar-alt"></i></div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-5"></div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.500ms="search" name="search"
                        placeholder="Cari Nama / No RM / Kode / NIK..." igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary"><i class="fas fa-search"></i></div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm text-nowrap text-sm">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Kode / Tgl Masuk</th>
                            <th>Pasien</th>
                            <th>Unit &amp; Dokter</th>
                            <th>Kelengkapan RM IGD</th>
                            <th>Biaya Layanan &amp; Obat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kunjungans as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $item->kode }}</strong> ({{ $item->counter }})<br>
                                    <small class="text-muted">{{ $item->tgl_masuk ? \Carbon\Carbon::parse($item->tgl_masuk)->format('d/m/Y H:i') : '-' }}</small>
                                </td>
                                <td>
                                    <strong>{{ $item->nama }}</strong><br>
                                    <small class="text-muted">RM: {{ $item->norm }} | NIK: {{ $item->nik ?? '-' }}</small>
                                </td>
                                <td>
                                    {{ $item->units?->nama ?? $item->unit }}<br>
                                    <small class="text-muted">{{ $item->dokters?->nama ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $item->triaseigd ? 'success' : 'secondary' }}">Triase</span>
                                    <span class="badge badge-{{ ($item->asesmenigd?->jam_asesmen || $item->asesmenigd?->keluhan_utama) ? 'success' : 'secondary' }}">Medis</span>
                                    <span class="badge badge-{{ $item->asesmenkeperawatanigd ? 'success' : 'secondary' }}">Keperawatan</span>
                                    <span class="badge badge-{{ $item->dischargeplanningigd ? 'success' : 'secondary' }}">Discharge</span>
                                    <span class="badge badge-{{ $item->resumemedisigd ? 'success' : 'secondary' }}">Resume</span>
                                </td>
                                <td>
                                    Layanan: <strong>{{ money($item->layanans?->sum('subtotal') ?? 0, 'IDR') }}</strong><br>
                                    Obat: <strong>{{ money($item->resepfarmasidetails?->sum('subtotal') ?? 0, 'IDR') }}</strong>
                                </td>
                                <td>
                                    @if ($item->status == 1)
                                        <span class="badge badge-warning">Aktif</span>
                                    @elseif ($item->status == 2)
                                        <span class="badge badge-success">Selesai</span>
                                        @if ($item->status_pulang)
                                            <br><small class="text-muted">Pulang: {{ $item->status_pulang }}</small>
                                        @endif
                                    @elseif ($item->status == 99)
                                        <span class="badge badge-danger">Batal</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $item->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('rekammedis.igd.detail', $item->kode) }}"
                                        class="btn btn-xs btn-primary">
                                        <i class="fas fa-eye"></i> Lihat RM IGD
                                    </a>
                                    <a href="{{ route('print.berkas.igd', $item->kode) }}" target="_blank"
                                        class="btn btn-xs btn-success">
                                        <i class="fas fa-print"></i> PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">Tidak ada data kunjungan IGD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
