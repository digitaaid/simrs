import React from 'react';
import { getAdminlteInputClass, InputGroup, type InputGroupBaseProps } from './InputGroup';

export interface AdminlteTextareaProps
    extends InputGroupBaseProps,
        Omit<React.TextareaHTMLAttributes<HTMLTextAreaElement>, 'name' | 'id'> {
    textareaClassName?: string;
}

export function Textarea({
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
    textareaClassName,
    rows = 3,
    ...rest
}: AdminlteTextareaProps) {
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
            <textarea
                id={fieldId}
                name={name}
                rows={rows}
                required={required}
                aria-invalid={Boolean(error)}
                className={getAdminlteInputClass(
                    igSize,
                    Boolean(error),
                    Boolean(prependSlot),
                    Boolean(appendSlot),
                    textareaClassName ?? className,
                )}
                {...rest}
            />
        </InputGroup>
    );
}
