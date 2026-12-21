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

interface DiagnosaRow {
    jenis: string;
    kode_icd10: string;
    nama_icd10: string;
    verification_status: string;
}

interface Props {
    kunjungan: {
        id: number;
        kode: string;
        norm: string;
        nama: string;
        nik: string | null;
        unit: string;
        dokter: string;
        cara_masuk: string;
        jaminan: string;
        sep: string;
        nomorreferensi: string;
        tgl_masuk: string;
        tgl_pulang: string;
        status_pulang: string;
        alasan_pulang: string;
    };
    vitals: {
        sistole: string;
        diastole: string;
        nadi: string;
        pernafasan: string;
        suhu: string;
        gcs_e: string;
        gcs_v: string;
        gcs_m: string;
        rencana_asuhan: string;
        instruksi: string;
    };
    diagnosas: DiagnosaRow[];
    layanans: { id: number; kode_icd9: string | null; nama: string; pelaksana: string | null }[];
    penunjangs: { id: number; jenis: string; nama_pemeriksaan: string; nilai_hasil: string | null; interpretasi: string | null }[];
    obats: { id: number; nama: string; jumlah: number | string; frekuensi: string | null; waktu: string | null }[];
    readiness: Record<string, unknown>;
    units: { kode: string; nama: string }[];
    dokters: { kode: string; nama: string }[];
    jaminans: { kode: string; nama: string }[];
}

export default function RekamMedisIgdDetail({
    kunjungan,
    vitals,
    diagnosas: initialDiagnosas,
    layanans,
    penunjangs,
    obats,
    units,
    dokters,
    jaminans,
}: Props) {
    const [form, setForm] = useState({ ...kunjungan, ...vitals });
    const [diagnosas, setDiagnosas] = useState<DiagnosaRow[]>(initialDiagnosas);
    const [busy, setBusy] = useState(false);

    const addDiagnosa = () => {
        setDiagnosas((prev) => [
            ...prev,
            { jenis: 'kerja', kode_icd10: '', nama_icd10: '', verification_status: 'confirmed' },
        ]);
    };

    const removeDiagnosa = (idx: number) => {
        setDiagnosas((prev) => prev.filter((_, i) => i !== idx));
    };

    const updateDiagnosa = (idx: number, field: keyof DiagnosaRow, val: string) => {
        setDiagnosas((prev) =>
            prev.map((row, i) => (i === idx ? { ...row, [field]: val } : row)),
        );
    };

    const handleSave = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            `/rilt/rekam-medis/igd/${encodeURIComponent(kunjungan.kode)}`,
            { ...form, diagnosas: diagnosas as unknown as never },
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('Perubahan Rekam Medis IGD disimpan.', 'success'),
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title={`RM IGD: ${kunjungan.nama}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Rekam Medis IGD', href: '/rilt/rekam-medis/igd' },
                { label: kunjungan.kode },
            ]}
        >
            <Head title={`RM IGD: ${kunjungan.nama}`} />
            <form onSubmit={handleSave} className="space-y-4">
                <PageCard
                    title={`Pasien: ${kunjungan.nama} (RM: ${kunjungan.norm})`}
                    actions={
                        <div className="flex gap-2">
                            <Link href="/rilt/rekam-medis/igd" className={riltButtonSecondaryClass}>
                                Kembali
                            </Link>
                            <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                                {busy ? 'Menyimpan...' : 'Simpan Perubahan'}
                            </button>
                        </div>
                    }
                >
                    <div className="grid grid-cols-1 gap-3 md:grid-cols-3">
                        <FormField label="Unit IGD">
                            <select
                                className={riltInputClass}
                                value={form.unit}
                                onChange={(e) => setForm({ ...form, unit: e.target.value })}
                            >
                                {units.map((u) => (
                                    <option key={u.kode} value={u.kode}>
                                        {u.nama}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Dokter">
                            <select
                                className={riltInputClass}
                                value={form.dokter}
                                onChange={(e) => setForm({ ...form, dokter: e.target.value })}
                            >
                                {dokters.map((d) => (
                                    <option key={d.kode} value={d.kode}>
                                        {d.nama}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Jaminan">
                            <select
                                className={riltInputClass}
                                value={form.jaminan}
                                onChange={(e) => setForm({ ...form, jaminan: e.target.value })}
                            >
                                {jaminans.map((j) => (
                                    <option key={j.kode} value={j.kode}>
                                        {j.nama}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="No SEP">
                            <input
                                type="text"
                                className={riltInputClass}
                                value={form.sep}
                                onChange={(e) => setForm({ ...form, sep: e.target.value })}
                            />
                        </FormField>
                        <FormField label="Tanggal Masuk">
                            <input
                                type="datetime-local"
                                className={riltInputClass}
                                value={form.tgl_masuk}
                                onChange={(e) => setForm({ ...form, tgl_masuk: e.target.value })}
                            />
                        </FormField>
                        <FormField label="Tanggal Pulang">
                            <input
                                type="datetime-local"
                                className={riltInputClass}
                                value={form.tgl_pulang}
                                onChange={(e) => setForm({ ...form, tgl_pulang: e.target.value })}
                            />
                        </FormField>
                    </div>
                </PageCard>

                <PageCard
                    title="Diagnosa (ICD-10)"
                    actions={
                        <button type="button" onClick={addDiagnosa} className={riltButtonSecondaryClass}>
                            + Tambah Diagnosa
                        </button>
                    }
                >
                    <div className="space-y-2">
                        {diagnosas.map((row, idx) => (
                            <div key={idx} className="grid grid-cols-1 gap-2 md:grid-cols-12">
                                <select
                                    value={row.jenis}
                                    onChange={(e) => updateDiagnosa(idx, 'jenis', e.target.value)}
                                    className={`${riltInputClass} md:col-span-2`}
                                >
                                    <option value="kerja">Kerja</option>
                                    <option value="banding">Banding</option>
                                    <option value="utama">Utama</option>
                                    <option value="sekunder">Sekunder</option>
                                </select>
                                <input
                                    type="text"
                                    placeholder="Kode ICD-10"
                                    value={row.kode_icd10}
                                    onChange={(e) => updateDiagnosa(idx, 'kode_icd10', e.target.value)}
                                    className={`${riltInputClass} md:col-span-2`}
                                />
                                <input
                                    type="text"
                                    placeholder="Nama Diagnosa"
                                    value={row.nama_icd10}
                                    onChange={(e) => updateDiagnosa(idx, 'nama_icd10', e.target.value)}
                                    className={`${riltInputClass} md:col-span-7`}
                                />
                                <button
                                    type="button"
                                    onClick={() => removeDiagnosa(idx)}
                                    className="rounded border border-red-200 px-2 py-1 text-xs text-red-600 hover:bg-red-50 md:col-span-1"
                                >
                                    Hapus
                                </button>
                            </div>
                        ))}
                    </div>
                </PageCard>

                <PageCard title="Tanda Vital & Rencana Asuhan">
                    <div className="grid grid-cols-2 gap-3 md:grid-cols-4">
                        <FormField label="Sistole">
                            <input
                                type="text"
                                className={riltInputClass}
                                value={form.sistole}
                                onChange={(e) => setForm({ ...form, sistole: e.target.value })}
                            />
                        </FormField>
                        <FormField label="Diastole">
                            <input
                                type="text"
                                className={riltInputClass}
                                value={form.diastole}
                                onChange={(e) => setForm({ ...form, diastole: e.target.value })}
                            />
                        </FormField>
                        <FormField label="Nadi">
                            <input
                                type="text"
                                className={riltInputClass}
                                value={form.nadi}
                                onChange={(e) => setForm({ ...form, nadi: e.target.value })}
                            />
                        </FormField>
                        <FormField label="Suhu">
                            <input
                                type="text"
                                className={riltInputClass}
                                value={form.suhu}
                                onChange={(e) => setForm({ ...form, suhu: e.target.value })}
                            />
                        </FormField>
                        <div className="md:col-span-2">
                            <FormField label="Rencana Asuhan">
                                <textarea
                                    rows={2}
                                    className={riltInputClass}
                                    value={form.rencana_asuhan}
                                    onChange={(e) => setForm({ ...form, rencana_asuhan: e.target.value })}
                                />
                            </FormField>
                        </div>
                        <div className="md:col-span-2">
                            <FormField label="Instruksi Medis">
                                <textarea
                                    rows={2}
                                    className={riltInputClass}
                                    value={form.instruksi}
                                    onChange={(e) => setForm({ ...form, instruksi: e.target.value })}
                                />
                            </FormField>
                        </div>
                    </div>
                </PageCard>

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    <PageCard title={`Tindakan / Layanan (${layanans.length})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-1.5">ICD-9</th>
                                        <th className="p-1.5">Nama</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {layanans.map((l) => (
                                        <tr key={l.id} className="border-b">
                                            <td className="p-1.5 font-mono">{l.kode_icd9 || '—'}</td>
                                            <td className="p-1.5">{l.nama}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>

                    <PageCard title={`Penunjang (${penunjangs.length})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-1.5">Pemeriksaan</th>
                                        <th className="p-1.5">Hasil</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {penunjangs.map((p) => (
                                        <tr key={p.id} className="border-b">
                                            <td className="p-1.5">{p.nama_pemeriksaan}</td>
                                            <td className="p-1.5">{p.nilai_hasil || '—'}</td>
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
                                    <tr className="border-b">
                                        <th className="p-1.5">Obat</th>
                                        <th className="p-1.5">Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {obats.map((o) => (
                                        <tr key={o.id} className="border-b">
                                            <td className="p-1.5">{o.nama}</td>
                                            <td className="p-1.5">{o.jumlah}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                </div>
            </form>
        </AppLayout>
    );
}
