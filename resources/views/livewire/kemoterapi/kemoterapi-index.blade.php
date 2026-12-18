<div class="row">
    <x-flash-message />

    <div class="col-md-12">
        <x-adminlte-card title="Pelayanan &amp; Resep Kemoterapi" theme="primary" icon="fas fa-syringe">
            <div class="row mb-3">
                <div class="col-md-2">
                    <label class="small mb-1">Tanggal Mulai</label>
                    <input type="date" wire:model.live="tanggalMulai" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="small mb-1">Tanggal Selesai</label>
                    <input type="date" wire:model.live="tanggalSelesai" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="small mb-1">Status</label>
                    <select wire:model.live="filterStatus" class="form-control form-control-sm">
                        <option value="">Semua Status</option>
                        @foreach (\App\Models\ResepKemoterapi::STATUS_LABELS as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="small mb-1">Pencarian</label>
                    <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                        placeholder="Cari Kode, No. RM, Nama Pasien, Regimen, DPJP...">
                </div>
                <div class="col-md-2 d-flex align-items-end justify-content-end">
                    <button type="button" wire:click="openCreate" class="btn btn-sm btn-success btn-block">
                        <i class="fas fa-plus mr-1"></i> Tambah Order
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-xs">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode</th>
                            <th>Waktu</th>
                            <th>Pasien</th>
                            <th>Diagnosa / ICD-10</th>
                            <th>Regimen &amp; Siklus</th>
                            <th>Antropometri / BSA</th>
                            <th>DPJP</th>
                            <th>Status</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reseps as $item)
                            <tr wire:key="kemo-row-{{ $item->id }}">
                                <td class="font-weight-bold">{{ $item->kode }}</td>
                                <td>{{ $item->waktu ? $item->waktu->format('d-m-Y H:i') : '-' }}</td>
                                <td>
                                    <b>{{ $item->nama }}</b><br>
                                    <span class="text-muted">RM: {{ $item->norm }}</span>
                                    @if ($item->kodekunjungan)
                                        <span class="text-muted"> | {{ $item->kodekunjungan }}</span>
                                    @endif
                                    @if ($item->kunjungan?->units?->nama)
                                        <br><span class="badge badge-light border">{{ $item->kunjungan->units->nama }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $item->diagnosa ?: '-' }}
                                    @if ($item->diagnosa_icd10)
                                        <br><span class="badge badge-light border">{{ $item->diagnosa_icd10 }}</span>
                                    @endif
                                </td>
                                <td>
                                    <b>{{ $item->regimen ?: '-' }}</b>
                                    @if ($item->siklus_ke)
                                        <br><span class="text-muted">Siklus: {{ $item->siklus_ke }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->berat_badan || $item->tinggi_badan || $item->bsa)
                                        BB: {{ $item->berat_badan ?: '-' }} kg | TB: {{ $item->tinggi_badan ?: '-' }} cm<br>
                                        <b>BSA: {{ $item->bsa ? $item->bsa . ' m²' : '-' }}</b>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $item->dpjp ?: '-' }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button"
                                            class="btn btn-xs btn-{{ $item->statusBadge() }} dropdown-toggle"
                                            data-toggle="dropdown" aria-expanded="false"
                                            title="Klik untuk ubah status peresepan">
                                            {{ $item->statusLabel() }}
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            @foreach (\App\Models\ResepKemoterapi::STATUS_LABELS as $stKey => $stLabel)
                                                <button type="button"
                                                    class="dropdown-item small {{ (string) $item->status === (string) $stKey ? 'active font-weight-bold' : '' }}"
                                                    wire:click="updateStatus({{ $item->id }}, '{{ $stKey }}')">
                                                    {{ $stLabel }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                    @if ($item->stok_dipotong_at)
                                        <br><small class="text-success font-weight-bold"><i class="fas fa-check-circle"></i> Stok Terpotong</small>
                                    @elseif ($item->details->isNotEmpty())
                                        <br><small class="text-muted">{{ $item->details->count() }} item obat</small>
                                    @endif
                                    @if ($item->satusehat_synced_at)
                                        <br><span class="badge badge-success" title="Tersinkronisasi SatuSehat: {{ $item->satusehat_bundle_id }}">
                                            <i class="fas fa-cloud-upload-alt"></i> SatuSehat
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap" style="gap: 2px;">
                                        <a href="{{ route('print.kemoterapi', $item->kode) }}" target="_blank"
                                            class="btn btn-xs btn-primary" title="Cetak Resep Kemoterapi PDF">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <button type="button" wire:click="openEdit({{ $item->id }})"
                                            class="btn btn-xs btn-warning" title="Edit Resep, Obat/BMHP &amp; Status">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @if (! $item->stok_dipotong_at && $item->details->isNotEmpty())
                                            <button type="button" wire:click="serahkanObat({{ $item->id }})"
                                                wire:confirm="Serahkan obat &amp; BMHP kemoterapi {{ $item->kode }}, potong stok farmasi, dan masukkan billing?"
                                                wire:loading.attr="disabled"
                                                wire:target="serahkanObat({{ $item->id }})"
                                                class="btn btn-xs btn-success" title="Serahkan Obat &amp; BMHP (Potong Stok &amp; Billing)">
                                                <i class="fas fa-hand-holding-medical"></i>
                                            </button>
                                        @endif
                                        @if (! $item->stok_dipotong_at)
                                            <button type="button" wire:click="delete({{ $item->id }})"
                                                wire:confirm="Hapus order resep kemoterapi {{ $item->kode }}?"
                                                class="btn btn-xs btn-danger" title="Hapus Order">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">
                                    Belum ada data resep kemoterapi pada rentang tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                {{ $reseps->links() }}
            </div>
        </x-adminlte-card>
    </div>

    @if ($showModal)
        <x-modal size="xl" title="{{ $editingId ? 'Edit Resep Kemoterapi' : 'Tambah Resep Kemoterapi' }}"
            icon="fas fa-syringe" theme="primary" closeAction="closeModal">
            {{-- Baris 1: Kunjungan Pasien & Identitas Pasien (col-md-6) --}}
            <div class="row">
                <div class="col-md-6 position-relative mb-2">
                    <label class="small font-weight-bold mb-1">
                        Kunjungan Pasien
                        @if ($kodekunjungan)
                            <span class="badge badge-info ml-1">{{ $kodekunjungan }}</span>
                        @endif
                    </label>
                    <div class="input-group input-group-sm">
                        <input type="text" wire:model="searchKunjungan"
                            wire:keydown.enter.prevent="cariKunjungan"
                            class="form-control form-control-sm"
                            placeholder="Cari Kode Kunjungan / No. RM / Nama Pasien...">
                        <div class="input-group-append">
                            <button type="button" wire:click="cariKunjungan" wire:loading.attr="disabled"
                                wire:target="cariKunjungan" class="btn btn-info btn-sm">
                                <span wire:loading.remove wire:target="cariKunjungan"><i class="fas fa-search"></i></span>
                                <span wire:loading wire:target="cariKunjungan"><i class="fas fa-spinner fa-spin"></i></span>
                            </button>
                        </div>
                    </div>
                    <x-search-table :isSearching="$searchingKunjungan" :data="$kunjunganResults"
                        :columns="['ID', 'Kode Kunjungan', 'No. RM', 'Nama Pasien', 'Unit', 'Tgl Masuk']"
                        clickEvent="pilihKunjungan" />
                </div>

                <div class="col-md-6 mb-2">
                    <div class="row">
                        <div class="col-md-5 position-relative">
                            <label class="small font-weight-bold mb-1">No. RM *</label>
                            <div class="input-group input-group-sm">
                                <input type="text" wire:model="norm"
                                    wire:keydown.enter.prevent="cariPasienByNorm"
                                    class="form-control form-control-sm" placeholder="No. RM / Nama">
                                <div class="input-group-append">
                                    <button type="button" wire:click="cariPasienByNorm" wire:loading.attr="disabled"
                                        wire:target="cariPasienByNorm" class="btn btn-info btn-sm">
                                        <span wire:loading.remove wire:target="cariPasienByNorm"><i class="fas fa-search"></i></span>
                                        <span wire:loading wire:target="cariPasienByNorm"><i class="fas fa-spinner fa-spin"></i></span>
                                    </button>
                                </div>
                            </div>
                            @error('norm') <span class="text-danger small">{{ $message }}</span> @enderror
                            <x-search-table :isSearching="$searchingPasien" :data="$pasienResults"
                                :columns="['No. RM', 'Nama Pasien', 'Tgl Lahir']"
                                clickEvent="pilihPasien" />
                        </div>
                        <div class="col-md-7">
                            <x-adminlte-input wire:model="nama" igroup-size="sm" name="kemo_nama" label="Nama Pasien *" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Baris 2: Kode, Waktu, DPJP & Status (col-md-6) --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-5">
                            <x-adminlte-input wire:model="kode" igroup-size="sm" name="kemo_kode" label="Kode Order" readonly />
                        </div>
                        <div class="col-md-7">
                            <x-adminlte-input wire:model="waktu" type="datetime-local" igroup-size="sm" name="kemo_waktu"
                                label="Waktu Order *" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-7">
                            <x-adminlte-select wire:model="dpjp" igroup-size="sm" name="kemo_dpjp" label="DPJP / Dokter">
                                <option value="">-- Pilih Dokter --</option>
                                @foreach ($dokters as $namaDokter)
                                    <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                                @endforeach
                            </x-adminlte-select>
                        </div>
                        <div class="col-md-5">
                            <x-adminlte-select wire:model="status" igroup-size="sm" name="kemo_status"
                                label="Status Peresepan">
                                @foreach (\App\Models\ResepKemoterapi::STATUS_LABELS as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </x-adminlte-select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Baris 3: Regimen, Siklus, BB, TB, BSA (col-md-6) --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-8">
                            <x-adminlte-input wire:model="regimen" igroup-size="sm" name="kemo_regimen"
                                label="Regimen Kemoterapi" placeholder="Contoh: FOLFOX / Paclitaxel-Carboplatin" />
                        </div>
                        <div class="col-md-4">
                            <x-adminlte-input wire:model="siklus_ke" igroup-size="sm" name="kemo_siklus"
                                label="Siklus Ke" placeholder="1 / 6" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-4">
                            <x-adminlte-input wire:model.live="berat_badan" igroup-size="sm" name="kemo_bb"
                                label="BB (kg)" placeholder="60" />
                        </div>
                        <div class="col-md-4">
                            <x-adminlte-input wire:model.live="tinggi_badan" igroup-size="sm" name="kemo_tb"
                                label="TB (cm)" placeholder="165" />
                        </div>
                        <div class="col-md-4">
                            <x-adminlte-input wire:model="bsa" igroup-size="sm" name="kemo_bsa"
                                label="BSA (m²)" placeholder="Otomatis" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Baris 4: Diagnosa ICD-10 & Diagnosa Klinis (col-md-6) --}}
            <div class="row">
                <div class="col-md-6 position-relative mb-2">
                    <label class="small font-weight-bold mb-1">Diagnosa ICD-10</label>
                    <div class="input-group input-group-sm">
                        <input type="text" wire:model="diagnosa_icd10"
                            wire:keyup.debounce.300ms="cariIcd10"
                            wire:keydown.enter.prevent="cariIcd10"
                            class="form-control form-control-sm" placeholder="Ketik min. 3 huruf/kode ICD-10...">
                        <div class="input-group-append">
                            <button type="button" wire:click="cariIcd10" wire:loading.attr="disabled"
                                wire:target="cariIcd10" class="btn btn-info btn-sm">
                                <span wire:loading.remove wire:target="cariIcd10"><i class="fas fa-search"></i></span>
                                <span wire:loading wire:target="cariIcd10"><i class="fas fa-spinner fa-spin"></i></span>
                            </button>
                        </div>
                    </div>
                    <x-search-table :isSearching="$searchingIcd10" :data="$icd10Results"
                        :columns="['Kode ICD-10', 'Nama Diagnosa']"
                        clickEvent="pilihIcd10" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-input wire:model="diagnosa" igroup-size="sm" name="kemo_diagnosa"
                        label="Diagnosa Klinis" placeholder="Diagnosa klinis" />
                </div>
            </div>

            {{-- Baris 5: Premedikasi & Protokol Obat (col-md-6) --}}
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="premedikasi" rows="3" igroup-size="sm" name="kemo_premedikasi"
                        label="Premedikasi" placeholder="Contoh: Ondansetron 8mg IV, Dexamethasone 10mg IV..." />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="protokol_obat" rows="3" igroup-size="sm" name="kemo_protokol"
                        label="Protokol Obat Kemoterapi &amp; Dosis"
                        placeholder="Daftar obat kemoterapi, dosis per m², pelarut, dan durasi infus..." />
                </div>
            </div>

            {{-- Baris 6: Instruksi & Catatan (col-md-6) --}}
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="instruksi_pemberian" rows="2" igroup-size="sm"
                        name="kemo_instruksi" label="Instruksi Pemberian &amp; Monitoring"
                        placeholder="Instruksi hidrasi, observasi reaksi alergi, tanda vital..." />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea wire:model="catatan" rows="2" igroup-size="sm" name="kemo_catatan"
                        label="Catatan Tambahan" />
                </div>
            </div>

            {{-- Daftar Cepat Obat Kemoterapi, Penunjang & BMHP (Otomatis Terhubung ke Farmasi & Billing) --}}
            <div class="border rounded p-2 mt-2 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small font-weight-bold text-primary">
                        <i class="fas fa-capsules mr-1"></i> Input Obat Kemoterapi, Penunjang &amp; BMHP (Farmasi)
                        <small class="text-muted font-weight-normal">(Isi jumlah pemakaian untuk pemotongan stok &amp; billing)</small>
                    </span>
                    @if ($isStokDipotong)
                        <span class="badge badge-success">
                            <i class="fas fa-check-circle"></i> Sudah Diserahkan &amp; Stok Terpotong
                            <span class="font-weight-normal">(Perubahan item akan menyesuaikan stok &amp; billing)</span>
                        </span>
                    @endif
                </div>
                <div class="row" style="max-height: 260px; overflow-y: auto;">
                    <div class="col-md-4">
                        <h6 class="small font-weight-bold text-primary mb-2">
                            <i class="fas fa-prescription-bottle-alt mr-1"></i> Obat Kemoterapi
                        </h6>
                        @forelse ($obatkemoterapi as $obKemo)
                            @php $qtyVal = (int) ($jumlahObat[$obKemo->id] ?? 0); @endphp
                            <div class="form-row mb-1 align-items-center" wire:key="kemo-list-{{ $obKemo->id }}">
                                <div class="col-8">
                                    <input type="text"
                                        class="form-control form-control-sm {{ $qtyVal > 0 ? 'border-primary font-weight-bold bg-light' : '' }}"
                                        value="{{ $obKemo->nama }} (Stok: {{ (int) ($obKemo->stok_aktual ?? 0) }} {{ $obKemo->satuan }})"
                                        title="{{ $obKemo->nama }} (Stok: {{ (int) ($obKemo->stok_aktual ?? 0) }} {{ $obKemo->satuan }})"
                                        readonly>
                                </div>
                                <div class="col-4">
                                    <input type="number" wire:model.live.debounce.300ms="jumlahObat.{{ $obKemo->id }}"
                                        class="form-control form-control-sm {{ $qtyVal > 0 ? 'border-primary' : '' }}"
                                        placeholder="Jml" min="0">
                                </div>
                            </div>
                        @empty
                            <div class="small text-muted">Belum ada master obat kategori <b>Obat Kemoterapi</b>.</div>
                        @endforelse
                    </div>
                    <div class="col-md-4">
                        <h6 class="small font-weight-bold text-info mb-2">
                            <i class="fas fa-first-aid mr-1"></i> Penunjang Kemoterapi
                        </h6>
                        @forelse ($penunjangkemoterapi as $obPenunjang)
                            @php $qtyPenVal = (int) ($jumlahObat[$obPenunjang->id] ?? 0); @endphp
                            <div class="form-row mb-1 align-items-center" wire:key="kemo-penunjang-{{ $obPenunjang->id }}">
                                <div class="col-8">
                                    <input type="text"
                                        class="form-control form-control-sm {{ $qtyPenVal > 0 ? 'border-info font-weight-bold bg-light' : '' }}"
                                        value="{{ $obPenunjang->nama }} (Stok: {{ (int) ($obPenunjang->stok_aktual ?? 0) }} {{ $obPenunjang->satuan }})"
                                        title="{{ $obPenunjang->nama }} (Stok: {{ (int) ($obPenunjang->stok_aktual ?? 0) }} {{ $obPenunjang->satuan }})"
                                        readonly>
                                </div>
                                <div class="col-4">
                                    <input type="number" wire:model.live.debounce.300ms="jumlahObat.{{ $obPenunjang->id }}"
                                        class="form-control form-control-sm {{ $qtyPenVal > 0 ? 'border-info' : '' }}"
                                        placeholder="Jml" min="0">
                                </div>
                            </div>
                        @empty
                            <div class="small text-muted">Belum ada master obat kategori <b>Penunjang Kemoterapi</b>.</div>
                        @endforelse
                    </div>
                    <div class="col-md-4">
                        <h6 class="small font-weight-bold text-warning mb-2">
                            <i class="fas fa-syringe mr-1"></i> BMHP / Alkes
                        </h6>
                        @forelse ($bmhpKemoterapi as $obBmhp)
                            @php $qtyBmhpVal = (int) ($jumlahObat[$obBmhp->id] ?? 0); @endphp
                            <div class="form-row mb-1 align-items-center" wire:key="kemo-bmhp-{{ $obBmhp->id }}">
                                <div class="col-8">
                                    <input type="text"
                                        class="form-control form-control-sm {{ $qtyBmhpVal > 0 ? 'border-warning font-weight-bold bg-light' : '' }}"
                                        value="{{ $obBmhp->nama }} (Stok: {{ (int) ($obBmhp->stok_aktual ?? 0) }} {{ $obBmhp->satuan }})"
                                        title="{{ $obBmhp->nama }} (Stok: {{ (int) ($obBmhp->stok_aktual ?? 0) }} {{ $obBmhp->satuan }})"
                                        readonly>
                                </div>
                                <div class="col-4">
                                    <input type="number" wire:model.live.debounce.300ms="jumlahObat.{{ $obBmhp->id }}"
                                        class="form-control form-control-sm {{ $qtyBmhpVal > 0 ? 'border-warning' : '' }}"
                                        placeholder="Jml" min="0">
                                </div>
                            </div>
                        @empty
                            <div class="small text-muted mb-2">
                                Belum ada item berkategori <b>BMHP / Alkes</b> di Master Obat.
                                Gunakan tombol di bawah untuk mencari item (Cytoset, Spuit, Masker, Alkohol Swab, dll).
                            </div>
                            <button type="button" class="btn btn-xs btn-warning" wire:click="addObatItem('BMHP')">
                                <i class="fas fa-plus mr-1"></i> Cari &amp; Tambah BMHP
                            </button>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Ringkasan Live & Obat Tambahan (Terintegrasi ke Farmasi, Stok & Billing) --}}
            @php
                $ringkasanKemo = collect();
                foreach ($obatkemoterapi as $obKemo) {
                    $q = (int) ($jumlahObat[$obKemo->id] ?? 0);
                    if ($q > 0) {
                        $ringkasanKemo->push(['nama' => $obKemo->nama, 'kategori' => 'Obat Kemoterapi', 'badge' => 'badge-primary', 'jumlah' => $q, 'satuan' => $obKemo->satuan]);
                    }
                }
                foreach ($penunjangkemoterapi as $obPenunjang) {
                    $q = (int) ($jumlahObat[$obPenunjang->id] ?? 0);
                    if ($q > 0) {
                        $ringkasanKemo->push(['nama' => $obPenunjang->nama, 'kategori' => 'Penunjang', 'badge' => 'badge-info', 'jumlah' => $q, 'satuan' => $obPenunjang->satuan]);
                    }
                }
                foreach ($bmhpKemoterapi as $obBmhp) {
                    $q = (int) ($jumlahObat[$obBmhp->id] ?? 0);
                    if ($q > 0) {
                        $ringkasanKemo->push(['nama' => $obBmhp->nama, 'kategori' => 'BMHP / Alkes', 'badge' => 'badge-warning', 'jumlah' => $q, 'satuan' => $obBmhp->satuan]);
                    }
                }
                foreach ($obatItems as $extraRow) {
                    $q = (int) ($extraRow['jumlah'] ?? 0);
                    if (! empty($extraRow['obat_id']) && $q > 0) {
                        $isBmhpExtra = stripos((string) ($extraRow['keterangan'] ?? ''), 'BMHP') !== false
                            || stripos((string) ($extraRow['keterangan'] ?? ''), 'BHP') !== false;
                        $ringkasanKemo->push([
                            'nama' => $extraRow['nama'] ?: '-',
                            'kategori' => $isBmhpExtra ? 'BMHP' : 'Tambahan',
                            'badge' => $isBmhpExtra ? 'badge-warning' : 'badge-secondary',
                            'jumlah' => $q,
                            'satuan' => '',
                        ]);
                    }
                }
            @endphp

            <div class="border rounded p-2 mt-2 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small font-weight-bold text-success">
                        <i class="fas fa-paper-plane mr-1"></i> Ringkasan Item Obat &amp; BMHP Kemoterapi
                        <span class="badge badge-success ml-1">{{ $ringkasanKemo->count() }} Item</span>
                    </span>
                    <div class="btn-group btn-group-xs">
                        <button type="button" class="btn btn-xs btn-warning" wire:click="addObatItem('BMHP')">
                            <i class="fas fa-plus mr-1"></i> Tambah BMHP
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-primary" wire:click="addObatItem">
                            <i class="fas fa-plus mr-1"></i> Tambah Obat Lainnya
                        </button>
                    </div>
                </div>

                @if ($ringkasanKemo->isNotEmpty())
                    <div class="mb-2">
                        @foreach ($ringkasanKemo as $rk)
                            <span class="badge {{ $rk['badge'] }} mr-1 mb-1 px-2 py-1" style="font-size: 11px;">
                                {{ $rk['nama'] }} × {{ $rk['jumlah'] }} {{ $rk['satuan'] }}
                            </span>
                        @endforeach
                        <div class="small text-muted mt-1">
                            <i class="fas fa-info-circle text-info"></i>
                            Item di atas otomatis masuk ke <b>Farmasi → Penerimaan Resep Obat (Tab Resep Kemoterapi)</b> untuk diproses (Terima → Serahkan → Potong Stok &amp; Billing).
                        </div>
                    </div>
                @else
                    <div class="small text-muted mb-1">
                        Belum ada item dipilih. Isi jumlah pada daftar <b>Permintaan Obat Kemoterapi / Penunjang</b> di atas atau tambahkan obat lainnya.
                    </div>
                @endif

                @if (count($obatItems) > 0)
                    <div style="overflow: visible;">
                        <table class="table table-sm table-bordered bg-white mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Cari &amp; Pilih Obat</th>
                                    <th width="85">Jumlah</th>
                                    <th width="160">Depo</th>
                                    <th>Keterangan</th>
                                    <th width="45"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($obatItems as $idx => $row)
                                    <tr wire:key="kemo-obat-{{ $idx }}">
                                        <td class="position-relative">
                                            <div class="input-group input-group-sm">
                                                <input type="text"
                                                    wire:model="obatItems.{{ $idx }}.nama"
                                                    wire:keyup.debounce.300ms="cariObat({{ $idx }})"
                                                    wire:keydown.enter.prevent="cariObat({{ $idx }}, true)"
                                                    class="form-control form-control-sm"
                                                    placeholder="Ketik min. 3 huruf nama obat...">
                                                <div class="input-group-append">
                                                    <button type="button" wire:click="cariObat({{ $idx }}, true)"
                                                        wire:loading.attr="disabled"
                                                        wire:target="cariObat({{ $idx }})"
                                                        class="btn btn-info btn-sm">
                                                        <span wire:loading.remove wire:target="cariObat({{ $idx }})">
                                                            <i class="fas fa-search"></i>
                                                        </span>
                                                        <span wire:loading wire:target="cariObat({{ $idx }})">
                                                            <i class="fas fa-spinner fa-spin"></i>
                                                        </span>
                                                    </button>
                                                </div>
                                            </div>
                                            <x-search-table
                                                :isSearching="$searchingObat[$idx] ?? false"
                                                :data="$obatResults"
                                                :columns="['ID', 'Nama Obat', 'Satuan', 'Stok', 'Harga']"
                                                clickEvent="pilihObat"
                                                :parameter="$idx" />
                                        </td>
                                        <td>
                                            <input type="number" min="1"
                                                wire:model="obatItems.{{ $idx }}.jumlah"
                                                class="form-control form-control-sm">
                                        </td>
                                        <td>
                                            <select wire:model="obatItems.{{ $idx }}.depo"
                                                class="form-control form-control-sm">
                                                <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                                                <option value="GUDANG FARMASI">GUDANG FARMASI</option>
                                                <option value="DEPO RAWAT INAP">DEPO RAWAT INAP</option>
                                                <option value="DEPO IGD">DEPO IGD</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" wire:model="obatItems.{{ $idx }}.keterangan"
                                                class="form-control form-control-sm" placeholder="Dosis / pelarut...">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-xs btn-danger"
                                                wire:click="removeObatItem({{ $idx }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <x-slot name="footerSlot">
                <button type="button" class="btn btn-sm btn-success" wire:click="save" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="save"><i class="fas fa-save mr-1"></i> Simpan</span>
                    <span wire:loading wire:target="save"><i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...</span>
                </button>
                <button type="button" class="btn btn-sm btn-secondary" wire:click="closeModal">
                    <i class="fas fa-times mr-1"></i> Tutup
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
