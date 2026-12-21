import { Head } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type TabKey = 'snomed' | 'icd' | 'loinc' | 'kfa' | 'kptl';

type Props = {
    snomedTags: string[];
    searchQuota: number | null;
    searchUsed: number | null;
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function ReferensiKodemedisIndex({ snomedTags, searchQuota, searchUsed }: Props) {
    const [tab, setTab] = useState<TabKey>('snomed');
    const [query, setQuery] = useState('');
    const [snomedTag, setSnomedTag] = useState('');
    const [icdMode, setIcdMode] = useState<'catalog' | 'semantic'>('catalog');
    const [icdSystem, setIcdSystem] = useState('ICD_10_2010_IM');
    const [icdSearchField, setIcdSearchField] = useState('description');
    const [page, setPage] = useState(0);
    const [size] = useState(20);

    const [results, setResults] = useState<Record<string, unknown>[]>([]);
    const [total, setTotal] = useState(0);
    const [loading, setLoading] = useState(false);
    const [errorMsg, setErrorMsg] = useState<string | null>(null);
    const [quota, setQuota] = useState<{ quota: number | null; used: number | null }>({
        quota: searchQuota,
        used: searchUsed,
    });
    const [kptlDetail, setKptlDetail] = useState<Record<string, unknown> | null>(null);

    const switchTab = (next: TabKey) => {
        setTab(next);
        setResults([]);
        setTotal(0);
        setPage(0);
        setErrorMsg(null);
    };

    const runSearch = async (nextPage = 0) => {
        setLoading(true);
        setErrorMsg(null);
        setPage(nextPage);

        try {
            const res = await fetch('/rilt/kodemedis/referensi/search', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({
                    tab,
                    query,
                    snomedTag,
                    icdMode,
                    icdSystem,
                    icdSearchField,
                    page: nextPage,
                    size,
                }),
            });
            const data = await res.json();
            if (!data.ok) {
                setResults([]);
                setTotal(0);
                setErrorMsg(data.message ?? 'Pencarian gagal.');
                return;
            }
            setResults(Array.isArray(data.results) ? data.results : []);
            setTotal(Number(data.total ?? 0));
            if (data.searchQuota !== undefined && data.searchQuota !== null) {
                setQuota({
                    quota: Number(data.searchQuota),
                    used: Number(data.searchUsed ?? 0),
                });
            }
        } catch {
            setErrorMsg('Gagal menghubungi server.');
        } finally {
            setLoading(false);
        }
    };

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        runSearch(0);
    };

    const loadKptlDetail = async (baseCode: string) => {
        setLoading(true);
        try {
            const res = await fetch('/rilt/kodemedis/referensi/kptl-detail', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ base_code: baseCode }),
            });
            const data = await res.json();
            if (data.ok && data.detail) {
                setKptlDetail(data.detail);
            } else {
                setErrorMsg(data.message ?? 'Detail KPTL tidak ditemukan.');
            }
        } finally {
            setLoading(false);
        }
    };

    return (
        <AppLayout
            title="Referensi Kode Medis"
            subtitle="Pencarian SNOMED CT, ICD-10/9-CM, LOINC, KFA, dan KPTL"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Kode Medis' },
                { label: 'Referensi' },
            ]}
        >
            <Head title="Referensi Kode Medis" />

            <PageCard
                title="Referensi Kode Medis"
                subtitle={
                    quota.quota !== null
                        ? `Kuota Pencarian ICD: ${quota.used ?? 0} / ${quota.quota}`
                        : 'Pilih tab terminologi lalu masukkan kata kunci'
                }
            >
                <div className="mb-4 flex flex-wrap gap-2 border-b border-slate-200 pb-3 dark:border-slate-700">
                    {(['snomed', 'icd', 'loinc', 'kfa', 'kptl'] as TabKey[]).map((item) => (
                        <button
                            key={item}
                            type="button"
                            onClick={() => switchTab(item)}
                            className={`rounded-lg px-3 py-1.5 text-xs font-semibold uppercase transition ${
                                tab === item
                                    ? 'bg-teal-600 text-white shadow-xs'
                                    : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'
                            }`}
                        >
                            {item}
                        </button>
                    ))}
                </div>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <form
                    onSubmit={handleSubmit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 lg:col-span-2">
                        Kata Kunci / Kode
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={query}
                            placeholder={`Cari kode atau nama ${tab.toUpperCase()}...`}
                            onChange={(e) => setQuery(e.target.value)}
                        />
                    </label>

                    {tab === 'snomed' && (
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Semantic Tag / Domain
                            <select
                                className={`${riltInputClass} mt-1`}
                                value={snomedTag}
                                onChange={(e) => setSnomedTag(e.target.value)}
                            >
                                <option value="">Semua Tag</option>
                                {snomedTags.map((tag) => (
                                    <option key={tag} value={tag}>
                                        {tag}
                                    </option>
                                ))}
                            </select>
                        </label>
                    )}

                    {tab === 'icd' && (
                        <>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Mode &amp; Sistem ICD
                                <div className="mt-1 flex gap-2">
                                    <select
                                        className={riltInputClass}
                                        value={icdMode}
                                        onChange={(e) => setIcdMode(e.target.value as 'catalog' | 'semantic')}
                                    >
                                        <option value="catalog">Catalog</option>
                                        <option value="semantic">Semantic</option>
                                    </select>
                                    <select
                                        className={riltInputClass}
                                        value={icdSystem}
                                        onChange={(e) => setIcdSystem(e.target.value)}
                                    >
                                        <option value="ICD_10_2010_IM">ICD-10</option>
                                        <option value="ICD_9CM_2010_IM">ICD-9-CM</option>
                                        <option value="ICD_O_MORFOLOGY">ICD-O</option>
                                        <option value="">Semua</option>
                                    </select>
                                </div>
                            </label>
                            {icdMode === 'catalog' && (
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Cari Berdasarkan
                                    <select
                                        className={`${riltInputClass} mt-1`}
                                        value={icdSearchField}
                                        onChange={(e) => setIcdSearchField(e.target.value)}
                                    >
                                        <option value="description">Deskripsi</option>
                                        <option value="code">Kode</option>
                                    </select>
                                </label>
                            )}
                        </>
                    )}

                    <div className="flex items-end gap-2">
                        <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                            {loading ? 'Mencari…' : 'Cari'}
                        </button>
                    </div>
                </form>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[640px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Deskripsi / Nama</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Info Tambahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            {results.map((row, idx) => {
                                const code = String(
                                    row.concept_id ?? row.code ?? row.loinc_num ?? row.kfa_code ?? row.base_code ?? '-',
                                );
                                const title = String(
                                    row.term ??
                                        row.description ??
                                        row.long_common_name ??
                                        row.display_name ??
                                        row.name ??
                                        '-',
                                );
                                const meta = String(
                                    row.semantic_tag ??
                                        row.system ??
                                        row.class ??
                                        row.dosage_form_name ??
                                        row.allowed_modifiers_text ??
                                        '-',
                                );

                                return (
                                    <tr key={`${code}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                            {code}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                            {title}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 text-slate-500 dark:border-slate-800">
                                            <div className="flex items-center justify-between gap-2">
                                                <span>{meta}</span>
                                                {tab === 'kptl' && code !== '-' && (
                                                    <button
                                                        type="button"
                                                        onClick={() => loadKptlDetail(code)}
                                                        className={riltButtonSecondaryClass}
                                                    >
                                                        Detail
                                                    </button>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                );
                            })}
                            {results.length === 0 && (
                                <tr>
                                    <td colSpan={3} className="p-8 text-center text-slate-500">
                                        Belum ada hasil pencarian.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {results.length > 0 && (
                    <div className="mt-3 flex items-center justify-between text-xs text-slate-500">
                        <span>Total: {total.toLocaleString('id-ID')}</span>
                        <div className="flex gap-2">
                            <button
                                type="button"
                                disabled={loading || page <= 0}
                                onClick={() => runSearch(Math.max(0, page - 1))}
                                className={riltButtonSecondaryClass}
                            >
                                Sebelumnya
                            </button>
                            <button
                                type="button"
                                disabled={loading || results.length < size}
                                onClick={() => runSearch(page + 1)}
                                className={riltButtonSecondaryClass}
                            >
                                Berikutnya
                            </button>
                        </div>
                    </div>
                )}
            </PageCard>

            {kptlDetail && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
                    <div className="max-h-[85vh] w-full max-w-2xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                            <h3 className="text-sm font-bold text-slate-800 dark:text-slate-100">Detail KPTL</h3>
                            <button
                                type="button"
                                onClick={() => setKptlDetail(null)}
                                className={riltButtonSecondaryClass}
                            >
                                Tutup
                            </button>
                        </div>
                        <div className="max-h-[70vh] overflow-auto p-4">
                            <pre className="whitespace-pre-wrap break-words rounded-lg bg-slate-50 p-3 font-mono text-xs text-slate-800 dark:bg-slate-950 dark:text-slate-200">
                                {JSON.stringify(kptlDetail, null, 2)}
                            </pre>
                        </div>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
