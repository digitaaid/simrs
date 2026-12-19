<div>
    <x-flash-message />

    {{-- Banner Status Shift Kasir (Open / Closed) --}}
    <div class="col-md-12 mb-3">
        <div class="card card-outline {{ $activeShift ? 'card-success' : 'card-danger' }} mb-0 shadow-sm">
            <div class="card-body py-2 px-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex align-items-center mb-1 mb-md-0">
                        <span class="badge {{ $activeShift ? 'badge-success' : 'badge-danger' }} px-2 py-1 mr-2">
                            <i class="fas {{ $activeShift ? 'fa-door-open' : 'fa-door-closed' }} mr-1"></i>
                            {{ $activeShift ? 'KASIR OPEN' : 'KASIR CLOSED' }}
                        </span>
                        @if ($activeShift)
                            <div class="small">
                                <strong>{{ $activeShift->kode_shift }}</strong>
                                &bull; Kasir: <strong>{{ $activeShift->nama_kasir }}</strong>
                                &bull; Buka: {{ $activeShift->waktu_buka?->format('d/m/Y H:i') }}
                                &bull; Modal Awal: <strong>{{ money((float) $activeShift->modal_awal, 'IDR') }}</strong>
                                &bull; Transaksi Shift: <span class="badge badge-info">{{ $activeShiftSummary['jumlah_transaksi'] ?? 0 }}</span>
                                &bull; Penerimaan: <strong class="text-success">{{ money((float) ($activeShiftSummary['total_penerimaan'] ?? 0), 'IDR') }}</strong>
                            </div>
                        @else
                            <div class="small text-muted">
                                Shift kasir belum dibuka. Klik <strong>Open Kasir</strong> untuk memulai shift dan memproses verifikasi/pembayaran pasien.
                            </div>
                        @endif
                    </div>

                    <div class="d-flex align-items-center">
                        @if ($activeShift)
                            <button type="button" wire:click="bukaModalCloseKasir" wire:loading.attr="disabled"
                                class="btn btn-danger btn-sm">
                                <i class="fas fa-lock mr-1"></i> Closed Kasir
                            </button>
                        @else
                            <button type="button" wire:click="bukaModalOpenKasir" wire:loading.attr="disabled"
                                class="btn btn-success btn-sm">
                                <i class="fas fa-unlock mr-1"></i> Open Kasir
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi Tab --}}
    <div class="col-md-12 mb-2">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'pelayanan')"
                    class="nav-link {{ $activeTab === 'pelayanan' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-cash-register mr-1"></i> Pelayanan Kasir (Rajal, Ranap &amp; IGD)
                </a>
            </li>
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'laporan')"
                    class="nav-link {{ $activeTab === 'laporan' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-file-invoice-dollar mr-1"></i> Shift &amp; Laporan Kasir
                </a>
            </li>
        </ul>
    </div>

    @if ($activeTab === 'pelayanan')
        {{-- KPI Summary --}}
        <div class="col-md-12">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <x-adminlte-small-box title="{{ $kpiTotal }}" text="Total Kunjungan ({{ $filterUnit ? strtoupper($filterUnit) : 'Semua Unit' }})"
                        theme="info" icon="fas fa-users" />
                </div>
                <div class="col-lg-3 col-6">
                    <x-adminlte-small-box title="{{ $kpiBelum }}" text="Belum Diverifikasi Kasir"
                        theme="warning" icon="fas fa-clock" />
                </div>
                <div class="col-lg-3 col-6">
                    <x-adminlte-small-box title="{{ $kpiSudah }}" text="Sudah Diverifikasi Kasir"
                        theme="success" icon="fas fa-check-double" />
                </div>
                <div class="col-lg-3 col-6">
                    <x-adminlte-small-box
                        title="{{ money((float) ($activeShiftSummary['saldo_sistem'] ?? 0), 'IDR') }}"
                        text="Saldo Kas Sistem (Shift Aktif)" theme="primary" icon="fas fa-wallet" />
                </div>
            </div>
        </div>

        {{-- Tabel Pelayanan Kasir Terpadu --}}
        <div class="col-md-12">
            <x-adminlte-card title="Daftar Pelayanan Kasir Terpadu" theme="secondary" icon="fas fa-cash-register">
                <x-slot name="toolsSlot">
                    <span wire:loading class="badge badge-warning mr-1">
                        <i class="fas fa-spinner fa-spin"></i> Memuat...
                    </span>
                    <span class="badge badge-light mr-1">{{ $kunjungans->total() }} data</span>
                    @if ($filterUnit !== '' || $filterStatus !== '' || $search !== '')
                        <button type="button" wire:click="resetFilter" class="btn btn-xs btn-default">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    @endif
                </x-slot>

                <div class="row mb-2">
                    <div class="col-md-3 mb-1">
                        <label class="small font-weight-bold mb-1">Tanggal ({{ $tanggalFormatted }})</label>
                        <x-adminlte-input wire:model.change="tanggal" type="date" name="tanggal" igroup-size="sm">
                            <x-slot name="prependSlot">
                                <div class="input-group-text text-primary">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="small font-weight-bold mb-1">Unit Layanan</label>
                        <select wire:model.live="filterUnit" class="form-control form-control-sm">
                            <option value="">Semua Unit</option>
                            <option value="rajal">Rawat Jalan</option>
                            <option value="ranap">Rawat Inap</option>
                            <option value="igd">IGD</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-1">
                        <label class="small font-weight-bold mb-1">Status Verifikasi</label>
                        <select wire:model.live="filterStatus" class="form-control form-control-sm">
                            <option value="">Semua Status</option>
                            <option value="belum">Belum Diverifikasi</option>
                            <option value="sudah">Sudah Diverifikasi</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-1">
                        <label class="small font-weight-bold mb-1">Pencarian Pasien</label>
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

                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered text-nowrap mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Aksi</th>
                                <th>Layanan</th>
                                <th>Verifikasi Kasir</th>
                                <th>Kode</th>
                                <th>No RM</th>
                                <th>Nama Pasien</th>
                                <th>Penjamin</th>
                                <th>Status</th>
                                <th>Tgl Masuk</th>
                                <th>Unit / Poli</th>
                                <th>Dokter</th>
                                <th class="text-right">Layanan</th>
                                <th class="text-right">Farmasi</th>
                                <th class="text-right">Total Tagihan</th>
                                <th>Verifikator</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kunjungans as $item)
                                @php
                                    $biayaLayanan = floatval($item->layanans->sum('subtotal'));
                                    $biayaFarmasi = floatval($item->resepfarmasidetails->sum('subtotal'));
                                    $totalTagihan = $biayaLayanan + $biayaFarmasi;
                                    $unitBadge = match ((string) $item->jeniskunjungan) {
                                        '5' => ['IGD', 'badge-danger'],
                                        '6' => ['Ranap', 'badge-primary'],
                                        default => ['Rajal', 'badge-info'],
                                    };
                                @endphp
                                <tr>
                                    <td>{{ $kunjungans->firstItem() + $loop->index }}</td>
                                    <td>
                                        <a href="{{ route('kasir.proses', $item->kode) }}"
                                            class="btn btn-xs {{ $activeShift ? 'btn-primary' : 'btn-outline-secondary' }}"
                                            title="{{ $activeShift ? 'Proses Kasir & Pembayaran' : 'Lihat Detail (Open Kasir untuk Verifikasi)' }}">
                                            <i class="fas fa-cash-register"></i> Proses
                                        </a>
                                        <a href="{{ route('print.notarajalf', $item->kode) }}" target="_blank"
                                            class="btn btn-xs btn-success" title="Cetak Nota Pembayaran (1 Episode)">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge {{ $unitBadge[1] }}">{{ $unitBadge[0] }}</span>
                                    </td>
                                    <td>
                                        @if ($item->pic4)
                                            <span class="badge badge-success"><i class="fas fa-check-circle"></i> Sudah</span>
                                        @else
                                            <span class="badge badge-warning"><i class="fas fa-clock"></i> Belum</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('kasir.proses', $item->kode) }}">
                                            <b>{{ $item->kode }}</b>
                                        </a>
                                    </td>
                                    <td>{{ $item->norm }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->jaminans?->nama ?? $item->penjamin ?? '-' }}</td>
                                    <td>
                                        @switch($item->status)
                                            @case(1)
                                                <span class="badge badge-warning">1. Aktif</span>
                                            @break
                                            @case(2)
                                                <span class="badge badge-success">2. Selesai</span>
                                            @break
                                            @default
                                                <span class="badge badge-secondary">{{ $item->status }}</span>
                                        @endswitch
                                    </td>
                                    <td>{{ $item->tgl_masuk }}</td>
                                    <td>{{ $item->units?->nama ?? '-' }}</td>
                                    <td>{{ $item->dokters?->nama ?? '-' }}</td>
                                    <td class="text-right">{{ money($biayaLayanan, 'IDR') }}</td>
                                    <td class="text-right">{{ money($biayaFarmasi, 'IDR') }}</td>
                                    <td class="text-right"><b>{{ money($totalTagihan, 'IDR') }}</b></td>
                                    <td>{{ $item->pic4?->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="16" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Tidak ada data kunjungan untuk filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    {{ $kunjungans->links() }}
                </div>
            </x-adminlte-card>
        </div>
    @else
        {{-- Tab Shift & Laporan Kasir --}}
        <div class="col-md-12">
            <x-adminlte-card title="Riwayat Shift &amp; Laporan Kasir (1 Shift = 1 Laporan)" theme="secondary" icon="fas fa-file-invoice-dollar">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered text-nowrap mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Shift</th>
                                <th>Status</th>
                                <th>Kasir</th>
                                <th>Waktu Buka</th>
                                <th>Waktu Tutup</th>
                                <th class="text-right">Modal Awal</th>
                                <th>Kode Laporan</th>
                                <th class="text-center">Jml Trx</th>
                                <th class="text-right">Total Penerimaan</th>
                                <th class="text-right">Selisih Kas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($shifts as $shift)
                                <tr>
                                    <td>{{ $shifts->firstItem() + $loop->index }}</td>
                                    <td><b>{{ $shift->kode_shift }}</b></td>
                                    <td>
                                        @if ($shift->isOpen())
                                            <span class="badge badge-success">OPEN</span>
                                        @else
                                            <span class="badge badge-secondary">CLOSED</span>
                                        @endif
                                    </td>
                                    <td>{{ $shift->nama_kasir }}</td>
                                    <td>{{ $shift->waktu_buka?->format('d/m/Y H:i') }}</td>
                                    <td>{{ $shift->waktu_tutup?->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td class="text-right">{{ money((float) $shift->modal_awal, 'IDR') }}</td>
                                    <td>
                                        @if ($shift->laporan)
                                            <span class="badge badge-info">{{ $shift->laporan->kode_laporan }}</span>
                                        @else
                                            <span class="text-muted small">Menunggu Closed Kasir</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $shift->laporan?->jumlah_transaksi ?? '-' }}</td>
                                    <td class="text-right">
                                        {{ $shift->laporan ? money((float) $shift->laporan->total_penerimaan, 'IDR') : '-' }}
                                    </td>
                                    <td class="text-right">
                                        @if ($shift->laporan)
                                            @php $selisih = (float) $shift->laporan->selisih_kas; @endphp
                                            <span class="badge {{ $selisih == 0 ? 'badge-success' : ($selisih > 0 ? 'badge-info' : 'badge-danger') }}">
                                                {{ money($selisih, 'IDR') }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($shift->laporan)
                                            <button type="button" wire:click="bukaDetailLaporan({{ $shift->laporan->id }})"
                                                class="btn btn-xs btn-primary" title="Lihat Detail Laporan">
                                                <i class="fas fa-eye"></i> Detail
                                            </button>
                                            <a href="{{ route('kasir.laporan.print', $shift->laporan->id) }}" target="_blank"
                                                class="btn btn-xs btn-success" title="Cetak PDF Laporan Kasir">
                                                <i class="fas fa-print"></i> Cetak
                                            </a>
                                        @elseif ($shift->isOpen() && $shift->user_id === auth()->id())
                                            <button type="button" wire:click="bukaModalCloseKasir"
                                                class="btn btn-xs btn-danger">
                                                <i class="fas fa-lock"></i> Closed Kasir
                                            </button>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Belum ada riwayat shift kasir. Klik <strong>Open Kasir</strong> untuk memulai shift pertama.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    {{ $shifts->links() }}
                </div>
            </x-adminlte-card>
        </div>
    @endif

    {{-- Modal Open Kasir --}}
    @if ($showModalOpen)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form wire:submit="submitOpenKasir">
                        <div class="modal-header bg-success text-white py-2">
                            <h6 class="modal-title"><i class="fas fa-unlock mr-1"></i> Open Kasir (Buka Shift Baru)</h6>
                            <button type="button" class="close text-white" wire:click="$set('showModalOpen', false)">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-info py-2 small">
                                Membuka kasir akan membuat <strong>1 Shift Kasir</strong> baru atas nama <strong>{{ auth()->user()?->name }}</strong>.
                            </div>
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold mb-1">Modal Awal Kas (Rp)</label>
                                <input type="number" step="100" min="0" wire:model="modalAwal"
                                    class="form-control form-control-sm @error('modalAwal') is-invalid @enderror">
                                @error('modalAwal') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-0">
                                <label class="small font-weight-bold mb-1">Catatan Buka Shift (Opsional)</label>
                                <textarea wire:model="catatanBuka" rows="2" class="form-control form-control-sm"
                                    placeholder="Contoh: Shift Pagi, laci kas 1..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-sm btn-secondary" wire:click="$set('showModalOpen', false)">Batal</button>
                            <button type="submit" class="btn btn-sm btn-success" wire:loading.attr="disabled">
                                <span wire:loading wire:target="submitOpenKasir" class="spinner-border spinner-border-sm mr-1"></span>
                                <i class="fas fa-check mr-1"></i> Buka Shift Kasir
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Closed Kasir --}}
    @if ($showModalClose && $activeShift && $activeShiftSummary)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form wire:submit="submitCloseKasir">
                        <div class="modal-header bg-danger text-white py-2">
                            <h6 class="modal-title"><i class="fas fa-lock mr-1"></i> Closed Kasir ({{ $activeShift->kode_shift }})</h6>
                            <button type="button" class="close text-white" wire:click="$set('showModalClose', false)">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-warning py-2 small">
                                Menutup kasir akan mengakhiri shift <strong>{{ $activeShift->kode_shift }}</strong> dan otomatis membuat <strong>1 Laporan Kasir</strong>.
                            </div>
                            <div class="row small mb-2">
                                <div class="col-md-6">
                                    <table class="table table-sm table-bordered mb-0">
                                        <tr><th>Jumlah Transaksi</th><td class="text-right"><b>{{ $activeShiftSummary['jumlah_transaksi'] }}</b> (Rajal: {{ $activeShiftSummary['jumlah_rajal'] }}, Ranap: {{ $activeShiftSummary['jumlah_ranap'] }}, IGD: {{ $activeShiftSummary['jumlah_igd'] }})</td></tr>
                                        <tr><th>Total Tagihan</th><td class="text-right">{{ money($activeShiftSummary['total_tagihan'], 'IDR') }}</td></tr>
                                        <tr><th>Penerimaan Tunai</th><td class="text-right">{{ money($activeShiftSummary['total_tunai'], 'IDR') }}</td></tr>
                                        <tr><th>Penerimaan Non-Tunai</th><td class="text-right">{{ money($activeShiftSummary['total_non_tunai'], 'IDR') }}</td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm table-bordered mb-0">
                                        <tr><th>Klaim BPJS</th><td class="text-right">{{ money($activeShiftSummary['total_bpjs'], 'IDR') }}</td></tr>
                                        <tr><th>Asuransi / Piutang</th><td class="text-right">{{ money($activeShiftSummary['total_asuransi_piutang'], 'IDR') }}</td></tr>
                                        <tr><th>Modal Awal</th><td class="text-right">{{ money((float) $activeShift->modal_awal, 'IDR') }}</td></tr>
                                        <tr class="table-primary"><th>Saldo Kas Sistem (Modal + Tunai)</th><td class="text-right"><b>{{ money($activeShiftSummary['saldo_sistem'], 'IDR') }}</b></td></tr>
                                    </table>
                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <label class="small font-weight-bold mb-1">Saldo Aktual Kas Fisik di Laci (Rp)</label>
                                <input type="number" step="100" min="0" wire:model="saldoAktualKas"
                                    class="form-control form-control-sm @error('saldoAktualKas') is-invalid @enderror">
                                @error('saldoAktualKas') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-0">
                                <label class="small font-weight-bold mb-1">Catatan Tutup Kasir (Opsional)</label>
                                <textarea wire:model="catatanTutup" rows="2" class="form-control form-control-sm"
                                    placeholder="Catatan serah terima atau selisih kas..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-sm btn-secondary" wire:click="$set('showModalClose', false)">Batal</button>
                            <button type="submit" class="btn btn-sm btn-danger" wire:loading.attr="disabled">
                                <span wire:loading wire:target="submitCloseKasir" class="spinner-border spinner-border-sm mr-1"></span>
                                <i class="fas fa-lock mr-1"></i> Tutup Kasir &amp; Buat Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Detail Laporan Kasir --}}
    @if ($showModalDetailLaporan && $detailLaporan)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white py-2">
                        <h6 class="modal-title">
                            <i class="fas fa-file-invoice-dollar mr-1"></i> Laporan Kasir {{ $detailLaporan->kode_laporan }}
                        </h6>
                        <button type="button" class="close text-white" wire:click="$set('showModalDetailLaporan', false)">&times;</button>
                    </div>
                    <div class="modal-body small">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <table class="table table-sm table-bordered mb-0">
                                    <tr><th width="40%">Kode Shift</th><td>{{ $detailLaporan->shift?->kode_shift }}</td></tr>
                                    <tr><th>Petugas Kasir</th><td>{{ $detailLaporan->nama_kasir }}</td></tr>
                                    <tr><th>Waktu Buka</th><td>{{ $detailLaporan->waktu_buka?->format('d/m/Y H:i') }}</td></tr>
                                    <tr><th>Waktu Tutup</th><td>{{ $detailLaporan->waktu_tutup?->format('d/m/Y H:i') }}</td></tr>
                                    <tr><th>Jumlah Transaksi</th><td>{{ $detailLaporan->jumlah_transaksi }} (Rajal: {{ $detailLaporan->jumlah_rajal }}, Ranap: {{ $detailLaporan->jumlah_ranap }}, IGD: {{ $detailLaporan->jumlah_igd }})</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-bordered mb-0">
                                    <tr><th width="45%">Total Tagihan</th><td class="text-right">{{ money((float) $detailLaporan->total_tagihan, 'IDR') }}</td></tr>
                                    <tr><th>Tunai / Non-Tunai</th><td class="text-right">{{ money((float) $detailLaporan->total_tunai, 'IDR') }} / {{ money((float) $detailLaporan->total_non_tunai, 'IDR') }}</td></tr>
                                    <tr><th>BPJS / Asuransi &amp; Piutang</th><td class="text-right">{{ money((float) $detailLaporan->total_bpjs, 'IDR') }} / {{ money((float) $detailLaporan->total_asuransi_piutang, 'IDR') }}</td></tr>
                                    <tr><th>Saldo Sistem / Aktual</th><td class="text-right">{{ money((float) $detailLaporan->saldo_sistem, 'IDR') }} / {{ money((float) $detailLaporan->saldo_aktual_kas, 'IDR') }}</td></tr>
                                    <tr><th>Selisih Kas</th><td class="text-right font-weight-bold">{{ money((float) $detailLaporan->selisih_kas, 'IDR') }}</td></tr>
                                </table>
                            </div>
                        </div>

                        <h6 class="font-weight-bold">Rincian Transaksi Shift</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>No Kwitansi</th>
                                        <th>Waktu</th>
                                        <th>Sumber</th>
                                        <th>Kode Kunjungan</th>
                                        <th>Pasien</th>
                                        <th>Metode</th>
                                        <th class="text-right">Tagihan</th>
                                        <th class="text-right">Bayar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($detailPembayarans as $p)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $p->no_kwitansi }}</td>
                                            <td>{{ $p->tanggal_bayar?->format('d/m/Y H:i') }}</td>
                                            <td><span class="badge badge-info">{{ strtoupper($p->sumber) }}</span></td>
                                            <td>{{ $p->kode_kunjungan }}</td>
                                            <td>{{ $p->nama_pasien }}</td>
                                            <td>{{ $p->metode_bayar }}</td>
                                            <td class="text-right">{{ money((float) $p->total_tagihan, 'IDR') }}</td>
                                            <td class="text-right">{{ money((float) $p->jumlah_bayar, 'IDR') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted">Tidak ada transaksi pembayaran pada shift ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer py-2">
                        <a href="{{ route('kasir.laporan.print', $detailLaporan->id) }}" target="_blank" class="btn btn-sm btn-success">
                            <i class="fas fa-print mr-1"></i> Cetak PDF
                        </a>
                        <button type="button" class="btn btn-sm btn-secondary" wire:click="$set('showModalDetailLaporan', false)">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
