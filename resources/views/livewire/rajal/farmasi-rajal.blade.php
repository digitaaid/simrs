@section('plugins.Select2', true)

<div class="row">
    <x-flash-message />

    {{-- Ringkasan Status Resep (Klik untuk filter cepat) --}}
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-4 col-6" role="button" wire:click="setQuickStatus('1')"
                title="Klik untuk filter Order Resep Baru">
                <x-adminlte-small-box title="{{ $summary['belum'] }}" text="1. Order Resep Baru"
                    theme="{{ $filterStatus === '1' ? 'dark' : 'warning' }}" icon="fas fa-file-prescription" />
            </div>
            <div class="col-lg-4 col-6" role="button" wire:click="setQuickStatus('2')"
                title="Klik untuk filter Telaah & Peracikan">
                <x-adminlte-small-box title="{{ $summary['proses'] }}" text="2. Telaah & Peracikan"
                    theme="{{ $filterStatus === '2' ? 'dark' : 'primary' }}" icon="fas fa-mortar-pestle" />
            </div>
            <div class="col-lg-4 col-6" role="button" wire:click="setQuickStatus('3')"
                title="Klik untuk filter Selesai Diserahkan">
                <x-adminlte-small-box title="{{ $summary['sudah'] }}" text="3. Selesai Diserahkan"
                    theme="{{ $filterStatus === '3' ? 'dark' : 'success' }}" icon="fas fa-hand-holding-medical" />
            </div>
        </div>
    </div>

    {{-- Modal Pengambilan Resep Iterasi (Pasien Langsung ke Farmasi Tanpa Ketemu Dokter) --}}
    @if ($formIterasi)
        <x-modal size="xl" title="Ambil Resep Iterasi (Pengulangan Resep Tanpa Periksa Dokter)"
            icon="fas fa-redo-alt" theme="info" closeAction="openFormIterasi">
            <div class="row mb-2">
                <div class="col-md-7">
                    <small class="text-muted">
                        Menampilkan resep dokter yang memiliki kuota <b>Iterasi &gt; 0</b> dan masih memiliki sisa
                        pengambilan.
                        Saat diproses, sistem otomatis membuat resep turunan (<code>-IT1</code>, <code>-IT2</code>,
                        dst.) dan mengurangi sisa kuota iterasi.
                    </small>
                </div>
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-info"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" wire:model.live.debounce.350ms="searchIterasi" class="form-control"
                            placeholder="Cari No RM / Nama Pasien / No Resep Asal / Dokter...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>No Resep Asal</th>
                            <th>Tgl Resep Asal</th>
                            <th>No RM / Pasien</th>
                            <th>Dokter Penulis</th>
                            <th>Daftar Obat</th>
                            <th class="text-center">Kuota Iterasi</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarIterasi as $it)
                            @php
                                $terpakai = (int) ($it->iterasi_terpakai ?? 0);
                                $maxIter = (int) ($it->iterasi ?? 0);
                                $sisaIter = max(0, $maxIter - $terpakai);
                                $nextIter = $terpakai + 1;
                            @endphp
                            <tr wire:key="iterasi-row-{{ $it->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td><b>{{ $it->kode }}</b></td>
                                <td>{{ $it->waktu }}</td>
                                <td>
                                    <b>{{ $it->nama }}</b><br>
                                    <small class="text-muted">RM: {{ $it->norm }}</small>
                                </td>
                                <td>{{ $it->namadokter ?: '-' }}</td>
                                <td class="text-wrap" style="max-width: 280px;">
                                    @foreach ($it->resepobatdetails as $d)
                                        <span class="badge badge-light border mb-1">
                                            {{ $d->nama }} ({{ $d->jumlah }}) {{ $d->frekuensi }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info">Terpakai {{ $terpakai }} /
                                        {{ $maxIter }}</span><br>
                                    <small class="text-success font-weight-bold">Sisa: {{ $sisaIter }}x</small>
                                </td>
                                <td>
                                    <x-adminlte-button wire:click="prosesIterasi({{ $it->id }})"
                                        wire:loading.attr="disabled" wire:target="prosesIterasi({{ $it->id }})"
                                        wire:confirm="Proses pengambilan obat Iterasi ke-{{ $nextIter }} dari {{ $maxIter }} untuk pasien {{ $it->nama }}?"
                                        class="btn-xs" theme="success" icon="fas fa-redo"
                                        label="Proses Iterasi ke-{{ $nextIter }}" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">
                                    Tidak ditemukan resep dengan sisa kuota iterasi aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="openFormIterasi" class="btn-sm" label="Tutup" theme="secondary"
                    icon="fas fa-times" />
            </x-slot>
        </x-modal>
    @endif

    {{-- Modal Verifikasi, Telaah & Penyerahan Obat --}}
    <div id="editresep" class="col-md-12">
        @if ($formEdit)
            <x-modal size="xl"
                title="Verifikasi, Telaah & Penyerahan Obat - {{ $resepEdit->nama }} ({{ $resepEdit->kode }})"
                icon="fas fa-pills" theme="primary" closeAction="openForm">
                <x-flash-message />
                <div class="row">
                    <div class="col-md-4">
                        @php
                            $kunj = $resepEdit->kunjungan;
                            $asesmen = $kunj?->asesmenrajal ?? ($kunj?->asesmenkeperawatanigd ?? $kunj?->asesmenigd);
                            $tglLahirRaw = $resepEdit->tgl_lahir ?: ($kunj?->tgl_lahir ?: $kunj?->pasien?->tgl_lahir);
                            $tglLahirCarbon = null;
                            if (!empty($tglLahirRaw)) {
                                try {
                                    $tglLahirCarbon = \Carbon\Carbon::parse($tglLahirRaw);
                                } catch (\Throwable $e) {
                                    $tglLahirCarbon = null;
                                }
                            }
                            $umurLabel = '-';
                            if ($tglLahirCarbon) {
                                $diff = $tglLahirCarbon->diff(now());
                                $umurLabel =
                                    $diff->y > 0
                                        ? "{$diff->y} th {$diff->m} bln"
                                        : ($diff->m > 0
                                            ? "{$diff->m} bln {$diff->d} hr"
                                            : "{$diff->d} hr");
                            }
                            $genderRaw = strtoupper(
                                trim(
                                    (string) ($resepEdit->gender ?: ($kunj?->gender ?: $kunj?->pasien?->gender ?? '')),
                                ),
                            );
                            $genderLabel = match ($genderRaw) {
                                'L', 'LAKI-LAKI', 'MALE', 'M' => 'Laki-laki',
                                'P', 'PEREMPUAN', 'FEMALE', 'F' => 'Perempuan',
                                default => $genderRaw ?: '-',
                            };
                            $bbVal = $resepEdit->berat_badan ?: $asesmen?->berat_badan ?? null;
                            $tbVal = $resepEdit->tinggi_badan ?: $asesmen?->tinggi_badan ?? null;
                            $bsaVal = $resepEdit->bsa ?: null;
                            $dokterNama = $resepEdit->namadokter ?: $kunj?->dokters?->nama ?? '-';
                            $dokterSip = $kunj?->dokters?->sip ?? null;
                            $unitNama = $resepEdit->namaunit ?: $kunj?->units?->nama ?? '-';
                            $asalLayanan = match ((string) ($kunj?->jeniskunjungan ?? '')) {
                                '5' => 'IGD',
                                '6' => 'Rawat Inap',
                                default => 'Rawat Jalan',
                            };
                            $tglResepRaw = $resepEdit->waktu ?: $resepEdit->created_at;
                            $tglResepLabel = '-';
                            if (!empty($tglResepRaw)) {
                                try {
                                    $tglResepLabel = \Carbon\Carbon::parse($tglResepRaw)->format('d/m/Y H:i');
                                } catch (\Throwable $e) {
                                    $tglResepLabel = (string) $tglResepRaw;
                                }
                            }
                            $alergiVal = trim((string) ($asesmen?->riwayat_alergi ?? ($asesmen?->alergi ?? '')));
                            $hasAlergi =
                                $alergiVal !== '' &&
                                !in_array(
                                    strtolower($alergiVal),
                                    ['-', 'tidak ada', 'tidak', 'none', 'negatif', 'tidak ada alergi'],
                                    true,
                                );
                        @endphp
                        <div class="bg-light border rounded px-2 py-1 mb-2"
                            style="font-size: 0.8rem; line-height: 1.25;">
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-1">
                                <span class="font-weight-bold text-primary">
                                    <i class="fas fa-user-injured"></i> Identitas Pasien & Resep
                                </span>
                                <span>
                                    <span
                                        class="badge {{ ($resepEdit->jenis_resep ?? '') === 'Racikan' ? 'badge-warning' : 'badge-info' }}">
                                        {{ $resepEdit->jenis_resep ?? 'Non Racikan' }}
                                    </span>
                                    @if (($resepEdit->iterasi ?? 0) > 0)
                                        <span class="badge badge-secondary">Iter: {{ $resepEdit->iterasi }}x</span>
                                    @endif
                                </span>
                            </div>
                            <table class="table table-sm table-borderless mb-0" style="font-size: 0.78rem;">
                                <tr>
                                    <td class="text-nowrap text-muted py-0 pl-0 pr-1" style="width: 88px;">1. Pasien
                                    </td>
                                    <td class="py-0 px-1" style="width: 6px;">:</td>
                                    <td class="py-0 px-0"><b>{{ $resepEdit->norm }}</b> -
                                        <b>{{ $resepEdit->nama }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap text-muted py-0 pl-0 pr-1">2. Lahir / Umur</td>
                                    <td class="py-0 px-1">:</td>
                                    <td class="py-0 px-0">
                                        @if ($tglLahirCarbon)
                                            {{ $tglLahirCarbon->format('d/m/Y') }}
                                            <span class="badge badge-white border px-1">{{ $umurLabel }}</span>
                                        @else
                                            <span class="text-danger">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap text-muted py-0 pl-0 pr-1">3. JK / BB / TB</td>
                                    <td class="py-0 px-1">:</td>
                                    <td class="py-0 px-0">
                                        <span
                                            class="badge {{ $genderLabel === 'Perempuan' ? 'bg-maroon' : ($genderLabel === 'Laki-laki' ? 'badge-primary' : 'badge-secondary') }} px-1">{{ $genderLabel === 'Perempuan' ? 'P' : ($genderLabel === 'Laki-laki' ? 'L' : $genderLabel) }}</span>
                                        BB <b>{{ filled($bbVal) ? $bbVal . ' kg' : '-' }}</b> &bull;
                                        TB <b>{{ filled($tbVal) ? $tbVal . ' cm' : '-' }}</b>
                                        @if (filled($bsaVal))
                                            <span class="text-muted">(BSA {{ $bsaVal }})</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap text-muted py-0 pl-0 pr-1">4. Dokter</td>
                                    <td class="py-0 px-1">:</td>
                                    <td class="py-0 px-0">
                                        <b>{{ $dokterNama }}</b>
                                        @if ($dokterNama !== '-')
                                            <span class="badge badge-success px-1"
                                                title="Resep Elektronik Terverifikasi Dokter"><i
                                                    class="fas fa-check"></i> e-Resep</span>
                                        @endif
                                        @if (filled($dokterSip))
                                            <span class="text-muted">(SIP: {{ $dokterSip }})</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap text-muted py-0 pl-0 pr-1">5. Tgl Resep</td>
                                    <td class="py-0 px-1">:</td>
                                    <td class="py-0 px-0"><b>{{ $tglResepLabel }}</b></td>
                                </tr>
                                <tr>
                                    <td class="text-nowrap text-muted py-0 pl-0 pr-1">6. Asal Klinik</td>
                                    <td class="py-0 px-1">:</td>
                                    <td class="py-0 px-0">
                                        <b>{{ $unitNama }}</b>
                                        <span class="badge badge-white border px-1">{{ $asalLayanan }}</span>
                                    </td>
                                </tr>
                                @if ($hasAlergi)
                                    <tr>
                                        <td class="text-nowrap text-danger font-weight-bold py-0 pl-0 pr-1">Alergi</td>
                                        <td class="py-0 px-1">:</td>
                                        <td class="py-0 px-0"><span class="badge badge-danger px-1"><i
                                                    class="fas fa-exclamation-triangle"></i>
                                                {{ $alergiVal }}</span></td>
                                    </tr>
                                @endif
                                @if ($resepEdit->catatan_resep)
                                    <tr>
                                        <td class="text-nowrap text-muted py-0 pl-0 pr-1">Catatan</td>
                                        <td class="py-0 px-1">:</td>
                                        <td class="py-0 px-0 text-danger font-weight-bold">
                                            {{ $resepEdit->catatan_resep }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h6 class="font-weight-bold text-primary"><i class="fas fa-user-md"></i> Apoteker Pemeriksa &
                            Penyerahan (PIO)</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <x-adminlte-select wire:model="apoteker_id" name="apoteker_id"
                                    label="Apoteker (SatuSehat)" igroup-size="sm">
                                    <option value="">-- Pilih Apoteker --</option>
                                    @foreach ($apotekers as $apt)
                                        <option value="{{ $apt->id }}">
                                            {{ $apt->nama }}
                                            {{ $apt->idpractitioner ? '(IHS: ' . $apt->idpractitioner . ')' : '' }}
                                        </option>
                                    @endforeach
                                </x-adminlte-select>
                            </div>
                            <div class="col-md-4">
                                <x-adminlte-input wire:model="penerima_obat" name="penerima_obat"
                                    label="Nama Penerima Obat" igroup-size="sm" placeholder="Pasien / Keluarga" />
                            </div>
                            <div class="col-md-4">
                                <x-adminlte-input wire:model="catatan_pio" name="catatan_pio"
                                    label="Edukasi / Informasi Obat (PIO)" igroup-size="sm"
                                    placeholder="Aturan minum, efek samping, penyimpanan" />
                            </div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between mt-1"
                            style="gap: 6px;">
                            <x-adminlte-button wire:click="openRiwayatResep" wire:loading.attr="disabled"
                                wire:target="openRiwayatResep" class="btn-sm" theme="info" icon="fas fa-history"
                                label="Riwayat Resep Dokter & Farmasi Terdahulu" />
                            <small class="text-muted">
                                Lihat daftar resep dokter &amp; obat yang pernah diserahkan farmasi pada kunjungan
                                sebelumnya.
                            </small>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <hr class="my-2">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                            <h6 class="font-weight-bold text-primary mb-0">
                                <i class="fas fa-file-prescription"></i> 1. Resep Elektronik Dokter
                            </h6>
                            <div>
                                <x-adminlte-button wire:click="salinDokterKeDispensing"
                                    wire:confirm="Salin seluruh obat dari Resep Elektronik Dokter ke daftar Dispensing Farmasi?"
                                    class="btn-xs" theme="info" icon="fas fa-copy" label="Salin ke Dispensing"
                                    title="Salin daftar obat resep dokter ke form dispensing di bawah" />
                            </div>
                        </div>
                        <small class="text-muted d-block mb-1">
                            Bagian farmasi dapat mengedit atau melengkapi obat pada resep elektronik dokter. Perubahan
                            akan ikut tersimpan saat menekan tombol <b>Simpan Verifikasi &amp; Telaah</b>.
                        </small>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover mb-2">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 36px;">
                                            <x-adminlte-button theme="success" icon="fas fa-plus" class="btn-xs"
                                                title="Tambah obat resep dokter" wire:click="tambahDokter" />
                                        </th>
                                        <th>Nama Obat</th>
                                        <th>Dosis / Frekuensi</th>
                                        <th>Cara Pakai</th>
                                        <th style="width: 85px;">Jumlah</th>
                                        <th>Racikan</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($resepObatDokter as $idxDokter => $obatDokter)
                                        <tr wire:key="dokter-row-{{ $idxDokter }}">
                                            <td>
                                                <x-adminlte-button theme="danger" icon="fas fa-times" class="btn-xs"
                                                    title="Hapus baris"
                                                    wire:click="hapusDokter({{ $idxDokter }})" />
                                            </td>
                                            <td>
                                                <x-adminlte-input name="nama_dokter_{{ $idxDokter }}"
                                                    wire:model="resepObatDokter.{{ $idxDokter }}.nama"
                                                    igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                                    placeholder="Cari Nama Obat"
                                                    wire:keyup.debounce.300ms="cariObatDokter({{ $idxDokter }})"
                                                    wire:click="cariObatDokter({{ $idxDokter }})" />
                                                @if (!empty($searchingObatDokter[$idxDokter]) && !empty($obatsDokter))
                                                    <x-search-table :isSearching="$searchingObatDokter[$idxDokter]" :data="$obatsDokter"
                                                        :columns="[
                                                            'ID',
                                                            'Nama Obat',
                                                            'Satuan',
                                                            'Stok',
                                                            'Kode KFA',
                                                            'Harga',
                                                        ]" clickEvent="pilihObatDokter" />
                                                @endif
                                                @error('resepObatDokter.' . $idxDokter . '.nama')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </td>
                                            <td>
                                                <x-adminlte-input name="frekuensi_dokter_{{ $idxDokter }}"
                                                    wire:model="resepObatDokter.{{ $idxDokter }}.frekuensi"
                                                    igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                                    placeholder="Dosis"
                                                    wire:keyup.debounce.300ms="cariFrekuensiDokter({{ $idxDokter }})"
                                                    wire:click="cariFrekuensiDokter({{ $idxDokter }})" />
                                                @if (!empty($searchingFrekuensiDokter[$idxDokter]) && !empty($frekuensisDokter))
                                                    <x-search-table :isSearching="$searchingFrekuensiDokter[$idxDokter]" :data="$frekuensisDokter"
                                                        :columns="['Dosis']" clickEvent="pilihFrekuensiDokter" />
                                                @endif
                                            </td>
                                            <td>
                                                <x-adminlte-input name="waktu_dokter_{{ $idxDokter }}"
                                                    wire:model="resepObatDokter.{{ $idxDokter }}.waktu"
                                                    igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                                    placeholder="Cara Pakai"
                                                    wire:keyup.debounce.300ms="cariWaktuDokter({{ $idxDokter }})"
                                                    wire:click="cariWaktuDokter({{ $idxDokter }})" />
                                                @if (!empty($searchingWaktuDokter[$idxDokter]) && !empty($waktusDokter))
                                                    <x-search-table :isSearching="$searchingWaktuDokter[$idxDokter]" :data="$waktusDokter"
                                                        :columns="['Cara Pakai']" clickEvent="pilihWaktuDokter" />
                                                @endif
                                            </td>
                                            <td>
                                                <x-adminlte-input name="jumlah_dokter_{{ $idxDokter }}"
                                                    wire:model="resepObatDokter.{{ $idxDokter }}.jumlah"
                                                    igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                                    type="number" min="1" placeholder="Qty" />
                                                @error('resepObatDokter.' . $idxDokter . '.jumlah')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <input type="checkbox"
                                                        wire:model.live="resepObatDokter.{{ $idxDokter }}.is_racikan"
                                                        title="Tandai sebagai racikan">
                                                    @if (!empty($obatDokter['is_racikan']))
                                                        <span class="badge badge-warning ml-1">Racik</span>
                                                    @else
                                                        <span class="badge badge-light ml-1">Non</span>
                                                    @endif
                                                </div>
                                                @if (!empty($obatDokter['is_racikan']))
                                                    <div class="mt-1 d-flex flex-wrap" style="gap: 2px;">
                                                        <input type="text"
                                                            wire:model="resepObatDokter.{{ $idxDokter }}.kelompok_racikan"
                                                            class="form-control form-control-sm"
                                                            style="width: 42px; height: 22px; font-size: .7rem; padding: 1px 4px;"
                                                            placeholder="R1">
                                                        <input type="text"
                                                            wire:model="resepObatDokter.{{ $idxDokter }}.nama_racikan"
                                                            class="form-control form-control-sm"
                                                            style="width: 85px; height: 22px; font-size: .7rem; padding: 1px 4px;"
                                                            placeholder="Nama racik">
                                                        <input type="text"
                                                            wire:model="resepObatDokter.{{ $idxDokter }}.bentuk_racikan"
                                                            class="form-control form-control-sm"
                                                            style="width: 60px; height: 22px; font-size: .7rem; padding: 1px 4px;"
                                                            placeholder="Puyer">
                                                        <input type="number" min="1"
                                                            wire:model="resepObatDokter.{{ $idxDokter }}.jumlah_racikan"
                                                            class="form-control form-control-sm"
                                                            style="width: 48px; height: 22px; font-size: .7rem; padding: 1px 4px;"
                                                            placeholder="Bks">
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <x-adminlte-input name="keterangan_dokter_{{ $idxDokter }}"
                                                    wire:model="resepObatDokter.{{ $idxDokter }}.keterangan"
                                                    igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                                    placeholder="Keterangan" />
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-2">
                                                Belum ada item resep dokter. Klik tombol <b>+</b> untuk melengkapi resep
                                                elektronik dokter.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mb-2">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Catatan Resep Dokter</span>
                                </div>
                                <input type="text" wire:model="catatan_resep_dokter"
                                    class="form-control form-control-sm"
                                    placeholder="Catatan tambahan resep elektronik dokter...">
                            </div>
                        </div>

                        <h6 class="font-weight-bold text-primary mt-3"><i class="fas fa-pills"></i> 2. Dispensing /
                            Penyerahan Obat Farmasi (Otomatis Cek Stok & Batch FEFO)</h6>
                        <small class="text-muted d-block mb-1">
                            Jika obat kosong atau harus dibeli sendiri oleh pasien di apotek luar, ubah <b>Status
                                Serah</b>
                            menjadi <b>Tebus Luar (ne det)</b> atau <b>Sebagian (det X)</b> — stok &amp; tagihan
                            otomatis menyesuaikan dan bisa cetak <b>Copy Resep</b>.
                        </small>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th>
                                            <x-adminlte-button theme="success" icon="fas fa-plus" class="btn-xs"
                                                title="Tambah obat" wire:click="tambah" />
                                        </th>
                                        <th>Nama Obat</th>
                                        <th style="min-width: 145px;">Status Serah</th>
                                        <th>Dosis</th>
                                        <th>Cara Pakai</th>
                                        <th>Harga Satuan</th>
                                        <th style="width: 90px;">Jumlah</th>
                                        <th class="text-right">Subtotal</th>
                                        <th>Racikan</th>
                                        <th>Keterangan / Alasan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $grandTotalModal = 0; @endphp
                                    @foreach ($resepObat as $index => $obatfarmasi)
                                        @php
                                            $stRow =
                                                $obatfarmasi['status_serah'] ??
                                                \App\Models\ResepFarmasiDetail::STATUS_DIBERIKAN;
                                            $isTebusLuarRow =
                                                $stRow === \App\Models\ResepFarmasiDetail::STATUS_TEBUS_LUAR;
                                            $isSebagianRow = $stRow === \App\Models\ResepFarmasiDetail::STATUS_SEBAGIAN;
                                            $qtyRow = $isTebusLuarRow ? 0 : (int) ($obatfarmasi['jumlah'] ?: 0);
                                            $rowSub = $isTebusLuarRow
                                                ? 0
                                                : (float) ($obatfarmasi['harga'] ?: 0) * $qtyRow;
                                            $grandTotalModal += $rowSub;
                                        @endphp
                                        <tr wire:key="dispense-row-{{ $index }}"
                                            class="{{ $isTebusLuarRow ? 'table-danger' : ($isSebagianRow ? 'table-warning' : '') }}">
                                            <td>
                                                <x-adminlte-button theme="danger" icon="fas fa-times" class="btn-xs"
                                                    title="Hapus obat" wire:click="hapus({{ $index }})" />
                                            </td>
                                            <td>
                                                <x-adminlte-input name="nama"
                                                    wire:model="resepObat.{{ $index }}.nama"
                                                    igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                                    placeholder="Cari Nama Obat"
                                                    wire:keyup.debounce.300ms="cariObat({{ $index }})"
                                                    wire:click="cariObat({{ $index }})" />
                                                @if (!empty($searchingObat[$index]) && !empty($obats))
                                                    <x-search-table :isSearching="$searchingObat[$index]" :data="$obats"
                                                        :columns="[
                                                            'ID',
                                                            'Nama Obat',
                                                            'Satuan',
                                                            'Stok',
                                                            'Kode KFA',
                                                            'Harga',
                                                        ]" clickEvent="pilihObat" />
                                                @endif
                                                @error('resepObat.' . $index . '.nama')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </td>
                                            <td>
                                                <select wire:model.live="resepObat.{{ $index }}.status_serah"
                                                    class="form-control form-control-sm"
                                                    style="height: calc(1.5em + .4rem + 2px); padding: .15rem .35rem; font-size: .78rem;">
                                                    @foreach (\App\Models\ResepFarmasiDetail::statusSerahOptions() as $optVal => $optLabel)
                                                        <option value="{{ $optVal }}">{{ $optLabel }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if ($isTebusLuarRow || $isSebagianRow)
                                                    <small class="d-block text-muted mt-1"
                                                        style="font-size: 0.72rem;">
                                                        Diminta:
                                                        <b>{{ (int) ($obatfarmasi['jumlah_diminta'] ?: $obatfarmasi['jumlah'] ?: 0) }}</b>
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                <x-adminlte-input name="frekuensi"
                                                    wire:model="resepObat.{{ $index }}.frekuensi"
                                                    igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                                    placeholder="Masukan Dosis"
                                                    wire:keyup.debounce.300ms="cariFrekuensi({{ $index }})"
                                                    wire:click="cariFrekuensi({{ $index }})" />
                                                @if (!empty($searchingFrekuensi[$index]) && !empty($frekuensis))
                                                    <x-search-table :isSearching="$searchingFrekuensi[$index]" :data="$frekuensis"
                                                        :columns="['Dosis']" clickEvent="pilihFrekuensi" />
                                                @endif
                                            </td>
                                            <td>
                                                <x-adminlte-input name="waktu"
                                                    wire:model="resepObat.{{ $index }}.waktu"
                                                    igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                                    placeholder="Masukan Cara Pakai"
                                                    wire:keyup.debounce.300ms="cariWaktu({{ $index }})"
                                                    wire:click="cariWaktu({{ $index }})" />
                                                @if (!empty($searchingWaktu[$index]) && !empty($waktus))
                                                    <x-search-table :isSearching="$searchingWaktu[$index]" :data="$waktus"
                                                        :columns="['Cara Pakai']" clickEvent="pilihWaktu" />
                                                @endif
                                            </td>
                                            <td>
                                                <x-adminlte-input
                                                    wire:model.live.debounce.300ms="resepObat.{{ $index }}.harga"
                                                    name="harga" igroup-class="input-group-xs"
                                                    fgroup-class="form-group-xs mb-0" placeholder="Harga" />
                                                @error('resepObat.' . $index . '.harga')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </td>
                                            <td>
                                                @if ($isTebusLuarRow)
                                                    <input type="number"
                                                        class="form-control form-control-sm text-center bg-light"
                                                        value="0" readonly
                                                        title="Tebus Luar (ne det): tidak memotong stok">
                                                @else
                                                    <x-adminlte-input
                                                        wire:model.live.debounce.300ms="resepObat.{{ $index }}.jumlah"
                                                        name="jumlah" igroup-class="input-group-xs"
                                                        fgroup-class="form-group-xs mb-0" type="number"
                                                        min="1" placeholder="Qty" />
                                                @endif
                                                @error('resepObat.' . $index . '.jumlah')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </td>
                                            <td class="text-right text-nowrap align-middle">
                                                @if ($isTebusLuarRow)
                                                    <span class="badge badge-danger">Rp 0 (Beli Luar)</span>
                                                @else
                                                    <b>{{ money($rowSub, 'IDR') }}</b>
                                                @endif
                                            </td>
                                            <td class="text-center align-middle">
                                                <input type="checkbox"
                                                    wire:model.live="resepObat.{{ $index }}.is_racikan">
                                            </td>
                                            <td>
                                                <x-adminlte-input
                                                    wire:model="resepObat.{{ $index }}.keterangan"
                                                    name="keterangan" igroup-class="input-group-xs"
                                                    fgroup-class="form-group-xs mb-0" placeholder="Keterangan" />
                                                @if ($isTebusLuarRow || $isSebagianRow || $stRow === \App\Models\ResepFarmasiDetail::STATUS_SUBSTITUSI)
                                                    <input type="text"
                                                        wire:model="resepObat.{{ $index }}.alasan_tidak_diberikan"
                                                        class="form-control form-control-sm mt-1"
                                                        style="height: calc(1.4em + .3rem + 2px); font-size: .75rem;"
                                                        placeholder="{{ $isTebusLuarRow ? 'Alasan: stok kosong / non-formularium...' : ($isSebagianRow ? 'Alasan stok terbatas...' : 'Catatan substitusi / acc dokter...') }}">
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-light">
                                        <th colspan="7" class="text-right">Total Estimasi Obat Diserahkan:</th>
                                        <th class="text-right text-primary">{{ money($grandTotalModal, 'IDR') }}</th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <h6 class="font-weight-bold text-primary mt-3">
                            <i class="fas fa-clipboard-check"></i> 3. Pengkajian / Telaah Resep Farmasi
                            (QuestionnaireResponse SatuSehat)
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="border rounded p-2 bg-light">
                                    <strong class="d-block mb-1 text-dark">A. Telaah Administrasi</strong>
                                    @foreach ($telaahSchema['administrasi'] as $key => $label)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input"
                                                id="telaah_adm_{{ $key }}"
                                                wire:model="pengkajian.administrasi.{{ $key }}">
                                            <label class="custom-control-label"
                                                for="telaah_adm_{{ $key }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-2 bg-light">
                                    <strong class="d-block mb-1 text-dark">B. Telaah Farmasetik</strong>
                                    @foreach ($telaahSchema['farmasetik'] as $key => $label)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input"
                                                id="telaah_far_{{ $key }}"
                                                wire:model="pengkajian.farmasetik.{{ $key }}">
                                            <label class="custom-control-label"
                                                for="telaah_far_{{ $key }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-2 bg-light">
                                    <strong class="d-block mb-1 text-dark">C. Telaah Klinis</strong>
                                    @foreach ($telaahSchema['klinis'] as $key => $label)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input"
                                                id="telaah_kli_{{ $key }}"
                                                wire:model="pengkajian.klinis.{{ $key }}">
                                            <label class="custom-control-label"
                                                for="telaah_kli_{{ $key }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @php
                        $kunjunganLayanan =
                            $kunj ??
                            ($resepEdit->kodebooking
                                ? \App\Models\Kunjungan::where('kode', $resepEdit->kodebooking)->first()
                                : null);
                    @endphp
                    @if ($kunjunganLayanan)
                        <div class="col-12 mt-3">
                            <h6 class="font-weight-bold text-primary">
                                <i class="fas fa-hand-holding-medical"></i> 4. Layanan &amp; Tindakan (Embalase Resep / Jasa Farmasi)
                            </h6>
                            @livewire('perawat.modal-layanan-tindakan', ['kunjungan' => $kunjunganLayanan, 'embedded' => true, 'lazy' => true], key('farmasi-layanan-' . $kunjunganLayanan->id . '-' . $resepEdit->id))
                        </div>
                    @endif
                </div>
                <x-slot name="footerSlot">
                    <div class="custom-control custom-checkbox mr-auto text-left">
                        <input type="checkbox" class="custom-control-input" id="skipPotongStokCheck"
                            wire:model="skipPotongStok">
                        <label class="custom-control-label small text-muted" for="skipPotongStokCheck">
                            Mode koreksi resep / arsip (simpan telaah &amp; data tanpa potong stok)
                        </label>
                    </div>
                    @if ($resepEdit)
                        <a href="{{ route('print.copy_resep', $resepEdit->kode) }}" target="_blank"
                            class="btn btn-sm btn-outline-danger mr-1"
                            title="Cetak Salinan Resep (Copy Resep / Apograph) untuk obat tebus luar atau sebagian">
                            <i class="fas fa-copy"></i> Copy Resep
                        </a>
                    @endif
                    <x-adminlte-button
                        wire:confirm='Apakah anda yakin akan menyimpan verifikasi & telaah resep obat ini ?'
                        wire:click='simpan' wire:loading.attr="disabled" wire:target="simpan" class="btn-sm"
                        label="Simpan Verifikasi & Telaah" theme="success" icon="fas fa-save" />
                    <x-adminlte-button wire:click='openForm' class="btn-sm" label="Tutup" theme="secondary"
                        icon="fas fa-times" />
                </x-slot>
            </x-modal>
        @endif
    </div>

    {{-- Modal Peringatan Mapping Kode KFA Obat --}}
    @if ($formKfaWarning)
        <div style="position: relative; z-index: 1060;">
            <x-modal size="xl" title="Peringatan: Item Obat Belum Dimapping Kode KFA"
                icon="fas fa-exclamation-triangle" theme="warning" closeAction="tutupModalKfaWarning">
                <div class="alert alert-warning py-2 px-3 mb-3 small">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Terdapat <strong>{{ count($unmappedKfaItems) }}</strong> item obat pada resep ini yang belum memiliki
                    <strong>Kode KFA</strong> di Master Obat. Ketik minimal 3 huruf pada kolom <strong>Nama KFA</strong> di
                    bawah masing-masing obat untuk mencari dan memilih dari tabel hasil KFA (API Terminologi) secara langsung, atau
                    ketik / tempel (<em>copas</em>) <strong>Kode KFA</strong> secara langsung pada kolom Kode KFA.
                </div>

                @foreach ($unmappedKfaItems as $idx => $item)
                    @php
                        $hasKode = trim((string) ($item['kode_kfa'] ?? '')) !== '';
                        $searchResults = $item['search_results'] ?? [];
                        $searchError = $item['search_error'] ?? null;
                    @endphp
                    <div wire:key="unmapped-kfa-card-{{ $idx }}"
                        class="card card-outline {{ $hasKode ? 'card-success' : 'card-warning' }} mb-3 shadow-none">
                        <div class="card-header py-2 d-flex justify-content-between align-items-center bg-light">
                            <div>
                                <span class="badge badge-dark mr-1">#{{ $idx + 1 }}</span>
                                <strong class="text-sm">{{ $item['nama_obat'] }}</strong>
                                @if (!empty($item['satuan']))
                                    <span class="text-muted small ml-1">({{ $item['satuan'] }})</span>
                                @endif
                            </div>
                            <div>
                                @if (empty($item['obat_id']))
                                    <span class="badge badge-secondary mr-1">Non-Master Obat</span>
                                @endif
                                @if ($hasKode)
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle mr-1"></i> KFA Terpilih: {{ $item['kode_kfa'] }}
                                    </span>
                                @else
                                    <span class="badge badge-warning">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Belum Ada KFA
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body p-2">
                            {{-- Input Kode & Nama KFA (Pencarian API Terminologi pada Nama KFA) --}}
                            <div class="row">
                                <div class="col-md-4 mb-1 mb-md-0">
                                    <label class="small font-weight-bold mb-1">
                                        Kode KFA <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <input type="text"
                                            class="form-control form-control-sm @error('unmappedKfaItems.' . $idx . '.kode_kfa') is-invalid @enderror"
                                            wire:model.live.debounce.300ms="unmappedKfaItems.{{ $idx }}.kode_kfa"
                                            placeholder="Ketik / tempel Kode KFA, cth: 93012760">
                                        @if ($hasKode)
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-outline-danger btn-sm"
                                                    wire:click="hapusKfaModalItem({{ $idx }})"
                                                    title="Kosongkan Kode KFA">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        @endif
                                        @error('unmappedKfaItems.' . $idx . '.kode_kfa')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="small font-weight-bold mb-1">
                                        <i class="fas fa-search text-info mr-1"></i> Nama KFA
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control form-control-sm"
                                            wire:model.live.debounce.500ms="unmappedKfaItems.{{ $idx }}.nama_kfa"
                                            wire:keydown.enter.prevent="cariKfaItem({{ $idx }})"
                                            placeholder="Ketik min. 3 huruf Nama KFA untuk mencari produk KFA...">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-primary btn-sm"
                                                wire:click="cariKfaItem({{ $idx }})"
                                                wire:loading.attr="disabled"
                                                wire:target="cariKfaItem({{ $idx }}),unmappedKfaItems.{{ $idx }}.nama_kfa">
                                                <span wire:loading.remove
                                                    wire:target="cariKfaItem({{ $idx }}),unmappedKfaItems.{{ $idx }}.nama_kfa">
                                                    <i class="fas fa-search"></i> Cari
                                                </span>
                                                <span wire:loading
                                                    wire:target="cariKfaItem({{ $idx }}),unmappedKfaItems.{{ $idx }}.nama_kfa">
                                                    <span class="spinner-border spinner-border-sm" role="status"></span> Mencari...
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if ($searchError)
                                <div class="alert alert-warning py-1 px-2 mt-2 mb-0 small">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> {{ $searchError }}
                                </div>
                            @endif

                            @if (!empty($searchResults))
                                <div class="table-responsive mt-2 border rounded" style="max-height: 190px; overflow-y: auto;">
                                    <table class="table table-xs table-sm table-hover mb-0 small">
                                        <thead class="thead-light">
                                            <tr>
                                                <th style="width: 120px;">Kode KFA</th>
                                                <th>Display Name / Bahan Aktif</th>
                                                <th style="width: 90px;">Score</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($searchResults as $row)
                                                @php
                                                    $obatCode = (string) ($row['code'] ?? '');
                                                    $obatName = (string) ($row['term'] ?? '');
                                                    $obatSub = (string) ($row['term_id'] ?? '');
                                                    $dfCode = (string) ($row['dosage_form_code'] ?? '');
                                                    $dfName = (string) ($row['dosage_form_name'] ?? '');
                                                @endphp
                                                <tr @if ($obatCode !== '') style="cursor: pointer;" wire:click="pilihKfaModal({{ $idx }}, {{ \Illuminate\Support\Js::from($obatCode) }}, {{ \Illuminate\Support\Js::from($obatName) }}, {{ \Illuminate\Support\Js::from($dfCode) }}, {{ \Illuminate\Support\Js::from($dfName) }})" @endif>
                                                    <td><code>{{ $obatCode ?: '-' }}</code></td>
                                                    <td>
                                                        <strong>{{ $obatName ?: '-' }}</strong>
                                                        @if ($obatSub !== '')
                                                            <br><span class="text-muted">{{ $obatSub }}</span>
                                                        @endif
                                                    </td>
                                                    <td><span class="badge badge-info">{{ $row['tag'] ?? 'KFA' }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <small class="form-text text-muted">
                                    Klik salah satu baris hasil pada tabel di atas untuk mengisi Kode &amp; Nama KFA otomatis.
                                </small>
                            @endif
                        </div>
                    </div>
                @endforeach

                <x-slot name="footerSlot">
                    <button type="button" class="btn btn-success btn-sm"
                        wire:click="simpanMappingKfaDanLanjutkan"
                        wire:loading.attr="disabled"
                        wire:target="simpanMappingKfaDanLanjutkan">
                        <span wire:loading.remove wire:target="simpanMappingKfaDanLanjutkan">
                            <i class="fas fa-save mr-1"></i> Simpan Kode KFA &amp; Lanjutkan Simpan Resep
                        </span>
                        <span wire:loading wire:target="simpanMappingKfaDanLanjutkan">
                            <span class="spinner-border spinner-border-sm mr-1" role="status"></span> Menyimpan...
                        </span>
                    </button>
                    <x-adminlte-button wire:click="tutupModalKfaWarning" class="btn-sm" label="Batal"
                        theme="secondary" icon="fas fa-times" />
                </x-slot>
            </x-modal>
        </div>
    @endif

    {{-- Modal Riwayat Resep Dokter & Farmasi Terdahulu --}}
    @if ($formRiwayatResep && $resepEdit)
        <x-modal size="xl"
            title="Riwayat Resep Dokter & Farmasi Terdahulu - {{ $resepEdit->nama }} (RM: {{ $resepEdit->norm }})"
            icon="fas fa-history" theme="info" closeAction="closeRiwayatResep">
            <div class="row mb-2 align-items-center">
                <div class="col-md-7 mb-1 mb-md-0">
                    <small class="text-muted">
                        Menampilkan maksimal 25 riwayat resep terdahulu pasien <b>{{ $resepEdit->nama }}</b>
                        (No. RM: <b>{{ $resepEdit->norm }}</b>) di luar resep saat ini
                        (<code>{{ $resepEdit->kode }}</code>).
                    </small>
                </div>
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-info"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" wire:model.live.debounce.350ms="searchRiwayatResep"
                            class="form-control" placeholder="Cari nama obat / kode resep / dokter / poli...">
                    </div>
                </div>
            </div>

            <div style="max-height: 68vh; overflow-y: auto;">
                @forelse ($riwayatResepPasien as $hist)
                    @php
                        $histWaktu = '-';
                        if (!empty($hist->waktu)) {
                            try {
                                $histWaktu = \Carbon\Carbon::parse($hist->waktu)->format('d/m/Y H:i');
                            } catch (\Throwable $e) {
                                $histWaktu = (string) $hist->waktu;
                            }
                        }
                        $histAsal = match ((string) ($hist->kunjungan?->jeniskunjungan ?? '')) {
                            '5' => 'IGD',
                            '6' => 'Rawat Inap',
                            default => 'Rawat Jalan',
                        };
                        $histUnit = $hist->namaunit ?: $hist->kunjungan?->units?->nama ?? '-';
                        $histDokter = $hist->namadokter ?: '-';
                        $histStatusLabel = match ((string) $hist->status) {
                            '1' => ['Order Baru', 'badge-warning'],
                            '2' => ['Peracikan', 'badge-primary'],
                            '3' => ['Selesai', 'badge-success'],
                            default => ['Status ' . $hist->status, 'badge-secondary'],
                        };
                        $histFarmasi = $hist->resepfarmasi;
                    @endphp
                    <div class="card card-outline card-info mb-2" wire:key="riwayat-resep-{{ $hist->id }}">
                        <div class="card-header py-1 px-2 bg-light d-flex flex-wrap justify-content-between align-items-center"
                            style="gap: 6px;">
                            <div>
                                <strong class="text-primary">{{ $hist->kode }}</strong>
                                <span class="text-muted mx-1">&bull;</span>
                                <i class="far fa-calendar-alt text-muted"></i> <b>{{ $histWaktu }}</b>
                                <span class="text-muted mx-1">&bull;</span>
                                <span>{{ $histUnit }}</span>
                                <span class="badge badge-light border">{{ $histAsal }}</span>
                                @if ($hist->kunjungan?->jaminans?->nama)
                                    <span class="badge badge-secondary">{{ $hist->kunjungan->jaminans->nama }}</span>
                                @endif
                            </div>
                            <div>
                                <span
                                    class="badge {{ ($hist->jenis_resep ?? '') === 'Racikan' ? 'badge-warning' : 'badge-info' }}">
                                    {{ $hist->jenis_resep ?? 'Non Racikan' }}
                                </span>
                                @if ((int) ($hist->iterasi ?? 0) > 0)
                                    <span class="badge badge-secondary">Iterasi
                                        {{ $hist->iterasi_ke ? 'ke-' . $hist->iterasi_ke . '/' : '' }}{{ $hist->iterasi }}x</span>
                                @endif
                                <span class="badge {{ $histStatusLabel[1] }}">{{ $histStatusLabel[0] }}</span>
                            </div>
                        </div>
                        <div class="card-body p-2">
                            <div class="row">
                                {{-- Kolom Kiri: Resep Elektronik Dokter --}}
                                <div class="col-md-6 mb-2 mb-md-0">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong class="text-primary" style="font-size: 0.85rem;">
                                            <i class="fas fa-file-prescription"></i> Resep Dokter
                                        </strong>
                                        <small class="text-muted">Dokter: <b>{{ $histDokter }}</b></small>
                                    </div>
                                    @if ($hist->catatan_resep)
                                        <div class="small text-danger mb-1">
                                            <i class="fas fa-sticky-note"></i> Catatan: {{ $hist->catatan_resep }}
                                        </div>
                                    @endif
                                    <div class="table-responsive">
                                        <table class="table table-xs table-sm table-bordered mb-0"
                                            style="font-size: 0.78rem;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Nama Obat</th>
                                                    <th>Dosis &amp; Cara Pakai</th>
                                                    <th class="text-center">Jml</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($hist->resepobatdetails as $d)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>
                                                            <b>{{ $d->nama }}</b>
                                                            @if (!empty($d->is_racikan))
                                                                <br><span
                                                                    class="badge badge-warning">{{ $d->kelompok_racikan ?: 'R1' }}
                                                                    - {{ $d->nama_racikan ?: 'Racikan' }}
                                                                    ({{ $d->bentuk_racikan }}/{{ $d->jumlah_racikan }})</span>
                                                            @endif
                                                            @if ($d->keterangan)
                                                                <br><small
                                                                    class="text-muted">{{ $d->keterangan }}</small>
                                                            @endif
                                                        </td>
                                                        <td>{{ $d->frekuensi ?: '-' }}
                                                            {{ $d->waktu ? '/ ' . $d->waktu : '' }}</td>
                                                        <td class="text-center">{{ $d->jumlah }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center text-muted">Tidak ada
                                                            detail resep dokter.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- Kolom Kanan: Penyerahan Obat Farmasi --}}
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong class="text-success" style="font-size: 0.85rem;">
                                            <i class="fas fa-pills"></i> Penyerahan Farmasi
                                        </strong>
                                        <small class="text-muted">
                                            Apoteker: <b>{{ $histFarmasi?->nama_apoteker ?: '-' }}</b>
                                            @if ($histFarmasi?->waktu_serah)
                                                ({{ $histFarmasi->waktu_serah->format('d/m/Y H:i') }})
                                            @endif
                                        </small>
                                    </div>
                                    @if ($histFarmasi?->penerima_obat || $histFarmasi?->catatan_pio)
                                        <div class="small text-muted mb-1">
                                            @if ($histFarmasi?->penerima_obat)
                                                Penerima: <b>{{ $histFarmasi->penerima_obat }}</b>
                                            @endif
                                            @if ($histFarmasi?->catatan_pio)
                                                @if ($histFarmasi?->penerima_obat)
                                                    &bull;
                                                @endif
                                                PIO: <span class="text-dark">{{ $histFarmasi->catatan_pio }}</span>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="table-responsive">
                                        <table class="table table-xs table-sm table-bordered mb-0"
                                            style="font-size: 0.78rem;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Nama Obat</th>
                                                    <th>Status</th>
                                                    <th>Dosis &amp; Cara Pakai</th>
                                                    <th class="text-center">Jml</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($hist->resepfarmasidetails as $fd)
                                                    @php
                                                        $stSerah =
                                                            $fd->status_serah ?:
                                                            \App\Models\ResepFarmasiDetail::STATUS_DIBERIKAN;
                                                        $stBadge = match ($stSerah) {
                                                            \App\Models\ResepFarmasiDetail::STATUS_TEBUS_LUAR => [
                                                                'Tebus Luar',
                                                                'badge-danger',
                                                            ],
                                                            \App\Models\ResepFarmasiDetail::STATUS_SEBAGIAN => [
                                                                'Sebagian',
                                                                'badge-warning',
                                                            ],
                                                            \App\Models\ResepFarmasiDetail::STATUS_SUBSTITUSI => [
                                                                'Substitusi',
                                                                'badge-info',
                                                            ],
                                                            default => ['Diberikan', 'badge-success'],
                                                        };
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>
                                                            <b>{{ $fd->nama }}</b>
                                                            @if (!empty($fd->is_racikan))
                                                                <br><span
                                                                    class="badge badge-warning">{{ $fd->kelompok_racikan ?: 'R1' }}
                                                                    - {{ $fd->nama_racikan ?: 'Racikan' }}</span>
                                                            @endif
                                                            @if ($fd->alasan_tidak_diberikan)
                                                                <br><small class="text-danger">Alasan:
                                                                    {{ $fd->alasan_tidak_diberikan }}</small>
                                                            @elseif ($fd->keterangan)
                                                                <br><small
                                                                    class="text-muted">{{ $fd->keterangan }}</small>
                                                            @endif
                                                        </td>
                                                        <td><span
                                                                class="badge {{ $stBadge[1] }}">{{ $stBadge[0] }}</span>
                                                        </td>
                                                        <td>{{ $fd->frekuensi ?: '-' }}
                                                            {{ $fd->waktu ? '/ ' . $fd->waktu : '' }}</td>
                                                        <td class="text-center">
                                                            {{ $fd->jumlah }}
                                                            @if ($fd->jumlah_diminta && (int) $fd->jumlah_diminta !== (int) $fd->jumlah)
                                                                <small class="text-muted">/
                                                                    {{ $fd->jumlah_diminta }}</small>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted">Belum ada
                                                            data penyerahan farmasi.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-light border text-center text-muted mb-0">
                        <i class="fas fa-info-circle mr-1"></i>
                        Tidak ditemukan riwayat resep dokter atau farmasi terdahulu untuk pasien ini.
                    </div>
                @endforelse
            </div>

            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="closeRiwayatResep" class="btn-sm" label="Tutup" theme="secondary"
                    icon="fas fa-times" />
            </x-slot>
        </x-modal>
    @endif

    {{-- Modal Preview & Pilihan Cetak Resep Dokter / Resep Farmasi --}}
    @if ($formPreviewResep && $resepPreview)
        <x-modal-preview-resep :resepPreview="$resepPreview" closeAction="closeModalResep" />
    @endif

    {{-- Polling Notifikasi Resep Baru (aktif di background termasuk saat tab tidak fokus, kecuali saat modal edit terbuka) --}}
    <div class="col-md-12">
        <div @if (!$formEdit) wire:poll.10s="refreshComponent" @endif>
            @if ($antrianresep)
                <x-adminlte-alert theme="warning" title="Order Resep Baru Masuk!" dismissable>
                    <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 8px;">
                        <div>
                            Resep atas nama pasien <b>{{ $antrianresep->nama }}</b> ({{ $antrianresep->kode }})
                            dari <b>{{ $antrianresep->namadokter ?: $antrianresep->pic }}</b> pada
                            {{ $antrianresep->waktu }}
                            menunggu diterima dan disiapkan farmasi.
                        </div>
                        <button type="button" wire:click="terima('{{ $antrianresep->kode }}')"
                            wire:loading.attr="disabled" wire:target="terima('{{ $antrianresep->kode }}')"
                            class="btn btn-xs btn-success">
                            <i class="fas fa-check mr-1"></i> Terima Resep Sekarang
                        </button>
                    </div>
                </x-adminlte-alert>
            @endif
        </div>

        <x-adminlte-card title="Data {{ $this->pageTitle }}" theme="secondary" icon="fas fa-file-prescription">
            {{-- Tab Orderan Harian Farmasi --}}
            <ul class="nav nav-tabs nav-tabs-sm mb-2">
                <li class="nav-item">
                    <button type="button" wire:click="setActiveTab('resep')"
                        class="nav-link py-1 px-2 {{ $activeTab === 'resep' ? 'active font-weight-bold' : '' }}">
                        <i class="fas fa-file-prescription mr-1"></i> Resep Obat
                        <span class="badge badge-primary ml-1">{{ $resepobats->total() }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" wire:click="setActiveTab('kemoterapi')"
                        class="nav-link py-1 px-2 {{ $activeTab === 'kemoterapi' ? 'active font-weight-bold' : '' }}">
                        <i class="fas fa-capsules mr-1"></i> Resep Kemoterapi
                        <span class="badge badge-info ml-1">{{ $kemoterapis->count() }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" wire:click="setActiveTab('bmhp')"
                        class="nav-link py-1 px-2 {{ $activeTab === 'bmhp' ? 'active font-weight-bold' : '' }}">
                        <i class="fas fa-syringe mr-1"></i> Pemakaian BMHP Perawat
                        <span class="badge badge-secondary ml-1">{{ $bmhps->count() }}</span>
                    </button>
                </li>
            </ul>

            {{-- Toolbar Filter & Pencarian --}}
            <div class="row mb-2 align-items-center">
                <div class="col-md-2 col-6 mb-1 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                        <input type="date" wire:model.live="tanggalperiksa" class="form-control">
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-1 mb-md-0">
                    <select wire:model.live="unitType" class="form-control form-control-sm"
                        title="Filter Unit Asal">
                        <option value="all">Semua Unit</option>
                        <option value="rajal">Rawat Jalan</option>
                        <option value="igd">IGD</option>
                        <option value="ranap">Rawat Inap</option>
                    </select>
                </div>
                <div class="col-md-2 col-6 mb-1 mb-md-0">
                    <select wire:model.live="filterStatus" class="form-control form-control-sm"
                        title="Filter Status">
                        <option value="">Semua Status</option>
                        <option value="1">1. Order Baru</option>
                        <option value="2">2. Peracikan</option>
                        <option value="3">3. Selesai</option>
                    </select>
                </div>
                <div class="col-md-2 col-6 mb-1 mb-md-0">
                    <select wire:model.live="filterJenisResep" class="form-control form-control-sm"
                        title="Filter Jenis Resep">
                        <option value="">Semua Jenis</option>
                        <option value="Non Racikan">Non Racikan</option>
                        <option value="Racikan">Racikan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" wire:model.live.debounce.400ms="search" wire:keydown.enter="caritanggal" class="form-control"
                            placeholder="Cari Nama / No RM / NIK / No Kartu / Kode Booking / No Resep...">
                        <div class="input-group-append">
                            <button type="button" wire:click="caritanggal" wire:loading.attr="disabled"
                                wire:target="caritanggal,search,tanggalperiksa,resetFilters"
                                class="btn btn-primary" title="Cari riwayat resep & kunjungan semua waktu">
                                Cari
                            </button>
                            <button type="button" id="btn-desktop-notif"
                                onclick="window.enableFarmasiDesktopNotif()" class="btn btn-outline-primary"
                                title="Aktifkan Notifikasi Desktop Browser">
                                <i class="fas fa-bell"></i>
                            </button>
                            <button type="button" wire:click="toggleMute"
                                class="btn {{ $audioMuted ? 'btn-outline-secondary' : 'btn-outline-info' }}"
                                title="{{ $audioMuted ? 'Aktifkan Bel Resep' : 'Matikan Bel Resep' }}">
                                <i class="fas {{ $audioMuted ? 'fa-volume-mute' : 'fa-volume-up' }}"></i>
                            </button>
                            @if ($search || $filterStatus !== '' || $filterJenisResep !== '')
                                <button type="button" wire:click="resetFilters" class="btn btn-outline-danger"
                                    title="Reset Filter">
                                    <i class="fas fa-undo"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if (!$tanggalperiksa && trim((string) $search) !== '')
                <div class="alert alert-info py-1 px-2 mb-2 d-flex justify-content-between align-items-center text-xs">
                    <span>
                        <i class="fas fa-history mr-1"></i>
                        Menampilkan riwayat resep &amp; kunjungan semua waktu untuk pencarian:
                        <strong>{{ $search }}</strong>
                    </span>
                    <button type="button" wire:click="resetFilters" wire:loading.attr="disabled"
                        class="btn btn-xs btn-light border">
                        <i class="fas fa-calendar-day mr-1"></i> Kembali ke Hari Ini
                    </button>
                </div>
            @endif

            @if ($activeTab === 'resep')
            <div class="row mb-2 align-items-center">
                <div class="col-md-2 col-4">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Tampil</span>
                        </div>
                        <select wire:model.live="perPage" class="form-control form-control-sm">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-8 text-muted text-xs">
                    Menampilkan <b>{{ $resepobats->firstItem() ?? 0 }}</b> -
                    <b>{{ $resepobats->lastItem() ?? 0 }}</b>
                    dari total <b>{{ $resepobats->total() }}</b> resep
                    @if ($tanggalperiksa)
                        pada tanggal <b>{{ $tanggalperiksa }}</b>
                    @else
                        (semua waktu)
                    @endif
                    <span wire:loading
                        wire:target="tanggalperiksa,filterStatus,filterJenisResep,filterSatuSehat,search,perPage,setQuickStatus,setQuickSatuSehat,resetFilters,caritanggal,terima,selesai,edit,syncSatuSehat,panggilfarmasi,openFormIterasi,prosesIterasi,gotoPage,nextPage,previousPage"
                        class="ml-2 text-primary">
                        <i class="fas fa-spinner fa-spin"></i> Memuat...
                    </span>
                </div>
                <div class="col-md-4 text-md-right mt-2 mt-md-0">
                    <x-adminlte-button wire:click="openFormIterasi" class="btn-sm" label="Ambil Resep Iterasi"
                        theme="info" icon="fas fa-redo-alt"
                        title="Layani pengambilan ulang resep iterasi tanpa pasien bertemu dokter" />
                </div>
            </div>

            {{-- Tabel Resep Livewire Native (Tanpa Konflik DOM DataTables) --}}
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-nowrap mb-2">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Status</th>
                            <th>Action Penyerahan</th>
                            <th>Print</th>
                            <th>No Resep</th>
                            <th>No RM</th>
                            <th>Nama Pasien</th>
                            <th>Item / Jenis</th>
                            <th>Jaminan</th>
                            <th>Unit</th>
                            <th>SEP</th>
                            <th>Waktu Resep</th>
                            <th class="text-right">Rp. Obat</th>
                            <th>PIC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($resepobats as $item)
                            @php
                                $rfHeader = $item->resepfarmasi;
                                $isSyncedSS = !empty($rfHeader?->id_questionnaire_response);
                                $isVerified = $rfHeader !== null;
                                $isTertelaah =
                                    $isVerified &&
                                    is_array($rfHeader->pengkajian_resep) &&
                                    !empty($rfHeader->pengkajian_resep);
                            @endphp
                            <tr wire:key="resep-row-{{ $item->id }}">
                                <td>{{ $loop->index + $resepobats->firstItem() }}</td>
                                <td>
                                    @if ($item->status == 1)
                                        <span class="badge badge-warning">1. Order</span>
                                    @elseif ($item->status == 2)
                                        <span class="badge badge-primary">2. Peracikan</span>
                                    @else
                                        <span class="badge badge-success">3. Selesai</span>
                                    @endif
                                    @if ($isTertelaah)
                                        <span class="badge badge-info"
                                            title="Sudah diverifikasi &amp; ditelaah{{ $rfHeader->nama_apoteker ? ' oleh ' . $rfHeader->nama_apoteker : '' }}">
                                            <i class="fas fa-clipboard-check"></i> Verifikasi &amp; Telaah
                                        </span>
                                    @elseif ($isVerified)
                                        <span class="badge badge-secondary"
                                            title="Sudah diverifikasi farmasi, namun telaah resep belum diisi">
                                            <i class="fas fa-check"></i> Terverifikasi
                                        </span>
                                    @else
                                        <span class="badge badge-light border text-muted"
                                            title="Belum diverifikasi &amp; ditelaah farmasi">
                                            Belum Telaah
                                        </span>
                                    @endif
                                    @if ($item->antrian?->taskid)
                                        @php
                                            $tid = (int) $item->antrian->taskid;
                                            $tidBadge = $tid >= 7 ? 'badge-success' : ($tid >= 6 ? 'badge-info' : 'badge-secondary');
                                        @endphp
                                        <span class="badge {{ $tidBadge }}"
                                            title="TaskID Antrian BPJS: {{ $tid }} (T6: {{ $item->antrian->taskid6 ?: '-' }} | T7: {{ $item->antrian->taskid7 ?: '-' }})">
                                            TaskID {{ $tid }}
                                        </span>
                                    @else
                                        <span class="badge badge-light border text-muted" title="TaskID Antrian belum tercatat">
                                            TaskID -
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $tid = (int) ($item->antrian?->taskid ?? 0);
                                    @endphp
                                    <div class="d-flex flex-wrap" style="gap: 2px;">
                                        <x-adminlte-button wire:click="edit('{{ $item->kode }}')"
                                            wire:loading.attr="disabled" wire:target="edit('{{ $item->kode }}')"
                                            class="btn-xs" theme="warning" icon="fas fa-clipboard-check"
                                            label="Telaah" title="Verifikasi &amp; Telaah Resep Obat" />

                                        @if ($item->status == 3 || $tid >= 7)
                                            <x-adminlte-button wire:confirm='Apakah anda yakin panggil ulang pasien ?'
                                                wire:click="panggilfarmasi('{{ $item->kode }}')" class="btn-xs"
                                                label="Panggil" title="Panggil Antrean Farmasi ke Display" theme="primary"
                                                icon="fas fa-volume-up" />
                                        @elseif ($item->status == 2 || $tid == 6)
                                            <x-adminlte-button
                                                wire:confirm='Apakah anda yakin pasien telah mendapatkan obat beserta informasi obat (PIO) ?'
                                                wire:click="selesai('{{ $item->kode }}')" wire:loading.attr="disabled"
                                                wire:target="selesai('{{ $item->kode }}')" class="btn-xs"
                                                label="Serahkan" title="Serahkan Obat ke Pasien (Kirim TaskID 7 &amp; Panggil Display)"
                                                theme="success" icon="fas fa-hand-holding-medical" />
                                        @else
                                            <x-adminlte-button wire:click="terima('{{ $item->kode }}')"
                                                wire:loading.attr="disabled" wire:target="terima('{{ $item->kode }}')"
                                                class="btn-xs" label="Terima" title="Terima Resep (Kirim TaskID 6)"
                                                theme="success" icon="fas fa-file-prescription" />
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $hasCopyResep =
                                            ($item->tebus_luar_count ?? 0) + ($item->sebagian_count ?? 0) > 0;
                                    @endphp
                                    <x-adminlte-button wire:click="openModalResep('{{ $item->kode }}')"
                                        wire:loading.attr="disabled"
                                        wire:target="openModalResep('{{ $item->kode }}')" class="btn-xs"
                                        label="Print"
                                        title="Print Etiket, Resep Dokter, Resep Farmasi, Copy Resep &amp; Nota"
                                        theme="{{ $hasCopyResep ? 'danger' : 'primary' }}" icon="fas fa-print" />
                                </td>
                                <td>
                                    <b>{{ $item->kode }}</b>
                                    @if (($item->iterasi_ke ?? 0) > 0)
                                        <br><span class="badge badge-info">Iterasi
                                            ke-{{ $item->iterasi_ke }}/{{ $item->iterasi }}</span>
                                    @elseif (($item->iterasi ?? 0) > 0)
                                        <br><span class="badge badge-outline-info border border-info text-info">
                                            Iter: {{ $item->iterasi_terpakai ?? 0 }}/{{ $item->iterasi }} (Sisa
                                            {{ max(0, ($item->iterasi ?? 0) - ($item->iterasi_terpakai ?? 0)) }}x)
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $item->norm }}</td>
                                <td><b>{{ $item->nama }}</b></td>
                                <td>
                                    <span class="badge badge-secondary">{{ $item->resepobatdetails_count }}
                                        item</span>
                                    <span
                                        class="badge {{ ($item->jenis_resep ?? '') === 'Racikan' ? 'badge-warning' : 'badge-info' }}">
                                        {{ $item->jenis_resep ?? 'Non Racikan' }}
                                    </span>
                                    @if (($item->tebus_luar_count ?? 0) > 0)
                                        <br><span class="badge badge-danger"
                                            title="Ada {{ $item->tebus_luar_count }} obat tidak tersedia / tebus di luar (ne det)">
                                            <i class="fas fa-external-link-alt"></i> Tebus Luar
                                            ({{ $item->tebus_luar_count }})
                                        </span>
                                    @endif
                                    @if (($item->sebagian_count ?? 0) > 0)
                                        <br><span class="badge badge-warning"
                                            title="Ada {{ $item->sebagian_count }} obat diberikan sebagian (det X)">
                                            <i class="fas fa-adjust"></i> Sebagian ({{ $item->sebagian_count }})
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $item->kunjungan?->jaminans?->nama ?? '-' }}</td>
                                <td>
                                    @php
                                        $jk = (int) ($item->kunjungan?->jeniskunjungan ?? 0);
                                        $unitBadge = match (true) {
                                            $jk === 5 => ['IGD', 'badge-danger'],
                                            $jk === 6 => ['Ranap', 'badge-primary'],
                                            default => ['Rajal', 'badge-info'],
                                        };
                                    @endphp
                                    <span class="badge {{ $unitBadge[1] }}">{{ $unitBadge[0] }}</span>
                                    {{ $item->kunjungan?->units?->nama ?? $item->namaunit }}
                                </td>
                                <td>{{ $item->kunjungan?->sep ?? '-' }}</td>
                                <td>
                                    {{ $item->waktu }}
                                    @if ($item->kunjungan?->tgl_masuk)
                                        <br><small class="text-muted" title="Tanggal Masuk Kunjungan">
                                            <i class="fas fa-calendar-check"></i> Kunj: {{ \Carbon\Carbon::parse($item->kunjungan->tgl_masuk)->format('Y-m-d H:i') }}
                                        </small>
                                    @endif
                                </td>
                                <td class="text-right">
                                    {{ money((float) ($item->total_biaya_obat ?? 0), 'IDR') }}
                                </td>
                                <td>{{ $rfHeader?->nama_apoteker ?? $item->pic }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="text-center text-muted py-3">
                                    Tidak ada data resep untuk tanggal & filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-2">
                {{ $resepobats->links() }}
            </div>
            @elseif ($activeTab === 'kemoterapi')
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Kode Resep</th>
                                <th>Waktu</th>
                                <th>No RM</th>
                                <th>Pasien</th>
                                <th>Regimen / Siklus</th>
                                <th>Item Obat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kemoterapis as $kemo)
                                <tr wire:key="farmasi-kemo-{{ $kemo->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><b>{{ $kemo->kode }}</b></td>
                                    <td>{{ $kemo->waktu?->format('Y-m-d H:i') }}</td>
                                    <td>{{ $kemo->norm }}</td>
                                    <td><b>{{ $kemo->nama }}</b></td>
                                    <td>{{ $kemo->regimen ?: '-' }} {{ $kemo->siklus_ke ? '(Siklus ' . $kemo->siklus_ke . ')' : '' }}</td>
                                    <td>
                                        @if ($kemo->details->isNotEmpty())
                                            @foreach ($kemo->details as $det)
                                                <div class="small">{{ $det->nama }} ({{ $det->jumlah }} {{ $det->satuan }})</div>
                                            @endforeach
                                        @else
                                            <span class="text-muted small">{{ \Illuminate\Support\Str::limit($kemo->protokol_obat ?: '-', 50) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $kemo->statusBadge() }}">{{ $kemo->statusLabel() }}</span>
                                        @if ($kemo->stok_dipotong_at)
                                            <br><small class="text-success font-weight-bold"><i class="fas fa-check-circle"></i> Stok Terpotong</small>
                                        @endif
                                        @if ($kemo->satusehat_synced_at)
                                            <br><span class="badge badge-success"><i class="fas fa-cloud-upload-alt"></i> SatuSehat</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap" style="gap: 2px;">
                                            <a href="{{ route('print.kemoterapi', $kemo->kode) }}" target="_blank"
                                                class="btn btn-xs btn-primary" title="Cetak Resep Kemoterapi PDF">
                                                <i class="fas fa-print"></i> Print
                                            </a>
                                            @if ((string) $kemo->status === '1')
                                                <button type="button" wire:click="terimaKemoterapi({{ $kemo->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="terimaKemoterapi({{ $kemo->id }})"
                                                    class="btn btn-xs btn-success" title="Terima Resep Kemoterapi">
                                                    <i class="fas fa-file-prescription"></i> Terima
                                                </button>
                                            @elseif ((string) $kemo->status === '2')
                                                <button type="button" wire:click="serahkanKemoterapi({{ $kemo->id }})"
                                                    wire:confirm="Serahkan obat kemoterapi {{ $kemo->kode }}, potong stok farmasi, masukkan billing, dan panggil pasien?"
                                                    wire:loading.attr="disabled"
                                                    wire:target="serahkanKemoterapi({{ $kemo->id }})"
                                                    class="btn btn-xs btn-success" title="Serahkan Obat, Potong Stok &amp; Panggil">
                                                    <i class="fas fa-hand-holding-medical"></i> Serahkan
                                                </button>
                                            @elseif ((string) $kemo->status === '3')
                                                <button type="button" wire:click="panggilKemoterapi({{ $kemo->id }})"
                                                    wire:confirm="Panggil ulang pasien kemoterapi {{ $kemo->nama }}?"
                                                    wire:loading.attr="disabled"
                                                    wire:target="panggilKemoterapi({{ $kemo->id }})"
                                                    class="btn btn-xs btn-primary" title="Panggil Pasien ke Display Farmasi">
                                                    <i class="fas fa-volume-up"></i> Panggil
                                                </button>
                                            @endif
                                            @if ($kemo->details->isNotEmpty())
                                                <button type="button" wire:click="syncKemoterapiSatuSehat({{ $kemo->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="btn btn-xs {{ $kemo->satusehat_synced_at ? 'btn-outline-success' : 'btn-outline-info' }}"
                                                    title="Kirim / Sinkronisasi ke SatuSehat">
                                                    <i class="fas fa-cloud-upload-alt"></i> SatuSehat
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-3">
                                        Tidak ada order resep kemoterapi pada tanggal {{ $tanggalperiksa }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @elseif ($activeTab === 'bmhp')
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Waktu</th>
                                <th>No RM</th>
                                <th>Pasien</th>
                                <th>Unit</th>
                                <th>Depo</th>
                                <th>Item BMHP</th>
                                <th class="text-right">Jumlah</th>
                                <th class="text-right">Subtotal</th>
                                <th>Status Farmasi</th>
                                <th>Petugas / Perawat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bmhps as $bmhp)
                                <tr wire:key="farmasi-bmhp-{{ $bmhp->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $bmhp->tgl_input?->format('Y-m-d H:i') ?? $bmhp->created_at }}</td>
                                    <td>{{ $bmhp->kunjungan?->norm ?? '-' }}</td>
                                    <td><b>{{ $bmhp->kunjungan?->nama ?? '-' }}</b></td>
                                    <td>{{ $bmhp->kunjungan?->units?->nama ?? '-' }}</td>
                                    <td><span class="badge badge-info">{{ $bmhp->depo ?: 'FARMASI UTAMA' }}</span></td>
                                    <td><b>{{ $bmhp->nama }}</b></td>
                                    <td class="text-right">{{ number_format((int) $bmhp->jumlah, 0, ',', '.') }}</td>
                                    <td class="text-right">{{ money((float) $bmhp->subtotal, 'IDR') }}</td>
                                    <td>
                                        @if ($bmhp->bmhp_ditelaah_at)
                                            <span class="badge badge-success" title="Ditelaah oleh {{ $bmhp->bmhp_ditelaah_oleh }}">
                                                <i class="fas fa-check-circle"></i> Ditelaah &amp; Potong Stok
                                            </span>
                                        @else
                                            <span class="badge badge-warning">Menunggu Telaah</span>
                                        @endif
                                    </td>
                                    <td>{{ $bmhp->pelaksana ?: $bmhp->pic }}</td>
                                    <td>
                                        @if (! $bmhp->bmhp_ditelaah_at && $bmhp->obat_id)
                                            <button type="button" wire:click="telaahBmhp({{ $bmhp->id }})"
                                                wire:confirm="Telaah pemakaian BMHP {{ $bmhp->nama }} ({{ $bmhp->jumlah }}) dan potong stok {{ $bmhp->depo ?: 'FARMASI UTAMA' }}?"
                                                wire:loading.attr="disabled"
                                                wire:target="telaahBmhp({{ $bmhp->id }})"
                                                class="btn btn-xs btn-success">
                                                <i class="fas fa-clipboard-check"></i> Telaah &amp; Potong Stok
                                            </button>
                                        @elseif ($bmhp->bmhp_ditelaah_at)
                                            <small class="text-muted">{{ $bmhp->bmhp_ditelaah_oleh }}</small>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-3">
                                        Belum ada pemakaian BMHP perawat pada tanggal {{ $tanggalperiksa }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </x-adminlte-card>

        @if (in_array($unitType, ['rajal', 'all'], true))
            @php
                $totalAntrianRajal = $antrianRajals->count();
                $belumKunjunganCount = $antrianRajals->filter(fn($a) => !$a->kunjungan_id || !$a->kunjungan || (int) $a->taskid < 3)->count();
                $diPoliCount = $antrianRajals->filter(fn($a) => $a->kunjungan_id && $a->kunjungan && in_array((int) $a->taskid, [3, 4], true))->count();
                $farmasiSelesaiCount = $antrianRajals->filter(fn($a) => (int) $a->taskid >= 5)->count();
            @endphp
            <x-adminlte-card title="Pantau Antrian Rawat Jalan (TaskID 0-7) — Estimasi Pasien" theme="info"
                icon="fas fa-users" collapsible>
                <x-slot name="toolsSlot">
                    <span class="badge badge-light mr-1">Total: {{ $totalAntrianRajal }}</span>
                    <span class="badge badge-warning mr-1">Poli (T3-4): {{ $diPoliCount }}</span>
                    <span class="badge badge-success mr-1">Farmasi/Selesai (T5-7): {{ $farmasiSelesaiCount }}</span>
                    <span class="badge badge-secondary">Belum Kunjungan (T0-2): {{ $belumKunjunganCount }}</span>
                </x-slot>

                <div class="text-muted text-xs mb-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Daftar ini bersifat <b>hanya lihat (read-only)</b> untuk memantau estimasi jumlah pasien dari
                    <b>TaskID 0–7</b> pada tanggal <b>{{ $tanggalperiksa }}</b>, termasuk antrian yang belum memiliki kunjungan.
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Antrian</th>
                                <th>Kodebooking</th>
                                <th>No RM</th>
                                <th>Nama Pasien</th>
                                <th>TaskID</th>
                                <th>Poli / Unit</th>
                                <th>Dokter</th>
                                <th>Jenis Pasien</th>
                                <th>Status Kunjungan &amp; Resep</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($antrianRajals as $ant)
                                @php
                                    $hasKunjungan = $ant->kunjungan_id && $ant->kunjungan;
                                    $tidAnt = (int) $ant->taskid;
                                @endphp
                                <tr wire:key="farmasi-antrian-rajal-{{ $ant->id }}"
                                    class="{{ !$hasKunjungan || $tidAnt < 3 ? 'table-secondary text-muted' : '' }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $ant->nomorantrean ?: $ant->angkaantrean }}</strong></td>
                                    <td><strong>{{ $ant->kodebooking }}</strong></td>
                                    <td>{{ $ant->norm ?: '-' }}</td>
                                    <td><b>{{ $ant->nama }}</b></td>
                                    <td>
                                        @switch($tidAnt)
                                            @case(0)
                                                <span class="badge badge-secondary">0. Belum Checkin</span>
                                            @break
                                            @case(1)
                                                <span class="badge badge-warning">1. Menunggu Pendaftaran</span>
                                            @break
                                            @case(2)
                                                <span class="badge badge-primary">2. Proses Pendaftaran</span>
                                            @break
                                            @case(3)
                                                <span class="badge badge-warning">3. Menunggu Poliklinik</span>
                                            @break
                                            @case(4)
                                                <span class="badge badge-primary">4. Pelayanan Poliklinik</span>
                                            @break
                                            @case(5)
                                                <span class="badge badge-warning">5. Tunggu Farmasi</span>
                                            @break
                                            @case(6)
                                                <span class="badge badge-info">6. Racik Obat</span>
                                            @break
                                            @case(7)
                                                <span class="badge badge-success">7. Selesai</span>
                                            @break
                                            @default
                                                <span class="badge badge-light">{{ $tidAnt }}</span>
                                        @endswitch
                                    </td>
                                    <td>{{ $ant->kunjungan?->units?->nama ?? ($ant->namapoli ?: '-') }}</td>
                                    <td>{{ $ant->namadokter ?: '-' }}</td>
                                    <td>{{ $ant->jenispasien ?: '-' }}</td>
                                    <td>
                                        @if ($ant->resepobat)
                                            <span class="badge badge-success">Sudah Ada Resep ({{ $ant->resepobat->kode }})</span>
                                        @elseif ($hasKunjungan)
                                            <span class="badge badge-info">Sudah Kunjungan (Belum Resep)</span>
                                        @else
                                            <span class="badge badge-secondary">Belum Kunjungan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-3">
                                        Tidak ada data antrian TaskID 0–7 untuk tanggal {{ $tanggalperiksa }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-adminlte-card>
        @endif
    </div>

    <audio id="myAudio">
        <source src="{{ asset('rekaman/Airport_Bell.mp3') }}" type="audio/mp3">
    </audio>
    @push('js')
        <script>
            window.updateFarmasiNotifButton = function() {
                const btn = document.getElementById('btn-desktop-notif');
                if (!btn || !('Notification' in window)) {
                    if (btn) btn.style.display = 'none';
                    return;
                }
                if (Notification.permission === 'granted') {
                    btn.className = 'btn btn-success';
                    btn.title = 'Notifikasi Desktop Aktif';
                } else if (Notification.permission === 'denied') {
                    btn.className = 'btn btn-outline-secondary';
                    btn.title = 'Notifikasi Desktop Diblokir Browser (aktifkan di pengaturan situs)';
                } else {
                    btn.className = 'btn btn-outline-primary';
                    btn.title = 'Klik untuk Aktifkan Notifikasi Desktop Browser';
                }
            };

            window.enableFarmasiDesktopNotif = function() {
                if (!('Notification' in window)) {
                    return;
                }
                if (Notification.permission === 'default') {
                    Notification.requestPermission().then(() => {
                        window.updateFarmasiNotifButton();
                    }).catch(() => {});
                } else {
                    window.updateFarmasiNotifButton();
                }
            };

            window.initFarmasiNotifOnLoad = function() {
                window.updateFarmasiNotifButton();

                if ('Notification' in window && Notification.permission === 'default' && !window.__farmasiNotifRequested) {
                    window.__farmasiNotifRequested = true;
                    window.enableFarmasiDesktopNotif();
                }
            };

            window.__farmasiPendingAudio = false;

            window.tryPlayFarmasiAudio = function() {
                const audio = document.getElementById('myAudio');
                if (!audio) return;
                audio.currentTime = 0;
                const playPromise = audio.play();
                if (playPromise !== undefined) {
                    playPromise.then(() => {
                        window.__farmasiPendingAudio = false;
                    }).catch(() => {
                        window.__farmasiPendingAudio = true;
                    });
                }
            };

            document.addEventListener('DOMContentLoaded', () => {
                window.initFarmasiNotifOnLoad();
            });

            if (!window.__farmasiUnlockBound) {
                window.__farmasiUnlockBound = true;
                const unlockOnInteraction = () => {
                    if ('Notification' in window && Notification.permission === 'default') {
                        window.enableFarmasiDesktopNotif();
                    }
                    if (window.__farmasiPendingAudio) {
                        window.tryPlayFarmasiAudio();
                    }
                };
                document.addEventListener('click', unlockOnInteraction, {
                    once: true
                });
                document.addEventListener('keydown', unlockOnInteraction, {
                    once: true
                });
            }

            document.addEventListener('livewire:init', () => {
                window.initFarmasiNotifOnLoad();

                if (window.__farmasiNotifListenersBound) {
                    return;
                }
                window.__farmasiNotifListenersBound = true;

                Livewire.on('play-audio', () => {
                    window.tryPlayFarmasiAudio();
                });

                Livewire.on('resep-baru-masuk', (payload) => {
                    const data = Array.isArray(payload) ? (payload[0] || {}) : (payload || {});
                    const nama = data.nama || 'Pasien';
                    const kode = data.kode || '';
                    const dokter = data.dokter || 'Dokter';
                    const pendingCount = data.pendingCount || 1;
                    const pesan =
                        `Resep baru atas nama ${nama} (${kode}) dari ${dokter}. Total antrean resep baru: ${pendingCount}. Mohon segera disiapkan.`;

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'warning',
                            title: 'Resep Obat Baru Masuk!',
                            text: pesan,
                            showConfirmButton: false,
                            timer: 8000,
                            timerProgressBar: true,
                        });
                    }

                    if ('Notification' in window && Notification.permission === 'granted') {
                        const notif = new Notification('Resep Obat Baru Masuk!', {
                            body: pesan,
                            tag: 'farmasi-resep-' + kode,
                        });
                        notif.onclick = function() {
                            window.focus();
                            notif.close();
                        };
                    }
                });
            });
        </script>
    @endpush
</div>
