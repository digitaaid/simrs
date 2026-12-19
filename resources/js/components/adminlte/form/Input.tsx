import React from 'react';
import { getAdminlteInputClass, InputGroup, type InputGroupBaseProps } from './InputGroup';

export interface AdminlteInputProps
    extends InputGroupBaseProps,
        Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'name' | 'id'> {
    inputClassName?: string;
}

export function Input({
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
    className,
    inputClassName,
    type = 'text',
    ...rest
}: AdminlteInputProps) {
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
                type={type}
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
