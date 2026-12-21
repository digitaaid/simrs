<div class="row">
    <div class="col-md-12">
        <x-flash-message />

        {{-- Modal Form Tambah / Edit Obat --}}
        @if ($form)
            <x-modal size="xl" title="{{ $obat ? 'Edit Data Obat: ' . $obat->nama : 'Tambah Master Obat Baru' }}"
                icon="fas fa-pills" theme="primary" closeAction="closeForm">
                <form wire:submit.prevent="store">
                    <input hidden wire:model="id" name="id">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-primary mb-2"><i class="fas fa-info-circle"></i> Informasi Dasar & Satuan</h6>
                            <x-adminlte-input wire:model="nama" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="nama" label="Nama Obat *"
                                placeholder="Nama generik / dagang + kekuatan" />
                            <x-adminlte-select wire:model="jenisobat" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="jenisobat"
                                label="Jenis Obat *">
                                <option value="Obat">Obat</option>
                                <option value="Obat Kronis">Obat Kronis</option>
                                <option value="Obat Kemoterapi">Obat Kemoterapi</option>
                                <option value="Penunjang Kemoterapi">Penunjang Kemoterapi</option>
                                <option value="BMHP">BMHP</option>
                                <option value="Alkes">Alkes</option>
                            </x-adminlte-select>
                            <x-adminlte-input wire:model="kemasan" list="kemasanlist" name="kemasan" label="Kemasan"
                                fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                                igroup-size="sm" placeholder="cth: BOX / BOTOL / STRIP" />
                            <datalist id="kemasanlist">
                                @foreach ($satuans as $satuanItem)
                                    <option value="{{ $satuanItem }}"></option>
                                @endforeach
                            </datalist>
                            <x-adminlte-input wire:model.live.debounce.300ms="konversi_satuan" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                name="konversi_satuan" label="Isi Satuan/Kemasan *" type="number" min="1" />
                            <x-adminlte-input wire:model="satuan" list="satuanlist" name="satuan" label="Satuan Terkecil"
                                fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                                igroup-size="sm" placeholder="cth: TAB / KAP / AMP / BTL" />
                            <datalist id="satuanlist">
                                @foreach ($satuans as $satuanItem)
                                    <option value="{{ $satuanItem }}"></option>
                                @endforeach
                            </datalist>
                            <x-adminlte-input wire:model="stok_minimum" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                name="stok_minimum" type="number" min="0" label="Stok Minimum" />
                            <x-adminlte-input wire:model="zat_aktif" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="zat_aktif"
                                label="Zat Aktif" placeholder="cth: Paracetamol" />
                            <x-adminlte-input wire:model="kekuatan" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="kekuatan" label="Kekuatan"
                                placeholder="cth: 500 mg" />
                        </div>

                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-primary mb-2"><i class="fas fa-tags"></i> Harga & Identitas Produk</h6>
                            <x-adminlte-input wire:model.live.debounce.300ms="harga_beli" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                name="harga_beli" type="number" min="0" label="Harga Beli/Kemasan *" />
                            @php
                                $ppnLabel = rtrim(rtrim(number_format((float) (is_numeric($ppn) ? $ppn : 0), 2, '.', ''), '0'), '.');
                                $marginLabel = rtrim(rtrim(number_format((float) (is_numeric($margin) ? $margin : 0), 2, '.', ''), '0'), '.');
                                $ppnText = $is_double_ppn ? "2x PPN {$ppnLabel}%" : "PPN {$ppnLabel}%";
                            @endphp
                            <div class="form-group row">
                                <label class="text-left col-4 col-form-label col-form-label-sm">PPN &amp; Margin (%)</label>
                                <div class="col-8">
                                    <div class="row">
                                        <div class="col-6 pr-1">
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">PPN</span>
                                                </div>
                                                <input type="number" step="0.01" min="0" max="100"
                                                    wire:model.live.debounce.300ms="ppn" name="ppn"
                                                    class="form-control @error('ppn') is-invalid @enderror"
                                                    placeholder="11">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                            @error('ppn')
                                                <small class="text-danger d-block">{{ $message }}</small>
                                            @enderror
                                            <div class="custom-control custom-checkbox mt-1">
                                                <input type="checkbox" class="custom-control-input" id="is_double_ppn"
                                                    wire:model.live="is_double_ppn">
                                                <label class="custom-control-label small font-weight-normal" for="is_double_ppn">
                                                    2 kali PPN ({{ $ppnLabel }}% + {{ $ppnLabel }}%)
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-6 pl-1">
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Margin</span>
                                                </div>
                                                <input type="number" step="0.01" min="0" max="1000"
                                                    wire:model.live.debounce.300ms="margin" name="margin"
                                                    class="form-control @error('margin') is-invalid @enderror"
                                                    placeholder="30">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                            @error('margin')
                                                <small class="text-danger d-block">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-4"></div>
                                <div class="col-8">
                                    <div class="p-2 rounded bg-light border text-xs">
                                        <div class="d-flex justify-content-between">
                                            <span>Hrg Beli + {{ $ppnText }}:</span>
                                            <b>{{ money(floatval($hargabelippn), 'IDR') }}</b>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Hrg Beli Satuan:</span>
                                            <b>{{ money(floatval($hargabelisatuan), 'IDR') }}</b>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Hrg Beli Satuan + PPN:</span>
                                            <b>{{ money(floatval($hargabelisatuanppn), 'IDR') }}</b>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Satuan + Margin {{ $marginLabel }}%:</span>
                                            <b>{{ money(floatval($hargabelimargin), 'IDR') }}</b>
                                        </div>
                                        <div class="d-flex justify-content-between text-primary border-top pt-1 mt-1">
                                            <span>Rekomendasi Hrg Jual ({{ $ppnText }}):</span>
                                            <b>{{ money(floatval($hargajualppn), 'IDR') }}</b>
                                        </div>
                                        @if ($hargajualppn > 0)
                                            <button type="button" wire:click="terapkanHargaJualRekomendasi"
                                                class="btn btn-outline-primary btn-xs mt-1">
                                                <i class="fas fa-magic"></i> Pakai Harga Rekomendasi
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <x-adminlte-input wire:model="harga_jual" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                name="harga_jual" type="number" min="0" label="Harga Jual Satuan *" />
                            <div class="row mb-2" style="margin-top: -8px;">
                                <div class="col-4"></div>
                                <div class="col-8">
                                    <small class="text-muted">Harga jual satuan ini yang otomatis masuk ke inputan resep farmasi &amp; nota.</small>
                                </div>
                            </div>
                            <x-adminlte-input wire:model="harga_bpjs" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                name="harga_bpjs" type="number" min="0" label="Harga BPJS (e-Katalog)" />
                            <x-adminlte-input wire:model="merk" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="merk" label="Merek / Pabrik" />
                            <x-adminlte-input wire:model="distributor" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                name="distributor" label="Distributor / PBF" />
                            <x-adminlte-input wire:model="bpom" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="bpom" label="No. Izin Edar BPOM" />
                            <x-adminlte-input wire:model="barcode" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                name="barcode" label="Barcode / SKU" />
                        </div>
                    </div>

                    <hr class="my-2">
                    <h6 class="font-weight-bold text-info mb-2"><i class="fas fa-capsules"></i> Mapping SatuSehat (Kamus Farmasi &amp; Alat Kesehatan / KFA)</h6>
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <x-adminlte-input name="kfaSearchQuery" label="Cari Obat KFA (API Terminologi)"
                                fgroup-class="row mb-1" label-class="text-left col-md-2 col-4" igroup-class="col-md-10 col-8"
                                igroup-size="sm" wire:model.live.debounce.600ms="kfaSearchQuery"
                                wire:keydown.enter.prevent="cariKfaTerminologi"
                                placeholder="Ketik min. 3 huruf nama obat / produk KFA...">
                                <x-slot name="appendSlot">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        wire:click="cariKfaTerminologi" wire:loading.attr="disabled"
                                        wire:target="cariKfaTerminologi,kfaSearchQuery">
                                        <span wire:loading.remove wire:target="cariKfaTerminologi,kfaSearchQuery">
                                            <i class="fas fa-search"></i> Cari
                                        </span>
                                        <span wire:loading wire:target="cariKfaTerminologi,kfaSearchQuery">
                                            <span class="spinner-border spinner-border-sm" role="status"></span> Mencari...
                                        </span>
                                    </button>
                                </x-slot>
                                @if ($kode_kfa)
                                    <x-slot name="bottomSlot">
                                        <div class="mt-1 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                            <div class="small">
                                                <span class="badge badge-success mr-1">KFA Terpilih</span>
                                                <code>{{ $kode_kfa }}</code> - <strong>{{ $nama_kfa ?: '-' }}</strong>
                                            </div>
                                            <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                                wire:click="hapusKfaTerminologi" title="Hapus pilihan KFA">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </x-slot>
                                @else
                                    <x-slot name="bottomSlot">
                                        <small class="form-text text-muted">Bridging API Terminologi KFA — klik hasil pada tabel di bawah untuk mengisi Kode &amp; Nama KFA otomatis.</small>
                                    </x-slot>
                                @endif
                            </x-adminlte-input>

                            @if ($kfaSearchError)
                                <div class="alert alert-warning py-1 px-2 mt-1 mb-2 small">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> {{ $kfaSearchError }}
                                </div>
                            @endif

                            @if (!empty($kfaSearchResults))
                                <div class="table-responsive mt-1 mb-2 border rounded" style="max-height: 180px; overflow-y: auto;">
                                    <table class="table table-xs table-sm table-hover mb-0 small">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Kode KFA</th>
                                                <th>Nama / Display Name</th>
                                                <th>Golongan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kfaSearchResults as $row)
                                                @php
                                                    $obatCode = (string) ($row['code'] ?? '');
                                                    $obatName = (string) ($row['term'] ?? '');
                                                    $obatSub = (string) ($row['term_id'] ?? '');
                                                    $dfCode = (string) ($row['dosage_form_code'] ?? '');
                                                    $dfName = (string) ($row['dosage_form_name'] ?? '');
                                                @endphp
                                                <tr @if ($obatCode !== '') style="cursor: pointer;" wire:click="pilihKfaTerminologi({{ \Illuminate\Support\Js::from($obatCode) }}, {{ \Illuminate\Support\Js::from($obatName) }}, {{ \Illuminate\Support\Js::from($dfCode) }}, {{ \Illuminate\Support\Js::from($dfName) }})" @endif>
                                                    <td><code>{{ $obatCode ?: '-' }}</code></td>
                                                    <td>
                                                        <strong>{{ $obatName ?: '-' }}</strong>
                                                        @if ($obatSub !== '')
                                                            <br><span class="text-muted">{{ $obatSub }}</span>
                                                        @endif
                                                    </td>
                                                    <td><span class="badge badge-info">{{ $row['tag'] ?? 'KFA' }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-input wire:model="kode_kfa" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="kode_kfa" label="Kode KFA Produk"
                                placeholder="cth: 93012760" />
                            <x-adminlte-input wire:model="nama_kfa" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="nama_kfa" label="Nama KFA Produk"
                                placeholder="Nama produk sesuai kamus KFA" />
                            <x-adminlte-input wire:model="kode_kfa_zat_aktif" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="kode_kfa_zat_aktif" label="Kode KFA Zat Aktif"
                                placeholder="cth: 91000595" />
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="text-left col-4 col-form-label col-form-label-sm">Bentuk Sediaan</label>
                                <div class="col-8">
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" wire:model="bentuk_sediaan_kode" placeholder="Kode (BS034)">
                                        <input type="text" class="form-control" wire:model="bentuk_sediaan_nama" placeholder="Nama (Tablet / Injeksi)">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="text-left col-4 col-form-label col-form-label-sm">Rute Pemberian</label>
                                <div class="col-8">
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" wire:model="rute_kode" placeholder="Kode (O / IV)">
                                        <input type="text" class="form-control" wire:model="rute_nama" placeholder="Nama (Oral / Intravena)">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="text-left col-4 col-form-label col-form-label-sm">Strength (UCUM)</label>
                                <div class="col-8">
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" wire:model="dosis_numerator_nilai" placeholder="500">
                                        <input type="text" class="form-control" wire:model="dosis_numerator_satuan" placeholder="mg / [IU]">
                                        <div class="input-group-prepend"><span class="input-group-text">/</span></div>
                                        <input type="text" class="form-control" wire:model="dosis_denominator_nilai" placeholder="1">
                                        <input type="text" class="form-control" wire:model="dosis_denominator_satuan" placeholder="TAB / mL">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <x-slot name="footerSlot">
                    <x-adminlte-button label="Simpan Obat" class="btn-sm" icon="fas fa-save" wire:click="store"
                        wire:loading.attr="disabled" wire:target="store" theme="success" />
                    <x-adminlte-button wire:click="closeForm" class="btn-sm" label="Tutup" theme="secondary"
                        icon="fas fa-times" />
                    @if ($obat)
                        <x-adminlte-button label="{{ $obat->status ? 'Non-Aktifkan' : 'Aktifkan Kembali' }}"
                            class="btn-sm" icon="fas {{ $obat->status ? 'fa-ban' : 'fa-check' }}"
                            wire:click="nonaktif({{ $obat->id }})"
                            wire:confirm="Apakah anda ingin mengubah status aktif obat {{ $obat->nama }}?"
                            theme="{{ $obat->status ? 'danger' : 'info' }}" />
                    @endif
                </x-slot>
            </x-modal>
        @endif

        {{-- Modal Import Excel --}}
        @if ($formImport)
            <x-modal size="lg" title="Import Data Master Obat (Excel)" icon="fas fa-file-import" theme="dark"
                closeAction="openFormImport">
                <x-adminlte-input-file wire:model="fileObatImport" name="fileObatImport"
                    placeholder="{{ $fileObatImport ? $fileObatImport->getClientOriginalName() : 'Pilih File Obat (.xlsx)' }}"
                    igroup-size="sm" label="File Import (.xlsx)" />
                <small class="text-muted">
                    Gunakan file hasil <b>Export</b> sebagai template agar struktur kolom (termasuk Kode KFA SatuSehat) sesuai.
                </small>
                <x-slot name="footerSlot">
                    <x-adminlte-button class="btn-sm" wire:click="import" wire:loading.attr="disabled"
                        wire:target="import,fileObatImport" icon="fas fa-upload" theme="success" label="Proses Import"
                        wire:confirm="Apakah anda yakin akan mengimport data obat dari file ini?" />
                    <x-adminlte-button theme="secondary" wire:click="openFormImport" class="btn-sm" icon="fas fa-times"
                        label="Tutup" />
                </x-slot>
            </x-modal>
        @endif

        {{-- Widget Ringkasan Inventori (SQL Aggregated & Lazy) --}}
        @livewire('farmasi.hitung-stok-obat', ['lazy' => true])

        {{-- Tabel Data Obat --}}
        <x-adminlte-card title="Master Data Obat & Mapping KFA SatuSehat" theme="secondary" icon="fas fa-pills">
            {{-- Toolbar Aksi & Filter --}}
            <div class="row mb-2 align-items-center">
                <div class="col-md-5 mb-2 mb-md-0">
                    <x-adminlte-button wire:click="openForm" class="btn-sm" label="Tambah Obat" theme="success"
                        icon="fas fa-plus" />
                    <x-adminlte-button wire:click="export" wire:loading.attr="disabled" wire:target="export"
                        wire:confirm="Apakah anda yakin akan mendownload semua data obat ke Excel?" class="btn-sm"
                        label="Export" theme="primary" icon="fas fa-file-export" />
                    <x-adminlte-button wire:click="openFormImport" class="btn-sm" label="Import" theme="info"
                        icon="fas fa-file-import" />
                    @if ($search || $filter || $filterJenis || $filterStatus !== '1' || $filterKfa)
                        <x-adminlte-button wire:click="resetFilters" class="btn-sm" label="Reset Filter"
                            theme="outline-danger" icon="fas fa-undo" />
                    @endif
                </div>
                <div class="col-md-7">
                    <div class="row">
                        <div class="col-md-3 col-6 mb-1 mb-md-0">
                            <select wire:model.live="filter" class="form-control form-control-sm" title="Filter Stok">
                                <option value="">Semua Stok</option>
                                <option value="minimum">Stok &lt; Minimum</option>
                                <option value="minus">Stok Minus (&lt; 0)</option>
                                <option value="near_ed">Dekat ED / Expired</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-6 mb-1 mb-md-0">
                            <select wire:model.live="filterJenis" class="form-control form-control-sm" title="Filter Jenis">
                                <option value="">Semua Jenis</option>
                                <option value="Obat">Obat</option>
                                <option value="Obat Kronis">Obat Kronis</option>
                                <option value="Obat Kemoterapi">Obat Kemoterapi</option>
                                <option value="Penunjang Kemoterapi">Penunjang Kemoterapi</option>
                                <option value="BMHP">BMHP</option>
                                <option value="Alkes">Alkes</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-6 mb-1 mb-md-0">
                            <select wire:model.live="filterKfa" class="form-control form-control-sm" title="Filter KFA SatuSehat">
                                <option value="">Semua KFA</option>
                                <option value="mapped">Sudah Mapping KFA</option>
                                <option value="unmapped">Belum Mapping KFA</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-6">
                            <select wire:model.live="filterStatus" class="form-control form-control-sm" title="Filter Status">
                                <option value="1">Aktif (Default)</option>
                                <option value="0">Nonaktif</option>
                                <option value="">Semua Status</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-2 align-items-center">
                <div class="col-md-2 col-4">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Tampil</span>
                        </div>
                        <select wire:model.live="perPage" class="form-control form-control-sm">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-5 col-8 text-muted text-xs">
                    Menampilkan <b>{{ $obats->firstItem() ?? 0 }}</b> - <b>{{ $obats->lastItem() ?? 0 }}</b>
                    dari total <b>{{ $obats->total() }}</b> data obat
                    <span wire:loading class="ml-2 text-primary">
                        <i class="fas fa-spinner fa-spin"></i> Memuat...
                    </span>
                </div>
                <div class="col-md-5 mt-2 mt-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" wire:model.live.debounce.400ms="search" class="form-control"
                            placeholder="Cari Nama, Kode KFA, Zat Aktif, Merek, Barcode, BPOM...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-2">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th role="button" wire:click="sort('nama')">
                                Nama Obat
                                @if ($sortBy === 'nama')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th role="button" wire:click="sort('kode_kfa')">
                                Kode KFA
                                @if ($sortBy === 'kode_kfa')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th role="button" class="text-right" wire:click="sort('real_stok')">
                                Stok
                                @if ($sortBy === 'real_stok')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th role="button" class="text-right" wire:click="sort('stok_minimum')">
                                Min
                                @if ($sortBy === 'stok_minimum')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th role="button" class="text-right" wire:click="sort('harga_beli')">
                                Hrg Beli/Kms
                                @if ($sortBy === 'harga_beli')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th>Satuan/Kemasan</th>
                            <th role="button" class="text-right" wire:click="sort('harga_jual')">
                                Hrg Jual
                                @if ($sortBy === 'harga_jual')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th role="button" class="text-right" wire:click="sort('harga_bpjs')">
                                Hrg BPJS
                                @if ($sortBy === 'harga_bpjs')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th>Action</th>
                            <th role="button" wire:click="sort('jenisobat')">Jenis</th>
                            <th role="button" wire:click="sort('status')">Status</th>
                            <th>Merek</th>
                            <th>Distributor</th>
                            <th>BPOM</th>
                            <th>Barcode</th>
                            <th>PIC</th>
                            <th role="button" wire:click="sort('updated_at')">Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($obats as $item)
                            @php
                                $realStok = (int) ($item->computed_real_stok ?? $item->real_stok);
                                $minStok = (int) ($item->stok_minimum ?? 0);
                                $stokBadge = $realStok < 0
                                    ? 'badge-danger'
                                    : ($realStok < $minStok ? 'badge-warning' : 'badge-success');
                            @endphp
                            <tr wire:key="obat-row-{{ $item->id }}">
                                <td>{{ $loop->index + $obats->firstItem() }}</td>
                                <td>
                                    <b>{{ $item->nama }}</b>
                                    @if ($item->zat_aktif)
                                        <br><small class="text-muted">{{ $item->zat_aktif }} {{ $item->kekuatan }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->kode_kfa)
                                        <span class="badge badge-info" title="{{ $item->nama_kfa }}">{{ $item->kode_kfa }}</span>
                                    @else
                                        <span class="badge badge-light text-muted">Belum KFA</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <span class="badge {{ $stokBadge }}">{{ number_format($realStok, 0, ',', '.') }}</span>
                                </td>
                                <td class="text-right">{{ $minStok }}</td>
                                <td class="text-right">
                                    {{ is_numeric($item->harga_beli) ? money(floatval($item->harga_beli), 'IDR') : '-' }}
                                </td>
                                <td>{{ $item->konversi_satuan }} {{ $item->satuan }} / {{ $item->kemasan }}</td>
                                <td class="text-right">
                                    {{ is_numeric($item->harga_jual) ? money(floatval($item->harga_jual), 'IDR') : '-' }}
                                </td>
                                <td class="text-right">
                                    {{ is_numeric($item->harga_bpjs) ? money(floatval($item->harga_bpjs), 'IDR') : '-' }}
                                </td>
                                <td>
                                    @canany(['farmasi', 'apotek'])
                                        <x-adminlte-button wire:click="edit({{ $item->id }})" class="btn-xs"
                                            label="Edit" theme="warning" icon="fas fa-edit" />
                                    @endcanany
                                    <a href="{{ route('stokobat.index') }}?kode={{ $item->id }}">
                                        <x-adminlte-button class="btn-xs" label="Stok" theme="primary"
                                            icon="fas fa-box" />
                                    </a>
                                    @if ($realStok < 0)
                                        <a href="{{ route('stok.opname') }}?obat_id={{ $item->id }}">
                                            <x-adminlte-button class="btn-xs" label="Opname" theme="danger"
                                                icon="fas fa-balance-scale" title="Sesuaikan stok minus via Stok Opname" />
                                        </a>
                                    @endif
                                </td>
                                <td>{{ $item->jenisobat }}</td>
                                <td>
                                    @if ($item->status)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>{{ $item->merk ?: '-' }}</td>
                                <td>{{ $item->distributor ?: '-' }}</td>
                                <td>{{ $item->bpom ?: '-' }}</td>
                                <td>{{ $item->barcode ?: '-' }}</td>
                                <td>{{ $item->pic ?: '-' }}</td>
                                <td>{{ $item->updated_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="18" class="text-center text-muted py-3">
                                    Tidak ada data obat yang sesuai dengan pencarian/filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-2">
                {{ $obats->links() }}
            </div>
        </x-adminlte-card>
    </div>
</div>
