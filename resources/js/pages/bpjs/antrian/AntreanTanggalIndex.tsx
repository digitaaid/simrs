import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import {
    AntrianBpjsTable,
    type AntrianBpjsItem,
    type DokterRefItem,
    type PoliRefItem,
} from '@/components/bpjs/AntrianBpjsTable';
import { DateInput } from '@/components/ui/DateInput';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type Props = {
    tanggal: string;
    antrians: AntrianBpjsItem[];
    polikliniks?: PoliRefItem[];
    dokters?: DokterRefItem[];
    errorMsg: string | null;
};

export default function AntreanTanggalIndex({
    tanggal: initialTanggal,
    antrians,
    polikliniks = [],
    dokters = [],
    errorMsg,
}: Props) {
    const [tanggal, setTanggal] = useState(initialTanggal);
    const [loading, setLoading] = useState(false);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/bpjs/antrian/antreantanggal',
            { tanggal },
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
                    const rows = (page.props.antrians as AntrianBpjsItem[] | undefined) ?? [];
                    showRiltToast(
                        rows.length > 0 ? 'success' : 'info',
                        rows.length > 0
                            ? `Data antrian berhasil dimuat (${rows.length} antrean).`
                            : 'Proses selesai, tidak ada antrean pada tanggal ini.',
                    );
                },
                onError: () => showRiltToast('error', 'Gagal memuat data antrian per tanggal dari BPJS.'),
                onFinish: () => setLoading(false),
            },
        );
    };

    return (
        <AppLayout
            title="Antrian Per Tanggal BPJS"
            subtitle="Daftar antrean yang tercatat di server BPJS berdasarkan tanggal"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Antrian Per Tanggal' },
            ]}
        >
            <Head title="Antrian Per Tanggal BPJS" />

            <PageCard title="Antrian Per Tanggal" subtitle={`${antrians.length} antrean ditemukan`}>
                <form onSubmit={submit} className="mb-4 flex flex-wrap items-end gap-3">
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="antrean-tanggal-periksa">Tanggal Periksa</label>
                        <DateInput
                            id="antrean-tanggal-periksa"
                            className="mt-1 w-56 font-normal"
                            value={tanggal}
                            onChange={setTanggal}
                            clearable={false}
                            placeholder="Pilih tanggal..."
                        />
                    </div>
                    <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                        {loading ? 'Mencari…' : 'Cari Antrean'}
                    </button>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <AntrianBpjsTable
                    antrians={antrians}
                    polikliniks={polikliniks}
                    dokters={dokters}
                    showSumber
                    emptyMessage="Belum ada data antrean untuk tanggal ini."
                />
            </PageCard>
        </AppLayout>
    );
}
