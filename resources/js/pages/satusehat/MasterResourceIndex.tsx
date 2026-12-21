import { Head } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type ResourceItem = {
    name: string;
    category: string;
    method: string;
    url: string;
    body: string;
};

type Props = {
    resources: ResourceItem[];
    categories: string[];
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function MasterResourceIndex({ resources, categories }: Props) {
    const [search, setSearch] = useState('');
    const [selectedCategory, setSelectedCategory] = useState('ALL');
    const [active, setActive] = useState<ResourceItem | null>(null);
    const [reqMethod, setReqMethod] = useState('GET');
    const [reqUrl, setReqUrl] = useState('');
    const [reqBody, setReqBody] = useState('');
    const [respStatus, setRespStatus] = useState<number | null>(null);
    const [respBody, setRespBody] = useState('');
    const [sending, setSending] = useState(false);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        return resources.filter((r) => {
            if (selectedCategory !== 'ALL' && r.category !== selectedCategory) return false;
            if (q && !`${r.name} ${r.category} ${r.url}`.toLowerCase().includes(q)) return false;
            return true;
        });
    }, [resources, search, selectedCategory]);

    const openTester = (item: ResourceItem) => {
        setActive(item);
        setReqMethod(item.method);
        setReqUrl(item.url);
        setReqBody(item.body);
        setRespStatus(null);
        setRespBody('');
    };

    const execute = async () => {
        setSending(true);
        try {
            const res = await fetch('/rilt/satusehat/master-resource/execute', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ method: reqMethod, url: reqUrl, body: reqBody }),
            });
            const data = await res.json();
            setRespStatus(data.status ?? res.status);
            setRespBody(data.body ?? '');
        } finally {
            setSending(false);
        }
    };

    return (
        <AppLayout
            title="Data Master FHIR Satu Sehat"
            subtitle="Katalog endpoint FHIR R4 Satu Sehat & API Tester"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Satu Sehat' },
                { label: 'Data Master FHIR' },
            ]}
        >
            <Head title="Data Master FHIR Satu Sehat" />

            <PageCard title="Daftar Resource FHIR" subtitle={`${filtered.length} endpoint tersedia`}>
                <div className="mb-4 grid gap-3 sm:grid-cols-2">
                    <input
                        className={riltInputClass}
                        value={search}
                        placeholder="Cari nama resource atau URL..."
                        onChange={(e) => setSearch(e.target.value)}
                    />
                    <select
                        className={riltInputClass}
                        value={selectedCategory}
                        onChange={(e) => setSelectedCategory(e.target.value)}
                    >
                        <option value="ALL">Semua Kategori</option>
                        {categories.map((cat) => (
                            <option key={cat} value={cat}>
                                {cat}
                            </option>
                        ))}
                    </select>
                </div>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[680px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Method</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kategori</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama &amp; URL</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {filtered.slice(0, 150).map((item, idx) => (
                                <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-bold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.method}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.category}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold text-slate-800 dark:text-slate-100">{item.name}</div>
                                        <div className="break-all font-mono text-[10px] text-slate-500">{item.url}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <button type="button" onClick={() => openTester(item)} className={riltButtonSecondaryClass}>
                                            Uji API
                                        </button>
                                    </td>
                                </tr>
                            ))}
                            {filtered.length === 0 && (
                                <tr>
                                    <td colSpan={4} className="p-8 text-center text-slate-500">
                                        Tidak ada resource FHIR yang cocok.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            {active && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
                    <div className="max-h-[90vh] w-full max-w-3xl overflow-auto rounded-xl border border-slate-200 bg-white p-5 shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="mb-3 flex items-center justify-between">
                            <h3 className="text-sm font-bold text-slate-800 dark:text-slate-100">{active.name}</h3>
                            <button type="button" onClick={() => setActive(null)} className={riltButtonSecondaryClass}>
                                Tutup
                            </button>
                        </div>
                        <div className="grid gap-3">
                            <div className="flex gap-2">
                                <select
                                    className={`${riltInputClass} w-28`}
                                    value={reqMethod}
                                    onChange={(e) => setReqMethod(e.target.value)}
                                >
                                    {['GET', 'POST', 'PUT', 'PATCH', 'DELETE'].map((m) => (
                                        <option key={m} value={m}>
                                            {m}
                                        </option>
                                    ))}
                                </select>
                                <input className={riltInputClass} value={reqUrl} onChange={(e) => setReqUrl(e.target.value)} />
                                <button type="button" disabled={sending} onClick={execute} className={riltButtonPrimaryClass}>
                                    {sending ? 'Mengirim…' : 'Kirim'}
                                </button>
                            </div>
                            {['POST', 'PUT', 'PATCH'].includes(reqMethod) && (
                                <textarea
                                    rows={6}
                                    className={`${riltInputClass} font-mono text-[11px]`}
                                    value={reqBody}
                                    onChange={(e) => setReqBody(e.target.value)}
                                />
                            )}
                            {respStatus !== null && (
                                <div>
                                    <div className="mb-1 text-xs font-semibold">Response HTTP {respStatus}</div>
                                    <pre className="max-h-72 overflow-auto rounded-lg bg-slate-50 p-3 font-mono text-[11px] dark:bg-slate-950">
                                        {respBody}
                                    </pre>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
