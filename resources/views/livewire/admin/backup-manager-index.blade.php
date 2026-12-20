<div>
    <x-flash-message />

    {{-- Kartu Ringkasan KPI --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ number_format($totalCount) }}"
                text="Total Arsip Backup"
                icon="fas fa-archive"
                theme="info"
            />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ $totalSizeHuman }}"
                text="Total Ukuran Backup"
                icon="fas fa-hdd"
                theme="primary"
            />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ $latestBackupAt ? $latestBackupAt->diffForHumans() : 'Belum Ada' }}"
                text="Backup Terakhir"
                icon="fas fa-clock"
                theme="{{ $latestBackupAt ? 'success' : 'warning' }}"
            />
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box
                title="{{ strtoupper($diskName) }}"
                text="Disk Penyimpanan"
                icon="fas fa-server"
                theme="secondary"
            />
        </div>
    </div>

    {{-- Daftar Backup & Aksi --}}
    <x-adminlte-card title="Manajemen Backup Sistem" theme="secondary" icon="fas fa-database">
        <x-slot name="toolsSlot">
            <span wire:loading class="badge badge-warning mr-2">
                <i class="fas fa-spinner fa-spin mr-1"></i> Memproses...
            </span>
            <button type="button"
                    wire:click="runBackup(true)"
                    wire:loading.attr="disabled"
                    class="btn btn-xs btn-primary mr-1">
                <i class="fas fa-database mr-1"></i> Backup Database
            </button>
            <button type="button"
                    wire:click="runBackup(false)"
                    wire:loading.attr="disabled"
                    class="btn btn-xs btn-success mr-1">
                <i class="fas fa-file-archive mr-1"></i> Backup Lengkap
            </button>
            <button type="button"
                    wire:click="runCleanup"
                    wire:loading.attr="disabled"
                    wire:confirm="Jalankan pembersihan backup lama sesuai aturan retensi?"
                    class="btn btn-xs btn-warning">
                <i class="fas fa-broom mr-1"></i> Bersihkan Lama
            </button>
        </x-slot>

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 small text-muted">
            <div>
                <i class="fas fa-folder-open mr-1"></i>
                Folder target: <code>{{ $diskName }}://{{ $backupFolder }}</code>
            </div>
            <div>
                Jadwal otomatis: <code>backup:clean</code> (01:00) &amp; <code>backup:run --only-db</code> (02:00)
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-hover table-bordered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Nama File Backup</th>
                        <th style="width: 130px;" class="text-right">Ukuran</th>
                        <th style="width: 190px;">Waktu Dibuat</th>
                        <th style="width: 160px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($files as $index => $file)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                <i class="fas fa-file-archive text-primary mr-1"></i>
                                <span class="font-weight-bold">{{ $file['name'] }}</span>
                            </td>
                            <td class="text-right text-nowrap">{{ $file['size_human'] }}</td>
                            <td class="text-nowrap">
                                {{ $file['last_modified']->format('d/m/Y H:i:s') }}
                                <small class="text-muted d-block">{{ $file['last_modified']->diffForHumans() }}</small>
                            </td>
                            <td class="text-center text-nowrap">
                                <button type="button"
                                        wire:click="downloadBackup('{{ $file['path'] }}')"
                                        wire:loading.attr="disabled"
                                        class="btn btn-xs btn-info mr-1"
                                        title="Unduh Backup">
                                    <i class="fas fa-download mr-1"></i> Unduh
                                </button>
                                <button type="button"
                                        wire:click="deleteBackup('{{ $file['path'] }}')"
                                        wire:loading.attr="disabled"
                                        wire:confirm="Yakin ingin menghapus file backup {{ $file['name'] }}?"
                                        class="btn btn-xs btn-danger"
                                        title="Hapus Backup">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada arsip backup tersimpan. Klik <strong>Backup Database</strong> untuk membuat backup pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-adminlte-card>
</div>

@push('js')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('backup-toast', ({ message, type }) => {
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
