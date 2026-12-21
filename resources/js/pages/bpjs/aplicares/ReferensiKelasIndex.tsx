import { Head, router } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type KelasItem = {
    kodekelas?: string;
    namakelas?: string;
};

type Props = {
    kelas: KelasItem[];
    totalItems: number;
    errorMsg: string | null;
};

export default function ReferensiKelasIndex({ kelas, totalItems, errorMsg }: Props) {
    const [search, setSearch] = useState('');
    const [refreshing, setRefreshing] = useState(false);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return kelas;
        return kelas.filter(
            (item) =>
                String(item.kodekelas ?? '').toLowerCase().includes(q) ||
                String(item.namakelas ?? '').toLowerCase().includes(q),
        );
    }, [kelas, search]);

    const refresh = () => {
        router.get(
            '/rilt/bpjs/aplicare/refkelas',
            { refresh: 1 },
            {
                preserveScroll: true,
                onStart: () => setRefreshing(true),
                onFinish: () => setRefreshing(false),
            },
        );
    };

    return (
        <AppLayout
            title="Referensi Kelas Aplicares BPJS"
            subtitle="Daftar kode dan nama kelas ruang perawatan BPJS Aplicares"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Aplicares BPJS' },
                { label: 'Referensi Kelas' },
            ]}
        >
            <Head title="Referensi Kelas Aplicares" />

            <PageCard
                title="Referensi Kelas Ruang Aplicares"
                subtitle={`${totalItems} kelas tersedia`}
                actions={
                    <button
                        type="button"
                        disabled={refreshing}
                        onClick={refresh}
                        className={riltButtonPrimaryClass}
                    >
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
                        placeholder="Cari kode atau nama kelas..."
                        onChange={(e) => setSearch(e.target.value)}
                    />
                </div>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[480px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode Kelas</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            {filtered.map((item, idx) => (
                                <tr key={`${item.kodekelas}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{idx + 1}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.kodekelas ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                        {item.namakelas ?? '-'}
                                    </td>
                                </tr>
                            ))}
                            {filtered.length === 0 && (
                                <tr>
                                    <td colSpan={3} className="p-8 text-center text-slate-500">
                                        Tidak ada data referensi kelas.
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
