<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Referensi Jadwal Dokter" icon="fa fa-calendar-alt" theme="secondary">
            <div class="row">
                <div class="col-md-3">
                    <x-adminlte-input wire:model.live="kodepoli" name="kodepoli" label="Poliklinik" igroup-size="sm"
                        fgroup-class="row" label-class="text-left col-3" igroup-class="col-9">
                    </x-adminlte-input>
                    <x-search-table :isSearching="$searchingPoliklinik" :data="$polikliniks" :columns="['Kode Poliklinik', 'Nama Poliklinik']"
                        clickEvent="selectPoliklinik" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tanggal" type="date" name="tanggal" label="Tanggal"
                        igroup-size="sm" fgroup-class="row" label-class="text-left col-3" igroup-class="col-9">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click='cari' theme="primary" label="Cari" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            <div wire:loading class="col-md-12">
                @include('components.placeholder.placeholder-text')
            </div>
            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Hari</th>
                            <th>Dokter</th>
                            <th>Poliklinik</th>
                            <th>Subspesialis</th>
                            <th>Jam Praktek</th>
                            <th class="text-center">Kapasitas</th>
                            <th class="text-center">Libur</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwals as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->namahari }} ({{ $item->hari }})</td>
                                <td><strong>{{ $item->namadokter }}</strong> ({{ $item->kodedokter }})</td>
                                <td>{{ $item->namapoli }} ({{ $item->kodepoli }})</td>
                                <td>{{ $item->namasubspesialis }} ({{ $item->kodesubspesialis }})</td>
                                <td>{{ $item->jadwal }}</td>
                                <td class="text-center">{{ $item->kapasitaspasien }}</td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $item->libur ? 'danger' : 'success' }}">
                                        {{ $item->libur ? 'Libur' : 'Aktif' }}
                                    </span>
                                </td>
                                <td>
                                    <a
                                        href="{{ route('antrian.antreandokter') }}?kodepoli={{ $item->kodepoli }}&kodedokter={{ $item->kodedokter }}&hari={{ $item->hari }}&jampraktek={{ $item->jadwal }}">
                                        <x-adminlte-button class="btn-xs" theme="primary" icon="fas fa-list" label="Antrian" />
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">Belum ada data jadwal dokter. Pilih poliklinik dan tanggal lalu klik Cari.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
