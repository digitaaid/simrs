<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <x-adminlte-card title="Pencarian Rujukan Masuk (FKTP / RS)" theme="secondary" collapsible>
            <div class="row mb-2">
                <div class="col-md-3">
                    <x-adminlte-select wire:model="asalFaskes" name="asalFaskes" igroup-size="sm">
                        <option value="1">Faskes Tk. 1 (FKTP)</option>
                        <option value="2">Faskes Tk. 2 (RS / FKTL)</option>
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-hospital-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="nomorrujukan" wire:keydown.enter="cariByNomor" name="nomorrujukan"
                        igroup-size="sm" placeholder="No Rujukan">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cariByNomor" wire:loading.attr="disabled"
                                wire:target="cariByNomor,cariByKartu" theme="primary" label="Cari No Rujukan" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-5">
                    <x-adminlte-input wire:model="nomorkartu" wire:keydown.enter="cariByKartu" name="nomorkartu"
                        igroup-size="sm" placeholder="No Kartu BPJS (13 digit)">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cariByKartu" wire:loading.attr="disabled"
                                wire:target="cariByNomor,cariByKartu" theme="info" label="Cari Multi Rujukan" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            @if (!is_null($jumlahSep))
                <div class="alert alert-info py-2">
                    Jumlah SEP terbit untuk rujukan <strong>{{ $selectedNoRujukan }}</strong>:
                    <strong>{{ $jumlahSep }}</strong>
                </div>
            @endif

            <div wire:loading wire:target="cariByNomor,cariByKartu,cekJumlahSep" class="col-md-12">
                @include('components.placeholder.placeholder-text')
            </div>

            <div wire:loading.remove wire:target="cariByNomor,cariByKartu">
                <div class="table-responsive">
                    <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>No Kunjungan / Rujukan</th>
                                <th>Tgl Kunjungan</th>
                                <th>No Kartu</th>
                                <th>Nama Peserta</th>
                                <th>Asal Faskes</th>
                                <th>Poli Tujuan</th>
                                <th>Diagnosa</th>
                                <th>Pelayanan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rujukans as $item)
                                <tr wire:key="rujukan-{{ $item['noKunjungan'] ?? $loop->index }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item['noKunjungan'] ?? '-' }}</strong></td>
                                    <td>{{ $item['tglKunjungan'] ?? '-' }}</td>
                                    <td>{{ data_get($item, 'peserta.noKartu', '-') }}</td>
                                    <td>{{ data_get($item, 'peserta.nama', '-') }}</td>
                                    <td>{{ data_get($item, 'provPerujuk.kode', '') }} - {{ data_get($item, 'provPerujuk.nama', '-') }}</td>
                                    <td>{{ data_get($item, 'poliRujukan.kode', '') }} - {{ data_get($item, 'poliRujukan.nama', '-') }}</td>
                                    <td>{{ data_get($item, 'diagnosa.kode', '') }} - {{ data_get($item, 'diagnosa.nama', '-') }}</td>
                                    <td>{{ data_get($item, 'pelayanan.nama', '-') }}</td>
                                    <td>
                                        @if (!empty($item['noKunjungan']))
                                            <x-adminlte-button theme="info" class="btn-xs" icon="fas fa-calculator"
                                                label="Cek Jml SEP" wire:click="cekJumlahSep('{{ $item['noKunjungan'] }}')" />
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-3">
                                        Belum ada data rujukan. Masukkan No Rujukan atau No Kartu BPJS lalu klik Cari.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-adminlte-card>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="List Rujukan Keluar RS" theme="secondary" collapsible>
            <div class="row mb-2">
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tglMulai" type="date" name="tglMulai" igroup-size="sm" label="Tgl Mulai"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="tglAkhir" wire:keydown.enter="cariRujukanKeluar" type="date"
                        name="tglAkhir" igroup-size="sm" label="Tgl Akhir" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cariRujukanKeluar" wire:loading.attr="disabled"
                                wire:target="cariRujukanKeluar" theme="primary" label="Cari" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            <div wire:loading wire:target="cariRujukanKeluar" class="col-md-12">
                @include('components.placeholder.placeholder-text')
            </div>

            <div wire:loading.remove wire:target="cariRujukanKeluar">
                <div class="table-responsive">
                    <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>No Rujukan</th>
                                <th>Tgl Rujukan</th>
                                <th>Jns Pelayanan</th>
                                <th>No SEP</th>
                                <th>No Kartu</th>
                                <th>Nama</th>
                                <th>PPK Dirujuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rujukanKeluars as $item)
                                <tr wire:key="rjk-keluar-{{ $item['noRujukan'] ?? $loop->index }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item['noRujukan'] ?? '-' }}</strong></td>
                                    <td>{{ $item['tglRujukan'] ?? '-' }}</td>
                                    <td>{{ $item['jnsPelayanan'] ?? '-' }}</td>
                                    <td>{{ $item['noSep'] ?? '-' }}</td>
                                    <td>{{ $item['noKartu'] ?? '-' }}</td>
                                    <td>{{ $item['nama'] ?? '-' }}</td>
                                    <td>{{ $item['ppkDirujuk'] ?? '-' }} - {{ $item['namaPpkDirujuk'] ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">
                                        Belum ada data rujukan keluar. Pilih rentang tanggal lalu klik Cari.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-adminlte-card>
    </div>
</div>
