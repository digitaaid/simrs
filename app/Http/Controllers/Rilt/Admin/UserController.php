<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Exports\PermissionExport;
use App\Exports\RoleExport;
use App\Exports\UserExport;
use App\Http\Controllers\Controller;
use App\Imports\PermissionImport;
use App\Imports\RoleImport;
use App\Imports\UserImport;
use App\Models\User;
use App\Notifications\AccountStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UserController extends Controller
{
    private const SORTABLE = ['id', 'name', 'role', 'email_verified_at', 'updated_at'];

    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $filterRole = (string) $request->query('role', '');
        $sortBy = in_array($request->query('sort'), self::SORTABLE, true) ? (string) $request->query('sort') : 'updated_at';
        $sortDirection = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $users = User::with('roles')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('users.name', 'LIKE', "%{$search}%")
                        ->orWhere('users.email', 'LIKE', "%{$search}%")
                        ->orWhere('users.username', 'LIKE', "%{$search}%");
                });
            })
            ->when($filterRole !== '', function ($q) use ($filterRole) {
                if ($filterRole === '__none__') {
                    $q->doesntHave('roles');
                } else {
                    $q->role($filterRole);
                }
            })
            ->when($sortBy === 'role', function ($q) use ($sortDirection) {
                $q->leftJoin('model_has_roles', function ($join) {
                    $join->on('users.id', '=', 'model_has_roles.model_id')
                        ->where('model_has_roles.model_type', '=', User::class);
                })
                    ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
                    ->select('users.*', 'roles.name as role_name')
                    ->orderBy('role_name', $sortDirection);
            }, function ($q) use ($sortBy, $sortDirection) {
                $q->orderBy('users.'.$sortBy, $sortDirection);
            })
            ->paginate(25)
            ->withQueryString()
            ->through(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'phone' => $u->phone,
                'email' => $u->email,
                'roles' => $u->roles->pluck('name')->values(),
                'verified' => $u->email_verified_at !== null,
                'verified_by' => $u->user_verify,
                'updated_at' => $u->updated_at?->format('Y-m-d H:i:s'),
            ]);

        $stats = Cache::remember('user_index_stats', 60, function () {
            return [
                'roleList' => Role::select('id', 'name')->withCount('users')->orderBy('name')->get()
                    ->map(fn ($r) => ['name' => $r->name, 'users_count' => $r->users_count])->all(),
                'users_total' => User::count(),
                'usersWithoutRoleCount' => User::doesntHave('roles')->count(),
                'permissions_total' => Permission::count(),
            ];
        });

        $roles = Role::with('permissions:id,name')
            ->withCount('users')
            ->orderBy('name')
            ->get()
            ->map(fn (Role $r) => [
                'id' => $r->id,
                'name' => $r->name,
                'users_count' => $r->users_count,
                'permissions' => $r->permissions->pluck('name')->sort()->values()->all(),
            ])
            ->all();

        $permissions = Permission::withCount('roles')
            ->orderBy('name')
            ->get()
            ->map(fn (Permission $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'roles_count' => $p->roles_count,
            ])
            ->all();

        return Inertia::render('admin/UserIndex', [
            'users' => $users,
            'filters' => ['search' => $search, 'role' => $filterRole, 'sort' => $sortBy, 'direction' => $sortDirection],
            'stats' => $stats,
            'roles' => $roles,
            'permissions' => $permissions,
            'currentUserId' => $request->user()->id,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $userId = $request->input('id');
        $isEdit = ! empty($userId);

        $rules = [
            'name' => 'required|string|max:255',
            'role' => 'required|string|exists:roles,name',
            'phone' => 'required|numeric',
            'email' => 'required|email|unique:users,email,'.($userId ?? 'NULL'),
            'username' => 'required|alpha_dash|unique:users,username,'.($userId ?? 'NULL'),
        ];

        if (! $isEdit || ! empty($request->input('password'))) {
            $rules['password'] = 'required|confirmed|min:6';
        }

        $data = $request->validate($rules);
        $actor = $request->user();

        $payload = [
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'username' => $data['username'],
            'pic' => $actor->name,
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        if ($isEdit) {
            $user = User::findOrFail($userId);
            $user->update($payload);
        } else {
            $user = User::create($payload);
        }

        $user->syncRoles([$data['role']]);
        Cache::forget('user_index_stats');

        activity('Update/Create User')->log($actor->name.' menyimpan user '.$user->name);

        return back()->with('success', 'Data User berhasil disimpan.');
    }

    public function toggleVerify(Request $request, User $user): RedirectResponse
    {
        $actorName = $request->user()->name;

        if ($user->email_verified_at) {
            $user->email_verified_at = null;
            $user->user_verify = null;
            $user->pic = $actorName;
            $user->save();
            $user->notify(new AccountStatusNotification(AccountStatusNotification::STATUS_DEACTIVATED, $actorName));
            activity('Verify User')->log($actorName.' membatalkan verifikasi user '.$user->name);

            return back()->with('warning', "Akun {$user->name} dinonaktifkan.");
        }

        $user->email_verified_at = now();
        $user->user_verify = $actorName;
        $user->pic = $actorName;
        $user->save();
        $user->notify(new AccountStatusNotification(AccountStatusNotification::STATUS_VERIFIED, $actorName));
        activity('Verify User')->log($actorName.' memverifikasi user '.$user->name);

        return back()->with('success', "Akun {$user->name} berhasil diverifikasi.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();
        Cache::forget('user_index_stats');

        activity('Delete User')->log($request->user()->name.' menghapus user '.$user->name);

        return back()->with('warning', "User {$user->name} berhasil dihapus.");
    }

    public function export(Request $request): BinaryFileResponse|RedirectResponse
    {
        try {
            activity('Export User')->log($request->user()->name.' mengekspor data user');

            return Excel::download(new UserExport, 'user_backup_'.now()->format('Y-m-d_H-i-s').'.xlsx');
        } catch (\Throwable $th) {
            return back()->with('error', 'Mohon maaf '.$th->getMessage());
        }
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['fileImport' => 'required|mimes:xlsx,xls,csv']);

        try {
            Excel::import(new UserImport, $request->file('fileImport')->getRealPath());
            Cache::forget('user_index_stats');
            activity('Import User')->log($request->user()->name.' mengimpor data user');

            return back()->with('success', 'Import User berhasil.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Mohon maaf '.$th->getMessage());
        }
    }

    public function saveRole(Request $request): RedirectResponse
    {
        $roleId = $request->input('id');
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,'.($roleId ?? 'NULL'),
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $role = Role::updateOrCreate(
            ['id' => $roleId ?: null],
            ['name' => trim($validated['name'])]
        );
        $role->syncPermissions($validated['permissions'] ?? []);
        Cache::forget('user_index_stats');

        activity('Update/Create Role')->log($request->user()->name.' menyimpan data role '.$role->name);

        return back()->with('success', 'Role & Permission berhasil disimpan.');
    }

    public function destroyRole(Request $request, Role $role): RedirectResponse
    {
        $actorName = $request->user()->name;
        if ($role->users()->exists()) {
            activity('Delete Role Gagal')->log($actorName.' gagal menghapus data role '.$role->name);

            return back()->with('error', 'Role tidak bisa dihapus karena masih digunakan oleh user.');
        }

        $roleName = $role->name;
        $role->delete();
        Cache::forget('user_index_stats');
        activity('Delete Role')->log($actorName.' menghapus data role '.$roleName);

        return back()->with('success', "Role {$roleName} berhasil dihapus.");
    }

    public function exportRole(Request $request): BinaryFileResponse|RedirectResponse
    {
        try {
            activity('Export Role')->log($request->user()->name.' mengekspor data role');

            return Excel::download(new RoleExport, 'role_backup_'.now()->format('Y-m-d_H-i-s').'.xlsx');
        } catch (\Throwable $th) {
            return back()->with('error', 'Mohon maaf '.$th->getMessage());
        }
    }

    public function importRole(Request $request): RedirectResponse
    {
        $request->validate(['fileImportRole' => 'required|mimes:xlsx,xls,csv']);

        try {
            Excel::import(new RoleImport, $request->file('fileImportRole')->getRealPath());
            Cache::forget('user_index_stats');
            activity('Import Role')->log($request->user()->name.' mengimpor data role');

            return back()->with('success', 'Import Role berhasil.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Mohon maaf '.$th->getMessage());
        }
    }

    public function savePermission(Request $request): RedirectResponse
    {
        $permissionId = $request->input('id');
        $slugName = Str::slug(trim((string) $request->input('name', '')));
        $request->merge(['name' => $slugName]);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,'.($permissionId ?? 'NULL'),
        ]);

        $permission = Permission::updateOrCreate(
            ['id' => $permissionId ?: null],
            ['name' => $validated['name']]
        );
        Cache::forget('user_index_stats');

        activity('Update/Create Permission')->log($request->user()->name.' telah menyimpan data permission '.$permission->name);

        return back()->with('success', 'Permission berhasil disimpan.');
    }

    public function destroyPermission(Request $request, Permission $permission): RedirectResponse
    {
        $actorName = $request->user()->name;
        if ($permission->roles()->exists()) {
            activity('Delete Permission Gagal')->log($actorName.' gagal menghapus data permission '.$permission->name);

            return back()->with('error', 'Permission tidak bisa dihapus karena masih terhubung ke Role.');
        }

        $permissionName = $permission->name;
        $permission->delete();
        Cache::forget('user_index_stats');
        activity('Delete Permission Berhasil')->log($actorName.' telah menghapus data permission '.$permissionName);

        return back()->with('success', "Permission {$permissionName} berhasil dihapus.");
    }

    public function exportPermission(Request $request): BinaryFileResponse|RedirectResponse
    {
        try {
            activity('Export Permission')->log($request->user()->name.' telah mengekspor data permission');

            return Excel::download(new PermissionExport, 'permission_backup_'.now()->format('Y-m-d_H-i-s').'.xlsx');
        } catch (\Throwable $th) {
            return back()->with('error', 'Mohon maaf '.$th->getMessage());
        }
    }

    public function importPermission(Request $request): RedirectResponse
    {
        $request->validate(['fileImportPermission' => 'required|mimes:xlsx,xls,csv']);

        try {
            Excel::import(new PermissionImport, $request->file('fileImportPermission')->getRealPath());
            Cache::forget('user_index_stats');
            activity('Import Permission')->log($request->user()->name.' telah mengimpor data permission');

            return back()->with('success', 'Import Permission berhasil.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Mohon maaf '.$th->getMessage());
        }
    }
}
