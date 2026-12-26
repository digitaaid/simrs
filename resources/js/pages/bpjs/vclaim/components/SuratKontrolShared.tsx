export type SuratKontrolItem = {
    noSuratKontrol?: string | null;
    jnsKontrol?: string | null;
    namaJnsKontrol?: string | null;
    jnsPelayanan?: string | null;
    tglRencanaKontrol?: string | null;
    tglTerbitKontrol?: string | null;
    noSepAsalKontrol?: string | null;
    poliAsal?: string | null;
    namaPoliAsal?: string | null;
    poliTujuan?: string | null;
    namaPoliTujuan?: string | null;
    kodeDokter?: string | null;
    namaDokter?: string | null;
    noKartu?: string | null;
    nama?: string | null;
    terbitSEP?: string | null;
    tglSEP?: string | null;
};

export type PoliSpesialistikItem = {
    kodePoli?: string | null;
    namaPoli?: string | null;
    kapasitas?: string | number | null;
    jmlRencanaKontroldanRujukan?: string | number | null;
    persentase?: string | number | null;
};

export type JadwalDokterItem = {
    kodeDokter?: string | number | null;
    namaDokter?: string | null;
    jadwalPraktek?: string | null;
    kapasitas?: string | number | null;
};

export function isSpriItem(item: { jnsKontrol?: string | null; namaJnsKontrol?: string | null }): boolean {
    if (String(item.jnsKontrol ?? '') === '1') return true;
    return String(item.namaJnsKontrol ?? '').toUpperCase().includes('SPRI');
}

export function isTerbitSep(terbitSEP?: string | null): boolean {
    const val = String(terbitSEP ?? '').trim().toLowerCase();
    return val === 'sudah' || val === '1' || val === 'ya';
}

export type PrbFieldDef = {
    key: string;
    label: string;
    type: 'number' | 'checkbox';
    step?: string;
    min?: number;
    max?: number;
};

export const PRB_STATUS_OPTIONS: { value: string; label: string }[] = [
    { value: '01', label: '01 - Diabetes Melitus' },
    { value: '02', label: '02 - Hipertensi' },
    { value: '03', label: '03 - Asma' },
    { value: '04', label: '04 - Penyakit Jantung' },
    { value: '05', label: '05 - PPOK' },
    { value: '06', label: '06 - Skizofrenia' },
    { value: '07', label: '07 - Stroke' },
    { value: '08', label: '08 - Epilepsi' },
    { value: '09', label: '09 - SLE' },
];

export const PRB_FIELDS_BY_STATUS: Record<string, PrbFieldDef[]> = {
    '01': [
        { key: 'HBA1C', label: 'HBA1C', type: 'number', step: '0.1', min: 0.1, max: 15 },
        { key: 'GDP', label: 'GDP', type: 'number', step: '1', min: 10, max: 500 },
        { key: 'GD2JPP', label: 'GD2JPP', type: 'number', step: '1', min: 10, max: 500 },
        { key: 'eGFR', label: 'eGFR', type: 'number', step: '1', min: 5, max: 150 },
        { key: 'TD_Sistolik', label: 'TD Sistolik', type: 'number', step: '1', min: 20, max: 200 },
        { key: 'TD_Diastolik', label: 'TD Diastolik', type: 'number', step: '1', min: 20, max: 200 },
        { key: 'LDL', label: 'LDL', type: 'number', step: '1', min: 20, max: 500 },
    ],
    '02': [
        { key: 'eGFR', label: 'eGFR', type: 'number', step: '1', min: 5, max: 150 },
        { key: 'Rata_TD_Sistolik', label: 'Rata TD Sistolik', type: 'number', step: '1', min: 20, max: 200 },
        { key: 'Rata_TD_Diastolik', label: 'Rata TD Diastolik', type: 'number', step: '1', min: 20, max: 200 },
        { key: 'JantungKoroner', label: 'Jantung Koroner', type: 'checkbox' },
        { key: 'Stroke', label: 'Stroke', type: 'checkbox' },
        { key: 'VaskularPerifer', label: 'Vaskular Perifer', type: 'checkbox' },
        { key: 'Aritmia', label: 'Aritmia', type: 'checkbox' },
        { key: 'AtrialFibrilasi', label: 'Atrial Fibrilasi', type: 'checkbox' },
    ],
    '03': [
        { key: 'Terkontrol', label: 'Terkontrol', type: 'checkbox' },
        { key: 'Gejala2xMinggu', label: 'Gejala 2x Minggu', type: 'checkbox' }, // gitleaks:allow
        { key: 'BangunMalam', label: 'Bangun Malam', type: 'checkbox' },
        { key: 'KeterbatasanFisik', label: 'Keterbatasan Fisik', type: 'checkbox' },
        { key: 'FungsiParu', label: 'Fungsi Paru', type: 'number', step: '1', min: 0, max: 100 },
    ],
    '04': [
        { key: 'Rata_TD_Sistolik', label: 'Rata TD Sistolik', type: 'number', step: '1', min: 20, max: 200 },
        { key: 'Rata_TD_Diastolik', label: 'Rata TD Diastolik', type: 'number', step: '1', min: 20, max: 200 },
        { key: 'NadiIstirahat', label: 'Nadi Istirahat', type: 'number', step: '1', min: 20, max: 200 },
        { key: 'Aritmia', label: 'Aritmia', type: 'checkbox' },
        { key: 'SesakNapas3Bulan', label: 'Sesak Napas 3 Bulan', type: 'checkbox' },
        { key: 'NyeriDada3Bulan', label: 'Nyeri Dada 3 Bulan', type: 'checkbox' }, // gitleaks:allow
        { key: 'SesakNapasAktivitas', label: 'Sesak Napas Aktivitas', type: 'checkbox' },
        { key: 'NyeriDadaAktivitas', label: 'Nyeri Dada Aktivitas', type: 'checkbox' },
    ],
    '05': [
        { key: 'SkorMMRC', label: 'Skor MMRC', type: 'number', step: '1', min: 0, max: 40 },
        { key: 'Eksaserbasi1Tahun', label: 'Eksaserbasi 1 Tahun', type: 'checkbox' }, // gitleaks:allow
        { key: 'MampuAktivitas', label: 'Mampu Aktivitas', type: 'checkbox' },
    ],
    '06': [
        { key: 'Remisi', label: 'Remisi', type: 'number', step: '1', min: 0, max: 100 },
        { key: 'TerapiRumatan', label: 'Terapi Rutin / Rumatan', type: 'checkbox' },
        { key: 'Usia', label: 'Usia', type: 'number', step: '1', min: 1, max: 100 },
    ],
    '07': [
        { key: 'GDP', label: 'GDP', type: 'number', step: '1', min: 10, max: 500 },
        { key: 'TD_Sistolik', label: 'TD Sistolik', type: 'number', step: '1', min: 20, max: 200 },
        { key: 'TD_Diastolik', label: 'TD Diastolik', type: 'number', step: '1', min: 20, max: 200 },
        { key: 'LDL', label: 'LDL', type: 'number', step: '1', min: 20, max: 500 },
        { key: 'AsamUrat', label: 'Asam Urat', type: 'number', step: '0.1', min: 0.1, max: 20 },
    ],
    '08': [
        { key: 'Epileptik6Bulan', label: 'Epileptik 6 Bulan', type: 'checkbox' }, // gitleaks:allow
        { key: 'EfekSampingOAB', label: 'Efek Samping OAB', type: 'checkbox' },
        { key: 'HamilMenyusui', label: 'Hamil / Menyusui', type: 'checkbox' },
    ],
    '09': [
        { key: 'RemisiSLE', label: 'Remisi SLE', type: 'number', step: '1', min: 0, max: 100 },
        { key: 'Hamil', label: 'Hamil', type: 'checkbox' },
    ],
};
