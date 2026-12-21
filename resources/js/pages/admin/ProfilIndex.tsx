import { router, usePage } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    profile: {
        name: string;
        username: string;
        email: string;
        phone: string | null;
    };
    twoFactor: {
        enabled: boolean;
        confirmed_at: string | null;
        recovery_codes: string[];
        pending_secret: string | null;
        qr_code_svg: string | null;
    };
}

export default function ProfilIndex({ profile, twoFactor }: Props) {
    const { errors } = usePage().props as unknown as { errors: Record<string, string> };
    const [tab, setTab] = useState<'akun' | 'keamanan'>('akun');
    const [form, setForm] = useState({
        name: profile.name ?? '',
        username: profile.username ?? '',
        email: profile.email ?? '',
        phone: profile.phone ?? '',
        password: '',
    });
    const [code, setCode] = useState('');
    const [disablePassword, setDisablePassword] = useState('');
    const [busy, setBusy] = useState(false);
    const [confirmAction, setConfirmAction] = useState<'save' | 'disable2fa' | null>(null);

    const opts = {
        preserveScroll: true,
        onStart: () => setBusy(true),
        onFinish: () => setBusy(false),
    };

    const save = (e: FormEvent) => {
        e.preventDefault();
        setConfirmAction('save');
    };

    const confirm2fa = (e: FormEvent) => {
        e.preventDefault();
        router.post('/rilt/profil/2fa/confirm', { code }, { ...opts, onSuccess: () => setCode('') });
    };

    const disable2fa = (e: FormEvent) => {
        e.preventDefault();
        setConfirmAction('disable2fa');
    };

    const executeConfirm = () => {
        if (confirmAction === 'save') {
            router.put('/rilt/profil', form, {
                ...opts,
                onSuccess: () => setForm((f) => ({ ...f, password: '' })),
                onFinish: () => {
                    setBusy(false);
                    setConfirmAction(null);
                },
            });
        } else if (confirmAction === 'disable2fa') {
            router.post(
                '/rilt/profil/2fa/disable',
                { password: disablePassword },
                {
                    ...opts,
                    onSuccess: () => setDisablePassword(''),
                    onFinish: () => {
                        setBusy(false);
                        setConfirmAction(null);
                    },
                },
            );
        }
    };

    const tabClass = (active: boolean) =>
        `cursor-pointer border-b-2 px-3 py-2 text-xs font-semibold ${
            active
                ? 'border-teal-600 text-teal-700 dark:text-teal-400'
                : 'border-transparent text-slate-500 hover:text-slate-700'
        }`;

    return (
        <AppLayout title="Profil">
            <PageCard
                title="Profil"
                badge={
                    <span
                        className={`rounded-full px-2 py-0.5 text-[10px] font-semibold ${
                            twoFactor.enabled
                                ? 'bg-emerald-100 text-emerald-700'
                                : 'bg-slate-200 text-slate-600'
                        }`}
                    >
                        2FA {twoFactor.enabled ? 'Aktif' : 'Nonaktif'}
                    </span>
                }
            >
                <div className="mb-4 flex gap-1 border-b border-slate-200 dark:border-slate-800">
                    <button type="button" className={tabClass(tab === 'akun')} onClick={() => setTab('akun')}>
                        Akun
                    </button>
                    <button
                        type="button"
                        className={tabClass(tab === 'keamanan')}
                        onClick={() => setTab('keamanan')}
                    >
                        Keamanan &amp; 2FA
                    </button>
                </div>

                {tab === 'akun' && (
                    <form onSubmit={save} className="grid max-w-xl gap-3">
                        <FormField label="Nama" htmlFor="name" required error={errors.name}>
                            <input
                                id="name"
                                className={riltInputClass}
                                value={form.name}
                                onChange={(e) => setForm({ ...form, name: e.target.value })}
                            />
                        </FormField>
                        <FormField label="Username" htmlFor="username" required error={errors.username}>
                            <input
                                id="username"
                                className={riltInputClass}
                                value={form.username}
                                onChange={(e) => setForm({ ...form, username: e.target.value })}
                            />
                        </FormField>
                        <FormField label="Phone" htmlFor="phone" error={errors.phone}>
                            <input
                                id="phone"
                                className={riltInputClass}
                                value={form.phone}
                                onChange={(e) => setForm({ ...form, phone: e.target.value })}
                            />
                        </FormField>
                        <FormField label="Email" htmlFor="email" required error={errors.email}>
                            <input
                                id="email"
                                type="email"
                                className={riltInputClass}
                                value={form.email}
                                onChange={(e) => setForm({ ...form, email: e.target.value })}
                            />
                        </FormField>
                        <FormField
                            label="Password"
                            htmlFor="password"
                            error={errors.password}
                            hint="Isi apabila ingin merubah password"
                        >
                            <input
                                id="password"
                                type="password"
                                autoComplete="new-password"
                                className={riltInputClass}
                                value={form.password}
                                onChange={(e) => setForm({ ...form, password: e.target.value })}
                            />
                        </FormField>
                        <div>
                            <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                                Simpan
                            </button>
                        </div>
                    </form>
                )}

                {tab === 'keamanan' && (
                    <div className="grid max-w-2xl gap-4">
                        <p className="text-xs text-slate-500">
                            Lindungi akun Anda (khususnya akun Administrator / Privileged) menggunakan kode 6
                            digit dari aplikasi Authenticator seperti Google Authenticator atau Authy.
                        </p>

                        {twoFactor.enabled ? (
                            <>
                                <div className="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-emerald-800">
                                    <strong>2FA Aktif</strong>
                                    {twoFactor.confirmed_at && <> sejak {twoFactor.confirmed_at}</>}.
                                </div>

                                {twoFactor.recovery_codes.length > 0 && (
                                    <div className="rounded-lg border border-amber-300 p-3">
                                        <h3 className="mb-2 text-xs font-semibold">
                                            Recovery Codes (Simpan di tempat aman)
                                        </h3>
                                        <div className="grid grid-cols-2 gap-2 md:grid-cols-4">
                                            {twoFactor.recovery_codes.map((rc) => (
                                                <code
                                                    key={rc}
                                                    className="rounded border border-slate-200 bg-slate-50 p-1 text-center text-xs dark:bg-slate-800"
                                                >
                                                    {rc}
                                                </code>
                                            ))}
                                        </div>
                                    </div>
                                )}

                                <form onSubmit={disable2fa} className="rounded-lg border border-slate-200 p-3">
                                    <FormField
                                        label="Nonaktifkan 2FA"
                                        htmlFor="disable-password"
                                        error={errors.password}
                                    >
                                        <div className="flex max-w-sm gap-2">
                                            <input
                                                id="disable-password"
                                                type="password"
                                                autoComplete="current-password"
                                                className={riltInputClass}
                                                placeholder="Masukkan password Anda untuk konfirmasi"
                                                value={disablePassword}
                                                onChange={(e) => setDisablePassword(e.target.value)}
                                            />
                                            <button
                                                type="submit"
                                                disabled={busy}
                                                className="inline-flex min-h-9 shrink-0 cursor-pointer items-center rounded-lg bg-rose-600 px-3 text-xs font-medium text-white hover:bg-rose-500 disabled:opacity-60"
                                            >
                                                Nonaktifkan 2FA
                                            </button>
                                        </div>
                                    </FormField>
                                </form>
                            </>
                        ) : twoFactor.pending_secret && twoFactor.qr_code_svg ? (
                            <div className="grid items-start gap-4 md:grid-cols-3">
                                <div className="text-center">
                                    <div
                                        className="inline-block rounded border border-slate-200 bg-white p-2"
                                        dangerouslySetInnerHTML={{ __html: twoFactor.qr_code_svg }}
                                    />
                                    <div className="mt-2 text-xs text-slate-500">
                                        Secret Key: <code>{twoFactor.pending_secret}</code>
                                    </div>
                                </div>
                                <form onSubmit={confirm2fa} className="grid gap-2 md:col-span-2">
                                    <ol className="list-decimal pl-4 text-xs">
                                        <li>Buka aplikasi Google Authenticator atau Authy di ponsel Anda.</li>
                                        <li>Scan QR Code (atau masukkan Secret Key secara manual).</li>
                                        <li>Masukkan 6 digit kode yang muncul di aplikasi untuk mengaktifkan 2FA:</li>
                                    </ol>
                                    <FormField label="Kode OTP" htmlFor="otp" error={errors.code}>
                                        <input
                                            id="otp"
                                            inputMode="numeric"
                                            maxLength={6}
                                            autoComplete="one-time-code"
                                            className={`${riltInputClass} max-w-xs`}
                                            placeholder="Masukkan 6 digit kode OTP"
                                            value={code}
                                            onChange={(e) => setCode(e.target.value)}
                                        />
                                    </FormField>
                                    <div className="flex gap-2">
                                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                                            Aktifkan 2FA
                                        </button>
                                        <button
                                            type="button"
                                            disabled={busy}
                                            className={riltButtonSecondaryClass}
                                            onClick={() => router.post('/rilt/profil/2fa/cancel', {}, opts)}
                                        >
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        ) : (
                            <div>
                                <button
                                    type="button"
                                    disabled={busy}
                                    className={riltButtonPrimaryClass}
                                    onClick={() => router.post('/rilt/profil/2fa/start', {}, opts)}
                                >
                                    Mulai Aktivasi 2FA
                                </button>
                            </div>
                        )}
                    </div>
                )}
            </PageCard>

            <ConfirmDialog
                open={Boolean(confirmAction)}
                onClose={() => setConfirmAction(null)}
                onConfirm={executeConfirm}
                title={confirmAction === 'disable2fa' ? 'Nonaktifkan 2FA' : 'Simpan Profil'}
                message={
                    confirmAction === 'disable2fa'
                        ? 'Yakin ingin menonaktifkan 2FA pada akun ini?'
                        : `Apakah anda ingin menyimpan data profil ${profile.name} ?`
                }
                confirmLabel={confirmAction === 'disable2fa' ? 'Ya, Nonaktifkan' : 'Ya, Simpan'}
                variant={confirmAction === 'disable2fa' ? 'danger' : 'primary'}
                loading={busy}
            />
        </AppLayout>
    );
}
