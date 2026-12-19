import { useEffect, useRef } from 'react';
import { cn } from '../theme';
import { InputGroup, type InputGroupBaseProps } from './InputGroup';

export interface AdminlteTextEditorProps
    extends Omit<InputGroupBaseProps, 'prependSlot' | 'appendSlot'> {
    value?: string;
    defaultValue?: string;
    onChange?: (html: string) => void;
    height?: number;
    placeholder?: string;
    disabled?: boolean;
}

export function TextEditor({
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
    value,
    defaultValue = '',
    onChange,
    height = 160,
    placeholder = 'Tulis catatan di sini...',
    disabled = false,
}: AdminlteTextEditorProps) {
    const editorRef = useRef<HTMLDivElement>(null);
    const hiddenRef = useRef<HTMLInputElement>(null);
    const fieldId = id ?? name;

    useEffect(() => {
        if (!editorRef.current) {
            return;
        }
        const targetHtml = value !== undefined ? value : defaultValue;
        if (editorRef.current.innerHTML !== targetHtml) {
            editorRef.current.innerHTML = targetHtml;
        }
    }, [value, defaultValue]);

    const exec = (command: string, commandValue?: string) => {
        if (disabled) {
            return;
        }
        editorRef.current?.focus();
        document.execCommand(command, false, commandValue);
        const html = editorRef.current?.innerHTML ?? '';
        if (hiddenRef.current) {
            hiddenRef.current.value = html;
        }
        onChange?.(html);
    };

    const handleInput = () => {
        const html = editorRef.current?.innerHTML ?? '';
        if (hiddenRef.current) {
            hiddenRef.current.value = html;
        }
        onChange?.(html);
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
            <div
                className={cn(
                    'overflow-hidden rounded-lg border bg-white dark:bg-slate-800',
                    error
                        ? 'border-rose-500'
                        : 'border-slate-300 dark:border-slate-700',
                    disabled && 'opacity-60',
                )}
            >
                {name && (
                    <input
                        ref={hiddenRef}
                        type="hidden"
                        name={name}
                        defaultValue={value ?? defaultValue}
                    />
                )}

                <div className="flex flex-wrap items-center gap-1 border-b border-slate-200 bg-slate-50 px-2 py-1.5 dark:border-slate-700 dark:bg-slate-800/80">
                    {[
                        { label: 'B', title: 'Tebal', cmd: 'bold', cls: 'font-bold' },
                        { label: 'I', title: 'Miring', cmd: 'italic', cls: 'italic' },
                        { label: 'U', title: 'Garis Bawah', cmd: 'underline', cls: 'underline' },
                        { label: '• List', title: 'Daftar Poin', cmd: 'insertUnorderedList', cls: '' },
                        { label: '1. List', title: 'Daftar Nomor', cmd: 'insertOrderedList', cls: '' },
                        { label: 'Clear', title: 'Hapus Format', cmd: 'removeFormat', cls: '' },
                    ].map((btn) => (
                        <button
                            key={btn.cmd}
                            type="button"
                            disabled={disabled}
                            title={btn.title}
                            onClick={() => exec(btn.cmd)}
                            className={cn(
                                'rounded px-2 py-1 text-xs text-slate-700 transition hover:bg-slate-200 disabled:cursor-not-allowed dark:text-slate-200 dark:hover:bg-slate-700',
                                btn.cls,
                            )}
                        >
                            {btn.label}
                        </button>
                    ))}
                </div>

                <div
                    id={fieldId}
                    ref={editorRef}
                    contentEditable={!disabled}
                    onInput={handleInput}
                    data-placeholder={placeholder}
                    style={{ minHeight: `${height}px` }}
                    className="prose prose-sm max-w-none overflow-y-auto px-3 py-2 text-xs text-slate-900 focus:outline-none dark:prose-invert dark:text-slate-100"
                />
            </div>
        </InputGroup>
    );
}
