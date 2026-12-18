<div>
    <x-flash-message />

    <div class="row">
        <div class="col-lg-3 col-6">
            <div wire:click="$set('filterJenisPasien', '')" style="cursor: pointer;"
                class="{{ $filterJenisPasien === '' ? 'border border-success rounded shadow-sm' : '' }}">
                <x-adminlte-small-box title="{{ number_format($summary['total_resep']) }}"
                    text="Total Resep" theme="success" icon="fas fa-prescription-bottle-alt" />
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div wire:click="setFilterJenisPasien('JKN')" style="cursor: pointer;"
                class="{{ $filterJenisPasien === 'JKN' ? 'border border-primary rounded shadow-sm' : '' }}">
                <x-adminlte-small-box title="{{ number_format($summary['total_bpjs']) }}"
                    text="Pasien BPJS (JKN)" theme="primary" icon="fas fa-id-card" />
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div wire:click="setFilterJenisPasien('NON-JKN')" style="cursor: pointer;"
                class="{{ $filterJenisPasien === 'NON-JKN' ? 'border border-info rounded shadow-sm' : '' }}">
                <x-adminlte-small-box title="{{ number_format($summary['total_non_bpjs']) }}"
                    text="Pasien Non-BPJS / Umum" theme="info" icon="fas fa-users" />
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <x-adminlte-small-box title="{{ number_format($summary['pasien_unik']) }}"
                text="Pasien Unik (No RM)" theme="secondary" icon="fas fa-user-check" />
        </div>
    </div>

    <x-adminlte-card title="Laporan Resep Farmasi" theme="secondary" icon="fas fa-prescription-bottle-alt">
        <x-slot name="toolsSlot">
            <span wire:loading class="badge badge-warning mr-1">
                <i class="fas fa-spinner fa-spin"></i> Memuat...
            </span>
            <span class="badge badge-light mr-1">
                Total: {{ number_format($reseps->total()) }} resep
            </span>
            @if ($search !== '' || $filterJenisPasien !== '' || $tglAwalSafe !== now()->startOfMonth()->format('Y-m-d') || $tglAkhirSafe !== now()->format('Y-m-d'))
                <button type="button" wire:click="resetFilter" class="btn btn-xs btn-default" title="Reset Filter">
                    <i class="fas fa-undo"></i> Reset
                </button>
            @endif
        </x-slot>

        <div class="row mb-3">
            <div class="col-12 col-md-2 mb-2">
                <label class="small font-weight-bold mb-1">Tanggal Awal</label>
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                    </div>
                    <input type="date" wire:model.live="tgl_awal" class="form-control form-control-sm">
                </div>
            </div>

            <div class="col-12 col-md-2 mb-2">
                <label class="small font-weight-bold mb-1">Tanggal Akhir</label>
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                    </div>
                    <input type="date" wire:model.live="tgl_akhir" class="form-control form-control-sm">
                </div>
            </div>

            <div class="col-12 col-md-2 mb-2">
                <label class="small font-weight-bold mb-1">Jenis Pasien</label>
                <select wire:model.live="filterJenisPasien" class="form-control form-control-sm">
                    <option value="">Semua Pasien</option>
                    <option value="JKN">BPJS (JKN)</option>
                    <option value="NON-JKN">Non-BPJS / Umum</option>
                </select>
            </div>

            <div class="col-12 col-md-4 mb-2">
                <label class="small font-weight-bold mb-1">Pencarian</label>
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                        placeholder="Nama Pasien / No RM / Kode Resep / SEP...">
                    @if ($search !== '')
                        <div class="input-group-append">
                            <button type="button" wire:click="$set('search', '')"
                                class="btn btn-outline-secondary btn-sm" title="Hapus pencarian">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-12 col-md-2 mb-2">
                <label class="small font-weight-bold mb-1">Baris</label>
                <select wire:model.live="perPage" class="form-control form-control-sm">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-hover table-bordered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th class="text-center" style="width: 40px;">No</th>
                        <th>Waktu Resep</th>
                        <th>Kode Resep</th>
                        <th>No RM</th>
                        <th>Pasien</th>
                        <th>No Kartu / SEP</th>
                        <th>Jenis Pasien</th>
                        <th>Unit / Dokter</th>
                        <th class="text-center">Status</th>
                        <th>PIC / Apoteker</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reseps as $index => $item)
                        @php
                            $isBpjs = ($item->kunjungan?->jaminan === '00003')
                                || ($item->antrian?->jenispasien === 'JKN');
                            $jaminanNama = $item->kunjungan?->jaminans?->nama
                                ?? ($item->antrian?->jenispasien ?: ($isBpjs ? 'JKN' : 'UMUM'));
                            $noKartu = $item->kunjungan?->nomorkartu ?: ($item->antrian?->nomorkartu ?: '-');
                            $sep = $item->kunjungan?->sep ?: '';
                            $unitNama = $item->namaunit ?: ($item->kunjungan?->units?->nama ?: '-');
                            $dokterNama = $item->namadokter ?: ($item->kunjungan?->dokters?->nama ?: '-');
                            $picNama = $item->apoteker?->nama
                                ?: ($item->antrian?->pic4?->name ?: ($item->pic ?: '-'));
                        @endphp
                        <tr wire:key="laporan-resep-{{ $item->id }}">
                            <td class="text-center text-nowrap">{{ $reseps->firstItem() + $index }}</td>
                            <td class="text-nowrap">
                                {{ $item->waktu ? \Carbon\Carbon::parse($item->waktu)->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="text-nowrap">
                                <code>{{ $item->kode ?: '-' }}</code>
                            </td>
                            <td class="text-nowrap">{{ $item->norm ?: '-' }}</td>
                            <td class="font-weight-bold text-nowrap">{{ $item->nama ?: '-' }}</td>
                            <td class="text-nowrap">
                                <div>{{ $noKartu }}</div>
                                @if ($sep !== '')
                                    <small class="text-muted">SEP: {{ $sep }}</small>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if ($isBpjs)
                                    <span class="badge badge-primary">BPJS (JKN)</span>
                                @else
                                    <span class="badge badge-info">Non-BPJS</span>
                                @endif
                                <div class="small text-muted">{{ $jaminanNama }}</div>
                            </td>
                            <td class="text-nowrap">
                                <div>{{ $unitNama }}</div>
                                <small class="text-muted">{{ $dokterNama }}</small>
                            </td>
                            <td class="text-center text-nowrap">
                                @if ((int) $item->status === 1 || strtolower((string) $item->status) === 'selesai')
                                    <span class="badge badge-success">Selesai</span>
                                @elseif ((int) $item->status === 0 && $item->status !== null && $item->status !== '')
                                    <span class="badge badge-warning">Order</span>
                                @elseif ($item->status !== null && $item->status !== '')
                                    <span class="badge badge-info">{{ $item->status }}</span>
                                @else
                                    <span class="badge badge-secondary">-</span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $picNama }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Tidak ada data resep pada rentang tanggal ini.
                                @if ($search !== '' || $filterJenisPasien !== '')
                                    <div class="mt-2">
                                        <button type="button" wire:click="resetFilter" class="btn btn-xs btn-outline-primary">
                                            <i class="fas fa-undo"></i> Reset Filter
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reseps->hasPages())
            <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                <small class="text-muted">
                    Menampilkan {{ $reseps->firstItem() }} - {{ $reseps->lastItem() }} dari {{ number_format($reseps->total()) }} resep
                </small>
                <div>
                    {{ $reseps->links() }}
                </div>
            </div>
        @endif
    </x-adminlte-card>
</div>
