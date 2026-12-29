import { Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { AnjunganInfoCard, AnjunganShell } from '@/components/antrian/AnjunganShell';
import { type DisplayTheme } from '@/components/antrian/QueueDisplayShell';

interface PoliklinikOption {
    kodesubspesialis: string;
    namasubspesialis: string;
}

interface JadwalOption {
    id: number;
    jampraktek: string;
    namadokter: string;
    namapoli: string;
    libur?: number | boolean | null;
}

interface RujukanItem {
    noKunjungan: string;
    tglKunjungan: string;
    kodePoli: string;
    namaPoli: string;
    asalRujukan: string;
}

interface SuratKontrolItem {
    noSuratKontrol: string;
    poliTujuan: string;
    namaPoliTujuan: string;
    tglRencanaKontrol: string;
    terbitSEP: string;
}

interface PasienData {
    pasienbaru: number;
    nik: string;
    nomorkartu: string;
    norm: string;
    nama: string;
    nohp: string;
    tgl_lahir: string;
    gender: string;
    hakkelas: string;
    jenispeserta: string;
}

interface Props {
    clinicTitle: string;
    tagline: string;
    logoUrl: string;
    qrImageUrl: string;
    infoImageUrl: string;
    theme: DisplayTheme;
    tanggal: string;
    polikliniks: PoliklinikOption[];
    urls: {
        home: string;
        cari: string;
        jadwal: string;
        daftar: string;
    };
}

function getCsrfToken(): string {
    const el = document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement | null;
    return el?.content ?? '';
}

export default function AnjunganAntrianMandiri(props: Props) {
    const { flash } = usePage<{ flash?: { error?: string; success?: string } }>().props;

    const [inputIdentitas, setInputIdentitas] = useState<'nik' | 'nomorkartu'>('nik');
    const [nik, setNik] = useState('');
    const [nomorkartu, setNomorkartu] = useState('');
    const [showKeypad, setShowKeypad] = useState(true);

    const [alert, setAlert] = useState<{ type: 'success' | 'danger' | 'info'; message: string } | null>(null);
    const [loadingMessage, setLoadingMessage] = useState<string | null>(null);
    const [searching, setSearching] = useState(false);

    const [pasien, setPasien] = useState<PasienData | null>(null);
    const [rujukans, setRujukans] = useState<RujukanItem[]>([]);
    const [rujukanRs, setRujukanRs] = useState<RujukanItem[]>([]);
    const [suratKontrols, setSuratKontrols] = useState<SuratKontrolItem[]>([]);

    const [nomorReferensi, setNomorReferensi] = useState('');
    const [jenisKunjungan, setJenisKunjungan] = useState<number | null>(null);
    const [kodePoli, setKodePoli] = useState('');
    const [jadwals, setJadwals] = useState<JadwalOption[]>([]);
    const [jadwalId, setJadwalId] = useState<string>('');

    const currentInputValue = inputIdentitas === 'nik' ? nik : nomorkartu;

    const switchIdentitas = (mode: 'nik' | 'nomorkartu') => {
        setInputIdentitas(mode);
        setShowKeypad(true);
        setNik('');
        setNomorkartu('');
        setPasien(null);
        setRujukans([]);
        setRujukanRs([]);
        setSuratKontrols([]);
        setNomorReferensi('');
        setJenisKunjungan(null);
        setKodePoli('');
        setJadwals([]);
        setJadwalId('');
        setAlert(null);
    };

    const addDigit = (digit: string) => {
        if (inputIdentitas === 'nik') {
            setNik((prev) => (prev.length < 16 ? prev + digit : prev));
        } else {
            setNomorkartu((prev) => (prev.length < 13 ? prev + digit : prev));
        }
    };

    const deleteDigit = () => {
        if (inputIdentitas === 'nik') {
            setNik((prev) => prev.slice(0, -1));
        } else {
            setNomorkartu((prev) => prev.slice(0, -1));
        }
    };

    const clearDigits = () => {
        if (inputIdentitas === 'nik') {
            setNik('');
        } else {
            setNomorkartu('');
        }
    };

    const loadJadwal = async (poli: string) => {
        setKodePoli(poli);
        setJadwalId('');
        setJadwals([]);
        if (!poli) {
            return;
        }
        try {
            const response = await fetch(`${props.urls.jadwal}?kodepoli=${encodeURIComponent(poli)}`, {
                headers: { Accept: 'application/json' },
            });
            if (response.ok) {
                const json = (await response.json()) as { jadwals?: JadwalOption[] };
                setJadwals(json.jadwals ?? []);
            }
        } catch {
            setAlert({ type: 'danger', message: 'Gagal memuat jadwal dokter untuk poliklinik yang dipilih.' });
        }
    };

    const handleCariPasien = async () => {
        const nilai = currentInputValue.trim();
        if (!nilai) {
            setAlert({
                type: 'danger',
                message: 'Mohon maaf, silakan isi NIK atau Nomor Kartu BPJS terlebih dahulu.',
            });
            return;
        }

        setSearching(true);
        setLoadingMessage('Mencari data pasien & rujukan BPJS...');
        setAlert(null);
        setPasien(null);
        setRujukans([]);
        setRujukanRs([]);
        setSuratKontrols([]);
        setNomorReferensi('');
        setJenisKunjungan(null);
        setKodePoli('');
        setJadwals([]);
        setJadwalId('');

        try {
            const response = await fetch(props.urls.cari, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify({
                    inputidentitas: inputIdentitas,
                    nilai,
                }),
            });
            const json = (await response.json()) as {
                ok?: boolean;
                message?: string;
                pasien?: PasienData;
                rujukans?: RujukanItem[];
                rujukanrs?: RujukanItem[];
                suratkontrols?: SuratKontrolItem[];
            };

            if (!response.ok || !json.ok || !json.pasien) {
                setAlert({
                    type: 'danger',
                    message: json.message ?? 'Pasien atau data kepesertaan BPJS tidak ditemukan.',
                });
                return;
            }

            setPasien(json.pasien);
            setNik(json.pasien.nik);
            setNomorkartu(json.pasien.nomorkartu);
            setRujukans(json.rujukans ?? []);
            setRujukanRs(json.rujukanrs ?? []);
            setSuratKontrols(json.suratkontrols ?? []);
            setShowKeypad(false);
            setAlert({ type: 'success', message: json.message ?? `Pasien ditemukan atas nama ${json.pasien.nama}` });
        } catch {
            setAlert({ type: 'danger', message: 'Terjadi kesalahan saat menghubungi server BPJS.' });
        } finally {
            setSearching(false);
            setLoadingMessage(null);
        }
    };

    const handlePilihSurat = (ref: string, jenis: number, poli: string) => {
        setNomorReferensi(ref);
        setJenisKunjungan(jenis);
        void loadJadwal(poli);
    };

    const handleDaftar = () => {
        if (!pasien || !jadwalId || !nomorReferensi || !jenisKunjungan) {
            setAlert({ type: 'danger', message: 'Mohon lengkapi rujukan/surat kontrol, poliklinik, dan jadwal dokter.' });
            return;
        }
        setLoadingMessage('Mendaftarkan antrian & menerbitkan SEP...');
        router.post(
            props.urls.daftar,
            {
                jadwal_id: Number(jadwalId),
                pasienbaru: pasien.pasienbaru,
                nik: pasien.nik,
                nomorkartu: pasien.nomorkartu,
                norm: pasien.norm,
                nama: pasien.nama,
                nohp: pasien.nohp,
                tgl_lahir: pasien.tgl_lahir,
                gender: pasien.gender,
                hakkelas: pasien.hakkelas,
                jenispeserta: pasien.jenispeserta,
                jeniskunjungan: jenisKunjungan,
                nomorreferensi: nomorReferensi,
            },
            {
                onFinish: () => setLoadingMessage(null),
            },
        );
    };

    const hasReferences = rujukans.length > 0 || rujukanRs.length > 0 || suratKontrols.length > 0;

    return (
        <AnjunganShell
            title="Anjungan Pelayanan Mandiri"
            clinicTitle={props.clinicTitle}
            tagline={props.tagline}
            logoUrl={props.logoUrl}
            theme={props.theme}
            tanggal={props.tanggal}
            loadingMessage={loadingMessage}
        >
            <div className="grid flex-1 grid-cols-1 gap-4 lg:grid-cols-12">
                <section
                    className="flex flex-col overflow-hidden rounded-[18px] bg-white lg:col-span-7"
                    style={{
                        border: '1px solid var(--ks-border-blue)',
                        boxShadow: '0 8px 24px rgba(var(--ks-accent-shadow-rgb), 0.08)',
                    }}
                >
                    <div
                        className="flex items-center justify-between gap-2 px-5 py-3.5 text-white"
                        style={{
                            background: 'linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-teal) 100%)',
                        }}
                    >
                        <span className="text-base font-bold md:text-lg">Formulir Antrian Mandiri</span>
                        <span
                            className="rounded bg-white px-2 py-0.5 text-[11px] font-bold tracking-wide"
                            style={{ color: 'var(--ks-green-dark)' }}
                        >
                            BPJS / RUJUKAN
                        </span>
                    </div>

                    <div className="flex-1 space-y-4 p-5">
                        {flash?.error && (
                            <div className="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                                {flash.error}
                            </div>
                        )}

                        {alert && (
                            <div
                                className={`rounded-xl border px-4 py-3 text-sm font-semibold ${
                                    alert.type === 'success'
                                        ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                                        : alert.type === 'info'
                                          ? 'border-sky-200 bg-sky-50 text-sky-800'
                                          : 'border-red-200 bg-red-50 text-red-700'
                                }`}
                            >
                                {alert.message}
                            </div>
                        )}

                        <div>
                            <label className="mb-2 block text-sm font-bold text-slate-700">
                                Pilih Identitas Pencarian:
                            </label>
                            <div className="flex flex-wrap gap-3">
                                <button
                                    type="button"
                                    onClick={() => switchIdentitas('nik')}
                                    className={`rounded-xl border px-4 py-2 text-sm font-bold transition ${
                                        inputIdentitas === 'nik'
                                            ? 'border-emerald-600 bg-emerald-600 text-white shadow-sm'
                                            : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'
                                    }`}
                                >
                                    NIK Pasien (16 digit)
                                </button>
                                <button
                                    type="button"
                                    onClick={() => switchIdentitas('nomorkartu')}
                                    className={`rounded-xl border px-4 py-2 text-sm font-bold transition ${
                                        inputIdentitas === 'nomorkartu'
                                            ? 'border-emerald-600 bg-emerald-600 text-white shadow-sm'
                                            : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'
                                    }`}
                                >
                                    Nomor Kartu BPJS (13 digit)
                                </button>
                            </div>
                        </div>

                        <div className="flex flex-col gap-2 sm:flex-row">
                            <input
                                type="text"
                                inputMode="numeric"
                                value={currentInputValue}
                                onChange={(e) => {
                                    const val = e.target.value.replace(/\D/g, '');
                                    if (inputIdentitas === 'nik') {
                                        setNik(val.slice(0, 16));
                                    } else {
                                        setNomorkartu(val.slice(0, 13));
                                    }
                                }}
                                onFocus={() => setShowKeypad(true)}
                                placeholder={
                                    inputIdentitas === 'nik'
                                        ? 'Masukkan NIK Pasien (16 digit)'
                                        : 'Masukkan Nomor Kartu BPJS (13 digit)'
                                }
                                className="flex-1 rounded-xl border border-slate-300 px-4 py-3 font-mono text-lg font-bold tracking-wider text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200"
                            />
                            <button
                                type="button"
                                disabled={searching}
                                onClick={handleCariPasien}
                                className="rounded-xl bg-blue-600 px-6 py-3 text-sm font-extrabold text-white shadow hover:bg-blue-700 disabled:opacity-60"
                            >
                                {searching ? 'Mencari...' : 'Cari Pasien'}
                            </button>
                        </div>

                        {showKeypad && (
                            <div className="grid grid-cols-4 gap-2 sm:grid-cols-6" role="group" aria-label="Keypad Angka">
                                {['1', '2', '3', '4', '5', '6', '7', '8', '9', '0'].map((digit) => (
                                    <button
                                        key={digit}
                                        type="button"
                                        onClick={() => addDigit(digit)}
                                        className="rounded-xl border border-blue-200 bg-blue-50 py-3 text-xl font-extrabold text-blue-800 shadow-sm hover:bg-blue-100 active:scale-95"
                                    >
                                        {digit}
                                    </button>
                                ))}
                                <button
                                    type="button"
                                    onClick={deleteDigit}
                                    className="rounded-xl bg-red-600 py-3 text-sm font-extrabold text-white shadow-sm hover:bg-red-700 active:scale-95"
                                >
                                    Hapus
                                </button>
                                <button
                                    type="button"
                                    onClick={clearDigits}
                                    className="rounded-xl bg-slate-600 py-3 text-sm font-extrabold text-white shadow-sm hover:bg-slate-700 active:scale-95"
                                >
                                    Bersih
                                </button>
                            </div>
                        )}

                        {pasien && (
                            <div className="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3.5 text-sm">
                                <div className="flex flex-wrap items-center justify-between gap-2">
                                    <div className="text-base font-extrabold text-emerald-900">
                                        {pasien.nama}
                                    </div>
                                    <span className="rounded-md bg-emerald-600 px-2 py-0.5 text-[11px] font-bold text-white">
                                        {pasien.pasienbaru ? 'PASIEN BARU' : 'PASIEN LAMA'}
                                    </span>
                                </div>
                                <div className="mt-1 grid grid-cols-1 gap-x-4 gap-y-0.5 text-xs text-slate-700 sm:grid-cols-2">
                                    <div>No RM: <strong>{pasien.norm}</strong></div>
                                    <div>Hak Kelas: <strong>Kelas {pasien.hakkelas || '-'}</strong></div>
                                    <div>Tgl Lahir: <strong>{pasien.tgl_lahir || '-'}</strong></div>
                                    <div>Jenis Peserta: <strong>{pasien.jenispeserta || '-'}</strong></div>
                                </div>
                            </div>
                        )}

                        {pasien && hasReferences && (
                            <div className="space-y-3">
                                {!nomorReferensi && (
                                    <div className="space-y-2">
                                        <div className="text-xs font-bold uppercase tracking-wide text-slate-500">
                                            Pilih Surat Rujukan / Surat Kontrol Aktif:
                                        </div>

                                        {rujukans.map((item) => (
                                            <button
                                                key={`fk-${item.noKunjungan}`}
                                                type="button"
                                                onClick={() => handlePilihSurat(item.noKunjungan, 1, item.kodePoli)}
                                                className="w-full rounded-xl border border-amber-300 bg-amber-100 p-3.5 text-left text-slate-900 shadow-sm transition hover:bg-amber-200"
                                            >
                                                <div className="text-sm font-extrabold">
                                                    SURAT RUJUKAN KLINIK {item.namaPoli}
                                                </div>
                                                <div className="text-xs">Asal Rujukan: {item.asalRujukan}</div>
                                                <div className="text-xs">
                                                    Nomor: <strong>{item.noKunjungan}</strong> &bull; Tgl: {item.tglKunjungan}
                                                </div>
                                            </button>
                                        ))}

                                        {rujukanRs.map((item) => (
                                            <button
                                                key={`rs-${item.noKunjungan}`}
                                                type="button"
                                                onClick={() => handlePilihSurat(item.noKunjungan, 4, item.kodePoli)}
                                                className="w-full rounded-xl border border-amber-300 bg-amber-100 p-3.5 text-left text-slate-900 shadow-sm transition hover:bg-amber-200"
                                            >
                                                <div className="text-sm font-extrabold">
                                                    SURAT RUJUKAN POLIKLINIK {item.namaPoli}
                                                </div>
                                                <div className="text-xs">Asal Rujukan: {item.asalRujukan}</div>
                                                <div className="text-xs">
                                                    Nomor: <strong>{item.noKunjungan}</strong> &bull; Tgl: {item.tglKunjungan}
                                                </div>
                                            </button>
                                        ))}

                                        {suratKontrols.map((item) => (
                                            <button
                                                key={`sk-${item.noSuratKontrol}`}
                                                type="button"
                                                onClick={() => handlePilihSurat(item.noSuratKontrol, 3, item.poliTujuan)}
                                                className="w-full rounded-xl border border-amber-300 bg-amber-100 p-3.5 text-left text-slate-900 shadow-sm transition hover:bg-amber-200"
                                            >
                                                <div className="text-sm font-extrabold">
                                                    SURAT KONTROL POLIKLINIK {item.namaPoliTujuan}
                                                </div>
                                                <div className="text-xs">
                                                    Tgl Kontrol: {item.tglRencanaKontrol} &bull; Nomor:{' '}
                                                    <strong>{item.noSuratKontrol}</strong>
                                                </div>
                                                <div className="text-xs">Status SEP: {item.terbitSEP}</div>
                                            </button>
                                        ))}
                                    </div>
                                )}

                                <div className="space-y-3">
                                    <div>
                                        <label className="mb-1 block text-xs font-bold text-slate-600">
                                            Nomor Rujukan / Surat Kontrol
                                        </label>
                                        <div className="flex gap-2">
                                            <input
                                                type="text"
                                                readOnly
                                                value={nomorReferensi}
                                                placeholder="Pilih salah satu surat di atas"
                                                className="flex-1 rounded-xl border border-slate-300 bg-slate-100 px-3.5 py-2.5 font-mono text-sm font-bold text-slate-800"
                                            />
                                            {nomorReferensi && (
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        setNomorReferensi('');
                                                        setJenisKunjungan(null);
                                                        setKodePoli('');
                                                        setJadwals([]);
                                                        setJadwalId('');
                                                    }}
                                                    className="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50"
                                                >
                                                    Ganti
                                                </button>
                                            )}
                                        </div>
                                    </div>

                                    <div>
                                        <label className="mb-1 block text-xs font-bold text-slate-600">
                                            Poliklinik Tujuan
                                        </label>
                                        <select
                                            value={kodePoli}
                                            onChange={(e) => void loadJadwal(e.target.value)}
                                            className="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200"
                                        >
                                            <option value="">-- Pilih Poliklinik --</option>
                                            {props.polikliniks.map((item) => (
                                                <option key={item.kodesubspesialis} value={item.kodesubspesialis}>
                                                    {item.namasubspesialis}
                                                </option>
                                            ))}
                                        </select>
                                    </div>

                                    <div>
                                        <label className="mb-1 block text-xs font-bold text-slate-600">
                                            Jadwal Dokter
                                        </label>
                                        <select
                                            value={jadwalId}
                                            onChange={(e) => setJadwalId(e.target.value)}
                                            className="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200"
                                        >
                                            <option value="">-- Pilih Jadwal Dokter --</option>
                                            {jadwals.map((item) => (
                                                <option key={item.id} value={item.id} disabled={Boolean(item.libur)}>
                                                    {item.jampraktek} - {item.namadokter}
                                                    {item.libur ? ' (LIBUR)' : ''}
                                                </option>
                                            ))}
                                        </select>
                                    </div>
                                </div>
                            </div>
                        )}

                        {!pasien && !alert && (
                            <div className="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900">
                                <strong>Petunjuk Pengisian:</strong> Silakan masukkan NIK atau Nomor Kartu BPJS
                                terlebih dahulu, lalu tekan <strong>Cari Pasien</strong>.
                            </div>
                        )}

                        {pasien && !hasReferences && (
                            <div className="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                                <strong>Rujukan Tidak Ditemukan:</strong> Pasien tidak memiliki Rujukan atau Surat
                                Kontrol aktif. Silakan hubungi Duta MJKN atau petugas pendaftaran.
                            </div>
                        )}
                    </div>

                    <div className="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 bg-slate-50 px-5 py-3.5">
                        <div className="flex flex-wrap gap-2">
                            <Link
                                href={props.urls.home}
                                onClick={() => setLoadingMessage('Kembali ke menu utama...')}
                                className="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-red-700"
                            >
                                &larr; Kembali
                            </Link>
                            {jadwalId && nomorReferensi && (
                                <button
                                    type="button"
                                    onClick={handleDaftar}
                                    className="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-extrabold text-white shadow hover:bg-emerald-700"
                                >
                                    Daftar Antrian &rarr;
                                </button>
                            )}
                        </div>
                    </div>
                </section>

                <AnjunganInfoCard
                    clinicTitle={props.clinicTitle}
                    qrImageUrl={props.qrImageUrl}
                    infoImageUrl={props.infoImageUrl}
                />
            </div>
        </AnjunganShell>
    );
}
