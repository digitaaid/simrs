import { Head, Link, router } from '@inertiajs/react';
import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
    Badge,
    Button,
    ConfirmDialog,
    EmptyState,
    PageCard,
    Pagination,
    ResponsiveTable,
    riltInputClass,
    type PaginationLinkItem,
    type ResponsiveTableColumn,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface PegawaiRow {
    id: number;
    name: string;
    username: string;
    email: string;
    phone: string | null;
    nik: string | null;
    idpractitioner: string | null;
    practitioner_source: string | null;
    nohp: string | null;
    departemen: string | null;
    pendidikan: string | null;
    sip: string | null;
    str: string | null;
    status: string;
    updated_at: string | null;
}

interface Filters {
    search: string;
    status: string;
    sort: string;
    direction: 'asc' | 'desc';
    per_page: number;
}

interface Props {
    pegawais: {
        data: PegawaiRow[];
        total: number;
        from: number | null;
        to: number | null;
        links: PaginationLinkItem[];
    };
    filters: Filters;
}

const PER_PAGE_OPTIONS = [15, 25, 50, 100];

function CopyButton({ value, label }: { value: string; label: string }) {
    const [copied, setCopied] = useState(false);

    const handleCopy = async (e: React.MouseEvent) => {
        e.stopPropagation();
        try {
            await navigator.clipboard.writeText(value);
            setCopied(true);
            showRiltToast('success', `${label} disalin ke clipboard.`);
            setTimeout(() => setCopied(false), 1500);
        } catch {
            showRiltToast('error', `Gagal menyalin ${label}.`);
        }
    };

    return (
        <button
            type="button"
            onClick={handleCopy}
            title={`Salin ${label}`}
            aria-label={`Salin ${label}`}
            className="inline-flex h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded text-slate-400 transition hover:bg-slate-200/70 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
        >
            {copied ? (
                <svg className="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            ) : (
                <svg className="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round">
                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                </svg>
            )}
        </button>
    );
}

function SortIcon({ active, direction }: { active: boolean; direction: 'asc' | 'desc' }) {
    if (!active) {
        return (
            <svg className="h-3 w-3 text-slate-300 dark:text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round">
                <path d="m7 15 5 5 5-5" />
                <path d="m7 9 5-5 5 5" />
            </svg>
        );
    }
    return direction === 'asc' ? (
        <svg className="h-3 w-3 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.25} strokeLinecap="round" strokeLinejoin="round">
            <path d="m7 14 5-5 5 5" />
        </svg>
    ) : (
        <svg className="h-3 w-3 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.25} strokeLinecap="round" strokeLinejoin="round">
            <path d="m7 10 5 5 5-5" />
        </svg>
    );
}

export default function PegawaiIndex({ pegawais, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [isFetching, setIsFetching] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState<PegawaiRow | null>(null);
    const [deleteBusy, setDeleteBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = useCallback(
        (params: Partial<Filters>) => {
            const next: Filters = { ...filters, ...params };
            router.get(
                '/rilt/pegawai',
                {
                    search: next.search || undefined,
                    status: next.status || undefined,
                    sort: next.sort,
                    direction: next.direction,
                    per_page: next.per_page !== 20 ? next.per_page : undefined,
                },
                {
                    preserveState: true,
                    preserveScroll: true,
                    replace: true,
                    onStart: () => setIsFetching(true),
                    onFinish: () => setIsFetching(false),
                },
            );
        },
        [filters],
    );

    useEffect(() => {
        setSearch(filters.search);
    }, [filters.search]);

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        if (search === filters.search) return;
        const t = setTimeout(() => visit({ search }), 320);
        return () => clearTimeout(t);
    }, [search, filters.search, visit]);

    const handleSort = (field: string) => {
        visit({
            sort: field,
            direction: filters.sort === field && filters.direction === 'asc' ? 'desc' : 'asc',
        });
    };

    const hasFilters = Boolean(filters.search || filters.status);

    const resetFilters = () => {
        setSearch('');
        visit({ search: '', status: '' });
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleteBusy(true);
        router.delete(`/rilt/pegawai/${deleteTarget.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', `Data pegawai ${deleteTarget.name} berhasil dihapus.`);
                setDeleteTarget(null);
            },
            onError: () => showRiltToast('error', 'Gagal menghapus data pegawai.'),
            onFinish: () => setDeleteBusy(false),
        });
    };

    const columns: ResponsiveTableColumn<PegawaiRow>[] = useMemo(
        () => [
            {
                key: 'name',
                header: 'Nama Pegawai',
                isPrimaryMobile: true,
                render: (row) => (
                    <div className="space-y-0.5">
                        <Link
                            href={`/rilt/pegawai/edit/${row.id}`}
                            className="font-semibold text-slate-900 transition hover:text-brand dark:text-slate-100"
                        >
                            {row.name}
                        </Link>
                        <div className="text-[11px] font-normal text-slate-500 dark:text-slate-400">
                            @{row.username} &bull; {row.email}
                        </div>
                    </div>
                ),
            },
            {
                key: 'nik',
                header: 'NIK / ID Practitioner',
                render: (row) => (
                    <div className="space-y-1 text-[11px]">
                        <div className="flex items-center justify-end gap-1 font-mono md:justify-start">
                            <span className="font-sans text-slate-400">NIK:</span>
                            <span className={row.nik ? 'text-slate-700 dark:text-slate-200' : 'text-slate-400'}>
                                {row.nik || '—'}
                            </span>
                            {row.nik && <CopyButton value={row.nik} label="NIK" />}
                        </div>
                        <div className="flex items-center justify-end gap-1 md:justify-start">
                            {row.idpractitioner ? (
                                <>
                                    <Badge variant="success">
                                        <span title={`${row.practitioner_source}: ${row.idpractitioner}`}>
                                            {row.practitioner_source ?? 'Synced'}
                                        </span>
                                    </Badge>
                                    <CopyButton value={row.idpractitioner} label="ID Practitioner" />
                                </>
                            ) : (
                                <Badge variant="neutral">Belum terhubung</Badge>
                            )}
                        </div>
                    </div>
                ),
            },
            {
                key: 'kontak',
                header: 'No HP / Departemen',
                render: (row) => (
                    <div className="space-y-0.5 text-xs">
                        <div>{row.nohp || row.phone || '—'}</div>
                        <div className="text-[11px] text-slate-500">{row.departemen || '—'}</div>
                    </div>
                ),
            },
            {
                key: 'lisensi',
                header: 'SIP / STR',
                render: (row) => (
                    <div className="space-y-0.5 font-mono text-[11px]">
                        <div>
                            <span className="font-sans text-slate-400">SIP:</span> {row.sip || '—'}
                        </div>
                        <div className="text-slate-500">
                            <span className="font-sans text-slate-400">STR:</span> {row.str || '—'}
                        </div>
                    </div>
                ),
            },
            {
                key: 'status',
                header: 'Status',
                render: (row) => (
                    <Badge variant={row.status === '1' ? 'success' : 'neutral'}>
                        {row.status === '1' ? 'Aktif' : 'Nonaktif'}
                    </Badge>
                ),
            },
            {
                key: 'aksi',
                header: 'Aksi',
                hideOnMobile: true,
                headerClassName: 'text-right',
                className: 'text-right whitespace-nowrap',
                render: (row) => (
                    <div className="inline-flex gap-1">
                        <Link
                            href={`/rilt/pegawai/edit/${row.id}`}
                            className="inline-flex min-h-7 items-center rounded-lg border border-brand-soft-border bg-brand-soft px-2.5 py-0.5 text-[11px] font-medium text-brand-soft-text hover:opacity-85"
                        >
                            Edit
                        </Link>
                        <Button
                            size="sm"
                            variant="ghost"
                            onClick={() => setDeleteTarget(row)}
                            className="text-rose-600 hover:bg-rose-50 dark:text-rose-400"
                        >
                            Hapus
                        </Button>
                    </div>
                ),
            },
        ],
        [],
    );

    const renderSortHeader = (field: string, label: string) => (
        <button
            type="button"
            onClick={() => handleSort(field)}
            className="inline-flex cursor-pointer items-center gap-1 font-semibold uppercase transition hover:text-brand"
        >
            <span>{label}</span>
            <SortIcon active={filters.sort === field} direction={filters.direction} />
        </button>
    );

    return (
        <AppLayout
            title="Data Pegawai"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Kepegawaian' },
                { label: 'Data Pegawai' },
            ]}
        >
            <Head title="Data Pegawai" />

            <PageCard
                title="Data Pegawai"
                subtitle="Kelola profil pegawai, akun login, SIP/STR, serta keterhubungan NIK dengan ID Practitioner SatuSehat."
                badge={<Badge variant="brand">{pegawais.total.toLocaleString('id-ID')} pegawai</Badge>}
                noPadding
                actions={
                    <Link
                        href="/rilt/pegawai/create"
                        className="inline-flex min-h-8 items-center justify-center gap-1.5 rounded-lg bg-brand px-3 py-1 text-xs font-medium text-white transition hover:bg-brand-hover sm:min-h-7"
                    >
                        + Tambah Pegawai
                    </Link>
                }
            >
                <div className="space-y-3 border-b border-slate-200 p-4 dark:border-slate-800">
                    <div className="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama, username, email, NIK, no HP, departemen..."
                            className={`${riltInputClass} flex-1`}
                        />
                        <select
                            aria-label="Filter status pegawai"
                            value={filters.status}
                            onChange={(e) => visit({ status: e.target.value })}
                            className={`${riltInputClass} w-full sm:w-auto sm:min-w-[140px]`}
                        >
                            <option value="">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                        <select
                            aria-label="Jumlah data per halaman"
                            value={filters.per_page}
                            onChange={(e) => visit({ per_page: Number(e.target.value) })}
                            className={`${riltInputClass} w-full sm:w-auto sm:min-w-[100px]`}
                        >
                            {PER_PAGE_OPTIONS.map((n) => (
                                <option key={n} value={n}>
                                    {n} / hal
                                </option>
                            ))}
                        </select>
                        {hasFilters && (
                            <Button variant="secondary" onClick={resetFilters}>
                                Reset
                            </Button>
                        )}
                    </div>
                    {isFetching && (
                        <div className="inline-flex items-center gap-1.5 text-xs text-slate-500">
                            <span className="h-3 w-3 animate-spin rounded-full border-2 border-brand border-t-transparent" />
                            Memuat data...
                        </div>
                    )}
                </div>

                {pegawais.data.length === 0 ? (
                    <EmptyState
                        title={hasFilters ? 'Tidak ada pegawai yang cocok' : 'Belum ada data pegawai'}
                        description="Coba ubah pencarian/filter atau tambahkan data pegawai baru."
                        action={
                            hasFilters ? (
                                <Button variant="secondary" onClick={resetFilters}>
                                    Reset Filter
                                </Button>
                            ) : undefined
                        }
                    />
                ) : (
                    <>
                        <div className={`touch-scroll-x hidden transition-opacity md:block ${isFetching ? 'opacity-60' : ''}`}>
                            <table className="w-full border-collapse text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        {columns.map((col) => (
                                            <th
                                                key={col.key}
                                                className={`px-3.5 py-2.5 whitespace-nowrap ${col.headerClassName ?? ''}`}
                                            >
                                                {col.key === 'name'
                                                    ? renderSortHeader('name', col.header)
                                                    : col.header}
                                            </th>
                                        ))}
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {pegawais.data.map((row) => (
                                        <tr
                                            key={row.id}
                                            className="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                                        >
                                            {columns.map((col) => (
                                                <td
                                                    key={col.key}
                                                    className={`px-3.5 py-2.5 text-slate-700 dark:text-slate-200 ${col.className ?? ''}`}
                                                >
                                                    {col.render(row)}
                                                </td>
                                            ))}
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>

                        <div className={`md:hidden ${isFetching ? 'opacity-60' : ''}`}>
                            <ResponsiveTable
                                columns={columns}
                                data={pegawais.data}
                                keyExtractor={(row) => row.id}
                                renderMobileActions={(row) => (
                                    <>
                                        <Link
                                            href={`/rilt/pegawai/edit/${row.id}`}
                                            className="inline-flex min-h-8 items-center rounded-lg border border-brand-soft-border bg-brand-soft px-2.5 py-1 text-xs font-medium text-brand-soft-text"
                                        >
                                            Edit
                                        </Link>
                                        <Button
                                            size="md"
                                            variant="ghost"
                                            onClick={() => setDeleteTarget(row)}
                                            className="text-rose-600 hover:bg-rose-50 dark:text-rose-400"
                                        >
                                            Hapus
                                        </Button>
                                    </>
                                )}
                            />
                        </div>
                    </>
                )}

                <Pagination
                    links={pegawais.links}
                    from={pegawais.from}
                    to={pegawais.to}
                    total={pegawais.total}
                    onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                />
            </PageCard>

            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => !deleteBusy && setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleteBusy}
                variant="danger"
                title="Hapus Profil Pegawai?"
                confirmLabel="Ya, Hapus"
                message={
                    deleteTarget ? (
                        <p>
                            Profil kepegawaian <strong>{deleteTarget.name}</strong> akan dihapus.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
