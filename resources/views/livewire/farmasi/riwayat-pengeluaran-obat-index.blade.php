<div class="row">
    <x-flash-message />

    {{-- Panel Kiri: Daftar & Pencarian Obat (Stack di mobile/tablet, side-by-side di desktop) --}}
    <div class="col-12 col-lg-4 col-xl-3 mb-3">
        <x-adminlte-card title="Pilih Obat" theme="primary" icon="fas fa-pills" body-class="p-2" class="mb-0">
            <div class="input-group input-group-sm mb-2">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                </div>
                <input type="text" wire:model.live.debounce.300ms="searchObat" class="form-control form-control-sm"
                    placeholder="Cari nama obat / KFA...">
                @if ($searchObat)
                    <div class="input-group-append">
                        <button type="button" wire:click="$set('searchObat', '')" class="btn btn-outline-secondary btn-sm"
                            title="Hapus pencarian">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif
            </div>

            <div class="list-group list-group-flush border rounded" style="max-height: 460px; overflow-y: auto; overflow-x: hidden;">
                @forelse ($obatList as $obat)
                    @php $isSelected = (int) $selectedObatId === (int) $obat->id; @endphp
                    <button type="button" wire:click="pilihObat({{ $obat->id }})"
                        class="list-group-item list-group-item-action py-2 px-2 text-left {{ $isSelected ? 'active' : '' }}"
                        style="word-break: break-word;">
                        <div class="font-weight-bold" style="font-size: 0.85rem; line-height: 1.25;">
                            {{ $obat->nama }}
                        </div>
                        <div class="small {{ $isSelected ? 'text-white-50' : 'text-muted' }}" style="font-size: 0.75rem;">
                            Satuan: {{ $obat->satuan ?: $obat->kemasan ?: '-' }}
                            @if ($obat->kode_kfa)
                                &bull; KFA: {{ $obat->kode_kfa }}
                            @endif
                        </div>
                    </button>
                @empty
                    <div class="text-center text-muted py-3 small">Obat tidak ditemukan.</div>
                @endforelse
            </div>

            <div class="mt-2 d-flex justify-content-between align-items-center flex-wrap" style="gap: 4px;">
                <span class="text-muted" style="font-size: 0.75rem;">
                    Hal {{ $obatList->currentPage() }}
                </span>
                <div class="pagination-sm mb-0">
                    {{ $obatList->links() }}
                </div>
            </div>
        </x-adminlte-card>
    </div>

    {{-- Panel Kanan: Detail Kronologis Pengeluaran Obat Terpilih --}}
    <div class="col-12 col-lg-8 col-xl-9">
        @if ($selectedObat)
            <div class="row">
                <div class="col-6 col-sm-6 col-xl-3">
                    <div class="info-box shadow-sm mb-2">
                        <span class="info-box-icon bg-info"><i class="fas fa-receipt"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-xs">Kali Keluar</span>
                            <span class="info-box-number">{{ number_format($summary['total_transaksi']) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-6 col-xl-3">
                    <div class="info-box shadow-sm mb-2">
                        <span class="info-box-icon bg-primary"><i class="fas fa-boxes"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-xs">Total Qty Keluar</span>
                            <span class="info-box-number">{{ number_format($summary['total_qty']) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-6 col-xl-3">
                    <div class="info-box shadow-sm mb-2">
                        <span class="info-box-icon bg-success"><i class="fas fa-money-bill-wave"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-xs">Total Nilai</span>
                            <span class="info-box-number" style="font-size: 0.92rem;">{{ money($summary['total_nilai'], 'IDR') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-6 col-xl-3">
                    <div class="info-box shadow-sm mb-2">
                        <span class="info-box-icon bg-warning"><i class="fas fa-warehouse"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-xs">Stok{{ $depo ? ' (' . $depo . ')' : ' Total' }}</span>
                            <span class="info-box-number">{{ number_format($stokSaatIni) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <x-adminlte-card title="Riwayat Keluar: {{ $selectedObat->nama }}" theme="secondary" icon="fas fa-history">
                <div class="row mb-3">
                    <div class="col-6 col-sm-6 col-md-3 mb-2">
                        <label class="small font-weight-bold mb-1">Dari Tanggal</label>
                        <input type="date" wire:model.live="tanggalMulai" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-sm-6 col-md-3 mb-2">
                        <label class="small font-weight-bold mb-1">Sampai Tanggal</label>
                        <input type="date" wire:model.live="tanggalSelesai" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-sm-6 col-md-3 mb-2">
                        <label class="small font-weight-bold mb-1">Depo</label>
                        <select wire:model.live="depo" class="form-control form-control-sm">
                            <option value="">Semua Depo</option>
                            @foreach (\App\Models\StokObat::DEPOS as $code => $label)
                                <option value="{{ $code }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-md-3 mb-2">
                        <label class="small font-weight-bold mb-1">Unit Layanan</label>
                        <select wire:model.live="unitType" class="form-control form-control-sm">
                            <option value="">Semua Unit</option>
                            <option value="rajal">Rawat Jalan</option>
                            <option value="igd">IGD</option>
                            <option value="ranap">Rawat Inap</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-7 mb-2 mb-md-0">
                        <input type="text" wire:model.live.debounce.300ms="searchDetail"
                            class="form-control form-control-sm"
                            placeholder="Cari No. Resep, No. RM, Nama Pasien, Dokter, No. Batch...">
                    </div>
                    <div class="col-12 col-md-5 d-flex justify-content-md-end flex-wrap" style="gap: 6px;">
                        <button type="button" wire:click="exportExcel" wire:loading.attr="disabled"
                            class="btn btn-sm btn-success flex-fill flex-md-grow-0">
                            <span wire:loading.remove wire:target="exportExcel"><i class="fas fa-file-excel mr-1"></i> Excel</span>
                            <span wire:loading wire:target="exportExcel"><i class="fas fa-spinner fa-spin mr-1"></i> Export...</span>
                        </button>
                        <a href="{{ route('print.riwayat.pengeluaran.obat', ['obat_id' => $selectedObat->id, 'tanggalMulai' => $tanggalMulai, 'tanggalSelesai' => $tanggalSelesai, 'depo' => $depo, 'unitType' => $unitType, 'search' => $searchDetail]) }}"
                            target="_blank" class="btn btn-sm btn-danger flex-fill flex-md-grow-0">
                            <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover text-xs mb-2">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-nowrap">Waktu Keluar</th>
                                <th class="text-nowrap">No. Resep &amp; Depo</th>
                                <th>Pasien</th>
                                <th>Unit &amp; Dokter</th>
                                <th>Aturan Pakai / Batch</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right text-nowrap">Subtotal</th>
                                <th>PIC / Apoteker</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($detailRows as $row)
                                <tr>
                                    <td class="text-nowrap">{{ \Carbon\Carbon::parse($row->waktu)->format('d-m-Y H:i') }}</td>
                                    <td class="text-nowrap">
                                        <b>{{ $row->kode_resep }}</b><br>
                                        <span class="badge badge-light border">{{ \App\Models\StokObat::depoLabel($row->depo ?: 'FARMASI') }}</span>
                                    </td>
                                    <td>
                                        <b>{{ $row->nama_pasien }}</b><br>
                                        <span class="text-muted">RM: {{ $row->norm }}</span>
                                    </td>
                                    <td>
                                        {{ $row->unit_kunjungan ?: ($row->namaunit ?: '-') }}<br>
                                        <span class="text-muted">{{ $row->namadokter ?: '-' }}</span>
                                    </td>
                                    <td>
                                        {{ trim(($row->frekuensi ?: '') . ' ' . ($row->cara_pakai ?: '')) ?: '-' }}
                                        @if (!empty($row->is_racikan))
                                            <span class="badge badge-warning">Racikan</span>
                                        @endif
                                        @if ($row->no_batch || $row->tgl_expire)
                                            <br><span class="text-muted">Batch: {{ $row->no_batch ?: '-' }} | ED: {{ $row->tgl_expire ?: '-' }}</span>
                                        @endif
                                        @if ($row->keterangan)
                                            <br><span class="text-muted">{{ $row->keterangan }}</span>
                                        @endif
                                    </td>
                                    <td class="text-right font-weight-bold text-primary">{{ number_format((int) $row->jumlah) }}</td>
                                    <td class="text-right text-nowrap">{{ money((float) $row->subtotal, 'IDR') }}</td>
                                    <td>{{ $row->nama_apoteker ?: ($row->pic ?: '-') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Belum ada riwayat pengeluaran untuk obat <b>{{ $selectedObat->nama }}</b> pada rentang tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap mt-2" style="gap: 8px;">
                    <div class="text-muted text-xs">
                        Menampilkan {{ $detailRows->firstItem() ?? 0 }} - {{ $detailRows->lastItem() ?? 0 }} dari {{ $detailRows->total() }} transaksi
                        <span wire:loading class="ml-2 text-primary"><i class="fas fa-spinner fa-spin"></i> Memuat...</span>
                    </div>
                    <div class="overflow-auto">
                        {{ $detailRows->onEachSide(1)->links() }}
                    </div>
                </div>
            </x-adminlte-card>
        @else
            <x-adminlte-card title="Detail Riwayat Pengeluaran Obat" theme="light" icon="fas fa-hand-point-left">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-pills fa-3x mb-3 text-secondary"></i>
                    <h5>Silakan pilih salah satu obat di daftar</h5>
                    <p class="mb-0">Riwayat lengkap tanggal, waktu, nomor resep, pasien, dokter, depo, batch, dan jumlah keluar akan ditampilkan di sini.</p>
                </div>
            </x-adminlte-card>
        @endif
    </div>
</div>
