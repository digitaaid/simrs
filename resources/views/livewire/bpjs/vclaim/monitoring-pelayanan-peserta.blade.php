<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ count($kunjungans) }}" text="Total Kunjungan" theme="success"
                    icon="fas fa-user-injured" />
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <x-adminlte-card title="Monitoring Pelayanan Peserta" theme="secondary">
            <div class="row mb-2">
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tanggalMulai" type="date" name="tanggalMulai" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tanggalAkhir" type="date" name="tanggalAkhir" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="nomorkartu" wire:keydown.enter="cari" name="nomorkartu" igroup-size="sm"
                        placeholder="Nomor Kartu BPJS">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cari" wire:loading.attr="disabled" wire:target="cari"
                                theme="primary" label="Cari" />
                        </x-slot>
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-id-card"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            <div wire:loading wire:target="cari" class="col-md-12">
                @include('components.placeholder.placeholder-text')
            </div>

            <div wire:loading.remove wire:target="cari">
                <div class="table-responsive">
                    <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>No SEP</th>
                                <th>Tgl SEP</th>
                                <th>Tgl Pulang</th>
                                <th>No Kartu</th>
                                <th>Nama Peserta</th>
                                <th>Jns Pelayanan</th>
                                <th>Kelas Rawat</th>
                                <th>Diagnosa</th>
                                <th>Poli</th>
                                <th>PPK Pelayanan</th>
                                <th>No Rujukan</th>
                                <th>Flag</th>
                                <th>Asuransi</th>
                                <th>Poli Tuj SEP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kunjungans as $item)
                                <tr wire:key="histori-{{ $item['noSep'] ?? $loop->index }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item['noSep'] ?? '-' }}</strong></td>
                                    <td>{{ $item['tglSep'] ?? '-' }}</td>
                                    <td>{{ $item['tglPlgSep'] ?? '-' }}</td>
                                    <td>{{ $item['noKartu'] ?? '-' }}</td>
                                    <td>{{ $item['namaPeserta'] ?? '-' }}</td>
                                    <td>{{ $item['jnsPelayanan'] ?? '-' }}</td>
                                    <td class="text-center">{{ $item['kelasRawat'] ?? '-' }}</td>
                                    <td>{{ $item['diagnosa'] ?? '-' }}</td>
                                    <td>{{ $item['poli'] ?? '-' }}</td>
                                    <td>{{ $item['ppkPelayanan'] ?? '-' }}</td>
                                    <td>{{ $item['noRujukan'] ?? '-' }}</td>
                                    <td>{{ $item['flag'] ?? '-' }}</td>
                                    <td>{{ $item['asuransi'] ?? '-' }}</td>
                                    <td>{{ $item['poliTujSep'] ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="15" class="text-center text-muted py-3">
                                        Masukkan Nomor Kartu BPJS dan rentang tanggal (maks. 90 hari), lalu klik Cari.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-adminlte-card>
    </div>
</div>
