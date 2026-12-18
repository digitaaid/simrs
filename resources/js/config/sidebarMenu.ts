import type { ComponentType } from 'react';
import {
    ActivityIcon,
    BedDoubleIcon,
    FileHeartIcon,
    FlaskConicalIcon,
    GlobeIcon,
    HomeIcon,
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
 * Konfigurasi menu sidebar untuk halaman React / Inertia (RILT).
 * Menyerupai struktur `menu` pada `config/adminlte.php`.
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
        inertia: true,
    },
    {
        type: 'dropdown',
        key: 'dashboard',
        label: 'Dashboard',
        icon: LayoutDashboardIcon,
        items: [
            {
                label: 'Dashboard Utama',
                href: '/home',
                icon: HomeIcon,
                inertia: false,
            },
        ],
    },
    {
        type: 'dropdown',
        key: 'antrian',
        label: 'Antrian',
        icon: UsersIcon,
        permission: 'rajal-pendaftaran',
        items: [
            {
                label: 'Anjungan Antrian',
                href: '/anjunganantrian',
                icon: MonitorIcon,
                inertia: false,
                permission: 'rajal-pendaftaran',
            },
            {
                label: 'Display Antrian',
                href: '/displayantrian',
                icon: MonitorIcon,
                inertia: false,
                permission: 'rajal-pendaftaran',
            },
            {
                label: 'Dashboard Rawat Jalan',
                href: '/dashboard',
                icon: ActivityIcon,
                inertia: false,
                permission: 'rajal-pendaftaran',
            },
        ],
    },
    {
        type: 'dropdown',
        key: 'rajal',
        label: 'Pelayanan Rawat Jalan',
        icon: StethoscopeIcon,
        items: [
            {
                label: 'Pendaftaran Rajal',
                href: '/rajal/pendaftaran',
                icon: UserPlusIcon,
                inertia: false,
                active: ['/rajal/pendaftaran', '/rajal/pendaftaran/proses/*'],
                permission: 'rajal-pendaftaran',
            },
            {
                label: 'Keperawatan Rajal',
                href: '/rajal/keperawatan',
                icon: ActivityIcon,
                inertia: false,
                active: ['/rajal/keperawatan', '/rajal/keperawatan/*'],
                permission: 'rajal-keperawatan',
            },
            {
                label: 'Pemeriksaan Rajal',
                href: '/rajal/pemeriksaan',
                icon: StethoscopeIcon,
                inertia: false,
                active: ['/rajal/pemeriksaan', '/rajal/pemeriksaan/proses/*'],
                permission: 'rajal-pemeriksaan',
            },
        ],
    },
    {
        type: 'dropdown',
        key: 'igd',
        label: 'Pelayanan IGD',
        icon: SirenIcon,
        items: [
            {
                label: 'Pendaftaran IGD',
                href: '/igd/pendaftaran',
                icon: UserPlusIcon,
                inertia: false,
                permission: 'igd-pendaftaran',
            },
            {
                label: 'Pemeriksaan IGD',
                href: '/igd/pemeriksaan',
                icon: StethoscopeIcon,
                inertia: false,
                permission: 'igd-pemeriksaan',
            },
        ],
    },
    {
        type: 'dropdown',
        key: 'ranap',
        label: 'Pelayanan Rawat Inap',
        icon: BedDoubleIcon,
        items: [
            {
                label: 'Kunjungan Ranap',
                href: '/ranap/kunjungan',
                icon: BedDoubleIcon,
                inertia: false,
                permission: 'ranap-pendaftaran',
            },
        ],
    },
    {
        type: 'dropdown',
        key: 'penunjang',
        label: 'Penunjang & Farmasi',
        icon: FlaskConicalIcon,
        items: [
            {
                label: 'Laboratorium',
                href: '/lab/pemeriksaan',
                icon: FlaskConicalIcon,
                inertia: false,
                permission: 'lab-pemeriksaan',
            },
            {
                label: 'Farmasi',
                href: '/farmasi/resep',
                icon: PillIcon,
                inertia: false,
                permission: 'farmasi-resep',
            },
        ],
    },
    {
        type: 'dropdown',
        key: 'erm',
        label: 'Rekam Medis',
        icon: FileHeartIcon,
        items: [
            {
                label: 'Pasien',
                href: '/pasien',
                icon: UsersIcon,
                inertia: false,
                permission: 'pasien',
            },
        ],
    },
    {
        type: 'dropdown',
        key: 'pengaturan',
        label: 'Pengaturan',
        icon: SettingsIcon,
        items: [
            {
                label: 'Log Aktifitas',
                href: '/user/log-aktifitas',
                icon: ActivityIcon,
                inertia: false,
                permission: 'user',
            },
        ],
    },
];
