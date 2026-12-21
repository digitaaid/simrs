import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type Props = {
    filters: { tanggal: string; mode: string; nomor: string };
    peserta: Record<string, unknown> | null;
    errorMsg: string | null;
};

export default function PesertaBpjsIndex({ filters, peserta, errorMsg }: Props) {
    const [mode, setMode] = useState(filters.mode);
    const [nomor, setNomor] = useState(filters.nomor);
    const [tanggal, setTanggal] = useState(filters.tanggal);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/vclaim/peserta-bpjs',
            { mode, nomor: nomor.trim(), tanggal },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const status = (peserta?.statusPeserta as Record<string, unknown>) ?? {};
    const hakKelas = (peserta?.hakKelas as Record<string, unknown>) ?? {};
    const jenisPeserta = (peserta?.jenisPeserta as Record<string, unknown>) ?? {};
    const provUmum = (peserta?.provUmum as Record<string, unknown>) ?? {};

    return (
        <AppLayout
            title="Cek Kepesertaan BPJS"
            subtitle="Pencarian status aktif, hak kelas, dan FKTP peserta berdasarkan Nomor Kartu atau NIK"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Peserta BPJS' },
            ]}
        >
            <Head title="Peserta BPJS" />

            <PageCard title="Pencarian Peserta BPJS" subtitle="Masukkan Nomor Kartu (13 digit) atau NIK (16 digit)">
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-4"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Cari Berdasarkan
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={mode}
                            onChange={(e) => setMode(e.target.value)}
                        >
                            <option value="noka">Nomor Kartu BPJS</option>
                            <option value="nik">NIK (KTP)</option>
                        </select>
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Nomor Identitas
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={nomor}
                            placeholder={mode === 'nik' ? '16 digit NIK...' : '13 digit No Kartu...'}
                            onChange={(e) => setNomor(e.target.value)}
                            required
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Pelayanan
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1`}
                            value={tanggal}
                            onChange={(e) => setTanggal(e.target.value)}
                            required
                        />
                    </label>

                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cek Peserta
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                {peserta && (
                    <div className="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 text-xs dark:border-slate-800 dark:bg-slate-900 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <div className="text-slate-500">Nama Peserta</div>
                            <div className="mt-0.5 text-sm font-bold">{String(peserta.nama ?? '-')}</div>
                        </div>
                        <div>
                            <div className="text-slate-500">Nomor Kartu / NIK</div>
                            <div className="mt-0.5 font-mono font-semibold">
                                {String(peserta.noKartu ?? '-')} / {String(peserta.nik ?? '-')}
                            </div>
                        </div>
                        <div>
                            <div className="text-slate-500">Status Peserta</div>
                            <div className="mt-0.5 font-bold text-teal-700 dark:text-teal-400">
                                {String(status.keterangan ?? '-')} ({String(status.kode ?? '-')})
                            </div>
                        </div>
                        <div>
                            <div className="text-slate-500">Hak Kelas &amp; Jenis</div>
                            <div className="mt-0.5 font-semibold">
                                {String(hakKelas.keterangan ?? '-')} · {String(jenisPeserta.keterangan ?? '-')}
                            </div>
                        </div>
                        <div>
                            <div className="text-slate-500">Tanggal Lahir / Sex</div>
                            <div className="mt-0.5 font-semibold">
                                {String(peserta.tglLahir ?? '-')} ({String(peserta.sex ?? '-')})
                            </div>
                        </div>
                        <div>
                            <div className="text-slate-500">Faskes Tingkat 1</div>
                            <div className="mt-0.5 font-semibold">
                                {String(provUmum.nmProvider ?? '-')} ({String(provUmum.kdProvider ?? '-')})
                            </div>
                        </div>
                        <div>
                            <div className="text-slate-500">No RM / No Telepon</div>
                            <div className="mt-0.5 font-mono">
                                {String((peserta.mr as Record<string, unknown>)?.noMR ?? '-')} /{' '}
                                {String((peserta.mr as Record<string, unknown>)?.noTelepon ?? '-')}
                            </div>
                        </div>
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
