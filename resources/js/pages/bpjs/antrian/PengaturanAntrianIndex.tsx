import { Head, useForm } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { CheckIcon, CopyIcon, EyeIcon, EyeOffIcon } from '@/components/layout/Icons';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type Props = {
    pengaturan: {
        nama: string;
        kode: string;
        baseUrl: string;
        authUrl: string;
        userKey: string;
        secretKey: string;
        syncron_antrian: boolean;
    };
    credentials: {
        hasUserKey: boolean;
        hasSecretKey: boolean;
        maskedUserKey: string;
        maskedSecretKey: string;
        canReveal: boolean;
    };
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

async function copyTextToClipboard(text: string): Promise<void> {
    if (window.isSecureContext && navigator.clipboard?.writeText) {
        try {
            await navigator.clipboard.writeText(text);
            return;
        } catch {
            // Lanjut ke fallback execCommand untuk kompatibilitas browser/context.
        }
    }

    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.top = '-9999px';
    textarea.style.left = '-9999px';
    textarea.style.opacity = '0';

    document.body.appendChild(textarea);
    const activeEl = document.activeElement as HTMLElement | null;

    try {
        textarea.focus();
        textarea.select();
        textarea.setSelectionRange(0, text.length);

        const ok = document.execCommand('copy');
        if (!ok) {
            throw new Error('execCommand copy gagal');
        }
    } finally {
        document.body.removeChild(textarea);
        activeEl?.focus?.();
    }
}

async function requestRevealCredential(
    field: 'userKey' | 'secretKey',
    action: 'lihat' | 'salin',
): Promise<string> {
    const res = await fetch('/bpjs/antrian/pengaturan/reveal-kredensial', {
        method: 'POST',
        headers: csrfHeaders(),
        body: JSON.stringify({ field, action }),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json?.ok || typeof json?.value !== 'string') {
        throw new Error(json?.message || 'Tidak dapat memuat nilai kredensial.');
    }
    return json.value;
}

function MaskedSecretField({
    id,
    fieldKey,
    label,
    value,
    hasSaved,
    maskedPreview,
    canReveal,
    error,
    onChange,
}: {
    id: string;
    fieldKey: 'userKey' | 'secretKey';
    label: string;
    value: string;
    hasSaved: boolean;
    maskedPreview: string;
    canReveal: boolean;
    error?: string;
    onChange: (next: string) => void;
}) {
    const [revealed, setRevealed] = useState(false);
    const [revealedValue, setRevealedValue] = useState<string | null>(null);
    const [loadingAction, setLoadingAction] = useState<'lihat' | 'salin' | null>(null);
    const [copied, setCopied] = useState(false);

    const toggleReveal = async () => {
        if (revealed) {
            setRevealed(false);
            setRevealedValue(null);
            return;
        }
        if (!hasSaved) return;
        setLoadingAction('lihat');
        try {
            const secret = await requestRevealCredential(fieldKey, 'lihat');
            setRevealedValue(secret);
            setRevealed(true);
        } catch (err) {
            showRiltToast(
                'error',
                err instanceof Error ? err.message : `Gagal menampilkan ${label}.`,
            );
        } finally {
            setLoadingAction(null);
        }
    };

    const handleCopy = async () => {
        const valueToCopy = value.trim() !== '' ? value : revealedValue;
        setLoadingAction('salin');
        try {
            const secret = valueToCopy ?? (await requestRevealCredential(fieldKey, 'salin'));
            await copyTextToClipboard(secret);
            setCopied(true);
            showRiltToast('success', `${label} berhasil disalin.`);
            window.setTimeout(() => setCopied(false), 1500);
        } catch (err) {
            showRiltToast(
                'error',
                err instanceof Error ? err.message : `Gagal menyalin ${label}.`,
            );
        } finally {
            setLoadingAction(null);
        }
    };

    return (
        <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
            <label htmlFor={id} className="block">
                {label} {!hasSaved ? '*' : ''}
            </label>
            <div className="mt-1 flex items-center gap-2">
                <input
                    id={id}
                    type="password"
                    value={value}
                    onChange={(e) => onChange(e.target.value)}
                    placeholder={
                        hasSaved
                            ? `Tersimpan (${maskedPreview}) — kosongkan jika tidak diubah`
                            : `Masukkan ${label}...`
                    }
                    className={`${riltInputClass} flex-1 font-mono`}
                    autoComplete="new-password"
                />
                {hasSaved && canReveal && (
                    <>
                        <button
                            type="button"
                            disabled={loadingAction !== null}
                            onClick={toggleReveal}
                            title={revealed ? `Sembunyikan ${label}` : `Tampilkan ${label}`}
                            aria-label={revealed ? `Sembunyikan ${label}` : `Tampilkan ${label}`}
                            className="inline-flex h-[34px] w-[34px] shrink-0 cursor-pointer items-center justify-center rounded-md border border-slate-300 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-slate-100"
                        >
                            {revealed ? <EyeOffIcon className="h-4 w-4" /> : <EyeIcon className="h-4 w-4" />}
                        </button>
                        <button
                            type="button"
                            disabled={loadingAction !== null}
                            onClick={handleCopy}
                            title={copied ? `${label} tersalin` : `Salin ${label}`}
                            aria-label={copied ? `${label} tersalin` : `Salin ${label}`}
                            className={`inline-flex h-[34px] w-[34px] shrink-0 cursor-pointer items-center justify-center rounded-md border transition disabled:cursor-not-allowed disabled:opacity-50 ${
                                copied
                                    ? 'border-emerald-300 bg-emerald-50 text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300'
                                    : 'border-slate-300 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-slate-100'
                            }`}
                        >
                            {copied ? <CheckIcon className="h-4 w-4" /> : <CopyIcon className="h-4 w-4" />}
                        </button>
                    </>
                )}
            </div>
            {revealed && revealedValue && (
                <div className="mt-1.5 rounded border border-amber-200 bg-amber-50 px-2.5 py-1.5 font-mono text-[11px] break-all text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200">
                    {revealedValue}
                </div>
            )}
            {hasSaved && !canReveal && (
                <p className="mt-1 text-[11px] font-normal text-slate-500">
                    Nilai tersimpan ter-mask ({maskedPreview}). Hanya Super Admin yang dapat melihat/menyalin nilai penuh.
                </p>
            )}
            {error && <p className="mt-1 text-[11px] text-rose-600">{error}</p>}
        </div>
    );
}

export default function PengaturanAntrianIndex({ pengaturan, credentials }: Props) {
    const { data, setData, post, processing, errors } = useForm(pengaturan);
    const [testing, setTesting] = useState(false);
    const [testResult, setTestResult] = useState<TestResult | null>(null);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        post('/bpjs/antrian/pengaturan', {
            preserveScroll: true,
            onSuccess: () => {
                setData('userKey', '');
                setData('secretKey', '');
            },
        });
    };

    const runTest = async () => {
        setTesting(true);
        try {
            const res = await fetch('/bpjs/antrian/pengaturan/test-koneksi', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({}),
            });
            const json: TestResult = await res.json();
            setTestResult(json);
            showRiltToast(
                json.ok ? 'success' : 'error',
                json.ok
                    ? `Koneksi Antrian BPJS berhasil (${json.latency_ms} ms).`
                    : `Tes koneksi gagal: ${json.message}`,
            );
        } catch {
            showRiltToast('error', 'Gagal menghubungi endpoint tes koneksi Antrian BPJS.');
        } finally {
            setTesting(false);
        }
    };

    return (
        <AppLayout
            title="Pengaturan Antrian BPJS"
            subtitle="Konfigurasi kredensial Web Service Antrian Online BPJS & uji koneksi"
            breadcrumbs={[
                { label: 'Beranda', href: '/home' },
                { label: 'Antrian BPJS' },
                { label: 'Pengaturan' },
            ]}
        >
            <Head title="Pengaturan Antrian BPJS" />

            <PageCard
                title="Konfigurasi Bridging Antrian BPJS"
                subtitle="Atur Cons ID, Secret Key, User Key, Base URL, dan sinkronisasi antrian"
                actions={
                    <button
                        type="button"
                        disabled={testing}
                        onClick={runTest}
                        className={riltButtonSecondaryClass}
                    >
                        {testing ? 'Menguji Koneksi…' : 'Tes Koneksi Antrian BPJS'}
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
                        Cons ID (Kode) *
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={data.kode}
                            onChange={(e) => setData('kode', e.target.value)}
                        />
                        {errors.kode && <p className="mt-1 text-[11px] text-rose-600">{errors.kode}</p>}
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Base URL Antrian *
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

                    <MaskedSecretField
                        id="user-key-input"
                        fieldKey="userKey"
                        label="User Key"
                        value={data.userKey}
                        hasSaved={credentials.hasUserKey}
                        maskedPreview={credentials.maskedUserKey}
                        canReveal={credentials.canReveal}
                        error={errors.userKey}
                        onChange={(val) => setData('userKey', val)}
                    />

                    <MaskedSecretField
                        id="secret-key-input"
                        fieldKey="secretKey"
                        label="Secret Key"
                        value={data.secretKey}
                        hasSaved={credentials.hasSecretKey}
                        maskedPreview={credentials.maskedSecretKey}
                        canReveal={credentials.canReveal}
                        error={errors.secretKey}
                        onChange={(val) => setData('secretKey', val)}
                    />

                    <label className="flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                        <input
                            type="checkbox"
                            checked={data.syncron_antrian}
                            onChange={(e) => setData('syncron_antrian', e.target.checked)}
                        />
                        Aktifkan Sinkronisasi Antrian Otomatis ke BPJS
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
