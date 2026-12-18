<div class="row">
    <x-flash-message />

    <div class="col-md-12">
        <x-adminlte-card title="Monitoring Waktu Task ID Antrean BPJS" theme="secondary" icon="fas fa-user-clock">
            {{-- Form Pencarian Kode Booking --}}
            <form wire:submit.prevent="cari" class="row align-items-end mb-3">
                <div class="col-md-5 col-lg-4">
                    <x-adminlte-input wire:model="kodebooking" name="kodebooking" label="Kode Booking" igroup-size="sm"
                        placeholder="Masukkan kode booking antrean...">
                        <x-slot name="appendSlot">
                            <x-adminlte-button type="submit" theme="primary" label="Cari" icon="fas fa-search"
                                wire:loading.attr="disabled" wire:target="cari" />
                        </x-slot>
                    </x-adminlte-input>
                </div>

                @if (is_array($antrianInfo))
                    <div class="col-md-7 col-lg-8 mb-3">
                        <div class="border rounded bg-light px-3 py-2 small">
                            <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                                <div>
                                    <strong class="text-primary">{{ $antrianInfo['nama'] ?? '-' }}</strong>
                                    <span class="text-muted">(RM: {{ $antrianInfo['norm'] ?? '-' }})</span>
                                    <span class="mx-1">&bull;</span>
                                    <span>{{ $antrianInfo['namapoli'] ?? '-' }}</span>
                                    <span class="mx-1">&bull;</span>
                                    <span>{{ $antrianInfo['namadokter'] ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="badge badge-info">{{ $antrianInfo['jenispasien'] ?? '-' }}</span>
                                    @if (!empty($antrianInfo['taskid_lokal']))
                                        <span class="badge badge-success">Task ID Lokal: {{ $antrianInfo['taskid_lokal'] }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </form>

            <div wire:loading wire:target="cari" class="mb-3">
                @include('components.placeholder.placeholder-text')
            </div>

            {{-- Ringkasan Timeline Task ID 1 - 7 --}}
            <h6 class="font-weight-bold text-primary mb-2">
                <i class="fas fa-stopwatch mr-1"></i> Ringkasan Waktu Task ID (1 s/d 7)
            </h6>
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 75px;" class="text-center">Task ID</th>
                            <th>Tahapan Pelayanan</th>
                            <th style="width: 110px;" class="text-center">Status BPJS</th>
                            <th>Waktu RS (BPJS)</th>
                            <th>Waktu Server BPJS</th>
                            <th>Waktu Lokal SIMRS</th>
                            <th>Durasi dari Tahap Sebelumnya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ringkasan as $task => $baris)
                            @php
                                $ada = is_array($baris) && !empty($baris['ada']);
                                $waktuRs = is_array($baris) ? ($baris['wakturs'] ?? null) : null;
                                $waktuServer = is_array($baris) ? ($baris['waktu_server'] ?? null) : null;
                                $waktuLokal = is_array($baris) ? ($baris['waktu_lokal'] ?? null) : null;
                                $durasiPrev = is_array($baris) ? ($baris['durasi_prev'] ?? null) : null;
                                $label = is_array($baris) ? ($baris['taskname'] ?? ($baris['label'] ?? '-')) : '-';
                            @endphp
                            <tr wire:key="ringkasan-task-{{ $task }}" class="{{ (int) $task === 99 ? 'table-danger' : ($ada ? '' : 'text-muted') }}">
                                <td class="text-center">
                                    <span class="badge {{ (int) $task === 99 ? 'badge-danger' : ($ada ? 'badge-info' : 'badge-secondary') }}">
                                        Task {{ $task }}
                                    </span>
                                </td>
                                <td>{{ $label }}</td>
                                <td class="text-center">
                                    @if ($ada)
                                        <span class="badge badge-success"><i class="fas fa-check"></i> Tercatat</span>
                                    @else
                                        <span class="badge badge-light border">Belum Ada</span>
                                    @endif
                                </td>
                                <td><strong>{{ $waktuRs ?: '-' }}</strong></td>
                                <td>{{ $waktuServer ?: '-' }}</td>
                                <td>{{ $waktuLokal ?: '-' }}</td>
                                <td>
                                    @if ($durasiPrev)
                                        <span class="badge badge-light border text-primary">{{ $durasiPrev }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Belum ada data ringkasan Task ID.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Detail Raw Response List Task ID BPJS --}}
            <h6 class="font-weight-bold text-secondary mb-2">
                <i class="fas fa-list-ul mr-1"></i> Detail Respons List Task ID BPJS
            </h6>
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
                        @forelse ($taskid as $idx => $item)
                            <tr wire:key="raw-task-{{ $idx }}">
                                <td>
                                    <span class="badge {{ (int) data_get($item, 'taskid') === 99 ? 'badge-danger' : 'badge-info' }}">
                                        {{ data_get($item, 'taskid', '-') }}
                                    </span>
                                </td>
                                <td><strong>{{ data_get($item, 'kodebooking', '-') }}</strong></td>
                                <td>{{ data_get($item, 'taskname', '-') }}</td>
                                <td>{{ data_get($item, 'wakturs', '-') }}</td>
                                <td>{{ data_get($item, 'waktu', '-') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    Masukkan Kode Booking lalu klik <b>Cari</b> untuk melihat daftar Task ID dari BPJS.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
