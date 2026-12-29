export interface AntrianData {
    id: number;
    kodebooking: string;
    nomorantrean: string | null;
    angkaantrean: number | null;
    tanggalperiksa: string;
    method: string | null;
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string | null;
    nohp: string | null;
    jenispasien: string;
    jeniskunjungan: number | null;
    nomorreferensi: string | null;
    nomorrujukan: string | null;
    nomorsuratkontrol: string | null;
    kodepoli: string | null;
    namapoli: string | null;
    kodedokter: string | null;
    namadokter: string | null;
    jampraktek: string | null;
    status: number;
    taskid: number;
    sync_antrian: boolean;
    bridgingantrian: boolean;
    keterangan: string | null;
    pic1_name: string | null;
    sep: string | null;
    unit: string | null;
    dokter: string | null;
    jaminan: string | null;
    layanans_count: number;
}

export interface PasienData {
    id: number;
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string | null;
    nohp: string | null;
    gender: string | null;
    tgl_lahir: string | null;
    umur: number | null;
    tempat_lahir: string | null;
    alamat: string | null;
    hakkelas: string | null;
    jenispeserta: string | null;
    idpatient: string | null;
    kunjungans_count: number;
}

export interface KunjunganData {
    id: number;
    kode: string;
    counter: number | null;
    status: number;
    tgl_masuk: string | null;
    tgl_pulang: string | null;
    unit: string | null;
    dokter: string | null;
    jaminan: string | null;
    cara_masuk: string | null;
    diagnosa_awal: string | null;
    sep: string | null;
    idencounter: string | null;
}

export interface BerkasBpjsData {
    sep: string | null;
    nomorreferensi: string | null;
    nomorrujukan: string | null;
    surkon_status: 'dibuat' | 'tidak_kontrol' | 'belum';
    surkon_label: string;
    no_surat_kontrol: string | null;
    tgl_rencana_kontrol: string | null;
    alasan_tidak_kontrol: string | null;
}

export interface CpptResepDetail {
    id: number;
    nama: string;
    jumlah: number | string | null;
    frekuensi: string | null;
    waktu: string | null;
    keterangan: string | null;
}

export interface CpptItem {
    id: number;
    kode: string;
    counter: number | null;
    is_current: boolean;
    status: number;
    tgl_masuk: string;
    unit: string;
    dokter: string;
    jaminan: string;
    sep: string | null;
    diagnosa_awal: string | null;
    // Perawat
    keluhan_utama: string | null;
    riwayat_pengobatan: string | null;
    riwayat_penyakit: string | null;
    riwayat_alergi: string | null;
    denyut_jantung: string | number | null;
    pernapasan: string | number | null;
    sistole: string | number | null;
    distole: string | number | null;
    suhu: string | number | null;
    berat_badan: string | number | null;
    tinggi_badan: string | number | null;
    bsa: string | number | null;
    tingkat_kesadaran: string | null;
    pemeriksaan_fisik_perawat: string | null;
    diagnosa_keperawatan: string | null;
    rencana_keperawatan: string | null;
    tindakan_keperawatan: string | null;
    evaluasi_keperawatan: string | null;
    pic_perawat: string | null;
    waktu_asesmen_perawat: string | null;
    // Dokter
    pemeriksaan_fisik_dokter: string | null;
    diagnosa: string | null;
    icd1: string | null;
    icd2: string | null;
    icd9: string | null;
    diagnosa_dokter: string | null;
    rencana_medis: string | null;
    tindakan_medis: string | null;
    instruksi_medis: string | null;
    pic_dokter: string | null;
    waktu_asesmen_dokter: string | null;
    resep_obat_kode: string | null;
    resep_obat_details: CpptResepDetail[];
    // Penunjang
    pemeriksaan_lab: string | null;
    pemeriksaan_rad: string | null;
    pemeriksaan_penunjang: string | null;
    // Farmasi
    resep_farmasi_kode: string | null;
    resep_farmasi_details: CpptResepDetail[];
}

export interface LayananItem {
    id: number;
    kode: string | null;
    nama: string;
    klasifikasi: string | null;
    tarif: number;
    jumlah: number;
    subtotal: number;
    pic: string | null;
}

export interface PenunjangItem {
    id: number;
    jenis: string;
    nama_pemeriksaan: string;
    nilai_hasil: string | null;
    interpretasi: string | null;
    status: string | null;
    created_at: string | null;
}

export interface PenunjangBerkasItem {
    id: number;
    nama: string;
    label: string | null;
    type: string;
    is_image: boolean;
    is_pdf: boolean;
    is_kunjungan_ini: boolean;
    kode_kunjungan: string | null;
    fileurl: string | null;
    created_at: string | null;
}

export interface PenunjangExpertiseData {
    sudah_diisi: boolean;
    waktu_simpan: string | null;
    pic_simpan: string | null;
    pemeriksaan_lab: string;
    pemeriksaan_rad: string;
    pemeriksaan_penunjang: string;
    terisi_dari_riwayat: boolean;
    last_asesmen_id: number | null;
    riwayat_sumber_tanggal: string | null;
    riwayat_sumber_petugas: string | null;
    riwayat_expertise: {
        pemeriksaan_lab: string;
        pemeriksaan_rad: string;
        pemeriksaan_penunjang: string;
    } | null;
}

export interface PenunjangHasilItem {
    id: number;
    norm: string;
    nama: string;
    nik: string;
    nomorkartu: string;
    tanggal: string;
    pemeriksaan: string;
    hasil: string;
    filename: string;
    fileurl: string | null;
    is_image: boolean;
    pic: string;
}

export interface ResepItem {
    id: number;
    nama: string;
    jumlah: number | string;
    aturan_pakai: string;
    keterangan: string | null;
    is_racikan: boolean;
    nama_racikan: string | null;
}

export interface ResepInfo {
    kode: string;
    status: string;
    waktu: string | null;
    nama_apoteker: string | null;
    waktu_serah: string | null;
    print_resep_url: string;
}

export interface SpriData {
    id: number;
    no_spri: string | null;
    diagnosa: string | null;
    tanggal: string | null;
    status: string | null;
}

export interface AsesmenData {
    sudah_diisi: boolean;
    status_asesmen_perawat: string | null;
    pic_perawat: string | null;
    waktu_asesmen_perawat: string | null;
    status_asesmen_dokter: string | null;
    pic_dokter: string | null;
    waktu_asesmen_dokter: string | null;
    sumber_data: string;
    pernah_berobat: string;
    keluhan_utama: string;
    keluhan_utama_snomed_code: string;
    keluhan_utama_snomed_term: string;
    keluhan_penyerta_snomed_code: string;
    keluhan_penyerta_snomed_term: string;
    keluhan_penyerta_snomed_items: Array<{ code: string; term: string }>;
    riwayat_perjalanan_penyakit: string;
    riwayat_alergi: string;
    alergi_makanan: boolean;
    alergi_makanan_snomed_code: string;
    alergi_makanan_snomed_term: string;
    alergi_makanan_reaksi: string;
    alergi_obat: boolean;
    alergi_obat_snomed_code: string;
    alergi_obat_snomed_term: string;
    alergi_obat_reaksi: string;
    alergi_lingkungan: boolean;
    alergi_lingkungan_snomed_code: string;
    alergi_lingkungan_snomed_term: string;
    alergi_lingkungan_reaksi: string;
    ada_riwayat_penyakit: boolean;
    riwayat_penyakit: string;
    riwayat_penyakit_jenis: string;
    riwayat_penyakit_snomed_code: string;
    riwayat_penyakit_snomed_term: string;
    ada_riwayat_penyakit_keluarga: boolean;
    riwayat_penyakit_keluarga: string;
    riwayat_penyakit_keluarga_hubungan: string;
    riwayat_penyakit_keluarga_snomed_code: string;
    riwayat_penyakit_keluarga_snomed_term: string;
    riwayat_pengobatan: string;
    ada_status_psikologis: boolean;
    status_psikologi: string;
    status_psikologi_snomed_code: string;
    status_psikologi_snomed_term: string;
    tujuan_perawatan_status: string;
    tujuan_perawatan_deskripsi: string;
    sistole: string;
    distole: string;
    denyut_jantung: string;
    pernapasan: string;
    spo2: string;
    suhu: string;
    berat_badan: string;
    tinggi_badan: string;
    bmi: string;
    tingkat_kesadaran: string;
    pemeriksaan_fisik_dokter: string;
    diagnosa: string[];
    diagnosa_dokter: string;
    icd1: string;
    icd2: string[];
    icd9: string[];
    rasional_klinis: string;
    prognosis: string;
    rencana_medis: string;
    rencana_keperawatan: string;
    tindakan_medis: string;
    instruksi_medis: string;
    instruksi_keperawatan: string;
    ada_diet: boolean;
    diet_snomed_code: string;
    diet_snomed_term: string;
    diet_instruksi: string;
    ada_edukasi: boolean;
    edukasi_snomed_code: string;
    edukasi_snomed_term: string;
    edukasi: string;
    ada_rencana_tindak_lanjut: boolean;
    jadwal_kontrol: string;
    uraian_tindak_lanjut: string;
    poli_tujuan_kontrol: string;
    instruksi_tindak_lanjut: string;
    ada_rujukan_faskes: boolean;
    rujukan_jenis_faskes: string;
    rujukan_snomed_code: string;
    rujukan_snomed_term: string;
    rujukan_uraian: string;
    rujukan_instruksi: string;
    kondisi_saat_keluar: string;
    waktu_pulang: string;
    cara_pulang: string;
    keterangan_pulang: string;
    auditor_name: string | null;
}

export interface EncounterData {
    organization_id: string;
    encounter_id: string;
    class_code: string;
    status: string;
    patient_id: string;
    patient_name: string;
    practitioner_id: string;
    practitioner_name: string;
    location_id: string;
    location_name: string;
    period_start: string;
    period_end: string;
}

export interface WilayahOption {
    code: string;
    name: string;
}

export interface RegPatientDefaults {
    nik: string;
    nama: string;
    gender: string;
    tgl_lahir: string;
    alamat: string;
    province_code: string;
    city_code: string;
    district_code: string;
    village_code: string;
}

export interface AsesmenFormData {
    sumber_data: string;
    pernah_berobat: string;
    keluhan_utama: string;
    keluhan_utama_snomed_code: string;
    keluhan_utama_snomed_term: string;
    keluhan_penyerta_snomed_code: string;
    keluhan_penyerta_snomed_term: string;
    keluhan_penyerta_snomed_items: Array<{ code: string; term: string }>;
    riwayat_perjalanan_penyakit: string;
    riwayat_alergi: string;
    alergi_makanan: boolean;
    alergi_makanan_snomed_code: string;
    alergi_makanan_snomed_term: string;
    alergi_makanan_reaksi: string;
    alergi_obat: boolean;
    alergi_obat_snomed_code: string;
    alergi_obat_snomed_term: string;
    alergi_obat_reaksi: string;
    alergi_lingkungan: boolean;
    alergi_lingkungan_snomed_code: string;
    alergi_lingkungan_snomed_term: string;
    alergi_lingkungan_reaksi: string;
    ada_riwayat_penyakit: boolean;
    riwayat_penyakit: string;
    riwayat_penyakit_jenis: string;
    riwayat_penyakit_snomed_code: string;
    riwayat_penyakit_snomed_term: string;
    ada_riwayat_penyakit_keluarga: boolean;
    riwayat_penyakit_keluarga: string;
    riwayat_penyakit_keluarga_hubungan: string;
    riwayat_penyakit_keluarga_snomed_code: string;
    riwayat_penyakit_keluarga_snomed_term: string;
    riwayat_pengobatan: string;
    ada_status_psikologis: boolean;
    status_psikologi: string;
    status_psikologi_snomed_code: string;
    status_psikologi_snomed_term: string;
    tujuan_perawatan_status: string;
    tujuan_perawatan_deskripsi: string;
    sistole: string;
    distole: string;
    denyut_jantung: string;
    pernapasan: string;
    spo2: string;
    suhu: string;
    berat_badan: string;
    tinggi_badan: string;
    bmi: string;
    tingkat_kesadaran: string;
    pemeriksaan_fisik_dokter: string;
    diagnosa: string[];
    diagnosa_dokter: string;
    icd1: string;
    icd2: string[];
    icd9: string[];
    rasional_klinis: string;
    prognosis: string;
    rencana_medis: string;
    rencana_keperawatan: string;
    tindakan_medis: string;
    instruksi_medis: string;
    instruksi_keperawatan: string;
    ada_diet: boolean;
    diet_snomed_code: string;
    diet_snomed_term: string;
    diet_instruksi: string;
    ada_edukasi: boolean;
    edukasi_snomed_code: string;
    edukasi_snomed_term: string;
    edukasi: string;
    ada_rencana_tindak_lanjut: boolean;
    jadwal_kontrol: string;
    uraian_tindak_lanjut: string;
    poli_tujuan_kontrol: string;
    instruksi_tindak_lanjut: string;
    ada_rujukan_faskes: boolean;
    rujukan_jenis_faskes: string;
    rujukan_snomed_code: string;
    rujukan_snomed_term: string;
    rujukan_uraian: string;
    rujukan_instruksi: string;
    kondisi_saat_keluar: string;
    waktu_pulang: string;
    cara_pulang: string;
    keterangan_pulang: string;
    ss_patient_id: string;
    ss_practitioner_id: string;
    ss_location_id: string;
    ss_period_start: string;
    ss_period_end: string;
}
