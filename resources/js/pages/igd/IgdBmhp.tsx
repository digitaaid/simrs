import { Head, router } from '@inertiajs/react';
import React, { useState } from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface Props {
    tanggal: string;
    kunjungans: { id: number; kode: string; norm: string; nama: string }[];
    obats: { id: number; nama: string; satuan: string | null; stok_aktual: number }[];
    records: { id: number; pasien: string; norm: string; obat: string; depo: string; jumlah: number; status: string }[];
}

export default function IgdBmhp({ tanggal, kunjungans, obats, records }: Props) {
    const [kunjunganId, setKunjunganId] = useState(kunjungans[0]?.id ?? 0);
    const [obatId, setObatId] = useState(obats[0]?.id ?? 0);
    const [jumlah, setJumlah] = useState(1);
    const [keterangan, setKeterangan] = useState('');
    const [busy, setBusy] = useState(false);

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/igd/pemakaian-bmhp',
            { kunjungan_id: kunjunganId, obat_id: obatId, depo: 'DEPO IGD', jumlah, keterangan },
            {
                onSuccess: () => {
                    setKeterangan('');
                    showRiltToast('Pemakaian BMHP dicatat.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Pemakaian BMHP IGD"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Gawat Darurat' }, { label: 'Pemakaian BMHP IGD' }]}
        >
            <Head title="Pemakaian BMHP IGD" />
            <div className="space-y-4">
                <PageCard title="Catat Pemakaian BMHP IGD">
                    <form onSubmit={submit} className="grid grid-cols-1 gap-3 md:grid-cols-4">
                        <FormField label="Pasien IGD">
                            <select className={riltInputClass} value={kunjunganId} onChange={(e) => setKunjunganId(Number(e.target.value))} required>
                                {kunjungans.map((k) => (
                                    <option key={k.id} value={k.id}>{k.norm} - {k.nama}</option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Obat / BMHP">
                            <select className={riltInputClass} value={obatId} onChange={(e) => setObatId(Number(e.target.value))} required>
                                {obats.map((o) => (
                                    <option key={o.id} value={o.id}>{o.nama} (Stok: {o.stok_aktual})</option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Jumlah">
                            <input type="number" min={1} className={riltInputClass} value={jumlah} onChange={(e) => setJumlah(Number(e.target.value))} required />
                        </FormField>
                        <div className="flex items-end">
                            <button type="submit" disabled={busy || kunjungans.length === 0} className={riltButtonPrimaryClass}>
                                {busy ? 'Menyimpan...' : 'Simpan BMHP'}
                            </button>
                        </div>
                    </form>
                </PageCard>

                <PageCard title={`Riwayat Pemakaian BMHP IGD (${tanggal})`}>
                    <div className="mb-3">
                        <input
                            type="date"
                            value={tanggal}
                            onChange={(e) => router.get('/rilt/igd/pemakaian-bmhp', { tanggal: e.target.value }, { preserveState: true })}
                            className={`${riltInputClass} max-w-[180px]`}
                        />
                    </div>
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Pasien</th>
                                    <th className="p-2">BMHP</th>
                                    <th className="p-2">Depo</th>
                                    <th className="p-2 text-right">Qty</th>
                                    <th className="p-2">Status</th>
                                    <th className="p-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {records.map((r) => (
                                    <tr key={r.id} className="border-b">
                                        <td className="p-2 text-xs">{r.pasien} ({r.norm})</td>
                                        <td className="p-2 font-medium">{r.obat}</td>
                                        <td className="p-2 text-xs">{r.depo}</td>
                                        <td className="p-2 text-right font-mono text-xs">{r.jumlah}</td>
                                        <td className="p-2 text-xs">{r.status}</td>
                                        <td className="p-2 text-right">
                                            <button type="button" onClick={() => confirm('Batalkan pemakaian BMHP ini?') && router.delete(`/rilt/igd/pemakaian-bmhp/${r.id}`, { preserveScroll: true })} className="rounded border border-red-200 px-2 py-1 text-xs text-red-600">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                </PageCard>
            </div>
        </AppLayout>
    );
}
