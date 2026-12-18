<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title">Pengaturan Kode Medis</h3>
                    </li>
                    <li class="nav-item">
                        <a href="#" wire:click.prevent="$set('activeTab', 'bridging')"
                            class="nav-link {{ $activeTab === 'bridging' ? 'active' : '' }}">
                            <i class="fas fa-plug mr-1"></i> Bridging
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" wire:click.prevent="$set('activeTab', 'koneksi')"
                            class="nav-link {{ $activeTab === 'koneksi' ? 'active' : '' }}">
                            <i class="fas fa-network-wired mr-1"></i> Test Koneksi
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                @if ($activeTab === 'bridging')
                    <form wire:submit="save">
                        <x-adminlte-input wire:model="nama" fgroup-class="row" label-class="text-left col-3"
                            igroup-class="col-9" igroup-size="sm" name="nama" label="Nama Faskes" />
                        <x-adminlte-input wire:model="kode" fgroup-class="row" label-class="text-left col-3"
                            igroup-class="col-9" igroup-size="sm" name="kode" label="Tenant Code / Kode Faskes" />
                        <x-adminlte-input wire:model="baseUrl" fgroup-class="row" label-class="text-left col-3"
                            igroup-class="col-9" igroup-size="sm" name="baseUrl" label="Base Url"
                            placeholder="https://kodemedis.com/" />
                        <x-adminlte-input wire:model="authUrl" fgroup-class="row" label-class="text-left col-3"
                            igroup-class="col-9" igroup-size="sm" name="authUrl" label="Auth Url (Opsional)" />
                        <x-adminlte-input wire:model="apiKeyFaskes" fgroup-class="row" label-class="text-left col-3"
                            igroup-class="col-9" igroup-size="sm" name="apiKeyFaskes" label="API Key Faskes" />
                        <x-adminlte-input wire:model="email" fgroup-class="row" label-class="text-left col-3"
                            igroup-class="col-9" igroup-size="sm" name="email" label="Email (Opsional)" />
                        <x-adminlte-input wire:model="apiKeyEmail" fgroup-class="row" label-class="text-left col-3"
                            igroup-class="col-9" igroup-size="sm" name="apiKeyEmail" label="API Key Email (Opsional)" />

                        <x-adminlte-button type="submit" label="Simpan" wire:loading.attr="disabled" wire:target="save"
                            wire:confirm="Apakah anda ingin menyimpan pengaturan Kode Medis?" theme="warning"
                            icon="fas fa-save" />
                    </form>
                @else
                    <div class="mb-3">
                        <p class="text-muted mb-2">
                            Uji koneksi ke server Kode Medis menggunakan konfigurasi yang tersimpan (endpoint Auth Token).
                        </p>
                        <x-adminlte-button wire:click="testKoneksi" wire:loading.attr="disabled" wire:target="testKoneksi"
                            theme="primary" icon="fas fa-sync-alt" label="Uji Koneksi Sekarang" />
                    </div>

                    <div wire:loading wire:target="testKoneksi" class="mb-2">
                        @include('components.placeholder.placeholder-text')
                    </div>

                    @if ($testResult)
                        <div class="alert alert-{{ $testResult['ok'] ? 'success' : 'danger' }} mb-0">
                            <h6 class="mb-1">
                                <i class="fas fa-{{ $testResult['ok'] ? 'check-circle' : 'exclamation-triangle' }}"></i>
                                Status: {{ $testResult['ok'] ? 'Terhubung' : 'Gagal Terhubung' }} (Code: {{ $testResult['code'] }})
                            </h6>
                            <div>Pesan: {{ $testResult['message'] }}</div>
                            <small class="d-block mt-1">
                                Latency: {{ $testResult['latency_ms'] }} ms | Diperiksa pada: {{ $testResult['checked_at'] }}
                            </small>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
