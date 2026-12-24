export type RiltToastType = 'success' | 'error' | 'warning' | 'info';

export interface RiltToastPayload {
    type: RiltToastType;
    message: string;
}

export const RILT_TOAST_EVENT = 'rilt:toast';

let lastToastTimestamp = 0;
let currentPageTitle = '';

export function setCurrentRiltPageTitle(title: string): void {
    currentPageTitle = title.trim();
}

export function getCurrentRiltPageTitle(): string {
    return currentPageTitle;
}

export function markRiltToastShown(): void {
    lastToastTimestamp = Date.now();
}

export function getLastRiltToastTimestamp(): number {
    return lastToastTimestamp;
}

export function showRiltToast(type: RiltToastType, message: string): void {
    if (typeof window === 'undefined' || !message.trim()) {
        return;
    }

    markRiltToastShown();
    window.dispatchEvent(
        new CustomEvent<RiltToastPayload>(RILT_TOAST_EVENT, {
            detail: { type, message },
        }),
    );
}
