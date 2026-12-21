import { Head, router } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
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

interface TindakanRow {
    id: number;
    nama: string;
    klasifikasi: string;
    jenispasien: string;
    jasa_rs: number;
    jasa_pelayanan: number;
    jasa_dokter: number;
    harga: number;
    kode_icd9: string | null;
    nama_icd9: string | null;
    status: number;
}

interface Props {
    tindakans: { data: TindakanRow[]; total: number };
    search: string;
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function TindakanIndex({ tindakans, search: initialSearch }: Props) {
    const [search, setSearch] = useState(initialSearch);
    const [showForm, setShowForm] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [busy, setBusy] = useState(false);
    const [form, setForm] = useState({
        id: null as number | null,
        nama: '',
        klasifikasi: 'Akomodasi',
        jenispasien: 'SEMUA',
        jasa_rs: 0,
        jasa_pelayanan: 0,
        jasa_dokter: 0,
        kode_icd9: '',
        nama_icd9: '',
        status: 1,
    });
    const firstRender = useRef(true);

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => {
            router.get('/rilt/tindakan', { search: search || undefined }, { preserveState: true, preserveScroll: true, replace: true });
        }, 300);
        return () => clearTimeout(t);
    }, [search]);

    const openEdit = (row?: TindakanRow) => {
        if (row) {
            setForm({
                id: row.id,
                nama: row.nama,
                klasifikasi: row.klasifikasi,
                jenispasien: row.jenispasien,
                jasa_rs: row.jasa_rs,
                jasa_pelayanan: row.jasa_pelayanan,
                jasa_dokter: row.jasa_dokter,
                kode_icd9: row.kode_icd9 ?? '',
                nama_icd9: row.nama_icd9 ?? '',
                status: row.status,
            });
        } else {
            setForm({
                id: null,
                nama: '',
                klasifikasi: 'Akomodasi',
                jenispasien: 'SEMUA',
                jasa_rs: 0,
                jasa_pelayanan: 0,
                jasa_dokter: 0,
                kode_icd9: '',
                nama_icd9: '',
                status: 1,
            });
        }
        setShowForm(true);
    };

    const submitForm = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/tindakan', form, {
            onSuccess: () => {
                setShowForm(false);
                showRiltToast('Tarif tindakan tersimpan.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    const submitImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) return;
        setBusy(true);
        router.post('/rilt/tindakan/import', { file: importFile }, {
            forceFormData: true,
            onSuccess: () => {
                setShowImport(false);
                setImportFile(null);
                showRiltToast('Import tarif tindakan berhasil.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title="Data Tarif Tindakan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Data Tarif Tindakan' },
            ]}
        >
            <Head title="Data Tarif Tindakan" />
            <PageCard
                title={`Data Tarif Tindakan (${tindakans.total})`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button type="button" onClick={() => setShowImport(true)} className={riltButtonSecondaryClass}>Import Excel</button>
                        <a href="/rilt/tindakan/export" className={riltButtonSecondaryClass}>Export Excel</a>
                        <button type="button" onClick={() => openEdit()} className={riltButtonPrimaryClass}>+ Tambah Tindakan</button>
                    </div>
                }
            >
                <div className="mb-4">
                    <input
                        type="search"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari nama tindakan, klasifikasi, kode ICD-9..."
                        className={`${riltInputClass} max-w-md`}
                    />
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Nama Tindakan</th>
                                <th className="p-2">Klasifikasi / Pasien</th>
                                <th className="p-2 text-right">Total Tarif</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {tindakans.data.map((row) => (
                                <tr key={row.id} className="border-b">
                                    <td className="p-2">
                                        <div className="font-medium">{row.nama}</div>
                                        <div className="font-mono text-xs text-slate-500">ICD-9: {row.kode_icd9 || '—'}</div>
                                    </td>
                                    <td className="p-2 text-xs">{row.klasifikasi} • {row.jenispasien}</td>
                                    <td className="p-2 text-right font-mono text-xs font-semibold">{rp(row.harga)}</td>
                                    <td className="p-2 text-right">
                                        <div className="inline-flex gap-1.5">
                                            <button type="button" onClick={() => openEdit(row)} className="rounded border border-blue-200 px-2 py-1 text-xs text-blue-600">Edit</button>
                                            <button type="button" onClick={() => confirm(`Hapus ${row.nama}?`) && router.delete(`/rilt/tindakan/${row.id}`, { preserveScroll: true })} className="rounded border border-red-200 px-2 py-1 text-xs text-red-600">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal open={showForm} onClose={() => setShowForm(false)} title={form.id ? 'Edit Tindakan' : 'Tambah Tindakan'}>
                <form onSubmit={submitForm} className="space-y-3">
                    <FormField label="Nama Tindakan *">
                        <input type="text" className={riltInputClass} value={form.nama} onChange={(e) => setForm({ ...form, nama: e.target.value })} required />
                    </FormField>
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Klasifikasi">
                            <input type="text" className={riltInputClass} value={form.klasifikasi} onChange={(e) => setForm({ ...form, klasifikasi: e.target.value })} required />
                        </FormField>
                        <FormField label="Jenis Pasien">
                            <select className={riltInputClass} value={form.jenispasien} onChange={(e) => setForm({ ...form, jenispasien: e.target.value })}>
                                <option value="SEMUA">SEMUA</option>
                                <option value="JKN">JKN</option>
                                <option value="NON-JKN">NON-JKN</option>
                            </select>
                        </FormField>
                        <FormField label="Jasa RS">
                            <input type="number" min={0} className={riltInputClass} value={form.jasa_rs} onChange={(e) => setForm({ ...form, jasa_rs: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Jasa Pelayanan">
                            <input type="number" min={0} className={riltInputClass} value={form.jasa_pelayanan} onChange={(e) => setForm({ ...form, jasa_pelayanan: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Jasa Dokter">
                            <input type="number" min={0} className={riltInputClass} value={form.jasa_dokter} onChange={(e) => setForm({ ...form, jasa_dokter: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Kode ICD-9">
                            <input type="text" className={riltInputClass} value={form.kode_icd9} onChange={(e) => setForm({ ...form, kode_icd9: e.target.value })} />
                        </FormField>
                    </div>
                    <div className="text-right text-sm font-semibold">
                        Total Tarif: {rp(form.jasa_rs + form.jasa_pelayanan + form.jasa_dokter)}
                    </div>
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>

            <Modal open={showImport} onClose={() => setShowImport(false)} title="Import Tarif Tindakan (.xlsx)">
                <form onSubmit={submitImport} className="space-y-4">
                    <input type="file" accept=".xlsx" onChange={(e) => setImportFile(e.target.files?.[0] ?? null)} className="block w-full text-sm" required />
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowImport(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Mengimport...' : 'Import'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
