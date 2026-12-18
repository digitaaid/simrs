<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ strtoupper(flash()->class) }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif

    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalCategories }}" text="Total Kategori Resource FHIR" theme="info"
                    icon="fas fa-folder-open" />
            </div>
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalResources }}" text="Total Endpoint Master Satu Sehat"
                    theme="primary" icon="fas fa-database" />
            </div>
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $items->count() }}" text="Hasil Filter Ditampilkan" theme="success"
                    icon="fas fa-filter" />
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Data Master FHIR Resource Satu Sehat" theme="secondary" icon="fas fa-database">
            <div class="row mb-3">
                <div class="col-md-4">
                    <x-adminlte-select wire:model.live="selectedCategory" name="selectedCategory" igroup-size="sm">
                        <option value="ALL">-- Semua Kategori Resource ({{ $totalCategories }}) --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
                <div class="col-md-3">
                    <x-adminlte-select wire:model.live="selectedMethod" name="selectedMethod" igroup-size="sm">
                        <option value="ALL">-- Semua Method --</option>
                        <option value="GET">GET</option>
                        <option value="POST">POST</option>
                        <option value="PUT">PUT</option>
                        <option value="PATCH">PATCH</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-5">
                    <x-adminlte-input wire:model.live.debounce.300ms="search" name="search"
                        placeholder="Cari Resource / Nama Endpoint / URL..." igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-search"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Resource / Kategori</th>
                            <th>Method</th>
                            <th>Nama Endpoint</th>
                            <th>URL Pattern</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            @php
                                $badgeClass = match ($item['method']) {
                                    'GET' => 'info',
                                    'POST' => 'success',
                                    'PUT' => 'primary',
                                    'PATCH' => 'warning',
                                    'DELETE' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp
                            <tr wire:key="master-{{ $item['id'] }}">
                                <td>{{ $loop->iteration }}</td>
                                <td><span class="badge badge-secondary">{{ $item['category'] }}</span></td>
                                <td><span class="badge badge-{{ $badgeClass }}">{{ $item['method'] }}</span></td>
                                <td>{{ $item['name'] }}</td>
                                <td class="text-muted" style="max-width: 420px; overflow: hidden; text-overflow: ellipsis;">
                                    <code>{{ $item['raw_url'] }}</code>
                                </td>
                                <td>
                                    <x-adminlte-button wire:click="openTester({{ $item['id'] }})" class="btn-xs"
                                        theme="primary" icon="fas fa-play" label="Lihat / Test" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada resource yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>

    {{-- Modal FHIR API Tester & Viewer --}}
    @if ($showTesterModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title">
                            <span class="badge badge-light mr-1">{{ $activeCategory }}</span>
                            {{ $activeName }}
                        </h5>
                        <button type="button" class="close" wire:click="closeTesterModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                        <div class="row mb-2">
                            <div class="col-md-2">
                                <x-adminlte-select wire:model="requestMethod" name="requestMethod" label="Method"
                                    igroup-size="sm">
                                    <option value="GET">GET</option>
                                    <option value="POST">POST</option>
                                    <option value="PUT">PUT</option>
                                    <option value="PATCH">PATCH</option>
                                </x-adminlte-select>
                            </div>
                            <div class="col-md-10">
                                <x-adminlte-input wire:model="requestUrl" name="requestUrl" label="Endpoint URL"
                                    igroup-size="sm">
                                    <x-slot name="appendSlot">
                                        <x-adminlte-button wire:click="sendRequest" theme="success"
                                            label="Kirim ke Satu Sehat" icon="fas fa-paper-plane" />
                                    </x-slot>
                                </x-adminlte-input>
                            </div>
                        </div>

                        <div wire:loading wire:target="sendRequest" class="alert alert-info py-1 mb-2">
                            <i class="fas fa-spinner fa-spin"></i> Mengirim request ke server Satu Sehat (auto token aktif)...
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label class="small font-weight-bold">Request Body (JSON)</label>
                                <textarea wire:model="requestBody" class="form-control form-control-sm font-monospace" rows="16"
                                    placeholder="Tidak ada body untuk request GET" style="font-size: 12px;"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="small font-weight-bold">
                                    Response Server
                                    @if ($responseStatus)
                                        <span
                                            class="badge badge-{{ $responseStatus >= 200 && $responseStatus < 300 ? 'success' : 'danger' }}">
                                            HTTP {{ $responseStatus }}
                                        </span>
                                    @endif
                                </label>
                                <pre class="bg-dark text-light p-2 border rounded" style="height: 332px; overflow: auto; font-size: 12px;">{{ $responseBody ?: 'Klik "Kirim ke Satu Sehat" untuk melihat response live.' }}</pre>
                            </div>
                        </div>

                        @if (!empty($exampleResponses))
                            <hr class="my-2">
                            <label class="small font-weight-bold text-muted">Contoh Response dari Data Master:</label>
                            @foreach ($exampleResponses as $ex)
                                <details class="mb-1 border rounded p-2 bg-light">
                                    <summary class="small font-weight-bold">
                                        {{ $ex['name'] }} (HTTP {{ $ex['code'] }} {{ $ex['status'] }})
                                    </summary>
                                    <pre class="mt-2 mb-0" style="font-size: 11px; max-height: 220px; overflow: auto;">{{ $ex['body'] }}</pre>
                                </details>
                            @endforeach
                        @endif
                    </div>
                    <div class="modal-footer">
                        <x-adminlte-button wire:click="closeTesterModal" theme="secondary" label="Tutup"
                            icon="fas fa-times" class="btn-sm" />
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
