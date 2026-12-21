import { router } from '@inertiajs/react';
import { type FormEvent, useState } from 'react';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface Visit { id: number; kode: string; norm: string; nama: string; units?: { nama: string } | null }
interface Item { id: number; nama: string; satuan: string | null; stok_aktual: number; harga_jual: number; harga_bpjs: number | null }
interface HistoryRow {
    id: number; nama: string; jumlah: number; subtotal: number; depo: string | null; tgl_input: string | null;
    bmhp_ditelaah_at: string | null; bmhp_ditelaah_oleh: string | null; pelaksana: string | null; pic: string | null;
    kunjungan?: { norm: string; nama: string; units?: { nama: string } | null } | null;
}
interface Props {
    tanggal: string; search: string; kunjungans: Visit[]; items: Item[];
    riwayat: { data: HistoryRow[]; links: { url: string | null; label: string; active: boolean }[] };
}

const inputClass = 'w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';

export default function PemakaianBmhpRajalIndex({ tanggal, search, kunjungans, items, riwayat }: Props) {
    const [form, setForm] = useState({ kunjungan_id: '', obat_id: '', depo: 'FARMASI UTAMA', jumlah: '1', keterangan: '' });
    const [searchValue, setSearchValue] = useState(search);
    const [cancelTarget, setCancelTarget] = useState<HistoryRow | null>(null);
    const [cancelling, setCancelling] = useState(false);
    const submit = (event: FormEvent) => {
        event.preventDefault();
        router.post('/rilt/rajal/pemakaian-bmhp', form, { onSuccess: () => setForm({ ...form, obat_id: '', jumlah: '1', keterangan: '' }) });
    };

    return <AppLayout title="Pemakaian BMHP Rajal" subtitle="Catat pemakaian BMHP perawat Rawat Jalan dan kirim ke Farmasi untuk ditelaah." breadcrumbs={[{ label: 'Pelayanan Rawat Jalan' }, { label: 'Pemakaian BMHP Rajal' }]}>
        <PageCard title="Input Pemakaian BMHP" subtitle="Pencatatan belum memotong stok. Farmasi menelaah pemakaian sebelum stok dikoreksi.">
            <form onSubmit={submit} className="grid grid-cols-1 gap-3 md:grid-cols-12">
                <label className="space-y-1 text-sm md:col-span-5">Pasien / Kunjungan *<select required className={inputClass} value={form.kunjungan_id} onChange={e => setForm({ ...form, kunjungan_id: e.target.value })}><option value="">Pilih kunjungan Rawat Jalan</option>{kunjungans.map(v => <option key={v.id} value={v.id}>{v.norm} - {v.nama} ({v.units?.nama ?? v.kode})</option>)}</select></label>
                <label className="space-y-1 text-sm md:col-span-4">Item BMHP / Alkes *<select required className={inputClass} value={form.obat_id} onChange={e => setForm({ ...form, obat_id: e.target.value })}><option value="">Pilih item</option>{items.map(i => <option key={i.id} value={i.id}>{i.nama} (Stok: {i.stok_aktual} {i.satuan ?? ''})</option>)}</select></label>
                <label className="space-y-1 text-sm md:col-span-3">Depo Asal *<select className={inputClass} value={form.depo} onChange={e => setForm({ ...form, depo: e.target.value })}>{['FARMASI UTAMA', 'DEPO IGD', 'DEPO RAWAT INAP', 'GUDANG FARMASI'].map(d => <option key={d}>{d}</option>)}</select></label>
                <label className="space-y-1 text-sm md:col-span-2">Jumlah *<input required min="1" type="number" className={inputClass} value={form.jumlah} onChange={e => setForm({ ...form, jumlah: e.target.value })} /></label>
                <label className="space-y-1 text-sm md:col-span-7">Keterangan<input maxLength={1000} className={inputClass} value={form.keterangan} onChange={e => setForm({ ...form, keterangan: e.target.value })} /></label>
                <div className="flex items-end md:col-span-3"><button className="w-full rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Simpan &amp; Kirim ke Farmasi</button></div>
            </form>
        </PageCard>

        <PageCard title="Riwayat Pemakaian BMHP" subtitle="Daftar pemakaian Rawat Jalan pada tanggal terpilih.">
            <div className="mb-4 flex flex-wrap gap-2">
                <input aria-label="Tanggal" type="date" className={inputClass + ' max-w-48'} value={tanggal} onChange={e => router.get('/rilt/rajal/pemakaian-bmhp', { tanggal: e.target.value, search: searchValue }, { preserveState: true, preserveScroll: true })} />
                <form className="flex gap-2" onSubmit={e => { e.preventDefault(); router.get('/rilt/rajal/pemakaian-bmhp', { tanggal, search: searchValue }); }}><input aria-label="Cari" className={inputClass + ' min-w-60'} placeholder="Cari pasien, No. RM, atau item" value={searchValue} onChange={e => setSearchValue(e.target.value)} /><button className="rounded-md border px-3 py-2 text-sm dark:border-slate-700">Cari</button></form>
            </div>
            <div className="overflow-x-auto"><table className="min-w-full divide-y divide-slate-200 text-left text-sm dark:divide-slate-700"><thead><tr>{['Waktu', 'No. RM', 'Pasien', 'Unit', 'Depo', 'Item BMHP', 'Jumlah', 'Subtotal', 'Status Farmasi', 'Perawat / PIC', 'Aksi'].map(h => <th key={h} className="whitespace-nowrap px-3 py-2 font-semibold">{h}</th>)}</tr></thead><tbody className="divide-y divide-slate-100 dark:divide-slate-800">{riwayat.data.length ? riwayat.data.map(row => <tr key={row.id}><td className="whitespace-nowrap px-3 py-2">{row.tgl_input ?? '-'}</td><td className="px-3 py-2">{row.kunjungan?.norm ?? '-'}</td><td className="px-3 py-2">{row.kunjungan?.nama ?? '-'}</td><td className="px-3 py-2">{row.kunjungan?.units?.nama ?? '-'}</td><td className="px-3 py-2">{row.depo || 'FARMASI UTAMA'}</td><td className="px-3 py-2">{row.nama}</td><td className="px-3 py-2">{row.jumlah}</td><td className="px-3 py-2">{new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(row.subtotal)}</td><td className="px-3 py-2">{row.bmhp_ditelaah_at ? `Ditelaah (${row.bmhp_ditelaah_oleh ?? '-'})` : 'Menunggu telaah Farmasi'}</td><td className="px-3 py-2">{row.pelaksana || row.pic || '-'}</td><td className="px-3 py-2"><button type="button" className="text-red-600 hover:underline" onClick={() => setCancelTarget(row)}>Batalkan</button></td></tr>) : <tr><td colSpan={11} className="px-3 py-8 text-center text-slate-500">Belum ada pemakaian BMHP pada tanggal ini.</td></tr>}</tbody></table></div>
            <div className="mt-4 flex flex-wrap gap-2">{riwayat.links.map((link, index) => <button key={index} disabled={!link.url} onClick={() => link.url && router.visit(link.url, { preserveScroll: true })} className={`rounded border px-3 py-1 text-sm dark:border-slate-700 ${link.active ? 'bg-blue-600 text-white' : ''}`} dangerouslySetInnerHTML={{ __html: link.label }} />)}</div>
        </PageCard>

        <ConfirmDialog
            open={Boolean(cancelTarget)}
            onClose={() => setCancelTarget(null)}
            onConfirm={() => {
                if (!cancelTarget) return;
                router.delete(`/rilt/rajal/pemakaian-bmhp/${cancelTarget.id}`, {
                    onStart: () => setCancelling(true),
                    onFinish: () => {
                        setCancelling(false);
                        setCancelTarget(null);
                    },
                    onError: () => showRiltToast('error', 'Gagal membatalkan pemakaian BMHP.'),
                });
            }}
            title="Batalkan Pemakaian BMHP"
            message={`Batalkan pemakaian ${cancelTarget?.nama ?? ''}?`}
            confirmLabel="Ya, Batalkan"
            loading={cancelling}
        />
    </AppLayout>;
}
