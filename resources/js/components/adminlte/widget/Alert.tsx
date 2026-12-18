import React, { useState } from 'react';
import { XIcon } from '@/components/layout/Icons';
import {
    type AdminlteTheme,
    ALERT_THEME_CLASSES,
    cn,
    renderAdminlteIcon,
} from '../theme';

export interface AdminlteAlertProps {
    theme?: AdminlteTheme;
    title?: React.ReactNode;
    icon?: React.ReactNode | string;
    dismissable?: boolean;
    onDismiss?: () => void;
    className?: string;
    children?: React.ReactNode;
}

export function Alert({
    theme = 'default',
    title,
    icon,
    dismissable = false,
    onDismiss,
    className,
    children,
}: AdminlteAlertProps) {
    const [dismissed, setDismissed] = useState(false);

    if (dismissed) {
        return null;
    }

    const handleClose = () => {
        setDismissed(true);
        onDismiss?.();
    };

    return (
        <div
            role="alert"
            className={cn(
                'relative flex items-start gap-3 rounded-xl border px-4 py-3 text-xs shadow-2xs',
                ALERT_THEME_CLASSES[theme],
                className,
            )}
        >
            {icon && (
                <div className="mt-0.5 shrink-0 text-sm">
                    {renderAdminlteIcon(icon)}
                </div>
            )}

            <div className="min-w-0 flex-1 space-y-1">
                {title && <h5 className="text-sm font-semibold">{title}</h5>}
                {children && <div className="leading-relaxed">{children}</div>}
            </div>

            {dismissable && (
                <button
                    type="button"
                    onClick={handleClose}
                    aria-label="Tutup peringatan"
                    className="shrink-0 rounded-md p-1 opacity-70 transition hover:bg-black/10 hover:opacity-100 dark:hover:bg-white/10"
                >
                    <XIcon className="h-3.5 w-3.5" />
                </button>
            )}
        </div>
    );
}
