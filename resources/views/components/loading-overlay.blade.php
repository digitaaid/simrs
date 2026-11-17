@props([
    'text' => 'Memproses data...',
    'target' => null,
])

<div wire:loading.flex @if ($target) wire:target="{{ $target }}" @endif
    style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.35); align-items: center; justify-content: center;">
    <div class="bg-white rounded shadow px-4 py-3 text-center">
        <i class="fas fa-spinner fa-spin fa-2x text-primary mb-2"></i>
        <div class="font-weight-bold text-dark">{{ $text }}</div>
    </div>
</div>
