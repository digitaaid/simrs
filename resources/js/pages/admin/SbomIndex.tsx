import { Head, Link } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import {
    CheckCircle2Icon,
    InfoIcon,
    PackageIcon,
    SearchIcon,
    ShieldCheckIcon,
} from '@/components/layout/Icons';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

type ComposerPackage = {
    name: string;
    version: string;
    constraint: string | null;
    scope: 'production' | 'dev';
    isDirect: boolean;
    type: string;
    licenses: string[];
    description: string;
    releasedAt: string | null;
    homepage: string | null;
};

type NpmPackage = {
    name: string;
    version: string;
    constraint: string | null;
    scope: 'production' | 'dev';
    isDirect: boolean;
    licenses: string[];
    resolved: string | null;
};

type LicenseSummary = {
    name: string;
    count: number;
};

type ChecklistItem = {
    id: string;
    title: string;
    frequency: string;
    command: string | null;
    description: string;
    category: string;
};

type Props = {
    generatedAt: string;
    runtime: {
        appName: string;
        appEnv: string;
        appLicense: string;
        phpVersion: string;
        laravelVersion: string;
        composerLockExists: boolean;
        composerLockUpdatedAt: string | null;
        composerContentHash: string | null;
        npmLockExists: boolean;
        npmLockUpdatedAt: string | null;
        npmLockVersion: number | null;
    };
    composerPackages: ComposerPackage[];
    npmPackages: NpmPackage[];
    licenseSummary: LicenseSummary[];
    maintenanceChecklist: ChecklistItem[];
};

type TabKey = 'composer' | 'npm' | 'licenses' | 'policy';

const PAGE_SIZE = 25;

function downloadBlob(filename: string, content: string, mimeType: string) {
    const blob = new Blob([content], { type: mimeType });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
}

function escapeCsvCell(value: string): string {
    const normalized = value.replace(/\r?\n/g, ' ');
    if (/[",]/.test(normalized)) {
        return `"${normalized.replace(/"/g, '""')}"`;
    }
    return normalized;
}

export default function SbomIndex({
    generatedAt,
    runtime,
    composerPackages,
    npmPackages,
    licenseSummary,
    maintenanceChecklist,
}: Props) {
    const [activeTab, setActiveTab] = useState<TabKey>('composer');
    const [search, setSearch] = useState('');
    const [scopeFilter, setScopeFilter] = useState<'all' | 'production' | 'dev'>('all');
    const [relationFilter, setRelationFilter] = useState<'all' | 'direct' | 'transitive'>('direct');
    const [licenseFilter, setLicenseFilter] = useState('all');
    const [page, setPage] = useState(1);

    const composerStats = useMemo(() => {
        const prod = composerPackages.filter((p) => p.scope === 'production').length;
        const dev = composerPackages.length - prod;
        const direct = composerPackages.filter((p) => p.isDirect).length;
        return { total: composerPackages.length, prod, dev, direct };
    }, [composerPackages]);

    const npmStats = useMemo(() => {
        const prod = npmPackages.filter((p) => p.scope === 'production').length;
        const dev = npmPackages.length - prod;
        const direct = npmPackages.filter((p) => p.isDirect).length;
        return { total: npmPackages.length, prod, dev, direct };
    }, [npmPackages]);

    const totalComponents = composerStats.total + npmStats.total;
    const totalDirect = composerStats.direct + npmStats.direct;

    const resetPage = () => setPage(1);

    const filteredComposer = useMemo(() => {
        const keyword = search.trim().toLowerCase();
        return composerPackages.filter((pkg) => {
            if (scopeFilter !== 'all' && pkg.scope !== scopeFilter) return false;
            if (relationFilter === 'direct' && !pkg.isDirect) return false;
            if (relationFilter === 'transitive' && pkg.isDirect) return false;
            if (licenseFilter !== 'all' && !pkg.licenses.includes(licenseFilter)) return false;
            if (keyword !== '') {
                const hay = `${pkg.name} ${pkg.version} ${pkg.description} ${pkg.licenses.join(' ')}`.toLowerCase();
                if (!hay.includes(keyword)) return false;
            }
            return true;
        });
    }, [composerPackages, search, scopeFilter, relationFilter, licenseFilter]);

    const filteredNpm = useMemo(() => {
        const keyword = search.trim().toLowerCase();
        return npmPackages.filter((pkg) => {
            if (scopeFilter !== 'all' && pkg.scope !== scopeFilter) return false;
            if (relationFilter === 'direct' && !pkg.isDirect) return false;
            if (relationFilter === 'transitive' && pkg.isDirect) return false;
            if (licenseFilter !== 'all' && !pkg.licenses.includes(licenseFilter)) return false;
            if (keyword !== '') {
                const hay = `${pkg.name} ${pkg.version} ${pkg.licenses.join(' ')}`.toLowerCase();
                if (!hay.includes(keyword)) return false;
            }
            return true;
        });
    }, [npmPackages, search, scopeFilter, relationFilter, licenseFilter]);

    const currentListLength = activeTab === 'composer' ? filteredComposer.length : filteredNpm.length;
    const totalPages = Math.max(1, Math.ceil(currentListLength / PAGE_SIZE));
    const safePage = Math.min(page, totalPages);
    const pagedComposer = useMemo(
        () => filteredComposer.slice((safePage - 1) * PAGE_SIZE, safePage * PAGE_SIZE),
        [filteredComposer, safePage],
    );
    const pagedNpm = useMemo(
        () => filteredNpm.slice((safePage - 1) * PAGE_SIZE, safePage * PAGE_SIZE),
        [filteredNpm, safePage],
    );

    const handleTabChange = (tab: TabKey) => {
        setActiveTab(tab);
        setPage(1);
    };

    const handleExportJson = () => {
        const payload = {
            format: 'SIMRS-SBOM',
            generatedAt,
            application: {
                name: runtime.appName,
                environment: runtime.appEnv,
                license: runtime.appLicense,
                phpVersion: runtime.phpVersion,
                laravelVersion: runtime.laravelVersion,
            },
            lockFiles: {
                composerLockExists: runtime.composerLockExists,
                composerLockUpdatedAt: runtime.composerLockUpdatedAt,
                composerContentHash: runtime.composerContentHash,
                npmLockExists: runtime.npmLockExists,
                npmLockUpdatedAt: runtime.npmLockUpdatedAt,
                npmLockVersion: runtime.npmLockVersion,
            },
            summary: {
                totalComponents,
                composer: composerStats,
                npm: npmStats,
                uniqueLicenses: licenseSummary.length,
            },
            components: [
                ...composerPackages.map((pkg) => ({
                    ecosystem: 'composer',
                    name: pkg.name,
                    version: pkg.version,
                    constraint: pkg.constraint,
                    scope: pkg.scope,
                    relation: pkg.isDirect ? 'direct' : 'transitive',
                    type: pkg.type,
                    licenses: pkg.licenses,
                    releasedAt: pkg.releasedAt,
                    description: pkg.description,
                })),
                ...npmPackages.map((pkg) => ({
                    ecosystem: 'npm',
                    name: pkg.name,
                    version: pkg.version,
                    constraint: pkg.constraint,
                    scope: pkg.scope,
                    relation: pkg.isDirect ? 'direct' : 'transitive',
                    licenses: pkg.licenses,
                })),
            ],
        };

        const dateStamp = new Date().toISOString().slice(0, 10);
        downloadBlob(
            `sbom-simrs-${dateStamp}.json`,
            JSON.stringify(payload, null, 2),
            'application/json;charset=utf-8',
        );
    };

    const handleExportCsv = () => {
        const headers = [
            'Ekosistem',
            'Nama Paket',
            'Versi Terpasang',
            'Constraint',
            'Scope',
            'Relasi',
            'Lisensi',
            'Keterangan',
        ];
        const rows = [
            ...composerPackages.map((pkg) => [
                'composer',
                pkg.name,
                pkg.version,
                pkg.constraint ?? '',
                pkg.scope,
                pkg.isDirect ? 'direct' : 'transitive',
                pkg.licenses.join('; '),
                pkg.description,
            ]),
            ...npmPackages.map((pkg) => [
                'npm',
                pkg.name,
                pkg.version,
                pkg.constraint ?? '',
                pkg.scope,
                pkg.isDirect ? 'direct' : 'transitive',
                pkg.licenses.join('; '),
                pkg.resolved ?? '',
            ]),
        ];

        const csv = [headers, ...rows]
            .map((row) => row.map((cell) => escapeCsvCell(String(cell))).join(','))
            .join('\n');

        const dateStamp = new Date().toISOString().slice(0, 10);
        downloadBlob(`sbom-simrs-${dateStamp}.csv`, csv, 'text/csv;charset=utf-8');
    };

    return (
        <AppLayout title="SBOM & Dependency">
            <Head title="SBOM & Dependency" />

            <div className="space-y-4">
                {/* Header */}
                <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div className="flex flex-wrap items-center gap-2">
                            <h1 className="text-lg font-semibold text-slate-900 dark:text-slate-100">
                                Software Bill of Materials (SBOM)
                            </h1>
                            <span className="inline-flex items-center gap-1 rounded-full border border-sky-200 bg-sky-50 px-2 py-0.5 text-[11px] font-medium text-sky-700 dark:border-sky-800/70 dark:bg-sky-950/50 dark:text-sky-300">
                                <PackageIcon className="h-3 w-3" />
                                Read-Only Inventaris
                            </span>
                        </div>
                        <p className="mt-1 max-w-3xl text-xs text-slate-500 dark:text-slate-400">
                            Daftar library, framework, dan dependency pihak ketiga yang digunakan aplikasi SIMRS
                            beserta informasi lisensi dan panduan pemeliharaan keamanan berkala.
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        <button type="button" onClick={handleExportCsv} className={riltButtonSecondaryClass}>
                            Ekspor CSV
                        </button>
                        <button type="button" onClick={handleExportJson} className={riltButtonPrimaryClass}>
                            Ekspor JSON
                        </button>
                        <Link href="/ip-allowlist" className={riltButtonSecondaryClass}>
                            IP Allowlist
                        </Link>
                    </div>
                </div>

                {/* Info Banner */}
                <div className="flex items-start gap-2.5 rounded-xl border border-amber-200 bg-amber-50/80 px-3.5 py-2.5 text-xs text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200">
                    <InfoIcon className="mt-0.5 h-4 w-4 shrink-0" />
                    <div className="space-y-0.5">
                        <p className="font-medium">
                            Data dibaca langsung dari <code>composer.lock</code> dan <code>package-lock.json</code>.
                        </p>
                        <p className="text-[11px] text-amber-700 dark:text-amber-300">
                            Halaman ini hanya menampilkan inventaris komponen (tanpa menjalankan pembaruan otomatis
                            atau pemindaian CVE langsung di server). Gunakan checklist pada tab{' '}
                            <strong>Kebijakan &amp; Pembaruan</strong> untuk audit berkala.
                        </p>
                    </div>
                </div>

                {/* KPI Summary Cards */}
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div className="rounded-xl border border-slate-200 bg-white p-3.5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                            Total Komponen
                        </div>
                        <div className="mt-1 text-2xl font-bold text-slate-900 dark:text-slate-100">
                            {totalComponents}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            {totalDirect} langsung (direct) &middot; {totalComponents - totalDirect} transitif
                        </div>
                    </div>

                    <div className="rounded-xl border border-slate-200 bg-white p-3.5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                            PHP (Composer)
                        </div>
                        <div className="mt-1 text-2xl font-bold text-indigo-700 dark:text-indigo-300">
                            {composerStats.total}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            {composerStats.prod} prod &middot; {composerStats.dev} dev &middot; PHP {runtime.phpVersion}
                        </div>
                    </div>

                    <div className="rounded-xl border border-slate-200 bg-white p-3.5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                            Frontend (NPM)
                        </div>
                        <div className="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-300">
                            {npmStats.total}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            {npmStats.prod} prod &middot; {npmStats.dev} dev &middot; Lock v{runtime.npmLockVersion ?? '-'}
                        </div>
                    </div>

                    <div className="rounded-xl border border-slate-200 bg-white p-3.5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                            Lisensi &amp; Sinkronisasi
                        </div>
                        <div className="mt-1 text-2xl font-bold text-slate-900 dark:text-slate-100">
                            {licenseSummary.length}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            Aplikasi: {runtime.appLicense} &middot; Laravel {runtime.laravelVersion}
                        </div>
                    </div>
                </div>

                {/* Tabs */}
                <div className="flex flex-wrap gap-1.5 border-b border-slate-200 dark:border-slate-800">
                    {(
                        [
                            { key: 'composer', label: `Composer PHP (${composerStats.total})` },
                            { key: 'npm', label: `NPM Frontend (${npmStats.total})` },
                            { key: 'licenses', label: `Runtime & Lisensi (${licenseSummary.length})` },
                            { key: 'policy', label: 'Kebijakan & Pembaruan' },
                        ] as const
                    ).map((tab) => {
                        const active = activeTab === tab.key;
                        return (
                            <button
                                key={tab.key}
                                type="button"
                                onClick={() => handleTabChange(tab.key)}
                                className={`cursor-pointer border-b-2 px-3 py-2 text-xs font-medium transition ${
                                    active
                                        ? 'border-brand text-brand'
                                        : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200'
                                }`}
                            >
                                {tab.label}
                            </button>
                        );
                    })}
                </div>

                {/* Tab Content: Composer / NPM */}
                {(activeTab === 'composer' || activeTab === 'npm') && (
                    <PageCard
                        title={
                            activeTab === 'composer'
                                ? 'Daftar Dependency PHP (Composer)'
                                : 'Daftar Dependency Frontend (NPM)'
                        }
                        subtitle={
                            activeTab === 'composer'
                                ? runtime.composerLockExists
                                    ? `Sumber: composer.lock (diperbarui ${runtime.composerLockUpdatedAt ?? '-'}, hash ${runtime.composerContentHash ?? '-'})`
                                    : 'Fallback ke composer.json (composer.lock tidak ditemukan).'
                                : runtime.npmLockExists
                                  ? `Sumber: package-lock.json v${runtime.npmLockVersion ?? '-'} (diperbarui ${runtime.npmLockUpdatedAt ?? '-'})`
                                  : 'Fallback ke package.json (package-lock.json tidak ditemukan).'
                        }
                        badge={
                            <span className="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                {currentListLength} paket ditampilkan
                            </span>
                        }
                        noPadding
                    >
                        {/* Filters */}
                        <div className="grid grid-cols-1 gap-2 border-b border-slate-200 bg-slate-50/50 p-3 dark:border-slate-800 dark:bg-slate-800/30 sm:grid-cols-2 lg:grid-cols-4">
                            <div className="relative">
                                <SearchIcon className="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                                <input
                                    type="text"
                                    value={search}
                                    onChange={(e) => {
                                        setSearch(e.target.value);
                                        resetPage();
                                    }}
                                    placeholder="Cari nama paket, versi, lisensi..."
                                    className={`${riltInputClass} pl-8`}
                                />
                            </div>

                            <select
                                value={relationFilter}
                                onChange={(e) => {
                                    setRelationFilter(e.target.value as 'all' | 'direct' | 'transitive');
                                    resetPage();
                                }}
                                className={riltInputClass}
                            >
                                <option value="direct">Hanya Dependency Langsung (Direct)</option>
                                <option value="transitive">Hanya Transitif (Sub-dependency)</option>
                                <option value="all">Semua Relasi (Direct + Transitif)</option>
                            </select>

                            <select
                                value={scopeFilter}
                                onChange={(e) => {
                                    setScopeFilter(e.target.value as 'all' | 'production' | 'dev');
                                    resetPage();
                                }}
                                className={riltInputClass}
                            >
                                <option value="all">Semua Scope (Prod + Dev)</option>
                                <option value="production">Production (require / dependencies)</option>
                                <option value="dev">Development (require-dev / devDependencies)</option>
                            </select>

                            <select
                                value={licenseFilter}
                                onChange={(e) => {
                                    setLicenseFilter(e.target.value);
                                    resetPage();
                                }}
                                className={riltInputClass}
                            >
                                <option value="all">Semua Lisensi</option>
                                {licenseSummary.map((lic) => (
                                    <option key={lic.name} value={lic.name}>
                                        {lic.name} ({lic.count})
                                    </option>
                                ))}
                            </select>
                        </div>

                        {/* Table */}
                        <div className="overflow-x-auto">
                            <table className="w-full min-w-[780px] border-collapse text-left text-xs">
                                <thead>
                                    <tr className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                        <th className="px-3.5 py-2.5">Nama Paket</th>
                                        <th className="px-3.5 py-2.5">Versi Terpasang</th>
                                        <th className="px-3.5 py-2.5">Scope</th>
                                        <th className="px-3.5 py-2.5">Relasi</th>
                                        <th className="px-3.5 py-2.5">Lisensi</th>
                                        <th className="px-3.5 py-2.5">
                                            {activeTab === 'composer' ? 'Keterangan / Rilis' : 'Constraint'}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                    {activeTab === 'composer' &&
                                        pagedComposer.map((pkg) => (
                                            <tr
                                                key={`${pkg.scope}-${pkg.name}`}
                                                className="hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                                            >
                                                <td className="px-3.5 py-2.5 align-top font-mono text-[11.5px] font-medium text-slate-900 dark:text-slate-100">
                                                    {pkg.homepage ? (
                                                        <a
                                                            href={pkg.homepage}
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            className="text-brand hover:underline"
                                                        >
                                                            {pkg.name}
                                                        </a>
                                                    ) : (
                                                        pkg.name
                                                    )}
                                                    {pkg.constraint && (
                                                        <span className="ml-1.5 text-[10.5px] font-normal text-slate-400">
                                                            ({pkg.constraint})
                                                        </span>
                                                    )}
                                                </td>
                                                <td className="px-3.5 py-2.5 align-top font-mono text-[11.5px] whitespace-nowrap text-slate-700 dark:text-slate-300">
                                                    {pkg.version}
                                                </td>
                                                <td className="px-3.5 py-2.5 align-top whitespace-nowrap">
                                                    <span
                                                        className={`inline-flex rounded-full px-2 py-0.5 text-[10.5px] font-medium ${
                                                            pkg.scope === 'production'
                                                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                                                : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'
                                                        }`}
                                                    >
                                                        {pkg.scope === 'production' ? 'Production' : 'Dev'}
                                                    </span>
                                                </td>
                                                <td className="px-3.5 py-2.5 align-top whitespace-nowrap">
                                                    <span
                                                        className={`inline-flex rounded-full px-2 py-0.5 text-[10.5px] font-medium ${
                                                            pkg.isDirect
                                                                ? 'bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300'
                                                                : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'
                                                        }`}
                                                    >
                                                        {pkg.isDirect ? 'Direct' : 'Transitif'}
                                                    </span>
                                                </td>
                                                <td className="px-3.5 py-2.5 align-top text-[11px] whitespace-nowrap text-slate-700 dark:text-slate-300">
                                                    {pkg.licenses.join(', ')}
                                                </td>
                                                <td className="max-w-xs px-3.5 py-2.5 align-top text-[11px] text-slate-500 dark:text-slate-400">
                                                    <div className="line-clamp-2">{pkg.description || '-'}</div>
                                                    {pkg.releasedAt && (
                                                        <div className="mt-0.5 text-[10.5px] text-slate-400">
                                                            Rilis: {pkg.releasedAt}
                                                        </div>
                                                    )}
                                                </td>
                                            </tr>
                                        ))}

                                    {activeTab === 'npm' &&
                                        pagedNpm.map((pkg) => (
                                            <tr
                                                key={`${pkg.scope}-${pkg.name}-${pkg.version}`}
                                                className="hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                                            >
                                                <td className="px-3.5 py-2.5 align-top font-mono text-[11.5px] font-medium text-slate-900 dark:text-slate-100">
                                                    {pkg.name}
                                                </td>
                                                <td className="px-3.5 py-2.5 align-top font-mono text-[11.5px] whitespace-nowrap text-slate-700 dark:text-slate-300">
                                                    {pkg.version}
                                                </td>
                                                <td className="px-3.5 py-2.5 align-top whitespace-nowrap">
                                                    <span
                                                        className={`inline-flex rounded-full px-2 py-0.5 text-[10.5px] font-medium ${
                                                            pkg.scope === 'production'
                                                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                                                : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'
                                                        }`}
                                                    >
                                                        {pkg.scope === 'production' ? 'Production' : 'Dev'}
                                                    </span>
                                                </td>
                                                <td className="px-3.5 py-2.5 align-top whitespace-nowrap">
                                                    <span
                                                        className={`inline-flex rounded-full px-2 py-0.5 text-[10.5px] font-medium ${
                                                            pkg.isDirect
                                                                ? 'bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300'
                                                                : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'
                                                        }`}
                                                    >
                                                        {pkg.isDirect ? 'Direct' : 'Transitif'}
                                                    </span>
                                                </td>
                                                <td className="px-3.5 py-2.5 align-top text-[11px] whitespace-nowrap text-slate-700 dark:text-slate-300">
                                                    {pkg.licenses.join(', ')}
                                                </td>
                                                <td className="px-3.5 py-2.5 align-top font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                                    {pkg.constraint ?? '-'}
                                                </td>
                                            </tr>
                                        ))}

                                    {currentListLength === 0 && (
                                        <tr>
                                            <td
                                                colSpan={6}
                                                className="px-4 py-8 text-center text-xs text-slate-500 dark:text-slate-400"
                                            >
                                                Tidak ada paket yang cocok dengan filter saat ini.
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>

                        {/* Pagination */}
                        {totalPages > 1 && (
                            <div className="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 px-4 py-2.5 text-xs text-slate-600 dark:border-slate-800 dark:text-slate-400">
                                <span>
                                    Halaman {safePage} dari {totalPages} ({currentListLength} total paket)
                                </span>
                                <div className="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        disabled={safePage <= 1}
                                        onClick={() => setPage((p) => Math.max(1, p - 1))}
                                        className={riltButtonSecondaryClass}
                                    >
                                        Sebelumnya
                                    </button>
                                    <button
                                        type="button"
                                        disabled={safePage >= totalPages}
                                        onClick={() => setPage((p) => Math.min(totalPages, p + 1))}
                                        className={riltButtonSecondaryClass}
                                    >
                                        Berikutnya
                                    </button>
                                </div>
                            </div>
                        )}
                    </PageCard>
                )}

                {/* Tab Content: Runtime & Licenses */}
                {activeTab === 'licenses' && (
                    <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <PageCard
                            title="Informasi Runtime & Lock File"
                            subtitle="Ringkasan lingkungan aplikasi dan sumber inventaris SBOM."
                        >
                            <dl className="divide-y divide-slate-100 text-xs dark:divide-slate-800">
                                {[
                                    ['Nama Aplikasi', runtime.appName],
                                    ['Environment', runtime.appEnv],
                                    ['Lisensi Proyek Utama', runtime.appLicense],
                                    ['Versi PHP', runtime.phpVersion],
                                    ['Versi Laravel Framework', runtime.laravelVersion],
                                    ['Update Terakhir composer.lock', runtime.composerLockUpdatedAt ?? 'Tidak ditemukan'],
                                    ['Content Hash composer.lock', runtime.composerContentHash ?? '-'],
                                    ['Update Terakhir package-lock.json', runtime.npmLockUpdatedAt ?? 'Tidak ditemukan'],
                                    ['Lockfile Version NPM', runtime.npmLockVersion ? `v${runtime.npmLockVersion}` : '-'],
                                    ['Waktu Render SBOM', generatedAt],
                                ].map(([label, value]) => (
                                    <div key={label} className="flex items-center justify-between gap-4 py-2">
                                        <dt className="text-slate-500 dark:text-slate-400">{label}</dt>
                                        <dd className="text-right font-mono text-[11.5px] font-medium text-slate-800 dark:text-slate-200">
                                            {value}
                                        </dd>
                                    </div>
                                ))}
                            </dl>
                        </PageCard>

                        <PageCard
                            title="Distribusi Lisensi Komponen"
                            subtitle="Rekap lisensi seluruh dependency PHP & NPM yang terdeteksi."
                        >
                            <div className="max-h-[360px] space-y-2.5 overflow-y-auto pr-1">
                                {licenseSummary.map((lic) => {
                                    const percent = totalComponents > 0 ? Math.round((lic.count / totalComponents) * 100) : 0;
                                    return (
                                        <div key={lic.name} className="space-y-1">
                                            <div className="flex items-center justify-between text-xs">
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        setLicenseFilter(lic.name);
                                                        setRelationFilter('all');
                                                        setActiveTab('composer');
                                                        setPage(1);
                                                    }}
                                                    className="cursor-pointer font-medium text-slate-800 hover:text-brand hover:underline dark:text-slate-200"
                                                >
                                                    {lic.name}
                                                </button>
                                                <span className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    {lic.count} paket ({percent}%)
                                                </span>
                                            </div>
                                            <div className="h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                                <div
                                                    className="h-full rounded-full bg-brand"
                                                    style={{ width: `${Math.max(2, percent)}%` }}
                                                />
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </PageCard>
                    </div>
                )}

                {/* Tab Content: Maintenance Policy */}
                {activeTab === 'policy' && (
                    <PageCard
                        title="Kebijakan & Checklist Pembaruan Dependency"
                        subtitle="Panduan pemeliharaan berkala vendor untuk menghindari komponen dengan kerentanan keamanan."
                        badge={
                            <span className="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                <ShieldCheckIcon className="h-3 w-3" />
                                Kepatuhan Keamanan
                            </span>
                        }
                    >
                        <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
                            {maintenanceChecklist.map((item) => (
                                <div
                                    key={item.id}
                                    className="rounded-xl border border-slate-200 bg-slate-50/50 p-3.5 dark:border-slate-800 dark:bg-slate-800/30"
                                >
                                    <div className="flex items-start justify-between gap-2">
                                        <div className="flex items-start gap-2">
                                            <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
                                            <div>
                                                <h3 className="text-xs font-semibold text-slate-900 dark:text-slate-100">
                                                    {item.title}
                                                </h3>
                                                <span className="mt-0.5 inline-block text-[10.5px] font-medium text-slate-500 dark:text-slate-400">
                                                    Frekuensi: {item.frequency}
                                                </span>
                                            </div>
                                        </div>
                                        <span className="shrink-0 rounded-full bg-slate-200/70 px-2 py-0.5 text-[10px] font-medium text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                                            {item.category}
                                        </span>
                                    </div>
                                    <p className="mt-2 text-[11.5px] leading-relaxed text-slate-600 dark:text-slate-300">
                                        {item.description}
                                    </p>
                                    {item.command && (
                                        <pre className="mt-2 overflow-x-auto rounded-lg border border-slate-200 bg-slate-900 px-2.5 py-1.5 font-mono text-[11px] text-emerald-300 dark:border-slate-700">
                                            {item.command}
                                        </pre>
                                    )}
                                </div>
                            ))}
                        </div>
                    </PageCard>
                )}
            </div>
        </AppLayout>
    );
}
