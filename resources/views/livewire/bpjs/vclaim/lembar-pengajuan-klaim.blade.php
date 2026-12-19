<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <x-adminlte-card title="Lembar Pengajuan Klaim (LPK)" theme="secondary">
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
                                <th>Tgl Masuk</th>
                                <th>Tgl Keluar</th>
                                <th>No Kartu</th>
                                <th>Nama</th>
                                <th>Poli</th>
                                <th>DPJP</th>
                                <th>Diagnosa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lpks as $item)
                                <tr wire:key="lpk-{{ data_get($item, 'noSep', $loop->index) }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ data_get($item, 'noSep', '-') }}</strong></td>
                                    <td>{{ data_get($item, 'tglMasuk', '-') }}</td>
                                    <td>{{ data_get($item, 'tglKeluar', '-') }}</td>
                                    <td>{{ data_get($item, 'peserta.noKartu', '-') }}</td>
                                    <td>{{ data_get($item, 'peserta.nama', '-') }}</td>
                                    <td>{{ data_get($item, 'poli.eksekutif', data_get($item, 'poli.nama', '-')) }}</td>
                                    <td>{{ data_get($item, 'DPJP.dokter.nama', '-') }}</td>
                                    <td>{{ data_get($item, 'diagnosa.0.list.kode', '-') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-3">
                                        Belum ada data LPK. Pilih jenis pelayanan dan tanggal masuk, lalu klik Cari.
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
