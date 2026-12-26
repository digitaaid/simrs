import { FormEvent, useState } from 'react';
import { AlertTriangleIcon, SearchIcon, SearchXIcon } from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { formatTanggalIndonesia } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { BULAN_OPTIONS, CopyButton, postJson } from './SepShared';

type Props = {
    defaultTanggal: string;
};

type PulangItem = Record<string, unknown>;

export function SepListPulangTab({ defaultTanggal }: Props) {
    const now = defaultTanggal ? new Date(defaultTanggal) : new Date();
    const [bulan, setBulan] = useState(String(now.getMonth() + 1));
    const [tahun, setTahun] = useState(String(now.getFullYear()));
    const [filter, setFilter] = useState('');
    const [items, setItems] = useState<PulangItem[]>([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState<string | null>(null);

    const loadList = async (e: FormEvent) => {
        e.preventDefault();
        setError(null);
        setLoading(true);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                items?: PulangItem[];
            }>('/bpjs/vclaim/sep/update-pulang/list', {
                bulan: Number(bulan),
                tahun: Number(tahun),
                filter: filter.trim(),
            });
            if (data.ok) {
                setItems(data.items ?? []);
            } else {
                setItems([]);
                setError(data.message ?? 'Data update tanggal pulang tidak ditemukan.');
            }
        } catch {
            setError('Gagal memuat daftar update tanggal pulang SEP.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="space-y-4">
            <form
                onSubmit={loadList}
                className="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/80 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4"
            >
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Bulan
                    <select
                        className={`${riltInputClass} mt-1 font-normal`}
                        value={bulan}
                        onChange={(e) => setBulan(e.target.value)}
                    >
                        {BULAN_OPTIONS.map((b) => (
                            <option key={b.value} value={b.value}>
                                {b.label}
                            </option>
                        ))}
                    </select>
                </label>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Tahun
                    <input
                        type="number"
                        className={`${riltInputClass} mt-1 font-normal`}
                        value={tahun}
                        min={2015}
                        max={2100}
                        onChange={(e) => setTahun(e.target.value)}
                    />
                </label>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Filter (Opsional)
                    <input
                        className={`${riltInputClass} mt-1 font-normal`}
                        value={filter}
                        onChange={(e) => setFilter(e.target.value)}
                        placeholder="No SEP / Nama..."
                    />
                </label>
                <div className="flex items-end">
                    <Button
                        type="submit"
                        loading={loading}
                        icon={<SearchIcon className="h-3.5 w-3.5" />}
                        className="w-full"
                    >
                        Muat List Pulang
                    </Button>
                </div>
            </form>

            {error && (
                <div className="flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                    <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                    <span>{error}</span>
                </div>
            )}

            <div className="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                <table className="w-full min-w-[780px] text-left text-xs">
                    <thead className="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                        <tr>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                No SEP
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                Peserta
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                Tgl SEP / Pulang
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                Status Pulang
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                Keterangan / Surat
                            </th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                        {items.map((item, idx) => {
                            const noSep = String(item.noSep ?? '');
                            const noKartu = String(item.noKartu ?? '');
                            const tglSep = String(item.tglSep ?? '');
                            const tglPulang = String(item.tglPulang ?? '');
                            return (
                                <tr key={`${noSep}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="whitespace-nowrap px-3 py-2.5">
                                        <div className="flex items-center gap-1 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                            {noSep || '-'}
                                            {noSep && <CopyButton value={noSep} label="No SEP" />}
                                        </div>
                                        {item.noSepUpdating && (
                                            <div className="mt-0.5 text-[10px] text-slate-400">
                                                Updating: {String(item.noSepUpdating)}
                                            </div>
                                        )}
                                    </td>
                                    <td className="px-3 py-2.5">
                                        <div className="font-semibold text-slate-800 dark:text-slate-100">
                                            {String(item.nama ?? '-')}
                                        </div>
                                        <div className="font-mono text-[11px] text-slate-500">
                                            {noKartu || '-'}
                                        </div>
                                    </td>
                                    <td className="whitespace-nowrap px-3 py-2.5">
                                        <div className="text-[11px]">
                                            <span className="text-slate-400">SEP: </span>
                                            {tglSep ? formatTanggalIndonesia(tglSep) : '-'}
                                        </div>
                                        <div className="mt-0.5 text-[11px] font-medium text-emerald-700 dark:text-emerald-400">
                                            <span className="text-slate-400">Pulang: </span>
                                            {tglPulang ? formatTanggalIndonesia(tglPulang) : '-'}
                                        </div>
                                    </td>
                                    <td className="px-3 py-2.5">
                                        <Badge variant="info">
                                            {String(item.status ?? item.statusPulang ?? '-')}
                                        </Badge>
                                    </td>
                                    <td className="px-3 py-2.5 text-[11px] text-slate-600 dark:text-slate-300">
                                        <div>{String(item.keterangan ?? '-')}</div>
                                        {item.noSurat && (
                                            <div className="font-mono text-[10px] text-slate-400">
                                                Surat: {String(item.noSurat)}
                                            </div>
                                        )}
                                    </td>
                                </tr>
                            );
                        })}
                        {items.length === 0 && (
                            <tr>
                                <td colSpan={5} className="p-2">
                                    <EmptyState
                                        icon={<SearchXIcon className="h-5 w-5" />}
                                        title="Belum ada data update tanggal pulang"
                                        description="Pilih bulan dan tahun lalu klik Muat List Pulang."
                                    />
                                </td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
