<div>
    <x-adminlte-card theme="info" title="Formulir Observasi Instalasi Gawat Darurat (RM6-IGD)" icon="fas fa-clipboard-check">
        {{-- Identitas Ringkas Sesuai Header Berkas RM6-IGD --}}
        <div class="border rounded p-2 mb-3 bg-light text-sm">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <strong>Jenis Kelamin:</strong> {{ $kunjungan->pasien?->gender ?? $kunjungan->gender ?? '-' }}
                </div>
                <div class="col-md-3">
                    <strong>Tgl Masuk:</strong>
                    {{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y') : '-' }}
                </div>
                <div class="col-md-2">
                    <strong>Jam:</strong>
                    {{ $kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('H:i') . ' WIB' : '-' }}
                </div>
                <div class="col-md-3">
                    <strong>Dokter DPJP:</strong> {{ $kunjungan->dokters?->nama ?? '-' }}
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" wire:click="tambahObservasi" class="btn btn-sm btn-info">
                        <i class="fas fa-plus"></i> Tambah Observasi
                    </button>
                </div>
            </div>
        </div>

        {{-- Tabel Observasi Sesuai Kolom RM6-IGD --}}
        <div class="table-responsive">
            <table class="table table-bordered table-sm table-hover text-sm mb-0">
                <thead class="thead-light text-center">
                    <tr>
                        <th rowspan="2" class="align-middle" style="min-width: 110px;">Tgl / Jam</th>
                        <th colspan="4" class="align-middle">TANDA - TANDA VITAL</th>
                        <th rowspan="2" class="align-middle">Keadaan Umum</th>
                        <th rowspan="2" class="align-middle">GCS</th>
                        <th rowspan="2" class="align-middle">Tindakan</th>
                        <th rowspan="2" class="align-middle">Lateralisasi<br>(Refleks Cahaya)</th>
                        <th rowspan="2" class="align-middle">Keterangan</th>
                        <th rowspan="2" class="align-middle">TTD dan Nama</th>
                        <th rowspan="2" class="align-middle" style="width: 80px;">Aksi</th>
                    </tr>
                    <tr>
                        <th>Tensi</th>
                        <th>Nadi</th>
                        <th>Suhu</th>
                        <th>Pernafasan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($observasis as $row)
                        <tr>
                            <td class="text-nowrap">
                                {{ $row->waktu_observasi ? $row->waktu_observasi->format('d-m-Y H:i') : '-' }}
                            </td>
                            <td class="text-center">{{ $row->tensi ?: '-' }}</td>
                            <td class="text-center">{{ $row->nadi ?: '-' }}</td>
                            <td class="text-center">{{ $row->suhu ?: '-' }}</td>
                            <td class="text-center">{{ $row->pernafasan ?: '-' }}</td>
                            <td>{{ $row->keadaan_umum ?: '-' }}</td>
                            <td class="text-center">{{ $row->gcs ?: '-' }}</td>
                            <td>{!! $row->tindakan ? nl2br(e($row->tindakan)) : '-' !!}</td>
                            <td>{{ $row->lateralisasi ?: '-' }}</td>
                            <td>{!! $row->keterangan ? nl2br(e($row->keterangan)) : '-' !!}</td>
                            <td>{{ $row->ttd_nama ?: '-' }}</td>
                            <td class="text-center text-nowrap">
                                <button type="button" wire:click="editObservasi({{ $row->id }})"
                                    class="btn btn-xs btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" wire:click="hapusObservasi({{ $row->id }})"
                                    wire:confirm="Hapus catatan observasi ini?"
                                    class="btn btn-xs btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-3">
                                Belum ada catatan observasi IGD. Klik tombol <strong>Tambah Observasi</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="tambahObservasi" class="btn btn-sm btn-info">
                <i class="fas fa-plus"></i> Tambah Observasi
            </button>
            @if ($kunjungan?->kode)
                <a href="{{ route('print.observasi.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-sm btn-secondary">
                    <i class="fas fa-print"></i> Print Formulir Observasi IGD (RM6-IGD)
                </a>
            @endif
        </x-slot>
    </x-adminlte-card>

    {{-- Modal Input / Edit Observasi IGD --}}
    @if ($showModal)
        <x-modal size="xl"
            title="{{ $editingId ? 'Edit Catatan Observasi IGD (RM6-IGD)' : 'Tambah Catatan Observasi IGD (RM6-IGD)' }}"
            icon="fas {{ $editingId ? 'fa-edit' : 'fa-plus-circle' }}"
            theme="{{ $editingId ? 'warning' : 'info' }}"
            closeAction="tutupModal">
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-input wire:model="waktu_observasi" type="datetime-local" igroup-size="sm"
                        name="obs_waktu_observasi" label="Tgl / Jam" />
                </div>
                <div class="col-md-2">
                    <x-adminlte-input wire:model="tensi" igroup-size="sm" name="obs_tensi"
                        label="Tensi (mmHg)" placeholder="120/80" />
                </div>
                <div class="col-md-2">
                    <x-adminlte-input wire:model="nadi" igroup-size="sm" name="obs_nadi"
                        label="Nadi (x/mnt)" placeholder="80" />
                </div>
                <div class="col-md-2">
                    <x-adminlte-input wire:model="suhu" igroup-size="sm" name="obs_suhu"
                        label="Suhu (°C)" placeholder="36.5" />
                </div>
                <div class="col-md-2">
                    <x-adminlte-input wire:model="pernafasan" igroup-size="sm" name="obs_pernafasan"
                        label="Pernafasan (x/mnt)" placeholder="20" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <x-adminlte-input wire:model="keadaan_umum" igroup-size="sm" name="obs_keadaan_umum"
                        label="Keadaan Umum" placeholder="Baik / Lemah / Gelisah..." />
                </div>
                <div class="col-md-2">
                    <x-adminlte-input wire:model="gcs" igroup-size="sm" name="obs_gcs"
                        label="GCS" placeholder="E4 V5 M6 (15)" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="lateralisasi" igroup-size="sm" name="obs_lateralisasi"
                        label="Lateralisasi (Refleks Cahaya)" placeholder="Isokor +/+ / ..." />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="ttd_nama" igroup-size="sm" name="obs_ttd_nama"
                        label="TTD dan Nama Petugas" placeholder="Nama petugas..." />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="tindakan" igroup-size="sm" rows="3" name="obs_tindakan"
                        label="Tindakan" placeholder="Tindakan yang dilakukan..." />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="keterangan" igroup-size="sm" rows="3" name="obs_keterangan"
                        label="Keterangan" placeholder="Keterangan tambahan..." />
                </div>
            </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpanObservasi" wire:loading.attr="disabled" wire:target="simpanObservasi"
                    class="btn btn-sm {{ $editingId ? 'btn-warning' : 'btn-info' }}">
                    <span wire:loading.remove wire:target="simpanObservasi">
                        <i class="fas fa-save"></i>
                        {{ $editingId ? 'Update Catatan' : 'Simpan Catatan' }}
                    </span>
                    <span wire:loading wire:target="simpanObservasi">
                        <i class="fas fa-spinner fa-spin"></i> Menyimpan...
                    </span>
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
