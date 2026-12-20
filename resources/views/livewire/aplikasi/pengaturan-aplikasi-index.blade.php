<div class="row">
    <x-flash-message />
    @if ($formImport)
        <x-modal size="lg" title="Import Pengaturan Aplikasi" icon="fas fa-file-import" theme="dark">
            <x-adminlte-input-file wire:model="fileImport" name="fileImport"
                placeholder="{{ $fileImport ? $fileImport->getClientOriginalName() : 'Pilih File Import (.xlsx)' }}"
                igroup-size="sm" label="File Import" />
            <x-slot name="footerSlot">
                <x-adminlte-button class="btn-sm" wire:click="import" wire:loading.attr="disabled" icon="fas fa-save"
                    theme="success" label="Import"
                    wire:confirm="Apakah anda yakin akan mengimport data pengaturan aplikasi ?" />
                <x-adminlte-button theme="danger" wire:click="openFormImport" class="btn-sm" icon="fas fa-times"
                    label="Tutup" data-dismiss="modal" />
            </x-slot>
        </x-modal>
    @endif

    <div class="col-md-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="pengaturan-tabs" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title"><i class="fas fa-clinic-medical mr-1"></i> Profil Klinik &amp; Aplikasi</h3>
                    </li>
                    <li class="nav-item">
                        <a wire:ignore.self class="nav-link active" data-toggle="pill" href="#tabs-profil" role="tab">
                            <i class="fas fa-hospital mr-1"></i> Profil &amp; Kop Surat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a wire:ignore.self class="nav-link" data-toggle="pill" href="#tabs-branding" role="tab">
                            <i class="fas fa-image mr-1"></i> Logo &amp; Branding
                        </a>
                    </li>
                    <li class="nav-item">
                        <a wire:ignore.self class="nav-link" data-toggle="pill" href="#tabs-anjungan" role="tab">
                            <i class="fas fa-desktop mr-1"></i> Anjungan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a wire:ignore.self class="nav-link" data-toggle="pill" href="#tabs-sistem" role="tab">
                            <i class="fas fa-sliders-h mr-1"></i> Sistem (Laravel Settings)
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">
                    {{-- TAB 1: PROFIL & KOP SURAT --}}
                    <div wire:ignore.self class="tab-pane fade show active" id="tabs-profil" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-3">
                                    <i class="fas fa-id-card mr-1"></i> Identitas Faskes / Klinik
                                </h6>
                                <x-adminlte-input wire:model.live="nama" fgroup-class="row" label-class="text-left col-4"
                                    igroup-class="col-8" igroup-size="sm" name="nama" label="Nama Singkat *"
                                    placeholder="Contoh: Klinik Sehat" />
                                <x-adminlte-input wire:model.live="nama_panjang" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="nama_panjang" label="Nama Resmi / Kop"
                                    placeholder="Contoh: Klinik Utama Sehat Sentosa" />
                                <x-adminlte-input wire:model="badan_hukum" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="badan_hukum" label="Badan Hukum / PT"
                                    placeholder="Contoh: PT. Sehat Sentosa Medika" />
                                <x-adminlte-input wire:model="kode_faskes" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="kode_faskes" label="Kode Faskes"
                                    placeholder="Kode PPK BPJS / Kode Kemenkes" />
                                <x-adminlte-input wire:model="no_izin_sarana" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="no_izin_sarana" label="No. Izin Sarana"
                                    placeholder="Nomor izin operasional / sarana farmasi" />
                                <x-adminlte-input wire:model="tagline" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="tagline" label="Tagline"
                                    placeholder="Contoh: Layanan Pendaftaran Terpadu" />
                                <div class="form-group row">
                                    <label for="landing_page_aktif" class="text-left col-4 col-form-label col-form-label-sm">
                                        Landing Page
                                    </label>
                                    <div class="col-8 d-flex flex-column justify-content-center">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="landing_page_aktif"
                                                wire:model="landing_page_aktif">
                                            <label class="custom-control-label font-weight-bold" for="landing_page_aktif">
                                                Aktifkan Landing Page
                                            </label>
                                        </div>
                                        <small class="text-muted">
                                            Jika tidak dicentang, pengunjung yang mengakses halaman utama (<code>/</code>) akan langsung diarahkan ke halaman Home (jika sudah login) atau halaman Login.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-3">
                                    <i class="fas fa-map-marker-alt mr-1"></i> Alamat &amp; Kontak (Kop Surat &amp; PDF)
                                </h6>
                                <x-adminlte-input wire:model.live="alamat" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="alamat" label="Alamat Baris 1"
                                    placeholder="Jl. Raya ..., Desa/Kelurahan ..." />
                                <x-adminlte-input wire:model.live="alamat_baris_2" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="alamat_baris_2" label="Alamat Baris 2"
                                    placeholder="Kec. ..., Kab/Kota ..., Provinsi, Kode Pos" />
                                <x-adminlte-input wire:model.live="kota" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="kota" label="Kota (Tanda Tangan)"
                                    placeholder="Contoh: Cirebon / Bandung / Jakarta" />
                                <x-adminlte-input wire:model.live="telepon" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="telepon" label="Telepon"
                                    placeholder="Contoh: (0231) 8844992" />
                                <x-adminlte-input wire:model.live="whatsapp" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="whatsapp" label="WhatsApp"
                                    placeholder="Contoh: 0812-2087-7566" />
                                <x-adminlte-input wire:model.live="email" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="email" label="Email"
                                    placeholder="info@klinikanda.com" />
                                <x-adminlte-input wire:model.live="website" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="website" label="Website"
                                    placeholder="www.klinikanda.com" />
                                <x-adminlte-input wire:model.live="kop_baris_kontak" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    name="kop_baris_kontak" label="Baris Kontak Kop"
                                    placeholder="Kosongkan untuk otomatis (Website - WhatsApp)" />
                            </div>
                        </div>

                        {{-- Live Preview Kop Surat PDF --}}
                        <div class="mt-3 p-3 border rounded bg-light">
                            <div class="small text-muted font-weight-bold mb-2">
                                <i class="fas fa-eye mr-1"></i> Pratinjau Kop Surat Cetakan PDF
                            </div>
                            @php
                                $previewLogo = null;
                                if ($logo_kop && ! is_string($logo_kop) && method_exists($logo_kop, 'isPreviewable') && $logo_kop->isPreviewable()) {
                                    $previewLogo = $logo_kop->temporaryUrl();
                                } elseif (is_string($logo_kop) && $this->getImageUrl($logo_kop)) {
                                    $previewLogo = $this->getImageUrl($logo_kop);
                                } elseif (is_string($logo_karcis) && $this->getImageUrl($logo_karcis)) {
                                    $previewLogo = $this->getImageUrl($logo_karcis);
                                } elseif (is_string($logo_icon) && $this->getImageUrl($logo_icon)) {
                                    $previewLogo = $this->getImageUrl($logo_icon);
                                } else {
                                    $previewLogo = asset('vendor/adminlte/dist/img/AdminLTELogo.png');
                                }
                            @endphp
                            <div class="bg-white border p-2 d-flex align-items-center" style="gap: 14px;">
                                <img src="{{ $previewLogo }}" alt="Logo Kop" style="max-height: 48px; width: auto;">
                                <div style="font-size: 12px; line-height: 1.35;">
                                    <div class="font-weight-bold text-uppercase" style="font-size: 14px;">
                                        {{ $nama_panjang ?: ($nama ?: 'NAMA KLINIK') }}
                                    </div>
                                    @if ($alamat)
                                        <div>{{ $alamat }}</div>
                                    @endif
                                    @if ($alamat_baris_2)
                                        <div>{{ $alamat_baris_2 }}</div>
                                    @endif
                                    @if ($this->previewKopKontak)
                                        <div>{{ $this->previewKopKontak }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TAB 2: LOGO & BRANDING --}}
                    <div class="tab-pane fade" id="tabs-branding" role="tabpanel">
                        <div class="row">
                            @php
                                $brandingImages = [
                                    'logo_icon' => ['label' => 'Logo Sidebar / Favicon', 'help' => 'Digunakan pada sidebar, favicon, dan header display.'],
                                    'logo_kop' => ['label' => 'Logo Kop Surat PDF', 'help' => 'Digunakan pada cetakan rekam medis, nota, resep, dan surat. Jika kosong akan memakai Logo Karcis/Sidebar.'],
                                    'logo_karcis' => ['label' => 'Logo Karcis & SEP', 'help' => 'Digunakan pada karcis antrian dan cetakan BPJS (SEP/SPRI/Surat Kontrol).'],
                                    'auth_img' => ['label' => 'Gambar Halaman Login', 'help' => 'Banner atau logo pada halaman autentikasi.'],
                                ];
                            @endphp
                            @foreach ($brandingImages as $field => $meta)
                                @php
                                    $value = $this->{$field};
                                    $isTemp = $value && ! is_string($value);
                                    $savedUrl = is_string($value) ? $this->getImageUrl($value) : null;
                                @endphp
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 h-100">
                                        <label for="{{ $field }}" class="font-weight-bold mb-1">
                                            {{ $meta['label'] }}
                                        </label>
                                        <p class="text-muted small mb-2">{{ $meta['help'] }}</p>
                                        <input id="{{ $field }}" type="file" name="{{ $field }}"
                                            accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                                            class="form-control form-control-sm" wire:model="{{ $field }}">
                                        <div wire:loading wire:target="{{ $field }}" class="text-info small mt-1">
                                            <i class="fas fa-spinner fa-spin mr-1"></i> Mengunggah gambar...
                                        </div>
                                        @error($field)
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                        @if ($isTemp)
                                            <div class="mt-2">
                                                @if (method_exists($value, 'isPreviewable') && $value->isPreviewable())
                                                    <img src="{{ $value->temporaryUrl() }}" alt="{{ $meta['label'] }}"
                                                        class="img-thumbnail" style="max-height: 80px;">
                                                @else
                                                    <span class="badge badge-info">{{ $value->getClientOriginalName() }}</span>
                                                @endif
                                            </div>
                                        @elseif ($savedUrl)
                                            <div class="mt-2">
                                                <a href="{{ $savedUrl }}" target="_blank">
                                                    <img src="{{ $savedUrl }}" alt="{{ $meta['label'] }}"
                                                        class="img-thumbnail" style="max-height: 80px;">
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- TAB 3: ANJUNGAN --}}
                    <div wire:ignore.self class="tab-pane fade" id="tabs-anjungan" role="tabpanel">
                        @php
                            $anjunganPresets = \App\Models\Pengaturan::anjunganColorPresets();
                            $previewModel = new \App\Models\Pengaturan(['anjungan_color' => $anjungan_color ?: 'green']);
                            $previewTheme = $previewModel->anjunganTheme();
                        @endphp
                        <div class="row mb-3">
                            <div class="col-md-7">
                                <label class="small font-weight-bold d-block mb-2">
                                    <i class="fas fa-palette mr-1 text-primary"></i> Pilih Tema Warna Anjungan &amp; Display Antrian
                                </label>
                                <div class="d-flex flex-wrap mb-2" style="gap: 8px;">
                                    @foreach ($anjunganPresets as $presetKey => $preset)
                                        @php
                                            $isActive = strtolower((string) $anjungan_color) === $presetKey;
                                        @endphp
                                        <button type="button"
                                            wire:click="$set('anjungan_color', '{{ $presetKey }}')"
                                            class="btn btn-sm d-inline-flex align-items-center {{ $isActive ? 'border-dark shadow-sm font-weight-bold' : 'btn-outline-secondary' }}"
                                            style="gap: 6px; padding: 5px 10px; border-radius: 8px; {{ $isActive ? 'background-color: ' . $preset['soft'] . '; color: ' . $preset['primary_dark'] . '; border-width: 2px;' : '' }}"
                                            title="{{ $preset['label'] }}">
                                            <span style="width: 16px; height: 16px; border-radius: 50%; display: inline-block; background: linear-gradient(135deg, {{ $preset['primary_dark'] }}, {{ $preset['accent'] }}); border: 1px solid rgba(0,0,0,0.15);"></span>
                                            <span>{{ $preset['label'] }}</span>
                                        </button>
                                    @endforeach
                                </div>

                                <div class="input-group input-group-sm mt-2" style="max-width: 380px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold">Kode / Kustom</span>
                                    </div>
                                    <input type="text" wire:model.live.debounce.300ms="anjungan_color"
                                        id="anjungan_color" name="anjungan_color"
                                        class="form-control form-control-sm"
                                        placeholder="green / blue / teal / purple atau #059669">
                                    <div class="input-group-append">
                                        <input type="color"
                                            value="{{ $previewTheme['primary'] }}"
                                            onchange="@this.set('anjungan_color', this.value)"
                                            class="form-control form-control-sm p-1"
                                            style="width: 42px; cursor: pointer;"
                                            title="Pilih warna kustom">
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    Pilih salah satu preset di atas atau gunakan pemilih warna kustom untuk menyesuaikan tema halaman Anjungan Antrian, Display Antrian, dan Display Farmasi.
                                </small>
                            </div>
                            <div class="col-md-5 mt-3 mt-md-0">
                                <label class="small font-weight-bold d-block mb-2">Pratinjau Tema Aktif</label>
                                <div class="rounded p-3 border" style="background: linear-gradient(135deg, {{ $previewTheme['bg_start'] }} 0%, {{ $previewTheme['bg_end'] }} 100%); border-color: {{ $previewTheme['border_accent'] }} !important;">
                                    <div class="rounded p-2 text-white mb-2 d-flex align-items-center justify-content-between"
                                        style="background: linear-gradient(135deg, {{ $previewTheme['primary_dark'] }} 0%, {{ $previewTheme['mid'] }} 48%, {{ $previewTheme['accent'] }} 100%);">
                                        <span class="font-weight-bold small"><i class="fas fa-tv mr-1"></i> ANJUNGAN &amp; DISPLAY</span>
                                        <span class="badge badge-light" style="color: {{ $previewTheme['primary_dark'] }};">{{ $previewTheme['label'] }}</span>
                                    </div>
                                    <div class="d-flex" style="gap: 8px;">
                                        <div class="flex-fill rounded p-2 text-white text-center small font-weight-bold"
                                            style="background: linear-gradient(135deg, {{ $previewTheme['primary_dark'] }}, {{ $previewTheme['mid'] }});">
                                            Tombol / Poli
                                        </div>
                                        <div class="flex-fill rounded p-2 text-white text-center small font-weight-bold"
                                            style="background: linear-gradient(135deg, {{ $previewTheme['accent_dark'] }}, {{ $previewTheme['accent'] }});">
                                            Loket / Farmasi
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                                <div class="row">
                                    @php
                                        $anjunganImages = [
                                            'anjungan_qr' => 'QR Code Anjungan',
                                            'anjungan_img_info' => 'Gambar Info Anjungan',
                                        ];
                                    @endphp
                                    @foreach ($anjunganImages as $field => $label)
                                        @php
                                            $value = $this->{$field};
                                            $isTemp = $value && ! is_string($value);
                                            $savedUrl = is_string($value) ? $this->getImageUrl($value) : null;
                                        @endphp
                                        <div class="col-md-6 mb-3">
                                            <div class="border rounded p-3 h-100">
                                                <label for="{{ $field }}" class="font-weight-bold mb-2">
                                                    {{ $label }}
                                                </label>
                                                <input id="{{ $field }}" type="file" name="{{ $field }}"
                                                    accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                                                    class="form-control form-control-sm" wire:model="{{ $field }}">
                                                <div wire:loading wire:target="{{ $field }}" class="text-info small mt-1">
                                                    <i class="fas fa-spinner fa-spin mr-1"></i> Mengunggah gambar...
                                                </div>
                                                @error($field)
                                                    <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                                @enderror
                                                @if ($isTemp)
                                                    <div class="mt-2">
                                                        @if (method_exists($value, 'isPreviewable') && $value->isPreviewable())
                                                            <img src="{{ $value->temporaryUrl() }}" alt="{{ $label }}"
                                                                class="img-thumbnail" style="max-height: 90px;">
                                                        @else
                                                            <span class="badge badge-info">{{ $value->getClientOriginalName() }}</span>
                                                        @endif
                                                    </div>
                                                @elseif ($savedUrl)
                                                    <div class="mt-2">
                                                        <a href="{{ $savedUrl }}" target="_blank">
                                                            <img src="{{ $savedUrl }}" alt="{{ $label }}"
                                                                class="img-thumbnail" style="max-height: 90px;">
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                    {{-- TAB 4: SISTEM (SPATIE LARAVEL SETTINGS) --}}
                    <div wire:ignore.self class="tab-pane fade" id="tabs-sistem" role="tabpanel">
                        <livewire:admin.laravel-settings-index />
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex align-items-center" style="gap: 8px;">
                <button type="button" class="btn btn-sm btn-success" wire:click="store"
                    wire:loading.attr="disabled"
                    wire:confirm="Apakah anda yakin ingin menyimpan pengaturan aplikasi & profil klinik ?">
                    <span wire:loading.remove wire:target="store">
                        <i class="fas fa-save mr-1"></i> Simpan Pengaturan
                    </span>
                    <span wire:loading wire:target="store">
                        <i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...
                    </span>
                </button>
                <x-adminlte-button wire:click="export" wire:loading.attr="disabled"
                    wire:confirm="Apakah anda yakin akan mendownload backup pengaturan?"
                    class="btn-sm" title="Export Backup" label="Export" theme="primary" icon="fas fa-file-export" />
                <x-adminlte-button wire:click="openFormImport" class="btn-sm" title="Import Backup" label="Import"
                    theme="secondary" icon="fas fa-file-import" />
            </div>
        </div>
    </div>
</div>
