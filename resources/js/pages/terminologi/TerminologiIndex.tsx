import { Head } from '@inertiajs/react';
import { FormEvent, useEffect, useRef, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type TerminologiType = 'snomed' | 'kfa' | 'loinc' | 'kptl' | 'icd10' | 'icd9';

type Props = {
    initialType: TerminologiType;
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
    icd10: {
        title: 'ICD-10',
        subtitle: 'Referensi Diagnosa ICD-10 via VClaim BPJS (ref_diagnosa)',
        placeholder: 'Contoh: A09, fever, hypertension...',
    },
    icd9: {
        title: 'ICD-9',
        subtitle: 'Referensi Prosedur & Tindakan ICD-9-CM via VClaim BPJS (ref_procedure)',
        placeholder: 'Contoh: 99.04, appendectomy, transfusion...',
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

function extractItemNameId(item: Record<string, unknown>): string | null {
    for (const key of ['display_id', 'term_id', 'nama_id', 'indonesian', 'deskripsi_id', 'description_id']) {
        const val = item[key];
        if (typeof val === 'string' && val.trim() !== '') return val;
    }
    return null;
}

function extractItemDomain(item: Record<string, unknown>): string | null {
    for (const key of ['domain', 'semantic_tag', 'category', 'kategori']) {
        const val = item[key];
        if (typeof val === 'string' && val.trim() !== '') return val;
    }
    return null;
}

function strVal(val: unknown): string | null {
    if (typeof val === 'string' && val.trim() !== '') return val.trim();
    if (typeof val === 'number') return String(val);
    return null;
}

export default function TerminologiIndex({ initialType, baseUrl }: Props) {
    const activeTab: TerminologiType = initialType;
    const isVclaimTab = activeTab === 'icd10' || activeTab === 'icd9';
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

    const debounceTimerRef = useRef<ReturnType<typeof setTimeout> | null>(null);
    const searchAbortRef = useRef<AbortController | null>(null);

    const testConnection = async () => {
        setTestingConn(true);
        setStatusMsg(null);
        try {
            const res = await fetch('/terminologi/test-koneksi', {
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
        } else {
            payload.count = limit;
            payload.offset = nextOffset;
        }

        searchAbortRef.current?.abort();
        const controller = new AbortController();
        searchAbortRef.current = controller;

        try {
            const res = await fetch('/terminologi/search', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify(payload),
                signal: controller.signal,
            });
            const data = await res.json();
            if (controller.signal.aborted) return;
            setResults(Array.isArray(data.items) ? data.items : []);
            setTotal(Number(data.total ?? 0));
            setStatusMsg({
                type: data.ok ? (data.items?.length ? 'success' : 'info') : 'error',
                text: data.message ?? 'Pencarian selesai.',
            });
        } catch (err) {
            if (err instanceof DOMException && err.name === 'AbortError') {
                return;
            }
            setResults([]);
            setTotal(0);
            setStatusMsg({ type: 'error', text: 'Terjadi kesalahan saat mencari terminologi.' });
        } finally {
            if (searchAbortRef.current === controller) {
                setLoading(false);
            }
        }
    };

    useEffect(() => {
        if (debounceTimerRef.current) {
            clearTimeout(debounceTimerRef.current);
            debounceTimerRef.current = null;
        }

        if (query.trim().length < 2) {
            return;
        }

        debounceTimerRef.current = setTimeout(() => {
            debounceTimerRef.current = null;
            void runSearch(0, 1);
        }, 450);

        return () => {
            if (debounceTimerRef.current) {
                clearTimeout(debounceTimerRef.current);
                debounceTimerRef.current = null;
            }
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [query, source, domain, productType, scope, mode, limit]);

    useEffect(() => {
        return () => {
            searchAbortRef.current?.abort();
        };
    }, []);

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        if (debounceTimerRef.current) {
            clearTimeout(debounceTimerRef.current);
            debounceTimerRef.current = null;
        }
        void runSearch(0, 1);
    };

    const handleLookup = async (code: string) => {
        const trimmed = code.trim();
        if (!trimmed) {
            setStatusMsg({ type: 'error', text: 'Masukkan kode yang ingin di-lookup terlebih dahulu.' });
            return;
        }
        setLoading(true);
        try {
            const res = await fetch('/terminologi/lookup', {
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
            title={`Terminologi ${TAB_LABELS[activeTab].title}`}
            subtitle={isVclaimTab ? 'Referensi VClaim BPJS' : `Client API Terminologi (Server: ${baseUrl})`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Terminologi' },
                { label: TAB_LABELS[activeTab].title },
            ]}
        >
            <Head title={`Terminologi ${TAB_LABELS[activeTab].title}`} />

            <PageCard
                title={TAB_LABELS[activeTab].title}
                subtitle={TAB_LABELS[activeTab].subtitle}
                actions={
                    !isVclaimTab ? (
                        <button
                            type="button"
                            disabled={testingConn}
                            onClick={testConnection}
                            className={riltButtonSecondaryClass}
                        >
                            {testingConn ? 'Menguji Koneksi…' : 'Tes Koneksi Server'}
                        </button>
                    ) : undefined
                }
            >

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

                    {!isVclaimTab && (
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
                    )}

                    {activeTab === 'snomed' && (
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Domain
                            <select
                                className={`${riltInputClass} mt-1`}
                                value={domain}
                                onChange={(e) => setDomain(e.target.value)}
                            >
                                <option value="all">Semua Domain</option>
                                <option value="disorder">Disorder</option>
                                <option value="finding">Finding</option>
                                <option value="procedure">Procedure</option>
                                <option value="situation">Situation</option>
                                <option value="observable entity">Observable Entity</option>
                                <option value="body structure">Body Structure</option>
                                <option value="substance">Substance</option>
                                <option value="product">Product</option>
                                <option value="organism">Organism</option>
                                <option value="physical object">Physical Object</option>
                                <option value="environment">Environment</option>
                                <option value="qualifier value">Qualifier Value</option>
                                <option value="morphologic abnormality">Morphologic Abnormality</option>
                                <option value="regime/therapy">Regime / Therapy</option>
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
                        {!isVclaimTab && (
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
                        )}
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
                                {activeTab === 'kfa' ? (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode KFA</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Produk</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Bentuk Sediaan</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Zat Aktif</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tipe / Status</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                ) : activeTab === 'loinc' ? (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode LOINC</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Pemeriksaan</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Lokal</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kategori</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                ) : activeTab === 'kptl' ? (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode KPTL</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Tindakan / Layanan</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kategori Layanan</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                ) : isVclaimTab ? (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            {activeTab === 'icd10' ? 'Nama Diagnosa' : 'Nama Prosedur'}
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                ) : (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Istilah / Deskripsi</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Bahasa Indonesia</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Domain</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber / Sistem</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                )}
                            </thead>
                            <tbody>
                                {results.map((item, idx) => {
                                    const code = extractItemCode(item);
                                    const name = extractItemName(item);
                                    if (activeTab === 'kfa') {
                                        const namaLokal = strVal(item.nama_lokal);
                                        const manufacturer = strVal(item.manufacturer);
                                        const dosageName = strVal(item.dosage_form_name);
                                        const dosageCode = strVal(item.dosage_form_code);
                                        const activeIngredients = strVal(item.active_ingredients);
                                        const kfaType = strVal(item.product_type);
                                        const isActive = typeof item.is_active === 'boolean' ? item.is_active : null;
                                        const kfaSource = strVal(item.source) ?? strVal(item.system) ?? 'KFA';
                                        return (
                                            <tr key={`${code}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                                    {code}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                                    <div>{name}</div>
                                                    {(namaLokal || manufacturer) && (
                                                        <div className="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                                            {[namaLokal, manufacturer].filter(Boolean).join(' • ')}
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-slate-700 dark:border-slate-800 dark:text-slate-200">
                                                    {dosageName ? (
                                                        <span>
                                                            {dosageName}
                                                            {dosageCode && (
                                                                <span className="ml-1 font-mono text-[11px] text-slate-400">
                                                                    ({dosageCode})
                                                                </span>
                                                            )}
                                                        </span>
                                                    ) : activeTab === 'kptl' ? (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode KPTL</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Tindakan / Layanan</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kategori Layanan</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                ) : isVclaimTab ? (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            {activeTab === 'icd10' ? 'Nama Diagnosa' : 'Nama Prosedur'}
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                ) : (
                                                        <span className="text-slate-400">-</span>
                                                    )}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 text-slate-700 dark:border-slate-800 dark:text-slate-200">
                                                    {activeIngredients ?? <span className="text-slate-400">-</span>}
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    <div className="flex flex-wrap items-center gap-1">
                                                        {kfaType && (
                                                            <span className="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium capitalize text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                                {kfaType}
                                                            </span>
                                                        )}
                                                        {isActive !== null && (
                                                            <span
                                                                className={`rounded px-1.5 py-0.5 text-[11px] font-medium ${
                                                                    isActive
                                                                        ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                                                        : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'
                                                                }`}
                                                            >
                                                                {isActive ? 'Aktif' : 'Nonaktif'}
                                                            </span>
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-slate-500 dark:border-slate-800">
                                                    {kfaSource}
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
                                    }
                                    if (activeTab === 'loinc') {
                                        const namaLokal = strVal(item.nama_lokal);
                                        const fsn = strVal(item.fsn);
                                        const kategori = strVal(item.kategori_pemeriksaan) ?? strVal(item.category);
                                        const isActive = typeof item.is_active === 'boolean' ? item.is_active : null;
                                        const loincSource = strVal(item.source) ?? strVal(item.system) ?? 'LOINC';
                                        return (
                                            <tr key={`${code}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                                    {code}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                                    <div>{name}</div>
                                                    {fsn && fsn !== name && (
                                                        <div className="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                                            {fsn}
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 text-slate-700 dark:border-slate-800 dark:text-slate-200">
                                                    {namaLokal ?? <span className="text-slate-400">-</span>}
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                                    {kategori ?? <span className="text-slate-400">-</span>}
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    {isActive !== null ? (
                                                        <span
                                                            className={`rounded px-1.5 py-0.5 text-[11px] font-medium ${
                                                                isActive
                                                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                                                    : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'
                                                            }`}
                                                        >
                                                            {isActive ? 'Aktif' : 'Nonaktif'}
                                                        </span>
                                                    ) : activeTab === 'kptl' ? (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode KPTL</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Tindakan / Layanan</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kategori Layanan</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                ) : isVclaimTab ? (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            {activeTab === 'icd10' ? 'Nama Diagnosa' : 'Nama Prosedur'}
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                ) : (
                                                        <span className="text-slate-400">-</span>
                                                    )}
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-slate-500 dark:border-slate-800">
                                                    {loincSource}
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
                                    }
                                    if (activeTab === 'kptl') {
                                        const baseCode = strVal(item.base_code);
                                        const namaLokal = strVal(item.nama_lokal);
                                        const kategoriLayanan = strVal(item.kategori_layanan);
                                        const isActive = typeof item.is_active === 'boolean' ? item.is_active : null;
                                        const kptlSource = strVal(item.source) ?? strVal(item.system) ?? 'KPTL';
                                        return (
                                            <tr key={`${code}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                                    <div>{code}</div>
                                                    {baseCode && baseCode !== code && (
                                                        <div className="mt-0.5 text-[11px] font-normal text-slate-400">
                                                            Base: {baseCode}
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                                    <div>{name}</div>
                                                    {namaLokal && (
                                                        <div className="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                                            {namaLokal}
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                                    {kategoriLayanan ?? <span className="text-slate-400">-</span>}
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    {isActive !== null ? (
                                                        <span
                                                            className={`rounded px-1.5 py-0.5 text-[11px] font-medium ${
                                                                isActive
                                                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                                                    : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'
                                                            }`}
                                                        >
                                                            {isActive ? 'Aktif' : 'Nonaktif'}
                                                        </span>
                                                    ) : isVclaimTab ? (
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            {activeTab === 'icd10' ? 'Nama Diagnosa' : 'Nama Prosedur'}
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                    </tr>
                                ) : (
                                                        <span className="text-slate-400">-</span>
                                                    )}
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-slate-500 dark:border-slate-800">
                                                    {kptlSource}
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
                                    }
                                    if (isVclaimTab) {
                                        const vclaimSource = strVal(item.source) ?? 'VClaim BPJS';
                                        return (
                                            <tr key={`${code}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                                    {code}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                                    {name}
                                                </td>
                                                <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-slate-500 dark:border-slate-800">
                                                    {vclaimSource}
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
                                    }
                                    const nameId = extractItemNameId(item);
                                    const itemDomain = extractItemDomain(item);
                                    const sys = String(item.system ?? item.source ?? activeTab.toUpperCase());
                                    return (
                                        <tr key={`${code}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                            <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                                {code}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                                {name}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 text-slate-700 dark:border-slate-800 dark:text-slate-200">
                                                {nameId ?? <span className="text-slate-400">-</span>}
                                            </td>
                                            <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                                {itemDomain ?? <span className="text-slate-400">-</span>}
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
                                        <td colSpan={activeTab === 'kfa' || activeTab === 'loinc' ? 7 : isVclaimTab ? 4 : 6} className="p-8 text-center text-slate-500">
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
                        {!isVclaimTab && (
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
                        )}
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
                        <div className="max-h-[70vh] space-y-3 overflow-auto p-4">
                            {(extractItemNameId(detailModal.detail) || typeof detailModal.detail.display === 'string') && (
                                <div className="grid gap-2 rounded-lg border border-slate-200 bg-slate-50 p-3 text-xs dark:border-slate-800 dark:bg-slate-800/40 sm:grid-cols-2">
                                    <div>
                                        <span className="font-semibold text-slate-500 dark:text-slate-400">Istilah / Deskripsi:</span>
                                        <div className="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                                            {extractItemName(detailModal.detail)}
                                        </div>
                                    </div>
                                    <div>
                                        <span className="font-semibold text-slate-500 dark:text-slate-400">Bahasa Indonesia:</span>
                                        <div className="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                                            {extractItemNameId(detailModal.detail) ?? '-'}
                                        </div>
                                    </div>
                                </div>
                            )}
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
