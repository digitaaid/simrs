<div class="row">
    <div class="col-md-12">
        <x-adminlte-card title="Log Aktifitas Sistem" theme="secondary" icon="fas fa-history">
            <x-slot name="toolsSlot">
                <span wire:loading class="badge badge-warning mr-2">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Memuat...
                </span>
                <button type="button" wire:click="setHariIni" class="btn btn-xs btn-info mr-1" title="Tampilkan log hari ini">
                    <i class="fas fa-calendar-day mr-1"></i> Hari Ini
                </button>
                <button type="button" wire:click="resetFilter" class="btn btn-xs btn-default" title="Reset semua filter">
                    <i class="fas fa-undo mr-1"></i> Reset
                </button>
            </x-slot>

            {{-- Baris Filter & Pencarian --}}
            <div class="row mb-3">
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold mb-1">Cari Log</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text"
                               wire:model.live.debounce.300ms="search"
                               class="form-control"
                               placeholder="Kodebooking, deskripsi, user, IP...">
                    </div>
                </div>

                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold mb-1">User</label>
                    <select wire:model.live="filterUser" class="form-control form-control-sm">
                        <option value="">Semua User</option>
                        <option value="0">Sistem / Anonim</option>
                        @foreach ($userList as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->username }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold mb-1">Kategori / Aktivitas</label>
                    <select wire:model.live="filterActivity" class="form-control form-control-sm">
                        <option value="">Semua Aktivitas</option>
                        <option value="MJKN">Semua MJKN (BPJS)</option>
                        <option value="AUTH">Semua Login & Register</option>
                        <option value="DB">Semua Perubahan Database (CRUD)</option>
                        @foreach ($activityList as $act)
                            <option value="{{ $act }}">{{ $act }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold mb-1">Status</label>
                    <select wire:model.live="filterStatus" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <option value="berhasil">Berhasil</option>
                        <option value="gagal">Gagal</option>
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold mb-1">Rentang Tanggal</label>
                    <div class="input-group input-group-sm">
                        <input type="date" wire:model.live="tanggalMulai" class="form-control" title="Tanggal mulai">
                        <input type="date" wire:model.live="tanggalAkhir" class="form-control" title="Tanggal akhir">
                    </div>
                </div>
            </div>

            {{-- Info Ringkas & Per Page --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <small class="text-muted">
                    Menampilkan <strong>{{ $logs->firstItem() ?? 0 }}</strong> - <strong>{{ $logs->lastItem() ?? 0 }}</strong>
                    dari <strong>{{ $logs->total() }}</strong> log aktivitas
                </small>
                <div class="d-flex align-items-center">
                    <small class="text-muted mr-2">Tampilkan:</small>
                    <select wire:model.live="perPage" class="form-control form-control-sm" style="width: auto;">
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
            </div>

            {{-- Tabel Log --}}
            <div class="table-responsive">
                <table class="table table-sm table-hover table-bordered mb-3">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 145px;">Waktu</th>
                            <th style="width: 130px;">User</th>
                            <th style="width: 190px;">Aktivitas</th>
                            <th>Deskripsi</th>
                            <th style="width: 170px;">IP & Perangkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $item)
                            @php
                                $desc = $item->description ?? '';
                                $actLower = strtolower($item->log_name ?? '');
                                $isGagal = str_starts_with($desc, 'Gagal') || str_contains($actLower, 'gagal');
                                $isBerhasil = str_starts_with($desc, 'Berhasil') || str_contains($actLower, 'berhasil');
                                $isMjkn = str_starts_with($item->log_name ?? '', 'MJKN');
                                $badgeClass = $isGagal
                                    ? 'badge-danger'
                                    : ($isBerhasil ? 'badge-success' : ($isMjkn ? 'badge-info' : 'badge-secondary'));
                                $changes = $item->attribute_changes?->toArray() ?? [];
                            @endphp
                            <tr>
                                <td class="text-nowrap">
                                    <div class="font-weight-bold small">{{ $item->created_at?->format('d/m/Y H:i:s') }}</div>
                                    <small class="text-muted">{{ $item->created_at?->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <span class="font-weight-medium">{{ $item->causer?->name ?? 'Sistem / Anonim' }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">{{ $item->log_name }}</span>
                                    @if ($item->event)
                                        <span class="badge badge-light border ml-1">{{ $item->event }}</span>
                                    @endif
                                </td>
                                <td style="min-width: 280px; white-space: normal; word-break: break-word;">
                                    <div>{{ $item->description }}</div>
                                    @if (! empty($changes))
                                        <small class="text-muted d-block mt-1">
                                            Perubahan: {{ implode(', ', array_keys($changes['attributes'] ?? $changes['old'] ?? [])) }}
                                        </small>
                                    @endif
                                </td>
                                <td class="small">
                                    <div><i class="fas fa-network-wired text-muted mr-1"></i>{{ $item->ip_address ?: '-' }}</div>
                                    <div class="text-muted" title="{{ $item->user_agent }}">
                                        {{ trim(($item->browser ?: '-') . ' / ' . ($item->platform ?: '-')) }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Tidak ada log aktivitas yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end">
                {{ $logs->links() }}
            </div>
        </x-adminlte-card>
    </div>
</div>
