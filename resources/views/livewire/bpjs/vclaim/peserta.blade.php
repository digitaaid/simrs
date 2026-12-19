<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <x-adminlte-card title="Pencarian Data Peserta BPJS" theme="secondary">
            <div class="row">
                <div class="col-md-5">
                    <x-adminlte-input wire:model="tanggal" type="date" name="tanggal" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Tanggal SEP" />
                    <x-adminlte-input wire:model="nik" wire:keydown.enter="cariNIK" name="nik" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" label="NIK" igroup-size="sm"
                        placeholder="16 digit NIK">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cariNIK" wire:loading.attr="disabled"
                                wire:target="cariNIK,cariNomorKartu" theme="primary" label="Cari" />
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input wire:model="nomorkartu" wire:keydown.enter="cariNomorKartu" name="nomorkartu"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" label="No Kartu"
                        igroup-size="sm" placeholder="13 digit Nomor Kartu BPJS">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cariNomorKartu" wire:loading.attr="disabled"
                                wire:target="cariNIK,cariNomorKartu" theme="primary" label="Cari" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-7">
                    <div wire:loading wire:target="cariNIK,cariNomorKartu" class="col-md-12">
                        @include('components.placeholder.placeholder-text')
                    </div>
                    <div wire:loading.remove wire:target="cariNIK,cariNomorKartu">
                        @if ($peserta)
                            @php
                                $statusKet = data_get($peserta, 'statusPeserta.keterangan', '-');
                                $statusKode = data_get($peserta, 'statusPeserta.kode');
                            @endphp
                            <div class="table-responsive">
                                <table class="table table-sm table-hover table-bordered mb-0">
                                    <tr>
                                        <td width="35%">No Kartu</td>
                                        <td width="5%">:</td>
                                        <td>{{ data_get($peserta, 'noKartu', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>NIK</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'nik', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Nama</td>
                                        <td>:</td>
                                        <td><strong>{{ data_get($peserta, 'nama', '-') }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Status Peserta</td>
                                        <td>:</td>
                                        <td>
                                            <span class="badge badge-{{ $statusKode == '0' ? 'success' : 'danger' }}">
                                                {{ $statusKet }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Kelamin / PISA</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'sex', '-') }} / {{ data_get($peserta, 'pisa', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>No MR</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'mr.noMR', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>No Telepon</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'mr.noTelepon', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Lahir</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'tglLahir', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Umur Sekarang</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'umur.umurSekarang', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Umur Saat Pelayanan</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'umur.umurSaatPelayanan', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Cetak Kartu</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'tglCetakKartu', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal TMT / TAT</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'tglTMT', '-') }} s/d {{ data_get($peserta, 'tglTAT', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Faskes Tk. 1 (Prov Umum)</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'provUmum.kdProvider', '-') }} - {{ data_get($peserta, 'provUmum.nmProvider', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Peserta</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'jenisPeserta.keterangan', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Hak Kelas</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'hakKelas.keterangan', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Informasi Dinsos</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'informasi.dinsos', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Informasi Prolanis PRB</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'informasi.prolanisPRB', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Informasi No SKTM</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'informasi.noSKTM', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Informasi eSEP</td>
                                        <td>:</td>
                                        <td>{{ data_get($peserta, 'informasi.eSEP', '-') }}</td>
                                    </tr>
                                    <tr>
                                        <td>COB</td>
                                        <td>:</td>
                                        <td>
                                            {{ data_get($peserta, 'cob.nmAsuransi', '-') }}
                                            @if (data_get($peserta, 'cob.noAsuransi'))
                                                ({{ data_get($peserta, 'cob.noAsuransi') }}, {{ data_get($peserta, 'cob.tglTMT', '-') }} - {{ data_get($peserta, 'cob.tglTAT', '-') }})
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-light border text-muted text-center">
                                Silakan masukkan NIK atau Nomor Kartu BPJS untuk melihat detail kepesertaan.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </x-adminlte-card>
    </div>
</div>
