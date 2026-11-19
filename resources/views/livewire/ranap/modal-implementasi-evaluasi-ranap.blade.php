<div>
    <x-adminlte-card theme="primary" title="Implementasi dan Evaluasi Keperawatan (RM7-RI)" icon="fas fa-user-nurse">
        @if ($kunjunganAsal && $kunjunganRanap)
            <div class="alert alert-info py-1 px-2 mb-2 text-xs">
                <i class="fas fa-link"></i>
                Terhubung dalam 1 episode:
                <b>IGD ({{ $kunjunganAsal->kode }})</b> &harr; <b>Rawat Inap ({{ $kunjunganRanap->kode }})</b>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <button type="button" wire:click="tambah" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Tambah Implementasi &amp; Evaluasi
                </button>
            </div>
            <div>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.implementasi.evaluasi.ranap', $kunjungan->kode) }}" target="_blank"
                        class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-print"></i> Print PDF (RM7-RI)
                    </a>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm table-hover text-sm mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 5%;" class="text-center">No</th>
                        <th style="width: 18%;">Tgl / Jam</th>
                        <th>Implementasi dan Evaluasi Keperawatan</th>
                        <th style="width: 20%;">TTD / Nama</th>
                        <th style="width: 12%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $row)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                {{ $row->tgl_jam ? $row->tgl_jam->format('d-m-Y H:i') : '-' }}
                                @if ($row->asal_input)
                                    <br>
                                    <span class="badge {{ $row->asal_input === 'IGD' ? 'badge-warning' : 'badge-info' }}">
                                        {{ $row->asal_input }}
                                    </span>
                                @endif
                            </td>
                            <td>{!! nl2br(e($row->implementasi_evaluasi)) !!}</td>
                            <td>{{ $row->nama_perawat ?: ($row->pic ?? '-') }}</td>
                            <td class="text-center">
                                <button type="button" wire:click="edit({{ $row->id }})" class="btn btn-xs btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" wire:click="hapus({{ $row->id }})"
                                    wire:confirm="Yakin ingin menghapus catatan ini?"
                                    class="btn btn-xs btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada catatan implementasi dan evaluasi keperawatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-adminlte-card>

    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5); overflow-y: auto;">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-user-nurse"></i>
                            {{ $itemId ? 'Edit Implementasi & Evaluasi Keperawatan (RM7-RI)' : 'Tambah Implementasi & Evaluasi Keperawatan (RM7-RI)' }}
                        </h5>
                        <button type="button" class="close text-white" wire:click="tutupModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label>Tgl / Jam <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control form-control-sm" wire:model="tgl_jam">
                                    @error('tgl_jam') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label>TTD / Nama Perawat</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="nama_perawat" placeholder="Nama perawat pelaksana">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-0">
                                    <label>Implementasi dan Evaluasi Keperawatan <span class="text-danger">*</span></label>
                                    <textarea class="form-control form-control-sm" rows="5" wire:model="implementasi_evaluasi"
                                        placeholder="Tuliskan tindakan implementasi dan hasil evaluasi keperawatan..."></textarea>
                                    @error('implementasi_evaluasi') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" wire:click="tutupModal">Tutup</button>
                        <button type="button" class="btn btn-success btn-sm" wire:click="simpan">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
