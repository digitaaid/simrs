import { Head, router, useForm } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    Badge,
    Button,
    ConfirmDialog,
    EmptyState,
    FormField,
    Modal,
    PageCard,
    Pagination,
    riltInputClass,
    type PaginationLinkItem,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface SlipRow {
    id: number;
    no_slip: string;
    periode: string;
    nama_pegawai: string;
    jabatan: string;
    departemen: string;
    hari_hadir: number;
    gaji_pokok: number;
    tunjangan: number;
    jasa_medis: number;
    lembur_insentif: number;
    potongan_bpjs: number;
    potongan_pajak: number;
    potongan_lain: number;
    total_terima: number;
    status: 'DRAFT' | 'DISETUJUI' | 'DIBAYAR';
    catatan: string | null;
}

interface Props {
    slips: {
        data: SlipRow[];
        total: number;
        from: number | null;
        to: number | null;
        links: PaginationLinkItem[];
    };
    summary: {
        total_slip: number;
        total_jasa_medis: number;
        total_terima: number;
        total_dibayar: number;
    };
    filters: {
        periode: string;
        search: string;
    };
}

const rp = (n: number) => `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;

export default function PayrollKepegawaianIndex({ slips, summary, filters }: Props) {
    const [periode, setPeriode] = useState(filters.periode);
    const [search, setSearch] = useState(filters.search);
    const [persenJasa, setPersenJasa] = useState(10);
    const [showModal, setShowModal] = useState(false);
    const [generating, setGenerating] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState<SlipRow | null>(null);
    const [deleteBusy, setDeleteBusy] = useState(false);
    const firstRender = useRef(true);

    const form = useForm({
        id: null as number | null,
        periode: filters.periode,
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
        const merged = { ...filters, ...next };
        router.get(
            '/rilt/keuangan/kepegawaian',
            {
                periode: merged.periode,
                search: merged.search || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        if (search === filters.search) return;
        const t = setTimeout(() => visit({ search }), 320);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const handleGenerate = () => {
        setGenerating(true);
        router.post(
            '/rilt/keuangan/kepegawaian/generate',
            { periode, persen_jasa_medis: persenJasa },
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('success', `Payroll periode ${periode} berhasil digenerate.`),
                onError: () => showRiltToast('error', 'Gagal meng-generate payroll.'),
                onFinish: () => setGenerating(false),
            },
        );
    };

    const openNew = () => {
        form.clearErrors();
        form.setData({
            id: null,
            periode,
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
        setShowModal(true);
    };

    const openEdit = (s: SlipRow) => {
        form.clearErrors();
        form.setData({
            id: s.id,
            periode: s.periode,
            nama_pegawai: s.nama_pegawai,
            jabatan: s.jabatan,
            departemen: s.departemen,
            hari_hadir: s.hari_hadir,
            gaji_pokok: s.gaji_pokok,
            tunjangan: s.tunjangan,
            jasa_medis: s.jasa_medis,
            lembur_insentif: s.lembur_insentif,
            potongan_bpjs: s.potongan_bpjs,
            potongan_pajak: s.potongan_pajak,
            potongan_lain: s.potongan_lain,
            catatan: s.catatan ?? '',
        });
        setShowModal(true);
    };

    const submitSlip = (e: React.FormEvent) => {
        e.preventDefault();
        form.post('/rilt/keuangan/kepegawaian/slip', {
            preserveScroll: true,
            onSuccess: () => {
                setShowModal(false);
                showRiltToast('success', 'Slip gaji disimpan.');
            },
            onError: () => showRiltToast('error', 'Periksa kembali data slip gaji.'),
        });
    };

    const handleSetujui = (s: SlipRow) => {
        router.post(
            `/rilt/keuangan/kepegawaian/${s.id}/setujui`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('success', `Slip ${s.no_slip} disetujui.`),
            },
        );
    };

    const handleBayar = (s: SlipRow) => {
        router.post(
            `/rilt/keuangan/kepegawaian/${s.id}/bayar`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('success', `Slip ${s.no_slip} dibayarkan.`),
            },
        );
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleteBusy(true);
        router.delete(`/rilt/keuangan/kepegawaian/${deleteTarget.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', `Slip ${deleteTarget.no_slip} berhasil dihapus.`);
                setDeleteTarget(null);
            },
            onError: () => showRiltToast('error', 'Gagal menghapus slip gaji.'),
            onFinish: () => setDeleteBusy(false),
        });
    };

    const estimasiTerima = Math.max(
        0,
        Number(form.data.gaji_pokok) +
            Number(form.data.tunjangan) +
            Number(form.data.jasa_medis) +
            Number(form.data.lembur_insentif) -
            (Number(form.data.potongan_bpjs) +
                Number(form.data.potongan_pajak) +
                Number(form.data.potongan_lain)),
    );

    return (
        <AppLayout
            title="Pengelolaan Kepegawaian (Payroll)"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Payroll Kepegawaian' },
            ]}
        >
            <Head title="Pengelolaan Kepegawaian (Payroll)" />

            <div className="space-y-4">
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div className="rounded-xl border border-slate-200 bg-surface p-4 dark:border-slate-800">
                        <div className="text-xs text-slate-500">Total Slip</div>
                        <div className="mt-1 text-lg font-bold text-slate-900 dark:text-slate-100">
                            {summary.total_slip}
                        </div>
                    </div>
                    <div className="rounded-xl border border-sky-200 bg-sky-50/70 p-4 dark:border-sky-900/60 dark:bg-sky-950/30">
                        <div className="text-xs text-sky-700 dark:text-sky-300">Total Jasa Medis</div>
                        <div className="mt-1 text-lg font-bold text-sky-900 dark:text-sky-100">
                            {rp(summary.total_jasa_medis)}
                        </div>
                    </div>
                    <div className="rounded-xl border border-violet-200 bg-violet-50/70 p-4 dark:border-violet-900/60 dark:bg-violet-950/30">
                        <div className="text-xs text-violet-700 dark:text-violet-300">Total Terima</div>
                        <div className="mt-1 text-lg font-bold text-violet-900 dark:text-violet-100">
                            {rp(summary.total_terima)}
                        </div>
                    </div>
                    <div className="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <div className="text-xs text-emerald-700 dark:text-emerald-300">Sudah Dibayar</div>
                        <div className="mt-1 text-lg font-bold text-emerald-900 dark:text-emerald-100">
                            {rp(summary.total_dibayar)}
                        </div>
                    </div>
                </div>

                <PageCard
                    title={`Payroll Periode ${filters.periode}`}
                    noPadding
                    actions={
                        <div className="flex flex-wrap items-center gap-2">
                            <input
                                type="number"
                                min={0}
                                max={100}
                                value={persenJasa}
                                onChange={(e) => setPersenJasa(Number(e.target.value))}
                                className={`${riltInputClass} w-20`}
                                title="Persentase jasa medis (%)"
                            />
                            <Button size="sm" variant="secondary" loading={generating} onClick={handleGenerate}>
                                Generate Draft
                            </Button>
                            <Button size="sm" variant="primary" onClick={openNew}>
                                + Tambah Slip
                            </Button>
                        </div>
                    }
                >
                    <div className="flex flex-wrap items-center gap-2 border-b border-slate-200 p-4 dark:border-slate-800">
                        <input
                            type="month"
                            value={periode}
                            onChange={(e) => {
                                setPeriode(e.target.value);
                                visit({ periode: e.target.value });
                            }}
                            className={`${riltInputClass} w-auto`}
                        />
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama pegawai, no slip, jabatan..."
                            className={`${riltInputClass} max-w-sm flex-1`}
                        />
                    </div>

                    {slips.data.length === 0 ? (
                        <EmptyState
                            title="Belum ada slip gaji"
                            description="Klik 'Generate Draft' untuk menghitung otomatis dari absensi & jasa medis, atau tambah slip manual."
                        />
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-3.5 py-2.5">Slip / Pegawai</th>
                                        <th className="px-3.5 py-2.5">Jabatan / Dept</th>
                                        <th className="px-3.5 py-2.5 text-right">Gaji + Tunj.</th>
                                        <th className="px-3.5 py-2.5 text-right">Jasa Medis</th>
                                        <th className="px-3.5 py-2.5 text-right">Potongan</th>
                                        <th className="px-3.5 py-2.5 text-right">Total Terima</th>
                                        <th className="px-3.5 py-2.5">Status</th>
                                        <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {slips.data.map((s) => {
                                        const gajiTunj = s.gaji_pokok + s.tunjangan + s.lembur_insentif;
                                        const potongan = s.potongan_bpjs + s.potongan_pajak + s.potongan_lain;
                                        return (
                                            <tr key={s.id}>
                                                <td className="px-3.5 py-2.5">
                                                    <div className="font-medium">{s.nama_pegawai}</div>
                                                    <div className="font-mono text-[11px] text-slate-500">
                                                        {s.no_slip} &bull; {s.hari_hadir} hr hadir
                                                    </div>
                                                </td>
                                                <td className="px-3.5 py-2.5">
                                                    <div>{s.jabatan}</div>
                                                    <div className="text-[11px] text-slate-500">{s.departemen}</div>
                                                </td>
                                                <td className="px-3.5 py-2.5 text-right font-mono">{rp(gajiTunj)}</td>
                                                <td className="px-3.5 py-2.5 text-right font-mono">{rp(s.jasa_medis)}</td>
                                                <td className="px-3.5 py-2.5 text-right font-mono text-rose-600">
                                                    {rp(potongan)}
                                                </td>
                                                <td className="px-3.5 py-2.5 text-right font-mono font-semibold">
                                                    {rp(s.total_terima)}
                                                </td>
                                                <td className="px-3.5 py-2.5">
                                                    <Badge
                                                        variant={
                                                            s.status === 'DIBAYAR'
                                                                ? 'success'
                                                                : s.status === 'DISETUJUI'
                                                                  ? 'info'
                                                                  : 'warning'
                                                        }
                                                    >
                                                        {s.status}
                                                    </Badge>
                                                </td>
                                                <td className="px-3.5 py-2.5 text-right whitespace-nowrap">
                                                    <div className="inline-flex gap-1">
                                                        {s.status !== 'DIBAYAR' && (
                                                            <Button size="sm" variant="secondary" onClick={() => openEdit(s)}>
                                                                Edit
                                                            </Button>
                                                        )}
                                                        {s.status === 'DRAFT' && (
                                                            <Button size="sm" variant="outline" onClick={() => handleSetujui(s)}>
                                                                Setujui
                                                            </Button>
                                                        )}
                                                        {s.status !== 'DIBAYAR' && (
                                                            <Button size="sm" variant="primary" onClick={() => handleBayar(s)}>
                                                                Bayar
                                                            </Button>
                                                        )}
                                                        {s.status !== 'DIBAYAR' && (
                                                            <Button
                                                                size="sm"
                                                                variant="ghost"
                                                                onClick={() => setDeleteTarget(s)}
                                                                className="text-rose-600 hover:bg-rose-50"
                                                            >
                                                                Hapus
                                                            </Button>
                                                        )}
                                                    </div>
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                    )}

                    <Pagination
                        links={slips.links}
                        from={slips.from}
                        to={slips.to}
                        total={slips.total}
                        onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                    />
                </PageCard>
            </div>

            <Modal
                open={showModal}
                onClose={() => !form.processing && setShowModal(false)}
                title={form.data.id ? 'Edit Slip Gaji' : 'Tambah Slip Gaji'}
                size="lg"
                footer={
                    <>
                        <div className="mr-auto text-xs">
                            Estimasi Total Terima:{' '}
                            <strong className="font-mono text-emerald-700 dark:text-emerald-300">
                                {rp(estimasiTerima)}
                            </strong>
                        </div>
                        <Button variant="secondary" onClick={() => setShowModal(false)} disabled={form.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-slip-gaji" variant="primary" loading={form.processing}>
                            Simpan Slip
                        </Button>
                    </>
                }
            >
                <form id="form-slip-gaji" onSubmit={submitSlip} className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <FormField label="Nama Pegawai *" error={form.errors.nama_pegawai}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.data.nama_pegawai}
                            onChange={(e) => form.setData('nama_pegawai', e.target.value)}
                            required
                        />
                    </FormField>
                    <FormField label="Jabatan" error={form.errors.jabatan}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.data.jabatan}
                            onChange={(e) => form.setData('jabatan', e.target.value)}
                        />
                    </FormField>
                    <FormField label="Departemen" error={form.errors.departemen}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.data.departemen}
                            onChange={(e) => form.setData('departemen', e.target.value)}
                        />
                    </FormField>

                    <FormField label="Hari Hadir" error={form.errors.hari_hadir}>
                        <input
                            type="number"
                            min={0}
                            className={riltInputClass}
                            value={form.data.hari_hadir}
                            onChange={(e) => form.setData('hari_hadir', Number(e.target.value))}
                        />
                    </FormField>
                    <FormField label="Gaji Pokok (Rp)" error={form.errors.gaji_pokok}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.gaji_pokok}
                            onChange={(e) => form.setData('gaji_pokok', Number(e.target.value))}
                        />
                    </FormField>
                    <FormField label="Tunjangan (Rp)" error={form.errors.tunjangan}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.tunjangan}
                            onChange={(e) => form.setData('tunjangan', Number(e.target.value))}
                        />
                    </FormField>

                    <FormField label="Jasa Medis (Rp)" error={form.errors.jasa_medis}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.jasa_medis}
                            onChange={(e) => form.setData('jasa_medis', Number(e.target.value))}
                        />
                    </FormField>
                    <FormField label="Lembur / Insentif (Rp)" error={form.errors.lembur_insentif}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.lembur_insentif}
                            onChange={(e) => form.setData('lembur_insentif', Number(e.target.value))}
                        />
                    </FormField>
                    <FormField label="Potongan BPJS (Rp)" error={form.errors.potongan_bpjs}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.potongan_bpjs}
                            onChange={(e) => form.setData('potongan_bpjs', Number(e.target.value))}
                        />
                    </FormField>

                    <FormField label="Potongan Pajak (Rp)" error={form.errors.potongan_pajak}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.potongan_pajak}
                            onChange={(e) => form.setData('potongan_pajak', Number(e.target.value))}
                        />
                    </FormField>
                    <FormField label="Potongan Lain (Rp)" error={form.errors.potongan_lain}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.potongan_lain}
                            onChange={(e) => form.setData('potongan_lain', Number(e.target.value))}
                        />
                    </FormField>
                    <div className="sm:col-span-3">
                        <FormField label="Catatan" error={form.errors.catatan}>
                            <textarea
                                rows={2}
                                className={riltInputClass}
                                value={form.data.catatan}
                                onChange={(e) => form.setData('catatan', e.target.value)}
                            />
                        </FormField>
                    </div>
                </form>
            </Modal>

            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => !deleteBusy && setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleteBusy}
                variant="danger"
                title="Hapus Slip Gaji?"
                confirmLabel="Ya, Hapus"
                message={
                    deleteTarget ? (
                        <p>
                            Slip gaji <strong className="font-mono">{deleteTarget.no_slip}</strong> atas nama{' '}
                            <strong>{deleteTarget.nama_pegawai}</strong> akan dihapus.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
