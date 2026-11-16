<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ ucfirst(flash()->class) }}!" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Referensi Kelas Kamar Aplicares ({{ $totalItems }} item)" theme="secondary" icon="fas fa-clinic-medical">
            <x-slot name="toolsSlot">
                <x-adminlte-button label="Refresh" theme="primary" class="btn-sm" icon="fas fa-sync-alt"
                    wire:click="loadData(true)" wire:loading.attr="disabled" wire:target="loadData" />
            </x-slot>

            <div wire:loading wire:target="loadData" class="mb-2">
                @include('components.placeholder.placeholder-text')
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Kode Kelas</th>
                            <th>Nama Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kelas as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><code>{{ $item['kodekelas'] ?? '-' }}</code></td>
                                <td>{{ $item['namakelas'] ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada data referensi kelas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
