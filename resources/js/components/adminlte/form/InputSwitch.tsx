import React, { useState } from 'react';
import { type AdminlteSize, type AdminlteTheme, cn, SOLID_THEME_CLASSES } from '../theme';
import { InputGroup, type InputGroupBaseProps } from './InputGroup';

export interface AdminlteInputSwitchProps
    extends Omit<InputGroupBaseProps, 'prependSlot' | 'appendSlot'> {
    checked?: boolean;
    defaultChecked?: boolean;
    onChange?: (checked: boolean) => void;
    onText?: string;
    offText?: string;
    onColor?: AdminlteTheme;
    offColor?: AdminlteTheme;
    size?: Extract<AdminlteSize, 'sm' | 'md' | 'lg'>;
    disabled?: boolean;
    switchLabel?: React.ReactNode;
}

const SWITCH_TRACK_SIZE: Record<'sm' | 'md' | 'lg', string> = {
    sm: 'h-5 w-9',
    md: 'h-6 w-11',
    lg: 'h-7 w-14',
};

const SWITCH_THUMB_SIZE: Record<'sm' | 'md' | 'lg', string> = {
    sm: 'h-3.5 w-3.5',
    md: 'h-4 w-4',
    lg: 'h-5 w-5',
};

const SWITCH_THUMB_TRANSLATE: Record<'sm' | 'md' | 'lg', string> = {
    sm: 'translate-x-4',
    md: 'translate-x-5',
    lg: 'translate-x-7',
};

export function InputSwitch({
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
    checked,
    defaultChecked = false,
    onChange,
    onText = 'ON',
    offText = 'OFF',
    onColor = 'teal',
    offColor = 'secondary',
    size = 'md',
    disabled = false,
    switchLabel,
}: AdminlteInputSwitchProps) {
    const isControlled = checked !== undefined;
    const [internalChecked, setInternalChecked] = useState(defaultChecked);
    const isOn = isControlled ? checked : internalChecked;

    const handleToggle = () => {
        if (disabled) {
            return;
        }
        const next = !isOn;
        if (!isControlled) {
            setInternalChecked(next);
        }
        onChange?.(next);
    };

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
            fgroupClass={fgroupClass}
            labelClass={labelClass}
            bottomSlot={bottomSlot}
        >
            <div className="flex items-center gap-2.5 pt-0.5">
                {name && <input type="hidden" name={name} value={isOn ? '1' : '0'} />}
                <button
                    id={fieldId}
                    type="button"
                    role="switch"
                    aria-checked={isOn}
                    disabled={disabled}
                    onClick={handleToggle}
                    className={cn(
                        'relative inline-flex shrink-0 cursor-pointer items-center rounded-full p-0.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-500 disabled:cursor-not-allowed disabled:opacity-50',
                        SWITCH_TRACK_SIZE[size],
                        isOn ? SOLID_THEME_CLASSES[onColor] : SOLID_THEME_CLASSES[offColor],
                    )}
                >
                    <span
                        className={cn(
                            'inline-block transform rounded-full bg-white shadow-sm transition-transform',
                            SWITCH_THUMB_SIZE[size],
                            isOn ? SWITCH_THUMB_TRANSLATE[size] : 'translate-x-0.5',
                        )}
                    />
                </button>
                <span className="text-xs font-medium text-slate-700 dark:text-slate-200">
                    {switchLabel ?? (isOn ? onText : offText)}
                </span>
            </div>
        </InputGroup>
    );
}
