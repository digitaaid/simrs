import { Head, router } from '@inertiajs/react';
import { useState } from 'react';
import {
    AntrianBpjsTable,
    type AntrianBpjsItem,
    type DokterRefItem,
    type PoliRefItem,
} from '@/components/bpjs/AntrianBpjsTable';
import { BatalAntreanModal } from '@/components/bpjs/BatalAntreanModal';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type Props = {
    antrians: AntrianBpjsItem[];
    polikliniks?: PoliRefItem[];
    dokters?: DokterRefItem[];
    errorMsg: string | null;
};

export default function AntreanBelumLayaniIndex({
    antrians,
    polikliniks = [],
    dokters = [],
    errorMsg,
}: Props) {
    const [loading, setLoading] = useState(false);
    const [batalItem, setBatalItem] = useState<AntrianBpjsItem | null>(null);

    const reload = () => {
        router.reload({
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
                        ? `Antrian belum dilayani berhasil dimuat (${rows.length} antrean).`
                        : 'Proses selesai, tidak ada antrean yang belum dilayani.',
                );
            },
            onError: () => showRiltToast('error', 'Gagal memuat ulang antrian belum dilayani dari BPJS.'),
            onFinish: () => setLoading(false),
        });
    };

    return (
        <AppLayout
            title="Antrian Belum Dilayani BPJS"
            subtitle="Daftar antrean aktif di server BPJS yang belum selesai dilayani"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Belum Dilayani' },
            ]}
        >
            <Head title="Antrian Belum Dilayani BPJS" />

            <PageCard
                title="Antrian Belum Dilayani"
                subtitle={`${antrians.length} antrean aktif`}
                actions={
                    <button type="button" disabled={loading} onClick={reload} className={riltButtonPrimaryClass}>
                        {loading ? 'Memuat…' : 'Muat Ulang'}
                    </button>
                }
            >
                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <AntrianBpjsTable
                    antrians={antrians}
                    polikliniks={polikliniks}
                    dokters={dokters}
                    showTanggal
                    emptyMessage="Tidak ada antrean yang belum dilayani."
                    onBatal={(item) => setBatalItem(item)}
                />
            </PageCard>

            <BatalAntreanModal
                open={batalItem !== null}
                kodebooking={String(batalItem?.kodebooking ?? '')}
                labelPasien={batalItem?.nama?.trim() || undefined}
                onClose={() => setBatalItem(null)}
                onSuccess={reload}
            />
        </AppLayout>
    );
}
