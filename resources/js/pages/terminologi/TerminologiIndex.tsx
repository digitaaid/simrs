import { Head } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type TerminologiType = 'snomed' | 'kfa' | 'loinc' | 'kptl';

type Props = {
    baseUrl: string;
    supportedTypes: TerminologiType[];
};

const TAB_LABELS: Record<TerminologiType, { title: string; subtitle: string; placeholder: string }> = {
    snomed: {
        title: 'SNOMED CT',
        subtitle: 'Pencarian konsep klinis SNOMED CT (Client API -> Server Siramah)',
        placeholder: 'Contoh: fever, diabetes, hypertension, 386661006...',
    },
    kfa: {
        title: 'KFA (Kamus Farmasi & Alkes)',
        subtitle: 'Referensi obat, zat aktif, dan alat kesehatan SatuSehat',
        placeholder: 'Contoh: paracetamol, amoxicillin, 93001019...',
    },
    loinc: {
        title: 'LOINC',
        subtitle: 'Kode observasi laboratorium & pemeriksaan klinis',
        placeholder: 'Contoh: hemoglobin, glucose, 718-7...',
    },
    kptl: {
        title: 'KPTL',
        subtitle: 'Kode Prosedur & Tindakan Layanan Kesehatan',
        placeholder: 'Contoh: konsultasi, USG, jahit luka...',
    },
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

function extractItemCode(item: Record<string, unknown>): string {
    for (const key of ['code', 'conceptId', 'kfa_code', 'loinc_num', 'kode', 'id']) {
        const val = item[key];
        if (typeof val === 'string' && val.trim() !== '') return val;
        if (typeof val === 'number') return String(val);
    }
    return '-';
}

function extractItemName(item: Record<string, unknown>): string {
    for (const key of ['display', 'fsn', 'pt', 'name', 'nama', 'long_common_name', 'component', 'deskripsi', 'description']) {
        const val = item[key];
        if (typeof val === 'string' && val.trim() !== '') return val;
    }
    return JSON.stringify(item).slice(0, 120);
}

export default function TerminologiIndex({ baseUrl, supportedTypes }: Props) {
    const [activeTab, setActiveTab] = useState<TerminologiType>('snomed');
    const [query, setQuery] = useState('');
    const [source, setSource] = useState('all');
    const [domain, setDomain] = useState('all');
    const [productType, setProductType] = useState('farmasi');
    const [scope, setScope] = useState('observation');
    const [mode, setMode] = useState('code');
    const [limit, setLimit] = useState(25);
    const [offset, setOffset] = useState(0);
    const [page, setPage] = useState(1);

    const [results, setResults] = useState<Record<string, unknown>[]>([]);
    const [total, setTotal] = useState(0);
    const [searched, setSearched] = useState(false);
    const [loading, setLoading] = useState(false);
    const [testingConn, setTestingConn] = useState(false);
    const [statusMsg, setStatusMsg] = useState<{ type: 'success' | 'error' | 'info'; text: string } | null>(null);

    const [lookupCodeInput, setLookupCodeInput] = useState('');
    const [detailModal, setDetailModal] = useState<{
        type: string;
        code: string;
        detail: Record<string, unknown>;
    } | null>(null);

    const switchTab = (tab: TerminologiType) => {
        setActiveTab(tab);
        setResults([]);
        setTotal(0);
        setSearched(false);
        setOffset(0);
        setPage(1);
        setStatusMsg(null);
    };

    const testConnection = async () => {
        setTestingConn(true);
        setStatusMsg(null);
        try {
            const res = await fetch('/rilt/terminologi/test-koneksi', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({}),
            });
            const data = await res.json();
            setStatusMsg({
                type: data.ok ? 'success' : 'error',
                text: data.message ?? 'Selesai.',
            });
        } catch {
            setStatusMsg({ type: 'error', text: 'Gagal menghubungi server terminologi.' });
        } finally {
            setTestingConn(false);
        }
    };

    const runSearch = async (nextOffset = 0, nextPage = 1) => {
        const trimmed = query.trim();
        if (trimmed.length < 2) {
            setStatusMsg({ type: 'error', text: 'Kata kunci pencarian minimal 2 karakter.' });
            return;
        }

        setLoading(true);
        setStatusMsg(null);
        setSearched(true);
        setOffset(nextOffset);
        setPage(nextPage);

        const payload: Record<string, unknown> = {
            type: activeTab,
            q: trimmed,
            source,
        };

        if (activeTab === 'snomed') {
            payload.domain = domain;
            payload.count = limit;
            payload.offset = nextOffset;
        } else if (activeTab === 'kfa') {
            payload.product_type = productType;
            payload.page = nextPage;
            payload.size = limit;
        } else if (activeTab === 'loinc') {
            payload.scope = scope;
            payload.count = limit;
            payload.offset = nextOffset;
        } else if (activeTab === 'kptl') {
            payload.mode = mode;
            payload.limit = limit;
            payload.offset = nextOffset;
        }

        try {
            const res = await fetch('/rilt/terminologi/search', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            setResults(Array.isArray(data.items) ? data.items : []);
            setTotal(Number(data.total ?? 0));
            setStatusMsg({
                type: data.ok ? (data.items?.length ? 'success' : 'info') : 'error',
                text: data.message ?? 'Pencarian selesai.',
            });
        } catch {
            setResults([]);
            setTotal(0);
            setStatusMsg({ type: 'error', text: 'Terjadi kesalahan saat mencari terminologi.' });
        } finally {
            setLoading(false);
        }
    };

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        runSearch(0, 1);
    };

    const handleLookup = async (code: string) => {
        const trimmed = code.trim();
        if (!trimmed) {
            setStatusMsg({ type: 'error', text: 'Masukkan kode yang ingin di-lookup terlebih dahulu.' });
            return;
        }
        setLoading(true);
        try {
            const res = await fetch('/rilt/terminologi/lookup', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ type: activeTab, code: trimmed, source }),
            });
            const data = await res.json();
            if (!data.ok || !data.detail) {
                setStatusMsg({ type: 'error', text: data.message ?? 'Detail kode tidak ditemukan.' });
                return;
            }
            setDetailModal({
                type: data.type ?? activeTab.toUpperCase(),
                code: data.code ?? trimmed,
                detail: data.detail,
            });
        } catch {
            setStatusMsg({ type: 'error', text: 'Gagal mengambil detail kode terminologi.' });
        } finally {
            setLoading(false);
        }
    };

    return (
        <AppLayout
            title="Terminologi Klinis"
            subtitle={`Client API Terminologi (Server: ${baseUrl})`}
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Terminologi' }]}
        >
            <Head title="Terminologi Klinis" />

            <PageCard
                title={TAB_LABELS[activeTab].title}
                subtitle={TAB_LABELS[activeTab].subtitle}
                actions={
                    <button
                        type="button"
                        disabled={testingConn}
                        onClick={testConnection}
                        className={riltButtonSecondaryClass}
                    >
                        {testingConn ? 'Menguji Koneksi…' : 'Tes Koneksi Server'}
                    </button>
                }
            >
                <div className="mb-4 flex flex-wrap gap-2 border-b border-slate-200 pb-3 dark:border-slate-700">
                    {supportedTypes.map((tab) => (
                        <button
                            key={tab}
                            type="button"
                            onClick={() => switchTab(tab)}
                            className={`rounded-lg px-3 py-1.5 text-xs font-semibold uppercase transition ${
                                activeTab === tab
                                    ? 'bg-teal-600 text-white shadow-xs'
                                    : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'
                            }`}
                        >
                            {tab}
                        </button>
                    ))}
                </div>

                {statusMsg && (
                    <div
                        className={`mb-4 rounded-lg border px-3 py-2 text-xs ${
                            statusMsg.type === 'success'
                                ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                                : statusMsg.type === 'error'
                                  ? 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200'
                                  : 'border-sky-200 bg-sky-50 text-sky-800 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-200'
                        }`}
                    >
                        {statusMsg.text}
                    </div>
                )}

                <form
                    onSubmit={handleSubmit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-5"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 lg:col-span-2">
                        Kata Kunci / Kode
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={query}
                            placeholder={TAB_LABELS[activeTab].placeholder}
                            onChange={(e) => setQuery(e.target.value)}
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Sumber Data
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={source}
                            onChange={(e) => setSource(e.target.value)}
                        >
                            <option value="all">Semua (All)</option>
                            <option value="local">Lokal Server (Siramah)</option>
                            <option value="satusehat">SatuSehat</option>
                        </select>
                    </label>

                    {activeTab === 'snomed' && (
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Domain
                            <select
                                className={`${riltInputClass} mt-1`}
                                value={domain}
                                onChange={(e) => setDomain(e.target.value)}
                            >
                                <option value="all">Semua Domain</option>
                                <option value="condition">Condition / Diagnosis</option>
                                <option value="procedure">Procedure</option>
                                <option value="observation">Observation</option>
                                <option value="substance">Substance</option>
                            </select>
                        </label>
                    )}

                    {activeTab === 'kfa' && (
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Tipe Produk
                            <select
                                className={`${riltInputClass} mt-1`}
                                value={productType}
                                onChange={(e) => setProductType(e.target.value)}
                            >
                                <option value="farmasi">Farmasi</option>
                                <option value="alkes">Alkes</option>
                            </select>
                        </label>
                    )}

                    {activeTab === 'loinc' && (
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Scope
                            <select
                                className={`${riltInputClass} mt-1`}
                                value={scope}
                                onChange={(e) => setScope(e.target.value)}
                            >
                                <option value="observation">Observation</option>
                                <option value="panel">Panel</option>
                                <option value="all">All</option>
                            </select>
                        </label>
                    )}

                    {activeTab === 'kptl' && (
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Mode
                            <select
                                className={`${riltInputClass} mt-1`}
                                value={mode}
                                onChange={(e) => setMode(e.target.value)}
                            >
                                <option value="code">Code</option>
                                <option value="text">Text</option>
                            </select>
                        </label>
                    )}

                    <div className="flex items-end gap-2">
                        <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                            {loading ? 'Mencari…' : 'Cari'}
                        </button>
                        <select
                            className={`${riltInputClass} w-20`}
                            value={limit}
                            onChange={(e) => setLimit(Number(e.target.value))}
                            title="Jumlah data per halaman"
                        >
                            {[10, 25, 50].map((n) => (
                                <option key={n} value={n}>
                                    {n}
                                </option>
                            ))}
                        </select>
                    </div>
                </form>

                <div className="mb-4 flex flex-wrap items-center gap-2">
                    <input
                        className={`${riltInputClass} max-w-xs`}
                        value={lookupCodeInput}
                        placeholder={`Lookup langsung kode ${activeTab.toUpperCase()}...`}
                        onChange={(e) => setLookupCodeInput(e.target.value)}
                    />
                    <button
                        type="button"
                        disabled={loading}
                        onClick={() => handleLookup(lookupCodeInput)}
                        className={riltButtonSecondaryClass}
                    >
                        Lookup Kode
                    </button>
                </div>

                {searched && (
                    <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                        <table className="w-full min-w-[640px] text-left text-xs">
                            <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <tr>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Istilah / Deskripsi</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber / Sistem</th>
                                    <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {results.map((item, idx) => {
                                    const code = extractItemCode(item);
                                    const name = extractItemName(item);
                                    const sys = String(item.system ?? item.source ?? activeTab.toUpperCase());
                                    return (
                                        <tr key={`${code}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                            <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                                {code}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                                {name}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 text-slate-500 dark:border-slate-800">
                                                {sys}
                                            </td>
                                            <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                                {code !== '-' && (
                                                    <button
                                                        type="button"
                                                        onClick={() => handleLookup(code)}
                                                        className={riltButtonSecondaryClass}
                                                    >
                                                        Detail
                                                    </button>
                                                )}
                                            </td>
                                        </tr>
                                    );
                                })}
                                {results.length === 0 && (
                                    <tr>
                                        <td colSpan={4} className="p-8 text-center text-slate-500">
                                            Tidak ada hasil ditemukan.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                )}

                {searched && results.length > 0 && (
                    <div className="mt-3 flex items-center justify-between text-xs text-slate-500">
                        <span>Total perkiraan: {total.toLocaleString('id-ID')}</span>
                        <div className="flex gap-2">
                            <button
                                type="button"
                                disabled={loading || (activeTab === 'kfa' ? page <= 1 : offset <= 0)}
                                onClick={() =>
                                    activeTab === 'kfa'
                                        ? runSearch(0, Math.max(1, page - 1))
                                        : runSearch(Math.max(0, offset - limit), 1)
                                }
                                className={riltButtonSecondaryClass}
                            >
                                Sebelumnya
                            </button>
                            <button
                                type="button"
                                disabled={loading || results.length < limit}
                                onClick={() =>
                                    activeTab === 'kfa'
                                        ? runSearch(0, page + 1)
                                        : runSearch(offset + limit, 1)
                                }
                                className={riltButtonSecondaryClass}
                            >
                                Berikutnya
                            </button>
                        </div>
                    </div>
                )}
            </PageCard>

            {detailModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
                    <div className="max-h-[85vh] w-full max-w-2xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                            <div>
                                <h3 className="text-sm font-bold text-slate-800 dark:text-slate-100">
                                    Detail {detailModal.type}: {detailModal.code}
                                </h3>
                            </div>
                            <button
                                type="button"
                                onClick={() => setDetailModal(null)}
                                className={riltButtonSecondaryClass}
                            >
                                Tutup
                            </button>
                        </div>
                        <div className="max-h-[70vh] overflow-auto p-4">
                            <pre className="whitespace-pre-wrap break-words rounded-lg bg-slate-50 p-3 font-mono text-xs text-slate-800 dark:bg-slate-950 dark:text-slate-200">
                                {JSON.stringify(detailModal.detail, null, 2)}
                            </pre>
                        </div>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
