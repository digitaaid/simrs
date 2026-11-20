<div>
    <x-flash-message />
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box
                    title="{{ count($kunjungans) ? $kunjungans->where('status', '!=', 99)->count() : 0 }}"
                    text="Total Pasien" theme="info" icon="fas fa-users" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box
                    title="{{ count($kunjungans) ? $kunjungans->where('status', '!=', 99)->whereNull('user4')->count() : 0 }}"
                    text="Belum Diverifikasi Kasir" theme="warning" icon="fas fa-clock" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box
                    title="{{ count($kunjungans) ? $kunjungans->where('status', '!=', 99)->whereNotNull('user4')->count() : 0 }}"
                    text="Sudah Diverifikasi Kasir" theme="success" icon="fas fa-check-double" />
            </div>
            <div class="col-lg-3 col-6">
                @php
                    $totalTagihanHariIni = collect($kunjungans)
                        ->where('status', '!=', 99)
                        ->sum(fn ($k) => floatval($k->layanans->sum('subtotal')) + floatval($k->resepfarmasidetails->sum('subtotal')));
                @endphp
                <x-adminlte-small-box
                    title="{{ money($totalTagihanHariIni, 'IDR') }}"
                    text="Estimasi Tagihan Unit" theme="primary" icon="fas fa-cash-register" />
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Data {{ $this->pageTitle }}" theme="secondary" icon="fas fa-cash-register">
            <div class="row mb-2">
                <div class="col-md-3">
                    <x-adminlte-input wire:model.change="tanggal" type="date" name="tanggal" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-5"></div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.300ms="search" name="search"
                        placeholder="Cari Nama / No RM / Kode / SEP..." igroup-size="sm">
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
                    'Action',
                    'Verifikasi Kasir',
                    'Kode',
                    'No RM',
                    'Nama Pasien',
                    'Penjamin',
                    'Status Kunjungan',
                    'Tgl Masuk',
                    'Tgl Pulang',
                    'Unit',
                    'Dokter',
                    'Total Layanan',
                    'Total Farmasi',
                    'Total Tagihan',
                    'Verifikator Kasir',
                ];
            @endphp
            <x-adminlte-datatable id="tableKasir" class="text-nowrap" :heads="$heads" bordered hoverable compressed>
                @foreach ($kunjungans as $item)
                    @php
                        $biayaLayanan = floatval($item->layanans->sum('subtotal'));
                        $biayaFarmasi = floatval($item->resepfarmasidetails->sum('subtotal'));
                        $totalTagihan = $biayaLayanan + $biayaFarmasi;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route($this->prosesRouteName, $item->kode) }}">
                                <x-adminlte-button class="btn-xs" theme="primary" icon="fas fa-cash-register"
                                    label="Proses" title="Proses Kasir & Layanan" />
                            </a>
                            <a href="{{ route('print.notarajalf', $item->kode) }}" target="_blank">
                                <x-adminlte-button class="btn-xs" theme="success" icon="fas fa-print"
                                    title="Cetak Nota Pembayaran (1 Episode)" />
                            </a>
                        </td>
                        <td>
                            @if ($item->pic4)
                                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Sudah Diverifikasi</span>
                            @else
                                <span class="badge bg-warning"><i class="fas fa-clock"></i> Belum Diverifikasi</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route($this->prosesRouteName, $item->kode) }}">
                                <b>{{ $item->kode }}</b>
                            </a>
                            @if ($item->kode_transfer)
                                <br><small class="badge badge-info">Transfer: {{ $item->kode_transfer }}</small>
                            @endif
                        </td>
                        <td>{{ $item->norm }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->jaminans?->nama ?? $item->penjamin ?? '-' }}</td>
                        <td>
                            @switch($item->status)
                                @case(1)
                                    <span class="badge bg-warning">1. Aktif</span>
                                @break
                                @case(2)
                                    <span class="badge bg-success">2. Selesai</span>
                                @break
                                @case(99)
                                    <span class="badge bg-danger">99. Batal</span>
                                @break
                                @default
                                    <span class="badge bg-secondary">{{ $item->status }}</span>
                            @endswitch
                        </td>
                        <td>{{ $item->tgl_masuk }}</td>
                        <td>{{ $item->tgl_pulang ?? '-' }}</td>
                        <td>{{ $item->units?->nama ?? '-' }}</td>
                        <td>{{ $item->dokters?->nama ?? '-' }}</td>
                        <td class="text-right">{{ money($biayaLayanan, 'IDR') }}</td>
                        <td class="text-right">{{ money($biayaFarmasi, 'IDR') }}</td>
                        <td class="text-right"><b>{{ money($totalTagihan, 'IDR') }}</b></td>
                        <td>{{ $item->pic4?->name ?? '-' }}</td>
                    </tr>
                @endforeach
            </x-adminlte-datatable>
        </x-adminlte-card>
    </div>
</div>
