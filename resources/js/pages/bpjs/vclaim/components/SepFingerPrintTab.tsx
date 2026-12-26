import { FormEvent, useState } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    SearchIcon,
    SearchXIcon,
    ShieldCheckIcon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { CopyButton, postJson } from './SepShared';

type Props = {
    defaultTanggal: string;
    defaultPpkPelayanan: string;
};

export function SepFingerPrintTab({ defaultTanggal, defaultPpkPelayanan }: Props) {
    const [noKartu, setNoKartu] = useState('');
    const [tglPelayanan, setTglPelayanan] = useState(defaultTanggal);
    const [statusResult, setStatusResult] = useState<Record<string, unknown> | null>(null);
    const [listItems, setListItems] = useState<Record<string, unknown>[]>([]);
    const [questionResult, setQuestionResult] = useState<Record<string, unknown> | null>(null);
    const [jenPel, setJenPel] = useState('2');
    const [ppkPelSep, setPpkPelSep] = useState(defaultPpkPelayanan);
    const [tglLahir, setTglLahir] = useState('');
    const [ppkPst, setPpkPst] = useState('');
    const [loading, setLoading] = useState<string | null>(null);
    const [feedback, setFeedback] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

    const cekStatus = async (e?: FormEvent) => {
        e?.preventDefault();
        if (!noKartu.trim() || !tglPelayanan) {
            setFeedback({ type: 'error', text: 'No Kartu dan Tanggal Pelayanan wajib diisi.' });
            return;
        }
        setFeedback(null);
        setLoading('status');
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/sep/fingerprint/status', {
                noKartu: noKartu.trim(),
                tglPelayanan,
            });
            if (data.ok && data.data) {
                setStatusResult(data.data);
            } else {
                setStatusResult(null);
                setFeedback({ type: 'error', text: data.message ?? 'Status fingerprint tidak ditemukan.' });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Gagal memeriksa status fingerprint.' });
        } finally {
            setLoading(null);
        }
    };

    const loadList = async () => {
        if (!tglPelayanan) return;
        setFeedback(null);
        setLoading('list');
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                items?: Record<string, unknown>[];
            }>('/bpjs/vclaim/sep/fingerprint/list', {
                tglPelayanan,
            });
            if (data.ok) {
                setListItems(data.items ?? []);
            } else {
                setListItems([]);
                setFeedback({ type: 'error', text: data.message ?? 'List fingerprint tidak ditemukan.' });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Gagal memuat daftar peserta fingerprint.' });
        } finally {
            setLoading(null);
        }
    };

    const getRandomQuestion = async () => {
        if (!noKartu.trim() || !tglPelayanan) {
            setFeedback({ type: 'error', text: 'No Kartu dan Tanggal SEP wajib diisi.' });
            return;
        }
        setFeedback(null);
        setLoading('question');
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/sep/fingerprint/random-question', {
                noKartu: noKartu.trim(),
                tglSEP: tglPelayanan,
            });
            if (data.ok && data.data) {
                setQuestionResult(data.data);
                setFeedback({ type: 'success', text: 'Random question berhasil dimuat.' });
            } else {
                setQuestionResult(null);
                setFeedback({ type: 'error', text: data.message ?? 'Random question tidak tersedia.' });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Gagal memuat random question.' });
        } finally {
            setLoading(null);
        }
    };

    const submitRandomAnswer = async (e: FormEvent) => {
        e.preventDefault();
        if (!noKartu.trim() || !tglPelayanan || !ppkPelSep.trim()) {
            setFeedback({ type: 'error', text: 'No Kartu, Tanggal SEP, dan PPK Pelayanan wajib diisi.' });
            return;
        }
        setFeedback(null);
        setLoading('answer');
        try {
            const { ok, data } = await postJson<{ ok?: boolean; message?: string }>(
                '/bpjs/vclaim/sep/fingerprint/random-answer',
                {
                    noKartu: noKartu.trim(),
                    tglSep: tglPelayanan,
                    jenPel,
                    ppkPelSep: ppkPelSep.trim(),
                    tglLahir,
                    ppkPst: ppkPst.trim(),
                },
            );
            if (ok && data.ok) {
                setFeedback({ type: 'success', text: data.message ?? 'Jawaban random question berhasil dikirim.' });
            } else {
                setFeedback({ type: 'error', text: data.message ?? 'Validasi random answer gagal.' });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Gagal mengirim random answer.' });
        } finally {
            setLoading(null);
        }
    };

    return (
        <div className="space-y-4">
            {feedback && (
                <div
                    className={`flex items-start gap-2 rounded-xl border px-3.5 py-2.5 text-xs ${
                        feedback.type === 'success'
                            ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                            : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200'
                    }`}
                >
                    {feedback.type === 'success' ? (
                        <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0" />
                    ) : (
                        <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                    )}
                    <span>{feedback.text}</span>
                </div>
            )}

            {/* Cek Status & List FP */}
            <form
                onSubmit={cekStatus}
                className="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/80 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4"
            >
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    No Kartu BPJS
                    <input
                        className={`${riltInputClass} mt-1 font-mono`}
                        value={noKartu}
                        onChange={(e) => setNoKartu(e.target.value)}
                        placeholder="13 digit nomor kartu"
                    />
                </label>
                <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    <label htmlFor="fp-tgl">Tanggal Pelayanan / SEP</label>
                    <DateInput
                        id="fp-tgl"
                        className="mt-1 font-normal"
                        value={tglPelayanan}
                        onChange={setTglPelayanan}
                        clearable={false}
                    />
                </div>
                <div className="flex items-end">
                    <Button
                        type="submit"
                        loading={loading === 'status'}
                        icon={<ShieldCheckIcon className="h-3.5 w-3.5" />}
                        className="w-full"
                    >
                        Cek Status FP
                    </Button>
                </div>
                <div className="flex items-end">
                    <Button
                        type="button"
                        variant="secondary"
                        loading={loading === 'list'}
                        icon={<SearchIcon className="h-3.5 w-3.5" />}
                        onClick={() => void loadList()}
                        className="w-full"
                    >
                        List Peserta FP
                    </Button>
                </div>
            </form>

            {statusResult && (
                <div className="rounded-xl border border-teal-200 bg-teal-50/60 p-3.5 text-xs dark:border-teal-900 dark:bg-teal-950/30">
                    <div className="flex flex-wrap items-center gap-2">
                        <span className="font-bold text-slate-800 dark:text-slate-100">Hasil Status Finger Print:</span>
                        <Badge variant={String(statusResult.kode) === '1' ? 'success' : 'warning'}>
                            Kode: {String(statusResult.kode ?? '-')}
                        </Badge>
                        <span className="text-slate-700 dark:text-slate-200">
                            {String(statusResult.status ?? '-')}
                        </span>
                    </div>
                </div>
            )}

            {/* Random Question & Answer */}
            <form
                onSubmit={submitRandomAnswer}
                className="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-900"
            >
                <div className="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 className="text-xs font-bold text-slate-800 dark:text-slate-100">
                            Validasi Random Question (Alternatif Finger Print)
                        </h3>
                        <p className="text-[11px] text-slate-500 dark:text-slate-400">
                            Ambil pertanyaan acak untuk peserta lalu kirim jawaban validasi faskes terdaftar.
                        </p>
                    </div>
                    <Button
                        type="button"
                        variant="secondary"
                        size="sm"
                        loading={loading === 'question'}
                        onClick={() => void getRandomQuestion()}
                    >
                        Ambil Random Question
                    </Button>
                </div>

                {questionResult && (
                    <pre className="mb-3 max-h-40 overflow-auto rounded-lg border border-slate-200 bg-slate-50 p-2.5 font-mono text-[11px] text-slate-800 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200">
                        {JSON.stringify(questionResult, null, 2)}
                    </pre>
                )}

                <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Jenis Pelayanan
                        <select
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={jenPel}
                            onChange={(e) => setJenPel(e.target.value)}
                        >
                            <option value="2">Rawat Jalan (2)</option>
                            <option value="1">Rawat Inap (1)</option>
                        </select>
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        PPK Pelayanan SEP *
                        <input
                            className={`${riltInputClass} mt-1 font-mono`}
                            value={ppkPelSep}
                            onChange={(e) => setPpkPelSep(e.target.value)}
                            placeholder="Kode PPK RS"
                        />
                    </label>
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="fp-tgl-lahir">Tanggal Lahir</label>
                        <DateInput
                            id="fp-tgl-lahir"
                            className="mt-1 font-normal"
                            value={tglLahir}
                            onChange={setTglLahir}
                        />
                    </div>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kode Faskes Terdaftar (ppkPst)
                        <input
                            className={`${riltInputClass} mt-1 font-mono`}
                            value={ppkPst}
                            onChange={(e) => setPpkPst(e.target.value)}
                            placeholder="Mis: 09030300"
                        />
                    </label>
                </div>
                <div className="mt-3 flex justify-end">
                    <Button type="submit" loading={loading === 'answer'}>
                        Kirim Random Answer
                    </Button>
                </div>
            </form>

            {/* List Peserta FP */}
            <div className="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                <table className="w-full text-left text-xs">
                    <thead className="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                        <tr>
                            <th className="w-12 border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">
                                No
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                No Kartu BPJS
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                No SEP
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                Tanggal
                            </th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                        {listItems.map((item, idx) => {
                            const noka = String(item.noKartu ?? '');
                            const noSep = String(item.noSEP ?? item.noSep ?? '');
                            return (
                                <tr key={`${noka}-${noSep}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="px-3 py-2 text-center text-slate-400">{idx + 1}</td>
                                    <td className="px-3 py-2">
                                        <div className="flex items-center gap-1 font-mono">
                                            {noka || '-'}
                                            {noka && <CopyButton value={noka} label="No Kartu" />}
                                        </div>
                                    </td>
                                    <td className="px-3 py-2">
                                        <div className="flex items-center gap-1 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                            {noSep || '-'}
                                            {noSep && <CopyButton value={noSep} label="No SEP" />}
                                        </div>
                                    </td>
                                    <td className="whitespace-nowrap px-3 py-2">
                                        {item.tglSep ? formatTanggalIndonesia(String(item.tglSep)) : '-'}
                                    </td>
                                </tr>
                            );
                        })}
                        {listItems.length === 0 && (
                            <tr>
                                <td colSpan={4} className="p-2">
                                    <EmptyState
                                        icon={<SearchXIcon className="h-5 w-5" />}
                                        title="Belum ada list peserta finger print"
                                        description="Pilih tanggal pelayanan lalu klik List Peserta FP."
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
