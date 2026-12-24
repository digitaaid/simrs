@props([
    'field',
    'label',
    'hasValue' => false,
    'maskedValue' => '',
    'revealedValue' => null,
    'isShown' => false,
    'canReveal' => false,
])

<div class="form-group row">
    <label for="{{ $field }}" class="text-left col-3 col-form-label col-form-label-sm">
        {{ $label }}
    </label>
    <div class="col-9">
        @if ($hasValue)
            <div class="input-group input-group-sm mb-1">
                <input type="text"
                    class="form-control bg-light"
                    value="{{ $isShown && $revealedValue !== null ? $revealedValue : $maskedValue }}"
                    readonly
                    aria-label="Nilai tersimpan {{ $label }}">
                @if ($canReveal)
                    <div class="input-group-append">
                        <button type="button"
                            class="btn btn-{{ $isShown ? 'secondary' : 'outline-primary' }}"
                            wire:click="toggleRevealCredential('{{ $field }}')"
                            wire:loading.attr="disabled"
                            wire:target="toggleRevealCredential('{{ $field }}')"
                            title="{{ $isShown ? 'Sembunyikan nilai penuh' : 'Lihat nilai penuh (tercatat di Log Aktifitas)' }}">
                            <i class="fas fa-{{ $isShown ? 'eye-slash' : 'eye' }} mr-1"></i>
                            {{ $isShown ? 'Sembunyikan' : 'Lihat Full' }}
                        </button>
                    </div>
                @endif
            </div>
        @endif
        <input type="password"
            id="{{ $field }}"
            name="{{ $field }}"
            wire:model="{{ $field }}"
            autocomplete="new-password"
            class="form-control form-control-sm @error($field) is-invalid @enderror"
            placeholder="{{ $hasValue ? 'Kosongkan jika tidak ingin mengubah ' . $label : 'Masukkan ' . $label }}">
        @error($field)
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
    </div>
</div>
