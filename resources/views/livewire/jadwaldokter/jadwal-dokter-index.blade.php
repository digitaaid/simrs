<div class="row">
    <x-loading-overlay />
    <x-flash-message />
    <div class="col-md-12">
        {{-- Modal Tambah / Edit Jadwal Dokter --}}
        @if ($form)
            <x-modal size="xl" title="{{ $jadwalId ? 'Edit Jadwal Dokter' : 'Tambah Jadwal Dokter' }}"
                icon="fas fa-calendar-alt" theme="{{ $jadwalId ? 'warning' : 'success' }}">
                @if ($errors->any())
                    <x-adminlte-alert theme="danger" title="Validasi Gagal !" dismissable>
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-adminlte-alert>
                @endif

                <form id="formJadwalDokter" wire:submit="store">
                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                wire:model="hari" igroup-size="sm" name="hari" label="Hari *">
                                <option value="">Silahkan Pilih Hari</option>
                                @foreach ($haris as $kode => $nama)
                                    <option value="{{ $kode }}">{{ $nama }}</option>
                                @endforeach
                            </x-adminlte-select>
                            <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                wire:model="dokter" igroup-size="sm" name="dokter" label="Dokter *">
                                <option value="">Silahkan Pilih Dokter</option>
                                @foreach ($dokters as $kode => $nama)
                                    <option value="{{ $kode }}">{{ $nama }}</option>
                                @endforeach
                            </x-adminlte-select>
                            <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                wire:model="unit" igroup-size="sm" name="unit" label="Unit *">
                                <option value="">Silahkan Pilih Unit</option>
                                @foreach ($units as $kode => $nama)
                                    <option value="{{ $kode }}">{{ $nama }}</option>
                                @endforeach
                            </x-adminlte-select>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <x-adminlte-input wire:model.live="kuota_jkn" type="number" min="0"
                                        fgroup-class="row" label-class="text-left col-5" igroup-class="col-7"
                                        igroup-size="sm" name="kuota_jkn" label="Kuota JKN *" placeholder="Contoh: 24" />
                                </div>
                                <div class="col-md-6">
                                    <x-adminlte-input wire:model.live="kuota_nonjkn" type="number" min="0"
                                        fgroup-class="row" label-class="text-left col-5" igroup-class="col-7"
                                        igroup-size="sm" name="kuota_nonjkn" label="Non-JKN *" placeholder="Contoh: 6" />
                                </div>
                            </div>
                            <x-adminlte-input wire:model="kapasitas" type="number" min="1" fgroup-class="row"
                                label-class="text-left col-3" igroup-class="col-9" igroup-size="sm" name="kapasitas"
                                label="Kapasitas" placeholder="Otomatis (Kuota JKN + Non-JKN)" readonly />
                            <x-adminlte-input wire:model="huruf" type="text" maxlength="10" fgroup-class="row"
                                label-class="text-left col-3" igroup-class="col-9" igroup-size="sm" name="huruf"
                                label="Huruf *" placeholder="Kode huruf antrean, misal: A" />
                            <div class="row">
                                <div class="col-md-6">
                                    <x-adminlte-input wire:model="mulai" fgroup-class="row" type="time"
                                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="mulai"
                                        label="Mulai *" />
                                </div>
                                <div class="col-md-6">
                                    <x-adminlte-input wire:model="selesai" fgroup-class="row" type="time"
                                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="selesai"
                                        label="Selesai *" />
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <x-slot name="footerSlot">
                    <button type="submit" form="formJadwalDokter" class="btn btn-sm btn-success"
                        wire:loading.attr="disabled" wire:target="store">
                        <span wire:loading.remove wire:target="store">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </span>
                        <span wire:loading wire:target="store">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                    <button type="button" wire:click="closeForm" class="btn btn-sm btn-danger"
                        wire:loading.attr="disabled" wire:target="store">
                        <i class="fas fa-times mr-1"></i> Tutup
                    </button>
                </x-slot>
            </x-modal>
        @endif

        {{-- Modal Import Data --}}
        @if ($formImport)
            <x-modal size="lg" title="Import Data Jadwal Dokter" icon="fas fa-file-import" theme="dark">
                <x-adminlte-input-file wire:model="fileImport" name="fileImport"
                    placeholder="{{ $fileImport ? $fileImport->getClientOriginalName() : 'Pilih File Import (.xlsx)' }}"
                    igroup-size="sm" label="File Import" />
                <x-slot name="footerSlot">
                    <button type="button" class="btn btn-sm btn-success" wire:click="import"
                        wire:confirm="Apakah anda yakin akan mengimport data jadwal dokter?"
                        wire:loading.attr="disabled" wire:target="import,fileImport">
                        <span wire:loading.remove wire:target="import">
                            <i class="fas fa-save mr-1"></i> Import
                        </span>
                        <span wire:loading wire:target="import">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Mengimport...
                        </span>
                    </button>
                    <button type="button" wire:click="openFormImport" class="btn btn-sm btn-danger"
                        wire:loading.attr="disabled" wire:target="import">
                        <i class="fas fa-times mr-1"></i> Tutup
                    </button>
                </x-slot>
            </x-modal>
        @endif

        {{-- Modal Konfirmasi Hapus --}}
        @if ($deleteModal)
            <x-modal size="md" title="Konfirmasi Hapus Jadwal Dokter" icon="fas fa-trash-alt" theme="danger">
                <p class="mb-2">Apakah Anda yakin ingin menghapus jadwal dokter berikut? Data yang dihapus masih dapat dicek kembali dan dipulihkan melalui filter <strong>Tidak Aktif (Terhapus)</strong>.</p>
                <div class="alert alert-light border mb-0">
                    <div><strong>Hari:</strong> {{ $deleteHari ?: '-' }} ({{ $deleteJam ?: '-' }})</div>
                    <div><strong>Dokter:</strong> {{ $deleteDokter ?: '-' }}</div>
                    <div><strong>Unit:</strong> {{ $deleteUnit ?: '-' }}</div>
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

        <x-adminlte-card title="Data Jadwal Dokter" theme="secondary" icon="fas fa-calendar-alt">
            <div class="row mb-3 align-items-center">
                <div class="col-md-5 mb-2 mb-md-0">
                    <button type="button" wire:click="openCreate" class="btn btn-sm btn-success" title="Tambah Data">
                        <i class="fas fa-folder-plus mr-1"></i> Tambah
                    </button>
                    <button type="button" wire:click="export"
                        wire:confirm="Apakah anda yakin akan mendownload semua data jadwal aktif?"
                        class="btn btn-sm btn-primary" title="Export Excel">
                        <i class="fas fa-file-export mr-1"></i> Export
                    </button>
                    <button type="button" wire:click="openFormImport" class="btn btn-sm btn-primary" title="Import Excel">
                        <i class="fas fa-file-import mr-1"></i> Import
                    </button>
                    <span class="ml-2 small text-muted">
                        Aktif: <strong class="text-success">{{ $countAktif }}</strong> |
                        Terhapus: <strong class="text-danger">{{ $countTerhapus }}</strong>
                    </span>
                </div>
                <div class="col-md-7">
                    <div class="row no-gutters">
                        <div class="col-md-3 pr-md-1 mb-1 mb-md-0">
                            <select wire:model.live="filterStatus" class="form-control form-control-sm" title="Filter Status Aktif/Terhapus">
                                <option value="aktif">Aktif ({{ $countAktif }})</option>
                                <option value="terhapus">Tidak Aktif / Terhapus ({{ $countTerhapus }})</option>
                                <option value="semua">Semua Data ({{ $countAktif + $countTerhapus }})</option>
                            </select>
                        </div>
                        <div class="col-md-3 pr-md-1 mb-1 mb-md-0">
                            <select wire:model.live="filterHari" class="form-control form-control-sm" title="Filter Hari">
                                <option value="">Semua Hari</option>
                                @foreach ($haris as $kode => $nama)
                                    <option value="{{ $kode }}">{{ $nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 pr-md-1 mb-1 mb-md-0">
                            <select wire:model.live="filterLibur" class="form-control form-control-sm" title="Filter Masuk/Libur">
                                <option value="">Masuk/Libur</option>
                                <option value="0">Masuk</option>
                                <option value="1">Libur</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                                </div>
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    class="form-control form-control-sm" placeholder="Cari dokter, unit, hari...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table text-nowrap table-sm table-hover table-bordered mb-3">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th style="cursor: pointer;" wire:click="sort('hari')">
                                Hari
                                @if ($sortBy === 'hari')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('namadokter')">
                                Dokter
                                @if ($sortBy === 'namadokter')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('namapoli')">
                                Unit
                                @if ($sortBy === 'namapoli')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th class="text-center">Action</th>
                            <th style="cursor: pointer;" wire:click="sort('huruf')">
                                Huruf
                                @if ($sortBy === 'huruf')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('jampraktek')">
                                Jam Praktek
                                @if ($sortBy === 'jampraktek')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('kapasitas')">
                                Kapasitas
                                @if ($sortBy === 'kapasitas')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('libur')">
                                Kehadiran
                                @if ($sortBy === 'libur')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th>Status Data</th>
                            <th>PIC / Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwals as $item)
                            <tr wire:key="jadwal-{{ $item->id }}" class="{{ $item->trashed() ? 'table-secondary text-muted' : '' }}">
                                <td>{{ $loop->index + $jadwals->firstItem() }}</td>
                                <td>{{ $item->namahari }}</td>
                                <td>{{ $item->namadokter }}</td>
                                <td>{{ $item->namapoli }}</td>
                                <td class="text-center">
                                    @if ($item->trashed())
                                        <div class="btn-group btn-group-xs">
                                            <button type="button" wire:click="restore({{ $item->id }})"
                                                wire:confirm="Pulihkan jadwal {{ $item->namahari }} - {{ $item->namadokter }}?"
                                                class="btn btn-xs btn-success" title="Pulihkan Jadwal">
                                                <i class="fas fa-undo mr-1"></i> Pulihkan
                                            </button>
                                            <button type="button" wire:click="forceDelete({{ $item->id }})"
                                                wire:confirm="Hapus PERMANEN jadwal {{ $item->namahari }} - {{ $item->namadokter }}? Data yang dihapus permanen tidak dapat dikembalikan."
                                                class="btn btn-xs btn-danger" title="Hapus Permanen">
                                                <i class="fas fa-times-circle"></i>
                                            </button>
                                        </div>
                                    @else
                                        <div class="btn-group btn-group-xs">
                                            <button type="button" wire:click="edit({{ $item->id }})"
                                                class="btn btn-xs btn-warning" title="Edit Jadwal">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button type="button" wire:click="confirmDelete({{ $item->id }})"
                                                class="btn btn-xs btn-danger" title="Hapus Jadwal">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <button type="button" wire:click="libur({{ $item->id }})"
                                                wire:confirm="Apakah anda yakin ingin {{ $item->libur ? 'mengaktifkan kembali (masuk)' : 'meliburkan' }} jadwal ini?"
                                                class="btn btn-xs {{ $item->libur ? 'btn-success' : 'btn-secondary' }}"
                                                title="{{ $item->libur ? 'Aktifkan (Masuk)' : 'Liburkan' }}">
                                                <i class="fas {{ $item->libur ? 'fa-check' : 'fa-times' }}"></i>
                                                {{ $item->libur ? 'Masuk' : 'Libur' }}
                                            </button>
                                        </div>
                                    @endif
                                </td>
                                <td><code>{{ $item->huruf }}</code></td>
                                <td>{{ $item->jampraktek }}</td>
                                <td>
                                    <strong>{{ $item->getEffectiveKapasitas() }}</strong>
                                    <div class="small text-muted">
                                        JKN: {{ $item->getEffectiveKuotaJkn() }} | Non: {{ $item->getEffectiveKuotaNonJkn() }}
                                    </div>
                                </td>
                                <td>
                                    @if ($item->libur)
                                        <span class="badge badge-danger">Libur</span>
                                    @else
                                        <span class="badge badge-success">Masuk</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->trashed())
                                        <span class="badge badge-danger" title="Dihapus pada {{ $item->deleted_at?->format('d/m/Y H:i') }}">
                                            Tidak Aktif (Terhapus)
                                        </span>
                                    @else
                                        <span class="badge badge-success">Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small font-weight-medium">{{ $item->pic ?: '-' }}</div>
                                    <small class="text-muted">
                                        @if ($item->trashed())
                                            Dihapus: {{ $item->deleted_at?->format('d/m/Y H:i') }}
                                        @else
                                            {{ $item->updated_at?->format('d/m/Y H:i') }}
                                        @endif
                                    </small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    <i class="fas fa-calendar-times fa-lg mb-2 d-block"></i>
                                    Data jadwal dokter tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    Menampilkan {{ $jadwals->firstItem() ?? 0 }} - {{ $jadwals->lastItem() ?? 0 }} dari {{ $jadwals->total() }} data
                </div>
                <div>
                    {{ $jadwals->links() }}
                </div>
            </div>
        </x-adminlte-card>
    </div>
</div>
