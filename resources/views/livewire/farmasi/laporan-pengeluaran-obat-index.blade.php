<div class="row">
    <x-flash-message />

    {{-- Ringkasan KPI Bulanan --}}
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ number_format($summary['jenis_obat']) }}"
                    text="Jenis Obat Keluar ({{ $periodeLabel }})" theme="info" icon="fas fa-pills" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ number_format($summary['total_qty']) }}"
                    text="Total Qty Keluar (Satuan)" theme="primary" icon="fas fa-boxes" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ number_format($summary['total_resep']) }}"
                    text="Total Transaksi Resep" theme="warning" icon="fas fa-file-prescription" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ money($summary['total_nilai'], 'IDR') }}"
                    text="Total Nilai Pengeluaran" theme="success" icon="fas fa-money-bill-wave" />
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Laporan Pengeluaran Obat - {{ $periodeLabel }}" theme="primary" icon="fas fa-chart-bar">
            <div class="row mb-3 align-items-end">
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="small font-weight-bold mb-1">Bulan</label>
                    <input type="month" wire:model.live="bulan" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="small font-weight-bold mb-1">Depo</label>
                    <select wire:model.live="depo" class="form-control form-control-sm">
                        <option value="">Semua Depo</option>
                        @foreach (\App\Models\StokObat::DEPOS as $code => $label)
                            <option value="{{ $code }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="small font-weight-bold mb-1">Unit Layanan</label>
                    <select wire:model.live="unitType" class="form-control form-control-sm">
                        <option value="">Semua Unit</option>
                        <option value="rajal">Rawat Jalan</option>
                        <option value="igd">IGD</option>
                        <option value="ranap">Rawat Inap</option>
                    </select>
                </div>
                <div class="col-md-3 col-6 mb-2 mb-md-0">
                    <label class="small font-weight-bold mb-1">Cari Obat</label>
                    <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                        placeholder="Nama obat / Kode KFA...">
                </div>
                <div class="col-md-3 d-flex justify-content-md-end" style="gap: 6px;">
                    <button type="button" wire:click="exportExcel" wire:loading.attr="disabled"
                        class="btn btn-sm btn-success">
                        <span wire:loading.remove wire:target="exportExcel"><i class="fas fa-file-excel mr-1"></i> Excel</span>
                        <span wire:loading wire:target="exportExcel"><i class="fas fa-spinner fa-spin mr-1"></i> Export...</span>
                    </button>
                    <a href="{{ route('print.laporan.pengeluaran.obat', ['bulan' => $bulanSafe, 'depo' => $depo, 'unitType' => $unitType, 'search' => $search]) }}"
                        target="_blank" class="btn btn-sm btn-danger">
                        <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-xs">
                    <thead class="thead-light">
                        <tr>
                            <th width="45" class="text-center">#</th>
                            <th>Nama Obat</th>
                            <th width="100">Satuan</th>
                            <th width="160">Depo</th>
                            <th width="100" class="text-right">Jml Resep</th>
                            <th width="120" class="text-right">Total Qty Keluar</th>
                            <th width="130" class="text-right">Harga Rata-Rata</th>
                            <th width="150" class="text-right">Total Nilai (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $row)
                            <tr>
                                <td class="text-center">{{ $loop->index + $items->firstItem() }}</td>
                                <td class="font-weight-bold">
                                    @if ($row->obat_id)
                                        <a href="{{ route('riwayat.pengeluaran.obat', ['obat_id' => $row->obat_id, 'bulan' => $bulanSafe, 'depo' => $depo]) }}"
                                            title="Klik untuk lihat kapan saja obat ini keluar">
                                            {{ $row->nama_obat }} <i class="fas fa-external-link-alt text-xs ml-1"></i>
                                        </a>
                                    @else
                                        {{ $row->nama_obat }}
                                    @endif
                                </td>
                                <td>{{ $row->satuan }}</td>
                                <td>
                                    <span class="badge badge-light border">{{ \App\Models\StokObat::depoLabel($row->depo) }}</span>
                                </td>
                                <td class="text-right">{{ number_format((int) $row->jumlah_resep) }}</td>
                                <td class="text-right font-weight-bold text-primary">{{ number_format((int) $row->total_qty) }}</td>
                                <td class="text-right">{{ money((float) $row->harga_rata, 'IDR') }}</td>
                                <td class="text-right font-weight-bold">{{ money((float) $row->total_nilai, 'IDR') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Tidak ada pengeluaran obat pada periode {{ $periodeLabel }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($items->count() > 0)
                        <tfoot class="bg-light font-weight-bold">
                            <tr>
                                <td colspan="5" class="text-right">TOTAL PERIODE {{ strtoupper($periodeLabel) }}:</td>
                                <td class="text-right text-primary">{{ number_format($summary['total_qty']) }}</td>
                                <td></td>
                                <td class="text-right text-success">{{ money($summary['total_nilai'], 'IDR') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2">
                <div class="text-muted text-xs">
                    Menampilkan {{ $items->firstItem() ?? 0 }} - {{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} item obat
                    <span wire:loading class="ml-2 text-primary"><i class="fas fa-spinner fa-spin"></i> Memuat...</span>
                </div>
                <div>
                    {{ $items->links() }}
                </div>
            </div>
        </x-adminlte-card>
    </div>
</div>
