import { Head, router } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    type PermissionRow,
    RolePermissionModals,
    type RoleRow,
} from '@/components/admin/RolePermissionModals';
import {
    CheckCircle2Icon,
    PencilIcon,
    Trash2Icon,
    XCircleIcon,
} from '@/components/layout/Icons';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface UserRow {
    id: number;
    name: string;
    username: string;
    phone: string | null;
    email: string;
    roles: string[];
    verified: boolean;
    verified_by: string | null;
    updated_at: string | null;
}

interface Props {
    users: {
        data: UserRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: { search: string; role: string; sort: string; direction: 'asc' | 'desc' };
    stats: {
        roleList: { name: string; users_count: number }[];
        users_total: number;
        usersWithoutRoleCount: number;
        permissions_total: number;
    };
    roles: RoleRow[];
    permissions: PermissionRow[];
    currentUserId: number;
}

interface FormState {
    id: number | null;
    name: string;
    role: string;
    phone: string;
    email: string;
    username: string;
    password: string;
    password_confirmation: string;
}

const emptyForm: FormState = {
    id: null,
    name: '',
    role: '',
    phone: '',
    email: '',
    username: '',
    password: '',
    password_confirmation: '',
};

export default function UserIndex({ users, filters, stats, roles, permissions, currentUserId }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [showForm, setShowForm] = useState(false);
    const [form, setForm] = useState<FormState>(emptyForm);
    const [errors, setErrors] = useState<Record<string, string>>({});
    const [showImport, setShowImport] = useState(false);
    const [showRoleManager, setShowRoleManager] = useState(false);
    const [showPermissionManager, setShowPermissionManager] = useState(false);
    const [file, setFile] = useState<File | null>(null);
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = (params: Partial<Props['filters']>) => {
        const next = { ...filters, ...params };
        router.get(
            '/rilt/user',
            {
                search: next.search || undefined,
                role: next.role || undefined,
                sort: next.sort,
                direction: next.direction,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => visit({ search }), 300);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const sort = (field: string) => {
        visit({
            sort: field,
            direction: filters.sort === field && filters.direction === 'asc' ? 'desc' : 'asc',
        });
    };

    const sortMark = (field: string) =>
        filters.sort === field ? (filters.direction === 'asc' ? ' ▲' : ' ▼') : '';

    const sortHeader = (label: string, field: string) => (
        <button type="button" className="cursor-pointer font-semibold" onClick={() => sort(field)}>
            {label}
            {sortMark(field)}
        </button>
    );

    const openCreate = () => {
        setErrors({});
        setForm(emptyForm);
        setShowForm(true);
    };

    const openEdit = (u: UserRow) => {
        setErrors({});
        setForm({
            ...emptyForm,
            id: u.id,
            name: u.name,
            role: u.roles[0] ?? '',
            phone: u.phone ?? '',
            email: u.email,
            username: u.username,
        });
        setShowForm(true);
    };

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        router.post('/rilt/user', { ...form }, {
            preserveScroll: true,
            onStart: () => setBusy(true),
            onFinish: () => setBusy(false),
            onError: (errs) => setErrors(errs as Record<string, string>),
            onSuccess: () => setShowForm(false),
        });
    };

    const toggleVerify = (u: UserRow) => {
        if (confirm(`${u.verified ? 'Batalkan verifikasi' : 'Verifikasi'} user ${u.name}?`)) {
            router.post(`/rilt/user/${u.id}/verify`, {}, { preserveScroll: true });
        }
    };

    const remove = (u: UserRow) => {
        if (confirm(`Hapus user ${u.name}?`)) {
            router.delete(`/rilt/user/${u.id}`, { preserveScroll: true });
        }
    };

    const doImport = () => {
        if (!file) {
            setErrors({ fileImport: 'File wajib dipilih.' });
            showRiltToast('warning', 'Pilih file import terlebih dahulu.');
            return;
        }
        if (!confirm('Apakah anda yakin ingin mengimport data User?')) {
            return;
        }
        router.post('/rilt/user/import', { fileImport: file }, {
            forceFormData: true,
            preserveScroll: true,
            onStart: () => setBusy(true),
            onFinish: () => setBusy(false),
            onError: (errs) => setErrors(errs as Record<string, string>),
            onSuccess: () => {
                setShowImport(false);
                setFile(null);
            },
        });
    };

    const set = (k: keyof FormState) => (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) =>
        setForm((f) => ({ ...f, [k]: e.target.value }));

    const hasFilter = filters.search !== '' || filters.role !== '';

    return (
        <AppLayout
            title="User Management"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Admin' }, { label: 'User Management' }]}
        >
            <Head title="User Management" />
            <div className="space-y-4">
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div className="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">{stats.users_total}</div>
                        <div className="text-xs text-slate-500">User Terdaftar</div>
                    </div>
                    <button
                        type="button"
                        onClick={() => setShowRoleManager(true)}
                        title="Klik untuk kelola Role"
                        className="cursor-pointer rounded-xl border border-slate-200 bg-white p-4 text-left transition hover:border-teal-500 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-500"
                    >
                        <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">{stats.roleList.length}</div>
                        <div className="text-xs text-slate-500">Total Role (Klik untuk kelola)</div>
                    </button>
                    <button
                        type="button"
                        onClick={() => setShowPermissionManager(true)}
                        title="Klik untuk kelola Permission"
                        className="cursor-pointer rounded-xl border border-slate-200 bg-white p-4 text-left transition hover:border-teal-500 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-500"
                    >
                        <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">{stats.permissions_total}</div>
                        <div className="text-xs text-slate-500">Total Permission (Klik untuk kelola)</div>
                    </button>
                </div>

                <PageCard
                    title="Data User"
                    badge={<span className="text-xs">{users.total} User</span>}
                    actions={
                        <div className="flex flex-wrap gap-2">
                            {hasFilter && (
                                <button
                                    type="button"
                                    className={riltButtonSecondaryClass}
                                    onClick={() => {
                                        setSearch('');
                                        router.get('/rilt/user', {}, { replace: true });
                                    }}
                                >
                                    Reset
                                </button>
                            )}
                            <button type="button" className={riltButtonPrimaryClass} onClick={openCreate}>
                                Tambah
                            </button>
                            <a
                                href="/rilt/user/export"
                                className={riltButtonSecondaryClass}
                                onClick={(e) => {
                                    if (!confirm('Apakah anda yakin ingin export data User?')) {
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
                                    setErrors({});
                                    setFile(null);
                                    setShowImport(true);
                                }}
                            >
                                Import
                            </button>
                            <button
                                type="button"
                                className={riltButtonSecondaryClass}
                                onClick={() => setShowRoleManager(true)}
                            >
                                Role
                            </button>
                            <button
                                type="button"
                                className={riltButtonSecondaryClass}
                                onClick={() => setShowPermissionManager(true)}
                            >
                                Permission
                            </button>
                        </div>
                    }
                >
                    <div className="mb-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <select
                            className={riltInputClass}
                            value={filters.role}
                            onChange={(e) => visit({ role: e.target.value })}
                        >
                            <option value="">Semua Role ({stats.users_total})</option>
                            {stats.roleList.map((r) => (
                                <option key={r.name} value={r.name}>
                                    {r.name} ({r.users_count})
                                </option>
                            ))}
                            {stats.usersWithoutRoleCount > 0 && (
                                <option value="__none__">Tanpa Role ({stats.usersWithoutRoleCount})</option>
                            )}
                        </select>
                        <input
                            className={riltInputClass}
                            placeholder="Cari nama, username, atau email..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </div>

                    <ResponsiveTable<UserRow>
                        data={users.data}
                        keyExtractor={(u) => u.id}
                        columns={[
                            { key: 'id', header: 'ID', hideOnMobile: true, render: (u) => u.id },
                            {
                                key: 'name',
                                header: 'Nama',
                                isPrimaryMobile: true,
                                headerClassName: 'cursor-pointer',
                                render: (u) => <span className="font-semibold">{u.name}</span>,
                            },
                            { key: 'username', header: 'Username', render: (u) => <code>{u.username}</code> },
                            { key: 'phone', header: 'Phone', render: (u) => u.phone ?? '-' },
                            { key: 'email', header: 'Email', render: (u) => u.email },
                            {
                                key: 'role',
                                header: 'Role',
                                render: (u) =>
                                    u.roles.length ? (
                                        <div className="flex flex-wrap gap-1">
                                            {u.roles.map((r) => (
                                                <span key={r} className="rounded bg-teal-100 px-1.5 py-0.5 text-[11px] text-teal-800">
                                                    {r}
                                                </span>
                                            ))}
                                        </div>
                                    ) : (
                                        <span className="rounded bg-amber-100 px-1.5 py-0.5 text-[11px] text-amber-800">
                                            Tanpa Role
                                        </span>
                                    ),
                            },
                            {
                                key: 'verified',
                                header: 'Verifikasi',
                                render: (u) => (
                                    <span>
                                        <span
                                            className={`rounded px-1.5 py-0.5 text-[11px] ${u.verified ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800'}`}
                                        >
                                            {u.verified ? 'Verified' : 'Unverified'}
                                        </span>
                                        {u.verified && u.verified_by && (
                                            <span className="ml-1 text-[11px] text-slate-500">{u.verified_by}</span>
                                        )}
                                    </span>
                                ),
                            },
                            { key: 'updated_at', header: 'Diperbarui', hideOnMobile: true, render: (u) => u.updated_at ?? '-' },
                            { key: 'aksi', header: 'Aksi', render: (u) => actions(u) },
                        ]}
                    />

                    <div className="mt-3 flex flex-wrap items-center gap-1 text-xs">
                        <span className="mr-2 text-slate-500">Urutkan:</span>
                        {sortHeader('Nama', 'name')}
                        {sortHeader('Role', 'role')}
                        {sortHeader('Verifikasi', 'email_verified_at')}
                        {sortHeader('Diperbarui', 'updated_at')}
                    </div>

                    <div className="mt-3 flex flex-wrap gap-1">
                        {users.links.map((l, i) => (
                            <button
                                key={i}
                                type="button"
                                disabled={!l.url}
                                onClick={() => l.url && router.get(l.url, {}, { preserveState: true, preserveScroll: true })}
                                className={`rounded border px-2 py-1 text-xs disabled:opacity-40 ${l.active ? 'border-teal-600 bg-teal-600 text-white' : 'border-slate-300'}`}
                                dangerouslySetInnerHTML={{ __html: l.label }}
                            />
                        ))}
                    </div>
                </PageCard>
            </div>

            <Modal
                open={showForm}
                onClose={() => setShowForm(false)}
                title={form.id ? 'Edit User' : 'Tambah User'}
                footer={
                    <>
                        <button type="button" className={riltButtonSecondaryClass} onClick={() => setShowForm(false)}>
                            Batal
                        </button>
                        <button type="submit" form="user-form" className={riltButtonPrimaryClass} disabled={busy}>
                            Simpan
                        </button>
                    </>
                }
            >
                <form id="user-form" onSubmit={submit} className="space-y-3">
                    <FormField label="Nama" required htmlFor="u-name" error={errors.name}>
                        <input id="u-name" className={riltInputClass} value={form.name} onChange={set('name')} />
                    </FormField>
                    <FormField label="Role / Jabatan" required htmlFor="u-role" error={errors.role}>
                        <select id="u-role" className={riltInputClass} value={form.role} onChange={set('role')}>
                            <option value="">-- Pilih Role --</option>
                            {stats.roleList.map((r) => (
                                <option key={r.name} value={r.name}>
                                    {r.name}
                                </option>
                            ))}
                        </select>
                    </FormField>
                    <FormField label="Phone" required htmlFor="u-phone" error={errors.phone}>
                        <input id="u-phone" className={riltInputClass} value={form.phone} onChange={set('phone')} />
                    </FormField>
                    <FormField label="Email" required htmlFor="u-email" error={errors.email}>
                        <input id="u-email" type="email" className={riltInputClass} value={form.email} onChange={set('email')} />
                    </FormField>
                    <FormField label="Username" required htmlFor="u-username" error={errors.username}>
                        <input id="u-username" className={riltInputClass} value={form.username} onChange={set('username')} />
                    </FormField>
                    <FormField
                        label="Password"
                        required={!form.id}
                        htmlFor="u-password"
                        error={errors.password}
                        hint={form.id ? 'Kosongkan jika tidak ingin mengubah password.' : undefined}
                    >
                        <input id="u-password" type="password" autoComplete="new-password" className={riltInputClass} value={form.password} onChange={set('password')} />
                    </FormField>
                    <FormField label="Konfirmasi Password" htmlFor="u-password2">
                        <input id="u-password2" type="password" autoComplete="new-password" className={riltInputClass} value={form.password_confirmation} onChange={set('password_confirmation')} />
                    </FormField>
                </form>
            </Modal>

            <Modal
                open={showImport}
                onClose={() => setShowImport(false)}
                title="Import User"
                footer={
                    <>
                        <button type="button" className={riltButtonSecondaryClass} onClick={() => setShowImport(false)}>
                            Tutup
                        </button>
                        <button type="button" className={riltButtonPrimaryClass} disabled={busy} onClick={doImport}>
                            Import
                        </button>
                    </>
                }
            >
                <FormField
                    label="File Excel/CSV"
                    required
                    htmlFor="u-file"
                    error={errors.fileImport}
                    hint="Kolom wajib: username, email. Opsional: name, phone, password, roles."
                >
                    <input
                        id="u-file"
                        type="file"
                        accept=".xlsx,.xls,.csv"
                        className={riltInputClass}
                        onChange={(e) => setFile(e.target.files?.[0] ?? null)}
                    />
                </FormField>
            </Modal>
            <RolePermissionModals
                roles={roles}
                permissions={permissions}
                openRoleManager={showRoleManager}
                onCloseRoleManager={() => setShowRoleManager(false)}
                openPermissionManager={showPermissionManager}
                onClosePermissionManager={() => setShowPermissionManager(false)}
            />
        </AppLayout>
    );

    function actions(u: UserRow) {
        const iconBtnBase =
            'inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border transition focus-visible:ring-2 focus-visible:ring-offset-1 focus-visible:outline-none';

        return (
            <div className="flex items-center gap-1 whitespace-nowrap">
                <button
                    type="button"
                    title="Edit user"
                    aria-label={`Edit ${u.name}`}
                    className={`${iconBtnBase} border-sky-200 bg-sky-50 text-sky-700 hover:bg-sky-100 focus-visible:ring-sky-500 dark:border-sky-800/70 dark:bg-sky-950/50 dark:text-sky-300 dark:hover:bg-sky-900/60`}
                    onClick={() => openEdit(u)}
                >
                    <PencilIcon className="h-3.5 w-3.5" />
                </button>
                <button
                    type="button"
                    title={u.verified ? 'Batalkan verifikasi' : 'Verifikasi user'}
                    aria-label={u.verified ? `Batalkan verifikasi ${u.name}` : `Verifikasi ${u.name}`}
                    className={
                        u.verified
                            ? `${iconBtnBase} border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100 focus-visible:ring-amber-500 dark:border-amber-800/70 dark:bg-amber-950/50 dark:text-amber-300 dark:hover:bg-amber-900/60`
                            : `${iconBtnBase} border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 focus-visible:ring-emerald-500 dark:border-emerald-800/70 dark:bg-emerald-950/50 dark:text-emerald-300 dark:hover:bg-emerald-900/60`
                    }
                    onClick={() => toggleVerify(u)}
                >
                    {u.verified ? (
                        <XCircleIcon className="h-3.5 w-3.5" />
                    ) : (
                        <CheckCircle2Icon className="h-3.5 w-3.5" />
                    )}
                </button>
                {!u.verified && u.id !== currentUserId && (
                    <button
                        type="button"
                        title="Hapus user"
                        aria-label={`Hapus ${u.name}`}
                        className={`${iconBtnBase} border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 focus-visible:ring-rose-500 dark:border-rose-800/70 dark:bg-rose-950/50 dark:text-rose-300 dark:hover:bg-rose-900/60`}
                        onClick={() => remove(u)}
                    >
                        <Trash2Icon className="h-3.5 w-3.5" />
                    </button>
                )}
            </div>
        );
    }
}
