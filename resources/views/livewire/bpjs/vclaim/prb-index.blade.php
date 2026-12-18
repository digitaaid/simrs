<div class="row">
    <x-flash-message />

    @if ($openForm)
        <x-modal size="xl" theme="{{ $isEdit ? 'warning' : 'success' }}" icon="fas fa-first-aid"
            title="{{ $isEdit ? 'Edit Data PRB: ' . $noSrb : 'Buat Data PRB (Program Rujuk Balik)' }}">
            <div class="row">
                <div class="col-md-6">
                    @if ($isEdit)
                        <x-adminlte-input wire:model="noSrb" name="noSrb" label="No SRB" fgroup-class="row"
                            label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" readonly />
                    @endif
                    <x-adminlte-input wire:model="noSep" name="noSep" label="No SEP" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        placeholder="No SEP Rawat Jalan" />
                    @if (!$isEdit)
                        <x-adminlte-input wire:model="noKartu" name="noKartu" label="No Kartu BPJS" fgroup-class="row"
                            label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                            placeholder="13 digit No Kartu" />
                        <x-adminlte-select wire:model="programPRB" name="programPRB" label="Program PRB"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                            <option value="">Pilih Program PRB</option>
                            @foreach ($programPrbOptions as $opt)
                                <option value="{{ $opt['kode'] }}">{{ $opt['kode'] }} - {{ $opt['nama'] }}</option>
                            @endforeach
                        </x-adminlte-select>
                    @endif
                    <x-adminlte-input wire:model="kodeDPJP" name="kodeDPJP" label="Kode DPJP" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        placeholder="Kode DPJP BPJS" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-input wire:model="email" type="email" name="email" label="Email"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <x-adminlte-input wire:model="alamat" name="alamat" label="Alamat" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <x-adminlte-input wire:model="keterangan" name="keterangan" label="Keterangan"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <x-adminlte-input wire:model="saran" name="saran" label="Saran Dokter" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                </div>
            </div>

            <hr>
            <div class="row mb-2 align-items-center">
                <div class="col-md-6">
                    <h6 class="mb-0 font-weight-bold">Daftar Obat PRB</h6>
                </div>
                <div class="col-md-6 position-relative">
                    <x-adminlte-input wire:model.live.debounce.500ms="cariObat" name="cariObat" igroup-size="sm"
                        placeholder="Cari obat generik PRB (min. 3 huruf) untuk tambah otomatis...">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-pills"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    @if (count($obatOptions) > 0)
                        <div class="list-group position-absolute w-100 shadow-sm" style="z-index: 1050; max-height: 200px; overflow-y: auto;">
                            @foreach ($obatOptions as $opt)
                                <button type="button" wire:key="opt-obat-{{ $opt['kode'] }}"
                                    wire:click="pilihObat({{ json_encode($opt) }})"
                                    class="list-group-item list-group-item-action py-1 px-2 small">
                                    <strong>{{ $opt['kode'] }}</strong> - {{ $opt['nama'] }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th width="20%">Kode Obat</th>
                        <th>Nama Obat (Referensi)</th>
                        <th width="12%">Signa 1</th>
                        <th width="12%">Signa 2</th>
                        <th width="12%">Jml Obat</th>
                        <th width="8%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($obatList as $idx => $obat)
                        <tr wire:key="obat-row-{{ $idx }}">
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                    wire:model="obatList.{{ $idx }}.kdObat" placeholder="Kode Obat">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                    wire:model="obatList.{{ $idx }}.nmObat" placeholder="Nama Obat" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                    wire:model="obatList.{{ $idx }}.signa1">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                    wire:model="obatList.{{ $idx }}.signa2">
                            </td>
                            <td>
                                <input type="number" min="1" class="form-control form-control-sm"
                                    wire:model="obatList.{{ $idx }}.jmlObat">
                            </td>
                            <td class="text-center">
                                @if (count($obatList) > 1)
                                    <button type="button" class="btn btn-danger btn-xs"
                                        wire:click="hapusObat({{ $idx }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <button type="button" class="btn btn-outline-primary btn-xs" wire:click="tambahObat">
                <i class="fas fa-plus"></i> Tambah Baris Obat
            </button>

            <x-slot name="footerSlot">
                <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan PRB"
                    wire:click="simpanPrb" wire:loading.attr="disabled" wire:target="simpanPrb"
                    wire:confirm="Yakin ingin menyimpan data PRB ini?" />
                <x-adminlte-button wire:click="tutupForm" theme="danger" class="btn-sm" icon="fas fa-times"
                    label="Tutup" />
            </x-slot>
        </x-modal>
    @endif

    @if ($detailPrb)
        <x-modal size="xl" theme="info" icon="fas fa-first-aid"
            title="Detail PRB - No SRB: {{ data_get($detailPrb, 'noSRB', '-') }}">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-sm table-bordered">
                        <tr>
                            <th width="35%">No SRB / Tgl SRB</th>
                            <td>{{ data_get($detailPrb, 'noSRB', '-') }} ({{ data_get($detailPrb, 'tglSRB', '-') }})</td>
                        </tr>
                        <tr>
                            <th>No SEP</th>
                            <td>{{ data_get($detailPrb, 'noSEP', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Program PRB</th>
                            <td>{{ data_get($detailPrb, 'programPRB.kode', '') }} - {{ data_get($detailPrb, 'programPRB.nama', '-') }}</td>
                        </tr>
                        <tr>
                            <th>DPJP</th>
                            <td>{{ data_get($detailPrb, 'DPJP.kode', '') }} - {{ data_get($detailPrb, 'DPJP.nama', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td>{{ data_get($detailPrb, 'keterangan', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Saran</th>
                            <td>{{ data_get($detailPrb, 'saran', '-') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-bordered">
                        <tr>
                            <th width="35%">No Kartu / Nama</th>
                            <td>{{ data_get($detailPrb, 'peserta.noKartu', '-') }} / {{ data_get($detailPrb, 'peserta.nama', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Tgl Lahir / JK</th>
                            <td>{{ data_get($detailPrb, 'peserta.tglLahir', '-') }} / {{ data_get($detailPrb, 'peserta.kelamin', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Asal Faskes</th>
                            <td>{{ data_get($detailPrb, 'peserta.asalFaskes.kode', '') }} - {{ data_get($detailPrb, 'peserta.asalFaskes.nama', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ data_get($detailPrb, 'peserta.alamat', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Email / Telp</th>
                            <td>{{ data_get($detailPrb, 'peserta.email', '-') }} / {{ data_get($detailPrb, 'peserta.noTelepon', '-') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <h6 class="font-weight-bold mt-2">Obat PRB:</h6>
            <table class="table table-sm table-bordered mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode Obat</th>
                        <th>Nama Obat</th>
                        <th>Signa</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse (data_get($detailPrb, 'obat.obat', []) as $obat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $obat['kdObat'] ?? '-' }}</td>
                            <td>{{ $obat['nmObat'] ?? '-' }}</td>
                            <td>{{ $obat['signa1'] ?? '-' }} x {{ $obat['signa2'] ?? '-' }}</td>
                            <td>{{ $obat['jmlObat'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data obat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="tutupDetail" theme="danger" class="btn-sm" icon="fas fa-times" label="Tutup" />
            </x-slot>
        </x-modal>
    @endif

    <div class="col-md-12">
        <div class="card card-secondary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title">Program Rujuk Balik (PRB)</h3>
                    </li>
                    <li class="nav-item">
                        <a href="#" wire:click.prevent="$set('activeTab', 'list')"
                            class="nav-link {{ $activeTab === 'list' ? 'active' : '' }}">
                            <i class="fas fa-first-aid mr-1"></i> Data PRB (SRB)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" wire:click.prevent="$set('activeTab', 'potensi')"
                            class="nav-link {{ $activeTab === 'potensi' ? 'active' : '' }}">
                            <i class="fas fa-chart-line mr-1"></i> Rekap Potensi PRB
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                @if ($activeTab === 'list')
                    <div class="row mb-2">
                        <div class="col-md-2">
                            <x-adminlte-input wire:model="tglMulai" type="date" name="tglMulai" igroup-size="sm" />
                        </div>
                        <div class="col-md-3">
                            <x-adminlte-input wire:model="tglAkhir" wire:keydown.enter="cariByTanggal" type="date"
                                name="tglAkhir" igroup-size="sm">
                                <x-slot name="appendSlot">
                                    <x-adminlte-button wire:click="cariByTanggal" wire:loading.attr="disabled"
                                        wire:target="cariByTanggal" theme="primary" label="Cari Tgl" />
                                </x-slot>
                            </x-adminlte-input>
                        </div>
                        <div class="col-md-2">
                            <x-adminlte-input wire:model="cariNoSrb" name="cariNoSrb" igroup-size="sm" placeholder="No SRB..." />
                        </div>
                        <div class="col-md-3">
                            <x-adminlte-input wire:model="cariNoSep" wire:keydown.enter="cariByNomor()" name="cariNoSep"
                                igroup-size="sm" placeholder="No SEP...">
                                <x-slot name="appendSlot">
                                    <x-adminlte-button wire:click="cariByNomor()" wire:loading.attr="disabled"
                                        wire:target="cariByNomor" theme="info" label="Cek SRB" />
                                </x-slot>
                            </x-adminlte-input>
                        </div>
                        <div class="col-md-2 text-right">
                            <x-adminlte-button wire:click="bukaForm()" theme="success" class="btn-sm"
                                icon="fas fa-plus" label="Buat PRB" />
                        </div>
                    </div>

                    <div wire:loading wire:target="cariByTanggal,cariByNomor,editPrb,hapusPrb" class="col-md-12">
                        @include('components.placeholder.placeholder-text')
                    </div>

                    <div wire:loading.remove wire:target="cariByTanggal">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>No SRB</th>
                                        <th>Tgl SRB</th>
                                        <th>No SEP</th>
                                        <th>Aksi</th>
                                        <th>No Kartu</th>
                                        <th>Nama Peserta</th>
                                        <th>Program PRB</th>
                                        <th>DPJP</th>
                                        <th>Keterangan</th>
                                        <th>Saran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($prbList as $item)
                                        <tr wire:key="prb-{{ $item['noSRB'] ?? $loop->index }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td><strong>{{ $item['noSRB'] ?? '-' }}</strong></td>
                                            <td>{{ $item['tglSRB'] ?? '-' }}</td>
                                            <td>{{ $item['noSEP'] ?? '-' }}</td>
                                            <td>
                                                <x-adminlte-button theme="info" class="btn-xs" icon="fas fa-eye" title="Detail"
                                                    wire:click="cariByNomor('{{ $item['noSRB'] }}', '{{ $item['noSEP'] }}')" />
                                                <x-adminlte-button theme="warning" class="btn-xs" icon="fas fa-edit" title="Edit"
                                                    wire:click="editPrb('{{ $item['noSRB'] }}', '{{ $item['noSEP'] }}')" />
                                                <x-adminlte-button theme="danger" class="btn-xs" icon="fas fa-trash" title="Hapus"
                                                    wire:click="hapusPrb('{{ $item['noSRB'] }}', '{{ $item['noSEP'] }}')"
                                                    wire:confirm="Yakin ingin menghapus PRB {{ $item['noSRB'] }}?" />
                                            </td>
                                            <td>{{ data_get($item, 'peserta.noKartu', '-') }}</td>
                                            <td>{{ data_get($item, 'peserta.nama', '-') }}</td>
                                            <td>{{ data_get($item, 'programPRB.nama', '-') }}</td>
                                            <td>{{ data_get($item, 'DPJP.nama', '-') }}</td>
                                            <td>{{ $item['keterangan'] ?? '-' }}</td>
                                            <td>{{ $item['saran'] ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center text-muted py-3">
                                                Belum ada data PRB. Pilih rentang tanggal SRB lalu klik Cari Tgl, atau cek langsung No SRB & No SEP.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="row mb-2">
                        <div class="col-md-2">
                            <x-adminlte-input wire:model="tahun" type="number" name="tahun" igroup-size="sm"
                                label="Tahun" fgroup-class="row" label-class="text-left col-5" igroup-class="col-7" />
                        </div>
                        <div class="col-md-3">
                            <x-adminlte-select wire:model="bulan" name="bulan" igroup-size="sm" label="Bulan"
                                fgroup-class="row" label-class="text-left col-4" igroup-class="col-8">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}">
                                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                    </option>
                                @endfor
                            </x-adminlte-select>
                        </div>
                        <div class="col-md-2">
                            <x-adminlte-button wire:click="cariPotensi" wire:loading.attr="disabled"
                                wire:target="cariPotensi" theme="primary" class="btn-sm" icon="fas fa-search"
                                label="Cari Potensi" />
                        </div>
                    </div>

                    <div wire:loading wire:target="cariPotensi" class="col-md-12">
                        @include('components.placeholder.placeholder-text')
                    </div>

                    <div wire:loading.remove wire:target="cariPotensi">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Peserta</th>
                                        <th>Nomor Kartu</th>
                                        <th>No SEP</th>
                                        <th>Tgl Pelayanan</th>
                                        <th>Diagnosa Potensi PRB</th>
                                        <th>Kategori Penyakit PRB</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($potensiList as $item)
                                        <tr wire:key="potensi-{{ $item['NOSEP'] ?? $loop->index }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item['NamaPeserta'] ?? '-' }}</td>
                                            <td>{{ $item['NomorKartu'] ?? '-' }}</td>
                                            <td><strong>{{ $item['NOSEP'] ?? '-' }}</strong></td>
                                            <td>{{ $item['TanggalPelayanan'] ?? '-' }}</td>
                                            <td>{{ $item['DiagnosaPotensiPRB'] ?? '-' }}</td>
                                            <td>{{ $item['KategoriPenyakitPRB'] ?? '-' }}</td>
                                            <td>
                                                @if (!empty($item['NOSEP']) && !empty($item['NomorKartu']))
                                                    <x-adminlte-button theme="success" class="btn-xs" icon="fas fa-plus"
                                                        label="Buat PRB"
                                                        wire:click="bukaForm('{{ $item['NOSEP'] }}', '{{ $item['NomorKartu'] }}')" />
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-3">
                                                Belum ada data Potensi PRB. Pilih tahun & bulan lalu klik Cari Potensi.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
