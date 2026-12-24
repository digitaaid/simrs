import { router } from '@inertiajs/react';
import { useState } from 'react';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import { showRiltToast } from '@/lib/toast';

export interface BerkasBpjsSummary {
    sep: string | null;
    nomorreferensi: string | null;
    nomorrujukan: string | null;
    surkon_status: 'dibuat' | 'tidak_kontrol' | 'belum';
    surkon_label: string;
    no_surat_kontrol: string | null;
    tgl_rencana_kontrol: string | null;
    alasan_tidak_kontrol: string | null;
}

interface BerkasBpjsCardProps {
    kodebooking: string;
    berkasBpjs: BerkasBpjsSummary;
}

type ActiveTab = 'ringkasan' | 'peserta' | 'rujukan' | 'sep_histori';

function getCsrf(): string {
    return document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
}

export function BerkasBpjsCard({ kodebooking, berkasBpjs }: BerkasBpjsCardProps) {
    const [tab, setTab] = useState<ActiveTab>('ringkasan');
    const [loadingDetail, setLoadingDetail] = useState(false);
    const [loadingPeserta, setLoadingPeserta] = useState(false);
    const [loadingRujukan, setLoadingRujukan] = useState(false);
    const [loadingSep, setLoadingSep] = useState(false);

    const [sepDetail, setSepDetail] = useState<Record<string, any> | null>(null);
    const [sepDetailError, setSepDetailError] = useState<string | null>(null);
    const [surkonDetail, setSurkonDetail] = useState<Record<string, any> | null>(null);
    const [surkonDetailError, setSurkonDetailError] = useState<string | null>(null);
    const [surkonInfo, setSurkonInfo] = useState<{ nomor: string | null; sumber: string | null }>({
        nomor: null,
        sumber: null,
    });

    const [peserta, setPeserta] = useState<Record<string, any> | null>(null);
    const [rujukans, setRujukans] = useState<Array<Record<string, any>>>([]);
    const [rujukanrs, setRujukanrs] = useState<Array<Record<string, any>>>([]);
    const [sepHistori, setSepHistori] = useState<Array<Record<string, any>>>([]);
    const [sepToDelete, setSepToDelete] = useState<string | null>(null);
    const [deletingSep, setDeletingSep] = useState(false);

    const loadDetailVclaim = async () => {
        setTab('ringkasan');
        setLoadingDetail(true);
        setSepDetailError(null);
        setSurkonDetailError(null);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/berkas-bpjs`,
                { headers: { Accept: 'application/json' } },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setSepDetail(json.sep_detail || null);
                setSepDetailError(json.sep_detail_error || null);
                setSurkonDetail(json.surkon_detail || null);
                setSurkonDetailError(json.surkon_detail_error || null);
                setSurkonInfo({
                    nomor: json.surkon_nomor || null,
                    sumber: json.surkon_sumber || null,
                });
                showRiltToast('success', 'Detail berkas VClaim berhasil dimuat.');
            } else {
                showRiltToast('error', json.message || 'Gagal memuat detail VClaim.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat menghubungi VClaim.');
        } finally {
            setLoadingDetail(false);
        }
    };

    const cekPeserta = async () => {
        setTab('peserta');
        setLoadingPeserta(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/berkas-bpjs/peserta`,
                {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setPeserta(json.peserta || null);
                showRiltToast('success', json.message || 'Data peserta BPJS dimuat.');
            } else {
                showRiltToast('error', json.message || 'Gagal memuat data peserta.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat cek peserta.');
        } finally {
            setLoadingPeserta(false);
        }
    };

    const loadRujukan = async () => {
        setTab('rujukan');
        setLoadingRujukan(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/berkas-bpjs/rujukan`,
                {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                },
            );
            const json = await res.json();
            setRujukans(json.rujukans || []);
            setRujukanrs(json.rujukanrs || []);
            if (json.ok) {
                showRiltToast('success', json.message || 'Histori rujukan dimuat.');
            } else {
                showRiltToast('warning', json.message || 'Data rujukan tidak ditemukan.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat memuat rujukan.');
        } finally {
            setLoadingRujukan(false);
        }
    };

    const loadSepHistori = async () => {
        setTab('sep_histori');
        setLoadingSep(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/berkas-bpjs/sep-histori`,
                {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                },
            );
            const json = await res.json();
            setSepHistori(json.seps || []);
            if (json.ok) {
                showRiltToast('success', json.message || 'Histori SEP dimuat.');
            } else {
                showRiltToast('warning', json.message || 'Gagal memuat histori SEP.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat memuat histori SEP.');
        } finally {
            setLoadingSep(false);
        }
    };

    const confirmHapusSep = async () => {
        if (!sepToDelete) {
            return;
        }
        setDeletingSep(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/berkas-bpjs/sep`,
                {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                    body: JSON.stringify({ noSep: sepToDelete }),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                showRiltToast('success', json.message || 'SEP berhasil dihapus.');
                setSepToDelete(null);
                await loadSepHistori();
                router.reload({ only: ['antrian', 'kunjungan', 'berkasBpjs'] });
            } else {
                showRiltToast('error', json.message || 'Gagal menghapus SEP.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat menghapus SEP.');
        } finally {
            setDeletingSep(false);
        }
    };

    return (
        <PageCard
            title="Berkas BPJS Kunjungan"
            actions={
                <div className="flex flex-wrap gap-1.5">
                    <button
                        type="button"
                        onClick={loadDetailVclaim}
                        disabled={loadingDetail}
                        className={riltButtonPrimaryClass}
                    >
                        {loadingDetail ? 'Memuat...' : 'Muat Detail VClaim'}
                    </button>
                    <button
                        type="button"
                        onClick={cekPeserta}
                        disabled={loadingPeserta}
                        className={riltButtonSecondaryClass}
                    >
                        {loadingPeserta ? 'Memuat...' : 'Cek Peserta'}
                    </button>
                    <button
                        type="button"
                        onClick={loadRujukan}
                        disabled={loadingRujukan}
                        className={riltButtonSecondaryClass}
                    >
                        {loadingRujukan ? 'Memuat...' : 'Histori Rujukan'}
                    </button>
                    <button
                        type="button"
                        onClick={loadSepHistori}
                        disabled={loadingSep}
                        className={riltButtonSecondaryClass}
                    >
                        {loadingSep ? 'Memuat...' : 'Histori SEP'}
                    </button>
                </div>
            }
        >
            <div className="space-y-4 text-xs">
                {/* Summary row */}
                <div className="grid grid-cols-1 gap-3 md:grid-cols-3">
                    <div>
                        <div className="text-slate-500">No SEP</div>
                        <div className="font-mono font-semibold text-slate-800">
                            {berkasBpjs.sep || (
                                <span className="text-red-600">Belum Ada SEP</span>
                            )}
                        </div>
                    </div>
                    <div>
                        <div className="text-slate-500">Nomor Referensi / Rujukan</div>
                        <div className="font-mono text-slate-800">
                            {berkasBpjs.nomorreferensi || berkasBpjs.nomorrujukan || '-'}
                        </div>
                    </div>
                    <div>
                        <div className="text-slate-500">Surat Kontrol</div>
                        <div>
                            {berkasBpjs.surkon_status === 'dibuat' ? (
                                <span className="rounded bg-emerald-100 px-2 py-0.5 font-semibold text-emerald-700">
                                    {berkasBpjs.no_surat_kontrol || 'Dibuat'}{' '}
                                    {berkasBpjs.tgl_rencana_kontrol
                                        ? `(${berkasBpjs.tgl_rencana_kontrol})`
                                        : ''}
                                </span>
                            ) : berkasBpjs.surkon_status === 'tidak_kontrol' ? (
                                <span className="rounded bg-sky-100 px-2 py-0.5 font-semibold text-sky-700">
                                    Tidak Kontrol
                                    {berkasBpjs.alasan_tidak_kontrol
                                        ? ` — ${berkasBpjs.alasan_tidak_kontrol}`
                                        : ''}
                                </span>
                            ) : (
                                <span className="rounded bg-red-100 px-2 py-0.5 font-semibold text-red-700">
                                    Belum Ada Surat Kontrol
                                </span>
                            )}
                        </div>
                    </div>
                </div>

                {/* Live VClaim Detail */}
                {tab === 'ringkasan' &&
                    (sepDetail || sepDetailError || surkonDetail || surkonDetailError) && (
                        <div className="grid grid-cols-1 gap-3 border-t border-slate-200 pt-3 md:grid-cols-2">
                            <div className="rounded border border-slate-200 bg-slate-50 p-3">
                                <div className="mb-1.5 font-semibold text-slate-700">
                                    Detail SEP (VClaim)
                                </div>
                                {sepDetailError && (
                                    <div className="text-red-600">{sepDetailError}</div>
                                )}
                                {sepDetail && (
                                    <div className="space-y-1 text-slate-700">
                                        <div>
                                            <span className="text-slate-500">No SEP:</span>{' '}
                                            <span className="font-mono font-semibold">
                                                {sepDetail.noSep}
                                            </span>
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Tgl SEP:</span>{' '}
                                            {sepDetail.tglSep || '-'}
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Poli:</span>{' '}
                                            {sepDetail.poli || '-'}
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Diagnosa:</span>{' '}
                                            {sepDetail.diagnosa || '-'}
                                        </div>
                                        <div>
                                            <span className="text-slate-500">DPJP:</span>{' '}
                                            {sepDetail.dpjp?.nmDPJP || '-'}
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Kelas Rawat:</span>{' '}
                                            {sepDetail.klsRawat?.klsRawatHak || '-'}
                                        </div>
                                    </div>
                                )}
                            </div>
                            <div className="rounded border border-slate-200 bg-slate-50 p-3">
                                <div className="mb-1.5 font-semibold text-slate-700">
                                    Detail Surat Kontrol (VClaim)
                                    {surkonInfo.sumber ? ` — ${surkonInfo.sumber}` : ''}
                                </div>
                                {surkonDetailError && (
                                    <div className="text-red-600">{surkonDetailError}</div>
                                )}
                                {surkonDetail ? (
                                    <div className="space-y-1 text-slate-700">
                                        <div>
                                            <span className="text-slate-500">No Surat:</span>{' '}
                                            <span className="font-mono font-semibold">
                                                {surkonDetail.noSuratKontrol}
                                            </span>
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Tgl Rencana:</span>{' '}
                                            {surkonDetail.tglRencanaKontrol || '-'}
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Poli Tujuan:</span>{' '}
                                            {surkonDetail.namaPoliTujuan || '-'}
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Dokter:</span>{' '}
                                            {surkonDetail.namaDokter || '-'}
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Jenis:</span>{' '}
                                            {surkonDetail.namaJnsKontrol || '-'}
                                        </div>
                                    </div>
                                ) : (
                                    !surkonDetailError && (
                                        <div className="text-slate-500">
                                            Tidak ada detail surat kontrol.
                                        </div>
                                    )
                                )}
                            </div>
                        </div>
                    )}

                {/* Peserta Tab */}
                {tab === 'peserta' && (
                    <div className="rounded border border-slate-200 bg-slate-50 p-3">
                        <div className="mb-2 font-semibold text-slate-700">
                            Data Kepesertaan BPJS
                        </div>
                        {peserta ? (
                            <div className="grid grid-cols-1 gap-2 md:grid-cols-3">
                                <div>
                                    <div className="text-slate-500">Nama / No Kartu</div>
                                    <div className="font-semibold">
                                        {peserta.nama} ({peserta.noKartu})
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Status Peserta</div>
                                    <div className="font-semibold text-emerald-700">
                                        {peserta.statusPeserta?.keterangan || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Hak Kelas / Jenis</div>
                                    <div>
                                        {peserta.hakKelas?.keterangan || '-'} /{' '}
                                        {peserta.jenisPeserta?.keterangan || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Faskes Tingkat 1</div>
                                    <div>{peserta.provUmum?.nmProvider || '-'}</div>
                                </div>
                                <div>
                                    <div className="text-slate-500">NIK</div>
                                    <div className="font-mono">{peserta.nik || '-'}</div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Tgl Lahir / JK</div>
                                    <div>
                                        {peserta.tglLahir || '-'} / {peserta.sex || '-'}
                                    </div>
                                </div>
                            </div>
                        ) : (
                            <div className="text-slate-500">
                                {loadingPeserta ? 'Memuat data peserta...' : 'Belum ada data peserta.'}
                            </div>
                        )}
                    </div>
                )}

                {/* Rujukan Tab */}
                {tab === 'rujukan' && (
                    <div className="space-y-3 border-t border-slate-200 pt-3">
                        <div>
                            <div className="mb-1.5 font-semibold text-slate-700">
                                Rujukan FKTP ({rujukans.length})
                            </div>
                            <ResponsiveTable>
                                <table className="w-full text-left text-xs">
                                    <thead>
                                        <tr className="border-b bg-slate-50 text-slate-600">
                                            <th className="p-2">No Kunjungan</th>
                                            <th className="p-2">Tgl Kunjungan</th>
                                            <th className="p-2">Perujuk</th>
                                            <th className="p-2">Poli Rujukan</th>
                                            <th className="p-2">Diagnosa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {rujukans.length === 0 ? (
                                            <tr>
                                                <td colSpan={5} className="p-2 text-center text-slate-500">
                                                    Tidak ada rujukan FKTP.
                                                </td>
                                            </tr>
                                        ) : (
                                            rujukans.map((r, i) => (
                                                <tr key={r.noKunjungan || i} className="border-b">
                                                    <td className="p-2 font-mono">{r.noKunjungan}</td>
                                                    <td className="p-2">{r.tglKunjungan || '-'}</td>
                                                    <td className="p-2">{r.provPerujuk?.nama || '-'}</td>
                                                    <td className="p-2">{r.poliRujukan?.nama || '-'}</td>
                                                    <td className="p-2">
                                                        {r.diagnosa?.kode} {r.diagnosa?.nama}
                                                    </td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </ResponsiveTable>
                        </div>

                        <div>
                            <div className="mb-1.5 font-semibold text-slate-700">
                                Rujukan RS ({rujukanrs.length})
                            </div>
                            <ResponsiveTable>
                                <table className="w-full text-left text-xs">
                                    <thead>
                                        <tr className="border-b bg-slate-50 text-slate-600">
                                            <th className="p-2">No Kunjungan</th>
                                            <th className="p-2">Tgl Kunjungan</th>
                                            <th className="p-2">Perujuk</th>
                                            <th className="p-2">Poli Rujukan</th>
                                            <th className="p-2">Diagnosa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {rujukanrs.length === 0 ? (
                                            <tr>
                                                <td colSpan={5} className="p-2 text-center text-slate-500">
                                                    Tidak ada rujukan RS.
                                                </td>
                                            </tr>
                                        ) : (
                                            rujukanrs.map((r, i) => (
                                                <tr key={r.noKunjungan || i} className="border-b">
                                                    <td className="p-2 font-mono">{r.noKunjungan}</td>
                                                    <td className="p-2">{r.tglKunjungan || '-'}</td>
                                                    <td className="p-2">{r.provPerujuk?.nama || '-'}</td>
                                                    <td className="p-2">{r.poliRujukan?.nama || '-'}</td>
                                                    <td className="p-2">
                                                        {r.diagnosa?.kode} {r.diagnosa?.nama}
                                                    </td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </ResponsiveTable>
                        </div>
                    </div>
                )}

                {/* Histori SEP Tab */}
                {tab === 'sep_histori' && (
                    <div className="border-t border-slate-200 pt-3">
                        <div className="mb-1.5 font-semibold text-slate-700">
                            Histori SEP 90 Hari Terakhir ({sepHistori.length})
                        </div>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b bg-slate-50 text-slate-600">
                                        <th className="p-2">No SEP</th>
                                        <th className="p-2">Tgl SEP</th>
                                        <th className="p-2">Poli</th>
                                        <th className="p-2">Jenis</th>
                                        <th className="p-2">Diagnosa</th>
                                        <th className="p-2 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {sepHistori.length === 0 ? (
                                        <tr>
                                            <td colSpan={6} className="p-2 text-center text-slate-500">
                                                {loadingSep
                                                    ? 'Memuat histori SEP...'
                                                    : 'Tidak ada data SEP dalam 90 hari terakhir.'}
                                            </td>
                                        </tr>
                                    ) : (
                                        sepHistori.map((s, i) => (
                                            <tr key={s.noSep || i} className="border-b">
                                                <td className="p-2 font-mono font-semibold">
                                                    {s.noSep}
                                                </td>
                                                <td className="p-2">{s.tglSep || '-'}</td>
                                                <td className="p-2">{s.poli || '-'}</td>
                                                <td className="p-2">
                                                    {s.jnsPelayanan === '1'
                                                        ? 'Rawat Inap'
                                                        : 'Rawat Jalan'}
                                                </td>
                                                <td className="p-2">{s.diagnosa || '-'}</td>
                                                <td className="p-2 text-right">
                                                    <button
                                                        type="button"
                                                        onClick={() => setSepToDelete(s.noSep)}
                                                        className={riltButtonDangerClass}
                                                    >
                                                        Hapus SEP
                                                    </button>
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </div>
                )}
            </div>

            <ConfirmDialog
                open={sepToDelete !== null}
                title="Hapus SEP BPJS"
                message={`Apakah Anda yakin ingin menghapus SEP ${sepToDelete ?? ''} dari BPJS VClaim? Jika sesuai dengan kunjungan ini, nomor SEP pada kunjungan & antrian juga akan dikosongkan.`}
                confirmLabel="Ya, Hapus SEP"
                variant="danger"
                loading={deletingSep}
                onConfirm={confirmHapusSep}
                onClose={() => setSepToDelete(null)}
            />
        </PageCard>
    );
}
