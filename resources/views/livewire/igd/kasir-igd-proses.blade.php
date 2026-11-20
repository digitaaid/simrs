<div class="row">
    <div class="col-md-12">
        <x-flash-message />
        <x-adminlte-card theme="primary" theme-mode="outline">
            <div class="row">
                <div class="col-md-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">No RM</dt>
                        <dd class="col-sm-8">: <b>{{ $kunjungan->norm ?? '-' }}</b></dd>
                        <dt class="col-sm-4">Nama Pasien</dt>
                        <dd class="col-sm-8">: <b>{{ $kunjungan->nama ?? '-' }}</b> ({{ $kunjungan->gender ?? '-' }})</dd>
                        <dt class="col-sm-4">Tgl Lahir</dt>
                        <dd class="col-sm-8">: {{ $kunjungan->tgl_lahir ?? '-' }}</dd>
                    </dl>
                </div>
                <div class="col-md-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Kode</dt>
                        <dd class="col-sm-8">: <b>{{ $kunjungan->kode }}</b> (Counter: {{ $kunjungan->counter }})</dd>
                        <dt class="col-sm-4">Unit / Poli</dt>
                        <dd class="col-sm-8">: {{ $kunjungan->units?->nama ?? '-' }}</dd>
                        <dt class="col-sm-4">Dokter DPJP</dt>
                        <dd class="col-sm-8">: {{ $kunjungan->dokters?->nama ?? '-' }}</dd>
                    </dl>
                </div>
                <div class="col-md-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Penjamin</dt>
                        <dd class="col-sm-8">: {{ $kunjungan->jaminans?->nama ?? $kunjungan->penjamin ?? '-' }}</dd>
                        <dt class="col-sm-4">No. SEP</dt>
                        <dd class="col-sm-8">: {{ $kunjungan->sep ?? '-' }}</dd>
                        <dt class="col-sm-4">Tgl Masuk</dt>
                        <dd class="col-sm-8">: {{ $kunjungan->tgl_masuk }} s/d {{ $kunjungan->tgl_pulang ?? 'Sekarang' }}</dd>
                    </dl>
                </div>
            </div>
        </x-adminlte-card>
    </div>

    {{-- Navigasi Kasir --}}
    <div class="col-md-3 onepage-nav">
        <x-adminlte-card theme="secondary" title="Navigasi Kasir" body-class="p-0">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-user-check"></i> Verifikasi Kasir
                        @if ($kunjungan->pic4)
                            <span class="badge bg-success float-right"><i class="fas fa-check-circle"></i> {{ $kunjungan->pic4->name }}</span>
                        @else
                            <span class="badge bg-warning float-right"><i class="fas fa-clock"></i> Belum Diverifikasi</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-info-circle"></i> Status Kunjungan
                        @switch($kunjungan->status)
                            @case(1)
                                <span class="badge bg-warning float-right">1. Aktif</span>
                            @break
                            @case(2)
                                <span class="badge bg-success float-right">2. Selesai</span>
                            @break
                            @case(99)
                                <span class="badge bg-danger float-right">99. Batal</span>
                            @break
                        @endswitch
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#layanan" class="nav-link">
                        <i class="fas fa-hand-holding-medical"></i> Layanan &amp; Tindakan
                        <span class="badge bg-info float-right">{{ money($totalLayanan, 'IDR') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#farmasi" class="nav-link">
                        <i class="fas fa-pills"></i> Farmasi / Obat
                        <span class="badge bg-info float-right">{{ money($totalFarmasi, 'IDR') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#invoice" class="nav-link">
                        <i class="fas fa-file-invoice-dollar"></i> Nota Pembayaran
                        <span class="badge bg-success float-right">{{ money($grandTotal, 'IDR') }}</span>
                    </a>
                </li>
            </ul>
            <x-slot name="footerSlot">
                <a href="{{ $this->backRoute }}">
                    <x-adminlte-button class="btn-xs mb-1" label="Kembali" theme="danger" icon="fas fa-arrow-left" />
                </a>
                <x-adminlte-button wire:click="verifikasiKasir" class="btn-xs mb-1" label="Verifikasi Kasir"
                    theme="success" icon="fas fa-check-double" />
                <a href="{{ route('print.notarajalf', $kunjungan->kode) }}" target="_blank">
                    <x-adminlte-button class="btn-xs mb-1" label="Cetak Nota" theme="primary" icon="fas fa-print" />
                </a>
            </x-slot>
        </x-adminlte-card>
    </div>

    {{-- Konten Kasir --}}
    <div class="col-md-9 onepage-content">
        <div id="layanan">
            @livewire('perawat.modal-layanan-tindakan', ['kunjungan' => $kunjungan, 'lazy' => true])
        </div>

        <div id="farmasi">
            <x-adminlte-card theme="primary" title="Rincian Farmasi & Obat (1 Episode)" icon="fas fa-pills">
                <table class="table table-sm table-bordered text-nowrap table-responsive-xl mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Asal Unit</th>
                            <th>Kode Resep</th>
                            <th>Nama Obat / Alkes</th>
                            <th>Kategori</th>
                            <th class="text-right">Harga</th>
                            <th class="text-center">Disc</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($episodeResepDetails as $item)
                            @php
                                $asalUnitObat = $item->kunjungan?->units?->nama
                                    ?? match ((string) ($item->kunjungan?->jeniskunjungan ?? '')) {
                                        '5' => 'IGD',
                                        '6' => 'Rawat Inap',
                                        default => 'Rawat Jalan',
                                    };
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><span class="badge badge-info">{{ $asalUnitObat }}</span></td>
                                <td>{{ $item->koderesep ?? '-' }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->klasifikasi ?? 'Obat' }}</td>
                                <td class="text-right">{{ money(floatval($item->harga ?? 0), 'IDR') }}</td>
                                <td class="text-center">{{ $item->diskon ?? 0 }}%</td>
                                <td class="text-center">{{ $item->jumlah }}</td>
                                <td class="text-right">{{ money(floatval($item->subtotal ?? 0), 'IDR') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">Belum ada rincian resep farmasi pada episode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="8" class="text-right">Total Farmasi (1 Episode)</th>
                            <th class="text-right">{{ money($totalFarmasi, 'IDR') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </x-adminlte-card>
        </div>

        <div id="invoice">
            <x-adminlte-card theme="primary" title="Nota Pembayaran Pasien (1 Episode)" icon="fas fa-file-invoice-dollar">
                <iframe src="{{ route('print.notarajalf', $kunjungan->kode) }}?v={{ $kunjungan->user4 ?? 0 }}" width="100%" height="600"
                    frameborder="0"></iframe>
            </x-adminlte-card>
        </div>
    </div>
</div>
