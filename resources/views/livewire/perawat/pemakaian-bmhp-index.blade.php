@section('plugins.Select2', true)

<div class="row">
    <div class="col-md-12">
        <x-flash-message />

        {{-- Form Input Pemakaian BMHP Perawat --}}
        <x-adminlte-card title="Input {{ $this->pageTitle }}" theme="primary" icon="fas fa-syringe">
            <div class="row">
                <div class="col-md-5 mb-2">
                    <label class="small font-weight-bold mb-1">Pasien / Kunjungan *</label>
                    <select wire:model="kunjungan_id" class="form-control form-control-sm">
                        <option value="">-- Pilih Pasien / Kunjungan --</option>
                        @foreach ($kunjungans as $k)
                            <option value="{{ $k->id }}">
                                {{ $k->norm }} - {{ $k->nama }} ({{ $k->units?->nama ?? $k->kode }})
                            </option>
                        @endforeach
                    </select>
                    @error('kunjungan_id')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold mb-1">Item BMHP / Alkes *</label>
                    <select wire:model="obat_id" class="form-control form-control-sm">
                        <option value="">-- Pilih BMHP / Alkes --</option>
                        @foreach ($bmhpItems as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nama }} (Stok: {{ number_format((int) ($item->stok_aktual ?? 0), 0, ',', '.') }} {{ $item->satuan }} | Rp {{ number_format((float) ($item->harga_jual ?? 0), 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('obat_id')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold mb-1">Depo Asal *</label>
                    <select wire:model="depo" class="form-control form-control-sm">
                        <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                        <option value="DEPO IGD">DEPO IGD</option>
                        <option value="DEPO RAWAT INAP">DEPO RAWAT INAP</option>
                        <option value="GUDANG FARMASI">GUDANG FARMASI</option>
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold mb-1">Jumlah *</label>
                    <input type="number" min="1" wire:model="jumlah" class="form-control form-control-sm">
                    @error('jumlah')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-7 mb-2">
                    <label class="small font-weight-bold mb-1">Keterangan (Opsional)</label>
                    <input type="text" wire:model="keterangan" class="form-control form-control-sm"
                        placeholder="Catatan tindakan / penggunaan BMHP...">
                </div>

                <div class="col-md-3 mb-2 d-flex align-items-end">
                    <button type="button" wire:click="simpanBmhp" wire:loading.attr="disabled"
                        class="btn btn-sm btn-success btn-block">
                        <span wire:loading.remove wire:target="simpanBmhp">
                            <i class="fas fa-save mr-1"></i> Simpan &amp; Kirim ke Farmasi
                        </span>
                        <span wire:loading wire:target="simpanBmhp">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </x-adminlte-card>

        {{-- Riwayat Pemakaian BMHP --}}
        <x-adminlte-card title="Riwayat {{ $this->pageTitle }}" theme="secondary" icon="fas fa-list">
            <div class="row mb-2 align-items-center">
                <div class="col-md-3 col-6 mb-1 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                        <input type="date" wire:model.live="tanggal" class="form-control">
                    </div>
                </div>
                <div class="col-md-5 col-6">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" wire:model.live.debounce.400ms="search" class="form-control"
                            placeholder="Cari Nama Pasien / No RM / Item BMHP...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Waktu</th>
                            <th>No RM</th>
                            <th>Pasien</th>
                            <th>Unit</th>
                            <th>Depo</th>
                            <th>Item BMHP</th>
                            <th class="text-right">Jumlah</th>
                            <th class="text-right">Subtotal</th>
                            <th>Status Farmasi</th>
                            <th>Perawat / PIC</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatBmhp as $row)
                            <tr wire:key="bmhp-row-{{ $row->id }}">
                                <td>{{ $loop->iteration + ($riwayatBmhp->firstItem() ?? 1) - 1 }}</td>
                                <td>{{ $row->tgl_input?->format('Y-m-d H:i') ?? $row->created_at }}</td>
                                <td>{{ $row->kunjungan?->norm ?? '-' }}</td>
                                <td><b>{{ $row->kunjungan?->nama ?? '-' }}</b></td>
                                <td>{{ $row->kunjungan?->units?->nama ?? '-' }}</td>
                                <td><span class="badge badge-info">{{ $row->depo ?: 'FARMASI UTAMA' }}</span></td>
                                <td><b>{{ $row->nama }}</b></td>
                                <td class="text-right">{{ number_format((int) $row->jumlah, 0, ',', '.') }}</td>
                                <td class="text-right">{{ money((float) $row->subtotal, 'IDR') }}</td>
                                <td>
                                    @if ($row->bmhp_ditelaah_at)
                                        <span class="badge badge-success" title="Ditelaah oleh {{ $row->bmhp_ditelaah_oleh }}">
                                            <i class="fas fa-check-circle"></i> Ditelaah &amp; Potong Stok
                                        </span>
                                    @else
                                        <span class="badge badge-warning">Menunggu Telaah Farmasi</span>
                                    @endif
                                </td>
                                <td>{{ $row->pelaksana ?: $row->pic }}</td>
                                <td>
                                    <button type="button" wire:click="hapusBmhp({{ $row->id }})"
                                        wire:confirm="Batalkan pemakaian BMHP {{ $row->nama }}?"
                                        wire:loading.attr="disabled"
                                        class="btn btn-xs btn-danger" title="Batalkan Pemakaian BMHP">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted py-3">
                                    <i class="fas fa-inbox mr-1"></i> Belum ada pemakaian BMHP pada tanggal {{ $tanggal }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                {{ $riwayatBmhp->links() }}
            </div>
        </x-adminlte-card>
    </div>
</div>
