import { Head, router, useForm } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type SepItem = {
    noSep?: string;
    tglSep?: string;
    noKartu?: string;
    nama?: string;
    poli?: string;
    diagnosa?: string;
};

type Props = {
    filters: { tanggal: string; jenispelayanan: string };
    kunjungans: SepItem[];
    errorMsg: string | null;
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function SepIndex({ filters, kunjungans, errorMsg }: Props) {
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [jenispelayanan, setJenispelayanan] = useState(filters.jenispelayanan);
    const [search, setSearch] = useState('');
    const [cariNoSep, setCariNoSep] = useState('');
    const [detailModal, setDetailModal] = useState<Record<string, unknown> | null>(null);
    const [pulangModal, setPulangModal] = useState(false);

    const pulangForm = useForm({
        noSep: '',
        statusPulang: '1',
        tglPulang: filters.tanggal,
        noSuratMeninggal: '',
        tglMeninggal: '',
        noLPManual: '',
    });

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return kunjungans;
        return kunjungans.filter((k) =>
            `${k.noSep ?? ''} ${k.noKartu ?? ''} ${k.nama ?? ''} ${k.poli ?? ''}`.toLowerCase().includes(q),
        );
    }, [kunjungans, search]);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/vclaim/sep',
            { tanggal, jenispelayanan },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const viewDetail = async (noSep: string) => {
        const trimmed = noSep.trim();
        if (!trimmed) return;
        const res = await fetch('/rilt/bpjs/vclaim/sep/detail', {
            method: 'POST',
            headers: csrfHeaders(),
            body: JSON.stringify({ noSep: trimmed }),
        });
        const data = await res.json();
        if (data.ok && data.detail) {
            setDetailModal(data.detail);
        } else {
            window.alert(data.message ?? 'Detail SEP tidak ditemukan.');
        }
    };

    const openPulang = (noSep: string) => {
        pulangForm.setData({
            noSep,
            statusPulang: '1',
            tglPulang: tanggal,
            noSuratMeninggal: '',
            tglMeninggal: '',
            noLPManual: '',
        });
        setPulangModal(true);
    };

    const submitPulang = (e: FormEvent) => {
        e.preventDefault();
        pulangForm.post('/rilt/bpjs/vclaim/sep/update-pulang', {
            preserveScroll: true,
            onSuccess: () => setPulangModal(false),
        });
    };

    const hapusSep = (noSep: string) => {
        if (!window.confirm(`Hapus SEP ${noSep} dari VClaim BPJS?`)) return;
        router.delete('/rilt/bpjs/vclaim/sep', {
            data: { noSep },
            preserveScroll: true,
        });
    };

    return (
        <AppLayout
            title="Manajemen SEP VClaim BPJS"
            subtitle="Monitoring daftar SEP, lihat detail, update tanggal pulang, dan hapus SEP"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'SEP' },
            ]}
        >
            <Head title="SEP VClaim BPJS" />

            <PageCard title="Daftar SEP Kunjungan" subtitle={`${filtered.length} SEP ditampilkan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-5"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal SEP
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1`}
                            value={tanggal}
                            onChange={(e) => setTanggal(e.target.value)}
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Jenis Pelayanan
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={jenispelayanan}
                            onChange={(e) => setJenispelayanan(e.target.value)}
                        >
                            <option value="2">Rawat Jalan (2)</option>
                            <option value="1">Rawat Inap (1)</option>
                        </select>
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Filter Lokal
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={search}
                            placeholder="Cari SEP / Nama..."
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </label>
                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Muat Daftar SEP
                        </button>
                    </div>
                    <div className="flex items-end gap-2">
                        <input
                            className={riltInputClass}
                            value={cariNoSep}
                            placeholder="Cek No SEP..."
                            onChange={(e) => setCariNoSep(e.target.value)}
                        />
                        <button type="button" onClick={() => viewDetail(cariNoSep)} className={riltButtonSecondaryClass}>
                            Cek
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[780px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli / Diagnosa</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {filtered.map((item, idx) => (
                                <tr key={`${item.noSep}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.noSep ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.tglSep ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold">{item.nama ?? '-'}</div>
                                        <div className="font-mono text-[10px] text-slate-500">{item.noKartu ?? '-'}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div>{item.poli ?? '-'}</div>
                                        <div className="text-[10px] text-slate-500">{item.diagnosa ?? '-'}</div>
                                    </td>
                                    <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        {item.noSep && (
                                            <div className="inline-flex gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => viewDetail(item.noSep!)}
                                                    className={riltButtonSecondaryClass}
                                                >
                                                    Detail
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => openPulang(item.noSep!)}
                                                    className={riltButtonSecondaryClass}
                                                >
                                                    Tgl Pulang
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => hapusSep(item.noSep!)}
                                                    className={riltButtonDangerClass}
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        )}
                                    </td>
                                </tr>
                            ))}
                            {filtered.length === 0 && (
                                <tr>
                                    <td colSpan={5} className="p-8 text-center text-slate-500">
                                        Belum ada data SEP.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            {detailModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
                    <div className="max-h-[85vh] w-full max-w-2xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                            <h3 className="text-sm font-bold text-slate-800 dark:text-slate-100">Detail SEP</h3>
                            <button type="button" onClick={() => setDetailModal(null)} className={riltButtonSecondaryClass}>
                                Tutup
                            </button>
                        </div>
                        <div className="max-h-[70vh] overflow-auto p-4">
                            <pre className="whitespace-pre-wrap break-words rounded-lg bg-slate-50 p-3 font-mono text-xs text-slate-800 dark:bg-slate-950 dark:text-slate-200">
                                {JSON.stringify(detailModal, null, 2)}
                            </pre>
                        </div>
                    </div>
                </div>
            )}

            {pulangModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
                    <div className="w-full max-w-md rounded-xl border border-slate-200 bg-white p-5 shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="mb-3 flex items-center justify-between">
                            <h3 className="text-sm font-bold text-slate-800 dark:text-slate-100">
                                Update Tanggal Pulang SEP
                            </h3>
                            <button type="button" onClick={() => setPulangModal(false)} className={riltButtonSecondaryClass}>
                                Tutup
                            </button>
                        </div>
                        <form onSubmit={submitPulang} className="space-y-3">
                            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No SEP
                                <input className={`${riltInputClass} mt-1`} readOnly value={pulangForm.data.noSep} />
                            </label>
                            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Status Pulang
                                <select
                                    className={`${riltInputClass} mt-1`}
                                    value={pulangForm.data.statusPulang}
                                    onChange={(e) => pulangForm.setData('statusPulang', e.target.value)}
                                >
                                    <option value="1">Atas Persetujuan Dokter (1)</option>
                                    <option value="3">Atas Permintaan Sendiri (3)</option>
                                    <option value="4">Meninggal (4)</option>
                                    <option value="5">Lain-lain (5)</option>
                                </select>
                            </label>
                            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Tanggal Pulang
                                <input
                                    type="date"
                                    className={`${riltInputClass} mt-1`}
                                    value={pulangForm.data.tglPulang}
                                    onChange={(e) => pulangForm.setData('tglPulang', e.target.value)}
                                    required
                                />
                            </label>
                            {pulangForm.data.statusPulang === '4' && (
                                <>
                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        No Surat Meninggal
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={pulangForm.data.noSuratMeninggal}
                                            onChange={(e) => pulangForm.setData('noSuratMeninggal', e.target.value)}
                                            required
                                        />
                                    </label>
                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Tanggal Meninggal
                                        <input
                                            type="date"
                                            className={`${riltInputClass} mt-1`}
                                            value={pulangForm.data.tglMeninggal}
                                            onChange={(e) => pulangForm.setData('tglMeninggal', e.target.value)}
                                            required
                                        />
                                    </label>
                                </>
                            )}
                            <div className="flex justify-end gap-2 pt-2">
                                <button type="button" onClick={() => setPulangModal(false)} className={riltButtonSecondaryClass}>
                                    Batal
                                </button>
                                <button type="submit" disabled={pulangForm.processing} className={riltButtonPrimaryClass}>
                                    {pulangForm.processing ? 'Menyimpan…' : 'Simpan'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
