<?php

namespace App\Livewire\User;

use App\Exports\UserExport;
use App\Imports\UserImport;
use App\Models\User;
use App\Notifications\AccountStatusNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserIndex extends Component
{
    use WithFileUploads, WithPagination;

    #[Url]
    public $search = '';

    #[Url]
    public $filterRole = '';

    public $sortBy = 'updated_at';

    public $sortDirection = 'desc';

    public $perPage = 25;

    public $showModal = false;

    public $isEdit = false;

    public $showImportModal = false;

    public $modalRole = false;

    public $modalPermission = false;

    public $fileImport;

    public $userId = null;

    public $name = '';

    public $role = '';

    public $phone = '';

    public $email = '';

    public $username = '';

    public $password = '';

    public $password_confirmation = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterRole()
    {
        $this->resetPage();
    }

    public function openModalRole()
    {
        $this->modalRole = true;
    }

    public function closeModalRole()
    {
        $this->modalRole = false;
        Cache::forget('user_index_stats');
    }

    public function openModalPermission()
    {
        $this->modalPermission = true;
    }

    public function closeModalPermission()
    {
        $this->modalPermission = false;
        Cache::forget('user_index_stats');
    }

    public function resetFilter()
    {
        $this->reset(['search', 'filterRole']);
        $this->resetPage();
    }

    public function sort($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortBy = $field;
    }

    public function openCreate()
    {
        $this->resetValidation();
        $this->isEdit = false;
        $this->userId = null;
        $this->name = '';
        $this->role = '';
        $this->phone = '';
        $this->email = '';
        $this->username = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $this->resetValidation();
        $u = User::with('roles')->findOrFail($id);
        $this->isEdit = true;
        $this->userId = $u->id;
        $this->name = $u->name;
        $this->role = $u->roles->first()->name ?? '';
        $this->phone = $u->phone;
        $this->email = $u->email;
        $this->username = $u->username;
        $this->password = '';
        $this->password_confirmation = '';
        $this->showModal = true;
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'role' => 'required|string',
            'phone' => 'required|numeric',
            'email' => 'required|email|unique:users,email,'.($this->userId ?? 'NULL'),
            'username' => 'required|alpha_dash|unique:users,username,'.($this->userId ?? 'NULL'),
        ];

        if (! $this->isEdit || ! empty($this->password)) {
            $rules['password'] = 'required|confirmed|min:6';
        }

        $this->validate($rules);

        $payload = [
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'username' => $this->username,
            'pic' => Auth::user()->name,
        ];

        if (! empty($this->password)) {
            $payload['password'] = Hash::make($this->password);
        }

        if ($this->isEdit && $this->userId) {
            $user = User::findOrFail($this->userId);
            $user->update($payload);
        } else {
            $user = User::create($payload);
        }

        $user->syncRoles([$this->role]);
        Cache::forget('user_index_stats');

        activity('Update/Create User')->log(Auth::user()->name.' menyimpan user '.$user->name);

        $this->showModal = false;
        flash('Data User berhasil disimpan.', 'success');
    }

    public function toggleVerify($id)
    {
        $user = User::findOrFail($id);
        $actorName = Auth::user()->name;

        if ($user->email_verified_at) {
            $user->email_verified_at = null;
            $user->user_verify = null;
            $user->pic = $actorName;
            $user->save();
            $user->notify(new AccountStatusNotification(AccountStatusNotification::STATUS_DEACTIVATED, $actorName));
            activity('Verify User')->log($actorName.' membatalkan verifikasi user '.$user->name);
            flash("Akun {$user->name} dinonaktifkan.", 'warning');
        } else {
            $user->email_verified_at = Carbon::now();
            $user->user_verify = $actorName;
            $user->pic = $actorName;
            $user->save();
            $user->notify(new AccountStatusNotification(AccountStatusNotification::STATUS_VERIFIED, $actorName));
            activity('Verify User')->log($actorName.' memverifikasi user '.$user->name);
            flash("Akun {$user->name} berhasil diverifikasi.", 'success');
        }
    }

    public function delete($id)
    {
        if ($id == Auth::id()) {
            flash('Tidak dapat menghapus akun sendiri.', 'danger');

            return;
        }
        $user = User::findOrFail($id);
        $user->delete();
        Cache::forget('user_index_stats');

        activity('Delete User')->log(Auth::user()->name.' menghapus user '.$user->name);

        flash("User {$user->name} berhasil dihapus.", 'warning');
    }

    public function export()
    {
        try {
            $time = Carbon::now()->format('Y-m-d_H-i-s');
            activity('Export User')->log(Auth::user()->name.' mengekspor data user');

            return Excel::download(new UserExport, 'user_backup_'.$time.'.xlsx');
        } catch (\Throwable $th) {
            flash('Mohon maaf '.$th->getMessage(), 'danger');
        }
    }

    public function openImport()
    {
        $this->resetValidation();
        $this->reset('fileImport');
        $this->showImportModal = true;
    }

    public function import()
    {
        $this->validate([
            'fileImport' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new UserImport, $this->fileImport->getRealPath());
            Cache::forget('user_index_stats');
            activity('Import User')->log(Auth::user()->name.' mengimpor data user');
            $this->reset('fileImport');
            $this->showImportModal = false;
            flash('Import User berhasil.', 'success');
        } catch (\Throwable $th) {
            flash('Mohon maaf '.$th->getMessage(), 'danger');
        }
    }

    public function render()
    {
        $users = User::with('roles')
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('users.name', 'LIKE', "%{$this->search}%")
                        ->orWhere('users.email', 'LIKE', "%{$this->search}%")
                        ->orWhere('users.username', 'LIKE', "%{$this->search}%");
                });
            })
            ->when($this->filterRole, function ($q) {
                if ($this->filterRole === '__none__') {
                    $q->doesntHave('roles');
                } else {
                    $q->role($this->filterRole);
                }
            })
            ->when($this->sortBy === 'role', function ($q) {
                $q->leftJoin('model_has_roles', function ($join) {
                    $join->on('users.id', '=', 'model_has_roles.model_id')
                        ->where('model_has_roles.model_type', '=', User::class);
                })
                    ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
                    ->select('users.*', 'roles.name as role_name')
                    ->orderBy('role_name', $this->sortDirection);
            }, function ($q) {
                $q->orderBy('users.'.$this->sortBy, $this->sortDirection);
            })
            ->paginate($this->perPage);

        $stats = Cache::remember('user_index_stats', 60, function () {
            $roleList = Role::select('id', 'name')
                ->withCount('users')
                ->orderBy('name')
                ->get();

            return [
                'roleList' => $roleList,
                'users_total' => User::count(),
                'usersWithoutRoleCount' => User::doesntHave('roles')->count(),
                'permissions_total' => Permission::count(),
            ];
        });

        $roleList = $stats['roleList'];

        return view('livewire.user.user-index', [
            'users' => $users,
            'users_total' => $stats['users_total'],
            'usersWithoutRoleCount' => $stats['usersWithoutRoleCount'],
            'permissions_total' => $stats['permissions_total'],
            'roles' => $roleList->pluck('name'),
            'roleList' => $roleList,
        ])->title('User Management');
    }
}
