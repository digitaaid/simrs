<div class="row">
    <x-flash-message />
    @if ($openmodalSK)
        <div class="col-md-6">
            <x-adminlte-card title="{{ $noSuratKontrol ? 'Edit Surat Kontrol' : 'Buat Surat Kontrol' }}" theme="secondary">
                @if ($noSuratKontrol)
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" wire:model="noSuratKontrol" name="noSuratKontrol" label="No Surat Kontrol" readonly />
                @endif
                <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9" igroup-size="sm"
                    wire:model="nomorkartu" name="nomorkartu" label="Nomor Kartu" placeholder="13 digit No Kartu BPJS" />
                <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                    igroup-size="sm" name="noSEP" wire:model="noSEP" label="No SEP">
                    <option value="">Pilih No SEP</option>
                    @if ($noSEP && !collect($seps)->contains('noSep', $noSEP))
                        <option value="{{ $noSEP }}">{{ $noSEP }}</option>
                    @endif
                    @foreach ($seps as $item)
                        <option value="{{ $item['noSep'] }}">{{ $item['noSep'] }} | {{ $item['tglSep'] }} | {{ $item['poli'] }}</option>
                    @endforeach
                    <x-slot name="appendSlot">
                        <button type="button" class="btn btn-primary btn-sm" wire:click="cariSEP"
                            wire:loading.attr="disabled" wire:target="cariSEP">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </x-slot>
                </x-adminlte-select>
                <x-adminlte-input wire:model="tglRencanaKontrol" name="tglRencanaKontrol" type="date"
                    label="Tgl Rencana Kontrol" fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                    igroup-size="sm" />
                <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                    igroup-size="sm" name="poliKontrol" wire:model="poliKontrol" label="Poli Kontrol">
                    <option value="">Pilih Poli Kontrol</option>
                    @if ($poliKontrol && !collect($polis)->contains('kodePoli', $poliKontrol))
                        <option value="{{ $poliKontrol }}">{{ $poliKontrol }}</option>
                    @endif
                    @foreach ($polis as $item)
                        <option value="{{ $item['kodePoli'] }}">{{ $item['namaPoli'] }} ({{ $item['persentase'] }}%)</option>
                    @endforeach
                    <x-slot name="appendSlot">
                        <button type="button" class="btn btn-primary btn-sm" wire:click="cariPoli(2)"
                            wire:loading.attr="disabled" wire:target="cariPoli">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </x-slot>
                </x-adminlte-select>
                <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                    igroup-size="sm" name="kodeDokter" wire:model="kodeDokter" label="Dokter">
                    <option value="">Pilih Dokter</option>
                    @if ($kodeDokter && !collect($dokters)->contains('kodeDokter', $kodeDokter))
                        <option value="{{ $kodeDokter }}">{{ $kodeDokter }}</option>
                    @endif
                    @foreach ($dokters as $item)
                        <option value="{{ $item['kodeDokter'] }}">{{ $item['namaDokter'] }} ({{ $item['jadwalPraktek'] }})</option>
                    @endforeach
                    <x-slot name="appendSlot">
                        <button type="button" class="btn btn-primary btn-sm" wire:click="cariDokter(2)"
                            wire:loading.attr="disabled" wire:target="cariDokter">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </x-slot>
                </x-adminlte-select>
                <x-slot name="footerSlot">
                    <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan"
                        wire:click="buatSuratKontrol" wire:loading.attr="disabled" wire:target="buatSuratKontrol"
                        wire:confirm="Apakah anda yakin ingin menyimpan surat kontrol?" />
                    <x-adminlte-button wire:click="modalSK" theme="danger" class="btn-sm" icon="fas fa-times"
                        label="Tutup" />
                    <div wire:loading wire:target="cariSEP,cariPoli,cariDokter,buatSuratKontrol" class="d-inline ml-2">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        Memproses...
                    </div>
                </x-slot>
            </x-adminlte-card>
        </div>
    @endif

    @if ($openmodalSPRI)
        <div class="col-md-6">
            <x-adminlte-card title="{{ $noSPRI ? 'Edit SPRI' : 'Buat SPRI (Surat Perintah Rawat Inap)' }}" theme="secondary">
                @if ($noSPRI)
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" wire:model="noSPRI" name="noSPRI" label="No SPRI" readonly />
                @endif
                <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9" igroup-size="sm"
                    wire:model="spriNoKartu" name="spriNoKartu" label="Nomor Kartu" placeholder="13 digit No Kartu BPJS" />
                <x-adminlte-input wire:model="spriTglRencanaKontrol" name="spriTglRencanaKontrol" type="date"
                    label="Tgl Rencana Rawat" fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                    igroup-size="sm" />
                <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                    igroup-size="sm" name="spriPoliKontrol" wire:model="spriPoliKontrol" label="Poli / Spesialis">
                    <option value="">Pilih Poli</option>
                    @if ($spriPoliKontrol && !collect($polis)->contains('kodePoli', $spriPoliKontrol))
                        <option value="{{ $spriPoliKontrol }}">{{ $spriPoliKontrol }}</option>
                    @endif
                    @foreach ($polis as $item)
                        <option value="{{ $item['kodePoli'] }}">{{ $item['namaPoli'] }} ({{ $item['persentase'] }}%)</option>
                    @endforeach
                    <x-slot name="appendSlot">
                        <button type="button" class="btn btn-primary btn-sm" wire:click="cariPoli(1)"
                            wire:loading.attr="disabled" wire:target="cariPoli">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </x-slot>
                </x-adminlte-select>
                <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                    igroup-size="sm" name="spriKodeDokter" wire:model="spriKodeDokter" label="Dokter">
                    <option value="">Pilih Dokter</option>
                    @if ($spriKodeDokter && !collect($dokters)->contains('kodeDokter', $spriKodeDokter))
                        <option value="{{ $spriKodeDokter }}">{{ $spriKodeDokter }}</option>
                    @endif
                    @foreach ($dokters as $item)
                        <option value="{{ $item['kodeDokter'] }}">{{ $item['namaDokter'] }} ({{ $item['jadwalPraktek'] }})</option>
                    @endforeach
                    <x-slot name="appendSlot">
                        <button type="button" class="btn btn-primary btn-sm" wire:click="cariDokter(1)"
                            wire:loading.attr="disabled" wire:target="cariDokter">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </x-slot>
                </x-adminlte-select>
                <x-slot name="footerSlot">
                    <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan SPRI"
                        wire:click="buatSPRI" wire:loading.attr="disabled" wire:target="buatSPRI"
                        wire:confirm="Apakah anda yakin ingin menyimpan SPRI?" />
                    <x-adminlte-button wire:click="modalSPRI" theme="danger" class="btn-sm" icon="fas fa-times"
                        label="Tutup" />
                    <div wire:loading wire:target="cariPoli,cariDokter,buatSPRI" class="d-inline ml-2">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        Memproses...
                    </div>
                </x-slot>
            </x-adminlte-card>
        </div>
    @endif

    <div class="col-md-12">
        <x-adminlte-card title="Table Rencana Kontrol / SPRI" theme="secondary">
            <div class="row mb-2">
                <div class="col-md-3">
                    <x-adminlte-select wire:model="formatfilter" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="formatfilter" label="Filter">
                        <option value="1">Tanggal Entri</option>
                        <option value="2">Tgl Rencana Kontrol</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tanggalAwal" type="date" name="tanggalAwal" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Tgl Awal" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tanggalAkhir" wire:keydown.enter="cariDataSuratKontrol" type="date"
                        name="tanggalAkhir" fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" label="Tgl Akhir">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cariDataSuratKontrol" wire:loading.attr="disabled"
                                wire:target="cariDataSuratKontrol" theme="primary" label="Cari" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-3 text-right">
                    <x-adminlte-button theme="success" class="btn-sm" label="Buat S. Kontrol"
                        icon="fas fa-file-medical" wire:click="modalSK" />
                    <x-adminlte-button theme="info" class="btn-sm" label="Buat SPRI"
                        icon="fas fa-file-medical" wire:click="modalSPRI" />
                </div>
            </div>

            <div wire:loading wire:target="cariDataSuratKontrol" class="col-md-12">
                @include('components.placeholder.placeholder-text')
            </div>

            <div wire:loading.remove wire:target="cariDataSuratKontrol">
                <div class="table-responsive">
                    <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>No Surat Kontrol</th>
                                <th>Action</th>
                                <th>Jns Pelayanan</th>
                                <th>Jenis Kontrol</th>
                                <th>Tgl Rencana Kontrol</th>
                                <th>Tgl Terbit</th>
                                <th>Tgl SEP</th>
                                <th>No SEP Asal</th>
                                <th>Poli Asal</th>
                                <th>Poli Tujuan</th>
                                <th>Nama Dokter</th>
                                <th>No Kartu</th>
                                <th>Nama</th>
                                <th>Terbit SEP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suratkontrols as $item)
                                <tr wire:key="sk-{{ $item['noSuratKontrol'] ?? $loop->index }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item['noSuratKontrol'] ?? '-' }}</strong></td>
                                    <td>
                                        @if (($item['jnsKontrol'] ?? '2') == '1')
                                            <a target="_blank"
                                                href="{{ route('vclaim.spri_print') }}?noSPRI={{ $item['noSuratKontrol'] }}">
                                                <x-adminlte-button theme="success" class="btn-xs" icon="fas fa-print" title="Print SPRI" />
                                            </a>
                                        @else
                                            <a target="_blank"
                                                href="{{ route('vclaim.suratkontrol_print') }}?noSuratKontrol={{ $item['noSuratKontrol'] }}">
                                                <x-adminlte-button theme="success" class="btn-xs" icon="fas fa-print" title="Print Surat Kontrol" />
                                            </a>
                                        @endif
                                        <x-adminlte-button theme="warning" class="btn-xs"
                                            wire:click="editSurat('{{ $item['noSuratKontrol'] }}')" icon="fas fa-edit" title="Edit" />
                                        <x-adminlte-button theme="danger" class="btn-xs"
                                            wire:click="hapusSurat('{{ $item['noSuratKontrol'] }}')"
                                            wire:confirm="Apakah anda yakin ingin menghapus surat {{ $item['noSuratKontrol'] }}?"
                                            icon="fas fa-trash" title="Hapus" />
                                    </td>
                                    <td>{{ $item['jnsPelayanan'] ?? '-' }}</td>
                                    <td>{{ $item['namaJnsKontrol'] ?? '-' }}</td>
                                    <td>{{ $item['tglRencanaKontrol'] ?? '-' }}</td>
                                    <td>{{ $item['tglTerbitKontrol'] ?? '-' }}</td>
                                    <td>{{ $item['tglSEP'] ?? '-' }}</td>
                                    <td>{{ $item['noSepAsalKontrol'] ?? '-' }}</td>
                                    <td>{{ $item['namaPoliAsal'] ?? '-' }}</td>
                                    <td>{{ $item['namaPoliTujuan'] ?? '-' }}</td>
                                    <td>{{ $item['namaDokter'] ?? '-' }}</td>
                                    <td>{{ $item['noKartu'] ?? '-' }}</td>
                                    <td>{{ $item['nama'] ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ ($item['terbitSEP'] ?? '') === 'Sudah' ? 'success' : 'secondary' }}">
                                            {{ $item['terbitSEP'] ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="15" class="text-center text-muted py-3">
                                        Belum ada data Surat Kontrol / SPRI. Silakan pilih filter tanggal lalu klik Cari.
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
