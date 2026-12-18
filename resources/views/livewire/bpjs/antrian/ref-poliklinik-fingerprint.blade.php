<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Referensi Poliklinik Fingerprint" theme="secondary" icon="fas fa-clinic-medical">
            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Poliklinik</th>
                            <th>Kode Poliklinik</th>
                            <th>Nama Subspesialis</th>
                            <th>Kode Subspesialis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($polikliniks as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->namapoli }}</td>
                                <td><code>{{ $item->kodepoli }}</code></td>
                                <td>{{ $item->namasubspesialis }}</td>
                                <td><code>{{ $item->kodesubspesialis }}</code></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Belum ada data referensi poliklinik fingerprint.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
