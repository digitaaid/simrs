<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ strtoupper(flash()->class) }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif

    <div class="col-md-12">
        <x-adminlte-card title="Bridging Condition (Diagnosa ICD-10) - Satu Sehat" theme="secondary"
            icon="fas fa-file-medical-alt">
            <div class="row mb-2">
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live="tanggalperiksa" type="date" name="tanggalperiksa"
                        igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-4"></div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.300ms="search" name="search"
                        placeholder="Cari No RM / Nama / Kode / Encounter ID" igroup-size="sm">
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
                            <th>Kode Kunjungan</th>
                            <th>No RM / Pasien</th>
                            <th>IHS Patient</th>
                            <th>Encounter ID</th>
                            <th>Diagnosa (ICD-10)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kunjungans as $item)
                            <tr wire:key="cond-{{ $item->id }}">
                                <td>{{ $loop->index + $kunjungans->firstItem() }}</td>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->norm }} - {{ $item->nama }}</td>
                                <td>
                                    @if ($item->pasien?->idpatient)
                                        <span class="badge badge-success">{{ $item->pasien->idpatient }}</span>
                                    @else
                                        <span class="badge badge-warning">Belum Sync</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->idencounter)
                                        <span class="badge badge-info">{{ $item->idencounter }}</span>
                                    @else
                                        <span class="badge badge-secondary">Belum Sync</span>
                                    @endif
                                </td>
                                <td>{{ $item->asesmenrajal?->icd1 ?? '-' }}</td>
                                <td>
                                    @if ($item->idencounter)
                                        <x-adminlte-button
                                            wire:click="getConditionByEncounter('{{ $item->idencounter }}')"
                                            class="btn-xs" theme="info" icon="fas fa-eye" label="Cek" />
                                        @if ($item->asesmenrajal?->icd1 && $item->pasien?->idpatient)
                                            <x-adminlte-button wire:click="createCondition('{{ $item->kode }}')"
                                                class="btn-xs" theme="success" icon="fas fa-paper-plane"
                                                label="Kirim Condition" />
                                        @endif
                                    @else
                                        <span class="text-muted small">Perlu Encounter ID</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Data kunjungan tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">
                {{ $kunjungans->links() }}
            </div>
        </x-adminlte-card>
    </div>

    @if ($showDetailModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title"><i class="fas fa-file-medical-alt"></i> {{ $detailTitle }}</h5>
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
