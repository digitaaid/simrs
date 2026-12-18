import React from 'react';
import { getAdminlteInputClass, InputGroup, type InputGroupBaseProps } from './InputGroup';
import { type AdminlteOptionsSource, Options } from './Options';

export interface AdminlteSelectProps
    extends InputGroupBaseProps,
        Omit<React.SelectHTMLAttributes<HTMLSelectElement>, 'size' | 'name' | 'id'> {
    options?: AdminlteOptionsSource;
    emptyOption?: string | boolean;
    selectClassName?: string;
}

export function Select({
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
    emptyOption,
    className,
    selectClassName,
    children,
    ...rest
}: AdminlteSelectProps) {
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
            <select
                id={fieldId}
                name={name}
                required={required}
                aria-invalid={Boolean(error)}
                className={getAdminlteInputClass(
                    igSize,
                    Boolean(error),
                    Boolean(prependSlot),
                    Boolean(appendSlot),
                    selectClassName ?? className,
                )}
                {...rest}
            >
                {options ? <Options options={options} emptyOption={emptyOption} /> : children}
            </select>
        </InputGroup>
    );
}
