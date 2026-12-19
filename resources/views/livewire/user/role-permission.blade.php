<div>
    <x-flash-message />
    <div class="row">
        @if ($mode === 'all')
            <div class="col-md-3 col-sm-6">
                <x-adminlte-small-box title="{{ $totalRoles }}" text="Total Role" theme="success" icon="fas fa-users-cog" />
            </div>
            <div class="col-md-3 col-sm-6">
                <x-adminlte-small-box title="{{ $totalPermissions }}" text="Total Permission" theme="info" icon="fas fa-user-shield" />
            </div>
        @endif

        @if ($mode === 'all' || $mode === 'role')
        <div class="{{ $mode === 'all' ? 'col-md-7' : 'col-12' }}">
            <x-adminlte-card title="Data Role" theme="primary" theme-mode="outline" icon="fas fa-users-cog">
                <div class="row mb-3">
                    <div class="col-md-7 mb-2 mb-md-0">
                        <button wire:click="openCreateRole" class="btn btn-sm btn-success">
                            <i class="fas fa-plus mr-1"></i> Tambah Role
                        </button>
                        <button wire:click="exportRole" wire:confirm="Apakah anda yakin ingin export data Role?" class="btn btn-sm btn-primary">
                            <i class="fas fa-file-export mr-1"></i> Export
                        </button>
                        <button wire:click="openImportRole" class="btn btn-sm btn-info">
                            <i class="fas fa-file-import mr-1"></i> Import
                        </button>
                    </div>
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" wire:model.live.debounce.300ms="searchRole" class="form-control" placeholder="Cari Role...">
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover mb-2">
                        <thead class="bg-light">
                            <tr>
                                <th width="45">#</th>
                                <th>Role</th>
                                <th>Permissions</th>
                                <th width="65">Users</th>
                                <th width="85">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $item)
                                <tr wire:key="role-{{ $item->id }}">
                                    <td>{{ ($roles->currentPage() - 1) * $roles->perPage() + $loop->iteration }}</td>
                                    <td class="font-weight-bold text-nowrap">{{ $item->name }}</td>
                                    <td>
                                        @forelse ($item->permissions as $p)
                                            <span class="badge badge-warning mr-1">{{ $p->name }}</span>
                                        @empty
                                            <span class="text-muted">-</span>
                                        @endforelse
                                    </td>
                                    <td class="text-center">{{ $item->users_count }}</td>
                                    <td class="text-nowrap">
                                        <button wire:click="openEditRole({{ $item->id }})" class="btn btn-xs btn-warning" title="Edit Role">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button wire:click="deleteRole({{ $item->id }})" wire:confirm="Hapus role {{ $item->name }}?" class="btn btn-xs btn-danger" title="Hapus Role">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Tidak ada role ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Menampilkan {{ $roles->count() }} dari {{ $roles->total() }} role</small>
                    {{ $roles->links() }}
                </div>
            </x-adminlte-card>
        </div>
        @endif

        @if ($mode === 'all' || $mode === 'permission')
        <div class="{{ $mode === 'all' ? 'col-md-5' : 'col-12' }}">
            <x-adminlte-card title="Data Permission" theme="secondary" theme-mode="outline" icon="fas fa-user-shield">
                <div class="row mb-3">
                    <div class="col-md-7 mb-2 mb-md-0">
                        <button wire:click="openCreatePermission" class="btn btn-sm btn-success">
                            <i class="fas fa-plus mr-1"></i> Tambah
                        </button>
                        <button wire:click="exportPermission" wire:confirm="Apakah anda yakin ingin export data Permission?" class="btn btn-sm btn-primary">
                            <i class="fas fa-file-export mr-1"></i> Export
                        </button>
                        <button wire:click="openImportPermission" class="btn btn-sm btn-info">
                            <i class="fas fa-file-import mr-1"></i> Import
                        </button>
                    </div>
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" wire:model.live.debounce.300ms="searchPermission" class="form-control" placeholder="Cari Permission...">
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover mb-2">
                        <thead class="bg-light">
                            <tr>
                                <th width="45">#</th>
                                <th>Permission</th>
                                <th width="65">Roles</th>
                                <th width="85">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($permissions as $item)
                                <tr wire:key="perm-{{ $item->id }}">
                                    <td>{{ ($permissions->currentPage() - 1) * $permissions->perPage() + $loop->iteration }}</td>
                                    <td><span class="badge badge-warning">{{ $item->name }}</span></td>
                                    <td class="text-center">{{ $item->roles_count }}</td>
                                    <td class="text-nowrap">
                                        <button wire:click="openEditPermission({{ $item->id }})" class="btn btn-xs btn-warning" title="Edit Permission">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button wire:click="deletePermission({{ $item->id }})" wire:confirm="Hapus permission {{ $item->name }}?" class="btn btn-xs btn-danger" title="Hapus Permission">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Tidak ada permission ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Menampilkan {{ $permissions->count() }} dari {{ $permissions->total() }} permission</small>
                    {{ $permissions->links() }}
                </div>
            </x-adminlte-card>
        </div>
        @endif
    </div>

    @if ($showRoleModal)
        <x-modal size="lg" title="{{ $roleId ? 'Edit Role' : 'Tambah Role' }}" icon="fas fa-users-cog" theme="success" closeAction="$set('showRoleModal', false)">
            <div class="form-group mb-3">
                <label>Nama Role <span class="text-danger">*</span></label>
                <input type="text" wire:model="roleName" class="form-control form-control-sm" placeholder="Contoh: Admin, Dokter, Kasir">
                @error('roleName') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group mb-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="mb-0">Pilih Permissions ({{ count($selectedPermissions) }} dipilih)</label>
                    <div>
                        <button type="button" wire:click="selectAllPermissions" class="btn btn-xs btn-outline-primary">Pilih Semua</button>
                        <button type="button" wire:click="clearAllPermissions" class="btn btn-xs btn-outline-secondary">Kosongkan</button>
                    </div>
                </div>
                <div class="row border rounded p-2 mx-0" style="max-height: 260px; overflow-y: auto;">
                    @forelse ($allPermissions as $permName)
                        <div class="col-md-4 col-6">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" wire:model.live="selectedPermissions" value="{{ $permName }}" class="custom-control-input" id="chk_{{ $permName }}">
                                <label class="custom-control-label font-weight-normal" for="chk_{{ $permName }}">{{ $permName }}</label>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-muted text-center py-2">Belum ada data permission.</div>
                    @endforelse
                </div>
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="saveRole" class="btn btn-success btn-sm">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
                <button type="button" wire:click="$set('showRoleModal', false)" class="btn btn-secondary btn-sm">Batal</button>
            </x-slot>
        </x-modal>
    @endif

    @if ($showPermissionModal)
        <x-modal title="{{ $permissionId ? 'Edit Permission' : 'Tambah Permission' }}" icon="fas fa-user-shield" theme="success" closeAction="$set('showPermissionModal', false)">
            <div class="form-group mb-2">
                <label>Nama Permission <span class="text-danger">*</span></label>
                <input type="text" wire:model="permissionName" class="form-control form-control-sm" placeholder="Contoh: data-user, rajal-pendaftaran">
                <small class="text-muted">Otomatis diformat menjadi slug (huruf kecil &amp; tanda hubung).</small><br>
                @error('permissionName') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="savePermission" class="btn btn-success btn-sm">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
                <button type="button" wire:click="$set('showPermissionModal', false)" class="btn btn-secondary btn-sm">Batal</button>
            </x-slot>
        </x-modal>
    @endif

    @if ($showImportRoleModal)
        <x-modal title="Import Data Role" icon="fas fa-file-import" theme="info" closeAction="$set('showImportRoleModal', false)">
            <div class="form-group mb-2">
                <label>File Excel (.xlsx / .xls / .csv) <span class="text-danger">*</span></label>
                <input type="file" wire:model="fileImportRole" class="form-control-file" accept=".xlsx,.xls,.csv">
                <small class="text-muted">Kolom yang didukung: <code>name</code>, <code>guard_name</code>, <code>permissions</code> (pisahkan koma).</small><br>
                @error('fileImportRole') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="importRole" wire:loading.attr="disabled" wire:confirm="Apakah anda yakin ingin mengimport data Role?" class="btn btn-info btn-sm">
                    <i class="fas fa-upload mr-1"></i> Import
                </button>
                <button type="button" wire:click="$set('showImportRoleModal', false)" class="btn btn-secondary btn-sm">Tutup</button>
            </x-slot>
        </x-modal>
    @endif

    @if ($showImportPermissionModal)
        <x-modal title="Import Data Permission" icon="fas fa-file-import" theme="info" closeAction="$set('showImportPermissionModal', false)">
            <div class="form-group mb-2">
                <label>File Excel (.xlsx / .xls / .csv) <span class="text-danger">*</span></label>
                <input type="file" wire:model="fileImportPermission" class="form-control-file" accept=".xlsx,.xls,.csv">
                <small class="text-muted">Kolom yang didukung: <code>name</code>, <code>guard_name</code>.</small><br>
                @error('fileImportPermission') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="importPermission" wire:loading.attr="disabled" wire:confirm="Apakah anda yakin ingin mengimport data Permission?" class="btn btn-info btn-sm">
                    <i class="fas fa-upload mr-1"></i> Import
                </button>
                <button type="button" wire:click="$set('showImportPermissionModal', false)" class="btn btn-secondary btn-sm">Tutup</button>
            </x-slot>
        </x-modal>
    @endif
</div>
