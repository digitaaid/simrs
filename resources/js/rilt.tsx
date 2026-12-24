import '../css/rilt.css';

import { createInertiaApp, router } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import {
    getCurrentRiltPageTitle,
    getLastRiltToastTimestamp,
    showRiltToast,
} from '@/lib/toast';

const appName = import.meta.env.VITE_APP_NAME || 'SIMRS';

function resolveLoadedPageLabel(props: Record<string, unknown>): string {
    const appLayoutTitle = getCurrentRiltPageTitle();
    if (appLayoutTitle) {
        return appLayoutTitle;
    }

    if (typeof document === 'undefined') {
        return '';
    }

    let label = document.title.trim();
    const adminlte = (props.adminlte ?? {}) as Record<string, unknown>;
    const prefix = typeof adminlte.titlePrefix === 'string' ? adminlte.titlePrefix : '';
    const postfix = typeof adminlte.titlePostfix === 'string' ? adminlte.titlePostfix : '';
    const suffix = ` - ${appName}`;

    if (label.endsWith(suffix)) {
        label = label.slice(0, -suffix.length).trim();
    }
    if (prefix && label.startsWith(prefix)) {
        label = label.slice(prefix.length).trim();
    }
    if (postfix && label.endsWith(postfix)) {
        label = label.slice(0, -postfix.length).trim();
    }

    return label;
}

const MUTATION_METHODS = new Set(['post', 'put', 'patch', 'delete']);

let activeVisitStartAt = 0;
let activeVisitMethod = 'get';

router.on('start', (event) => {
    if (event.detail.visit.prefetch) {
        return;
    }
    activeVisitStartAt = Date.now();
    activeVisitMethod = String(event.detail.visit.method ?? 'get').toLowerCase();
});

router.on('success', (event) => {
    const visitStartedAt = activeVisitStartAt;
    const isMutation = MUTATION_METHODS.has(activeVisitMethod);
    const page = event.detail.page;
    const props = (page.props ?? {}) as Record<string, unknown>;
    const flash = (props.flash ?? {}) as Record<string, unknown>;
    const errors = (props.errors ?? {}) as Record<string, unknown>;
    const errorMsg = typeof props.errorMsg === 'string' ? props.errorMsg.trim() : '';

    const hasFlash = Boolean(flash.error || flash.warning || flash.success || flash.info);
    const hasErrors = Object.keys(errors).length > 0;

    if (hasFlash || hasErrors) {
        return;
    }

    // Defer to next tick so page-level onSuccess / showRiltToast takes precedence.
    window.setTimeout(() => {
        if (getLastRiltToastTimestamp() >= visitStartedAt) {
            return;
        }
        if (errorMsg) {
            showRiltToast('error', errorMsg);
            return;
        }
        if (!isMutation) {
            return;
        }
        const pageLabel = resolveLoadedPageLabel(props);
        showRiltToast(
            'success',
            pageLabel ? `Data ${pageLabel} berhasil diproses.` : 'Proses berhasil.',
        );
    }, 0);
});

router.on('networkError', () => {
    showRiltToast('error', 'Gagal terhubung ke server. Periksa koneksi Anda.');
});

router.on('httpException', () => {
    showRiltToast('error', 'Terjadi kesalahan saat memproses data.');
});

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.tsx`,
            import.meta.glob('./pages/**/*.tsx'),
        ) as Promise<any>,
    setup({ el, App, props }) {
        if (!el) {
            return;
        }

        createRoot(el).render(
            <StrictMode>
                <App {...props} />
            </StrictMode>,
        );
    },
    progress: {
        color: '#0f766e',
    },
});
