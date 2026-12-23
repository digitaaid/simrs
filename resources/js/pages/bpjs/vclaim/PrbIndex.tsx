import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type PrbItem = {
    noSRB?: string;
    noSEP?: string;
    tglSRB?: string;
    peserta?: { noKartu?: string; nama?: string };
    programPRB?: { nama?: string };
    DPJP?: { nama?: string };
};

type Props = {
    filters: { tglMulai: string; tglAkhir: string };
    prbList: PrbItem[];
    errorMsg: string | null;
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function PrbIndex({ filters, prbList, errorMsg }: Props) {
    const [tglMulai, setTglMulai] = useState(filters.tglMulai);
    const [tglAkhir, setTglAkhir] = useState(filters.tglAkhir);
    const [detailModal, setDetailModal] = useState<Record<string, unknown> | null>(null);
    const [actionMsg, setActionMsg] = useState<string | null>(null);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        if (!tglMulai || !tglAkhir) return;
        router.get(
            '/rilt/vclaim/prb',
            { tglMulai, tglAkhir },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const viewDetail = async (noSrb: string, noSep: string) => {
        setActionMsg(null);
        const res = await fetch('/rilt/vclaim/prb/action', {
            method: 'POST',
            headers: csrfHeaders(),
            body: JSON.stringify({ action: 'detail', noSrb, noSep }),
        });
        const data = await res.json();
        if (data.ok && data.detail) {
            setDetailModal(data.detail);
        } else {
            setActionMsg(data.message ?? 'Detail PRB tidak ditemukan.');
        }
    };

    const deletePrb = async (noSrb: string, noSep: string) => {
        if (!window.confirm(`Hapus PRB ${noSrb}?`)) return;
        const res = await fetch('/rilt/vclaim/prb/action', {
            method: 'POST',
            headers: csrfHeaders(),
            body: JSON.stringify({ action: 'delete', noSrb, noSep }),
        });
        const data = await res.json();
        setActionMsg(data.message ?? 'Selesai.');
        if (data.ok) {
            router.reload();
        }
    };

    return (
        <AppLayout
            title="PRB (Program Rujuk Balik) VClaim"
            subtitle="Daftar Surat Rujuk Balik (SRB) peserta JKN"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'PRB' },
            ]}
        >
            <Head title="PRB VClaim BPJS" />

            <PageCard title="Data PRB VClaim" subtitle={`${prbList.length} data SRB ditemukan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                >
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="prb-tgl-mulai">Tanggal Mulai</label>
                        <DateInput
                            id="prb-tgl-mulai"
                            name="tglMulai"
                            className="mt-1 font-normal"
                            value={tglMulai}
                            max={tglAkhir || undefined}
                            onChange={setTglMulai}
                            clearable={false}
                            placeholder="Pilih tanggal mulai"
                        />
                    </div>
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="prb-tgl-akhir">Tanggal Akhir</label>
                        <DateInput
                            id="prb-tgl-akhir"
                            name="tglAkhir"
                            className="mt-1 font-normal"
                            value={tglAkhir}
                            min={tglMulai || undefined}
                            onChange={setTglAkhir}
                            clearable={false}
                            placeholder="Pilih tanggal akhir"
                        />
                    </div>
                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cari Data PRB
                        </button>
                    </div>
                </form>

                {(errorMsg || actionMsg) && (
                    <div className="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200">
                        {errorMsg ?? actionMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[760px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SRB / Tgl</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Program PRB</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">DPJP</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {prbList.map((item, idx) => (
                                <tr key={`${item.noSRB}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-mono font-semibold text-teal-700 dark:text-teal-400">{item.noSRB ?? '-'}</div>
                                        <div className="text-[10px] text-slate-500">
                                            {item.tglSRB ? formatTanggalIndonesia(item.tglSRB) : '-'}
                                        </div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">{item.noSEP ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold">{item.peserta?.nama ?? '-'}</div>
                                        <div className="font-mono text-[10px] text-slate-500">{item.peserta?.noKartu ?? '-'}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.programPRB?.nama ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.DPJP?.nama ?? '-'}</td>
                                    <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <div className="inline-flex gap-2">
                                            <button
                                                type="button"
                                                onClick={() => viewDetail(item.noSRB ?? '', item.noSEP ?? '')}
                                                className={riltButtonSecondaryClass}
                                            >
                                                Detail
                                            </button>
                                            <button
                                                type="button"
                                                onClick={() => deletePrb(item.noSRB ?? '', item.noSEP ?? '')}
                                                className={riltButtonDangerClass}
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                            {prbList.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Belum ada data PRB.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            {detailModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
                    <div className="max-h-[85vh] w-full max-w-2xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                            <h3 className="text-sm font-bold text-slate-800 dark:text-slate-100">Detail PRB</h3>
                            <button type="button" onClick={() => setDetailModal(null)} className={riltButtonSecondaryClass}>
                                Tutup
                            </button>
                        </div>
                        <div className="max-h-[70vh] overflow-auto p-4">
                            <pre className="whitespace-pre-wrap break-words rounded-lg bg-slate-50 p-3 font-mono text-xs text-slate-800 dark:bg-slate-950 dark:text-slate-200">
                                {JSON.stringify(detailModal, null, 2)}
                            </pre>
                        </div>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
