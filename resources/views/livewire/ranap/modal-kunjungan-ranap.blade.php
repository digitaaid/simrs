<div>
    <x-adminlte-card theme="primary" title="Kunjungan Rawat Inap" icon="fas fa-bed">
        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-input wire:model='nomorkartu' wire:keydown.enter='cariNomorKartu' name="nomorkartu"
                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                    label="Nomor Kartu">
                    <x-slot name="appendSlot">
                        <div class="btn btn-primary" wire:click='cariNomorKartu'>
                            <i class="fas fa-search"></i> Cari
                        </div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model='nik' wire:keydown.enter='cariNIK' name="nik" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="NIK">
                    <x-slot name="appendSlot">
                        <div class="btn btn-primary" wire:click='cariNIK'>
                            <i class="fas fa-search"></i> Cari
                        </div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model='norm' wire:keydown.enter='cariNoRM' name="norm" label="No RM"
                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                    <x-slot name="appendSlot">
                        <div class="btn btn-primary" wire:click='cariNoRM'>
                            <i class="fas fa-search"></i> Cari
                        </div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model='nama' name="nama" label="Nama Pasien" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                <x-adminlte-input wire:model='nohp' name="nohp" label="No HP" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                <x-adminlte-input wire:model='tgl_lahir' name="tgl_lahir" type='date' label="Tanggal Lahir"
                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                <x-adminlte-select wire:model='gender' name="gender" label="Jenis Kelamin" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L">Laki-laki (L)</option>
                    <option value="P">Perempuan (P)</option>
                </x-adminlte-select>
                <x-adminlte-input wire:model='hakkelas' name="hakkelas" label="Kelas Pasien" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                <x-adminlte-input wire:model='jenispeserta' name="jenispeserta" label="Jenis Peserta" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
            </div>
            <div class="col-md-6">
                <x-adminlte-input wire:model="kode" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="kode" label="Kode" readonly />
                <x-adminlte-input wire:model="counter" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="counter" label="Counter" readonly />
                <x-adminlte-input wire:model="tgl_masuk" type='datetime-local' fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="tgl_masuk"
                    label="Tanggal Masuk" />
                <x-adminlte-select wire:model.live='unit' fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="unit" label="Kamar/Ruangan">
                    <option value="">--Pilih Unit--</option>
                    @foreach ($units as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </x-adminlte-select>
                <x-adminlte-select wire:model='bed' fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="bed" label="Bed">
                    <option value="">--Pilih Bed--</option>
                    @foreach ($beds as $itemBed)
                        @php
                            $sedangDipakai = ((int) $itemBed->status === 1 || $itemBed->terisi) && $itemBed->id != $bed;
                        @endphp
                        <option value="{{ $itemBed->id }}" {{ $sedangDipakai ? 'disabled' : null }}>
                            BED {{ $itemBed->nomorbed }} {{ $sedangDipakai ? '(Terisi / Dipakai)' : '(Kosong)' }}
                        </option>
                    @endforeach
                </x-adminlte-select>
                <x-adminlte-select wire:model='dokter' fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="dokter" label="Dokter DPJP">
                    <option value="">Pilih Dokter</option>
                    @foreach ($dokters as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </x-adminlte-select>
                <x-adminlte-select wire:model="cara_masuk" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="cara_masuk" label="Cara Masuk">
                    <option value="">Pilih Cara Masuk</option>
                    <option value="gp">Rujukan FKTP</option>
                    <option value="hosp-trans">Rujukan FKRTL</option>
                    <option value="mp">Rujukan Spesialis</option>
                    <option value="outp">Dari Rawat Jalan</option>
                    <option value="inp">Dari Rawat Inap</option>
                    <option value="emd">Dari Rawat Darurat</option>
                    <option value="born">Lahir di RS</option>
                    <option value="nursing">Rujukan Panti Jompo</option>
                    <option value="psych">Rujukan dari RS Jiwa</option>
                    <option value="rehab">Rujukan Fasilitas Rehab</option>
                    <option value="other">Lain-lain</option>
                </x-adminlte-select>
                <x-adminlte-select wire:model="jeniskunjungan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="jeniskunjungan" label="Jenis Kunjungan">
                    <option value="">Pilih Jenis Kunjungan</option>
                    <option value="6">Pelayanan Rawat Inap</option>
                </x-adminlte-select>
                <x-adminlte-select wire:model='penjamin' igroup-size="sm" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" name="penjamin" label="Jaminan Pasien">
                    <option value="">Pilih Jaminan</option>
                    @foreach ($jaminans as $key => $item)
                        <option value="{{ $key }}">{{ $item }}</option>
                    @endforeach
                </x-adminlte-select>
                <x-adminlte-input wire:model="nomorreferensi" name="nomorreferensi" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Nomor Referensi" />
                <x-adminlte-input wire:model="sep" name="sep" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" label="Nomor SEP" />
            </div>
        </div>
        <x-slot name="footerSlot">
            <x-adminlte-button theme="success" icon="fas fa-bed" class="btn-sm" label="Simpan"
                wire:click="editKunjungan"
                wire:confirm='Apakah anda yakin akan menyimpan kunjungan pasien rawat inap ?' />
            <div wire:loading>
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                </div>
                Loading ...
            </div>
            @if (flash()->message)
                <div class="text-{{ flash()->class }}" wire:loading.remove>
                    Loading Result : {{ flash()->message }}
                </div>
            @endif
        </x-slot>
    </x-adminlte-card>
</div>
