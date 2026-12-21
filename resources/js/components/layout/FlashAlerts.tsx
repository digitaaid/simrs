import React from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    InfoIcon,
    XCircleIcon,
} from '@/components/layout/Icons';
import type { FlashMessages } from '@/types';

interface FlashAlertsProps {
    flash?: FlashMessages;
}

export function FlashAlerts({ flash }: FlashAlertsProps) {
    if (!flash) {
        return null;
    }

    return (
        <>
            {flash.success && (
                <div className="mb-4 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-medium text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-950/50 dark:text-emerald-300">
                    <CheckCircle2Icon className="h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
                    <span>{flash.success}</span>
                </div>
            )}
            {flash.error && (
                <div className="mb-4 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs font-medium text-red-800 dark:border-red-800/60 dark:bg-red-950/50 dark:text-red-300">
                    <XCircleIcon className="h-4 w-4 shrink-0 text-red-600 dark:text-red-400" />
                    <span>{flash.error}</span>
                </div>
            )}
            {flash.warning && (
                <div className="mb-4 flex items-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs font-medium text-amber-800 dark:border-amber-800/60 dark:bg-amber-950/50 dark:text-amber-300">
                    <AlertTriangleIcon className="h-4 w-4 shrink-0 text-amber-600 dark:text-amber-400" />
                    <span>{flash.warning}</span>
                </div>
            )}
            {flash.info && (
                <div className="mb-4 flex items-center gap-2 rounded-lg border border-sky-200 bg-sky-50 px-4 py-2.5 text-xs font-medium text-sky-800 dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300">
                    <InfoIcon className="h-4 w-4 shrink-0 text-sky-600 dark:text-sky-400" />
                    <span>{flash.info}</span>
                </div>
            )}
        </>
    );
}
