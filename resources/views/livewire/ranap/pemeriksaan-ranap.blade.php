<div>
    <x-flash-message />
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box
                    title="{{ count($kunjungans) ? $kunjungans->where('status', '1')->count() : '-' }}"
                    text="Pasien Rawat Inap Aktif" theme="success" icon="fas fa-procedures" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box
                    title="{{ count($kunjungans) ? $kunjungans->count() : '-' }}"
                    text="Total Pasien Rawat Inap" theme="info" icon="fas fa-bed" />
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <x-adminlte-card title="Data Pasien Pemeriksaan Rawat Inap" theme="secondary" icon="fas fa-stethoscope">
            <div class="row">
                <div class="col-md-3">
                    <x-adminlte-input wire:model.change='tanggal' type="date" name="tanggal" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-5"></div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.500ms="search" name="search" placeholder="Pencarian Pasien (Nama / No RM / Kode)"
                        igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-search"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>
            @php
                $heads = [
                    'No',
                    'Kode',
                    'Counter',
                    'No RM',
                    'Nama Pasien',
                    'Status',
                    'Surat Kontrol',
                    'Tgl Masuk',
                    'Tgl Pulang',
                    'Layanan',
                    'Unit / Kamar',
                    'Dokter DPJP',
                    'Kartu BPJS',
                    'NIK',
                    'PIC',
                ];
            @endphp
            <x-adminlte-datatable id="table1" class="text-nowrap" :heads="$heads" bordered hoverable compressed>
                @foreach ($kunjungans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('pemeriksaan.ranap.proses', $item->kode) }}">
                                {{ $item->kode }}
                            </a>
                        </td>
                        <td>{{ $item->counter }}</td>
                        <td>{{ $item->norm }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>
                            @switch($item->status)
                                @case(1)
                                    <span class="badge bg-warning float-right">{{ $item->status }}. Aktif</span>
                                @break

                                @case(2)
                                    <span class="badge bg-success float-right">{{ $item->status }}. Selesai</span>
                                @break

                                @case(99)
                                    <span class="badge bg-danger float-right">{{ $item->status }}. Batal</span>
                                @break

                                @default
                            @endswitch
                        </td>
                        <td>
                            @include('livewire.partials.surat-kontrol-status-cell', [
                                'kunjungan' => $item,
                            ])
                        </td>
                        <td>{{ $item->tgl_masuk }}</td>
                        <td>{{ $item->tgl_pulang }}</td>
                        <td>
                            @if ($item->jeniskunjungan == 6)
                                Rawat Inap
                            @endif
                        </td>
                        <td>{{ $item->units->nama ?? '-' }} {{ $item->beds ? '(' . $item->beds->namaruang . ' - ' . $item->beds->nomorbed . ')' : '' }}</td>
                        <td>{{ $item->dokters->nama ?? '-' }}</td>
                        <td>{{ $item->nomorkartu ?? '-' }}</td>
                        <td>{{ $item->nik ?? '-' }}</td>
                        <td>{{ $item->pic1->name ?? '-' }}</td>
                    </tr>
                @endforeach
            </x-adminlte-datatable>
        </x-adminlte-card>
    </div>
</div>
