<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Antrian Dokter Poliklinik" theme="secondary" icon="fas fa-user-md">
            <div class="row mb-2">
                <div class="col-md-3">
                    <x-adminlte-input wire:model="kodepoli" name="kodepoli" label="Kode Poli" igroup-size="sm"
                        placeholder="Contoh: ANA" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="kodedokter" name="kodedokter" label="Kode Dokter" igroup-size="sm"
                        placeholder="Kode Dokter BPJS" />
                </div>
                <div class="col-md-2">
                    <x-adminlte-select wire:model="hari" name="hari" label="Hari" igroup-size="sm">
                        <option value="">Pilih Hari</option>
                        <option value="1">1 - Senin</option>
                        <option value="2">2 - Selasa</option>
                        <option value="3">3 - Rabu</option>
                        <option value="4">4 - Kamis</option>
                        <option value="5">5 - Jumat</option>
                        <option value="6">6 - Sabtu</option>
                        <option value="7">7 - Minggu</option>
                        <option value="8">8 - Hari Libur</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="jampraktek" name="jampraktek" label="Jam Praktek" igroup-size="sm"
                        placeholder="Contoh: 08:00-12:00">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cari" theme="primary" label="Cari" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>
            <div wire:loading class="col-md-12">
                @include('components.placeholder.placeholder-text')
            </div>
            <div wire:loading.remove>
                <div class="table-responsive">
                    <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>No Antrean</th>
                                <th>Kode Booking</th>
                                <th>No RM</th>
                                <th>NIK</th>
                                <th>No Kartu</th>
                                <th>No HP</th>
                                <th>Kode Poli</th>
                                <th>Kode Dokter</th>
                                <th>Jenis Kunjungan</th>
                                <th>No Referensi</th>
                                <th>Sumber Data</th>
                                <th>Status</th>
                                <th>Created Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($antrians as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ !empty($item->tanggal) ? (is_numeric($item->tanggal) ? \Carbon\Carbon::createFromTimestampMs($item->tanggal)->setTimezone('Asia/Jakarta')->format('Y-m-d') : $item->tanggal) : '-' }}</td>
                                    <td><strong>{{ $item->noantrean ?? '-' }}</strong></td>
                                    <td>
                                        <a href="{{ route('antrian.antreankodebooking', $item->kodebooking) }}" target="_blank">
                                            <strong>{{ $item->kodebooking }}</strong>
                                        </a>
                                    </td>
                                    <td>{{ $item->norekammedis ?? '-' }}</td>
                                    <td>{{ $item->nik ?? '-' }}</td>
                                    <td>{{ $item->nokapst ?? '-' }}</td>
                                    <td>{{ $item->nohp ?? '-' }}</td>
                                    <td>{{ $item->kodepoli ?? '-' }}</td>
                                    <td>{{ $item->kodedokter ?? '-' }}</td>
                                    <td>{{ $item->jeniskunjungan ?? '-' }}</td>
                                    <td>{{ $item->nomorreferensi ?? '-' }}</td>
                                    <td>{{ $item->sumberdata ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ $item->status ?? '-' }}</span>
                                    </td>
                                    <td>{{ !empty($item->createdtime) ? (is_numeric($item->createdtime) ? \Carbon\Carbon::createFromTimestampMs($item->createdtime)->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s') : $item->createdtime) : '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="15" class="text-center text-muted py-3">Belum ada data antrean. Silakan isi filter lalu klik Cari.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-adminlte-card>
    </div>
</div>
