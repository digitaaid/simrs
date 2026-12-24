import { Head, router } from '@inertiajs/react';
import React, { useState } from 'react';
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

interface ObatRow {
    id: number;
    nama: string;
    satuan: string | null;
    kemasan: string | null;
    konversi_satuan: number;
    jenisobat: string | null;
    golongan_obat: string;
    harga_beli: number;
    harga_jual: number;
    stok_aktual: number;
    stok_minimum: number;
    stok_buffer: number;
    kode_kfa: string | null;
    nama_kfa: string | null;
    status: number;
}

interface Props {
    rows: { data: ObatRow[]; total: number };
    satuans: string[];
    filters: { search: string; status: string; kfa: string; stok: string; golongan: string };
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function ObatIndex({ rows, satuans, filters }: Props) {
    const [showForm, setShowForm] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [file, setFile] = useState<File | null>(null);
    const [busy, setBusy] = useState(false);
    const [form, setForm] = useState({
        id: null as number | null,
        nama: '',
        satuan: satuans[0] ?? '',
        kemasan: satuans[0] ?? '',
        konversi_satuan: 1,
        jenisobat: 'Obat',
        golongan_obat: 'Bebas',
        harga_beli: 0,
        harga_jual: 0,
        stok_minimum: 0,
        stok_buffer: 0,
        kode_kfa: '',
        nama_kfa: '',
        status: 1,
    });

    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/farmasi/obat', { ...filters, ...next }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const openEdit = (r?: ObatRow) => {
        if (r) {
            setForm({
                id: r.id,
                nama: r.nama,
                satuan: r.satuan ?? '',
                kemasan: r.kemasan ?? '',
                konversi_satuan: r.konversi_satuan,
                jenisobat: r.jenisobat ?? 'Obat',
                golongan_obat: r.golongan_obat || 'Bebas',
                harga_beli: r.harga_beli,
                harga_jual: r.harga_jual,
                stok_minimum: r.stok_minimum,
                stok_buffer: r.stok_buffer ?? 0,
                kode_kfa: r.kode_kfa ?? '',
                nama_kfa: r.nama_kfa ?? '',
                status: r.status,
            });
        } else {
            setForm({
                id: null,
                nama: '',
                satuan: satuans[0] ?? '',
                kemasan: satuans[0] ?? '',
                konversi_satuan: 1,
                jenisobat: 'Obat',
                golongan_obat: 'Bebas',
                harga_beli: 0,
                harga_jual: 0,
                stok_minimum: 0,
                stok_buffer: 0,
                kode_kfa: '',
                nama_kfa: '',
                status: 1,
            });
        }
        setShowForm(true);
    };

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/farmasi/obat', form, {
            onSuccess: () => {
                setShowForm(false);
                showRiltToast('Data obat tersimpan.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    const submitImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!file) return;
        setBusy(true);
        router.post('/rilt/farmasi/obat/import', { file }, {
            forceFormData: true,
            onSuccess: () => {
                setShowImport(false);
                setFile(null);
                showRiltToast('Import berhasil.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title="Data Obat & KFA"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Data Obat & KFA' }]}
        >
            <Head title="Data Obat & KFA" />
            <PageCard
                title={`Data Obat & KFA (${rows.total})`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button type="button" onClick={() => setShowImport(true)} className={riltButtonSecondaryClass}>Import Excel</button>
                        <a href="/rilt/farmasi/obat/export" className={riltButtonSecondaryClass}>Export Excel</a>
                        <button type="button" onClick={() => openEdit()} className={riltButtonPrimaryClass}>+ Tambah Obat</button>
                    </div>
                }
            >
                <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-5">
                    <input
                        type="search"
                        defaultValue={filters.search}
                        onKeyDown={(e) => e.key === 'Enter' && visit({ search: e.currentTarget.value })}
                        placeholder="Cari nama obat / KFA (Enter)..."
                        className={riltInputClass}
                    />
                    <select value={filters.status} onChange={(e) => visit({ status: e.target.value })} className={riltInputClass}>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                        <option value="">Semua Status</option>
                    </select>
                    <select value={filters.golongan} onChange={(e) => visit({ golongan: e.target.value })} className={riltInputClass}>
                        <option value="">Semua Golongan</option>
                        <option value="Bebas">Bebas</option>
                        <option value="Bebas Terbatas">Bebas Terbatas</option>
                        <option value="Keras">Keras</option>
                        <option value="OOT">OOT</option>
                        <option value="Prekursor">Prekursor</option>
                        <option value="Psikotropika">Psikotropika</option>
                        <option value="Narkotika">Narkotika</option>
                    </select>
                    <select value={filters.kfa} onChange={(e) => visit({ kfa: e.target.value })} className={riltInputClass}>
                        <option value="">Semua KFA</option>
                        <option value="mapped">Sudah Mapping KFA</option>
                        <option value="unmapped">Belum Mapping KFA</option>
                    </select>
                    <select value={filters.stok} onChange={(e) => visit({ stok: e.target.value })} className={riltInputClass}>
                        <option value="">Semua Stok</option>
                        <option value="minimum">Stok Minimum</option>
                        <option value="minus">Stok Minus</option>
                    </select>
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Nama Obat</th>
                                <th className="p-2">Golongan</th>
                                <th className="p-2">Satuan / Kemasan</th>
                                <th className="p-2 text-right">Harga Jual</th>
                                <th className="p-2 text-right">Stok</th>
                                <th className="p-2">KFA</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-medium">{r.nama}</td>
                                    <td className="p-2 text-xs">
                                        <span className={`rounded px-2 py-0.5 text-[11px] font-medium ${['Narkotika', 'Psikotropika', 'Prekursor', 'OOT'].includes(r.golongan_obat) ? 'bg-purple-100 text-purple-800' : 'bg-slate-100 text-slate-700'}`}>
                                            {r.golongan_obat || 'Bebas'}
                                        </span>
                                    </td>
                                    <td className="p-2 text-xs">{r.satuan || '—'} / {r.kemasan || '—'} (x{r.konversi_satuan})</td>
                                    <td className="p-2 text-right font-mono text-xs">{rp(r.harga_jual)}</td>
                                    <td className={`p-2 text-right font-mono text-xs font-semibold ${r.stok_aktual <= r.stok_minimum ? 'text-red-600' : ''}`}>
                                        {r.stok_aktual}
                                    </td>
                                    <td className="p-2 font-mono text-xs">{r.kode_kfa || '—'}</td>
                                    <td className="p-2 text-right">
                                        <div className="inline-flex gap-1.5">
                                            <button type="button" onClick={() => openEdit(r)} className="rounded border border-blue-200 px-2 py-1 text-xs text-blue-600">Edit</button>
                                            <button type="button" onClick={() => confirm(`Hapus ${r.nama}?`) && router.delete(`/rilt/farmasi/obat/${r.id}`, { preserveScroll: true })} className="rounded border border-red-200 px-2 py-1 text-xs text-red-600">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal open={showForm} onClose={() => setShowForm(false)} title={form.id ? 'Edit Obat' : 'Tambah Obat'}>
                <form onSubmit={submit} className="space-y-3">
                    <FormField label="Nama Obat *">
                        <input type="text" className={riltInputClass} value={form.nama} onChange={(e) => setForm({ ...form, nama: e.target.value })} required />
                    </FormField>
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Satuan">
                            <input type="text" className={riltInputClass} value={form.satuan} onChange={(e) => setForm({ ...form, satuan: e.target.value })} />
                        </FormField>
                        <FormField label="Konversi Satuan">
                            <input type="number" min={1} className={riltInputClass} value={form.konversi_satuan} onChange={(e) => setForm({ ...form, konversi_satuan: Number(e.target.value) })} required />
                        </FormField>
                        <FormField label="Harga Beli">
                            <input type="number" min={0} className={riltInputClass} value={form.harga_beli} onChange={(e) => setForm({ ...form, harga_beli: Number(e.target.value) })} required />
                        </FormField>
                        <FormField label="Harga Jual">
                            <input type="number" min={0} className={riltInputClass} value={form.harga_jual} onChange={(e) => setForm({ ...form, harga_jual: Number(e.target.value) })} required />
                        </FormField>
                        <FormField label="Kode KFA">
                            <input type="text" className={riltInputClass} value={form.kode_kfa} onChange={(e) => setForm({ ...form, kode_kfa: e.target.value })} />
                        </FormField>
                        <FormField label="Stok Minimum">
                            <input type="number" min={0} className={riltInputClass} value={form.stok_minimum} onChange={(e) => setForm({ ...form, stok_minimum: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Stok Buffer">
                            <input type="number" min={0} className={riltInputClass} value={form.stok_buffer} onChange={(e) => setForm({ ...form, stok_buffer: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Golongan Obat">
                            <select className={riltInputClass} value={form.golongan_obat} onChange={(e) => setForm({ ...form, golongan_obat: e.target.value })}>
                                <option value="Bebas">Bebas</option>
                                <option value="Bebas Terbatas">Bebas Terbatas</option>
                                <option value="Keras">Keras</option>
                                <option value="OOT">OOT</option>
                                <option value="Prekursor">Prekursor</option>
                                <option value="Psikotropika">Psikotropika</option>
                                <option value="Narkotika">Narkotika</option>
                            </select>
                        </FormField>
                    </div>
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>

            <Modal open={showImport} onClose={() => setShowImport(false)} title="Import Data Obat (.xlsx)">
                <form onSubmit={submitImport} className="space-y-4">
                    <input type="file" accept=".xlsx" onChange={(e) => setFile(e.target.files?.[0] ?? null)} className="block w-full text-sm" required />
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowImport(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Mengimport...' : 'Import'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
