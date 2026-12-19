<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0 font-weight-bold text-primary">
                <i class="fas fa-users-cog mr-1"></i> Pengelolaan Kepegawaian — Payroll &amp; Jasa Medis
            </h4>
            <small class="text-muted">Perhitungan Gaji Pokok, Tunjangan, Jasa Medis (otomatis dari tindakan), Potongan &amp; Cetak Slip Gaji</small>
        </div>
        <div class="d-flex flex-wrap align-items-center mt-2 mt-md-0" style="gap: 6px;">
            <input type="month" wire:model.live="periode" class="form-control form-control-sm" style="width: 155px;">
            <div class="input-group input-group-sm" style="width: 150px;" title="Persentase Jasa Medis dari omzet tindakan">
                <div class="input-group-prepend"><span class="input-group-text">JM %</span></div>
                <input type="number" min="0" max="100" wire:model="persenJasaMedis" class="form-control">
            </div>
            <button type="button" wire:click="generatePeriode" wire:loading.attr="disabled" class="btn btn-info btn-sm">
                <i class="fas fa-sync"></i> Generate Otomatis
            </button>
            <button type="button" wire:click="bukaModal()" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Manual
            </button>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row">
        <div class="col-md-3 col-6">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Jumlah Pegawai</span>
                    <span class="info-box-number">{{ number_format($ringkasan['jumlah_pegawai']) }} orang</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-primary"><i class="fas fa-stethoscope"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Jasa Medis</span>
                    <span class="info-box-number">Rp {{ number_format($ringkasan['total_jasa_medis'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-warning"><i class="fas fa-calculator"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Take Home Pay</span>
                    <span class="info-box-number">Rp {{ number_format($ringkasan['total_bersih'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Sudah Dibayar</span>
                    <span class="info-box-number">Rp {{ number_format($ringkasan['total_dibayar'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <x-adminlte-card theme="primary" theme-mode="outline">
        <div class="mb-3">
            <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                placeholder="Cari nama pegawai, jabatan, atau nomor slip...">
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>No. Slip</th>
                        <th>Nama Pegawai &amp; Jabatan</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-right">Gaji + Tunj.</th>
                        <th class="text-right">Jasa Medis</th>
                        <th class="text-right">Potongan</th>
                        <th class="text-right">Total Terima</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payrolls as $p)
                        @php
                            $stBadge = match ($p->status) {
                                'DIBAYAR' => 'badge-success',
                                'DISETUJUI' => 'badge-info',
                                default => 'badge-warning',
                            };
                            $potongan = (float) $p->potongan_bpjs + (float) $p->potongan_pajak + (float) $p->potongan_lain;
                        @endphp
                        <tr wire:key="pay-{{ $p->id }}">
                            <td class="text-nowrap"><b>{{ $p->no_slip }}</b></td>
                            <td>
                                <b>{{ $p->nama_pegawai }}</b>
                                <br><small class="text-muted">{{ $p->jabatan }} &bull; {{ $p->departemen }}</small>
                            </td>
                            <td class="text-center">{{ $p->hari_hadir }} hr</td>
                            <td class="text-right">Rp {{ number_format($p->gaji_pokok + $p->tunjangan + $p->lembur_insentif, 0, ',', '.') }}</td>
                            <td class="text-right text-primary">Rp {{ number_format($p->jasa_medis, 0, ',', '.') }}</td>
                            <td class="text-right text-danger">Rp {{ number_format($potongan, 0, ',', '.') }}</td>
                            <td class="text-right font-weight-bold text-success">Rp {{ number_format($p->total_terima, 0, ',', '.') }}</td>
                            <td class="text-center"><span class="badge {{ $stBadge }}">{{ $p->status }}</span></td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('keuangan.print.slip', $p->id) }}" target="_blank"
                                    class="btn btn-primary btn-xs" title="Cetak Slip Gaji PDF">
                                    <i class="fas fa-print"></i>
                                </a>
                                @if ($p->status !== 'DIBAYAR')
                                    <button type="button" wire:click="bukaModal({{ $p->id }})" class="btn btn-warning btn-xs" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @if ($p->status === 'DRAFT')
                                        <button type="button" wire:click="setujui({{ $p->id }})" class="btn btn-info btn-xs" title="Setujui">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                    <button type="button" wire:click="bayarSlip({{ $p->id }})"
                                        wire:confirm="Tandai slip {{ $p->no_slip }} DIBAYAR dan posting ke Jurnal Keuangan?"
                                        class="btn btn-success btn-xs" title="Bayar & Posting Jurnal">
                                        <i class="fas fa-money-bill-wave"></i> Bayar
                                    </button>
                                    <button type="button" wire:click="hapusSlip({{ $p->id }})"
                                        wire:confirm="Hapus slip {{ $p->no_slip }}?"
                                        class="btn btn-danger btn-xs" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">
                                Belum ada data payroll untuk periode <b>{{ $periode }}</b>. Klik <b>Generate Otomatis</b> untuk menarik data pegawai, absensi &amp; jasa medis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-2">{{ $payrolls->links() }}</div>
    </x-adminlte-card>

    @if ($showModal)
        <x-modal size="lg" title="{{ $editId ? 'Edit Slip Gaji & Jasa Medis' : 'Tambah Slip Gaji Manual' }} ({{ $periode }})"
            icon="fas fa-file-invoice-dollar" theme="primary" closeAction="$set('showModal', false)">
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Nama Pegawai / Dokter *</label>
                        <input type="text" wire:model="nama_pegawai" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Jabatan</label>
                        <input type="text" wire:model="jabatan" class="form-control form-control-sm" placeholder="Dokter / Perawat / Staf">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Unit / Dept</label>
                        <input type="text" wire:model="departemen" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Hari Hadir</label>
                        <input type="number" min="0" wire:model="hari_hadir" class="form-control form-control-sm">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Gaji Pokok (Rp)</label>
                        <input type="number" min="0" wire:model="gaji_pokok" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Tunjangan (Rp)</label>
                        <input type="number" min="0" wire:model="tunjangan" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Jasa Medis (Rp)</label>
                        <input type="number" min="0" wire:model="jasa_medis" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Lembur / Insentif</label>
                        <input type="number" min="0" wire:model="lembur_insentif" class="form-control form-control-sm">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Potongan BPJS (Rp)</label>
                        <input type="number" min="0" wire:model="potongan_bpjs" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Potongan PPh21 / Pajak</label>
                        <input type="number" min="0" wire:model="potongan_pajak" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Potongan Lainnya</label>
                        <input type="number" min="0" wire:model="potongan_lain" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group mb-0">
                        <label>Catatan</label>
                        <input type="text" wire:model="catatan" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="$set('showModal', false)" class="btn btn-secondary btn-sm">Batal</button>
                <button type="button" wire:click="simpanSlip" wire:loading.attr="disabled" class="btn btn-success btn-sm">
                    <i class="fas fa-save"></i> Simpan Slip Gaji
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
