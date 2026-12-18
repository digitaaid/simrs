<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ strtoupper(flash()->class) }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif

    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalUnit }}" text="Total Unit / Poliklinik" theme="primary"
                    icon="fas fa-hospital" />
            </div>
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalSynced }}" text="Sudah Sync Organization ID" theme="success"
                    icon="fas fa-check-circle" />
            </div>
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalUnsynced }}" text="Belum Sync Organization ID" theme="warning"
                    icon="fas fa-exclamation-triangle" />
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Bridging Organization Unit - Satu Sehat" theme="secondary" icon="fas fa-hospital">
            <div class="row mb-2">
                <div class="col-md-4">
                    <x-adminlte-button wire:click="getOrganizationPartOf" class="btn-sm" theme="info"
                        icon="fas fa-cloud-download-alt" label="Cek Organization di Satu Sehat (GET)" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-select wire:model.live="filterSync" name="filterSync" igroup-size="sm">
                        <option value="all">Semua Unit</option>
                        <option value="synced">Sudah Memiliki Organization ID</option>
                        <option value="unsynced">Belum Memiliki Organization ID</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.300ms="search" name="search"
                        placeholder="Cari Nama / Kode / Organization ID" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-search"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm text-nowrap table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Nama Unit</th>
                            <th>Jenis</th>
                            <th>Organization ID (Satu Sehat)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($units as $item)
                            <tr wire:key="org-{{ $item->id }}">
                                <td>{{ $loop->index + $units->firstItem() }}</td>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->jenis ?? '-' }}</td>
                                <td>
                                    @if ($item->idorganization)
                                        <span class="badge badge-success">{{ $item->idorganization }}</span>
                                    @else
                                        <span class="badge badge-warning">Belum Sync</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->idorganization)
                                        <x-adminlte-button wire:click="getOrganizationDetail({{ $item->id }})"
                                            class="btn-xs" theme="primary" icon="fas fa-eye" label="Detail" />
                                    @else
                                        <x-adminlte-button wire:click="createOrganization({{ $item->id }})"
                                            wire:confirm="Buat Organization '{{ $item->nama }}' di Satu Sehat?"
                                            class="btn-xs" theme="success" icon="fas fa-plus"
                                            label="Create Organization" />
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Data unit tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">
                {{ $units->links() }}
            </div>
        </x-adminlte-card>
    </div>

    @if ($showDetailModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title"><i class="fas fa-hospital"></i> {{ $detailTitle }}</h5>
                        <button type="button" class="close" wire:click="closeDetailModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
                        <pre class="bg-light p-3 border rounded" style="font-size: 12px;">{{ $detailJson }}</pre>
                    </div>
                    <div class="modal-footer">
                        <x-adminlte-button wire:click="closeDetailModal" theme="secondary" label="Tutup"
                            icon="fas fa-times" class="btn-sm" />
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
