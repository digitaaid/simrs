import { Head, router, useForm } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    Badge,
    Button,
    ConfirmDialog,
    EmptyState,
    FormField,
    Modal,
    PageCard,
    Pagination,
    riltInputClass,
    type PaginationLinkItem,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface JaminanRow {
    id: number;
    kode: string;
    nama: string;
    slug: string | null;
    status: number;
    pic: string | null;
    updated_at: string | null;
}

interface Props {
    jaminans: {
        data: JaminanRow[];
        total: number;
        from: number | null;
        to: number | null;
        links: PaginationLinkItem[];
    };
    search: string;
}

export default function JaminanIndex({ jaminans, search: initialSearch }: Props) {
    const [search, setSearch] = useState(initialSearch);
    const [showModal, setShowModal] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [importError, setImportError] = useState<string | null>(null);
    const [importing, setImporting] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState<JaminanRow | null>(null);
    const [deleteBusy, setDeleteBusy] = useState(false);
    const firstRender = useRef(true);

    const form = useForm({
        id: null as number | null,
        kode: '',
        nama: '',
        slug: '',
        status: 1,
    });

    const visitSearch = (q: string) => {
        router.get(
            '/rilt/jaminan',
            { search: q || undefined },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        if (search === initialSearch) return;
        const t = setTimeout(() => visitSearch(search), 320);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const openNew = () => {
        form.clearErrors();
        form.setData({ id: null, kode: '', nama: '', slug: '', status: 1 });
        setShowModal(true);
    };

    const openEdit = (j: JaminanRow) => {
        form.clearErrors();
        form.setData({
            id: j.id,
            kode: j.kode,
            nama: j.nama,
            slug: j.slug ?? '',
            status: j.status,
        });
        setShowModal(true);
    };

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        form.post('/rilt/jaminan', {
            preserveScroll: true,
            onSuccess: () => {
                setShowModal(false);
                showRiltToast('success', 'Data jaminan tersimpan.');
            },
            onError: () => showRiltToast('error', 'Periksa kembali data jaminan.'),
        });
    };

    const toggleStatus = (j: JaminanRow) => {
        router.post(
            '/rilt/jaminan',
            {
                id: j.id,
                kode: j.kode,
                nama: j.nama,
                slug: j.slug ?? '',
                status: j.status === 1 ? 0 : 1,
            },
            {
                preserveScroll: true,
                onSuccess: () =>
                    showRiltToast(
                        'success',
                        `Status ${j.nama} diubah menjadi ${j.status === 1 ? 'Nonaktif' : 'Aktif'}.`,
                    ),
            },
        );
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleteBusy(true);
        router.delete(`/rilt/jaminan/${deleteTarget.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', 'Data jaminan berhasil dihapus.');
                setDeleteTarget(null);
            },
            onError: () => showRiltToast('error', 'Gagal menghapus data jaminan.'),
            onFinish: () => setDeleteBusy(false),
        });
    };

    const handleImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) {
            setImportError('Silakan pilih file Excel (.xlsx).');
            return;
        }
        setImporting(true);
        setImportError(null);
        router.post(
            '/rilt/jaminan/import',
            { file: importFile },
            {
                forceFormData: true,
                onSuccess: () => {
                    setShowImport(false);
                    setImportFile(null);
                    showRiltToast('success', 'Import jaminan berhasil.');
                },
                onError: (errors) => {
                    setImportError(errors.file || 'Gagal mengimport file.');
                    showRiltToast('error', 'Import jaminan gagal.');
                },
                onFinish: () => setImporting(false),
            },
        );
    };

    return (
        <AppLayout
            title="Data Jaminan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Data Jaminan' },
            ]}
        >
            <Head title="Data Jaminan" />

            <PageCard
                title="Data Jaminan"
                badge={<Badge variant="brand">{jaminans.total.toLocaleString('id-ID')} item</Badge>}
                noPadding
                actions={
                    <div className="flex flex-wrap gap-1.5">
                        <Button size="sm" variant="secondary" onClick={() => setShowImport(true)}>
                            Import Excel
                        </Button>
                        <a
                            href="/rilt/jaminan/export"
                            onClick={(e) => {
                                if (!confirm('Export seluruh data jaminan ke Excel?')) {
                                    e.preventDefault();
                                }
                            }}
                            className="inline-flex min-h-7 items-center rounded-lg border border-slate-300 bg-surface px-2.5 py-0.5 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                        >
                            Export Excel
                        </a>
                        <Button size="sm" variant="primary" onClick={openNew}>
                            + Tambah Jaminan
                        </Button>
                    </div>
                }
            >
                <div className="flex flex-wrap items-center gap-2 border-b border-slate-200 p-4 dark:border-slate-800">
                    <input
                        type="search"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari kode atau nama jaminan..."
                        className={`${riltInputClass} max-w-md flex-1`}
                    />
                    {search && (
                        <Button size="sm" variant="secondary" onClick={() => setSearch('')}>
                            Reset
                        </Button>
                    )}
                </div>

                {jaminans.data.length === 0 ? (
                    <EmptyState
                        title="Tidak ada data jaminan"
                        description="Coba ubah kata kunci pencarian atau tambahkan data jaminan baru."
                    />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                <tr>
                                    <th className="px-3.5 py-2.5">#</th>
                                    <th className="px-3.5 py-2.5">Kode</th>
                                    <th className="px-3.5 py-2.5">Nama Jaminan</th>
                                    <th className="px-3.5 py-2.5">Slug</th>
                                    <th className="px-3.5 py-2.5 text-center">Status</th>
                                    <th className="px-3.5 py-2.5">Updated</th>
                                    <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                {jaminans.data.map((j, idx) => (
                                    <tr key={j.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="px-3.5 py-2.5 font-mono text-slate-400">
                                            {(jaminans.from ?? 1) + idx}
                                        </td>
                                        <td className="px-3.5 py-2.5 font-mono font-semibold">{j.kode}</td>
                                        <td className="px-3.5 py-2.5 font-medium">{j.nama}</td>
                                        <td className="px-3.5 py-2.5 font-mono text-slate-500">{j.slug || '—'}</td>
                                        <td className="px-3.5 py-2.5 text-center">
                                            <button
                                                type="button"
                                                onClick={() => toggleStatus(j)}
                                                className="cursor-pointer"
                                                title="Klik untuk mengubah status"
                                            >
                                                <Badge variant={j.status === 1 ? 'success' : 'danger'}>
                                                    {j.status === 1 ? 'Aktif' : 'Nonaktif'}
                                                </Badge>
                                            </button>
                                        </td>
                                        <td className="px-3.5 py-2.5 text-[11px] text-slate-500">
                                            {j.updated_at || '—'}
                                        </td>
                                        <td className="px-3.5 py-2.5 text-right whitespace-nowrap">
                                            <div className="inline-flex gap-1">
                                                <Button size="sm" variant="secondary" onClick={() => openEdit(j)}>
                                                    Edit
                                                </Button>
                                                <Button
                                                    size="sm"
                                                    variant="ghost"
                                                    onClick={() => setDeleteTarget(j)}
                                                    className="text-rose-600 hover:bg-rose-50"
                                                >
                                                    Hapus
                                                </Button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}

                <Pagination
                    links={jaminans.links}
                    from={jaminans.from}
                    to={jaminans.to}
                    total={jaminans.total}
                    onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                />
            </PageCard>

            <Modal
                open={showModal}
                onClose={() => !form.processing && setShowModal(false)}
                title={form.data.id ? 'Edit Data Jaminan' : 'Tambah Data Jaminan'}
                size="sm"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowModal(false)} disabled={form.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-jaminan" variant="primary" loading={form.processing}>
                            Simpan Jaminan
                        </Button>
                    </>
                }
            >
                <form id="form-jaminan" onSubmit={submit} className="space-y-3">
                    <FormField label="Kode *" error={form.errors.kode}>
                        <input
                            type="text"
                            className={`${riltInputClass} font-mono`}
                            value={form.data.kode}
                            onChange={(e) => form.setData('kode', e.target.value)}
                            required
                        />
                    </FormField>
                    <FormField label="Nama Jaminan *" error={form.errors.nama}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.data.nama}
                            onChange={(e) => form.setData('nama', e.target.value)}
                            required
                        />
                    </FormField>
                    <FormField label="Slug (otomatis jika kosong)" error={form.errors.slug}>
                        <input
                            type="text"
                            className={`${riltInputClass} font-mono`}
                            value={form.data.slug}
                            onChange={(e) => form.setData('slug', e.target.value)}
                        />
                    </FormField>
                    <FormField label="Status" error={form.errors.status}>
                        <select
                            className={riltInputClass}
                            value={form.data.status}
                            onChange={(e) => form.setData('status', Number(e.target.value))}
                        >
                            <option value={1}>Aktif</option>
                            <option value={0}>Nonaktif</option>
                        </select>
                    </FormField>
                </form>
            </Modal>

            <Modal
                open={showImport}
                onClose={() => !importing && setShowImport(false)}
                title="Import Data Jaminan (.xlsx)"
                size="sm"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowImport(false)} disabled={importing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-import-jaminan" variant="primary" loading={importing}>
                            Import
                        </Button>
                    </>
                }
            >
                <form id="form-import-jaminan" onSubmit={handleImport} className="space-y-3">
                    <input
                        type="file"
                        accept=".xlsx"
                        onChange={(e) => {
                            setImportFile(e.target.files?.[0] ?? null);
                            setImportError(null);
                        }}
                        className="block w-full text-xs"
                        required
                    />
                    {importError && <p className="text-xs text-rose-600">{importError}</p>}
                </form>
            </Modal>

            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => !deleteBusy && setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleteBusy}
                variant="danger"
                title="Hapus Data Jaminan?"
                confirmLabel="Ya, Hapus"
                message={
                    deleteTarget ? (
                        <p>
                            Data jaminan <strong>{deleteTarget.nama}</strong> ({deleteTarget.kode}) akan dihapus.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
