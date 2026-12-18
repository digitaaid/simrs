<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <x-adminlte-card title="Monitoring Klaim Jasa Raharja" theme="secondary">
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
                    <x-adminlte-input wire:model="tanggalmulai" type="date" name="tanggalmulai" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tanggalakhir" wire:keydown.enter="cari" type="date" name="tanggalakhir" igroup-size="sm">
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
                                <th>Tgl SEP</th>
                                <th>Tgl Pulang</th>
                                <th>No Kartu</th>
                                <th>Nama</th>
                                <th>No MR</th>
                                <th>Poli</th>
                                <th>Diagnosa</th>
                                <th>Tgl Kejadian</th>
                                <th>No Register</th>
                                <th>Status Dijamin</th>
                                <th>Status Dikirim</th>
                                <th class="text-right">Biaya Dijamin</th>
                                <th class="text-right">Plafon</th>
                                <th class="text-right">Jml Dibayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kunjungans as $item)
                                <tr wire:key="jr-{{ data_get($item, 'sep.noSEP', data_get($item, 'noSEP', $loop->index)) }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ data_get($item, 'sep.noSEP', data_get($item, 'noSEP', '-')) }}</strong></td>
                                    <td>{{ data_get($item, 'sep.tglSEP', data_get($item, 'tglSep', '-')) }}</td>
                                    <td>{{ data_get($item, 'sep.tglPlgSEP', data_get($item, 'tglPulang', '-')) }}</td>
                                    <td>{{ data_get($item, 'sep.peserta.noKartu', data_get($item, 'peserta.noKartu', '-')) }}</td>
                                    <td>{{ data_get($item, 'sep.peserta.nama', data_get($item, 'peserta.nama', '-')) }}</td>
                                    <td>{{ data_get($item, 'sep.peserta.noMR', data_get($item, 'peserta.noMR', '-')) }}</td>
                                    <td>{{ data_get($item, 'sep.poli', data_get($item, 'poli', '-')) }}</td>
                                    <td>{{ data_get($item, 'sep.diagnosa', data_get($item, 'diagnosa', '-')) }}</td>
                                    <td>{{ data_get($item, 'jasaRaharja.tglKejadian', '-') }}</td>
                                    <td>{{ data_get($item, 'jasaRaharja.noRegister', '-') }}</td>
                                    <td>{{ data_get($item, 'jasaRaharja.ketStatusDijamin', '-') }}</td>
                                    <td>{{ data_get($item, 'jasaRaharja.ketStatusDikirim', '-') }}</td>
                                    <td class="text-right">{{ money((float) data_get($item, 'jasaRaharja.biayaDijamin', 0), 'IDR') }}</td>
                                    <td class="text-right">{{ money((float) data_get($item, 'jasaRaharja.plafon', 0), 'IDR') }}</td>
                                    <td class="text-right font-weight-bold">{{ money((float) data_get($item, 'jasaRaharja.jmlDibayar', 0), 'IDR') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="16" class="text-center text-muted py-3">
                                        Belum ada data klaim Jasa Raharja. Silakan pilih filter lalu klik Cari.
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
