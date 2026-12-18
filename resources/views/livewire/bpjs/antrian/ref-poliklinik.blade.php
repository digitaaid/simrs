<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Referensi Poliklinik ({{ count($polikliniks) }} item)" theme="secondary" icon="fas fa-clinic-medical">
            <x-slot name="toolsSlot">
                <x-adminlte-button label="Refresh" theme="primary" class="btn-xs" icon="fas fa-sync-alt"
                    wire:click="loadData(true)" wire:loading.attr="disabled" wire:target="loadData" />
            </x-slot>

            <div wire:loading wire:target="loadData" class="mb-2">
                @include('components.placeholder.placeholder-text')
            </div>

            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Kode Poliklinik</th>
                            <th>Nama Poliklinik</th>
                            <th>Kode Subspesialis</th>
                            <th>Nama Subspesialis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($polikliniks as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><code>{{ data_get($item, 'kdpoli', '-') }}</code></td>
                                <td>{{ data_get($item, 'nmpoli', '-') }}</td>
                                <td><code>{{ data_get($item, 'kdsubspesialis', '-') }}</code></td>
                                <td>{{ data_get($item, 'nmsubspesialis', '-') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Belum ada data referensi poliklinik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
