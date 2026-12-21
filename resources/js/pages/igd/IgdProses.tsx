import { Head, Link, router } from '@inertiajs/react';
import React, { useState } from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface Props {
    mode: 'pendaftaran' | 'keperawatan' | 'pemeriksaan';
    title: string;
    backUrl: string;
    kunjungan: {
        id: number;
        kode: string;
        norm: string;
        nama: string;
        nik: string | null;
        tgl_masuk: string | null;
        unit: string | null;
        dokter: string | null;
        jaminan: string | null;
        status: string;
    };
    asesmen: Record<string, string> | null;
    layanans: { id: number; nama: string; jumlah: number; harga: number }[];
    obats: { id: number; nama: string; jumlah: number | string }[];
}

export default function IgdProses({ mode, title, backUrl, kunjungan, asesmen, layanans, obats }: Props) {
    const [form, setForm] = useState<Record<string, string>>(asesmen ?? {});
    const [busy, setBusy] = useState(false);

    const handleBatal = () => {
        if (!confirm(`Batalkan kunjungan IGD ${kunjungan.nama}?`)) return;
        router.post(`/rilt/igd/pendaftaran/proses/${encodeURIComponent(kunjungan.kode)}/batal`);
    };

    const handleSave = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        const target =
            mode === 'keperawatan'
                ? `/rilt/igd/keperawatan/proses/${encodeURIComponent(kunjungan.kode)}`
                : `/rilt/igd/pemeriksaan/proses/${encodeURIComponent(kunjungan.kode)}`;

        router.post(target, form, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('Data IGD berhasil disimpan.', 'success'),
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title={title}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Gawat Darurat' },
                { label: title, href: backUrl },
                { label: kunjungan.kode },
            ]}
        >
            <Head title={title} />
            <div className="space-y-4">
                <PageCard
                    title={`Pasien IGD: ${kunjungan.nama} (RM: ${kunjungan.norm})`}
                    actions={
                        <div className="flex gap-2">
                            <Link href={backUrl} className={riltButtonSecondaryClass}>
                                Kembali
                            </Link>
                            {mode === 'pendaftaran' && kunjungan.status !== '99' && (
                                <button
                                    type="button"
                                    onClick={handleBatal}
                                    className="rounded border border-red-300 bg-red-50 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-100"
                                >
                                    Batalkan Kunjungan
                                </button>
                            )}
                        </div>
                    }
                >
                    <div className="grid grid-cols-1 gap-3 text-sm md:grid-cols-3">
                        <div><span className="text-slate-500">Kode:</span> <span className="font-mono">{kunjungan.kode}</span></div>
                        <div><span className="text-slate-500">Masuk:</span> {kunjungan.tgl_masuk || '—'}</div>
                        <div><span className="text-slate-500">Unit:</span> {kunjungan.unit || '—'}</div>
                        <div><span className="text-slate-500">Dokter:</span> {kunjungan.dokter || '—'}</div>
                        <div><span className="text-slate-500">Jaminan:</span> {kunjungan.jaminan || '—'}</div>
                        <div><span className="text-slate-500">NIK:</span> {kunjungan.nik || '—'}</div>
                    </div>
                </PageCard>

                {mode !== 'pendaftaran' && (
                    <PageCard title={mode === 'keperawatan' ? 'Triase & Asesmen Keperawatan IGD' : 'Asesmen Pemeriksaan Dokter IGD'}>
                        <form onSubmit={handleSave} className="space-y-4">
                            <FormField label="Keluhan Utama">
                                <textarea
                                    rows={2}
                                    className={riltInputClass}
                                    value={form.keluhan_utama ?? ''}
                                    onChange={(e) => setForm({ ...form, keluhan_utama: e.target.value })}
                                />
                            </FormField>

                            {mode === 'keperawatan' ? (
                                <>
                                    <div className="grid grid-cols-2 gap-3 md:grid-cols-5">
                                        {([
                                            ['sistole', 'Sistole'],
                                            ['diastole', 'Diastole'],
                                            ['nadi', 'Nadi'],
                                            ['pernafasan', 'Pernafasan'],
                                            ['suhu', 'Suhu (°C)'],
                                        ] as const).map(([key, label]) => (
                                            <FormField key={key} label={label}>
                                                <input
                                                    type="text"
                                                    className={riltInputClass}
                                                    value={form[key] ?? ''}
                                                    onChange={(e) => setForm({ ...form, [key]: e.target.value })}
                                                />
                                            </FormField>
                                        ))}
                                    </div>
                                    <FormField label="Masalah / Catatan Keperawatan">
                                        <textarea
                                            rows={3}
                                            className={riltInputClass}
                                            value={form.catatan ?? ''}
                                            onChange={(e) => setForm({ ...form, catatan: e.target.value })}
                                        />
                                    </FormField>
                                </>
                            ) : (
                                <>
                                    <FormField label="Diagnosa Kerja">
                                        <input
                                            type="text"
                                            className={riltInputClass}
                                            value={form.diagnosa_kerja ?? ''}
                                            onChange={(e) => setForm({ ...form, diagnosa_kerja: e.target.value })}
                                        />
                                    </FormField>
                                    <FormField label="Rencana Asuhan">
                                        <textarea
                                            rows={2}
                                            className={riltInputClass}
                                            value={form.rencana_asuhan ?? ''}
                                            onChange={(e) => setForm({ ...form, rencana_asuhan: e.target.value })}
                                        />
                                    </FormField>
                                    <FormField label="Instruksi Medis">
                                        <textarea
                                            rows={2}
                                            className={riltInputClass}
                                            value={form.instruksi ?? ''}
                                            onChange={(e) => setForm({ ...form, instruksi: e.target.value })}
                                        />
                                    </FormField>
                                </>
                            )}

                            <div className="flex justify-end">
                                <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                                    {busy ? 'Menyimpan...' : 'Simpan Asesmen'}
                                </button>
                            </div>
                        </form>
                    </PageCard>
                )}

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <PageCard title={`Layanan (${layanans.length})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b"><th className="p-2">Nama</th><th className="p-2">Qty</th></tr>
                                </thead>
                                <tbody>
                                    {layanans.map((l) => (
                                        <tr key={l.id} className="border-b">
                                            <td className="p-2">{l.nama}</td>
                                            <td className="p-2">{l.jumlah}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                    <PageCard title={`Resep Obat (${obats.length})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b"><th className="p-2">Obat</th><th className="p-2">Qty</th></tr>
                                </thead>
                                <tbody>
                                    {obats.map((o) => (
                                        <tr key={o.id} className="border-b">
                                            <td className="p-2">{o.nama}</td>
                                            <td className="p-2">{o.jumlah}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                </div>
            </div>
        </AppLayout>
    );
}
