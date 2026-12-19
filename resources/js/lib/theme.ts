import { useCallback, useEffect, useState } from 'react';

export type ThemeMode = 'light' | 'dark' | 'system';

export const THEME_STORAGE_KEY = 'simrs.rilt.theme';
const THEME_CHANGE_EVENT = 'simrs:theme-change';

export function getStoredTheme(): ThemeMode {
    if (typeof window === 'undefined') {
        return 'light';
    }
    try {
        const stored = window.localStorage.getItem(THEME_STORAGE_KEY);
        if (stored === 'light' || stored === 'dark' || stored === 'system') {
            return stored;
        }
    } catch {
        // Ignore storage errors
    }
    return 'light';
}

export function resolveIsDark(theme: ThemeMode): boolean {
    if (theme === 'dark') {
        return true;
    }
    if (theme === 'system' && typeof window !== 'undefined') {
        return window.matchMedia('(prefers-color-scheme: dark)').matches;
    }
    return false;
}

export function applyTheme(theme: ThemeMode): void {
    if (typeof document === 'undefined') {
        return;
    }
    document.documentElement.classList.toggle('dark', resolveIsDark(theme));
}

export function useTheme() {
    const [theme, setThemeState] = useState<ThemeMode>(() => getStoredTheme());
    const [isDark, setIsDark] = useState<boolean>(() => resolveIsDark(getStoredTheme()));

    const updateState = useCallback((nextTheme: ThemeMode) => {
        setThemeState(nextTheme);
        setIsDark(resolveIsDark(nextTheme));
        applyTheme(nextTheme);
    }, []);

    const setTheme = useCallback(
        (nextTheme: ThemeMode) => {
            try {
                window.localStorage.setItem(THEME_STORAGE_KEY, nextTheme);
            } catch {
                // Ignore storage errors
            }
            updateState(nextTheme);
            window.dispatchEvent(new CustomEvent<ThemeMode>(THEME_CHANGE_EVENT, { detail: nextTheme }));
        },
        [updateState],
    );

    const toggleTheme = useCallback(() => {
        setTheme(isDark ? 'light' : 'dark');
    }, [isDark, setTheme]);

    useEffect(() => {
        applyTheme(theme);

        const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        const handleMediaChange = () => {
            if (getStoredTheme() === 'system') {
                updateState('system');
            }
        };

        const handleThemeEvent = (event: Event) => {
            const nextTheme = (event as CustomEvent<ThemeMode>).detail;
            if (nextTheme) {
                updateState(nextTheme);
            }
        };

        const handleStorage = (event: StorageEvent) => {
            if (event.key === THEME_STORAGE_KEY) {
                updateState(getStoredTheme());
            }
        };

        mediaQuery.addEventListener('change', handleMediaChange);
        window.addEventListener(THEME_CHANGE_EVENT, handleThemeEvent);
        window.addEventListener('storage', handleStorage);

        return () => {
            mediaQuery.removeEventListener('change', handleMediaChange);
            window.removeEventListener(THEME_CHANGE_EVENT, handleThemeEvent);
            window.removeEventListener('storage', handleStorage);
        };
    }, [theme, updateState]);

    return { theme, isDark, setTheme, toggleTheme };
}
