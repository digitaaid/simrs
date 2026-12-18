export interface AuthUser {
    id: number;
    name: string;
    email: string;
    roles: string[];
    permissions: string[];
}

export interface FlashMessages {
    success?: string | null;
    error?: string | null;
    warning?: string | null;
    info?: string | null;
}

export interface AdminLteConfig {
    title: string;
    titlePrefix: string;
    titlePostfix: string;
    logo: string;
    logoImg: string;
    logoImgAlt: string;
    layoutBoxed: boolean;
    layoutFixedSidebar: boolean;
    layoutFixedNavbar: boolean;
    layoutDarkMode: boolean;
    classesBody: string;
    classesSidebar: string;
    classesTopnav: string;
    sidebarMini: 'lg' | 'md' | boolean;
    sidebarCollapse: boolean;
    sidebarCollapseRemember: boolean;
    sidebarCollapseRememberNoTransition: boolean;
    sidebarNavAccordion: boolean;
    sidebarNavAnimationSpeed: number;
}

export interface SharedProps {
    appName: string;
    adminlte?: AdminLteConfig;
    auth: {
        user: AuthUser | null;
    };
    flash: FlashMessages;
    errors?: Record<string, string | string[]>;
    [key: string]: unknown;
}
