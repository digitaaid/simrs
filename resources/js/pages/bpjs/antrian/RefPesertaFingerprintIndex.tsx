import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type Props = {
    filters: {
        identitas: string;
        noidentitas: string;
    };
    peserta: {
        nik: string;
        nomorkartu: string;
        tgllahir: string;
        daftarfp: string | number;
    } | null;
    errorMsg: string | null;
};

export default function RefPesertaFingerprintIndex({ filters, peserta, errorMsg }: Props) {
    const [identitas, setIdentitas] = useState(filters.identitas);
    const [noidentitas, setNoidentitas] = useState(filters.noidentitas);
    const [loading, setLoading] = useState(false);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/bpjs/antrian/refpeserta-fingerprint',
            { identitas, noidentitas },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setLoading(true),
                onSuccess: (page) => {
                    const nextError = (page.props.errorMsg as string | null | undefined) ?? null;
                    if (nextError) {
                        showRiltToast('error', nextError);
                        return;
                    }
                    const nextPeserta = page.props.peserta as Props['peserta'];
                    if (nextPeserta) {
                        showRiltToast('success', 'Status fingerprint peserta berhasil dimuat.');
                    } else {
                        showRiltToast('info', 'Proses selesai, data fingerprint peserta tidak ditemukan.');
                    }
                },
                onError: () => showRiltToast('error', 'Gagal memeriksa status fingerprint peserta.'),
                onFinish: () => setLoading(false),
            },
        );
    };

    return (
        <AppLayout
            title="Peserta Fingerprint BPJS"
            subtitle="Cek status pendaftaran sidik jari (fingerprint) peserta JKN"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Peserta Fingerprint' },
            ]}
        >
            <Head title="Peserta Fingerprint BPJS" />

            <PageCard title="Cek Status Fingerprint Peserta" subtitle="Cari berdasarkan Nomor Kartu BPJS (noka) atau NIK">
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Jenis Identitas
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={identitas}
                            onChange={(e) => setIdentitas(e.target.value)}
                        >
                            <option value="noka">Nomor Kartu BPJS (noka)</option>
                            <option value="nik">NIK (KTP)</option>
                        </select>
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Nomor Identitas
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={noidentitas}
                            placeholder="Masukkan nomor kartu atau NIK..."
                            onChange={(e) => setNoidentitas(e.target.value)}
                            required
                        />
                    </label>

                    <div className="flex items-end">
                        <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                            {loading ? 'Memeriksa…' : 'Cek Fingerprint'}
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                {peserta && (
                    <div className="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <div className="text-[11px] text-slate-500">Nomor Kartu BPJS</div>
                            <div className="mt-0.5 font-mono text-sm font-semibold">{peserta.nomorkartu}</div>
                        </div>
                        <div>
                            <div className="text-[11px] text-slate-500">NIK</div>
                            <div className="mt-0.5 font-mono text-sm font-semibold">{peserta.nik}</div>
                        </div>
                        <div>
                            <div className="text-[11px] text-slate-500">Tanggal Lahir</div>
                            <div className="mt-0.5 text-sm font-semibold">{peserta.tgllahir}</div>
                        </div>
                        <div>
                            <div className="text-[11px] text-slate-500">Status Daftar Fingerprint</div>
                            <div className="mt-0.5 text-sm font-bold text-teal-700 dark:text-teal-400">
                                {String(peserta.daftarfp) === '1' ? 'Sudah Terdaftar (1)' : String(peserta.daftarfp)}
                            </div>
                        </div>
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
