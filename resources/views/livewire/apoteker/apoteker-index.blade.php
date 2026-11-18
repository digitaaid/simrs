<div class="row">
    <x-loading-overlay />
    <x-flash-message />
    <div class="col-md-12">
        {{-- Modal Tambah / Edit Apoteker --}}
        @if ($formModal)
            <x-modal size="xl" title="{{ $apotekerId ? 'Edit Data Apoteker' : 'Tambah Data Apoteker' }}"
                icon="fas fa-prescription-bottle-alt" theme="{{ $apotekerId ? 'warning' : 'success' }}">
                @if (flash()->message)
                    <x-adminlte-alert theme="{{ flash()->class }}" title="{{ strtoupper(flash()->class) }} !" dismissable>
                        {{ flash()->message }}
                    </x-adminlte-alert>
                @endif
                @if ($errors->any())
                    <x-adminlte-alert theme="danger" title="Validasi Gagal !" dismissable>
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-adminlte-alert>
                @endif

                <form id="formApoteker" wire:submit="store">
                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-input wire:model="nama" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="nama" label="Nama *"
                                placeholder="Nama lengkap beserta gelar (apt.)" />
                            <x-adminlte-input wire:model="kode" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="kode" label="Kode *"
                                placeholder="Kode unik apoteker" />
                            <x-adminlte-input wire:model="nik" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="nik" label="NIK"
                                placeholder="16 digit NIK untuk sinkron SatuSehat" />
                            <x-adminlte-input wire:model="idpractitioner" fgroup-class="row"
                                label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                name="idpractitioner" label="IdPractitioner"
                                placeholder="IHS Number SatuSehat">
                                <x-slot name="appendSlot">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        wire:click="cariIdPractitioner" wire:loading.attr="disabled"
                                        wire:target="cariIdPractitioner"
                                        title="Cari Practitioner ID dari SatuSehat berdasarkan NIK">
                                        <span wire:loading.remove wire:target="cariIdPractitioner">
                                            <i class="fas fa-sync mr-1"></i> Cari SatuSehat
                                        </span>
                                        <span wire:loading wire:target="cariIdPractitioner">
                                            <i class="fas fa-spinner fa-spin mr-1"></i> Mencari...
                                        </span>
                                    </button>
                                </x-slot>
                            </x-adminlte-input>
                        </div>
                        <div class="col-md-6">
                            <x-adminlte-select wire:model="gender" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="gender" label="Gender *">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </x-adminlte-select>
                            <x-adminlte-select wire:model="title" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="title" label="Title">
                                <option value="">Pilih Title</option>
                                <option value="Apoteker">Apoteker</option>
                                <option value="Apoteker Spesialis">Apoteker Spesialis</option>
                                <option value="Tenaga Teknis Kefarmasian">Tenaga Teknis Kefarmasian</option>
                            </x-adminlte-select>
                            <x-adminlte-input wire:model="sipa" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="sipa" label="SIPA"
                                placeholder="Nomor Surat Izin Praktik Apoteker" />
                            @if ($apotekerId)
                                <x-adminlte-select wire:model="status" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="status" label="Status">
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </x-adminlte-select>
                            @endif
                        </div>
                    </div>
                </form>

                <x-slot name="footerSlot">
                    <button type="submit" form="formApoteker" class="btn btn-sm btn-success"
                        wire:loading.attr="disabled" wire:target="store">
                        <span wire:loading.remove wire:target="store">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </span>
                        <span wire:loading wire:target="store">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                    <button type="button" wire:click="closeFormModal" class="btn btn-sm btn-danger"
                        wire:loading.attr="disabled" wire:target="store">
                        <i class="fas fa-times mr-1"></i> Batal
                    </button>
                </x-slot>
            </x-modal>
        @endif

        {{-- Modal Konfirmasi Hapus --}}
        @if ($deleteModal)
            <x-modal size="md" title="Konfirmasi Hapus Apoteker" icon="fas fa-trash-alt" theme="danger">
                <p class="mb-2">Apakah Anda yakin ingin menghapus data apoteker berikut?</p>
                <div class="alert alert-light border mb-0">
                    <div><strong>Kode:</strong> {{ $deleteKode ?: '-' }}</div>
                    <div><strong>Nama:</strong> {{ $deleteNama ?: '-' }}</div>
                    <div><strong>NIK:</strong> {{ $deleteNik ?: '-' }}</div>
                </div>
                <x-slot name="footerSlot">
                    <button type="button" class="btn btn-sm btn-danger" wire:click="destroy"
                        wire:loading.attr="disabled" wire:target="destroy">
                        <span wire:loading.remove wire:target="destroy">
                            <i class="fas fa-trash mr-1"></i> Ya, Hapus
                        </span>
                        <span wire:loading wire:target="destroy">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Menghapus...
                        </span>
                    </button>
                    <button type="button" wire:click="closeDeleteModal" class="btn btn-sm btn-secondary"
                        wire:loading.attr="disabled" wire:target="destroy">
                        <i class="fas fa-times mr-1"></i> Batal
                    </button>
                </x-slot>
            </x-modal>
        @endif

        {{-- Tabel Master Data Apoteker --}}
        <x-adminlte-card title="Data Apoteker" theme="secondary" icon="fas fa-prescription-bottle-alt">
            <div class="row mb-3 align-items-center">
                <div class="col-md-6 mb-2 mb-md-0">
                    <button type="button" wire:click="openCreate" class="btn btn-sm btn-success" title="Tambah Apoteker">
                        <i class="fas fa-user-plus mr-1"></i> Tambah
                    </button>
                    <button type="button" wire:click="syncAllSatuSehat"
                        wire:confirm="Sinkronkan semua apoteker yang memiliki NIK dan belum memiliki IdPractitioner dengan SatuSehat?"
                        class="btn btn-sm btn-info" title="Sinkronisasi Massal SatuSehat"
                        wire:loading.attr="disabled" wire:target="syncAllSatuSehat">
                        <span wire:loading.remove wire:target="syncAllSatuSehat">
                            <i class="fas fa-sync mr-1"></i> Sinkron SatuSehat
                        </span>
                        <span wire:loading wire:target="syncAllSatuSehat">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Menyinkronkan...
                        </span>
                    </button>
                </div>
                <div class="col-md-6">
                    <div class="row no-gutters">
                        <div class="col-4 pr-1">
                            <select wire:model.live="filterStatus" class="form-control form-control-sm">
                                <option value="">Semua Status</option>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-4 pr-1">
                            <select wire:model.live="filterSatuSehat" class="form-control form-control-sm">
                                <option value="">Semua SatuSehat</option>
                                <option value="synced">Sudah Sinkron</option>
                                <option value="unsynced">Belum Sinkron</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                                </div>
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    class="form-control form-control-sm" placeholder="Cari nama, kode, NIK...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-3">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th style="cursor: pointer;" wire:click="sort('kode')">
                                Kode
                                @if ($sortBy === 'kode')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('nama')">
                                Nama
                                @if ($sortBy === 'nama')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('nik')">
                                NIK
                                @if ($sortBy === 'nik')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('idpractitioner')">
                                IdPractitioner (SatuSehat)
                                @if ($sortBy === 'idpractitioner')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th>Sex</th>
                            <th>Title</th>
                            <th>SIPA</th>
                            <th style="cursor: pointer;" wire:click="sort('status')">
                                Status
                                @if ($sortBy === 'status')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('updated_at')">
                                PIC / Updated
                                @if ($sortBy === 'updated_at')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($apotekers as $item)
                            <tr wire:key="apoteker-{{ $item->id }}">
                                <td>{{ $loop->index + $apotekers->firstItem() }}</td>
                                <td><code>{{ $item->kode }}</code></td>
                                <td class="font-weight-medium">{{ $item->nama }}</td>
                                <td>{{ $item->nik ?: '-' }}</td>
                                <td>
                                    @if ($item->idpractitioner)
                                        <span class="badge badge-success">{{ $item->idpractitioner }}</span>
                                    @else
                                        <span class="badge badge-secondary">Belum Sinkron</span>
                                    @endif
                                    @if ($item->nik)
                                        <button type="button"
                                            wire:click="syncSatuSehat({{ $item->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="syncSatuSehat({{ $item->id }})"
                                            class="btn btn-xs btn-warning ml-1"
                                            title="Sinkronkan IdPractitioner SatuSehat">
                                            <i class="fas fa-sync" wire:loading.remove
                                                wire:target="syncSatuSehat({{ $item->id }})"></i>
                                            <i class="fas fa-spinner fa-spin" wire:loading
                                                wire:target="syncSatuSehat({{ $item->id }})"></i>
                                        </button>
                                    @endif
                                </td>
                                <td>{{ $item->gender }}</td>
                                <td>{{ $item->title ?: '-' }}</td>
                                <td>{{ $item->sipa ?: '-' }}</td>
                                <td>
                                    @if ($item->status)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small font-weight-medium">{{ $item->pic ?: '-' }}</div>
                                    <small class="text-muted">{{ $item->updated_at?->format('d/m/Y H:i') }}</small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" wire:click="openEdit({{ $item->id }})"
                                            class="btn btn-xs btn-warning" title="Edit Apoteker">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" wire:click="toggleStatus({{ $item->id }})"
                                            wire:confirm="Apakah anda yakin ingin {{ $item->status ? 'menonaktifkan' : 'mengaktifkan' }} apoteker {{ $item->nama }}?"
                                            class="btn btn-xs {{ $item->status ? 'btn-secondary' : 'btn-success' }}"
                                            title="{{ $item->status ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="fas {{ $item->status ? 'fa-ban' : 'fa-check' }}"></i>
                                        </button>
                                        <button type="button" wire:click="confirmDelete({{ $item->id }})"
                                            class="btn btn-xs btn-danger" title="Hapus Apoteker">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    <i class="fas fa-prescription-bottle-alt fa-lg mb-2 d-block"></i>
                                    Data apoteker tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    Menampilkan {{ $apotekers->firstItem() ?? 0 }} - {{ $apotekers->lastItem() ?? 0 }} dari {{ $apotekers->total() }} data
                </div>
                <div>
                    {{ $apotekers->links() }}
                </div>
            </div>
        </x-adminlte-card>
    </div>
</div>
