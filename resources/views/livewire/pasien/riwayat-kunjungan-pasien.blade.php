<div>
    <x-adminlte-card theme="secondary" title="Riwayat Kunjungan Pasien" icon="fas fa-history">
        <x-slot name="toolsSlot">
            <span wire:loading wire:target="onPilihPasien,statusFilter,gotoPage,nextPage,previousPage"
                class="badge badge-warning mr-1">
                <i class="fas fa-spinner fa-spin mr-1"></i>Memuat...
            </span>
            @if ($norm)
                <span class="badge badge-light">{{ $totalKunjungan }} Kunjungan</span>
            @endif
        </x-slot>

        @if (!$norm)
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle mr-1"></i>
                Pilih pasien terlebih dahulu pada modul <strong>Data Pasien</strong> di atas untuk melihat riwayat
                kunjungan.
            </div>
        @else
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 pb-2 border-bottom"
                style="gap: 8px;">
                <div class="small">
                    <span class="text-muted">Pasien:</span>
                    <strong>{{ $pasien?->nama ?? '-' }}</strong>
                    <span class="text-muted mx-1">|</span>
                    <span class="text-muted">No. RM:</span>
                    <span class="badge badge-primary">{{ $norm }}</span>
                    @if ($pasien?->nomorkartu)
                        <span class="text-muted mx-1">|</span>
                        <span class="text-muted">No. Kartu BPJS:</span>
                        <span class="badge badge-info">{{ $pasien->nomorkartu }}</span>
                    @endif
                </div>
                <div class="d-flex align-items-center" style="gap: 6px;">
                    <label class="small font-weight-bold mb-0 text-nowrap">Status:</label>
                    <select wire:model.live="statusFilter" class="form-control form-control-sm" style="width: 140px;">
                        <option value="">Semua Status</option>
                        <option value="1">Aktif</option>
                        <option value="2">Selesai</option>
                        <option value="99">Batal</option>
                    </select>
                </div>
            </div>

            @if ($kunjungans->isEmpty())
                <div class="alert alert-warning mb-0">
                    <i class="fas fa-inbox mr-1"></i>
                    @if ($statusFilter !== '')
                        Tidak ada riwayat kunjungan dengan filter status yang dipilih.
                    @else
                        Pasien <strong>{{ $pasien?->nama ?? $norm }}</strong> belum memiliki riwayat kunjungan.
                    @endif
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th>Tanggal Masuk / Pulang</th>
                                <th>Kode &amp; Counter</th>
                                <th>Unit / Poli &amp; Dokter</th>
                                <th>Jaminan &amp; Berkas BPJS</th>
                                <th>Diagnosa</th>
                                <th style="width: 85px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kunjungans as $item)
                                <tr>
                                    <td>{{ $loop->index + $kunjungans->firstItem() }}</td>
                                    <td class="text-nowrap">
                                        <div>
                                            <strong>Masuk:</strong>
                                            {{ $item->tgl_masuk ? \Carbon\Carbon::parse($item->tgl_masuk)->format('d/m/Y H:i') : '-' }}
                                        </div>
                                        @if ($item->tgl_pulang)
                                            <div class="text-muted small">
                                                <strong>Pulang:</strong>
                                                {{ \Carbon\Carbon::parse($item->tgl_pulang)->format('d/m/Y H:i') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <div class="font-weight-bold">{{ $item->kode }}</div>
                                        <div class="text-muted small">Kunjungan ke-{{ $item->counter ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $item->units->nama ?? $item->unit ?? '-' }}</div>
                                        <div class="text-muted small">{{ $item->dokters->nama ?? $item->dokter ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge badge-light border">
                                                {{ $item->jaminans->nama ?? $item->jaminan ?? '-' }}
                                            </span>
                                        </div>
                                        @if ($item->sep)
                                            <div class="small mt-1">
                                                <strong>SEP:</strong> {{ $item->sep }}
                                            </div>
                                        @endif
                                        @if ($item->suratKontrol?->noSuratKontrol)
                                            <div class="small text-info">
                                                <strong>Surkon:</strong> {{ $item->suratKontrol->noSuratKontrol }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->asesmenrajal?->diagnosa || $item->asesmenrajal?->icd1)
                                            <div>{{ $item->asesmenrajal?->diagnosa ?? '-' }}</div>
                                            @if ($item->asesmenrajal?->icd1)
                                                <div class="text-muted small">ICD-10: {{ $item->asesmenrajal->icd1 }}</div>
                                            @endif
                                        @elseif ($item->diagnosa_awal)
                                            <div>{{ $item->diagnosa_awal }}</div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @switch((string) $item->status)
                                            @case('1')
                                                <span class="badge badge-warning">Aktif</span>
                                            @break

                                            @case('2')
                                                <span class="badge badge-success">Selesai</span>
                                            @break

                                            @case('99')
                                                <span class="badge badge-danger">Batal</span>
                                            @break

                                            @default
                                                <span class="badge badge-secondary">{{ $item->status }}</span>
                                        @endswitch
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-2">
                    {{ $kunjungans->links() }}
                </div>
            @endif
        @endif
    </x-adminlte-card>
</div>
