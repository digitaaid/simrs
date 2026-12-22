import { Head, Link } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    InfoIcon,
    PencilIcon,
    ShieldCheckIcon,
    Trash2Icon,
    XIcon,
} from '@/components/layout/Icons';
import {
    FormField,
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltIconDangerClass,
    riltIconEditClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

type Scope = 'global' | 'admin';

type AllowlistEntry = {
    id: number;
    ip_or_cidr: string;
    scope: Scope;
    label: string;
    is_active: boolean;
    source: 'env' | 'preview';
    is_current_ip: boolean;
};

type BlockedLog = {
    id: number;
    created_at: string | null;
    created_human: string | null;
    ip_address: string | null;
    causer: string;
    description: string;
};

type SecurityCheck = {
    key: string;
    label: string;
    value: string;
    status: 'ok' | 'warning' | 'info';
    note: string;
};

type NetworkInventoryItem = {
    id: string;
    direction: 'inbound' | 'internal' | 'outbound';
    service: string;
    protocol: string;
    endpoint: string;
    exposure: string;
    justification: string;
    status: 'wajib' | 'opsional' | 'terbatas' | 'ok' | 'periksa' | 'aktif' | 'nonaktif';
};

type Props = {
    previewMode: boolean;
    clientIp: string;
    config: {
        globalEnabled: boolean;
        adminEnabled: boolean;
        globalAllowedCurrentIp: boolean;
        adminAllowedCurrentIp: boolean;
        emptyBehavior: 'allow_all' | 'deny_all';
    };
    entries: AllowlistEntry[];
    blockedLogs: BlockedLog[];
    blockedTotal: number;
    securityChecks: SecurityCheck[];
    networkInventory: NetworkInventoryItem[];
};

type FormState = {
    id: number | null;
    ip_or_cidr: string;
    scope: Scope;
    label: string;
    is_active: boolean;
};

const emptyForm = (scope: Scope = 'global'): FormState => ({
    id: null,
    ip_or_cidr: '',
    scope,
    label: '',
    is_active: true,
});

function isValidIpOrCidr(value: string): boolean {
    const trimmed = value.trim();
    if (!trimmed) return false;

    const ipv4 = /^(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}$/;
    const ipv4Cidr = /^(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}\/(3[0-2]|[12]?\d)$/;
    const ipv6 = /^([0-9a-fA-F]{0,4}:){2,7}[0-9a-fA-F]{0,4}$/;
    const ipv6Cidr = /^([0-9a-fA-F]{0,4}:){2,7}[0-9a-fA-F]{0,4}\/(12[0-8]|1[01]\d|[1-9]?\d)$/;

    return ipv4.test(trimmed) || ipv4Cidr.test(trimmed) || ipv6.test(trimmed) || ipv6Cidr.test(trimmed);
}

export default function IpAllowlistIndex({
    previewMode,
    clientIp,
    config,
    entries: initialEntries,
    blockedLogs,
    blockedTotal,
    securityChecks,
    networkInventory,
}: Props) {
    const [activeTab, setActiveTab] = useState<'allowlist' | 'network'>('allowlist');
    const [directionFilter, setDirectionFilter] = useState<'all' | 'inbound' | 'internal' | 'outbound'>('all');
    const [entries, setEntries] = useState<AllowlistEntry[]>(initialEntries);
    const [globalEnabled, setGlobalEnabled] = useState(config.globalEnabled);
    const [adminEnabled, setAdminEnabled] = useState(config.adminEnabled);
    const [emptyBehavior, setEmptyBehavior] = useState<'allow_all' | 'deny_all'>(config.emptyBehavior);
    const [search, setSearch] = useState('');
    const [scopeFilter, setScopeFilter] = useState<'all' | Scope>('all');
    const [statusFilter, setStatusFilter] = useState<'all' | 'active' | 'inactive'>('all');

    const [form, setForm] = useState<FormState>(emptyForm('global'));
    const [formError, setFormError] = useState('');
    const [showForm, setShowForm] = useState(false);
    const [confirmDeleteId, setConfirmDeleteId] = useState<number | null>(null);
    const [notice, setNotice] = useState<{ type: 'success' | 'warning'; text: string } | null>(null);

    const activeGlobalEntries = useMemo(
        () => entries.filter((e) => e.scope === 'global' && e.is_active),
        [entries],
    );
    const activeAdminEntries = useMemo(
        () => entries.filter((e) => e.scope === 'admin' && e.is_active),
        [entries],
    );

    const currentIpInGlobal = useMemo(
        () =>
            activeGlobalEntries.length === 0
                ? emptyBehavior === 'allow_all'
                : activeGlobalEntries.some((e) => e.ip_or_cidr === clientIp || e.is_current_ip),
        [activeGlobalEntries, clientIp, emptyBehavior],
    );

    const currentIpInAdmin = useMemo(
        () =>
            activeAdminEntries.length === 0
                ? emptyBehavior === 'allow_all'
                : activeAdminEntries.some((e) => e.ip_or_cidr === clientIp || e.is_current_ip),
        [activeAdminEntries, clientIp, emptyBehavior],
    );

    const filteredEntries = useMemo(() => {
        const keyword = search.trim().toLowerCase();
        return entries.filter((entry) => {
            if (scopeFilter !== 'all' && entry.scope !== scopeFilter) return false;
            if (statusFilter === 'active' && !entry.is_active) return false;
            if (statusFilter === 'inactive' && entry.is_active) return false;
            if (keyword !== '') {
                const hay = `${entry.ip_or_cidr} ${entry.label} ${entry.scope}`.toLowerCase();
                if (!hay.includes(keyword)) return false;
            }
            return true;
        });
    }, [entries, search, scopeFilter, statusFilter]);

    const filteredInventory = useMemo(() => {
        if (directionFilter === 'all') return networkInventory;
        return networkInventory.filter((item) => item.direction === directionFilter);
    }, [networkInventory, directionFilter]);

    const warningCheckCount = useMemo(
        () => securityChecks.filter((item) => item.status === 'warning').length,
        [securityChecks],
    );

    const showToast = (type: 'success' | 'warning', text: string) => {
        setNotice({ type, text });
    };

    const addCurrentIp = (scope: Scope) => {
        const exists = entries.some((e) => e.scope === scope && e.ip_or_cidr === clientIp);
        if (exists) {
            setEntries((current) =>
                current.map((e) =>
                    e.scope === scope && e.ip_or_cidr === clientIp ? { ...e, is_active: true, is_current_ip: true } : e,
                ),
            );
            showToast('success', `IP Anda (${clientIp}) sudah ada pada scope ${scope} dan dipastikan aktif (pratinjau).`);
            return;
        }

        const nextId = entries.reduce((max, e) => Math.max(max, e.id), 0) + 1;
        setEntries((current) => [
            {
                id: nextId,
                ip_or_cidr: clientIp,
                scope,
                label: 'IP Perangkat Admin Saat Ini',
                is_active: true,
                source: 'preview',
                is_current_ip: true,
            },
            ...current,
        ]);
        showToast('success', `IP Anda (${clientIp}) ditambahkan ke daftar ${scope} (mode pratinjau).`);
    };

    const openCreate = (scope: Scope = 'global') => {
        setForm(emptyForm(scope));
        setFormError('');
        setShowForm(true);
    };

    const openEdit = (entry: AllowlistEntry) => {
        setForm({
            id: entry.id,
            ip_or_cidr: entry.ip_or_cidr,
            scope: entry.scope,
            label: entry.label,
            is_active: entry.is_active,
        });
        setFormError('');
        setShowForm(true);
    };

    const submitForm = (event: FormEvent) => {
        event.preventDefault();
        const ip = form.ip_or_cidr.trim();
        if (!isValidIpOrCidr(ip)) {
            setFormError('Format IP atau CIDR tidak valid. Contoh: 192.168.1.10, 10.0.0.0/24, atau ::1.');
            return;
        }

        const duplicate = entries.some(
            (e) => e.id !== form.id && e.scope === form.scope && e.ip_or_cidr.toLowerCase() === ip.toLowerCase(),
        );
        if (duplicate) {
            setFormError(`Alamat IP ${ip} sudah terdaftar pada scope ${form.scope}.`);
            return;
        }

        if (form.id === null) {
            const nextId = entries.reduce((max, e) => Math.max(max, e.id), 0) + 1;
            setEntries((current) => [
                {
                    id: nextId,
                    ip_or_cidr: ip,
                    scope: form.scope,
                    label: form.label.trim() || 'Tanpa label',
                    is_active: form.is_active,
                    source: 'preview',
                    is_current_ip: ip === clientIp,
                },
                ...current,
            ]);
            showToast('success', `Entri ${ip} ditambahkan ke pratinjau.`);
        } else {
            setEntries((current) =>
                current.map((e) =>
                    e.id === form.id
                        ? {
                              ...e,
                              ip_or_cidr: ip,
                              scope: form.scope,
                              label: form.label.trim() || 'Tanpa label',
                              is_active: form.is_active,
                              is_current_ip: ip === clientIp || e.is_current_ip,
                          }
                        : e,
                ),
            );
            showToast('success', `Entri ${ip} diperbarui di pratinjau.`);
        }

        setShowForm(false);
        setForm(emptyForm(form.scope));
        setFormError('');
    };

    const toggleEntryActive = (entry: AllowlistEntry) => {
        if (entry.is_active && entry.is_current_ip) {
            const scopeEnabled = entry.scope === 'admin' ? adminEnabled : globalEnabled;
            const otherMatch = entries.some(
                (e) => e.id !== entry.id && e.scope === entry.scope && e.is_active && (e.ip_or_cidr === clientIp || e.is_current_ip),
            );
            if (scopeEnabled && !otherMatch) {
                showToast(
                    'warning',
                    `Peringatan anti-lockout: menonaktifkan ${entry.ip_or_cidr} dapat memblokir IP Anda sendiri saat scope ${entry.scope} aktif.`,
                );
                return;
            }
        }

        setEntries((current) =>
            current.map((e) => (e.id === entry.id ? { ...e, is_active: !e.is_active } : e)),
        );
    };

    const deleteEntry = (entry: AllowlistEntry) => {
        setEntries((current) => current.filter((e) => e.id !== entry.id));
        setConfirmDeleteId(null);
        showToast('success', `Entri ${entry.ip_or_cidr} dihapus dari pratinjau.`);
    };

    const handleToggleGlobal = () => {
        if (!globalEnabled && !currentIpInGlobal) {
            showToast(
                'warning',
                `Anti-lockout: IP Anda (${clientIp}) belum ada di allowlist Global. Tambahkan IP Anda terlebih dahulu sebelum mengaktifkan.`,
            );
            return;
        }
        setGlobalEnabled((v) => !v);
    };

    const handleToggleAdmin = () => {
        if (!adminEnabled && !currentIpInAdmin) {
            showToast(
                'warning',
                `Anti-lockout: IP Anda (${clientIp}) belum ada di allowlist Admin. Tambahkan IP Anda terlebih dahulu sebelum mengaktifkan.`,
            );
            return;
        }
        setAdminEnabled((v) => !v);
    };

    const resetPreview = () => {
        setEntries(initialEntries);
        setGlobalEnabled(config.globalEnabled);
        setAdminEnabled(config.adminEnabled);
        setEmptyBehavior(config.emptyBehavior);
        setSearch('');
        setScopeFilter('all');
        setStatusFilter('all');
        setShowForm(false);
        setConfirmDeleteId(null);
        setNotice(null);
    };

    return (
        <AppLayout
            title="IP Allowlist"
            subtitle="Pembatasan akses aplikasi berdasarkan alamat IP / CIDR yang diizinkan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pengaturan' },
                { label: 'IP Allowlist' },
            ]}
        >
            <Head title="IP Allowlist & Koneksi Jaringan" />

            <div className="mb-4 flex flex-wrap gap-1 border-b border-slate-200 dark:border-slate-700" role="tablist">
                <button
                    type="button"
                    role="tab"
                    aria-selected={activeTab === 'allowlist'}
                    onClick={() => setActiveTab('allowlist')}
                    className={`border-b-2 px-3 py-2 text-xs font-semibold transition ${
                        activeTab === 'allowlist'
                            ? 'border-teal-600 text-teal-700 dark:text-teal-300'
                            : 'border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'
                    }`}
                >
                    IP Allowlist
                </button>
                <button
                    type="button"
                    role="tab"
                    aria-selected={activeTab === 'network'}
                    onClick={() => setActiveTab('network')}
                    className={`inline-flex items-center gap-1.5 border-b-2 px-3 py-2 text-xs font-semibold transition ${
                        activeTab === 'network'
                            ? 'border-teal-600 text-teal-700 dark:text-teal-300'
                            : 'border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'
                    }`}
                >
                    <span>Port, Protokol & Koneksi</span>
                    {warningCheckCount > 0 && (
                        <span className="rounded-full bg-amber-100 px-1.5 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                            {warningCheckCount}
                        </span>
                    )}
                </button>
            </div>

            {activeTab === 'allowlist' && (
                <>
                    {previewMode && (
                <div className="mb-4 flex flex-col gap-2 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900 dark:border-amber-900/70 dark:bg-amber-950/40 dark:text-amber-200 sm:flex-row sm:items-center sm:justify-between">
                    <div className="flex items-start gap-2.5">
                        <InfoIcon className="mt-0.5 h-4 w-4 shrink-0 text-amber-600 dark:text-amber-400" />
                        <div>
                            <p className="font-semibold">Mode Pratinjau UI</p>
                            <p className="mt-0.5 text-[11px] opacity-90">
                                Data awal dibaca dari <code>config/security.php</code> dan <code>ActivityLog</code>. Perubahan yang Anda coba di halaman ini hanya simulasi tampilan dan <strong>belum tersimpan</strong> ke database atau middleware.
                            </p>
                        </div>
                    </div>
                    <button type="button" onClick={resetPreview} className={`${riltButtonSecondaryClass} shrink-0`}>
                        Reset Pratinjau
                    </button>
                </div>
            )}

            {notice && (
                <div
                    className={`mb-4 flex items-center justify-between gap-3 rounded-xl border px-3.5 py-2.5 text-xs ${
                        notice.type === 'success'
                            ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                            : 'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200'
                    }`}
                >
                    <div className="flex items-center gap-2">
                        {notice.type === 'success' ? (
                            <CheckCircle2Icon className="h-4 w-4 shrink-0" />
                        ) : (
                            <AlertTriangleIcon className="h-4 w-4 shrink-0" />
                        )}
                        <span>{notice.text}</span>
                    </div>
                    <button
                        type="button"
                        onClick={() => setNotice(null)}
                        className="rounded p-0.5 hover:bg-black/5 dark:hover:bg-white/10"
                        aria-label="Tutup pemberitahuan"
                    >
                        <XIcon className="h-3.5 w-3.5" />
                    </button>
                </div>
            )}

            <div className="mb-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-[11px] font-semibold text-slate-500 dark:text-slate-400">IP Anda Saat Ini</div>
                    <div className="mt-1 font-mono text-lg font-bold text-slate-800 dark:text-slate-100">{clientIp}</div>
                    <div className="mt-1.5 flex flex-wrap gap-1">
                        <span
                            className={`rounded-full px-2 py-0.5 text-[10px] font-semibold ${
                                currentIpInGlobal
                                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                    : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300'
                            }`}
                        >
                            Global: {currentIpInGlobal ? 'Diizinkan' : 'Belum terdaftar'}
                        </span>
                        <span
                            className={`rounded-full px-2 py-0.5 text-[10px] font-semibold ${
                                currentIpInAdmin
                                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                    : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300'
                            }`}
                        >
                            Admin: {currentIpInAdmin ? 'Diizinkan' : 'Belum terdaftar'}
                        </span>
                    </div>
                </div>

                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Allowlist Global (Web)</div>
                    <div className="mt-1 flex items-center gap-2">
                        <span className={`text-lg font-bold ${globalEnabled ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400'}`}>
                            {globalEnabled ? 'Aktif' : 'Nonaktif'}
                        </span>
                    </div>
                    <div className="mt-1 text-xs text-slate-500">{activeGlobalEntries.length} IP/CIDR aktif</div>
                </div>

                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Allowlist Admin</div>
                    <div className="mt-1 flex items-center gap-2">
                        <span className={`text-lg font-bold ${adminEnabled ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400'}`}>
                            {adminEnabled ? 'Aktif' : 'Nonaktif'}
                        </span>
                    </div>
                    <div className="mt-1 text-xs text-slate-500">{activeAdminEntries.length} IP/CIDR aktif</div>
                </div>

                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Percobaan Diblokir</div>
                    <div className={`mt-1 text-lg font-bold ${blockedTotal > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-800 dark:text-slate-100'}`}>
                        {blockedTotal.toLocaleString('id-ID')}
                    </div>
                    <div className="mt-1 text-xs text-slate-500">Tercatat di ActivityLog</div>
                </div>
            </div>

            <div className="mb-4 grid gap-4 lg:grid-cols-2">
                <PageCard
                    title="Scope Global (Akses Aplikasi Web)"
                    subtitle="Membatasi seluruh halaman web SIMRS di grup middleware web"
                    badge={
                        <span
                            className={`rounded-full px-2 py-0.5 text-[10px] font-semibold ${
                                globalEnabled
                                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                    : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'
                            }`}
                        >
                            {globalEnabled ? 'AKTIF' : 'NONAKTIF'}
                        </span>
                    }
                    actions={
                        <button
                            type="button"
                            onClick={handleToggleGlobal}
                            className={globalEnabled ? riltButtonSecondaryClass : riltButtonPrimaryClass}
                        >
                            {globalEnabled ? 'Nonaktifkan' : 'Aktifkan'}
                        </button>
                    }
                >
                    <div className="space-y-3 text-xs text-slate-600 dark:text-slate-300">
                        <p>
                            Saat diaktifkan, hanya perangkat dari alamat IP/CIDR berstatus <strong>Aktif</strong> pada scope <code>global</code> yang dapat membuka aplikasi web. Endpoint API/webhook eksternal tetap terpisah.
                        </p>
                        <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-700 dark:bg-slate-800/50">
                            <span>
                                Status IP Anda: <code className="font-semibold">{clientIp}</code>
                            </span>
                            {currentIpInGlobal ? (
                                <span className="inline-flex items-center gap-1 font-semibold text-emerald-700 dark:text-emerald-400">
                                    <CheckCircle2Icon className="h-3.5 w-3.5" /> Aman (terdaftar)
                                </span>
                            ) : (
                                <button type="button" onClick={() => addCurrentIp('global')} className={riltButtonSecondaryClass}>
                                    + Tambahkan IP Saya
                                </button>
                            )}
                        </div>
                    </div>
                </PageCard>

                <PageCard
                    title="Scope Admin (Pengaturan & Sensitif)"
                    subtitle="Lapisan tambahan khusus menu Pengaturan, User, dan Log"
                    badge={
                        <span
                            className={`rounded-full px-2 py-0.5 text-[10px] font-semibold ${
                                adminEnabled
                                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                    : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'
                            }`}
                        >
                            {adminEnabled ? 'AKTIF' : 'NONAKTIF'}
                        </span>
                    }
                    actions={
                        <button
                            type="button"
                            onClick={handleToggleAdmin}
                            className={adminEnabled ? riltButtonSecondaryClass : riltButtonPrimaryClass}
                        >
                            {adminEnabled ? 'Nonaktifkan' : 'Aktifkan'}
                        </button>
                    }
                >
                    <div className="space-y-3 text-xs text-slate-600 dark:text-slate-300">
                        <p>
                            Cocok digunakan bila aplikasi dibuka dari jaringan cabang/faskes, namun menu <strong>Pengaturan Admin</strong> hanya boleh diakses dari LAN IT atau VPN resmi.
                        </p>
                        <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-700 dark:bg-slate-800/50">
                            <span>
                                Status IP Anda: <code className="font-semibold">{clientIp}</code>
                            </span>
                            {currentIpInAdmin ? (
                                <span className="inline-flex items-center gap-1 font-semibold text-emerald-700 dark:text-emerald-400">
                                    <CheckCircle2Icon className="h-3.5 w-3.5" /> Aman (terdaftar)
                                </span>
                            ) : (
                                <button type="button" onClick={() => addCurrentIp('admin')} className={riltButtonSecondaryClass}>
                                    + Tambahkan IP Saya
                                </button>
                            )}
                        </div>
                    </div>
                </PageCard>
            </div>

            <PageCard
                title="Daftar Alamat IP / CIDR yang Diizinkan"
                subtitle="Mendukung IPv4, IPv6, dan notasi subnet CIDR (mis. 192.168.1.0/24)"
                badge={
                    <span className="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        {filteredEntries.length} entri
                    </span>
                }
                actions={
                    <>
                        <select
                            aria-label="Perilaku saat daftar kosong"
                            value={emptyBehavior}
                            onChange={(e) => setEmptyBehavior(e.target.value as 'allow_all' | 'deny_all')}
                            className="min-h-8 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs text-slate-700 focus:border-brand focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 sm:min-h-7"
                        >
                            <option value="allow_all">Jika kosong: Loloskan semua (default)</option>
                            <option value="deny_all">Jika kosong: Tolak semua (fail-closed)</option>
                        </select>
                        <button type="button" onClick={() => openCreate('global')} className={riltButtonPrimaryClass}>
                            + Tambah IP / CIDR
                        </button>
                    </>
                }
            >
                {showForm && (
                    <form
                        onSubmit={submitForm}
                        className="mb-4 rounded-xl border border-teal-200 bg-teal-50/40 p-4 dark:border-teal-900/70 dark:bg-teal-950/20"
                    >
                        <div className="mb-3 flex items-center justify-between">
                            <h3 className="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-slate-100">
                                <ShieldCheckIcon className="h-4 w-4 text-teal-600 dark:text-teal-400" />
                                {form.id === null ? 'Tambah Entri Allowlist' : 'Ubah Entri Allowlist'}
                            </h3>
                            <button
                                type="button"
                                onClick={() => setShowForm(false)}
                                className="rounded p-1 text-slate-500 hover:bg-slate-200/70 dark:hover:bg-slate-700"
                                aria-label="Tutup form"
                            >
                                <XIcon className="h-4 w-4" />
                            </button>
                        </div>

                        <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            <FormField
                                label="Alamat IP / CIDR"
                                htmlFor="ip-input"
                                required
                                hint="Contoh: 192.168.10.0/24 atau 118.97.98.130"
                                error={formError}
                            >
                                <input
                                    id="ip-input"
                                    type="text"
                                    className={`${riltInputClass} font-mono`}
                                    placeholder="192.168.1.0/24"
                                    value={form.ip_or_cidr}
                                    onChange={(e) => {
                                        setForm((prev) => ({ ...prev, ip_or_cidr: e.target.value }));
                                        setFormError('');
                                    }}
                                />
                            </FormField>

                            <FormField label="Scope" htmlFor="ip-scope" required>
                                <select
                                    id="ip-scope"
                                    className={riltInputClass}
                                    value={form.scope}
                                    onChange={(e) => setForm((prev) => ({ ...prev, scope: e.target.value as Scope }))}
                                >
                                    <option value="global">Global (Seluruh Web)</option>
                                    <option value="admin">Admin (Pengaturan & Log)</option>
                                </select>
                            </FormField>

                            <FormField label="Label / Keterangan" htmlFor="ip-label">
                                <input
                                    id="ip-label"
                                    type="text"
                                    className={riltInputClass}
                                    placeholder="Mis. LAN Poli, VPN IT, ISP Utama"
                                    value={form.label}
                                    onChange={(e) => setForm((prev) => ({ ...prev, label: e.target.value }))}
                                />
                            </FormField>

                            <div className="flex flex-col justify-end gap-2">
                                <label className="flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-slate-200">
                                    <input
                                        type="checkbox"
                                        className="h-4 w-4 accent-teal-600"
                                        checked={form.is_active}
                                        onChange={(e) => setForm((prev) => ({ ...prev, is_active: e.target.checked }))}
                                    />
                                    Aktifkan entri ini
                                </label>
                                <div className="flex items-center gap-2">
                                    <button type="submit" className={riltButtonPrimaryClass}>
                                        {form.id === null ? 'Tambahkan' : 'Simpan'}
                                    </button>
                                    <button type="button" onClick={() => setForm((prev) => ({ ...prev, ip_or_cidr: clientIp }))} className={riltButtonSecondaryClass}>
                                        Pakai IP Saya
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                )}

                <div className="mb-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                    <input
                        type="text"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari IP, CIDR, atau label..."
                        className={`${riltInputClass} lg:col-span-2`}
                    />
                    <select
                        aria-label="Filter scope"
                        value={scopeFilter}
                        onChange={(e) => setScopeFilter(e.target.value as 'all' | Scope)}
                        className={riltInputClass}
                    >
                        <option value="all">Semua scope</option>
                        <option value="global">Global (Web)</option>
                        <option value="admin">Admin</option>
                    </select>
                    <select
                        aria-label="Filter status"
                        value={statusFilter}
                        onChange={(e) => setStatusFilter(e.target.value as 'all' | 'active' | 'inactive')}
                        className={riltInputClass}
                    >
                        <option value="all">Semua status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[760px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                {['IP / CIDR', 'Scope', 'Label / Keterangan', 'Sumber', 'Status', 'Aksi'].map((heading) => (
                                    <th key={heading} className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                        {heading}
                                    </th>
                                ))}
                            </tr>
                        </thead>
                        <tbody>
                            {filteredEntries.map((entry) => (
                                <tr key={entry.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                        <div className="flex flex-wrap items-center gap-2">
                                            <code className="font-mono text-xs font-semibold text-slate-800 dark:text-slate-100">
                                                {entry.ip_or_cidr}
                                            </code>
                                            {entry.is_current_ip && (
                                                <span className="rounded bg-teal-100 px-1.5 py-0.5 text-[10px] font-semibold text-teal-800 dark:bg-teal-950 dark:text-teal-300">
                                                    IP Anda
                                                </span>
                                            )}
                                        </div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                        <span
                                            className={`inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase ${
                                                entry.scope === 'admin'
                                                    ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300'
                                                    : 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300'
                                            }`}
                                        >
                                            {entry.scope}
                                        </span>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2.5 text-slate-700 dark:border-slate-800 dark:text-slate-300">
                                        {entry.label}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                        <span className="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                            {entry.source === 'env' ? '.env' : 'pratinjau'}
                                        </span>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                        <button
                                            type="button"
                                            onClick={() => toggleEntryActive(entry)}
                                            className={`inline-flex cursor-pointer items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold transition ${
                                                entry.is_active
                                                    ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200 dark:bg-emerald-950 dark:text-emerald-300'
                                                    : 'bg-slate-100 text-slate-500 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-400'
                                            }`}
                                        >
                                            {entry.is_active ? 'Aktif' : 'Nonaktif'}
                                        </button>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                        {confirmDeleteId === entry.id ? (
                                            <div className="flex items-center gap-1.5">
                                                <button type="button" onClick={() => deleteEntry(entry)} className={riltButtonDangerClass}>
                                                    Hapus
                                                </button>
                                                <button type="button" onClick={() => setConfirmDeleteId(null)} className={riltButtonSecondaryClass}>
                                                    Batal
                                                </button>
                                            </div>
                                        ) : (
                                            <div className="flex items-center gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(entry)}
                                                    className={riltIconEditClass}
                                                    title="Ubah"
                                                    aria-label={`Ubah ${entry.ip_or_cidr}`}
                                                >
                                                    <PencilIcon className="h-3.5 w-3.5" />
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => setConfirmDeleteId(entry.id)}
                                                    className={riltIconDangerClass}
                                                    title="Hapus"
                                                    aria-label={`Hapus ${entry.ip_or_cidr}`}
                                                >
                                                    <Trash2Icon className="h-3.5 w-3.5" />
                                                </button>
                                            </div>
                                        )}
                                    </td>
                                </tr>
                            ))}
                            {filteredEntries.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Tidak ada entri IP allowlist yang sesuai filter.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            <PageCard
                title="Riwayat Akses IP Diblokir Terbaru"
                subtitle="Diambil dari ActivityLog dengan kategori Security Alert - IP Diblokir"
                className="mt-4"
                actions={
                    <Link href="/log-aktifitas?activity=Security+Alert+-+IP+Diblokir" className={riltButtonSecondaryClass}>
                        Lihat Semua di Log Aktifitas
                    </Link>
                }
            >
                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[720px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                {['Waktu', 'Alamat IP', 'Pengguna', 'Keterangan'].map((heading) => (
                                    <th key={heading} className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                        {heading}
                                    </th>
                                ))}
                            </tr>
                        </thead>
                        <tbody>
                            {blockedLogs.map((log) => (
                                <tr key={log.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-medium text-slate-800 dark:text-slate-100">{log.created_at ?? '—'}</div>
                                        <div className="text-[10px] text-slate-500">{log.created_human}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <code className="rounded bg-rose-50 px-1.5 py-0.5 text-[11px] font-semibold text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                            {log.ip_address ?? '—'}
                                        </code>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{log.causer}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                        {log.description}
                                    </td>
                                </tr>
                            ))}
                            {blockedLogs.length === 0 && (
                                <tr>
                                    <td colSpan={4} className="p-8 text-center text-slate-500">
                                        Belum ada percobaan akses IP yang diblokir.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
                    </PageCard>
                </>
            )}

            {activeTab === 'network' && (
                <div className="space-y-4">
                    <div className="flex items-start gap-2.5 rounded-xl border border-sky-200 bg-sky-50 p-3 text-xs text-sky-900 dark:border-sky-900/70 dark:bg-sky-950/40 dark:text-sky-200">
                        <InfoIcon className="mt-0.5 h-4 w-4 shrink-0 text-sky-600 dark:text-sky-400" />
                        <div>
                            <p className="font-semibold">Panel Pendukung Audit (Read-Only)</p>
                            <p className="mt-0.5 text-[11px] opacity-90">
                                Pembatasan port, protokol, dan koneksi jaringan <strong>wajib diterapkan di level OS / Firewall / Reverse Proxy</strong> (bukan hanya dari aplikasi PHP). Halaman ini membantu inventarisasi justifikasi koneksi dan memeriksa konfigurasi dasar aplikasi tanpa menampilkan kredensial sensitif.
                            </p>
                        </div>
                    </div>

                    <PageCard
                        title="Pemeriksaan Cepat Konfigurasi Protokol & Sesi"
                        subtitle="Status konfigurasi dasar keamanan transport dan cookie sesi saat ini"
                        badge={
                            warningCheckCount > 0 ? (
                                <span className="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                                    {warningCheckCount} perlu perhatian
                                </span>
                            ) : (
                                <span className="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                    Semua aman
                                </span>
                            )
                        }
                    >
                        <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            {securityChecks.map((check) => (
                                <div
                                    key={check.key}
                                    className="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900"
                                >
                                    <div className="flex items-start justify-between gap-2">
                                        <h3 className="text-xs font-semibold text-slate-800 dark:text-slate-100">{check.label}</h3>
                                        <span
                                            className={`shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold uppercase ${
                                                check.status === 'ok'
                                                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                                    : check.status === 'warning'
                                                      ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'
                                                      : 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300'
                                            }`}
                                        >
                                            {check.status === 'ok' ? 'OK' : check.status === 'warning' ? 'Periksa' : 'Info'}
                                        </span>
                                    </div>
                                    <div className="mt-1.5 font-mono text-xs font-bold text-slate-700 dark:text-slate-200">
                                        {check.value}
                                    </div>
                                    <p className="mt-1 text-[11px] leading-snug text-slate-500 dark:text-slate-400">{check.note}</p>
                                </div>
                            ))}
                        </div>
                    </PageCard>

                    <PageCard
                        title="Inventarisasi Port, Protokol & Koneksi Jaringan"
                        subtitle="Daftar koneksi yang memiliki justifikasi operasional (host/port tanpa kredensial)"
                        badge={
                            <span className="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                {filteredInventory.length} layanan
                            </span>
                        }
                        actions={
                            <select
                                aria-label="Filter arah koneksi"
                                value={directionFilter}
                                onChange={(e) => setDirectionFilter(e.target.value as 'all' | 'inbound' | 'internal' | 'outbound')}
                                className="min-h-8 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs text-slate-700 focus:border-brand focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 sm:min-h-7"
                            >
                                <option value="all">Semua arah</option>
                                <option value="inbound">Inbound</option>
                                <option value="internal">Internal</option>
                                <option value="outbound">Outbound</option>
                            </select>
                        }
                    >
                        <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                            <table className="w-full min-w-[820px] text-left text-xs">
                                <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <tr>
                                        {['Arah', 'Layanan / Integrasi', 'Protokol', 'Port / Tujuan', 'Eksposur', 'Status', 'Justifikasi Operasional'].map((heading) => (
                                            <th key={heading} className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                                {heading}
                                            </th>
                                        ))}
                                    </tr>
                                </thead>
                                <tbody>
                                    {filteredInventory.map((item) => (
                                        <tr key={item.id} className="align-top hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                            <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                                <span
                                                    className={`inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase ${
                                                        item.direction === 'inbound'
                                                            ? 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300'
                                                            : item.direction === 'internal'
                                                              ? 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'
                                                              : 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300'
                                                    }`}
                                                >
                                                    {item.direction}
                                                </span>
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2.5 font-semibold text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                                {item.service}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2.5 whitespace-nowrap text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                                {item.protocol}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                                <code className="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] dark:bg-slate-800">
                                                    {item.endpoint}
                                                </code>
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2.5 text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                                {item.exposure}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                                <span
                                                    className={`inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase ${
                                                        item.status === 'ok' || item.status === 'aktif' || item.status === 'wajib'
                                                            ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                                            : item.status === 'periksa'
                                                              ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'
                                                              : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'
                                                    }`}
                                                >
                                                    {item.status}
                                                </span>
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2.5 text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                                {item.justification}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </PageCard>

                    <PageCard
                        title="Checklist Hardening Server & Firewall"
                        subtitle="Panduan verifikasi di luar aplikasi (OS, Nginx/Apache, dan jaringan faskes)"
                    >
                        <ul className="space-y-2 text-xs text-slate-600 dark:text-slate-300">
                            <li className="flex items-start gap-2">
                                <CheckCircle2Icon className="mt-0.5 h-3.5 w-3.5 shrink-0 text-teal-600 dark:text-teal-400" />
                                <span>Tutup seluruh port inbound selain <code>443/TCP</code> (HTTPS), <code>80/TCP</code> (redirect ke HTTPS bila perlu), dan port SSH yang dibatasi IP admin/VPN.</span>
                            </li>
                            <li className="flex items-start gap-2">
                                <CheckCircle2Icon className="mt-0.5 h-3.5 w-3.5 shrink-0 text-teal-600 dark:text-teal-400" />
                                <span>Pastikan service internal seperti MySQL/PostgreSQL (<code>3306</code>/<code>5432</code>), Redis (<code>6379</code>), PHP-FPM (<code>9000</code>), dan Vite dev server (<code>5173</code>) tidak terekspos ke publik.</span>
                            </li>
                            <li className="flex items-start gap-2">
                                <CheckCircle2Icon className="mt-0.5 h-3.5 w-3.5 shrink-0 text-teal-600 dark:text-teal-400" />
                                <span>Batasi koneksi keluar (<em>egress</em>) hanya ke endpoint yang dijustifikasi: BPJS Kesehatan, SATUSEHAT, SMTP/WhatsApp gateway, dan DNS/update server resmi.</span>
                            </li>
                            <li className="flex items-start gap-2">
                                <CheckCircle2Icon className="mt-0.5 h-3.5 w-3.5 shrink-0 text-teal-600 dark:text-teal-400" />
                                <span>Nonaktifkan service debug, port testing, atau protokol tidak terenkripsi (FTP/Telnet/HTTP polos) di server production.</span>
                            </li>
                        </ul>
                    </PageCard>
                </div>
            )}
        </AppLayout>
    );
}
