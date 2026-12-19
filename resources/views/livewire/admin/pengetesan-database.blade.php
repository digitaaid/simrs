<div>
    @section('content_header')
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h1 class="m-0 text-dark">Pengetesan &amp; Audit Database</h1>
                <small class="text-muted">Validasi koneksi database, sinkronisasi migrasi, kelengkapan data master, integritas data klinis, dan simulasi transaksi rollback.</small>
            </div>
            <div class="mt-2 mt-md-0">
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-primary" wire:click="runAllDatabaseTests" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="runAllDatabaseTests"><i class="fas fa-play-circle mr-1"></i> Jalankan Semua Tes DB</span>
                        <span wire:loading wire:target="runAllDatabaseTests"><i class="fas fa-spinner fa-spin mr-1"></i> Menguji...</span>
                    </button>
                    <button type="button" class="btn btn-outline-secondary" wire:click="runDatabaseChecks" wire:loading.attr="disabled">
                        <i class="fas fa-sync-alt mr-1"></i> Refresh Data DB
                    </button>
                    <a href="{{ route('pengetesan-aplikasi') }}" class="btn btn-outline-info">
                        <i class="fas fa-vial mr-1"></i> Pengetesan Aplikasi
                    </a>
                </div>
            </div>
        </div>
    @stop

    <x-flash-message />

    {{-- Ringkasan KPI --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box title="{{ $summary['pass'] }}" text="Lolos / Siap" icon="fas fa-check-circle" theme="success" />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box title="{{ $summary['warning'] }}" text="Perlu Perhatian" icon="fas fa-exclamation-triangle" theme="warning" />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box title="{{ $summary['fail'] }}" text="Gagal / Error" icon="fas fa-times-circle" theme="{{ $summary['fail'] > 0 ? 'danger' : 'secondary' }}" />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box title="{{ $summary['idle'] }}" text="Belum Dites (On-Demand)" icon="fas fa-hourglass-half" theme="info" />
        </div>
    </div>

    <div class="row">
        {{-- 1. Koneksi Database & Simulasi Transaksi --}}
        <div class="col-lg-6">
            <x-adminlte-card title="1. Koneksi Database, Migrasi &amp; Simulasi Transaksi" theme="secondary" icon="fas fa-database">
                <x-slot name="toolsSlot">
                    @if ($lastRunAt)
                        <span class="badge badge-light">Update: {{ $lastRunAt }}</span>
                    @endif
                </x-slot>

                <div class="table-responsive mb-3">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 36%;">Komponen</th>
                                <th style="width: 14%;">Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($databaseChecks as $item)
                                <tr>
                                    <td class="font-weight-bold">{{ $item['name'] }}</td>
                                    <td>
                                        @if ($item['status'] === 'pass')
                                            <span class="badge badge-success">OK</span>
                                        @elseif ($item['status'] === 'warning')
                                            <span class="badge badge-warning">PERHATIAN</span>
                                        @else
                                            <span class="badge badge-danger">GAGAL</span>
                                        @endif
                                    </td>
                                    <td>{{ $item['detail'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info py-2 mb-2">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Simulasi alur berjalan di dalam <code>DB::transaction()</code> dan otomatis di-<strong>rollback</strong> sehingga tidak meninggalkan data uji di database.
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Pengujian Transaksi</th>
                                <th style="width: 18%;">Status</th>
                                <th style="width: 14%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactionCheck as $item)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold">{{ $item['label'] }}</div>
                                        <small class="text-muted">{{ $item['detail'] }}</small>
                                    </td>
                                    <td>
                                        @if ($item['status'] === 'pass')
                                            <span class="badge badge-success">LOLOS</span>
                                        @elseif ($item['status'] === 'fail')
                                            <span class="badge badge-danger">GAGAL</span>
                                        @else
                                            <span class="badge badge-secondary">IDLE</span>
                                        @endif
                                        @if ($item['duration_ms'] !== null)
                                            <div class="text-muted" style="font-size: 10px;">{{ $item['duration_ms'] }} ms</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-outline-primary" wire:click="{{ $item['method'] }}" wire:loading.attr="disabled">
                                            <span wire:loading.remove wire:target="{{ $item['method'] }}"><i class="fas fa-play"></i> Uji</span>
                                            <span wire:loading wire:target="{{ $item['method'] }}"><i class="fas fa-spinner fa-spin"></i></span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-adminlte-card>
        </div>

        {{-- 2. Profil FKRTL & Data Master --}}
        <div class="col-lg-6">
            <x-adminlte-card title="2. Profil FKRTL &amp; Data Master Lengkap" theme="secondary" icon="fas fa-hospital">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 38%;">Data Master</th>
                                <th style="width: 14%;">Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($masterChecks as $item)
                                <tr>
                                    <td class="font-weight-bold">{{ $item['name'] }}</td>
                                    <td>
                                        @if ($item['status'] === 'pass')
                                            <span class="badge badge-success">SIAP</span>
                                        @elseif ($item['status'] === 'warning')
                                            <span class="badge badge-warning">LENGKAPI</span>
                                        @else
                                            <span class="badge badge-danger">KOSONG</span>
                                        @endif
                                    </td>
                                    <td>{{ $item['detail'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-adminlte-card>
        </div>
    </div>

    {{-- 3. Kunjungan, Antrian & Resep Obat --}}
    <div class="row">
        <div class="col-12">
            <x-adminlte-card title="3. Kunjungan, Antrian &amp; Resep Obat yang Telah Di-Order" theme="secondary" icon="fas fa-notes-medical">
                <x-slot name="toolsSlot">
                    <span class="badge badge-light">{{ count($clinicalChecks) }} Pemeriksaan</span>
                </x-slot>

                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 28%;">Modul / Tabel Transaksi</th>
                                <th style="width: 12%;">Status</th>
                                <th>Ringkasan Data &amp; Integritas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clinicalChecks as $item)
                                <tr>
                                    <td class="font-weight-bold">{{ $item['name'] }}</td>
                                    <td>
                                        @if ($item['status'] === 'pass')
                                            <span class="badge badge-success">TERSEDIA</span>
                                        @elseif ($item['status'] === 'warning')
                                            <span class="badge badge-warning">PERHATIAN</span>
                                        @else
                                            <span class="badge badge-danger">GAGAL</span>
                                        @endif
                                    </td>
                                    <td>{{ $item['detail'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if (count($kunjunganByDateUnit) > 0)
                    <div class="mt-3">
                        <div class="small font-weight-bold text-muted mb-1">
                            <i class="fas fa-sort-amount-down mr-1"></i> Rekap Kunjungan Terbaru (Urut <code>tgl_masuk</code> DESC, <code>unit</code> ASC)
                        </div>
                        <div class="table-responsive" style="max-height: 240px; overflow-y: auto;">
                            <table class="table table-sm table-hover table-bordered mb-0">
                                <thead class="thead-light" style="position: sticky; top: 0; z-index: 1;">
                                    <tr>
                                        <th style="width: 18%;">Tanggal Masuk</th>
                                        <th style="width: 16%;">Kode Unit</th>
                                        <th>Nama Unit</th>
                                        <th style="width: 16%;" class="text-right">Total Kunjungan</th>
                                        <th style="width: 14%;" class="text-right">Aktif</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kunjunganByDateUnit as $row)
                                        <tr>
                                            <td>{{ $row['tgl_masuk'] }}</td>
                                            <td><code>{{ $row['unit'] }}</code></td>
                                            <td>{{ $row['namaunit'] }}</td>
                                            <td class="text-right font-weight-bold">{{ number_format($row['total']) }}</td>
                                            <td class="text-right">
                                                <span class="badge badge-primary">{{ number_format($row['aktif']) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </x-adminlte-card>
        </div>
    </div>

    {{-- 4. Audit Seluruh Tabel Database --}}
    <div class="row">
        <div class="col-12">
            <x-adminlte-card title="4. Audit Seluruh Tabel Database ({{ $databaseSummary['database'] }})" theme="secondary" icon="fas fa-table">
                <x-slot name="toolsSlot">
                    <span class="badge badge-primary">Total: {{ $databaseSummary['total_tables'] }} tabel</span>
                    <span class="badge badge-success">Terisi: {{ $databaseSummary['populated_tables'] }}</span>
                    <span class="badge badge-warning">Kosong: {{ $databaseSummary['empty_tables'] }}</span>
                    <span class="badge badge-info">{{ $databaseSummary['total_size_mb'] }} MB</span>
                </x-slot>

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap: 8px;">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn {{ $tableFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}" wire:click="$set('tableFilter', 'all')">
                            Semua ({{ $databaseSummary['total_tables'] }})
                        </button>
                        <button type="button" class="btn {{ $tableFilter === 'populated' ? 'btn-success' : 'btn-outline-secondary' }}" wire:click="$set('tableFilter', 'populated')">
                            Terisi ({{ $databaseSummary['populated_tables'] }})
                        </button>
                        <button type="button" class="btn {{ $tableFilter === 'empty' ? 'btn-warning' : 'btn-outline-secondary' }}" wire:click="$set('tableFilter', 'empty')">
                            Kosong ({{ $databaseSummary['empty_tables'] }})
                        </button>
                    </div>

                    <div class="input-group input-group-sm" style="max-width: 280px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" class="form-control form-control-sm" placeholder="Cari nama tabel..." wire:model.live.debounce.250ms="tableSearch">
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th style="width: 6%;" class="text-center">#</th>
                                <th>Nama Tabel</th>
                                <th style="width: 14%;">Engine</th>
                                <th style="width: 16%;" class="text-right">Estimasi Baris</th>
                                <th style="width: 14%;" class="text-right">Ukuran (KB)</th>
                                <th style="width: 14%;" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($filteredDatabaseTables as $idx => $tbl)
                                <tr>
                                    <td class="text-center text-muted">{{ $idx + 1 }}</td>
                                    <td><code>{{ $tbl['name'] }}</code></td>
                                    <td>{{ $tbl['engine'] }}</td>
                                    <td class="text-right font-weight-bold">{{ number_format($tbl['rows']) }}</td>
                                    <td class="text-right">{{ number_format($tbl['size_kb'], 1) }}</td>
                                    <td class="text-center">
                                        @if ($tbl['status'] === 'populated')
                                            <span class="badge badge-success">TERISI</span>
                                        @else
                                            <span class="badge badge-secondary">KOSONG</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">
                                        <i class="fas fa-inbox mr-1"></i> Tidak ada tabel yang cocok dengan filter pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-adminlte-card>
        </div>
    </div>
</div>
