import { Head, router } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type PoliFpItem = {
    kodepoli?: string;
    namapoli?: string;
    kodesubspesialis?: string;
    namasubspesialis?: string;
};

type Props = {
    polikliniks: PoliFpItem[];
    errorMsg: string | null;
};

export default function RefPoliklinikFingerprintIndex({ polikliniks, errorMsg }: Props) {
    const [search, setSearch] = useState('');
    const [refreshing, setRefreshing] = useState(false);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return polikliniks;
        return polikliniks.filter(
            (p) =>
                String(p.kodepoli ?? '').toLowerCase().includes(q) ||
                String(p.namapoli ?? '').toLowerCase().includes(q) ||
                String(p.kodesubspesialis ?? '').toLowerCase().includes(q) ||
                String(p.namasubspesialis ?? '').toLowerCase().includes(q),
        );
    }, [polikliniks, search]);

    const refresh = () => {
        router.get(
            '/bpjs/antrian/refpoliklinik-fingerprint',
            { refresh: 1 },
            {
                preserveScroll: true,
                onStart: () => setRefreshing(true),
                onSuccess: (page) => {
                    const nextError = (page.props.errorMsg as string | null | undefined) ?? null;
                    if (nextError) {
                        showRiltToast('error', nextError);
                        return;
                    }
                    const rows = (page.props.polikliniks as PoliFpItem[] | undefined) ?? [];
                    showRiltToast(
                        rows.length > 0 ? 'success' : 'info',
                        rows.length > 0
                            ? `Poliklinik fingerprint berhasil dimuat (${rows.length} data).`
                            : 'Proses selesai, tidak ada poliklinik fingerprint ditemukan.',
                    );
                },
                onError: () => showRiltToast('error', 'Gagal memperbarui poliklinik fingerprint dari BPJS.'),
                onFinish: () => setRefreshing(false),
            },
        );
    };

    return (
        <AppLayout
            title="Poliklinik Fingerprint BPJS"
            subtitle="Daftar poliklinik wajib fingerprint peserta JKN"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Poliklinik Fingerprint' },
            ]}
        >
            <Head title="Poliklinik Fingerprint BPJS" />

            <PageCard
                title="Referensi Poliklinik Fingerprint"
                subtitle={`${polikliniks.length} poliklinik`}
                actions={
                    <button type="button" disabled={refreshing} onClick={refresh} className={riltButtonPrimaryClass}>
                        {refreshing ? 'Memperbarui…' : 'Refresh dari BPJS'}
                    </button>
                }
            >
                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="mb-3">
                    <input
                        className={`${riltInputClass} max-w-xs`}
                        value={search}
                        placeholder="Cari kode atau nama poli..."
                        onChange={(e) => setSearch(e.target.value)}
                    />
                </div>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[600px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode Poli</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Poli</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode Subspesialis</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Subspesialis</th>
                            </tr>
                        </thead>
                        <tbody>
                            {filtered.map((item, idx) => (
                                <tr key={`${item.kodepoli}-${item.kodesubspesialis}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{idx + 1}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.kodepoli ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.namapoli ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        {item.kodesubspesialis ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.namasubspesialis ?? '-'}
                                    </td>
                                </tr>
                            ))}
                            {filtered.length === 0 && (
                                <tr>
                                    <td colSpan={5} className="p-8 text-center text-slate-500">
                                        Tidak ada data poliklinik fingerprint.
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
