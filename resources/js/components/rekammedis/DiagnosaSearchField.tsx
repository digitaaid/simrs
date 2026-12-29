import React, { useMemo, useState } from 'react';
import { riltInputClass } from '@/components/ui/FormField';

interface DiagnosaSearchFieldProps {
    label?: string;
    options: string[];
    values: string[];
    placeholder?: string;
    onChange: (next: string[]) => void;
}

export function DiagnosaSearchField({
    label = 'Diagnosa',
    options,
    values,
    placeholder = 'Ketik min. 3 huruf nama diagnosa...',
    onChange,
}: DiagnosaSearchFieldProps) {
    const [query, setQuery] = useState('');
    const [error, setError] = useState<string | null>(null);
    const [hasSearched, setHasSearched] = useState(false);

    const results = useMemo(() => {
        const keyword = query.trim().toLowerCase();
        if (keyword.length < 3) {
            return [];
        }
        return options
            .filter((item) => item.toLowerCase().includes(keyword))
            .slice(0, 50);
    }, [options, query]);

    const runSearch = (rawKeyword: string) => {
        const keyword = rawKeyword.trim();
        if (keyword.length < 3) {
            setHasSearched(false);
            setError(keyword.length > 0 ? 'Masukkan minimal 3 huruf untuk mencari diagnosa.' : null);
            return;
        }
        setError(null);
        setHasSearched(true);
    };

    const handlePick = (item: string) => {
        const trimmed = item.trim();
        if (!trimmed) {
            return;
        }
        if (!values.includes(trimmed)) {
            onChange([...values, trimmed]);
        }
        setQuery('');
        setError(null);
        setHasSearched(false);
    };

    return (
        <div>
            <label className="mb-1 block text-xs font-semibold">{label}</label>
            <div className="flex gap-1">
                <input
                    type="text"
                    value={query}
                    onChange={(e) => {
                        const next = e.target.value;
                        setQuery(next);
                        if (next.trim().length >= 3) {
                            setError(null);
                            setHasSearched(true);
                        } else {
                            setError(null);
                            setHasSearched(false);
                        }
                    }}
                    onKeyDown={(e) => {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            runSearch(query);
                        }
                    }}
                    className={riltInputClass}
                    placeholder={placeholder}
                />
                <button
                    type="button"
                    onClick={() => runSearch(query)}
                    className="shrink-0 rounded bg-blue-600 px-3 text-xs font-medium text-white hover:bg-blue-700"
                >
                    Cari
                </button>
                <button
                    type="button"
                    onClick={() => handlePick(query)}
                    className="shrink-0 rounded bg-emerald-600 px-3 text-xs font-medium text-white hover:bg-emerald-700"
                >
                    Tambah
                </button>
            </div>

            {error && (
                <div className="mt-1.5 rounded bg-amber-50 px-2 py-1 text-[11px] text-amber-800">
                    {error}
                </div>
            )}

            {hasSearched && query.trim().length >= 3 && results.length === 0 && (
                <div className="mt-1.5 rounded bg-amber-50 px-2 py-1 text-[11px] text-amber-800">
                    Diagnosa tidak ditemukan pada daftar master. Silahkan klik Tambah.
                </div>
            )}

            {results.length > 0 && (
                <div className="mt-1.5 max-h-44 overflow-y-auto rounded border border-slate-200 bg-white">
                    <table className="w-full text-left text-[11px]">
                        <thead className="bg-slate-50 text-slate-600">
                            <tr className="border-b">
                                <th className="p-1.5">Nama Diagnosa</th>
                            </tr>
                        </thead>
                        <tbody>
                            {results.map((nama, idx) => (
                                <tr
                                    key={`${nama}-${idx}`}
                                    onClick={() => handlePick(nama)}
                                    className="cursor-pointer border-b hover:bg-blue-50"
                                >
                                    <td className="p-1.5">{nama}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}

            {values.length > 0 && (
                <div className="mt-1.5 flex flex-col gap-1.5">
                    {values.map((item, idx) => (
                        <div
                            key={`${item}-${idx}`}
                            className="flex items-center justify-between gap-2 rounded border border-emerald-200 bg-emerald-50/70 px-2 py-1 text-[11px]"
                        >
                            <span>
                                <span className="mr-1.5 rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                    Diagnosa
                                </span>
                                <strong className="text-slate-800">{item}</strong>
                            </span>
                            <button
                                type="button"
                                onClick={() => onChange(values.filter((_, i) => i !== idx))}
                                className="rounded border border-red-200 bg-white px-1.5 py-0.5 text-[10px] text-red-600 hover:bg-red-50"
                                title="Hapus Diagnosa"
                            >
                                ×
                            </button>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}
