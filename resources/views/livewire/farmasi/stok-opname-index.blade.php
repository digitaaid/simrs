@section('plugins.Select2', true)

<div class="row">
    <div class="col-md-12">
        <x-flash-message />
        @livewire('farmasi.hitung-stok-obat', ['lazy' => true])

        @if ($form)
            <x-adminlte-card title="Formulir Stok Opname & Penyesuaian Persediaan Farmasi" theme="primary" icon="fas fa-clipboard-check">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm font-weight-bold">Pilih Obat *</label>
                            <div class="col-8">
                                <div wire:ignore class="position-relative" x-ref="obatSelectWrapper"
                                    x-data="{
                                        initSelect() {
                                            if (typeof $ === 'undefined' || !$.fn.select2) {
                                                setTimeout(() => this.initSelect(), 100);
                                                return;
                                            }
                                            const $el = $(this.$refs.obatSelect);
                                            if ($el.hasClass('select2-hidden-accessible')) return;
                                            $el.select2({
                                                theme: 'bootstrap4',
                                                width: '100%',
                                                placeholder: '-- Pilih Obat --',
                                                allowClear: true,
                                                dropdownParent: $(this.$refs.obatSelectWrapper)
                                            });
                                            const initialVal = @js((string) $obat_id);
                                            if (initialVal) {
                                                $el.val(initialVal).trigger('change.select2');
                                            }
                                            $el.off('change.stokOpnameObat').on('change.stokOpnameObat', (e) => {
                                                $wire.set('obat_id', e.target.value || '');
                                            });
                                        }
                                    }"
                                    x-init="$nextTick(() => initSelect())">
                                    <select x-ref="obatSelect" name="obat_id" class="form-control form-control-sm">
                                        <option value="">-- Pilih Obat --</option>
                                        @foreach ($obats as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->nama }} (Stok Sistem: {{ $item->real_stok }} {{ $item->satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('obat_id')
                                    <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <x-adminlte-select wire:model.live="depo" name="depo" label="Depo / Lokasi Stok"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                            <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                            <option value="GUDANG FARMASI">GUDANG FARMASI</option>
                            <option value="DEPO IGD">DEPO IGD</option>
                            <option value="DEPO RAWAT INAP">DEPO RAWAT INAP</option>
                        </x-adminlte-select>
                        <x-adminlte-input wire:model="tgl_opname" type="date" name="tgl_opname" label="Tanggal Opname *"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                        @if ($batches->isNotEmpty())
                            <x-adminlte-select wire:model.live="selected_batch_id" name="selected_batch_id" label="Pilih Batch (Opsional)"
                                fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                                <option value="">-- Batch Baru / Otomatis FEFO --</option>
                                @foreach ($batches as $batch)
                                    <option value="{{ $batch->id }}">
                                        {{ $batch->no_batch ?: $batch->kode }} (Sisa: {{ $batch->sisa_stok }}{{ $batch->tgl_expire ? ', ED: ' . $batch->tgl_expire : '' }})
                                    </option>
                                @endforeach
                            </x-adminlte-select>
                        @endif
                        <x-adminlte-input wire:model="no_batch" name="no_batch" label="No. Batch / Lot"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                            placeholder="Contoh: BATCH-2026A" />
                        <x-adminlte-input wire:model="tgl_expire" type="date" name="tgl_expire" label="Tgl Kedaluwarsa (ED)"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-input wire:model.live="stok_sistem" type="number" name="stok_sistem"
                            label="Stok Sistem ({{ $satuan ?: 'Satuan' }}) *"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                        <x-adminlte-input wire:model.live="stok_fisik" type="number" min="0" name="stok_fisik"
                            label="Stok Fisik Riil *"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                        <x-adminlte-input wire:model="selisih" type="number" name="selisih"
                            label="Selisih (Fisik - Sistem)"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" readonly />
                        <x-adminlte-select wire:model="alasan" name="alasan" label="Alasan Penyesuaian *"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                            <option value="Penyesuaian Stok Fisik Rutin">Penyesuaian Stok Fisik Rutin</option>
                            <option value="Stok Awal / Migrasi">Stok Awal / Migrasi</option>
                            <option value="Obat Rusak / Pecah">Obat Rusak / Pecah</option>
                            <option value="Obat Kedaluwarsa (Expired)">Obat Kedaluwarsa (Expired)</option>
                            <option value="Koreksi Salah Input">Koreksi Salah Input</option>
                        </x-adminlte-select>
                        <x-adminlte-input wire:model="keterangan" name="keterangan" label="Keterangan Tambahan"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                            placeholder="Catatan berita acara stok opname..." />
                    </div>
                </div>
                <x-slot name="footerSlot">
                    <x-adminlte-button label="Simpan & Sesuaikan Stok" class="btn-sm" icon="fas fa-save"
                        wire:click="simpan" wire:loading.attr="disabled"
                        wire:confirm="Apakah anda yakin akan menyimpan hasil Stok Opname ini? Stok sistem akan langsung disesuaikan."
                        theme="success" />
                    <x-adminlte-button wire:click="tambah" class="btn-sm" label="Batal" theme="danger"
                        icon="fas fa-times" />
                </x-slot>
            </x-adminlte-card>
        @endif

        <x-adminlte-card title="Riwayat Stok Opname & Penyesuaian Persediaan Farmasi" theme="secondary" icon="fas fa-boxes">
            <div class="row mb-2">
                <div class="col-md-6">
                    <x-adminlte-button wire:click="tambah" class="btn-sm mb-1" label="Input Stok Opname Baru"
                        theme="success" icon="fas fa-plus" />
                    <x-adminlte-button wire:click="normalisasiStokMinus" wire:loading.attr="disabled"
                        wire:confirm="Normalisasi SEMUA obat yang stoknya minus menjadi 0 melalui catatan Stok Opname? (Stok fisik selanjutnya bisa diinput via Stok Masuk / Opname)"
                        class="btn-sm mb-1" label="Normalisasi Stok Minus ke 0" theme="warning"
                        icon="fas fa-balance-scale" />
                    <a href="{{ route('stokobat.index') }}">
                        <x-adminlte-button class="btn-sm mb-1" label="Stok &amp; Kartu Stok" theme="info"
                            icon="fas fa-boxes" />
                    </a>
                </div>
                <div class="col-md-2">
                    <x-adminlte-select wire:model.live="filterDepo" name="filterDepo" igroup-size="sm">
                        <option value="">-- Semua Depo --</option>
                        <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                        <option value="GUDANG FARMASI">GUDANG FARMASI</option>
                        <option value="DEPO IGD">DEPO IGD</option>
                        <option value="DEPO RAWAT INAP">DEPO RAWAT INAP</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.400ms="search" name="search"
                        placeholder="Cari Nama Obat / Kode Opname / Batch / Alasan..." igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-search"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Kode Opname</th>
                            <th>Tgl Opname</th>
                            <th>Depo</th>
                            <th>Nama Obat</th>
                            <th>Batch / ED</th>
                            <th class="text-right">Stok Sistem</th>
                            <th class="text-right">Stok Fisik</th>
                            <th class="text-right">Selisih</th>
                            <th class="text-right">Nilai Selisih</th>
                            <th>Alasan</th>
                            <th>Petugas</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($opnames as $opn)
                            <tr>
                                <td>{{ $loop->index + $opnames->firstItem() }}</td>
                                <td><b>{{ $opn->kode }}</b></td>
                                <td>{{ $opn->tgl_opname }}</td>
                                <td><span class="badge badge-info">{{ $opn->depo }}</span></td>
                                <td>{{ $opn->nama_obat }}</td>
                                <td>
                                    {{ $opn->no_batch ?: '-' }}
                                    @if ($opn->tgl_expire)
                                        <br><small class="text-muted">ED: {{ $opn->tgl_expire }}</small>
                                    @endif
                                </td>
                                <td class="text-right">{{ $opn->stok_sistem }} {{ $opn->satuan }}</td>
                                <td class="text-right"><b>{{ $opn->stok_fisik }} {{ $opn->satuan }}</b></td>
                                <td class="text-right">
                                    <span class="badge {{ $opn->selisih > 0 ? 'badge-success' : ($opn->selisih < 0 ? 'badge-danger' : 'badge-secondary') }}">
                                        {{ $opn->selisih > 0 ? '+' . $opn->selisih : $opn->selisih }} {{ $opn->satuan }}
                                    </span>
                                </td>
                                <td class="text-right">{{ money((float) $opn->nilai_selisih, 'IDR') }}</td>
                                <td>
                                    {{ $opn->alasan }}
                                    @if ($opn->keterangan)
                                        <br><small class="text-muted">{{ $opn->keterangan }}</small>
                                    @endif
                                </td>
                                <td>{{ $opn->pic }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('stokobat.index') }}?kode={{ $opn->obat_id }}" title="Lihat Kartu Stok &amp; Batch Obat">
                                        <x-adminlte-button class="btn-xs" theme="info" icon="fas fa-book-medical" />
                                    </a>
                                    <x-adminlte-button wire:click="hapus({{ $opn->id }})"
                                        wire:confirm="Apakah anda yakin ingin membatalkan Stok Opname {{ $opn->kode }}? Penyesuaian stok akan dikembalikan."
                                        class="btn-xs" theme="danger" icon="fas fa-trash" title="Batalkan Opname" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center text-muted">Belum ada catatan Stok Opname.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $opnames->links() }}
        </x-adminlte-card>
    </div>
</div>
