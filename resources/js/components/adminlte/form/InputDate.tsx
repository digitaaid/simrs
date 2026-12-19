import React from 'react';
import { getAdminlteInputClass, InputGroup, type InputGroupBaseProps } from './InputGroup';

export interface AdminlteInputDateProps
    extends InputGroupBaseProps,
        Omit<React.InputHTMLAttributes<HTMLInputElement>, 'type' | 'size' | 'name' | 'id'> {
    mode?: 'date' | 'datetime' | 'time';
    inputClassName?: string;
}

const MODE_TO_TYPE: Record<'date' | 'datetime' | 'time', string> = {
    date: 'date',
    datetime: 'datetime-local',
    time: 'time',
};

export function InputDate({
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
    mode = 'date',
    className,
    inputClassName,
    ...rest
}: AdminlteInputDateProps) {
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
            <input
                id={fieldId}
                name={name}
                type={MODE_TO_TYPE[mode]}
                required={required}
                aria-invalid={Boolean(error)}
                className={getAdminlteInputClass(
                    igSize,
                    Boolean(error),
                    Boolean(prependSlot),
                    Boolean(appendSlot),
                    inputClassName ?? className,
                )}
                {...rest}
            />
        </InputGroup>
    );
}
