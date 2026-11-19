<div>
    <x-adminlte-card theme="primary" title="Catatan Perintah Lisan / Telepon / Hasil Kritis — SBAR-TBAK (RM2.1-RI)" icon="fas fa-phone-volume">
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
                    <i class="fas fa-plus"></i> Tambah SBAR-TBAK / Perintah Lisan
                </button>
            </div>
            <div>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.perintah.lisan.ranap', $kunjungan->kode) }}" target="_blank"
                        class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-print"></i> Print PDF (RM2.1-RI)
                    </a>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm table-hover text-sm mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 4%;" class="text-center">No</th>
                        <th style="width: 15%;">Tanggal / Jam</th>
                        <th>Isi Perintah &amp; SBAR-TBAK</th>
                        <th style="width: 17%;">Pemberi Perintah</th>
                        <th style="width: 17%;">Penerima Perintah</th>
                        <th style="width: 10%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $row)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $row->tgl_jam ? $row->tgl_jam->format('d-m-Y') : '-' }}</strong><br>
                                <span class="text-muted">{{ $row->tgl_jam ? $row->tgl_jam->format('H:i') . ' WIB' : '' }}</span><br>
                                <span class="badge badge-info">{{ $row->jenis_komunikasi }}</span>
                                @if ($row->asal_input)
                                    <span class="badge {{ $row->asal_input === 'IGD' ? 'badge-warning' : 'badge-primary' }}">
                                        {{ $row->asal_input }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if ($row->situation || $row->background || $row->assessment || $row->recommendation)
                                    <div class="mb-1 p-1 bg-light border rounded text-xs">
                                        @if ($row->situation) <div><strong>S:</strong> {{ $row->situation }}</div> @endif
                                        @if ($row->background) <div><strong>B:</strong> {{ $row->background }}</div> @endif
                                        @if ($row->assessment) <div><strong>A:</strong> {{ $row->assessment }}</div> @endif
                                        @if ($row->recommendation) <div><strong>R:</strong> {{ $row->recommendation }}</div> @endif
                                    </div>
                                @endif
                                <div><strong>Isi Perintah / Hasil Kritis:</strong><br>{!! nl2br(e($row->isi_perintah)) !!}</div>
                                <div class="mt-1 text-xs">
                                    <span class="badge {{ $row->tbak_tulis ? 'badge-success' : 'badge-secondary' }}">
                                        {{ $row->tbak_tulis ? '✓' : '✗' }} Tulis
                                    </span>
                                    <span class="badge {{ $row->tbak_baca ? 'badge-success' : 'badge-secondary' }}">
                                        {{ $row->tbak_baca ? '✓' : '✗' }} Baca Kembali
                                    </span>
                                    <span class="badge {{ $row->tbak_konfirmasi ? 'badge-success' : 'badge-secondary' }}">
                                        {{ $row->tbak_konfirmasi ? '✓' : '✗' }} Konfirmasi
                                    </span>
                                    @if ($row->tbak_konfirmasi && $row->waktu_konfirmasi)
                                        <span class="text-muted ml-1">({{ $row->waktu_konfirmasi->format('d-m-Y H:i') }})</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $row->pemberi_perintah ?: '-' }}</td>
                            <td>{{ $row->penerima_perintah ?: ($row->pic ?? '-') }}</td>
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
                            <td colspan="6" class="text-center text-muted">Belum ada catatan perintah lisan / telepon / pelaporan hasil kritis (SBAR-TBAK).</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-adminlte-card>

    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5); overflow-y: auto;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-phone-volume"></i>
                            {{ $itemId ? 'Edit' : 'Tambah' }} Catatan Perintah Lisan / Telepon / Hasil Kritis — SBAR-TBAK (RM2.1-RI)
                        </h5>
                        <button type="button" class="close text-white" wire:click="tutupModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="max-height: 78vh; overflow-y: auto;">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tanggal / Jam <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control form-control-sm" wire:model="tgl_jam">
                                    @error('tgl_jam') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Jenis Komunikasi</label>
                                    <select class="form-control form-control-sm" wire:model="jenis_komunikasi">
                                        <option value="Melalui Telepon">Melalui Telepon</option>
                                        <option value="Perintah Lisan">Perintah Lisan</option>
                                        <option value="Pelaporan Hasil Pemeriksaan Kritis">Pelaporan Hasil Pemeriksaan Kritis</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Pemberi Perintah (Dokter)</label>
                                    <select class="form-control form-control-sm" wire:model="pemberi_perintah">
                                        <option value="">-- Pilih Dokter --</option>
                                        @foreach ($dokters as $namaDokter)
                                            <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Penerima Perintah (Perawat/Petugas)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="penerima_perintah">
                                </div>
                            </div>
                        </div>

                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">Komunikasi SBAR (Opsional)</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>S — Situation (Situasi / Kondisi Terkini Pasien)</label>
                                    <textarea class="form-control form-control-sm" rows="2" wire:model="situation" placeholder="Keluhan/kondisi saat ini atau hasil kritis yang dilaporkan..."></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>B — Background (Latar Belakang Klinis)</label>
                                    <textarea class="form-control form-control-sm" rows="2" wire:model="background" placeholder="Riwayat singkat, diagnosa, terapi berjalan..."></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>A — Assessment (Penilaian / Hasil Pengkajian)</label>
                                    <textarea class="form-control form-control-sm" rows="2" wire:model="assessment" placeholder="Tanda vital, kesadaran, hasil lab/penunjang..."></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>R — Recommendation (Rekomendasi / Usulan)</label>
                                    <textarea class="form-control form-control-sm" rows="2" wire:model="recommendation" placeholder="Usulan tindakan atau konsultasi..."></textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-2">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Isi Perintah / Instruksi Dokter / Pelaporan Hasil Kritis <span class="text-danger">*</span></label>
                                    <textarea class="form-control form-control-sm" rows="3" wire:model="isi_perintah"
                                        placeholder="Tuliskan isi perintah lisan/telepon atau hasil pemeriksaan kritis secara lengkap..."></textarea>
                                    @error('isi_perintah') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>

                        <h6 class="text-primary font-weight-bold">Verifikasi TBAK (Tulis, Baca Kembali, Konfirmasi)</h6>
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="tbak_tulis" wire:model="tbak_tulis">
                                    <label class="custom-control-label" for="tbak_tulis"><strong>T</strong> - Tulis Lengkap</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="tbak_baca" wire:model="tbak_baca">
                                    <label class="custom-control-label" for="tbak_baca"><strong>BA</strong> - Baca Kembali (Read-Back)</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="tbak_konfirmasi" wire:model.live="tbak_konfirmasi">
                                    <label class="custom-control-label" for="tbak_konfirmasi"><strong>K</strong> - Konfirmasi Pemberi Perintah</label>
                                </div>
                            </div>
                            @if ($tbak_konfirmasi)
                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <label class="text-xs mb-1">Waktu Konfirmasi</label>
                                        <input type="datetime-local" class="form-control form-control-sm" wire:model="waktu_konfirmasi">
                                    </div>
                                </div>
                            @endif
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
