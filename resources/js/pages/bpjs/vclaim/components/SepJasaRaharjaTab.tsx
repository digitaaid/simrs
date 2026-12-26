import { FormEvent, useState } from 'react';
import { AlertTriangleIcon, SearchIcon, SearchXIcon } from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { CopyButton, postJson } from './SepShared';

type Props = {
    defaultTanggal: string;
};

export function SepJasaRaharjaTab({ defaultTanggal }: Props) {
    const [noKartu, setNoKartu] = useState('');
    const [tglPelayanan, setTglPelayanan] = useState(defaultTanggal);
    const [suplesiItems, setSuplesiItems] = useState<Record<string, unknown>[]>([]);
    const [kllItems, setKllItems] = useState<Record<string, unknown>[]>([]);
    const [loadingSuplesi, setLoadingSuplesi] = useState(false);
    const [loadingKll, setLoadingKll] = useState(false);
    const [error, setError] = useState<string | null>(null);

    const cariSuplesi = async (e?: FormEvent) => {
        e?.preventDefault();
        if (!noKartu.trim() || !tglPelayanan) {
            setError('No Kartu BPJS dan Tanggal Pelayanan wajib diisi.');
            return;
        }
        setError(null);
        setLoadingSuplesi(true);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                items?: Record<string, unknown>[];
            }>('/bpjs/vclaim/sep/suplesi-jr', {
                noKartu: noKartu.trim(),
                tglPelayanan,
            });
            if (data.ok) {
                setSuplesiItems(data.items ?? []);
            } else {
                setSuplesiItems([]);
                setError(data.message ?? 'Data suplesi Jasa Raharja tidak ditemukan.');
            }
        } catch {
            setError('Gagal mengambil data suplesi Jasa Raharja.');
        } finally {
            setLoadingSuplesi(false);
        }
    };

    const cariKllInduk = async () => {
        if (!noKartu.trim()) {
            setError('No Kartu BPJS wajib diisi untuk cek Data Induk KLL.');
            return;
        }
        setError(null);
        setLoadingKll(true);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                items?: Record<string, unknown>[];
            }>('/bpjs/vclaim/sep/kll-induk', {
                noKartu: noKartu.trim(),
            });
            if (data.ok) {
                setKllItems(data.items ?? []);
            } else {
                setKllItems([]);
                setError(data.message ?? 'Data induk kecelakaan tidak ditemukan.');
            }
        } catch {
            setError('Gagal mengambil data induk kecelakaan.');
        } finally {
            setLoadingKll(false);
        }
    };

    return (
        <div className="space-y-4">
            <form
                onSubmit={cariSuplesi}
                className="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/80 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4"
            >
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    No Kartu BPJS *
                    <input
                        className={`${riltInputClass} mt-1 font-mono`}
                        value={noKartu}
                        onChange={(e) => setNoKartu(e.target.value)}
                        placeholder="13 digit nomor kartu"
                    />
                </label>
                <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    <label htmlFor="jr-tgl">Tanggal Pelayanan</label>
                    <DateInput
                        id="jr-tgl"
                        className="mt-1 font-normal"
                        value={tglPelayanan}
                        onChange={setTglPelayanan}
                        clearable={false}
                    />
                </div>
                <div className="flex items-end">
                    <Button
                        type="submit"
                        loading={loadingSuplesi}
                        icon={<SearchIcon className="h-3.5 w-3.5" />}
                        className="w-full"
                    >
                        Cek Suplesi JR
                    </Button>
                </div>
                <div className="flex items-end">
                    <Button
                        type="button"
                        variant="secondary"
                        loading={loadingKll}
                        icon={<SearchIcon className="h-3.5 w-3.5" />}
                        onClick={() => void cariKllInduk()}
                        className="w-full"
                    >
                        Cek Data Induk KLL
                    </Button>
                </div>
            </form>

            {error && (
                <div className="flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                    <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                    <span>{error}</span>
                </div>
            )}

            <div className="grid gap-4 lg:grid-cols-2">
                {/* Suplesi Jasa Raharja */}
                <div className="rounded-xl border border-slate-200 dark:border-slate-700">
                    <div className="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-3.5 py-2.5 dark:border-slate-700 dark:bg-slate-800/60">
                        <h3 className="text-xs font-bold text-slate-700 dark:text-slate-200">
                            Potensi Suplesi Jasa Raharja
                        </h3>
                        <Badge variant="neutral">{suplesiItems.length}</Badge>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead className="bg-slate-50/60 text-[10px] uppercase text-slate-500 dark:bg-slate-800/40">
                                <tr>
                                    <th className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">No SEP / Register</th>
                                    <th className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">Tgl Kejadian</th>
                                    <th className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">No Surat Jaminan</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                {suplesiItems.map((item, idx) => {
                                    const noSep = String(item.noSep ?? '');
                                    return (
                                        <tr key={`${noSep}-${idx}`}>
                                            <td className="px-3 py-2">
                                                <div className="flex items-center gap-1 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                    {noSep || '-'}
                                                    {noSep && <CopyButton value={noSep} label="No SEP" />}
                                                </div>
                                                <div className="text-[10px] text-slate-500">
                                                    Reg: {String(item.noRegister ?? '-')}
                                                </div>
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-2">
                                                {item.tglKejadian
                                                    ? formatTanggalIndonesia(String(item.tglKejadian))
                                                    : '-'}
                                            </td>
                                            <td className="font-mono px-3 py-2">
                                                {String(item.noSuratJaminan ?? '-')}
                                            </td>
                                        </tr>
                                    );
                                })}
                                {suplesiItems.length === 0 && (
                                    <tr>
                                        <td colSpan={3} className="p-2">
                                            <EmptyState
                                                icon={<SearchXIcon className="h-4 w-4" />}
                                                title="Belum ada data suplesi"
                                                description="Masukkan No Kartu BPJS dan tanggal pelayanan."
                                            />
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Data Induk KLL */}
                <div className="rounded-xl border border-slate-200 dark:border-slate-700">
                    <div className="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-3.5 py-2.5 dark:border-slate-700 dark:bg-slate-800/60">
                        <h3 className="text-xs font-bold text-slate-700 dark:text-slate-200">
                            Data Induk Kecelakaan (KLL)
                        </h3>
                        <Badge variant="neutral">{kllItems.length}</Badge>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead className="bg-slate-50/60 text-[10px] uppercase text-slate-500 dark:bg-slate-800/40">
                                <tr>
                                    <th className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">No SEP</th>
                                    <th className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">Tgl Kejadian</th>
                                    <th className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">Keterangan / PPK</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                {kllItems.map((item, idx) => {
                                    const noSep = String(item.noSEP ?? item.noSep ?? '');
                                    return (
                                        <tr key={`${noSep}-${idx}`}>
                                            <td className="px-3 py-2">
                                                <div className="flex items-center gap-1 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                    {noSep || '-'}
                                                    {noSep && <CopyButton value={noSep} label="No SEP" />}
                                                </div>
                                                <div className="text-[10px] text-slate-500">
                                                    No Suplesi: {String(item.noSepSuplesi ?? '-')}
                                                </div>
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-2">
                                                {item.tglKejadian
                                                    ? formatTanggalIndonesia(String(item.tglKejadian))
                                                    : '-'}
                                            </td>
                                            <td className="px-3 py-2">
                                                <div>{String(item.ketKejadian ?? '-')}</div>
                                                <div className="text-[10px] text-slate-500">
                                                    PPK: {String(item.ppkPelSEP ?? '-')}
                                                </div>
                                            </td>
                                        </tr>
                                    );
                                })}
                                {kllItems.length === 0 && (
                                    <tr>
                                        <td colSpan={3} className="p-2">
                                            <EmptyState
                                                icon={<SearchXIcon className="h-4 w-4" />}
                                                title="Belum ada data induk KLL"
                                                description="Masukkan No Kartu BPJS lalu klik Cek Data Induk KLL."
                                            />
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    );
}
