import { Head, useForm } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type Props = {
    pengaturan: {
        nama: string;
        kode: string;
        baseUrl: string;
        authUrl: string;
        userKey: string;
        secretKey: string;
        phone: string;
        email: string;
        url: string;
        address: string;
        postalCode: string;
    };
    hasToken: boolean;
};

type TestResult = {
    ok: boolean;
    code: number;
    message: string;
    latency_ms: number;
    checked_at: string;
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function PengaturanSatusehatIndex({ pengaturan, hasToken }: Props) {
    const { data, setData, post, processing, errors } = useForm(pengaturan);
    const [testing, setTesting] = useState(false);
    const [testResult, setTestResult] = useState<TestResult | null>(null);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        post('/rilt/satusehat/pengaturan', { preserveScroll: true });
    };

    const runTest = async () => {
        setTesting(true);
        try {
            const res = await fetch('/rilt/satusehat/pengaturan/test-koneksi', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({}),
            });
            const json = await res.json();
            setTestResult(json);
        } finally {
            setTesting(false);
        }
    };

    return (
        <AppLayout
            title="Pengaturan Satu Sehat"
            subtitle="Konfigurasi OAuth2 & Organization ID Satu Sehat Kemenkes"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Satu Sehat' },
                { label: 'Pengaturan' },
            ]}
        >
            <Head title="Pengaturan Satu Sehat" />

            <PageCard
                title="Konfigurasi Bridging Satu Sehat"
                subtitle={hasToken ? 'Token OAuth2 saat ini aktif di cache' : 'Belum ada token aktif di cache'}
                actions={
                    <button
                        type="button"
                        disabled={testing}
                        onClick={runTest}
                        className={riltButtonSecondaryClass}
                    >
                        {testing ? 'Menguji Koneksi…' : 'Tes Koneksi OAuth2'}
                    </button>
                }
            >
                {testResult && (
                    <div
                        className={`mb-4 rounded-lg border px-3 py-2 text-xs ${
                            testResult.ok
                                ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                                : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200'
                        }`}
                    >
                        <div className="font-semibold">
                            [{testResult.ok ? 'TERHUBUNG' : 'GAGAL'}] Code {testResult.code} · {testResult.latency_ms} ms
                        </div>
                        <div className="mt-1">{testResult.message}</div>
                    </div>
                )}

                <form onSubmit={submit} className="grid gap-4 sm:grid-cols-2">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Nama Faskes *
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.nama}
                            onChange={(e) => setData('nama', e.target.value)}
                        />
                        {errors.nama && <p className="mt-1 text-[11px] text-rose-600">{errors.nama}</p>}
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Organization ID (Kode) *
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.kode}
                            onChange={(e) => setData('kode', e.target.value)}
                        />
                        {errors.kode && <p className="mt-1 text-[11px] text-rose-600">{errors.kode}</p>}
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Base URL FHIR *
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.baseUrl}
                            onChange={(e) => setData('baseUrl', e.target.value)}
                        />
                        {errors.baseUrl && <p className="mt-1 text-[11px] text-rose-600">{errors.baseUrl}</p>}
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Auth URL OAuth2 *
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.authUrl}
                            onChange={(e) => setData('authUrl', e.target.value)}
                        />
                        {errors.authUrl && <p className="mt-1 text-[11px] text-rose-600">{errors.authUrl}</p>}
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Client ID (User Key) *
                        <input
                            type="password"
                            className={`${riltInputClass} mt-1`}
                            value={data.userKey}
                            onChange={(e) => setData('userKey', e.target.value)}
                        />
                        {errors.userKey && <p className="mt-1 text-[11px] text-rose-600">{errors.userKey}</p>}
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Client Secret (Secret Key) *
                        <input
                            type="password"
                            className={`${riltInputClass} mt-1`}
                            value={data.secretKey}
                            onChange={(e) => setData('secretKey', e.target.value)}
                        />
                        {errors.secretKey && <p className="mt-1 text-[11px] text-rose-600">{errors.secretKey}</p>}
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Telepon
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.phone}
                            onChange={(e) => setData('phone', e.target.value)}
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Email
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Website URL
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.url}
                            onChange={(e) => setData('url', e.target.value)}
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kode Pos
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.postalCode}
                            onChange={(e) => setData('postalCode', e.target.value)}
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                        Alamat Faskes
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.address}
                            onChange={(e) => setData('address', e.target.value)}
                        />
                    </label>

                    <div className="sm:col-span-2">
                        <button type="submit" disabled={processing} className={riltButtonPrimaryClass}>
                            {processing ? 'Menyimpan…' : 'Simpan Pengaturan'}
                        </button>
                    </div>
                </form>
            </PageCard>
        </AppLayout>
    );
}
