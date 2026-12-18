<div>
    @section('content_header')
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h1 class="m-0 text-dark">Pengetesan &amp; Diagnostik Aplikasi</h1>
                <small class="text-muted">Validasi kesiapan server, cetak PDF, koneksi bridging eksternal, serta audit role &amp; permission menu sidebar.</small>
            </div>
            <div class="mt-2 mt-md-0">
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-primary" wire:click="runAllTests" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="runAllTests"><i class="fas fa-play-circle mr-1"></i> Jalankan Semua Tes Aplikasi</span>
                        <span wire:loading wire:target="runAllTests"><i class="fas fa-spinner fa-spin mr-1"></i> Menguji Semua...</span>
                    </button>
                    <button type="button" class="btn btn-outline-secondary" wire:click="runEnvironmentAndAuditChecks" wire:loading.attr="disabled">
                        <i class="fas fa-sync-alt mr-1"></i> Refresh Server &amp; Audit
                    </button>
                    <a href="{{ route('pengetesan-database') }}" class="btn btn-outline-info">
                        <i class="fas fa-database mr-1"></i> Pengetesan Database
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
        {{-- 1. Kesiapan Server & Konfigurasi Aplikasi --}}
        <div class="col-lg-6">
            <x-adminlte-card title="1. Kesiapan Server &amp; Konfigurasi Aplikasi" theme="secondary" icon="fas fa-server">
                <x-slot name="toolsSlot">
                    @if ($lastRunAt)
                        <span class="badge badge-light">Update: {{ $lastRunAt }}</span>
                    @endif
                </x-slot>

                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 36%;">Komponen</th>
                                <th style="width: 14%;">Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($serverChecks as $item)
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
            </x-adminlte-card>
        </div>

        {{-- 2. Uji Cetak PDF --}}
        <div class="col-lg-6">
            <x-adminlte-card title="2. Uji Render Cetak PDF" theme="secondary" icon="fas fa-file-pdf">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Pengujian</th>
                                <th style="width: 18%;">Status</th>
                                <th style="width: 14%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($operationalChecks as $item)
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
    </div>

    {{-- 3. Tes Koneksi Bridging Eksternal --}}
    <div class="row">
        <div class="col-12">
            <x-adminlte-card title="3. Tes Koneksi Bridging Eksternal (Read-Only)" theme="secondary" icon="fas fa-plug">
                <x-slot name="toolsSlot">
                    <button type="button" class="btn btn-xs btn-primary" wire:click="runAllBridgingTests" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="runAllBridgingTests"><i class="fas fa-bolt mr-1"></i> Tes Semua Bridging</span>
                        <span wire:loading wire:target="runAllBridgingTests"><i class="fas fa-spinner fa-spin mr-1"></i> Menguji...</span>
                    </button>
                </x-slot>

                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 30%;">Layanan</th>
                                <th style="width: 14%;">Status</th>
                                <th>Hasil</th>
                                <th style="width: 10%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bridgingChecks as $item)
                                <tr>
                                    <td class="font-weight-bold">{{ $item['label'] }}</td>
                                    <td>
                                        @if ($item['status'] === 'pass')
                                            <span class="badge badge-success">TERHUBUNG</span>
                                        @elseif ($item['status'] === 'warning')
                                            <span class="badge badge-warning">BELUM DIISI</span>
                                        @elseif ($item['status'] === 'fail')
                                            <span class="badge badge-danger">GAGAL</span>
                                        @else
                                            <span class="badge badge-secondary">BELUM DITES</span>
                                        @endif
                                        @if ($item['duration_ms'] !== null)
                                            <div class="text-muted" style="font-size: 10px;">{{ $item['duration_ms'] }} ms</div>
                                        @endif
                                    </td>
                                    <td>{{ $item['detail'] }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-outline-primary" wire:click="{{ $item['method'] }}" wire:loading.attr="disabled">
                                            <span wire:loading.remove wire:target="{{ $item['method'] }}"><i class="fas fa-vial"></i> Tes</span>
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
    </div>

    {{-- 4. Testing & Kelengkapan User, Role & Permission vs Menu Sidebar --}}
    @php
        $sbSummary = $sidebarAudit['summary'] ?? [];
        $sbMissingPerms = $sidebarAudit['missing_permissions'] ?? [];
        $sbUnusedPerms = $sidebarAudit['unused_in_sidebar'] ?? [];
        $sbRoles = $sidebarAudit['roles'] ?? [];
        $sbSimLabel = $sidebarAudit['simulation_label'] ?? null;
        $sbError = $sidebarAudit['error'] ?? null;
    @endphp
    <div class="row">
        <div class="col-12">
            <x-adminlte-card title="4. Testing &amp; Kelengkapan User, Role &amp; Permission vs Menu Sidebar (config/adminlte.php)" theme="secondary" icon="fas fa-user-shield">
                <x-slot name="toolsSlot">
                    <span class="badge badge-primary">Menu: {{ $sbSummary['total_menu_items'] ?? 0 }}</span>
                    <span class="badge badge-success">Lengkap: {{ $sbSummary['complete_items'] ?? 0 }}</span>
                    <span class="badge badge-{{ ($sbSummary['missing_db_count'] ?? 0) > 0 ? 'danger' : 'secondary' }}">
                        Belum di DB: {{ $sbSummary['missing_db_count'] ?? 0 }}
                    </span>
                    <span class="badge badge-{{ ($sbSummary['unassigned_role_count'] ?? 0) > 0 ? 'warning' : 'secondary' }}">
                        Belum Ada Role: {{ $sbSummary['unassigned_role_count'] ?? 0 }}
                    </span>
                    <span class="badge badge-info">Tanpa 'can': {{ $sbSummary['without_can_count'] ?? 0 }}</span>
                    @if (($sbSummary['missing_db_count'] ?? 0) > 0)
                        <button type="button"
                            class="btn btn-xs btn-warning ml-1"
                            wire:click="syncMissingSidebarPermissions"
                            wire:confirm="Tambahkan {{ count($sbMissingPerms) }} permission menu sidebar yang belum ada ke database?"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="syncMissingSidebarPermissions">
                                <i class="fas fa-sync-alt mr-1"></i> Sinkronkan {{ count($sbMissingPerms) }} Permission ke DB
                            </span>
                            <span wire:loading wire:target="syncMissingSidebarPermissions">
                                <i class="fas fa-spinner fa-spin mr-1"></i> Menyinkronkan...
                            </span>
                        </button>
                    @endif
                </x-slot>

                @if ($sbError)
                    <div class="alert alert-danger py-2 mb-2">
                        <i class="fas fa-exclamation-circle mr-1"></i> Gagal menjalankan audit sidebar: {{ $sbError }}
                    </div>
                @endif

                {{-- Ringkasan Info Kelengkapan --}}
                <div class="row mb-2">
                    <div class="col-md-3 col-6 mb-2">
                        <div class="border rounded p-2 bg-light h-100">
                            <div class="small text-muted">Permission Sidebar vs DB</div>
                            <div class="font-weight-bold">
                                {{ $sbSummary['unique_sidebar_permissions'] ?? 0 }} di Sidebar / {{ $sbSummary['db_permissions'] ?? 0 }} di DB
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="border rounded p-2 bg-light h-100">
                            <div class="small text-muted">Total Role &amp; User</div>
                            <div class="font-weight-bold">
                                {{ $sbSummary['total_roles'] ?? 0 }} Role / {{ $sbSummary['total_users'] ?? 0 }} User
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="border rounded p-2 bg-light h-100">
                            <div class="small text-muted">User Tanpa Role</div>
                            <div class="font-weight-bold {{ ($sbSummary['users_without_role'] ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                                {{ $sbSummary['users_without_role'] ?? 0 }} User
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="border rounded p-2 bg-light h-100">
                            <div class="small text-muted">Permission DB Tidak di Sidebar</div>
                            <div class="font-weight-bold text-secondary">
                                {{ $sbSummary['unused_in_sidebar_count'] ?? 0 }} Permission
                            </div>
                        </div>
                    </div>
                </div>

                @if (count($sbMissingPerms) > 0)
                    <div class="alert alert-warning py-2 mb-2">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <strong>{{ count($sbMissingPerms) }} permission di <code>config/adminlte.php</code> belum ada di tabel <code>permissions</code>:</strong>
                        <div class="mt-1">
                            @foreach ($sbMissingPerms as $mp)
                                <span class="badge badge-danger mr-1">{{ $mp }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Filter, Pencarian & Simulasi Role/User --}}
                <div class="row mb-2 align-items-end">
                    <div class="col-lg-5 mb-2">
                        <label class="small font-weight-bold mb-1 d-block">Filter Status Menu Sidebar</label>
                        <div class="btn-group btn-group-sm flex-wrap" role="group">
                            <button type="button" class="btn {{ $sidebarFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}" wire:click="$set('sidebarFilter', 'all')">
                                Semua ({{ $sbSummary['total_menu_items'] ?? 0 }})
                            </button>
                            <button type="button" class="btn {{ $sidebarFilter === 'ok' ? 'btn-success' : 'btn-outline-secondary' }}" wire:click="$set('sidebarFilter', 'ok')">
                                Lengkap ({{ $sbSummary['complete_items'] ?? 0 }})
                            </button>
                            <button type="button" class="btn {{ $sidebarFilter === 'missing_db' ? 'btn-danger' : 'btn-outline-secondary' }}" wire:click="$set('sidebarFilter', 'missing_db')">
                                Belum di DB
                            </button>
                            <button type="button" class="btn {{ $sidebarFilter === 'no_role' ? 'btn-warning' : 'btn-outline-secondary' }}" wire:click="$set('sidebarFilter', 'no_role')">
                                Belum Ada Role
                            </button>
                            <button type="button" class="btn {{ $sidebarFilter === 'no_can' ? 'btn-info' : 'btn-outline-secondary' }}" wire:click="$set('sidebarFilter', 'no_can')">
                                Tanpa 'can' ({{ $sbSummary['without_can_count'] ?? 0 }})
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 mb-2">
                        <label class="small font-weight-bold mb-1">Simulasi Akses per Role</label>
                        <select class="form-control form-control-sm" wire:model.live="simulateRole">
                            <option value="">-- Pilih Role untuk Tes --</option>
                            @foreach ($availableRoles as $rName)
                                <option value="{{ $rName }}">{{ $rName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2">
                        <label class="small font-weight-bold mb-1">atau per User</label>
                        <select class="form-control form-control-sm" wire:model.live="simulateUserId">
                            <option value="">-- Pilih User --</option>
                            @foreach ($availableUsers as $uItem)
                                <option value="{{ $uItem->id }}">{{ $uItem->name }} ({{ $uItem->username }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2">
                        <label class="small font-weight-bold mb-1">Cari Menu / Permission</label>
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control form-control-sm" placeholder="Cari..." wire:model.live.debounce.250ms="sidebarSearch">
                            @if ($sbSimLabel)
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-danger" wire:click="resetSimulation" title="Reset Simulasi">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($sbSimLabel)
                    <div class="alert alert-info py-2 mb-2">
                        <i class="fas fa-vial mr-1"></i>
                        Mode Simulasi Akses Sidebar aktif untuk <strong>{{ $sbSimLabel }}</strong>. Kolom <em>Simulasi Akses</em> menampilkan menu mana saja yang tampil atau tersembunyi.
                    </div>
                @endif

                {{-- Tabel Audit Menu Sidebar --}}
                <div class="table-responsive mb-3" style="max-height: 440px; overflow-y: auto;">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th style="width: 4%;" class="text-center">#</th>
                                <th style="width: 32%;">Menu Sidebar (adminlte.php)</th>
                                <th style="width: 14%;">URL / Route</th>
                                <th style="width: 18%;">Permission (<code>can</code>)</th>
                                <th style="width: 11%;" class="text-center">Status</th>
                                <th>Role &amp; User Terkait</th>
                                @if ($sbSimLabel)
                                    <th style="width: 10%;" class="text-center">Simulasi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($filteredSidebarItems as $idx => $sItem)
                                <tr>
                                    <td class="text-center text-muted">{{ $idx + 1 }}</td>
                                    <td>
                                        <span class="{{ $sItem['is_parent'] ? 'font-weight-bold' : '' }}">{{ $sItem['label'] }}</span>
                                        @if ($sItem['is_parent'])
                                            <span class="badge badge-light border ml-1">Parent</span>
                                        @endif
                                    </td>
                                    <td><code>{{ $sItem['url'] }}</code></td>
                                    <td>
                                        @forelse ($sItem['can'] as $perm)
                                            @php
                                                $isMissing = in_array($perm, $sItem['missing_perms'], true);
                                                $isUnassigned = in_array($perm, $sItem['unassigned_perms'], true);
                                            @endphp
                                            <span class="badge badge-{{ $isMissing ? 'danger' : ($isUnassigned ? 'warning' : 'primary') }} mr-1">
                                                {{ $perm }}
                                            </span>
                                        @empty
                                            <span class="text-muted small">Semua User Login</span>
                                        @endforelse
                                    </td>
                                    <td class="text-center">
                                        @if ($sItem['status'] === 'ok')
                                            <span class="badge badge-success">LENGKAP</span>
                                        @elseif ($sItem['status'] === 'missing_db')
                                            <span class="badge badge-danger">BELUM DI DB</span>
                                        @elseif ($sItem['status'] === 'no_role')
                                            <span class="badge badge-warning">BELUM ADA ROLE</span>
                                        @else
                                            <span class="badge badge-info">TANPA 'CAN'</span>
                                        @endif
                                    </td>
                                    <td>
                                        @forelse ($sItem['roles'] as $rInfo)
                                            <span class="badge badge-light border mr-1">
                                                {{ $rInfo['name'] }} <span class="text-muted">({{ $rInfo['users_count'] }})</span>
                                            </span>
                                        @empty
                                            <span class="text-muted small">-</span>
                                        @endforelse
                                    </td>
                                    @if ($sbSimLabel)
                                        <td class="text-center">
                                            @if ($sItem['can_access'])
                                                <span class="badge badge-success"><i class="fas fa-eye mr-1"></i>Tampil</span>
                                            @else
                                                <span class="badge badge-secondary"><i class="fas fa-eye-slash mr-1"></i>Sembunyi</span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $sbSimLabel ? 7 : 6 }}" class="text-center text-muted py-3">
                                        <i class="fas fa-inbox mr-1"></i> Tidak ada item menu sidebar yang cocok dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Ringkasan Kelengkapan Role & User --}}
                <div class="row">
                    <div class="col-lg-8 mb-2 mb-lg-0">
                        <div class="small font-weight-bold text-muted mb-1">
                            <i class="fas fa-users-cog mr-1"></i> Ringkasan Kelengkapan Role &amp; User
                        </div>
                        <div class="table-responsive" style="max-height: 220px; overflow-y: auto;">
                            <table class="table table-sm table-hover table-bordered mb-0">
                                <thead class="thead-light" style="position: sticky; top: 0; z-index: 1;">
                                    <tr>
                                        <th>Role</th>
                                        <th class="text-center" style="width: 18%;">Permission</th>
                                        <th class="text-center" style="width: 18%;">Jumlah User</th>
                                        <th class="text-center" style="width: 22%;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sbRoles as $rRow)
                                        <tr>
                                            <td class="font-weight-bold">{{ $rRow['name'] }}</td>
                                            <td class="text-center">{{ $rRow['permissions_count'] }}</td>
                                            <td class="text-center">{{ $rRow['users_count'] }}</td>
                                            <td class="text-center">
                                                @if ($rRow['status'] === 'ok')
                                                    <span class="badge badge-success">SIAP</span>
                                                @elseif ($rRow['status'] === 'no_permission')
                                                    <span class="badge badge-danger">TANPA PERMISSION</span>
                                                @else
                                                    <span class="badge badge-warning">BELUM ADA USER</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-2">Belum ada role terdaftar.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="small font-weight-bold text-muted mb-1">
                            <i class="fas fa-info-circle mr-1"></i> Permission DB Tidak Dipakai di Sidebar ({{ count($sbUnusedPerms) }})
                        </div>
                        <div class="border rounded p-2 bg-light" style="max-height: 220px; overflow-y: auto;">
                            @forelse ($sbUnusedPerms as $up)
                                <span class="badge badge-secondary mr-1 mb-1">{{ $up }}</span>
                            @empty
                                <span class="text-muted small">Semua permission di database terhubung ke menu sidebar.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </x-adminlte-card>
        </div>
    </div>
</div>
