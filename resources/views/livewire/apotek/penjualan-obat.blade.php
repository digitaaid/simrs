<div class="row">
    <div class="col-md-12">
        <x-flash-message />
    </div>

    {{-- Ringkasan Penjualan Harian --}}
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ $summary['order'] }}" text="1. Order Baru" theme="warning"
                    icon="fas fa-shopping-basket" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ $summary['racik'] }}" text="2. Peracikan" theme="primary"
                    icon="fas fa-mortar-pestle" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ $summary['selesai'] }}" text="3. Selesai Diserahkan" theme="success"
                    icon="fas fa-check-circle" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ money($summary['omzet'], 'IDR') }}" text="Total Penjualan Hari Ini"
                    theme="info" icon="fas fa-cash-register" />
            </div>
        </div>
    </div>

    {{-- Modal Form Penjualan Obat / Resep Luar --}}
    @if ($form)
        <x-modal size="xl" title="{{ $kode ? 'Edit Penjualan Obat: ' . $kode : 'Transaksi Penjualan Obat (Resep Luar / Pembelian Bebas OTC)' }}"
            icon="fas fa-pills" theme="primary" closeAction="openformEdit">
            <div class="row">
                <div class="col-md-4">
                    <h6 class="font-weight-bold text-primary"><i class="fas fa-user"></i> Identitas Pembeli / Pasien</h6>
                    <x-adminlte-select wire:model.live="tipe_penjualan" name="tipe_penjualan" label="Jenis Transaksi"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                        <option value="Resep Luar">Resep Luar (Tanpa Sistem)</option>
                        <option value="Pembelian Bebas (OTC)">Pembelian Bebas (OTC)</option>
                    </x-adminlte-select>
                    @if ($tipe_penjualan === 'Resep Luar')
                        <x-adminlte-input wire:model="dokter_luar" name="dokter_luar" label="Dokter / Asal Resep"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                            placeholder="Nama Dokter / Klinik Asal Resep" />
                    @endif
                    <x-adminlte-input wire:model="kode" name="kode" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Kode Transaksi"
                        placeholder="Otomatis" readonly />
                    <x-adminlte-input wire:model="norm" name="norm" label="No RM (Opsional)" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        placeholder="Kosongkan jika umum">
                        <x-slot name="appendSlot">
                            <button type="button" class="btn btn-primary btn-xs" wire:click="cariNoRM"
                                wire:loading.attr="disabled">
                                <i class="fas fa-search"></i>
                            </button>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input wire:model="nama" name="nama" label="Nama Pembeli" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        placeholder="Nama Pasien / Pembeli" />
                    <x-adminlte-input wire:model="nohp" name="nohp" label="No HP" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        placeholder="08..." />
                    <x-adminlte-select wire:model="apoteker_id" name="apoteker_id" label="Apoteker"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                        <option value="">-- Petugas Login --</option>
                        @foreach ($apotekers as $apt)
                            <option value="{{ $apt->id }}">{{ $apt->nama }}</option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-input wire:model="penerima_obat" name="penerima_obat" label="Penerima Obat"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        placeholder="Pasien / Keluarga" />
                    <x-adminlte-input wire:model="catatan_pio" name="catatan_pio" label="Catatan PIO"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        placeholder="Edukasi penggunaan obat" />
                </div>

                <div class="col-md-8">
                    <h6 class="font-weight-bold text-primary">
                        <i class="fas fa-capsules"></i> Daftar Obat Keluar (Otomatis Cek Stok Real & Batch FEFO)
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover mb-2">
                            <thead class="bg-light">
                                <tr>
                                    <th>
                                        <x-adminlte-button theme="success" icon="fas fa-plus" class="btn-xs"
                                            title="Tambah Obat" wire:click="addObat" />
                                    </th>
                                    <th>Nama Obat (Stok)</th>
                                    <th style="width: 75px;">Qty</th>
                                    <th style="width: 100px;">Harga</th>
                                    <th style="width: 65px;">Disc%</th>
                                    <th>Aturan Pakai</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $grandTotal = 0; @endphp
                                @foreach ($resepObat as $index => $row)
                                    @php
                                        $hargaRow = (float) ($row['harga'] ?: 0);
                                        $qtyRow = (int) ($row['jumlahobat'] ?: 0);
                                        $discRow = (float) ($row['diskon'] ?: 0);
                                        $grossRow = $hargaRow * $qtyRow;
                                        $subRow = $grossRow - ($grossRow * $discRow / 100);
                                        $grandTotal += $subRow;
                                    @endphp
                                    <tr wire:key="otc-row-{{ $index }}">
                                        <td>
                                            <x-adminlte-button theme="danger" icon="fas fa-times" class="btn-xs"
                                                wire:click="removeObat({{ $index }})" />
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm"
                                                wire:model="resepObat.{{ $index }}.obat"
                                                wire:keyup.debounce.300ms="cariObat({{ $index }})"
                                                wire:click="cariObat({{ $index }})"
                                                placeholder="Ketik nama / barcode obat...">
                                            @if ($row['stok'] !== null)
                                                <small class="{{ $row['stok'] < $qtyRow ? 'text-danger font-weight-bold' : 'text-success' }}">
                                                    Stok tersedia: {{ $row['stok'] }}
                                                </small>
                                            @endif
                                            @if (!empty($searchingObat[$index]) && !empty($obats))
                                                <x-search-table :isSearching="$searchingObat[$index]" :data="$obats"
                                                    :columns="['ID', 'Nama Obat', 'Satuan', 'Stok', 'KFA', 'Harga']"
                                                    clickEvent="pilihObat" />
                                            @endif
                                            @error('resepObat.' . $index . '.obat')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </td>
                                        <td>
                                            <input type="number" min="1" class="form-control form-control-sm"
                                                wire:model.live.debounce.250ms="resepObat.{{ $index }}.jumlahobat">
                                        </td>
                                        <td>
                                            <input type="number" min="0" class="form-control form-control-sm text-right"
                                                wire:model.live.debounce.250ms="resepObat.{{ $index }}.harga">
                                        </td>
                                        <td>
                                            <input type="number" min="0" max="100" class="form-control form-control-sm text-right"
                                                wire:model.live.debounce.250ms="resepObat.{{ $index }}.diskon">
                                        </td>
                                        <td>
                                            <div class="d-flex mb-1">
                                                <input type="text" class="form-control form-control-sm mr-1"
                                                    wire:model="resepObat.{{ $index }}.frekuensiobat"
                                                    wire:keyup.debounce.300ms="cariFrekuensi({{ $index }})"
                                                    placeholder="Dosis (3x1)">
                                                <input type="text" class="form-control form-control-sm"
                                                    wire:model="resepObat.{{ $index }}.waktuobat"
                                                    wire:keyup.debounce.300ms="cariWaktu({{ $index }})"
                                                    placeholder="Sesudah makan">
                                            </div>
                                            @if (!empty($searchingFrekuensi[$index]) && !empty($frekuensis))
                                                <x-search-table :isSearching="$searchingFrekuensi[$index]" :data="$frekuensis"
                                                    :columns="['Dosis']" clickEvent="pilihFrekuensi" />
                                            @endif
                                            @if (!empty($searchingWaktu[$index]) && !empty($waktus))
                                                <x-search-table :isSearching="$searchingWaktu[$index]" :data="$waktus"
                                                    :columns="['Waktu']" clickEvent="pilihWaktu" />
                                            @endif
                                            <input type="text" class="form-control form-control-sm"
                                                wire:model="resepObat.{{ $index }}.keterangan"
                                                placeholder="Keterangan tambahan (opsional)">
                                        </td>
                                        <td class="text-right text-nowrap align-middle">
                                            <b>{{ money($subRow, 'IDR') }}</b>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-light">
                                    <th colspan="6" class="text-right">Grand Total Pembayaran:</th>
                                    <th class="text-right text-primary" style="font-size: 13px;">
                                        {{ money($grandTotal, 'IDR') }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Kalkulator Pembayaran / Kembalian --}}
                    <div class="row bg-light border rounded p-2 mx-0 mb-2 align-items-center">
                        <div class="col-md-5">
                            <label class="mb-0 text-xs">Uang Bayar (Rp):</label>
                            <input type="number" min="0" wire:model.live.debounce.250ms="uang_bayar"
                                class="form-control form-control-sm" placeholder="Masukkan nominal bayar">
                        </div>
                        <div class="col-md-7 text-right">
                            @php $kembalian = ((float) ($uang_bayar ?: 0)) - $grandTotal; @endphp
                            <div class="text-xs text-muted">Kembalian:</div>
                            <h5 class="mb-0 {{ $kembalian < 0 ? 'text-danger' : 'text-success' }}">
                                {{ $uang_bayar > 0 ? money(max(0, $kembalian), 'IDR') : '-' }}
                            </h5>
                        </div>
                    </div>

                    {{-- Telaah Resep Ringkas (khusus Resep Luar) --}}
                    @if ($tipe_penjualan === 'Resep Luar')
                        <div class="border rounded p-2 bg-light">
                            <strong class="text-xs text-primary d-block mb-1">
                                <i class="fas fa-clipboard-check"></i> Ceklis Telaah Resep Luar (Administrasi, Farmasetik, Klinis)
                            </strong>
                            <div class="row text-xs">
                                <div class="col-md-4">
                                    @foreach ($telaahSchema['administrasi'] as $key => $label)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input"
                                                id="otc_adm_{{ $key }}"
                                                wire:model="pengkajian.administrasi.{{ $key }}">
                                            <label class="custom-control-label" for="otc_adm_{{ $key }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-md-4">
                                    @foreach ($telaahSchema['farmasetik'] as $key => $label)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input"
                                                id="otc_far_{{ $key }}"
                                                wire:model="pengkajian.farmasetik.{{ $key }}">
                                            <label class="custom-control-label" for="otc_far_{{ $key }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-md-4">
                                    @foreach ($telaahSchema['klinis'] as $key => $label)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input"
                                                id="otc_kli_{{ $key }}"
                                                wire:model="pengkajian.klinis.{{ $key }}">
                                            <label class="custom-control-label" for="otc_kli_{{ $key }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="simpanResep(true)" wire:loading.attr="disabled"
                    wire:confirm="Simpan transaksi penjualan obat & langsung tandai selesai diserahkan (stok otomatis terpotong)?"
                    class="btn-sm" label="Simpan & Serahkan (Selesai)" theme="success" icon="fas fa-check-double" />
                <x-adminlte-button wire:click="simpanResep(false)" wire:loading.attr="disabled"
                    class="btn-sm" label="Simpan sebagai Order" theme="primary" icon="fas fa-save" />
                <x-adminlte-button wire:click="openformEdit" class="btn-sm" label="Tutup" theme="secondary"
                    icon="fas fa-times" />
            </x-slot>
        </x-modal>
    @endif

    {{-- Daftar Transaksi Penjualan Obat --}}
    <div class="col-md-12">
        <x-adminlte-card title="Data Penjualan Obat Apotek (Resep Luar & Pembelian Bebas)" theme="secondary" icon="fas fa-cash-register">
            <div class="row mb-2 align-items-center">
                <div class="col-md-3 col-6 mb-1 mb-md-0">
                    <x-adminlte-button wire:click="tambah" class="btn-sm" label="Tambah Penjualan / Resep Luar"
                        theme="success" icon="fas fa-plus" />
                </div>
                <div class="col-md-2 col-6 mb-1 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                        <input type="date" wire:model.live="tanggal" class="form-control">
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-1 mb-md-0">
                    <select wire:model.live="filterStatus" class="form-control form-control-sm">
                        <option value="">Semua Status</option>
                        <option value="1">1. Order</option>
                        <option value="2">2. Peracikan</option>
                        <option value="3">3. Selesai</option>
                    </select>
                </div>
                <div class="col-md-5 col-6">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" wire:model.live.debounce.400ms="search" class="form-control"
                            placeholder="Cari Kode / Nama Pembeli / No RM / Dokter Luar...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-2">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Waktu</th>
                            <th>Tipe</th>
                            <th>No RM</th>
                            <th>Pembeli / Pasien</th>
                            <th>Dokter / Sumber</th>
                            <th>Item</th>
                            <th>Status</th>
                            <th>Action</th>
                            <th>Cetak</th>
                            <th class="text-right">Total (Rp)</th>
                            <th>Apoteker / PIC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reseps as $resep)
                            <tr wire:key="otc-list-{{ $resep->id }}">
                                <td>{{ $loop->index + $reseps->firstItem() }}</td>
                                <td><b>{{ $resep->kode }}</b></td>
                                <td>{{ $resep->waktu }}</td>
                                <td>
                                    <span class="badge {{ str_contains((string) $resep->namaunit, 'OTC') ? 'badge-info' : 'badge-primary' }}">
                                        {{ $resep->namaunit }}
                                    </span>
                                </td>
                                <td>{{ $resep->norm }}</td>
                                <td><b>{{ $resep->nama }}</b></td>
                                <td>{{ $resep->namadokter ?: '-' }}</td>
                                <td><span class="badge badge-secondary">{{ $resep->resepfarmasidetails_count }} item</span></td>
                                <td>
                                    @if ($resep->status == 1)
                                        <span class="badge badge-warning">1. Order</span>
                                    @elseif ($resep->status == 2)
                                        <span class="badge badge-primary">2. Peracikan</span>
                                    @else
                                        <span class="badge badge-success">3. Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($resep->status == 1)
                                        <x-adminlte-button wire:click="terimaResep({{ $resep->id }})" class="btn-xs"
                                            label="Racik" theme="primary" icon="fas fa-mortar-pestle" />
                                    @endif
                                    @if ($resep->status == 2)
                                        <x-adminlte-button wire:click="selesai({{ $resep->id }})" class="btn-xs"
                                            label="Serahkan" theme="success" icon="fas fa-check" />
                                    @endif
                                    <x-adminlte-button wire:click="edit({{ $resep->id }})" class="btn-xs"
                                        title="Edit Transaksi" theme="warning" icon="fas fa-edit" />
                                    <x-adminlte-button wire:click="hapus({{ $resep->id }})"
                                        wire:confirm="Batalkan transaksi {{ $resep->kode }}? Stok obat akan otomatis dikembalikan."
                                        class="btn-xs" title="Batalkan & Kembalikan Stok" theme="danger" icon="fas fa-trash" />
                                </td>
                                <td>
                                    <a target="_blank" href="{{ route('print.etiket') }}?kode={{ $resep->kode }}">
                                        <x-adminlte-button class="btn-xs" theme="success" icon="fas fa-tag"
                                            title="Cetak Etiket Obat" label="E" />
                                    </a>
                                    <a href="{{ route('print.penjualanobat', $resep->kode) }}" target="_blank">
                                        <x-adminlte-button class="btn-xs" theme="primary" title="Cetak Resep & Telaah"
                                            icon="fas fa-file-prescription" label="R" />
                                    </a>
                                    <a href="{{ route('print.notapenjualanobat', $resep->kode) }}" target="_blank">
                                        <x-adminlte-button class="btn-xs" title="Cetak Nota Pembayaran" theme="warning"
                                            icon="fas fa-file-invoice-dollar" label="Nota" />
                                    </a>
                                </td>
                                <td class="text-right">
                                    <b>{{ money((float) ($resep->total_biaya_obat ?? 0), 'IDR') }}</b>
                                </td>
                                <td>{{ $resep->nama_apoteker ?: $resep->pic }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center text-muted py-3">
                                    Belum ada transaksi penjualan obat / resep luar pada tanggal {{ $tanggal }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-2">
                {{ $reseps->links() }}
            </div>
        </x-adminlte-card>
    </div>
</div>
