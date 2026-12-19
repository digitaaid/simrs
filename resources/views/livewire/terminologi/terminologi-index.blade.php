<div class="row" x-data="{
    copiedCode: null,
    copyCode(code) {
        if (!code) return;
        navigator.clipboard.writeText(String(code));
        this.copiedCode = String(code);
        setTimeout(() => { if (this.copiedCode === String(code)) this.copiedCode = null; }, 1500);
    }
}">
    <div class="col-md-12">
        <x-adminlte-card title="Pencarian Terminologi Klinis (SNOMED CT, KFA, LOINC, KPTL)" theme="secondary" icon="fas fa-book-medical">
            <x-slot name="toolsSlot">
                <span wire:loading class="badge badge-warning mr-2">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Memuat...
                </span>
                <button type="button" wire:click="testKoneksi" wire:loading.attr="disabled"
                    class="btn btn-xs btn-info mr-1" title="Tes koneksi & token API Terminologi">
                    <i class="fas fa-plug mr-1"></i> Tes Koneksi
                </button>
                <button type="button" wire:click="resetTab" wire:loading.attr="disabled"
                    class="btn btn-xs btn-default" title="Reset pencarian tab aktif">
                    <i class="fas fa-undo mr-1"></i> Reset
                </button>
            </x-slot>

            {{-- Tab Navigasi Terminologi --}}
            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item">
                    <a href="#" wire:click.prevent="switchTab('snomed')"
                        class="nav-link {{ $activeTab === 'snomed' ? 'active font-weight-bold' : '' }}">
                        <i class="fas fa-notes-medical mr-1"></i> SNOMED CT
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" wire:click.prevent="switchTab('kfa')"
                        class="nav-link {{ $activeTab === 'kfa' ? 'active font-weight-bold' : '' }}">
                        <i class="fas fa-pills mr-1"></i> KFA
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" wire:click.prevent="switchTab('loinc')"
                        class="nav-link {{ $activeTab === 'loinc' ? 'active font-weight-bold' : '' }}">
                        <i class="fas fa-vials mr-1"></i> LOINC
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" wire:click.prevent="switchTab('kptl')"
                        class="nav-link {{ $activeTab === 'kptl' ? 'active font-weight-bold' : '' }}">
                        <i class="fas fa-procedures mr-1"></i> KPTL
                    </a>
                </li>
            </ul>

            @if ($errorMessage)
                <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                    <i class="fas fa-exclamation-triangle mr-1"></i> {{ $errorMessage }}
                    <button type="button" class="close py-1" wire:click="$set('errorMessage', null)" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            {{-- Lookup Cepat Berdasarkan Kode --}}
            <div class="row mb-3">
                <div class="col-md-5 ml-auto">
                    <form wire:submit="lookupByInput">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-barcode mr-1"></i> Lookup {{ strtoupper($activeTab) }}</span>
                            </div>
                            <input type="text" wire:model="lookupCodeInput" class="form-control"
                                placeholder="Masukkan kode (misal: {{ match ($activeTab) { 'snomed' => '386661006', 'kfa' => '93001001', 'loinc' => '718-7', default => '12027' } }})">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-outline-secondary" wire:loading.attr="disabled">
                                    <i class="fas fa-crosshairs mr-1"></i> Lookup Kode
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- TAB SNOMED CT --}}
            @if ($activeTab === 'snomed')
                <form wire:submit="searchSnomed(0)" class="mb-3">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold mb-1">Kata Kunci (q)</label>
                            <input type="text" wire:model="snomedQuery"
                                class="form-control form-control-sm @error('snomedQuery') is-invalid @enderror"
                                placeholder="Contoh: fever, headache, diabetes">
                            @error('snomedQuery')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Source</label>
                            <select wire:model="snomedSource" class="form-control form-control-sm">
                                <option value="all">all</option>
                                <option value="local">local</option>
                                <option value="satusehat">satusehat</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Domain</label>
                            <select wire:model="snomedDomain" class="form-control form-control-sm">
                                <option value="all">all</option>
                                <option value="condition">condition</option>
                                <option value="procedure">procedure</option>
                                <option value="observation">observation</option>
                                <option value="body_structure">body_structure</option>
                                <option value="substance">substance</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Jumlah (count)</label>
                            <select wire:model="snomedCount" class="form-control form-control-sm">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm btn-block" wire:loading.attr="disabled">
                                <i class="fas fa-search mr-1"></i> Cari SNOMED
                            </button>
                        </div>
                    </div>
                </form>

                @include('livewire.terminologi.partials.results-table', [
                    'type' => 'snomed',
                    'results' => $snomedResults,
                    'total' => $snomedTotal,
                    'searched' => $snomedSearched,
                    'offset' => $snomedOffset,
                    'limit' => $snomedCount,
                    'isPageBased' => false,
                    'prevAction' => 'searchSnomed(' . max(0, $snomedOffset - $snomedCount) . ')',
                    'nextAction' => 'searchSnomed(' . ($snomedOffset + $snomedCount) . ')',
                ])
            @endif

            {{-- TAB KFA --}}
            @if ($activeTab === 'kfa')
                <form wire:submit="searchKfa(1)" class="mb-3">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold mb-1">Kata Kunci (q)</label>
                            <input type="text" wire:model="kfaQuery"
                                class="form-control form-control-sm @error('kfaQuery') is-invalid @enderror"
                                placeholder="Contoh: paracetamol, amoxicillin">
                            @error('kfaQuery')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Source</label>
                            <select wire:model="kfaSource" class="form-control form-control-sm">
                                <option value="all">all</option>
                                <option value="local">local</option>
                                <option value="satusehat">satusehat</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Tipe Produk</label>
                            <select wire:model="kfaProductType" class="form-control form-control-sm">
                                <option value="farmasi">farmasi</option>
                                <option value="alkes">alkes</option>
                                <option value="all">all</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Ukuran (size)</label>
                            <select wire:model="kfaSize" class="form-control form-control-sm">
                                <option value="10">10</option>
                                <option value="20">20</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm btn-block" wire:loading.attr="disabled">
                                <i class="fas fa-search mr-1"></i> Cari KFA
                            </button>
                        </div>
                    </div>
                </form>

                @include('livewire.terminologi.partials.results-table', [
                    'type' => 'kfa',
                    'results' => $kfaResults,
                    'total' => $kfaTotal,
                    'searched' => $kfaSearched,
                    'offset' => ($kfaPage - 1) * $kfaSize,
                    'limit' => $kfaSize,
                    'page' => $kfaPage,
                    'isPageBased' => true,
                    'prevAction' => 'searchKfa(' . max(1, $kfaPage - 1) . ')',
                    'nextAction' => 'searchKfa(' . ($kfaPage + 1) . ')',
                ])
            @endif

            {{-- TAB LOINC --}}
            @if ($activeTab === 'loinc')
                <form wire:submit="searchLoinc(0)" class="mb-3">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold mb-1">Kata Kunci (q)</label>
                            <input type="text" wire:model="loincQuery"
                                class="form-control form-control-sm @error('loincQuery') is-invalid @enderror"
                                placeholder="Contoh: hemoglobin, glucose, leukocyte">
                            @error('loincQuery')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Source</label>
                            <select wire:model="loincSource" class="form-control form-control-sm">
                                <option value="all">all</option>
                                <option value="local">local</option>
                                <option value="satusehat">satusehat</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Scope</label>
                            <select wire:model="loincScope" class="form-control form-control-sm">
                                <option value="observation">observation</option>
                                <option value="order">order</option>
                                <option value="all">all</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Jumlah (count)</label>
                            <select wire:model="loincCount" class="form-control form-control-sm">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm btn-block" wire:loading.attr="disabled">
                                <i class="fas fa-search mr-1"></i> Cari LOINC
                            </button>
                        </div>
                    </div>
                </form>

                @include('livewire.terminologi.partials.results-table', [
                    'type' => 'loinc',
                    'results' => $loincResults,
                    'total' => $loincTotal,
                    'searched' => $loincSearched,
                    'offset' => $loincOffset,
                    'limit' => $loincCount,
                    'isPageBased' => false,
                    'prevAction' => 'searchLoinc(' . max(0, $loincOffset - $loincCount) . ')',
                    'nextAction' => 'searchLoinc(' . ($loincOffset + $loincCount) . ')',
                ])
            @endif

            {{-- TAB KPTL --}}
            @if ($activeTab === 'kptl')
                <form wire:submit="searchKptl(0)" class="mb-3">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold mb-1">Kata Kunci / Kode (q)</label>
                            <input type="text" wire:model="kptlQuery"
                                class="form-control form-control-sm @error('kptlQuery') is-invalid @enderror"
                                placeholder="Contoh: 12027 atau nama tindakan">
                            @error('kptlQuery')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Source</label>
                            <select wire:model="kptlSource" class="form-control form-control-sm">
                                <option value="all">all</option>
                                <option value="local">local</option>
                                <option value="satusehat">satusehat</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Mode</label>
                            <select wire:model="kptlMode" class="form-control form-control-sm">
                                <option value="code">code</option>
                                <option value="name">name</option>
                                <option value="all">all</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold mb-1">Limit</label>
                            <select wire:model="kptlLimit" class="form-control form-control-sm">
                                <option value="10">10</option>
                                <option value="20">20</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm btn-block" wire:loading.attr="disabled">
                                <i class="fas fa-search mr-1"></i> Cari KPTL
                            </button>
                        </div>
                    </div>
                </form>

                @include('livewire.terminologi.partials.results-table', [
                    'type' => 'kptl',
                    'results' => $kptlResults,
                    'total' => $kptlTotal,
                    'searched' => $kptlSearched,
                    'offset' => $kptlOffset,
                    'limit' => $kptlLimit,
                    'isPageBased' => false,
                    'prevAction' => 'searchKptl(' . max(0, $kptlOffset - $kptlLimit) . ')',
                    'nextAction' => 'searchKptl(' . ($kptlOffset + $kptlLimit) . ')',
                ])
            @endif
        </x-adminlte-card>
    </div>

    {{-- Modal Detail Lookup --}}
    @if ($showDetailModal && $detailItem)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-secondary text-white py-2">
                        <h6 class="modal-title mb-0">
                            <i class="fas fa-info-circle mr-1"></i>
                            Detail {{ $detailType }} &mdash; <code>{{ $detailCode }}</code>
                        </h6>
                        <button type="button" class="close text-white" wire:click="closeDetailModal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-3">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 30%;">Atribut</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detailItem as $key => $val)
                                        <tr>
                                            <td class="font-weight-bold text-monospace small">{{ $key }}</td>
                                            <td class="small">
                                                @if (is_array($val) || is_object($val))
                                                    <pre class="mb-0 small bg-light p-2 rounded" style="max-height: 200px; overflow: auto;">{{ json_encode($val, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                @elseif (is_bool($val))
                                                    <span class="badge badge-{{ $val ? 'success' : 'secondary' }}">{{ $val ? 'true' : 'false' }}</span>
                                                @else
                                                    {{ $val ?? '-' }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer py-2">
                        <button type="button" class="btn btn-sm btn-outline-primary"
                            x-on:click="copyCode('{{ $detailCode }}')">
                            <i class="fas fa-copy mr-1"></i>
                            <span x-text="copiedCode === '{{ $detailCode }}' ? 'Tersalin!' : 'Salin Kode'"></span>
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" wire:click="closeDetailModal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('js')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('terminologi-toast', (event) => {
            const detail = Array.isArray(event) ? event[0] : event;
            const type = detail?.type || 'info';
            const message = detail?.message || '';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type,
                    title: message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            }
        });
    });
</script>
@endpush
