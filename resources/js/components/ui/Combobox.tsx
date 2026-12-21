import React, { useEffect, useMemo, useRef, useState } from 'react';
import { ChevronDownIcon, SearchIcon, XIcon } from '@/components/layout/Icons';

export interface ComboboxOption {
    value: string | number;
    label: string;
    description?: string;
    disabled?: boolean;
}

interface ComboboxProps {
    id?: string;
    value: string | number | null | undefined;
    options: ComboboxOption[];
    onChange: (value: string, option?: ComboboxOption) => void;
    onSearchChange?: (query: string) => void;
    placeholder?: string;
    searchPlaceholder?: string;
    emptyText?: string;
    loading?: boolean;
    disabled?: boolean;
    clearable?: boolean;
    hasError?: boolean;
    className?: string;
}

export function Combobox({
    id,
    value,
    options,
    onChange,
    onSearchChange,
    placeholder = 'Pilih opsi...',
    searchPlaceholder = 'Ketik untuk mencari...',
    emptyText = 'Tidak ada data yang cocok.',
    loading = false,
    disabled = false,
    clearable = true,
    hasError = false,
    className = '',
}: ComboboxProps) {
    const containerRef = useRef<HTMLDivElement>(null);
    const searchRef = useRef<HTMLInputElement>(null);

    const [open, setOpen] = useState(false);
    const [query, setQuery] = useState('');
    const [highlighted, setHighlighted] = useState(0);

    const selectedOption = useMemo(
        () => options.find((opt) => String(opt.value) === String(value ?? '')),
        [options, value],
    );

    const filteredOptions = useMemo(() => {
        if (onSearchChange || !query.trim()) {
            return options;
        }
        const q = query.trim().toLowerCase();
        return options.filter(
            (opt) =>
                opt.label.toLowerCase().includes(q) ||
                (opt.description?.toLowerCase().includes(q) ?? false),
        );
    }, [options, query, onSearchChange]);

    useEffect(() => {
        setHighlighted(0);
    }, [query, open]);

    useEffect(() => {
        if (open) {
            window.setTimeout(() => searchRef.current?.focus(), 0);
        } else {
            setQuery('');
        }
    }, [open]);

    useEffect(() => {
        if (!open) return;
        const handleOutside = (e: MouseEvent) => {
            if (containerRef.current && !containerRef.current.contains(e.target as Node)) {
                setOpen(false);
            }
        };
        document.addEventListener('mousedown', handleOutside);
        return () => document.removeEventListener('mousedown', handleOutside);
    }, [open]);

    const handleKeyDown = (e: React.KeyboardEvent<HTMLInputElement>) => {
        if (e.key === 'Escape') {
            setOpen(false);
            return;
        }
        if (filteredOptions.length === 0) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            setHighlighted((prev) => (prev + 1) % filteredOptions.length);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            setHighlighted((prev) => (prev - 1 + filteredOptions.length) % filteredOptions.length);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            const chosen = filteredOptions[highlighted];
            if (chosen && !chosen.disabled) {
                onChange(String(chosen.value), chosen);
                setOpen(false);
            }
        }
    };

    const borderClass = hasError
        ? 'border-rose-400 focus-within:border-rose-500 focus-within:ring-rose-500 dark:border-rose-600'
        : 'border-slate-300 focus-within:border-brand focus-within:ring-brand-ring dark:border-slate-700';

    return (
        <div ref={containerRef} className={`relative ${className}`}>
            <div
                className={`flex min-h-11 w-full items-center rounded-lg border bg-white pr-2 pl-3 transition focus-within:ring-1 dark:bg-slate-800 sm:min-h-9 ${borderClass} ${
                    disabled ? 'cursor-not-allowed bg-slate-100 opacity-70 dark:bg-slate-900' : ''
                }`}
            >
                <button
                    id={id}
                    type="button"
                    disabled={disabled}
                    aria-expanded={open}
                    onClick={() => setOpen((prev) => !prev)}
                    className="flex min-w-0 flex-1 cursor-pointer items-center justify-between gap-2 py-1.5 text-left text-base text-slate-900 focus:outline-none disabled:cursor-not-allowed dark:text-slate-100 sm:text-xs"
                >
                    <span
                        className={
                            selectedOption
                                ? 'truncate font-medium'
                                : 'truncate text-slate-400'
                        }
                    >
                        {selectedOption ? selectedOption.label : placeholder}
                    </span>
                    <ChevronDownIcon
                        className={`h-3.5 w-3.5 shrink-0 text-slate-400 transition-transform ${
                            open ? 'rotate-180' : ''
                        }`}
                    />
                </button>

                {clearable && selectedOption && !disabled && (
                    <button
                        type="button"
                        onClick={() => {
                            onChange('', undefined);
                            setOpen(false);
                        }}
                        aria-label="Hapus pilihan"
                        className="ml-1 rounded p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                    >
                        <XIcon className="h-3.5 w-3.5" />
                    </button>
                )}
            </div>

            {open && !disabled && (
                <div className="absolute right-0 left-0 z-50 mt-1.5 overflow-hidden rounded-xl border border-line bg-surface shadow-xl">
                    <div className="flex items-center gap-2 border-b border-line px-2.5 py-2">
                        <SearchIcon className="h-3.5 w-3.5 shrink-0 text-slate-400" />
                        <input
                            ref={searchRef}
                            type="text"
                            value={query}
                            onChange={(e) => {
                                setQuery(e.target.value);
                                onSearchChange?.(e.target.value);
                            }}
                            onKeyDown={handleKeyDown}
                            placeholder={searchPlaceholder}
                            className="w-full bg-transparent text-xs text-slate-900 placeholder:text-slate-400 focus:outline-none dark:text-slate-100"
                        />
                    </div>

                    <ul className="max-h-60 overflow-y-auto py-1 text-xs">
                        {loading ? (
                            <li className="px-3 py-4 text-center text-slate-400">Memuat data...</li>
                        ) : filteredOptions.length === 0 ? (
                            <li className="px-3 py-4 text-center text-slate-400">{emptyText}</li>
                        ) : (
                            filteredOptions.map((opt, idx) => {
                                const isSelected = String(opt.value) === String(value ?? '');
                                const isHighlighted = idx === highlighted;

                                return (
                                    <li key={String(opt.value)}>
                                        <button
                                            type="button"
                                            disabled={opt.disabled}
                                            onMouseEnter={() => setHighlighted(idx)}
                                            onClick={() => {
                                                if (opt.disabled) return;
                                                onChange(String(opt.value), opt);
                                                setOpen(false);
                                            }}
                                            className={`flex w-full cursor-pointer flex-col px-3 py-2 text-left transition disabled:cursor-not-allowed disabled:opacity-45 ${
                                                isSelected
                                                    ? 'bg-brand-soft font-semibold text-brand-soft-text'
                                                    : isHighlighted
                                                      ? 'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-slate-100'
                                                      : 'text-slate-700 dark:text-slate-200'
                                            }`}
                                        >
                                            <span className="truncate">{opt.label}</span>
                                            {opt.description && (
                                                <span className="truncate text-[11px] font-normal text-slate-500 dark:text-slate-400">
                                                    {opt.description}
                                                </span>
                                            )}
                                        </button>
                                    </li>
                                );
                            })
                        )}
                    </ul>
                </div>
            )}
        </div>
    );
}
