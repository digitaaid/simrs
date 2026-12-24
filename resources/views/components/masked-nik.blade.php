@props([
    'value' => null,
    'fallback' => '-',
    'prefix' => 3,
    'suffix' => 3,
])

@php
    $raw = is_scalar($value) ? trim((string) $value) : '';
    $masked = $raw !== '' ? \App\Support\DataMasker::nikMasked($raw, (int) $prefix, (int) $suffix) : '';
@endphp

@if ($raw === '')
    <span>{{ $fallback }}</span>
@else
    <button
        type="button"
        {{ $attributes->merge(['class' => 'btn btn-link btn-sm p-0 text-monospace text-dark text-decoration-none align-baseline']) }}
        style="font-size: inherit; line-height: inherit; vertical-align: baseline;"
        data-masked="{{ $masked }}"
        data-full="{{ $raw }}"
        data-revealed="0"
        title="Klik untuk menampilkan / menyembunyikan NIK"
        onclick="const el=this, t=el.querySelector('.nik-text'), i=el.querySelector('.nik-icon'), open=el.dataset.revealed==='1'; el.dataset.revealed=open?'0':'1'; t.textContent=open?el.dataset.masked:el.dataset.full; i.classList.toggle('fa-eye', open); i.classList.toggle('fa-eye-slash', !open);"
    ><span class="nik-text">{{ $masked }}</span><i class="fas fa-eye text-muted ml-1 nik-icon" style="font-size: 0.78em;"></i></button>
@endif
