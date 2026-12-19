<div>
    @if ($embedded)
        <div class="card card-outline card-secondary mb-0">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-hand-holding-medical mr-1"></i> Layanan &amp; Tindakan
                </h6>
            </div>
            <div class="card-body py-2">
                @include('livewire.rajal.partials.modal-layanan-tindakan-table')
            </div>
            @if (flash()->message)
                <div class="card-footer py-1 px-2 bg-light">
                    <x-footer-card-message />
                </div>
            @endif
        </div>
    @else
        <x-adminlte-card theme="primary" title="Layanan & Tindakan" icon="fas fa-hand-holding-medical">
            @include('livewire.rajal.partials.modal-layanan-tindakan-table')
            <x-slot name="footerSlot">
                <x-footer-card-message />
            </x-slot>
        </x-adminlte-card>
    @endif
</div>
