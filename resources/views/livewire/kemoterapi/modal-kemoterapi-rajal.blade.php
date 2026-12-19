<div>
    <x-adminlte-card title="Resep &amp; Protokol Kemoterapi" theme="secondary" icon="fas fa-syringe" collapsible="collapsed">
        <div class="table-responsive">
            <table class="table table-sm table-bordered text-xs mb-2">
                <thead class="thead-light">
                    <tr>
                        <th>Kode</th>
                        <th>Waktu</th>
                        <th>Regimen / Siklus</th>
                        <th>Diagnosa / ICD-10</th>
                        <th>BB / TB / BSA</th>
                        <th>Status</th>
                        <th width="110">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reseps as $item)
                        <tr>
                            <td class="font-weight-bold">{{ $item->kode }}</td>
                            <td>{{ $item->waktu ? $item->waktu->format('d-m-Y H:i') : '-' }}</td>
                            <td>
                                <b>{{ $item->regimen ?: '-' }}</b>
                                @if ($item->siklus_ke)
                                    <br><span class="text-muted">Siklus: {{ $item->siklus_ke }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->diagnosa ?: '-' }}
                                @if ($item->diagnosa_icd10)
                                    <br><span class="badge badge-light border">{{ $item->diagnosa_icd10 }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->berat_badan ?: '-' }} kg / {{ $item->tinggi_badan ?: '-' }} cm<br>
                                <b>BSA: {{ $item->bsa ? $item->bsa . ' m²' : '-' }}</b>
                            </td>
                            <td>
                                <span class="badge badge-{{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span>
                            </td>
                            <td>
                                <a href="{{ route('print.kemoterapi', $item->kode) }}" target="_blank"
                                    class="btn btn-xs btn-primary" title="Cetak PDF">
                                    <i class="fas fa-print"></i>
                                </a>
                                <button type="button" wire:click="openEdit({{ $item->id }})"
                                    class="btn btn-xs btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" wire:click="delete({{ $item->id }})"
                                    wire:confirm="Hapus resep kemoterapi ini?"
                                    class="btn btn-xs btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada order resep kemoterapi pada kunjungan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="openCreate" class="btn btn-xs btn-success">
                <i class="fas fa-plus mr-1"></i> Buat Order Kemoterapi
            </button>
        </x-slot>
    </x-adminlte-card>

    @if ($showForm)
        <x-modal size="xl" title="{{ $editingId ? 'Edit Order Kemoterapi' : 'Buat Order Kemoterapi' }}"
            icon="fas fa-syringe" theme="primary" closeAction="closeForm">
            <div class="row">
                <div class="col-md-5">
                    <x-adminlte-input wire:model="regimen" igroup-size="sm" name="rajal_kemo_regimen"
                        label="Regimen Kemoterapi *" placeholder="Contoh: FOLFOX / Paclitaxel-Carboplatin" />
                </div>
                <div class="col-md-2">
                    <x-adminlte-input wire:model="siklus_ke" igroup-size="sm" name="rajal_kemo_siklus"
                        label="Siklus Ke" placeholder="1 / 6" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="diagnosa" igroup-size="sm" name="rajal_kemo_diagnosa"
                        label="Diagnosa" />
                </div>
                <div class="col-md-2">
                    <x-adminlte-input wire:model="diagnosa_icd10" igroup-size="sm" name="rajal_kemo_icd10"
                        label="ICD-10" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live="berat_badan" igroup-size="sm" name="rajal_kemo_bb"
                        label="Berat Badan (kg)" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live="tinggi_badan" igroup-size="sm" name="rajal_kemo_tb"
                        label="Tinggi Badan (cm)" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="bsa" igroup-size="sm" name="rajal_kemo_bsa"
                        label="BSA (m²) - Mosteller" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="premedikasi" rows="3" igroup-size="sm" name="rajal_kemo_premed"
                        label="Premedikasi" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="protokol_obat" rows="3" igroup-size="sm" name="rajal_kemo_protokol"
                        label="Protokol Obat Kemoterapi &amp; Dosis" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="instruksi_pemberian" rows="2" igroup-size="sm"
                        name="rajal_kemo_instruksi" label="Instruksi Pemberian &amp; Monitoring" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="catatan" rows="2" igroup-size="sm" name="rajal_kemo_catatan"
                        label="Catatan" />
                </div>
            </div>

            <x-slot name="footerSlot">
                <button type="button" class="btn btn-sm btn-success" wire:click="save" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="save"><i class="fas fa-save mr-1"></i> Simpan</span>
                    <span wire:loading wire:target="save"><i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...</span>
                </button>
                <button type="button" class="btn btn-sm btn-secondary" wire:click="closeForm">Tutup</button>
            </x-slot>
        </x-modal>
    @endif
</div>
