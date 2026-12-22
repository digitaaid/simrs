import { Head, useForm } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import { Combobox, ComboboxOption } from '@/components/ui/Combobox';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type WilayahOption = {
    code: string;
    name: string;
};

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
        province: string;
        city: string;
        district: string;
        village: string;
    };
    credentials: {
        hasUserKey: boolean;
        hasSecretKey: boolean;
        maskedUserKey: string;
        maskedSecretKey: string;
        canRevealCredentials: boolean;
    };
    wilayah: {
        provinsis: WilayahOption[];
        kabupatens: WilayahOption[];
        kecamatans: WilayahOption[];
        desas: WilayahOption[];
    };
    token: string | null;
    hasToken: boolean;
};

type TestResult = {
    ok: boolean;
    status?: number;
    code: number;
    title?: string;
    message: string;
    response?: unknown;
    token?: string | null;
    latency_ms: number;
    checked_at: string;
};

type TabKey = 'briding' | 'koneksi';

type CredentialField = 'userKey' | 'secretKey';

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function PengaturanSatusehatIndex({
    pengaturan,
    credentials,
    wilayah,
    token: initialToken,
    hasToken: initialHasToken,
}: Props) {
    const { data, setData, post, processing, errors } = useForm(pengaturan);

    const [activeTab, setActiveTab] = useState<TabKey>('briding');
    const [currentToken, setCurrentToken] = useState<string | null>(
        initialToken ?? (initialHasToken ? 'Token aktif tersimpan' : null),
    );
    const [testingAction, setTestingAction] = useState<'token' | 'koneksi' | 'patient' | null>(null);
    const [testResult, setTestResult] = useState<TestResult | null>(null);
    const [testNik, setTestNik] = useState('9271060312000001');

    const [kabupatens, setKabupatens] = useState<WilayahOption[]>(wilayah.kabupatens);
    const [kecamatans, setKecamatans] = useState<WilayahOption[]>(wilayah.kecamatans);
    const [desas, setDesas] = useState<WilayahOption[]>(wilayah.desas);
    const [loadingWilayah, setLoadingWilayah] = useState<string | null>(null);

    const [revealedValues, setRevealedValues] = useState<Partial<Record<CredentialField, string>>>({});
    const [revealingField, setRevealingField] = useState<CredentialField | null>(null);
    const [credentialError, setCredentialError] = useState<string | null>(null);

    const provinceOptions = useMemo<ComboboxOption[]>(
        () => wilayah.provinsis.map((item) => ({ value: item.code, label: item.name })),
        [wilayah.provinsis],
    );
    const cityOptions = useMemo<ComboboxOption[]>(
        () => kabupatens.map((item) => ({ value: item.code, label: item.name })),
        [kabupatens],
    );
    const districtOptions = useMemo<ComboboxOption[]>(
        () => kecamatans.map((item) => ({ value: item.code, label: item.name })),
        [kecamatans],
    );
    const villageOptions = useMemo<ComboboxOption[]>(
        () => desas.map((item) => ({ value: item.code, label: item.name })),
        [desas],
    );

    const isTesting = testingAction !== null;

    const submit = (e?: FormEvent) => {
        if (e) {
            e.preventDefault();
        }
        if (!window.confirm('Apakah anda ingin menyimpan data pengaturan Satu Sehat ?')) {
            return;
        }
        post('/rilt/satusehat/pengaturan', {
            preserveScroll: true,
            onSuccess: () => {
                setData((prev) => ({ ...prev, userKey: '', secretKey: '' }));
                setRevealedValues({});
            },
        });
    };

    const fetchWilayah = async (
        level: 'kabupaten' | 'kecamatan' | 'kelurahan',
        parentCode: string,
    ): Promise<WilayahOption[]> => {
        if (!parentCode) {
            return [];
        }
        setLoadingWilayah(level);
        try {
            const params = new URLSearchParams({ level, parent_code: parentCode });
            const res = await fetch(`/rilt/satusehat/pengaturan/wilayah?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) {
                return [];
            }
            const json = await res.json();
            return Array.isArray(json.items) ? json.items : [];
        } finally {
            setLoadingWilayah(null);
        }
    };

    const handleProvinceChange = async (value: string) => {
        setData((prev) => ({
            ...prev,
            province: value,
            city: '',
            district: '',
            village: '',
        }));
        setKecamatans([]);
        setDesas([]);
        const items = await fetchWilayah('kabupaten', value);
        setKabupatens(items);
    };

    const handleCityChange = async (value: string) => {
        setData((prev) => ({
            ...prev,
            city: value,
            district: '',
            village: '',
        }));
        setDesas([]);
        const items = await fetchWilayah('kecamatan', value);
        setKecamatans(items);
    };

    const handleDistrictChange = async (value: string) => {
        setData((prev) => ({
            ...prev,
            district: value,
            village: '',
        }));
        const items = await fetchWilayah('kelurahan', value);
        setDesas(items);
    };

    const toggleRevealCredential = async (field: CredentialField) => {
        setCredentialError(null);
        if (revealedValues[field]) {
            setRevealedValues((prev) => {
                const next = { ...prev };
                delete next[field];
                return next;
            });
            return;
        }

        setRevealingField(field);
        try {
            const res = await fetch('/rilt/satusehat/pengaturan/reveal-credential', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ field }),
            });
            const json = await res.json();
            if (res.ok && json.ok && typeof json.value === 'string') {
                setRevealedValues((prev) => ({ ...prev, [field]: json.value }));
            } else {
                setCredentialError(json.message ?? 'Gagal menampilkan kredensial.');
            }
        } catch {
            setCredentialError('Terjadi kesalahan saat meminta nilai kredensial.');
        } finally {
            setRevealingField(null);
        }
    };

    const runEndpointTest = async (
        action: 'token' | 'koneksi' | 'patient',
        url: string,
        payload: Record<string, string>,
    ) => {
        setActiveTab('koneksi');
        setTestingAction(action);
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify(payload),
            });
            const json: TestResult = await res.json();
            setTestResult(json);
            if (json.token) {
                setCurrentToken(json.token);
            }
        } catch (err) {
            setTestResult({
                ok: false,
                code: 500,
                title: 'Error Koneksi ke Server SIMRS',
                message: err instanceof Error ? err.message : 'Terjadi kesalahan saat menghubungi server.',
                response: null,
                latency_ms: 0,
                checked_at: new Date().toISOString().replace('T', ' ').slice(0, 19),
            });
        } finally {
            setTestingAction(null);
        }
    };

    const runTestToken = () =>
        runEndpointTest('token', '/rilt/satusehat/pengaturan/test-token', {
            authUrl: data.authUrl,
            userKey: data.userKey,
            secretKey: data.secretKey,
        });

    const runTestKoneksi = () =>
        runEndpointTest('koneksi', '/rilt/satusehat/pengaturan/test-koneksi', {
            baseUrl: data.baseUrl,
            authUrl: data.authUrl,
            kode: data.kode,
            userKey: data.userKey,
            secretKey: data.secretKey,
        });

    const runTestPatient = () =>
        runEndpointTest('patient', '/rilt/satusehat/pengaturan/test-patient', {
            baseUrl: data.baseUrl,
            authUrl: data.authUrl,
            userKey: data.userKey,
            secretKey: data.secretKey,
            testNik,
        });

    const renderCredentialField = (
        field: CredentialField,
        label: string,
        hasValue: boolean,
        maskedValue: string,
    ) => {
        const revealed = revealedValues[field];
        const isShown = Boolean(revealed);
        const error = errors[field];

        return (
            <div className="space-y-1">
                <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                    {label}
                </label>
                {hasValue && (
                    <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-[11px] text-slate-600 dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-300">
                        <span className="font-mono break-all">
                            {isShown ? revealed : `Tersimpan: ${maskedValue}`}
                        </span>
                        {credentials.canRevealCredentials && (
                            <button
                                type="button"
                                disabled={revealingField === field}
                                onClick={() => toggleRevealCredential(field)}
                                className="cursor-pointer rounded border border-slate-300 bg-white px-2 py-0.5 text-[10px] font-medium text-slate-700 transition hover:bg-slate-100 disabled:opacity-60 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-700"
                            >
                                {revealingField === field
                                    ? 'Memuat…'
                                    : isShown
                                      ? 'Sembunyikan'
                                      : 'Lihat'}
                            </button>
                        )}
                    </div>
                )}
                <input
                    type="password"
                    autoComplete="new-password"
                    placeholder={
                        hasValue
                            ? `Kosongkan jika tidak ingin mengganti ${label}`
                            : `Masukkan ${label}`
                    }
                    className={riltInputClass}
                    value={data[field]}
                    onChange={(e) => setData(field, e.target.value)}
                />
                {error && <p className="text-[11px] text-rose-600 dark:text-rose-400">{error}</p>}
            </div>
        );
    };

    const hasActiveToken = Boolean(currentToken);

    return (
        <AppLayout
            title="Pengaturan Satu Sehat"
            subtitle="Konfigurasi OAuth2, Organization ID, wilayah faskes, dan uji koneksi Satu Sehat Kemenkes"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Satu Sehat' },
                { label: 'Pengaturan' },
            ]}
        >
            <Head title="Pengaturan Satu Sehat" />

            <PageCard
                title="Pengaturan Satu Sehat"
                subtitle={
                    hasActiveToken
                        ? 'Token OAuth2 saat ini aktif di cache'
                        : 'Belum ada token OAuth2 aktif di cache'
                }
                badge={
                    <span
                        className={`inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold ${
                            hasActiveToken
                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                : 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300'
                        }`}
                    >
                        {hasActiveToken ? 'Token Aktif' : 'Belum Ada Token'}
                    </span>
                }
                noPadding
            >
                <div className="flex flex-wrap gap-1 border-b border-slate-200 bg-slate-50/50 px-4 pt-2 dark:border-slate-800 dark:bg-slate-800/30">
                    <button
                        type="button"
                        onClick={() => setActiveTab('briding')}
                        className={`cursor-pointer rounded-t-lg border border-b-0 px-3 py-2 text-xs font-semibold transition ${
                            activeTab === 'briding'
                                ? 'border-slate-200 bg-white text-brand dark:border-slate-700 dark:bg-slate-900'
                                : 'border-transparent text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200'
                        }`}
                    >
                        Briding
                    </button>
                    <button
                        type="button"
                        onClick={() => setActiveTab('koneksi')}
                        className={`inline-flex cursor-pointer items-center gap-1.5 rounded-t-lg border border-b-0 px-3 py-2 text-xs font-semibold transition ${
                            activeTab === 'koneksi'
                                ? 'border-slate-200 bg-white text-brand dark:border-slate-700 dark:bg-slate-900'
                                : 'border-transparent text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200'
                        }`}
                    >
                        <span>Uji Koneksi & Token</span>
                        <span
                            className={`rounded-full px-1.5 py-0.5 text-[10px] font-semibold ${
                                hasActiveToken
                                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                    : 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300'
                            }`}
                        >
                            {hasActiveToken ? 'Token Aktif' : 'Belum Ada Token'}
                        </span>
                    </button>
                </div>

                <div className="p-4">
                    {activeTab === 'briding' && (
                        <form onSubmit={submit} className="space-y-4">
                            {credentialError && (
                                <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300">
                                    {credentialError}
                                </div>
                            )}

                            <div className="grid gap-4 md:grid-cols-2">
                                <div className="space-y-3">
                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Nama Faskes *
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={data.nama}
                                            onChange={(e) => setData('nama', e.target.value)}
                                        />
                                        {errors.nama && (
                                            <p className="mt-1 text-[11px] text-rose-600">
                                                {errors.nama}
                                            </p>
                                        )}
                                    </label>

                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Kode Faskes (Org ID) *
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={data.kode}
                                            onChange={(e) => setData('kode', e.target.value)}
                                        />
                                        {errors.kode && (
                                            <p className="mt-1 text-[11px] text-rose-600">
                                                {errors.kode}
                                            </p>
                                        )}
                                    </label>

                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Base Url *
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={data.baseUrl}
                                            onChange={(e) => setData('baseUrl', e.target.value)}
                                        />
                                        {errors.baseUrl && (
                                            <p className="mt-1 text-[11px] text-rose-600">
                                                {errors.baseUrl}
                                            </p>
                                        )}
                                    </label>

                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Auth Url *
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={data.authUrl}
                                            onChange={(e) => setData('authUrl', e.target.value)}
                                        />
                                        {errors.authUrl && (
                                            <p className="mt-1 text-[11px] text-rose-600">
                                                {errors.authUrl}
                                            </p>
                                        )}
                                    </label>

                                    {renderCredentialField(
                                        'userKey',
                                        'User Key (Client ID)',
                                        credentials.hasUserKey,
                                        credentials.maskedUserKey,
                                    )}

                                    {renderCredentialField(
                                        'secretKey',
                                        'Secret Key',
                                        credentials.hasSecretKey,
                                        credentials.maskedSecretKey,
                                    )}
                                </div>

                                <div className="space-y-3">
                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Phone
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={data.phone}
                                            onChange={(e) => setData('phone', e.target.value)}
                                        />
                                    </label>

                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Email
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={data.email}
                                            onChange={(e) => setData('email', e.target.value)}
                                        />
                                    </label>

                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Url
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={data.url}
                                            onChange={(e) => setData('url', e.target.value)}
                                        />
                                    </label>

                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Address
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={data.address}
                                            onChange={(e) => setData('address', e.target.value)}
                                        />
                                    </label>

                                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        PostalCode
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={data.postalCode}
                                            onChange={(e) => setData('postalCode', e.target.value)}
                                        />
                                    </label>

                                    <div className="space-y-1">
                                        <label
                                            htmlFor="select_province"
                                            className="block text-xs font-semibold text-slate-700 dark:text-slate-200"
                                        >
                                            Province
                                        </label>
                                        <Combobox
                                            id="select_province"
                                            value={data.province}
                                            options={provinceOptions}
                                            placeholder="-- Pilih Province --"
                                            searchPlaceholder="Cari provinsi..."
                                            emptyText="Provinsi tidak ditemukan."
                                            onChange={(val) => handleProvinceChange(val)}
                                        />
                                    </div>

                                    <div className="space-y-1">
                                        <label
                                            htmlFor="select_city"
                                            className="block text-xs font-semibold text-slate-700 dark:text-slate-200"
                                        >
                                            City
                                        </label>
                                        <Combobox
                                            id="select_city"
                                            value={data.city}
                                            options={cityOptions}
                                            loading={loadingWilayah === 'kabupaten'}
                                            disabled={
                                                kabupatens.length === 0 ||
                                                loadingWilayah === 'kabupaten'
                                            }
                                            placeholder={
                                                loadingWilayah === 'kabupaten'
                                                    ? 'Memuat City…'
                                                    : '-- Pilih City --'
                                            }
                                            searchPlaceholder="Cari kota/kabupaten..."
                                            emptyText="Kota/kabupaten tidak ditemukan."
                                            onChange={(val) => handleCityChange(val)}
                                        />
                                    </div>

                                    <div className="space-y-1">
                                        <label
                                            htmlFor="select_district"
                                            className="block text-xs font-semibold text-slate-700 dark:text-slate-200"
                                        >
                                            District
                                        </label>
                                        <Combobox
                                            id="select_district"
                                            value={data.district}
                                            options={districtOptions}
                                            loading={loadingWilayah === 'kecamatan'}
                                            disabled={
                                                kecamatans.length === 0 ||
                                                loadingWilayah === 'kecamatan'
                                            }
                                            placeholder={
                                                loadingWilayah === 'kecamatan'
                                                    ? 'Memuat District…'
                                                    : '-- Pilih District --'
                                            }
                                            searchPlaceholder="Cari kecamatan..."
                                            emptyText="Kecamatan tidak ditemukan."
                                            onChange={(val) => handleDistrictChange(val)}
                                        />
                                    </div>

                                    <div className="space-y-1">
                                        <label
                                            htmlFor="select_village"
                                            className="block text-xs font-semibold text-slate-700 dark:text-slate-200"
                                        >
                                            Village
                                        </label>
                                        <Combobox
                                            id="select_village"
                                            value={data.village}
                                            options={villageOptions}
                                            loading={loadingWilayah === 'kelurahan'}
                                            disabled={
                                                desas.length === 0 ||
                                                loadingWilayah === 'kelurahan'
                                            }
                                            placeholder={
                                                loadingWilayah === 'kelurahan'
                                                    ? 'Memuat Village…'
                                                    : '-- Pilih Village --'
                                            }
                                            searchPlaceholder="Cari desa/kelurahan..."
                                            emptyText="Desa/kelurahan tidak ditemukan."
                                            onChange={(val) => setData('village', val)}
                                        />
                                    </div>
                                </div>
                            </div>

                            <div className="flex flex-wrap items-center gap-2 border-t border-slate-200 pt-3 dark:border-slate-800">
                                <button
                                    type="submit"
                                    disabled={processing || isTesting}
                                    className="inline-flex min-h-8 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-amber-500 px-3 py-1 text-xs font-medium text-white transition hover:bg-amber-600 disabled:cursor-not-allowed disabled:opacity-60 sm:min-h-7"
                                >
                                    {processing ? 'Menyimpan…' : 'Simpan Pengaturan'}
                                </button>
                                <button
                                    type="button"
                                    disabled={isTesting}
                                    onClick={runTestToken}
                                    className={riltButtonSecondaryClass}
                                >
                                    {testingAction === 'token' ? 'Memproses…' : 'Test Token'}
                                </button>
                                <button
                                    type="button"
                                    disabled={isTesting}
                                    onClick={runTestKoneksi}
                                    className="inline-flex min-h-8 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1 text-xs font-medium text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60 sm:min-h-7"
                                >
                                    {testingAction === 'koneksi'
                                        ? 'Menguji…'
                                        : 'Test Terhubung Satu Sehat'}
                                </button>
                                {(processing || isTesting) && (
                                    <span className="text-xs text-sky-600 dark:text-sky-400">
                                        Memproses...
                                    </span>
                                )}
                            </div>
                        </form>
                    )}

                    {activeTab === 'koneksi' && (
                        <div className="space-y-4">
                            <div className="grid gap-4 md:grid-cols-2">
                                <div className="rounded-xl border border-sky-200 bg-white p-4 dark:border-sky-900/60 dark:bg-slate-900">
                                    <h3 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                        1. Uji Autentikasi & Token OAuth2
                                    </h3>
                                    <p className="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                                        Menguji kredensial <strong>Auth Url</strong>,{' '}
                                        <strong>User Key (Client ID)</strong>, dan{' '}
                                        <strong>Secret Key</strong> untuk mendapatkan Access Token
                                        dari server SATUSEHAT.
                                    </p>

                                    <div className="mt-3">
                                        <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                            Token Saat Ini (Cache):
                                        </label>
                                        <div className="mt-1 flex items-center gap-2">
                                            <input
                                                type="text"
                                                readOnly
                                                className={`${riltInputClass} font-mono`}
                                                value={
                                                    currentToken ??
                                                    'Belum ada token tersimpan di cache'
                                                }
                                            />
                                            <span
                                                className={`inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs font-bold text-white sm:h-7 sm:w-7 ${
                                                    hasActiveToken
                                                        ? 'bg-emerald-600'
                                                        : 'bg-slate-400 dark:bg-slate-600'
                                                }`}
                                                title={
                                                    hasActiveToken
                                                        ? 'Token Aktif'
                                                        : 'Belum Ada Token'
                                                }
                                            >
                                                {hasActiveToken ? '✓' : '✕'}
                                            </span>
                                        </div>
                                    </div>

                                    <div className="mt-3">
                                        <button
                                            type="button"
                                            disabled={isTesting}
                                            onClick={runTestToken}
                                            className="inline-flex min-h-8 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-sky-600 px-3 py-1 text-xs font-medium text-white transition hover:bg-sky-700 disabled:cursor-not-allowed disabled:opacity-60 sm:min-h-7"
                                        >
                                            {testingAction === 'token'
                                                ? 'Menguji Token…'
                                                : 'Test Generate Token'}
                                        </button>
                                    </div>
                                </div>

                                <div className="rounded-xl border border-emerald-200 bg-white p-4 dark:border-emerald-900/60 dark:bg-slate-900">
                                    <h3 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                        2. Uji Koneksi FHIR SATUSEHAT
                                    </h3>
                                    <p className="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                                        Menguji keterhubungan ke <strong>Base Url</strong> FHIR
                                        SATUSEHAT dengan memvalidasi{' '}
                                        <strong>Kode Faskes (Organization ID)</strong> atau
                                        pencarian NIK Pasien.
                                    </p>

                                    <div className="mt-3">
                                        <button
                                            type="button"
                                            disabled={isTesting}
                                            onClick={runTestKoneksi}
                                            className="inline-flex min-h-8 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1 text-xs font-medium text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60 sm:min-h-7"
                                        >
                                            {testingAction === 'koneksi'
                                                ? 'Menguji Organization…'
                                                : `Test Terhubung Organization (${data.kode || 'Kode Faskes'})`}
                                        </button>
                                    </div>

                                    <hr className="my-3 border-slate-200 dark:border-slate-700" />

                                    <div>
                                        <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                            Uji Coba Pencarian FHIR Patient (NIK):
                                        </label>
                                        <div className="mt-1 flex gap-2">
                                            <input
                                                type="text"
                                                inputMode="numeric"
                                                maxLength={16}
                                                placeholder="Masukkan 16 Digit NIK Pasien"
                                                className={`${riltInputClass} font-mono`}
                                                value={testNik}
                                                onChange={(e) => setTestNik(e.target.value)}
                                            />
                                            <button
                                                type="button"
                                                disabled={isTesting}
                                                onClick={runTestPatient}
                                                className={`${riltButtonPrimaryClass} shrink-0`}
                                            >
                                                {testingAction === 'patient'
                                                    ? 'Mencari…'
                                                    : 'Test Patient'}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {isTesting && (
                                <div className="rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs text-sky-800 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-200">
                                    Sedang menghubungi server SATUSEHAT Kemenkes...
                                </div>
                            )}

                            {!isTesting && testResult && (
                                <div
                                    className={`rounded-xl border p-4 ${
                                        testResult.ok
                                            ? 'border-emerald-200 bg-emerald-50/60 dark:border-emerald-900 dark:bg-emerald-950/30'
                                            : 'border-rose-200 bg-rose-50/60 dark:border-rose-900 dark:bg-rose-950/30'
                                    }`}
                                >
                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                        <h4
                                            className={`text-sm font-semibold ${
                                                testResult.ok
                                                    ? 'text-emerald-800 dark:text-emerald-200'
                                                    : 'text-rose-800 dark:text-rose-200'
                                            }`}
                                        >
                                            {testResult.title ??
                                                `[${testResult.ok ? 'BERHASIL' : 'GAGAL'}] HTTP ${testResult.code}`}
                                        </h4>
                                        <span className="text-[11px] text-slate-500 dark:text-slate-400">
                                            {testResult.latency_ms} ms · {testResult.checked_at}
                                        </span>
                                    </div>
                                    <p
                                        className={`mt-1.5 text-xs ${
                                            testResult.ok
                                                ? 'text-emerald-800 dark:text-emerald-200'
                                                : 'text-rose-800 dark:text-rose-200'
                                        }`}
                                    >
                                        {testResult.message}
                                    </p>

                                    {testResult.response !== undefined &&
                                        testResult.response !== null && (
                                            <div className="mt-3">
                                                <label className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                                    Detail Response Server SATUSEHAT:
                                                </label>
                                                <pre className="max-h-72 overflow-auto rounded-lg bg-slate-900 p-3 text-[11px] text-slate-100">
                                                    {JSON.stringify(testResult.response, null, 2)}
                                                </pre>
                                            </div>
                                        )}
                                </div>
                            )}
                        </div>
                    )}
                </div>
            </PageCard>
        </AppLayout>
    );
}
