<div class="flex-grow-1 d-flex flex-column">
    <x-anjungan-header />

    <div class="kiosk-panel flex-grow-1">
        <div class="kiosk-panel-header">
            <span><i class="fas fa-user-md mr-2"></i>Pilih Jadwal Dokter ({{ $jenispasien }})</span>
            <span class="badge badge-light text-success px-2 py-1" style="font-size: 0.78rem;">SENTUH JADWAL UNTUK AMBIL ANTRIAN</span>
        </div>
        <div class="kiosk-panel-body">
            <div class="row">
                @forelse ($jadwals as $item)
                    <div class="col-xl-4 col-md-6 mb-3">
                        @if ($item->libur)
                            <div class="kiosk-jadwal-card is-libur">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge badge-danger px-2 py-1">DOKTER LIBUR</span>
                                    <span class="text-muted small"><i class="far fa-clock mr-1"></i>{{ $item->jampraktek }}</span>
                                </div>
                                <h5 class="font-weight-bold text-danger mb-1">{{ $item->namapoli }}</h5>
                                <div class="text-dark font-weight-semibold">{{ $item->namadokter }}</div>
                            </div>
                        @else
                            <div wire:click="ambilantrian({{ $item->id }})" class="kiosk-jadwal-card withLoad">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge badge-success px-2 py-1">TERSEDIA</span>
                                    <span class="badge badge-info px-2 py-1"><i class="far fa-clock mr-1"></i>{{ $item->jampraktek }}</span>
                                </div>
                                <h5 class="font-weight-bold mb-1" style="color: var(--ks-blue-dark);">{{ $item->namapoli }}</h5>
                                <div class="text-dark font-weight-bold" style="font-size: 1.05rem;">
                                    <i class="fas fa-stethoscope mr-1 text-success"></i>{{ $item->namadokter }}
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning text-center py-4 mb-0">
                            <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>
                            <strong>Tidak ada jadwal dokter tersedia untuk hari ini.</strong>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="kiosk-panel-footer">
            <a wire:navigate href="{{ route('anjunganantrian.index') }}" class="btn btn-danger kiosk-util-btn">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Menu Utama
            </a>
            <div wire:loading class="text-primary font-weight-bold">
                <i class="fas fa-spinner fa-spin mr-1"></i> Memproses antrian...
            </div>
        </div>
    </div>
</div>
