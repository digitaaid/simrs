import React, { useMemo, useState } from 'react';
import type { CpptItem, CpptResepDetail } from '@/components/rekammedis/types';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';

interface CpptRajalCardProps {
    cppts: CpptItem[];
    totalKunjungan?: number;
}

function getKunjunganStatusBadge(status: number): { label: string; cls: string } {
    switch (status) {
        case 1:
            return { label: 'Aktif', cls: 'bg-amber-500 text-white' };
        case 2:
            return { label: 'Selesai', cls: 'bg-emerald-600 text-white' };
        case 99:
            return { label: 'Batal', cls: 'bg-red-600 text-white' };
        default:
            return { label: String(status), cls: 'bg-slate-500 text-white' };
    }
}

function FieldLine({ label, value }: { label: string; value: string | number | null | undefined }) {
    if (value === null || value === undefined || String(value).trim() === '') {
        return null;
    }

    return (
        <div>
            <strong className="font-semibold text-slate-800 dark:text-slate-100">{label} :</strong>{' '}
            <span className="whitespace-pre-line">{value}</span>
        </div>
    );
}

function ResepList({
    title,
    kode,
    items,
}: {
    title: string;
    kode: string | null;
    items: CpptResepDetail[];
}) {
    if (!items || items.length === 0) {
        return null;
    }

    return (
        <div className="mt-1.5 border-t border-slate-200 pt-1.5 dark:border-slate-700">
            <div className="font-semibold text-slate-800 dark:text-slate-100">
                {title} :{' '}
                {kode && <span className="font-mono font-normal text-slate-600 dark:text-slate-300">{kode}</span>}
            </div>
            <div className="mt-0.5 space-y-0.5">
                {items.map((item) => (
                    <div key={item.id} className="leading-snug">
                        <strong className="font-semibold text-slate-800 dark:text-slate-100">
                            Rx {item.nama}
                        </strong>{' '}
                        ({item.jumlah ?? '-'})
                        {item.frekuensi ? ` ${item.frekuensi}` : ''}
                        {item.waktu ? ` ${item.waktu}` : ''}
                        {item.keterangan ? ` ${item.keterangan}` : ''}
                    </div>
                ))}
            </div>
        </div>
    );
}

export function CpptRajalCard({ cppts, totalKunjungan }: CpptRajalCardProps) {
    const [perPage, setPerPage] = useState<number>(2);
    const [page, setPage] = useState<number>(1);

    const total = cppts.length;
    const effectivePerPage = perPage === 0 ? Math.max(total, 1) : perPage;
    const totalPages = Math.max(1, Math.ceil(total / effectivePerPage));
    const currentPage = Math.min(page, totalPages);

    const visibleCppts = useMemo(() => {
        if (perPage === 0) {
            return cppts;
        }
        const start = (currentPage - 1) * perPage;
        return cppts.slice(start, start + perPage);
    }, [cppts, currentPage, perPage]);

    const handlePerPageChange = (value: number) => {
        setPerPage(value);
        setPage(1);
    };

    const startItem = total === 0 ? 0 : perPage === 0 ? 1 : (currentPage - 1) * perPage + 1;
    const endItem = total === 0 ? 0 : perPage === 0 ? total : Math.min(currentPage * perPage, total);
    const displayCount = totalKunjungan && totalKunjungan > total ? `${total} dari ${totalKunjungan}` : `${total}`;

    return (
        <PageCard
            title="Catatan Perkembangan Pasien Terintegrasi"
            actions={
                total > 0 ? (
                    <div className="flex flex-wrap items-center gap-2 text-xs">
                        <span className="text-slate-500 dark:text-slate-400">
                            {displayCount} kunjungan
                        </span>
                        <select
                            value={perPage}
                            onChange={(e) => handlePerPageChange(Number(e.target.value))}
                            className="rounded border border-slate-300 bg-white px-2 py-1 text-xs text-slate-700 focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200"
                            aria-label="Jumlah kunjungan per halaman"
                        >
                            <option value={2}>2 / halaman</option>
                            <option value={5}>5 / halaman</option>
                            <option value={10}>10 / halaman</option>
                            <option value={0}>Semua</option>
                        </select>
                    </div>
                ) : undefined
            }
        >
            {total === 0 ? (
                <div className="py-4 text-center text-xs text-slate-500">
                    Belum ada riwayat kunjungan.
                </div>
            ) : (
                <>
                    <ResponsiveTable>
                        <table className="w-full min-w-[900px] border-collapse border border-slate-200 text-left text-xs dark:border-slate-700">
                            <thead>
                                <tr className="bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                    <th className="w-[18%] border border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                        Kunjungan
                                    </th>
                                    <th className="w-[22%] border border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                        Perawat
                                    </th>
                                    <th className="w-[25%] border border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                        Dokter
                                    </th>
                                    <th className="w-[15%] border border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                        Penunjang
                                    </th>
                                    <th className="w-[20%] border border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                        Farmasi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {visibleCppts.map((k) => {
                                    const statusBadge = getKunjunganStatusBadge(k.status);
                                    const hasVitalsRow1 = Boolean(k.denyut_jantung || k.pernapasan);
                                    const hasVitalsRow2 = Boolean((k.sistole && k.distole) || k.suhu);
                                    const hasVitalsRow3 = Boolean(k.berat_badan || k.tinggi_badan || k.bsa);

                                    return (
                                        <tr
                                            key={k.id}
                                            className={`align-top text-slate-700 dark:text-slate-200 ${
                                                k.is_current
                                                    ? 'bg-brand-soft/40 dark:bg-brand-soft/20'
                                                    : 'bg-white dark:bg-slate-900'
                                            }`}
                                        >
                                            {/* Kunjungan */}
                                            <td className="border border-slate-200 px-2.5 py-2 leading-relaxed dark:border-slate-700">
                                                <div className="font-medium text-slate-800 dark:text-slate-100">
                                                    {k.unit || '-'}
                                                </div>
                                                <div>{k.dokter || '-'}</div>
                                                <div>Masuk : {k.tgl_masuk}</div>
                                                <div className="flex flex-wrap items-center gap-1">
                                                    <span>
                                                        Kunjungan :{' '}
                                                        <span className="font-mono">{k.kode}</span>
                                                    </span>
                                                    <span
                                                        className={`inline-block rounded px-1.5 py-0.5 text-[10px] font-semibold ${statusBadge.cls}`}
                                                    >
                                                        {statusBadge.label}
                                                    </span>
                                                    {k.is_current && (
                                                        <span className="inline-block rounded bg-brand px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                                            Saat Ini
                                                        </span>
                                                    )}
                                                </div>
                                            </td>

                                            {/* Perawat */}
                                            <td className="space-y-0.5 border border-slate-200 px-2.5 py-2 leading-relaxed dark:border-slate-700">
                                                <FieldLine label="Keluhan" value={k.keluhan_utama} />
                                                <FieldLine
                                                    label="Rwyat Pengobatan"
                                                    value={k.riwayat_pengobatan}
                                                />
                                                <FieldLine
                                                    label="Rwyat Penyakit"
                                                    value={k.riwayat_penyakit}
                                                />
                                                <FieldLine label="Rwyat Alergi" value={k.riwayat_alergi} />
                                                {hasVitalsRow1 && (
                                                    <div>
                                                        {k.denyut_jantung && (
                                                            <>
                                                                <strong>dj:</strong> {k.denyut_jantung} bpm,{' '}
                                                            </>
                                                        )}
                                                        {k.pernapasan && (
                                                            <>
                                                                <strong>rr:</strong> {k.pernapasan} spm,
                                                            </>
                                                        )}
                                                    </div>
                                                )}
                                                {hasVitalsRow2 && (
                                                    <div>
                                                        {k.sistole && k.distole && (
                                                            <>
                                                                <strong>td:</strong> {k.sistole}/{k.distole} mmHg,{' '}
                                                            </>
                                                        )}
                                                        {k.suhu && (
                                                            <>
                                                                <strong>suhu:</strong> {k.suhu} C,
                                                            </>
                                                        )}
                                                    </div>
                                                )}
                                                {hasVitalsRow3 && (
                                                    <div>
                                                        {k.berat_badan && (
                                                            <>
                                                                <strong>bb:</strong> {k.berat_badan} kg,{' '}
                                                            </>
                                                        )}
                                                        {k.tinggi_badan && (
                                                            <>
                                                                <strong>tb:</strong> {k.tinggi_badan} cm,{' '}
                                                            </>
                                                        )}
                                                        {k.bsa && (
                                                            <>
                                                                <strong>bsa:</strong> {k.bsa} m2
                                                            </>
                                                        )}
                                                    </div>
                                                )}
                                                <FieldLine label="Kesadaran" value={k.tingkat_kesadaran} />
                                                <FieldLine
                                                    label="Pemeriksaan Fisik"
                                                    value={k.pemeriksaan_fisik_perawat}
                                                />
                                                <FieldLine
                                                    label="Diagnosa"
                                                    value={k.diagnosa_keperawatan}
                                                />
                                                <FieldLine
                                                    label="Rencana"
                                                    value={k.rencana_keperawatan}
                                                />
                                                <FieldLine
                                                    label="Tindakan"
                                                    value={k.tindakan_keperawatan}
                                                />
                                                <FieldLine
                                                    label="Evaluasi"
                                                    value={k.evaluasi_keperawatan}
                                                />
                                                {(k.pic_perawat || k.waktu_asesmen_perawat) && (
                                                    <div className="pt-1 text-[11px] text-slate-500 dark:text-slate-400">
                                                        {k.pic_perawat && <div>{k.pic_perawat}</div>}
                                                        {k.waktu_asesmen_perawat && (
                                                            <div>{k.waktu_asesmen_perawat}</div>
                                                        )}
                                                    </div>
                                                )}
                                            </td>

                                            {/* Dokter */}
                                            <td className="space-y-0.5 border border-slate-200 px-2.5 py-2 leading-relaxed dark:border-slate-700">
                                                <FieldLine
                                                    label="Pemeriksaan Fisik"
                                                    value={k.pemeriksaan_fisik_dokter}
                                                />
                                                <FieldLine label="Diagnosa" value={k.diagnosa} />
                                                <FieldLine label="ICD10 Primer" value={k.icd1} />
                                                <FieldLine label="ICD10 Second" value={k.icd2} />
                                                <FieldLine label="ICD9 Procedure" value={k.icd9} />
                                                <FieldLine
                                                    label="Catatan Diagnosa"
                                                    value={k.diagnosa_dokter}
                                                />
                                                <FieldLine label="Rencana" value={k.rencana_medis} />
                                                <FieldLine label="Tindakan" value={k.tindakan_medis} />
                                                <FieldLine label="Instruksi" value={k.instruksi_medis} />
                                                <ResepList
                                                    title="Resep Obat"
                                                    kode={k.resep_obat_kode}
                                                    items={k.resep_obat_details}
                                                />
                                                {(k.pic_dokter || k.waktu_asesmen_dokter) && (
                                                    <div className="pt-1 text-[11px] text-slate-500 dark:text-slate-400">
                                                        {k.pic_dokter && <div>{k.pic_dokter}</div>}
                                                        {k.waktu_asesmen_dokter && (
                                                            <div>{k.waktu_asesmen_dokter}</div>
                                                        )}
                                                    </div>
                                                )}
                                            </td>

                                            {/* Penunjang */}
                                            <td className="space-y-0.5 border border-slate-200 px-2.5 py-2 leading-relaxed dark:border-slate-700">
                                                <FieldLine label="Laboratorium" value={k.pemeriksaan_lab} />
                                                <FieldLine label="Radiologi" value={k.pemeriksaan_rad} />
                                                <FieldLine
                                                    label="Penunjang"
                                                    value={k.pemeriksaan_penunjang}
                                                />
                                            </td>

                                            {/* Farmasi */}
                                            <td className="border border-slate-200 px-2.5 py-2 leading-relaxed dark:border-slate-700">
                                                {k.resep_farmasi_details.length > 0 && (
                                                    <div className="space-y-0.5">
                                                        <div className="font-semibold text-slate-800 dark:text-slate-100">
                                                            Resep Farmasi :{' '}
                                                            {k.resep_farmasi_kode && (
                                                                <span className="font-mono font-normal text-slate-600 dark:text-slate-300">
                                                                    {k.resep_farmasi_kode}
                                                                </span>
                                                            )}
                                                        </div>
                                                        {k.resep_farmasi_details.map((item) => (
                                                            <div key={item.id} className="leading-snug">
                                                                <strong className="font-semibold text-slate-800 dark:text-slate-100">
                                                                    Rx {item.nama}
                                                                </strong>{' '}
                                                                ({item.jumlah ?? '-'})
                                                                {item.frekuensi ? ` ${item.frekuensi}` : ''}
                                                                {item.waktu ? ` ${item.waktu}` : ''}
                                                                {item.keterangan ? ` ${item.keterangan}` : ''}
                                                            </div>
                                                        ))}
                                                    </div>
                                                )}
                                            </td>
                                        </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </ResponsiveTable>

                    {perPage !== 0 && totalPages > 1 && (
                        <div className="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 dark:text-slate-300">
                            <span>
                                Menampilkan {startItem}–{endItem} dari {total} kunjungan
                            </span>
                            <div className="flex items-center gap-1">
                                <button
                                    type="button"
                                    disabled={currentPage <= 1}
                                    onClick={() => setPage((p) => Math.max(1, p - 1))}
                                    className="rounded border border-slate-300 bg-white px-2.5 py-1 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-600 dark:bg-slate-800"
                                >
                                    &laquo; Sebelumnya
                                </button>
                                <span className="px-2 font-medium">
                                    Hal {currentPage} / {totalPages}
                                </span>
                                <button
                                    type="button"
                                    disabled={currentPage >= totalPages}
                                    onClick={() => setPage((p) => Math.min(totalPages, p + 1))}
                                    className="rounded border border-slate-300 bg-white px-2.5 py-1 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-600 dark:bg-slate-800"
                                >
                                    Berikutnya &raquo;
                                </button>
                            </div>
                        </div>
                    )}
                </>
            )}
        </PageCard>
    );
}
