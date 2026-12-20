<div @if ($autoRefresh) wire:poll.30s @endif>
    <x-flash-message />

    {{-- Kartu Ringkasan KPI --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ number_format($summary['total']) }}"
                text="Total Pemeriksaan"
                icon="fas fa-heartbeat"
                theme="info"
            />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ number_format($summary['ok']) }}"
                text="Status Sehat (OK)"
                icon="fas fa-check-circle"
                theme="success"
            />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ number_format($summary['warning']) }}"
                text="Peringatan (Warning)"
                icon="fas fa-exclamation-triangle"
                theme="{{ $summary['warning'] > 0 ? 'warning' : 'secondary' }}"
            />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ number_format($summary['failed']) }}"
                text="Gagal / Bermasalah"
                icon="fas fa-times-circle"
                theme="{{ $summary['failed'] > 0 ? 'danger' : 'secondary' }}"
            />
        </div>
    </div>

    {{-- Panel Kontrol & Status Terakhir --}}
    <x-adminlte-card title="Status Kesehatan Sistem Saat Ini" theme="secondary" icon="fas fa-stethoscope">
        <x-slot name="toolsSlot">
            <span wire:loading class="badge badge-warning mr-2">
                <i class="fas fa-spinner fa-spin mr-1"></i> Memproses...
            </span>
            <div class="custom-control custom-switch custom-control-inline mr-2">
                <input type="checkbox"
                       wire:model.live="autoRefresh"
                       class="custom-control-input"
                       id="healthAutoRefresh">
                <label class="custom-control-label small font-weight-bold text-white" for="healthAutoRefresh">
                    Auto Refresh (30d)
                </label>
            </div>
            <button type="button"
                    wire:click="runChecksNow"
                    wire:loading.attr="disabled"
                    class="btn btn-xs btn-primary">
                <i class="fas fa-sync-alt mr-1" wire:loading.class="fa-spin" wire:target="runChecksNow"></i>
                Jalankan Pengecekan
            </button>
        </x-slot>

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div class="small text-muted">
                <i class="far fa-clock mr-1"></i>
                @if ($lastRanAt)
                    Terakhir diperiksa:
                    <strong>{{ $lastRanAt->translatedFormat('d F Y H:i:s') }}</strong>
                    ({{ $lastRanAt->diffForHumans() }})
                @else
                    Belum pernah dilakukan pemeriksaan kesehatan sistem.
                @endif
            </div>
            <div class="small text-muted">
                Retensi riwayat: <strong>{{ config('health.result_stores.' . \Spatie\Health\ResultStores\EloquentHealthResultStore::class . '.keep_history_for_days', 5) }} hari</strong>
            </div>
        </div>

        @if ($checkResults->isEmpty())
            <x-adminlte-alert theme="info" title="Belum Ada Hasil Pemeriksaan" icon="fas fa-info-circle">
                Klik tombol <strong>Jalankan Pengecekan</strong> di kanan atas untuk memulai pemeriksaan kesehatan sistem pertama kali.
            </x-adminlte-alert>
        @else
            <div class="row">
                @foreach ($checkResults as $result)
                    @php
                        $statusBadge = match ($result->status) {
                            'ok' => ['theme' => 'success', 'border' => 'border-success', 'icon' => 'fas fa-check-circle text-success', 'label' => 'OK'],
                            'warning' => ['theme' => 'warning', 'border' => 'border-warning', 'icon' => 'fas fa-exclamation-triangle text-warning', 'label' => 'WARNING'],
                            'failed', 'crashed' => ['theme' => 'danger', 'border' => 'border-danger', 'icon' => 'fas fa-times-circle text-danger', 'label' => strtoupper($result->status)],
                            'skipped' => ['theme' => 'secondary', 'border' => 'border-secondary', 'icon' => 'fas fa-forward text-secondary', 'label' => 'SKIPPED'],
                            default => ['theme' => 'info', 'border' => 'border-info', 'icon' => 'fas fa-info-circle text-info', 'label' => strtoupper((string) $result->status)],
                        };
                    @endphp
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="card card-outline card-{{ $statusBadge['theme'] }} h-100 mb-0 shadow-sm">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="{{ $statusBadge['icon'] }} fa-lg mr-2"></i>
                                        <div>
                                            <div class="font-weight-bold">{{ $result->label }}</div>
                                            <small class="text-muted">{{ $result->name }}</small>
                                        </div>
                                    </div>
                                    <span class="badge badge-{{ $statusBadge['theme'] }}">
                                        {{ $statusBadge['label'] }}
                                    </span>
                                </div>

                                @if ($result->shortSummary)
                                    <div class="mb-1">
                                        <span class="badge badge-light border">
                                            Ringkasan: {{ $result->shortSummary }}
                                        </span>
                                    </div>
                                @endif

                                @if ($result->notificationMessage)
                                    <p class="small text-muted mb-0 mt-1">
                                        {{ $result->notificationMessage }}
                                    </p>
                                @else
                                    <p class="small text-success mb-0 mt-1">
                                        Berjalan normal tanpa kendala.
                                    </p>
                                @endif

                                @if (! empty($result->meta) && is_array($result->meta) && $result->status !== 'ok')
                                    <ul class="small text-muted pl-3 mb-0 mt-1">
                                        @foreach ($result->meta as $metaKey => $metaVal)
                                            @if (is_scalar($metaVal))
                                                <li>
                                                    @if (is_string($metaKey))
                                                        <strong>{{ $metaKey }}:</strong>
                                                    @endif
                                                    {{ $metaVal }}
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-adminlte-card>

    {{-- Riwayat Pemeriksaan --}}
    <x-adminlte-card title="Riwayat Pemeriksaan Kesehatan" theme="secondary" icon="fas fa-history">
        <x-slot name="toolsSlot">
            <span class="badge badge-light mr-2">Total: {{ number_format($historyItems->total()) }}</span>
            <button type="button" wire:click="resetFilter" class="btn btn-xs btn-default">
                <i class="fas fa-undo mr-1"></i> Reset Filter
            </button>
        </x-slot>

        <div class="row mb-3">
            <div class="col-md-4 mb-2">
                <label class="small font-weight-bold mb-1">Komponen Check</label>
                <select wire:model.live="filterCheck" class="form-control form-control-sm">
                    <option value="">Semua Pemeriksaan</option>
                    @foreach ($checkNames as $item)
                        <option value="{{ $item->check_name }}">{{ $item->check_label }} ({{ $item->check_name }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold mb-1">Status</label>
                <select wire:model.live="filterStatus" class="form-control form-control-sm">
                    <option value="">Semua Status</option>
                    <option value="ok">OK</option>
                    <option value="warning">Warning</option>
                    <option value="failed">Failed</option>
                    <option value="crashed">Crashed</option>
                    <option value="skipped">Skipped</option>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="small font-weight-bold mb-1">Tampilkan</label>
                <select wire:model.live="perPage" class="form-control form-control-sm">
                    <option value="15">15 baris</option>
                    <option value="30">30 baris</option>
                    <option value="50">50 baris</option>
                    <option value="100">100 baris</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-hover table-bordered mb-2">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 170px;">Waktu</th>
                        <th>Pemeriksaan</th>
                        <th style="width: 100px;" class="text-center">Status</th>
                        <th style="width: 140px;">Ringkasan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($historyItems as $item)
                        @php
                            $rowBadge = match ($item->status) {
                                'ok' => 'success',
                                'warning' => 'warning',
                                'failed', 'crashed' => 'danger',
                                'skipped' => 'secondary',
                                default => 'info',
                            };
                        @endphp
                        <tr>
                            <td class="text-nowrap">
                                {{ $item->ended_at ? \Illuminate\Support\Carbon::parse($item->ended_at)->timezone(config('app.timezone'))->format('d/m/Y H:i:s') : '-' }}
                            </td>
                            <td>
                                <span class="font-weight-bold">{{ $item->check_label }}</span>
                                <small class="text-muted d-block">{{ $item->check_name }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-{{ $rowBadge }}">{{ strtoupper($item->status) }}</span>
                            </td>
                            <td>{{ $item->short_summary ?: '-' }}</td>
                            <td>{{ $item->notification_message ?: 'Normal' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Tidak ada riwayat pemeriksaan yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <small class="text-muted">
                Menampilkan <strong>{{ $historyItems->firstItem() ?? 0 }}</strong> - <strong>{{ $historyItems->lastItem() ?? 0 }}</strong>
                dari <strong>{{ $historyItems->total() }}</strong> data
            </small>
            <div>
                {{ $historyItems->links() }}
            </div>
        </div>
    </x-adminlte-card>
</div>

@push('js')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('health-toast', ({ message, type }) => {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type === 'error' ? 'error' : 'success',
                    title: message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            }
        });
    });
</script>
@endpush
