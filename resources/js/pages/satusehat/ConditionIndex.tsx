import { Head, router } from '@inertiajs/react';
import { useMemo, useState, type FormEvent } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    CheckIcon,
    CopyIcon,
    SearchIcon,
    SearchXIcon,
    XCircleIcon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { DateInput, formatTanggalIndonesia, formatTanggalWaktuIndonesia } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { Pagination, type PaginationLinkItem } from '@/components/ui/Pagination';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type DiagnosaRow = {
    id?: number;
    jenis?: string | null;
    kode_icd10?: string | null;
    nama_icd10?: string | null;
    id_condition?: string | null;
};

type AsesmenRajalRow = {
    diagnosa_dokter?: string | null;
    diagnosa?: string | null;
    icd1?: string | null;
    idc1_text?: string | null;
    icd2?: string | null;
    icd2_text?: string | null;
};

type KunjunganRow = {
    kode: string;
    norm: string;
    nama: string;
    tgl_masuk: string;
    idencounter: string | null;
    pasien?: { idpatient?: string | null; nama?: string | null };
    units?: { nama?: string | null };
    dokters?: { nama?: string | null; namadokter?: string | null };
    diagnosas?: DiagnosaRow[];
    asesmenrajal?: AsesmenRajalRow | null;
};

type Props = {
    kunjungans: {
        data: KunjunganRow[];
        links: PaginationLinkItem[];
        from: number | null;
        to: number | null;
        total: number;
    };
    filters: { tanggalperiksa: string; search: string; filterSync: string };
    stats: { total: number; synced: number; unsynced: number; ready: number };
};

type ConditionForm = {
    kode: string;
    preset: 'diagnosis' | 'discharge';
    clinical_status: string;
    category: string;
    code_system: 'icd-10' | 'snomed';
    code: string;
    display: string;
    jenis: 'primer' | 'sekunder';
    patient_id: string;
    patient_name: string;
    encounter_id: string;
    encounter_display: string;
};

type LookupEntry = {
    id: string;
    code: string;
    display: string;
    system: string;
    clinical_status: string;
    category: string;
    encounter_ref: string;
    last_updated: string;
};

const CLINICAL_STATUSES = [
    { value: 'active', display: 'Active', label: 'active — Aktif' },
    { value: 'recurrence', display: 'Recurrence', label: 'recurrence — Kambuh' },
    { value: 'relapse', display: 'Relapse', label: 'relapse — Relaps' },
    { value: 'inactive', display: 'Inactive', label: 'inactive — Tidak aktif' },
    { value: 'remission', display: 'Remission', label: 'remission — Remisi' },
    { value: 'resolved', display: 'Resolved', label: 'resolved — Sembuh / Selesai' },
] as const;

const CATEGORIES = [
    { value: 'encounter-diagnosis', display: 'Encounter Diagnosis', label: 'encounter-diagnosis — Diagnosa Kunjungan' },
    { value: 'problem-list-item', display: 'Problem List Item', label: 'problem-list-item — Daftar Masalah' },
] as const;

const SNOMED_DISCHARGE_PRESETS = [
    { code: '359746009', display: "Patient's condition stable" },
    { code: '162668006', display: "Patient's condition improved" },
    { code: '271299001', display: "Patient's condition worsened" },
    { code: '397821002', display: 'Patient condition unchanged' },
] as const;

function getCsrfToken(): string {
    return document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
}

function cleanNullableText(val?: string | null): string {
    const trimmed = (val ?? '').replace(/\u00c2\u00a0|\u00a0/g, ' ').trim();
    if (!trimmed || trimmed.toLowerCase() === 'null' || trimmed === '-') return '';
    return trimmed;
}

function parseAsesmenIcd(rawCode?: string | null, rawText?: string | null): { code: string; display: string } | null {
    const codeStr = cleanNullableText(rawCode);
    const textStr = cleanNullableText(rawText);
    if (!codeStr && !textStr) return null;

    if (codeStr) {
        const match = codeStr.match(/^([A-Za-z][0-9A-Za-z.]+)\s*[-–|:]\s*(.+)$/);
        if (match) {
            return {
                code: match[1].trim(),
                display: textStr || match[2].trim(),
            };
        }
        return {
            code: codeStr,
            display: textStr || codeStr,
        };
    }

    return { code: '', display: textStr };
}

type LocalDiagnosisSummary = {
    code: string;
    display: string;
    jenis: 'primer' | 'sekunder';
    id_condition: string;
    source: 'diagnosas' | 'asesmen';
};

function extractLocalDiagnoses(k: KunjunganRow): LocalDiagnosisSummary[] {
    const fromTable = (k.diagnosas ?? [])
        .filter((d) => cleanNullableText(d.kode_icd10) !== '' || cleanNullableText(d.id_condition) !== '')
        .map((d): LocalDiagnosisSummary => ({
            code: cleanNullableText(d.kode_icd10),
            display: cleanNullableText(d.nama_icd10) || cleanNullableText(d.kode_icd10),
            jenis: d.jenis === 'sekunder' ? 'sekunder' : 'primer',
            id_condition: cleanNullableText(d.id_condition),
            source: 'diagnosas',
        }));

    if (fromTable.length > 0) {
        return fromTable;
    }

    const fallback: LocalDiagnosisSummary[] = [];
    const icd1 = parseAsesmenIcd(
        k.asesmenrajal?.icd1,
        k.asesmenrajal?.idc1_text || k.asesmenrajal?.diagnosa_dokter,
    );
    if (icd1 && icd1.code) {
        fallback.push({
            code: icd1.code,
            display: icd1.display,
            jenis: 'primer',
            id_condition: '',
            source: 'asesmen',
        });
    }

    const icd2 = parseAsesmenIcd(k.asesmenrajal?.icd2, k.asesmenrajal?.icd2_text);
    if (icd2 && icd2.code) {
        fallback.push({
            code: icd2.code,
            display: icd2.display,
            jenis: 'sekunder',
            id_condition: '',
            source: 'asesmen',
        });
    }

    return fallback;
}

function buildFhirConditionPayload(form: ConditionForm): Record<string, unknown> {
    const clinical = CLINICAL_STATUSES.find((s) => s.value === form.clinical_status) ?? CLINICAL_STATUSES[0];
    const category = CATEGORIES.find((c) => c.value === form.category) ?? CATEGORIES[0];
    const system =
        form.code_system === 'snomed'
            ? 'http://snomed.info/sct'
            : 'http://hl7.org/fhir/sid/icd-10';

    return {
        resourceType: 'Condition',
        clinicalStatus: {
            coding: [
                {
                    system: 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                    code: clinical.value,
                    display: clinical.display,
                },
            ],
        },
        category: [
            {
                coding: [
                    {
                        system: 'http://terminology.hl7.org/CodeSystem/condition-category',
                        code: category.value,
                        display: category.display,
                    },
                ],
            },
        ],
        code: {
            coding: [
                {
                    system,
                    code: form.code.trim(),
                    display: form.display.trim(),
                },
            ],
        },
        subject: {
            reference: `Patient/${form.patient_id.trim()}`,
            display: form.patient_name.trim(),
        },
        encounter: {
            reference: `Encounter/${form.encounter_id.trim()}`,
            display: form.encounter_display.trim() || `Kunjungan ${form.patient_name.trim()}`,
        },
    };
}

function getMissingPrerequisites(k: KunjunganRow): string[] {
    const missing: string[] = [];
    if (!cleanNullableText(k.pasien?.idpatient)) missing.push('IHS Pasien');
    if (!cleanNullableText(k.idencounter)) missing.push('Encounter ID');
    if (extractLocalDiagnoses(k).length === 0) missing.push('Diagnosa ICD-10');
    return missing;
}

function CopyButton({ value, label }: { value: string; label?: string }) {
    const [copied, setCopied] = useState(false);

    const handleCopy = () => {
        if (!value) return;
        navigator.clipboard?.writeText(value);
        setCopied(true);
        window.setTimeout(() => setCopied(false), 1500);
    };

    return (
        <button
            type="button"
            onClick={handleCopy}
            title={label ?? 'Salin ID'}
            className="inline-flex h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded text-slate-400 transition hover:bg-slate-200/70 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
        >
            {copied ? <CheckIcon className="h-3 w-3 text-emerald-600" /> : <CopyIcon className="h-3 w-3" />}
        </button>
    );
}

export default function ConditionIndex({ kunjungans, filters, stats }: Props) {
    const [tanggalperiksa, setTanggalperiksa] = useState(filters.tanggalperiksa);
    const [search, setSearch] = useState(filters.search);
    const [filterSync, setFilterSync] = useState(filters.filterSync);

    // Send Modal state
    const [sendModalOpen, setSendModalOpen] = useState(false);
    const [sendTab, setSendTab] = useState<'form' | 'json'>('form');
    const [activeKunjungan, setActiveKunjungan] = useState<KunjunganRow | null>(null);
    const [submitting, setSubmitting] = useState(false);
    const [formError, setFormError] = useState('');
    const [form, setForm] = useState<ConditionForm>({
        kode: '',
        preset: 'diagnosis',
        clinical_status: 'active',
        category: 'encounter-diagnosis',
        code_system: 'icd-10',
        code: '',
        display: '',
        jenis: 'primer',
        patient_id: '',
        patient_name: '',
        encounter_id: '',
        encounter_display: '',
    });

    // Lookup Modal state
    const [lookupModalOpen, setLookupModalOpen] = useState(false);
    const [lookupKunjungan, setLookupKunjungan] = useState<KunjunganRow | null>(null);
    const [lookupMode, setLookupMode] = useState<'subject_encounter' | 'encounter' | 'subject'>('subject_encounter');
    const [lookupLoading, setLookupLoading] = useState(false);
    const [lookupMessage, setLookupMessage] = useState('');
    const [lookupEntries, setLookupEntries] = useState<LookupEntry[]>([]);
    const [syncingId, setSyncingId] = useState<string | null>(null);

    const applyFilter = (overrides?: Partial<{ tanggalperiksa: string; search: string; filterSync: string }>) => {
        router.get(
            '/rilt/satusehat/condition',
            {
                tanggalperiksa: overrides?.tanggalperiksa ?? tanggalperiksa,
                search: overrides?.search ?? search,
                filterSync: overrides?.filterSync ?? filterSync,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const submitFilter = (e: FormEvent) => {
        e.preventDefault();
        applyFilter();
    };

    const resetFilter = () => {
        const nextSearch = '';
        const nextSync = '';
        setSearch(nextSearch);
        setFilterSync(nextSync);
        applyFilter({ search: nextSearch, filterSync: nextSync });
    };

    const openSendModal = (k: KunjunganRow, diag?: LocalDiagnosisSummary, preset: 'diagnosis' | 'discharge' = 'diagnosis') => {
        const patientName = cleanNullableText(k.pasien?.nama) || k.nama;
        const tglLabel = formatTanggalIndonesia(k.tgl_masuk);
        const firstDiag = diag ?? extractLocalDiagnoses(k)[0];

        setActiveKunjungan(k);
        setFormError('');
        setSendTab('form');
        setForm({
            kode: k.kode,
            preset,
            clinical_status: 'active',
            category: 'encounter-diagnosis',
            code_system: preset === 'discharge' ? 'snomed' : 'icd-10',
            code: preset === 'discharge' ? '359746009' : (firstDiag?.code ?? ''),
            display: preset === 'discharge' ? "Patient's condition stable" : (firstDiag?.display ?? ''),
            jenis: firstDiag?.jenis ?? 'primer',
            patient_id: cleanNullableText(k.pasien?.idpatient),
            patient_name: patientName,
            encounter_id: cleanNullableText(k.idencounter),
            encounter_display: tglLabel ? `Kunjungan ${patientName} tanggal ${tglLabel}` : `Kunjungan ${patientName}`,
        });
        setSendModalOpen(true);
    };

    const handlePresetChange = (preset: 'diagnosis' | 'discharge') => {
        if (preset === 'discharge') {
            setForm((prev) => ({
                ...prev,
                preset,
                code_system: 'snomed',
                code: '359746009',
                display: "Patient's condition stable",
            }));
        } else {
            const firstDiag = activeKunjungan ? extractLocalDiagnoses(activeKunjungan)[0] : undefined;
            setForm((prev) => ({
                ...prev,
                preset,
                code_system: 'icd-10',
                code: firstDiag?.code ?? '',
                display: firstDiag?.display ?? '',
            }));
        }
    };

    const fhirPayload = useMemo(() => buildFhirConditionPayload(form), [form]);

    const submitCondition = async (e: FormEvent) => {
        e.preventDefault();
        setFormError('');

        if (!form.patient_id.trim()) {
            setFormError('Patient IHS Number wajib diisi.');
            return;
        }
        if (!form.encounter_id.trim()) {
            setFormError('Encounter ID wajib diisi.');
            return;
        }
        if (!form.code.trim() || !form.display.trim()) {
            setFormError('Kode dan nama diagnosa / kondisi wajib diisi.');
            return;
        }

        setSubmitting(true);
        try {
            const res = await fetch('/rilt/satusehat/condition/create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify({
                    kode: form.kode,
                    patient_id: form.patient_id.trim(),
                    patient_name: form.patient_name.trim(),
                    encounter_id: form.encounter_id.trim(),
                    encounter_display: form.encounter_display.trim(),
                    clinical_status: form.clinical_status,
                    category: form.category,
                    code_system: form.code_system,
                    code: form.code.trim(),
                    display: form.display.trim(),
                    jenis: form.jenis,
                }),
            });

            const json = await res.json();
            if (!res.ok || !json.ok) {
                setFormError(json.message || 'Gagal mengirim Condition ke Satu Sehat.');
                showRiltToast(json.message || 'Gagal mengirim Condition.', 'error');
                return;
            }

            showRiltToast(json.message || 'Condition berhasil dikirim ke Satu Sehat.', 'success');
            setSendModalOpen(false);
            router.reload({ only: ['kunjungans', 'stats'] });
        } catch {
            setFormError('Terjadi kesalahan jaringan saat mengirim Condition.');
            showRiltToast('Terjadi kesalahan jaringan.', 'error');
        } finally {
            setSubmitting(false);
        }
    };

    const runLookup = async (
        target: KunjunganRow,
        mode: 'subject_encounter' | 'encounter' | 'subject',
    ) => {
        setLookupLoading(true);
        setLookupMessage('');
        setLookupEntries([]);
        try {
            const res = await fetch('/rilt/satusehat/condition/lookup', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify({
                    mode,
                    subject: cleanNullableText(target.pasien?.idpatient),
                    encounter: cleanNullableText(target.idencounter),
                }),
            });
            const json = await res.json();
            setLookupMessage(json.message || (res.ok ? 'Pencarian selesai.' : 'Gagal mencari Condition.'));
            if (Array.isArray(json.entries)) {
                setLookupEntries(json.entries);
            }
            if (!res.ok || !json.ok) {
                showRiltToast(json.message || 'Gagal mencari Condition di Satu Sehat.', 'error');
            }
        } catch {
            setLookupMessage('Terjadi kesalahan jaringan saat menghubungi Satu Sehat.');
        } finally {
            setLookupLoading(false);
        }
    };

    const openLookupModal = (k: KunjunganRow) => {
        const hasSubject = cleanNullableText(k.pasien?.idpatient) !== '';
        const hasEncounter = cleanNullableText(k.idencounter) !== '';
        const initialMode = hasSubject && hasEncounter ? 'subject_encounter' : hasEncounter ? 'encounter' : 'subject';

        setLookupKunjungan(k);
        setLookupMode(initialMode);
        setLookupModalOpen(true);
        if (hasSubject || hasEncounter) {
            void runLookup(k, initialMode);
        } else {
            setLookupEntries([]);
            setLookupMessage('Pasien belum memiliki IHS Number dan kunjungan belum memiliki Encounter ID.');
        }
    };

    const syncConditionId = async (entry: LookupEntry) => {
        if (!lookupKunjungan) return;
        setSyncingId(entry.id);
        try {
            const res = await fetch('/rilt/satusehat/condition/sync', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify({
                    kode: lookupKunjungan.kode,
                    id_condition: entry.id,
                    kode_icd10: entry.code,
                    nama_icd10: entry.display,
                    jenis: 'primer',
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.ok) {
                showRiltToast(json.message || 'Gagal menyinkronkan Condition ID.', 'error');
                return;
            }
            showRiltToast(json.message || 'Condition ID berhasil disinkronkan.', 'success');
            router.reload({ only: ['kunjungans', 'stats'] });
        } catch {
            showRiltToast('Terjadi kesalahan jaringan.', 'error');
        } finally {
            setSyncingId(null);
        }
    };

    const statCards = [
        {
            key: '',
            label: 'Total Kunjungan',
            value: stats.total,
            hint: formatTanggalIndonesia(filters.tanggalperiksa),
            activeClass: 'border-slate-500 ring-1 ring-slate-400',
            textClass: 'text-slate-800 dark:text-slate-100',
        },
        {
            key: 'synced',
            label: 'Sudah Terkirim',
            value: stats.synced,
            hint: 'Memiliki Condition ID',
            activeClass: 'border-emerald-500 ring-1 ring-emerald-400',
            textClass: 'text-emerald-700 dark:text-emerald-400',
        },
        {
            key: 'ready',
            label: 'Siap Kirim',
            value: stats.ready,
            hint: 'IHS, Encounter & ICD-10 lengkap',
            activeClass: 'border-teal-500 ring-1 ring-teal-400',
            textClass: 'text-teal-700 dark:text-teal-400',
        },
        {
            key: 'unsynced',
            label: 'Belum Terkirim',
            value: stats.unsynced,
            hint: 'Belum ada Condition ID',
            activeClass: 'border-amber-500 ring-1 ring-amber-400',
            textClass: 'text-amber-700 dark:text-amber-400',
        },
    ];

    return (
        <AppLayout
            title="Satu Sehat - Condition"
            subtitle="Pengiriman dan pengecekan data diagnosa (ICD-10) & kondisi pasien (SNOMED CT) ke Satu Sehat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Condition' }]}
        >
            <Head title="Satu Sehat - Condition" />

            {/* Summary Stat Cards */}
            <div className="mb-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
                {statCards.map((card) => {
                    const isActive = filterSync === card.key;
                    return (
                        <button
                            key={card.label}
                            type="button"
                            onClick={() => {
                                setFilterSync(card.key);
                                applyFilter({ filterSync: card.key });
                            }}
                            className={`cursor-pointer rounded-xl border bg-surface p-3.5 text-left transition hover:shadow-sm ${
                                isActive
                                    ? card.activeClass
                                    : 'border-line hover:border-slate-300 dark:hover:border-slate-600'
                            }`}
                        >
                            <div className="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                {card.label}
                            </div>
                            <div className={`mt-1 text-2xl font-bold tracking-tight ${card.textClass}`}>
                                {card.value}
                            </div>
                            <div className="mt-0.5 text-[10px] text-slate-400">{card.hint}</div>
                        </button>
                    );
                })}
            </div>

            <PageCard
                title="Daftar Condition (Diagnosa) Kunjungan"
                subtitle={`${kunjungans.total} kunjungan pada ${formatTanggalIndonesia(filters.tanggalperiksa)}`}
            >
                {/* Filter Form */}
                <form
                    onSubmit={submitFilter}
                    className="mb-4 grid gap-3 rounded-xl border border-slate-200 bg-slate-50/80 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-12"
                >
                    <div className="sm:col-span-3">
                        <label
                            htmlFor="filter-tanggal-kunjungan"
                            className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200"
                        >
                            Tanggal Kunjungan
                        </label>
                        <DateInput
                            id="filter-tanggal-kunjungan"
                            name="tanggalperiksa"
                            value={tanggalperiksa}
                            onChange={(val) => {
                                if (!val) return;
                                setTanggalperiksa(val);
                                applyFilter({ tanggalperiksa: val });
                            }}
                            clearable={false}
                            placeholder="Pilih tanggal..."
                        />
                    </div>

                    <div className="sm:col-span-3">
                        <label
                            htmlFor="filter-status-sync"
                            className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200"
                        >
                            Status Sinkronisasi
                        </label>
                        <select
                            id="filter-status-sync"
                            className={riltInputClass}
                            value={filterSync}
                            onChange={(e) => {
                                setFilterSync(e.target.value);
                                applyFilter({ filterSync: e.target.value });
                            }}
                        >
                            <option value="">Semua Status</option>
                            <option value="synced">Sudah Terkirim</option>
                            <option value="ready">Siap Kirim</option>
                            <option value="unsynced">Belum Terkirim</option>
                        </select>
                    </div>

                    <div className="sm:col-span-4">
                        <label
                            htmlFor="filter-search"
                            className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200"
                        >
                            Cari Kunjungan
                        </label>
                        <input
                            id="filter-search"
                            className={riltInputClass}
                            value={search}
                            placeholder="Kode, No RM, Nama, Encounter, ICD-10..."
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </div>

                    <div className="flex items-end gap-2 sm:col-span-2">
                        <button type="submit" className={`${riltButtonPrimaryClass} flex-1 justify-center`}>
                            <SearchIcon className="h-3.5 w-3.5" />
                            <span>Cari</span>
                        </button>
                        {(search || filterSync) && (
                            <button
                                type="button"
                                onClick={resetFilter}
                                className={riltButtonSecondaryClass}
                                title="Reset filter"
                            >
                                Reset
                            </button>
                        )}
                    </div>
                </form>

                {/* Table */}
                <div className="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[920px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Kunjungan & Waktu
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Pasien
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Encounter ID
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Diagnosa (ICD-10) & Condition ID
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Status
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 text-right font-semibold dark:border-slate-700">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {kunjungans.data.map((k) => {
                                const diagnoses = extractLocalDiagnoses(k);
                                const hasSynced = diagnoses.some((d) => d.id_condition !== '');
                                const missing = getMissingPrerequisites(k);
                                const isReady = !hasSynced && missing.length === 0;
                                const dokterNama = cleanNullableText(k.dokters?.nama || k.dokters?.namadokter);

                                return (
                                    <tr
                                        key={k.kode}
                                        className="align-top transition-colors hover:bg-slate-50/70 dark:hover:bg-slate-800/40"
                                    >
                                        <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                            <div className="flex items-center gap-1 font-mono font-semibold text-slate-900 dark:text-slate-100">
                                                <span>{k.kode}</span>
                                                <CopyButton value={k.kode} label="Salin kode kunjungan" />
                                            </div>
                                            <div className="mt-0.5 text-[11px] text-slate-600 dark:text-slate-300">
                                                {formatTanggalWaktuIndonesia(k.tgl_masuk)}
                                            </div>
                                            <div className="mt-0.5 text-[10px] text-slate-500">
                                                {k.units?.nama || '—'}
                                                {dokterNama ? ` · ${dokterNama}` : ''}
                                            </div>
                                        </td>

                                        <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                            <div className="font-semibold text-slate-900 dark:text-slate-100">
                                                {k.nama}
                                            </div>
                                            <div className="mt-0.5 flex flex-wrap items-center gap-1.5 font-mono text-[10px] text-slate-500">
                                                <span>RM: {k.norm}</span>
                                                {cleanNullableText(k.pasien?.idpatient) ? (
                                                    <span className="inline-flex items-center gap-0.5 rounded bg-slate-100 px-1.5 py-0.5 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                        IHS: {k.pasien?.idpatient}
                                                        <CopyButton value={String(k.pasien?.idpatient)} label="Salin IHS Pasien" />
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center gap-1 rounded bg-rose-50 px-1.5 py-0.5 font-sans text-rose-700 dark:bg-rose-950/40 dark:text-rose-300">
                                                        <XCircleIcon className="h-3 w-3" /> IHS belum ada
                                                    </span>
                                                )}
                                            </div>
                                        </td>

                                        <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                            {cleanNullableText(k.idencounter) ? (
                                                <div className="flex items-center gap-1 font-mono text-[11px] text-teal-700 dark:text-teal-400">
                                                    <span className="max-w-[140px] truncate" title={String(k.idencounter)}>
                                                        {k.idencounter}
                                                    </span>
                                                    <CopyButton value={String(k.idencounter)} label="Salin Encounter ID" />
                                                </div>
                                            ) : (
                                                <span className="inline-flex items-center gap-1 rounded bg-amber-50 px-1.5 py-0.5 text-[10px] text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                                                    <AlertTriangleIcon className="h-3 w-3" /> Belum ada Encounter
                                                </span>
                                            )}
                                        </td>

                                        <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                            {diagnoses.length > 0 ? (
                                                <div className="space-y-1.5">
                                                    {diagnoses.map((d, i) => (
                                                        <div key={`${k.kode}-${d.code}-${i}`} className="flex flex-col gap-0.5">
                                                            <div className="flex items-center gap-1.5">
                                                                <span className="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] font-bold text-slate-800 dark:bg-slate-800 dark:text-slate-100">
                                                                    {d.code}
                                                                </span>
                                                                <span className="truncate max-w-[200px] text-[11px] text-slate-700 dark:text-slate-200" title={d.display}>
                                                                    {d.display}
                                                                </span>
                                                            </div>
                                                            {d.id_condition ? (
                                                                <div className="flex items-center gap-1 font-mono text-[10px] text-emerald-700 dark:text-emerald-400">
                                                                    <CheckCircle2Icon className="h-3 w-3 shrink-0" />
                                                                    <span className="max-w-[160px] truncate" title={d.id_condition}>
                                                                        {d.id_condition}
                                                                    </span>
                                                                    <CopyButton value={d.id_condition} label="Salin Condition ID" />
                                                                </div>
                                                            ) : (
                                                                <span className="text-[10px] text-slate-400">
                                                                    Belum terkirim · {d.jenis === 'sekunder' ? 'Sekunder' : 'Primer'}
                                                                    {d.source === 'asesmen' ? ' (Asesmen)' : ''}
                                                                </span>
                                                            )}
                                                        </div>
                                                    ))}
                                                </div>
                                            ) : (
                                                <span className="text-[11px] italic text-slate-400">
                                                    Belum ada diagnosa ICD-10
                                                </span>
                                            )}
                                        </td>

                                        <td className="border-b border-slate-100 px-3 py-2.5 dark:border-slate-800">
                                            {hasSynced ? (
                                                <Badge variant="success">
                                                    <CheckCircle2Icon className="h-3 w-3" /> Terkirim
                                                </Badge>
                                            ) : isReady ? (
                                                <Badge variant="info">Siap Kirim</Badge>
                                            ) : (
                                                <div>
                                                    <Badge variant="warning">
                                                        <AlertTriangleIcon className="h-3 w-3" /> Data Kurang
                                                    </Badge>
                                                    <div className="mt-1 text-[10px] text-slate-500">
                                                        Kurang: {missing.join(', ')}
                                                    </div>
                                                </div>
                                            )}
                                        </td>

                                        <td className="border-b border-slate-100 px-3 py-2.5 text-right dark:border-slate-800">
                                            <div className="flex flex-wrap justify-end gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => openSendModal(k)}
                                                    className={riltButtonPrimaryClass}
                                                >
                                                    {hasSynced ? 'Kirim Lagi' : 'Kirim Condition'}
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => openLookupModal(k)}
                                                    className={riltButtonSecondaryClass}
                                                    title="Cari Condition yang sudah ada di Satu Sehat"
                                                >
                                                    Cek Satu Sehat
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                );
                            })}

                            {kunjungans.data.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-0">
                                        <EmptyState
                                            icon={<SearchXIcon className="h-6 w-6" />}
                                            title="Tidak ada data kunjungan"
                                            description={`Tidak ditemukan kunjungan pada tanggal ${formatTanggalIndonesia(filters.tanggalperiksa)} dengan filter saat ini.`}
                                        />
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {/* Pagination */}
                <div className="mt-3">
                    <Pagination
                        links={kunjungans.links}
                        from={kunjungans.from}
                        to={kunjungans.to}
                        total={kunjungans.total}
                    />
                </div>
            </PageCard>

            {/* Modal Kirim Condition (Form + JSON Preview) */}
            <Modal
                open={sendModalOpen}
                onClose={() => setSendModalOpen(false)}
                title="Kirim Condition ke Satu Sehat"
                description={
                    activeKunjungan
                        ? `${activeKunjungan.kode} · ${activeKunjungan.nama} · ${formatTanggalIndonesia(activeKunjungan.tgl_masuk)}`
                        : ''
                }
                size="lg"
                footer={
                    <>
                        <button
                            type="button"
                            onClick={() => setSendModalOpen(false)}
                            className={riltButtonSecondaryClass}
                            disabled={submitting}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            form="condition-send-form"
                            className={riltButtonPrimaryClass}
                            disabled={submitting}
                        >
                            {submitting ? 'Mengirim...' : 'Kirim ke Satu Sehat'}
                        </button>
                    </>
                }
            >
                <div className="mb-3 flex flex-wrap items-center justify-between gap-2 border-b border-line pb-2.5">
                    <div className="flex gap-1.5">
                        <button
                            type="button"
                            onClick={() => handlePresetChange('diagnosis')}
                            className={`cursor-pointer rounded-lg px-2.5 py-1 text-xs font-semibold transition ${
                                form.preset === 'diagnosis'
                                    ? 'bg-brand text-white'
                                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'
                            }`}
                        >
                            Diagnosis (ICD-10)
                        </button>
                        <button
                            type="button"
                            onClick={() => handlePresetChange('discharge')}
                            className={`cursor-pointer rounded-lg px-2.5 py-1 text-xs font-semibold transition ${
                                form.preset === 'discharge'
                                    ? 'bg-brand text-white'
                                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'
                            }`}
                        >
                            Meninggalkan Faskes (SNOMED)
                        </button>
                    </div>

                    <div className="flex gap-1 rounded-lg bg-slate-100 p-0.5 dark:bg-slate-800">
                        <button
                            type="button"
                            onClick={() => setSendTab('form')}
                            className={`cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-semibold transition ${
                                sendTab === 'form'
                                    ? 'bg-white text-slate-900 shadow-xs dark:bg-slate-700 dark:text-slate-100'
                                    : 'text-slate-500 hover:text-slate-700 dark:text-slate-400'
                            }`}
                        >
                            Form
                        </button>
                        <button
                            type="button"
                            onClick={() => setSendTab('json')}
                            className={`cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-semibold transition ${
                                sendTab === 'json'
                                    ? 'bg-white text-slate-900 shadow-xs dark:bg-slate-700 dark:text-slate-100'
                                    : 'text-slate-500 hover:text-slate-700 dark:text-slate-400'
                            }`}
                        >
                            Preview JSON FHIR
                        </button>
                    </div>
                </div>

                {formError && (
                    <div className="mb-3 flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 p-2.5 text-xs text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300">
                        <XCircleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                        <span>{formError}</span>
                    </div>
                )}

                <form id="condition-send-form" onSubmit={submitCondition}>
                    {sendTab === 'form' ? (
                        <div className="grid gap-3 sm:grid-cols-2">
                            <FormField label="Status Klinis (clinicalStatus)" required>
                                <select
                                    className={riltInputClass}
                                    value={form.clinical_status}
                                    onChange={(e) => setForm({ ...form, clinical_status: e.target.value })}
                                >
                                    {CLINICAL_STATUSES.map((s) => (
                                        <option key={s.value} value={s.value}>
                                            {s.label}
                                        </option>
                                    ))}
                                </select>
                            </FormField>

                            <FormField label="Kategori (category)" required>
                                <select
                                    className={riltInputClass}
                                    value={form.category}
                                    onChange={(e) => setForm({ ...form, category: e.target.value })}
                                >
                                    {CATEGORIES.map((c) => (
                                        <option key={c.value} value={c.value}>
                                            {c.label}
                                        </option>
                                    ))}
                                </select>
                            </FormField>

                            {form.preset === 'discharge' && (
                                <div className="sm:col-span-2">
                                    <label className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Pilihan Cepat Kondisi Meninggalkan Faskes (SNOMED CT)
                                    </label>
                                    <div className="flex flex-wrap gap-1.5">
                                        {SNOMED_DISCHARGE_PRESETS.map((item) => (
                                            <button
                                                key={item.code}
                                                type="button"
                                                onClick={() =>
                                                    setForm((prev) => ({
                                                        ...prev,
                                                        code: item.code,
                                                        display: item.display,
                                                    }))
                                                }
                                                className={`cursor-pointer rounded-md border px-2 py-1 text-[11px] transition ${
                                                    form.code === item.code
                                                        ? 'border-brand bg-brand-soft font-semibold text-brand'
                                                        : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'
                                                }`}
                                            >
                                                {item.code} — {item.display}
                                            </button>
                                        ))}
                                    </div>
                                </div>
                            )}

                            <FormField
                                label={form.code_system === 'snomed' ? 'Kode SNOMED CT' : 'Kode ICD-10'}
                                required
                            >
                                <input
                                    className={`${riltInputClass} font-mono`}
                                    value={form.code}
                                    onChange={(e) => setForm({ ...form, code: e.target.value })}
                                    placeholder={form.code_system === 'snomed' ? '359746009' : 'K35.8'}
                                />
                            </FormField>

                            {form.code_system === 'icd-10' && (
                                <FormField label="Jenis Diagnosa (SIMRS)">
                                    <select
                                        className={riltInputClass}
                                        value={form.jenis}
                                        onChange={(e) =>
                                            setForm({
                                                ...form,
                                                jenis: e.target.value === 'sekunder' ? 'sekunder' : 'primer',
                                            })
                                        }
                                    >
                                        <option value="primer">Primer</option>
                                        <option value="sekunder">Sekunder</option>
                                    </select>
                                </FormField>
                            )}

                            <div className={form.code_system === 'snomed' ? '' : 'sm:col-span-2'}>
                                <FormField
                                    label={form.code_system === 'snomed' ? 'Nama Kondisi (Display)' : 'Nama Diagnosa (Display)'}
                                    required
                                >
                                    <input
                                        className={riltInputClass}
                                        value={form.display}
                                        onChange={(e) => setForm({ ...form, display: e.target.value })}
                                        placeholder={
                                            form.code_system === 'snomed'
                                                ? "Patient's condition stable"
                                                : 'Acute appendicitis, other and unspecified'
                                        }
                                    />
                                </FormField>
                            </div>

                            <FormField label="Patient IHS Number (subject)" required>
                                <input
                                    className={`${riltInputClass} font-mono`}
                                    value={form.patient_id}
                                    onChange={(e) => setForm({ ...form, patient_id: e.target.value })}
                                    placeholder="P1234567890"
                                />
                            </FormField>

                            <FormField label="Nama Pasien" required>
                                <input
                                    className={riltInputClass}
                                    value={form.patient_name}
                                    onChange={(e) => setForm({ ...form, patient_name: e.target.value })}
                                />
                            </FormField>

                            <FormField label="Encounter ID" required>
                                <input
                                    className={`${riltInputClass} font-mono`}
                                    value={form.encounter_id}
                                    onChange={(e) => setForm({ ...form, encounter_id: e.target.value })}
                                    placeholder="UUID Encounter Satu Sehat"
                                />
                            </FormField>

                            <FormField label="Deskripsi Encounter (display)">
                                <input
                                    className={riltInputClass}
                                    value={form.encounter_display}
                                    onChange={(e) => setForm({ ...form, encounter_display: e.target.value })}
                                />
                            </FormField>
                        </div>
                    ) : (
                        <div className="rounded-lg border border-slate-200 bg-slate-950 p-3 dark:border-slate-700">
                            <pre className="max-h-80 overflow-auto font-mono text-[11px] leading-relaxed text-emerald-300">
                                {JSON.stringify(fhirPayload, null, 2)}
                            </pre>
                        </div>
                    )}
                </form>
            </Modal>

            {/* Modal Cek Condition di Satu Sehat */}
            <Modal
                open={lookupModalOpen}
                onClose={() => setLookupModalOpen(false)}
                title="Cek Condition di Satu Sehat"
                description={
                    lookupKunjungan
                        ? `${lookupKunjungan.kode} · ${lookupKunjungan.nama} · ${formatTanggalIndonesia(lookupKunjungan.tgl_masuk)}`
                        : ''
                }
                size="lg"
                footer={
                    <button
                        type="button"
                        onClick={() => setLookupModalOpen(false)}
                        className={riltButtonSecondaryClass}
                    >
                        Tutup
                    </button>
                }
            >
                {lookupKunjungan && (
                    <div className="space-y-3">
                        <div className="flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2.5 dark:border-slate-700 dark:bg-slate-800/40">
                            <span className="text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                                Cari berdasarkan:
                            </span>
                            {(
                                [
                                    { key: 'subject_encounter', label: 'Subject & Encounter' },
                                    { key: 'encounter', label: 'Encounter' },
                                    { key: 'subject', label: 'Subject (Pasien)' },
                                ] as const
                            ).map((opt) => (
                                <button
                                    key={opt.key}
                                    type="button"
                                    disabled={lookupLoading}
                                    onClick={() => {
                                        setLookupMode(opt.key);
                                        void runLookup(lookupKunjungan, opt.key);
                                    }}
                                    className={`cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-semibold transition ${
                                        lookupMode === opt.key
                                            ? 'bg-brand text-white'
                                            : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200'
                                    }`}
                                >
                                    {opt.label}
                                </button>
                            ))}
                        </div>

                        {lookupLoading ? (
                            <div className="py-8 text-center text-xs text-slate-500">
                                Mengambil data Condition dari Satu Sehat...
                            </div>
                        ) : (
                            <>
                                {lookupMessage && (
                                    <div className="text-xs text-slate-600 dark:text-slate-300">
                                        {lookupMessage}
                                    </div>
                                )}

                                {lookupEntries.length > 0 ? (
                                    <div className="max-h-80 space-y-2 overflow-y-auto pr-1">
                                        {lookupEntries.map((entry) => (
                                            <div
                                                key={entry.id}
                                                className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 p-2.5 dark:border-slate-700"
                                            >
                                                <div className="min-w-0 flex-1">
                                                    <div className="flex flex-wrap items-center gap-1.5">
                                                        <span className="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] font-bold text-slate-800 dark:bg-slate-800 dark:text-slate-100">
                                                            {entry.code || '—'}
                                                        </span>
                                                        <span className="text-xs font-semibold text-slate-800 dark:text-slate-100">
                                                            {entry.display || '—'}
                                                        </span>
                                                        {entry.clinical_status && (
                                                            <Badge variant="info">{entry.clinical_status}</Badge>
                                                        )}
                                                    </div>
                                                    <div className="mt-1 font-mono text-[10px] text-slate-500">
                                                        ID: {entry.id} · {entry.encounter_ref || '—'}
                                                    </div>
                                                </div>
                                                <button
                                                    type="button"
                                                    disabled={syncingId === entry.id || !entry.code}
                                                    onClick={() => syncConditionId(entry)}
                                                    className={riltButtonPrimaryClass}
                                                >
                                                    {syncingId === entry.id ? 'Menyimpan...' : 'Sinkronkan ID'}
                                                </button>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <EmptyState
                                        icon={<SearchXIcon className="h-5 w-5" />}
                                        title="Tidak ada hasil"
                                        description="Belum ada resource Condition yang cocok di Satu Sehat."
                                    />
                                )}
                            </>
                        )}
                    </div>
                )}
            </Modal>
        </AppLayout>
    );
}
