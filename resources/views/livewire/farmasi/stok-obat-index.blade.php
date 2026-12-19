@section('plugins.Select2', true)

<div class="row">
    <div class="col-md-12">
        <x-flash-message />

        {{-- Pemilih Obat (Agar bisa diakses langsung dari menu sidebar maupun dari Data Obat) --}}
        <x-adminlte-card title="Pilih Obat (Stok Masuk &amp; Kartu Stok)" theme="secondary" icon="fas fa-boxes"
            class="mb-3">
            <div class="row align-items-center">
                <div class="col-md-8">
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
                                    placeholder: '-- Pilih / Cari Nama Obat --',
                                    allowClear: true,
                                    dropdownParent: $(this.$refs.obatSelectWrapper)
                                });
                                const initialVal = @js((string) $obat_id);
                                if (initialVal) {
                                    $el.val(initialVal).trigger('change.select2');
                                }
                                $el.off('change.stokObatSelect').on('change.stokObatSelect', (e) => {
                                    $wire.set('obat_id', e.target.value || '');
                                });
                                this.$watch('$wire.obat_id', (val) => {
                                    const nextVal = val ? String(val) : '';
                                    if (($el.val() || '') !== nextVal) {
                                        $el.val(nextVal).trigger('change.select2');
                                    }
                                });
                            }
                        }"
                        x-init="$nextTick(() => initSelect())">
                        <select x-ref="obatSelect" name="obat_id" class="form-control form-control-sm">
                            <option value="">-- Pilih / Cari Nama Obat --</option>
                            @foreach ($obats as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nama }} (Stok: {{ number_format((int) ($item->stok_aktual ?? 0), 0, ',', '.') }} {{ $item->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4 mt-2 mt-md-0 text-md-right">
                    <a href="{{ route('obat.index') }}">
                        <x-adminlte-button class="btn-sm mb-1" label="Data Obat" theme="secondary"
                            icon="fas fa-pills" />
                    </a>
                    <a href="{{ $obat ? route('stok.opname') . '?obat_id=' . $obat->id : route('stok.opname') }}">
                        <x-adminlte-button class="btn-sm mb-1" label="Stok Opname" theme="info"
                            icon="fas fa-clipboard-check" />
                    </a>
                    @if ($obat)
                        <x-adminlte-button wire:click="tambah" class="btn-sm mb-1" label="Tambah Obat Masuk"
                            theme="success" icon="fas fa-plus" />
                    @endif
                </div>
            </div>
        </x-adminlte-card>
    </div>

    @if ($obat)
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ number_format((int) $obat->stok_aktual, 0, ',', '.') }} {{ $obat->satuan }}"
                    text="Saldo Stok Aktual (Kartu Stok)" theme="{{ $obat->stok_aktual < 0 ? 'danger' : 'success' }}"
                    icon="fas fa-pills" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ number_format((int) $stoks->where('jenis_transaksi', '!=', 'OPNAME')->sum('jumlah_satuan'), 0, ',', '.') }}"
                    text="Total Obat Masuk (Histori)" theme="info" icon="fas fa-arrow-circle-down" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ number_format((int) $totalPemakaianJumlah, 0, ',', '.') }}"
                    text="Total Pemakaian Resep" theme="warning" icon="fas fa-arrow-circle-up" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ $kartuStoks->count() }}"
                    text="Catatan Mutasi Kartu Stok" theme="primary" icon="fas fa-clipboard-list" />
            </div>
        </div>
    </div>

    {{-- Form Input Stok Masuk --}}
    <div class="col-md-12" id="formstok">
        @if ($form)
            <x-adminlte-card title="Stok Obat Masuk (Otomatis Catat Kartu Stok)" theme="primary">
                <div class="row">
                    <div class="col-md-6">
                        <input type="hidden" wire:model="id" name="id">
                        <input type="hidden" wire:model="obat_id" name="obat_id">
                        <x-adminlte-input wire:model="kode" fgroup-class="row" label-class="text-right col-4"
                            igroup-class="col-8" igroup-size="sm" name="kode" label="Kode Stok Obat" readonly />
                        <x-adminlte-input wire:model="nama_obat" fgroup-class="row" label-class="text-right col-4"
                            igroup-class="col-8" igroup-size="sm" name="nama_obat" label="Nama Obat" readonly />
                        <x-adminlte-input wire:model="harga_beli" fgroup-class="row" label-class="text-right col-4"
                            igroup-class="col-8" igroup-size="sm" name="harga_beli" label="Harga Beli/Kemasan" />
                        <x-adminlte-input wire:model="pajak_ppn" fgroup-class="row" label-class="text-right col-4"
                            igroup-class="col-8" igroup-size="sm" name="pajak_ppn" label="Pajak PPN (%)" />
                        <x-adminlte-input wire:model="diskon_beli" fgroup-class="row" label-class="text-right col-4"
                            igroup-class="col-8" igroup-size="sm" name="diskon_beli" label="Diskon Pembelian (%)" />
                        <x-adminlte-input wire:model="tgl_input" type="date" fgroup-class="row"
                            label-class="text-right col-4" igroup-class="col-8" igroup-size="sm" name="tgl_input"
                            label="Tanggal Input" />
                        <x-adminlte-input wire:model="tgl_expire" type="date" fgroup-class="row"
                            label-class="text-right col-4" igroup-class="col-8" igroup-size="sm" name="tgl_expire"
                            label="Tanggal Expired" />
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-input wire:model="no_batch" fgroup-class="row"
                            label-class="text-right col-4" igroup-class="col-8" igroup-size="sm"
                            name="no_batch" label="No. Batch / Lot" placeholder="Contoh: BATCH-2026A" />
                        <x-adminlte-select wire:model="depo" name="depo" label="Depo / Lokasi"
                            fgroup-class="row" label-class="text-right col-4" igroup-class="col-8" igroup-size="sm">
                            <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                            <option value="GUDANG FARMASI">GUDANG FARMASI</option>
                            <option value="DEPO IGD">DEPO IGD</option>
                            <option value="DEPO RAWAT INAP">DEPO RAWAT INAP</option>
                        </x-adminlte-select>
                        <x-adminlte-input wire:model="jumlah_satuan" type="number" min="1" fgroup-class="row"
                            label-class="text-right col-4" igroup-class="col-8" igroup-size="sm"
                            name="jumlah_satuan" label="Jumlah Satuan *" />
                    </div>
                </div>
                <x-slot name="footerSlot">
                    <x-adminlte-button class="btn-sm" wire:click="store" wire:loading.attr="disabled" icon="fas fa-save"
                        theme="success" label="Simpan Stok Masuk"
                        wire:confirm="Apakah anda yakin akan menyimpan stok masuk obat ini?" />
                    <x-adminlte-button theme="secondary" wire:click="tambah" class="btn-sm" icon="fas fa-times"
                        label="Tutup" />
                </x-slot>
            </x-adminlte-card>
        @endif
    </div>

    {{-- Modal Form Retur Obat (Retur Pasien & Retur ke Supplier) --}}
    @if ($formRetur)
        <x-modal size="lg" title="Retur Obat: {{ $obat->nama }}" icon="fas fa-undo-alt" theme="warning"
            closeAction="openFormRetur">
            <div class="row">
                <div class="col-md-12">
                    <x-adminlte-select wire:model.live="retur_jenis" name="retur_jenis" label="Jenis Retur *"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                        <option value="RETUR_PASIEN">Retur dari Pasien (Obat Kembali ke Apotek)</option>
                        <option value="RETUR_SUPPLIER">Retur ke Supplier / PBF (Obat Keluar dari Apotek)</option>
                    </x-adminlte-select>
                    <x-adminlte-select wire:model="retur_stok_obat_id" name="retur_stok_obat_id" label="Batch / Lot (Opsional)"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                        <option value="">-- Otomatis (FEFO) --</option>
                        @foreach ($stoks as $b)
                            <option value="{{ $b->id }}">
                                {{ $b->no_batch ?: $b->kode }} | ED: {{ $b->tgl_expire ?: '-' }} | Sisa Batch: {{ $b->sisa_stok }}
                            </option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-input wire:model="retur_jumlah" type="number" min="1" name="retur_jumlah"
                        label="Jumlah Retur ({{ $obat->satuan }}) *" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" />
                    @if ($retur_jenis === 'RETUR_PASIEN')
                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm">Kondisi Fisik Obat</label>
                            <div class="col-8 pt-1">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="returLayakPakai"
                                        wire:model="retur_layak_pakai">
                                    <label class="custom-control-label" for="returLayakPakai">
                                        <b>Layak Pakai (Masih Segel &amp; Belum ED)</b> — Centang untuk menambah stok kembali (+).
                                        Matikan jika obat rusak/terbuka (hanya dicatat audit tanpa menambah stok jual).
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endif
                    <x-adminlte-input wire:model="retur_referensi_kode" name="retur_referensi_kode"
                        label="No. Resep / No. Faktur" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" placeholder="Contoh: kode resep atau nomor faktur PBF" />
                    <x-adminlte-input wire:model="retur_alasan" name="retur_alasan" label="Alasan Retur *"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        placeholder="Contoh: Pasien batal terapi / Obat mendekati ED / Kemasan rusak" />
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="simpanRetur" wire:loading.attr="disabled" class="btn-sm"
                    label="Proses Retur & Catat Kartu Stok" theme="warning" icon="fas fa-check"
                    wire:confirm="Proses retur obat ini ke Kartu Stok secara atomik?" />
                <x-adminlte-button wire:click="openFormRetur" class="btn-sm" label="Batal" theme="secondary"
                    icon="fas fa-times" />
            </x-slot>
        </x-modal>
    @endif

    {{-- KARTU STOK KRONOLOGIS (RUNNING BALANCE LEDGER) --}}
    <div class="col-md-12">
        <x-adminlte-card title="Kartu Stok Kronologis (Running Balance) — {{ $obat->nama }}" theme="primary"
            icon="fas fa-book-medical">
            <div class="row mb-2 align-items-center">
                <div class="col-md-8">
                    <a href="{{ route('obat.index') }}">
                        <x-adminlte-button class="btn-sm mb-1" label="Kembali ke Data Obat" theme="secondary"
                            icon="fas fa-arrow-left" />
                    </a>
                    <x-adminlte-button wire:click="tambah" class="btn-sm mb-1" label="Tambah Obat Masuk"
                        theme="success" icon="fas fa-plus" />
                    <x-adminlte-button wire:click="openFormRetur" class="btn-sm mb-1" label="Retur Obat (Pasien / Supplier)"
                        theme="warning" icon="fas fa-undo-alt" />
                    <a href="{{ route('stok.opname') }}?obat_id={{ $obat->id }}">
                        <x-adminlte-button class="btn-sm mb-1" label="Stok Opname" theme="info"
                            icon="fas fa-clipboard-check" />
                    </a>
                </div>
                <div class="col-md-4">
                    <select wire:model.live="filterMutasi" class="form-control form-control-sm">
                        <option value="">-- Semua Jenis Mutasi --</option>
                        <option value="MASUK">MASUK (Pembelian / PO)</option>
                        <option value="KELUAR">KELUAR (Resep / Penjualan)</option>
                        <option value="RETUR_PASIEN">RETUR PASIEN (+)</option>
                        <option value="RETUR_SUPPLIER">RETUR SUPPLIER (-)</option>
                        <option value="OPNAME">STOK OPNAME</option>
                        <option value="KOREKSI">KOREKSI / BATAL</option>
                        <option value="SALDO_AWAL">SALDO AWAL</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Tanggal &amp; Jam</th>
                            <th>Jenis Mutasi</th>
                            <th>Referensi</th>
                            <th>Depo</th>
                            <th>Batch / ED</th>
                            <th class="text-right">Stok Awal</th>
                            <th class="text-right">Masuk (+)</th>
                            <th class="text-right">Keluar (-)</th>
                            <th class="text-right">Stok Akhir</th>
                            <th>Keterangan</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kartuStoks as $ks)
                            @php
                                $mutasiBadge = match ($ks->jenis_mutasi) {
                                    'MASUK', 'RETUR_PASIEN' => 'badge-success',
                                    'KELUAR', 'RETUR_SUPPLIER' => 'badge-danger',
                                    'OPNAME' => 'badge-info',
                                    'KOREKSI' => 'badge-warning',
                                    default => 'badge-secondary',
                                };
                            @endphp
                            <tr wire:key="ks-{{ $ks->id }}">
                                <td>{{ $ks->tgl_transaksi }}</td>
                                <td><span class="badge {{ $mutasiBadge }}">{{ $ks->jenis_mutasi }}</span></td>
                                <td><b>{{ $ks->referensi_kode ?: '-' }}</b></td>
                                <td>{{ $ks->depo }}</td>
                                <td>
                                    {{ $ks->no_batch ?: '-' }}
                                    @if ($ks->tgl_expire)
                                        <br><small class="text-muted">ED: {{ $ks->tgl_expire }}</small>
                                    @endif
                                </td>
                                <td class="text-right">{{ number_format((int) $ks->stok_awal, 0, ',', '.') }}</td>
                                <td class="text-right text-success font-weight-bold">
                                    {{ $ks->masuk > 0 ? '+' . number_format((int) $ks->masuk, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-right text-danger font-weight-bold">
                                    {{ $ks->keluar > 0 ? '-' . number_format((int) $ks->keluar, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-right font-weight-bold">
                                    {{ number_format((int) $ks->stok_akhir, 0, ',', '.') }}
                                </td>
                                <td class="text-wrap" style="max-width: 260px;">{{ $ks->keterangan ?: '-' }}</td>
                                <td>{{ $ks->pic ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-3">Belum ada mutasi pada Kartu Stok obat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>

    {{-- Informasi Batch / Obat Masuk --}}
    <div class="col-md-12">
        <x-adminlte-card title="Daftar Batch &amp; Obat Masuk (FEFO)" theme="secondary" collapsible="collapsed">
            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Kode / Batch</th>
                            <th>Depo</th>
                            <th>Tgl Input</th>
                            <th>Tgl Expire</th>
                            <th>Harga/Kemasan</th>
                            <th>Jml Masuk</th>
                            <th>Sisa Batch</th>
                            <th>Harga Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stoks as $stok)
                            <tr>
                                <td>
                                    <b>{{ $stok->kode }}</b>
                                    @if ($stok->jenis_transaksi === 'OPNAME')
                                        <span class="badge badge-info ml-1">OPNAME</span>
                                    @endif
                                    @if ($stok->no_batch)
                                        <br><small class="text-muted">{{ $stok->no_batch }}</small>
                                    @endif
                                </td>
                                <td>{{ $stok->depo ?: 'FARMASI UTAMA' }}</td>
                                <td>{{ $stok->tgl_input }}</td>
                                <td>{{ $stok->tgl_expire ?: '-' }}</td>
                                <td class="text-right">{{ money((float) $stok->harga_beli, 'IDR') }}</td>
                                <td class="text-right">{{ $stok->jumlah_satuan }}</td>
                                <td class="text-right">
                                    <span class="badge {{ $stok->sisa_stok > 0 ? 'badge-success' : 'badge-secondary' }}">
                                        {{ $stok->sisa_stok }}
                                    </span>
                                </td>
                                <td class="text-right">{{ money((float) $stok->total_harga, 'IDR') }}</td>
                                <td>
                                    @if ($stok->jenis_transaksi === 'OPNAME')
                                        <a href="{{ route('stok.opname') }}?obat_id={{ $obat->id }}" title="Kelola di Stok Opname">
                                            <x-adminlte-button class="btn-xs" label="Opname" theme="info" icon="fas fa-clipboard-check" />
                                        </a>
                                    @else
                                        <a href="#formstok">
                                            <x-adminlte-button wire:click="edit({{ $stok->id }})" class="btn-xs"
                                                theme="warning" icon="fas fa-edit" />
                                        </a>
                                        <x-adminlte-button wire:click="hapus({{ $stok->id }})" class="btn-xs"
                                            wire:confirm="Apakah anda yakin akan menghapus catatan obat masuk {{ $stok->kode }}? Kartu stok akan otomatis dikoreksi."
                                            theme="danger" icon="fas fa-trash" />
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>

    {{-- Riwayat Stok Opname Obat --}}
    <div class="col-md-12">
        <x-adminlte-card title="Riwayat Stok Opname ({{ $stokOpnames->count() }} Terakhir)" theme="info" collapsible="collapsed" icon="fas fa-clipboard-check">
            <div class="mb-2 text-right">
                <a href="{{ route('stok.opname') }}?obat_id={{ $obat->id }}">
                    <x-adminlte-button class="btn-xs" label="Input / Kelola Stok Opname" theme="info" icon="fas fa-external-link-alt" />
                </a>
            </div>
            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Kode Opname</th>
                            <th>Tgl Opname</th>
                            <th>Depo</th>
                            <th>Batch / ED</th>
                            <th class="text-right">Stok Sistem</th>
                            <th class="text-right">Stok Fisik</th>
                            <th class="text-right">Selisih</th>
                            <th>Alasan</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stokOpnames as $opn)
                            <tr>
                                <td><b>{{ $opn->kode }}</b></td>
                                <td>{{ $opn->tgl_opname }}</td>
                                <td><span class="badge badge-info">{{ $opn->depo }}</span></td>
                                <td>{{ $opn->no_batch ?: '-' }} {{ $opn->tgl_expire ? '(' . $opn->tgl_expire . ')' : '' }}</td>
                                <td class="text-right">{{ number_format((int) $opn->stok_sistem, 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold">{{ number_format((int) $opn->stok_fisik, 0, ',', '.') }}</td>
                                <td class="text-right">
                                    <span class="badge {{ $opn->selisih > 0 ? 'badge-success' : ($opn->selisih < 0 ? 'badge-danger' : 'badge-secondary') }}">
                                        {{ $opn->selisih > 0 ? '+' . $opn->selisih : $opn->selisih }}
                                    </span>
                                </td>
                                <td>{{ $opn->alasan }}</td>
                                <td>{{ $opn->pic ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-2">Belum ada riwayat Stok Opname untuk obat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>

    {{-- Riwayat Pemakaian Resep --}}
    <div class="col-md-12">
        <x-adminlte-card title="Riwayat Pemakaian pada Resep (200 Terakhir)" theme="secondary" collapsible="collapsed">
            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Tgl Waktu</th>
                            <th>Kode Resep</th>
                            <th>Batch / ED</th>
                            <th class="text-right">Harga</th>
                            <th class="text-right">Jumlah</th>
                            <th class="text-right">Subtotal</th>
                            <th>No RM</th>
                            <th>Pasien</th>
                            <th>Unit</th>
                            <th>Apoteker</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($resepfarmasidetails as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->created_at }}</td>
                                <td>{{ $item->koderesep }}</td>
                                <td>{{ $item->no_batch ?: '-' }} {{ $item->tgl_expire ? '(' . $item->tgl_expire . ')' : '' }}</td>
                                <td class="text-right">{{ money((float) ($item->harga ?? 0), 'IDR') }}</td>
                                <td class="text-right">{{ $item->jumlah }}</td>
                                <td class="text-right">{{ money((float) ($item->subtotal ?? 0), 'IDR') }}</td>
                                <td>{{ $item->resep?->norm }}</td>
                                <td>{{ $item->resep?->nama }}</td>
                                <td>{{ $item->resep?->namaunit }}</td>
                                <td>{{ $item->resep?->nama_apoteker ?: $item->resep?->pic }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5">Total Keseluruhan</th>
                            <th class="text-right">{{ number_format((int) $totalPemakaianJumlah, 0, ',', '.') }}</th>
                            <th class="text-right">{{ money((float) $totalPemakaianSubtotal, 'IDR') }}</th>
                            <th colspan="4"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </x-adminlte-card>
    </div>
    @else
        <div class="col-md-12">
            <div class="alert alert-info py-2 mb-3">
                <i class="fas fa-info-circle mr-1"></i>
                Silakan <b>pilih obat</b> pada kolom pencarian di atas untuk menginput stok obat datang, melihat kartu stok, atau mengelola batch/retur obat.
            </div>

            <x-adminlte-card title="Riwayat Stok Obat Masuk Terbaru (50 Terakhir)" theme="secondary" icon="fas fa-history">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered text-nowrap mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Tgl Input</th>
                                <th>Kode / Batch</th>
                                <th>Nama Obat</th>
                                <th>Depo</th>
                                <th class="text-right">Jml Masuk</th>
                                <th class="text-right">Sisa Batch</th>
                                <th>Tgl Expire</th>
                                <th>Petugas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentStoks as $rStok)
                                <tr wire:key="recent-stok-{{ $rStok->id }}">
                                    <td>{{ $rStok->tgl_input }}</td>
                                    <td>
                                        <b>{{ $rStok->kode }}</b>
                                        @if ($rStok->no_batch)
                                            <br><small class="text-muted">{{ $rStok->no_batch }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $rStok->obat?->nama ?? $rStok->nama }}</td>
                                    <td>{{ $rStok->depo ?: 'FARMASI UTAMA' }}</td>
                                    <td class="text-right">{{ number_format((int) $rStok->jumlah_satuan, 0, ',', '.') }} {{ $rStok->obat?->satuan }}</td>
                                    <td class="text-right">
                                        <span class="badge {{ $rStok->sisa_stok > 0 ? 'badge-success' : 'badge-secondary' }}">
                                            {{ number_format((int) $rStok->sisa_stok, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>{{ $rStok->tgl_expire ?: '-' }}</td>
                                    <td>{{ $rStok->pic ?: '-' }}</td>
                                    <td>
                                        <x-adminlte-button wire:click="selectObat({{ (int) $rStok->obat_id }})"
                                            class="btn-xs" label="Pilih / Kelola" theme="primary" icon="fas fa-box-open" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-3">
                                        <i class="fas fa-inbox mr-1"></i> Belum ada riwayat stok obat masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-adminlte-card>
        </div>
    @endif
</div>
