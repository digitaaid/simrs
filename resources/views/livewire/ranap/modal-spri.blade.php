<div>
    <x-adminlte-card theme="primary" title="Surat Perintah Rawat Inap (SPRI)" icon="fas fa-file-medical">
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
            <div>
                @if ($spri)
                    <span class="badge badge-success">
                        <i class="fas fa-check"></i> Sudah Diisi ({{ $spri->kode_rm }} - {{ $spri->asal_masuk }})
                    </span>
                    @if ($spri->kode_kunjungan_asal)
                        <span class="badge badge-info ml-1">
                            Asal: {{ $spri->kode_kunjungan_asal }}
                        </span>
                    @endif
                @else
                    <span class="badge badge-secondary">Belum Diisi</span>
                @endif
            </div>
            <div class="mt-1 mt-sm-0">
                @if ($pendingLinkFromAsal && $spri)
                    <button type="button" wire:click="tautkanRanap" class="btn btn-warning btn-sm mr-1">
                        <i class="fas fa-link"></i> Tautkan ke Kunjungan Ranap Ini
                    </button>
                @endif
                <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                    <i class="fas {{ $spri ? 'fa-edit' : 'fa-plus' }}"></i>
                    {{ $spri ? 'Edit SPRI' : 'Isi SPRI' }}
                </button>
                @if ($spri)
                    <a href="{{ route('print.spri.ranap', $spri->id) }}" target="_blank"
                        class="btn btn-success btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF ({{ $spri->kode_rm }})
                    </a>
                @endif
            </div>
        </div>

        @if ($pendingLinkFromAsal && $spri)
            <div class="alert alert-warning py-2 px-3 text-sm mb-2">
                <i class="fas fa-info-circle"></i>
                Ditemukan <strong>{{ $spri->judul_surat }} ({{ $spri->kode_rm }})</strong> yang sudah diisi sebelumnya
                pada tanggal <strong>{{ $spri->tanggal_surat?->format('d-m-Y') ?? '-' }}</strong>.
                Klik <strong>Tautkan ke Kunjungan Ranap Ini</strong> atau klik <strong>Edit SPRI</strong> lalu simpan untuk menautkannya.
            </div>
        @endif

        @if ($spri)
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-sm mb-0">
                    <tr>
                        <th colspan="4" class="text-center bg-light">
                            {{ $spri->judul_surat }} ({{ $spri->kode_rm }})
                        </th>
                    </tr>
                    <tr>
                        <td style="width: 22%;"><strong>Nama</strong></td>
                        <td style="width: 33%;">{{ $spri->nama ?: '-' }}</td>
                        <td style="width: 15%;"><strong>No. RM</strong></td>
                        <td style="width: 30%;">{{ $spri->norm ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Umur</strong></td>
                        <td>{{ $spri->umur ?: '-' }}</td>
                        <td><strong>Jenis Kelamin</strong></td>
                        <td>{{ $spri->jenis_kelamin ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Alamat</strong></td>
                        <td colspan="3">{{ $spri->alamat ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Diagnosa</strong></td>
                        <td colspan="3">{!! $spri->diagnosa ? nl2br(e($spri->diagnosa)) : '-' !!}</td>
                    </tr>
                    @if ($spri->asal_masuk === 'POLIKLINIK')
                        <tr>
                            <td><strong>Nama Poliklinik</strong></td>
                            <td colspan="3">{{ $spri->nama_poliklinik ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Surat</strong></td>
                            <td>{{ $spri->tanggal_surat?->format('d-m-Y') ?? '-' }}</td>
                            <td><strong>Dokter Pengirim</strong></td>
                            <td>
                                {{ $spri->dokter_pengirim ?: '-' }}
                                @if ($spri->dokter_pengirim_sip)
                                    <br><small class="text-muted">SIP: {{ $spri->dokter_pengirim_sip }}</small>
                                @endif
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td><strong>Terapi IGD</strong></td>
                            <td colspan="3">{!! $spri->terapi_igd ? nl2br(e($spri->terapi_igd)) : '-' !!}</td>
                        </tr>
                        <tr>
                            <td><strong>Dokter yang Merawat</strong></td>
                            <td>{{ $spri->dokter_merawat ?: '-' }}</td>
                            <td><strong>Dokter IGD</strong></td>
                            <td>
                                {{ $spri->dokter_pengirim ?: '-' }}
                                @if ($spri->dokter_pengirim_sip)
                                    <br><small class="text-muted">SIP: {{ $spri->dokter_pengirim_sip }}</small>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Surat</strong></td>
                            <td colspan="3">{{ $spri->tanggal_surat?->format('d-m-Y') ?? '-' }}</td>
                        </tr>
                    @endif
                    @if ($spri->catatan)
                        <tr>
                            <td><strong>Catatan</strong></td>
                            <td colspan="3">{{ $spri->catatan }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="4" class="text-muted text-xs bg-light">
                            Diisi oleh: <strong>{{ $spri->pic ?: '-' }}</strong>
                            | Terakhir diperbarui: {{ $spri->updated_at?->format('d-m-Y H:i') ?? '-' }}
                        </td>
                    </tr>
                </table>
            </div>
        @else
            <div class="text-muted text-sm py-2">
                Belum ada Surat Perintah Rawat Inap untuk pasien ini.
                Klik <strong>Isi SPRI</strong> untuk membuat surat dari
                @if ($contextMode === 'IGD')
                    IGD (RM10-IGD).
                @elseif ($contextMode === 'POLIKLINIK')
                    Poliklinik (RM 3-RJ).
                @else
                    Poliklinik (RM 3-RJ) maupun IGD (RM10-IGD).
                @endif
            </div>
        @endif

        <x-slot name="footerSlot">
            <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                <i class="fas {{ $spri ? 'fa-edit' : 'fa-plus' }}"></i>
                {{ $spri ? 'Edit SPRI' : 'Isi SPRI' }}
            </button>
            @if ($spri)
                <a href="{{ route('print.spri.ranap', $spri->id) }}" target="_blank"
                    class="btn btn-success btn-sm ml-1">
                    <i class="fas fa-print"></i> Print SPRI ({{ $spri->kode_rm }})
                </a>
                <button type="button" wire:click="hapusSpri"
                    wire:confirm="Apakah Anda yakin ingin menghapus Surat Perintah Rawat Inap ini?"
                    class="btn btn-danger btn-sm ml-1">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            @endif
            @if (flash()->message)
                <span class="ml-2 text-{{ flash()->class }}" wire:loading.remove>
                    {{ flash()->message }}
                </span>
            @endif
        </x-slot>
    </x-adminlte-card>

    {{-- Modal Form SPRI --}}
    @if ($showModal)
        <x-modal size="xl" title="Form Surat Perintah Rawat Inap (SPRI)" icon="fas fa-file-medical"
            theme="primary" closeAction="tutupModal">

            {{-- Pilihan Asal Masuk --}}
            <div class="form-group">
                <label class="text-sm font-weight-bold mb-1">Asal Masuk / Format Surat <span class="text-danger">*</span></label>
                <div class="border rounded p-2 bg-light">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="custom-control custom-radio my-1">
                                <input class="custom-control-input" type="radio" id="spri_asal_poli"
                                    value="POLIKLINIK" wire:model.live="asal_masuk">
                                <label for="spri_asal_poli" class="custom-control-label font-weight-bold text-sm">
                                    Poliklinik — RM 3-RJ (Surat Pengantar Rawat Inap)
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="custom-control custom-radio my-1">
                                <input class="custom-control-input" type="radio" id="spri_asal_igd"
                                    value="IGD" wire:model.live="asal_masuk">
                                <label for="spri_asal_igd" class="custom-control-label font-weight-bold text-sm">
                                    IGD — RM10-IGD (Surat Permintaan Rawat Inap)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                @error('asal_masuk') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Identitas Pasien --}}
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label class="text-sm">Nama Pasien <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" wire:model="nama" placeholder="Nama lengkap pasien">
                        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="text-sm">No. RM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" wire:model="norm" placeholder="No. Rekam Medis">
                        @error('norm') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label class="text-sm">Umur</label>
                        <input type="text" class="form-control form-control-sm" wire:model="umur" placeholder="cth: 20 tahun">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label class="text-sm">Jenis Kelamin</label>
                        <select class="form-control form-control-sm" wire:model="jenis_kelamin">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label class="text-sm">Alamat</label>
                        <input type="text" class="form-control form-control-sm" wire:model="alamat" placeholder="Alamat pasien">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="text-sm">Tanggal Surat <span class="text-danger">*</span></label>
                        <input type="date" class="form-control form-control-sm" wire:model="tanggal_surat">
                        @error('tanggal_surat') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            {{-- Diagnosa --}}
            <div class="form-group">
                <label class="text-sm">Diagnosa <span class="text-danger">*</span></label>
                <textarea class="form-control form-control-sm" rows="2" wire:model="diagnosa"
                    placeholder="Diagnosa pasien..."></textarea>
                @error('diagnosa') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Field Khusus Poliklinik (RM 3-RJ) --}}
            @if ($asal_masuk === 'POLIKLINIK')
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-sm">Nama Poliklinik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" wire:model="nama_poliklinik"
                                list="spri_poliklinik_list" placeholder="cth: Penyakit Dalam">
                            <datalist id="spri_poliklinik_list">
                                @foreach ($polikliniks as $poli)
                                    <option value="{{ $poli }}">
                                @endforeach
                            </datalist>
                            @error('nama_poliklinik') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-sm">Dokter Pengirim <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" wire:model.blur="dokter_pengirim"
                                list="spri_dokter_list" placeholder="Nama Dokter Pengirim">
                            @error('dokter_pengirim') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>
            @endif

            {{-- Field Khusus IGD (RM10-IGD) --}}
            @if ($asal_masuk === 'IGD')
                <div class="form-group">
                    <label class="text-sm">Terapi IGD <span class="text-danger">*</span></label>
                    <textarea class="form-control form-control-sm" rows="3" wire:model="terapi_igd"
                        placeholder="Terapi yang diberikan di IGD..."></textarea>
                    @error('terapi_igd') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-sm">Dokter yang Merawat (DPJP)</label>
                            <input type="text" class="form-control form-control-sm" wire:model="dokter_merawat"
                                list="spri_dokter_list" placeholder="Nama Dokter yang merawat di Ranap">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-sm">Dokter Pengirim / Dokter IGD <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" wire:model.blur="dokter_pengirim"
                                list="spri_dokter_list" placeholder="Nama Dokter IGD">
                            @error('dokter_pengirim') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>
            @endif

            <datalist id="spri_dokter_list">
                @foreach ($dokters as $dok)
                    <option value="{{ $dok['nama'] }}">
                @endforeach
            </datalist>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="text-sm">SIP Dokter Pengirim (Opsional)</label>
                        <input type="text" class="form-control form-control-sm" wire:model="dokter_pengirim_sip"
                            placeholder="Nomor SIP Dokter (jika ada)">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="text-sm">Catatan Tambahan (Opsional)</label>
                        <input type="text" class="form-control form-control-sm" wire:model="catatan"
                            placeholder="Catatan internal...">
                    </div>
                </div>
            </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" class="btn btn-secondary btn-sm">
                    <i class="fas fa-times"></i> Batal
                </button>
                @if ($spri)
                    <a href="{{ route('print.spri.ranap', $spri->id) }}" target="_blank"
                        class="btn btn-success btn-sm">
                        <i class="fas fa-print"></i> Print PDF ({{ $spri->kode_rm }})
                    </a>
                @endif
                <button type="button" wire:click="simpanSpri" class="btn btn-primary btn-sm" wire:loading.attr="disabled">
                    <i class="fas fa-save"></i> Simpan Surat Perintah Ranap
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
