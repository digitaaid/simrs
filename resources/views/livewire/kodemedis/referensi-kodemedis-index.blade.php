<div class="row" x-data="{
    copiedCode: null,
    copyCode(code) {
        if (!code) return;
        navigator.clipboard.writeText(code);
        this.copiedCode = code;
        setTimeout(() => { if (this.copiedCode === code) this.copiedCode = null; }, 1500);
    }
}">
    <x-flash-message />
    <div class="col-md-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title">Referensi Kode Medis</h3>
                    </li>
                    <li class="nav-item">
                        <a href="#" wire:click.prevent="switchTab('snomed')"
                            class="nav-link {{ $activeTab === 'snomed' ? 'active' : '' }}">
                            <i class="fas fa-notes-medical mr-1"></i> SNOMED CT
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" wire:click.prevent="switchTab('icd')"
                            class="nav-link {{ $activeTab === 'icd' ? 'active' : '' }}">
                            <i class="fas fa-stethoscope mr-1"></i> ICD
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" wire:click.prevent="switchTab('loinc')"
                            class="nav-link {{ $activeTab === 'loinc' ? 'active' : '' }}">
                            <i class="fas fa-vials mr-1"></i> LOINC
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" wire:click.prevent="switchTab('kfa')"
                            class="nav-link {{ $activeTab === 'kfa' ? 'active' : '' }}">
                            <i class="fas fa-pills mr-1"></i> KFA
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" wire:click.prevent="switchTab('kptl')"
                            class="nav-link {{ $activeTab === 'kptl' ? 'active' : '' }}">
                            <i class="fas fa-procedures mr-1"></i> KPTL
                        </a>
                    </li>
                    @if (!is_null($searchQuota))
                        <li class="ml-auto pt-2 pr-3">
                            <span class="badge badge-light">
                                Kuota Harian: {{ $searchUsed ?? 0 }} / {{ $searchQuota }}
                            </span>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="card-body">
                @if ($errorMessage)
                    <div class="alert alert-danger alert-dismissible">
                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ $errorMessage }}
                        <a href="{{ route('pengaturan.kodemedis.index') }}" class="alert-link ml-2">Cek Pengaturan Kode Medis</a>
                    </div>
                @endif

                @if ($originalText && $translatedText && strtolower($originalText) !== strtolower($translatedText))
                    <div class="alert alert-info py-2 mb-3">
                        <small>
                            <i class="fas fa-language mr-1"></i>
                            Terjemahan otomatis: <strong>{{ $originalText }}</strong> &rarr; <strong>{{ $translatedText }}</strong>
                        </small>
                    </div>
                @endif

                {{-- TAB SNOMED CT --}}
                @if ($activeTab === 'snomed')
                    <form wire:submit="searchSnomed(0)" class="mb-3">
                        <div class="row">
                            <div class="col-md-2">
                                <label class="small mb-1">Mode</label>
                                <select wire:model.live="snomedMode" class="form-control form-control-sm">
                                    <option value="semantic">Semantic Search (Kuota)</option>
                                    <option value="concepts">Telusur Konsep (Gratis)</option>
                                </select>
                            </div>
                            @if ($snomedMode === 'semantic')
                                <div class="col-md-4">
                                    <label class="small mb-1">Kata Kunci / Concept ID</label>
                                    <input type="text" wire:model="snomedQuery" class="form-control form-control-sm"
                                        placeholder="Contoh: sakit kepala sebelah kanan">
                                </div>
                                <div class="col-md-2">
                                    <label class="small mb-1">Cari Berdasarkan</label>
                                    <select wire:model="snomedSearchField" class="form-control form-control-sm">
                                        <option value="term">Makna / Term</option>
                                        <option value="concept_id">Concept ID</option>
                                    </select>
                                </div>
                            @endif
                            <div class="col-md-2">
                                <label class="small mb-1">Semantic Tag</label>
                                <select wire:model="snomedTag" class="form-control form-control-sm">
                                    <option value="">-- Semua Tag --</option>
                                    @foreach ($snomedTags as $tag)
                                        <option value="{{ $tag }}">{{ $tag }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-sm btn-block" wire:loading.attr="disabled">
                                    <i class="fas fa-search mr-1"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    <div wire:loading wire:target="searchSnomed" class="mb-2">
                        @include('components.placeholder.placeholder-text')
                    </div>

                    @if (!empty($snomedResults))
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 140px;">Concept ID</th>
                                        <th>Term (EN)</th>
                                        <th>Terjemahan (ID)</th>
                                        <th style="width: 150px;">Semantic Tag</th>
                                        @if ($snomedMode === 'semantic')
                                            <th style="width: 80px;">Score</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($snomedResults as $row)
                                        <tr>
                                            <td>
                                                <code>{{ $row['concept_id'] ?? '-' }}</code>
                                                @if (!empty($row['concept_id']))
                                                    <button type="button" class="btn btn-xs btn-outline-secondary ml-1"
                                                        @click="copyCode('{{ $row['concept_id'] }}')" title="Salin kode">
                                                        <i class="fas" :class="copiedCode === '{{ $row['concept_id'] }}' ? 'fa-check text-success' : 'fa-copy'"></i>
                                                    </button>
                                                @endif
                                            </td>
                                            <td>{{ $row['term'] ?? '-' }}</td>
                                            <td>{{ $row['term_id'] ?? '-' }}</td>
                                            <td><span class="badge badge-info">{{ $row['semantic_tag'] ?? '-' }}</span></td>
                                            @if ($snomedMode === 'semantic')
                                                <td>{{ isset($row['score']) ? number_format((float) $row['score'] * 100, 2, ',', '.') . '%' : '-' }}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($snomedMode === 'concepts' && $snomedTotal > $snomedSize)
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">Total: {{ number_format($snomedTotal) }} konsep (Halaman {{ $snomedPage + 1 }})</small>
                                <div>
                                    <button type="button" class="btn btn-xs btn-secondary" wire:click="searchSnomed({{ $snomedPage - 1 }})"
                                        @disabled($snomedPage <= 0)>Sebelumnya</button>
                                    <button type="button" class="btn btn-xs btn-secondary" wire:click="searchSnomed({{ $snomedPage + 1 }})"
                                        @disabled(($snomedPage + 1) * $snomedSize >= $snomedTotal)>Berikutnya</button>
                                </div>
                            </div>
                        @endif
                    @endif
                @endif

                {{-- TAB ICD --}}
                @if ($activeTab === 'icd')
                    <form wire:submit="searchIcd(0)" class="mb-3">
                        <div class="row">
                            <div class="col-md-2">
                                <label class="small mb-1">Mode</label>
                                <select wire:model.live="icdMode" class="form-control form-control-sm">
                                    <option value="catalog">Katalog ICD (Bebas Kuota)</option>
                                    <option value="semantic">Semantic Search (Kuota)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="small mb-1">Kata Kunci / Kode ICD</label>
                                <input type="text" wire:model="icdQuery" class="form-control form-control-sm"
                                    placeholder="{{ $icdMode === 'catalog' ? 'Kosongkan untuk telusur semua...' : 'Contoh: usus buntu pecah' }}">
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Sistem ICD</label>
                                <select wire:model="icdSystem" class="form-control form-control-sm">
                                    <option value="">-- Semua Sistem --</option>
                                    <option value="ICD_10_2010_IM">ICD-10 (Diagnosa)</option>
                                    <option value="ICD_9CM_2010_IM">ICD-9-CM (Prosedur)</option>
                                    <option value="ICD_O_MORFOLOGY">ICD-O (Morfologi)</option>
                                </select>
                            </div>
                            @if ($icdMode === 'catalog')
                                <div class="col-md-2">
                                    <label class="small mb-1">Cari Berdasarkan</label>
                                    <select wire:model="icdSearchField" class="form-control form-control-sm">
                                        <option value="description">Deskripsi</option>
                                        <option value="code">Prefix Kode</option>
                                    </select>
                                </div>
                            @endif
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-sm btn-block" wire:loading.attr="disabled">
                                    <i class="fas fa-search mr-1"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    <div wire:loading wire:target="searchIcd" class="mb-2">
                        @include('components.placeholder.placeholder-text')
                    </div>

                    @if (!empty($icdResults))
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 130px;">Kode</th>
                                        <th>Deskripsi</th>
                                        <th style="width: 170px;">Sistem</th>
                                        @if ($icdMode === 'semantic')
                                            <th style="width: 80px;">Score</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($icdResults as $row)
                                        <tr>
                                            <td>
                                                <code>{{ $row['code'] ?? '-' }}</code>
                                                @if (!empty($row['code']))
                                                    <button type="button" class="btn btn-xs btn-outline-secondary ml-1"
                                                        @click="copyCode('{{ $row['code'] }}')" title="Salin kode">
                                                        <i class="fas" :class="copiedCode === '{{ $row['code'] }}' ? 'fa-check text-success' : 'fa-copy'"></i>
                                                    </button>
                                                @endif
                                            </td>
                                            <td>{{ $row['description'] ?? '-' }}</td>
                                            <td><span class="badge badge-secondary">{{ $row['system'] ?? '-' }}</span></td>
                                            @if ($icdMode === 'semantic')
                                                <td>{{ isset($row['score']) ? number_format((float) $row['score'] * 100, 2, ',', '.') . '%' : '-' }}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($icdMode === 'catalog' && $icdTotalPages > 1)
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">Total: {{ number_format($icdTotal) }} data (Halaman {{ $icdPage + 1 }} dari {{ $icdTotalPages }})</small>
                                <div>
                                    <button type="button" class="btn btn-xs btn-secondary" wire:click="searchIcd({{ $icdPage - 1 }})"
                                        @disabled($icdPage <= 0)>Sebelumnya</button>
                                    <button type="button" class="btn btn-xs btn-secondary" wire:click="searchIcd({{ $icdPage + 1 }})"
                                        @disabled($icdPage + 1 >= $icdTotalPages)>Berikutnya</button>
                                </div>
                            </div>
                        @endif
                    @endif
                @endif

                {{-- TAB LOINC --}}
                @if ($activeTab === 'loinc')
                    <form wire:submit="searchLoinc(0)" class="mb-3">
                        <div class="row">
                            <div class="col-md-2">
                                <label class="small mb-1">Kategori / Tab</label>
                                <select wire:model.live="loincTab" class="form-control form-control-sm">
                                    <option value="laboratorium">Laboratorium</option>
                                    <option value="radiologi">Radiologi</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="small mb-1">Kata Kunci / Kode LOINC</label>
                                <input type="text" wire:model="loincQuery" class="form-control form-control-sm"
                                    placeholder="Contoh: gula darah puasa / 718">
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Cari Berdasarkan</label>
                                <select wire:model="loincSearchField" class="form-control form-control-sm">
                                    <option value="long_common_name">Long Common Name</option>
                                    <option value="loinc_num">Kode LOINC</option>
                                    <option value="component">Component</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Class</label>
                                <select wire:model="loincClass" class="form-control form-control-sm">
                                    <option value="">-- Semua Class --</option>
                                    @foreach ($loincClasses as $cls)
                                        <option value="{{ $cls }}">{{ $cls }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-sm btn-block" wire:loading.attr="disabled">
                                    <i class="fas fa-search mr-1"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    <div wire:loading wire:target="searchLoinc" class="mb-2">
                        @include('components.placeholder.placeholder-text')
                    </div>

                    @if (!empty($loincResults))
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 130px;">LOINC Num</th>
                                        <th>Long Common Name</th>
                                        <th>Component</th>
                                        <th style="width: 100px;">System</th>
                                        <th style="width: 100px;">Class</th>
                                        <th style="width: 90px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($loincResults as $row)
                                        <tr>
                                            <td>
                                                <code>{{ $row['loinc_num'] ?? '-' }}</code>
                                                @if (!empty($row['loinc_num']))
                                                    <button type="button" class="btn btn-xs btn-outline-secondary ml-1"
                                                        @click="copyCode('{{ $row['loinc_num'] }}')" title="Salin kode">
                                                        <i class="fas" :class="copiedCode === '{{ $row['loinc_num'] }}' ? 'fa-check text-success' : 'fa-copy'"></i>
                                                    </button>
                                                @endif
                                            </td>
                                            <td>{{ $row['long_common_name'] ?? '-' }}</td>
                                            <td>{{ $row['component'] ?? '-' }}</td>
                                            <td>{{ $row['system'] ?? '-' }}</td>
                                            <td><span class="badge badge-info">{{ $row['class'] ?? '-' }}</span></td>
                                            <td><span class="badge badge-{{ ($row['status'] ?? '') === 'ACTIVE' ? 'success' : 'secondary' }}">{{ $row['status'] ?? '-' }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($loincTotalPages > 1)
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">Total: {{ number_format($loincTotal) }} data (Halaman {{ $loincPage + 1 }} dari {{ $loincTotalPages }})</small>
                                <div>
                                    <button type="button" class="btn btn-xs btn-secondary" wire:click="searchLoinc({{ $loincPage - 1 }})"
                                        @disabled($loincPage <= 0)>Sebelumnya</button>
                                    <button type="button" class="btn btn-xs btn-secondary" wire:click="searchLoinc({{ $loincPage + 1 }})"
                                        @disabled($loincPage + 1 >= $loincTotalPages)>Berikutnya</button>
                                </div>
                            </div>
                        @endif
                    @endif
                @endif

                {{-- TAB KFA --}}
                @if ($activeTab === 'kfa')
                    <form wire:submit="searchKfa(0)" class="mb-3">
                        <div class="row">
                            <div class="col-md-2">
                                <label class="small mb-1">Mode</label>
                                <select wire:model.live="kfaMode" class="form-control form-control-sm">
                                    <option value="catalog">Katalog Produk (Bebas Kuota)</option>
                                    <option value="semantic">Semantic Search (Kuota)</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Kata Kunci</label>
                                <input type="text" wire:model="kfaQuery" class="form-control form-control-sm"
                                    placeholder="Contoh: paracetamol / omeprazol">
                            </div>
                            @if ($kfaMode === 'catalog')
                                <div class="col-md-2">
                                    <label class="small mb-1">Tab Katalog</label>
                                    <select wire:model="kfaCatalogTab" class="form-control form-control-sm">
                                        <option value="produk_varian">Produk Varian</option>
                                        <option value="produk_template">Produk Template</option>
                                        <option value="produk_kemasan">Produk Kemasan</option>
                                        <option value="zat_aktif">Zat Aktif</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="small mb-1">Cari Berdasarkan</label>
                                    <select wire:model="kfaSearchField" class="form-control form-control-sm">
                                        <option value="name">Nama</option>
                                        <option value="kfa_code">Kode KFA</option>
                                        <option value="nama_dagang">Nama Dagang</option>
                                        <option value="nie">NIE</option>
                                        <option value="zat_aktif">Zat Aktif</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <label class="small mb-1">Jenis</label>
                                    <select wire:model="kfaFarmalkesType" class="form-control form-control-sm">
                                        <option value="">Semua</option>
                                        <option value="medicine">Obat</option>
                                        <option value="vaccine">Vaksin</option>
                                        <option value="supplement">Suplemen</option>
                                        <option value="herbal">Herbal</option>
                                        <option value="kuasi">Kuasi</option>
                                        <option value="paket_obat">Paket</option>
                                    </select>
                                </div>
                            @else
                                <div class="col-md-5">
                                    <label class="small mb-1">Bentuk Sediaan (Opsional)</label>
                                    <select wire:model="kfaBentukSediaan" class="form-control form-control-sm">
                                        <option value="">-- Semua Bentuk Sediaan --</option>
                                        @foreach ($kfaBentukSediaanList as $bs)
                                            <option value="{{ $bs }}">{{ $bs }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-sm btn-block" wire:loading.attr="disabled">
                                    <i class="fas fa-search mr-1"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    <div wire:loading wire:target="searchKfa" class="mb-2">
                        @include('components.placeholder.placeholder-text')
                    </div>

                    @if (!empty($kfaResults))
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="thead-light">
                                    @if ($kfaMode === 'catalog')
                                        <tr>
                                            <th style="width: 140px;">Kode KFA</th>
                                            <th>Nama / Display Name</th>
                                            <th>Nama Dagang</th>
                                            <th>Bentuk Sediaan / UOM</th>
                                            <th>Golongan</th>
                                            <th style="width: 120px;">NIE</th>
                                        </tr>
                                    @else
                                        <tr>
                                            <th style="width: 140px;">Kode KFA</th>
                                            <th>Display Name</th>
                                            <th>Bahan Aktif</th>
                                            <th>Bentuk Sediaan</th>
                                            <th style="width: 80px;">Score</th>
                                        </tr>
                                    @endif
                                </thead>
                                <tbody>
                                    @foreach ($kfaResults as $row)
                                        @php($code = $row['kfa_code'] ?? $row['kode_kfa'] ?? null)
                                        <tr>
                                            <td>
                                                <code>{{ $code ?? '-' }}</code>
                                                @if ($code)
                                                    <button type="button" class="btn btn-xs btn-outline-secondary ml-1"
                                                        @click="copyCode('{{ $code }}')" title="Salin kode">
                                                        <i class="fas" :class="copiedCode === '{{ $code }}' ? 'fa-check text-success' : 'fa-copy'"></i>
                                                    </button>
                                                @endif
                                            </td>
                                            @if ($kfaMode === 'catalog')
                                                <td>
                                                    {{ $row['display_name'] ?? $row['name'] ?? '-' }}
                                                    @if (!empty($row['is_fornas']))
                                                        <span class="badge badge-success ml-1">Fornas</span>
                                                    @endif
                                                </td>
                                                <td>{{ $row['nama_dagang'] ?? '-' }}</td>
                                                <td>{{ $row['dosage_form_name'] ?? '-' }} {{ !empty($row['uom_name']) ? '(' . $row['uom_name'] . ')' : '' }}</td>
                                                <td>{{ $row['golongan_obat'] ?? '-' }}</td>
                                                <td>{{ $row['nie'] ?? '-' }}</td>
                                            @else
                                                <td>{{ $row['display_name'] ?? '-' }}</td>
                                                <td>{{ is_array($row['bahan_aktif'] ?? null) ? implode(', ', $row['bahan_aktif']) : ($row['bahan_aktif'] ?? '-') }}</td>
                                                <td>{{ $row['bentuk_sediaan'] ?? '-' }}</td>
                                                <td>{{ isset($row['score']) ? number_format((float) $row['score'] * 100, 2, ',', '.') . '%' : '-' }}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($kfaMode === 'catalog' && $kfaTotalPages > 1)
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">Total: {{ number_format($kfaTotal) }} produk (Halaman {{ $kfaPage + 1 }} dari {{ $kfaTotalPages }})</small>
                                <div>
                                    <button type="button" class="btn btn-xs btn-secondary" wire:click="searchKfa({{ $kfaPage - 1 }})"
                                        @disabled($kfaPage <= 0)>Sebelumnya</button>
                                    <button type="button" class="btn btn-xs btn-secondary" wire:click="searchKfa({{ $kfaPage + 1 }})"
                                        @disabled($kfaPage + 1 >= $kfaTotalPages)>Berikutnya</button>
                                </div>
                            </div>
                        @endif
                    @endif
                @endif

                {{-- TAB KPTL --}}
                @if ($activeTab === 'kptl')
                    <form wire:submit="searchKptl" class="mb-3">
                        <div class="row">
                            <div class="col-md-10">
                                <label class="small mb-1">Nama Tindakan / Layanan KPTL</label>
                                <input type="text" wire:model="kptlQuery" class="form-control form-control-sm"
                                    placeholder="Contoh: adrenalektomi">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-sm btn-block" wire:loading.attr="disabled">
                                    <i class="fas fa-search mr-1"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    <div wire:loading wire:target="searchKptl,loadKptlDetail" class="mb-2">
                        @include('components.placeholder.placeholder-text')
                    </div>

                    @if ($kptlDetail)
                        <div class="card card-outline card-info mb-3">
                            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">
                                    Detail Modifier KPTL: <code>{{ $kptlDetail['base_code'] ?? '-' }}</code> — {{ $kptlDetail['name'] ?? '-' }}
                                </h6>
                                <button type="button" class="btn btn-xs btn-secondary ml-auto" wire:click="closeKptlDetail">
                                    <i class="fas fa-times"></i> Tutup
                                </button>
                            </div>
                            <div class="card-body py-2">
                                @if (!empty($kptlDetail['modifier_groups']))
                                    <div class="row">
                                        @foreach ($kptlDetail['modifier_groups'] as $group)
                                            <div class="col-md-4 mb-2">
                                                <div class="border rounded p-2 h-100">
                                                    <strong class="d-block mb-1">{{ $group['order'] ?? '' }}. {{ $group['kategori_kelompok'] ?? '-' }}</strong>
                                                    <ul class="list-unstyled mb-0 small">
                                                        @foreach ($group['items'] ?? [] as $item)
                                                            <li class="mb-1">
                                                                <code>{{ $item['code'] ?? '-' }}</code> {{ $item['item_name'] ?? '-' }}
                                                                @if (!empty($item['code']))
                                                                    <button type="button" class="btn btn-xs btn-outline-secondary ml-1"
                                                                        @click="copyCode('{{ $item['code'] }}')" title="Salin kode modifier">
                                                                        <i class="fas" :class="copiedCode === '{{ $item['code'] }}' ? 'fa-check text-success' : 'fa-copy'"></i>
                                                                    </button>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted mb-0 small">Tidak ada modifier untuk kode ini.</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if (!empty($kptlResults))
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 130px;">Base Code</th>
                                        <th>Nama Tindakan</th>
                                        <th>Allowed Modifiers</th>
                                        <th style="width: 90px;">Status</th>
                                        <th style="width: 80px;">Score</th>
                                        <th style="width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kptlResults as $row)
                                        <tr>
                                            <td>
                                                <code>{{ $row['base_code'] ?? '-' }}</code>
                                                @if (!empty($row['base_code']))
                                                    <button type="button" class="btn btn-xs btn-outline-secondary ml-1"
                                                        @click="copyCode('{{ $row['base_code'] }}')" title="Salin base code">
                                                        <i class="fas" :class="copiedCode === '{{ $row['base_code'] }}' ? 'fa-check text-success' : 'fa-copy'"></i>
                                                    </button>
                                                @endif
                                            </td>
                                            <td>{{ $row['name'] ?? '-' }}</td>
                                            <td>{{ $row['allowed_modifiers_text'] ?? '-' }}</td>
                                            <td><span class="badge badge-success">{{ $row['status'] ?? '-' }}</span></td>
                                            <td>{{ isset($row['score']) ? number_format((float) $row['score'] * 100, 2, ',', '.') . '%' : '-' }}</td>
                                            <td>
                                                @if (!empty($row['has_modifier']) && !empty($row['base_code']))
                                                    <button type="button" class="btn btn-xs btn-info"
                                                        wire:click="loadKptlDetail('{{ $row['base_code'] }}')">
                                                        <i class="fas fa-sitemap mr-1"></i> Modifier ({{ $row['modifier_count'] ?? 0 }})
                                                    </button>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
