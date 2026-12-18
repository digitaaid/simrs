import React, { useState } from 'react';
import { type AdminlteTheme, BADGE_THEME_CLASSES, cn } from '../theme';
import { InputGroup, type InputGroupBaseProps } from './InputGroup';

export interface AdminlteInputSliderProps
    extends Omit<InputGroupBaseProps, 'prependSlot' | 'appendSlot'> {
    min?: number;
    max?: number;
    step?: number;
    value?: number;
    defaultValue?: number;
    onChange?: (value: number) => void;
    color?: AdminlteTheme;
    showValue?: boolean;
    prefix?: string;
    postfix?: string;
    disabled?: boolean;
}

export function InputSlider({
    id,
    name,
    label,
    required,
    hint,
    error,
    disableFeedback,
    fgroupClass,
    labelClass,
    bottomSlot,
    min = 0,
    max = 100,
    step = 1,
    value,
    defaultValue = 50,
    onChange,
    color = 'teal',
    showValue = true,
    prefix = '',
    postfix = '',
    disabled = false,
}: AdminlteInputSliderProps) {
    const isControlled = value !== undefined;
    const [internalVal, setInternalVal] = useState(defaultValue);
    const current = isControlled ? value : internalVal;
    const fieldId = id ?? name;

    const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        const next = Number(e.target.value);
        if (!isControlled) {
            setInternalVal(next);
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
            fgroupClass={fgroupClass}
            labelClass={labelClass}
            bottomSlot={bottomSlot}
        >
            <div className="flex items-center gap-3 pt-1">
                <input
                    id={fieldId}
                    name={name}
                    type="range"
                    min={min}
                    max={max}
                    step={step}
                    value={current}
                    disabled={disabled}
                    onChange={handleChange}
                    className="h-2 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-teal-600 disabled:cursor-not-allowed dark:bg-slate-700"
                />
                {showValue && (
                    <span
                        className={cn(
                            'shrink-0 rounded-md px-2 py-0.5 text-xs font-semibold tabular-nums',
                            BADGE_THEME_CLASSES[color],
                        )}
                    >
                        {prefix}
                        {current}
                        {postfix}
                    </span>
                )}
            </div>
        </InputGroup>
    );
}
