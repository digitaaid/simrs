import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type Props = {
    kodebooking: string;
    antrian: Record<string, unknown> | null;
    taskid: Record<string, unknown>[];
    errorMsg: string | null;
};

export default function AntreanKodebookingIndex({ kodebooking, antrian, taskid, errorMsg }: Props) {
    const [kode, setKode] = useState(kodebooking);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        const trimmed = kode.trim();
        if (!trimmed) return;
        router.get(
            `/rilt/bpjs/antrian/antreankodebooking/${encodeURIComponent(trimmed)}`,
            {},
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Antrian Per Kodebooking BPJS"
            subtitle="Detail informasi antrean dan Task ID berdasarkan kodebooking"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Antrian Per Kodebooking' },
            ]}
        >
            <Head title="Antrian Per Kodebooking BPJS" />

            <PageCard title="Cari Antrian Per Kodebooking" subtitle="Masukkan kodebooking untuk melihat detail di server BPJS">
                <form onSubmit={submit} className="mb-4 flex flex-wrap items-end gap-3">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kodebooking
                        <input
                            className={`${riltInputClass} mt-1 w-64`}
                            value={kode}
                            placeholder="Masukkan kodebooking..."
                            onChange={(e) => setKode(e.target.value)}
                            required
                        />
                    </label>
                    <button type="submit" className={riltButtonPrimaryClass}>
                        Cari Antrian
                    </button>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                {antrian && (
                    <div className="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4">
                        {Object.entries(antrian).map(([key, val]) => (
                            <div key={key}>
                                <div className="text-[11px] text-slate-500">{key}</div>
                                <div className="mt-0.5 break-all font-semibold text-slate-800 dark:text-slate-100">
                                    {val === null || val === undefined ? '-' : String(val)}
                                </div>
                            </div>
                        ))}
                    </div>
                )}

                {taskid.length > 0 && (
                    <div className="mt-4 overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                        <table className="w-full min-w-[540px] text-left text-xs">
                            <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <tr>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Task ID</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Task Name</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Waktu RS</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Waktu BPJS</th>
                                </tr>
                            </thead>
                            <tbody>
                                {taskid.map((t, idx) => (
                                    <tr key={idx}>
                                        <td className="border-b border-slate-100 px-3 py-2 font-mono font-bold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                            {String(t.taskid ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(t.taskname ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                            {String(t.wakturs ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                            {String(t.waktu ?? '-')}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
