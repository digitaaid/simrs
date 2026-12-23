import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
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
        if (!nomor.trim() || !tanggal) return;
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
    const mr = (peserta?.mr as Record<string, unknown>) ?? {};
    const umur = (peserta?.umur as Record<string, unknown>) ?? {};
    const informasi = (peserta?.informasi as Record<string, unknown>) ?? {};

    const statusKode = String(status.kode ?? '');
    const statusKet = String(status.keterangan ?? '-');
    const isAktif = statusKode === '0' || statusKet.toUpperCase() === 'AKTIF';

    const sexRaw = String(peserta?.sex ?? '').toUpperCase();
    const sexLabel = sexRaw === 'L' ? 'Laki-laki' : sexRaw === 'P' ? 'Perempuan' : sexRaw || '-';

    const namaPeserta = String(peserta?.nama ?? '-');
    const initials =
        namaPeserta !== '-'
            ? namaPeserta
                  .trim()
                  .split(/\s+/)
                  .slice(0, 2)
                  .map((w) => w[0]?.toUpperCase() ?? '')
                  .join('')
            : '?';

    const hasTambahan =
        Boolean(peserta?.tglTMT) ||
        Boolean(peserta?.tglTAT) ||
        Boolean(peserta?.tglCetakKartu) ||
        Boolean(informasi.prolanisPRB) ||
        Boolean(informasi.dinsos) ||
        Boolean(informasi.noSKTM);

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
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={nomor}
                            inputMode="numeric"
                            placeholder={mode === 'nik' ? '16 digit NIK...' : '13 digit No Kartu...'}
                            onChange={(e) => setNomor(e.target.value)}
                            required
                        />
                    </label>

                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="peserta-tanggal">Tanggal Pelayanan</label>
                        <DateInput
                            id="peserta-tanggal"
                            name="tanggal"
                            className="mt-1 font-normal"
                            value={tanggal}
                            onChange={setTanggal}
                            clearable={false}
                            placeholder="Pilih tanggal pelayanan"
                        />
                    </div>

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
                    <div className="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                        {/* Header Ringkasan Peserta */}
                        <div className="flex flex-col gap-3 border-b border-slate-200 bg-slate-50/80 p-4 dark:border-slate-800 dark:bg-slate-800/40 sm:flex-row sm:items-center sm:justify-between">
                            <div className="flex items-center gap-3">
                                <div className="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-teal-600 text-sm font-bold text-white shadow-xs">
                                    {initials}
                                </div>
                                <div className="min-w-0">
                                    <h3 className="truncate text-base font-bold text-slate-900 dark:text-slate-100">
                                        {namaPeserta}
                                    </h3>
                                    <div className="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-600 dark:text-slate-300">
                                        <span>{sexLabel}</span>
                                        {Boolean(umur.umurSekarang) && (
                                            <>
                                                <span className="text-slate-300 dark:text-slate-600">•</span>
                                                <span>{String(umur.umurSekarang)}</span>
                                            </>
                                        )}
                                        <span className="text-slate-300 dark:text-slate-600">•</span>
                                        <span className="font-mono text-slate-700 dark:text-slate-200">
                                            No. Kartu: {String(peserta.noKartu ?? '-')}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div className="flex items-center gap-2 self-start sm:self-center">
                                <span
                                    className={`inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ${
                                        isAktif
                                            ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300'
                                            : 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300'
                                    }`}
                                >
                                    <span
                                        className={`h-2 w-2 rounded-full ${
                                            isAktif ? 'bg-emerald-500' : 'bg-rose-500'
                                        }`}
                                    />
                                    {statusKet}
                                    {statusKode && (
                                        <span className="font-mono text-[10px] opacity-75">({statusKode})</span>
                                    )}
                                </span>
                            </div>
                        </div>

                        {/* Detail Grid */}
                        <div className="grid gap-4 p-4 text-xs md:grid-cols-2">
                            {/* Identitas Peserta */}
                            <section className="rounded-lg border border-slate-100 bg-slate-50/50 p-3.5 dark:border-slate-800 dark:bg-slate-800/20">
                                <h4 className="mb-3 text-[11px] font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                    Identitas Peserta
                                </h4>
                                <dl className="grid gap-2.5 sm:grid-cols-2">
                                    <div>
                                        <dt className="text-slate-500 dark:text-slate-400">Nomor Kartu BPJS</dt>
                                        <dd className="mt-0.5 font-mono text-sm font-semibold text-teal-700 dark:text-teal-400">
                                            {String(peserta.noKartu ?? '-')}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt className="text-slate-500 dark:text-slate-400">NIK (KTP)</dt>
                                        <dd className="mt-0.5 font-mono text-sm font-semibold text-slate-800 dark:text-slate-100">
                                            {String(peserta.nik ?? '-')}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt className="text-slate-500 dark:text-slate-400">Tanggal Lahir</dt>
                                        <dd className="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                                            {peserta.tglLahir ? formatTanggalIndonesia(String(peserta.tglLahir)) : '-'}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt className="text-slate-500 dark:text-slate-400">Jenis Kelamin</dt>
                                        <dd className="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                                            {sexLabel}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt className="text-slate-500 dark:text-slate-400">No. Rekam Medis (MR)</dt>
                                        <dd className="mt-0.5 font-mono font-medium text-slate-800 dark:text-slate-100">
                                            {String(mr.noMR || '-')}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt className="text-slate-500 dark:text-slate-400">No. Telepon</dt>
                                        <dd className="mt-0.5 font-mono font-medium text-slate-800 dark:text-slate-100">
                                            {String(mr.noTelepon || '-')}
                                        </dd>
                                    </div>
                                </dl>
                            </section>

                            {/* Kepesertaan & Faskes */}
                            <section className="rounded-lg border border-slate-100 bg-slate-50/50 p-3.5 dark:border-slate-800 dark:bg-slate-800/20">
                                <h4 className="mb-3 text-[11px] font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                    Kepesertaan &amp; Faskes
                                </h4>
                                <dl className="grid gap-2.5 sm:grid-cols-2">
                                    <div>
                                        <dt className="text-slate-500 dark:text-slate-400">Hak Kelas Rawat</dt>
                                        <dd className="mt-0.5 font-semibold text-slate-800 dark:text-slate-100">
                                            {String(hakKelas.keterangan ?? '-')}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt className="text-slate-500 dark:text-slate-400">Jenis Peserta</dt>
                                        <dd className="mt-0.5 font-semibold text-slate-800 dark:text-slate-100">
                                            {String(jenisPeserta.keterangan ?? '-')}
                                        </dd>
                                    </div>
                                    <div className="sm:col-span-2">
                                        <dt className="text-slate-500 dark:text-slate-400">Faskes Tingkat 1 (FKTP)</dt>
                                        <dd className="mt-0.5 font-semibold text-slate-800 dark:text-slate-100">
                                            {String(provUmum.nmProvider ?? '-')}
                                            {Boolean(provUmum.kdProvider) && (
                                                <span className="ml-1.5 rounded bg-slate-200/70 px-1.5 py-0.5 font-mono text-[10px] font-normal text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                                                    {String(provUmum.kdProvider)}
                                                </span>
                                            )}
                                        </dd>
                                    </div>
                                    {hasTambahan && (
                                        <>
                                            {Boolean(peserta.tglTMT) && (
                                                <div>
                                                    <dt className="text-slate-500 dark:text-slate-400">TMT (Mulai Aktif)</dt>
                                                    <dd className="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                                                        {formatTanggalIndonesia(String(peserta.tglTMT))}
                                                    </dd>
                                                </div>
                                            )}
                                            {Boolean(peserta.tglTAT) && (
                                                <div>
                                                    <dt className="text-slate-500 dark:text-slate-400">TAT (Akhir Aktif)</dt>
                                                    <dd className="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                                                        {formatTanggalIndonesia(String(peserta.tglTAT))}
                                                    </dd>
                                                </div>
                                            )}
                                            {Boolean(peserta.tglCetakKartu) && (
                                                <div>
                                                    <dt className="text-slate-500 dark:text-slate-400">Tgl Cetak Kartu</dt>
                                                    <dd className="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                                                        {formatTanggalIndonesia(String(peserta.tglCetakKartu))}
                                                    </dd>
                                                </div>
                                            )}
                                            {Boolean(informasi.prolanisPRB) && (
                                                <div>
                                                    <dt className="text-slate-500 dark:text-slate-400">Prolanis PRB</dt>
                                                    <dd className="mt-0.5 font-medium text-amber-700 dark:text-amber-300">
                                                        {String(informasi.prolanisPRB)}
                                                    </dd>
                                                </div>
                                            )}
                                            {Boolean(informasi.dinsos) && (
                                                <div>
                                                    <dt className="text-slate-500 dark:text-slate-400">Dinsos</dt>
                                                    <dd className="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                                                        {String(informasi.dinsos)}
                                                    </dd>
                                                </div>
                                            )}
                                            {Boolean(informasi.noSKTM) && (
                                                <div>
                                                    <dt className="text-slate-500 dark:text-slate-400">No. SKTM</dt>
                                                    <dd className="mt-0.5 font-mono font-medium text-slate-800 dark:text-slate-100">
                                                        {String(informasi.noSKTM)}
                                                    </dd>
                                                </div>
                                            )}
                                        </>
                                    )}
                                </dl>
                            </section>
                        </div>
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
