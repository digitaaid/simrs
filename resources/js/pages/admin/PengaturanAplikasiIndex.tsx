import { Head, router, usePage } from '@inertiajs/react';
import { FormEvent, useEffect, useState } from 'react';
import { FormField, riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

type Values = Record<string, string | boolean>;
type SettingField = { name: string; label: string; type: string; nullable: boolean; encrypted: boolean };
type SettingGroup = { title: string; fields: SettingField[]; values: Record<string, unknown> };
type Props = { values: Values; images: Record<string, string | null>; settingsGroups: Record<string, SettingGroup> };
type Field = readonly [string, string, boolean?];
const groups = {
    profil: [
        ['nama', 'Nama Singkat', true], ['nama_panjang', 'Nama Panjang / Resmi (Kop)'], ['badan_hukum', 'Badan Hukum / PT'],
        ['kode_faskes', 'Kode Faskes'], ['no_izin_sarana', 'Nomor Izin Sarana'], ['tagline', 'Tagline'],
        ['alamat', 'Alamat'], ['alamat_baris_2', 'Alamat Baris 2'], ['kota', 'Kota'], ['telepon', 'Telepon'],
        ['whatsapp', 'WhatsApp'], ['email', 'Email'], ['website', 'Website'], ['kop_baris_kontak', 'Baris Kontak Kop Surat'],
    ] as const satisfies readonly Field[],
};
const imageFields = [
    ['logo_icon', 'Logo Sidebar / Favicon'], ['logo_kop', 'Logo Kop Surat PDF'], ['logo_karcis', 'Logo Karcis & SEP'],
    ['auth_img', 'Gambar Halaman Login'], ['anjungan_qr', 'QR Anjungan'], ['anjungan_img_info', 'Gambar Informasi Anjungan'],
 ] as const satisfies readonly Field[];
const colorLabels: Record<string, string> = {
    green: 'Hijau Emerald (Default)', teal: 'Teal Medis', blue: 'Biru Klinik', indigo: 'Indigo Modern',
    purple: 'Ungu Elegan', rose: 'Merah Rose', amber: 'Oranye Hangat', slate: 'Abu-abu Profesional',
};
const tabs = [
    ['profil', 'Profil & Kop Surat'], ['branding', 'Logo & Branding'], ['anjungan', 'Anjungan'], ['sistem', 'Sistem'],
] as const;

export default function PengaturanAplikasiIndex({ values, images, settingsGroups }: Props) {
    const { errors } = usePage().props as { errors: Record<string, string> };
    const [form, setForm] = useState<Values>(values);
    const [files, setFiles] = useState<Record<string, File | null>>({});
    const [fileInputKey, setFileInputKey] = useState(0);
    const [tab, setTab] = useState<(typeof tabs)[number][0]>('profil');
    const [busy, setBusy] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [showImport, setShowImport] = useState(false);
    const [activeSettingsGroup, setActiveSettingsGroup] = useState(Object.keys(settingsGroups)[0] ?? '');
    const [settingsValues, setSettingsValues] = useState<Record<string, Record<string, unknown>>>(
        Object.fromEntries(Object.entries(settingsGroups).map(([key, group]) => [key, group.values])),
    );
    const [settingsBusy, setSettingsBusy] = useState(false);
    useEffect(() => {
        setForm(values);
    }, [values]);
    const set = (key: string, value: string | boolean) => setForm((current) => ({ ...current, [key]: value }));
    const submit = (event: FormEvent) => {
        event.preventDefault();
        const activeFiles = Object.fromEntries(
            Object.entries(files).filter((entry): entry is [string, File] => entry[1] instanceof File),
        );
        router.post('/rilt/pengaturan-aplikasi', { ...form, ...activeFiles }, {
            forceFormData: true, preserveScroll: true,
            onStart: () => setBusy(true),
            onSuccess: () => {
                setFiles({});
                setFileInputKey((k) => k + 1);
            },
            onFinish: () => setBusy(false),
        });
    };
    const doImport = () => {
        if (!importFile) return;
        router.post('/rilt/pengaturan-aplikasi/import', { fileImport: importFile }, {
            forceFormData: true, preserveScroll: true,
            onStart: () => setBusy(true), onFinish: () => { setBusy(false); setShowImport(false); setImportFile(null); },
        });
    };
    const saveSettings = (event: FormEvent) => {
        event.preventDefault();
        if (!activeSettingsGroup) return;
        router.post('/rilt/pengaturan-aplikasi/settings', {
            group: activeSettingsGroup,
            values: settingsValues[activeSettingsGroup] ?? {},
        }, {
            preserveScroll: true,
            onStart: () => setSettingsBusy(true),
            onFinish: () => setSettingsBusy(false),
        });
    };
    const setSettingValue = (group: string, name: string, value: unknown) => {
        setSettingsValues((current) => ({
            ...current,
            [group]: { ...current[group], [name]: value },
        }));
    };
    const section = (id: string) => tab === id ? '' : 'hidden';
    const previewKopLogo = (['logo_kop', 'logo_karcis', 'logo_icon'] as const)
        .map((key) => (files[key] ? URL.createObjectURL(files[key]!) : images[key]))
        .find((src): src is string => Boolean(src)) ?? '/vendor/adminlte/dist/img/AdminLTELogo.png';
    const previewKopKontak = (() => {
        const override = String(form.kop_baris_kontak ?? '').trim();
        if (override !== '') return override;
        const parts: string[] = [];
        const website = String(form.website ?? '').trim();
        if (website !== '') parts.push(website.replace(/^https?:\/\//i, ''));
        const wa = String(form.whatsapp ?? '').trim();
        const telp = String(form.telepon ?? '').trim();
        if (wa !== '') parts.push(`${wa} (Whatsapp)`);
        else if (telp !== '') parts.push(`Telp. ${telp}`);
        const email = String(form.email ?? '').trim();
        if (email !== '' && parts.length < 2) parts.push(email);
        return parts.join(' - ');
    })();

    return <AppLayout title="Pengaturan Aplikasi" subtitle="Profil fasilitas kesehatan, branding, dan konfigurasi aplikasi" breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Pengaturan' }, { label: 'Pengaturan Aplikasi' }]}>
        <Head title="Pengaturan Aplikasi & Profil Klinik" />
        <PageCard title="Profil Klinik & Aplikasi" subtitle="Kelola identitas yang digunakan pada aplikasi dan dokumen cetak"
            actions={<><a href="/rilt/pengaturan-aplikasi/export" className={riltButtonSecondaryClass}>Ekspor Excel</a><button type="button" className={riltButtonSecondaryClass} onClick={() => setShowImport((v) => !v)}>Impor Excel</button></>}>
            <div className="mb-4 flex flex-wrap gap-1 border-b border-slate-200 dark:border-slate-700" role="tablist">
                {tabs.map(([id, label]) => <button key={id} type="button" role="tab" aria-selected={tab === id} onClick={() => setTab(id)} className={`border-b-2 px-3 py-2 text-xs font-semibold ${tab === id ? 'border-teal-600 text-teal-700 dark:text-teal-300' : 'border-transparent text-slate-500 hover:text-slate-700'}`}>{label}</button>)}
            </div>
            {showImport && <div className="mb-4 flex flex-wrap items-end gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/50">
                <div className="min-w-56 flex-1"><FormField label="File backup Excel (.xlsx)" htmlFor="import-file"><input id="import-file" type="file" accept=".xlsx" className={riltInputClass} onChange={(e) => setImportFile(e.target.files?.[0] ?? null)} /></FormField></div>
                <button type="button" disabled={!importFile || busy} onClick={doImport} className={riltButtonPrimaryClass}>Impor pengaturan</button>
            </div>}
            <form onSubmit={submit}>
                <section className={section('profil')}>
                    <h3 className="mb-3 text-xs font-bold text-slate-800 dark:text-slate-100">Identitas Faskes / Klinik</h3>
                    <div className="grid gap-3 sm:grid-cols-2">
                        {groups.profil.map(([key, label, required]) => <FormField key={key} label={label} htmlFor={key} required={Boolean(required)} error={errors[key]}>
                            {key === 'alamat' ? <textarea id={key} rows={3} className={riltInputClass} value={String(form[key] ?? '')} onChange={(e) => set(key, e.target.value)} /> : <input id={key} type={key === 'email' ? 'email' : 'text'} className={riltInputClass} value={String(form[key] ?? '')} onChange={(e) => set(key, e.target.value)} />}
                        </FormField>)}
                    </div>
                    <div className="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/50">
                        <div className="mb-2 text-xs font-semibold text-slate-600 dark:text-slate-300">Pratinjau Kop Surat Cetakan PDF</div>
                        <div className="flex items-center gap-3.5 rounded border border-slate-200 bg-white p-3 text-slate-900 dark:border-slate-600">
                            <img src={previewKopLogo} alt="Logo Kop" className="max-h-12 w-auto object-contain" />
                            <div className="text-xs leading-snug">
                                <div className="text-sm font-bold uppercase">{String(form.nama_panjang || form.nama || 'NAMA KLINIK')}</div>
                                {String(form.alamat ?? '').trim() !== '' && <div>{String(form.alamat)}</div>}
                                {String(form.alamat_baris_2 ?? '').trim() !== '' && <div>{String(form.alamat_baris_2)}</div>}
                                {previewKopKontak !== '' && <div>{previewKopKontak}</div>}
                            </div>
                        </div>
                    </div>
                </section>
                <section className={section('branding')}>
                    <div className="grid gap-3 sm:grid-cols-2">
                        {imageFields.filter(([key]) => !key.startsWith('anjungan_')).map(([key, label]) => <div key={key} className="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <FormField label={label} htmlFor={key} hint="PNG, JPG, WEBP, GIF, atau SVG; maksimal 2 MB" error={errors[key]}>
                                <input key={`${key}-${fileInputKey}`} id={key} type="file" accept="image/png,image/jpeg,image/webp,image/gif,image/svg+xml" className={riltInputClass} onChange={(e) => setFiles((old) => ({ ...old, [key]: e.target.files?.[0] ?? null }))} />
                            </FormField>
                            {(files[key] || images[key]) && <img className="mt-3 max-h-24 max-w-full rounded border border-slate-200 object-contain p-1 dark:border-slate-700" src={files[key] ? URL.createObjectURL(files[key]!) : images[key] ?? undefined} alt={`Preview ${label}`} />}
                        </div>)}
                    </div>
                </section>
                <section className={section('anjungan')}>
                    <div className="grid gap-3 sm:grid-cols-2">
                        <FormField label="Tema Warna Anjungan" htmlFor="anjungan_color" error={errors.anjungan_color}>
                            <select id="anjungan_color" className={riltInputClass} value={String(form.anjungan_color || 'green')} onChange={(e) => set('anjungan_color', e.target.value)}>
                                {Object.entries(colorLabels).map(([color, label]) => <option key={color} value={color}>{label}</option>)}
                            </select>
                        </FormField>
                        {imageFields.filter(([key]) => key.startsWith('anjungan_')).map(([key, label]) => <div key={key} className="rounded-lg border border-slate-200 p-3 dark:border-slate-700"><FormField label={label} htmlFor={key} hint="PNG, JPG, WEBP, GIF, atau SVG; maksimal 2 MB" error={errors[key]}><input key={`${key}-${fileInputKey}`} id={key} type="file" accept="image/png,image/jpeg,image/webp,image/gif,image/svg+xml" className={riltInputClass} onChange={(e) => setFiles((old) => ({ ...old, [key]: e.target.files?.[0] ?? null }))} /></FormField>{(files[key] || images[key]) && <img className="mt-3 max-h-24 rounded border border-slate-200 object-contain p-1" src={files[key] ? URL.createObjectURL(files[key]!) : images[key] ?? undefined} alt={`Preview ${label}`} />}</div>)}
                    </div>
                </section>
                <section className={`${section('sistem')} space-y-4`}>
                    <label className="flex items-start gap-3 rounded-lg border border-slate-200 p-3 text-xs dark:border-slate-700"><input type="checkbox" className="mt-0.5 accent-teal-600" checked={Boolean(form.landing_page_aktif)} onChange={(e) => set('landing_page_aktif', e.target.checked)} /><span><strong className="block text-slate-800 dark:text-slate-100">Aktifkan landing page publik</strong><span className="text-slate-500">Tampilkan halaman informasi fasilitas kesehatan kepada pengunjung.</span></span></label>
                </section>
                {Object.keys(errors).length > 0 && <div className="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                    <p className="font-semibold">Periksa kembali isian yang ditandai sebelum menyimpan:</p>
                    <ul className="mt-1 list-disc pl-4">
                        {Object.entries(errors).map(([field, message]) => <li key={field}><code>{field}</code>: {message}</li>)}
                    </ul>
                </div>}
                <div className="mt-5 flex justify-end border-t border-slate-200 pt-4 dark:border-slate-700"><button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan Pengaturan'}</button></div>
            </form>
            <section className={`${section('sistem')} mt-6 space-y-4 border-t border-slate-200 pt-4 dark:border-slate-700`}>
                <div>
                    <h3 className="text-sm font-semibold text-slate-800 dark:text-slate-100">Pengaturan Sistem (Spatie Laravel Settings)</h3>
                    <p className="mt-1 text-xs text-slate-500 dark:text-slate-400">Pengaturan tersimpan per grup. Simpan grup aktif secara terpisah.</p>
                </div>
                {Object.keys(settingsGroups).length === 0 ? <p className="rounded-lg border border-sky-200 bg-sky-50 p-3 text-xs text-sky-800 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-200">Belum ada grup Settings yang terdaftar di config/settings.php.</p> : <>
                    <div className="mb-4 flex flex-wrap gap-1 border-b border-slate-200 dark:border-slate-700" role="tablist" aria-label="Grup pengaturan sistem">
                        {Object.entries(settingsGroups).map(([key, group]) => <button type="button" key={key} role="tab" aria-selected={activeSettingsGroup === key} onClick={() => setActiveSettingsGroup(key)} className={`border-b-2 px-3 py-2 text-xs font-semibold ${activeSettingsGroup === key ? 'border-teal-600 text-teal-700 dark:text-teal-300' : 'border-transparent text-slate-500 hover:text-slate-700'}`}>{group.title} <code className="ml-1 text-[10px]">{key}</code></button>)}
                    </div>
                    {settingsGroups[activeSettingsGroup] && <form onSubmit={saveSettings}>
                        <div className="mb-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500"><span>Class: <code>{settingsGroups[activeSettingsGroup].title}</code></span><span className="rounded-full bg-slate-100 px-2 py-1 dark:bg-slate-800">{settingsGroups[activeSettingsGroup].fields.length} field</span></div>
                        <div className="grid gap-3 sm:grid-cols-2">
                            {settingsGroups[activeSettingsGroup].fields.map((field) => {
                                const group = activeSettingsGroup;
                                const value = settingsValues[group]?.[field.name];
                                const id = `setting-${group}-${field.name}`;
                                if (field.type === 'bool') return <label key={field.name} htmlFor={id} className="flex items-center justify-between gap-3 rounded-lg border border-slate-200 p-3 text-xs dark:border-slate-700"><span><strong className="block text-slate-800 dark:text-slate-100">{field.label}</strong><code className="text-[10px] text-slate-500">{group}.{field.name}</code></span><input id={id} type="checkbox" className="h-4 w-4 accent-teal-600" checked={Boolean(value)} onChange={(e) => setSettingValue(group, field.name, e.target.checked)} /></label>;
                                const numeric = field.type === 'int' || field.type === 'float';
                                const textValue = value == null ? '' : typeof value === 'string' ? value : String(value);
                                return <FormField key={field.name} label={field.label} htmlFor={id} hint={`${group}.${field.name}${field.encrypted ? ' · Terenkripsi; kosongkan untuk mempertahankan nilai saat ini' : ''}`}>
                                    {field.type === 'array' || (!numeric && (field.nullable || field.name.includes('catatan') || field.name.includes('pesan'))) ? <textarea id={id} rows={field.type === 'array' ? 5 : 3} className={`${riltInputClass} ${field.type === 'array' ? 'font-mono' : ''}`} value={textValue} onChange={(e) => setSettingValue(group, field.name, e.target.value)} /> : <input id={id} type={field.encrypted ? 'password' : numeric ? 'number' : 'text'} step={field.type === 'float' ? 'any' : undefined} autoComplete={field.encrypted ? 'new-password' : undefined} className={riltInputClass} value={textValue} onChange={(e) => setSettingValue(group, field.name, e.target.value)} />}
                                    {field.encrypted && <span className="mt-1 inline-flex rounded bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800 dark:bg-amber-950 dark:text-amber-200">Terenkripsi</span>}
                                </FormField>;
                            })}
                        </div>
                        <div className="mt-4 flex justify-end border-t border-slate-200 pt-3 dark:border-slate-700"><button type="submit" disabled={settingsBusy} className={riltButtonPrimaryClass}>{settingsBusy ? 'Menyimpan...' : `Simpan Pengaturan ${settingsGroups[activeSettingsGroup].title}`}</button></div>
                    </form>}
                </>}
            </section>
        </PageCard>
    </AppLayout>;
}
