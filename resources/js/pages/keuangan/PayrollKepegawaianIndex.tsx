import { Head, router } from '@inertiajs/react';
import React, { useState } from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface SlipRow {
    id: number;
    no_slip: string;
    periode: string;
    nama_pegawai: string;
    jabatan: string | null;
    departemen: string | null;
    hari_hadir: number;
    gaji_pokok: number;
    tunjangan: number;
    jasa_medis: number;
    lembur_insentif: number;
    potongan_bpjs: number;
    potongan_pajak: number;
    potongan_lain: number;
    total_terima: number;
    status: string;
    catatan: string | null;
}

interface Props {
    slips: { data: SlipRow[]; total: number };
    summary: { total_slip: number; total_terima: number; total_dibayar: number };
    filters: { periode: string; search: string };
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function PayrollKepegawaianIndex({ slips, summary, filters }: Props) {
    const [persenJasa, setPersenJasa] = useState('30');
    const [modalOpen, setModalOpen] = useState(false);
    const [busy, setBusy] = useState(false);
    const [form, setForm] = useState({
        id: null as number | null,
        nama_pegawai: '',
        jabatan: 'Pegawai',
        departemen: '-',
        hari_hadir: 0,
        gaji_pokok: 0,
        tunjangan: 0,
        jasa_medis: 0,
        lembur_insentif: 0,
        potongan_bpjs: 0,
        potongan_pajak: 0,
        potongan_lain: 0,
        catatan: '',
    });

    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/keuangan/kepegawaian', { ...filters, ...next }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const handleGenerate = () => {
        if (!confirm(`Generate draft payroll periode ${filters.periode}?`)) return;
        router.post(
            '/rilt/keuangan/kepegawaian/generate',
            { periode: filters.periode, persen_jasa_medis: Number(persenJasa) },
            { preserveScroll: true, onSuccess: () => showRiltToast('Payroll digenerate.', 'success') },
        );
    };

    const openEdit = (row?: SlipRow) => {
        if (row) {
            setForm({
                id: row.id,
                nama_pegawai: row.nama_pegawai,
                jabatan: row.jabatan ?? 'Pegawai',
                departemen: row.departemen ?? '-',
                hari_hadir: row.hari_hadir,
                gaji_pokok: row.gaji_pokok,
                tunjangan: row.tunjangan,
                jasa_medis: row.jasa_medis,
                lembur_insentif: row.lembur_insentif,
                potongan_bpjs: row.potongan_bpjs,
                potongan_pajak: row.potongan_pajak,
                potongan_lain: row.potongan_lain,
                catatan: row.catatan ?? '',
            });
        } else {
            setForm({
                id: null,
                nama_pegawai: '',
                jabatan: 'Pegawai',
                departemen: '-',
                hari_hadir: 0,
                gaji_pokok: 0,
                tunjangan: 0,
                jasa_medis: 0,
                lembur_insentif: 0,
                potongan_bpjs: 0,
                potongan_pajak: 0,
                potongan_lain: 0,
                catatan: '',
            });
        }
        setModalOpen(true);
    };

    const submitSlip = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/keuangan/kepegawaian/slip',
            { ...form, periode: filters.periode },
            {
                onSuccess: () => {
                    setModalOpen(false);
                    showRiltToast('Slip gaji disimpan.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Payroll Kepegawaian"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Payroll Kepegawaian' },
            ]}
        >
            <Head title="Payroll Kepegawaian" />
            <div className="space-y-4">
                <div className="grid grid-cols-3 gap-3 text-sm">
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Jumlah Slip</div>
                        <div className="font-bold">{summary.total_slip}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Take Home Pay</div>
                        <div className="font-bold text-blue-600">{rp(summary.total_terima)}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Sudah Dibayar</div>
                        <div className="font-bold text-emerald-600">{rp(summary.total_dibayar)}</div>
                    </div>
                </div>

                <PageCard
                    title={`Daftar Slip Gaji (${filters.periode})`}
                    actions={
                        <div className="flex flex-wrap items-center gap-2">
                            <input
                                type="number"
                                min={0}
                                max={100}
                                value={persenJasa}
                                onChange={(e) => setPersenJasa(e.target.value)}
                                className={`${riltInputClass} w-20`}
                                title="Persen Jasa Medis"
                            />
                            <button type="button" onClick={handleGenerate} className={riltButtonSecondaryClass}>
                                Generate Periode
                            </button>
                            <button type="button" onClick={() => openEdit()} className={riltButtonPrimaryClass}>
                                + Tambah Slip
                            </button>
                        </div>
                    }
                >
                    <div className="mb-4 flex flex-wrap gap-2">
                        <input
                            type="month"
                            value={filters.periode}
                            onChange={(e) => visit({ periode: e.target.value })}
                            className={`${riltInputClass} max-w-[180px]`}
                        />
                        <input
                            type="search"
                            defaultValue={filters.search}
                            onKeyDown={(e) => e.key === 'Enter' && visit({ search: e.currentTarget.value })}
                            placeholder="Cari nama pegawai / no slip (Enter)..."
                            className={`${riltInputClass} max-w-sm`}
                        />
                    </div>

                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">No Slip</th>
                                    <th className="p-2">Pegawai / Jabatan</th>
                                    <th className="p-2 text-right">Hadir</th>
                                    <th className="p-2 text-right">Jasa Medis</th>
                                    <th className="p-2 text-right">Total Terima</th>
                                    <th className="p-2">Status</th>
                                    <th className="p-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {slips.data.map((row) => (
                                    <tr key={row.id} className="border-b">
                                        <td className="p-2 font-mono text-xs">{row.no_slip}</td>
                                        <td className="p-2 text-xs">
                                            <div className="font-medium">{row.nama_pegawai}</div>
                                            <div className="text-slate-500">{row.jabatan} • {row.departemen}</div>
                                        </td>
                                        <td className="p-2 text-right text-xs">{row.hari_hadir}</td>
                                        <td className="p-2 text-right font-mono text-xs">{rp(row.jasa_medis)}</td>
                                        <td className="p-2 text-right font-mono text-xs font-semibold">{rp(row.total_terima)}</td>
                                        <td className="p-2 text-xs">{row.status}</td>
                                        <td className="p-2 text-right">
                                            <div className="inline-flex flex-wrap gap-1">
                                                <a
                                                    href={`/keuangan/print/slip-gaji/${row.id}`}
                                                    target="_blank"
                                                    rel="noreferrer"
                                                    className="rounded border border-slate-200 px-2 py-1 text-xs"
                                                >
                                                    Cetak
                                                </a>
                                                {row.status !== 'DIBAYAR' && (
                                                    <>
                                                        <button type="button" onClick={() => openEdit(row)} className="rounded border border-blue-200 px-2 py-1 text-xs text-blue-600">
                                                            Edit
                                                        </button>
                                                        {row.status === 'DRAFT' && (
                                                            <button type="button" onClick={() => router.post(`/rilt/keuangan/kepegawaian/${row.id}/setujui`, {}, { preserveScroll: true })} className="rounded border border-amber-200 px-2 py-1 text-xs text-amber-700">
                                                                Setujui
                                                            </button>
                                                        )}
                                                        <button type="button" onClick={() => confirm(`Bayarkan slip ${row.no_slip}?`) && router.post(`/rilt/keuangan/kepegawaian/${row.id}/bayar`, {}, { preserveScroll: true })} className="rounded border border-emerald-200 px-2 py-1 text-xs text-emerald-700">
                                                            Bayar
                                                        </button>
                                                    </>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                </PageCard>
            </div>

            <Modal open={modalOpen} onClose={() => setModalOpen(false)} title={form.id ? 'Edit Slip Gaji' : 'Tambah Slip Gaji'}>
                <form onSubmit={submitSlip} className="space-y-3">
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Nama Pegawai">
                            <input type="text" className={riltInputClass} value={form.nama_pegawai} onChange={(e) => setForm({ ...form, nama_pegawai: e.target.value })} required />
                        </FormField>
                        <FormField label="Jabatan">
                            <input type="text" className={riltInputClass} value={form.jabatan} onChange={(e) => setForm({ ...form, jabatan: e.target.value })} />
                        </FormField>
                        <FormField label="Gaji Pokok">
                            <input type="number" min={0} className={riltInputClass} value={form.gaji_pokok} onChange={(e) => setForm({ ...form, gaji_pokok: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Tunjangan">
                            <input type="number" min={0} className={riltInputClass} value={form.tunjangan} onChange={(e) => setForm({ ...form, tunjangan: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Jasa Medis">
                            <input type="number" min={0} className={riltInputClass} value={form.jasa_medis} onChange={(e) => setForm({ ...form, jasa_medis: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Lembur / Insentif">
                            <input type="number" min={0} className={riltInputClass} value={form.lembur_insentif} onChange={(e) => setForm({ ...form, lembur_insentif: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Potongan BPJS">
                            <input type="number" min={0} className={riltInputClass} value={form.potongan_bpjs} onChange={(e) => setForm({ ...form, potongan_bpjs: Number(e.target.value) })} />
                        </FormField>
                        <FormField label="Potongan Pajak">
                            <input type="number" min={0} className={riltInputClass} value={form.potongan_pajak} onChange={(e) => setForm({ ...form, potongan_pajak: Number(e.target.value) })} />
                        </FormField>
                    </div>
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button type="button" onClick={() => setModalOpen(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
