<div class="flex-grow-1 d-flex flex-column">
    <x-anjungan-header />

    <div class="row flex-grow-1">
        <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="kiosk-panel">
                <div class="kiosk-panel-header">
                    <span><i class="fas fa-ticket-alt mr-2"></i>Pilih Layanan Karcis Antrian</span>
                    <span class="badge badge-light px-2 py-1" style="font-size: 0.78rem; color: var(--ks-green-dark);">SENTUH UNTUK MEMILIH</span>
                </div>
                <div class="kiosk-panel-body d-flex flex-column justify-content-center">
                    <a wire:navigate href="{{ route('anjunganantrian.mandiri') }}" class="kiosk-action-btn kiosk-action-mandiri withLoad">
                        <div class="kiosk-action-icon">
                            <i class="fas fa-id-card-alt"></i>
                        </div>
                        <div>
                            <h2 class="kiosk-action-title">ANJUNGAN MANDIRI</h2>
                            <p class="kiosk-action-desc">Pendaftaran mandiri dengan NIK / Nomor Kartu BPJS &amp; Rujukan</p>
                        </div>
                        <div class="kiosk-action-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>

                    <a wire:navigate href="{{ route('anjunganantrian.bpjs') }}" class="kiosk-action-btn kiosk-action-bpjs withLoad">
                        <div class="kiosk-action-icon">
                            <i class="fas fa-notes-medical"></i>
                        </div>
                        <div>
                            <h2 class="kiosk-action-title">PASIEN BPJS (JKN)</h2>
                            <p class="kiosk-action-desc">Ambil nomor antrian pendaftaran pasien peserta BPJS Kesehatan</p>
                        </div>
                        <div class="kiosk-action-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>

                    <a wire:navigate href="{{ route('anjunganantrian.umum') }}?jenispasien=NON-JKN" class="kiosk-action-btn kiosk-action-umum withLoad mb-0">
                        <div class="kiosk-action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <h2 class="kiosk-action-title">PASIEN UMUM (NON-JKN)</h2>
                            <p class="kiosk-action-desc">Ambil nomor antrian pendaftaran pasien umum / asuransi non-BPJS</p>
                        </div>
                        <div class="kiosk-action-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </div>
                <div class="kiosk-panel-footer">
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <a href="{{ route('anjunganantrian.index') }}" class="btn btn-anjungan-primary kiosk-util-btn withLoad">
                            <i class="fas fa-sync-alt mr-1"></i> Reload
                        </a>
                        <a href="{{ route('anjunganantrian.bpjs') }}" class="btn btn-anjungan-outline kiosk-util-btn withLoad">
                            <i class="fas fa-users mr-1"></i> Antrian BPJS
                        </a>
                        <a href="{{ route('anjunganantrian.test') }}" class="btn btn-outline-secondary kiosk-util-btn">
                            <i class="fas fa-print mr-1"></i> Test Printer
                        </a>
                    </div>
                    <span class="text-muted small">Butuh bantuan? Hubungi petugas di meja informasi.</span>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <x-anjungan-info />
        </div>
    </div>
</div>
