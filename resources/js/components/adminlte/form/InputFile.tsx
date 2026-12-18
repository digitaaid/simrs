import React, { useRef, useState } from 'react';
import { cn } from '../theme';
import { InputGroup, INPUT_SIZE_CLASSES, type InputGroupBaseProps } from './InputGroup';

export interface AdminlteInputFileProps
    extends InputGroupBaseProps,
        Omit<
            React.InputHTMLAttributes<HTMLInputElement>,
            'type' | 'size' | 'name' | 'id' | 'onChange'
        > {
    legend?: string;
    placeholder?: string;
    onChange?: (files: FileList | null) => void;
}

export function InputFile({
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
    legend = 'Pilih File',
    placeholder = 'Belum ada file dipilih...',
    disabled = false,
    multiple = false,
    accept,
    onChange,
    ...rest
}: AdminlteInputFileProps) {
    const inputRef = useRef<HTMLInputElement>(null);
    const [fileNames, setFileNames] = useState<string>('');
    const fieldId = id ?? name;

    const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        const files = e.target.files;
        if (files && files.length > 0) {
            setFileNames(
                Array.from(files)
                    .map((f) => f.name)
                    .join(', '),
            );
        } else {
            setFileNames('');
        }
        onChange?.(files);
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
            <div
                onClick={() => !disabled && inputRef.current?.click()}
                className={cn(
                    'flex w-full cursor-pointer items-center justify-between gap-2 border bg-white transition dark:bg-slate-800',
                    INPUT_SIZE_CLASSES[igSize],
                    disabled && 'cursor-not-allowed bg-slate-100 opacity-60 dark:bg-slate-800/60',
                    error
                        ? 'border-rose-500'
                        : 'border-slate-300 hover:border-teal-500 dark:border-slate-700',
                    prependSlot && appendSlot
                        ? 'rounded-none'
                        : prependSlot
                          ? 'rounded-r-lg rounded-l-none'
                          : appendSlot
                            ? 'rounded-l-lg rounded-r-none'
                            : 'rounded-lg',
                )}
            >
                <input
                    ref={inputRef}
                    id={fieldId}
                    name={name}
                    type="file"
                    multiple={multiple}
                    accept={accept}
                    disabled={disabled}
                    onChange={handleFileChange}
                    className="sr-only"
                    {...rest}
                />
                <span
                    className={cn(
                        'min-w-0 flex-1 truncate text-xs',
                        fileNames
                            ? 'text-slate-800 dark:text-slate-100'
                            : 'text-slate-400',
                    )}
                >
                    {fileNames || placeholder}
                </span>
                <span className="shrink-0 rounded-md bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                    {legend}
                </span>
            </div>
        </InputGroup>
    );
}
