<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Referensi Kelas Kamar" theme="secondary" icon="fas fa-clinic-medical">
            @php
                $heads = ['#', 'Nama Kelas', 'Kode Kelas'];
            @endphp
            <x-adminlte-datatable id="table1" :heads="$heads" hoverable bordered compressed>
                @foreach ($kelas as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->namakelas }}</td>
                        <td>{{ $item->kodekelas }}</td>
                    </tr>
                @endforeach
            </x-adminlte-datatable>
        </x-adminlte-card>
        <x-adminlte-button label="Update Ketersediaan Kamar" theme="primary" icon="fas fa-sync-alt" wire:click="update_bed"/>
        <x-adminlte-card title="Ketersediaan Kamar" theme="secondary" icon="fas fa-clinic-medical">
            @php
                //          +"tersediapriawanita": 2
                // +"tersedia": 1
                // +"tersediawanita": 0
                // +"stat": "Sudah"
                // +"tersediapria": 0
                // +"lastupdate": "08 Jun 2026 12:49:05:227"
                // +"kapasitas": 2
                // +"last_update": 1780897745227
                // +"namakelas": "KELAS II"
                // +"namaruang": "RUANG CIREMAI"
                // +"koderuang": "CRM"
                // +"rownumber": 1
                // +"kodekelas": "KL2"
                $heads = ['#', 'Nama Ruangan', 'Kode Ruangan','Nama Kelas', 'Kode Kelas', 'Kapasitas', 'Tersedia', 'Tersedia Pria', 'Tersedia Wanita', 'Tersedia Pria Wanita', 'Status', 'Last Update'];
            @endphp
            <x-adminlte-datatable id="table1" :heads="$heads" hoverable bordered compressed>
                @foreach ($ruangan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->namaruang }}</td>
                        <td>{{ $item->koderuang }}</td>
                        <td>{{ $item->namakelas }}</td>
                        <td>{{ $item->kodekelas }}</td>
                        <td>{{ $item->kapasitas }}</td>
                        <td>{{ $item->tersedia }}</td>
                        <td>{{ $item->tersediapria }}</td>
                        <td>{{ $item->tersediawanita }}</td>
                        <td>{{ $item->tersediapriawanita }}</td>
                        <td>{{ $item->stat }}</td>
                        <td>{{ $item->lastupdate }}</td>
                    </tr>
                @endforeach
            </x-adminlte-datatable>
        </x-adminlte-card>
    </div>
</div>
