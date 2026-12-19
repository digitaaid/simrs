<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SidebarPermissionAuditService
{
    /**
     * Audit kelengkapan user, role, dan permission terhadap konfigurasi menu sidebar di config/adminlte.php.
     *
     * @return array<string, mixed>
     */
    public function audit(?string $simulateRole = null, ?int $simulateUserId = null): array
    {
        $menu = config('adminlte.menu', []);
        $rawItems = $this->extractSidebarItems(is_array($menu) ? $menu : []);

        $hasRolesTable = Schema::hasTable('roles');
        $hasPermissionsTable = Schema::hasTable('permissions');
        $hasUsersTable = Schema::hasTable('users');

        $permissionsByName = $hasPermissionsTable
            ? Permission::query()->with('roles:id,name')->get()->keyBy('name')
            : collect();

        $roles = $hasRolesTable
            ? Role::query()->with('permissions:id,name')->withCount('users')->orderBy('name')->get()
            : collect();

        $roleUserCounts = $roles->pluck('users_count', 'name')->all();

        $simulatedPermissions = null;
        $simulationLabel = null;

        if ($simulateUserId !== null && $hasUsersTable) {
            $user = User::query()->with('roles.permissions', 'permissions')->find($simulateUserId);
            if ($user) {
                $simulatedPermissions = $user->getAllPermissions()->pluck('name')->all();
                $simulationLabel = 'User: ' . $user->name . ' (' . ($user->roles->pluck('name')->implode(', ') ?: 'Tanpa Role') . ')';
            }
        } elseif ($simulateRole !== null && $simulateRole !== '' && $hasRolesTable) {
            $role = $roles->firstWhere('name', $simulateRole);
            if ($role) {
                $simulatedPermissions = $role->permissions->pluck('name')->all();
                $simulationLabel = 'Role: ' . $role->name;
            }
        }

        $items = [];
        $uniqueSidebarPermissions = [];
        $missingInDb = [];
        $unassignedToRole = [];
        $withoutCanCount = 0;
        $completeCount = 0;

        foreach ($rawItems as $item) {
            $cans = $item['can'];
            foreach ($cans as $perm) {
                $uniqueSidebarPermissions[$perm] = true;
            }

            if (count($cans) === 0) {
                $status = 'no_can';
                $statusLabel = 'Tanpa Permission';
                $withoutCanCount++;
                $missingPerms = [];
                $unassignedPerms = [];
                $matchedRoles = [];
            } else {
                $missingPerms = [];
                $unassignedPerms = [];
                $matchedRolesMap = [];

                foreach ($cans as $perm) {
                    $permModel = $permissionsByName->get($perm);
                    if (! $permModel) {
                        $missingPerms[] = $perm;
                        $missingInDb[$perm] = true;
                        continue;
                    }

                    if ($permModel->roles->isEmpty()) {
                        $unassignedPerms[] = $perm;
                        $unassignedToRole[$perm] = true;
                    } else {
                        foreach ($permModel->roles as $r) {
                            $matchedRolesMap[$r->name] = $roleUserCounts[$r->name] ?? 0;
                        }
                    }
                }

                $matchedRoles = [];
                foreach ($matchedRolesMap as $rName => $uCount) {
                    $matchedRoles[] = ['name' => $rName, 'users_count' => $uCount];
                }

                if (count($missingPerms) > 0) {
                    $status = 'missing_db';
                    $statusLabel = 'Belum di DB';
                } elseif (count($matchedRoles) === 0 && count($unassignedPerms) > 0) {
                    $status = 'no_role';
                    $statusLabel = 'Belum Ada Role';
                } else {
                    $status = 'ok';
                    $statusLabel = 'Lengkap';
                    $completeCount++;
                }
            }

            $canAccess = null;
            if ($simulatedPermissions !== null) {
                if (count($cans) === 0) {
                    $canAccess = true;
                } else {
                    $canAccess = count(array_intersect($cans, $simulatedPermissions)) > 0;
                }
            }

            $items[] = [
                'label' => $item['label'],
                'url' => $item['url'],
                'is_parent' => $item['is_parent'],
                'can' => $cans,
                'status' => $status,
                'status_label' => $statusLabel,
                'missing_perms' => $missingPerms,
                'unassigned_perms' => $unassignedPerms,
                'roles' => $matchedRoles,
                'can_access' => $canAccess,
            ];
        }

        $dbPermissionNames = $permissionsByName->keys()->all();
        $sidebarPermissionNames = array_keys($uniqueSidebarPermissions);
        sort($sidebarPermissionNames);

        $unusedInSidebar = array_values(array_diff($dbPermissionNames, $sidebarPermissionNames));
        sort($unusedInSidebar);

        $roleSummaries = $roles->map(static function (Role $role): array {
            return [
                'id' => $role->id,
                'name' => $role->name,
                'permissions_count' => $role->permissions->count(),
                'users_count' => (int) $role->users_count,
                'status' => $role->permissions->count() > 0 && $role->users_count > 0
                    ? 'ok'
                    : ($role->permissions->count() === 0 ? 'no_permission' : 'no_user'),
            ];
        })->all();

        $usersWithoutRoleCount = $hasUsersTable
            ? User::query()->doesntHave('roles')->count()
            : 0;

        $totalUsers = $hasUsersTable ? User::query()->count() : 0;

        return [
            'summary' => [
                'total_menu_items' => count($items),
                'complete_items' => $completeCount,
                'missing_db_count' => count($missingInDb),
                'unassigned_role_count' => count($unassignedToRole),
                'without_can_count' => $withoutCanCount,
                'unique_sidebar_permissions' => count($sidebarPermissionNames),
                'db_permissions' => count($dbPermissionNames),
                'unused_in_sidebar_count' => count($unusedInSidebar),
                'total_roles' => $roles->count(),
                'total_users' => $totalUsers,
                'users_without_role' => $usersWithoutRoleCount,
            ],
            'missing_permissions' => array_keys($missingInDb),
            'unassigned_permissions' => array_keys($unassignedToRole),
            'unused_in_sidebar' => $unusedInSidebar,
            'items' => $items,
            'roles' => $roleSummaries,
            'simulation_label' => $simulationLabel,
        ];
    }

    /**
     * Ekstrak seluruh item menu sidebar (abaikan topnav, search, dan header) secara rekursif.
     *
     * @param  array<int, mixed>  $menu
     * @return array<int, array<string, mixed>>
     */
    protected function extractSidebarItems(array $menu, string $prefix = ''): array
    {
        $items = [];

        foreach ($menu as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            if (isset($entry['header'])) {
                continue;
            }

            if (! empty($entry['topnav']) || ! empty($entry['topnav_right']) || ! empty($entry['topnav_user'])) {
                continue;
            }

            if (in_array($entry['type'] ?? '', ['navbar-search', 'fullscreen-widget', 'sidebar-menu-search'], true)) {
                continue;
            }

            $text = trim((string) ($entry['text'] ?? ''));
            $hasSubmenu = ! empty($entry['submenu']) && is_array($entry['submenu']);
            $url = $entry['url'] ?? ($entry['route'] ?? null);
            $hasAction = array_key_exists('url', $entry) || array_key_exists('route', $entry);
            $cans = isset($entry['can']) ? array_values(array_filter(array_map('strval', (array) $entry['can']))) : [];

            // Abaikan pembatas teks murni tanpa url/route/submenu/can (mis. ['text' => 'Menu Utama'])
            if (! $hasSubmenu && ! $hasAction && count($cans) === 0) {
                continue;
            }

            $label = $prefix !== '' ? $prefix . ' > ' . ($text !== '' ? $text : '-') : ($text !== '' ? $text : '-');

            if ($hasAction || count($cans) > 0) {
                $items[] = [
                    'label' => $label,
                    'url' => $url !== null ? (string) $url : '-',
                    'is_parent' => $hasSubmenu,
                    'can' => $cans,
                ];
            }

            if ($hasSubmenu) {
                $items = array_merge($items, $this->extractSidebarItems($entry['submenu'], $label));
            }
        }

        return $items;
    }
}
