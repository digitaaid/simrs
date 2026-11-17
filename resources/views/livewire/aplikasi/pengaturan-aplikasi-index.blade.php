<div class="row">
    <x-flash-message />
    @if ($formImport)
        <x-modal size="lg" title="Import Data" icon="fas fa-file-import" theme="dark">
            <x-adminlte-input-file wire:model='fileImport' name="fileImport"
                placeholder="{{ $fileImport ? $fileImport->getClientOriginalName() : 'Pilih File Import' }}"
                igroup-size="sm" label="File Import" />
            <x-slot name="footerSlot">
                <x-adminlte-button class="btn-sm" wire:click='import' class="btn-sm" icon="fas fa-save" theme="success"
                    label="Import" wire:confirm='Apakah anda yakin akan mengimport data dokter ?' />
                <x-adminlte-button theme="danger" wire:click='openFormImport' class="btn-sm" icon="fas fa-times"
                    label="Tutup" data-dismiss="modal" />
            </x-slot>
        </x-modal>
    @endif
    <div class="col-md-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title">Pengaturan</h3>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="pill" href="#tabs-akun">Aplikasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="pill" href="#tabs-anjungan">Anjungan</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tabs-akun">
                        <div class="row">
                            <div class="col-md-6">
                                <x-adminlte-input wire:model="nama" fgroup-class="row" label-class="text-left col-4"
                                    igroup-class="col-8" igroup-size="sm" name="nama" label="Nama" />
                                <x-adminlte-input wire:model="nama_panjang" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="nama_panjang" label="Nama Panjang" />
                                @php
                                    $leftImages = [
                                        'logo_icon' => 'Logo Bundar',
                                        'auth_img' => 'Auth Image',
                                    ];
                                @endphp
                                @foreach ($leftImages as $field => $label)
                                    @php
                                        $value = $this->{$field};
                                        $isTemp = $value && !is_string($value);
                                        $savedUrl = is_string($value) ? $this->getImageUrl($value) : null;
                                    @endphp
                                    <div class="form-group row">
                                        <label for="{{ $field }}" class="text-left col-4">
                                            {{ $label }}
                                        </label>
                                        <div class="col-8">
                                            <input id="{{ $field }}" type="file" name="{{ $field }}"
                                                accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                                                class="form-control form-control-sm" wire:model="{{ $field }}">
                                            <div wire:loading wire:target="{{ $field }}" class="text-info small mt-1">
                                                Mengunggah gambar...
                                            </div>
                                            @error($field)
                                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                            @enderror
                                            @if ($isTemp)
                                                <div class="mt-2">
                                                    @if (method_exists($value, 'isPreviewable') && $value->isPreviewable())
                                                        <img src="{{ $value->temporaryUrl() }}" alt="{{ $label }}"
                                                            class="img-thumbnail" style="max-height: 80px;">
                                                    @else
                                                        <span class="badge badge-info">{{ $value->getClientOriginalName() }}</span>
                                                    @endif
                                                </div>
                                            @elseif ($savedUrl)
                                                <div class="mt-2">
                                                    <a href="{{ $savedUrl }}" target="_blank">
                                                        <img src="{{ $savedUrl }}" alt="{{ $label }}"
                                                            class="img-thumbnail" style="max-height: 80px;">
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <x-adminlte-input wire:model="anjungan_color" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="anjungan_color" label="Warna Anjungan" />
                                @php
                                    $rightImages = [
                                        'anjungan_qr' => 'QR Anjungan',
                                        'anjungan_img_info' => 'Gambar Info Anjungan',
                                        'logo_karcis' => 'Logo Karcis Antrian',
                                    ];
                                @endphp
                                @foreach ($rightImages as $field => $label)
                                    @php
                                        $value = $this->{$field};
                                        $isTemp = $value && !is_string($value);
                                        $savedUrl = is_string($value) ? $this->getImageUrl($value) : null;
                                    @endphp
                                    <div class="form-group row">
                                        <label for="{{ $field }}" class="text-left col-4">
                                            {{ $label }}
                                        </label>
                                        <div class="col-8">
                                            <input id="{{ $field }}" type="file" name="{{ $field }}"
                                                accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                                                class="form-control form-control-sm" wire:model="{{ $field }}">
                                            <div wire:loading wire:target="{{ $field }}" class="text-info small mt-1">
                                                Mengunggah gambar...
                                            </div>
                                            @error($field)
                                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                            @enderror
                                            @if ($isTemp)
                                                <div class="mt-2">
                                                    @if (method_exists($value, 'isPreviewable') && $value->isPreviewable())
                                                        <img src="{{ $value->temporaryUrl() }}" alt="{{ $label }}"
                                                            class="img-thumbnail" style="max-height: 80px;">
                                                    @else
                                                        <span class="badge badge-info">{{ $value->getClientOriginalName() }}</span>
                                                    @endif
                                                </div>
                                            @elseif ($savedUrl)
                                                <div class="mt-2">
                                                    <a href="{{ $savedUrl }}" target="_blank">
                                                        <img src="{{ $savedUrl }}" alt="{{ $label }}"
                                                            class="img-thumbnail" style="max-height: 80px;">
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tabs-anjungan">
                        <div class="row">

                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
            </div>
            <div class="card-footer">
                <x-adminlte-button label="Simpan" class="btn-sm" icon="fas fa-save"
                    wire:click="store" wire:loading.attr="disabled"
                    wire:confirm="Apakah anda yakin ingin menyimpan pengaturan aplikasi ?"
                    theme="success" />
                <x-adminlte-button wire:click='export' wire:confirm='Apakah anda yakin akan mendownload semua data ? '
                    class="btn-sm" title="Export" theme="primary" icon="fas fa-file-export" />
                <x-adminlte-button wire:click='openFormImport' class="btn-sm" title="Import" theme="primary"
                    icon="fas fa-file-import" />
            </div>
        </div>
    </div>
</div>
