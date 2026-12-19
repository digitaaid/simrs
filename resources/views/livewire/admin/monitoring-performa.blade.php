@section('plugins.Chartjs', true)

<div @if ($autoRefresh) wire:poll.60s @endif>
    {{-- Status & Info Monitoring --}}
    @if (! $isEnabled)
        <x-adminlte-alert theme="warning" title="Monitoring Nonaktif" icon="fas fa-exclamation-triangle">
            Pencatatan performa sedang dinonaktifkan melalui <code>PERFORMANCE_MONITOR_ENABLED=false</code> di file <code>.env</code>.
        </x-adminlte-alert>
    @endif

    {{-- Kartu Ringkasan KPI --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ number_format($summary['total_requests']) }}"
                text="Total Akses Dipantau"
                icon="fas fa-chart-line"
                theme="info"
            />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ number_format($summary['avg_duration_ms']) }} ms"
                text="Rata-rata Respon (Avg {{ $summary['avg_query_count'] }} query)"
                icon="fas fa-stopwatch"
                theme="{{ $summary['avg_duration_ms'] >= $slowMs ? 'danger' : ($summary['avg_duration_ms'] >= $warningMs ? 'warning' : 'success') }}"
            />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ number_format($summary['slow_count']) }} ({{ $summary['slow_percentage'] }}%)"
                text="Akses Berat (>= {{ number_format($slowMs) }} ms)"
                icon="fas fa-exclamation-circle"
                theme="{{ $summary['slow_count'] > 0 ? 'danger' : 'secondary' }}"
            />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ number_format($summary['high_query_count']) }}"
                text="Indikasi N+1 (>= {{ $highQueryThreshold }} query)"
                icon="fas fa-database"
                theme="{{ $summary['high_query_count'] > 0 ? 'warning' : 'secondary' }}"
            />
        </div>
    </div>

    @if ($summary['heaviest_page'])
        <div class="callout callout-danger py-2 px-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <i class="fas fa-fire text-danger mr-1"></i>
                    <strong>Halaman / Komponen Terberat:</strong>
                    <code class="ml-1">{{ $summary['heaviest_page']['path'] }}</code>
                    @if ($summary['heaviest_page']['livewire_component'])
                        <span class="badge badge-info ml-1">LW: {{ $summary['heaviest_page']['livewire_component'] }}</span>
                    @endif
                    <span class="ml-2 text-muted">
                        Rata-rata <strong class="text-danger">{{ number_format($summary['heaviest_page']['avg_duration_ms']) }} ms</strong>
                        ({{ number_format($summary['heaviest_page']['total_hits']) }} akses)
                    </span>
                </div>
                <button type="button"
                        wire:click="inspectPath(@js($summary['heaviest_page']['path']), @js($summary['heaviest_page']['livewire_component']))"
                        class="btn btn-xs btn-outline-danger mt-1 mt-md-0">
                    <i class="fas fa-search mr-1"></i> Lihat Detail Log
                </button>
            </div>
        </div>
    @endif

    {{-- Grafik Performa Per Menit --}}
    <div class="row">
        <div class="col-md-12">
            <x-adminlte-card title="Grafik Performa Per Menit" theme="info" icon="fas fa-chart-area" collapsible>
                <x-slot name="toolsSlot">
                    <div class="d-inline-flex flex-wrap align-items-center">
                        <span class="badge badge-light mr-2" title="Rentang waktu grafik">
                            <i class="far fa-clock mr-1"></i>{{ $chartData['window_label'] }}
                        </span>
                        <span class="badge badge-secondary mr-2" title="Request puncak dalam 1 menit">
                            Peak: {{ number_format($chartData['peak_rpm']) }} req/mnt
                        </span>
                        <span class="badge {{ $chartData['peak_duration_ms'] >= $slowMs ? 'badge-danger' : ($chartData['peak_duration_ms'] >= $warningMs ? 'badge-warning' : 'badge-success') }} mr-2"
                              title="Durasi respon tertinggi pada rentang grafik">
                            Max: {{ number_format($chartData['peak_duration_ms']) }} ms
                        </span>
                        <select wire:model.live="chartMinutes"
                                class="form-control form-control-sm mr-2"
                                style="width: auto; height: calc(1.5rem + 2px); font-size: 0.75rem;"
                                title="Rentang menit grafik">
                            <option value="30">30 Menit</option>
                            <option value="60">60 Menit</option>
                            <option value="120">2 Jam</option>
                            <option value="360">6 Jam</option>
                        </select>
                        <button type="button"
                                wire:click="toggleAutoRefresh"
                                class="btn btn-xs {{ $autoRefresh ? 'btn-success' : 'btn-outline-light' }}"
                                title="Perbarui grafik & data otomatis setiap 1 menit">
                            <i class="fas fa-sync-alt {{ $autoRefresh ? 'fa-spin' : '' }} mr-1"></i>
                            {{ $autoRefresh ? 'Auto 1m: ON' : 'Auto 1m: OFF' }}
                        </button>
                    </div>
                </x-slot>

                @if (! $chartData['has_data'])
                    <div class="alert alert-light border text-muted py-2 px-3 mb-2 small">
                        <i class="fas fa-info-circle mr-1"></i>
                        Belum ada request yang tercatat pada rentang menit ini ({{ $chartData['window_label'] }}). Grafik akan terisi otomatis saat ada aktivitas.
                    </div>
                @endif

                <div wire:ignore style="position: relative; height: 280px;">
                    <canvas id="performancePerMinuteChart"></canvas>
                </div>

                <script type="application/json" id="performance-chart-data">@json($chartData)</script>
            </x-adminlte-card>
        </div>
    </div>

    {{-- Kartu Utama Monitoring --}}
    <div class="row">
        <div class="col-md-12">
            <x-adminlte-card title="Monitoring Performa & Halaman Berat" theme="dark" icon="fas fa-tachometer-alt">
                <x-slot name="toolsSlot">
                    <span wire:loading class="badge badge-warning mr-2">
                        <i class="fas fa-spinner fa-spin mr-1"></i> Memuat...
                    </span>
                    <button type="button"
                            wire:click="setRentangHari(0)"
                            wire:loading.attr="disabled"
                            class="btn btn-xs btn-info mr-1"
                            title="Tampilkan data hari ini">
                        <i class="fas fa-calendar-day mr-1"></i> Hari Ini
                    </button>
                    <button type="button"
                            wire:click="setRentangHari(6)"
                            wire:loading.attr="disabled"
                            class="btn btn-xs btn-secondary mr-1"
                            title="Tampilkan 7 hari terakhir">
                        <i class="fas fa-calendar-week mr-1"></i> 7 Hari
                    </button>
                    <button type="button"
                            wire:click="resetFilter"
                            wire:loading.attr="disabled"
                            class="btn btn-xs btn-default mr-1"
                            title="Reset semua filter">
                        <i class="fas fa-undo mr-1"></i> Reset
                    </button>
                    <button type="button"
                            wire:click="pruneOldLogs(7)"
                            wire:confirm="Hapus seluruh log performa yang lebih lama dari 7 hari?"
                            wire:loading.attr="disabled"
                            class="btn btn-xs btn-warning mr-1"
                            title="Hapus log performa lebih dari 7 hari">
                        <i class="fas fa-broom mr-1"></i> Hapus > 7 Hari
                    </button>
                    <button type="button"
                            wire:click="clearAllLogs"
                            wire:confirm="Yakin ingin menghapus SEMUA data log performa halaman?"
                            wire:loading.attr="disabled"
                            class="btn btn-xs btn-danger"
                            title="Kosongkan seluruh log performa">
                        <i class="fas fa-trash-alt mr-1"></i> Bersihkan Semua
                    </button>
                </x-slot>

                {{-- Filter Bar --}}
                <div class="row mb-3">
                    <div class="col-md-3 mb-2">
                        <label class="small font-weight-bold mb-1">Cari Halaman / Komponen</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text"
                                   wire:model.live.debounce.300ms="search"
                                   class="form-control"
                                   placeholder="URL, route, komponen Livewire...">
                        </div>
                    </div>

                    <div class="col-md-2 mb-2">
                        <label class="small font-weight-bold mb-1">Tipe Request</label>
                        <select wire:model.live="filterType" class="form-control form-control-sm">
                            <option value="">Semua Tipe</option>
                            <option value="page">Halaman (Page Load)</option>
                            <option value="api">API Endpoint</option>
                            <option value="lazy">Lazy Component</option>
                            <option value="livewire">Livewire (AJAX)</option>
                            <option value="component">Child Component</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <label class="small font-weight-bold mb-1">Kategori Beban</label>
                        <select wire:model.live="filterCategory" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            <option value="slow">Berat (>= {{ $slowMs }} ms)</option>
                            <option value="warning">Sedang/Berat (>= {{ $warningMs }} ms)</option>
                            <option value="high_query">Query Tinggi (>= {{ $highQueryThreshold }} SQL)</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <label class="small font-weight-bold mb-1">User</label>
                        <select wire:model.live="filterUser" class="form-control form-control-sm">
                            <option value="">Semua User</option>
                            <option value="guest">Guest / Anonim</option>
                            @foreach ($userList as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->username }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="small font-weight-bold mb-1">Rentang Tanggal</label>
                        <div class="input-group input-group-sm">
                            <input type="date" wire:model.live="tanggalMulai" class="form-control" title="Tanggal mulai">
                            <input type="date" wire:model.live="tanggalAkhir" class="form-control" title="Tanggal akhir">
                        </div>
                    </div>
                </div>

                {{-- Tabs Navigasi --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <ul class="nav nav-pills nav-sm">
                        <li class="nav-item mr-1">
                            <button type="button"
                                    wire:click="switchTab('ranking')"
                                    class="nav-link py-1 px-3 {{ $activeTab === 'ranking' ? 'active' : '' }}">
                                <i class="fas fa-sort-amount-down mr-1"></i> Ranking Halaman Terberat
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button"
                                    wire:click="switchTab('logs')"
                                    class="nav-link py-1 px-3 {{ $activeTab === 'logs' ? 'active' : '' }}">
                                <i class="fas fa-list mr-1"></i> Log Request Detail
                            </button>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center mt-2 mt-md-0">
                        @if ($activeTab === 'ranking')
                            <small class="text-muted mr-2">Urutkan:</small>
                            <select wire:model.live="sortBy" class="form-control form-control-sm mr-2" style="width: auto;">
                                <option value="avg_duration_ms">Rata-rata Durasi (Terberat)</option>
                                <option value="max_duration_ms">Durasi Puncak (Max)</option>
                                <option value="total_duration_ms">Total Beban Server (Akumulasi)</option>
                                <option value="avg_query_count">Rata-rata Query SQL (N+1)</option>
                                <option value="slow_hits">Jumlah Akses Lambat</option>
                                <option value="avg_memory_mb">Penggunaan Memori</option>
                                <option value="total_hits">Paling Sering Diakses</option>
                            </select>
                        @endif

                        <small class="text-muted mr-2">Baris:</small>
                        <select wire:model.live="perPage" class="form-control form-control-sm" style="width: auto;">
                            <option value="15">15</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>

                {{-- TAB 1: RANKING HALAMAN TERBERAT --}}
                @if ($activeTab === 'ranking' && $heavyPages)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-bordered mb-3">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 40px;" class="text-center">#</th>
                                    <th>Halaman / Komponen Livewire</th>
                                    <th style="width: 85px;" class="text-center">Tipe</th>
                                    <th style="width: 80px;" class="text-right">Akses</th>
                                    <th style="width: 115px;" class="text-right">Avg Durasi</th>
                                    <th style="width: 105px;" class="text-right">Max Durasi</th>
                                    <th style="width: 115px;" class="text-right">Avg Query</th>
                                    <th style="width: 105px;" class="text-right">Avg DB Time</th>
                                    <th style="width: 90px;" class="text-right">Memori</th>
                                    <th style="width: 95px;" class="text-center">Status</th>
                                    <th style="width: 80px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($heavyPages as $index => $row)
                                    @php
                                        $avgMs = (int) $row->avg_duration_ms;
                                        $maxMs = (int) $row->max_duration_ms;
                                        $avgQuery = (float) $row->avg_query_count;
                                        $statusBadge = $avgMs >= $slowMs
                                            ? ['class' => 'badge-danger', 'label' => 'Berat']
                                            : ($avgMs >= $warningMs
                                                ? ['class' => 'badge-warning', 'label' => 'Sedang']
                                                : ['class' => 'badge-success', 'label' => 'Cepat']);
                                    @endphp
                                    <tr>
                                        <td class="text-center text-muted">
                                            {{ ($heavyPages->firstItem() ?? 1) + $index }}
                                        </td>
                                        <td style="min-width: 240px; word-break: break-word;">
                                            <div class="font-weight-bold text-dark">{{ $row->path }}</div>
                                            @if ($row->livewire_component)
                                                <small class="text-info">
                                                    <i class="fas fa-bolt mr-1"></i>{{ $row->livewire_component }}
                                                </small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($row->request_type === 'lazy')
                                                <span class="badge bg-purple">Lazy</span>
                                            @elseif ($row->request_type === 'livewire')
                                                <span class="badge badge-info">Livewire</span>
                                            @elseif ($row->request_type === 'component')
                                                <span class="badge badge-primary">Child</span>
                                            @elseif ($row->request_type === 'api')
                                                <span class="badge badge-warning">API</span>
                                            @else
                                                <span class="badge badge-secondary">Page</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <strong>{{ number_format((int) $row->total_hits) }}</strong>
                                            @if ((int) $row->slow_hits > 0)
                                                <div class="small text-danger" title="Jumlah akses >= {{ $slowMs }} ms">
                                                    {{ number_format((int) $row->slow_hits) }} lambat
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-right font-weight-bold {{ $avgMs >= $slowMs ? 'text-danger' : ($avgMs >= $warningMs ? 'text-warning' : 'text-success') }}">
                                            {{ number_format($avgMs) }} ms
                                        </td>
                                        <td class="text-right {{ $maxMs >= $slowMs ? 'text-danger font-weight-bold' : '' }}">
                                            {{ number_format($maxMs) }} ms
                                        </td>
                                        <td class="text-right {{ $avgQuery >= $highQueryThreshold ? 'text-danger font-weight-bold' : '' }}">
                                            {{ $avgQuery }}
                                            @if ($avgQuery >= $highQueryThreshold)
                                                <i class="fas fa-exclamation-triangle ml-1" title="Indikasi N+1 query"></i>
                                            @endif
                                            <div class="small text-muted">max {{ number_format((int) $row->max_query_count) }}</div>
                                        </td>
                                        <td class="text-right">
                                            {{ number_format((int) $row->avg_query_time_ms) }} ms
                                        </td>
                                        <td class="text-right">
                                            {{ number_format((float) $row->avg_memory_mb, 1) }} MB
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button"
                                                    wire:click="inspectPath(@js($row->path), @js($row->livewire_component))"
                                                    class="btn btn-xs btn-outline-primary"
                                                    title="Lihat riwayat request halaman ini">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center text-muted py-4">
                                            <i class="fas fa-tachometer-alt fa-2x mb-2 d-block"></i>
                                            Belum ada data performa halaman pada rentang filter ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <small class="text-muted">
                            Menampilkan {{ $heavyPages->firstItem() ?? 0 }} - {{ $heavyPages->lastItem() ?? 0 }}
                            dari {{ $heavyPages->total() }} halaman/komponen unik
                        </small>
                        <div>{{ $heavyPages->links() }}</div>
                    </div>
                @endif

                {{-- TAB 2: LOG REQUEST DETAIL --}}
                @if ($activeTab === 'logs' && $requestLogs)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-bordered mb-3">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 140px;">Waktu</th>
                                    <th style="width: 135px;">User</th>
                                    <th>Halaman / Komponen</th>
                                    <th style="width: 75px;" class="text-center">Status</th>
                                    <th style="width: 100px;" class="text-right">Durasi</th>
                                    <th style="width: 120px;" class="text-right">Query / DB</th>
                                    <th style="width: 85px;" class="text-right">Memori</th>
                                    <th style="width: 75px;" class="text-center">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($requestLogs as $log)
                                    @php
                                        $durClass = $log->duration_ms >= $slowMs
                                            ? 'badge-danger'
                                            : ($log->duration_ms >= $warningMs ? 'badge-warning' : 'badge-success');
                                    @endphp
                                    <tr>
                                        <td class="text-nowrap">
                                            <div class="font-weight-bold small">{{ $log->created_at?->format('d/m/Y H:i:s') }}</div>
                                            <small class="text-muted">{{ $log->created_at?->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <div>{{ $log->user?->name ?? 'Guest / Anonim' }}</div>
                                            <small class="text-muted">{{ $log->ip_address ?: '-' }}</small>
                                        </td>
                                        <td style="min-width: 240px; word-break: break-word;">
                                            @php
                                                $typeBadgeClass = match ($log->request_type) {
                                                    'lazy' => 'bg-purple',
                                                    'livewire' => 'badge-info',
                                                    'component' => 'badge-primary',
                                                    'api' => 'badge-warning',
                                                    default => 'badge-secondary',
                                                };
                                                $typeBadgeLabel = match ($log->request_type) {
                                                    'lazy' => 'LAZY',
                                                    'livewire' => 'LW',
                                                    'component' => 'CHILD',
                                                    'api' => 'API ' . $log->method,
                                                    default => $log->method,
                                                };
                                            @endphp
                                            <div>
                                                <span class="badge {{ $typeBadgeClass }} mr-1">
                                                    {{ $typeBadgeLabel }}
                                                </span>
                                                <span class="font-weight-bold">{{ $log->path }}</span>
                                            </div>
                                            @if ($log->livewire_component)
                                                <small class="text-info d-block">
                                                    <i class="fas fa-bolt mr-1"></i>{{ $log->livewire_component }}
                                                    @if ($log->livewire_action)
                                                        <span class="text-muted">({{ $log->livewire_action }})</span>
                                                    @endif
                                                </small>
                                            @elseif ($log->route_name)
                                                <small class="text-muted d-block">Route: {{ $log->route_name }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $log->status_code >= 500 ? 'badge-danger' : ($log->status_code >= 400 ? 'badge-warning' : 'badge-light border') }}">
                                                {{ $log->status_code }}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <span class="badge {{ $durClass }}">{{ number_format($log->duration_ms) }} ms</span>
                                        </td>
                                        <td class="text-right {{ $log->query_count >= $highQueryThreshold ? 'text-danger font-weight-bold' : '' }}">
                                            <div>{{ number_format($log->query_count) }} SQL</div>
                                            <small class="text-muted">{{ number_format($log->query_time_ms) }} ms</small>
                                        </td>
                                        <td class="text-right">
                                            {{ number_format($log->memory_mb, 1) }} MB
                                        </td>
                                        <td class="text-center">
                                            <button type="button"
                                                    wire:click="showLogDetail({{ $log->id }})"
                                                    class="btn btn-xs btn-outline-info"
                                                    title="Lihat detail & query terlama">
                                                <i class="fas fa-code"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            Tidak ada log request yang sesuai filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <small class="text-muted">
                            Menampilkan {{ $requestLogs->firstItem() ?? 0 }} - {{ $requestLogs->lastItem() ?? 0 }}
                            dari {{ $requestLogs->total() }} request
                        </small>
                        <div>{{ $requestLogs->links() }}</div>
                    </div>
                @endif
            </x-adminlte-card>
        </div>
    </div>

    {{-- Modal Detail Request & Slowest Query --}}
    @if ($selectedLogDetail)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white py-2">
                        <h6 class="modal-title">
                            <i class="fas fa-microscope mr-1"></i> Detail Performa Request #{{ $selectedLogDetail['id'] }}
                        </h6>
                        <button type="button" class="close text-white" wire:click="closeLogDetail" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <table class="table table-xs table-borderless mb-0">
                                    <tr>
                                        <th style="width: 130px;">Waktu</th>
                                        <td>: {{ $selectedLogDetail['created_at'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>User</th>
                                        <td>: {{ $selectedLogDetail['user'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>Path</th>
                                        <td>: <code>{{ $selectedLogDetail['path'] }}</code></td>
                                    </tr>
                                    <tr>
                                        <th>Route Name</th>
                                        <td>: {{ $selectedLogDetail['route_name'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>Komponen LW</th>
                                        <td>: {{ $selectedLogDetail['livewire_component'] }} ({{ $selectedLogDetail['livewire_action'] }})</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-xs table-borderless mb-0">
                                    <tr>
                                        <th style="width: 130px;">Tipe / Method</th>
                                        <td>: {{ strtoupper($selectedLogDetail['request_type']) }} / {{ $selectedLogDetail['method'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>HTTP Status</th>
                                        <td>: {{ $selectedLogDetail['status_code'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Durasi</th>
                                        <td>: <strong class="{{ $selectedLogDetail['duration_ms'] >= $slowMs ? 'text-danger' : 'text-success' }}">{{ number_format($selectedLogDetail['duration_ms']) }} ms</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Total Query SQL</th>
                                        <td>: {{ number_format($selectedLogDetail['query_count']) }} query ({{ number_format($selectedLogDetail['query_time_ms']) }} ms)</td>
                                    </tr>
                                    <tr>
                                        <th>Peak Memory</th>
                                        <td>: {{ number_format($selectedLogDetail['memory_mb'], 2) }} MB</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="border-top pt-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="small">Query SQL Terlama (Template Tanpa Data Sensitif):</strong>
                                <span class="badge badge-danger">{{ number_format($selectedLogDetail['slowest_query_ms']) }} ms</span>
                            </div>
                            @if ($selectedLogDetail['slowest_query_sql'])
                                <pre class="bg-light border rounded p-2 mb-0 small" style="white-space: pre-wrap; word-break: break-word;">{{ $selectedLogDetail['slowest_query_sql'] }}</pre>
                            @else
                                <div class="text-muted small">Tidak ada query SQL yang tereksekusi pada request ini.</div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer py-2">
                        <button type="button" class="btn btn-sm btn-secondary" wire:click="closeLogDetail">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('js')
<script>
    (function () {
        let perfChartInstance = null;
        let latestChartPayload = null;

        function readChartDataFromDom() {
            const el = document.getElementById('performance-chart-data');
            if (!el) return null;
            try {
                return JSON.parse(el.textContent || '{}');
            } catch (e) {
                return null;
            }
        }

        function renderOrUpdatePerformanceChart(chartData) {
            if (!chartData || !Array.isArray(chartData.labels)) return;
            latestChartPayload = chartData;

            const canvas = document.getElementById('performancePerMinuteChart');
            if (!canvas || typeof Chart === 'undefined') return;

            if (perfChartInstance) {
                perfChartInstance.data.labels = chartData.labels;
                perfChartInstance.data.datasets[0].data = chartData.avg_duration_ms || [];
                perfChartInstance.data.datasets[1].data = chartData.max_duration_ms || [];
                perfChartInstance.data.datasets[2].data = chartData.total_requests || [];
                perfChartInstance.update();
                return;
            }

            const ctx = canvas.getContext('2d');
            perfChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            type: 'line',
                            label: 'Avg Durasi (ms)',
                            yAxisID: 'y-axis-ms',
                            data: chartData.avg_duration_ms || [],
                            borderColor: '#17a2b8',
                            backgroundColor: 'rgba(23, 162, 184, 0.12)',
                            borderWidth: 2,
                            pointRadius: 2,
                            pointHoverRadius: 4,
                            fill: true,
                            lineTension: 0.25,
                            order: 1,
                        },
                        {
                            type: 'line',
                            label: 'Max Durasi (ms)',
                            yAxisID: 'y-axis-ms',
                            data: chartData.max_duration_ms || [],
                            borderColor: '#dc3545',
                            backgroundColor: 'transparent',
                            borderWidth: 1.5,
                            borderDash: [4, 4],
                            pointRadius: 1.5,
                            pointHoverRadius: 4,
                            fill: false,
                            lineTension: 0.25,
                            order: 2,
                        },
                        {
                            type: 'bar',
                            label: 'Jumlah Request / Menit',
                            yAxisID: 'y-axis-rpm',
                            data: chartData.total_requests || [],
                            backgroundColor: 'rgba(108, 117, 125, 0.25)',
                            borderColor: 'rgba(108, 117, 125, 0.5)',
                            borderWidth: 1,
                            order: 3,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    tooltips: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            title: function (tooltipItems) {
                                if (!tooltipItems.length) return '';
                                const idx = tooltipItems[0].index;
                                const ts = latestChartPayload?.full_timestamps?.[idx];
                                return ts ? 'Waktu: ' + ts : tooltipItems[0].xLabel;
                            },
                            afterBody: function (tooltipItems) {
                                if (!tooltipItems.length) return [];
                                const idx = tooltipItems[0].index;
                                const slow = latestChartPayload?.slow_count?.[idx] ?? 0;
                                const avgSql = latestChartPayload?.avg_query_count?.[idx] ?? 0;
                                return [
                                    'Akses Lambat: ' + slow,
                                    'Rata-rata Query SQL: ' + avgSql,
                                ];
                            },
                        },
                    },
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            boxWidth: 12,
                            fontSize: 11,
                        },
                    },
                    scales: {
                        xAxes: [
                            {
                                gridLines: {
                                    display: false,
                                },
                                ticks: {
                                    autoSkip: true,
                                    maxTicksLimit: 15,
                                    fontSize: 10,
                                },
                            },
                        ],
                        yAxes: [
                            {
                                id: 'y-axis-ms',
                                type: 'linear',
                                position: 'left',
                                ticks: {
                                    beginAtZero: true,
                                    fontSize: 10,
                                    callback: function (value) {
                                        return value + ' ms';
                                    },
                                },
                                scaleLabel: {
                                    display: true,
                                    labelString: 'Durasi (ms)',
                                    fontSize: 11,
                                },
                            },
                            {
                                id: 'y-axis-rpm',
                                type: 'linear',
                                position: 'right',
                                gridLines: {
                                    drawOnChartArea: false,
                                },
                                ticks: {
                                    beginAtZero: true,
                                    precision: 0,
                                    fontSize: 10,
                                },
                                scaleLabel: {
                                    display: true,
                                    labelString: 'Request / Menit',
                                    fontSize: 11,
                                },
                            },
                        ],
                    },
                },
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderOrUpdatePerformanceChart(readChartDataFromDom());
        });

        document.addEventListener('livewire:init', () => {
            renderOrUpdatePerformanceChart(readChartDataFromDom());

            if (typeof Livewire.hook === 'function') {
                Livewire.hook('commit', ({ succeed }) => {
                    succeed(() => {
                        queueMicrotask(() => {
                            renderOrUpdatePerformanceChart(readChartDataFromDom());
                        });
                    });
                });
            }

            Livewire.on('performance-toast', (payload) => {
                const data = Array.isArray(payload) ? payload[0] : payload;
                const type = data?.type || 'info';
                const message = data?.message || '';
                if (!message) return;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: type,
                        title: message,
                        showConfirmButton: false,
                        timer: 3500,
                        timerProgressBar: true,
                    });
                } else {
                    const alertEl = document.createElement('div');
                    const bsType = type === 'error' ? 'danger' : type;
                    alertEl.className = `alert alert-${bsType} shadow position-fixed`;
                    alertEl.style.cssText = 'top: 70px; right: 20px; z-index: 9999; min-width: 280px;';
                    alertEl.textContent = message;
                    document.body.appendChild(alertEl);
                    setTimeout(() => alertEl.remove(), 3500);
                }
            });
        });
    })();
</script>
@endpush
