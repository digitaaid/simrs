export type RiltToastType = 'success' | 'error' | 'warning' | 'info';

export interface RiltToastPayload {
    type: RiltToastType;
    message: string;
}

export const RILT_TOAST_EVENT = 'rilt:toast';

export function showRiltToast(type: RiltToastType, message: string): void {
    if (typeof window === 'undefined' || !message.trim()) {
        return;
    }

    window.dispatchEvent(
        new CustomEvent<RiltToastPayload>(RILT_TOAST_EVENT, {
            detail: { type, message },
        }),
    );
}
