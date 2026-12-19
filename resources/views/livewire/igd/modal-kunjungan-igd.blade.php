<div>
    <x-adminlte-card theme="primary" title="Kunjungan IGD" icon="fas fa-ambulance">
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-input wire:model='nomorkartu' wire:keydown.enter='cariNomorKartu' name="nomorkartu"
                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                    label="Nomor Kartu">
                    <x-slot name="appendSlot">
                        <button type="button" class="btn btn-warning btn-sm" wire:click='cariNomorKartu'
                            wire:loading.attr="disabled" wire:target="cariNomorKartu">
                            <span wire:loading.remove wire:target="cariNomorKartu">
                                <i class="fas fa-id-card"></i> Cek
                            </span>
                            <span wire:loading wire:target="cariNomorKartu">
                                <i class="fas fa-spinner fa-spin"></i>
                            </span>
                        </button>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model='nik' wire:keydown.enter='cariNIK' name="nik" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="NIK">
                    <x-slot name="appendSlot">
                        <button type="button" class="btn btn-warning btn-sm" wire:click='cariNIK'
                            wire:loading.attr="disabled" wire:target="cariNIK">
                            <span wire:loading.remove wire:target="cariNIK">
                                <i class="fas fa-id-card"></i> Cek
                            </span>
                            <span wire:loading wire:target="cariNIK">
                                <i class="fas fa-spinner fa-spin"></i>
                            </span>
                        </button>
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
                <x-adminlte-input wire:model="pengirim" name="pengirim" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                    label="Pengirim / Afiliasi" placeholder="Nama pengirim / faskes asal" />
            </div>
            <div class="col-md-6">
                <x-adminlte-input wire:model="kode" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="kode" label="Kode Kunjungan" readonly />
                <x-adminlte-input wire:model="counter" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="counter" label="Counter" readonly />
                <x-adminlte-input wire:model="tgl_masuk" type='datetime-local' fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="tgl_masuk"
                    label="Tanggal Masuk" />
                <x-adminlte-select wire:model='unit' fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="unit" label="Unit">
                    <option value="">Pilih Unit</option>
                    @foreach ($units as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </x-adminlte-select>
                <div class="form-group row">
                    <label for="dokter" class="text-left col-4">Dokter</label>
                    <div class="col-8">
                        <div wire:ignore class="position-relative" x-ref="dokterSelectWrapper"
                            x-data="{
                                initSelect() {
                                    if (typeof $ === 'undefined' || !$.fn.select2) {
                                        setTimeout(() => this.initSelect(), 100);
                                        return;
                                    }
                                    const $el = $(this.$refs.dokterSelect);
                                    if ($el.hasClass('select2-hidden-accessible')) return;
                                    $el.select2({
                                        theme: 'bootstrap4',
                                        width: '100%',
                                        placeholder: 'Pilih Dokter',
                                        allowClear: true,
                                        dropdownParent: $(this.$refs.dokterSelectWrapper)
                                    });
                                    const initialVal = @js((string) ($dokter ?? ''));
                                    if (initialVal) {
                                        $el.val(initialVal).trigger('change.select2');
                                    }
                                    $el.off('change.kunjunganIgdDokter').on('change.kunjunganIgdDokter', (e) => {
                                        $wire.set('dokter', e.target.value || '', false);
                                    });
                                    $el.off('select2:open.kunjunganIgdDokter').on('select2:open.kunjunganIgdDokter', () => {
                                        setTimeout(() => {
                                            const searchField = document.querySelector('.select2-container--open .select2-search__field');
                                            if (searchField) searchField.focus();
                                        }, 10);
                                    });
                                    this.$watch('$wire.dokter', (val) => {
                                        const nextVal = val ? String(val) : '';
                                        if (($el.val() || '') !== nextVal) {
                                            $el.val(nextVal).trigger('change.select2');
                                        }
                                    });
                                }
                            }"
                            x-init="$nextTick(() => initSelect())">
                            <select x-ref="dokterSelect" id="dokter" name="dokter" class="form-control form-control-sm">
                                <option value="">Pilih Dokter</option>
                                @foreach ($dokters as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('dokter')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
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
                    <option value="5">Instalasi Gawat Darurat</option>
                </x-adminlte-select>
                <x-adminlte-select wire:model='penjamin' igroup-size="sm" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" name="penjamin" label="Jaminan Pasien">
                    <option value="">Pilih Jaminan</option>
                    @foreach ($jaminans as $key => $item)
                        <option value="{{ $key }}">{{ $item }}</option>
                    @endforeach
                </x-adminlte-select>
                <x-adminlte-input wire:model="nomorreferensi" name="nomorreferensi" fgroup-class="row"
                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Nomor Rujukan/SPRI" />
                <x-adminlte-input wire:model="sep" name="sep" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" label="Nomor SEP" />
            </div>
        </div>
        <x-slot name="footerSlot">
            <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan"
                wire:click="editKunjungan" wire:confirm='Apakah anda yakin akan menyimpan data kunjungan ?' />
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

    @if ($modalPesertaBpjs && $pesertaBpjs)
        <x-modal-info-peserta-bpjs :peserta="$pesertaBpjs" closeAction="tutupModalPesertaBpjs" />
    @endif
</div>
