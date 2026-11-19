<div>
    <x-adminlte-card theme="primary" title="Pemulangan Pasien IGD" icon="fas fa-ambulance">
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
                <x-adminlte-input wire:model="kode" fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                    igroup-size="sm" name="kode" label="Kode" readonly />
                <x-adminlte-input wire:model="counter" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="counter" label="Counter" readonly />
                <x-adminlte-input wire:model="noSep" name="noSep" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" label="Nomor SEP" readonly />
                <x-adminlte-input wire:model="tgl_masuk" type='datetime-local' fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="tgl_masuk"
                    label="Tanggal Masuk" />
                <x-adminlte-input wire:model="tgl_pulang" type='datetime-local' fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="tgl_pulang"
                    label="Tanggal Pulang" />
                <x-adminlte-select wire:model="cara_masuk_igd" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="cara_masuk_igd" label="Cara Masuk">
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
                    <option value="other">Lain-lain / Datang Sendiri</option>
                </x-adminlte-select>
            </div>
            <div class="col-md-6">
                <x-adminlte-select wire:model.live="status_pulang" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="status_pulang" label="Status Pulang">
                    <option value="">Pilih Status Pulang</option>
                    <option value="1">1 - Atas Persetujuan Dokter</option>
                    <option value="2">2 - Dirujuk ke Faskes Lain</option>
                    <option value="3">3 - Atas Permintaan Sendiri (APS)</option>
                    <option value="4">4 - Meninggal</option>
                    <option value="5">5 - Lain-lain</option>
                </x-adminlte-select>
                @if ($status_pulang == '2')
                    <x-adminlte-input wire:model="alasan_pulang" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="alasan_pulang" label="Faskes Tujuan / Alasan"
                        placeholder="Nama RS tujuan & alasan dirujuk" />
                @endif
                @if ($status_pulang == '4')
                    <x-adminlte-input wire:model="tgl_meninggal" type='date' fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="tgl_meninggal"
                        label="Tanggal Meninggal" />
                    <x-adminlte-input wire:model="noSuratMeninggal" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="noSuratMeninggal" label="No Surat Meninggal" />
                @endif
                <x-adminlte-input wire:model="noLPManual" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="noLPManual" label="No LP Kecelakaan"
                    placeholder="Jika Kasus Kecelakaan" />
                <x-adminlte-select wire:model="kondisi_keluar_rs" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="kondisi_keluar_rs" label="Kondisi Keluar RS">
                    <option value="">-- Pilih Kondisi (SatuSehat) --</option>
                    <option value="Stabil">Stabil</option>
                    <option value="Perbaikan">Perbaikan</option>
                    <option value="Tidak Stabil">Tidak Stabil</option>
                    <option value="Meninggal">Meninggal</option>
                </x-adminlte-select>
                <x-adminlte-textarea wire:model="catatan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="catatan" label="Catatan Pulang" rows="2"
                    placeholder="Kondisi akhir / instruksi pulang" />
                @if ($status_pulang)
                    <div class="text-muted small mt-1">
                        <strong>Mapping Bridging:</strong>
                        E-Klaim: <code>{{ $this->eklaimDischargeStatus ?? '-' }}</code> |
                        SatuSehat: <code>{{ $this->satusehatDischargeDisposition ?? '-' }}</code> |
                        VClaim: <code>{{ match((string)$status_pulang) { '1' => '1', '3' => '3', '4' => '4', default => '5' } }}</code>
                    </div>
                @endif
            </div>
        </div>
        <x-slot name="footerSlot">
            <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan Pemulangan"
                wire:click="editKunjungan"
                wire:confirm='Apakah anda yakin akan menyimpan pemulangan pasien IGD ?' />
            <x-adminlte-button theme="warning" icon="fas fa-bed" class="btn-sm" label="Transfer Ranap"
                wire:click="openForm" />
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

    @if ($form)
        <x-modal size="xl" title="Transfer Rawat Inap" icon="fas fa-user-injured" theme="dark">
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-input wire:model='nomorkartu' name="nomorkartu" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Nomor Kartu">
                        <x-slot name="appendSlot">
                            <div class="btn btn-primary" wire:click='cariNomorKartu'>
                                <i class="fas fa-search"></i> Cari
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input wire:model='nik' name="nik" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="NIK">
                        <x-slot name="appendSlot">
                            <div class="btn btn-primary" wire:click='cariNIK'>
                                <i class="fas fa-search"></i> Cari
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input wire:model='norm' name="norm" label="No RM" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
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
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </x-adminlte-select>
                    <x-adminlte-select wire:model='hakkelas' name="hakkelas" label="Kelas Pasien" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                        <option value="">Pilih Hak Kelas</option>
                        <option value="1">Kelas 1</option>
                        <option value="2">Kelas 2</option>
                        <option value="3">Kelas 3</option>
                    </x-adminlte-select>
                    <x-adminlte-input wire:model='jenispeserta' name="jenispeserta" label="Jenis Peserta"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-input wire:model="kode_transfer" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="kode_transfer" label="Kode Transfer" readonly />
                    <x-adminlte-input wire:model="kode" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="kode" label="Kode IGD" readonly />
                    <x-adminlte-input wire:model="counter" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="counter" label="Counter" readonly />
                    <x-adminlte-input wire:model="tgl_transfer" type='datetime-local' fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="tgl_transfer"
                        label="Tanggal Transfer" />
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
                        <option value="emd">Dari Rawat Darurat</option>
                        <option value="gp">Rujukan FKTP</option>
                        <option value="hosp-trans">Rujukan FKRTL</option>
                        <option value="mp">Rujukan Spesialis</option>
                        <option value="outp">Dari Rawat Jalan</option>
                        <option value="inp">Dari Rawat Inap</option>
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
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        label="No Referensi / SPRI" placeholder="Nomor SPRI VClaim" />
                    <x-adminlte-input wire:model="sep" name="sep" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Nomor SEP Ranap" />
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button theme="success" icon="fas fa-bed" class="btn-sm" label="Transfer"
                    wire:click="transfer" wire:confirm='Apakah anda yakin akan mentransfer pasien ke rawat inap ?' />
                <x-adminlte-button theme="danger" icon="fas fa-times" class="btn-sm" label="Tutup"
                    wire:click="openForm" />
            </x-slot>
        </x-modal>
    @endif
</div>
