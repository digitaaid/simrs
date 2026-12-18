<div>
    <x-adminlte-card theme="primary" title="Resep Obat Elektronik Dokter ({{ $activeKodeResep ?: $kunjungan->kode }})"
        icon="fas fa-prescription-bottle-alt">
        <div class="d-flex flex-wrap justify-content-between align-items-start mb-2">
            <div class="mb-1">
                <strong class="mr-2 d-block d-md-inline">Riwayat Resep Kunjungan Ini ({{ count($riwayatReseps) }}):</strong>
                @forelse ($riwayatReseps as $rHist)
                    @php
                        $st = (string) ($rHist['status'] ?? '1');
                        $stLabel = match ($st) {
                            '2' => 'Peracikan',
                            '3' => 'Selesai',
                            default => 'Order',
                        };
                        $stBadge = match ($st) {
                            '2' => 'badge-info',
                            '3' => 'badge-success',
                            default => 'badge-warning',
                        };
                        $waktuFmt = !empty($rHist['waktu'])
                            ? \Carbon\Carbon::parse($rHist['waktu'])->format('d/m H:i')
                            : '-';
                    @endphp
                    <button type="button" wire:click="pilihResepHistory({{ $rHist['id'] }})"
                        class="btn btn-xs {{ $activeResepId == $rHist['id'] ? 'btn-primary' : 'btn-outline-primary' }} mr-1 mb-1">
                        <i class="fas fa-file-prescription"></i>
                        <b>{{ $rHist['kode'] }}</b>
                        <span class="opacity-75">({{ $waktuFmt }} &bull; {{ $rHist['count'] }} item)</span>
                        <span class="badge {{ $stBadge }} ml-1">{{ $stLabel }}</span>
                    </button>
                @empty
                    <span class="text-muted">Belum ada resep</span>
                @endforelse
            </div>
            <div class="mb-1 text-nowrap">
                <x-adminlte-button theme="info" icon="fas fa-file-medical" class="btn-xs"
                    label="Buat Resep Harian Baru" title="Buat dokumen resep baru untuk kunjungan ini"
                    wire:click="resepBaru" wire:loading.attr="disabled" />
                @if ($activeResepId)
                    <x-adminlte-button theme="secondary" icon="fas fa-copy" class="btn-xs ml-1"
                        label="Duplikasi Resep Ini" title="Salin daftar obat resep ini menjadi resep harian baru"
                        wire:click="duplikasiResepAktif" wire:loading.attr="disabled" />
                    <a href="{{ route('print.resep', $activeKodeResep) }}" target="_blank"
                        class="btn btn-primary btn-xs ml-1" title="Cetak PDF Resep ini">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        @if ($isLocked)
            <div class="alert alert-info py-2 px-3 mb-2">
                <i class="fas fa-lock mr-1"></i>
                Resep <b>{{ $activeKodeResep }}</b> sudah diproses/diserahkan oleh Farmasi
                (<b>{{ (string) $activeResepStatus === '3' ? 'Selesai' : 'Peracikan' }}</b>) sehingga bersifat
                <i>read-only</i>. Untuk terapi hari berikutnya, klik <b>Duplikasi Resep Ini</b> atau
                <b>Buat Resep Harian Baru</b>.
            </div>
        @endif

        <div class="row mb-2">
            <div class="col-md-3">
                <x-adminlte-input wire:model="activeKodeResep" name="activeKodeResep" label="No. Resep"
                    igroup-size="sm" readonly />
            </div>
            <div class="col-md-2">
                <x-adminlte-input wire:model="iterasi" type="number" min="0" name="iterasi"
                    label="Iterasi" igroup-size="sm" placeholder="0" :disabled="$isLocked" />
            </div>
            <div class="col-md-7">
                <x-adminlte-input wire:model="catatan_resep" name="catatan_resep"
                    label="Catatan Resep / Alergi ke Farmasi" igroup-size="sm"
                    placeholder="Instruksi peracikan / alergi obat..." :disabled="$isLocked" />
            </div>
        </div>

        <table class="table table-sm table-bordered text-nowrap table-responsive-xl">
            <thead class="bg-light">
                <tr>
                    <th class="text-center" style="width: 38px;">
                        @if (!$isLocked)
                            <x-adminlte-button theme="success" icon="fas fa-plus" class="btn-xs" title="Tambah Obat"
                                wire:click="tambah" />
                        @endif
                    </th>
                    <th>#</th>
                    <th>Nama Obat</th>
                    <th>Dosis / Frekuensi</th>
                    <th>Cara Pakai</th>
                    <th style="width: 85px;">Jumlah</th>
                    <th>Keterangan</th>
                    <th class="text-center">Racikan?</th>
                    <th>PIC</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($resepObat as $index => $item)
                    <tr wire:key="resep-igd-row-{{ $index }}"
                        class="{{ !empty($item['is_racikan']) ? 'table-warning' : '' }}">
                        <td class="text-center">
                            @if (!$isLocked)
                                <x-adminlte-button theme="danger" icon="fas fa-trash" class="btn-xs" title="Hapus Obat"
                                    wire:click="hapus({{ $index }})" />
                            @endif
                        </td>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <x-adminlte-input name="nama" wire:model="resepObat.{{ $index }}.nama"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0" placeholder="Cari Nama Obat"
                                :disabled="$isLocked"
                                wire:keyup.debounce.300ms="cariObat({{ $index }})"
                                wire:click="cariObat({{ $index }})" />
                            @if (!$isLocked && !empty($searchingObat[$index]) && !empty($obats))
                                <x-search-table :isSearching="$searchingObat[$index]" :data="$obats"
                                    :columns="['ID', 'Nama Obat', 'Satuan', 'Stok', 'Kode KFA', 'Harga']"
                                    clickEvent="pilihObat" />
                            @endif
                            @error('resepObat.' . $index . '.nama')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </td>
                        <td>
                            <x-adminlte-input name="frekuensi" wire:model="resepObat.{{ $index }}.frekuensi"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0" placeholder="Masukan Dosis"
                                :disabled="$isLocked"
                                wire:keyup.debounce.300ms="cariFrekuensi({{ $index }})"
                                wire:click="cariFrekuensi({{ $index }})" />
                            @if (!$isLocked && !empty($searchingFrekuensi[$index]) && !empty($frekuensis))
                                <x-search-table :isSearching="$searchingFrekuensi[$index]" :data="$frekuensis"
                                    :columns="['Dosis']" clickEvent="pilihFrekuensi" />
                            @endif
                        </td>
                        <td>
                            <x-adminlte-input name="waktu" wire:model="resepObat.{{ $index }}.waktu"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                placeholder="Masukan Cara Pakai" :disabled="$isLocked"
                                wire:keyup.debounce.300ms="cariWaktu({{ $index }})"
                                wire:click="cariWaktu({{ $index }})" />
                            @if (!$isLocked && !empty($searchingWaktu[$index]) && !empty($waktus))
                                <x-search-table :isSearching="$searchingWaktu[$index]" :data="$waktus"
                                    :columns="['Cara Pakai']" clickEvent="pilihWaktu" />
                            @endif
                        </td>
                        <td>
                            <x-adminlte-input wire:model="resepObat.{{ $index }}.jumlah" name="jumlah"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0" type="number"
                                placeholder="Qty" :disabled="$isLocked" />
                            @error('resepObat.' . $index . '.jumlah')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </td>
                        <td>
                            <x-adminlte-input wire:model="resepObat.{{ $index }}.keterangan" name="keterangan"
                                igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                placeholder="Keterangan" :disabled="$isLocked" />
                        </td>
                        <td class="text-center">
                            <input type="checkbox" wire:model.live="resepObat.{{ $index }}.is_racikan"
                                title="Tandai sebagai obat racikan" @disabled($isLocked)>
                        </td>
                        <td>
                            <span class="badge badge-light">{{ $item['pic'] ?: '-' }}</span>
                        </td>
                    </tr>
                    @if (!empty($item['is_racikan']))
                        <tr class="bg-light" wire:key="resep-igd-racik-{{ $index }}">
                            <td colspan="2" class="text-right font-weight-bold text-primary">Racikan:</td>
                            <td colspan="2">
                                <input type="text" class="form-control form-control-sm"
                                    wire:model="resepObat.{{ $index }}.kelompok_racikan"
                                    placeholder="Kelompok (cth: R1)" @disabled($isLocked)>
                            </td>
                            <td colspan="2">
                                <input type="text" class="form-control form-control-sm"
                                    wire:model="resepObat.{{ $index }}.nama_racikan"
                                    placeholder="Nama Racikan (cth: Puyer Demam)" @disabled($isLocked)>
                            </td>
                            <td>
                                <select class="form-control form-control-sm"
                                    wire:model="resepObat.{{ $index }}.bentuk_racikan" @disabled($isLocked)>
                                    <option value="Puyer">Puyer</option>
                                    <option value="Kapsul">Kapsul</option>
                                    <option value="Salep/Krim">Salep/Krim</option>
                                    <option value="Sirup">Sirup</option>
                                </select>
                            </td>
                            <td colspan="2">
                                <input type="number" class="form-control form-control-sm"
                                    wire:model="resepObat.{{ $index }}.jumlah_racikan"
                                    placeholder="Jml Bungkus (dtd)" @disabled($isLocked)>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
        <x-slot name="footerSlot">
            @if (!$isLocked)
                <x-adminlte-button wire:confirm='Apakah anda yakin akan menyimpan resep obat terbaru ini ?'
                    wire:click='simpan' wire:loading.attr="disabled" class="btn-sm" label="Simpan Resep"
                    theme="success" icon="fas fa-save" />
                @if ($activeResepId)
                    <x-adminlte-button
                        wire:confirm='Apakah anda yakin akan menghapus dokumen resep {{ $activeKodeResep }} ini ?'
                        wire:click='hapusResepAktif' wire:loading.attr="disabled" class="btn-sm ml-1"
                        label="Hapus Resep" theme="danger" icon="fas fa-trash" />
                @endif
            @else
                <x-adminlte-button wire:click='duplikasiResepAktif' wire:loading.attr="disabled" class="btn-sm"
                    label="Duplikasi ke Resep Baru" theme="info" icon="fas fa-copy" />
            @endif
            @if ($activeResepId)
                <a href="{{ route('print.resep', $activeKodeResep) }}" target="_blank"
                    class="btn btn-primary btn-sm ml-1">
                    <i class="fas fa-print"></i> Print Resep ({{ $activeKodeResep }})
                </a>
            @endif
            <x-footer-card-message />
        </x-slot>
    </x-adminlte-card>
</div>
