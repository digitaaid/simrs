import { Head, Link, router } from '@inertiajs/react';
import { useCallback, useEffect, useMemo, useRef, useState, type FormEvent } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    CheckIcon,
    CopyIcon,
    EyeIcon,
    PencilIcon,
    SearchIcon,
    SearchXIcon,
    Trash2Icon,
    UserPlusIcon,
    XCircleIcon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { Combobox, type ComboboxOption } from '@/components/ui/Combobox';
import { DateInput, formatTanggalWaktuIndonesia } from '@/components/ui/DateInput';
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
    kode_icd10?: string | null;
    nama_icd10?: string | null;
    id_condition?: string | null;
};

type DiagnosisItem = {
    condition_id: string;
    icd_code: string;
    display: string;
    use_code: string;
    use_display: string;
    rank: number;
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
    tgl_pulang?: string | null;
    idencounter: string | null;
    pasien?: { idpatient?: string | null; nama?: string | null };
    units?: { nama?: string | null; idorganization?: string | null; idlocation?: string | null };
    dokters?: { nama?: string | null; namadokter?: string | null; idpractitioner?: string | null };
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
    defaultOrganizationId: string;
};

type EncounterForm = {
    kode: string;
    id: string;
    organization_id: string;
    encounter_id: string;
    status: string;
    class_code: 'AMB' | 'EMER' | 'IMP';
    class_display: string;
    patient_id: string;
    patient_name: string;
    practitioner_id: string;
    practitioner_name: string;
    location_id: string;
    location_name: string;
    start: string;
    end: string;
    diagnosis: DiagnosisItem[];
};

type CreatePatientPayload = {
    norm: string;
    nik: string;
    nama: string;
    gender: string;
    tgl_lahir: string;
    alamat: string;
    city_name: string;
    postal_code: string;
    province_code: string;
    city_code: string;
    district_code: string;
    village_code: string;
    rt: string;
    rw: string;
    marital_status: string;
    multiple_birth: number;
    deceased: boolean;
    contact_name: string;
    contact_phone: string;
};

type ModalMode = 'create' | 'edit';
type ModalTab = 'form' | 'json';

const ENCOUNTER_STATUSES = [
    { value: 'arrived', label: 'arrived — Pasien tiba' },
    { value: 'planned', label: 'planned — Terjadwal' },
    { value: 'triaged', label: 'triaged — Triase' },
    { value: 'in-progress', label: 'in-progress — Sedang dilayani' },
    { value: 'onleave', label: 'onleave — Izin sementara' },
    { value: 'finished', label: 'finished — Selesai' },
    { value: 'cancelled', label: 'cancelled — Dibatalkan' },
] as const;

const ENCOUNTER_CLASSES: Array<{ code: 'AMB' | 'EMER' | 'IMP'; display: string; label: string }> = [
    { code: 'AMB', display: 'ambulatory', label: 'AMB — Rawat Jalan (ambulatory)' },
    { code: 'EMER', display: 'emergency', label: 'EMER — IGD / Gawat Darurat (emergency)' },
    { code: 'IMP', display: 'inpatient encounter', label: 'IMP — Rawat Inap (inpatient encounter)' },
];

const DIAGNOSIS_ROLES = [
    { code: 'DD', display: 'Discharge diagnosis', label: 'DD — Discharge diagnosis' },
    { code: 'AD', display: 'Admission diagnosis', label: 'AD — Admission diagnosis' },
    { code: 'CC', display: 'Chief complaint', label: 'CC — Chief complaint' },
    { code: 'CM', display: 'Comorbidity diagnosis', label: 'CM — Comorbidity diagnosis' },
] as const;

function getCsrfToken(): string {
    return document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
}

function toIsoJakarta(value?: string | null): string {
    if (!value) return '';
    const trimmed = value.trim();
    if (/[+-]\d{2}:\d{2}$|Z$/i.test(trimmed)) return trimmed;
    const match = trimmed.match(/^(\d{4}-\d{2}-\d{2})[T\s](\d{2}:\d{2})(?::(\d{2}))?/);
    if (!match) return trimmed;
    return `${match[1]}T${match[2]}:${match[3] ?? '00'}+07:00`;
}

function cleanNullableText(val?: string | null): string {
    const trimmed = (val ?? '').replace(/\u00c2\u00a0|\u00a0/g, ' ').trim();
    if (!trimmed || trimmed.toLowerCase() === 'null' || trimmed === '-') return '';
    return trimmed;
}

function cleanDisplayText(val?: string | null): string {
    return (val ?? '').replace(/\u00c2\u00a0|\u00a0/g, ' ').replace(/\s{2,}/g, ' ').trim();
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

function detectClass(unitName?: string | null): { code: 'AMB' | 'EMER' | 'IMP'; display: string } {
    const lower = (unitName ?? '').toLowerCase();
    if (lower.includes('igd') || lower.includes('gawat darurat')) {
        return { code: 'EMER', display: 'emergency' };
    }
    return { code: 'AMB', display: 'ambulatory' };
}

function buildFhirEncounterPayload(form: EncounterForm, mode: ModalMode): Record<string, unknown> {
    const startIso = toIsoJakarta(form.start);
    const endIso = toIsoJakarta(form.end);

    const statusHistory: Array<Record<string, unknown>> = [
        {
            status: 'arrived',
            period: {
                start: startIso,
                ...(endIso || form.status !== 'arrived' ? { end: endIso || startIso } : {}),
            },
        },
    ];

    if (['triaged', 'in-progress', 'onleave', 'finished'].includes(form.status)) {
        statusHistory.push({
            status: form.status === 'finished' ? 'in-progress' : form.status,
            period: {
                start: startIso,
                ...(endIso || form.status === 'finished' ? { end: endIso || startIso } : {}),
            },
        });
    }

    if (form.status === 'finished') {
        const finishAt = endIso || startIso;
        statusHistory.push({
            status: 'finished',
            period: { start: finishAt, end: finishAt },
        });
    }

    const payload: Record<string, unknown> = {
        resourceType: 'Encounter',
        ...(mode === 'edit' && form.id ? { id: form.id } : {}),
        identifier: [
            {
                system: `http://sys-ids.kemkes.go.id/encounter/${form.organization_id || '{org_id}'}`,
                value: form.encounter_id,
            },
        ],
        status: form.status,
        class: {
            system: 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
            code: form.class_code,
            display: form.class_display,
        },
        subject: {
            reference: `Patient/${form.patient_id || '{patient_id}'}`,
            display: form.patient_name,
        },
        participant: [
            {
                type: [
                    {
                        coding: [
                            {
                                system: 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                code: 'ATND',
                                display: 'attender',
                            },
                        ],
                    },
                ],
                individual: {
                    reference: `Practitioner/${form.practitioner_id || '{practitioner_id}'}`,
                    display: form.practitioner_name,
                },
            },
        ],
        period: {
            start: startIso,
            ...(endIso ? { end: endIso } : form.status === 'finished' ? { end: startIso } : {}),
        },
        location: [
            {
                location: {
                    reference: `Location/${form.location_id || '{location_id}'}`,
                    display: form.location_name,
                },
            },
        ],
        statusHistory,
        serviceProvider: {
            reference: `Organization/${form.organization_id || '{org_id}'}`,
        },
    };

    const validDiagnosis = form.diagnosis
        .filter((d) => d.condition_id.trim() !== '')
        .map((d, idx) => {
            const cleanId = d.condition_id.trim().replace(/^Condition\//, '');
            const role = DIAGNOSIS_ROLES.find((r) => r.code === d.use_code);
            return {
                condition: {
                    reference: `Condition/${cleanId}`,
                    ...(d.display.trim() ? { display: d.display.trim() } : {}),
                },
                use: {
                    coding: [
                        {
                            system: 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                            code: d.use_code || 'DD',
                            display: d.use_display || role?.display || 'Discharge diagnosis',
                        },
                    ],
                },
                rank: Number(d.rank) > 0 ? Number(d.rank) : idx + 1,
            };
        });

    if (validDiagnosis.length > 0) {
        payload.diagnosis = validDiagnosis;
    }

    const bundleConditions =
        mode === 'create'
            ? form.diagnosis.filter((d) => d.condition_id.trim() === '' && d.icd_code.trim() !== '')
            : [];

    if (bundleConditions.length > 0) {
        const encRef = 'urn:uuid:{{encounter_uuid}}';
        const encDiagnosis = [...validDiagnosis];
        const conditionEntries = bundleConditions.map((d, idx) => {
            const condRef = `urn:uuid:{{condition_uuid_${idx + 1}}}`;
            const role = DIAGNOSIS_ROLES.find((r) => r.code === d.use_code);
            const finalDisplay = d.display.trim() || d.icd_code.trim();
            encDiagnosis.push({
                condition: {
                    reference: condRef,
                    display: finalDisplay,
                },
                use: {
                    coding: [
                        {
                            system: 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                            code: d.use_code || 'DD',
                            display: d.use_display || role?.display || 'Discharge diagnosis',
                        },
                    ],
                },
                rank: Number(d.rank) > 0 ? Number(d.rank) : encDiagnosis.length + 1,
            });
            return {
                fullUrl: condRef,
                resource: {
                    resourceType: 'Condition',
                    clinicalStatus: {
                        coding: [
                            {
                                system: 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                                code: 'active',
                                display: 'Active',
                            },
                        ],
                    },
                    category: [
                        {
                            coding: [
                                {
                                    system: 'http://terminology.hl7.org/CodeSystem/condition-category',
                                    code: 'encounter-diagnosis',
                                    display: 'Encounter Diagnosis',
                                },
                            ],
                        },
                    ],
                    code: {
                        coding: [
                            {
                                system: 'http://hl7.org/fhir/sid/icd-10',
                                code: d.icd_code.trim(),
                                display: finalDisplay,
                            },
                        ],
                    },
                    subject: {
                        reference: `Patient/${form.patient_id || '{patient_id}'}`,
                        display: form.patient_name,
                    },
                    encounter: {
                        reference: encRef,
                    },
                    onsetDateTime: startIso,
                    recordedDate: startIso,
                },
                request: {
                    method: 'POST',
                    url: 'Condition',
                },
            };
        });

        payload.diagnosis = encDiagnosis;

        return {
            resourceType: 'Bundle',
            type: 'transaction',
            entry: [
                {
                    fullUrl: encRef,
                    resource: payload,
                    request: {
                        method: 'POST',
                        url: 'Encounter',
                    },
                },
                ...conditionEntries,
            ],
        };
    }

    return payload;
}

function getMissingItems(row: KunjunganRow, defaultOrgId: string): string[] {
    const missing: string[] = [];
    if (!defaultOrgId) missing.push('Organization ID');
    if (!row.pasien?.idpatient) missing.push('Patient IHS');
    if (!row.units?.idlocation) missing.push('Location ID');
    if (!row.dokters?.idpractitioner) missing.push('Practitioner IHS');
    return missing;
}

export default function EncounterIndex({ kunjungans, filters, stats, defaultOrganizationId }: Props) {
    const [tanggalperiksa, setTanggalperiksa] = useState(filters.tanggalperiksa);
    const [search, setSearch] = useState(filters.search);
    const [filterSync, setFilterSync] = useState(filters.filterSync);
    const [copiedKey, setCopiedKey] = useState<string | null>(null);

    // Modal state
    const [modalOpen, setModalOpen] = useState(false);
    const [modalMode, setModalMode] = useState<ModalMode>('create');
    const [modalTab, setModalTab] = useState<ModalTab>('form');
    const [loadingPayload, setLoadingPayload] = useState(false);
    const [submitting, setSubmitting] = useState(false);
    const [isRemoteData, setIsRemoteData] = useState(false);
    const [modalError, setModalError] = useState<string | null>(null);
    const [form, setForm] = useState<EncounterForm | null>(null);
    const [activeNorm, setActiveNorm] = useState<string>('');
    const [activeAsesmen, setActiveAsesmen] = useState<AsesmenRajalRow | null>(null);
    const [fetchingPatientId, setFetchingPatientId] = useState(false);
    const [patientNotFound, setPatientNotFound] = useState(false);
    const [patientStatusMsg, setPatientStatusMsg] = useState<{ type: 'success' | 'warning' | 'error'; text: string } | null>(null);
    const [showCreatePatientModal, setShowCreatePatientModal] = useState(false);
    const [loadingCreatePatient, setLoadingCreatePatient] = useState(false);
    const [creatingPatient, setCreatingPatient] = useState(false);
    const [createPatientError, setCreatePatientError] = useState<string | null>(null);
    const [createPatientForm, setCreatePatientForm] = useState<CreatePatientPayload | null>(null);
    const [provinsiOpts, setProvinsiOpts] = useState<ComboboxOption[]>([]);
    const [kabupatenOpts, setKabupatenOpts] = useState<ComboboxOption[]>([]);
    const [kecamatanOpts, setKecamatanOpts] = useState<ComboboxOption[]>([]);
    const [kelurahanOpts, setKelurahanOpts] = useState<ComboboxOption[]>([]);
    const [loadingProvinsi, setLoadingProvinsi] = useState(false);
    const [loadingKabupaten, setLoadingKabupaten] = useState(false);
    const [loadingKecamatan, setLoadingKecamatan] = useState(false);
    const [loadingKelurahan, setLoadingKelurahan] = useState(false);
    const [quickVillageOpts, setQuickVillageOpts] = useState<
        Array<
            ComboboxOption & {
                district_code: string;
                district_name: string;
                city_code: string;
                city_name: string;
                province_code: string;
                province_name: string;
            }
        >
    >([]);
    const [loadingQuickVillage, setLoadingQuickVillage] = useState(false);
    const quickVillageTimerRef = useRef<number | null>(null);

    const handleQuickVillageSearch = useCallback((query: string) => {
        if (quickVillageTimerRef.current) {
            window.clearTimeout(quickVillageTimerRef.current);
        }
        const trimmed = query.trim();
        if (trimmed.length < 2) {
            setQuickVillageOpts([]);
            setLoadingQuickVillage(false);
            return;
        }
        setLoadingQuickVillage(true);
        quickVillageTimerRef.current = window.setTimeout(async () => {
            try {
                const params = new URLSearchParams({ level: 'kelurahan_search', q: trimmed });
                const res = await fetch(`/rilt/satusehat/pengaturan/wilayah?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });
                const json = await res.json();
                const items = Array.isArray(json.items) ? json.items : [];
                setQuickVillageOpts(
                    items.map(
                        (item: {
                            code: string;
                            name: string;
                            district_code: string;
                            district_name: string;
                            city_code: string;
                            city_name: string;
                            province_code: string;
                            province_name: string;
                        }) => ({
                            value: String(item.code),
                            label: String(item.name),
                            description: [item.district_name, item.city_name, item.province_name]
                                .filter(Boolean)
                                .join(' · '),
                            district_code: String(item.district_code || ''),
                            district_name: String(item.district_name || ''),
                            city_code: String(item.city_code || ''),
                            city_name: String(item.city_name || ''),
                            province_code: String(item.province_code || ''),
                            province_name: String(item.province_name || ''),
                        }),
                    ),
                );
            } catch {
                setQuickVillageOpts([]);
            } finally {
                setLoadingQuickVillage(false);
            }
        }, 250);
    }, []);

    const fetchWilayahOptions = useCallback(
        async (level: 'provinsi' | 'kabupaten' | 'kecamatan' | 'kelurahan', parentCode = ''): Promise<ComboboxOption[]> => {
            try {
                const params = new URLSearchParams({ level });
                if (parentCode) params.set('parent_code', parentCode);
                const res = await fetch(`/rilt/satusehat/pengaturan/wilayah?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });
                const json = await res.json();
                const items = Array.isArray(json.items) ? json.items : [];
                return items.map((item: { code: string; name: string }) => ({
                    value: String(item.code),
                    label: String(item.name),
                    description: String(item.code),
                }));
            } catch {
                return [];
            }
        },
        [],
    );

    useEffect(() => {
        if (!showCreatePatientModal) return;
        let active = true;
        setLoadingProvinsi(true);
        fetchWilayahOptions('provinsi').then((opts) => {
            if (active) {
                setProvinsiOpts(opts);
                setLoadingProvinsi(false);
            }
        });
        return () => {
            active = false;
        };
    }, [showCreatePatientModal, fetchWilayahOptions]);

    useEffect(() => {
        if (!showCreatePatientModal || !createPatientForm?.province_code) {
            setKabupatenOpts([]);
            return;
        }
        let active = true;
        setLoadingKabupaten(true);
        fetchWilayahOptions('kabupaten', createPatientForm.province_code).then((opts) => {
            if (active) {
                setKabupatenOpts(opts);
                setLoadingKabupaten(false);
            }
        });
        return () => {
            active = false;
        };
    }, [showCreatePatientModal, createPatientForm?.province_code, fetchWilayahOptions]);

    useEffect(() => {
        if (!showCreatePatientModal || !createPatientForm?.city_code) {
            setKecamatanOpts([]);
            return;
        }
        let active = true;
        setLoadingKecamatan(true);
        fetchWilayahOptions('kecamatan', createPatientForm.city_code).then((opts) => {
            if (active) {
                setKecamatanOpts(opts);
                setLoadingKecamatan(false);
            }
        });
        return () => {
            active = false;
        };
    }, [showCreatePatientModal, createPatientForm?.city_code, fetchWilayahOptions]);

    useEffect(() => {
        if (!showCreatePatientModal || !createPatientForm?.district_code) {
            setKelurahanOpts([]);
            return;
        }
        let active = true;
        setLoadingKelurahan(true);
        fetchWilayahOptions('kelurahan', createPatientForm.district_code).then((opts) => {
            if (active) {
                setKelurahanOpts(opts);
                setLoadingKelurahan(false);
            }
        });
        return () => {
            active = false;
        };
    }, [showCreatePatientModal, createPatientForm?.district_code, fetchWilayahOptions]);

    const submitFilter = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/satusehat/encounter',
            { tanggalperiksa, search, filterSync },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const resetFilter = () => {
        setSearch('');
        setFilterSync('');
        router.get(
            '/rilt/satusehat/encounter',
            { tanggalperiksa, search: '', filterSync: '' },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const copyText = useCallback(async (text: string, key: string) => {
        try {
            await navigator.clipboard.writeText(text);
            setCopiedKey(key);
            showRiltToast('success', 'Berhasil disalin ke clipboard.');
            window.setTimeout(() => setCopiedKey((prev) => (prev === key ? null : prev)), 1500);
        } catch {
            showRiltToast('error', 'Gagal menyalin teks.');
        }
    }, []);

    const makeDefaultForm = useCallback(
        (row: KunjunganRow): EncounterForm => {
            const cls = detectClass(row.units?.nama);
            const diagnosis: DiagnosisItem[] = [];
            let rank = 1;
            for (const diag of row.diagnosas ?? []) {
                const condId = (diag.id_condition ?? '').trim();
                const icdCode = (diag.kode_icd10 ?? '').trim();
                if (!condId && !icdCode) continue;
                diagnosis.push({
                    condition_id: condId,
                    icd_code: icdCode,
                    display: (diag.nama_icd10 || icdCode).trim(),
                    use_code: 'DD',
                    use_display: 'Discharge diagnosis',
                    rank: rank++,
                });
            }

            if (diagnosis.length === 0 && row.asesmenrajal) {
                const a = row.asesmenrajal;
                const icd1 = parseAsesmenIcd(a.icd1, a.idc1_text || a.diagnosa_dokter);
                if (icd1) {
                    diagnosis.push({
                        condition_id: '',
                        icd_code: icd1.code,
                        display: icd1.display,
                        use_code: 'DD',
                        use_display: 'Discharge diagnosis',
                        rank: rank++,
                    });
                }
                const icd2 = parseAsesmenIcd(a.icd2, a.icd2_text);
                if (icd2) {
                    diagnosis.push({
                        condition_id: '',
                        icd_code: icd2.code,
                        display: icd2.display,
                        use_code: 'CM',
                        use_display: 'Comorbidity diagnosis',
                        rank: rank++,
                    });
                }
            }

            return {
                kode: row.kode,
                id: row.idencounter ?? '',
                organization_id: defaultOrganizationId,
                encounter_id: row.kode,
                status: row.tgl_pulang ? 'finished' : 'arrived',
                class_code: cls.code,
                class_display: cls.display,
                patient_id: row.pasien?.idpatient ?? '',
                patient_name: row.pasien?.nama || row.nama,
                practitioner_id: row.dokters?.idpractitioner ?? '',
                practitioner_name: cleanDisplayText(row.dokters?.nama || row.dokters?.namadokter),
                location_id: row.units?.idlocation ?? '',
                location_name: row.units?.nama ?? '',
                start: toIsoJakarta(row.tgl_masuk),
                end: toIsoJakarta(row.tgl_pulang),
                diagnosis,
            };
        },
        [defaultOrganizationId],
    );

    const openCreateModal = useCallback(
        (row: KunjunganRow) => {
            setModalMode('create');
            setModalTab('form');
            setModalError(null);
            setIsRemoteData(false);
            setActiveNorm(row.norm);
            setActiveAsesmen(row.asesmenrajal ?? null);
            setPatientNotFound(false);
            setPatientStatusMsg(null);
            setForm(makeDefaultForm(row));
            setModalOpen(true);
        },
        [makeDefaultForm],
    );

    const openEditModal = useCallback(
        async (row: KunjunganRow) => {
            setModalMode('edit');
            setModalTab('form');
            setModalError(null);
            setIsRemoteData(false);
            setActiveNorm(row.norm);
            setActiveAsesmen(row.asesmenrajal ?? null);
            setPatientNotFound(false);
            setPatientStatusMsg(null);
            setForm(makeDefaultForm(row));
            setModalOpen(true);
            setLoadingPayload(true);

            try {
                const res = await fetch(
                    `/rilt/satusehat/encounter/edit-payload?kode=${encodeURIComponent(row.kode)}`,
                    {
                        headers: { Accept: 'application/json' },
                    },
                );
                const json = await res.json();
                if (res.ok && json.ok && json.data) {
                    const remoteData = json.data as Partial<EncounterForm>;
                    setForm((prev) => ({
                        ...(remoteData as EncounterForm),
                        diagnosis: Array.isArray(remoteData.diagnosis)
                            ? remoteData.diagnosis
                            : (prev?.diagnosis ?? []),
                    }));
                    setIsRemoteData(Boolean(json.is_remote));
                }
            } catch {
                // Fallback ke data lokal yang sudah diisi
            } finally {
                setLoadingPayload(false);
            }
        },
        [makeDefaultForm],
    );

    const closeModal = () => {
        if (submitting || fetchingPatientId) return;
        setModalOpen(false);
        setModalError(null);
        setPatientNotFound(false);
        setPatientStatusMsg(null);
    };

    const handleGetPatientId = async () => {
        if (!activeNorm) {
            showRiltToast('error', 'No RM pasien tidak tersedia.');
            return;
        }
        setFetchingPatientId(true);
        setPatientStatusMsg(null);
        setPatientNotFound(false);

        try {
            const res = await fetch('/rilt/satusehat/patient/sync', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify({ norm: activeNorm }),
            });
            const json = await res.json();

            if (res.ok && json.ok && json.idpatient) {
                setForm((prev) => (prev ? { ...prev, patient_id: String(json.idpatient) } : prev));
                setLocalPatientIds((prev) => ({ ...prev, [activeNorm]: String(json.idpatient) }));
                setPatientStatusMsg({
                    type: 'success',
                    text: json.message || `Patient ID berhasil didapatkan: ${json.idpatient}`,
                });
                showRiltToast('success', json.message || `Patient ID ditemukan: ${json.idpatient}`);
                refreshEncounterList();
            } else if (json.not_found || res.status === 404) {
                setPatientNotFound(true);
                setPatientStatusMsg({
                    type: 'warning',
                    text:
                        json.message ||
                        'Patient ID tidak ditemukan di server Satu Sehat. Silakan klik Create Patient ID.',
                });
                showRiltToast('warning', json.message || 'Pasien tidak ditemukan di Satu Sehat.');
            } else {
                const msg = json.message || 'Gagal mengambil Patient ID.';
                setPatientStatusMsg({ type: 'error', text: msg });
                showRiltToast('error', msg);
            }
        } catch (err) {
            const msg = err instanceof Error ? err.message : 'Terjadi kesalahan jaringan.';
            setPatientStatusMsg({ type: 'error', text: msg });
            showRiltToast('error', msg);
        } finally {
            setFetchingPatientId(false);
        }
    };

    const handleOpenCreatePatient = async () => {
        if (!activeNorm) return;
        setCreatePatientError(null);
        setShowCreatePatientModal(true);
        setLoadingCreatePatient(true);

        try {
            const res = await fetch(
                `/rilt/satusehat/patient/create-payload?norm=${encodeURIComponent(activeNorm)}`,
                { headers: { Accept: 'application/json' } },
            );
            const json = await res.json();
            if (res.ok && json.ok && json.data) {
                setCreatePatientForm(json.data as CreatePatientPayload);
            } else {
                setCreatePatientError(json.message || 'Gagal memuat data pasien untuk registrasi.');
            }
        } catch (err) {
            setCreatePatientError(err instanceof Error ? err.message : 'Gagal memuat data pasien.');
        } finally {
            setLoadingCreatePatient(false);
        }
    };

    const handleSubmitCreatePatient = async (e: FormEvent) => {
        e.preventDefault();
        if (!createPatientForm) return;
        setCreatePatientError(null);
        setCreatingPatient(true);

        try {
            const res = await fetch('/rilt/satusehat/patient/create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify(createPatientForm),
            });
            const json = await res.json();
            if (res.ok && json.ok && json.idpatient) {
                setForm((prev) => (prev ? { ...prev, patient_id: String(json.idpatient) } : prev));
                setLocalPatientIds((prev) => ({ ...prev, [activeNorm]: String(json.idpatient) }));
                setPatientNotFound(false);
                setPatientStatusMsg({
                    type: 'success',
                    text: json.message || `Patient ID berhasil dibuat: ${json.idpatient}`,
                });
                showRiltToast('success', json.message || `Patient ID berhasil dibuat: ${json.idpatient}`);
                setShowCreatePatientModal(false);
                refreshEncounterList();
            } else {
                const msg =
                    json.message ||
                    (json.errors
                        ? Object.values(json.errors).flat().join(' ')
                        : 'Gagal membuat Patient ID di Satu Sehat.');
                setCreatePatientError(msg);
                showRiltToast('error', msg);
            }
        } catch (err) {
            const msg = err instanceof Error ? err.message : 'Terjadi kesalahan jaringan.';
            setCreatePatientError(msg);
            showRiltToast('error', msg);
        } finally {
            setCreatingPatient(false);
        }
    };

    const updateField = <K extends keyof EncounterForm>(key: K, value: EncounterForm[K]) => {
        setForm((prev) => (prev ? { ...prev, [key]: value } : prev));
    };

    const addDiagnosisRow = () => {
        setForm((prev) => {
            if (!prev) return prev;
            return {
                ...prev,
                diagnosis: [
                    ...prev.diagnosis,
                    {
                        condition_id: '',
                        icd_code: '',
                        display: '',
                        use_code: 'DD',
                        use_display: 'Discharge diagnosis',
                        rank: prev.diagnosis.length + 1,
                    },
                ],
            };
        });
    };

    const updateDiagnosisRow = (index: number, patch: Partial<DiagnosisItem>) => {
        setForm((prev) => {
            if (!prev) return prev;
            const next = prev.diagnosis.map((item, i) => (i === index ? { ...item, ...patch } : item));
            return { ...prev, diagnosis: next };
        });
    };

    const removeDiagnosisRow = (index: number) => {
        setForm((prev) => {
            if (!prev) return prev;
            const next = prev.diagnosis
                .filter((_, i) => i !== index)
                .map((item, i) => ({ ...item, rank: i + 1 }));
            return { ...prev, diagnosis: next };
        });
    };

    const checklist = useMemo(() => {
        if (!form) return [];
        const hasDiagnosis = form.diagnosis.some(
            (d) =>
                d.condition_id.trim() !== '' ||
                (modalMode === 'create' && d.icd_code.trim() !== ''),
        );
        const items = [
            { label: 'Organization ID', ok: Boolean(form.organization_id.trim()) },
            { label: 'Patient IHS', ok: Boolean(form.patient_id.trim()) },
            { label: 'Practitioner IHS', ok: Boolean(form.practitioner_id.trim()) },
            { label: 'Location ID', ok: Boolean(form.location_id.trim()) },
            { label: 'Identifier (Kode)', ok: Boolean(form.encounter_id.trim()) },
            { label: 'Period Start', ok: Boolean(form.start.trim()) },
        ];
        if (modalMode === 'edit' || form.status === 'finished') {
            items.push({ label: 'Diagnosis (ICD-10 / Condition)', ok: hasDiagnosis });
        }
        return items;
    }, [form, modalMode]);

    const bundleConditionCount = useMemo(() => {
        if (!form || modalMode !== 'create') return 0;
        return form.diagnosis.filter((d) => d.condition_id.trim() === '' && d.icd_code.trim() !== '').length;
    }, [form, modalMode]);

    const allChecklistOk = checklist.length > 0 && checklist.every((c) => c.ok);

    const [localEncounterIds, setLocalEncounterIds] = useState<Record<string, string>>({});
    const [localPatientIds, setLocalPatientIds] = useState<Record<string, string>>({});

    const refreshEncounterList = useCallback(() => {
        router.get(
            window.location.href,
            {},
            {
                only: ['kunjungans', 'stats'],
                preserveScroll: true,
                preserveState: true,
                replace: true,
            },
        );
    }, []);

    const fhirPreviewJson = useMemo(() => {
        if (!form) return '';
        return JSON.stringify(buildFhirEncounterPayload(form, modalMode), null, 2);
    }, [form, modalMode]);

    const handleSubmitModal = async (e: FormEvent) => {
        e.preventDefault();
        if (!form) return;

        if (!allChecklistOk) {
            const missingLabels = checklist.filter((c) => !c.ok).map((c) => c.label).join(', ');
            const msg = `Data Encounter belum lengkap: ${missingLabels}.`;
            setModalError(msg);
            showRiltToast('warning', msg);
            return;
        }

        setModalError(null);
        setSubmitting(true);

        const endpoint =
            modalMode === 'edit' ? '/rilt/satusehat/encounter/update' : '/rilt/satusehat/encounter/send';

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify({
                    ...form,
                    start: toIsoJakarta(form.start),
                    end: toIsoJakarta(form.end),
                }),
            });

            const json = await res.json();
            if (res.ok && json.ok) {
                if (json.idencounter) {
                    setLocalEncounterIds((prev) => ({ ...prev, [form.kode]: String(json.idencounter) }));
                }
                showRiltToast('success', json.message || 'Berhasil disimpan ke Satu Sehat.');
                setModalOpen(false);
                refreshEncounterList();
            } else {
                const msg =
                    json.message ||
                    (json.errors ? Object.values(json.errors).flat().join(' ') : 'Gagal memproses Encounter.');
                setModalError(msg);
                showRiltToast('error', msg);
            }
        } catch (err) {
            const msg = err instanceof Error ? err.message : 'Terjadi kesalahan jaringan.';
            setModalError(msg);
            showRiltToast('error', msg);
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <AppLayout
            title="Satu Sehat - Encounter"
            subtitle="Preview kelengkapan data, kirim baru (POST), dan edit (PUT) Encounter kunjungan pasien sesuai FHIR R4"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Encounter' }]}
        >
            <Head title="Satu Sehat - Encounter" />

            {/* Summary KPI Cards */}
            <div className="mb-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
                <div className="rounded-xl border border-slate-200 bg-white p-3.5 shadow-2xs dark:border-slate-700 dark:bg-slate-900">
                    <div className="text-[11px] font-medium text-slate-500 dark:text-slate-400">Total Kunjungan</div>
                    <div className="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{stats.total}</div>
                    <div className="mt-0.5 text-[10px] text-slate-400">Pada tanggal terpilih</div>
                </div>
                <div className="rounded-xl border border-teal-200 bg-teal-50/60 p-3.5 shadow-2xs dark:border-teal-900/60 dark:bg-teal-950/30">
                    <div className="text-[11px] font-medium text-teal-700 dark:text-teal-300">Siap Dikirim</div>
                    <div className="mt-1 text-2xl font-bold text-teal-800 dark:text-teal-200">{stats.ready}</div>
                    <div className="mt-0.5 text-[10px] text-teal-600/80 dark:text-teal-400/80">Semua ID FHIR lengkap</div>
                </div>
                <div className="rounded-xl border border-amber-200 bg-amber-50/60 p-3.5 shadow-2xs dark:border-amber-900/60 dark:bg-amber-950/30">
                    <div className="text-[11px] font-medium text-amber-700 dark:text-amber-300">Belum Terkirim</div>
                    <div className="mt-1 text-2xl font-bold text-amber-800 dark:text-amber-200">{stats.unsynced}</div>
                    <div className="mt-0.5 text-[10px] text-amber-600/80 dark:text-amber-400/80">Belum memiliki Encounter ID</div>
                </div>
                <div className="rounded-xl border border-emerald-200 bg-emerald-50/60 p-3.5 shadow-2xs dark:border-emerald-900/60 dark:bg-emerald-950/30">
                    <div className="text-[11px] font-medium text-emerald-700 dark:text-emerald-300">Sudah Terkirim</div>
                    <div className="mt-1 text-2xl font-bold text-emerald-800 dark:text-emerald-200">{stats.synced}</div>
                    <div className="mt-0.5 text-[10px] text-emerald-600/80 dark:text-emerald-400/80">Terhubung ke Satu Sehat</div>
                </div>
            </div>

            {!defaultOrganizationId && (
                <div className="mb-4 flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200">
                    <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                    <div>
                        <span className="font-semibold">Organization ID Satu Sehat belum dikonfigurasi.</span> Silakan atur terlebih dahulu di menu Pengaturan Satu Sehat sebelum mengirim Encounter.
                    </div>
                </div>
            )}

            <PageCard
                title="Daftar Encounter Kunjungan"
                subtitle={`${kunjungans.total} kunjungan ditemukan`}
                actions={
                    defaultOrganizationId ? (
                        <Badge variant="info">
                            Org: <span className="ml-1 font-mono">{defaultOrganizationId}</span>
                        </Badge>
                    ) : undefined
                }
            >
                <form
                    onSubmit={submitFilter}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-4"
                >
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="tanggalperiksa">Tanggal Kunjungan</label>
                        <DateInput
                            id="tanggalperiksa"
                            name="tanggalperiksa"
                            className="mt-1 font-normal"
                            value={tanggalperiksa}
                            onChange={setTanggalperiksa}
                            clearable={false}
                            placeholder="Pilih tanggal kunjungan"
                        />
                    </div>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Cari Kunjungan
                        <input
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={search}
                            placeholder="Kode, No RM, Nama, Encounter..."
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Status Sync
                        <select
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={filterSync}
                            onChange={(e) => setFilterSync(e.target.value)}
                        >
                            <option value="">Semua Status</option>
                            <option value="synced">Sudah Terkirim</option>
                            <option value="unsynced">Belum Terkirim</option>
                        </select>
                    </label>
                    <div className="flex items-end gap-2">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            <SearchIcon className="h-3.5 w-3.5" />
                            Filter
                        </button>
                        {(search || filterSync) && (
                            <button type="button" onClick={resetFilter} className={riltButtonSecondaryClass}>
                                Reset
                            </button>
                        )}
                    </div>
                </form>

                {/* Legend info data yang dikirim */}
                <div className="mb-3 flex flex-wrap items-center gap-x-4 gap-y-1 rounded-lg border border-slate-200/80 bg-slate-50/70 px-3 py-2 text-[11px] text-slate-600 dark:border-slate-700/80 dark:bg-slate-800/30 dark:text-slate-300">
                    <span className="font-semibold text-slate-700 dark:text-slate-200">Elemen wajib FHIR Encounter:</span>
                    <span>• Identifier (Kode Kunjungan)</span>
                    <span>• Subject (Patient IHS)</span>
                    <span>• Participant (Practitioner IHS)</span>
                    <span>• Location (Location ID)</span>
                    <span>• ServiceProvider (Organization ID)</span>
                    <span>• Period Start (+07:00)</span>
                </div>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[960px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Kunjungan / Waktu
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Subject (Pasien)
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Location (Unit)
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Participant (Dokter)
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                    Status / Encounter ID
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2.5 text-center font-semibold dark:border-slate-700">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                            {kunjungans.data.map((rawRow) => {
                                const effectiveEncounterId = localEncounterIds[rawRow.kode] || rawRow.idencounter;
                                const effectivePatientId = localPatientIds[rawRow.norm] || rawRow.pasien?.idpatient || null;
                                const k: KunjunganRow = {
                                    ...rawRow,
                                    idencounter: effectiveEncounterId,
                                    pasien: rawRow.pasien
                                        ? { ...rawRow.pasien, idpatient: effectivePatientId }
                                        : effectivePatientId
                                          ? { idpatient: effectivePatientId }
                                          : undefined,
                                };
                                const cls = detectClass(k.units?.nama);
                                const missing = getMissingItems(k, defaultOrganizationId);
                                const isSynced = Boolean(k.idencounter);
                                const isReady = missing.length === 0;

                                return (
                                    <tr key={k.kode} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="px-3 py-2.5 align-top">
                                            <div className="flex items-center gap-1.5">
                                                <span className="font-mono font-semibold text-slate-900 dark:text-white">
                                                    {k.kode}
                                                </span>
                                                <Badge variant={cls.code === 'EMER' ? 'danger' : 'info'}>
                                                    {cls.code}
                                                </Badge>
                                            </div>
                                            <div className="mt-0.5 text-[11px] text-slate-500">
                                                {formatTanggalWaktuIndonesia(k.tgl_masuk)}
                                            </div>
                                        </td>

                                        <td className="px-3 py-2.5 align-top">
                                            <div className="font-semibold text-slate-800 dark:text-slate-100">
                                                {k.pasien?.nama || k.nama}
                                            </div>
                                            <div className="mt-0.5 flex flex-wrap items-center gap-1.5 text-[10px]">
                                                <span className="font-mono text-slate-500">RM: {k.norm}</span>
                                                {k.pasien?.idpatient ? (
                                                    <span className="inline-flex items-center gap-1 rounded bg-emerald-50 px-1.5 py-0.5 font-mono text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">
                                                        <CheckCircle2Icon className="h-3 w-3" />
                                                        {k.pasien.idpatient}
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center gap-1 rounded bg-rose-50 px-1.5 py-0.5 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300">
                                                        <XCircleIcon className="h-3 w-3" />
                                                        Belum ada IHS
                                                    </span>
                                                )}
                                            </div>
                                        </td>

                                        <td className="px-3 py-2.5 align-top">
                                            <div className="font-medium text-slate-800 dark:text-slate-100">
                                                {k.units?.nama ?? '-'}
                                            </div>
                                            <div className="mt-0.5 text-[10px]">
                                                {k.units?.idlocation ? (
                                                    <span className="inline-flex items-center gap-1 rounded bg-emerald-50 px-1.5 py-0.5 font-mono text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">
                                                        <CheckCircle2Icon className="h-3 w-3" />
                                                        {k.units.idlocation.slice(0, 13)}…
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center gap-1 rounded bg-rose-50 px-1.5 py-0.5 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300">
                                                        <XCircleIcon className="h-3 w-3" />
                                                        Location ID kosong
                                                    </span>
                                                )}
                                            </div>
                                        </td>

                                        <td className="px-3 py-2.5 align-top">
                                            <div className="font-medium text-slate-800 dark:text-slate-100">
                                                {cleanDisplayText(k.dokters?.nama || k.dokters?.namadokter) || '-'}
                                            </div>
                                            <div className="mt-0.5 text-[10px]">
                                                {k.dokters?.idpractitioner ? (
                                                    <span className="inline-flex items-center gap-1 rounded bg-emerald-50 px-1.5 py-0.5 font-mono text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">
                                                        <CheckCircle2Icon className="h-3 w-3" />
                                                        {k.dokters.idpractitioner}
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center gap-1 rounded bg-rose-50 px-1.5 py-0.5 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300">
                                                        <XCircleIcon className="h-3 w-3" />
                                                        Practitioner IHS kosong
                                                    </span>
                                                )}
                                            </div>
                                        </td>

                                        <td className="px-3 py-2.5 align-top">
                                            {isSynced && k.idencounter ? (
                                                <div>
                                                    <Badge variant="success">Terkirim</Badge>
                                                    <div className="mt-1 flex items-center gap-1">
                                                        <span
                                                            className="font-mono text-[10px] text-teal-700 dark:text-teal-400"
                                                            title={k.idencounter}
                                                        >
                                                            {k.idencounter.length > 18
                                                                ? `${k.idencounter.slice(0, 18)}…`
                                                                : k.idencounter}
                                                        </span>
                                                        <button
                                                            type="button"
                                                            onClick={() => copyText(k.idencounter!, k.kode)}
                                                            className="rounded p-0.5 text-slate-400 hover:bg-slate-200 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                                                            title="Salin Encounter ID"
                                                        >
                                                            {copiedKey === k.kode ? (
                                                                <CheckIcon className="h-3 w-3 text-emerald-600" />
                                                            ) : (
                                                                <CopyIcon className="h-3 w-3" />
                                                            )}
                                                        </button>
                                                    </div>
                                                </div>
                                            ) : isReady ? (
                                                <div>
                                                    <Badge variant="info">Siap Dikirim</Badge>
                                                    <div className="mt-0.5 text-[10px] text-slate-500">
                                                        Data lengkap untuk POST
                                                    </div>
                                                </div>
                                            ) : (
                                                <div>
                                                    <Badge variant="warning">Belum Lengkap</Badge>
                                                    <div className="mt-0.5 text-[10px] text-rose-600 dark:text-rose-400">
                                                        Kurang: {missing.join(', ')}
                                                    </div>
                                                </div>
                                            )}
                                        </td>

                                        <td className="whitespace-nowrap px-3 py-2.5 text-center align-top">
                                            <div className="flex flex-wrap items-center justify-center gap-1.5">
                                                {isSynced && k.idencounter ? (
                                                    <>
                                                        <button
                                                            type="button"
                                                            onClick={() => openEditModal(k)}
                                                            className={riltButtonPrimaryClass}
                                                            title="Edit & update Encounter di Satu Sehat (PUT)"
                                                        >
                                                            <PencilIcon className="h-3.5 w-3.5" />
                                                            Edit
                                                        </button>
                                                        <Link
                                                            href={`/rilt/satusehat/encounter/${encodeURIComponent(k.idencounter)}`}
                                                            className={riltButtonSecondaryClass}
                                                            title="Lihat detail & riwayat log"
                                                        >
                                                            <EyeIcon className="h-3.5 w-3.5" />
                                                            Detail
                                                        </Link>
                                                    </>
                                                ) : (
                                                    <button
                                                        type="button"
                                                        onClick={() => openCreateModal(k)}
                                                        className={
                                                            isReady
                                                                ? riltButtonPrimaryClass
                                                                : riltButtonSecondaryClass
                                                        }
                                                        title="Preview data & kirim Encounter ke Satu Sehat (POST)"
                                                    >
                                                        <EyeIcon className="h-3.5 w-3.5" />
                                                        {isReady ? 'Preview & Kirim' : 'Lihat Data'}
                                                    </button>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                );
                            })}
                        </tbody>
                    </table>

                    {kunjungans.data.length === 0 && (
                        <div className="p-6">
                            <EmptyState
                                icon={<SearchXIcon className="h-6 w-6" />}
                                title="Tidak ada data kunjungan"
                                description="Tidak ditemukan kunjungan pasien pada tanggal dan filter yang dipilih."
                            />
                        </div>
                    )}
                </div>

                <div className="mt-3">
                    <Pagination
                        links={kunjungans.links}
                        from={kunjungans.from}
                        to={kunjungans.to}
                        total={kunjungans.total}
                    />
                </div>
            </PageCard>

            {/* Modal Preview, Kirim & Edit Encounter */}
            <Modal
                open={modalOpen && Boolean(form)}
                onClose={closeModal}
                size="2xl"
                title={
                    modalMode === 'edit'
                        ? `Edit Encounter (${form?.kode ?? ''})`
                        : `Preview & Kirim Encounter (${form?.kode ?? ''})`
                }
                subtitle={
                    modalMode === 'edit'
                        ? `PUT /Encounter/${form?.id ?? ''}${isRemoteData ? ' · Data dimuat dari Satu Sehat' : ' · Data fallback dari SIMRS'}`
                        : bundleConditionCount > 0
                          ? `POST {{base_url}} · Bundle Transaction (Encounter + ${bundleConditionCount} Condition)`
                          : 'POST /Encounter · Periksa dan sesuaikan data sebelum dikirim ke Satu Sehat'
                }
                footer={
                    <>
                        <button
                            type="button"
                            onClick={closeModal}
                            disabled={submitting}
                            className={riltButtonSecondaryClass}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            form="encounter-modal-form"
                            disabled={submitting || loadingPayload || !allChecklistOk}
                            className={riltButtonPrimaryClass}
                            title={!allChecklistOk ? 'Lengkapi seluruh checklist data wajib terlebih dahulu' : undefined}
                        >
                            {submitting
                                ? 'Memproses...'
                                : modalMode === 'edit'
                                  ? 'Simpan Perubahan (PUT)'
                                  : bundleConditionCount > 0
                                    ? `Kirim Bundle (${1 + bundleConditionCount} Resource)`
                                    : 'Kirim Encounter (POST)'}
                        </button>
                    </>
                }
            >
                {form && (
                    <form id="encounter-modal-form" onSubmit={handleSubmitModal} className="space-y-4">
                        {loadingPayload && (
                            <div className="rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs text-sky-700 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-300">
                                Mengambil data Encounter terbaru dari server Satu Sehat...
                            </div>
                        )}

                        {modalError && (
                            <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300">
                                <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                                <span>{modalError}</span>
                            </div>
                        )}

                        {/* Checklist Kelengkapan */}
                        <div
                            className={`rounded-lg border p-3 ${
                                allChecklistOk
                                    ? 'border-emerald-200 bg-emerald-50/70 dark:border-emerald-900/60 dark:bg-emerald-950/30'
                                    : 'border-amber-200 bg-amber-50/70 dark:border-amber-900/60 dark:bg-amber-950/30'
                            }`}
                        >
                            <div className="mb-2 text-[11px] font-semibold text-slate-700 dark:text-slate-200">
                                Checklist Kelengkapan Data Wajib Encounter
                            </div>
                            <div className="flex flex-wrap gap-2">
                                {checklist.map((item) => (
                                    <span
                                        key={item.label}
                                        className={`inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-medium ${
                                            item.ok
                                                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200'
                                                : 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200'
                                        }`}
                                    >
                                        {item.ok ? (
                                            <CheckCircle2Icon className="h-3 w-3" />
                                        ) : (
                                            <XCircleIcon className="h-3 w-3" />
                                        )}
                                        {item.label}
                                    </span>
                                ))}
                            </div>
                        </div>

                        {/* Tabs */}
                        <div className="flex gap-1 border-b border-slate-200 dark:border-slate-700">
                            <button
                                type="button"
                                onClick={() => setModalTab('form')}
                                className={`cursor-pointer border-b-2 px-3 py-1.5 text-xs font-semibold transition ${
                                    modalTab === 'form'
                                        ? 'border-brand text-brand'
                                        : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200'
                                }`}
                            >
                                Form Data Encounter
                            </button>
                            <button
                                type="button"
                                onClick={() => setModalTab('json')}
                                className={`cursor-pointer border-b-2 px-3 py-1.5 text-xs font-semibold transition ${
                                    modalTab === 'json'
                                        ? 'border-brand text-brand'
                                        : 'border-transparent text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200'
                                }`}
                            >
                                Preview JSON FHIR
                            </button>
                        </div>

                        {modalTab === 'form' ? (
                            <div className="space-y-3">
                                <div className="grid gap-3 sm:grid-cols-2">
                                    <FormField label="Status Encounter" required>
                                        <select
                                            className={riltInputClass}
                                            value={form.status}
                                            onChange={(e) => updateField('status', e.target.value)}
                                        >
                                            {ENCOUNTER_STATUSES.map((st) => (
                                                <option key={st.value} value={st.value}>
                                                    {st.label}
                                                </option>
                                            ))}
                                        </select>
                                    </FormField>

                                    <FormField label="Class Encounter" required>
                                        <select
                                            className={riltInputClass}
                                            value={form.class_code}
                                            onChange={(e) => {
                                                const code = e.target.value as 'AMB' | 'EMER' | 'IMP';
                                                const found = ENCOUNTER_CLASSES.find((c) => c.code === code);
                                                setForm((prev) =>
                                                    prev
                                                        ? {
                                                              ...prev,
                                                              class_code: code,
                                                              class_display: found?.display ?? 'ambulatory',
                                                          }
                                                        : prev,
                                                );
                                            }}
                                        >
                                            {ENCOUNTER_CLASSES.map((c) => (
                                                <option key={c.code} value={c.code}>
                                                    {c.label}
                                                </option>
                                            ))}
                                        </select>
                                    </FormField>
                                </div>

                                <div className="grid gap-3 sm:grid-cols-2">
                                    <FormField label="Identifier (Kode Kunjungan)" required>
                                        <input
                                            className={`${riltInputClass} font-mono`}
                                            value={form.encounter_id}
                                            onChange={(e) => updateField('encounter_id', e.target.value)}
                                            required
                                        />
                                    </FormField>

                                    <FormField label="Service Provider (Organization ID)" required>
                                        <input
                                            className={`${riltInputClass} font-mono`}
                                            value={form.organization_id}
                                            onChange={(e) => updateField('organization_id', e.target.value)}
                                            placeholder="UUID / ID Organisasi Satu Sehat"
                                            required
                                        />
                                    </FormField>
                                </div>

                                <div className="space-y-2.5 rounded-lg border border-slate-200 bg-slate-50/50 p-3 dark:border-slate-700 dark:bg-slate-800/30">
                                    <div className="grid gap-3 sm:grid-cols-2">
                                        <FormField label="Subject — Patient IHS" required>
                                            <div className="flex items-center gap-1.5">
                                                <input
                                                    className={`${riltInputClass} min-w-0 flex-1 font-mono`}
                                                    value={form.patient_id}
                                                    onChange={(e) => updateField('patient_id', e.target.value)}
                                                    placeholder="Contoh: P02280547535"
                                                    required
                                                />
                                                <button
                                                    type="button"
                                                    onClick={handleGetPatientId}
                                                    disabled={fetchingPatientId || !activeNorm}
                                                    className={`${riltButtonSecondaryClass} shrink-0 whitespace-nowrap`}
                                                >
                                                    <SearchIcon className="h-3.5 w-3.5" />
                                                    {fetchingPatientId ? 'Mencari...' : 'Get Patient ID'}
                                                </button>
                                            </div>
                                        </FormField>
                                        <FormField label="Subject — Nama Pasien" required>
                                            <input
                                                className={riltInputClass}
                                                value={form.patient_name}
                                                onChange={(e) => updateField('patient_name', e.target.value)}
                                                required
                                            />
                                        </FormField>
                                    </div>

                                    {patientStatusMsg && (
                                        <div
                                            className={`flex flex-wrap items-center justify-between gap-2 rounded-md border px-2.5 py-1.5 text-[11px] ${
                                                patientStatusMsg.type === 'success'
                                                    ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                                                    : patientStatusMsg.type === 'warning'
                                                      ? 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200'
                                                      : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200'
                                            }`}
                                        >
                                            <div className="flex items-start gap-2">
                                                {patientStatusMsg.type === 'success' ? (
                                                    <CheckCircle2Icon className="mt-0.5 h-3.5 w-3.5 shrink-0" />
                                                ) : (
                                                    <AlertTriangleIcon className="mt-0.5 h-3.5 w-3.5 shrink-0" />
                                                )}
                                                <span>{patientStatusMsg.text}</span>
                                            </div>
                                            {patientNotFound && (
                                                <button
                                                    type="button"
                                                    onClick={handleOpenCreatePatient}
                                                    disabled={!activeNorm}
                                                    className={`${riltButtonPrimaryClass} shrink-0`}
                                                >
                                                    <UserPlusIcon className="h-3.5 w-3.5" />
                                                    Create Patient ID
                                                </button>
                                            )}
                                        </div>
                                    )}
                                </div>

                                <div className="grid gap-3 rounded-lg border border-slate-200 bg-slate-50/50 p-3 dark:border-slate-700 dark:bg-slate-800/30 sm:grid-cols-2">
                                    <FormField label="Participant — Practitioner IHS" required>
                                        <input
                                            className={`${riltInputClass} font-mono`}
                                            value={form.practitioner_id}
                                            onChange={(e) => updateField('practitioner_id', e.target.value)}
                                            placeholder="Contoh: N10000001"
                                            required
                                        />
                                    </FormField>
                                    <FormField label="Participant — Nama Dokter" required>
                                        <input
                                            className={riltInputClass}
                                            value={form.practitioner_name}
                                            onChange={(e) => updateField('practitioner_name', e.target.value)}
                                            required
                                        />
                                    </FormField>
                                </div>

                                <div className="grid gap-3 rounded-lg border border-slate-200 bg-slate-50/50 p-3 dark:border-slate-700 dark:bg-slate-800/30 sm:grid-cols-2">
                                    <FormField label="Location — Location ID" required>
                                        <input
                                            className={`${riltInputClass} font-mono`}
                                            value={form.location_id}
                                            onChange={(e) => updateField('location_id', e.target.value)}
                                            placeholder="UUID Location Satu Sehat"
                                            required
                                        />
                                    </FormField>
                                    <FormField label="Location — Nama Lokasi / Poli" required>
                                        <input
                                            className={riltInputClass}
                                            value={form.location_name}
                                            onChange={(e) => updateField('location_name', e.target.value)}
                                            required
                                        />
                                    </FormField>
                                </div>

                                <div className="grid gap-3 sm:grid-cols-2">
                                    <FormField
                                        label="Period Start (ISO-8601 +07:00)"
                                        hint="Contoh: 2026-12-21T08:00:00+07:00"
                                        required
                                    >
                                        <input
                                            className={`${riltInputClass} font-mono`}
                                            value={form.start}
                                            onChange={(e) => updateField('start', e.target.value)}
                                            required
                                        />
                                    </FormField>
                                    <FormField
                                        label="Period End (Opsional)"
                                        hint="Wajib/disarankan saat status in-progress / finished"
                                    >
                                        <input
                                            className={`${riltInputClass} font-mono`}
                                            value={form.end}
                                            onChange={(e) => updateField('end', e.target.value)}
                                            placeholder="2026-12-21T09:00:00+07:00"
                                        />
                                    </FormField>
                                </div>

                                {/* Encounter.diagnosis (RuleNumber: 10457) */}
                                <div className="space-y-2 rounded-lg border border-slate-200 bg-slate-50/50 p-3 dark:border-slate-700 dark:bg-slate-800/30">
                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                                Diagnosis (<code>Encounter.diagnosis</code>)
                                                {(modalMode === 'edit' || form.status === 'finished') && (
                                                    <span className="ml-1.5 rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-medium text-amber-800 dark:bg-amber-900/50 dark:text-amber-200">
                                                        Wajib saat update/finished (Rule 10457)
                                                    </span>
                                                )}
                                            </div>
                                            <div className="text-[10px] text-slate-500">
                                                Referensi ke resource Condition Satu Sehat (otomatis terisi bila diagnosa sudah memiliki Condition ID).
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            onClick={addDiagnosisRow}
                                            className={riltButtonSecondaryClass}
                                        >
                                            + Tambah Diagnosis
                                        </button>
                                    </div>

                                    {activeAsesmen &&
                                        (activeAsesmen.diagnosa_dokter ||
                                            activeAsesmen.diagnosa ||
                                            activeAsesmen.icd1 ||
                                            activeAsesmen.idc1_text ||
                                            activeAsesmen.icd2 ||
                                            activeAsesmen.icd2_text) && (
                                            <div className="rounded-md border border-sky-200 bg-sky-50/70 p-2.5 text-[11px] text-sky-900 dark:border-sky-900/60 dark:bg-sky-950/30 dark:text-sky-100">
                                                <div className="mb-1.5 font-semibold text-sky-800 dark:text-sky-200">
                                                    Hasil Asesmen Medis
                                                </div>
                                                <div className="space-y-1">
                                                    {(activeAsesmen.diagnosa_dokter || activeAsesmen.diagnosa) && (
                                                        <div>
                                                            <span className="font-medium text-sky-700 dark:text-sky-300">
                                                                Diagnosa Dokter:{' '}
                                                            </span>
                                                            {activeAsesmen.diagnosa_dokter || activeAsesmen.diagnosa}
                                                        </div>
                                                    )}
                                                    {parseAsesmenIcd(activeAsesmen.icd1, activeAsesmen.idc1_text) && (() => {
                                                        const icd1 = parseAsesmenIcd(activeAsesmen.icd1, activeAsesmen.idc1_text)!;
                                                        return (
                                                            <div className="flex flex-wrap items-center justify-between gap-2">
                                                                <div>
                                                                    <span className="font-medium text-sky-700 dark:text-sky-300">
                                                                        ICD-10 Utama:{' '}
                                                                    </span>
                                                                    {icd1.code && (
                                                                        <span className="mr-1 rounded bg-sky-100 px-1 py-0.5 font-mono text-[10px] font-semibold text-sky-800 dark:bg-sky-900/60 dark:text-sky-200">
                                                                            {icd1.code}
                                                                        </span>
                                                                    )}
                                                                    <span>{icd1.display}</span>
                                                                </div>
                                                                <button
                                                                    type="button"
                                                                    onClick={() =>
                                                                        setForm((prev) =>
                                                                            prev
                                                                                ? {
                                                                                      ...prev,
                                                                                      diagnosis: [
                                                                                          ...prev.diagnosis,
                                                                                          {
                                                                                              condition_id: '',
                                                                                              icd_code: icd1.code,
                                                                                              display: icd1.display,
                                                                                              use_code: 'DD',
                                                                                              use_display:
                                                                                                  'Discharge diagnosis',
                                                                                              rank:
                                                                                                  prev.diagnosis.length +
                                                                                                  1,
                                                                                          },
                                                                                      ],
                                                                                  }
                                                                                : prev,
                                                                        )
                                                                    }
                                                                    className="cursor-pointer rounded border border-sky-300 bg-white px-2 py-0.5 text-[10px] font-semibold text-sky-700 hover:bg-sky-100 dark:border-sky-800 dark:bg-slate-900 dark:text-sky-300 dark:hover:bg-sky-900/40"
                                                                >
                                                                    + Gunakan
                                                                </button>
                                                            </div>
                                                        );
                                                    })()}
                                                    {parseAsesmenIcd(activeAsesmen.icd2, activeAsesmen.icd2_text) && (() => {
                                                        const icd2 = parseAsesmenIcd(activeAsesmen.icd2, activeAsesmen.icd2_text)!;
                                                        return (
                                                            <div className="flex flex-wrap items-center justify-between gap-2">
                                                                <div>
                                                                    <span className="font-medium text-sky-700 dark:text-sky-300">
                                                                        ICD-10 Sekunder:{' '}
                                                                    </span>
                                                                    {icd2.code && (
                                                                        <span className="mr-1 rounded bg-sky-100 px-1 py-0.5 font-mono text-[10px] font-semibold text-sky-800 dark:bg-sky-900/60 dark:text-sky-200">
                                                                            {icd2.code}
                                                                        </span>
                                                                    )}
                                                                    <span>{icd2.display}</span>
                                                                </div>
                                                                <button
                                                                    type="button"
                                                                    onClick={() =>
                                                                        setForm((prev) =>
                                                                            prev
                                                                                ? {
                                                                                      ...prev,
                                                                                      diagnosis: [
                                                                                          ...prev.diagnosis,
                                                                                          {
                                                                                              condition_id: '',
                                                                                              icd_code: icd2.code,
                                                                                              display: icd2.display,
                                                                                              use_code: 'CM',
                                                                                              use_display:
                                                                                                  'Comorbidity diagnosis',
                                                                                              rank:
                                                                                                  prev.diagnosis.length +
                                                                                                  1,
                                                                                          },
                                                                                      ],
                                                                                  }
                                                                                : prev,
                                                                        )
                                                                    }
                                                                    className="cursor-pointer rounded border border-sky-300 bg-white px-2 py-0.5 text-[10px] font-semibold text-sky-700 hover:bg-sky-100 dark:border-sky-800 dark:bg-slate-900 dark:text-sky-300 dark:hover:bg-sky-900/40"
                                                                >
                                                                    + Gunakan
                                                                </button>
                                                            </div>
                                                        );
                                                    })()}
                                                </div>
                                            </div>
                                        )}

                                    {form.diagnosis.length === 0 ? (
                                        <div className="rounded-md border border-dashed border-amber-300 bg-amber-50/60 px-3 py-2 text-[11px] text-amber-800 dark:border-amber-800 dark:bg-amber-950/30 dark:text-amber-200">
                                            Belum ada <code>Condition ID</code> pada kunjungan ini. Klik <strong>+ Tambah Diagnosis</strong> untuk mengisi manual, atau kirim resource <strong>Condition</strong> terlebih dahulu.
                                        </div>
                                    ) : (
                                        <div className="space-y-2">
                                            {form.diagnosis.map((diag, idx) => (
                                                <div
                                                    key={idx}
                                                    className="grid gap-2 rounded-md border border-slate-200 bg-white p-2.5 dark:border-slate-700 dark:bg-slate-900 sm:grid-cols-12"
                                                >
                                                    <div className="sm:col-span-2">
                                                        <label className="mb-0.5 block text-[10px] font-semibold text-slate-600 dark:text-slate-300">
                                                            ICD-10
                                                        </label>
                                                        <input
                                                            className={`${riltInputClass} font-mono`}
                                                            value={diag.icd_code}
                                                            onChange={(e) =>
                                                                updateDiagnosisRow(idx, {
                                                                    icd_code: e.target.value,
                                                                })
                                                            }
                                                            placeholder="A15.0"
                                                        />
                                                    </div>
                                                    <div className="sm:col-span-3">
                                                        <label className="mb-0.5 block text-[10px] font-semibold text-slate-600 dark:text-slate-300">
                                                            Nama / Display Diagnosa
                                                        </label>
                                                        <input
                                                            className={riltInputClass}
                                                            value={diag.display}
                                                            onChange={(e) =>
                                                                updateDiagnosisRow(idx, { display: e.target.value })
                                                            }
                                                            placeholder="Contoh: Tuberculosis of lung"
                                                        />
                                                    </div>
                                                    <div className="sm:col-span-3">
                                                        <label className="mb-0.5 block text-[10px] font-semibold text-slate-600 dark:text-slate-300">
                                                            Condition ID {modalMode === 'edit' ? '*' : '(Auto Bundle)'}
                                                        </label>
                                                        <input
                                                            className={`${riltInputClass} font-mono`}
                                                            value={diag.condition_id}
                                                            onChange={(e) =>
                                                                updateDiagnosisRow(idx, {
                                                                    condition_id: e.target.value,
                                                                })
                                                            }
                                                            placeholder={
                                                                modalMode === 'create'
                                                                    ? 'Otomatis saat kirim Bundle'
                                                                    : 'UUID Condition Satu Sehat'
                                                            }
                                                            required={modalMode === 'edit'}
                                                        />
                                                    </div>
                                                    <div className="sm:col-span-2">
                                                        <label className="mb-0.5 block text-[10px] font-semibold text-slate-600 dark:text-slate-300">
                                                            Role
                                                        </label>
                                                        <select
                                                            className={riltInputClass}
                                                            value={diag.use_code}
                                                            onChange={(e) => {
                                                                const code = e.target.value;
                                                                const found = DIAGNOSIS_ROLES.find(
                                                                    (r) => r.code === code,
                                                                );
                                                                updateDiagnosisRow(idx, {
                                                                    use_code: code,
                                                                    use_display:
                                                                        found?.display ?? 'Discharge diagnosis',
                                                                });
                                                            }}
                                                        >
                                                            {DIAGNOSIS_ROLES.map((r) => (
                                                                <option key={r.code} value={r.code}>
                                                                    {r.code}
                                                                </option>
                                                            ))}
                                                        </select>
                                                    </div>
                                                    <div className="flex items-end gap-1 sm:col-span-2">
                                                        <div className="flex-1">
                                                            <label className="mb-0.5 block text-[10px] font-semibold text-slate-600 dark:text-slate-300">
                                                                Rank
                                                            </label>
                                                            <input
                                                                type="number"
                                                                min={1}
                                                                className={riltInputClass}
                                                                value={diag.rank}
                                                                onChange={(e) =>
                                                                    updateDiagnosisRow(idx, {
                                                                        rank: Number(e.target.value) || 1,
                                                                    })
                                                                }
                                                            />
                                                        </div>
                                                        <button
                                                            type="button"
                                                            onClick={() => removeDiagnosisRow(idx)}
                                                            className="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400 dark:hover:bg-rose-950/40 sm:h-7 sm:w-7"
                                                            title="Hapus diagnosis"
                                                        >
                                                            <Trash2Icon className="h-3.5 w-3.5" />
                                                        </button>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    )}
                                </div>
                            </div>
                        ) : (
                            <div className="space-y-2">
                                <div className="flex items-center justify-between">
                                    <span className="text-[11px] font-medium text-slate-500">
                                        {modalMode === 'edit'
                                            ? `PUT {{base_url}}/Encounter/${form.id}`
                                            : bundleConditionCount > 0
                                              ? `POST {{base_url}} (Bundle: Encounter + ${bundleConditionCount} Condition)`
                                              : 'POST {{base_url}}/Encounter'}
                                    </span>
                                    <button
                                        type="button"
                                        onClick={() => copyText(fhirPreviewJson, 'json-preview')}
                                        className={riltButtonSecondaryClass}
                                    >
                                        {copiedKey === 'json-preview' ? (
                                            <CheckIcon className="h-3.5 w-3.5 text-emerald-600" />
                                        ) : (
                                            <CopyIcon className="h-3.5 w-3.5" />
                                        )}
                                        Salin JSON
                                    </button>
                                </div>
                                <pre className="max-h-96 overflow-auto rounded-lg border border-slate-200 bg-slate-950 p-3 font-mono text-[11px] leading-relaxed text-emerald-300 dark:border-slate-700">
                                    {fhirPreviewJson}
                                </pre>
                            </div>
                        )}
                    </form>
                )}
            </Modal>

            {/* Modal Create Patient ID ke Satu Sehat */}
            <Modal
                open={showCreatePatientModal}
                onClose={() => {
                    if (!creatingPatient) setShowCreatePatientModal(false);
                }}
                size="xl"
                title={`Create Patient ID (${activeNorm})`}
                subtitle="Daftarkan pasien baru ke server Satu Sehat jika belum ditemukan saat Get Patient ID"
                footer={
                    <>
                        <button
                            type="button"
                            onClick={() => setShowCreatePatientModal(false)}
                            disabled={creatingPatient}
                            className={riltButtonSecondaryClass}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            form="create-patient-encounter-form"
                            disabled={creatingPatient || loadingCreatePatient || !createPatientForm}
                            className={riltButtonPrimaryClass}
                        >
                            {creatingPatient ? 'Mendaftarkan...' : 'Daftarkan ke Satu Sehat'}
                        </button>
                    </>
                }
            >
                {loadingCreatePatient ? (
                    <div className="py-6 text-center text-xs text-slate-500">
                        Memuat data pasien dari SIMRS...
                    </div>
                ) : (
                    <form
                        id="create-patient-encounter-form"
                        onSubmit={handleSubmitCreatePatient}
                        className="space-y-3"
                    >
                        {createPatientError && (
                            <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300">
                                <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                                <span>{createPatientError}</span>
                            </div>
                        )}

                        {createPatientForm && (
                            <div className="grid gap-3 sm:grid-cols-2">
                                <FormField label="NIK" required>
                                    <input
                                        className={`${riltInputClass} font-mono`}
                                        value={createPatientForm.nik}
                                        onChange={(e) =>
                                            setCreatePatientForm((prev) =>
                                                prev ? { ...prev, nik: e.target.value } : prev,
                                            )
                                        }
                                        required
                                    />
                                </FormField>
                                <FormField label="Nama Lengkap" required>
                                    <input
                                        className={riltInputClass}
                                        value={createPatientForm.nama}
                                        onChange={(e) =>
                                            setCreatePatientForm((prev) =>
                                                prev ? { ...prev, nama: e.target.value } : prev,
                                            )
                                        }
                                        required
                                    />
                                </FormField>
                                <FormField label="Jenis Kelamin" required>
                                    <select
                                        className={riltInputClass}
                                        value={createPatientForm.gender}
                                        onChange={(e) =>
                                            setCreatePatientForm((prev) =>
                                                prev ? { ...prev, gender: e.target.value } : prev,
                                            )
                                        }
                                    >
                                        <option value="L">Laki-laki (L)</option>
                                        <option value="P">Perempuan (P)</option>
                                    </select>
                                </FormField>
                                <FormField label="Tanggal Lahir (Y-m-d)" required>
                                    <input
                                        className={`${riltInputClass} font-mono`}
                                        value={createPatientForm.tgl_lahir}
                                        onChange={(e) =>
                                            setCreatePatientForm((prev) =>
                                                prev ? { ...prev, tgl_lahir: e.target.value } : prev,
                                            )
                                        }
                                        placeholder="1990-01-31"
                                        required
                                    />
                                </FormField>
                                <FormField label="Alamat" required className="sm:col-span-2">
                                    <input
                                        className={riltInputClass}
                                        value={createPatientForm.alamat}
                                        onChange={(e) =>
                                            setCreatePatientForm((prev) =>
                                                prev ? { ...prev, alamat: e.target.value } : prev,
                                            )
                                        }
                                        required
                                    />
                                </FormField>
                                <FormField
                                    label="Cari Cepat Desa / Kelurahan"
                                    hint="Ketik minimal 2 huruf nama desa/kelurahan — Kecamatan, Kota/Kabupaten & Provinsi akan terisi otomatis"
                                    className="sm:col-span-2"
                                >
                                    <Combobox
                                        value={createPatientForm.village_code}
                                        options={quickVillageOpts}
                                        loading={loadingQuickVillage}
                                        placeholder="Ketik nama desa/kelurahan..."
                                        searchPlaceholder="Contoh: Kalapagunung, Kramatmulya..."
                                        emptyText="Ketik minimal 2 huruf untuk mencari desa/kelurahan."
                                        onSearchChange={handleQuickVillageSearch}
                                        onChange={(val) => {
                                            if (!val) {
                                                setCreatePatientForm((prev) =>
                                                    prev
                                                        ? {
                                                              ...prev,
                                                              province_code: '',
                                                              city_code: '',
                                                              city_name: '',
                                                              district_code: '',
                                                              village_code: '',
                                                          }
                                                        : prev,
                                                );
                                                return;
                                            }
                                            const chosen = quickVillageOpts.find((o) => String(o.value) === val);
                                            if (!chosen) return;
                                            setCreatePatientForm((prev) =>
                                                prev
                                                    ? {
                                                          ...prev,
                                                          province_code: chosen.province_code,
                                                          city_code: chosen.city_code,
                                                          city_name: chosen.city_name,
                                                          district_code: chosen.district_code,
                                                          village_code: val,
                                                      }
                                                    : prev,
                                            );
                                        }}
                                    />
                                </FormField>
                                <FormField label="Provinsi" required>
                                    <Combobox
                                        value={createPatientForm.province_code}
                                        options={provinsiOpts}
                                        loading={loadingProvinsi}
                                        placeholder="Pilih Provinsi..."
                                        searchPlaceholder="Cari provinsi..."
                                        onChange={(val) =>
                                            setCreatePatientForm((prev) =>
                                                prev
                                                    ? {
                                                          ...prev,
                                                          province_code: val,
                                                          city_code: '',
                                                          city_name: '',
                                                          district_code: '',
                                                          village_code: '',
                                                      }
                                                    : prev,
                                            )
                                        }
                                    />
                                </FormField>
                                <FormField label="Kota / Kabupaten" required>
                                    <Combobox
                                        value={createPatientForm.city_code}
                                        options={kabupatenOpts}
                                        loading={loadingKabupaten}
                                        disabled={!createPatientForm.province_code}
                                        placeholder={
                                            createPatientForm.province_code
                                                ? 'Pilih Kota / Kabupaten...'
                                                : 'Pilih provinsi terlebih dahulu'
                                        }
                                        searchPlaceholder="Cari kota/kabupaten..."
                                        onChange={(val, opt) =>
                                            setCreatePatientForm((prev) =>
                                                prev
                                                    ? {
                                                          ...prev,
                                                          city_code: val,
                                                          city_name: opt?.label ?? '',
                                                          district_code: '',
                                                          village_code: '',
                                                      }
                                                    : prev,
                                            )
                                        }
                                    />
                                </FormField>
                                <FormField label="Kecamatan" required>
                                    <Combobox
                                        value={createPatientForm.district_code}
                                        options={kecamatanOpts}
                                        loading={loadingKecamatan}
                                        disabled={!createPatientForm.city_code}
                                        placeholder={
                                            createPatientForm.city_code
                                                ? 'Pilih Kecamatan...'
                                                : 'Pilih kota/kabupaten terlebih dahulu'
                                        }
                                        searchPlaceholder="Cari kecamatan..."
                                        onChange={(val) =>
                                            setCreatePatientForm((prev) =>
                                                prev
                                                    ? {
                                                          ...prev,
                                                          district_code: val,
                                                          village_code: '',
                                                      }
                                                    : prev,
                                            )
                                        }
                                    />
                                </FormField>
                                <FormField label="Kelurahan / Desa" required>
                                    <Combobox
                                        value={createPatientForm.village_code}
                                        options={kelurahanOpts}
                                        loading={loadingKelurahan}
                                        disabled={!createPatientForm.district_code}
                                        placeholder={
                                            createPatientForm.district_code
                                                ? 'Pilih Kelurahan / Desa...'
                                                : 'Pilih kecamatan terlebih dahulu'
                                        }
                                        searchPlaceholder="Cari kelurahan/desa..."
                                        onChange={(val) =>
                                            setCreatePatientForm((prev) =>
                                                prev ? { ...prev, village_code: val } : prev,
                                            )
                                        }
                                    />
                                </FormField>
                                <FormField label="RT">
                                    <input
                                        className={`${riltInputClass} font-mono`}
                                        value={createPatientForm.rt}
                                        onChange={(e) =>
                                            setCreatePatientForm((prev) =>
                                                prev ? { ...prev, rt: e.target.value } : prev,
                                            )
                                        }
                                    />
                                </FormField>
                                <FormField label="RW">
                                    <input
                                        className={`${riltInputClass} font-mono`}
                                        value={createPatientForm.rw}
                                        onChange={(e) =>
                                            setCreatePatientForm((prev) =>
                                                prev ? { ...prev, rw: e.target.value } : prev,
                                            )
                                        }
                                    />
                                </FormField>
                            </div>
                        )}
                    </form>
                )}
            </Modal>
        </AppLayout>
    );
}
