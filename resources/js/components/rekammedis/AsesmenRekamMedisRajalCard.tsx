import React, { FormEvent, useEffect, useState } from 'react';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import { showRiltToast } from '@/lib/toast';
import { Icd9SearchField } from './Icd9SearchField';
import { Icd10SearchField } from './Icd10SearchField';
import { RegisterPatientSatuSehatForm } from './RegisterPatientSatuSehatForm';
import { TerminologiSearchField } from './TerminologiSearchField';
import type {
    AsesmenData,
    AsesmenFormData,
    EncounterData,
    RegPatientDefaults,
    ResepInfo,
    ResepItem,
    WilayahOption,
} from './types';

interface AsesmenRekamMedisRajalCardProps {
    kodebooking: string;
    asesmen: AsesmenData;
    encounter: EncounterData;
    reseps: ResepItem[];
    resepInfo: ResepInfo | null;
    provinsis: WilayahOption[];
    diagnosaOptions?: string[];
    regPatient: RegPatientDefaults;
    printAsesmenUrl: string;
    formData: AsesmenFormData;
    processing: boolean;
    sendingBundle: boolean;
    bundleFeedback?: { type: 'success' | 'error'; message: string } | null;
    onDismissBundleFeedback?: () => void;
    setData: <K extends keyof AsesmenFormData>(key: K, value: AsesmenFormData[K]) => void;
    onSubmit: (e: FormEvent) => void;
    onRequestBundle: () => void;
}

const sectionCardClass = 'rounded border border-t-2 border-slate-200 border-t-slate-500 p-3';

export function AsesmenRekamMedisRajalCard({
    kodebooking,
    asesmen,
    encounter,
    reseps,
    resepInfo,
    provinsis,
    diagnosaOptions = [],
    regPatient,
    printAsesmenUrl,
    formData,
    processing,
    sendingBundle,
    bundleFeedback,
    onDismissBundleFeedback,
    setData,
    onSubmit,
    onRequestBundle,
}: AsesmenRekamMedisRajalCardProps) {
    const [syncingIhs, setSyncingIhs] = useState(false);
    const [showRegisterForm, setShowRegisterForm] = useState(false);
    const [newDiagnosa, setNewDiagnosa] = useState('');

    const handleAddDiagnosa = () => {
        const val = newDiagnosa.trim();
        if (!val) {
            return;
        }
        setData('diagnosa', [...formData.diagnosa, val]);
        setNewDiagnosa('');
    };

    // Auto-calculate BMI matching Livewire behavior
    useEffect(() => {
        const bb = parseFloat(formData.berat_badan);
        const tb = parseFloat(formData.tinggi_badan);
        if (Number.isFinite(bb) && Number.isFinite(tb) && bb > 0 && tb > 0) {
            const m = tb / 100;
            const bmi = (bb / (m * m)).toFixed(1);
            if (bmi !== formData.bmi) {
                setData('bmi', bmi);
            }
        }
    }, [formData.berat_badan, formData.tinggi_badan]);

    const handleSyncPatientIhs = async () => {
        setSyncingIhs(true);
        try {
            const csrf = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/sync-patient-ihs`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setData('ss_patient_id', json.patient_id || '');
                showRiltToast('success', json.message || 'Patient IHS berhasil disinkronkan.');
            } else {
                showRiltToast('error', json.message || 'Gagal sync Patient IHS.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat sync Patient IHS.');
        } finally {
            setSyncingIhs(false);
        }
    };

    const alergiConfigs = [
        {
            key: 'makanan' as const,
            label: 'Alergi Makanan',
            fieldLabel: 'Alergen (SNOMED CT)',
            type: 'snomed' as const,
            checked: formData.alergi_makanan,
            code: formData.alergi_makanan_snomed_code,
            term: formData.alergi_makanan_snomed_term,
            reaksi: formData.alergi_makanan_reaksi,
            hint: 'Tag semantik: substance (zat), organism (organisme)',
        },
        {
            key: 'obat' as const,
            label: 'Alergi Obat',
            fieldLabel: 'Obat Penyebab Alergi (KFA)',
            type: 'kfa' as const,
            checked: formData.alergi_obat,
            code: formData.alergi_obat_snomed_code,
            term: formData.alergi_obat_snomed_term,
            reaksi: formData.alergi_obat_reaksi,
            hint: 'Referensi KFA (Kamus Farmasi dan Alat Kesehatan)',
        },
        {
            key: 'lingkungan' as const,
            label: 'Alergi Lingkungan',
            fieldLabel: 'Alergen (SNOMED CT)',
            type: 'snomed' as const,
            checked: formData.alergi_lingkungan,
            code: formData.alergi_lingkungan_snomed_code,
            term: formData.alergi_lingkungan_snomed_term,
            reaksi: formData.alergi_lingkungan_reaksi,
            hint: 'Tag semantik: substance (zat), organism (organisme)',
        },
    ];

    return (
        <PageCard
            title="Rekam Medis Rajal"
            actions={
                <div className="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        onClick={onRequestBundle}
                        disabled={sendingBundle}
                        className="rounded bg-brand px-3 py-1.5 text-xs font-medium text-white hover:bg-brand-hover disabled:opacity-60"
                    >
                        {sendingBundle ? 'Mengirim...' : 'Kirim Bundle SatuSehat'}
                    </button>
                    <a
                        href={printAsesmenUrl}
                        target="_blank"
                        rel="noreferrer"
                        className="rounded bg-sky-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-sky-700"
                    >
                        Print PDF
                    </a>
                </div>
            }
        >
            {/* Status Header matching Livewire modal-rekammedis-rajal */}
            <div className="mb-4 flex flex-wrap items-center justify-between gap-2 rounded border border-slate-200 bg-slate-50 px-3 py-2 text-xs">
                <div className="flex flex-wrap items-center gap-2">
                    {asesmen.sudah_diisi ? (
                        <span className="rounded bg-emerald-600 px-2 py-0.5 font-semibold text-white">
                            Sudah Diisi
                        </span>
                    ) : (
                        <span className="rounded bg-slate-500 px-2 py-0.5 font-semibold text-white">
                            Belum Diisi
                        </span>
                    )}
                    <span className="text-slate-600">
                        {asesmen.waktu_asesmen_dokter ? `${asesmen.waktu_asesmen_dokter} WIB` : ''}
                        {asesmen.pic_dokter ? ` — ${asesmen.pic_dokter}` : ''}
                    </span>
                    {asesmen.auditor_name && (
                        <span className="rounded bg-amber-100 px-2 py-0.5 text-[11px] font-medium text-amber-800">
                            Auditor: {asesmen.auditor_name}
                        </span>
                    )}
                </div>
                {encounter.encounter_id ? (
                    <span className="rounded bg-emerald-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-emerald-700">
                        Encounter: {encounter.encounter_id}
                    </span>
                ) : (
                    <span className="rounded bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-700">
                        Belum Sync Encounter
                    </span>
                )}
            </div>

            {bundleFeedback && (
                <div
                    role="alert"
                    className={`mb-4 flex items-start justify-between gap-2 rounded border px-3 py-2 text-xs ${
                        bundleFeedback.type === 'success'
                            ? 'border-emerald-300 bg-emerald-50 text-emerald-800'
                            : 'border-red-300 bg-red-50 text-red-800'
                    }`}
                >
                    <div>
                        <strong className="mr-1.5">
                            {bundleFeedback.type === 'success' ? 'Berhasil!' : 'Gagal!'}
                        </strong>
                        <span>{bundleFeedback.message}</span>
                    </div>
                    {onDismissBundleFeedback && (
                        <button
                            type="button"
                            onClick={onDismissBundleFeedback}
                            className="shrink-0 text-sm font-bold leading-none opacity-70 hover:opacity-100"
                            aria-label="Tutup pesan"
                        >
                            ×
                        </button>
                    )}
                </div>
            )}

            <form onSubmit={onSubmit} className="space-y-4">
                {/* 1. Data Kunjungan (Encounter SatuSehat) */}
                <div className="rounded border border-t-2 border-slate-200 border-t-blue-600 p-3">
                    <h4 className="mb-2 text-xs font-bold text-brand-soft-text">
                        Data Kunjungan (Encounter SatuSehat)
                    </h4>
                    <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-3">
                        <div>
                            <label className="mb-1 block font-semibold">Organization ID</label>
                            <input
                                type="text"
                                value={encounter.organization_id}
                                readOnly
                                className={`${riltInputClass} bg-slate-100`}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Patient ID (IHS)</label>
                            <div className="flex gap-1">
                                <input
                                    type="text"
                                    value={formData.ss_patient_id}
                                    onChange={(e) => setData('ss_patient_id', e.target.value)}
                                    className={riltInputClass}
                                    placeholder="Patient ID SatuSehat"
                                />
                                <button
                                    type="button"
                                    onClick={handleSyncPatientIhs}
                                    disabled={syncingIhs}
                                    className="shrink-0 rounded bg-sky-600 px-2.5 text-xs font-medium text-white hover:bg-sky-700 disabled:opacity-60"
                                    title="Sync IHS Number dari SatuSehat berdasarkan NIK"
                                >
                                    {syncingIhs ? '...' : 'Sync IHS'}
                                </button>
                                {formData.ss_patient_id.trim() === '' && (
                                    <button
                                        type="button"
                                        onClick={() => setShowRegisterForm((v) => !v)}
                                        className="shrink-0 rounded bg-emerald-600 px-2.5 text-xs font-medium text-white hover:bg-emerald-700"
                                        title="Daftarkan pasien baru ke SatuSehat"
                                    >
                                        Daftar
                                    </button>
                                )}
                            </div>
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Encounter ID</label>
                            <input
                                type="text"
                                value={encounter.encounter_id}
                                readOnly
                                className={`${riltInputClass} bg-slate-100`}
                                placeholder="Otomatis setelah kirim"
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Practitioner ID (IHS)</label>
                            <input
                                type="text"
                                value={formData.ss_practitioner_id}
                                onChange={(e) => setData('ss_practitioner_id', e.target.value)}
                                className={riltInputClass}
                                placeholder={encounter.practitioner_name}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Location ID</label>
                            <input
                                type="text"
                                value={formData.ss_location_id}
                                onChange={(e) => setData('ss_location_id', e.target.value)}
                                className={riltInputClass}
                                placeholder={encounter.location_name}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Class / Status</label>
                            <div className="flex gap-2 pt-1.5 text-xs text-slate-700">
                                <span className="rounded bg-slate-100 px-2 py-0.5 font-mono">
                                    {encounter.class_code}
                                </span>
                                <span className="rounded bg-slate-100 px-2 py-0.5 font-mono">
                                    {encounter.status}
                                </span>
                            </div>
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Waktu Masuk (Period Start)</label>
                            <input
                                type="datetime-local"
                                value={formData.ss_period_start}
                                onChange={(e) => setData('ss_period_start', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Waktu Pulang (Period End)</label>
                            <input
                                type="datetime-local"
                                value={formData.ss_period_end}
                                onChange={(e) => setData('ss_period_end', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                    </div>

                    {showRegisterForm && (
                        <RegisterPatientSatuSehatForm
                            kodebooking={kodebooking}
                            provinsis={provinsis}
                            defaults={regPatient}
                            onClose={() => setShowRegisterForm(false)}
                            onSuccess={(patientId) => {
                                if (patientId) {
                                    setData('ss_patient_id', patientId);
                                }
                                setShowRegisterForm(false);
                            }}
                        />
                    )}
                </div>

                {/* 2. Anamnesa + Keluhan Utama & Penyerta (SNOMED CT) */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">Anamnesa</h4>
                    <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-2">
                        <div>
                            <label className="mb-1 block font-semibold">Sumber Data</label>
                            <select
                                value={formData.sumber_data}
                                onChange={(e) => setData('sumber_data', e.target.value)}
                                className={riltInputClass}
                            >
                                <option value="">Pilih Sumber Data</option>
                                <option value="Pasien Sendiri / Autoanamase">
                                    Pasien Sendiri / Autoanamase
                                </option>
                                <option value="Keluarga / Alloanamnesa">Keluarga / Alloanamnesa</option>
                            </select>
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Riwayat Pernah Berobat</label>
                            <div className="flex gap-4 pt-2">
                                {['Iya', 'Tidak'].map((opt) => (
                                    <label key={opt} className="flex cursor-pointer items-center gap-1.5">
                                        <input
                                            type="radio"
                                            name="pernah_berobat"
                                            checked={formData.pernah_berobat === opt}
                                            onChange={() => setData('pernah_berobat', opt)}
                                        />
                                        <span>{opt}</span>
                                    </label>
                                ))}
                            </div>
                        </div>
                        <div className="space-y-3">
                            <div>
                                <label className="mb-1 block font-semibold">Keluhan Utama</label>
                                <textarea
                                    rows={3}
                                    value={formData.keluhan_utama}
                                    onChange={(e) => setData('keluhan_utama', e.target.value)}
                                    className={riltInputClass}
                                    placeholder="Mis. Demam menggigil sejak 2 hari yang lalu"
                                />
                            </div>
                            <div>
                                <label className="mb-1 block font-semibold">Narasi Perjalanan Penyakit</label>
                                <textarea
                                    rows={3}
                                    value={formData.riwayat_perjalanan_penyakit}
                                    onChange={(e) => setData('riwayat_perjalanan_penyakit', e.target.value)}
                                    className={riltInputClass}
                                    placeholder="Mis. Demam mendadak tinggi sejak 3 hari yang lalu..."
                                />
                            </div>
                        </div>
                        <div className="space-y-3">
                            <TerminologiSearchField
                                kodebooking={kodebooking}
                                type="snomed"
                                label="Keluhan Utama (SNOMED CT)"
                                placeholder="Ketik min. 3 huruf keluhan (misal: sakit kepala, demam)..."
                                selectedCode={formData.keluhan_utama_snomed_code}
                                selectedTerm={formData.keluhan_utama_snomed_term}
                                onSelect={(code, term) => {
                                    setData('keluhan_utama_snomed_code', code);
                                    setData('keluhan_utama_snomed_term', term);
                                    if (!formData.keluhan_utama.trim()) {
                                        setData('keluhan_utama', term);
                                    }
                                }}
                                onClear={() => {
                                    setData('keluhan_utama_snomed_code', '');
                                    setData('keluhan_utama_snomed_term', '');
                                }}
                            />
                            <TerminologiSearchField
                                kodebooking={kodebooking}
                                type="snomed"
                                label="Keluhan Penyerta (SNOMED CT)"
                                placeholder="Ketik min. 3 huruf keluhan penyerta (misal: mual, pusing)..."
                                selectedCode={formData.keluhan_penyerta_snomed_code}
                                selectedTerm={formData.keluhan_penyerta_snomed_term}
                                onSelect={(code, term) => {
                                    setData('keluhan_penyerta_snomed_code', code);
                                    setData('keluhan_penyerta_snomed_term', term);
                                }}
                                onClear={() => {
                                    setData('keluhan_penyerta_snomed_code', '');
                                    setData('keluhan_penyerta_snomed_term', '');
                                }}
                            />
                        </div>
                    </div>
                </div>

                {/* 3. Riwayat Alergi */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">Riwayat Alergi</h4>
                    <div className="grid grid-cols-1 gap-2 text-xs md:grid-cols-3">
                        {alergiConfigs.map((cfg) => (
                            <label key={cfg.key} className="flex cursor-pointer items-center gap-2 font-semibold">
                                <input
                                    type="checkbox"
                                    checked={cfg.checked}
                                    onChange={(e) =>
                                        setData(`alergi_${cfg.key}` as keyof AsesmenFormData, e.target.checked)
                                    }
                                />
                                <span>{cfg.label}</span>
                            </label>
                        ))}
                    </div>
                    {!formData.alergi_makanan && !formData.alergi_obat && !formData.alergi_lingkungan && (
                        <p className="mt-1.5 text-[11px] text-slate-500">
                            Centang jenis alergi di atas jika pasien memiliki riwayat alergi. Jika tidak dicentang,
                            pasien dicatat <strong>Tidak Ada Alergi</strong>.
                        </p>
                    )}
                    <div className="mt-2 space-y-2">
                        {alergiConfigs
                            .filter((cfg) => cfg.checked)
                            .map((cfg) => (
                                <div key={cfg.key} className="rounded border border-slate-200 bg-slate-50/50 p-2.5">
                                    <div className="mb-2 text-xs font-bold text-sky-700">Detail {cfg.label}</div>
                                    <div className="grid grid-cols-1 gap-2.5 text-xs md:grid-cols-2">
                                        <TerminologiSearchField
                                            kodebooking={kodebooking}
                                            type={cfg.type}
                                            label={cfg.fieldLabel}
                                            hint={cfg.hint}
                                            selectedCode={cfg.code}
                                            selectedTerm={cfg.term}
                                            onSelect={(code, term) => {
                                                setData(
                                                    `alergi_${cfg.key}_snomed_code` as keyof AsesmenFormData,
                                                    code,
                                                );
                                                setData(
                                                    `alergi_${cfg.key}_snomed_term` as keyof AsesmenFormData,
                                                    term,
                                                );
                                            }}
                                            onClear={() => {
                                                setData(
                                                    `alergi_${cfg.key}_snomed_code` as keyof AsesmenFormData,
                                                    '',
                                                );
                                                setData(
                                                    `alergi_${cfg.key}_snomed_term` as keyof AsesmenFormData,
                                                    '',
                                                );
                                            }}
                                        />
                                        <div>
                                            <label className="mb-1 block font-semibold">Reaksi / Keterangan</label>
                                            <input
                                                type="text"
                                                value={cfg.reaksi}
                                                onChange={(e) =>
                                                    setData(
                                                        `alergi_${cfg.key}_reaksi` as keyof AsesmenFormData,
                                                        e.target.value,
                                                    )
                                                }
                                                className={riltInputClass}
                                                placeholder="Mis. gatal, bentol, sesak napas"
                                            />
                                        </div>
                                    </div>
                                </div>
                            ))}
                    </div>
                </div>

                {/* 4. Riwayat Penyakit & Pengobatan */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">
                        Riwayat Penyakit &amp; Pengobatan
                    </h4>
                    <div className="space-y-3 text-xs">
                        {/* Penyakit Terdahulu */}
                        <div>
                            <label className="flex cursor-pointer items-center gap-2 font-semibold">
                                <input
                                    type="checkbox"
                                    checked={formData.ada_riwayat_penyakit}
                                    onChange={(e) => setData('ada_riwayat_penyakit', e.target.checked)}
                                />
                                <span>Ada Riwayat Penyakit Terdahulu</span>
                            </label>
                            {formData.ada_riwayat_penyakit && (
                                <div className="mt-2 grid grid-cols-1 gap-2.5 rounded border border-slate-200 bg-slate-50/50 p-2.5 md:grid-cols-2">
                                    <div>
                                        <label className="mb-1 block font-semibold">Jenis Riwayat</label>
                                        <input
                                            type="text"
                                            value={formData.riwayat_penyakit_jenis}
                                            onChange={(e) => setData('riwayat_penyakit_jenis', e.target.value)}
                                            className={riltInputClass}
                                            placeholder="Mis. Hipertensi, DM, Asma"
                                        />
                                    </div>
                                    <TerminologiSearchField
                                        kodebooking={kodebooking}
                                        type="snomed"
                                        label="Riwayat Penyakit (SNOMED CT)"
                                        selectedCode={formData.riwayat_penyakit_snomed_code}
                                        selectedTerm={formData.riwayat_penyakit_snomed_term}
                                        onSelect={(code, term) => {
                                            setData('riwayat_penyakit_snomed_code', code);
                                            setData('riwayat_penyakit_snomed_term', term);
                                        }}
                                        onClear={() => {
                                            setData('riwayat_penyakit_snomed_code', '');
                                            setData('riwayat_penyakit_snomed_term', '');
                                        }}
                                    />
                                    <div className="md:col-span-2">
                                        <label className="mb-1 block font-semibold">Uraian Riwayat Penyakit</label>
                                        <textarea
                                            rows={2}
                                            value={formData.riwayat_penyakit}
                                            onChange={(e) => setData('riwayat_penyakit', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </div>
                                </div>
                            )}
                        </div>

                        {/* Penyakit Keluarga */}
                        <div>
                            <label className="flex cursor-pointer items-center gap-2 font-semibold">
                                <input
                                    type="checkbox"
                                    checked={formData.ada_riwayat_penyakit_keluarga}
                                    onChange={(e) =>
                                        setData('ada_riwayat_penyakit_keluarga', e.target.checked)
                                    }
                                />
                                <span>Ada Riwayat Penyakit Keluarga</span>
                            </label>
                            {formData.ada_riwayat_penyakit_keluarga && (
                                <div className="mt-2 grid grid-cols-1 gap-2.5 rounded border border-slate-200 bg-slate-50/50 p-2.5 md:grid-cols-2">
                                    <div>
                                        <label className="mb-1 block font-semibold">Hubungan Keluarga</label>
                                        <input
                                            type="text"
                                            value={formData.riwayat_penyakit_keluarga_hubungan}
                                            onChange={(e) =>
                                                setData('riwayat_penyakit_keluarga_hubungan', e.target.value)
                                            }
                                            className={riltInputClass}
                                            placeholder="Mis. Ayah, Ibu, Saudara Kandung"
                                        />
                                    </div>
                                    <TerminologiSearchField
                                        kodebooking={kodebooking}
                                        type="snomed"
                                        label="Penyakit Keluarga (SNOMED CT)"
                                        selectedCode={formData.riwayat_penyakit_keluarga_snomed_code}
                                        selectedTerm={formData.riwayat_penyakit_keluarga_snomed_term}
                                        onSelect={(code, term) => {
                                            setData('riwayat_penyakit_keluarga_snomed_code', code);
                                            setData('riwayat_penyakit_keluarga_snomed_term', term);
                                        }}
                                        onClear={() => {
                                            setData('riwayat_penyakit_keluarga_snomed_code', '');
                                            setData('riwayat_penyakit_keluarga_snomed_term', '');
                                        }}
                                    />
                                    <div className="md:col-span-2">
                                        <label className="mb-1 block font-semibold">Uraian</label>
                                        <textarea
                                            rows={2}
                                            value={formData.riwayat_penyakit_keluarga}
                                            onChange={(e) =>
                                                setData('riwayat_penyakit_keluarga', e.target.value)
                                            }
                                            className={riltInputClass}
                                        />
                                    </div>
                                </div>
                            )}
                        </div>

                        {/* Riwayat Pengobatan */}
                        <div>
                            <label className="mb-1 block font-semibold">Riwayat Pengobatan</label>
                            <textarea
                                rows={2}
                                value={formData.riwayat_pengobatan}
                                onChange={(e) => setData('riwayat_pengobatan', e.target.value)}
                                className={riltInputClass}
                                placeholder="Obat yang sedang atau pernah dikonsumsi sebelumnya"
                            />
                        </div>
                    </div>
                </div>

                {/* 5. Pemeriksaan Fisik & Status Psikologis */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">
                        Pemeriksaan Fisik &amp; Status Psikologis
                    </h4>
                    <div className="grid grid-cols-2 gap-3 text-xs md:grid-cols-4">
                        <div>
                            <label className="mb-1 block font-semibold">Sistole (mmHg)</label>
                            <input
                                type="text"
                                value={formData.sistole}
                                onChange={(e) => setData('sistole', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Diastole (mmHg)</label>
                            <input
                                type="text"
                                value={formData.distole}
                                onChange={(e) => setData('distole', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Nadi (x/mnt)</label>
                            <input
                                type="text"
                                value={formData.denyut_jantung}
                                onChange={(e) => setData('denyut_jantung', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Napas (x/mnt)</label>
                            <input
                                type="text"
                                value={formData.pernapasan}
                                onChange={(e) => setData('pernapasan', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">SpO2 (%)</label>
                            <input
                                type="text"
                                value={formData.spo2}
                                onChange={(e) => setData('spo2', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Suhu (°C)</label>
                            <input
                                type="text"
                                value={formData.suhu}
                                onChange={(e) => setData('suhu', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">BB (kg)</label>
                            <input
                                type="text"
                                value={formData.berat_badan}
                                onChange={(e) => setData('berat_badan', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">TB (cm)</label>
                            <input
                                type="text"
                                value={formData.tinggi_badan}
                                onChange={(e) => setData('tinggi_badan', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div className="col-span-2">
                            <label className="mb-1 block font-semibold">Tingkat Kesadaran</label>
                            <select
                                value={formData.tingkat_kesadaran}
                                onChange={(e) => setData('tingkat_kesadaran', e.target.value)}
                                className={riltInputClass}
                            >
                                <option value="">-- Pilih Tingkat Kesadaran --</option>
                                <option value="Composmentis">Composmentis — Sadar penuh, orientasi baik</option>
                                <option value="Somnolens">Somnolens — Mengantuk, respons terhadap suara</option>
                                <option value="Sopor / Stupor">
                                    Sopor / Stupor — Hanya respons terhadap rangsang nyeri
                                </option>
                                <option value="Koma">Koma — Tidak ada respons</option>
                            </select>
                        </div>
                        <div className="col-span-2">
                            <label className="mb-1 block font-semibold">BMI (otomatis dari BB/TB)</label>
                            <input
                                type="text"
                                value={formData.bmi}
                                onChange={(e) => setData('bmi', e.target.value)}
                                className={`${riltInputClass} bg-slate-50`}
                            />
                        </div>
                        <div className="col-span-2 md:col-span-4">
                            <label className="mb-1 block font-semibold">Pemeriksaan Fisik Dokter</label>
                            <textarea
                                rows={3}
                                value={formData.pemeriksaan_fisik_dokter}
                                onChange={(e) => setData('pemeriksaan_fisik_dokter', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div className="col-span-2 md:col-span-4">
                            <label className="flex cursor-pointer items-center gap-2 font-semibold">
                                <input
                                    type="checkbox"
                                    checked={formData.ada_status_psikologis}
                                    onChange={(e) => setData('ada_status_psikologis', e.target.checked)}
                                />
                                <span>Catat Status Psikologis</span>
                            </label>
                            {formData.ada_status_psikologis && (
                                <div className="mt-2 grid grid-cols-1 gap-2.5 rounded border border-slate-200 bg-slate-50/50 p-2.5 md:grid-cols-2">
                                    <div>
                                        <label className="mb-1 block font-semibold">Status Psikologis</label>
                                        <input
                                            type="text"
                                            value={formData.status_psikologi}
                                            onChange={(e) => setData('status_psikologi', e.target.value)}
                                            className={riltInputClass}
                                            placeholder="Mis. Tenang, Cemas, Depresi, Marah"
                                        />
                                    </div>
                                    <TerminologiSearchField
                                        kodebooking={kodebooking}
                                        type="snomed"
                                        label="Status Psikologis (SNOMED CT)"
                                        selectedCode={formData.status_psikologi_snomed_code}
                                        selectedTerm={formData.status_psikologi_snomed_term}
                                        onSelect={(code, term) => {
                                            setData('status_psikologi_snomed_code', code);
                                            setData('status_psikologi_snomed_term', term);
                                        }}
                                        onClear={() => {
                                            setData('status_psikologi_snomed_code', '');
                                            setData('status_psikologi_snomed_term', '');
                                        }}
                                    />
                                </div>
                            )}
                        </div>
                    </div>
                </div>

                {/* 6. Tujuan Perawatan */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">Tujuan Perawatan</h4>
                    <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-2">
                        <div>
                            <label className="mb-1 block font-semibold">Status Tujuan Perawatan</label>
                            <select
                                value={formData.tujuan_perawatan_status}
                                onChange={(e) => setData('tujuan_perawatan_status', e.target.value)}
                                className={riltInputClass}
                            >
                                <option value="">-- Pilih Status --</option>
                                <option value="proposed">Proposed (Usulan)</option>
                                <option value="active">Active (Berjalan)</option>
                                <option value="achieved">Achieved (Tercapai)</option>
                                <option value="completed">Completed (Selesai)</option>
                            </select>
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Deskripsi Tujuan Perawatan</label>
                            <input
                                type="text"
                                value={formData.tujuan_perawatan_deskripsi}
                                onChange={(e) => setData('tujuan_perawatan_deskripsi', e.target.value)}
                                className={riltInputClass}
                                placeholder="Mis. Mengurangi demam dan keluhan nyeri"
                            />
                        </div>
                    </div>
                </div>

                {/* 7. Rencana Rawat Pasien (Medis & Keperawatan) */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">
                        Rencana Rawat Pasien (Medis &amp; Keperawatan)
                    </h4>
                    <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-2">
                        <div>
                            <label className="mb-1 block font-semibold">Rencana Medis</label>
                            <textarea
                                rows={2}
                                value={formData.rencana_medis}
                                onChange={(e) => setData('rencana_medis', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Rencana Keperawatan</label>
                            <textarea
                                rows={2}
                                value={formData.rencana_keperawatan}
                                onChange={(e) => setData('rencana_keperawatan', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div className="md:col-span-2">
                            <label className="mb-1 block font-semibold">Tindakan Medis</label>
                            <textarea
                                rows={2}
                                value={formData.tindakan_medis}
                                onChange={(e) => setData('tindakan_medis', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                    </div>
                </div>

                {/* 8. Instruksi Medik dan Keperawatan */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">
                        Instruksi Medik dan Keperawatan
                    </h4>
                    <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-2">
                        <div>
                            <label className="mb-1 block font-semibold">Instruksi Medik</label>
                            <textarea
                                rows={2}
                                value={formData.instruksi_medis}
                                onChange={(e) => setData('instruksi_medis', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Instruksi Keperawatan</label>
                            <textarea
                                rows={2}
                                value={formData.instruksi_keperawatan}
                                onChange={(e) => setData('instruksi_keperawatan', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                    </div>
                </div>

                {/* 9. Diagnosa (ICD-10 Primer, Sekunder) & Prosedur (ICD-9) */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">
                        Diagnosa (ICD-10 Primer &amp; Sekunder) &amp; Prosedur (ICD-9)
                    </h4>
                    <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-2">
                        <div className="md:col-span-2">
                            <label className="mb-1 block font-semibold">Diagnosa</label>
                            <div className="space-y-2">
                                {formData.diagnosa.map((diag, idx) => (
                                    <div key={`diagnosa-${idx}`} className="flex items-center gap-2">
                                        <input
                                            type="text"
                                            list="rm-rajal-diagnosalist"
                                            value={diag}
                                            onChange={(e) => {
                                                const next = [...formData.diagnosa];
                                                next[idx] = e.target.value;
                                                setData('diagnosa', next);
                                            }}
                                            placeholder="Diagnosa"
                                            className={riltInputClass}
                                        />
                                        <button
                                            type="button"
                                            onClick={() =>
                                                setData(
                                                    'diagnosa',
                                                    formData.diagnosa.filter((_, i) => i !== idx),
                                                )
                                            }
                                            className="w-20 shrink-0 rounded bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                ))}
                                <div className="flex items-center gap-2">
                                    <input
                                        type="text"
                                        list="rm-rajal-diagnosalist"
                                        value={newDiagnosa}
                                        onChange={(e) => setNewDiagnosa(e.target.value)}
                                        onKeyDown={(e) => {
                                            if (e.key === 'Enter') {
                                                e.preventDefault();
                                                handleAddDiagnosa();
                                            }
                                        }}
                                        placeholder="Diagnosa"
                                        className={riltInputClass}
                                    />
                                    <button
                                        type="button"
                                        onClick={handleAddDiagnosa}
                                        className="w-20 shrink-0 rounded bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700"
                                    >
                                        Tambah
                                    </button>
                                </div>
                            </div>
                            {diagnosaOptions.length > 0 && (
                                <datalist id="rm-rajal-diagnosalist">
                                    {diagnosaOptions.map((item, idx) => (
                                        <option key={`diag-opt-${idx}`} value={item} />
                                    ))}
                                </datalist>
                            )}
                        </div>
                        <div className="md:col-span-2">
                            <label className="mb-1 block font-semibold">Catatan Diagnosa</label>
                            <textarea
                                rows={2}
                                value={formData.diagnosa_dokter}
                                onChange={(e) => setData('diagnosa_dokter', e.target.value)}
                                placeholder="Catatan tambahan terkait diagnosa..."
                                className={riltInputClass}
                            />
                        </div>
                        <div className="md:col-span-2">
                            <Icd10SearchField
                                kodebooking={kodebooking}
                                label="ICD-10 Primer"
                                mode="single"
                                value={formData.icd1}
                                onChangeSingle={(next) => setData('icd1', next)}
                            />
                        </div>
                        <div className="md:col-span-2">
                            <Icd10SearchField
                                kodebooking={kodebooking}
                                label="ICD-10 Sekunder"
                                mode="multi"
                                values={formData.icd2}
                                onChangeMulti={(next) => setData('icd2', next)}
                            />
                        </div>
                        <div className="md:col-span-2">
                            <Icd9SearchField
                                kodebooking={kodebooking}
                                values={formData.icd9}
                                onChange={(next) => setData('icd9', next)}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Rasional Klinis</label>
                            <input
                                type="text"
                                value={formData.rasional_klinis}
                                onChange={(e) => setData('rasional_klinis', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Prognosis</label>
                            <input
                                type="text"
                                value={formData.prognosis}
                                onChange={(e) => setData('prognosis', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                    </div>
                </div>

                {/* 10. Diet & Edukasi Pasien */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">Diet &amp; Edukasi Pasien</h4>
                    <div className="space-y-3 text-xs">
                        <div>
                            <label className="flex cursor-pointer items-center gap-2 font-semibold">
                                <input
                                    type="checkbox"
                                    checked={formData.ada_diet}
                                    onChange={(e) => setData('ada_diet', e.target.checked)}
                                />
                                <span>Berikan Instruksi Diet</span>
                            </label>
                            {formData.ada_diet && (
                                <div className="mt-2 grid grid-cols-1 gap-2.5 rounded border border-slate-200 bg-slate-50/50 p-2.5 md:grid-cols-2">
                                    <TerminologiSearchField
                                        kodebooking={kodebooking}
                                        type="snomed"
                                        label="Jenis Diet (SNOMED CT)"
                                        selectedCode={formData.diet_snomed_code}
                                        selectedTerm={formData.diet_snomed_term}
                                        onSelect={(code, term) => {
                                            setData('diet_snomed_code', code);
                                            setData('diet_snomed_term', term);
                                        }}
                                        onClear={() => {
                                            setData('diet_snomed_code', '');
                                            setData('diet_snomed_term', '');
                                        }}
                                    />
                                    <div>
                                        <label className="mb-1 block font-semibold">Instruksi Diet</label>
                                        <textarea
                                            rows={2}
                                            value={formData.diet_instruksi}
                                            onChange={(e) => setData('diet_instruksi', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </div>
                                </div>
                            )}
                        </div>
                        <div>
                            <label className="flex cursor-pointer items-center gap-2 font-semibold">
                                <input
                                    type="checkbox"
                                    checked={formData.ada_edukasi}
                                    onChange={(e) => setData('ada_edukasi', e.target.checked)}
                                />
                                <span>Berikan Edukasi Pasien</span>
                            </label>
                            {formData.ada_edukasi && (
                                <div className="mt-2 grid grid-cols-1 gap-2.5 rounded border border-slate-200 bg-slate-50/50 p-2.5 md:grid-cols-2">
                                    <TerminologiSearchField
                                        kodebooking={kodebooking}
                                        type="snomed"
                                        label="Topik Edukasi (SNOMED CT)"
                                        selectedCode={formData.edukasi_snomed_code}
                                        selectedTerm={formData.edukasi_snomed_term}
                                        onSelect={(code, term) => {
                                            setData('edukasi_snomed_code', code);
                                            setData('edukasi_snomed_term', term);
                                        }}
                                        onClear={() => {
                                            setData('edukasi_snomed_code', '');
                                            setData('edukasi_snomed_term', '');
                                        }}
                                    />
                                    <div>
                                        <label className="mb-1 block font-semibold">Uraian Edukasi</label>
                                        <textarea
                                            rows={2}
                                            value={formData.edukasi}
                                            onChange={(e) => setData('edukasi', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </div>
                                </div>
                            )}
                        </div>
                    </div>
                </div>

                {/* 11. Rencana Tindak Lanjut & Rujukan */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">
                        Rencana Tindak Lanjut &amp; Rujukan
                    </h4>
                    <div className="space-y-3 text-xs">
                        <div>
                            <label className="flex cursor-pointer items-center gap-2 font-semibold">
                                <input
                                    type="checkbox"
                                    checked={formData.ada_rencana_tindak_lanjut}
                                    onChange={(e) => setData('ada_rencana_tindak_lanjut', e.target.checked)}
                                />
                                <span>Ada Rencana Tindak Lanjut / Kontrol</span>
                            </label>
                            {formData.ada_rencana_tindak_lanjut && (
                                <div className="mt-2 grid grid-cols-1 gap-2.5 rounded border border-slate-200 bg-slate-50/50 p-2.5 md:grid-cols-2">
                                    <div>
                                        <label className="mb-1 block font-semibold">Jadwal Kontrol</label>
                                        <input
                                            type="datetime-local"
                                            value={formData.jadwal_kontrol}
                                            onChange={(e) => setData('jadwal_kontrol', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </div>
                                    <div>
                                        <label className="mb-1 block font-semibold">Poli Tujuan Kontrol</label>
                                        <input
                                            type="text"
                                            value={formData.poli_tujuan_kontrol}
                                            onChange={(e) => setData('poli_tujuan_kontrol', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </div>
                                    <div>
                                        <label className="mb-1 block font-semibold">Uraian Tindak Lanjut</label>
                                        <textarea
                                            rows={2}
                                            value={formData.uraian_tindak_lanjut}
                                            onChange={(e) => setData('uraian_tindak_lanjut', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </div>
                                    <div>
                                        <label className="mb-1 block font-semibold">Instruksi Tindak Lanjut</label>
                                        <textarea
                                            rows={2}
                                            value={formData.instruksi_tindak_lanjut}
                                            onChange={(e) => setData('instruksi_tindak_lanjut', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </div>
                                </div>
                            )}
                        </div>
                        <div>
                            <label className="flex cursor-pointer items-center gap-2 font-semibold">
                                <input
                                    type="checkbox"
                                    checked={formData.ada_rujukan_faskes}
                                    onChange={(e) => setData('ada_rujukan_faskes', e.target.checked)}
                                />
                                <span>Ada Rujukan ke Faskes Lain</span>
                            </label>
                            {formData.ada_rujukan_faskes && (
                                <div className="mt-2 grid grid-cols-1 gap-2.5 rounded border border-slate-200 bg-slate-50/50 p-2.5 md:grid-cols-2">
                                    <div>
                                        <label className="mb-1 block font-semibold">Jenis Faskes Tujuan</label>
                                        <input
                                            type="text"
                                            value={formData.rujukan_jenis_faskes}
                                            onChange={(e) => setData('rujukan_jenis_faskes', e.target.value)}
                                            className={riltInputClass}
                                            placeholder="Mis. RS Rujukan Tipe B / FKTP"
                                        />
                                    </div>
                                    <TerminologiSearchField
                                        kodebooking={kodebooking}
                                        type="snomed"
                                        label="Alasan / Kode Rujukan (SNOMED CT)"
                                        selectedCode={formData.rujukan_snomed_code}
                                        selectedTerm={formData.rujukan_snomed_term}
                                        onSelect={(code, term) => {
                                            setData('rujukan_snomed_code', code);
                                            setData('rujukan_snomed_term', term);
                                        }}
                                        onClear={() => {
                                            setData('rujukan_snomed_code', '');
                                            setData('rujukan_snomed_term', '');
                                        }}
                                    />
                                    <div>
                                        <label className="mb-1 block font-semibold">Uraian Rujukan</label>
                                        <textarea
                                            rows={2}
                                            value={formData.rujukan_uraian}
                                            onChange={(e) => setData('rujukan_uraian', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </div>
                                    <div>
                                        <label className="mb-1 block font-semibold">Instruksi Rujukan</label>
                                        <textarea
                                            rows={2}
                                            value={formData.rujukan_instruksi}
                                            onChange={(e) => setData('rujukan_instruksi', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </div>
                                </div>
                            )}
                        </div>
                    </div>
                </div>

                {/* 12. Kondisi Saat Meninggalkan Fasyankes & Cara Pulang */}
                <div className={sectionCardClass}>
                    <h4 className="mb-2 text-xs font-bold text-slate-700">
                        Kondisi Saat Meninggalkan Fasyankes &amp; Cara Pulang
                    </h4>
                    <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-3">
                        <div>
                            <label className="mb-1 block font-semibold">Kondisi Saat Keluar</label>
                            <select
                                value={formData.kondisi_saat_keluar}
                                onChange={(e) => setData('kondisi_saat_keluar', e.target.value)}
                                className={riltInputClass}
                            >
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Stabil / Membaik">Stabil / Membaik</option>
                                <option value="Sembuh">Sembuh</option>
                                <option value="Belum Sembuh">Belum Sembuh</option>
                                <option value="Meninggal">Meninggal</option>
                            </select>
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Waktu Pulang</label>
                            <input
                                type="datetime-local"
                                value={formData.waktu_pulang}
                                onChange={(e) => setData('waktu_pulang', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block font-semibold">Cara Pulang</label>
                            <select
                                value={formData.cara_pulang}
                                onChange={(e) => setData('cara_pulang', e.target.value)}
                                className={riltInputClass}
                            >
                                <option value="">-- Pilih Cara Pulang --</option>
                                <option value="Atas Persetujuan Dokter">Atas Persetujuan Dokter</option>
                                <option value="Rujuk">Rujuk</option>
                                <option value="Rawat Inap">Rawat Inap</option>
                                <option value="Atas Permintaan Sendiri">Atas Permintaan Sendiri</option>
                                <option value="Meninggal">Meninggal</option>
                            </select>
                        </div>
                        <div className="md:col-span-3">
                            <label className="mb-1 block font-semibold">Keterangan Pulang</label>
                            <textarea
                                rows={2}
                                value={formData.keterangan_pulang}
                                onChange={(e) => setData('keterangan_pulang', e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                    </div>
                </div>

                {/* 13. Resep Obat */}
                <div className={sectionCardClass}>
                    <div className="mb-2 flex flex-wrap items-center justify-between gap-2">
                        <h4 className="text-xs font-bold text-slate-700">
                            Resep Obat ({reseps.length})
                            {resepInfo?.kode ? ` — ${resepInfo.kode}` : ''}
                        </h4>
                        {resepInfo?.print_resep_url && (
                            <a
                                href={resepInfo.print_resep_url}
                                target="_blank"
                                rel="noreferrer"
                                className="text-xs font-medium text-brand hover:underline"
                            >
                                Cetak Resep
                            </a>
                        )}
                    </div>
                    <ResponsiveTable>
                        <table className="w-full text-left text-xs">
                            <thead>
                                <tr className="border-b bg-slate-50 text-slate-600">
                                    <th className="p-2">Obat</th>
                                    <th className="p-2">Qty</th>
                                    <th className="p-2">Aturan Pakai</th>
                                    <th className="p-2">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                {reseps.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="p-3 text-center text-slate-500">
                                            Belum ada resep obat.
                                        </td>
                                    </tr>
                                ) : (
                                    reseps.map((r) => (
                                        <tr key={r.id} className="border-b">
                                            <td className="p-2 font-medium">
                                                {r.nama}
                                                {r.is_racikan && (
                                                    <span className="ml-1.5 rounded bg-purple-100 px-1.5 py-0.5 text-[10px] text-purple-700">
                                                        {r.nama_racikan || 'Racikan'}
                                                    </span>
                                                )}
                                            </td>
                                            <td className="p-2">{r.jumlah}</td>
                                            <td className="p-2">{r.aturan_pakai || '-'}</td>
                                            <td className="p-2 text-slate-500">{r.keterangan || '-'}</td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                </div>

                <div className="flex justify-end gap-2">
                    <button type="submit" disabled={processing} className={riltButtonPrimaryClass}>
                        {processing ? 'Menyimpan...' : 'Simpan Asesmen Rekam Medis Rajal'}
                    </button>
                </div>
            </form>
        </PageCard>
    );
}
