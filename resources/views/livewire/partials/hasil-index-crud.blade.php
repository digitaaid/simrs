<div class="row">
    <x-loading-overlay />
    <x-flash-message />
    <div class="col-md-12">
        {{-- Modal Import Data --}}
        @if ($formImport)
            <x-modal size="lg" title="Import {{ $label }}" icon="fas fa-file-import" theme="dark">
                <x-adminlte-input-file wire:model="fileImport" name="fileImport"
                    placeholder="{{ $fileImport ? $fileImport->getClientOriginalName() : 'Pilih File Import (xlsx/xls/csv)' }}"
                    igroup-size="sm" label="File Import" />
                @error('fileImport')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
                <div wire:loading wire:target="fileImport" class="text-info small mt-1">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Mengunggah file...
                </div>
                <div wire:loading wire:target="import" class="text-primary small mt-1">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Sedang memproses import {{ strtolower($label) }}...
                </div>
                <x-slot name="footerSlot">
                    <button type="button" class="btn btn-sm btn-success" wire:click="import"
                        wire:confirm="Apakah anda yakin akan mengimport data {{ strtolower($label) }}?"
                        wire:loading.attr="disabled" wire:target="import,fileImport">
                        <span wire:loading.remove wire:target="import">
                            <i class="fas fa-save mr-1"></i> Import
                        </span>
                        <span wire:loading wire:target="import">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Mengimport...
                        </span>
                    </button>
                    <x-adminlte-button theme="danger" wire:click="closeFormImport" class="btn-sm" icon="fas fa-times"
                        label="Tutup" wire:loading.attr="disabled" wire:target="import" />
                </x-slot>
            </x-modal>
        @endif

        {{-- Modal Tambah / Edit --}}
        @if ($formModal)
            <x-modal size="xl" title="{{ $id ? 'Edit ' . $label : 'Tambah ' . $label }}"
                icon="{{ $icon }}" theme="{{ $id ? 'warning' : 'success' }}">
                @if ($errors->any())
                    <x-adminlte-alert theme="danger" title="Validasi Gagal !" dismissable>
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-adminlte-alert>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">Identitas Pasien</h6>
                        <x-adminlte-input wire:model="tanggal" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="tanggal" label="Tanggal Periksa *"
                            type="date" />
                        <x-adminlte-input wire:model="norm" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="norm" label="No RM *"
                            placeholder="Ketik No RM / Nama / NIK">
                            <x-slot name="appendSlot">
                                <button type="button" class="btn btn-primary btn-sm" wire:click="cariPasien"
                                    wire:loading.attr="disabled" wire:target="cariPasien">
                                    <span wire:loading.remove wire:target="cariPasien">
                                        <i class="fas fa-search"></i> Cari
                                    </span>
                                    <span wire:loading wire:target="cariPasien">
                                        <i class="fas fa-spinner fa-spin"></i>
                                    </span>
                                </button>
                            </x-slot>
                        </x-adminlte-input>

                        @if (!empty($searchPasienResults))
                            <div class="list-group mb-2 shadow-sm" style="max-height: 180px; overflow-y: auto;">
                                @foreach ($searchPasienResults as $p)
                                    <button type="button" wire:click="pilihPasien({{ $p['id'] }})"
                                        class="list-group-item list-group-item-action py-1 px-2 small">
                                        <strong>{{ $p['norm'] }}</strong> - {{ $p['nama'] }}
                                        <br>
                                        <span class="text-muted">NIK: {{ $p['nik'] ?: '-' }} | Kartu: {{ $p['nomorkartu'] ?: '-' }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <x-adminlte-input wire:model="nama" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nama" label="Nama Pasien *" />
                        <x-adminlte-input wire:model="nik" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nik" label="NIK" />
                        <x-adminlte-input wire:model="nomorkartu" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nomorkartu" label="No Kartu" />
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">Pemeriksaan & Hasil</h6>
                        <div class="form-group row">
                            <label for="file" class="text-left col-4 col-form-label col-form-label-sm">
                                File {{ $shortLabel }}
                            </label>
                            <div class="col-8">
                                <input id="file" type="file" name="file" class="form-control form-control-sm"
                                    wire:model="file">
                                <div wire:loading wire:target="file" class="text-info small mt-1">
                                    <i class="fas fa-spinner fa-spin mr-1"></i> Mengunggah file...
                                </div>
                                @if ($fileurl)
                                    <small class="d-block mt-1">
                                        File saat ini:
                                        <a href="{{ $fileurl }}" target="_blank">{{ $filename ?: 'Lihat File' }}</a>
                                    </small>
                                @endif
                            </div>
                        </div>
                        <x-adminlte-textarea wire:model="pemeriksaan" name="pemeriksaan" fgroup-class="row"
                            label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" rows="2"
                            label="Pemeriksaan *" />
                        <x-adminlte-textarea wire:model="hasil" name="hasil" fgroup-class="row"
                            label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" rows="6"
                            label="Hasil / Expertise *" />
                    </div>
                </div>

                <x-slot name="footerSlot">
                    <x-adminlte-button label="{{ $id ? 'Update' : 'Simpan' }}" class="btn-sm" icon="fas fa-save"
                        wire:click="store" theme="success" wire:loading.attr="disabled" wire:target="store,file" />
                    <x-adminlte-button label="Batal" class="btn-sm" icon="fas fa-times"
                        wire:click="closeFormModal" theme="danger" />
                    <div wire:loading wire:target="store" class="ml-2 text-muted small">Menyimpan...</div>
                </x-slot>
            </x-modal>
        @endif

        {{-- Modal Konfirmasi Hapus --}}
        @if ($deleteModal)
            <x-modal size="md" title="Konfirmasi Hapus {{ $label }}" icon="fas fa-trash" theme="danger">
                <p class="mb-2">Apakah Anda yakin ingin menghapus data {{ strtolower($label) }} berikut?</p>
                <table class="table table-sm table-bordered mb-0">
                    <tr>
                        <th width="35%">Tanggal</th>
                        <td>{{ $deleteTanggal }}</td>
                    </tr>
                    <tr>
                        <th>No RM</th>
                        <td>{{ $deleteNorm }}</td>
                    </tr>
                    <tr>
                        <th>Nama Pasien</th>
                        <td><strong>{{ $deleteNama }}</strong></td>
                    </tr>
                    <tr>
                        <th>Pemeriksaan</th>
                        <td>{{ $deletePemeriksaan }}</td>
                    </tr>
                </table>
                <x-slot name="footerSlot">
                    <x-adminlte-button label="Ya, Hapus" class="btn-sm" icon="fas fa-trash"
                        wire:click="destroy" theme="danger" />
                    <x-adminlte-button label="Batal" class="btn-sm" icon="fas fa-times"
                        wire:click="closeDeleteModal" theme="secondary" />
                </x-slot>
            </x-modal>
        @endif

        {{-- Tabel Data --}}
        <x-adminlte-card title="Data {{ $label }}" theme="secondary" icon="{{ $icon }}">
            <div class="row mb-2">
                <div class="col-md-6 mb-2 d-flex align-items-center flex-wrap" style="gap: 4px;">
                    <button type="button" wire:click="openCreate" class="btn btn-sm btn-success"
                        wire:loading.attr="disabled" wire:target="openCreate">
                        <span wire:loading.remove wire:target="openCreate">
                            <i class="fas fa-folder-plus mr-1"></i> Tambah {{ $shortLabel }}
                        </span>
                        <span wire:loading wire:target="openCreate">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Membuka...
                        </span>
                    </button>
                    <button type="button" wire:click="export"
                        wire:confirm="Apakah anda yakin akan mendownload data {{ strtolower($label) }} saat ini?"
                        class="btn btn-sm btn-primary" wire:loading.attr="disabled" wire:target="export">
                        <span wire:loading.remove wire:target="export">
                            <i class="fas fa-file-export mr-1"></i> Export
                        </span>
                        <span wire:loading wire:target="export">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Exporting...
                        </span>
                    </button>
                    <button type="button" wire:click="openFormImport" class="btn btn-sm btn-primary"
                        wire:loading.attr="disabled" wire:target="openFormImport">
                        <span wire:loading.remove wire:target="openFormImport">
                            <i class="fas fa-file-import mr-1"></i> Import
                        </span>
                        <span wire:loading wire:target="openFormImport">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Membuka...
                        </span>
                    </button>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-4 mb-1">
                            <input type="date" wire:model.live="filterTanggal" class="form-control form-control-sm"
                                title="Filter Tanggal Periksa">
                        </div>
                        <div class="col-md-8 mb-1">
                            <div class="input-group input-group-sm">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    class="form-control form-control-sm"
                                    placeholder="Cari No RM / Nama / NIK / Pemeriksaan / Hasil">
                                <div class="input-group-append">
                                    <button type="button" wire:click="resetFilters" class="btn btn-outline-secondary"
                                        title="Reset Filter">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div wire:loading.flex wire:target="search,filterTanggal,sort,gotoPage,previousPage,nextPage"
                class="align-items-center text-primary small mb-2">
                <i class="fas fa-spinner fa-spin mr-2"></i> Memuat data {{ strtolower($label) }}...
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th width="40" class="text-center">#</th>
                            <th width="120" style="cursor: pointer;" wire:click="sort('tanggal')">
                                Tanggal
                                @if ($sortBy === 'tanggal')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('norm')">
                                Pasien
                                @if ($sortBy === 'norm')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th>Pemeriksaan</th>
                            <th>Hasil / Expertise</th>
                            <th width="130" style="cursor: pointer;" wire:click="sort('updated_at')">
                                PIC
                                @if ($sortBy === 'updated_at')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th width="115" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td class="text-center">{{ $loop->index + $items->firstItem() }}</td>
                                <td>
                                    {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    <span class="badge badge-primary">{{ $item->norm }}</span>
                                    <div class="font-weight-bold mt-1">{{ $item->nama }}</div>
                                    <small class="text-muted">
                                        NIK: {{ $item->nik ?: '-' }}
                                        @if ($item->nomorkartu)
                                            | BPJS: {{ $item->nomorkartu }}
                                        @endif
                                    </small>
                                </td>
                                <td>{{ $item->pemeriksaan }}</td>
                                <td>
                                    <pre class="mb-0" style="font-family: sans-serif; white-space: pre-wrap;">{{ $item->hasil }}</pre>
                                </td>
                                <td>
                                    <div class="small font-weight-medium">{{ $item->pic ?: '-' }}</div>
                                    <small class="text-muted">{{ $item->updated_at?->format('d/m/Y H:i') }}</small>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="btn-group btn-group-xs">
                                        @if ($item->fileurl)
                                            <button type="button" wire:click="lihatFile({{ $item->id }})"
                                                class="btn btn-xs btn-success" title="Lihat File">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        @endif
                                        <button type="button" wire:click="openEdit({{ $item->id }})"
                                            class="btn btn-xs btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" wire:click="confirmDelete({{ $item->id }})"
                                            class="btn btn-xs btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @if ($lihat && $idLihat == $item->id)
                                @include('livewire.partials.hasil-file-preview', ['item' => $item])
                            @endif
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="{{ $icon }} fa-lg mb-2 d-block"></i>
                                    Data {{ strtolower($label) }} tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $items->links() }}
        </x-adminlte-card>
    </div>
</div>
