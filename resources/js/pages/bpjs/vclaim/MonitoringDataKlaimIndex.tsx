import { Head, router } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type KlaimItem = {
    noSEP?: string;
    noFPK?: string;
    tglSep?: string;
    tglPulang?: string;
    status?: string;
    poli?: string;
    peserta?: { noKartu?: string; nama?: string };
    Inacbg?: { kode?: string; nama?: string };
    biaya?: { byPengajuan?: number; byTarifRS?: number; bySetujui?: number };
};

type Props = {
    filters: { tanggal: string; jenispelayanan: string; statusklaim: string };
    klaims: KlaimItem[];
    errorMsg: string | null;
};

const fmtRp = (val?: number) => `Rp ${Number(val ?? 0).toLocaleString('id-ID')}`;

export default function MonitoringDataKlaimIndex({ filters, klaims, errorMsg }: Props) {
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [jenispelayanan, setJenispelayanan] = useState(filters.jenispelayanan);
    const [statusklaim, setStatusklaim] = useState(filters.statusklaim);
    const [search, setSearch] = useState('');

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return klaims;
        return klaims.filter((k) =>
            `${k.noSEP ?? ''} ${k.noFPK ?? ''} ${k.peserta?.noKartu ?? ''} ${k.peserta?.nama ?? ''} ${k.Inacbg?.kode ?? ''}`
                .toLowerCase()
                .includes(q),
        );
    }, [klaims, search]);

    const summary = useMemo(() => {
        return filtered.reduce(
            (acc, item) => ({
                pengajuan: acc.pengajuan + Number(item.biaya?.byPengajuan ?? 0),
                tarifRs: acc.tarifRs + Number(item.biaya?.byTarifRS ?? 0),
                setujui: acc.setujui + Number(item.biaya?.bySetujui ?? 0),
            }),
            { pengajuan: 0, tarifRs: 0, setujui: 0 },
        );
    }, [filtered]);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/vclaim/monitoring-data-klaim',
            { tanggal, jenispelayanan, statusklaim },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Monitoring Data Klaim VClaim"
            subtitle="Monitoring status klaim, INACBG, dan biaya pengajuan vs disetujui"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Monitoring Data Klaim' },
            ]}
        >
            <Head title="Monitoring Data Klaim VClaim" />

            <div className="mb-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-sky-700 dark:text-sky-400">{filtered.length}</div>
                    <div className="mt-1 text-xs text-slate-500">Total Klaim</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-lg font-bold text-slate-800 dark:text-slate-100">{fmtRp(summary.tarifRs)}</div>
                    <div className="mt-1 text-xs text-slate-500">Total Tarif RS</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-lg font-bold text-amber-600 dark:text-amber-400">{fmtRp(summary.pengajuan)}</div>
                    <div className="mt-1 text-xs text-slate-500">Total Pengajuan</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-lg font-bold text-emerald-700 dark:text-emerald-400">{fmtRp(summary.setujui)}</div>
                    <div className="mt-1 text-xs text-slate-500">Total Disetujui</div>
                </div>
            </div>

            <PageCard title="Monitoring Data Klaim" subtitle="Filter berdasarkan tanggal pulang, jenis pelayanan, dan status klaim">
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-5"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Pulang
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
                        Status Klaim
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={statusklaim}
                            onChange={(e) => setStatusklaim(e.target.value)}
                        >
                            <option value="1">Proses Verifikasi (1)</option>
                            <option value="2">Pending Verifikasi (2)</option>
                            <option value="3">Klaim (3)</option>
                        </select>
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Filter Lokal
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={search}
                            placeholder="SEP, FPK, Nama, INACBG..."
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </label>
                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cari Klaim
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[860px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SEP / FPK</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">INACBG</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Tarif RS</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Pengajuan</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Disetujui</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {filtered.map((item, idx) => (
                                <tr key={`${item.noSEP}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-mono font-semibold text-teal-700 dark:text-teal-400">{item.noSEP ?? '-'}</div>
                                        <div className="text-[10px] text-slate-500">FPK: {item.noFPK ?? '-'}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold">{item.peserta?.nama ?? '-'}</div>
                                        <div className="font-mono text-[10px] text-slate-500">{item.peserta?.noKartu ?? '-'}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <span className="font-mono font-semibold">{item.Inacbg?.kode ?? '-'}</span>
                                        <div className="text-[10px] text-slate-500">{item.Inacbg?.nama ?? ''}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {fmtRp(item.biaya?.byTarifRS)}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {fmtRp(item.biaya?.byPengajuan)}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-semibold text-emerald-700 dark:border-slate-800 dark:text-emerald-400">
                                        {fmtRp(item.biaya?.bySetujui)}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.status ?? '-'}</td>
                                </tr>
                            ))}
                            {filtered.length === 0 && (
                                <tr>
                                    <td colSpan={7} className="p-8 text-center text-slate-500">
                                        Belum ada data klaim.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>
        </AppLayout>
    );
}
