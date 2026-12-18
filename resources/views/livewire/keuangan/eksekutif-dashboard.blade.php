<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0 font-weight-bold text-primary">
                <i class="fas fa-chart-pie mr-1"></i> Eksekutif Dashboard Keuangan
            </h4>
            <small class="text-muted">Standar SATUSEHAT SIMRS — Monitoring KPI Pendapatan, Beban, Cashflow, Piutang &amp; Performa Unit</small>
        </div>
        <div class="d-flex flex-wrap align-items-center mt-2 mt-md-0" style="gap: 6px;">
            <div class="btn-group btn-group-sm">
                <button type="button" wire:click="applyPreset('hari_ini')"
                    class="btn {{ $preset === 'hari_ini' ? 'btn-primary' : 'btn-outline-primary' }}">Hari Ini</button>
                <button type="button" wire:click="applyPreset('7_hari')"
                    class="btn {{ $preset === '7_hari' ? 'btn-primary' : 'btn-outline-primary' }}">7 Hari</button>
                <button type="button" wire:click="applyPreset('bulan_ini')"
                    class="btn {{ $preset === 'bulan_ini' ? 'btn-primary' : 'btn-outline-primary' }}">Bulan Ini</button>
                <button type="button" wire:click="applyPreset('triwulan')"
                    class="btn {{ $preset === 'triwulan' ? 'btn-primary' : 'btn-outline-primary' }}">Triwulan</button>
                <button type="button" wire:click="applyPreset('tahun_ini')"
                    class="btn {{ $preset === 'tahun_ini' ? 'btn-primary' : 'btn-outline-primary' }}">Tahun Ini</button>
            </div>
            <input type="date" wire:model.live="tgl_awal" class="form-control form-control-sm" style="width: 145px;">
            <span class="text-muted">s/d</span>
            <input type="date" wire:model.live="tgl_akhir" class="form-control form-control-sm" style="width: 145px;">
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h4 class="font-weight-bold mb-1">Rp {{ number_format($summary['pendapatan_bruto'], 0, ',', '.') }}</h4>
                    <p class="mb-0">Total Pendapatan Bruto</p>
                    <small>Kasir lunas: Rp {{ number_format($summary['total_kas_masuk_kasir'], 0, ',', '.') }}</small>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
                <a href="{{ route('keuangan.transaksi.kasir') }}" class="small-box-footer">
                    Lihat Transaksi Kasir <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h4 class="font-weight-bold mb-1">Rp {{ number_format($summary['total_beban'], 0, ',', '.') }}</h4>
                    <p class="mb-0">Total Beban &amp; Pengeluaran</p>
                    <small>Payroll dibayar: Rp {{ number_format($summary['total_payroll_dibayar'], 0, ',', '.') }}</small>
                </div>
                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                <a href="{{ route('keuangan.manajemen') }}" class="small-box-footer">
                    Manajemen Keuangan <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="small-box {{ $summary['surplus_defisit'] >= 0 ? 'bg-primary' : 'bg-dark' }}">
                <div class="inner">
                    <h4 class="font-weight-bold mb-1">Rp {{ number_format($summary['surplus_defisit'], 0, ',', '.') }}</h4>
                    <p class="mb-0">{{ $summary['surplus_defisit'] >= 0 ? 'Surplus / Laba Bersih' : 'Defisit Bersih' }}</p>
                    <small>Rata-rata/Kunjungan: Rp {{ number_format($summary['rata_rata_revenue'], 0, ',', '.') }}</small>
                </div>
                <div class="icon"><i class="fas fa-balance-scale"></i></div>
                <a href="{{ route('keuangan.laporan') }}" class="small-box-footer">
                    Laporan Laba Rugi <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h4 class="font-weight-bold mb-1">Rp {{ number_format($summary['total_piutang_aktif'], 0, ',', '.') }}</h4>
                    <p class="mb-0">Piutang &amp; Klaim Belum Cair</p>
                    <small>{{ number_format($summary['jumlah_kunjungan']) }} kunjungan &bull; {{ $summary['jumlah_transaksi_kasir'] }} kwitansi</small>
                </div>
                <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
                <a href="{{ route('keuangan.manajemen') }}?tab=piutang" class="small-box-footer">
                    Kelola Piutang &amp; Klaim <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Row Grafik & Komposisi --}}
    <div class="row">
        <div class="col-lg-8">
            <x-adminlte-card theme="primary" title="Tren Pendapatan vs Pengeluaran ({{ $tgl_awal }} s/d {{ $tgl_akhir }})" icon="fas fa-chart-line">
                <div style="height: 290px;">
                    <canvas id="chartTrenKeuangan"></canvas>
                </div>
            </x-adminlte-card>
        </div>
        <div class="col-lg-4">
            <x-adminlte-card theme="info" title="Komposisi Pendapatan per Layanan" icon="fas fa-chart-pie">
                @php
                    $sumber = $summary['pendapatan_per_sumber'];
                    $totalSumber = max(1, array_sum($sumber));
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between text-sm">
                        <span><i class="fas fa-stethoscope text-primary mr-1"></i> Rawat Jalan</span>
                        <b>Rp {{ number_format($sumber['rajal'], 0, ',', '.') }} ({{ round($sumber['rajal'] / $totalSumber * 100, 1) }}%)</b>
                    </div>
                    <div class="progress progress-xs mt-1">
                        <div class="progress-bar bg-primary" style="width: {{ round($sumber['rajal'] / $totalSumber * 100, 1) }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between text-sm">
                        <span><i class="fas fa-ambulance text-danger mr-1"></i> IGD</span>
                        <b>Rp {{ number_format($sumber['igd'], 0, ',', '.') }} ({{ round($sumber['igd'] / $totalSumber * 100, 1) }}%)</b>
                    </div>
                    <div class="progress progress-xs mt-1">
                        <div class="progress-bar bg-danger" style="width: {{ round($sumber['igd'] / $totalSumber * 100, 1) }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between text-sm">
                        <span><i class="fas fa-procedures text-warning mr-1"></i> Rawat Inap</span>
                        <b>Rp {{ number_format($sumber['ranap'], 0, ',', '.') }} ({{ round($sumber['ranap'] / $totalSumber * 100, 1) }}%)</b>
                    </div>
                    <div class="progress progress-xs mt-1">
                        <div class="progress-bar bg-warning" style="width: {{ round($sumber['ranap'] / $totalSumber * 100, 1) }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between text-sm">
                        <span><i class="fas fa-pills text-success mr-1"></i> Farmasi / Apotek</span>
                        <b>Rp {{ number_format($sumber['apotek'], 0, ',', '.') }} ({{ round($sumber['apotek'] / $totalSumber * 100, 1) }}%)</b>
                    </div>
                    <div class="progress progress-xs mt-1">
                        <div class="progress-bar bg-success" style="width: {{ round($sumber['apotek'] / $totalSumber * 100, 1) }}%"></div>
                    </div>
                </div>
                <hr class="my-2">
                <div class="text-xs text-muted">
                    <b>Komposisi Kunjungan per Penjamin:</b>
                    <div class="mt-1">
                        @forelse ($summary['per_jaminan'] as $jam)
                            <span class="badge badge-light border mr-1 mb-1">
                                {{ $jam->nama_jaminan }}: <b>{{ number_format($jam->jumlah_kunjungan) }}</b>
                            </span>
                        @empty
                            <span>Belum ada data kunjungan</span>
                        @endforelse
                    </div>
                </div>
            </x-adminlte-card>
        </div>
    </div>

    {{-- Top Unit & Top Dokter --}}
    <div class="row">
        <div class="col-md-6">
            <x-adminlte-card theme="secondary" title="Top 5 Unit / Poliklinik (Omzet Tindakan)" icon="fas fa-hospital">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Unit / Poliklinik</th>
                                <th class="text-right">Kunjungan</th>
                                <th class="text-right">Total Omzet</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($summary['top_units'] as $idx => $u)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td><b>{{ $u->nama_unit }}</b></td>
                                    <td class="text-right">{{ number_format($u->jumlah_kunjungan) }}</td>
                                    <td class="text-right text-success font-weight-bold">Rp {{ number_format($u->total_omzet, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Belum ada data pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-adminlte-card>
        </div>
        <div class="col-md-6">
            <x-adminlte-card theme="secondary" title="Top 5 Dokter / Pelaksana (Omzet Tindakan)" icon="fas fa-user-md">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Dokter / Pelaksana</th>
                                <th class="text-right">Pasien</th>
                                <th class="text-right">Total Omzet</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($summary['top_dokters'] as $idx => $d)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td><b>{{ $d->nama_dokter }}</b></td>
                                    <td class="text-right">{{ number_format($d->jumlah_pasien) }}</td>
                                    <td class="text-right text-primary font-weight-bold">Rp {{ number_format($d->total_omzet, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Belum ada data pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-adminlte-card>
        </div>
    </div>

    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            (function () {
                let chartInstance = null;
                function renderTrenChart(labels, pendapatan, pengeluaran) {
                    const ctx = document.getElementById('chartTrenKeuangan');
                    if (!ctx || typeof Chart === 'undefined') return;
                    if (chartInstance) chartInstance.destroy();
                    chartInstance = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [
                                {
                                    label: 'Pendapatan (Rp)',
                                    data: pendapatan,
                                    backgroundColor: 'rgba(40, 167, 69, 0.75)',
                                    borderColor: 'rgba(40, 167, 69, 1)',
                                    borderWidth: 1,
                                },
                                {
                                    label: 'Pengeluaran (Rp)',
                                    data: pengeluaran,
                                    backgroundColor: 'rgba(220, 53, 69, 0.75)',
                                    borderColor: 'rgba(220, 53, 69, 1)',
                                    borderWidth: 1,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID')
                                    }
                                }
                            }
                        }
                    });
                }

                document.addEventListener('DOMContentLoaded', function () {
                    renderTrenChart(@js($tren['labels']), @js($tren['pendapatan']), @js($tren['pengeluaran']));
                });
                document.addEventListener('livewire:navigated', function () {
                    renderTrenChart(@js($tren['labels']), @js($tren['pendapatan']), @js($tren['pengeluaran']));
                });
            })();
        </script>
    @endpush
</div>
