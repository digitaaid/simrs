<div>
    <x-adminlte-card theme="primary" title="Layanan & Tindakan" icon="fas fa-hand-holding-medical">
        <table class="table table-sm table-bordered text-nowrap table-responsive-xl">
            <thead>
                <tr>
                    <th>
                        <x-adminlte-button theme="success" icon="fas fa-plus" class="btn-xs" title="Tambah Layanan"
                            wire:click="tambah" />
                    </th>
                    <th>#</th>
                    <th>Asal Unit</th>
                    <th style="min-width: 180px;">Layanan / Tindakan</th>
                    <th style="min-width: 150px;">Kategori E-Klaim</th>
                    <th style="width: 90px;">ICD-9</th>
                    <th style="min-width: 170px;">Pelaksana (Dokter / Perawat)</th>
                    <th style="min-width: 95px;">Harga</th>
                    <th style="width: 65px;">Disc</th>
                    <th style="width: 65px;">Jumlah</th>
                    <th style="min-width: 95px;">Subtotal</th>
                    <th>PIC</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($layanans as $index => $item)
                    @php($canEdit = !empty($item['can_edit']))
                    <tr wire:key="layanan-row-{{ $item['id'] }}">
                        <td>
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
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <span class="badge badge-info">{{ $item['asal_unit'] ?? '-' }}</span>
                        </td>
                        <td>
                            <x-adminlte-input name="nama_{{ $index }}" wire:model="layanans.{{ $index }}.nama"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs"
                                placeholder="Cari Nama Layanan / Tindakan"
                                :disabled="!$canEdit"
                                wire:keyup.debounce.500ms="cariTindakan({{ $index }})" />
                            @if ($canEdit && !empty($searchingTindakan[$index]) && !empty($tindakans))
                                <x-search-table :isSearching="$searchingTindakan[$index]" :data="$tindakans" :columns="['ID', 'Tindakan/Layanan', 'Pasien', 'Klasifikasi', 'Harga']"
                                    clickEvent="pilihTindakan" />
                            @endif
                        </td>
                        <td>
                            <x-adminlte-select name="klasifikasi_{{ $index }}"
                                wire:model="layanans.{{ $index }}.klasifikasi"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs"
                                :disabled="!$canEdit"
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
                        <td>
                            <x-adminlte-input name="kode_icd9_{{ $index }}"
                                wire:model="layanans.{{ $index }}.kode_icd9"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs"
                                :disabled="!$canEdit"
                                wire:change="updateIcd9({{ $index }})" placeholder="ICD-9" />
                        </td>
                        <td>
                            <x-adminlte-select name="pelaksana_key_{{ $index }}"
                                wire:model="layanans.{{ $index }}.pelaksana_key"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs"
                                :disabled="!$canEdit"
                                wire:change="updatePelaksana({{ $index }})">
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
                            </x-adminlte-select>
                        </td>
                        <td>
                            <x-adminlte-input name="harga_{{ $index }}" wire:model="layanans.{{ $index }}.harga"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs" placeholder="Masukan Harga"
                                :disabled="!$canEdit"
                                oninput="this.value = formatRibuan(this.value)"
                                wire:keyup.debounce.1000ms="inputHarga({{ $index }})" />
                            @error('layanans.' . $index . '.harga')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </td>
                        <td>
                            <x-adminlte-input name="diskon_{{ $index }}" wire:model="layanans.{{ $index }}.diskon"
                                max="100" igroup-class="input-group-xs" fgroup-class="form-group-xs"
                                placeholder="Masukan Diskon" :disabled="!$canEdit"
                                oninput="this.value = formatRibuan(this.value)"
                                wire:keyup.debounce.1000ms="inputDiskon({{ $index }})" />
                            @error('layanans.' . $index . '.diskon')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </td>
                        <td>
                            <x-adminlte-input name="jumlah_{{ $index }}" wire:model="layanans.{{ $index }}.jumlah"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs" placeholder="Masukan Jumlah"
                                :disabled="!$canEdit"
                                oninput="this.value = formatRibuan(this.value)"
                                wire:keyup.debounce.1000ms="inputJumlah({{ $index }})" />
                            @error('layanans.' . $index . '.jumlah')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </td>
                        <td>
                            <x-adminlte-input name="subtotal_{{ $index }}" wire:model="layanans.{{ $index }}.subtotal"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs"
                                placeholder="Masukan Subtotal" disabled />
                        </td>
                        <td>
                            <x-adminlte-button class="btn-xs" title="{{ $item['updated_at'] }}"
                                label="{{ $item['pic'] }}" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <th colspan="10" class="text-right">Grand Total</th>
                <th>
                    <x-adminlte-input name="grandtotal" value="{{ $this->getGrandTotal() }}"
                        igroup-class="input-group-xs" fgroup-class="form-group-xs" placeholder="Masukan Grand Total"
                        disabled />
                </th>
                <th></th>
            </tfoot>
        </table>
        <x-slot name="footerSlot">
            <x-footer-card-message />
        </x-slot>
    </x-adminlte-card>
</div>
