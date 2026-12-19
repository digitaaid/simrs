<div class="row">
    <x-flash-message />
    <div class="col-md-6">
        <x-adminlte-card title="Referensi Medis & Faskes VClaim" theme="secondary" collapsible>
            <div wire:loading class="mb-2 text-primary small">
                <i class="fas fa-spinner fa-spin"></i> Mencari referensi BPJS...
            </div>

            <div class="position-relative mb-2">
                <x-adminlte-input wire:model.live.debounce.500ms="diagnosa" name="diagnosa" igroup-size="sm"
                    label="Diagnosa (min. 3 karakter)" placeholder="Ketik kode / nama ICD-10..." />
                <x-search-table :isSearching="$searchingDiagnosa" :data="$diagnosas"
                    :columns="['Kode ICD-10', 'Nama Diagnosa']" clickEvent="selectDiagnosa" />
            </div>

            <div class="position-relative mb-2">
                <x-adminlte-input wire:model.live.debounce.500ms="procedure" name="procedure" igroup-size="sm"
                    label="Procedure (min. 3 karakter)" placeholder="Ketik kode / nama ICD-9..." />
                <x-search-table :isSearching="$searchingProcedure" :data="$procedures"
                    :columns="['Kode ICD-9', 'Nama Procedure']" clickEvent="selectProcedure" />
            </div>

            <x-adminlte-select wire:model="jenisfaskes" name="jenisfaskes" igroup-size="sm" label="Jenis Faskes">
                <option value="1">FKTP (Puskesmas / Klinik Pratama)</option>
                <option value="2">FKTL (RS / Klinik Utama)</option>
            </x-adminlte-select>

            <div class="position-relative mb-2">
                <x-adminlte-input wire:model.live.debounce.500ms="faskes" name="faskes" igroup-size="sm"
                    label="Faskes (min. 3 karakter)" placeholder="Ketik nama / kode faskes..." />
                <x-search-table :isSearching="$searchingFaskes" :data="$faskess"
                    :columns="['Kode Faskes', 'Nama Faskes']" clickEvent="selectFaskes" />
            </div>

            <x-adminlte-input wire:model="tanggal" type="date" name="tanggal" igroup-size="sm" label="Tanggal" />

            <x-adminlte-select wire:model="jenispelayanan" name="jenispelayanan" igroup-size="sm" label="Jenis Pelayanan">
                <option value="1">Rawat Inap</option>
                <option value="2">Rawat Jalan</option>
            </x-adminlte-select>

            <div class="position-relative mb-2">
                <x-adminlte-input wire:model.live.debounce.500ms="poliklinik" name="poliklinik" igroup-size="sm"
                    label="Poliklinik (min. 3 karakter)" placeholder="Ketik kode / nama poli..." />
                <x-search-table :isSearching="$searchingPoliklinik" :data="$polikliniks"
                    :columns="['Kode Poliklinik', 'Nama Poliklinik']" clickEvent="selectPoliklinik" />
            </div>

            <div class="position-relative mb-2">
                <x-adminlte-input wire:model.live.debounce.500ms="dokter" name="dokter" igroup-size="sm"
                    label="Dokter DPJP (isi Poliklinik dulu)" placeholder="Ketik nama dokter..." />
                <x-search-table :isSearching="$searchingDokter" :data="$dokters"
                    :columns="['Kode Dokter', 'Nama Dokter']" clickEvent="selectDokter" />
            </div>
        </x-adminlte-card>
    </div>

    <div class="col-md-6">
        <x-adminlte-card title="Referensi Wilayah VClaim" theme="secondary" collapsible>
            <div class="position-relative mb-2">
                <x-adminlte-input wire:model.live.debounce.500ms="provinsi" name="provinsi" igroup-size="sm"
                    label="Provinsi" placeholder="Ketik nama provinsi..." />
                <x-search-table :isSearching="$searchingProvinsi" :data="$provinsis"
                    :columns="['Kode Provinsi', 'Nama Provinsi']" clickEvent="selectProvinsi" />
            </div>

            <div class="position-relative mb-2">
                <x-adminlte-input wire:model.live.debounce.500ms="kabupaten" name="kabupaten" igroup-size="sm"
                    label="Kabupaten / Kota (pilih Provinsi dulu)" placeholder="Ketik nama kabupaten..." />
                <x-search-table :isSearching="$searchingKabupaten" :data="$kabupatens"
                    :columns="['Kode Kabupaten', 'Nama Kabupaten']" clickEvent="selectKabupaten" />
            </div>

            <div class="position-relative mb-2">
                <x-adminlte-input wire:model.live.debounce.500ms="kecamatan" name="kecamatan" igroup-size="sm"
                    label="Kecamatan (pilih Kabupaten dulu)" placeholder="Ketik nama kecamatan..." />
                <x-search-table :isSearching="$searchingKecamatan" :data="$kecamatans"
                    :columns="['Kode Kecamatan', 'Nama Kecamatan']" clickEvent="selectKecamatan" />
            </div>
        </x-adminlte-card>
    </div>
</div>
