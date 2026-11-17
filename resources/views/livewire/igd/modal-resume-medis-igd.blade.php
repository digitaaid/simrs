<div>
    <x-adminlte-card theme="secondary" title="Resume Medis IGD (RM8-IGD)" icon="fas fa-file-medical-alt">
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-input wire:model="tgl_pemeriksaan" type="date" igroup-size="sm" name="rm8_tgl_pemeriksaan"
                    label="Tanggal Pemeriksaan" />
            </div>
            <div class="col-md-6">
                <x-adminlte-input wire:model="tgl_masuk" type="date" igroup-size="sm" name="rm8_tgl_masuk"
                    label="Tanggal Masuk" />
            </div>
        </div>

        <x-adminlte-textarea igroup-size="sm" rows="3" label="Anamnesa" name="rm8_anamnesa"
            wire:model="anamnesa" placeholder="Keluhan utama dan riwayat penyakit..." />

        <x-adminlte-textarea igroup-size="sm" rows="3" label="Pemeriksaan Fisik" name="rm8_pemeriksaan_fisik"
            wire:model="pemeriksaan_fisik" placeholder="Hasil pemeriksaan fisik dan tanda-tanda vital..." />

        <x-adminlte-textarea igroup-size="sm" rows="2" label="Diagnosa" name="rm8_diagnosa"
            wire:model="diagnosa" placeholder="Diagnosa mengacu pada ICD X..." />

        <div class="position-relative">
            <x-adminlte-input label="ICD-10 Primer" name="icd1" wire:model="icd1"
                igroup-class="input-group-sm" fgroup-class="form-group-sm"
                placeholder="Cari kode atau nama ICD-10 Primer" wire:keyup.debounce.300ms="cariDiagnosaIcd" />
            @if ($searchingIcd1 && !empty($icd))
                <x-search-table :isSearching="$searchingIcd1" :data="$icd" :columns="['Kode', 'Nama Diagnosa']"
                    clickEvent="pilihDiagnosaIcd" />
            @endif
        </div>

        <label class="d-block text-sm font-weight-bold mb-1">ICD-10 Sekunder</label>
        @foreach ($icd2 as $index => $item)
            <div class="row no-gutters mb-2 align-items-start" wire:key="rm8-icd2-field-{{ $index }}">
                <div class="col-9 col-sm-10 pr-2 position-relative">
                    <x-adminlte-input wire:model="icd2.{{ $index }}" name="icd2[]" igroup-size="sm"
                        fgroup-class="mb-0" placeholder="Cari kode atau nama ICD-10 Sekunder"
                        wire:keyup.debounce.300ms="cariDiagnosaIcd2({{ $index }})" />
                    @error('icd2.' . $index)
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                    @if (!empty($searchingIcd2[$index]) && !empty($icd2Results[$index]))
                        <x-search-table :isSearching="$searchingIcd2[$index]" :data="$icd2Results[$index]" :columns="['Kode', 'Nama Diagnosa']"
                            clickEvent="pilihDiagnosaIcd2" :parameter="$index" />
                    @endif
                </div>
                <div class="col-3 col-sm-2">
                    <button wire:click.prevent="removeIcd2({{ $index }})"
                        class="btn btn-danger btn-sm btn-block">Hapus</button>
                </div>
            </div>
        @endforeach
        <button wire:click.prevent="addIcd2" class="btn btn-success btn-sm mb-3">Tambah ICD-10 Sekunder</button>

        <div class="mb-3">
            <label class="d-block text-sm font-weight-bold mb-1">Prosedur (ICD-9)</label>
            @foreach ($icd9 as $index => $item)
                <div class="row no-gutters mb-2 align-items-start" wire:key="rm8-icd9-field-{{ $index }}">
                    <div class="col-9 col-sm-10 pr-2 position-relative">
                        <x-adminlte-input wire:model="icd9.{{ $index }}" name="icd9[]" igroup-size="sm"
                            fgroup-class="mb-0" placeholder="Cari kode atau nama prosedur ICD-9"
                            wire:keyup.debounce.300ms="cariProsedurIcd9({{ $index }})" />
                        @error('icd9.' . $index)
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        @if (!empty($searchingIcd9[$index]) && !empty($icd9Results[$index]))
                            <x-search-table :isSearching="$searchingIcd9[$index]" :data="$icd9Results[$index]" :columns="['Kode', 'Nama Prosedur']"
                                clickEvent="pilihProsedurIcd9" :parameter="$index" />
                        @endif
                    </div>
                    <div class="col-3 col-sm-2">
                        <button wire:click.prevent="removeIcd9({{ $index }})"
                            class="btn btn-danger btn-sm btn-block">Hapus</button>
                    </div>
                </div>
            @endforeach
            <button wire:click.prevent="addIcd9" class="btn btn-success btn-sm">Tambah Prosedur ICD-9</button>
        </div>

        <x-adminlte-textarea igroup-size="sm" rows="3" label="Therapie Masuk" name="rm8_therapie_masuk"
            wire:model="therapie_masuk" placeholder="Terapi / tindakan / obat yang diberikan..." />

        <x-adminlte-textarea igroup-size="sm" rows="2" label="Keterangan" name="rm8_keterangan"
            wire:model="keterangan" placeholder="Keterangan tambahan..." />

        <div class="row">
            <div class="col-md-6">
                <x-adminlte-input wire:model="tanggal_ttd" type="date" igroup-size="sm" name="rm8_tgl_ttd"
                    label="Tanggal (Cirebon)" />
            </div>
            <div class="col-md-6">
                <x-adminlte-select wire:model="dokter" igroup-size="sm" name="rm8_dokter" label="Dokter Yang Memeriksa">
                    <option value="">-- Pilih Dokter --</option>
                    @foreach ($dokters as $namaDokter)
                        <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>
        </div>

        <div class="alert alert-light border text-xs mb-0 mt-2">
            <strong>Keterangan:</strong>
            Penulisan diagnosa mengacu pada ICD 10, penulisan tindakan operasi mengacu pada ICD 9 CM. Kode ICD 10 &amp; ICD 9 CM diisi oleh petugas Rekam Medis.
        </div>

        <x-slot name="footerSlot">
            <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan Resume Medis IGD"
                wire:click="simpanResumeMedis"
                wire:confirm="Apakah anda yakin akan menyimpan data Resume Medis IGD?" />
            @if ($kunjungan?->kode)
                <a href="{{ route('print.resume.medis.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-primary btn-sm ml-1">
                    <i class="fas fa-print"></i> Print Resume Medis (PDF)
                </a>
            @endif
            <div wire:loading class="ml-2">
                <div class="spinner-border spinner-border-sm text-primary"></div>
                Menyimpan ...
            </div>
            @if (flash()->message)
                <span class="ml-2 text-{{ flash()->class }}" wire:loading.remove>
                    {{ flash()->message }}
                </span>
            @endif
        </x-slot>
    </x-adminlte-card>
</div>
