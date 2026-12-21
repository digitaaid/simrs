import { Head } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type RefType = 'diagnosa' | 'procedure' | 'poliklinik' | 'faskes' | 'dokter' | 'provinsi' | 'kabupaten' | 'kecamatan';

type Props = {
    today: string;
};

const REF_TABS: { key: RefType; label: string; placeholder: string }[] = [
    { key: 'diagnosa', label: 'Diagnosa ICD-10', placeholder: 'Kode/nama diagnosa (min 3 huruf)...' },
    { key: 'procedure', label: 'Prosedur ICD-9', placeholder: 'Kode/nama prosedur (min 3 huruf)...' },
    { key: 'poliklinik', label: 'Poliklinik', placeholder: 'Kode/nama poli (min 3 huruf)...' },
    { key: 'faskes', label: 'Faskes', placeholder: 'Nama faskes (min 3 huruf)...' },
    { key: 'dokter', label: 'Dokter DPJP', placeholder: 'Kode spesialis (mis. INT, ANA)...' },
    { key: 'provinsi', label: 'Provinsi', placeholder: 'Langsung klik Cari untuk semua provinsi' },
    { key: 'kabupaten', label: 'Kabupaten', placeholder: 'Kode provinsi (mis. 32)...' },
    { key: 'kecamatan', label: 'Kecamatan', placeholder: 'Kode kabupaten...' },
];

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

    const search = async (e: FormEvent) => {
        e.preventDefault();
        setLoading(true);
        setMsg(null);
        try {
            const res = await fetch('/rilt/bpjs/vclaim/referensi/search', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({
                    type,
                    q,
                    extra: { jenisfaskes, jenispelayanan, tanggal },
                }),
            });
            const data = await res.json();
            setItems(Array.isArray(data.items) ? data.items : []);
            if (!data.ok) {
                setMsg(data.message ?? 'Referensi tidak ditemukan.');
            }
        } catch {
            setMsg('Gagal menghubungi server VClaim.');
        } finally {
            setLoading(false);
        }
    };

    const currentTab = REF_TABS.find((t) => t.key === type)!;

    return (
        <AppLayout
            title="Referensi VClaim BPJS"
            subtitle="Pencarian kode referensi Diagnosa, Prosedur, Poli, Faskes, DPJP, dan Wilayah"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Referensi' },
            ]}
        >
            <Head title="Referensi VClaim BPJS" />

            <PageCard title="Referensi VClaim BPJS" subtitle="Pilih kategori referensi lalu cari">
                <div className="mb-4 flex flex-wrap gap-2 border-b border-slate-200 pb-3 dark:border-slate-700">
                    {REF_TABS.map((tab) => (
                        <button
                            key={tab.key}
                            type="button"
                            onClick={() => {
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

                <form
                    onSubmit={search}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 lg:col-span-2">
                        Kata Kunci / Kode
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={q}
                            placeholder={currentTab.placeholder}
                            onChange={(e) => setQ(e.target.value)}
                            required={type !== 'provinsi'}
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
