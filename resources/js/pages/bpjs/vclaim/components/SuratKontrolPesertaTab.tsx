import { FormEvent, useState } from 'react';
import {
    AlertTriangleIcon,
    EyeIcon,
    PencilIcon,
    PrinterIcon,
    SearchIcon,
    Trash2Icon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { formatTanggalIndonesia } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { BULAN_OPTIONS, CopyButton, postJson } from './SepShared';
import { isSpriItem, isTerbitSep, SuratKontrolItem } from './SuratKontrolShared';

type Props = {
    onDetail: (item: SuratKontrolItem) => void;
    onEdit: (item: SuratKontrolItem) => void;
    onDelete: (item: SuratKontrolItem) => void;
    onPrint: (item: SuratKontrolItem) => void;
};

export function SuratKontrolPesertaTab({ onDetail, onEdit, onDelete, onPrint }: Props) {
    const now = new Date();
    const [noKartu, setNoKartu] = useState('');
    const [bulan, setBulan] = useState(String(now.getMonth() + 1));
    const [tahun, setTahun] = useState(String(now.getFullYear()));
    const [filter, setFilter] = useState<'1' | '2'>('2');
    const [items, setItems] = useState<SuratKontrolItem[]>([]);
    const [searched, setSearched] = useState(false);
    const [loading, setLoading] = useState(false);
    const [errorMsg, setErrorMsg] = useState<string | null>(null);

    const handleSubmit = async (e: FormEvent) => {
        e.preventDefault();
        if (!noKartu.trim()) return;
        setLoading(true);
        setErrorMsg(null);
        setSearched(true);
        try {
            const res = await postJson<{
                ok?: boolean;
                message?: string;
                data?: SuratKontrolItem[];
            }>('/bpjs/vclaim/surat-kontrol/by-noka', {
                noKartu: noKartu.trim(),
                bulan: Number(bulan),
                tahun: Number(tahun),
                filter,
            });
            if (res.ok && res.data.ok) {
                setItems(res.data.data ?? []);
            } else {
                setItems([]);
                setErrorMsg(res.data.message ?? 'Data tidak ditemukan.');
            }
        } catch {
            setItems([]);
            setErrorMsg('Gagal menghubungi server.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="space-y-4">
            <form
                onSubmit={handleSubmit}
                className="grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-5"
            >
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    No. Kartu BPJS
                    <input
                        type="text"
                        className={`${riltInputClass} mt-1 font-mono`}
                        value={noKartu}
                        onChange={(e) => setNoKartu(e.target.value)}
                        placeholder="0001234567890"
                        required
                    />
                </label>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Bulan
                    <select
                        className={`${riltInputClass} mt-1`}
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
                        min={2015}
                        max={2100}
                        className={`${riltInputClass} mt-1`}
                        value={tahun}
                        onChange={(e) => setTahun(e.target.value)}
                        required
                    />
                </label>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Filter Tanggal
                    <select
                        className={`${riltInputClass} mt-1`}
                        value={filter}
                        onChange={(e) => setFilter(e.target.value as '1' | '2')}
                    >
                        <option value="2">Tgl Rencana Kontrol (2)</option>
                        <option value="1">Tgl Entri (1)</option>
                    </select>
                </label>
                <div className="flex items-end">
                    <Button type="submit" variant="primary" loading={loading} className="w-full">
                        <SearchIcon className="h-3.5 w-3.5" />
                        Cari
                    </Button>
                </div>
            </form>

            {errorMsg && (
                <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                    <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0 text-rose-600 dark:text-rose-400" />
                    <span>{errorMsg}</span>
                </div>
            )}

            {items.length > 0 ? (
                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[820px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No. Surat / Jenis</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl Rencana</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli / Dokter</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">SEP Asal</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.map((item, idx) => {
                                const spri = isSpriItem(item);
                                const terbit = isTerbitSep(item.terbitSEP);
                                return (
                                    <tr key={`${item.noSuratKontrol}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            <div className="flex items-center gap-1">
                                                <span className="font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                    {item.noSuratKontrol ?? '-'}
                                                </span>
                                                {item.noSuratKontrol && (
                                                    <CopyButton value={item.noSuratKontrol} label="No. Surat" />
                                                )}
                                            </div>
                                            <Badge variant={spri ? 'warning' : 'info'} className="mt-0.5">
                                                {spri ? 'SPRI' : 'Surat Kontrol'}
                                            </Badge>
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            <div>{item.tglRencanaKontrol ? formatTanggalIndonesia(item.tglRencanaKontrol) : '-'}</div>
                                            {item.tglTerbitKontrol && (
                                                <div className="text-[10px] text-slate-400">
                                                    Terbit: {formatTanggalIndonesia(item.tglTerbitKontrol)}
                                                </div>
                                            )}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            <div className="font-semibold">{item.nama ?? '-'}</div>
                                            <div className="font-mono text-[10px] text-slate-500">{item.noKartu ?? '-'}</div>
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            <div>{item.namaPoliTujuan ?? item.poliTujuan ?? '-'}</div>
                                            <div className="text-[10px] text-slate-500">{item.namaDokter ?? '-'}</div>
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                            {item.noSepAsalKontrol ?? '-'}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            <Badge variant={terbit ? 'success' : 'neutral'}>
                                                {terbit ? 'Sudah Terbit SEP' : 'Belum'}
                                            </Badge>
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            <div className="flex items-center justify-center gap-1">
                                                <Button type="button" size="xs" variant="secondary" onClick={() => onDetail(item)} title="Detail">
                                                    <EyeIcon className="h-3.5 w-3.5" />
                                                </Button>
                                                <Button type="button" size="xs" variant="secondary" onClick={() => onEdit(item)} disabled={terbit} title={terbit ? 'Sudah dipakai menerbitkan SEP' : 'Edit'}>
                                                    <PencilIcon className="h-3.5 w-3.5" />
                                                </Button>
                                                <Button type="button" size="xs" variant="secondary" onClick={() => onPrint(item)} title="Cetak PDF">
                                                    <PrinterIcon className="h-3.5 w-3.5" />
                                                </Button>
                                                <Button type="button" size="xs" variant="danger" onClick={() => onDelete(item)} disabled={terbit} title={terbit ? 'Sudah dipakai menerbitkan SEP' : 'Hapus'}>
                                                    <Trash2Icon className="h-3.5 w-3.5" />
                                                </Button>
                                            </div>
                                        </td>
                                    </tr>
                                );
                            })}
                        </tbody>
                    </table>
                </div>
            ) : (
                <EmptyState
                    icon={<SearchIcon className="h-5 w-5" />}
                    title={searched ? 'Tidak ada data ditemukan' : 'Cari riwayat berdasarkan No. Kartu'}
                    description={
                        searched
                            ? 'Tidak ada Surat Kontrol / SPRI untuk nomor kartu dan periode tersebut.'
                            : 'Masukkan 13 digit No. Kartu BPJS, bulan, dan tahun untuk menampilkan riwayat Surat Kontrol & SPRI.'
                    }
                />
            )}
        </div>
    );
}
