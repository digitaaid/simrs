import { useState } from 'react';
import { cn } from '../theme';
import { getAdminlteInputClass, InputGroup, type InputGroupBaseProps } from './InputGroup';

export interface DateRangeValue {
    startDate: string;
    endDate: string;
}

export interface AdminlteDateRangeProps extends InputGroupBaseProps {
    value?: DateRangeValue;
    defaultValue?: DateRangeValue;
    onChange?: (range: DateRangeValue) => void;
    startName?: string;
    endName?: string;
    showPresets?: boolean;
    disabled?: boolean;
}

function formatDateIso(date: Date): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

export function DateRange({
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
    value,
    defaultValue = { startDate: '', endDate: '' },
    onChange,
    startName,
    endName,
    showPresets = true,
    disabled = false,
}: AdminlteDateRangeProps) {
    const isControlled = value !== undefined;
    const [internal, setInternal] = useState<DateRangeValue>(defaultValue);
    const current = isControlled ? value : internal;
    const fieldId = id ?? name;

    const updateRange = (next: DateRangeValue) => {
        if (!isControlled) {
            setInternal(next);
        }
        onChange?.(next);
    };

    const applyPreset = (daysBack: number, singleDay = false) => {
        const end = new Date();
        const start = new Date();
        start.setDate(end.getDate() - daysBack);
        if (singleDay) {
            const iso = formatDateIso(start);
            updateRange({ startDate: iso, endDate: iso });
            return;
        }
        updateRange({
            startDate: formatDateIso(start),
            endDate: formatDateIso(end),
        });
    };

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
            <div className="space-y-1.5">
                <div className="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <input
                        id={fieldId}
                        name={startName ?? (name ? `${name}_start` : undefined)}
                        type="date"
                        value={current.startDate}
                        disabled={disabled}
                        onChange={(e) =>
                            updateRange({ ...current, startDate: e.target.value })
                        }
                        className={getAdminlteInputClass(igSize, Boolean(error))}
                    />
                    <input
                        name={endName ?? (name ? `${name}_end` : undefined)}
                        type="date"
                        value={current.endDate}
                        min={current.startDate || undefined}
                        disabled={disabled}
                        onChange={(e) =>
                            updateRange({ ...current, endDate: e.target.value })
                        }
                        className={getAdminlteInputClass(igSize, Boolean(error))}
                    />
                </div>

                {showPresets && !disabled && (
                    <div className="flex flex-wrap gap-1">
                        {[
                            { label: 'Hari Ini', days: 0, single: true },
                            { label: 'Kemarin', days: 1, single: true },
                            { label: '7 Hari', days: 6, single: false },
                            { label: '30 Hari', days: 29, single: false },
                        ].map((preset) => (
                            <button
                                key={preset.label}
                                type="button"
                                onClick={() => applyPreset(preset.days, preset.single)}
                                className={cn(
                                    'rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-medium text-slate-600 transition hover:border-teal-500 hover:text-teal-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:text-teal-300',
                                )}
                            >
                                {preset.label}
                            </button>
                        ))}
                    </div>
                )}
            </div>
        </InputGroup>
    );
}
