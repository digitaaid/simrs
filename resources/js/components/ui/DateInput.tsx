import React, { useCallback, useEffect, useLayoutEffect, useMemo, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { CalendarIcon, ChevronDownIcon, XIcon } from '@/components/layout/Icons';

const BULAN_INDONESIA = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember',
] as const;

const HARI_SINGKAT = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as const;

function pad2(n: number): string {
    return String(n).padStart(2, '0');
}

export function parseIsoDateParts(value?: string | null): {
    year: number;
    month: number;
    day: number;
    time: string;
} | null {
    if (!value) return null;
    const trimmed = value.trim();
    const match = trimmed.match(/^(\d{4})-(\d{2})-(\d{2})(?:[T\s](\d{2}:\d{2}))?/);
    if (!match) return null;

    const year = Number(match[1]);
    const month = Number(match[2]);
    const day = Number(match[3]);
    if (month < 1 || month > 12 || day < 1 || day > 31) return null;

    return {
        year,
        month,
        day,
        time: match[4] ?? '00:00',
    };
}

/**
 * Format tanggal `Y-m-d` (mis. `2026-12-21`) menjadi `21 Desember 2026`.
 */
export function formatTanggalIndonesia(value?: string | null): string {
    const parts = parseIsoDateParts(value);
    if (!parts) return value ? String(value) : '';
    return `${parts.day} ${BULAN_INDONESIA[parts.month - 1]} ${parts.year}`;
}

/**
 * Format tanggal+waktu `Y-m-d H:i` menjadi `21 Desember 2026, 14:30`.
 */
export function formatTanggalWaktuIndonesia(value?: string | null): string {
    const parts = parseIsoDateParts(value);
    if (!parts) return value ? String(value) : '';
    return `${parts.day} ${BULAN_INDONESIA[parts.month - 1]} ${parts.year}, ${parts.time}`;
}

export interface DateInputProps {
    id?: string;
    name?: string;
    value: string;
    onChange: (isoValue: string) => void;
    withTime?: boolean;
    placeholder?: string;
    disabled?: boolean;
    clearable?: boolean;
    hasError?: boolean;
    min?: string;
    max?: string;
    className?: string;
}

export function DateInput({
    id,
    name,
    value,
    onChange,
    withTime = false,
    placeholder = 'Pilih tanggal...',
    disabled = false,
    clearable = true,
    hasError = false,
    min,
    max,
    className = '',
}: DateInputProps) {
    const containerRef = useRef<HTMLDivElement>(null);
    const popoverRef = useRef<HTMLDivElement>(null);
    const parsed = useMemo(() => parseIsoDateParts(value), [value]);

    const today = useMemo(() => {
        const now = new Date();
        return {
            year: now.getFullYear(),
            month: now.getMonth() + 1,
            day: now.getDate(),
        };
    }, []);

    const [open, setOpen] = useState(false);
    const [popoverPos, setPopoverPos] = useState<{ top: number; left: number } | null>(null);
    const [viewYear, setViewYear] = useState<number>(parsed?.year ?? today.year);
    const [viewMonth, setViewMonth] = useState<number>(parsed?.month ?? today.month);
    const [timeValue, setTimeValue] = useState<string>(parsed?.time ?? '00:00');

    const updatePosition = useCallback(() => {
        const el = containerRef.current;
        if (!el) return;
        const rect = el.getBoundingClientRect();
        const popoverWidth = 288; // w-72
        const estimatedHeight = popoverRef.current?.offsetHeight || (withTime ? 380 : 330);
        const spaceBelow = window.innerHeight - rect.bottom;
        const openAbove = spaceBelow < estimatedHeight + 8 && rect.top > estimatedHeight + 8;

        const top = openAbove
            ? Math.max(8, rect.top - estimatedHeight - 6)
            : rect.bottom + 6;
        const left = Math.max(8, Math.min(rect.left, window.innerWidth - popoverWidth - 8));
        setPopoverPos({ top, left });
    }, [withTime]);

    useLayoutEffect(() => {
        if (!open) {
            setPopoverPos(null);
            return;
        }
        updatePosition();
        const raf = window.requestAnimationFrame(updatePosition);
        window.addEventListener('scroll', updatePosition, true);
        window.addEventListener('resize', updatePosition);
        return () => {
            window.cancelAnimationFrame(raf);
            window.removeEventListener('scroll', updatePosition, true);
            window.removeEventListener('resize', updatePosition);
        };
    }, [open, updatePosition]);

    useEffect(() => {
        if (parsed) {
            setViewYear(parsed.year);
            setViewMonth(parsed.month);
            setTimeValue(parsed.time);
        }
    }, [parsed]);

    useEffect(() => {
        if (!open) return;
        const handleOutside = (e: MouseEvent) => {
            const target = e.target as Node;
            if (
                containerRef.current &&
                !containerRef.current.contains(target) &&
                (!popoverRef.current || !popoverRef.current.contains(target))
            ) {
                setOpen(false);
            }
        };
        const handleEscape = (e: KeyboardEvent) => {
            if (e.key === 'Escape') setOpen(false);
        };
        document.addEventListener('mousedown', handleOutside);
        window.addEventListener('keydown', handleEscape);
        return () => {
            document.removeEventListener('mousedown', handleOutside);
            window.removeEventListener('keydown', handleEscape);
        };
    }, [open]);

    const displayText = useMemo(() => {
        if (!parsed) return '';
        return withTime ? formatTanggalWaktuIndonesia(value) : formatTanggalIndonesia(value);
    }, [parsed, value, withTime]);

    const emitDate = (year: number, month: number, day: number, nextTime = timeValue) => {
        const datePart = `${year}-${pad2(month)}-${pad2(day)}`;
        if (min && datePart < min.slice(0, 10)) return;
        if (max && datePart > max.slice(0, 10)) return;

        onChange(withTime ? `${datePart} ${nextTime}` : datePart);
        if (!withTime) {
            setOpen(false);
        }
    };

    const daysInMonth = new Date(viewYear, viewMonth, 0).getDate();
    const firstWeekday = new Date(viewYear, viewMonth - 1, 1).getDay();

    const years = useMemo(() => {
        const start = today.year - 100;
        const end = today.year + 10;
        const list: number[] = [];
        for (let y = end; y >= start; y--) list.push(y);
        return list;
    }, [today.year]);

    const shiftMonth = (delta: number) => {
        let nextMonth = viewMonth + delta;
        let nextYear = viewYear;
        if (nextMonth < 1) {
            nextMonth = 12;
            nextYear -= 1;
        } else if (nextMonth > 12) {
            nextMonth = 1;
            nextYear += 1;
        }
        setViewMonth(nextMonth);
        setViewYear(nextYear);
    };

    const borderClass = hasError
        ? 'border-rose-400 focus-within:border-rose-500 focus-within:ring-rose-500 dark:border-rose-600'
        : 'border-slate-300 focus-within:border-brand focus-within:ring-brand-ring dark:border-slate-700';

    return (
        <div ref={containerRef} className={`relative ${className}`}>
            {name && <input type="hidden" name={name} value={value} />}

            <div
                className={`flex min-h-8 w-full items-center rounded-lg border bg-white pr-2 pl-2.5 transition focus-within:ring-1 dark:bg-slate-800 sm:min-h-7 ${borderClass} ${
                    disabled ? 'cursor-not-allowed bg-slate-100 opacity-70 dark:bg-slate-900' : ''
                }`}
            >
                <button
                    id={id}
                    type="button"
                    disabled={disabled}
                    onClick={() => setOpen((prev) => !prev)}
                    className="flex min-w-0 flex-1 cursor-pointer items-center gap-2 py-1 text-left text-xs text-slate-900 focus:outline-none disabled:cursor-not-allowed dark:text-slate-100"
                >
                    <CalendarIcon className="h-4 w-4 shrink-0 text-slate-400" />
                    <span className={displayText ? 'truncate font-medium' : 'truncate text-slate-400'}>
                        {displayText || placeholder}
                    </span>
                </button>

                {clearable && value && !disabled && (
                    <button
                        type="button"
                        onClick={() => {
                            onChange('');
                            setOpen(false);
                        }}
                        aria-label="Hapus tanggal"
                        className="rounded p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                    >
                        <XIcon className="h-3.5 w-3.5" />
                    </button>
                )}
            </div>

            {open &&
                !disabled &&
                popoverPos &&
                createPortal(
                    <div
                        ref={popoverRef}
                        style={{
                            position: 'fixed',
                            top: popoverPos.top,
                            left: popoverPos.left,
                            zIndex: 9999,
                        }}
                        className="w-72 rounded-xl border border-line bg-surface p-3 shadow-xl"
                    >
                    {/* Month & Year Navigation */}
                    <div className="mb-2.5 flex items-center justify-between gap-1.5">
                        <button
                            type="button"
                            onClick={() => shiftMonth(-1)}
                            aria-label="Bulan sebelumnya"
                            className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                        >
                            <ChevronDownIcon className="h-3.5 w-3.5 rotate-90" />
                        </button>

                        <div className="flex items-center gap-1">
                            <select
                                aria-label="Pilih bulan"
                                value={viewMonth}
                                onChange={(e) => setViewMonth(Number(e.target.value))}
                                className="rounded-md border border-slate-200 bg-surface px-1.5 py-1 text-xs font-semibold text-slate-800 focus:border-brand focus:outline-none dark:border-slate-700 dark:text-slate-100"
                            >
                                {BULAN_INDONESIA.map((label, idx) => (
                                    <option key={label} value={idx + 1}>
                                        {label}
                                    </option>
                                ))}
                            </select>

                            <select
                                aria-label="Pilih tahun"
                                value={viewYear}
                                onChange={(e) => setViewYear(Number(e.target.value))}
                                className="rounded-md border border-slate-200 bg-surface px-1.5 py-1 text-xs font-semibold text-slate-800 focus:border-brand focus:outline-none dark:border-slate-700 dark:text-slate-100"
                            >
                                {years.map((y) => (
                                    <option key={y} value={y}>
                                        {y}
                                    </option>
                                ))}
                            </select>
                        </div>

                        <button
                            type="button"
                            onClick={() => shiftMonth(1)}
                            aria-label="Bulan berikutnya"
                            className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                        >
                            <ChevronDownIcon className="h-3.5 w-3.5 -rotate-90" />
                        </button>
                    </div>

                    {/* Weekday Headers */}
                    <div className="mb-1 grid grid-cols-7 text-center text-[10px] font-semibold text-slate-400">
                        {HARI_SINGKAT.map((h) => (
                            <div key={h} className="py-1">
                                {h}
                            </div>
                        ))}
                    </div>

                    {/* Calendar Grid */}
                    <div className="grid grid-cols-7 gap-0.5 text-center text-xs">
                        {Array.from({ length: firstWeekday }).map((_, i) => (
                            <div key={`empty-${i}`} />
                        ))}

                        {Array.from({ length: daysInMonth }).map((_, idx) => {
                            const day = idx + 1;
                            const isoCandidate = `${viewYear}-${pad2(viewMonth)}-${pad2(day)}`;
                            const isSelected =
                                parsed?.year === viewYear &&
                                parsed?.month === viewMonth &&
                                parsed?.day === day;
                            const isToday =
                                today.year === viewYear &&
                                today.month === viewMonth &&
                                today.day === day;
                            const isOutOfRange =
                                (min && isoCandidate < min.slice(0, 10)) ||
                                (max && isoCandidate > max.slice(0, 10));

                            return (
                                <button
                                    key={day}
                                    type="button"
                                    disabled={Boolean(isOutOfRange)}
                                    onClick={() => emitDate(viewYear, viewMonth, day)}
                                    className={`flex h-8 w-full cursor-pointer items-center justify-center rounded-lg text-xs transition disabled:cursor-not-allowed disabled:opacity-35 ${
                                        isSelected
                                            ? 'bg-brand font-bold text-white shadow-xs'
                                            : isToday
                                              ? 'border border-brand font-semibold text-brand hover:bg-brand-soft'
                                              : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'
                                    }`}
                                >
                                    {day}
                                </button>
                            );
                        })}
                    </div>

                    {/* Optional Time Input */}
                    {withTime && (
                        <div className="mt-2.5 flex items-center justify-between gap-2 border-t border-line pt-2.5">
                            <span className="text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                                Waktu (WIB)
                            </span>
                            <input
                                type="time"
                                value={timeValue}
                                onChange={(e) => {
                                    const nextTime = e.target.value || '00:00';
                                    setTimeValue(nextTime);
                                    if (parsed) {
                                        onChange(
                                            `${parsed.year}-${pad2(parsed.month)}-${pad2(parsed.day)} ${nextTime}`,
                                        );
                                    }
                                }}
                                className="rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs text-slate-800 focus:border-brand focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                            />
                        </div>
                    )}

                    {/* Quick Footer */}
                    <div className="mt-2.5 flex items-center justify-between border-t border-line pt-2">
                        <button
                            type="button"
                            onClick={() => {
                                setViewYear(today.year);
                                setViewMonth(today.month);
                                emitDate(today.year, today.month, today.day);
                            }}
                            className="cursor-pointer text-[11px] font-semibold text-brand hover:underline"
                        >
                            Hari Ini
                        </button>
                        <button
                            type="button"
                            onClick={() => setOpen(false)}
                            className="cursor-pointer text-[11px] font-medium text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200"
                        >
                            Tutup
                        </button>
                    </div>
                </div>,
                    document.body,
                )}
        </div>
    );
}
