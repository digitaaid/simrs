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
    </div>
</div>
