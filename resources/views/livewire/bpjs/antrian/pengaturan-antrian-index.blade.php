<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title">Pengaturan Antrian BPJS</h3>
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
                            igroup-class="col-9" igroup-size="sm" name="kode" label="Cons ID / Kode Faskes" />
                        <x-adminlte-input wire:model="baseUrl" fgroup-class="row" label-class="text-left col-3"
                            igroup-class="col-9" igroup-size="sm" name="baseUrl" label="Base Url"
                            placeholder="https://apijkn.bpjs-kesehatan.go.id/antreanrs/" />
                        <x-adminlte-input wire:model="authUrl" fgroup-class="row" label-class="text-left col-3"
                            igroup-class="col-9" igroup-size="sm" name="authUrl" label="Auth Url (Opsional)" />
                        <x-masked-credential-field field="userKey" label="User Key"
                            :has-value="$hasUserKey" :masked-value="$maskedUserKey"
                            :revealed-value="$revealedUserKey" :is-shown="$showUserKey"
                            :can-reveal="$this->canRevealCredentials" />
                        <x-masked-credential-field field="secretKey" label="Secret Key"
                            :has-value="$hasSecretKey" :masked-value="$maskedSecretKey"
                            :revealed-value="$revealedSecretKey" :is-shown="$showSecretKey"
                            :can-reveal="$this->canRevealCredentials" />
                        <x-adminlte-input-switch name="syncron_antrian" wire:model="syncron_antrian"
                            wire:change="syncAntrian" label="Syncron Antrian BPJS" />

                        <x-adminlte-button type="submit" label="Simpan" wire:loading.attr="disabled" wire:target="save"
                            wire:confirm="Apakah anda ingin menyimpan pengaturan Antrian BPJS?" theme="warning"
                            icon="fas fa-save" />
                    </form>
                @else
                    <div class="mb-3">
                        <p class="text-muted mb-2">
                            Uji koneksi ke server Antrian / Antrean RS BPJS menggunakan konfigurasi yang tersimpan (endpoint Referensi Poliklinik).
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
