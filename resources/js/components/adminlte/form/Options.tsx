export interface AdminlteOptionItem {
    value: string | number;
    label: string;
    disabled?: boolean;
}

export type AdminlteOptionsSource =
    | AdminlteOptionItem[]
    | Record<string, string | number>;

export interface AdminlteOptionsProps {
    options: AdminlteOptionsSource;
    emptyOption?: string | boolean;
    disabledValues?: Array<string | number>;
}

export function normalizeOptions(options: AdminlteOptionsSource): AdminlteOptionItem[] {
    if (Array.isArray(options)) {
        return options;
    }

    return Object.entries(options).map(([value, label]) => ({
        value,
        label: String(label),
    }));
}

export function Options({
    options,
    emptyOption,
    disabledValues = [],
}: AdminlteOptionsProps) {
    const items = normalizeOptions(options);
    const disabledSet = new Set(disabledValues.map(String));

    return (
        <>
            {emptyOption && (
                <option value="">
                    {typeof emptyOption === 'string' ? emptyOption : '-- Pilih --'}
                </option>
            )}
            {items.map((item) => (
                <option
                    key={String(item.value)}
                    value={item.value}
                    disabled={item.disabled || disabledSet.has(String(item.value))}
                >
                    {item.label}
                </option>
            ))}
        </>
    );
}
