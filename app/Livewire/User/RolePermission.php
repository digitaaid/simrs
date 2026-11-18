<?php

namespace App\Livewire\User;

use App\Exports\PermissionExport;
use App\Exports\RoleExport;
use App\Imports\PermissionImport;
use App\Imports\RoleImport;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermission extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public $searchRole = '';
    public $searchPermission = '';

    // Modal Role
    public $showRoleModal = false;
    public $roleId = null;
    public $roleName = '';
    public $selectedPermissions = [];

    // Modal Permission
    public $showPermissionModal = false;
    public $permissionId = null;
    public $permissionName = '';

    // Modal Import
    public $showImportRoleModal = false;
    public $fileImportRole;
    public $showImportPermissionModal = false;
    public $fileImportPermission;

    public function updatingSearchRole()
    {
        $this->resetPage('rolePage');
    }

    public function updatingSearchPermission()
    {
        $this->resetPage('permissionPage');
    }

    public function openCreateRole()
    {
        $this->resetValidation();
        $this->roleId = null;
        $this->roleName = '';
        $this->selectedPermissions = [];
        $this->showRoleModal = true;
    }

    public function openEditRole($id)
    {
        $this->resetValidation();
        $role = Role::with('permissions')->findOrFail($id);
        $this->roleId = $role->id;
        $this->roleName = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        $this->showRoleModal = true;
    }

    public function selectAllPermissions()
    {
        $this->selectedPermissions = Permission::orderBy('name')->pluck('name')->toArray();
    }

    public function clearAllPermissions()
    {
        $this->selectedPermissions = [];
    }

    public function saveRole()
    {
        $this->validate([
            'roleName' => 'required|string|max:255|unique:roles,name,' . ($this->roleId ?? 'NULL'),
        ]);

        $role = Role::updateOrCreate(
            ['id' => $this->roleId],
            ['name' => trim($this->roleName)]
        );
        $role->syncPermissions($this->selectedPermissions);

        ActivityLog::createLog(
            'Update/Create Role',
            auth()->user()->name . ' menyimpan data role ' . $role->name
        );

        $this->showRoleModal = false;
        flash('Role & Permission berhasil disimpan.', 'success');
    }

    public function deleteRole($id)
    {
        $role = Role::findOrFail($id);
        if ($role->users()->exists()) {
            ActivityLog::createLog(
                'Delete Role Gagal',
                auth()->user()->name . ' gagal menghapus data role ' . $role->name
            );
            flash('Role tidak bisa dihapus karena masih digunakan oleh user.', 'danger');
            return;
        }
        $role->delete();
        ActivityLog::createLog(
            'Delete Role',
            auth()->user()->name . ' menghapus data role ' . $role->name
        );
        flash('Role ' . $role->name . ' berhasil dihapus.', 'success');
    }

    public function exportRole()
    {
        try {
            $time = Carbon::now()->format('Y-m-d_H-i-s');
            ActivityLog::createLog(
                'Export Role',
                auth()->user()->name . ' mengekspor data role'
            );
            return Excel::download(new RoleExport, 'role_backup_' . $time . '.xlsx');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }

    public function openImportRole()
    {
        $this->resetValidation();
        $this->reset('fileImportRole');
        $this->showImportRoleModal = true;
    }

    public function importRole()
    {
        $this->validate([
            'fileImportRole' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new RoleImport, $this->fileImportRole->getRealPath());
            ActivityLog::createLog(
                'Import Role',
                auth()->user()->name . ' mengimpor data role'
            );
            $this->reset('fileImportRole');
            $this->showImportRoleModal = false;
            flash('Import Role berhasil.', 'success');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }

    public function openCreatePermission()
    {
        $this->resetValidation();
        $this->permissionId = null;
        $this->permissionName = '';
        $this->showPermissionModal = true;
    }

    public function openEditPermission($id)
    {
        $this->resetValidation();
        $p = Permission::findOrFail($id);
        $this->permissionId = $p->id;
        $this->permissionName = $p->name;
        $this->showPermissionModal = true;
    }

    public function savePermission()
    {
        $this->permissionName = Str::slug(trim($this->permissionName));
        $this->validate([
            'permissionName' => 'required|string|max:255|unique:permissions,name,' . ($this->permissionId ?? 'NULL'),
        ]);

        $permission = Permission::updateOrCreate(
            ['id' => $this->permissionId],
            ['name' => $this->permissionName]
        );

        ActivityLog::createLog(
            'Update/Create Permission',
            auth()->user()->name . ' telah menyimpan data permission ' . $permission->name
        );

        $this->showPermissionModal = false;
        flash('Permission berhasil disimpan.', 'success');
    }

    public function deletePermission($id)
    {
        $p = Permission::findOrFail($id);
        if ($p->roles()->exists()) {
            ActivityLog::createLog(
                'Delete Permission Gagal',
                auth()->user()->name . ' gagal menghapus data permission ' . $p->name
            );
            flash('Permission tidak bisa dihapus karena masih terhubung ke Role.', 'danger');
            return;
        }
        $p->delete();
        ActivityLog::createLog(
            'Delete Permission Berhasil',
            auth()->user()->name . ' telah menghapus data permission ' . $p->name
        );
        flash('Permission ' . $p->name . ' berhasil dihapus.', 'success');
    }

    public function exportPermission()
    {
        try {
            $time = Carbon::now()->format('Y-m-d_H-i-s');
            ActivityLog::createLog(
                'Export Permission',
                auth()->user()->name . ' telah mengekspor data permission'
            );
            return Excel::download(new PermissionExport, 'permission_backup_' . $time . '.xlsx');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }

    public function openImportPermission()
    {
        $this->resetValidation();
        $this->reset('fileImportPermission');
        $this->showImportPermissionModal = true;
    }

    public function importPermission()
    {
        $this->validate([
            'fileImportPermission' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new PermissionImport, $this->fileImportPermission->getRealPath());
            ActivityLog::createLog(
                'Import Permission',
                auth()->user()->name . ' telah mengimpor data permission'
            );
            $this->reset('fileImportPermission');
            $this->showImportPermissionModal = false;
            flash('Import Permission berhasil.', 'success');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }

    public function render()
    {
        $roles = Role::with('permissions')
            ->withCount('users')
            ->when($this->searchRole, fn($q) => $q->where('name', 'LIKE', "%{$this->searchRole}%"))
            ->orderBy('name', 'asc')
            ->paginate(10, ['*'], 'rolePage');

        $permissions = Permission::withCount('roles')
            ->with('roles')
            ->when($this->searchPermission, fn($q) => $q->where('name', 'LIKE', "%{$this->searchPermission}%"))
            ->orderBy('name', 'asc')
            ->paginate(10, ['*'], 'permissionPage');

        return view('livewire.user.role-permission', [
            'roles' => $roles,
            'permissions' => $permissions,
            'totalRoles' => Role::count(),
            'totalPermissions' => Permission::count(),
            'allPermissions' => Permission::orderBy('name')->pluck('name'),
        ])->title('Role & Permission');
    }
}
