import React, { useEffect, useRef, useState } from 'react';
import { riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';

interface Icd10SearchFieldProps {
    kodebooking: string;
    label: string;
    mode: 'single' | 'multi';
    value?: string;
    values?: string[];
    placeholder?: string;
    onChangeSingle?: (next: string) => void;
    onChangeMulti?: (next: string[]) => void;
}

export function Icd10SearchField({
    kodebooking,
    label,
    mode,
    value = '',
    values = [],
    placeholder,
    onChangeSingle,
    onChangeMulti,
}: Icd10SearchFieldProps) {
    const [query, setQuery] = useState('');
    const [results, setResults] = useState<Array<{ kode: string; nama: string }>>([]);
    const [error, setError] = useState<string | null>(null);
    const [searching, setSearching] = useState(false);
    const timerRef = useRef<number | null>(null);

    const runSearch = async (rawKeyword: string) => {
        const keyword = rawKeyword.trim();
        if (keyword.length < 3) {
            setResults([]);
            setError(keyword.length > 0 ? 'Masukkan minimal 3 huruf atau kode untuk mencari ICD-10.' : null);
            return;
        }
        setSearching(true);
        setError(null);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/cari-icd10?q=${encodeURIComponent(keyword)}`,
                { headers: { Accept: 'application/json' } },
            );
            const json = await res.json();
            setResults(json.results || []);
            setError(json.error || null);
        } catch {
            setError('Gagal menghubungi server pencarian ICD-10.');
            setResults([]);
        } finally {
            setSearching(false);
        }
    };

    useEffect(() => {
        if (timerRef.current) {
            window.clearTimeout(timerRef.current);
        }
        const trimmed = query.trim();
        if (trimmed.length >= 3) {
            timerRef.current = window.setTimeout(() => runSearch(trimmed), 600);
        } else {
            setResults([]);
            setError(null);
        }
        return () => {
            if (timerRef.current) {
                window.clearTimeout(timerRef.current);
            }
        };
    }, [query]);

    const handlePick = (item: string) => {
        const trimmed = item.trim();
        if (!trimmed) return;
        if (mode === 'single') {
            onChangeSingle?.(trimmed);
        } else if (!values.includes(trimmed)) {
            onChangeMulti?.([...values, trimmed]);
        }
        setQuery('');
        setResults([]);
        setError(null);
    };

    return (
        <div>
            <label className="mb-1 block text-xs font-semibold">{label}</label>
            <div className="flex gap-1">
                <input
                    type="text"
                    value={query}
                    onChange={(e) => setQuery(e.target.value)}
                    onKeyDown={(e) => {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            runSearch(query);
                        }
                    }}
                    className={riltInputClass}
                    placeholder={placeholder || 'Ketik min. 3 huruf kode atau nama diagnosa ICD-10...'}
                />
                <button
                    type="button"
                    onClick={() => runSearch(query)}
                    disabled={searching}
                    className="shrink-0 rounded bg-blue-600 px-3 text-xs font-medium text-white hover:bg-blue-700 disabled:opacity-60"
                >
                    {searching ? '...' : 'Cari'}
                </button>
                <button
                    type="button"
                    onClick={() => handlePick(query)}
                    className={riltButtonSecondaryClass}
                >
                    {mode === 'single' ? 'Set' : 'Tambah'}
                </button>
            </div>

            {mode === 'single' && value && (
                <div className="mt-1.5 flex items-center justify-between gap-2 rounded border border-emerald-200 bg-emerald-50/70 px-2 py-1 text-[11px]">
                    <span>
                        <span className="mr-1.5 rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                            Primer
                        </span>
                        <strong className="text-slate-800">{value}</strong>
                    </span>
                    <button
                        type="button"
                        onClick={() => onChangeSingle?.('')}
                        className="rounded border border-red-200 bg-white px-1.5 py-0.5 text-[10px] text-red-600 hover:bg-red-50"
                    >
                        ×
                    </button>
                </div>
            )}

            {mode === 'multi' && values.length > 0 && (
                <div className="mt-1.5 flex flex-col gap-1.5">
                    {values.map((item, idx) => (
                        <div
                            key={`${item}-${idx}`}
                            className="flex items-center justify-between gap-2 rounded border border-emerald-200 bg-emerald-50/70 px-2 py-1 text-[11px]"
                        >
                            <span>
                                <span className="mr-1.5 rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                    Sekunder
                                </span>
                                <strong className="text-slate-800">{item}</strong>
                            </span>
                            <button
                                type="button"
                                onClick={() => onChangeMulti?.(values.filter((_, i) => i !== idx))}
                                className="rounded border border-red-200 bg-white px-1.5 py-0.5 text-[10px] text-red-600 hover:bg-red-50"
                            >
                                ×
                            </button>
                        </div>
                    ))}
                </div>
            )}

            {error && (
                <div className="mt-1.5 rounded bg-amber-50 px-2 py-1 text-[11px] text-amber-800">
                    {error}
                </div>
            )}

            {results.length > 0 && (
                <div className="mt-1.5 max-h-44 overflow-y-auto rounded border border-slate-200 bg-white">
                    <table className="w-full text-left text-[11px]">
                        <thead className="bg-slate-50 text-slate-600">
                            <tr className="border-b">
                                <th className="w-24 p-1.5">Kode</th>
                                <th className="p-1.5">Nama Diagnosa</th>
                            </tr>
                        </thead>
                        <tbody>
                            {results.map((row, idx) => (
                                <tr
                                    key={`${row.kode}-${idx}`}
                                    onClick={() => handlePick(row.nama || row.kode)}
                                    className="cursor-pointer border-b hover:bg-blue-50"
                                >
                                    <td className="p-1.5 font-mono font-semibold text-blue-700">
                                        {row.kode}
                                    </td>
                                    <td className="p-1.5">{row.nama}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </div>
    );
}
