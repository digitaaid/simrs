import React, { useEffect, useMemo, useRef, useState } from 'react';
import { ChevronDownIcon, SearchIcon, XIcon } from '@/components/layout/Icons';
import { cn } from '../theme';
import { InputGroup, INPUT_SIZE_CLASSES, type InputGroupBaseProps } from './InputGroup';
import { type AdminlteOptionsSource, normalizeOptions } from './Options';

export interface AdminlteSelect2Props extends InputGroupBaseProps {
    options: AdminlteOptionsSource;
    value?: string | number | Array<string | number>;
    defaultValue?: string | number | Array<string | number>;
    onChange?: (value: string | string[]) => void;
    multiple?: boolean;
    placeholder?: string;
    allowClear?: boolean;
    searchable?: boolean;
    disabled?: boolean;
    showTick?: boolean;
    emptyText?: string;
}

export function Select2({
    id,
    name,
    label,
    required,
    hint,
    error,
    disableFeedback,
    igSize = 'md',
    fgroupClass,
    labelClass,
    igroupClass,
    prependSlot,
    appendSlot,
    bottomSlot,
    options,
    value,
    defaultValue,
    onChange,
    multiple = false,
    placeholder = 'Pilih opsi...',
    allowClear = true,
    searchable = true,
    disabled = false,
    showTick = true,
    emptyText = 'Tidak ada opsi yang cocok.',
}: AdminlteSelect2Props) {
    const items = useMemo(() => normalizeOptions(options), [options]);
    const isControlled = value !== undefined;

    const [internalValue, setInternalValue] = useState<string[]>(() => {
        if (defaultValue === undefined) {
            return [];
        }
        return Array.isArray(defaultValue)
            ? defaultValue.map(String)
            : [String(defaultValue)];
    });

    const selectedValues: string[] = useMemo(() => {
        if (!isControlled) {
            return internalValue;
        }
        if (value === undefined || value === null || value === '') {
            return [];
        }
        return Array.isArray(value) ? value.map(String) : [String(value)];
    }, [isControlled, internalValue, value]);

    const [open, setOpen] = useState(false);
    const [query, setQuery] = useState('');
    const containerRef = useRef<HTMLDivElement>(null);

    useEffect(() => {
        if (!open) {
            return;
        }
        const handleOutside = (event: MouseEvent) => {
            if (
                containerRef.current &&
                !containerRef.current.contains(event.target as Node)
            ) {
                setOpen(false);
            }
        };
        document.addEventListener('mousedown', handleOutside);
        return () => document.removeEventListener('mousedown', handleOutside);
    }, [open]);

    const filteredItems = useMemo(() => {
        const q = query.trim().toLowerCase();
        if (!q) {
            return items;
        }
        return items.filter((item) => item.label.toLowerCase().includes(q));
    }, [items, query]);

    const commitValue = (nextValues: string[]) => {
        if (!isControlled) {
            setInternalValue(nextValues);
        }
        if (multiple) {
            onChange?.(nextValues);
        } else {
            onChange?.(nextValues[0] ?? '');
        }
    };

    const toggleOption = (optValue: string) => {
        if (multiple) {
            const exists = selectedValues.includes(optValue);
            const next = exists
                ? selectedValues.filter((v) => v !== optValue)
                : [...selectedValues, optValue];
            commitValue(next);
        } else {
            commitValue([optValue]);
            setOpen(false);
            setQuery('');
        }
    };

    const handleClear = (e: React.MouseEvent) => {
        e.stopPropagation();
        commitValue([]);
    };

    const selectedItems = items.filter((item) =>
        selectedValues.includes(String(item.value)),
    );

    const fieldId = id ?? name;

    return (
        <InputGroup
            id={fieldId}
            name={name}
            label={label}
            required={required}
            hint={hint}
            error={error}
            disableFeedback={disableFeedback}
            igSize={igSize}
            fgroupClass={fgroupClass}
            labelClass={labelClass}
            igroupClass={igroupClass}
            prependSlot={prependSlot}
            appendSlot={appendSlot}
            bottomSlot={bottomSlot}
        >
            <div ref={containerRef} className="relative w-full">
                {name &&
                    (multiple ? (
                        selectedValues.map((val) => (
                            <input key={val} type="hidden" name={`${name}[]`} value={val} />
                        ))
                    ) : (
                        <input
                            type="hidden"
                            name={name}
                            value={selectedValues[0] ?? ''}
                        />
                    ))}

                <button
                    id={fieldId}
                    type="button"
                    disabled={disabled}
                    aria-expanded={open}
                    aria-haspopup="listbox"
                    onClick={() => !disabled && setOpen((prev) => !prev)}
                    className={cn(
                        'flex w-full items-center justify-between gap-2 border bg-white text-left transition focus:outline-none focus:ring-1 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500 dark:bg-slate-800 dark:text-slate-100 dark:disabled:bg-slate-800/60',
                        INPUT_SIZE_CLASSES[igSize],
                        error
                            ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-500'
                            : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500 dark:border-slate-700',
                        prependSlot && appendSlot
                            ? 'rounded-none'
                            : prependSlot
                              ? 'rounded-r-lg rounded-l-none'
                              : appendSlot
                                ? 'rounded-l-lg rounded-r-none'
                                : 'rounded-lg',
                    )}
                >
                    <div className="flex min-w-0 flex-1 flex-wrap items-center gap-1">
                        {selectedItems.length === 0 ? (
                            <span className="truncate text-slate-400">{placeholder}</span>
                        ) : multiple ? (
                            selectedItems.map((item) => (
                                <span
                                    key={String(item.value)}
                                    className="inline-flex items-center gap-1 rounded bg-teal-100 px-1.5 py-0.5 text-[11px] font-medium text-teal-800 dark:bg-teal-900/50 dark:text-teal-200"
                                >
                                    {item.label}
                                    {!disabled && (
                                        <span
                                            role="button"
                                            tabIndex={0}
                                            aria-label={`Hapus ${item.label}`}
                                            onClick={(e) => {
                                                e.stopPropagation();
                                                toggleOption(String(item.value));
                                            }}
                                            onKeyDown={(e) => {
                                                if (e.key === 'Enter' || e.key === ' ') {
                                                    e.preventDefault();
                                                    toggleOption(String(item.value));
                                                }
                                            }}
                                            className="cursor-pointer rounded hover:text-rose-600"
                                        >
                                            <XIcon className="h-3 w-3" />
                                        </span>
                                    )}
                                </span>
                            ))
                        ) : (
                            <span className="truncate text-slate-900 dark:text-slate-100">
                                {selectedItems[0].label}
                            </span>
                        )}
                    </div>

                    <div className="flex shrink-0 items-center gap-1 text-slate-400">
                        {allowClear && selectedItems.length > 0 && !disabled && (
                            <span
                                role="button"
                                tabIndex={0}
                                aria-label="Bersihkan pilihan"
                                onClick={handleClear}
                                onKeyDown={(e) => {
                                    if (e.key === 'Enter' || e.key === ' ') {
                                        e.preventDefault();
                                        commitValue([]);
                                    }
                                }}
                                className="cursor-pointer rounded p-0.5 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                            >
                                <XIcon className="h-3.5 w-3.5" />
                            </span>
                        )}
                        <ChevronDownIcon
                            className={cn(
                                'h-4 w-4 transition-transform',
                                open && 'rotate-180',
                            )}
                        />
                    </div>
                </button>

                {open && (
                    <div className="absolute z-40 mt-1 w-full overflow-hidden rounded-lg border border-slate-200 bg-white shadow-lg dark:border-slate-700 dark:bg-slate-900">
                        {searchable && (
                            <div className="flex items-center gap-2 border-b border-slate-200 px-2.5 py-2 dark:border-slate-800">
                                <SearchIcon className="h-3.5 w-3.5 shrink-0 text-slate-400" />
                                <input
                                    type="text"
                                    value={query}
                                    onChange={(e) => setQuery(e.target.value)}
                                    placeholder="Cari..."
                                    autoFocus
                                    className="w-full bg-transparent text-xs text-slate-900 placeholder:text-slate-400 focus:outline-none dark:text-slate-100"
                                />
                            </div>
                        )}

                        <ul
                            role="listbox"
                            aria-multiselectable={multiple}
                            className="max-h-56 overflow-y-auto py-1 text-xs"
                        >
                            {filteredItems.length === 0 ? (
                                <li className="px-3 py-2 text-center text-slate-400">
                                    {emptyText}
                                </li>
                            ) : (
                                filteredItems.map((item) => {
                                    const valStr = String(item.value);
                                    const isSelected = selectedValues.includes(valStr);
                                    return (
                                        <li
                                            key={valStr}
                                            role="option"
                                            aria-selected={isSelected}
                                            onClick={() =>
                                                !item.disabled && toggleOption(valStr)
                                            }
                                            className={cn(
                                                'flex cursor-pointer items-center justify-between px-3 py-2 transition',
                                                item.disabled &&
                                                    'cursor-not-allowed opacity-50',
                                                isSelected
                                                    ? 'bg-teal-50 font-semibold text-teal-700 dark:bg-teal-900/40 dark:text-teal-300'
                                                    : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800',
                                            )}
                                        >
                                            <span className="truncate">{item.label}</span>
                                            {showTick && isSelected && (
                                                <span className="ml-2 text-teal-600 dark:text-teal-400">
                                                    ✓
                                                </span>
                                            )}
                                        </li>
                                    );
                                })
                            )}
                        </ul>
                    </div>
                )}
            </div>
        </InputGroup>
    );
}
