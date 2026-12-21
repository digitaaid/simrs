import { router } from '@inertiajs/react';
import React, { useMemo, useState } from 'react';
import { PencilIcon, Trash2Icon } from '@/components/layout/Icons';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltIconDangerClass,
    riltIconEditClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { showRiltToast } from '@/lib/toast';

export interface RoleRow {
    id: number;
    name: string;
    users_count: number;
    permissions: string[];
}

export interface PermissionRow {
    id: number;
    name: string;
    roles_count: number;
}

interface Props {
    roles: RoleRow[];
    permissions: PermissionRow[];
    openRoleManager: boolean;
    onCloseRoleManager: () => void;
    openPermissionManager: boolean;
    onClosePermissionManager: () => void;
}

const PER_PAGE = 10;

export function RolePermissionModals({
    roles,
    permissions,
    openRoleManager,
    onCloseRoleManager,
    openPermissionManager,
    onClosePermissionManager,
}: Props) {
    // Role Manager state
    const [searchRole, setSearchRole] = useState('');
    const [rolePage, setRolePage] = useState(1);
    const [showRoleForm, setShowRoleForm] = useState(false);
    const [roleId, setRoleId] = useState<number | null>(null);
    const [roleName, setRoleName] = useState('');
    const [selectedPermissions, setSelectedPermissions] = useState<string[]>([]);
    const [permFilterInRole, setPermFilterInRole] = useState('');
    const [roleErrors, setRoleErrors] = useState<Record<string, string>>({});
    const [showImportRole, setShowImportRole] = useState(false);
    const [fileRole, setFileRole] = useState<File | null>(null);

    // Permission Manager state
    const [searchPermission, setSearchPermission] = useState('');
    const [permissionPage, setPermissionPage] = useState(1);
    const [showPermissionForm, setShowPermissionForm] = useState(false);
    const [permissionId, setPermissionId] = useState<number | null>(null);
    const [permissionName, setPermissionName] = useState('');
    const [permErrors, setPermErrors] = useState<Record<string, string>>({});
    const [showImportPermission, setShowImportPermission] = useState(false);
    const [filePermission, setFilePermission] = useState<File | null>(null);

    const [busy, setBusy] = useState(false);

    const filteredRoles = useMemo(() => {
        const q = searchRole.trim().toLowerCase();
        return q ? roles.filter((r) => r.name.toLowerCase().includes(q)) : roles;
    }, [roles, searchRole]);

    const roleTotalPages = Math.max(1, Math.ceil(filteredRoles.length / PER_PAGE));
    const safeRolePage = Math.min(rolePage, roleTotalPages);
    const pagedRoles = filteredRoles.slice((safeRolePage - 1) * PER_PAGE, safeRolePage * PER_PAGE);

    const filteredPermissions = useMemo(() => {
        const q = searchPermission.trim().toLowerCase();
        return q ? permissions.filter((p) => p.name.toLowerCase().includes(q)) : permissions;
    }, [permissions, searchPermission]);

    const permTotalPages = Math.max(1, Math.ceil(filteredPermissions.length / PER_PAGE));
    const safePermPage = Math.min(permissionPage, permTotalPages);
    const pagedPermissions = filteredPermissions.slice(
        (safePermPage - 1) * PER_PAGE,
        safePermPage * PER_PAGE,
    );

    const permissionOptionsInRole = useMemo(() => {
        const q = permFilterInRole.trim().toLowerCase();
        return q ? permissions.filter((p) => p.name.toLowerCase().includes(q)) : permissions;
    }, [permissions, permFilterInRole]);

    const openCreateRole = () => {
        setRoleErrors({});
        setRoleId(null);
        setRoleName('');
        setSelectedPermissions([]);
        setPermFilterInRole('');
        setShowRoleForm(true);
    };

    const openEditRole = (r: RoleRow) => {
        setRoleErrors({});
        setRoleId(r.id);
        setRoleName(r.name);
        setSelectedPermissions(r.permissions);
        setPermFilterInRole('');
        setShowRoleForm(true);
    };

    const togglePermSelection = (name: string) => {
        setSelectedPermissions((prev) =>
            prev.includes(name) ? prev.filter((item) => item !== name) : [...prev, name],
        );
    };

    const submitRole = (e: React.FormEvent) => {
        e.preventDefault();
        router.post(
            '/rilt/role',
            { id: roleId, name: roleName, permissions: selectedPermissions },
            {
                preserveScroll: true,
                onStart: () => setBusy(true),
                onFinish: () => setBusy(false),
                onError: (errs) => setRoleErrors(errs as Record<string, string>),
                onSuccess: () => setShowRoleForm(false),
            },
        );
    };

    const deleteRole = (r: RoleRow) => {
        if (confirm(`Hapus role ${r.name}?`)) {
            router.delete(`/rilt/role/${r.id}`, { preserveScroll: true });
        }
    };

    const submitImportRole = () => {
        if (!fileRole) {
            setRoleErrors({ fileImportRole: 'File wajib dipilih.' });
            showRiltToast('warning', 'Pilih file import role terlebih dahulu.');
            return;
        }
        if (!confirm('Apakah anda yakin ingin mengimport data Role?')) {
            return;
        }
        router.post(
            '/rilt/role/import',
            { fileImportRole: fileRole },
            {
                forceFormData: true,
                preserveScroll: true,
                onStart: () => setBusy(true),
                onFinish: () => setBusy(false),
                onError: (errs) => setRoleErrors(errs as Record<string, string>),
                onSuccess: () => {
                    setShowImportRole(false);
                    setFileRole(null);
                },
            },
        );
    };

    const openCreatePermission = () => {
        setPermErrors({});
        setPermissionId(null);
        setPermissionName('');
        setShowPermissionForm(true);
    };

    const openEditPermission = (p: PermissionRow) => {
        setPermErrors({});
        setPermissionId(p.id);
        setPermissionName(p.name);
        setShowPermissionForm(true);
    };

    const submitPermission = (e: React.FormEvent) => {
        e.preventDefault();
        router.post(
            '/rilt/permission',
            { id: permissionId, name: permissionName },
            {
                preserveScroll: true,
                onStart: () => setBusy(true),
                onFinish: () => setBusy(false),
                onError: (errs) => setPermErrors(errs as Record<string, string>),
                onSuccess: () => setShowPermissionForm(false),
            },
        );
    };

    const deletePermission = (p: PermissionRow) => {
        if (confirm(`Hapus permission ${p.name}?`)) {
            router.delete(`/rilt/permission/${p.id}`, { preserveScroll: true });
        }
    };

    const submitImportPermission = () => {
        if (!filePermission) {
            setPermErrors({ fileImportPermission: 'File wajib dipilih.' });
            showRiltToast('warning', 'Pilih file import permission terlebih dahulu.');
            return;
        }
        if (!confirm('Apakah anda yakin ingin mengimport data Permission?')) {
            return;
        }
        router.post(
            '/rilt/permission/import',
            { fileImportPermission: filePermission },
            {
                forceFormData: true,
                preserveScroll: true,
                onStart: () => setBusy(true),
                onFinish: () => setBusy(false),
                onError: (errs) => setPermErrors(errs as Record<string, string>),
                onSuccess: () => {
                    setShowImportPermission(false);
                    setFilePermission(null);
                },
            },
        );
    };

    return (
        <>
            {/* Manajemen Role Modal */}
            <Modal
                open={openRoleManager}
                onClose={onCloseRoleManager}
                title="Manajemen Role"
                subtitle={`Total ${roles.length} role terdaftar`}
                size="xl"
                footer={
                    <button type="button" className={riltButtonSecondaryClass} onClick={onCloseRoleManager}>
                        Tutup
                    </button>
                }
            >
                <div className="space-y-3">
                    <div className="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div className="flex flex-wrap gap-2">
                            <button type="button" className={riltButtonPrimaryClass} onClick={openCreateRole}>
                                Tambah Role
                            </button>
                            <a
                                href="/rilt/role/export"
                                className={riltButtonSecondaryClass}
                                onClick={(e) => {
                                    if (!confirm('Apakah anda yakin ingin export data Role?')) {
                                        e.preventDefault();
                                    }
                                }}
                            >
                                Export
                            </a>
                            <button
                                type="button"
                                className={riltButtonSecondaryClass}
                                onClick={() => {
                                    setRoleErrors({});
                                    setFileRole(null);
                                    setShowImportRole(true);
                                }}
                            >
                                Import
                            </button>
                        </div>
                        <input
                            className={`${riltInputClass} sm:max-w-xs`}
                            placeholder="Cari Role..."
                            value={searchRole}
                            onChange={(e) => {
                                setSearchRole(e.target.value);
                                setRolePage(1);
                            }}
                        />
                    </div>

                    <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800">
                        <table className="w-full border-collapse text-left text-xs">
                            <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                                <tr>
                                    <th className="w-10 border-b border-slate-200 px-3 py-2 dark:border-slate-800">#</th>
                                    <th className="border-b border-slate-200 px-3 py-2 dark:border-slate-800">Role</th>
                                    <th className="border-b border-slate-200 px-3 py-2 dark:border-slate-800">
                                        Permissions
                                    </th>
                                    <th className="w-16 border-b border-slate-200 px-3 py-2 text-center dark:border-slate-800">
                                        Users
                                    </th>
                                    <th className="w-20 border-b border-slate-200 px-3 py-2 dark:border-slate-800">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                {pagedRoles.length === 0 ? (
                                    <tr>
                                        <td colSpan={5} className="px-3 py-6 text-center text-slate-500">
                                            Tidak ada role ditemukan.
                                        </td>
                                    </tr>
                                ) : (
                                    pagedRoles.map((r, idx) => (
                                        <tr key={r.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                            <td className="px-3 py-2 text-slate-500">
                                                {(safeRolePage - 1) * PER_PAGE + idx + 1}
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-2 font-semibold text-slate-900 dark:text-slate-100">
                                                {r.name}
                                            </td>
                                            <td className="px-3 py-2">
                                                {r.permissions.length > 0 ? (
                                                    <div className="flex flex-wrap gap-1">
                                                        {r.permissions.map((p) => (
                                                            <span
                                                                key={p}
                                                                className="rounded bg-amber-100 px-1.5 py-0.5 text-[11px] text-amber-800 dark:bg-amber-900/40 dark:text-amber-200"
                                                            >
                                                                {p}
                                                            </span>
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <span className="text-slate-400">-</span>
                                                )}
                                            </td>
                                            <td className="px-3 py-2 text-center">{r.users_count}</td>
                                            <td className="whitespace-nowrap px-3 py-2">
                                                <div className="flex items-center gap-1">
                                                    <button
                                                        type="button"
                                                        title="Edit role"
                                                        aria-label={`Edit role ${r.name}`}
                                                        className={riltIconEditClass}
                                                        onClick={() => openEditRole(r)}
                                                    >
                                                        <PencilIcon className="h-3.5 w-3.5" />
                                                    </button>
                                                    <button
                                                        type="button"
                                                        title="Hapus role"
                                                        aria-label={`Hapus role ${r.name}`}
                                                        className={riltIconDangerClass}
                                                        onClick={() => deleteRole(r)}
                                                    >
                                                        <Trash2Icon className="h-3.5 w-3.5" />
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    <div className="flex items-center justify-between text-xs text-slate-500">
                        <span>
                            Menampilkan {pagedRoles.length} dari {filteredRoles.length} role
                        </span>
                        <div className="flex gap-1">
                            <button
                                type="button"
                                disabled={safeRolePage <= 1}
                                onClick={() => setRolePage((p) => Math.max(1, p - 1))}
                                className="rounded border border-slate-300 px-2 py-1 disabled:opacity-40 dark:border-slate-700"
                            >
                                Prev
                            </button>
                            <span className="px-2 py-1">
                                {safeRolePage} / {roleTotalPages}
                            </span>
                            <button
                                type="button"
                                disabled={safeRolePage >= roleTotalPages}
                                onClick={() => setRolePage((p) => Math.min(roleTotalPages, p + 1))}
                                className="rounded border border-slate-300 px-2 py-1 disabled:opacity-40 dark:border-slate-700"
                            >
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            </Modal>

            {/* Form Role Modal */}
            <Modal
                open={showRoleForm}
                onClose={() => setShowRoleForm(false)}
                title={roleId ? 'Edit Role' : 'Tambah Role'}
                size="lg"
                footer={
                    <>
                        <button type="button" className={riltButtonSecondaryClass} onClick={() => setShowRoleForm(false)}>
                            Batal
                        </button>
                        <button type="submit" form="role-form" className={riltButtonPrimaryClass} disabled={busy}>
                            Simpan
                        </button>
                    </>
                }
            >
                <form id="role-form" onSubmit={submitRole} className="space-y-3">
                    <FormField label="Nama Role" required htmlFor="r-name" error={roleErrors.name}>
                        <input
                            id="r-name"
                            className={riltInputClass}
                            placeholder="Contoh: Admin, Dokter, Kasir"
                            value={roleName}
                            onChange={(e) => setRoleName(e.target.value)}
                        />
                    </FormField>

                    <div className="space-y-2">
                        <div className="flex flex-wrap items-center justify-between gap-2">
                            <span className="text-xs font-medium text-slate-700 dark:text-slate-300">
                                Pilih Permissions ({selectedPermissions.length} dipilih)
                            </span>
                            <div className="flex gap-1.5">
                                <button
                                    type="button"
                                    className="rounded border border-teal-600 px-2 py-1 text-xs text-teal-700 hover:bg-teal-50 dark:text-teal-300 dark:hover:bg-teal-950/40"
                                    onClick={() => setSelectedPermissions(permissions.map((p) => p.name))}
                                >
                                    Pilih Semua
                                </button>
                                <button
                                    type="button"
                                    className="rounded border border-slate-300 px-2 py-1 text-xs text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                    onClick={() => setSelectedPermissions([])}
                                >
                                    Kosongkan
                                </button>
                            </div>
                        </div>

                        <input
                            className={riltInputClass}
                            placeholder="Filter daftar permission..."
                            value={permFilterInRole}
                            onChange={(e) => setPermFilterInRole(e.target.value)}
                        />

                        <div className="grid max-h-64 grid-cols-2 gap-2 overflow-y-auto rounded-lg border border-slate-200 p-3 dark:border-slate-800 sm:grid-cols-3">
                            {permissionOptionsInRole.length === 0 ? (
                                <div className="col-span-full py-4 text-center text-xs text-slate-500">
                                    Belum ada data permission.
                                </div>
                            ) : (
                                permissionOptionsInRole.map((p) => (
                                    <label
                                        key={p.id}
                                        className="flex cursor-pointer items-center gap-2 text-xs text-slate-700 dark:text-slate-300"
                                    >
                                        <input
                                            type="checkbox"
                                            className="rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                                            checked={selectedPermissions.includes(p.name)}
                                            onChange={() => togglePermSelection(p.name)}
                                        />
                                        <span className="truncate" title={p.name}>
                                            {p.name}
                                        </span>
                                    </label>
                                ))
                            )}
                        </div>
                        {roleErrors.permissions && (
                            <p className="text-xs text-rose-600">{roleErrors.permissions}</p>
                        )}
                    </div>
                </form>
            </Modal>

            {/* Import Role Modal */}
            <Modal
                open={showImportRole}
                onClose={() => setShowImportRole(false)}
                title="Import Data Role"
                footer={
                    <>
                        <button
                            type="button"
                            className={riltButtonSecondaryClass}
                            onClick={() => setShowImportRole(false)}
                        >
                            Tutup
                        </button>
                        <button
                            type="button"
                            className={riltButtonPrimaryClass}
                            disabled={busy}
                            onClick={submitImportRole}
                        >
                            Import
                        </button>
                    </>
                }
            >
                <FormField
                    label="File Excel/CSV"
                    required
                    htmlFor="r-file"
                    error={roleErrors.fileImportRole}
                    hint="Kolom yang didukung: name, guard_name, permissions (pisahkan koma)."
                >
                    <input
                        id="r-file"
                        type="file"
                        accept=".xlsx,.xls,.csv"
                        className={riltInputClass}
                        onChange={(e) => setFileRole(e.target.files?.[0] ?? null)}
                    />
                </FormField>
            </Modal>

            {/* Manajemen Permission Modal */}
            <Modal
                open={openPermissionManager}
                onClose={onClosePermissionManager}
                title="Manajemen Permission"
                subtitle={`Total ${permissions.length} permission terdaftar`}
                size="xl"
                footer={
                    <button
                        type="button"
                        className={riltButtonSecondaryClass}
                        onClick={onClosePermissionManager}
                    >
                        Tutup
                    </button>
                }
            >
                <div className="space-y-3">
                    <div className="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div className="flex flex-wrap gap-2">
                            <button
                                type="button"
                                className={riltButtonPrimaryClass}
                                onClick={openCreatePermission}
                            >
                                Tambah Permission
                            </button>
                            <a
                                href="/rilt/permission/export"
                                className={riltButtonSecondaryClass}
                                onClick={(e) => {
                                    if (!confirm('Apakah anda yakin ingin export data Permission?')) {
                                        e.preventDefault();
                                    }
                                }}
                            >
                                Export
                            </a>
                            <button
                                type="button"
                                className={riltButtonSecondaryClass}
                                onClick={() => {
                                    setPermErrors({});
                                    setFilePermission(null);
                                    setShowImportPermission(true);
                                }}
                            >
                                Import
                            </button>
                        </div>
                        <input
                            className={`${riltInputClass} sm:max-w-xs`}
                            placeholder="Cari Permission..."
                            value={searchPermission}
                            onChange={(e) => {
                                setSearchPermission(e.target.value);
                                setPermissionPage(1);
                            }}
                        />
                    </div>

                    <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800">
                        <table className="w-full border-collapse text-left text-xs">
                            <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                                <tr>
                                    <th className="w-10 border-b border-slate-200 px-3 py-2 dark:border-slate-800">#</th>
                                    <th className="border-b border-slate-200 px-3 py-2 dark:border-slate-800">
                                        Permission
                                    </th>
                                    <th className="w-20 border-b border-slate-200 px-3 py-2 text-center dark:border-slate-800">
                                        Roles
                                    </th>
                                    <th className="w-20 border-b border-slate-200 px-3 py-2 dark:border-slate-800">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                {pagedPermissions.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="px-3 py-6 text-center text-slate-500">
                                            Tidak ada permission ditemukan.
                                        </td>
                                    </tr>
                                ) : (
                                    pagedPermissions.map((p, idx) => (
                                        <tr key={p.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                            <td className="px-3 py-2 text-slate-500">
                                                {(safePermPage - 1) * PER_PAGE + idx + 1}
                                            </td>
                                            <td className="px-3 py-2">
                                                <span className="rounded bg-amber-100 px-1.5 py-0.5 text-[11px] font-medium text-amber-800 dark:bg-amber-900/40 dark:text-amber-200">
                                                    {p.name}
                                                </span>
                                            </td>
                                            <td className="px-3 py-2 text-center">{p.roles_count}</td>
                                            <td className="whitespace-nowrap px-3 py-2">
                                                <div className="flex items-center gap-1">
                                                    <button
                                                        type="button"
                                                        title="Edit permission"
                                                        aria-label={`Edit permission ${p.name}`}
                                                        className={riltIconEditClass}
                                                        onClick={() => openEditPermission(p)}
                                                    >
                                                        <PencilIcon className="h-3.5 w-3.5" />
                                                    </button>
                                                    <button
                                                        type="button"
                                                        title="Hapus permission"
                                                        aria-label={`Hapus permission ${p.name}`}
                                                        className={riltIconDangerClass}
                                                        onClick={() => deletePermission(p)}
                                                    >
                                                        <Trash2Icon className="h-3.5 w-3.5" />
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    <div className="flex items-center justify-between text-xs text-slate-500">
                        <span>
                            Menampilkan {pagedPermissions.length} dari {filteredPermissions.length} permission
                        </span>
                        <div className="flex gap-1">
                            <button
                                type="button"
                                disabled={safePermPage <= 1}
                                onClick={() => setPermissionPage((p) => Math.max(1, p - 1))}
                                className="rounded border border-slate-300 px-2 py-1 disabled:opacity-40 dark:border-slate-700"
                            >
                                Prev
                            </button>
                            <span className="px-2 py-1">
                                {safePermPage} / {permTotalPages}
                            </span>
                            <button
                                type="button"
                                disabled={safePermPage >= permTotalPages}
                                onClick={() => setPermissionPage((p) => Math.min(permTotalPages, p + 1))}
                                className="rounded border border-slate-300 px-2 py-1 disabled:opacity-40 dark:border-slate-700"
                            >
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            </Modal>

            {/* Form Permission Modal */}
            <Modal
                open={showPermissionForm}
                onClose={() => setShowPermissionForm(false)}
                title={permissionId ? 'Edit Permission' : 'Tambah Permission'}
                size="sm"
                footer={
                    <>
                        <button
                            type="button"
                            className={riltButtonSecondaryClass}
                            onClick={() => setShowPermissionForm(false)}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            form="permission-form"
                            className={riltButtonPrimaryClass}
                            disabled={busy}
                        >
                            Simpan
                        </button>
                    </>
                }
            >
                <form id="permission-form" onSubmit={submitPermission} className="space-y-3">
                    <FormField
                        label="Nama Permission"
                        required
                        htmlFor="p-name"
                        error={permErrors.name}
                        hint="Otomatis diformat menjadi slug (huruf kecil & tanda hubung)."
                    >
                        <input
                            id="p-name"
                            className={riltInputClass}
                            placeholder="Contoh: data-user, rajal-pendaftaran"
                            value={permissionName}
                            onChange={(e) => setPermissionName(e.target.value)}
                        />
                    </FormField>
                </form>
            </Modal>

            {/* Import Permission Modal */}
            <Modal
                open={showImportPermission}
                onClose={() => setShowImportPermission(false)}
                title="Import Data Permission"
                footer={
                    <>
                        <button
                            type="button"
                            className={riltButtonSecondaryClass}
                            onClick={() => setShowImportPermission(false)}
                        >
                            Tutup
                        </button>
                        <button
                            type="button"
                            className={riltButtonPrimaryClass}
                            disabled={busy}
                            onClick={submitImportPermission}
                        >
                            Import
                        </button>
                    </>
                }
            >
                <FormField
                    label="File Excel/CSV"
                    required
                    htmlFor="p-file"
                    error={permErrors.fileImportPermission}
                    hint="Kolom yang didukung: name, guard_name."
                >
                    <input
                        id="p-file"
                        type="file"
                        accept=".xlsx,.xls,.csv"
                        className={riltInputClass}
                        onChange={(e) => setFilePermission(e.target.files?.[0] ?? null)}
                    />
                </FormField>
            </Modal>
        </>
    );
}
