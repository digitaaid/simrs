import { useState } from 'react';
import { getAdminlteInputClass, InputGroup, type InputGroupBaseProps } from './InputGroup';

export interface AdminlteInputColorProps extends InputGroupBaseProps {
    value?: string;
    defaultValue?: string;
    onChange?: (color: string) => void;
    disabled?: boolean;
    presets?: string[];
}

export function InputColor({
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
    defaultValue = '#0f766e',
    onChange,
    disabled = false,
    presets = ['#0f766e', '#0284c7', '#16a34a', '#dc2626', '#d97706', '#475569'],
}: AdminlteInputColorProps) {
    const isControlled = value !== undefined;
    const [internalColor, setInternalColor] = useState(defaultValue);
    const currentColor = isControlled ? value : internalColor;
    const fieldId = id ?? name;

    const commit = (next: string) => {
        if (!isControlled) {
            setInternalColor(next);
        }
        onChange?.(next);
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
                <div className="flex items-center gap-2">
                    <input
                        type="color"
                        value={currentColor}
                        disabled={disabled}
                        onChange={(e) => commit(e.target.value)}
                        aria-label="Pilih warna"
                        className="h-9 w-11 shrink-0 cursor-pointer rounded-lg border border-slate-300 bg-white p-0.5 disabled:cursor-not-allowed dark:border-slate-700 dark:bg-slate-800"
                    />
                    <input
                        id={fieldId}
                        name={name}
                        type="text"
                        value={currentColor}
                        disabled={disabled}
                        onChange={(e) => commit(e.target.value)}
                        placeholder="#000000"
                        className={getAdminlteInputClass(igSize, Boolean(error))}
                    />
                </div>

                {presets.length > 0 && !disabled && (
                    <div className="flex flex-wrap items-center gap-1.5">
                        {presets.map((hex) => (
                            <button
                                key={hex}
                                type="button"
                                onClick={() => commit(hex)}
                                title={hex}
                                aria-label={`Warna ${hex}`}
                                className="h-5 w-5 rounded-full border border-slate-300 shadow-xs transition hover:scale-110 dark:border-slate-600"
                                style={{ backgroundColor: hex }}
                            />
                        ))}
                    </div>
                )}
            </div>
        </InputGroup>
    );
}
