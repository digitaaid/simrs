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
    };
    tableReady: boolean;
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

export default function TokenIndex({ pengaturan, tableReady }: Props) {
    const [activeTab, setActiveTab] = useState<'bridging' | 'koneksi'>('bridging');
    const [testing, setTesting] = useState(false);
    const [testResult, setTestResult] = useState<TestResult | null>(null);
    const { data, setData, post, processing, errors } = useForm(pengaturan);

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        post('/rilt/inacbg/token', { preserveScroll: true });
    };

    const handleTestKoneksi = async () => {
        setActiveTab('koneksi');
        setTesting(true);
        try {
            const res = await fetch('/rilt/inacbg/token/test-koneksi', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({}),
            });
            const json = await res.json();
            setTestResult(json);
        } catch {
            setTestResult({
                ok: false,
                code: 500,
                message: 'Gagal menghubungi server E-Klaim.',
                latency_ms: 0,
                checked_at: new Date().toLocaleString('id-ID'),
            });
        } finally {
            setTesting(false);
        }
    };

    return (
        <AppLayout
            title="INACBG / E-Klaim Token & Bridging"
            subtitle="Konfigurasi Web Service E-Klaim (ws.php) dan Key Enkripsi AES-256"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'INACBG' },
                { label: 'Token' },
            ]}
        >
            <Head title="INACBG Token" />

            {!tableReady && (
                <div className="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200">
                    Tabel <code className="font-mono">pengaturan_eklaims</code> belum dibuat di database. Jalankan{' '}
                    <code className="font-mono">php artisan migrate</code> terlebih dahulu.
                </div>
            )}

            <PageCard
                title="Pengaturan Bridging E-Klaim INACBG"
                subtitle="Atur URL Web Service E-Klaim, Kode RS, dan Key Enkripsi AES-256"
                actions={
                    <button
                        type="button"
                        disabled={testing}
                        onClick={handleTestKoneksi}
                        className={riltButtonSecondaryClass}
                    >
                        {testing ? 'Menguji Koneksi…' : 'Uji Koneksi E-Klaim'}
                    </button>
                }
            >
                <div className="mb-4 flex gap-2 border-b border-slate-200 pb-3 dark:border-slate-700">
                    <button
                        type="button"
                        onClick={() => setActiveTab('bridging')}
                        className={`rounded-lg px-3 py-1.5 text-xs font-semibold transition ${
                            activeTab === 'bridging'
                                ? 'bg-teal-600 text-white'
                                : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'
                        }`}
                    >
                        Konfigurasi Bridging
                    </button>
                    <button
                        type="button"
                        onClick={() => setActiveTab('koneksi')}
                        className={`rounded-lg px-3 py-1.5 text-xs font-semibold transition ${
                            activeTab === 'koneksi'
                                ? 'bg-teal-600 text-white'
                                : 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'
                        }`}
                    >
                        Hasil Uji Koneksi
                    </button>
                </div>

                {activeTab === 'bridging' ? (
                    <form onSubmit={handleSubmit} className="grid gap-4 sm:grid-cols-2">
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Nama Rumah Sakit *
                            <input
                                className={`${riltInputClass} mt-1`}
                                value={data.nama}
                                onChange={(e) => setData('nama', e.target.value)}
                            />
                            {errors.nama && <p className="mt-1 text-[11px] text-rose-600">{errors.nama}</p>}
                        </label>

                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Kode RS / Kode Tarif *
                            <input
                                className={`${riltInputClass} mt-1`}
                                value={data.kode}
                                onChange={(e) => setData('kode', e.target.value)}
                            />
                            {errors.kode && <p className="mt-1 text-[11px] text-rose-600">{errors.kode}</p>}
                        </label>

                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Base URL Web Service (ws.php) *
                            <input
                                className={`${riltInputClass} mt-1`}
                                value={data.baseUrl}
                                onChange={(e) => setData('baseUrl', e.target.value)}
                            />
                            {errors.baseUrl && <p className="mt-1 text-[11px] text-rose-600">{errors.baseUrl}</p>}
                        </label>

                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Auth URL (Opsional)
                            <input
                                className={`${riltInputClass} mt-1`}
                                value={data.authUrl}
                                onChange={(e) => setData('authUrl', e.target.value)}
                            />
                        </label>

                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            User Key / Coder NIK (Opsional)
                            <input
                                className={`${riltInputClass} mt-1`}
                                value={data.userKey}
                                onChange={(e) => setData('userKey', e.target.value)}
                            />
                        </label>

                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Key Enkripsi AES-256 (64 Hex) *
                            <input
                                type="password"
                                className={`${riltInputClass} mt-1`}
                                value={data.secretKey}
                                onChange={(e) => setData('secretKey', e.target.value)}
                            />
                            {errors.secretKey && <p className="mt-1 text-[11px] text-rose-600">{errors.secretKey}</p>}
                        </label>

                        <div className="sm:col-span-2">
                            <button type="submit" disabled={processing} className={riltButtonPrimaryClass}>
                                {processing ? 'Menyimpan…' : 'Simpan Pengaturan'}
                            </button>
                        </div>
                    </form>
                ) : (
                    <div>
                        {testResult ? (
                            <div
                                className={`rounded-lg border px-4 py-3 text-xs ${
                                    testResult.ok
                                        ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                                        : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200'
                                }`}
                            >
                                <div className="font-bold">
                                    [{testResult.ok ? 'TERHUBUNG' : 'GAGAL'}] Code {testResult.code} · {testResult.latency_ms} ms
                                </div>
                                <div className="mt-1">{testResult.message}</div>
                                <div className="mt-1 text-[11px] opacity-75">Diperiksa: {testResult.checked_at}</div>
                            </div>
                        ) : (
                            <div className="rounded-lg border border-slate-200 p-6 text-center text-xs text-slate-500 dark:border-slate-700">
                                Klik tombol <strong>Uji Koneksi E-Klaim</strong> untuk menguji koneksi ke server INACBG.
                            </div>
                        )}
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
