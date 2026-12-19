<div class="row">
    <x-flash-message />
    @if ($form)
        <x-modal size="xl" title="{{ $tindakan ? 'Edit Tindakan Pelayanan' : 'Tambah Tindakan Pelayanan' }}"
            icon="fas fa-clinic-medical" theme="dark">
            <form wire:submit="store" id="formTindakan">
                <input type="hidden" wire:model="id" name="id">
                <div class="row">
                    <div class="col-md-6">
                        <x-adminlte-input wire:model="nama" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nama" label="Nama *" />
                        <x-adminlte-select wire:model="klasifikasi" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="klasifikasi" label="Klasifikasi *">
                            <option value="Akomodasi">Akomodasi</option>
                            <option value="Keperawatan">Keperawatan</option>
                            <option value="Prosedur Non Bedah">Prosedur Non Bedah</option>
                            <option value="Prosedur Bedah">Prosedur Bedah</option>
                            <option value="Konsultasi">Konsultasi</option>
                            <option value="Penunjang">Penunjang</option>
                            <option value="Pelayanan Darah">Pelayanan Darah</option>
                            <option value="Rehabilitasi">Rehabilitasi</option>
                            <option value="Kamar">Kamar</option>
                            <option value="Rawat Intensif">Rawat Intensif</option>
                            <option value="Obat">Obat</option>
                            <option value="Sewa Alat">Sewa Alat</option>
                            <option value="BMHP">BMHP</option>
                            <option value="Alkes">Alkes</option>
                            <option value="Radiologi">Radiologi</option>
                            <option value="Laboratorium">Laboratorium</option>
                            <option value="Tenaga Ahli">Tenaga Ahli</option>
                        </x-adminlte-select>
                        <x-adminlte-select wire:model="jenispasien" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="jenispasien" label="Jenis Pasien *">
                            <option value="SEMUA">SEMUA</option>
                            <option value="JKN">JKN</option>
                            <option value="NON-JKN">NON-JKN</option>
                        </x-adminlte-select>
                        <x-adminlte-input wire:model.live.debounce.300ms="jasa_rs" fgroup-class="row"
                            label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="jasa_rs"
                            type="number" min="0" label="Tarif RS / Faskes" />
                        <x-adminlte-input wire:model.live.debounce.300ms="jasa_pelayanan" fgroup-class="row"
                            label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="jasa_pelayanan"
                            type="number" min="0" label="Tarif Jasa" />
                        <x-adminlte-input wire:model.live.debounce.300ms="jasa_dokter" fgroup-class="row"
                            label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="jasa_dokter"
                            type="number" min="0" label="Tarif Dokter" />
                        <x-adminlte-input wire:model="harga" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="harga" type="number" min="0"
                            label="Total Tarif">
                            <x-slot name="bottomSlot">
                                <small class="text-muted">Otomatis dihitung dari Tarif RS/Faskes + Tarif Jasa + Tarif Dokter.</small>
                            </x-slot>
                        </x-adminlte-input>
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-input wire:model="kode_icd9" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="kode_icd9" label="Kode ICD-9"
                            placeholder="Opsional" />
                        <x-adminlte-input wire:model="nama_icd9" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nama_icd9" label="Nama ICD-9"
                            placeholder="Opsional" />
                        <x-adminlte-input wire:model="kode_snomed" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="kode_snomed" label="Kode SNOMED"
                            placeholder="Opsional" />
                        <x-adminlte-select wire:model="status" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="status" label="Status">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </x-adminlte-select>
                    </div>
                </div>
            </form>
            <x-slot name="footerSlot">
                <button type="button" class="btn btn-success btn-sm" wire:click="store" wire:loading.attr="disabled"
                    wire:target="store">
                    <span wire:loading.remove wire:target="store">
                        <i class="fas fa-save"></i> Simpan
                    </span>
                    <span wire:loading wire:target="store">
                        <i class="fas fa-spinner fa-spin"></i> Menyimpan...
                    </span>
                </button>
                <button type="button" wire:click="closeForm" class="btn btn-danger btn-sm" wire:loading.attr="disabled"
                    wire:target="store">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </x-slot>
        </x-modal>
    @endif
    @if ($formImport)
        <x-modal size="lg" title="Import Data" icon="fas fa-file-import" theme="dark">
            <x-adminlte-input-file wire:model='fileTindakanImport' name="fileTindakanImport"
                placeholder="{{ $fileTindakanImport ? $fileTindakanImport->getClientOriginalName() : 'Pilih File Tindakan (.xlsx)' }}"
                igroup-size="sm" label="File Import" />
            <div wire:loading wire:target="fileTindakanImport" class="text-info small mt-1">
                <i class="fas fa-spinner fa-spin"></i> Mengunggah file...
            </div>
            <x-slot name="footerSlot">
                <button type="button" class="btn btn-success btn-sm mr-auto" wire:click="import"
                    wire:loading.attr="disabled" wire:target="import,fileTindakanImport"
                    wire:confirm="Apakah anda yakin akan mengimport data Tindakan ?">
                    <span wire:loading.remove wire:target="import">
                        <i class="fas fa-save"></i> Import
                    </span>
                    <span wire:loading wire:target="import">
                        <i class="fas fa-spinner fa-spin"></i> Mengimport...
                    </span>
                </button>
                <button type="button" class="btn btn-danger btn-sm" wire:click="openFormImport"
                    wire:loading.attr="disabled" wire:target="import">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </x-slot>
        </x-modal>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Data Tarif Tindakan" theme="secondary" icon="fas fa-hand-holding-medical">
            <div class="row mb-2">
                <div class="col-md-7 mb-2 mb-md-0">
                    <button type="button" wire:click="create" class="btn btn-success btn-sm" title="Tambah"
                        wire:loading.attr="disabled" wire:target="create">
                        <span wire:loading.remove wire:target="create">
                            <i class="fas fa-folder-plus"></i> Tambah
                        </span>
                        <span wire:loading wire:target="create">
                            <i class="fas fa-spinner fa-spin"></i> Memuat...
                        </span>
                    </button>
                    <button type="button" wire:click="export"
                        wire:confirm="Apakah anda yakin akan mendownload semua data ?" class="btn btn-primary btn-sm"
                        title="Export" wire:loading.attr="disabled" wire:target="export">
                        <span wire:loading.remove wire:target="export">
                            <i class="fas fa-file-export"></i> Export
                        </span>
                        <span wire:loading wire:target="export">
                            <i class="fas fa-spinner fa-spin"></i> Exporting...
                        </span>
                    </button>
                    <button type="button" wire:click="openFormImport" class="btn btn-primary btn-sm" title="Import"
                        wire:loading.attr="disabled" wire:target="openFormImport">
                        <span wire:loading.remove wire:target="openFormImport">
                            <i class="fas fa-file-import"></i> Import
                        </span>
                        <span wire:loading wire:target="openFormImport">
                            <i class="fas fa-spinner fa-spin"></i> Memuat...
                        </span>
                    </button>
                </div>
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-search" wire:loading.remove wire:target="search"></i>
                                <i class="fas fa-spinner fa-spin" wire:loading wire:target="search"></i>
                            </div>
                        </div>
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control"
                            placeholder="Cari nama, klasifikasi, jenis pasien, ICD-9, PIC...">
                        <div class="input-group-append">
                            @if ($search !== '')
                                <button type="button" class="btn btn-secondary" wire:click="$set('search', '')"
                                    title="Reset Pencarian">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                            <button type="button" class="btn btn-primary" wire:click="$refresh">
                                Cari
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div wire:loading wire:target="search,gotoPage,previousPage,nextPage,setPage,destroy,toggleStatus"
                class="alert alert-info py-1 px-2 mb-2 small">
                <i class="fas fa-spinner fa-spin mr-1"></i> Memuat data tindakan...
            </div>
            <table class="table text-nowrap table-sm table-hover table-bordered table-responsive-xl mb-3">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Klasifikasi</th>
                        <th>Jenis Pasien</th>
                        <th>Tarif RS / Faskes</th>
                        <th>Tarif Jasa</th>
                        <th>Tarif Dokter</th>
                        <th>Total Tarif</th>
                        <th>Action</th>
                        <th>Status</th>
                        <th>PIC</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody wire:loading.class="opacity-50"
                    wire:target="search,gotoPage,previousPage,nextPage,setPage,destroy,toggleStatus">
                    @forelse ($tindakans as $item)
                        <tr wire:key="tindakan-{{ $item->id }}">
                            <td>{{ $loop->index + $tindakans->firstItem() }}</td>
                            <td>
                                {{ $item->nama }}
                                @if ($item->kode_icd9)
                                    <br><small class="text-muted">ICD-9: {{ $item->kode_icd9 }}</small>
                                @endif
                            </td>
                            <td>{{ $item->klasifikasi }}</td>
                            <td>{{ $item->jenispasien }}</td>
                            <td>{{ is_numeric($item->jasa_rs) && $item->jasa_rs != 0 ? money((float) $item->jasa_rs, 'IDR') : 'Rp 0' }}</td>
                            <td>{{ is_numeric($item->jasa_pelayanan) && $item->jasa_pelayanan != 0 ? money((float) $item->jasa_pelayanan, 'IDR') : 'Rp 0' }}</td>
                            <td>{{ is_numeric($item->jasa_dokter) && $item->jasa_dokter != 0 ? money((float) $item->jasa_dokter, 'IDR') : 'Rp 0' }}</td>
                            <td class="font-weight-bold">{{ is_numeric($item->harga) && $item->harga != 0 ? money((float) $item->harga, 'IDR') : 'Rp 0' }}</td>
                            <td>
                                <button type="button" wire:click="edit({{ $item->id }})"
                                    class="btn btn-warning btn-xs" wire:loading.attr="disabled"
                                    wire:target="edit({{ $item->id }})">
                                    <i class="fas fa-edit" wire:loading.remove
                                        wire:target="edit({{ $item->id }})"></i>
                                    <i class="fas fa-spinner fa-spin" wire:loading
                                        wire:target="edit({{ $item->id }})"></i>
                                    Edit
                                </button>
                                <button type="button" wire:click="destroy({{ $item->id }})"
                                    wire:confirm="Apakah anda yakin ingin menghapus tindakan '{{ $item->nama }}' ?"
                                    class="btn btn-danger btn-xs" wire:loading.attr="disabled"
                                    wire:target="destroy({{ $item->id }})">
                                    <i class="fas fa-trash" wire:loading.remove
                                        wire:target="destroy({{ $item->id }})"></i>
                                    <i class="fas fa-spinner fa-spin" wire:loading
                                        wire:target="destroy({{ $item->id }})"></i>
                                    Hapus
                                </button>
                            </td>
                            <td>
                                <button type="button" wire:click="toggleStatus({{ $item->id }})"
                                    class="btn btn-xs {{ $item->status ? 'btn-success' : 'btn-danger' }}"
                                    title="Klik untuk ubah status" wire:loading.attr="disabled"
                                    wire:target="toggleStatus({{ $item->id }})">
                                    <i class="fas fa-spinner fa-spin" wire:loading
                                        wire:target="toggleStatus({{ $item->id }})"></i>
                                    {{ $item->status ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </td>
                            <td>{{ $item->pic }}</td>
                            <td>{{ $item->updated_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-3">
                                Data tindakan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $tindakans->links() }}
        </x-adminlte-card>
    </div>
</div>
