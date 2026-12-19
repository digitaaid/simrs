import { useRef, useState } from 'react';
import { XIcon } from '@/components/layout/Icons';
import { cn } from '../theme';
import { InputGroup, type InputGroupBaseProps } from './InputGroup';

export interface AdminlteInputFileKrajeeProps
    extends Omit<InputGroupBaseProps, 'prependSlot' | 'appendSlot'> {
    presetMode?: 'default' | 'avatar' | 'minimalist';
    accept?: string;
    multiple?: boolean;
    disabled?: boolean;
    maxSizeKb?: number;
    onChange?: (files: File[]) => void;
}

export function InputFileKrajee({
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
    presetMode = 'default',
    accept,
    multiple = false,
    disabled = false,
    maxSizeKb,
    onChange,
}: AdminlteInputFileKrajeeProps) {
    const inputRef = useRef<HTMLInputElement>(null);
    const [files, setFiles] = useState<File[]>([]);
    const [dragActive, setDragActive] = useState(false);
    const [localError, setLocalError] = useState<string | undefined>(undefined);
    const fieldId = id ?? name;

    const applyFiles = (incoming: FileList | null) => {
        if (!incoming) {
            return;
        }
        const list = Array.from(incoming);
        if (maxSizeKb) {
            const oversized = list.find((f) => f.size > maxSizeKb * 1024);
            if (oversized) {
                setLocalError(
                    `File "${oversized.name}" melebihi batas ${maxSizeKb} KB.`,
                );
                return;
            }
        }
        setLocalError(undefined);
        const next = multiple ? [...files, ...list] : list.slice(0, 1);
        setFiles(next);
        onChange?.(next);
    };

    const removeFile = (index: number) => {
        const next = files.filter((_, idx) => idx !== index);
        setFiles(next);
        onChange?.(next);
    };

    return (
        <InputGroup
            id={fieldId}
            name={name}
            label={label}
            required={required}
            hint={hint}
            error={error ?? localError}
            disableFeedback={disableFeedback}
            fgroupClass={fgroupClass}
            labelClass={labelClass}
            bottomSlot={bottomSlot}
        >
            <div className="space-y-2">
                <div
                    onClick={() => !disabled && inputRef.current?.click()}
                    onDragOver={(e) => {
                        e.preventDefault();
                        if (!disabled) setDragActive(true);
                    }}
                    onDragLeave={() => setDragActive(false)}
                    onDrop={(e) => {
                        e.preventDefault();
                        setDragActive(false);
                        if (!disabled) applyFiles(e.dataTransfer.files);
                    }}
                    className={cn(
                        'flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-4 text-center transition',
                        presetMode === 'minimalist' ? 'py-3' : presetMode === 'avatar' ? 'py-5' : 'py-6',
                        dragActive
                            ? 'border-teal-500 bg-teal-50/70 dark:bg-teal-950/30'
                            : 'border-slate-300 bg-slate-50/70 hover:border-teal-500 dark:border-slate-700 dark:bg-slate-800/40',
                        disabled && 'cursor-not-allowed opacity-60',
                    )}
                >
                    <input
                        ref={inputRef}
                        id={fieldId}
                        name={name}
                        type="file"
                        accept={accept}
                        multiple={multiple}
                        disabled={disabled}
                        onChange={(e) => applyFiles(e.target.files)}
                        className="sr-only"
                    />
                    <p className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        {presetMode === 'avatar'
                            ? 'Klik atau seret foto profil ke sini'
                            : 'Klik atau seret file ke area ini'}
                    </p>
                    <p className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                        {accept ? `Format: ${accept}` : 'Semua format didukung'}
                        {maxSizeKb ? ` • Maks ${maxSizeKb} KB` : ''}
                    </p>
                </div>

                {files.length > 0 && (
                    <ul className="space-y-1.5">
                        {files.map((file, idx) => (
                            <li
                                key={`${file.name}-${idx}`}
                                className="flex items-center justify-between gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800"
                            >
                                <div className="min-w-0">
                                    <p className="truncate font-medium text-slate-800 dark:text-slate-100">
                                        {file.name}
                                    </p>
                                    <p className="text-[11px] text-slate-400">
                                        {(file.size / 1024).toFixed(1)} KB
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => removeFile(idx)}
                                    aria-label={`Hapus ${file.name}`}
                                    className="rounded p-1 text-slate-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/50"
                                >
                                    <XIcon className="h-3.5 w-3.5" />
                                </button>
                            </li>
                        ))}
                    </ul>
                )}
            </div>
        </InputGroup>
    );
}
