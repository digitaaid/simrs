<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Antrian Kodebooking" theme="secondary" icon='fas fa-calendar-check'>
            @if ($antrian)
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <tr>
                            <th width="30%">Kode Booking</th>
                            <td><strong>{{ $antrian->kodebooking ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <th>No. Antrean</th>
                            <td><strong>{{ $antrian->noantrean ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <th>Tanggal Periksa</th>
                            <td>{{ $antrian->tanggal ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jam Praktek</th>
                            <td>{{ $antrian->jampraktek ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Kode Poli / Kode Dokter</th>
                            <td>{{ $antrian->kodepoli ?? '-' }} / {{ $antrian->kodedokter ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kunjungan</th>
                            <td>{{ $antrian->jeniskunjungan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Referensi</th>
                            <td>{{ $antrian->nomorreferensi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>No. Rekam Medis</th>
                            <td>{{ $antrian->norekammedis ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>NIK</th>
                            <td>{{ $antrian->nik ?? '-' }}</td>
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
                <div class="alert alert-light border text-muted text-center mb-0">
                    Data antrean tidak ditemukan.
                </div>
            @endif
        </x-adminlte-card>
    </div>
</div>
