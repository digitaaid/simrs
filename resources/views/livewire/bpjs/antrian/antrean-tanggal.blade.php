<div class="row">
    <x-flash-message />
    @if ($formAntrian)
        <x-modal size="xl" title="Antrian Kodebooking " icon="fas fa-file-import" theme="dark">
            <div class="row">
                <div class="col-md-5">
                    @if ($antrian)
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <tr>
                                    <th width="40%">Kode Booking</th>
                                    <td><strong>{{ $antrian->kodebooking ?? '-' }}</strong></td>
                                </tr>
                                <tr>
                                    <th>No. Antrean</th>
                                    <td>{{ $antrian->noantrean ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal / Jam Praktek</th>
                                    <td>{{ $antrian->tanggal ?? '-' }} ({{ $antrian->jampraktek ?? '-' }})</td>
                                </tr>
                                <tr>
                                    <th>Jenis Kunjungan</th>
                                    <td>{{ $antrian->jeniskunjungan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>No. Referensi</th>
                                    <td>{{ $antrian->nomorreferensi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>No. RM</th>
                                    <td>{{ $antrian->norekammedis ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>NIK</th>
                                    <td><x-masked-nik :value="$antrian->nik" /></td>
                                </tr>
                                <tr>
                                    <th>No. Kartu BPJS</th>
                                    <td>{{ $antrian->nokapst ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>No. HP</th>
                                    <td>{{ $antrian->nohp ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Kode Poli / Dokter</th>
                                    <td>{{ $antrian->kodepoli ?? '-' }} / {{ $antrian->kodedokter ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Sumber Data</th>
                                    <td>{{ $antrian->sumberdata ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Estimasi Dilayani</th>
                                    <td>{{ $antrian->estimasidilayani ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Created Time</th>
                                    <td>{{ $antrian->createdtime ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Peserta BPJS</th>
                                    <td>{{ $antrian->ispeserta ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td><span class="badge badge-info">{{ $antrian->status ?? '-' }}</span></td>
                                </tr>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-light border text-muted text-center mb-0">Antrian tidak ditemukan</div>
                    @endif
                </div>
                <div class="col-md-7">
                    @if ($taskid)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover table-bordered text-nowrap mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Task ID</th>
                                        <th>Kode Booking</th>
                                        <th>Task Name</th>
                                        <th>Waktu RS</th>
                                        <th>Waktu Server</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($taskid as $item)
                                        <tr>
                                            <td>{{ $item->taskid }}</td>
                                            <td>{{ $item->kodebooking }}</td>
                                            <td>{{ $item->taskname }}</td>
                                            <td>{{ $item->wakturs }}</td>
                                            <td>{{ $item->waktu }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-light border text-muted text-center mb-0">Antrian belum check-in</div>
                    @endif
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button theme="danger" wire:click='form' class="btn-sm" icon="fas fa-times" label="Tutup"
                    data-dismiss="modal" />
            </x-slot>
        </x-modal>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Antrian Per Tanggal" theme="secondary" icon='fas fa-calendar-day'>
            <div class="row">
                <div class="col-md-3">
                    <x-adminlte-input wire:model.live="tanggal" type="date" name="tanggal" igroup-size="sm">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click='cari' theme="primary" label="Cari" />
                        </x-slot>
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            <x-loading-placeholder />
            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>No Antrean</th>
                            <th>Kode Booking</th>
                            <th>Action</th>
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
                                <td>{{ $item->tanggal ?? '-' }}</td>
                                <td><strong>{{ $item->noantrean ?? '-' }}</strong></td>
                                <td>
                                    <a href="{{ route('antrian.antreankodebooking', $item->kodebooking) }}">
                                        <strong>{{ $item->kodebooking }}</strong>
                                    </a>
                                </td>
                                <td>
                                    <x-adminlte-button wire:click="lihat('{{ $item->kodebooking }}')" class="btn-xs"
                                        theme="warning" label="Lihat" icon="fas fa-eye" />
                                </td>
                                <td>{{ $item->norekammedis ?? '-' }}</td>
                                <td><x-masked-nik :value="$item->nik" /></td>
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
                                <td colspan="16" class="text-center text-muted py-3">Belum ada data antrean pada tanggal ini. Silakan pilih tanggal lalu klik Cari.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
