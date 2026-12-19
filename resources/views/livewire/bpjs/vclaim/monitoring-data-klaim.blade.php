<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <x-adminlte-card title="Monitoring Data Klaim" theme="secondary">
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
                    <x-adminlte-select wire:model="statusklaim" igroup-size="sm" name="statusklaim">
                        <option value="1">Proses Verifikasi</option>
                        <option value="2">Pending Verifikasi</option>
                        <option value="3">Klaim</option>
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-hand-holding-medical"></i>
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
                <div class="col-md-3">
                    @if (count($kunjungans) > 0)
                        <x-adminlte-input wire:model.live.debounce.300ms="search" name="search" igroup-size="sm"
                            placeholder="Filter No SEP / FPK / Nama / INACBG...">
                            <x-slot name="prependSlot">
                                <div class="input-group-text text-secondary">
                                    <i class="fas fa-filter"></i>
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                    @endif
                </div>
            </div>

            @if (count($kunjungans) > 0)
                <div class="row mb-2">
                    <div class="col-md-12">
                        <span class="badge badge-info mr-1">Total Klaim: {{ $this->summary['count'] }}</span>
                        <span class="badge badge-primary mr-1">Pengajuan: {{ money($this->summary['byPengajuan'], 'IDR') }}</span>
                        <span class="badge badge-warning mr-1">Tarif RS: {{ money($this->summary['byTarifRS'], 'IDR') }}</span>
                        <span class="badge badge-success">Disetujui: {{ money($this->summary['bySetujui'], 'IDR') }}</span>
                    </div>
                </div>
            @endif

            <div wire:loading wire:target="cari" class="col-md-12">
                @include('components.placeholder.placeholder-text')
            </div>

            <div wire:loading.remove wire:target="cari">
                <div class="table-responsive">
                    <table class="table text-nowrap table-sm table-hover table-bordered align-middle mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>No SEP</th>
                                <th>No FPK</th>
                                <th>Tgl SEP</th>
                                <th>Tgl Pulang</th>
                                <th>No Kartu</th>
                                <th>No MR</th>
                                <th>Nama Peserta</th>
                                <th>Kelas</th>
                                <th>Poli</th>
                                <th>Status</th>
                                <th class="text-right">By Pengajuan</th>
                                <th class="text-right">By Tarif Gruper</th>
                                <th class="text-right">By Tarif RS</th>
                                <th class="text-right">By Topup</th>
                                <th class="text-right">By Setujui</th>
                                <th>Kode INACBG</th>
                                <th>Deskripsi INACBG</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->filteredKlaims as $item)
                                <tr wire:key="klaim-{{ $item['noSEP'] ?? $loop->index }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item['noSEP'] ?? '-' }}</strong></td>
                                    <td>{{ $item['noFPK'] ?? '-' }}</td>
                                    <td>{{ $item['tglSep'] ?? '-' }}</td>
                                    <td>{{ $item['tglPulang'] ?? '-' }}</td>
                                    <td>{{ data_get($item, 'peserta.noKartu', '-') }}</td>
                                    <td>{{ data_get($item, 'peserta.noMR', '-') }}</td>
                                    <td>{{ data_get($item, 'peserta.nama', '-') }}</td>
                                    <td class="text-center">{{ $item['kelasRawat'] ?? '-' }}</td>
                                    <td>{{ $item['poli'] ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ $item['status'] ?? '-' }}</span>
                                    </td>
                                    <td class="text-right">{{ money(data_get($item, 'biaya.byPengajuan', 0), 'IDR') }}</td>
                                    <td class="text-right">{{ money(data_get($item, 'biaya.byTarifGruper', 0), 'IDR') }}</td>
                                    <td class="text-right">{{ money(data_get($item, 'biaya.byTarifRS', 0), 'IDR') }}</td>
                                    <td class="text-right">{{ money(data_get($item, 'biaya.byTopup', 0), 'IDR') }}</td>
                                    <td class="text-right font-weight-bold">{{ money(data_get($item, 'biaya.bySetujui', 0), 'IDR') }}</td>
                                    <td><code>{{ data_get($item, 'Inacbg.kode', '-') }}</code></td>
                                    <td class="text-wrap" style="min-width: 240px;">{{ data_get($item, 'Inacbg.nama', '-') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="18" class="text-center text-muted py-3">
                                        Belum ada data klaim. Silakan pilih filter lalu klik Cari.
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
