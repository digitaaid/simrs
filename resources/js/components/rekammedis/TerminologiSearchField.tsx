import React, { useEffect, useRef, useState } from 'react';
import { riltInputClass } from '@/components/ui/FormField';

interface TerminologiItem {
    code: string;
    term: string;
    term_id: string;
    tag: string;
}

interface TerminologiSearchFieldProps {
    kodebooking: string;
    type?: 'snomed' | 'kfa';
    domain?: string;
    label: string;
    placeholder?: string;
    hint?: string;
    selectedCode: string;
    selectedTerm: string;
    onSelect: (code: string, term: string) => void;
    onClear: () => void;
}

export function TerminologiSearchField({
    kodebooking,
    type = 'snomed',
    domain = 'all',
    label,
    placeholder,
    hint,
    selectedCode,
    selectedTerm,
    onSelect,
    onClear,
}: TerminologiSearchFieldProps) {
    const [query, setQuery] = useState('');
    const [results, setResults] = useState<TerminologiItem[]>([]);
    const [error, setError] = useState<string | null>(null);
    const [searching, setSearching] = useState(false);
    const timerRef = useRef<number | null>(null);

    const runSearch = async (rawKeyword: string) => {
        const keyword = rawKeyword.trim();
        if (keyword.length < 3) {
            setResults([]);
            setError(keyword.length > 0 ? 'Masukkan minimal 3 huruf untuk mencari.' : null);
            return;
        }
        setSearching(true);
        setError(null);
        try {
            const url = `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/cari-terminologi?type=${encodeURIComponent(type)}&domain=${encodeURIComponent(domain)}&q=${encodeURIComponent(keyword)}`;
            const res = await fetch(url, { headers: { Accept: 'application/json' } });
            const json = await res.json();
            setResults(json.results || []);
            setError(json.error || null);
        } catch {
            setError('Gagal menghubungi server pencarian terminologi.');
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

    const handlePick = (item: TerminologiItem) => {
        const display = item.term_id?.trim() || item.term?.trim() || item.code;
        onSelect(item.code, display);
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
                    placeholder={
                        placeholder ||
                        (type === 'kfa'
                            ? 'Cari nama obat (KFA)...'
                            : 'Ketik min. 3 huruf untuk mencari SNOMED CT...')
                    }
                />
                <button
                    type="button"
                    onClick={() => runSearch(query)}
                    disabled={searching}
                    className="shrink-0 rounded bg-blue-600 px-3 text-xs font-medium text-white hover:bg-blue-700 disabled:opacity-60"
                >
                    {searching ? '...' : 'Cari'}
                </button>
            </div>

            {selectedCode ? (
                <div className="mt-1.5 flex items-center justify-between gap-2 rounded border border-emerald-200 bg-emerald-50/70 px-2 py-1.5 text-[11px]">
                    <div>
                        <span className="mr-1.5 rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                            Terpilih
                        </span>
                        <code className="font-mono font-semibold text-slate-800">{selectedCode}</code> —{' '}
                        <strong className="text-slate-800">{selectedTerm}</strong>
                    </div>
                    <button
                        type="button"
                        onClick={onClear}
                        className="rounded border border-red-200 bg-white px-1.5 py-0.5 text-[10px] text-red-600 hover:bg-red-50"
                        title="Hapus pilihan"
                    >
                        ×
                    </button>
                </div>
            ) : (
                <div className="mt-1 text-[11px] text-slate-500">
                    {hint || `Belum ada kode ${type === 'kfa' ? 'KFA' : 'SNOMED CT'} dipilih.`}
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
                                <th className="p-1.5">{type === 'kfa' ? 'Kode KFA' : 'Concept ID'}</th>
                                <th className="p-1.5">Term (ID / EN)</th>
                                <th className="p-1.5">Tag</th>
                            </tr>
                        </thead>
                        <tbody>
                            {results.map((row, idx) => (
                                <tr
                                    key={`${row.code}-${idx}`}
                                    onClick={() => handlePick(row)}
                                    className="cursor-pointer border-b hover:bg-blue-50"
                                >
                                    <td className="p-1.5 font-mono font-semibold text-blue-700">
                                        {row.code || '-'}
                                    </td>
                                    <td className="p-1.5">
                                        <div className="font-semibold text-slate-800">
                                            {row.term_id || row.term || '-'}
                                        </div>
                                        {row.term_id && row.term && row.term_id !== row.term && (
                                            <div className="text-slate-500">{row.term}</div>
                                        )}
                                    </td>
                                    <td className="p-1.5">
                                        <span className="rounded bg-sky-100 px-1.5 py-0.5 text-[10px] font-medium text-sky-700">
                                            {row.tag || '-'}
                                        </span>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </div>
    );
}
