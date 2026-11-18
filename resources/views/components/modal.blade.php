<div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0, 0, 0, 0.5); overflow-y: auto;">
    <div class="modal-dialog @isset($size)modal-{{ $size }} @endisset modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header @isset($theme)bg-{{ $theme }} text-white @endisset">
                <h5 class="modal-title font-weight-bold">
                    @isset($icon)
                        <i class="{{ $icon }} mr-2"></i>
                    @endisset
                    @isset($title)
                        {{ $title }}
                    @endisset
                </h5>
                @isset($closeAction)
                    <button type="button" class="close text-white" wire:click="{{ $closeAction }}" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                @endisset
            </div>
            @if (!$slot->isEmpty())
                <div class="modal-body">{{ $slot }}</div>
            @endif
            <div class="modal-footer justify-content-between">
                <div>
                    <x-footer-card-message />
                </div>
                <div>
                    @isset($footerSlot)
                        {{ $footerSlot }}
                    @endisset
                </div>
            </div>
        </div>
    </div>
</div>
