import { Head, router } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type PoliItem = {
    kdpoli?: string;
    nmpoli?: string;
    kdsubspesialis?: string;
    nmsubspesialis?: string;
};

type Props = {
    polikliniks: PoliItem[];
    errorMsg: string | null;
};

export default function RefPoliklinikIndex({ polikliniks, errorMsg }: Props) {
    const [search, setSearch] = useState('');
    const [refreshing, setRefreshing] = useState(false);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return polikliniks;
        return polikliniks.filter(
            (p) =>
                String(p.kdpoli ?? '').toLowerCase().includes(q) ||
                String(p.nmpoli ?? '').toLowerCase().includes(q) ||
                String(p.kdsubspesialis ?? '').toLowerCase().includes(q) ||
                String(p.nmsubspesialis ?? '').toLowerCase().includes(q),
        );
    }, [polikliniks, search]);

    const refresh = () => {
        router.get(
            '/bpjs/antrian/refpoliklinik',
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
                    const rows = (page.props.polikliniks as PoliItem[] | undefined) ?? [];
                    showRiltToast(
                        rows.length > 0 ? 'success' : 'info',
                        rows.length > 0
                            ? `Referensi poliklinik berhasil dimuat (${rows.length} data).`
                            : 'Proses selesai, tidak ada data poliklinik ditemukan.',
                    );
                },
                onError: () => showRiltToast('error', 'Gagal memperbarui referensi poliklinik dari BPJS.'),
                onFinish: () => setRefreshing(false),
            },
        );
    };

    return (
        <AppLayout
            title="Referensi Poliklinik BPJS"
            subtitle="Daftar poliklinik dan subspesialis Antrian Online BPJS"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Poliklinik' },
            ]}
        >
            <Head title="Referensi Poliklinik BPJS" />

            <PageCard
                title="Referensi Poliklinik BPJS"
                subtitle={`${polikliniks.length} poliklinik tersedia`}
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
                                <tr key={`${item.kdpoli}-${item.kdsubspesialis}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{idx + 1}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.kdpoli ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.nmpoli ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        {item.kdsubspesialis ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.nmsubspesialis ?? '-'}
                                    </td>
                                </tr>
                            ))}
                            {filtered.length === 0 && (
                                <tr>
                                    <td colSpan={5} className="p-8 text-center text-slate-500">
                                        Tidak ada data poliklinik.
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
