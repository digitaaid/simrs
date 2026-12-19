<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ strtoupper(flash()->class) }}" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title">Profil</h3>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'akun' ? 'active' : '' }}"
                            wire:click="$set('activeTab', 'akun')" data-toggle="pill" href="#tabs-akun">
                            <i class="fas fa-user mr-1"></i> Akun
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'keamanan' ? 'active' : '' }}"
                            wire:click="$set('activeTab', 'keamanan')" data-toggle="pill" href="#tabs-keamanan">
                            <i class="fas fa-shield-alt mr-1"></i> Keamanan &amp; 2FA
                            @if ($user->hasTwoFactorEnabled())
                                <span class="badge badge-success ml-1">Aktif</span>
                            @else
                                <span class="badge badge-secondary ml-1">Nonaktif</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane fade {{ $activeTab === 'akun' ? 'show active' : '' }}" id="tabs-akun">
                        <form>
                            <x-adminlte-input wire:model="name" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="name" label="Nama" />
                            <x-adminlte-input wire:model="username" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="username" label="Username" />
                            <x-adminlte-input wire:model="phone" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="phone" label="Phone" />
                            <x-adminlte-input wire:model="email" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="email" type="email" label="Email" />
                            <x-adminlte-input wire:model="password" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="password" type="password" label="Password"
                                placeholder="Isi apabila ingin merubah password" />
                        </form>
                        <x-adminlte-button label="Simpan" wire:click="save" wire:loading.attr="disabled"
                            wire:confirm="Apakah anda ingin menyimpan data profil {{ $user->name }} ?"
                            theme="warning" icon="fas fa-save" class="btn-sm" />
                    </div>

                    <div class="tab-pane fade {{ $activeTab === 'keamanan' ? 'show active' : '' }}" id="tabs-keamanan">
                        <h6 class="font-weight-bold mb-2">
                            <i class="fas fa-lock mr-1 text-primary"></i> Autentikasi Dua Faktor (2FA - TOTP)
                        </h6>
                        <p class="text-muted small">
                            Lindungi akun Anda (khususnya akun Administrator / Privileged) menggunakan kode 6 digit dari aplikasi Authenticator seperti Google Authenticator atau Authy.
                        </p>

                        @if ($user->hasTwoFactorEnabled())
                            <div class="alert alert-success py-2 px-3 small">
                                <i class="fas fa-check-circle mr-1"></i>
                                <strong>2FA Aktif</strong> sejak {{ $user->two_factor_confirmed_at?->translatedFormat('d F Y H:i') }}.
                            </div>

                            @if (! empty($recoveryCodes))
                                <div class="card card-outline card-warning mb-3">
                                    <div class="card-header py-2">
                                        <h6 class="card-title mb-0 small font-weight-bold">
                                            <i class="fas fa-key mr-1"></i> Recovery Codes (Simpan di tempat aman)
                                        </h6>
                                    </div>
                                    <div class="card-body py-2">
                                        <div class="row">
                                            @foreach ($recoveryCodes as $rc)
                                                <div class="col-6 col-md-3 mb-1">
                                                    <code class="d-block p-1 bg-light border text-center">{{ $rc }}</code>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="border rounded p-3 bg-light">
                                <label class="small font-weight-bold text-danger">Nonaktifkan 2FA</label>
                                <div class="input-group input-group-sm" style="max-width: 360px;">
                                    <input type="password" wire:model="disableTwoFactorPassword"
                                        class="form-control @error('disableTwoFactorPassword') is-invalid @enderror"
                                        placeholder="Masukkan password Anda untuk konfirmasi">
                                    <div class="input-group-append">
                                        <button type="button" wire:click="disableTwoFactor" wire:loading.attr="disabled"
                                            wire:confirm="Yakin ingin menonaktifkan 2FA pada akun ini?"
                                            class="btn btn-danger">
                                            <i class="fas fa-times-circle mr-1"></i> Nonaktifkan 2FA
                                        </button>
                                    </div>
                                </div>
                                @error('disableTwoFactorPassword')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        @elseif ($pendingTwoFactorSecret && $qrCodeSvg)
                            <div class="row align-items-center">
                                <div class="col-md-4 text-center mb-3">
                                    <div class="p-2 bg-white border rounded d-inline-block">
                                        {!! $qrCodeSvg !!}
                                    </div>
                                    <div class="mt-2 small text-muted">
                                        Secret Key: <code>{{ $pendingTwoFactorSecret }}</code>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <ol class="small pl-3">
                                        <li>Buka aplikasi <strong>Google Authenticator</strong> atau <strong>Authy</strong> di ponsel Anda.</li>
                                        <li>Scan QR Code di samping (atau masukkan Secret Key secara manual).</li>
                                        <li>Masukkan 6 digit kode yang muncul di aplikasi untuk mengaktifkan 2FA:</li>
                                    </ol>
                                    <div class="input-group input-group-sm mb-2" style="max-width: 320px;">
                                        <input type="text" wire:model="twoFactorCode" maxlength="6"
                                            class="form-control @error('twoFactorCode') is-invalid @enderror"
                                            placeholder="Masukkan 6 digit kode OTP">
                                        <div class="input-group-append">
                                            <button type="button" wire:click="confirmTwoFactorSetup"
                                                wire:loading.attr="disabled" class="btn btn-success">
                                                <i class="fas fa-check mr-1"></i> Aktifkan 2FA
                                            </button>
                                        </div>
                                    </div>
                                    @error('twoFactorCode')
                                        <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        @else
                            <button type="button" wire:click="startTwoFactorSetup" wire:loading.attr="disabled"
                                class="btn btn-primary btn-sm">
                                <i class="fas fa-qrcode mr-1"></i> Mulai Aktivasi 2FA
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
