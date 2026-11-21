<div class="row">
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ count($kunjungans) }}" text="Total Kunjungan Ranap" theme="primary"
                    icon="fas fa-procedures" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ collect($kunjungans)->where('status', 1)->count() }}"
                    text="Sedang Dirawat" theme="warning" icon="fas fa-bed" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ collect($kunjungans)->where('status', 2)->count() }}"
                    text="Sudah Pulang" theme="success" icon="fas fa-check-circle" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ $beds->where('status', 0)->count() }}"
                    text="Bed Tersedia" theme="info" icon="fas fa-door-open" />
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Rekam Medis Rawat Inap" theme="primary" icon="fas fa-file-medical">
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
                            <th>Unit / Bed &amp; Dokter</th>
                            <th>Kelengkapan RM Ranap</th>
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
                                    <small class="text-muted">Masuk: {{ $item->tgl_masuk ? \Carbon\Carbon::parse($item->tgl_masuk)->format('d/m/Y H:i') : '-' }}</small>
                                    @if ($item->tgl_pulang)
                                        <br><small class="text-muted">Pulang: {{ \Carbon\Carbon::parse($item->tgl_pulang)->format('d/m/Y H:i') }}</small>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $item->nama }}</strong><br>
                                    <small class="text-muted">RM: {{ $item->norm }} | NIK: {{ $item->nik ?? '-' }}</small>
                                </td>
                                <td>
                                    {{ $item->units?->nama ?? $item->unit }}
                                    @if ($item->beds)
                                        <span class="badge badge-info">{{ $item->beds->namabed ?? $item->beds->kode }}</span>
                                    @endif
                                    <br>
                                    <small class="text-muted">{{ $item->dokters?->nama ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $item->asesmenranap ? 'success' : 'secondary' }}">Asesmen</span>
                                    <span class="badge badge-{{ ($item->cppt_ranap && $item->cppt_ranap->count()) ? 'success' : 'secondary' }}">CPPT ({{ $item->cppt_ranap?->count() ?? 0 }})</span>
                                    <span class="badge badge-{{ $item->resume_ranap ? 'success' : 'secondary' }}">Resume Medis</span>
                                    <span class="badge badge-{{ $item->resume_keperawatan_ranap ? 'success' : 'secondary' }}">Resume Kep</span>
                                    <span class="badge badge-{{ ($item->relationLoaded('discharge_planning_ranap') && $item->discharge_planning_ranap) ? 'success' : 'secondary' }}">Discharge</span>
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
                                    <a href="{{ route('rekammedis.ranap.edit', $item->kode) }}"
                                        class="btn btn-xs btn-primary">
                                        <i class="fas fa-edit"></i> Lihat / Edit RM
                                    </a>
                                    <a href="{{ route('print.asesmen.ranap', $item->kode) }}" target="_blank"
                                        class="btn btn-xs btn-info" title="Cetak Asesmen Ranap">
                                        <i class="fas fa-print"></i> Asesmen
                                    </a>
                                    <a href="{{ route('print.resumeranap') }}?kode={{ $item->kode }}" target="_blank"
                                        class="btn btn-xs btn-success" title="Cetak Resume Ranap">
                                        <i class="fas fa-print"></i> Resume
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">Tidak ada data kunjungan Rawat Inap.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
