import { FormEvent, useState } from 'react';
import { SearchIcon } from '@/components/layout/Icons';
import { Button } from '@/components/ui/Button';
import { DateInput } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { postJson } from './SepShared';

type Props = {
    defaultDate: string;
};

export function RujukanReferensiTab({ defaultDate }: Props) {
    // Spesialistik state
    const [ppkSpes, setPpkSpes] = useState('');
    const [tglSpes, setTglSpes] = useState(defaultDate);
    const [spesItems, setSpesItems] = useState<Record<string, unknown>[]>([]);
    const [spesLoading, setSpesLoading] = useState(false);
    const [spesError, setSpesError] = useState<string | null>(null);
    const [spesSearched, setSpesSearched] = useState(false);

    // Sarana state
    const [ppkSarana, setPpkSarana] = useState('');
    const [saranaItems, setSaranaItems] = useState<Record<string, unknown>[]>([]);
    const [saranaLoading, setSaranaLoading] = useState(false);
    const [saranaError, setSaranaError] = useState<string | null>(null);
    const [saranaSearched, setSaranaSearched] = useState(false);

    const searchSpesialistik = async (e: FormEvent) => {
        e.preventDefault();
        setSpesLoading(true);
        setSpesError(null);
        setSpesSearched(true);
        try {
            const { ok, data } = await postJson<{
                ok?: boolean;
                message?: string;
                items?: Record<string, unknown>[];
            }>('/bpjs/vclaim/rujukan/spesialistik', {
                ppkRujukan: ppkSpes.trim(),
                tglRujukan: tglSpes,
            });
            if (!ok || !data.ok) {
                setSpesItems([]);
                setSpesError(data.message ?? 'Gagal memuat daftar spesialistik rujukan.');
                return;
            }
            setSpesItems(data.items ?? []);
        } catch {
            setSpesItems([]);
            setSpesError('Terjadi kesalahan jaringan saat memuat spesialistik.');
        } finally {
            setSpesLoading(false);
        }
    };

    const searchSarana = async (e: FormEvent) => {
        e.preventDefault();
        setSaranaLoading(true);
        setSaranaError(null);
        setSaranaSearched(true);
        try {
            const { ok, data } = await postJson<{
                ok?: boolean;
                message?: string;
                items?: Record<string, unknown>[];
            }>('/bpjs/vclaim/rujukan/sarana', {
                ppkRujukan: ppkSarana.trim(),
            });
            if (!ok || !data.ok) {
                setSaranaItems([]);
                setSaranaError(data.message ?? 'Gagal memuat daftar sarana rujukan.');
                return;
            }
            setSaranaItems(data.items ?? []);
        } catch {
            setSaranaItems([]);
            setSaranaError('Terjadi kesalahan jaringan saat memuat sarana.');
        } finally {
            setSaranaLoading(false);
        }
    };

    return (
        <div className="grid gap-4 lg:grid-cols-2">
            {/* List Spesialistik Rujukan */}
            <div className="space-y-3 rounded-lg border border-slate-200 p-4 dark:border-slate-700">
                <div>
                    <h3 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                        List Spesialistik Rujukan
                    </h3>
                    <p className="text-[11px] text-slate-500">
                        GET /Rujukan/ListSpesialistik/PPKRujukan/{'{ppk}'}/TglRujukan/{'{tgl}'}
                    </p>
                </div>

                <form onSubmit={searchSpesialistik} className="grid gap-2 sm:grid-cols-3">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kode PPK Rujukan
                        <input
                            className={`${riltInputClass} mt-1 font-mono`}
                            value={ppkSpes}
                            onChange={(e) => setPpkSpes(e.target.value)}
                            placeholder="Mis. 0301R001"
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Rujukan
                        <DateInput
                            className="mt-1"
                            value={tglSpes}
                            onChange={setTglSpes}
                            required
                        />
                    </label>
                    <div className="flex items-end">
                        <Button type="submit" disabled={spesLoading} className="w-full justify-center">
                            <SearchIcon className="h-3.5 w-3.5" />
                            {spesLoading ? 'Mencari...' : 'Cek Spesialistik'}
                        </Button>
                    </div>
                </form>

                {spesError && (
                    <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {spesError}
                    </div>
                )}

                <div className="max-h-96 overflow-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full text-left text-xs">
                        <thead className="sticky top-0 bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                    Kode
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                    Nama Spesialis
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    Kapasitas
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    Jml Rujukan
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    %
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {spesItems.map((item, idx) => (
                                <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {String(item.kodeSpesialis ?? '-')}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {String(item.namaSpesialis ?? '-')}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono dark:border-slate-800">
                                        {String(item.kapasitas ?? '-')}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono dark:border-slate-800">
                                        {String(item.jumlahRujukan ?? '-')}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono dark:border-slate-800">
                                        {String(item.persentase ?? '-')}
                                    </td>
                                </tr>
                            ))}
                            {spesItems.length === 0 && (
                                <tr>
                                    <td colSpan={5} className="p-4">
                                        <EmptyState
                                            title={spesSearched ? 'Tidak ada data' : 'Siap mencari spesialistik'}
                                            description="Masukkan Kode PPK Rujukan dan Tanggal Rujukan."
                                        />
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* List Sarana Rujukan */}
            <div className="space-y-3 rounded-lg border border-slate-200 p-4 dark:border-slate-700">
                <div>
                    <h3 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                        List Sarana Rujukan
                    </h3>
                    <p className="text-[11px] text-slate-500">
                        GET /Rujukan/ListSarana/PPKRujukan/{'{ppk}'}
                    </p>
                </div>

                <form onSubmit={searchSarana} className="grid gap-2 sm:grid-cols-3">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                        Kode PPK Rujukan
                        <input
                            className={`${riltInputClass} mt-1 font-mono`}
                            value={ppkSarana}
                            onChange={(e) => setPpkSarana(e.target.value)}
                            placeholder="Mis. 0301R001"
                            required
                        />
                    </label>
                    <div className="flex items-end">
                        <Button type="submit" disabled={saranaLoading} className="w-full justify-center">
                            <SearchIcon className="h-3.5 w-3.5" />
                            {saranaLoading ? 'Mencari...' : 'Cek Sarana'}
                        </Button>
                    </div>
                </form>

                {saranaError && (
                    <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {saranaError}
                    </div>
                )}

                <div className="max-h-96 overflow-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full text-left text-xs">
                        <thead className="sticky top-0 bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                    Kode Sarana
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                    Nama Sarana
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {saranaItems.map((item, idx) => (
                                <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {String(item.kodeSarana ?? '-')}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {String(item.namaSarana ?? '-')}
                                    </td>
                                </tr>
                            ))}
                            {saranaItems.length === 0 && (
                                <tr>
                                    <td colSpan={2} className="p-4">
                                        <EmptyState
                                            title={saranaSearched ? 'Tidak ada data' : 'Siap mencari sarana'}
                                            description="Masukkan Kode PPK Rujukan untuk menampilkan sarana."
                                        />
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
