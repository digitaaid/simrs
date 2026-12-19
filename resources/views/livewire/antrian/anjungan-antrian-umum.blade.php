<div class="flex-grow-1 d-flex flex-column">
    <x-anjungan-header />

    <div class="row flex-grow-1">
        <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="kiosk-panel">
                <div class="kiosk-panel-header">
                    <span><i class="fas fa-user-plus mr-2"></i>Pasien Umum (Non-JKN)</span>
                    <span class="badge badge-light text-primary px-2 py-1" style="font-size: 0.78rem;">PILIH KATEGORI</span>
                </div>
                <div class="kiosk-panel-body d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <h3 class="font-weight-bold mb-1" style="color: var(--ks-blue-dark);">Apakah Anda Pasien Baru atau Lama?</h3>
                        <p class="text-muted mb-0">Silakan pilih sesuai riwayat kunjungan Anda di klinik kami.</p>
                    </div>

                    <a wire:navigate
                        href="{{ route('anjunganantrian.create') }}?pasienbaru=1&jenispasien=NON-JKN&tanggalperiksa={{ now()->format('Y-m-d') }}"
                        class="kiosk-action-btn kiosk-action-bpjs withLoad">
                        <div class="kiosk-action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <h2 class="kiosk-action-title">PASIEN UMUM BARU</h2>
                            <p class="kiosk-action-desc">Belum pernah berobat / belum memiliki nomor rekam medis</p>
                        </div>
                        <div class="kiosk-action-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>

                    <a wire:navigate
                        href="{{ route('anjunganantrian.create') }}?pasienbaru=0&jenispasien=NON-JKN&tanggalperiksa={{ now()->format('Y-m-d') }}"
                        class="kiosk-action-btn kiosk-action-umum withLoad mb-0">
                        <div class="kiosk-action-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <h2 class="kiosk-action-title">PASIEN UMUM LAMA</h2>
                            <p class="kiosk-action-desc">Sudah pernah berobat / sudah memiliki kartu berobat</p>
                        </div>
                        <div class="kiosk-action-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </div>
                <div class="kiosk-panel-footer">
                    <a wire:navigate href="{{ route('anjunganantrian.index') }}" class="btn btn-danger kiosk-util-btn withLoad">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Menu Utama
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <x-anjungan-info />
        </div>
    </div>
</div>
