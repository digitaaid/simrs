import React from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    InfoIcon,
    XCircleIcon,
    XIcon,
} from '@/components/layout/Icons';
import type { RiltToastType } from '@/lib/toast';

export interface ToastState {
    id: number;
    type: RiltToastType;
    message: string;
}

interface ToastContainerProps {
    toast: ToastState | null;
    onClose: () => void;
}

export function ToastContainer({ toast, onClose }: ToastContainerProps) {
    if (!toast) {
        return null;
    }

    const colorClass =
        toast.type === 'success'
            ? 'border-emerald-600 bg-emerald-600 text-white'
            : toast.type === 'error'
              ? 'border-red-600 bg-red-600 text-white'
              : toast.type === 'warning'
                ? 'border-amber-500 bg-amber-500 text-white'
                : 'border-sky-600 bg-sky-600 text-white';

    const title =
        toast.type === 'success'
            ? 'Berhasil'
            : toast.type === 'error'
              ? 'Gagal'
              : toast.type === 'warning'
                ? 'Peringatan'
                : 'Informasi';

    return (
        <div
            role="alert"
            className={`fixed top-3 right-3 left-3 z-[70] flex items-start gap-2.5 rounded-lg border px-4 py-3 text-xs shadow-lg transition-all sm:top-4 sm:right-4 sm:left-auto sm:w-full sm:max-w-sm ${colorClass}`}
        >
            {toast.type === 'success' && <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0" />}
            {toast.type === 'error' && <XCircleIcon className="mt-0.5 h-4 w-4 shrink-0" />}
            {toast.type === 'warning' && <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />}
            {toast.type === 'info' && <InfoIcon className="mt-0.5 h-4 w-4 shrink-0" />}
            <div className="min-w-0 flex-1">
                <div className="font-bold">{title}</div>
                <div className="mt-0.5 break-words whitespace-pre-line opacity-95">
                    {toast.message}
                </div>
            </div>
            <button
                type="button"
                onClick={onClose}
                className="shrink-0 rounded p-0.5 opacity-80 hover:bg-white/20 hover:opacity-100"
                aria-label="Tutup notifikasi"
            >
                <XIcon className="h-3.5 w-3.5" />
            </button>
        </div>
    );
}
