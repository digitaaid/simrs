<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <x-adminlte-card title="Monitoring Data Kunjungan" theme="secondary">
            <div class="row mb-2">
                <div class="col-md-3">
                    <x-adminlte-select wire:model="jenispelayanan" igroup-size="sm" name="jenispelayanan">
                        <option value="1">Rawat Inap</option>
                        <option value="2">Rawat Jalan</option>
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-hospital"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-select>
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tanggal" wire:keydown.enter="cari" type="date" name="tanggal" igroup-size="sm">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cari" wire:loading.attr="disabled" wire:target="cari"
                                theme="primary" label="Cari" />
                        </x-slot>
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-4">
                    @if (count($kunjungans) > 0)
                        <x-adminlte-input wire:model.live.debounce.300ms="search" name="search" igroup-size="sm"
                            placeholder="Filter No SEP / No Kartu / Nama / Poli / Diagnosa...">
                            <x-slot name="prependSlot">
                                <div class="input-group-text text-secondary">
                                    <i class="fas fa-filter"></i>
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                    @endif
                </div>
                <div class="col-md-2 text-right">
                    @if (count($kunjungans) > 0)
                        <span class="badge badge-info mt-1">Total: {{ count($this->filteredKunjungans) }} / {{ count($kunjungans) }}</span>
                    @endif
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
                                <th>Tanggal SEP</th>
                                <th>Tanggal Pulang</th>
                                <th>Pelayanan</th>
                                <th>Kelas Rawat</th>
                                <th>No Kartu</th>
                                <th>Nama Peserta</th>
                                <th>Poli</th>
                                <th>Diagnosa</th>
                                <th>No Rujukan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->filteredKunjungans as $item)
                                <tr wire:key="kunjungan-{{ $item['noSep'] ?? $loop->index }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item['noSep'] ?? '-' }}</strong></td>
                                    <td>{{ $item['tglSep'] ?? '-' }}</td>
                                    <td>{{ $item['tglPlgSep'] ?? '-' }}</td>
                                    <td>{{ $item['jnsPelayanan'] ?? '-' }}</td>
                                    <td class="text-center">{{ $item['kelasRawat'] ?? '-' }}</td>
                                    <td>{{ $item['noKartu'] ?? '-' }}</td>
                                    <td>{{ $item['nama'] ?? '-' }}</td>
                                    <td>{{ $item['poli'] ?? '-' }}</td>
                                    <td>{{ $item['diagnosa'] ?? '-' }}</td>
                                    <td>{{ $item['noRujukan'] ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-3">
                                        Belum ada data kunjungan. Silakan pilih jenis pelayanan dan tanggal, lalu klik Cari.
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
