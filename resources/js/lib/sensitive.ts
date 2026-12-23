export type SensitiveField = 'nik' | 'idpatient';

export type SensitiveAccessSource =
    | 'table'
    | 'lookup_input'
    | 'lookup_modal'
    | 'create_modal'
    | 'detail'
    | 'form';

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

/**
 * Masking nilai sensitif seperti NIK/KTP (contoh: 3201••••••••1234).
 */
export function maskSensitiveValue(value: string): string {
    const trimmed = value.trim();
    if (trimmed.length <= 4) {
        return '•'.repeat(Math.max(4, trimmed.length));
    }
    if (trimmed.length <= 8) {
        return `${trimmed.slice(0, 2)}${'•'.repeat(trimmed.length - 4)}${trimmed.slice(-2)}`;
    }
    return `${trimmed.slice(0, 4)}${'•'.repeat(trimmed.length - 8)}${trimmed.slice(-4)}`;
}

/**
 * Redaksi otomatis nilai identifier NIK di payload JSON FHIR sebelum ditampilkan di UI.
 */
export function redactSensitiveFhirJson(payload: unknown): unknown {
    if (Array.isArray(payload)) {
        return payload.map((item) => redactSensitiveFhirJson(item));
    }
    if (!payload || typeof payload !== 'object') {
        return payload;
    }

    const obj = payload as Record<string, unknown>;
    const next: Record<string, unknown> = {};
    for (const [key, val] of Object.entries(obj)) {
        if (
            key === 'value' &&
            typeof val === 'string' &&
            typeof obj.system === 'string' &&
            obj.system.includes('/nik')
        ) {
            next[key] = maskSensitiveValue(val);
            continue;
        }
        next[key] = redactSensitiveFhirJson(val);
    }
    return next;
}

/**
 * Kirim jejak audit (ActivityLog) saat user membuka masking atau menyalin data sensitif.
 */
export function logSensitiveAccess(
    action: 'reveal' | 'copy',
    source: SensitiveAccessSource,
    field: SensitiveField = 'nik',
    norm?: string,
    endpoint = '/rilt/satusehat/patient/log-nik-access',
): void {
    void fetch(endpoint, {
        method: 'POST',
        headers: csrfHeaders(),
        body: JSON.stringify({
            action,
            field,
            source,
            norm: norm || undefined,
        }),
    }).catch(() => {
        // Ignore audit transport errors silently on the client side.
    });
}
