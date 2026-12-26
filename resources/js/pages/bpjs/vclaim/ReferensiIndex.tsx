import { Head } from '@inertiajs/react';
import { FormEvent, useCallback, useEffect, useRef, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type RefType =
    | 'diagnosa'
    | 'poliklinik'
    | 'faskes'
    | 'dokter'
    | 'provinsi'
    | 'kabupaten'
    | 'kecamatan'
    | 'diagnosaprb'
    | 'obatprb'
    | 'procedure'
    | 'kelasrawat'
    | 'dokter_lpk'
    | 'spesialistik'
    | 'ruangrawat'
    | 'carakeluar'
    | 'pascapulang';

type RefGroup = 'Umum' | 'PRB' | 'Khusus LPK';

type Props = {
    today: string;
};

type RefTab = {
    key: RefType;
    label: string;
    group: RefGroup;
    placeholder: string;
    minAutoSearchLength?: number;
    autoLoad?: boolean;
};

const REF_TABS: RefTab[] = [
    { key: 'diagnosa', label: 'Diagnosa ICD-10', group: 'Umum', placeholder: 'Kode/nama diagnosa (min 3 huruf)...', minAutoSearchLength: 3 },
    { key: 'poliklinik', label: 'Poliklinik', group: 'Umum', placeholder: 'Kode/nama poli (min 3 huruf)...', minAutoSearchLength: 3 },
    { key: 'faskes', label: 'Faskes', group: 'Umum', placeholder: 'Nama/kode faskes (min 3 huruf)...', minAutoSearchLength: 3 },
    { key: 'dokter', label: 'Dokter DPJP', group: 'Umum', placeholder: 'Kode spesialis (mis. INT, ANA)...', minAutoSearchLength: 2 },
    { key: 'provinsi', label: 'Provinsi', group: 'Umum', placeholder: 'Otomatis memuat semua provinsi', autoLoad: true },
    { key: 'kabupaten', label: 'Kabupaten', group: 'Umum', placeholder: 'Kode provinsi (mis. 32)...', minAutoSearchLength: 2 },
    { key: 'kecamatan', label: 'Kecamatan', group: 'Umum', placeholder: 'Kode kabupaten...', minAutoSearchLength: 2 },
    { key: 'diagnosaprb', label: 'Diagnosa PRB', group: 'PRB', placeholder: 'Otomatis memuat diagnosa PRB (01–09)', autoLoad: true },
    { key: 'obatprb', label: 'Obat PRB', group: 'PRB', placeholder: 'Nama obat generik PRB (min 3 huruf)...', minAutoSearchLength: 3 },
    { key: 'procedure', label: 'Prosedur ICD-9', group: 'Khusus LPK', placeholder: 'Kode/nama prosedur (min 3 huruf)...', minAutoSearchLength: 3 },
    { key: 'kelasrawat', label: 'Kelas Rawat', group: 'Khusus LPK', placeholder: 'Otomatis memuat kelas rawat', autoLoad: true },
    { key: 'dokter_lpk', label: 'Dokter LPK', group: 'Khusus LPK', placeholder: 'Nama dokter (min 3 huruf)...', minAutoSearchLength: 3 },
    { key: 'spesialistik', label: 'Spesialistik', group: 'Khusus LPK', placeholder: 'Otomatis memuat spesialistik', autoLoad: true },
    { key: 'ruangrawat', label: 'Ruang Rawat', group: 'Khusus LPK', placeholder: 'Otomatis memuat ruang rawat', autoLoad: true },
    { key: 'carakeluar', label: 'Cara Keluar', group: 'Khusus LPK', placeholder: 'Otomatis memuat cara keluar', autoLoad: true },
    { key: 'pascapulang', label: 'Pasca Pulang', group: 'Khusus LPK', placeholder: 'Otomatis memuat pasca pulang', autoLoad: true },
];

const REF_GROUPS: RefGroup[] = ['Umum', 'PRB', 'Khusus LPK'];

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function ReferensiIndex({ today }: Props) {
    const [type, setType] = useState<RefType>('diagnosa');
    const [q, setQ] = useState('');
    const [jenisfaskes, setJenisfaskes] = useState('2');
    const [jenispelayanan, setJenispelayanan] = useState('2');
    const [tanggal, setTanggal] = useState(today);
    const [items, setItems] = useState<Record<string, unknown>[]>([]);
    const [loading, setLoading] = useState(false);
    const [msg, setMsg] = useState<string | null>(null);
    const abortControllerRef = useRef<AbortController | null>(null);
    const debounceRef = useRef<ReturnType<typeof setTimeout> | null>(null);

    const performSearch = useCallback(
        async (searchType: RefType, keyword: string) => {
            abortControllerRef.current?.abort();
            const controller = new AbortController();
            abortControllerRef.current = controller;

            setLoading(true);
            setMsg(null);
            try {
                const res = await fetch('/bpjs/vclaim/referensi/search', {
                    method: 'POST',
                    headers: csrfHeaders(),
                    signal: controller.signal,
                    body: JSON.stringify({
                        type: searchType,
                        q: keyword,
                        extra: { jenisfaskes, jenispelayanan, tanggal },
                    }),
                });
                const data = await res.json();
                if (controller.signal.aborted) {
                    return;
                }
                setItems(Array.isArray(data.items) ? data.items : []);
                if (!data.ok) {
                    setMsg(data.message ?? 'Referensi tidak ditemukan.');
                }
            } catch (err) {
                if (err instanceof DOMException && err.name === 'AbortError') {
                    return;
                }
                setMsg('Gagal menghubungi server VClaim.');
            } finally {
                if (!controller.signal.aborted) {
                    setLoading(false);
                }
            }
        },
        [jenisfaskes, jenispelayanan, tanggal],
    );

    const currentTab = REF_TABS.find((t) => t.key === type)!;

    useEffect(() => {
        if (debounceRef.current) {
            clearTimeout(debounceRef.current);
        }

        if (currentTab.autoLoad) {
            void performSearch(type, '');
            return;
        }

        const trimmed = q.trim();
        if (trimmed.length === 0) {
            abortControllerRef.current?.abort();
            setItems([]);
            setMsg(null);
            setLoading(false);
            return;
        }

        const minLen = currentTab.minAutoSearchLength ?? 3;
        if (trimmed.length < minLen) {
            return;
        }

        debounceRef.current = setTimeout(() => {
            void performSearch(type, trimmed);
        }, 450);

        return () => {
            if (debounceRef.current) {
                clearTimeout(debounceRef.current);
            }
        };
    }, [q, type, currentTab.minAutoSearchLength, currentTab.autoLoad, performSearch]);

    useEffect(() => {
        return () => {
            if (debounceRef.current) {
                clearTimeout(debounceRef.current);
            }
            abortControllerRef.current?.abort();
        };
    }, []);

    const search = (e: FormEvent) => {
        e.preventDefault();
        if (debounceRef.current) {
            clearTimeout(debounceRef.current);
        }
        void performSearch(type, q.trim());
    };

    return (
        <AppLayout
            title="Referensi VClaim BPJS"
            subtitle="Pencarian kode referensi Umum, PRB, dan Khusus LPK sesuai spesifikasi VClaim 2.0"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Referensi' },
            ]}
        >
            <Head title="Referensi VClaim BPJS" />

            <PageCard title="Referensi VClaim BPJS" subtitle="Pilih kategori referensi lalu cari">
                <div className="mb-4 space-y-2 border-b border-slate-200 pb-3 dark:border-slate-700">
                    {REF_GROUPS.map((group) => (
                        <div key={group} className="flex flex-wrap items-center gap-2">
                            <span className="w-24 shrink-0 text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                {group}
                            </span>
                            {REF_TABS.filter((tab) => tab.group === group).map((tab) => (
                                <button
                                    key={tab.key}
                                    type="button"
                                    onClick={() => {
                                        if (debounceRef.current) {
                                            clearTimeout(debounceRef.current);
                                        }
                                        abortControllerRef.current?.abort();
                                        setLoading(false);
                                        setQ('');
                                        setType(tab.key);
                                        setItems([]);
                                        setMsg(null);
                                    }}
                                    className={`rounded-lg px-3 py-1.5 text-xs font-semibold transition ${
                                        type === tab.key
                                            ? 'bg-teal-600 text-white'
                                            : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'
                                    }`}
                                >
                                    {tab.label}
                                </button>
                            ))}
                        </div>
                    ))}
                </div>

                <form
                    onSubmit={search}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 lg:col-span-2">
                        Kata Kunci / Kode
                        <input
                            className={`${riltInputClass} mt-1 disabled:cursor-not-allowed disabled:opacity-60`}
                            value={q}
                            placeholder={currentTab.placeholder}
                            onChange={(e) => setQ(e.target.value)}
                            disabled={Boolean(currentTab.autoLoad)}
                            required={!currentTab.autoLoad}
                        />
                    </label>

                    {type === 'faskes' && (
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Jenis Faskes
                            <select
                                className={`${riltInputClass} mt-1`}
                                value={jenisfaskes}
                                onChange={(e) => setJenisfaskes(e.target.value)}
                            >
                                <option value="1">Faskes 1 / FKTP</option>
                                <option value="2">Faskes 2 / RS</option>
                            </select>
                        </label>
                    )}

                    {type === 'dokter' && (
                        <>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Pelayanan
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
                                Tanggal
                                <input
                                    type="date"
                                    className={`${riltInputClass} mt-1`}
                                    value={tanggal}
                                    onChange={(e) => setTanggal(e.target.value)}
                                />
                            </label>
                        </>
                    )}

                    <div className="flex items-end">
                        <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                            {loading ? 'Mencari…' : 'Cari Referensi'}
                        </button>
                    </div>
                </form>

                {msg && (
                    <div className="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200">
                        {msg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[480px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama / Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.map((item, idx) => (
                                <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{idx + 1}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {String(item.kode ?? '-')}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {String(item.nama ?? '-')}
                                    </td>
                                </tr>
                            ))}
                            {items.length === 0 && (
                                <tr>
                                    <td colSpan={3} className="p-8 text-center text-slate-500">
                                        Belum ada hasil referensi.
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
