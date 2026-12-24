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

interface TelaahRow {
    id: number;
    kode_resep: string;
    norm: string;
    nama_pasien: string;
    status_telaah: string;
    pio_diberikan: boolean;
    pio_materi: string | null;
    catatan_telaah: string | null;
    apoteker: string | null;
    updated_at: string | null;
}

interface MesoRow {
    id: number;
    kode_meso: string;
    tanggal_kejadian: string | null;
    norm: string | null;
    nama_pasien: string;
    nama_obat: string;
    gejala_reaksi: string;
    tingkat_keparahan: string;
    tindakan_diambil: string | null;
    outcome: string;
    pelapor: string | null;
    apoteker: string | null;
}

interface Props {
    telaahRows: { data: TelaahRow[]; total: number };
    mesoRows: { data: MesoRow[]; total: number };
    summary: {
        total_telaah: number;
        perlu_konfirmasi: number;
        total_pio: number;
        total_meso: number;
    };
    obats: { id: number; nama: string }[];
    apotekers: { id: number; nama: string }[];
    filters: { search: string; tab: string };
}

export default function FarmasiKlinisIndex({ telaahRows, mesoRows, summary, obats, apotekers, filters }: Props) {
    const [tab, setTab] = useState<'telaah' | 'meso'>(filters.tab === 'meso' ? 'meso' : 'telaah');
    const [showMeso, setShowMeso] = useState(false);
    const [busy, setBusy] = useState(false);
    const [mesoForm, setMesoForm] = useState({
        obat_id: '' as string | number,
        nama_obat: '',
        norm: '',
        nama_pasien: '',
        tanggal_kejadian: new Date().toISOString().slice(0, 10),
        gejala_reaksi: '',
        tingkat_keparahan: 'Ringan',
        tindakan_diambil: '',
        outcome: 'Membaik',
        apoteker: apotekers[0]?.nama ?? '',
    });

    const submitMeso = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/farmasi/farmasi-klinis/meso', {
            ...mesoForm,
            obat_id: mesoForm.obat_id ? Number(mesoForm.obat_id) : null,
        }, {
            onSuccess: () => {
                setShowMeso(false);
                setMesoForm((p) => ({ ...p, nama_obat: '', norm: '', nama_pasien: '', gejala_reaksi: '', tindakan_diambil: '' }));
                showRiltToast('success', 'Laporan MESO berhasil dicatat.');
            },
            onFinish: () => setBusy(false),
        });
    };

    const hapusMeso = (id: number) => {
        if (!confirm('Hapus laporan MESO ini?')) return;
        router.delete(`/rilt/farmasi/farmasi-klinis/meso/${id}`, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('success', 'Laporan MESO dihapus.'),
        });
    };

    return (
        <AppLayout
            title="Farmasi Klinis & MESO"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Farmasi Klinis & MESO' }]}
        >
            <Head title="Farmasi Klinis & MESO" />

            <div className="mb-4 grid grid-cols-2 gap-3 md:grid-cols-4">
                <div className="rounded-lg border p-3">
                    <div className="text-xs text-slate-500">Total Telaah Resep</div>
                    <div className="text-2xl font-bold">{summary.total_telaah}</div>
                </div>
                <div className="rounded-lg border border-amber-200 bg-amber-50 p-3 dark:border-amber-900 dark:bg-amber-950/30">
                    <div className="text-xs text-amber-700">Perlu Konfirmasi</div>
                    <div className="text-2xl font-bold text-amber-700">{summary.perlu_konfirmasi}</div>
                </div>
                <div className="rounded-lg border border-emerald-200 bg-emerald-50 p-3 dark:border-emerald-900 dark:bg-emerald-950/30">
                    <div className="text-xs text-emerald-700">PIO / Konseling</div>
                    <div className="text-2xl font-bold text-emerald-700">{summary.total_pio}</div>
                </div>
                <div className="rounded-lg border border-rose-200 bg-rose-50 p-3 dark:border-rose-900 dark:bg-rose-950/30">
                    <div className="text-xs text-rose-700">Laporan MESO</div>
                    <div className="text-2xl font-bold text-rose-700">{summary.total_meso}</div>
                </div>
            </div>

            <PageCard
                title="Layanan Farmasi Klinis (Rekap Telaah, PIO & MESO)"
                actions={
                    <button type="button" onClick={() => setShowMeso(true)} className={riltButtonPrimaryClass}>
                        + Catat MESO
                    </button>
                }
            >
                <div className="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <div className="flex gap-2">
                        <button type="button" onClick={() => setTab('telaah')} className={tab === 'telaah' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                            Rekap Telaah & PIO ({telaahRows.total})
                        </button>
                        <button type="button" onClick={() => setTab('meso')} className={tab === 'meso' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                            Laporan MESO ({mesoRows.total})
                        </button>
                    </div>
                    <input
                        type="search"
                        defaultValue={filters.search}
                        onKeyDown={(e) => e.key === 'Enter' && router.get('/rilt/farmasi/farmasi-klinis', { search: e.currentTarget.value, tab }, { preserveState: true, replace: true })}
                        placeholder="Cari pasien, RM, kode, obat (Enter)..."
                        className={`${riltInputClass} md:w-72`}
                    />
                </div>

                {tab === 'telaah' && (
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Kode Resep</th>
                                    <th className="p-2">Pasien</th>
                                    <th className="p-2">Status Telaah</th>
                                    <th className="p-2">PIO / Konseling</th>
                                    <th className="p-2">Catatan</th>
                                    <th className="p-2">Apoteker / Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                {telaahRows.data.map((t) => (
                                    <tr key={t.id} className="border-b">
                                        <td className="p-2 font-mono text-xs">{t.kode_resep}</td>
                                        <td className="p-2 text-xs">
                                            <div className="font-medium">{t.nama_pasien}</div>
                                            <div className="font-mono text-slate-500">RM: {t.norm}</div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <span className={`rounded px-2 py-0.5 text-[11px] font-medium ${t.status_telaah === 'Sesuai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800'}`}>
                                                {t.status_telaah}
                                            </span>
                                        </td>
                                        <td className="p-2 text-xs">{t.pio_diberikan ? (t.pio_materi || 'Ya') : '—'}</td>
                                        <td className="p-2 text-xs">{t.catatan_telaah || '—'}</td>
                                        <td className="p-2 text-xs">
                                            <div>{t.apoteker || '—'}</div>
                                            <div className="text-slate-500">{t.updated_at}</div>
                                        </td>
                                    </tr>
                                ))}
                                {telaahRows.data.length === 0 && (
                                    <tr><td colSpan={6} className="p-4 text-center text-xs text-slate-500">Belum ada data telaah resep. Lakukan telaah dari menu Penerimaan Resep Obat.</td></tr>
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                )}

                {tab === 'meso' && (
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Kode / Tgl</th>
                                    <th className="p-2">Pasien</th>
                                    <th className="p-2">Obat Diduga</th>
                                    <th className="p-2">Gejala / Reaksi</th>
                                    <th className="p-2">Keparahan</th>
                                    <th className="p-2">Outcome</th>
                                    <th className="p-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {mesoRows.data.map((m) => (
                                    <tr key={m.id} className="border-b">
                                        <td className="p-2 text-xs">
                                            <div className="font-mono font-semibold">{m.kode_meso}</div>
                                            <div className="text-slate-500">{m.tanggal_kejadian}</div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <div className="font-medium">{m.nama_pasien}</div>
                                            <div className="font-mono text-slate-500">RM: {m.norm || '—'}</div>
                                        </td>
                                        <td className="p-2 text-xs font-medium">{m.nama_obat}</td>
                                        <td className="p-2 text-xs">{m.gejala_reaksi}</td>
                                        <td className="p-2 text-xs">
                                            <span className={`rounded px-2 py-0.5 text-[11px] font-medium ${m.tingkat_keparahan === 'Berat' ? 'bg-red-100 text-red-700' : m.tingkat_keparahan === 'Sedang' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700'}`}>
                                                {m.tingkat_keparahan}
                                            </span>
                                        </td>
                                        <td className="p-2 text-xs">{m.outcome}</td>
                                        <td className="p-2 text-right">
                                            <button type="button" onClick={() => hapusMeso(m.id)} className="text-xs text-red-600 hover:underline">Hapus</button>
                                        </td>
                                    </tr>
                                ))}
                                {mesoRows.data.length === 0 && (
                                    <tr><td colSpan={7} className="p-4 text-center text-xs text-slate-500">Belum ada laporan MESO tercatat.</td></tr>
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                )}
            </PageCard>

            <Modal open={showMeso} onClose={() => setShowMeso(false)} title="Catat Laporan MESO (Efek Samping Obat)">
                <form onSubmit={submitMeso} className="space-y-3">
                    <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <FormField label="No. RM">
                            <input value={mesoForm.norm} onChange={(e) => setMesoForm((p) => ({ ...p, norm: e.target.value }))} className={riltInputClass} />
                        </FormField>
                        <FormField label="Nama Pasien" required>
                            <input value={mesoForm.nama_pasien} onChange={(e) => setMesoForm((p) => ({ ...p, nama_pasien: e.target.value }))} className={riltInputClass} required />
                        </FormField>
                        <FormField label="Pilih Obat (Opsional)">
                            <select value={mesoForm.obat_id} onChange={(e) => {
                                const o = obats.find((x) => x.id === Number(e.target.value));
                                setMesoForm((p) => ({ ...p, obat_id: e.target.value, nama_obat: o?.nama ?? p.nama_obat }));
                            }} className={riltInputClass}>
                                <option value="">-- Ketik manual --</option>
                                {obats.map((o) => <option key={o.id} value={o.id}>{o.nama}</option>)}
                            </select>
                        </FormField>
                        <FormField label="Nama Obat Diduga" required>
                            <input value={mesoForm.nama_obat} onChange={(e) => setMesoForm((p) => ({ ...p, nama_obat: e.target.value }))} className={riltInputClass} required />
                        </FormField>
                        <FormField label="Tanggal Kejadian" required>
                            <input type="date" value={mesoForm.tanggal_kejadian} onChange={(e) => setMesoForm((p) => ({ ...p, tanggal_kejadian: e.target.value }))} className={riltInputClass} required />
                        </FormField>
                        <FormField label="Tingkat Keparahan" required>
                            <select value={mesoForm.tingkat_keparahan} onChange={(e) => setMesoForm((p) => ({ ...p, tingkat_keparahan: e.target.value }))} className={riltInputClass}>
                                <option value="Ringan">Ringan</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Berat">Berat</option>
                            </select>
                        </FormField>
                    </div>
                    <FormField label="Gejala / Reaksi Efek Samping" required>
                        <textarea rows={2} value={mesoForm.gejala_reaksi} onChange={(e) => setMesoForm((p) => ({ ...p, gejala_reaksi: e.target.value }))} className={riltInputClass} required />
                    </FormField>
                    <FormField label="Tindakan yang Diambil">
                        <textarea rows={2} value={mesoForm.tindakan_diambil} onChange={(e) => setMesoForm((p) => ({ ...p, tindakan_diambil: e.target.value }))} className={riltInputClass} />
                    </FormField>
                    <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <FormField label="Outcome" required>
                            <select value={mesoForm.outcome} onChange={(e) => setMesoForm((p) => ({ ...p, outcome: e.target.value }))} className={riltInputClass}>
                                <option value="Sembuh">Sembuh</option>
                                <option value="Membaik">Membaik</option>
                                <option value="Belum Sembuh">Belum Sembuh</option>
                                <option value="Fatal">Fatal</option>
                                <option value="Tidak Diketahui">Tidak Diketahui</option>
                            </select>
                        </FormField>
                        <FormField label="Apoteker">
                            <select value={mesoForm.apoteker} onChange={(e) => setMesoForm((p) => ({ ...p, apoteker: e.target.value }))} className={riltInputClass}>
                                <option value="">—</option>
                                {apotekers.map((a) => <option key={a.id} value={a.nama}>{a.nama}</option>)}
                            </select>
                        </FormField>
                    </div>
                    <div className="flex justify-end gap-2 pt-2">
                        <button type="button" onClick={() => setShowMeso(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan MESO'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
