<div>
    <x-adminlte-card title="Tren Kunjungan Pasien (30 Hari Terakhir)" theme="primary" icon="fas fa-chart-bar" collapsible>
        <x-slot name="toolsSlot">
            <div class="d-inline-flex flex-wrap align-items-center">
                <span class="badge badge-primary mr-1" title="Total kunjungan Rawat Jalan 30 hari terakhir">
                    Rajal: {{ number_format($summary['total_rajal']) }}
                </span>
                <span class="badge badge-success mr-1" title="Total kunjungan Rawat Inap 30 hari terakhir">
                    Ranap: {{ number_format($summary['total_ranap']) }}
                </span>
                <span class="badge badge-danger mr-1" title="Total kunjungan IGD 30 hari terakhir">
                    IGD: {{ number_format($summary['total_igd']) }}
                </span>
                <span class="badge badge-light mr-1" title="Total kunjungan aktif 30 hari terakhir">
                    Total: {{ number_format($summary['total_30_hari']) }}
                </span>
                <span class="badge badge-info mr-1" title="Rata-rata kunjungan per hari">
                    Rata-rata: {{ number_format($summary['rata_rata'], 1) }}/hr
                </span>
                @if ($summary['puncak'] > 0)
                    <span class="badge badge-warning mr-1" title="Kunjungan tertinggi pada {{ $summary['puncak_tanggal'] }}">
                        Tertinggi: {{ number_format($summary['puncak']) }} ({{ $summary['puncak_tanggal'] }})
                    </span>
                @endif
            </div>
        </x-slot>

        <div style="position: relative; height: 280px;"
            wire:ignore
            x-data="{
                chart: null,
                payload: @js($chartPayload),
                renderChart() {
                    if (typeof Chart === 'undefined' || !this.$refs.canvas) {
                        setTimeout(() => this.renderChart(), 100);
                        return;
                    }
                    if (this.chart) {
                        this.chart.destroy();
                    }
                    const ctx = this.$refs.canvas.getContext('2d');
                    this.chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: this.payload.labels,
                            datasets: [
                                {
                                    label: 'Rawat Jalan',
                                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                                    borderColor: '#007bff',
                                    pointBackgroundColor: '#007bff',
                                    borderWidth: 2,
                                    pointRadius: 3,
                                    pointHoverRadius: 5,
                                    fill: false,
                                    lineTension: 0.25,
                                    data: this.payload.rajal
                                },
                                {
                                    label: 'Rawat Inap',
                                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                                    borderColor: '#28a745',
                                    pointBackgroundColor: '#28a745',
                                    borderWidth: 2,
                                    pointRadius: 3,
                                    pointHoverRadius: 5,
                                    fill: false,
                                    lineTension: 0.25,
                                    data: this.payload.ranap
                                },
                                {
                                    label: 'IGD',
                                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                                    borderColor: '#dc3545',
                                    pointBackgroundColor: '#dc3545',
                                    borderWidth: 2,
                                    pointRadius: 3,
                                    pointHoverRadius: 5,
                                    fill: false,
                                    lineTension: 0.25,
                                    data: this.payload.igd
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            tooltips: {
                                mode: 'index',
                                intersect: false
                            },
                            hover: {
                                mode: 'index',
                                intersect: false
                            },
                            legend: {
                                position: 'top',
                                labels: {
                                    boxWidth: 12,
                                    fontSize: 11
                                }
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: { display: false },
                                    ticks: {
                                        fontSize: 10,
                                        maxRotation: 45,
                                        minRotation: 0
                                    }
                                }],
                                yAxes: [{
                                    ticks: {
                                        beginAtZero: true,
                                        precision: 0,
                                        fontSize: 10
                                    }
                                }]
                            }
                        }
                    });
                }
            }"
            x-init="renderChart()">
            <canvas x-ref="canvas"></canvas>
        </div>
    </x-adminlte-card>
</div>
