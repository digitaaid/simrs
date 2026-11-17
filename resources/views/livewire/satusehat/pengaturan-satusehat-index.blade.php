<div class="row">
    <x-loading-overlay />
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ strtoupper(flash()->class) }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title">Pengaturan Satu Sehat</h3>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'briding' ? 'active' : '' }}"
                            wire:click="$set('activeTab', 'briding')" data-toggle="pill" href="#tabs-akun">Briding</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'koneksi' ? 'active' : '' }}"
                            wire:click="$set('activeTab', 'koneksi')" data-toggle="pill" href="#tabs-identitas">
                            Uji Koneksi & Token
                            @if ($token)
                                <span class="badge badge-success ml-1">Token Aktif</span>
                            @else
                                <span class="badge badge-warning ml-1">Belum Ada Token</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    {{-- TAB BRIDGING --}}
                    <div class="tab-pane fade {{ $activeTab === 'briding' ? 'show active' : '' }}" id="tabs-akun">
                        <div class="row">
                            <div class="col-md-6">
                                <x-adminlte-input wire:model="nama" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="nama" label="Nama Faskes" />
                                <x-adminlte-input wire:model="kode" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="kode"
                                    label="Kode Faskes (Org ID)" />
                                <x-adminlte-input wire:model="baseUrl" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="baseUrl" label="Base Url" />
                                <x-adminlte-input wire:model="authUrl" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="authUrl" label="Auth Url" />
                                <x-adminlte-input wire:model="userKey" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="userKey"
                                    label="User Key (Client ID)" />
                                <x-adminlte-input wire:model="secretKey" fgroup-class="row"
                                    label-class="text-left col-3" igroup-class="col-9" igroup-size="sm" name="secretKey"
                                    label="Secret Key" />
                            </div>
                            <div class="col-md-6">
                                <x-adminlte-input wire:model="phone" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="phone" label="Phone" />
                                <x-adminlte-input wire:model="email" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="email" label="Email" />
                                <x-adminlte-input wire:model="url" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="url" label="Url" />
                                <x-adminlte-input wire:model="address" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="address" label="Address" />
                                <x-adminlte-input wire:model="postalCode" fgroup-class="row"
                                    label-class="text-left col-3" igroup-class="col-9" igroup-size="sm"
                                    name="postalCode" label="PostalCode" />
                                <x-adminlte-input wire:model="province" fgroup-class="row"
                                    label-class="text-left col-3" igroup-class="col-9" igroup-size="sm"
                                    name="province" label="Province" />
                                <x-adminlte-input wire:model="city" fgroup-class="row" label-class="text-left col-3"
                                    igroup-class="col-9" igroup-size="sm" name="city" label="City" />
                                <x-adminlte-input wire:model="district" fgroup-class="row"
                                    label-class="text-left col-3" igroup-class="col-9" igroup-size="sm"
                                    name="district" label="District" />
                                <x-adminlte-input wire:model="village" fgroup-class="row"
                                    label-class="text-left col-3" igroup-class="col-9" igroup-size="sm"
                                    name="village" label="Village" />
                            </div>
                        </div>

                        <div class="mt-2">
                            <x-adminlte-button label="Simpan Pengaturan" wire:click="save"
                                wire:confirm="Apakah anda ingin menyimpan data pengaturan Satu Sehat ?"
                                form="formUpdate" theme="warning" icon="fas fa-save" class="mr-1" />
                            <x-adminlte-button label="Test Token" wire:click="testToken" theme="info"
                                icon="fas fa-key" class="mr-1" />
                            <x-adminlte-button label="Test Terhubung Satu Sehat" wire:click="testKoneksi"
                                theme="success" icon="fas fa-plug" />
                            <span wire:loading wire:target="save,testToken,testKoneksi,testPatientByNik"
                                class="ml-2 text-primary">
                                <i class="fas fa-spinner fa-spin"></i> Memproses...
                            </span>
                        </div>
                    </div>

                    {{-- TAB UJI KONEKSI & TOKEN --}}
                    <div class="tab-pane fade {{ $activeTab === 'koneksi' ? 'show active' : '' }}"
                        id="tabs-identitas">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card card-outline card-info">
                                    <div class="card-header">
                                        <h3 class="card-title"><i class="fas fa-key mr-1"></i> 1. Uji Autentikasi &
                                            Token OAuth2</h3>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted mb-2">
                                            Menguji kredensial <strong>Auth Url</strong>, <strong>User Key (Client
                                                ID)</strong>, dan <strong>Secret Key</strong> untuk mendapatkan Access
                                            Token dari server SATUSEHAT.
                                        </p>
                                        <div class="form-group">
                                            <label>Token Saat Ini (Cache):</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control"
                                                    value="{{ $token ?? 'Belum ada token tersimpan di cache' }}"
                                                    readonly>
                                                <div class="input-group-append">
                                                    <span
                                                        class="input-group-text {{ $token ? 'bg-success' : 'bg-secondary' }}">
                                                        <i
                                                            class="fas {{ $token ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <x-adminlte-button label="Test Generate Token" wire:click="testToken"
                                            theme="info" icon="fas fa-sync-alt" class="btn-sm" />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card card-outline card-success">
                                    <div class="card-header">
                                        <h3 class="card-title"><i class="fas fa-plug mr-1"></i> 2. Uji Koneksi FHIR
                                            SATUSEHAT</h3>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted mb-2">
                                            Menguji keterhubungan ke <strong>Base Url</strong> FHIR SATUSEHAT dengan
                                            memvalidasi <strong>Kode Faskes (Organization ID)</strong> atau pencarian
                                            NIK Pasien.
                                        </p>
                                        <div class="mb-3">
                                            <x-adminlte-button
                                                label="Test Terhubung Organization ({{ $kode ?: 'Kode Faskes' }})"
                                                wire:click="testKoneksi" theme="success" icon="fas fa-hospital"
                                                class="btn-sm" />
                                        </div>
                                        <hr class="my-2">
                                        <label class="mb-1">Uji Coba Pencarian FHIR Patient (NIK):</label>
                                        <x-adminlte-input wire:model="testNik" name="testNik"
                                            placeholder="Masukkan 16 Digit NIK Pasien" igroup-size="sm">
                                            <x-slot name="appendSlot">
                                                <x-adminlte-button wire:click="testPatientByNik" theme="primary"
                                                    icon="fas fa-user-check" label="Test Patient" />
                                            </x-slot>
                                        </x-adminlte-input>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div wire:loading wire:target="testToken,testKoneksi,testPatientByNik" class="col-md-12 mb-3">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-spinner fa-spin mr-2"></i> Sedang menghubungi server SATUSEHAT
                                Kemenkes...
                            </div>
                        </div>

                        @if ($testStatus)
                            <div class="row" wire:loading.remove
                                wire:target="testToken,testKoneksi,testPatientByNik">
                                <div class="col-md-12">
                                    <div class="card card-outline card-{{ $testStatus }}">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                <i
                                                    class="fas {{ $testStatus === 'success' ? 'fa-check-circle text-success' : 'fa-exclamation-triangle text-danger' }} mr-1"></i>
                                                <strong>{{ $testTitle }}</strong>
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-2">{{ $testMessage }}</p>
                                            @if ($testResponse)
                                                <label class="mb-1">Detail Response Server SATUSEHAT:</label>
                                                <pre class="bg-dark text-light p-3 rounded mb-0" style="max-height: 300px; overflow-y: auto; font-size: 12px;">{{ json_encode($testResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
