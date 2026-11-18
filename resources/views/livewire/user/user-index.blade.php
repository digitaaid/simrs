<div>
    <x-flash-message />
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <x-adminlte-small-box title="{{ $users_total }}" text="User Terdaftar" theme="success" icon="fas fa-users" />
        </div>
        <div class="col-12">
            <x-adminlte-card title="Data User Sistem" theme="primary" theme-mode="outline" icon="fas fa-users-cog">
                <div class="row mb-3">
                    <div class="col-md-5 mb-2 mb-md-0">
                        <button wire:click="openCreate" class="btn btn-sm btn-success">
                            <i class="fas fa-plus mr-1"></i> Tambah User
                        </button>
                        @if (\Illuminate\Support\Facades\Route::has('user_synchronize'))
                            <a href="{{ route('user_synchronize') }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-sync mr-1"></i> Synchronize
                            </a>
                        @endif
                        <button type="button" wire:click="export" wire:confirm="Apakah anda yakin ingin export data User?" class="btn btn-sm btn-primary">
                            <i class="fas fa-file-export mr-1"></i> Export
                        </button>
                        <button type="button" wire:click="openImport" class="btn btn-sm btn-info">
                            <i class="fas fa-file-import mr-1"></i> Import
                        </button>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <select wire:model.live="filterRole" class="form-control form-control-sm">
                            <option value="">-- Semua Role --</option>
                            @foreach ($roleList as $r)
                                <option value="{{ $r->name }}">{{ $r->name }} ({{ $r->users_count }})</option>
                            @endforeach
                            <option value="__none__">-- Tanpa Role --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" wire:model.live.debounce.300ms="search" class="form-control"
                                placeholder="Pencarian Nama / Username / Email...">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover text-nowrap mb-2">
                        <thead class="bg-light">
                            <tr>
                                <th>ID</th>
                                <th wire:click="sort('name')" style="cursor: pointer;">
                                    Nama
                                    @if ($sortBy === 'name')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} float-right mt-1"></i>
                                    @endif
                                </th>
                                <th>Username</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th wire:click="sort('role')" style="cursor: pointer;">
                                    Role
                                    @if ($sortBy === 'role')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} float-right mt-1"></i>
                                    @endif
                                </th>
                                <th wire:click="sort('email_verified_at')" style="cursor: pointer;">
                                    Verifikasi
                                    @if ($sortBy === 'email_verified_at')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} float-right mt-1"></i>
                                    @endif
                                </th>
                                <th wire:click="sort('updated_at')" style="cursor: pointer;">
                                    Updated
                                    @if ($sortBy === 'updated_at')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} float-right mt-1"></i>
                                    @endif
                                </th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $item)
                                <tr wire:key="usr-{{ $item->id }}">
                                    <td>{{ $item->id }}</td>
                                    <td class="font-weight-bold">{{ $item->name }}</td>
                                    <td><code>{{ $item->username }}</code></td>
                                    <td>{{ $item->phone }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>
                                        @forelse ($item->roles as $r)
                                            <span class="badge badge-success">{{ $r->name }}</span>
                                        @empty
                                            <span class="text-muted">-</span>
                                        @endforelse
                                    </td>
                                    <td>
                                        @if ($item->email_verified_at)
                                            <span class="badge badge-primary"><i class="fas fa-user-check mr-1"></i>Verified</span>
                                            <small class="text-muted">
                                                {{ $item->relationLoaded('verificator') ? ($item->verificator->name ?? '') : ($item->user_verify ?? '') }}
                                            </small>
                                        @else
                                            <span class="badge badge-danger"><i class="fas fa-user-times mr-1"></i>Unverified</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->updated_at }}</td>
                                    <td>
                                        <button wire:click="openEdit({{ $item->id }})" class="btn btn-xs btn-warning" title="Edit User">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button wire:click="toggleVerify({{ $item->id }})"
                                            wire:confirm="{{ $item->email_verified_at ? 'Batalkan verifikasi' : 'Verifikasi' }} user {{ $item->name }}?"
                                            class="btn btn-xs btn-{{ $item->email_verified_at ? 'secondary' : 'success' }}"
                                            title="{{ $item->email_verified_at ? 'Batalkan Verifikasi' : 'Verifikasi User' }}">
                                            <i class="fas fa-{{ $item->email_verified_at ? 'user-times' : 'user-check' }}"></i>
                                        </button>
                                        @if (!$item->email_verified_at && $item->id !== auth()->id())
                                            <button wire:click="delete({{ $item->id }})"
                                                wire:confirm="Hapus user {{ $item->name }}?"
                                                class="btn btn-xs btn-danger" title="Hapus User">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada user ditemukan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Menampilkan {{ $users->count() }} dari {{ $users->total() }} user</small>
                    {{ $users->links() }}
                </div>
            </x-adminlte-card>
        </div>
    </div>

    @if ($showModal)
        <x-modal title="{{ $isEdit ? 'Edit User: ' . $name : 'Tambah User Baru' }}" icon="fas fa-user" theme="success" closeAction="$set('showModal', false)">
            <div class="form-group mb-2">
                <label>Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" wire:model="name" class="form-control form-control-sm">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group mb-2">
                <label>Role / Jabatan <span class="text-danger">*</span></label>
                <select wire:model="role" class="form-control form-control-sm">
                    <option value="">-- Pilih Role --</option>
                    @foreach ($roles as $r)
                        <option value="{{ $r }}">{{ $r }}</option>
                    @endforeach
                </select>
                @error('role') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group mb-2">
                <label>Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                <input type="text" wire:model="phone" class="form-control form-control-sm">
                @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group mb-2">
                <label>Email <span class="text-danger">*</span></label>
                <input type="email" wire:model="email" class="form-control form-control-sm">
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group mb-2">
                <label>Username <span class="text-danger">*</span></label>
                <input type="text" wire:model="username" class="form-control form-control-sm">
                @error('username') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group mb-2">
                <label>Password {{ $isEdit ? '(Kosongkan jika tidak diubah)' : '*' }}</label>
                <input type="password" wire:model="password" class="form-control form-control-sm">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group mb-2">
                <label>Konfirmasi Password</label>
                <input type="password" wire:model="password_confirmation" class="form-control form-control-sm">
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="save" class="btn btn-success btn-sm">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
                <button type="button" wire:click="$set('showModal', false)" class="btn btn-secondary btn-sm">Batal</button>
            </x-slot>
        </x-modal>
    @endif

    @if ($showImportModal)
        <x-modal title="Import Data User" icon="fas fa-file-import" theme="info" closeAction="$set('showImportModal', false)">
            <div class="form-group mb-2">
                <label>File Excel (.xlsx / .xls / .csv) <span class="text-danger">*</span></label>
                <input type="file" wire:model="fileImport" class="form-control-file" accept=".xlsx,.xls,.csv">
                <small class="text-muted">Kolom wajib: <code>username</code>, <code>email</code>. Opsional: <code>name</code>, <code>phone</code>, <code>password</code>, <code>roles</code>.</small><br>
                @error('fileImport') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="import" wire:loading.attr="disabled" wire:confirm="Apakah anda yakin ingin mengimport data User?" class="btn btn-info btn-sm">
                    <i class="fas fa-upload mr-1"></i> Import
                </button>
                <button type="button" wire:click="$set('showImportModal', false)" class="btn btn-secondary btn-sm">Tutup</button>
            </x-slot>
        </x-modal>
    @endif
</div>
