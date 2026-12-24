import { Head, Link, useForm } from '@inertiajs/react';
import React from 'react';
import {
    Badge,
    Button,
    FormField,
    PageCard,
    riltInputClass,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface PegawaiData {
    id: number;
    name: string;
    username: string;
    email: string;
    nik: string;
    idpractitioner: string;
    practitioner_source: string;
    nohp: string;
    alamat: string;
    departemen: string;
    awal_kerja: string;
    pendidikan: string;
    sekolah: string;
    jurusan: string;
    sip: string;
    sip_expire: string;
    str: string;
    status: string;
}

interface Props {
    pegawai: PegawaiData | null;
}

export default function PegawaiForm({ pegawai }: Props) {
    const isEdit = pegawai !== null;

    const { data, setData, post, processing, errors } = useForm({
        id: pegawai?.id ?? null,
        name: pegawai?.name ?? '',
        username: pegawai?.username ?? '',
        email: pegawai?.email ?? '',
        password: '',
        nik: pegawai?.nik ?? '',
        nohp: pegawai?.nohp ?? '',
        alamat: pegawai?.alamat ?? '',
        departemen: pegawai?.departemen ?? '',
        awal_kerja: pegawai?.awal_kerja ?? '',
        pendidikan: pegawai?.pendidikan ?? '',
        sekolah: pegawai?.sekolah ?? '',
        jurusan: pegawai?.jurusan ?? '',
        sip: pegawai?.sip ?? '',
        sip_expire: pegawai?.sip_expire ?? '',
        str: pegawai?.str ?? '',
        status: pegawai?.status ?? '1',
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/rilt/pegawai', {
            onSuccess: () =>
                showRiltToast(
                    'success',
                    isEdit ? 'Data pegawai berhasil diperbarui.' : 'Data pegawai berhasil ditambahkan.',
                ),
            onError: () =>
                showRiltToast('error', 'Periksa kembali kolom yang masih kosong atau belum valid.'),
        });
    };

    const pageTitle = isEdit ? `Edit Pegawai: ${pegawai.name}` : 'Tambah Pegawai';

    return (
        <AppLayout
            title={pageTitle}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Kepegawaian' },
                { label: 'Data Pegawai', href: '/rilt/pegawai' },
                { label: isEdit ? 'Edit' : 'Tambah' },
            ]}
        >
            <Head title={pageTitle} />

            <PageCard
                title={pageTitle}
                subtitle="NIK yang sama dengan master Dokter / Perawat / Apoteker otomatis terhubung ke ID Practitioner SatuSehat."
                actions={
                    <Link
                        href="/rilt/pegawai"
                        className="inline-flex min-h-8 items-center rounded-lg border border-slate-300 bg-surface px-3 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-7"
                    >
                        Kembali
                    </Link>
                }
            >
                <form onSubmit={handleSubmit} className="space-y-6">
                    {/* Section 1: Akun & Identitas */}
                    <section className="rounded-xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-800/40">
                        <h3 className="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-700 dark:text-slate-200">
                            1. Akun &amp; Identitas
                        </h3>
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <FormField label="Nama Lengkap *" error={errors.name}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.name}
                                    onChange={(e) => setData('name', e.target.value)}
                                    required
                                />
                            </FormField>

                            <FormField label="Email *" error={errors.email}>
                                <input
                                    type="email"
                                    className={riltInputClass}
                                    value={data.email}
                                    onChange={(e) => setData('email', e.target.value)}
                                    required
                                />
                            </FormField>

                            <FormField label="Username" error={errors.username}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.username}
                                    onChange={(e) => setData('username', e.target.value)}
                                    placeholder="Opsional (otomatis jika kosong)"
                                />
                            </FormField>

                            <FormField
                                label={isEdit ? 'Password Baru (opsional)' : 'Password (opsional)'}
                                error={errors.password}
                            >
                                <input
                                    type="password"
                                    className={riltInputClass}
                                    value={data.password}
                                    onChange={(e) => setData('password', e.target.value)}
                                    placeholder={
                                        isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter'
                                    }
                                />
                            </FormField>

                            <FormField label="NIK (16 digit)" error={errors.nik}>
                                <input
                                    type="text"
                                    maxLength={16}
                                    className={`${riltInputClass} font-mono`}
                                    value={data.nik}
                                    onChange={(e) => setData('nik', e.target.value)}
                                    placeholder="16 digit NIK"
                                />
                                <div className="mt-1.5 flex flex-wrap items-center gap-2 text-[11px]">
                                    {pegawai?.idpractitioner ? (
                                        <>
                                            <Badge variant="success">
                                                Terhubung ({pegawai.practitioner_source}):{' '}
                                                <span className="font-mono">{pegawai.idpractitioner}</span>
                                            </Badge>
                                        </>
                                    ) : (
                                        <span className="text-slate-500 dark:text-slate-400">
                                            Tautkan ID Practitioner di menu Dokter / Perawat / Apoteker dengan NIK yang sama.
                                        </span>
                                    )}
                                </div>
                            </FormField>

                            <FormField label="No HP *" error={errors.nohp}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.nohp}
                                    onChange={(e) => setData('nohp', e.target.value)}
                                    required
                                />
                            </FormField>
                        </div>
                    </section>

                    {/* Section 2: Kepegawaian & Pendidikan */}
                    <section className="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                        <h3 className="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-700 dark:text-slate-200">
                            2. Kepegawaian &amp; Pendidikan
                        </h3>
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <FormField label="Departemen" error={errors.departemen}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.departemen}
                                    onChange={(e) => setData('departemen', e.target.value)}
                                />
                            </FormField>

                            <FormField label="Awal Kerja" error={errors.awal_kerja}>
                                <input
                                    type="date"
                                    className={riltInputClass}
                                    value={data.awal_kerja}
                                    onChange={(e) => setData('awal_kerja', e.target.value)}
                                />
                            </FormField>

                            <FormField label="Status" error={errors.status}>
                                <select
                                    className={riltInputClass}
                                    value={data.status}
                                    onChange={(e) => setData('status', e.target.value)}
                                >
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </FormField>

                            <FormField label="Pendidikan" error={errors.pendidikan}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.pendidikan}
                                    onChange={(e) => setData('pendidikan', e.target.value)}
                                />
                            </FormField>

                            <FormField label="Sekolah / Universitas" error={errors.sekolah}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.sekolah}
                                    onChange={(e) => setData('sekolah', e.target.value)}
                                />
                            </FormField>

                            <FormField label="Jurusan" error={errors.jurusan}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.jurusan}
                                    onChange={(e) => setData('jurusan', e.target.value)}
                                />
                            </FormField>
                        </div>
                    </section>

                    {/* Section 3: Lisensi & Alamat */}
                    <section className="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                        <h3 className="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-700 dark:text-slate-200">
                            3. Lisensi (SIP / STR) &amp; Alamat
                        </h3>
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <FormField label="SIP" error={errors.sip}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.sip}
                                    onChange={(e) => setData('sip', e.target.value)}
                                />
                            </FormField>

                            <FormField label="Masa Berlaku SIP" error={errors.sip_expire}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.sip_expire}
                                    onChange={(e) => setData('sip_expire', e.target.value)}
                                    placeholder="Contoh: 2028-12-31"
                                />
                            </FormField>

                            <FormField label="STR" error={errors.str}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.str}
                                    onChange={(e) => setData('str', e.target.value)}
                                />
                            </FormField>

                            <div className="md:col-span-3">
                                <FormField label="Alamat" error={errors.alamat}>
                                    <textarea
                                        rows={2}
                                        className={riltInputClass}
                                        value={data.alamat}
                                        onChange={(e) => setData('alamat', e.target.value)}
                                    />
                                </FormField>
                            </div>
                        </div>
                    </section>

                    <div className="flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-4 dark:border-slate-800">
                        <Link
                            href="/rilt/pegawai"
                            className="inline-flex min-h-8 items-center rounded-lg border border-slate-300 bg-surface px-3 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                        >
                            Batal
                        </Link>
                        <Button type="submit" variant="primary" loading={processing}>
                            {processing ? 'Menyimpan...' : 'Simpan Pegawai'}
                        </Button>
                    </div>
                </form>
            </PageCard>
        </AppLayout>
    );
}
