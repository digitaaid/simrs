<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0 font-weight-bold text-primary">
                <i class="fas fa-file-invoice-dollar mr-1"></i> Laporan Keuangan Lengkap
            </h4>
            <small class="text-muted">Laporan Laba Rugi, Arus Kas, Pendapatan per Unit/Penjamin &amp; Aging Piutang — Export PDF &amp; CSV</small>
        </div>
        <div class="d-flex flex-wrap align-items-center mt-2 mt-md-0" style="gap: 6px;">
            <input type="date" wire:model.live="tgl_awal" class="form-control form-control-sm" style="width: 145px;">
            <span class="text-muted">s/d</span>
            <input type="date" wire:model.live="tgl_akhir" class="form-control form-control-sm" style="width: 145px;">
            <a href="{{ route('keuangan.print.laporan', ['tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir]) }}"
                target="_blank" class="btn btn-primary btn-sm">
                <i class="fas fa-print"></i> Cetak PDF
            </a>
            <a href="{{ route('keuangan.export.csv', ['tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir]) }}"
                class="btn btn-success btn-sm">
                <i class="fas fa-file-csv"></i> Export CSV
            </a>
        </div>
    </div>

    <x-adminlte-card theme="primary" theme-mode="outline">
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'laba_rugi')"
                    class="nav-link {{ $activeTab === 'laba_rugi' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-balance-scale mr-1"></i> Laba Rugi (Income Statement)
                </a>
            </li>
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'arus_kas')"
                    class="nav-link {{ $activeTab === 'arus_kas' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-water mr-1"></i> Arus Kas (Cashflow)
                </a>
            </li>
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'unit_penjamin')"
                    class="nav-link {{ $activeTab === 'unit_penjamin' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-hospital mr-1"></i> Pendapatan Unit &amp; Penjamin
                </a>
            </li>
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'piutang')"
                    class="nav-link {{ $activeTab === 'piutang' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-clock mr-1"></i> Aging Piutang &amp; Klaim
                </a>
            </li>
        </ul>

        @if ($activeTab === 'laba_rugi')
            @php $sumber = $summary['pendapatan_per_sumber']; @endphp
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="bg-light">
                        <tr>
                            <th>Uraian Akun / Komponen</th>
                            <th class="text-right" style="width: 220px;">Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-primary font-weight-bold">
                            <td colspan="2">A. PENDAPATAN USAHA</td>
                        </tr>
                        <tr>
                            <td class="pl-4">4-101 Pendapatan Layanan Rawat Jalan</td>
                            <td class="text-right">Rp {{ number_format($sumber['rajal'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="pl-4">4-102 Pendapatan Layanan IGD</td>
                            <td class="text-right">Rp {{ number_format($sumber['igd'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="pl-4">4-103 Pendapatan Layanan Rawat Inap</td>
                            <td class="text-right">Rp {{ number_format($sumber['ranap'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="pl-4">4-104 Pendapatan Farmasi &amp; Apotek</td>
                            <td class="text-right">Rp {{ number_format($sumber['apotek'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="pl-4">4-201 Pendapatan Lain-Lain (Non-Kasir)</td>
                            <td class="text-right">Rp {{ number_format($summary['total_pemasukan_non_kasir'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="bg-light font-weight-bold">
                            <td>TOTAL PENDAPATAN</td>
                            <td class="text-right text-success">Rp {{ number_format($summary['pendapatan_bruto'], 0, ',', '.') }}</td>
                        </tr>

                        <tr class="table-danger font-weight-bold">
                            <td colspan="2">B. BEBAN &amp; PENGELUARAN OPERASIONAL</td>
                        </tr>
                        @forelse ($bebanPerAkun as $b)
                            <tr>
                                <td class="pl-4">{{ $b->akun?->kode }} {{ $b->akun?->nama ?? 'Beban Operasional' }} ({{ $b->jml }} trx)</td>
                                <td class="text-right">Rp {{ number_format($b->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="pl-4 text-muted">Belum ada pencatatan beban pada periode ini.</td></tr>
                        @endforelse
                        <tr class="bg-light font-weight-bold">
                            <td>TOTAL BEBAN</td>
                            <td class="text-right text-danger">Rp {{ number_format($summary['total_beban'], 0, ',', '.') }}</td>
                        </tr>

                        <tr class="{{ $summary['surplus_defisit'] >= 0 ? 'table-success' : 'table-dark' }} font-weight-bold">
                            <td>SURPLUS / (DEFISIT) BERSIH PERIODE</td>
                            <td class="text-right">Rp {{ number_format($summary['surplus_defisit'], 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @elseif ($activeTab === 'arus_kas')
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>Metode Pembayaran / Kanal Kas</th>
                            <th class="text-right">Arus Kas Masuk</th>
                            <th class="text-right">Arus Kas Keluar</th>
                            <th class="text-right">Arus Kas Bersih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totMasuk = 0; $totKeluar = 0; @endphp
                        @forelse ($arusKasPerMetode as $row)
                            @php
                                $totMasuk += (float) $row->kas_masuk;
                                $totKeluar += (float) $row->kas_keluar;
                                $net = (float) $row->kas_masuk - (float) $row->kas_keluar;
                            @endphp
                            <tr>
                                <td><b>{{ $row->metode_bayar }}</b></td>
                                <td class="text-right text-success">Rp {{ number_format($row->kas_masuk, 0, ',', '.') }}</td>
                                <td class="text-right text-danger">Rp {{ number_format($row->kas_keluar, 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold {{ $net >= 0 ? 'text-primary' : 'text-danger' }}">
                                    Rp {{ number_format($net, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada pergerakan arus kas pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-light font-weight-bold">
                        <tr>
                            <td>TOTAL ARUS KAS</td>
                            <td class="text-right text-success">Rp {{ number_format($totMasuk, 0, ',', '.') }}</td>
                            <td class="text-right text-danger">Rp {{ number_format($totKeluar, 0, ',', '.') }}</td>
                            <td class="text-right text-primary">Rp {{ number_format($totMasuk - $totKeluar, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @elseif ($activeTab === 'unit_penjamin')
            <div class="row">
                <div class="col-md-7">
                    <h6 class="font-weight-bold">Omzet Layanan per Unit / Poliklinik</h6>
                    <table class="table table-sm table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>Unit / Poliklinik</th>
                                <th class="text-right">Kunjungan</th>
                                <th class="text-right">Omzet Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($summary['top_units'] as $u)
                                <tr>
                                    <td><b>{{ $u->nama_unit }}</b></td>
                                    <td class="text-right">{{ number_format($u->jumlah_kunjungan) }}</td>
                                    <td class="text-right font-weight-bold text-success">Rp {{ number_format($u->total_omzet, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="col-md-5">
                    <h6 class="font-weight-bold">Realisasi Kasir per Metode Bayar</h6>
                    <table class="table table-sm table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>Metode</th>
                                <th class="text-right">Trx</th>
                                <th class="text-right">Total Tagihan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($summary['per_metode'] as $m)
                                <tr>
                                    <td><b>{{ $m->metode_bayar }}</b></td>
                                    <td class="text-right">{{ number_format($m->trx) }}</td>
                                    <td class="text-right font-weight-bold">Rp {{ number_format($m->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Belum ada data kasir.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="callout callout-info py-2">
                        <small class="text-muted">Aging 0 – 30 Hari</small>
                        <h5 class="mb-0 font-weight-bold">Rp {{ number_format($aging['0_30'], 0, ',', '.') }}</h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="callout callout-warning py-2">
                        <small class="text-muted">Aging 31 – 60 Hari</small>
                        <h5 class="mb-0 font-weight-bold">Rp {{ number_format($aging['31_60'], 0, ',', '.') }}</h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="callout callout-danger py-2">
                        <small class="text-muted">Aging &gt; 60 Hari (Overdue)</small>
                        <h5 class="mb-0 font-weight-bold text-danger">Rp {{ number_format($aging['gt_60'], 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="bg-light">
                        <tr>
                            <th>No. Kwitansi</th>
                            <th>Tanggal</th>
                            <th>Umur</th>
                            <th>Pasien</th>
                            <th>Penjamin / Metode</th>
                            <th class="text-right">Sisa Piutang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($piutangList as $p)
                            @php $umur = $p->tanggal_bayar ? (int) $p->tanggal_bayar->diffInDays(now()) : 0; @endphp
                            <tr>
                                <td><b>{{ $p->no_kwitansi }}</b></td>
                                <td>{{ $p->tanggal_bayar?->format('d/m/Y') }}</td>
                                <td>{{ $umur }} hari</td>
                                <td>{{ $p->nama_pasien }}</td>
                                <td>{{ $p->nama_jaminan }} ({{ $p->metode_bayar }})</td>
                                <td class="text-right font-weight-bold text-danger">Rp {{ number_format($p->sisa_piutang, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada piutang aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </x-adminlte-card>
</div>
