import type { ComponentType } from 'react';
import {
    ActivityIcon,
    BedDoubleIcon,
    CheckCircle2Icon,
    FileHeartIcon,
    FlaskConicalIcon,
    GlobeIcon,
    HomeIcon,
    InfoIcon,
    LayoutDashboardIcon,
    MonitorIcon,
    PillIcon,
    SettingsIcon,
    SirenIcon,
    SparklesIcon,
    StethoscopeIcon,
    UserPlusIcon,
    UsersIcon,
} from '@/components/layout/Icons';

export type SidebarIcon = ComponentType<{ className?: string }>;

export interface SidebarLinkItem {
    type?: 'link';
    label: string;
    href: string;
    icon: SidebarIcon;
    /** Default: true untuk halaman Inertia (RILT); set false untuk halaman Blade/Livewire */
    inertia?: boolean;
    /** Kosongkan jika semua user yang login boleh melihat menu ini */
    permission?: string | string[];
    /** Pola URL tambahan untuk menandai menu aktif (mendukung wildcard `*`) */
    active?: string[];
    /** Alias URL tambahan yang tetap menandai menu ini aktif */
    activeAliases?: string[];
    /** Target link untuk non-Inertia (mis. '_blank') */
    target?: '_blank' | '_self';
}

export interface SidebarHeaderItem {
    type: 'header';
    label: string;
    permission?: string | string[];
}

export interface SidebarDropdownItem {
    type: 'dropdown';
    key: string;
    label: string;
    icon: SidebarIcon;
    permission?: string | string[];
    paddingTopClass?: string;
    items: (SidebarLinkItem | SidebarDropdownItem)[];
}

export type SidebarMenuEntry =
    | SidebarHeaderItem
    | (SidebarLinkItem & { type: 'link' })
    | SidebarDropdownItem;

/**
 * Konfigurasi menu sidebar untuk Mode RILT (React + Inertia + Laravel + Tailwind).
 * Seluruh struktur dan permission disinkronkan dengan `config/adminlte.php`.
 */
export const sidebarMenu: SidebarMenuEntry[] = [
    {
        type: 'link',
        label: 'Landing Page',
        href: '/',
        icon: GlobeIcon,
        inertia: false,
    },
    {
        type: 'header',
        label: 'Menu Utama',
    },
    {
        type: 'link',
        label: 'RILT Base',
        href: '/rilt',
        icon: SparklesIcon,
        active: ['/rilt', '/rilt/check'],
    },
    // DASHBOARD
    {
        type: 'dropdown',
        key: 'dashboard',
        label: 'Dashboard',
        icon: LayoutDashboardIcon,
        items: [
            {
                label: 'Dashboard Utama',
                href: '/rilt/home',
                icon: HomeIcon,
            },
        ],
    },
    // ANTRIAN
    {
        type: 'dropdown',
        key: 'antrian',
        label: 'Antrian',
        icon: UsersIcon,
        items: [
            {
                label: 'Anjungan Antrian',
                href: '/rilt/anjunganantrian',
                icon: MonitorIcon,
                permission: 'rajal-pendaftaran',
            },
            {
                label: 'Display Antrian',
                href: '/rilt/displayantrian',
                icon: MonitorIcon,
                permission: 'rajal-pendaftaran',
            },
            {
                label: 'Display Antrian Farmasi',
                href: '/rilt/displayantrianfarmasi',
                icon: MonitorIcon,
                permission: 'rajal-pendaftaran',
            },
            {
                label: 'Dashboard Rawat Jalan',
                href: '/rilt/dashboard',
                icon: ActivityIcon,
                permission: 'rajal-pendaftaran',
            },
            {
                label: 'Monitoring Antrian Bulan',
                href: '/rilt/monitoring-rajal',
                icon: LayoutDashboardIcon,
                permission: 'rajal-pendaftaran',
            },
        ],
    },
    // RAJAL
    {
        type: 'dropdown',
        key: 'rajal',
        label: 'Pelayanan Rawat Jalan',
        icon: StethoscopeIcon,
        items: [
            {
                label: 'Pendaftaran Rajal',
                href: '/rilt/rajal/pendaftaran',
                icon: UserPlusIcon,
                active: ['/rilt/rajal/pendaftaran', '/rilt/rajal/pendaftaran/proses/*'],
                permission: 'rajal-pendaftaran',
            },
            {
                label: 'Keperawatan Rajal',
                href: '/rilt/rajal/keperawatan',
                icon: ActivityIcon,
                active: ['/rilt/rajal/keperawatan', '/rilt/rajal/keperawatan/*'],
                permission: 'rajal-keperawatan',
            },
            {
                label: 'Pemakaian BMHP Rajal',
                href: '/rilt/rajal/pemakaian-bmhp',
                icon: PillIcon,
                active: ['/rilt/rajal/pemakaian-bmhp'],
                permission: 'rajal-keperawatan',
            },
            {
                label: 'Pemeriksaan Rajal',
                href: '/rilt/rajal/pemeriksaan',
                icon: StethoscopeIcon,
                active: ['/rilt/rajal/pemeriksaan', '/rilt/rajal/pemeriksaan/proses/*'],
                permission: 'rajal-pemeriksaan',
            },
            {
                type: 'dropdown',
                key: 'rajal-pengaturan',
                label: 'Pengaturan Rawat Jalan',
                icon: SettingsIcon,
                items: [
                    {
                        label: 'Data Unit',
                        href: '/rilt/unit',
                        icon: HomeIcon,
                        permission: 'data-unit',
                    },
                    {
                        label: 'Data Jadwal Dokter',
                        href: '/rilt/rajal/pendaftaran/jadwaldokter',
                        icon: LayoutDashboardIcon,
                        permission: 'data-jadwaldokter',
                    },
                    {
                        label: 'Diagnosa',
                        href: '/rilt/diagnosa',
                        icon: FileHeartIcon,
                        permission: 'data-diagnosa',
                    },
                    {
                        label: 'Wilayah Indonesia',
                        href: '/rilt/wilayah-indonesia',
                        icon: GlobeIcon,
                        permission: 'data-wilayah-indonesia',
                    },
                ],
            },
        ],
    },
    // IGD
    {
        type: 'dropdown',
        key: 'igd',
        label: 'Pelayanan Gawat Darurat',
        icon: SirenIcon,
        items: [
            {
                label: 'Pendaftaran IGD',
                href: '/rilt/igd/pendaftaran',
                icon: UserPlusIcon,
                active: ['/rilt/igd/pendaftaran', '/rilt/igd/pendaftaran/proses/*'],
                permission: 'igd-pendaftaran',
            },
            {
                label: 'Keperawatan IGD',
                href: '/rilt/igd/keperawatan',
                icon: ActivityIcon,
                active: ['/rilt/igd/keperawatan', '/rilt/igd/keperawatan/proses/*'],
                permission: 'igd-keperawatan',
            },
            {
                label: 'Pemakaian BMHP IGD',
                href: '/rilt/igd/pemakaian-bmhp',
                icon: PillIcon,
                active: ['/rilt/igd/pemakaian-bmhp'],
                permission: 'igd-keperawatan',
            },
            {
                label: 'Pemeriksaan IGD',
                href: '/rilt/igd/pemeriksaan',
                icon: StethoscopeIcon,
                active: ['/rilt/igd/pemeriksaan', '/rilt/igd/pemeriksaan/proses/*'],
                permission: 'igd-pemeriksaan',
            },
        ],
    },
    // RAWAT INAP
    {
        type: 'dropdown',
        key: 'ranap',
        label: 'Pelayanan Rawat Inap',
        icon: BedDoubleIcon,
        items: [
            {
                label: 'Display Ranap',
                href: '/rilt/displayranap',
                icon: MonitorIcon,
                permission: 'ranap-pendaftaran',
            },
            {
                label: 'Pendaftaran Ranap',
                href: '/rilt/ranap/pendaftaran',
                icon: UserPlusIcon,
                active: ['/rilt/ranap/pendaftaran', '/rilt/ranap/pendaftaran/proses/*'],
                permission: 'ranap-pendaftaran',
            },
            {
                label: 'Keperawatan Ranap',
                href: '/rilt/ranap/keperawatan',
                icon: ActivityIcon,
                active: ['/rilt/ranap/keperawatan', '/rilt/ranap/keperawatan/proses/*'],
                permission: 'ranap-keperawatan',
            },
            {
                label: 'Pemakaian BMHP Ranap',
                href: '/rilt/ranap/pemakaian-bmhp',
                icon: PillIcon,
                active: ['/rilt/ranap/pemakaian-bmhp'],
                permission: 'ranap-keperawatan',
            },
            {
                label: 'Pemeriksaan Ranap',
                href: '/rilt/ranap/pemeriksaan',
                icon: StethoscopeIcon,
                active: ['/rilt/ranap/pemeriksaan', '/rilt/ranap/pemeriksaan/proses/*'],
                permission: 'ranap-pemeriksaan',
            },
            {
                type: 'dropdown',
                key: 'ranap-pengaturan',
                label: 'Pengaturan Rawat Inap',
                icon: SettingsIcon,
                items: [
                    {
                        label: 'Kamar & Bed',
                        href: '/rilt/kamar-bed',
                        icon: BedDoubleIcon,
                        permission: 'ranap-bed',
                    },
                ],
            },
        ],
    },
    // PELAYANAN PENUNJANG
    {
        type: 'dropdown',
        key: 'penunjang',
        label: 'Pelayanan Penunjang',
        icon: FlaskConicalIcon,
        items: [
            {
                label: 'Laboratorium',
                href: '/rilt/laboratorium',
                icon: FlaskConicalIcon,
                permission: 'laboratorium',
            },
            {
                label: 'Radiologi',
                href: '/rilt/radiologi',
                icon: MonitorIcon,
                permission: 'radiologi',
            },
            {
                label: 'Penunjang Lainnya',
                href: '/rilt/penunjang-lainnya',
                icon: FlaskConicalIcon,
                permission: 'penunjang-lainnya',
            },
            {
                label: 'Upload Berkas Pasien',
                href: '/rilt/upload-berkas',
                icon: FileHeartIcon,
            },
            {
                label: 'Kemoterapi',
                href: '/rilt/kemoterapi',
                icon: PillIcon,
                permission: 'kemoterapi',
            },
            {
                label: 'Bank Darah',
                href: '/rilt/bank-darah',
                icon: ActivityIcon,
                permission: 'bank-darah',
            },
        ],
    },
    // FARMASI & APOTEK
    {
        type: 'dropdown',
        key: 'farmasi',
        label: 'Farmasi & Apotek',
        icon: PillIcon,
        permission: ['farmasi', 'apotek'],
        items: [
            {
                label: 'Penjualan Obat (OTC)',
                href: '/rilt/apotek/penjualan_obat',
                active: ['/rilt/apotek/penjualan_obat', '/rilt/rajal/farmasi/penjualanobat'],
                icon: PillIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Penerimaan Resep Obat',
                href: '/rilt/farmasi/penerimaan-resep',
                active: [
                    '/rilt/farmasi/penerimaan-resep',
                    '/rilt/rajal/farmasi*',
                    '/rilt/igd/farmasi*',
                    '/rilt/ranap/farmasi*',
                    '/rilt/apotek/resep_obat_*',
                ],
                icon: FileHeartIcon,
                permission: ['farmasi', 'apotek', 'rajal-farmasi', 'igd-farmasi', 'ranap-farmasi'],
            },
            {
                label: 'Satuan & Kemasan',
                href: '/rilt/farmasi/satuan-kemasan',
                icon: PillIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Supplier Obat',
                href: '/rilt/farmasi/supplier-obat',
                icon: UsersIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Data Obat & KFA',
                href: '/rilt/farmasi/obat',
                active: ['/rilt/farmasi/obat', '/rilt/obat', '/rilt/obat/create', '/rilt/obat/edit/*'],
                icon: PillIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Stok Masuk Obat',
                href: '/rilt/farmasi/stok-obat',
                active: ['/rilt/farmasi/stok-obat', '/rilt/stokobat*'],
                icon: PillIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Pemesanan Obat (PO)',
                href: '/rilt/farmasi/pemesanan-obat',
                icon: FileHeartIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Stok Opname Obat',
                href: '/rilt/farmasi/stok-opname',
                active: ['/rilt/farmasi/stok-opname', '/rilt/stok-opname'],
                icon: CheckCircle2Icon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Mutasi Antar Depo',
                href: '/rilt/farmasi/mutasi-depo',
                active: ['/rilt/farmasi/mutasi-depo'],
                icon: ActivityIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Laporan Pengeluaran Obat',
                href: '/rilt/farmasi/laporan-pengeluaran-obat',
                active: ['/rilt/farmasi/laporan-pengeluaran-obat'],
                icon: LayoutDashboardIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Riwayat Pengeluaran Per Obat',
                href: '/rilt/farmasi/riwayat-pengeluaran-obat',
                active: ['/rilt/farmasi/riwayat-pengeluaran-obat'],
                icon: ActivityIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Laporan Obat Pasien',
                href: '/rilt/farmasi/laporan-obat-pasien',
                active: ['/rilt/farmasi/laporan-obat-pasien'],
                icon: FileHeartIcon,
                permission: ['farmasi', 'apotek'],
            },
            {
                label: 'Laporan Resep',
                href: '/rilt/farmasi/laporan-resep',
                active: ['/rilt/farmasi/laporan-resep'],
                icon: FileHeartIcon,
                permission: ['farmasi', 'apotek'],
            },
        ],
    },
    // REKAM MEDIS & CASEMIX
    {
        type: 'dropdown',
        key: 'rekam-medis',
        label: 'Rekam Medis & Casemix',
        icon: FileHeartIcon,
        permission: 'rekam-medis',
        items: [
            {
                label: 'Rekam Medis IGD',
                href: '/rilt/rekam-medis/igd',
                active: ['/rilt/rekam-medis/igd', '/rilt/rekam-medis/igd/*'],
                icon: SirenIcon,
                permission: 'rekam-medis',
            },
            {
                label: 'Rekam Medis Rawat Jalan',
                href: '/rilt/rekam-medis/rajal',
                active: ['/rilt/rekam-medis/rajal', '/rilt/rekam-medis/rajal/edit/*'],
                icon: StethoscopeIcon,
                permission: 'rekam-medis',
            },
            {
                label: 'Rekam Medis Rawat Inap',
                href: '/rilt/rekam-medis/ranap',
                active: ['/rilt/rekam-medis/ranap', '/rilt/rekam-medis/ranap/edit/*'],
                icon: BedDoubleIcon,
                permission: 'rekam-medis',
            },
            {
                label: 'Data Casemix',
                href: '/rilt/casemix',
                icon: FileHeartIcon,
                permission: ['casemix'],
            },
        ],
    },
    // PASIEN
    {
        type: 'dropdown',
        key: 'pasien',
        label: 'Pasien',
        icon: UsersIcon,
        items: [
            {
                label: 'Label Pasien',
                href: '/rilt/label-pasien',
                icon: UsersIcon,
                permission: 'data-pasien',
            },
            {
                label: 'Data Pasien',
                href: '/rilt/pasien',
                active: ['/rilt/pasien', '/rilt/pasien/create', '/rilt/pasien/edit/*'],
                icon: UsersIcon,
                permission: 'data-pasien',
            },
            {
                label: 'Data Kunjungan Pasien',
                href: '/rilt/kunjungan-pasien',
                active: [
                    '/rilt/kunjungan-pasien',
                    '/rilt/kunjungan-pasien/create',
                    '/rilt/kunjungan-pasien/edit/*',
                ],
                icon: UsersIcon,
                permission: 'data-pasien',
            },
        ],
    },
    // KEUANGAN
    {
        type: 'dropdown',
        key: 'keuangan',
        label: 'Keuangan',
        icon: LayoutDashboardIcon,
        items: [
            {
                label: 'Pelayanan Kasir',
                href: '/rilt/pelayanan-kasir',
                active: [
                    '/rilt/pelayanan-kasir*',
                    '/rilt/rajal/kasir*',
                    '/rilt/ranap/kasir*',
                    '/rilt/igd/kasir*',
                ],
                icon: LayoutDashboardIcon,
                permission: ['kasir', 'rajal-kasir', 'ranap-kasir', 'igd-kasir', 'keuangan'],
            },
            {
                label: 'Eksekutif Dashboard',
                href: '/rilt/keuangan/dashboard',
                icon: LayoutDashboardIcon,
                permission: 'keuangan',
            },
            {
                label: 'Transaksi Penjualan & Kasir',
                href: '/rilt/keuangan/transaksi-kasir',
                icon: LayoutDashboardIcon,
                permission: 'keuangan',
            },
            {
                label: 'Manajemen Keuangan',
                href: '/rilt/keuangan/manajemen',
                icon: LayoutDashboardIcon,
                permission: 'keuangan',
            },
            {
                label: 'Pengelolaan Kepegawaian (Payroll)',
                href: '/rilt/keuangan/kepegawaian',
                icon: UsersIcon,
                permission: 'keuangan',
            },
            {
                label: 'Laporan Keuangan Lengkap',
                href: '/rilt/keuangan/laporan',
                icon: FileHeartIcon,
                permission: 'keuangan',
            },
            {
                label: 'Data Tarif Tindakan',
                href: '/rilt/tindakan',
                icon: StethoscopeIcon,
                permission: 'data-tindakan',
            },
            {
                label: 'Data Jaminan',
                href: '/rilt/jaminan',
                icon: FileHeartIcon,
                permission: 'data-jaminan',
            },
        ],
    },
    // KEPEGAWAIAN
    {
        type: 'dropdown',
        key: 'kepegawaian',
        label: 'Kepegawaian',
        icon: UsersIcon,
        items: [
            {
                label: 'Data Pegawai',
                href: '/rilt/pegawai',
                active: ['/rilt/pegawai', '/rilt/pegawai/create', '/rilt/pegawai/edit/*'],
                icon: UsersIcon,
                permission: 'data-pegawai',
            },
            {
                label: 'Data Dokter',
                href: '/rilt/dokter',
                active: ['/rilt/dokter', '/rilt/dokter/create', '/rilt/dokter/edit/*'],
                icon: StethoscopeIcon,
                permission: ['data-dokter'],
            },
            {
                label: 'Data Perawat',
                href: '/rilt/perawat',
                active: ['/rilt/perawat', '/rilt/perawat/create', '/rilt/perawat/edit/*'],
                icon: UsersIcon,
                permission: 'data-perawat',
            },
            {
                label: 'Data Apoteker',
                href: '/rilt/apoteker',
                active: ['/rilt/apoteker', '/rilt/apoteker/create', '/rilt/apoteker/edit/*'],
                icon: PillIcon,
                permission: 'data-apoteker',
            },
        ],
    },
    // ABSENSI
    {
        type: 'dropdown',
        key: 'absensi',
        label: 'Absensi',
        icon: ActivityIcon,
        items: [
            {
                label: 'Proses Absensi',
                href: '/rilt/absensi-proses',
                icon: ActivityIcon,
                permission: 'data-absensi',
            },
            {
                label: 'Lokasi Saya',
                href: '/rilt/lokasi-saya',
                icon: GlobeIcon,
                permission: 'data-absensi',
            },
            {
                label: 'Lokasi Absensi',
                href: '/rilt/lokasi-absensi',
                icon: GlobeIcon,
                permission: 'data-absensi',
            },
            {
                label: 'Jadwal Absensi',
                href: '/rilt/shift-absensi',
                icon: LayoutDashboardIcon,
                permission: 'data-absensi',
            },
            {
                label: 'Absensi Pegawai',
                href: '/rilt/shift-pegawai',
                active: ['/rilt/shift-pegawai', '/rilt/shift-pegawai-edit'],
                icon: UsersIcon,
                permission: 'data-absensi',
            },
            {
                label: 'Laporan Absensi',
                href: '/rilt/laporan-absensi',
                icon: LayoutDashboardIcon,
                permission: 'data-absensi',
            },
            {
                label: 'Lembur',
                href: '/rilt/lembur-index',
                icon: ActivityIcon,
            },
            {
                label: 'Lembur Pegawai',
                href: '/rilt/lokasi-pegawai',
                icon: ActivityIcon,
                permission: 'data-absensi',
            },
            {
                label: 'Cuti',
                href: '/rilt/lokasi-index',
                icon: LayoutDashboardIcon,
            },
            {
                label: 'Cuti Pegawai',
                href: '/rilt/lokasi-pegawai',
                icon: LayoutDashboardIcon,
                permission: 'data-absensi',
            },
        ],
    },
    // APLICARES BPJS
    {
        type: 'dropdown',
        key: 'aplicares-bpjs',
        label: 'Aplicares BPJS',
        icon: GlobeIcon,
        permission: 'bpjs-antrian',
        items: [
            {
                label: 'Referensi Kelas',
                href: '/rilt/bpjs/aplicare/refkelas',
                icon: BedDoubleIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Ketersediaan Kamar',
                href: '/rilt/bpjs/aplicare/ketersediaankamar',
                icon: BedDoubleIcon,
                permission: 'bpjs-antrian',
            },
        ],
    },
    // ANTRIAN BPJS
    {
        type: 'dropdown',
        key: 'antrian-bpjs',
        label: 'Antrian BPJS',
        icon: GlobeIcon,
        permission: 'bpjs-antrian',
        items: [
            {
                label: 'Poliklinik',
                href: '/rilt/bpjs/antrian/refpoliklinik',
                icon: HomeIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Dokter',
                href: '/rilt/bpjs/antrian/refdokter',
                icon: StethoscopeIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Jadwal Dokter',
                href: '/rilt/bpjs/antrian/refjadwaldokter',
                icon: LayoutDashboardIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Poliklinik Fingerprint',
                href: '/rilt/bpjs/antrian/refpoliklinik-fingerprint',
                icon: HomeIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Peserta Fingerprint',
                href: '/rilt/bpjs/antrian/refpeserta-fingerprint',
                icon: UsersIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'List Taskid',
                href: '/rilt/bpjs/antrian/listtaskid',
                icon: ActivityIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Dasboard Tanggal',
                href: '/rilt/bpjs/antrian/dashboardtanggal',
                icon: LayoutDashboardIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Dashboard Bulan',
                href: '/rilt/bpjs/antrian/dashboardbulan',
                icon: LayoutDashboardIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Antrian Per Tanggal',
                href: '/rilt/bpjs/antrian/antreantanggal',
                icon: LayoutDashboardIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Antrian Per Kodebooking',
                href: '/rilt/bpjs/antrian/antreankodebooking/*',
                active: ['/rilt/bpjs/antrian/antreankodebooking/*'],
                icon: LayoutDashboardIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Antrian Belum Dilayani',
                href: '/rilt/bpjs/antrian/antreanbelumlayani',
                icon: LayoutDashboardIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Antrian Per Dokter',
                href: '/rilt/bpjs/antrian/antreandokter',
                icon: StethoscopeIcon,
                permission: 'bpjs-antrian',
            },
            {
                label: 'Pengaturan Antrian BPJS',
                href: '/rilt/bpjs/antrian/pengaturan',
                icon: SettingsIcon,
                permission: 'bpjs-antrian',
            },
        ],
    },
    // VCLAIM BPJS
    {
        type: 'dropdown',
        key: 'vclaim-bpjs',
        label: 'VClaim BPJS',
        icon: GlobeIcon,
        permission: 'bpjs-vclaim',
        items: [
            {
                label: 'Lembar Pengajuan Klaim',
                href: '/rilt/lpk',
                icon: FileHeartIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'Monitoring Data Kunjungan',
                href: '/rilt/bpjs/vclaim/monitoring-data-kunjungan',
                icon: LayoutDashboardIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'Monitoring Data Klaim',
                href: '/rilt/bpjs/vclaim/monitoring-data-klaim',
                icon: LayoutDashboardIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'Monitoring Pelayanan Peserta',
                href: '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta',
                icon: UsersIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'Monitoring Klaim Jasa Raharja',
                href: '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja',
                icon: LayoutDashboardIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'Peserta BPJS',
                href: '/rilt/bpjs/vclaim/peserta-bpjs',
                icon: UsersIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'PRB',
                href: '/rilt/vclaim/prb',
                icon: PillIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'Referensi',
                href: '/rilt/bpjs/vclaim/referensi',
                icon: InfoIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'Surat Kontrol',
                href: '/rilt/bpjs/vclaim/surat-kontrol',
                icon: FileHeartIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'Rujukan',
                href: '/rilt/bpjs/vclaim/rujukan',
                icon: FileHeartIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'SEP',
                href: '/rilt/bpjs/vclaim/sep',
                icon: FileHeartIcon,
                permission: 'bpjs-vclaim',
            },
            {
                label: 'Pengaturan Vclaim BPJS',
                href: '/rilt/bpjs/vclaim/pengaturan',
                icon: SettingsIcon,
                permission: 'bpjs-vclaim',
            },
        ],
    },
    // SATU SEHAT
    {
        type: 'dropdown',
        key: 'satusehat',
        label: 'Satu Sehat',
        icon: GlobeIcon,
        permission: ['satusehat'],
        items: [
            {
                label: 'Data Master FHIR',
                href: '/rilt/satusehat/master-resource',
                icon: LayoutDashboardIcon,
                permission: ['satusehat'],
            },
            {
                label: 'Patient',
                href: '/rilt/satusehat/patient',
                icon: UsersIcon,
                permission: ['satusehat'],
            },
            {
                label: 'Practitioner',
                href: '/rilt/satusehat/practitioner',
                icon: StethoscopeIcon,
                permission: ['satusehat'],
            },
            {
                label: 'Organization',
                href: '/rilt/satusehat/organization',
                icon: HomeIcon,
                permission: ['satusehat'],
            },
            {
                label: 'Location',
                href: '/rilt/satusehat/location',
                icon: GlobeIcon,
                permission: ['satusehat'],
            },
            {
                label: 'Encounter',
                href: '/rilt/satusehat/encounter',
                active: ['/rilt/satusehat/encounter', '/rilt/satusehat/encounter/*'],
                icon: ActivityIcon,
                permission: ['satusehat'],
            },
            {
                label: 'Condition',
                href: '/rilt/satusehat/condition',
                icon: FileHeartIcon,
                permission: ['satusehat'],
            },
            {
                label: 'Pengaturan Satu Sehat',
                href: '/rilt/satusehat/pengaturan',
                icon: SettingsIcon,
                permission: 'satusehat',
            },
        ],
    },
    // KODE MEDIS
    {
        type: 'dropdown',
        key: 'kode-medis',
        label: 'Kode Medis',
        icon: InfoIcon,
        permission: ['inacbg'],
        items: [
            {
                label: 'Referensi Kode Medis',
                href: '/rilt/kodemedis/referensi',
                icon: InfoIcon,
            },
            {
                label: 'Pengaturan Kode Medis',
                href: '/rilt/kodemedis/pengaturan',
                icon: SettingsIcon,
            },
        ],
    },
    // TERMINOLOGI
    {
        type: 'dropdown',
        key: 'terminologi',
        label: 'Terminologi',
        icon: FileHeartIcon,
        items: [
            {
                label: 'SNOMED CT',
                href: '/rilt/terminologi/snomed',
                icon: FileHeartIcon,
            },
            {
                label: 'KFA',
                href: '/rilt/terminologi/kfa',
                icon: FileHeartIcon,
            },
            {
                label: 'LOINC',
                href: '/rilt/terminologi/loinc',
                icon: FileHeartIcon,
            },
            {
                label: 'KPTL',
                href: '/rilt/terminologi/kptl',
                icon: FileHeartIcon,
            },
            {
                label: 'ICD-10',
                href: '/rilt/terminologi/icd-10',
                icon: FileHeartIcon,
            },
            {
                label: 'ICD-9',
                href: '/rilt/terminologi/icd-9',
                icon: FileHeartIcon,
            },
        ],
    },
    // INACBG
    {
        type: 'dropdown',
        key: 'inacbg',
        label: 'INACBG',
        icon: GlobeIcon,
        permission: ['inacbg'],
        items: [
            {
                label: 'Token',
                href: '/rilt/inacbg/token',
                icon: SettingsIcon,
                permission: ['inacbg'],
            },
        ],
    },
    // PENGATURAN ADMIN
    {
        type: 'dropdown',
        key: 'pengaturan',
        label: 'Pengaturan',
        icon: SettingsIcon,
        permission: 'admin',
        items: [
            {
                type: 'dropdown',
                key: 'pengaturan-igd',
                label: 'Pengaturan Gawat Darurat',
                icon: SirenIcon,
                permission: 'admin',
                items: [],
            },
            {
                label: 'User',
                href: '/rilt/user',
                icon: UsersIcon,
                permission: 'admin',
            },
            {
                label: 'Pengaturan Aplikasi',
                href: '/rilt/pengaturan-aplikasi',
                icon: SettingsIcon,
                permission: 'admin',
            },
            {
                label: 'Log Viewer',
                href: '/rilt/log-viewer',
                icon: FileHeartIcon,
                permission: 'admin',
            },
            {
                label: 'Log Aktifitas',
                href: '/rilt/log-aktifitas',
                icon: ActivityIcon,
                permission: 'admin',
            },
            {
                label: 'Monitoring Performa',
                href: '/rilt/monitoring-performa',
                icon: ActivityIcon,
                permission: 'admin',
            },
            {
                label: 'Health Check',
                href: '/rilt/health-check',
                icon: ActivityIcon,
                permission: 'admin',
            },
            {
                label: 'Backup Sistem',
                href: '/rilt/backup-sistem',
                icon: FileHeartIcon,
                permission: 'admin',
            },
            {
                label: 'Pengetesan Aplikasi',
                href: '/rilt/pengetesan-aplikasi',
                icon: FlaskConicalIcon,
                permission: 'admin',
            },
            {
                label: 'Pengetesan Database',
                href: '/rilt/pengetesan-database',
                icon: LayoutDashboardIcon,
                permission: 'admin',
            },
        ],
    },
    // PROFIL
    {
        type: 'link',
        label: 'Profil',
        href: '/rilt/profil',
        icon: UsersIcon,
    },
];
