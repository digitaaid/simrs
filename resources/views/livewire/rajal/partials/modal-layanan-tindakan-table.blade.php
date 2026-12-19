<div class="table-responsive">
    <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
        <thead class="bg-light">
            <tr>
                <th class="text-center align-middle" style="width: 38px;">
                    <x-adminlte-button theme="success" icon="fas fa-plus" class="btn-xs" title="Tambah Layanan"
                        wire:click="tambah" />
                </th>
                <th class="align-middle">#</th>
                <th class="align-middle">Asal Unit</th>
                <th class="align-middle" style="min-width: 180px;">Layanan / Tindakan</th>
                <th class="align-middle" style="min-width: 150px;">Kategori E-Klaim</th>
                <th class="align-middle" style="min-width: 160px;">ICD-9</th>
                <th class="align-middle" style="min-width: 220px;">Pelaksana (Dokter / Perawat)</th>
                <th class="align-middle" style="min-width: 95px;">Harga</th>
                <th class="align-middle" style="width: 65px;">Disc</th>
                <th class="align-middle" style="width: 65px;">Jumlah</th>
                <th class="align-middle" style="min-width: 95px;">Subtotal</th>
                <th class="align-middle">PIC</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($layanans as $index => $item)
                @php($canEdit = !empty($item['can_edit']))
                @php($canEditKeuangan = !empty($item['can_edit_keuangan']))
                <tr wire:key="layanan-row-{{ $item['id'] }}"
                    data-layanan-index="{{ $index }}"
                    data-pelaksana-key="{{ $item['pelaksana_key'] ?? '' }}"
                    data-can-edit="{{ $canEdit ? '1' : '0' }}">
                    <td class="text-center align-middle">
                        @if ($canEdit)
                            <x-adminlte-button theme="danger" icon="fas fa-trash" class="btn-xs" title="Hapus Layanan"
                                wire:click="hapus({{ $index }})" />
                        @else
                            <span class="badge badge-secondary"
                                title="Hanya dapat diubah/dihapus oleh {{ $item['pic'] }}, Admin Super, Casemix, atau Rekam Medis">
                                <i class="fas fa-lock"></i>
                            </span>
                        @endif
                    </td>
                    <td class="align-middle">{{ $loop->iteration }}</td>
                    <td class="align-middle">
                        <span class="badge badge-info">{{ $item['asal_unit'] ?? '-' }}</span>
                    </td>
                    <td class="align-middle">
                        <x-adminlte-input name="nama_{{ $index }}" wire:model="layanans.{{ $index }}.nama"
                            igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                            placeholder="Cari Nama Layanan / Tindakan"
                            :disabled="!$canEdit"
                            wire:keyup.debounce.500ms="cariTindakan({{ $index }})" />
                        @if ($canEdit && !empty($searchingTindakan[$index]) && !empty($tindakans))
                            <x-search-table :isSearching="$searchingTindakan[$index]" :data="$tindakans" :columns="['ID', 'Tindakan/Layanan', 'Pasien', 'Klasifikasi', 'Harga']"
                                clickEvent="pilihTindakan" />
                        @endif
                    </td>
                    <td class="align-middle">
                        <x-adminlte-select name="klasifikasi_{{ $index }}"
                            wire:model="layanans.{{ $index }}.klasifikasi"
                            igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                            :disabled="!$canEditKeuangan"
                            wire:change="updateKlasifikasi({{ $index }})">
                            @if (!in_array($item['klasifikasi'], $klasifikasiOptions, true) && !empty($item['klasifikasi']))
                                <option value="{{ $item['klasifikasi'] }}">{{ $item['klasifikasi'] }} (Non-Standar)
                                </option>
                            @endif
                            @foreach ($klasifikasiOptions as $opt)
                                <option value="{{ $opt }}">{{ $opt }}</option>
                            @endforeach
                        </x-adminlte-select>
                    </td>
                    <td class="align-middle">
                        <x-adminlte-input name="kode_icd9_{{ $index }}"
                            wire:model="layanans.{{ $index }}.kode_icd9"
                            igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                            :disabled="!$canEdit"
                            wire:keyup.debounce.400ms="cariIcd9({{ $index }})"
                            wire:keydown.enter="updateIcd9({{ $index }}, true)"
                            wire:change="updateIcd9({{ $index }})" placeholder="ICD-9" />
                        @if ($canEdit && !empty($searchingIcd9[$index]) && !empty($icd9Results[$index]))
                            <x-search-table :isSearching="$searchingIcd9[$index]" :data="$icd9Results[$index]" :columns="['Kode', 'Nama Prosedur']"
                                clickEvent="pilihIcd9" :parameter="$item['id']" />
                        @endif
                    </td>
                    <td class="align-middle">
                        <div wire:ignore x-ref="selectWrapper"
                            x-data="{
                                initSelect() {
                                    if (typeof $ === 'undefined' || !$.fn.select2) return;
                                    const $el = $(this.$refs.select);
                                    const row = this.$el.closest('[data-layanan-index]');
                                    const $modal = $(this.$refs.selectWrapper).closest('.modal');
                                    const initialVal = row?.dataset.pelaksanaKey ?? '';
                                    const canEdit = row?.dataset.canEdit === '1';

                                    if ($el.hasClass('select2-hidden-accessible')) {
                                        $el.select2('destroy');
                                    }

                                    $el.prop('disabled', !canEdit);
                                    $el.select2({
                                        theme: 'bootstrap4',
                                        width: '100%',
                                        placeholder: '-- Pilih Dokter / Perawat --',
                                        allowClear: true,
                                        dropdownParent: $modal.length ? $modal : $(document.body)
                                    });

                                    $el.val(initialVal).trigger('change.select2');

                                    $el.off('select2:open.pelaksana').on('select2:open.pelaksana', () => {
                                        setTimeout(() => {
                                            const searchField = document.querySelector('.select2-container--open .select2-search__field');
                                            if (searchField) searchField.focus();
                                        }, 10);
                                    });

                                    $el.off('change.pelaksana').on('change.pelaksana', (e) => {
                                        const currentRow = this.$el.closest('[data-layanan-index]');
                                        const idx = currentRow?.dataset.layananIndex;
                                        if (idx !== undefined) {
                                            const val = e.target.value || '';
                                            $wire.set('layanans.' + idx + '.pelaksana_key', val, false);
                                            $wire.call('updatePelaksana', Number(idx));
                                        }
                                    });
                                },
                                syncValue() {
                                    if (typeof $ === 'undefined' || !$.fn.select2) return;
                                    const $el = $(this.$refs.select);
                                    const row = this.$el.closest('[data-layanan-index]');
                                    const serverVal = row?.dataset.pelaksanaKey ?? '';
                                    const canEdit = row?.dataset.canEdit === '1';
                                    $el.prop('disabled', !canEdit);
                                    if ($el.hasClass('select2-hidden-accessible')) {
                                        if (($el.val() ?? '') !== serverVal) {
                                            $el.val(serverVal).trigger('change.select2');
                                        }
                                    } else {
                                        this.initSelect();
                                    }
                                }
                            }"
                            x-init="$nextTick(() => initSelect())"
                            @sync-pelaksana-select2.window="$nextTick(() => syncValue())">
                            <select x-ref="select" name="pelaksana_key_{{ $index }}"
                                class="form-control form-control-sm" {{ !$canEdit ? 'disabled' : '' }}>
                                <option value="">-- Pilih Dokter / Perawat --</option>
                                @if (empty($item['pelaksana_key']) && !empty($item['pelaksana']))
                                    <option value="" disabled>{{ $item['pelaksana'] }} (Tersimpan)</option>
                                @endif
                                @if (!empty($dokters))
                                    <optgroup label="Dokter">
                                        @foreach ($dokters as $dokter)
                                            <option value="{{ $dokter['value'] }}">{{ $dokter['nama'] }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if (!empty($perawats))
                                    <optgroup label="Perawat">
                                        @foreach ($perawats as $perawat)
                                            <option value="{{ $perawat['value'] }}">{{ $perawat['nama'] }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                        </div>
                    </td>
                    <td class="align-middle">
                        <x-adminlte-input name="harga_{{ $index }}" wire:model="layanans.{{ $index }}.harga"
                            igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0" placeholder="Masukan Harga"
                            :disabled="!$canEditKeuangan"
                            oninput="this.value = formatRibuan(this.value)"
                            wire:keyup.debounce.1000ms="inputHarga({{ $index }})" />
                        @error('layanans.' . $index . '.harga')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </td>
                    <td class="align-middle">
                        <x-adminlte-input name="diskon_{{ $index }}" wire:model="layanans.{{ $index }}.diskon"
                            max="100" igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                            placeholder="Masukan Diskon" :disabled="!$canEdit"
                            oninput="this.value = formatRibuan(this.value)"
                            wire:keyup.debounce.1000ms="inputDiskon({{ $index }})" />
                        @error('layanans.' . $index . '.diskon')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </td>
                    <td class="align-middle">
                        <x-adminlte-input name="jumlah_{{ $index }}" wire:model="layanans.{{ $index }}.jumlah"
                            igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0" placeholder="Masukan Jumlah"
                            :disabled="!$canEdit"
                            oninput="this.value = formatRibuan(this.value)"
                            wire:keyup.debounce.1000ms="inputJumlah({{ $index }})" />
                        @error('layanans.' . $index . '.jumlah')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </td>
                    <td class="align-middle">
                        <x-adminlte-input name="subtotal_{{ $index }}" wire:model="layanans.{{ $index }}.subtotal"
                            igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                            placeholder="Masukan Subtotal" disabled />
                    </td>
                    <td class="align-middle">
                        <x-adminlte-button class="btn-xs" title="{{ $item['updated_at'] }}"
                            label="{{ $item['pic'] }}" />
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="bg-light">
                <th colspan="10" class="text-right align-middle">Grand Total</th>
                <th class="align-middle">
                    <x-adminlte-input name="grandtotal" value="{{ $this->getGrandTotal() }}"
                        igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0" placeholder="Masukan Grand Total"
                        disabled />
                </th>
                <th></th>
            </tr>
        </tfoot>
    </table>
</div>

{{-- Input Pemakaian BMHP oleh Perawat (Kirim ke Farmasi untuk Telaah & Potong Stok) --}}
<div id="bmhp-section" class="border rounded p-2 mt-2 bg-light">
    <div class="small font-weight-bold text-primary mb-1">
        <i class="fas fa-syringe mr-1"></i> Pemakaian BMHP / Alkes Perawat (Otomatis Potong Stok &amp; Masuk Billing)
    </div>
    <div class="row align-items-end">
        <div class="col-md-5 mb-1 mb-md-0">
            <label class="small mb-0">Item BMHP / Alkes</label>
            <select wire:model="bmhp_obat_id" class="form-control form-control-sm">
                <option value="">-- Pilih BMHP / Alkes --</option>
                @foreach ($bmhpOptions as $bmhp)
                    <option value="{{ $bmhp['id'] }}">
                        {{ $bmhp['nama'] }} (Stok: {{ $bmhp['stok_aktual'] }} {{ $bmhp['satuan'] }} | Rp {{ number_format($bmhp['harga_jual'], 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
            @error('bmhp_obat_id')
                <span class="text-danger small">{{ $message }}</span>
            @enderror
        </div>
        <div class="col-md-3 mb-1 mb-md-0">
            <label class="small mb-0">Depo Asal</label>
            <select wire:model="bmhp_depo" class="form-control form-control-sm">
                <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                <option value="DEPO IGD">DEPO IGD</option>
                <option value="DEPO RAWAT INAP">DEPO RAWAT INAP</option>
                <option value="GUDANG FARMASI">GUDANG FARMASI</option>
            </select>
        </div>
        <div class="col-md-2 mb-1 mb-md-0">
            <label class="small mb-0">Jumlah</label>
            <input type="number" min="1" wire:model="bmhp_jumlah" class="form-control form-control-sm">
            @error('bmhp_jumlah')
                <span class="text-danger small">{{ $message }}</span>
            @enderror
        </div>
        <div class="col-md-2">
            <button type="button" wire:click="tambahBmhp" wire:loading.attr="disabled"
                class="btn btn-sm btn-success btn-block">
                <span wire:loading.remove wire:target="tambahBmhp"><i class="fas fa-plus mr-1"></i> Pakai BMHP</span>
                <span wire:loading wire:target="tambahBmhp"><i class="fas fa-spinner fa-spin mr-1"></i> Proses...</span>
            </button>
        </div>
    </div>
</div>
