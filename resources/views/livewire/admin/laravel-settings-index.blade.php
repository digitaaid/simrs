<div>
    <x-flash-message />

    <div class="row">
        <div class="col-md-12">
            <x-adminlte-card title="Pengaturan Sistem (Spatie Laravel Settings)" theme="secondary" icon="fas fa-sliders-h">
                <x-slot name="toolsSlot">
                    <span wire:loading class="badge badge-warning mr-2">
                        <i class="fas fa-spinner fa-spin mr-1"></i> Memproses...
                    </span>
                    <span class="badge badge-light">
                        {{ count($groups) }} Grup Terdaftar
                    </span>
                </x-slot>

                @if ($groups === [])
                    <x-adminlte-alert theme="info" title="Belum Ada Grup Settings Terdaftar" icon="fas fa-info-circle">
                        Tambahkan class turunan <code>Spatie\LaravelSettings\Settings</code> ke array <code>settings</code> di <code>config/settings.php</code>.
                    </x-adminlte-alert>
                @else
                    {{-- Tab Grup Settings --}}
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        @foreach ($groups as $groupKey => $groupMeta)
                            <li class="nav-item">
                                <button type="button"
                                        wire:click="selectGroup('{{ $groupKey }}')"
                                        class="nav-link {{ $activeGroup === $groupKey ? 'active font-weight-bold' : '' }}">
                                    <i class="fas fa-cog mr-1"></i>
                                    {{ $groupMeta['title'] }}
                                    <span class="badge badge-secondary ml-1">{{ $groupKey }}</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    @if (isset($groups[$activeGroup]))
                        @php
                            $currentGroup = $groups[$activeGroup];
                        @endphp

                        <form wire:submit="saveGroup('{{ $activeGroup }}')">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                <small class="text-muted">
                                    Class: <code>{{ $currentGroup['class'] }}</code>
                                </small>
                                <button type="button"
                                        wire:click="reloadGroup('{{ $activeGroup }}')"
                                        wire:loading.attr="disabled"
                                        class="btn btn-xs btn-default">
                                    <i class="fas fa-sync-alt mr-1"></i> Muat Ulang Nilai
                                </button>
                            </div>

                            <div class="row">
                                @foreach ($currentGroup['fields'] as $field)
                                    @php
                                        $fieldName = $field['name'];
                                        $modelPath = "form.{$activeGroup}.{$fieldName}";
                                        $inputId = "setting_{$activeGroup}_{$fieldName}";
                                    @endphp

                                    <div class="col-md-6 mb-3">
                                        @if ($field['type'] === 'bool')
                                            <div class="border rounded p-2 h-100 d-flex align-items-center justify-content-between bg-light">
                                                <div>
                                                    <label class="font-weight-bold mb-0 d-block" for="{{ $inputId }}">
                                                        {{ $field['label'] }}
                                                    </label>
                                                    <small class="text-muted">
                                                        <code>{{ $activeGroup }}.{{ $fieldName }}</code>
                                                    </small>
                                                </div>
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox"
                                                           wire:model="{{ $modelPath }}"
                                                           class="custom-control-input"
                                                           id="{{ $inputId }}">
                                                    <label class="custom-control-label" for="{{ $inputId }}"></label>
                                                </div>
                                            </div>
                                        @elseif ($field['type'] === 'int' || $field['type'] === 'float')
                                            <label class="small font-weight-bold mb-1" for="{{ $inputId }}">
                                                {{ $field['label'] }}
                                                <code class="ml-1 font-weight-normal">{{ $fieldName }}</code>
                                            </label>
                                            <input type="number"
                                                   step="{{ $field['type'] === 'float' ? 'any' : '1' }}"
                                                   wire:model="{{ $modelPath }}"
                                                   id="{{ $inputId }}"
                                                   class="form-control form-control-sm">
                                        @elseif ($field['type'] === 'array')
                                            <label class="small font-weight-bold mb-1" for="{{ $inputId }}">
                                                {{ $field['label'] }} (JSON)
                                                <code class="ml-1 font-weight-normal">{{ $fieldName }}</code>
                                            </label>
                                            <textarea wire:model="{{ $modelPath }}"
                                                      id="{{ $inputId }}"
                                                      rows="3"
                                                      class="form-control form-control-sm text-monospace"></textarea>
                                        @else
                                            <label class="small font-weight-bold mb-1" for="{{ $inputId }}">
                                                {{ $field['label'] }}
                                                @if ($field['encrypted'])
                                                    <span class="badge badge-warning ml-1">
                                                        <i class="fas fa-lock mr-1"></i>Terenkripsi
                                                    </span>
                                                @endif
                                                <code class="ml-1 font-weight-normal">{{ $fieldName }}</code>
                                            </label>
                                            @if ($field['encrypted'])
                                                <input type="password"
                                                       wire:model="{{ $modelPath }}"
                                                       id="{{ $inputId }}"
                                                       class="form-control form-control-sm"
                                                       autocomplete="off">
                                            @elseif ($field['nullable'] || str_contains($fieldName, 'catatan') || str_contains($fieldName, 'pesan'))
                                                <textarea wire:model="{{ $modelPath }}"
                                                          id="{{ $inputId }}"
                                                          rows="2"
                                                          class="form-control form-control-sm"></textarea>
                                            @else
                                                <input type="text"
                                                       wire:model="{{ $modelPath }}"
                                                       id="{{ $inputId }}"
                                                       class="form-control form-control-sm">
                                            @endif
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-end border-top pt-3">
                                <button type="submit"
                                        wire:loading.attr="disabled"
                                        class="btn btn-sm btn-primary">
                                    <i class="fas fa-save mr-1"></i>
                                    Simpan Pengaturan {{ $currentGroup['title'] }}
                                </button>
                            </div>
                        </form>
                    @endif
                @endif
            </x-adminlte-card>
        </div>
    </div>
</div>

@push('js')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('settings-toast', ({ message, type }) => {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type === 'error' ? 'error' : 'success',
                    title: message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            }
        });
    });
</script>
@endpush
