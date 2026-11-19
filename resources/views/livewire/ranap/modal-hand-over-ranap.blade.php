<div>
    <x-loading-overlay />
    <x-adminlte-card theme="primary" title="Serah Terima (Hand Over) Pasien (RM3.1-RI)" icon="fas fa-exchange-alt">
        @if ($kunjunganAsal && $kunjunganRanap)
            <div class="alert alert-info py-1 px-2 mb-2 text-xs">
                <i class="fas fa-link"></i>
                Terhubung dalam 1 episode:
                <b>IGD ({{ $kunjunganAsal->kode }})</b> &harr; <b>Rawat Inap ({{ $kunjunganRanap->kode }})</b>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <span class="badge badge-info">{{ $items?->count() ?? 0 }} Catatan Hand Over</span>
            </div>
            <div>
                <button type="button" wire:click="bukaModalTambah" class="btn btn-sm btn-warning">
                    <i class="fas fa-plus"></i> Tambah Hand Over
                </button>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.handoverranap') }}?kode={{ $kunjungan->kode }}" target="_blank"
                        class="btn btn-primary btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered text-sm mb-0">
                <thead class="bg-light text-center">
                    <tr>
                        <th rowspan="2" class="align-middle" style="width: 11%;">Tanggal / Bulan / Tahun / Jam</th>
                        <th rowspan="2" class="align-middle" style="width: 26%;">
                            Hal-Hal Kritikal yang dikomunikasikan
                            <div class="font-weight-normal text-xs text-muted">
                                (Diisi oleh PPA, Staf Medis, Staf Keperawatan Dan Staf Klinis Lainnya tiap pergantian shift)
                            </div>
                        </th>
                        <th class="align-middle" style="width: 12%;">Yang Menyerahkan</th>
                        <th class="align-middle" style="width: 12%;">Yang Menerima</th>
                        <th rowspan="2" class="align-middle" style="width: 11%;">Mengetahui Pasien / keluarga</th>
                        <th rowspan="2" class="align-middle" style="width: 13%;">
                            Evaluasi
                            <div class="font-weight-normal text-xs text-muted">(Tanggal, Bulan, Tahun, Jam)</div>
                        </th>
                        <th rowspan="2" class="align-middle" style="width: 9%;">
                            Verifikasi Oleh KARU / PPJA
                            <div class="font-weight-normal text-xs text-muted">(Nama &amp; TTD)</div>
                        </th>
                        <th rowspan="2" class="align-middle" style="width: 6%;">Aksi</th>
                    </tr>
                    <tr>
                        <th class="font-weight-normal text-xs">Nama &amp; TTD</th>
                        <th class="font-weight-normal text-xs">Nama &amp; TTD</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $row)
                        <tr wire:key="handover-row-{{ $row->id }}">
                            <td class="text-center">
                                @if ($row->waktu_serah_terima)
                                    <div><strong>{{ $row->waktu_serah_terima->format('d-m-Y') }}</strong></div>
                                    <div class="text-xs text-muted">{{ $row->waktu_serah_terima->format('H:i') }} WIB</div>
                                @else
                                    -
                                @endif
                                @if ($row->asal_input)
                                    <span class="badge {{ $row->asal_input === 'IGD' ? 'badge-warning' : 'badge-info' }} mt-1">
                                        {{ $row->asal_input }}
                                    </span>
                                @endif
                            </td>
                            <td>{!! $row->hal_kritikal ? nl2br(e($row->hal_kritikal)) : '-' !!}</td>
                            <td class="text-center">{{ $row->yang_menyerahkan ?: '-' }}</td>
                            <td class="text-center">{{ $row->yang_menerima ?: '-' }}</td>
                            <td class="text-center">{{ $row->mengetahui_pasien_keluarga ?: '-' }}</td>
                            <td>
                                @if ($row->evaluasi)
                                    <div>{!! nl2br(e($row->evaluasi)) !!}</div>
                                @endif
                                @if ($row->evaluasi_waktu)
                                    <div class="text-xs text-muted mt-1">
                                        {{ $row->evaluasi_waktu->format('d-m-Y H:i') }} WIB
                                    </div>
                                @endif
                                @if (!$row->evaluasi && !$row->evaluasi_waktu)
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($row->verifikasi_karu_ppja)
                                    <div><strong>{{ $row->verifikasi_karu_ppja }}</strong></div>
                                @endif
                                @if ($row->status_verifikasi)
                                    <span class="badge badge-success mt-1">
                                        <i class="fas fa-check"></i> Terverifikasi
                                    </span>
                                @else
                                    <span class="badge badge-secondary mt-1">Belum</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-xs mb-1"
                                    wire:click="bukaModalEdit('{{ $row->id }}')" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @if (!$row->status_verifikasi)
                                    <button type="button" class="btn btn-success btn-xs mb-1"
                                        wire:click="verifikasiKaru('{{ $row->id }}')"
                                        wire:confirm="Verifikasi Hand Over ini sebagai KARU / PPJA?"
                                        title="Verifikasi KARU / PPJA">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                @endif
                                <button type="button" class="btn btn-danger btn-xs mb-1"
                                    wire:click="hapus('{{ $row->id }}')"
                                    wire:confirm="Apakah anda yakin ingin menghapus data Hand Over ini?" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                Belum ada catatan Serah Terima (Hand Over) Pasien.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="bukaModalTambah" class="btn btn-sm btn-warning">
                <i class="fas fa-plus"></i> Tambah Hand Over
            </button>
            @if ($kunjungan?->kode)
                <a href="{{ route('print.handoverranap') }}?kode={{ $kunjungan->kode }}" target="_blank"
                    class="btn btn-primary btn-sm ml-1">
                    <i class="fas fa-print"></i> Print PDF
                </a>
            @endif
            @if (flash()->message)
                <span class="ml-2 text-{{ flash()->class }}" wire:loading.remove>
                    {{ flash()->message }}
                </span>
            @endif
        </x-slot>
    </x-adminlte-card>

    {{-- Modal Tambah / Edit Hand Over Pasien (RM3.1-RI) --}}
    @if ($showModal)
        <x-modal size="xl" title="{{ $handOverId ? 'Edit' : 'Tambah' }} Serah Terima (Hand Over) Pasien (RM3.1-RI)"
            icon="fas fa-exchange-alt" theme="warning" closeAction="tutupModal">
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-input wire:model="waktu_serah_terima" type="datetime-local" igroup-size="sm"
                        name="ho_waktu_serah_terima" label="Tanggal / Bulan / Tahun / Jam" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="yang_menyerahkan" igroup-size="sm" name="ho_yang_menyerahkan"
                        label="Yang Menyerahkan (Nama & TTD)" placeholder="Nama petugas yang menyerahkan" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="yang_menerima" igroup-size="sm" name="ho_yang_menerima"
                        label="Yang Menerima (Nama & TTD)" placeholder="Nama petugas yang menerima" />
                </div>
            </div>

            <x-adminlte-textarea igroup-size="sm" rows="4"
                label="Hal-Hal Kritikal yang Dikomunikasikan (SBAR / Kondisi Pasien / Tindakan / Rencana)"
                name="ho_hal_kritikal" wire:model="hal_kritikal"
                placeholder="Diisi oleh PPA, Staf Medis, Staf Keperawatan dan Staf Klinis Lainnya tiap pergantian shift..." />

            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-input wire:model="mengetahui_pasien_keluarga" igroup-size="sm"
                        name="ho_mengetahui_pasien_keluarga" label="Mengetahui Pasien / Keluarga"
                        placeholder="Nama pasien / keluarga" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="evaluasi_waktu" type="datetime-local" igroup-size="sm"
                        name="ho_evaluasi_waktu" label="Waktu Evaluasi (Tgl, Bln, Thn, Jam)" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="verifikasi_karu_ppja" igroup-size="sm"
                        name="ho_verifikasi_karu_ppja" label="Verifikasi Oleh KARU / PPJA (Nama)"
                        placeholder="Nama KARU / PPJA" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <x-adminlte-textarea igroup-size="sm" rows="2" label="Evaluasi"
                        name="ho_evaluasi" wire:model="evaluasi" placeholder="Catatan evaluasi..." />
                </div>
                <div class="col-md-4 d-flex align-items-center">
                    <div class="custom-control custom-checkbox mt-2">
                        <input type="checkbox" class="custom-control-input" id="ho_status_verifikasi"
                            wire:model="status_verifikasi">
                        <label class="custom-control-label" for="ho_status_verifikasi">
                            Sudah Diverifikasi KARU / PPJA
                        </label>
                    </div>
                </div>
            </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpan" class="btn btn-sm btn-success">
                    <i class="fas fa-save"></i> Simpan Hand Over
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
