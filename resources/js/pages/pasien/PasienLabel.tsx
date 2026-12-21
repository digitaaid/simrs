import { Head, router } from '@inertiajs/react';
import React, { useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

interface PasienInfo {
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string | null;
    tgl_lahir: string | null;
    gender: string | null;
    alamat: string | null;
}

interface Props {
    identitas: string;
    noidentitas: string;
    pasien: PasienInfo | null;
}

export default function PasienLabel({ identitas, noidentitas, pasien }: Props) {
    const [type, setType] = useState(identitas || 'norm');
    const [value, setValue] = useState(noidentitas || '');

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/label-pasien',
            { identitas: type, noidentitas: value },
            { preserveState: true, preserveScroll: true },
        );
    };

    return (
        <AppLayout
            title="Label Pasien"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pasien', href: '/rilt/pasien' },
                { label: 'Label Pasien' },
            ]}
        >
            <Head title="Label Pasien" />
            <div className="space-y-4">
                <PageCard title="Cari Pasien untuk Cetak Label">
                    <form onSubmit={handleSearch} className="flex flex-wrap gap-2">
                        <select
                            value={type}
                            onChange={(e) => setType(e.target.value)}
                            className={`${riltInputClass} max-w-[160px]`}
                        >
                            <option value="norm">No RM</option>
                            <option value="nik">NIK</option>
                            <option value="noka">No Kartu BPJS</option>
                        </select>
                        <input
                            type="text"
                            value={value}
                            onChange={(e) => setValue(e.target.value)}
                            placeholder="Masukkan nomor identitas..."
                            className={`${riltInputClass} max-w-sm`}
                            required
                        />
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cari Pasien
                        </button>
                    </form>
                </PageCard>

                {noidentitas && (
                    <PageCard title="Hasil Pencarian Label">
                        {pasien ? (
                            <div className="flex flex-wrap items-center justify-between gap-4 text-sm">
                                <div className="space-y-1">
                                    <div className="text-base font-semibold">
                                        {pasien.nama} ({pasien.norm})
                                    </div>
                                    <div>NIK: {pasien.nik || '—'} • BPJS: {pasien.nomorkartu || '—'}</div>
                                    <div>Tgl Lahir: {pasien.tgl_lahir || '—'} ({pasien.gender || '—'})</div>
                                    <div className="text-slate-500">{pasien.alamat || '—'}</div>
                                </div>
                                <a
                                    href={`/rilt/pasien/print-label?norm=${encodeURIComponent(pasien.norm)}`}
                                    target="_blank"
                                    rel="noreferrer"
                                    className={riltButtonPrimaryClass}
                                >
                                    Cetak Label PDF
                                </a>
                            </div>
                        ) : (
                            <p className="text-sm text-red-600">
                                Data pasien dengan {type.toUpperCase()} "{noidentitas}" tidak ditemukan.
                            </p>
                        )}
                    </PageCard>
                )}
            </div>
        </AppLayout>
    );
}
