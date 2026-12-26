import { FormEvent, useState } from 'react';
import { AlertTriangleIcon, SearchIcon, StethoscopeIcon } from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { DateInput } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { postJson } from './SepShared';
import { JadwalDokterItem, PoliSpesialistikItem } from './SuratKontrolShared';

type Props = {
    defaultDate: string;
};

export function SuratKontrolJadwalTab({ defaultDate }: Props) {
    const [jenisKontrol, setJenisKontrol] = useState<'1' | '2'>('2');
    const [nomor, setNomor] = useState('');
    const [tglRencanaKontrol, setTglRencanaKontrol] = useState(defaultDate);
    const [kodePoli, setKodePoli] = useState('');

    const [polis, setPolis] = useState<PoliSpesialistikItem[]>([]);
    const [dokters, setDokters] = useState<JadwalDokterItem[]>([]);
    const [loadingPoli, setLoadingPoli] = useState(false);
    const [loadingDokter, setLoadingDokter] = useState(false);
    const [errorMsg, setErrorMsg] = useState<string | null>(null);

    const handleCariPoli = async (e: FormEvent) => {
        e.preventDefault();
        if (!nomor.trim() || !tglRencanaKontrol) return;
        setLoadingPoli(true);
        setErrorMsg(null);
        setDokters([]);
        try {
            const res = await postJson<{
                ok?: boolean;
                message?: string;
                data?: PoliSpesialistikItem[];
            }>('/bpjs/vclaim/surat-kontrol/poli', {
                jenisKontrol,
                nomor: nomor.trim(),
                tglRencanaKontrol,
            });
            if (res.ok && res.data.ok) {
                setPolis(res.data.data ?? []);
            } else {
                setPolis([]);
                setErrorMsg(res.data.message ?? 'Poli spesialistik tidak ditemukan.');
            }
        } catch {
            setPolis([]);
            setErrorMsg('Gagal menghubungi server.');
        } finally {
            setLoadingPoli(false);
        }
    };

    const handleCariDokter = async (kdPoli?: string) => {
        const target = (kdPoli ?? kodePoli).trim();
        if (!target || !tglRencanaKontrol) {
            setErrorMsg('Kode Poli dan Tanggal Rencana wajib diisi.');
            return;
        }
        setKodePoli(target);
        setLoadingDokter(true);
        setErrorMsg(null);
        try {
            const res = await postJson<{
                ok?: boolean;
                message?: string;
                data?: JadwalDokterItem[];
            }>('/bpjs/vclaim/surat-kontrol/dokter', {
                jenisKontrol,
                kodePoli: target,
                tglRencanaKontrol,
            });
            if (res.ok && res.data.ok) {
                setDokters(res.data.data ?? []);
            } else {
                setDokters([]);
                setErrorMsg(res.data.message ?? 'Jadwal dokter tidak ditemukan.');
            }
        } catch {
            setDokters([]);
            setErrorMsg('Gagal menghubungi server.');
        } finally {
            setLoadingDokter(false);
        }
    };

    return (
        <div className="space-y-4">
            <form
                onSubmit={handleCariPoli}
                className="grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4"
            >
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Jenis Kontrol
                    <select
                        className={`${riltInputClass} mt-1`}
                        value={jenisKontrol}
                        onChange={(e) => setJenisKontrol(e.target.value as '1' | '2')}
                    >
                        <option value="2">Surat Kontrol (2) - pakai No. SEP</option>
                        <option value="1">SPRI (1) - pakai No. Kartu</option>
                    </select>
                </label>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    {jenisKontrol === '1' ? 'No. Kartu BPJS' : 'No. SEP Asal'}
                    <input
                        type="text"
                        className={`${riltInputClass} mt-1 font-mono`}
                        value={nomor}
                        onChange={(e) => setNomor(e.target.value)}
                        placeholder={jenisKontrol === '1' ? '0001234567890' : '19 digit No. SEP'}
                        required
                    />
                </label>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Tanggal Rencana Kontrol
                    <div className="mt-1">
                        <DateInput value={tglRencanaKontrol} onChange={setTglRencanaKontrol} required />
                    </div>
                </label>
                <div className="flex items-end">
                    <Button type="submit" variant="primary" loading={loadingPoli} className="w-full">
                        <SearchIcon className="h-3.5 w-3.5" />
                        Cari Poli Spesialistik
                    </Button>
                </div>
            </form>

            {errorMsg && (
                <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                    <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0 text-rose-600 dark:text-rose-400" />
                    <span>{errorMsg}</span>
                </div>
            )}

            <div className="grid gap-4 lg:grid-cols-2">
                <div className="space-y-2">
                    <div className="flex items-center justify-between">
                        <h3 className="text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            Daftar Poli / Spesialistik
                        </h3>
                        <Badge variant="neutral">{polis.length} poli</Badge>
                    </div>
                    {polis.length > 0 ? (
                        <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                            <table className="w-full text-left text-xs">
                                <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Poli</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Kapasitas</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Dokter</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {polis.map((p, idx) => (
                                        <tr key={`${p.kodePoli}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                            <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                                {p.kodePoli}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                {p.namaPoli}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                                {p.jmlRencanaKontroldanRujukan ?? 0} / {p.kapasitas ?? 0}
                                                {p.persentase !== undefined && (
                                                    <span className="ml-1 text-[10px] text-slate-400">
                                                        ({p.persentase}%)
                                                    </span>
                                                )}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                                <Button
                                                    type="button"
                                                    size="xs"
                                                    variant="secondary"
                                                    loading={loadingDokter && kodePoli === p.kodePoli}
                                                    onClick={() => void handleCariDokter(p.kodePoli ?? '')}
                                                >
                                                    Lihat Jadwal
                                                </Button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    ) : (
                        <EmptyState
                            icon={<StethoscopeIcon className="h-5 w-5" />}
                            title="Belum ada data poli"
                            description="Isi form di atas lalu klik Cari Poli Spesialistik."
                        />
                    )}
                </div>

                <div className="space-y-2">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                        <h3 className="text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            Jadwal Praktek Dokter
                        </h3>
                        <div className="flex items-center gap-1.5">
                            <input
                                type="text"
                                className={`${riltInputClass} w-28 py-1 font-mono text-[11px]`}
                                value={kodePoli}
                                onChange={(e) => setKodePoli(e.target.value.toUpperCase())}
                                placeholder="Kode Poli"
                            />
                            <Button
                                type="button"
                                size="xs"
                                variant="secondary"
                                loading={loadingDokter}
                                onClick={() => void handleCariDokter()}
                            >
                                Cek
                            </Button>
                        </div>
                    </div>
                    {dokters.length > 0 ? (
                        <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                            <table className="w-full text-left text-xs">
                                <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Dokter</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Jadwal</th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Kapasitas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {dokters.map((d, idx) => (
                                        <tr key={`${d.kodeDokter}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                            <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                                {d.kodeDokter}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                {d.namaDokter}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                {d.jadwalPraktek ?? '-'}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                                {d.kapasitas ?? 0}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    ) : (
                        <EmptyState
                            icon={<StethoscopeIcon className="h-5 w-5" />}
                            title="Belum ada jadwal dokter"
                            description="Klik Lihat Jadwal dari daftar poli atau isi kode poli secara manual."
                        />
                    )}
                </div>
            </div>
        </div>
    );
}
