<div>
    <x-flash-message />

    <x-adminlte-card title="Laporan Obat Pasien" theme="secondary" icon="fas fa-file-medical-alt">
        <x-slot name="toolsSlot">
            <span wire:loading class="badge badge-warning mr-1">
                <i class="fas fa-spinner fa-spin"></i> Memuat...
            </span>
            <span class="badge badge-light mr-1">
                Total: {{ number_format($reseps->total()) }} resep
            </span>
            @if ($pencarian !== '' || $tanggalSafe !== now()->format('Y-m-d'))
                <button type="button" wire:click="resetFilter" class="btn btn-xs btn-default" title="Reset Filter">
                    <i class="fas fa-undo"></i> Reset
                </button>
            @endif
        </x-slot>

        <div class="row mb-3">
            <div class="col-12 col-md-3 mb-2">
                <label class="small font-weight-bold mb-1">Tanggal Resep</label>
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                    </div>
                    <input type="date" wire:model.live="tanggal" class="form-control form-control-sm"
                        @disabled($hasSearch)>
                </div>
                @if ($hasSearch)
                    <small class="text-muted d-block mt-1">Pencarian aktif menampilkan semua tanggal.</small>
                @endif
            </div>

            <div class="col-12 col-md-7 mb-2">
                <label class="small font-weight-bold mb-1">Pencarian Pasien / No RM / Kode Resep</label>
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="pencarian" class="form-control form-control-sm"
                        placeholder="Ketik minimal 2 huruf: Nama Pasien / No RM / Kode Resep...">
                    @if ($pencarian !== '')
                        <div class="input-group-append">
                            <button type="button" wire:click="$set('pencarian', '')"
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
                        <th>Waktu</th>
                        <th>Kode Resep</th>
                        <th>No RM</th>
                        <th>Pasien</th>
                        <th>Unit / Jaminan</th>
                        <th>Dokter</th>
                        <th>Rincian Obat</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reseps as $index => $item)
                        @php
                            $kunjungan = $item->kunjungan_id ? $kunjungansById->get((int) $item->kunjungan_id) : null;
                            $resepFarmasi = $item->kode ? $resepFarmasiByKode->get($item->kode) : null;

                            $details = collect();
                            if ($item->kode && $farmasiDetailsByKode->has($item->kode)) {
                                $details = $farmasiDetailsByKode->get($item->kode);
                            } elseif ($item->source === 'resep_farmasi' && $farmasiDetailsByResepId->has($item->id)) {
                                $details = $farmasiDetailsByResepId->get($item->id);
                            } elseif ($item->source === 'resep_obat' && $obatDetailsByResepId->has($item->id)) {
                                $details = $obatDetailsByResepId->get($item->id);
                            }

                            $kodeCetak = $item->kode ?: $item->kodebooking;
                            $unitNama = $item->namaunit ?: $kunjungan?->units?->nama ?: '-';
                            $jaminanNama = $kunjungan?->jaminans?->nama ?: '-';
                            $dokterNama = $item->namadokter
                                ?: $kunjungan?->dokters?->nama
                                ?: ($item->dokter ? $dokterByKode->get($item->dokter)?->nama : null)
                                ?: '-';
                            $statusVal = $resepFarmasi?->status ?? $item->status;
                        @endphp
                        <tr wire:key="laporan-obat-pasien-{{ $item->source }}-{{ $item->id }}">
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
                                <div>{{ $unitNama }}</div>
                                <small class="text-muted">{{ $jaminanNama }}</small>
                            </td>
                            <td class="text-nowrap">{{ $dokterNama }}</td>
                            <td>
                                @forelse ($details as $detail)
                                    <div class="mb-1">
                                        <strong>R/ {{ $detail->nama }}</strong>
                                        ({{ $detail->jumlah }})
                                        @if ($detail->frekuensi || $detail->waktu || $detail->keterangan)
                                            - {{ trim(($detail->frekuensi ?? '') . ' ' . ($detail->waktu ?? '') . ' ' . ($detail->keterangan ?? '')) }}
                                        @endif
                                        @if (!empty($detail->status_serah) && $detail->status_serah !== \App\Models\ResepFarmasiDetail::STATUS_DIBERIKAN)
                                            <span class="badge badge-warning">
                                                {{ \App\Models\ResepFarmasiDetail::statusSerahOptions()[$detail->status_serah] ?? $detail->status_serah }}
                                            </span>
                                        @endif
                                    </div>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>
                            <td class="text-center text-nowrap">
                                @if ((int) $statusVal === 1 || strtolower((string) $statusVal) === 'selesai')
                                    <span class="badge badge-success">Selesai</span>
                                @elseif ((int) $statusVal === 0 && $statusVal !== null && $statusVal !== '')
                                    <span class="badge badge-warning">Order</span>
                                @elseif ($statusVal !== null && $statusVal !== '')
                                    <span class="badge badge-info">{{ $statusVal }}</span>
                                @else
                                    <span class="badge badge-secondary">-</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                @if ($kodeCetak)
                                    <a href="{{ route('print.resepfarmasi', $kodeCetak) }}" target="_blank"
                                        class="btn btn-xs btn-warning" title="Cetak Resep">
                                        <i class="fas fa-print"></i> Resep
                                    </a>
                                    <a href="{{ route('print.copy_resep', $kodeCetak) }}" target="_blank"
                                        class="btn btn-xs btn-info" title="Cetak Copy Resep">
                                        <i class="fas fa-copy"></i> Copy
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Tidak ada riwayat pelayanan obat pasien ditemukan.
                                @if ($pencarian !== '')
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
                    Menampilkan {{ $reseps->firstItem() }} - {{ $reseps->lastItem() }} dari {{ number_format($reseps->total()) }} data
                </small>
                <div class="mb-0">
                    {{ $reseps->links() }}
                </div>
            </div>
        @endif
    </x-adminlte-card>
</div>
