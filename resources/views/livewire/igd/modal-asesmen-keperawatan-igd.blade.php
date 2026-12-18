<div>
    <x-adminlte-card theme="info" title="Asesmen Awal Keperawatan Pasien Gawat Darurat (Asesmen Keperawatan IGD)"
        icon="fas fa-user-nurse">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                @if ($asesmen)
                    <span class="badge badge-success"><i class="fas fa-check"></i> Sudah Diisi</span>
                @else
                    <span class="badge badge-secondary">Belum Diisi</span>
                @endif
            </div>
            <div>
                <button type="button" wire:click="bukaModal" class="btn btn-sm btn-info">
                    <i class="fas {{ $asesmen ? 'fa-edit' : 'fa-plus' }}"></i>
                    {{ $asesmen ? 'Edit Asesmen Keperawatan' : 'Isi Asesmen Keperawatan' }}
                </button>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.asesmen.keperawatan.igd', $kunjungan->kode) }}" target="_blank"
                        class="btn btn-primary btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        @php
            $kepHdr = $asesmen?->header_kedatangan ?? [];
            $kepRiw = $asesmen?->riwayat_penyakit ?? [];
            $kepFis = $asesmen?->pengkajian_fisik ?? [];
            $kepGizi = $asesmen?->skrining_gizi ?? [];
            $kepBatuk = $asesmen?->skrining_batuk ?? [];
            $kepNyeri = $asesmen?->asesmen_nyeri ?? [];
            $kepJatuh = $asesmen?->risiko_jatuh ?? [];
            $kepMasalah = $asesmen?->masalah_keperawatan ?? [];
            $kepObat = $asesmen?->tindakan_kolaborasi_obat ?? [];
            $kepPulang = $asesmen?->kondisi_pulang ?? [];
            $fmtVal = fn ($v) => is_array($v)
                ? (empty($v) ? '-' : implode(', ', array_map(fn ($x) => is_scalar($x) ? (string) $x : '', array_filter($v))))
                : (($v !== null && $v !== '') ? (string) $v : '-');
        @endphp

        {{-- Tampilan Text Table Sesuai Cetakan Asesmen Keperawatan IGD --}}
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <th colspan="4" class="text-center bg-light">ASESMEN AWAL KEPERAWATAN PASIEN GAWAT DARURAT</th>
                </tr>
                <tr>
                    <td style="width: 22%;"><strong>Tgl Masuk / Jam Asesmen</strong></td>
                    <td style="width: 28%;">
                        {{ $asesmen?->tgl_masuk ? $asesmen->tgl_masuk->format('d-m-Y') : '-' }} /
                        {{ $asesmen?->jam_asesmen ? $asesmen->jam_asesmen->format('H:i') . ' WIB' : '-' }}
                    </td>
                    <td style="width: 20%;"><strong>Perawat IGD</strong></td>
                    <td style="width: 30%;">{{ $asesmen?->perawat_igd ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Informasi Kedatangan</strong></td>
                    <td colspan="3">
                        Informasi Dari: {{ $fmtVal($kepHdr['informasi_dari'] ?? null) }} |
                        Transportasi: {{ $fmtVal($kepHdr['transportasi'] ?? null) }} |
                        Cara Masuk: {{ $fmtVal($kepHdr['cara_masuk'] ?? null) }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Riwayat Penyakit &amp; Alergi</strong></td>
                    <td colspan="3">
                        Keluhan: {{ $fmtVal($kepRiw['keluhan_utama'] ?? null) }} |
                        Penyakit Dahulu: {{ $fmtVal($kepRiw['penyakit_dahulu'] ?? null) }} |
                        Alergi: {{ $fmtVal($kepRiw['alergi'] ?? null) }} {{ !empty($kepRiw['alergi_ket']) ? '(' . $fmtVal($kepRiw['alergi_ket']) . ')' : '' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Pengkajian Fisik / TTV</strong></td>
                    <td colspan="3">
                        TD: {{ $fmtVal($kepFis['td'] ?? null) }} |
                        Nadi: {{ $fmtVal($kepFis['nadi'] ?? null) }} |
                        RR: {{ $fmtVal($kepFis['rr'] ?? null) }} |
                        Suhu: {{ $fmtVal($kepFis['suhu'] ?? null) }} |
                        SpO2: {{ $fmtVal($kepFis['spo2'] ?? null) }} |
                        GCS: E{{ $fmtVal($kepFis['gcs_e'] ?? null) }} V{{ $fmtVal($kepFis['gcs_v'] ?? null) }} M{{ $fmtVal($kepFis['gcs_m'] ?? null) }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Skrining Gizi &amp; Batuk</strong></td>
                    <td colspan="3">
                        BB/TB/IMT: {{ $fmtVal($kepGizi['bb'] ?? null) }} kg / {{ $fmtVal($kepGizi['tb'] ?? null) }} cm / {{ $fmtVal($kepGizi['imt'] ?? null) }} |
                        Skor Gizi: {{ $fmtVal($kepGizi['skor_total'] ?? null) }} |
                        Demam/Batuk: {{ $fmtVal($kepBatuk['demam'] ?? null) }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Nyeri &amp; Risiko Jatuh</strong></td>
                    <td colspan="3">
                        Nyeri: {{ $fmtVal($kepNyeri['nyeri'] ?? null) }} (Skala: {{ $fmtVal($kepNyeri['skala'] ?? null) }}) |
                        Risiko Jatuh: {{ $fmtVal($kepJatuh['kategori'] ?? null) }} (Skor: {{ $fmtVal($kepJatuh['skor'] ?? null) }}) |
                        Risiko Dekubitus: {{ $asesmen?->risiko_decubitus === null ? '-' : ($asesmen->risiko_decubitus ? 'Ya' : 'Tidak') }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Masalah Keperawatan</strong></td>
                    <td colspan="3">{{ $fmtVal($kepMasalah) }}</td>
                </tr>
                <tr>
                    <td><strong>Kolaborasi Pemberian Obat</strong></td>
                    <td colspan="3">
                        @if (!empty($kepObat))
                            {{ count($kepObat) }} item obat diberikan
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Kondisi Pulang / Tindak Lanjut</strong></td>
                    <td colspan="3">
                        Tindakan Lanjutan: {{ $fmtVal($kepPulang['tindakan_lanjutan'] ?? null) }} |
                        Transportasi Pulang: {{ $fmtVal($kepPulang['transportasi_pulang'] ?? null) }} |
                        Dirujuk: {{ $fmtVal($kepPulang['dirujuk_rs'] ?? null) }}
                    </td>
                </tr>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="bukaModal" class="btn btn-sm btn-info">
                <i class="fas {{ $asesmen ? 'fa-edit' : 'fa-plus' }}"></i>
                {{ $asesmen ? 'Edit Asesmen Keperawatan' : 'Isi Asesmen Keperawatan' }}
            </button>
            @if ($kunjungan?->kode)
                <a href="{{ route('print.asesmen.keperawatan.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-primary btn-sm ml-1">
                    <i class="fas fa-print"></i> Print Asesmen Keperawatan (PDF)
                </a>
            @endif
            @if (flash()->message)
                <span class="ml-2 text-{{ flash()->class }}" wire:loading.remove>
                    {{ flash()->message }}
                </span>
            @endif
        </x-slot>
    </x-adminlte-card>

    @if ($showModal)
        <x-modal size="xl" title="Form Asesmen Awal Keperawatan Pasien Gawat Darurat" icon="fas fa-user-nurse"
            theme="info" closeAction="tutupModal">

        {{-- Waktu Asesmen & Perawat --}}
        <div class="row">
            <div class="col-md-4">
                <x-adminlte-input wire:model="tgl_masuk" type="date" igroup-size="sm" name="tgl_masuk_kep"
                    label="Tanggal Masuk" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input wire:model="jam_asesmen" type="datetime-local" igroup-size="sm" name="jam_asesmen_kep"
                    label="Jam Asesmen (WIB)" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input wire:model="perawat_igd" igroup-size="sm" name="perawat_igd_kep"
                    label="Perawat IGD" placeholder="Nama Perawat" />
            </div>
        </div>

        {{-- 1. INFORMASI KEDATANGAN --}}
        <div class="card card-outline card-info mb-3">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">Informasi Kedatangan Pasien</h6>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="form-group row mb-2">
                    <label class="col-md-3 col-form-label col-form-label-sm font-weight-bold">1. Informasi didapat dari</label>
                    <div class="col-md-9">
                        <div class="d-flex flex-wrap align-items-center">
                            @foreach (['Auto - anamnesa', 'Allo Anamnesa', 'Hetero - anamnesa'] as $opt)
                                <div class="custom-control custom-checkbox mr-3">
                                    <input class="custom-control-input" type="checkbox" id="inf_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="header_kedatangan.informasi_dari">
                                    <label for="inf_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="row mt-1">
                            <div class="col-md-6">
                                <input type="text" class="form-control form-control-sm" wire:model="header_kedatangan.nama_pengantar"
                                    placeholder="Nama (jika Allo/Hetero-anamnesa)">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control form-control-sm" wire:model="header_kedatangan.hubungan"
                                    placeholder="Hubungan dengan pasien">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-2">
                    <label class="col-md-3 col-form-label col-form-label-sm font-weight-bold">2. Transportasi ke IGD</label>
                    <div class="col-md-9">
                        <div class="d-flex flex-wrap align-items-center">
                            @foreach (['Ambulance', 'Kendaraan Pribadi', 'Datang Sendiri', 'Polisi', 'Lain-Lain'] as $opt)
                                <div class="custom-control custom-checkbox mr-3">
                                    <input class="custom-control-input" type="checkbox" id="trp_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="header_kedatangan.transportasi">
                                    <label for="trp_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (in_array('Lain-Lain', $header_kedatangan['transportasi'] ?? []))
                                <input type="text" class="form-control form-control-sm mt-1" style="max-width: 240px;"
                                    wire:model="header_kedatangan.transportasi_lain" placeholder="Sebutkan transportasi lain...">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-2">
                    <label class="col-md-3 col-form-label col-form-label-sm font-weight-bold">3. Cara Masuk</label>
                    <div class="col-md-9">
                        <div class="d-flex flex-wrap align-items-center">
                            @foreach (['Jalan tanpa bantuan', 'Kursi Roda', 'Tempat tidur dorong', 'Jalan dengan bantuan'] as $opt)
                                <div class="custom-control custom-checkbox mr-3">
                                    <input class="custom-control-input" type="checkbox" id="cm_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="header_kedatangan.cara_masuk">
                                    <label for="cm_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (in_array('Jalan dengan bantuan', $header_kedatangan['cara_masuk'] ?? []))
                                <input type="text" class="form-control form-control-sm mt-1" style="max-width: 240px;"
                                    wire:model="header_kedatangan.cara_masuk_bantuan" placeholder="Keterangan bantuan...">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-2">
                    <label class="col-md-3 col-form-label col-form-label-sm font-weight-bold">4. Asal Masuk</label>
                    <div class="col-md-9 d-flex flex-wrap align-items-center">
                        <div class="custom-control custom-radio mr-3">
                            <input class="custom-control-input" type="radio" id="asal_non" value="Non Rujukan"
                                wire:model.live="header_kedatangan.asal_masuk">
                            <label for="asal_non" class="custom-control-label font-weight-normal">Non Rujukan</label>
                        </div>
                        <div class="custom-control custom-radio mr-3">
                            <input class="custom-control-input" type="radio" id="asal_rujukan" value="Rujukan"
                                wire:model.live="header_kedatangan.asal_masuk">
                            <label for="asal_rujukan" class="custom-control-label font-weight-normal">Rujukan</label>
                        </div>
                        @if (($header_kedatangan['asal_masuk'] ?? '') === 'Rujukan')
                            <input type="text" class="form-control form-control-sm" style="max-width: 260px;"
                                wire:model="header_kedatangan.rujukan_dari" placeholder="Rujukan dari...">
                        @endif
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-md-3 col-form-label col-form-label-sm font-weight-bold">5. Status Pasien</label>
                    <div class="col-md-9 d-flex align-items-center">
                        <div class="custom-control custom-radio mr-3">
                            <input class="custom-control-input" type="radio" id="st_baru" value="Baru"
                                wire:model="header_kedatangan.status_pasien">
                            <label for="st_baru" class="custom-control-label font-weight-normal">Baru</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" id="st_lama" value="Lama"
                                wire:model="header_kedatangan.status_pasien">
                            <label for="st_lama" class="custom-control-label font-weight-normal">Lama</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. RIWAYAT PENYAKIT --}}
        <div class="card card-outline card-info mb-3">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">Riwayat Penyakit</h6>
            </div>
            <div class="card-body py-2 text-sm">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Penyakit Sekarang" name="penyakit_sekarang"
                    wire:model="riwayat_penyakit.penyakit_sekarang" placeholder="Riwayat penyakit sekarang..." />

                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label class="font-weight-bold mb-1">Penyakit Dahulu</label>
                        <div class="d-flex mb-1">
                            <div class="custom-control custom-radio mr-3">
                                <input class="custom-control-input" type="radio" id="pd_tidak" value="Tidak Ada"
                                    wire:model.live="riwayat_penyakit.penyakit_dahulu">
                                <label for="pd_tidak" class="custom-control-label font-weight-normal">Tidak Ada</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" id="pd_ada" value="Ada"
                                    wire:model.live="riwayat_penyakit.penyakit_dahulu">
                                <label for="pd_ada" class="custom-control-label font-weight-normal">Ada</label>
                            </div>
                        </div>
                        @if (($riwayat_penyakit['penyakit_dahulu'] ?? '') === 'Ada')
                            <input type="text" class="form-control form-control-sm mb-1" wire:model="riwayat_penyakit.penyakit_dahulu_ket"
                                placeholder="Sebutkan penyakit dahulu...">
                        @endif
                        <input type="text" class="form-control form-control-sm" wire:model="riwayat_penyakit.dokter_merawat"
                            placeholder="Dokter yang merawat...">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label class="font-weight-bold mb-1">Riwayat Alergi</label>
                        <div class="d-flex mb-1">
                            <div class="custom-control custom-radio mr-3">
                                <input class="custom-control-input" type="radio" id="ra_tidak" value="Tidak Ada"
                                    wire:model.live="riwayat_penyakit.alergi">
                                <label for="ra_tidak" class="custom-control-label font-weight-normal">Tidak Ada</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" id="ra_ada" value="Ada"
                                    wire:model.live="riwayat_penyakit.alergi">
                                <label for="ra_ada" class="custom-control-label font-weight-normal">Ada</label>
                            </div>
                        </div>
                        @if (($riwayat_penyakit['alergi'] ?? '') === 'Ada')
                            <input type="text" class="form-control form-control-sm mb-1" wire:model="riwayat_penyakit.alergi_ket"
                                placeholder="Sebutkan alergi...">
                        @endif
                        <small class="text-danger font-italic">* Bila ada reaksi alergi pasang PIN warna merah</small>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label class="font-weight-bold mb-1">Riwayat Pengobatan Sebelumnya</label>
                        <div class="d-flex mb-1">
                            <div class="custom-control custom-radio mr-3">
                                <input class="custom-control-input" type="radio" id="rp_tidak" value="Tidak Ada"
                                    wire:model.live="riwayat_penyakit.pengobatan_sebelumnya">
                                <label for="rp_tidak" class="custom-control-label font-weight-normal">Tidak Ada</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" id="rp_ada" value="Ada"
                                    wire:model.live="riwayat_penyakit.pengobatan_sebelumnya">
                                <label for="rp_ada" class="custom-control-label font-weight-normal">Ada</label>
                            </div>
                        </div>
                        @if (($riwayat_penyakit['pengobatan_sebelumnya'] ?? '') === 'Ada')
                            <input type="text" class="form-control form-control-sm mb-1" wire:model="riwayat_penyakit.pengobatan_ket"
                                placeholder="Sebutkan obat sebelumnya...">
                        @endif
                        <small class="text-muted font-italic">* Bila "Ada" obat dicatat dalam form rekonsiliasi</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. PENGKAJIAN FISIK --}}
        <div class="card card-outline card-info mb-3">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">Pengkajian Fisik</h6>
            </div>
            <div class="card-body py-2 text-sm">
                {{-- A. Keadaan Umum --}}
                <label class="font-weight-bold text-primary mb-1">A. Keadaan Umum</label>
                <div class="row mb-2">
                    <div class="col-md-2 col-6">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">TD</span></div>
                            <input type="text" class="form-control" wire:model="pengkajian_fisik.td" placeholder="120/80">
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">Nadi</span></div>
                            <input type="text" class="form-control" wire:model="pengkajian_fisik.nadi" placeholder="80">
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">RR</span></div>
                            <input type="text" class="form-control" wire:model="pengkajian_fisik.rr" placeholder="20">
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">Suhu</span></div>
                            <input type="text" class="form-control" wire:model="pengkajian_fisik.suhu" placeholder="36.5">
                            <div class="input-group-append"><span class="input-group-text">&deg;C</span></div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">SpO2</span></div>
                            <input type="text" class="form-control" wire:model="pengkajian_fisik.spo2" placeholder="98">
                            <div class="input-group-append"><span class="input-group-text">%</span></div>
                        </div>
                    </div>
                </div>

                {{-- Airway & Breathing --}}
                <div class="border-top pt-2 mt-2">
                    <div class="form-group row mb-1">
                        <label class="col-md-2 font-weight-bold">Air way</label>
                        <div class="col-md-10 d-flex flex-wrap">
                            @foreach (['Bebas', 'Sumbatan', 'Snoring', 'Crowing'] as $opt)
                                <div class="custom-control custom-checkbox mr-3">
                                    <input class="custom-control-input" type="checkbox" id="aw_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.airway">
                                    <label for="aw_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <label class="font-weight-bold text-primary mb-1">Breathing</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <strong>Pengembangan Paru:</strong>
                                @foreach (['Simetris', 'Asimetris'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline ml-2">
                                        <input class="custom-control-input" type="radio" id="pp_{{ $loop->index }}"
                                            value="{{ $opt }}" wire:model="pengkajian_fisik.pengembangan_paru">
                                        <label for="pp_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mb-1">
                                <strong>Pola Napas:</strong>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Dispneu', 'Apneu', 'Orthopneu', 'Bradipneu', 'Tachipneu'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="pn_{{ $loop->index }}"
                                                value="{{ $opt }}" wire:model="pengkajian_fisik.pola_napas">
                                            <label for="pn_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <strong>Suara Napas:</strong>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Wheezing', 'Stridor', 'Ronchi', 'Vesikuler'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="sn_{{ $loop->index }}"
                                                value="{{ $opt }}" wire:model="pengkajian_fisik.suara_napas">
                                            <label for="sn_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <strong class="mr-2">Krepitasi:</strong>
                                @foreach (['Tidak', 'Ya'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="kr_{{ $loop->index }}"
                                            value="{{ $opt }}" wire:model.live="pengkajian_fisik.krepitasi">
                                        <label for="kr_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                                @if (($pengkajian_fisik['krepitasi'] ?? '') === 'Ya')
                                    <input type="text" class="form-control form-control-sm ml-2" style="max-width: 180px;"
                                        wire:model="pengkajian_fisik.krepitasi_ket" placeholder="Lokasi...">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Circulation --}}
                <div class="border-top pt-2 mt-2">
                    <label class="font-weight-bold text-primary mb-1">Circulation</label>
                    <div class="row">
                        <div class="col-md-4 mb-1">
                            <strong>Irama Nadi:</strong>
                            @foreach (['Teratur', 'Tidak Teratur'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="in_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.irama_nadi">
                                    <label for="in_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-4 mb-1">
                            <strong>Denyut Nadi:</strong>
                            @foreach (['Lemah', 'Kuat'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="dn_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.denyut_nadi">
                                    <label for="dn_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-4 mb-1">
                            <strong>Akral:</strong>
                            @foreach (['Hangat', 'Dingin'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="ak_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.akral">
                                    <label for="ak_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-4 mb-1">
                            <strong>Kulit/Mukosa:</strong>
                            @foreach (['Normal', 'Pucat'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="km_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.kulit_mukosa">
                                    <label for="km_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-4 mb-1">
                            <strong>Warna Kulit:</strong>
                            @foreach (['Kemerahan', 'Sianosis', 'Pucat'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="wk_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.warna_kulit">
                                    <label for="wk_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-4 mb-1">
                            <strong>Turgor Kulit:</strong>
                            @foreach (['Baik', 'Sedang', 'Buruk'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="tk_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.turgor_kulit">
                                    <label for="tk_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-6 mb-1 d-flex align-items-center">
                            <strong class="mr-2">Perdarahan / kehilangan cairan:</strong>
                            @foreach (['Tidak', 'Ada'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="pr_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.perdarahan">
                                    <label for="pr_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['perdarahan'] ?? '') === 'Ada')
                                <input type="text" class="form-control form-control-sm ml-1" style="max-width: 150px;"
                                    wire:model="pengkajian_fisik.perdarahan_ket" placeholder="Keterangan...">
                            @endif
                        </div>
                        <div class="col-md-6 mb-1">
                            <strong>Pengisian Kapiler:</strong>
                            @foreach (['< 3 detik', '> 3 detik'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="pk_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.pengisian_kapiler">
                                    <label for="pk_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-12 mb-1 d-flex flex-wrap align-items-center">
                            <strong class="mr-2">Edema:</strong>
                            @foreach (['Tidak', 'Ya'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="ed_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.edema">
                                    <label for="ed_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['edema'] ?? '') === 'Ya')
                                @foreach (['Muka', 'Tungkai Bawah', 'Tungkai Atas', 'Seluruh Tubuh'] as $lok)
                                    <div class="custom-control custom-checkbox custom-control-inline ml-2">
                                        <input class="custom-control-input" type="checkbox" id="edl_{{ $loop->index }}"
                                            value="{{ $lok }}" wire:model="pengkajian_fisik.edema_lokasi">
                                        <label for="edl_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $lok }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="col-md-4 mb-1">
                            <strong>Distensi Vena Jugularis:</strong>
                            @foreach (['Ada', 'Tidak'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="dvj_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.distensi_vena_jugularis">
                                    <label for="dvj_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-4 mb-1">
                            <strong>Bunyi Dada:</strong>
                            @foreach (['B.J. 1', 'B.J. 2', 'Gallop', 'Murmur'] as $opt)
                                <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                    <input class="custom-control-input" type="checkbox" id="bd_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.bunyi_dada">
                                    <label for="bd_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-4 mb-1">
                            <strong>Denyut Jantung:</strong>
                            @foreach (['Teratur', 'Kuat', 'Lemah', 'Tidak Teratur'] as $opt)
                                <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                    <input class="custom-control-input" type="checkbox" id="dj_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.denyut_jantung">
                                    <label for="dj_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Disability / Neurologi --}}
                <div class="border-top pt-2 mt-2">
                    <label class="font-weight-bold text-primary mb-1">Disability / Neurologi</label>
                    <div class="row">
                        <div class="col-md-6 mb-1">
                            <strong>Kesadaran:</strong>
                            @foreach (['CM', 'Apatis', 'Somnolen', 'Sopor', 'Koma'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="ksd_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.kesadaran">
                                    <label for="ksd_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-6 mb-1">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend"><span class="input-group-text">GCS</span></div>
                                <input type="text" class="form-control" wire:model="pengkajian_fisik.gcs_total" placeholder="Total">
                                <div class="input-group-prepend"><span class="input-group-text">E</span></div>
                                <input type="text" class="form-control" wire:model="pengkajian_fisik.gcs_e" placeholder="4">
                                <div class="input-group-prepend"><span class="input-group-text">M</span></div>
                                <input type="text" class="form-control" wire:model="pengkajian_fisik.gcs_m" placeholder="6">
                                <div class="input-group-prepend"><span class="input-group-text">V</span></div>
                                <input type="text" class="form-control" wire:model="pengkajian_fisik.gcs_v" placeholder="5">
                            </div>
                        </div>
                        <div class="col-md-3 mb-1">
                            <strong>Gelisah:</strong>
                            @foreach (['Tidak', 'Ya'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="gls_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.gelisah">
                                    <label for="gls_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-3 mb-1">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend"><span class="input-group-text">Reflek Cahaya</span></div>
                                <input type="text" class="form-control" wire:model="pengkajian_fisik.reflek_cahaya" placeholder="+ / +">
                            </div>
                        </div>
                        <div class="col-md-6 mb-1 d-flex align-items-center">
                            <strong class="mr-2">Pupil:</strong>
                            @foreach (['Isokor', 'Anisokor', 'Medriasis'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="ppl_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.pupil">
                                    <label for="ppl_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            <input type="text" class="form-control form-control-sm ml-1" style="max-width: 110px;"
                                wire:model="pengkajian_fisik.pupil_ukuran" placeholder="... / ... mm">
                        </div>
                        <div class="col-md-4 mb-1 d-flex align-items-center">
                            <strong class="mr-2">Kejang:</strong>
                            @foreach (['Tidak', 'Ya'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="kj_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.kejang">
                                    <label for="kj_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['kejang'] ?? '') === 'Ya')
                                <input type="text" class="form-control form-control-sm ml-1" style="max-width: 90px;"
                                    wire:model="pengkajian_fisik.kejang_kali" placeholder="... kali">
                            @endif
                        </div>
                        <div class="col-md-4 mb-1 d-flex align-items-center">
                            <strong class="mr-2">Hemiparese:</strong>
                            @foreach (['Tidak', 'Ya'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="hm_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.hemiparese">
                                    <label for="hm_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['hemiparese'] ?? '') === 'Ya')
                                <input type="text" class="form-control form-control-sm ml-1" style="max-width: 120px;"
                                    wire:model="pengkajian_fisik.hemiparese_di" placeholder="di...">
                            @endif
                        </div>
                        <div class="col-md-4 mb-1 d-flex align-items-center">
                            <strong class="mr-2">Plegi:</strong>
                            @foreach (['Tidak', 'Ya'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="plg_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.plegi">
                                    <label for="plg_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['plegi'] ?? '') === 'Ya')
                                <input type="text" class="form-control form-control-sm ml-1" style="max-width: 120px;"
                                    wire:model="pengkajian_fisik.plegi_di" placeholder="di...">
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Exposure, Abdomen & Eliminasi --}}
                <div class="border-top pt-2 mt-2">
                    <label class="font-weight-bold text-primary mb-1">Exposure, Abdomen &amp; Eliminasi</label>
                    <div class="row">
                        <div class="col-md-6 mb-1 d-flex align-items-center">
                            <strong class="mr-2">Jejas:</strong>
                            @foreach (['Tidak', 'Ada'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="jjs_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.jejas">
                                    <label for="jjs_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['jejas'] ?? '') === 'Ada')
                                <input type="text" class="form-control form-control-sm ml-1" wire:model="pengkajian_fisik.jejas_di" placeholder="di...">
                            @endif
                        </div>
                        <div class="col-md-6 mb-1 d-flex align-items-center">
                            <strong class="mr-2">Hematom:</strong>
                            @foreach (['Tidak', 'Ada'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="htm_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.hematom">
                                    <label for="htm_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['hematom'] ?? '') === 'Ada')
                                <input type="text" class="form-control form-control-sm ml-1" wire:model="pengkajian_fisik.hematom_di" placeholder="di...">
                            @endif
                        </div>
                        <div class="col-md-6 mb-1 d-flex flex-wrap align-items-center">
                            <strong class="mr-2">Fraktur:</strong>
                            @foreach (['Tidak', 'Ada'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="frk_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.fraktur">
                                    <label for="frk_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['fraktur'] ?? '') === 'Ada')
                                <input type="text" class="form-control form-control-sm mx-1" style="max-width: 140px;"
                                    wire:model="pengkajian_fisik.fraktur_di" placeholder="di...">
                                @foreach (['Tertutup', 'Terbuka'] as $ft)
                                    <div class="custom-control custom-checkbox custom-control-inline">
                                        <input class="custom-control-input" type="checkbox" id="ft_{{ $loop->index }}"
                                            value="{{ $ft }}" wire:model="pengkajian_fisik.fraktur_tipe">
                                        <label for="ft_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $ft }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="col-md-6 mb-1 d-flex flex-wrap align-items-center">
                            <strong class="mr-2">Luka:</strong>
                            @foreach (['Tidak', 'Ada'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="lk_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.luka">
                                    <label for="lk_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['luka'] ?? '') === 'Ada')
                                <input type="text" class="form-control form-control-sm mx-1" style="max-width: 130px;"
                                    wire:model="pengkajian_fisik.luka_di" placeholder="di...">
                                @foreach (['Kotor', 'Bersih', 'Combustio'] as $jl)
                                    <div class="custom-control custom-checkbox custom-control-inline">
                                        <input class="custom-control-input" type="checkbox" id="jl_{{ $loop->index }}"
                                            value="{{ $jl }}" wire:model="pengkajian_fisik.luka_jenis">
                                        <label for="jl_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $jl }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="col-md-12 mb-1 d-flex align-items-center">
                            <strong class="mr-2">Deformitas:</strong>
                            @foreach (['Tidak', 'Ada'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="dfm_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model.live="pengkajian_fisik.deformitas">
                                    <label for="dfm_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($pengkajian_fisik['deformitas'] ?? '') === 'Ada')
                                <input type="text" class="form-control form-control-sm ml-1" style="max-width: 220px;"
                                    wire:model="pengkajian_fisik.deformitas_di" placeholder="di...">
                            @endif
                        </div>

                        <div class="col-md-9 mb-1">
                            <strong>Abdomen:</strong>
                            <div class="d-flex flex-wrap">
                                @foreach (['Supel', 'Asites', 'Tegang', 'Hepar Teraba', 'Hepar Tidak Teraba', 'Lien Teraba', 'Lien Tidak Teraba', 'Tympani', 'Hipertympani'] as $opt)
                                    <div class="custom-control custom-checkbox mr-3">
                                        <input class="custom-control-input" type="checkbox" id="abd_{{ $loop->index }}"
                                            value="{{ $opt }}" wire:model="pengkajian_fisik.abdomen">
                                        <label for="abd_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-3 mb-1">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend"><span class="input-group-text">Bising Usus</span></div>
                                <input type="text" class="form-control" wire:model="pengkajian_fisik.bising_usus" placeholder="12">
                                <div class="input-group-append"><span class="input-group-text">x/mnt</span></div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-1 d-flex flex-wrap align-items-center">
                            <strong class="mr-2">Eliminasi BAB:</strong>
                            @foreach (['Keras', 'Lembek', 'Cair'] as $opt)
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input class="custom-control-input" type="checkbox" id="bab_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.bab">
                                    <label for="bab_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            <input type="text" class="form-control form-control-sm ml-1" style="max-width: 90px;"
                                wire:model="pengkajian_fisik.bab_frekuensi" placeholder="... x/hari">
                        </div>
                        <div class="col-md-6 mb-1 d-flex flex-wrap align-items-center">
                            <strong class="mr-2">Eliminasi BAK:</strong>
                            @foreach (['Lancar', 'Tidak lancar', 'Sakit saat BAK', 'Distensi kandung kemih'] as $opt)
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input class="custom-control-input" type="checkbox" id="bak_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="pengkajian_fisik.bak">
                                    <label for="bak_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. DEATH ON ARRIVAL & SKRINING GIZI --}}
        <div class="row">
            <div class="col-md-5">
                <div class="card card-outline card-secondary mb-3">
                    <div class="card-header py-1">
                        <h6 class="card-title text-sm font-weight-bold mb-0">Death On Arrival (DOA)</h6>
                    </div>
                    <div class="card-body py-2 text-sm">
                        <div class="mb-2">
                            <strong>Tanda Kehidupan:</strong>
                            @foreach (['Denyut Nadi (-)', 'Reflek cahaya (-)', 'EKG Asystole'] as $opt)
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="doa_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="doa.tanda_kehidupan">
                                    <label for="doa_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">Jam Penentuan Kematian</span></div>
                            <input type="time" class="form-control" wire:model="doa.jam_kematian">
                            <div class="input-group-append"><span class="input-group-text">WIB</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card card-outline card-info mb-3">
                    <div class="card-header py-1">
                        <h6 class="card-title text-sm font-weight-bold mb-0">Skrining Gizi</h6>
                    </div>
                    <div class="card-body py-2 text-sm">
                        <div class="row mb-2">
                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text">BB</span></div>
                                    <input type="number" step="0.1" class="form-control" wire:model.live="skrining_gizi.bb" placeholder="kg">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text">PB/TB</span></div>
                                    <input type="number" step="0.1" class="form-control" wire:model.live="skrining_gizi.tb" placeholder="cm">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text">IMT</span></div>
                                    <input type="text" class="form-control" wire:model="skrining_gizi.imt" readonly>
                                </div>
                            </div>
                        </div>
                        @foreach ([
                            'a' => 'a. Apakah klien tampak kurus ?',
                            'b' => 'b. Apakah terjadi kenaikan atau penurunan berat badan 1 bulan terakhir?',
                            'c' => 'c. Apakah asupan makanan menurun yang dikarenakan penurunan nafsu makan?',
                        ] as $key => $q)
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span>{{ $q }}</span>
                                <div class="text-nowrap ml-2">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="sg_{{ $key }}_ya"
                                            value="Ya" wire:model.live="skrining_gizi.{{ $key }}">
                                        <label for="sg_{{ $key }}_ya" class="custom-control-label font-weight-normal">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="sg_{{ $key }}_tidak"
                                            value="Tidak" wire:model.live="skrining_gizi.{{ $key }}">
                                        <label for="sg_{{ $key }}_tidak" class="custom-control-label font-weight-normal">Tidak</label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="input-group input-group-sm mt-2">
                            <div class="input-group-prepend"><span class="input-group-text">Hasil Skrining</span></div>
                            <input type="text" class="form-control" wire:model="skrining_gizi.hasil"
                                placeholder="Jika salah satu jawaban 'Ya' konsultasi Gizi">
                        </div>
                        <div class="input-group input-group-sm mt-2">
                            <div class="input-group-prepend"><span class="input-group-text">BSA Anak (Mosteller)</span></div>
                            <input type="text" class="form-control" wire:model="bsa_anak" placeholder="m²">
                            <div class="input-group-append"><span class="input-group-text">m²</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4B. SKRINING BATUK & RISIKO LUKA DECUBITUS (SATUSEHAT) --}}
        <div class="row mb-3">
            <div class="col-md-8">
                <div class="card card-outline card-info h-100 mb-0">
                    <div class="card-header py-1">
                        <h6 class="card-title text-sm font-weight-bold mb-0">Skrining Batuk / TB (SatuSehat)</h6>
                    </div>
                    <div class="card-body py-2 text-sm">
                        @foreach ([
                            'demam' => 'Riwayat Demam',
                            'keringat_malam' => 'Berkeringat pada Malam Hari Tanpa Aktivitas',
                            'daerah_wabah' => 'Riwayat Bepergian dari Daerah Wabah',
                            'obat_jangka_panjang' => 'Riwayat Pemakaian Obat Jangka Panjang',
                            'bb_turun' => 'Riwayat BB Turun Tanpa Sebab yang Diketahui',
                        ] as $key => $label)
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span>{{ $label }}</span>
                                <div class="text-nowrap ml-2">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="sb_{{ $key }}_ya"
                                            value="Ya" wire:model="skrining_batuk.{{ $key }}">
                                        <label for="sb_{{ $key }}_ya" class="custom-control-label font-weight-normal">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="sb_{{ $key }}_tidak"
                                            value="Tidak" wire:model="skrining_batuk.{{ $key }}">
                                        <label for="sb_{{ $key }}_tidak" class="custom-control-label font-weight-normal">Tidak</label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-outline card-info h-100 mb-0">
                    <div class="card-header py-1">
                        <h6 class="card-title text-sm font-weight-bold mb-0">Risiko Luka Decubitus</h6>
                    </div>
                    <div class="card-body py-2 text-sm">
                        <div class="custom-control custom-radio mb-2">
                            <input class="custom-control-input" type="radio" id="decubitus_tidak" value="0"
                                wire:model="risiko_decubitus">
                            <label for="decubitus_tidak" class="custom-control-label font-weight-normal">Tidak Berisiko</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" id="decubitus_ya" value="1"
                                wire:model="risiko_decubitus">
                            <label for="decubitus_ya" class="custom-control-label font-weight-normal">Ya, Berisiko Luka Decubitus</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5. ASESMEN NYERI --}}
        <div class="card card-outline card-warning mb-3">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">Asesmen Nyeri</h6>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="d-flex align-items-center mb-2">
                    <strong class="mr-3">Nyeri :</strong>
                    @foreach (['Ya', 'Tidak'] as $opt)
                        <div class="custom-control custom-radio custom-control-inline">
                            <input class="custom-control-input" type="radio" id="nyeri_{{ $loop->index }}"
                                value="{{ $opt }}" wire:model.live="asesmen_nyeri.nyeri">
                            <label for="nyeri_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                        </div>
                    @endforeach
                </div>

                @if (($asesmen_nyeri['nyeri'] ?? 'Tidak') === 'Ya')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <strong>Onset:</strong>
                                <input type="text" class="form-control form-control-sm d-inline-block ml-1" style="max-width: 180px;"
                                    wire:model="asesmen_nyeri.onset_kapan" placeholder="Mulai kapan...">
                                @foreach (['Mendadak / Akut', 'Bertahap'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline ml-2">
                                        <input class="custom-control-input" type="radio" id="ons_{{ $loop->index }}"
                                            value="{{ $opt }}" wire:model="asesmen_nyeri.onset_sifat">
                                        <label for="ons_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mb-2">
                                <strong>Provokasi (Nyeri terasa saat):</strong>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Berubah posisi', 'Bernafas', 'Disentuh'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="prv_{{ $loop->index }}"
                                                value="{{ $opt }}" wire:model="asesmen_nyeri.provokasi">
                                            <label for="prv_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-2">
                                <strong>Quality (Dirasakan seperti):</strong>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Rasa berat', 'Rasa tertekan', 'Rasa teriris', 'Tumpul', 'Tajam / seperti tertusuk jarum', 'Panas / terbakar'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="ql_{{ $loop->index }}"
                                                value="{{ $opt }}" wire:model="asesmen_nyeri.quality">
                                            <label for="ql_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <input type="text" class="form-control form-control-sm" wire:model="asesmen_nyeri.lokasi"
                                        placeholder="Region / Lokasi nyeri...">
                                </div>
                                <div class="col-md-6 d-flex align-items-center">
                                    <span class="mr-2">Menjalar:</span>
                                    @foreach (['Ya', 'Tidak'] as $opt)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input class="custom-control-input" type="radio" id="mjl_{{ $loop->index }}"
                                                value="{{ $opt }}" wire:model="asesmen_nyeri.menjalar">
                                            <label for="mjl_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-2">
                                <strong>Severity / Skala Nyeri (0 - 10):</strong>
                                <select class="form-control form-control-sm mt-1" wire:model="asesmen_nyeri.skala">
                                    <option value="">-- Pilih Skala Nyeri --</option>
                                    <option value="0">0 - Tidak sakit</option>
                                    <option value="1">1 - Nyeri Ringan</option>
                                    <option value="2">2 - Sedikit sakit (Nyeri Ringan)</option>
                                    <option value="3">3 - Nyeri Ringan</option>
                                    <option value="4">4 - Agak mengganggu (Nyeri Sedang)</option>
                                    <option value="5">5 - Nyeri Sedang</option>
                                    <option value="6">6 - Mengganggu aktivitas (Nyeri Sedang)</option>
                                    <option value="7">7 - Nyeri Berat</option>
                                    <option value="8">8 - Sangat mengganggu (Nyeri Berat)</option>
                                    <option value="9">9 - Nyeri Berat</option>
                                    <option value="10">10 - Tak tertahankan (Nyeri Berat)</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <strong>Usia 3 Bulan - 6 Tahun (Skor Tingkah Laku):</strong>
                                <select class="form-control form-control-sm mt-1" wire:model="asesmen_nyeri.skor_anak">
                                    <option value="">-- Pilih jika pasien anak 3 bln - 6 thn --</option>
                                    @foreach ($this->flaccOptions as $skor => $ket)
                                        <option value="{{ $skor }}">{{ $ket }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-1">
                                <strong>Treatment:</strong>
                                @foreach (['Kompres', 'Nafas dalam', 'Istirahat'] as $opt)
                                    <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                        <input class="custom-control-input" type="checkbox" id="trt_{{ $loop->index }}"
                                            value="{{ $opt }}" wire:model="asesmen_nyeri.treatment">
                                        <label for="trt_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mb-1">
                                <strong>Understanding (Efek nyeri):</strong>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Gangguan Tidur', 'Nafsu makan berkurang', 'Mual / muntah', 'Aktifitas terganggu', 'Emosi', 'Lainnya'] as $opt)
                                        <div class="custom-control custom-checkbox mr-2">
                                            <input class="custom-control-input" type="checkbox" id="und_{{ $loop->index }}"
                                                value="{{ $opt }}" wire:model="asesmen_nyeri.understanding">
                                            <label for="und_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <strong>Value (Hasil diharapkan):</strong>
                                @foreach (['Nyeri hilang', 'Nyeri Berkurang', 'Lainnya'] as $opt)
                                    <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                        <input class="custom-control-input" type="checkbox" id="val_{{ $loop->index }}"
                                            value="{{ $opt }}" wire:model="asesmen_nyeri.value">
                                        <label for="val_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- 6. PENILAIAN RISIKO JATUH & ASESMEN TAMBAHAN ANAK --}}
        <div class="row">
            <div class="col-md-6">
                <div class="card card-outline card-info mb-3">
                    <div class="card-header py-1">
                        <h6 class="card-title text-sm font-weight-bold mb-0">Penilaian Risiko Jatuh</h6>
                    </div>
                    <div class="card-body py-2 text-sm">
                        <strong>Penilaian Risiko Jatuh Dewasa</strong>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span>a. Cara berjalan tidak seimbang / sempoyongan</span>
                            <div class="text-nowrap ml-2">
                                @foreach (['Ya', 'Tidak'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="rjd_a_{{ $opt }}"
                                            value="{{ $opt }}" wire:model.live="risiko_jatuh.dewasa_a">
                                        <label for="rjd_a_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>b. Memegang pinggiran kursi/meja saat akan duduk</span>
                            <div class="text-nowrap ml-2">
                                @foreach (['Ya', 'Tidak'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="rjd_b_{{ $opt }}"
                                            value="{{ $opt }}" wire:model.live="risiko_jatuh.dewasa_b">
                                        <label for="rjd_b_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <strong>Penilaian Risiko Jatuh Anak</strong>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span>a. Riwayat jatuh yang ditempatkan di tempat tidur</span>
                            <div class="text-nowrap ml-2">
                                @foreach (['Ya', 'Tidak'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="rja_a_{{ $opt }}"
                                            value="{{ $opt }}" wire:model.live="risiko_jatuh.anak_a">
                                        <label for="rja_a_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>b. Pasien menggunakan obat penenang</span>
                            <div class="text-nowrap ml-2">
                                @foreach (['Ya', 'Tidak'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="rja_b_{{ $opt }}"
                                            value="{{ $opt }}" wire:model.live="risiko_jatuh.anak_b">
                                        <label for="rja_b_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="border-top pt-2 d-flex align-items-center">
                            <strong class="mr-3">Kesimpulan:</strong>
                            @foreach (['Resiko Rendah', 'Resiko Tinggi'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="rjk_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="risiko_jatuh.kesimpulan">
                                    <label for="rjk_{{ $loop->index }}"
                                        class="custom-control-label {{ $opt === 'Resiko Tinggi' ? 'text-danger font-weight-bold' : 'font-weight-normal' }}">
                                        {{ $opt }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-outline card-info mb-3">
                    <div class="card-header py-1">
                        <h6 class="card-title text-sm font-weight-bold mb-0">Asesmen Tambahan Pasien Anak</h6>
                    </div>
                    <div class="card-body py-2 text-sm">
                        <div class="row mb-1">
                            <div class="col-4"><input type="text" class="form-control form-control-sm" wire:model="asesmen_anak.anak_ke" placeholder="Anak ke / dari"></div>
                            <div class="col-4"><input type="text" class="form-control form-control-sm" wire:model="asesmen_anak.meninggal" placeholder="Meninggal"></div>
                            <div class="col-4"><input type="text" class="form-control form-control-sm" wire:model="asesmen_anak.abortus" placeholder="Abortus"></div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center mb-1">
                            <strong class="mr-2">Lahir:</strong>
                            @foreach (['ATerm', 'Prematur'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="lhr_{{ $opt }}"
                                        value="{{ $opt }}" wire:model="asesmen_anak.lahir_umur">
                                    <label for="lhr_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @foreach (['Spontan', 'Tindakan'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="lhrc_{{ $opt }}"
                                        value="{{ $opt }}" wire:model="asesmen_anak.lahir_cara">
                                    <label for="lhrc_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            <input type="text" class="form-control form-control-sm mt-1" wire:model="asesmen_anak.penolong"
                                placeholder="Oleh Dokter / Bidan...">
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">
                                <input type="text" class="form-control form-control-sm" wire:model="asesmen_anak.bb_lahir" placeholder="BB Lahir (Kg)">
                            </div>
                            <div class="col-6">
                                <input type="text" class="form-control form-control-sm" wire:model="asesmen_anak.pb_lahir" placeholder="Panjang Badan Lahir (cm)">
                            </div>
                        </div>
                        <div>
                            <strong class="mr-2">Imunisasi:</strong>
                            @foreach (['BCG', 'DPT', 'Polio', 'Hepatitis', 'Campak'] as $im)
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input class="custom-control-input" type="checkbox" id="im_{{ $im }}"
                                        value="{{ $im }}" wire:model="asesmen_anak.imunisasi">
                                    <label for="im_{{ $im }}" class="custom-control-label font-weight-normal">{{ $im }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 7. STATUS PSIKOLOGIS, SOSIAL EKONOMI, SPIRITUAL & BUDAYA --}}
        <div class="card card-outline card-info mb-3">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">Status Psikologis, Sosial Ekonomi, Spiritual &amp; Budaya</h6>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="mb-2 d-flex flex-wrap align-items-center">
                    <strong class="mr-2">Status Psikologis:</strong>
                    @foreach (['Tenang', 'Cemas', 'Takut', 'Marah', 'Sedih', 'Lain-lain'] as $opt)
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input class="custom-control-input" type="checkbox" id="psi_{{ $loop->index }}"
                                value="{{ $opt }}" wire:model.live="psikososial_spiritual.psikologis">
                            <label for="psi_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                        </div>
                    @endforeach
                    @if (in_array('Lain-lain', $psikososial_spiritual['psikologis'] ?? []))
                        <input type="text" class="form-control form-control-sm ml-2" style="max-width: 200px;"
                            wire:model="psikososial_spiritual.psikologis_lain" placeholder="Sebutkan...">
                    @endif
                </div>

                <div class="row border-top pt-2">
                    <div class="col-md-4 mb-1">
                        <strong>Status Pernikahan:</strong><br>
                        @foreach (['Single', 'Menikah', 'Janda / Duda'] as $opt)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input" type="radio" id="nikah_{{ $loop->index }}"
                                    value="{{ $opt }}" wire:model="psikososial_spiritual.pernikahan">
                                <label for="nikah_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="col-md-4 mb-1">
                        <strong>Pekerjaan:</strong><br>
                        @foreach (['PNS', 'Swasta', 'TNI / POLRI', 'Pedagang', 'Lainnya'] as $opt)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input" type="radio" id="pkj_{{ $loop->index }}"
                                    value="{{ $opt }}" wire:model="psikososial_spiritual.pekerjaan">
                                <label for="pkj_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="col-md-4 mb-1">
                        <strong>Cara Pembiayaan:</strong><br>
                        @foreach (['Umum/Sendiri', 'Perusahaan', 'Asuransi', 'BPJS', 'Jasa Raharja', 'Penjamin Lain'] as $opt)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input" type="radio" id="pby_{{ $loop->index }}"
                                    value="{{ $opt }}" wire:model="psikososial_spiritual.pembiayaan">
                                <label for="pby_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="row border-top pt-2 mt-1">
                    <div class="col-md-4">
                        <input type="text" class="form-control form-control-sm" wire:model="psikososial_spiritual.agama"
                            placeholder="Agama / keyakinan yang dianut...">
                    </div>
                    <div class="col-md-4 d-flex align-items-center">
                        <span class="mr-2">Agama penting dlm kehidupan:</span>
                        @foreach (['Ya', 'Tidak'] as $opt)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input" type="radio" id="agp_{{ $opt }}"
                                    value="{{ $opt }}" wire:model="psikososial_spiritual.agama_penting">
                                <label for="agp_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="col-md-4 d-flex align-items-center">
                        <span class="mr-2">Sakit mengganggu ibadah:</span>
                        @foreach (['Ya', 'Tidak'] as $opt)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input" type="radio" id="agg_{{ $opt }}"
                                    value="{{ $opt }}" wire:model="psikososial_spiritual.ganggu_ibadah">
                                <label for="agg_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="col-md-12 mt-2">
                        <strong class="mr-2">Nilai-nilai budaya &amp; keyakinan yang diyakini:</strong>
                        @foreach (['Modern', 'Moderat', 'Konvensional', 'Tidak ada nilai-nilai budaya yang di yakini'] as $opt)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input" type="radio" id="bdy_{{ $loop->index }}"
                                    value="{{ $opt }}" wire:model="psikososial_spiritual.budaya">
                                <label for="bdy_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- 8. ASESMEN FUNGSIONAL & KESIAPAN EDUKASI --}}
        <div class="row">
            <div class="col-md-6">
                <div class="card card-outline card-info mb-3">
                    <div class="card-header py-1">
                        <h6 class="card-title text-sm font-weight-bold mb-0">Asesmen Fungsional</h6>
                    </div>
                    <div class="card-body py-2 text-sm">
                        <div class="mb-1">
                            <strong>a. Sensorik - Penglihatan:</strong>
                            @foreach (['Normal', 'Kabur', 'Kacamata', 'Lensa Kontak'] as $opt)
                                <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                    <input class="custom-control-input" type="checkbox" id="fpg_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="asesmen_fungsional.penglihatan">
                                    <label for="fpg_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="mb-1">
                            <strong>Penciuman:</strong>
                            @foreach (['Normal', 'Tidak'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="fpc_{{ $opt }}"
                                        value="{{ $opt }}" wire:model="asesmen_fungsional.penciuman">
                                    <label for="fpc_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="mb-1">
                            <strong>Pendengaran:</strong>
                            @foreach (['Normal', 'Tuli Kanan / Kiri', 'Alat Bantu Dengar Kanan/Kiri'] as $opt)
                                <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                    <input class="custom-control-input" type="checkbox" id="fpd_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="asesmen_fungsional.pendengaran">
                                    <label for="fpd_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="mb-1">
                            <strong>b. Kognitif:</strong>
                            @foreach (['Normal', 'Pelupa', 'Bingung', 'Tidak Dapat Dimengerti'] as $opt)
                                <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                    <input class="custom-control-input" type="checkbox" id="fkg_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="asesmen_fungsional.kognitif">
                                    <label for="fkg_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="mb-1">
                            <strong>c. Motorik - Aktifitas Sehari-hari:</strong>
                            @foreach (['Mandiri', 'Bantuan Minimal', 'Bantuan', 'Ketergantungan Total'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="fmk_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="asesmen_fungsional.aktivitas">
                                    <label for="fmk_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div>
                            <strong>Berjalan:</strong>
                            @foreach (['Tidak ada Kesulitan', 'Perlu Bantuan', 'Sering Jatuh', 'Kelumpuhan'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="fbj_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="asesmen_fungsional.berjalan">
                                    <label for="fbj_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-outline card-info mb-3">
                    <div class="card-header py-1">
                        <h6 class="card-title text-sm font-weight-bold mb-0">Kesiapan Penerimaan Edukasi</h6>
                    </div>
                    <div class="card-body py-2 text-sm">
                        <div class="row mb-1">
                            <div class="col-6">
                                <strong>Perlu Penterjemah:</strong>
                                @foreach (['Ya', 'Tidak'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline ml-1">
                                        <input class="custom-control-input" type="radio" id="ept_{{ $opt }}"
                                            value="{{ $opt }}" wire:model="edukasi.penterjemah">
                                        <label for="ept_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-6">
                                <strong>Baca &amp; Tulis:</strong>
                                @foreach (['Bisa', 'Tidak'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline ml-1">
                                        <input class="custom-control-input" type="radio" id="ebt_{{ $opt }}"
                                            value="{{ $opt }}" wire:model="edukasi.baca_tulis">
                                        <label for="ebt_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-1">
                            <strong>Bahasa:</strong>
                            @foreach (['Indonesia', 'Daerah', 'Asing'] as $opt)
                                <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                    <input class="custom-control-input" type="checkbox" id="ebh_{{ $opt }}"
                                        value="{{ $opt }}" wire:model="edukasi.bahasa">
                                    <label for="ebh_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            <input type="text" class="form-control form-control-sm d-inline-block ml-1" style="max-width: 150px;"
                                wire:model="edukasi.bahasa_ket" placeholder="Daerah/Asing...">
                        </div>
                        <div class="mb-1">
                            <strong>Pendidikan:</strong>
                            @foreach (['Tidak Sekolah', 'SD', 'SMP', 'SMA', 'Perguruan Tinggi'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="epd_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="edukasi.pendidikan">
                                    <label for="epd_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="mb-1">
                            <strong>Hambatan Belajar:</strong>
                            @foreach (['Ada', 'Tidak'] as $opt)
                                <div class="custom-control custom-radio custom-control-inline ml-1">
                                    <input class="custom-control-input" type="radio" id="ehb_{{ $opt }}"
                                        value="{{ $opt }}" wire:model.live="edukasi.hambatan">
                                    <label for="ehb_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                            @if (($edukasi['hambatan'] ?? '') === 'Ada')
                                <div class="d-flex flex-wrap mt-1 pl-2 border-left">
                                    @foreach (['Pendengaran', 'Penglihatan', 'Emosi', 'Bicara', 'Motivasi Kurang/Buruk', 'Memori Hilang', 'Fisik Lemah', 'Alkoholik', 'Secara Fisiologis Tidak Mampu Belajar'] as $hb)
                                        <div class="custom-control custom-checkbox mr-2">
                                            <input class="custom-control-input" type="checkbox" id="ehbl_{{ $loop->index }}"
                                                value="{{ $hb }}" wire:model="edukasi.hambatan_list">
                                            <label for="ehbl_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $hb }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="row mb-1">
                            <div class="col-6">
                                <strong>Cara Edukasi:</strong>
                                @foreach (['Lisan', 'Tulisan'] as $opt)
                                    <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                        <input class="custom-control-input" type="checkbox" id="ecr_{{ $opt }}"
                                            value="{{ $opt }}" wire:model="edukasi.cara_edukasi">
                                        <label for="ecr_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-6">
                                <strong>Bersedia Informasi:</strong>
                                @foreach (['Ya', 'Tidak'] as $opt)
                                    <div class="custom-control custom-radio custom-control-inline ml-1">
                                        <input class="custom-control-input" type="radio" id="ebs_{{ $opt }}"
                                            value="{{ $opt }}" wire:model="edukasi.kesediaan">
                                        <label for="ebs_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <strong>Kebutuhan Edukasi:</strong>
                            @foreach (['Minum Obat Teratur', 'Kebersihan/Perawatan Luka', 'Diet', 'Lainnya'] as $opt)
                                <div class="custom-control custom-checkbox custom-control-inline ml-1">
                                    <input class="custom-control-input" type="checkbox" id="ekb_{{ $loop->index }}"
                                        value="{{ $opt }}" wire:model="edukasi.kebutuhan_edukasi">
                                    <label for="ekb_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 9. MASALAH KEPERAWATAN --}}
        <div class="card card-outline card-info mb-3">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">Masalah Keperawatan</h6>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="row">
                    @foreach ($this->masalahOptions as $masalah)
                        <div class="col-md-4 col-sm-6">
                            <div class="custom-control custom-checkbox my-1">
                                <input class="custom-control-input" type="checkbox" id="mk_{{ $loop->index }}"
                                    value="{{ $masalah }}" wire:model="masalah_keperawatan">
                                <label for="mk_{{ $loop->index }}" class="custom-control-label font-weight-normal">
                                    {{ $masalah }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 10. IMPLEMENTASI KEPERAWATAN --}}
        <div class="card card-outline card-info mb-3">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">Implementasi Keperawatan</h6>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="row">
                    @foreach ($this->implementasiOptions as $key => $label)
                        <div class="col-md-6 mb-2">
                            <div class="d-flex align-items-start">
                                <input type="time" class="form-control form-control-sm mr-2" style="width: 105px;"
                                    wire:model="implementasi_keperawatan.{{ $key }}.jam">
                                <div class="custom-control custom-checkbox flex-grow-1">
                                    <input class="custom-control-input" type="checkbox" id="imp_{{ $key }}"
                                        wire:model="implementasi_keperawatan.{{ $key }}.checked">
                                    <label for="imp_{{ $key }}" class="custom-control-label font-weight-normal">
                                        {{ $label }}
                                    </label>
                                    @if (in_array($key, ['oksigen', 'lainnya']))
                                        <input type="text" class="form-control form-control-sm mt-1"
                                            wire:model="implementasi_keperawatan.{{ $key }}.keterangan"
                                            placeholder="{{ $key === 'oksigen' ? 'Jumlah liter/menit...' : 'Keterangan lainnya...' }}">
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 11. TINDAKAN KOLABORASI --}}
        <div class="card card-outline card-info mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">Tindakan Kolaborasi (Obat / Infus &amp; Tindakan)</h6>
                <button type="button" wire:click="tambahBarisObat" class="btn btn-xs btn-primary">
                    <i class="fas fa-plus"></i> Tambah Baris Obat/Infus
                </button>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 100px;">Jam</th>
                                <th>Nama Obat / Infus</th>
                                <th style="width: 110px;">Dosis</th>
                                <th style="width: 100px;">Rute</th>
                                <th style="width: 140px;">Diperiksa Oleh</th>
                                <th style="width: 140px;">Diberikan Oleh</th>
                                <th style="width: 40px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tindakan_kolaborasi_obat as $idx => $row)
                                <tr>
                                    <td><input type="time" class="form-control form-control-sm" wire:model="tindakan_kolaborasi_obat.{{ $idx }}.jam"></td>
                                    <td><input type="text" class="form-control form-control-sm" wire:model="tindakan_kolaborasi_obat.{{ $idx }}.nama_obat" placeholder="Nama obat / cairan..."></td>
                                    <td><input type="text" class="form-control form-control-sm" wire:model="tindakan_kolaborasi_obat.{{ $idx }}.dosis" placeholder="Dosis"></td>
                                    <td><input type="text" class="form-control form-control-sm" wire:model="tindakan_kolaborasi_obat.{{ $idx }}.rute" placeholder="IV/IM/PO"></td>
                                    <td><input type="text" class="form-control form-control-sm" wire:model="tindakan_kolaborasi_obat.{{ $idx }}.diperiksa_oleh" placeholder="Nama"></td>
                                    <td><input type="text" class="form-control form-control-sm" wire:model="tindakan_kolaborasi_obat.{{ $idx }}.diberikan_oleh" placeholder="Nama"></td>
                                    <td class="text-center align-middle">
                                        <button type="button" wire:click="hapusBarisObat({{ $idx }})" class="btn btn-xs btn-danger">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border rounded p-2 bg-light">
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend"><span class="input-group-text">Jam Tindakan</span></div>
                                <input type="time" class="form-control" wire:model="tindakan_kolaborasi_tindakan.jam">
                            </div>
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm" wire:model="tindakan_kolaborasi_tindakan.keterangan"
                                placeholder="Keterangan (misal: hasil ATS/Skin Test, jumlah jahitan, dll)...">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" wire:model="tindakan_kolaborasi_tindakan.petugas"
                                placeholder="Nama & Tanda Tangan Petugas...">
                        </div>
                    </div>
                    <div class="d-flex flex-wrap">
                        @foreach ($this->tindakanKolaborasiOptions as $tk)
                            <div class="custom-control custom-checkbox mr-3 mb-1">
                                <input class="custom-control-input" type="checkbox" id="tkt_{{ $loop->index }}"
                                    value="{{ $tk }}" wire:model="tindakan_kolaborasi_tindakan.items">
                                <label for="tkt_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $tk }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- 12. KONDISI PASIEN SAAT PINDAH / PULANG DARI IGD (HALAMAN 4) --}}
        <div class="card card-outline card-success mb-2">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">Kondisi Pasien Saat Pindah / Pulang Dari IGD</h6>
            </div>
            <div class="card-body py-2 text-sm">
                <div class="row mb-2">
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">Hari / Tanggal</span></div>
                            <input type="date" class="form-control" wire:model="kondisi_pulang.tanggal">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">Jam</span></div>
                            <input type="time" class="form-control" wire:model="kondisi_pulang.jam">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">GCS E/V/M</span></div>
                            <input type="text" class="form-control" wire:model="kondisi_pulang.gcs_e" placeholder="E">
                            <input type="text" class="form-control" wire:model="kondisi_pulang.gcs_v" placeholder="V">
                            <input type="text" class="form-control" wire:model="kondisi_pulang.gcs_m" placeholder="M">
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">TD</span></div>
                            <input type="text" class="form-control" wire:model="kondisi_pulang.td" placeholder="120/80">
                            <div class="input-group-append"><span class="input-group-text">mmHg</span></div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">Suhu</span></div>
                            <input type="text" class="form-control" wire:model="kondisi_pulang.suhu" placeholder="36.5">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">Nadi</span></div>
                            <input type="text" class="form-control" wire:model="kondisi_pulang.nadi" placeholder="80">
                            <select class="form-control" wire:model="kondisi_pulang.nadi_irama">
                                <option value="">Irama</option>
                                <option value="Reguler">Reguler</option>
                                <option value="Irreguler">Irreguler</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">RR</span></div>
                            <input type="text" class="form-control" wire:model="kondisi_pulang.rr" placeholder="20">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">SpO2</span></div>
                            <input type="text" class="form-control" wire:model="kondisi_pulang.spo2" placeholder="98%">
                        </div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <input type="text" class="form-control form-control-sm" wire:model="kondisi_pulang.ranap_ruang"
                            placeholder="Masuk Ruang Rawat Inap, di Ruang...">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control form-control-sm" wire:model="kondisi_pulang.petugas_menerima"
                            placeholder="Petugas yang menerima...">
                    </div>
                </div>

                <div class="mb-2 d-flex flex-wrap align-items-center">
                    <strong class="mr-2">Tindakan lanjutan di:</strong>
                    @foreach (['Kamar Operasi', 'Hemodialisa', 'Kamar Bersalin', 'Lainnya'] as $opt)
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input class="custom-control-input" type="checkbox" id="tlj_{{ $loop->index }}"
                                value="{{ $opt }}" wire:model="kondisi_pulang.tindakan_lanjutan">
                            <label for="tlj_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                        </div>
                    @endforeach
                    <input type="text" class="form-control form-control-sm ml-1" style="max-width: 180px;"
                        wire:model="kondisi_pulang.tindakan_lanjutan_lain" placeholder="Lainnya...">
                </div>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <input type="text" class="form-control form-control-sm" wire:model="kondisi_pulang.dirujuk_rs"
                            placeholder="Dirujuk Ke Rumah Sakit...">
                    </div>
                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">Dipulangkan Pkl</span></div>
                            <input type="time" class="form-control" wire:model="kondisi_pulang.pulang_pukul">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">Meninggal Pkl</span></div>
                            <input type="time" class="form-control" wire:model="kondisi_pulang.meninggal_pukul">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-center">
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="kp_doa" value="1"
                                wire:model="kondisi_pulang.is_doa">
                            <label for="kp_doa" class="custom-control-label font-weight-normal">DoA</label>
                        </div>
                    </div>
                </div>

                <div class="mb-2 d-flex flex-wrap align-items-center">
                    <strong class="mr-2">Transportasi Pulang:</strong>
                    @foreach (['Kendaraan Pribadi', 'Ambulan', 'Kendaraan Jenazah'] as $opt)
                        <div class="custom-control custom-radio custom-control-inline">
                            <input class="custom-control-input" type="radio" id="tpl_{{ $loop->index }}"
                                value="{{ $opt }}" wire:model="kondisi_pulang.transportasi_pulang">
                            <label for="tpl_{{ $loop->index }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                        </div>
                    @endforeach
                </div>

                <div class="row">
                    <div class="col-md-5 d-flex align-items-center">
                        <strong class="mr-2">FOLLOW UP:</strong>
                        @foreach (['Tidak', 'Ya'] as $opt)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input" type="radio" id="fup_{{ $opt }}"
                                    value="{{ $opt }}" wire:model.live="kondisi_pulang.follow_up">
                                <label for="fup_{{ $opt }}" class="custom-control-label font-weight-normal">{{ $opt }}</label>
                            </div>
                        @endforeach
                        @if (($kondisi_pulang['follow_up'] ?? '') === 'Ya')
                            <input type="date" class="form-control form-control-sm ml-1" style="max-width: 140px;"
                                wire:model="kondisi_pulang.follow_up_tanggal">
                        @endif
                    </div>
                    <div class="col-md-7">
                        <input type="text" class="form-control form-control-sm" wire:model="kondisi_pulang.follow_up_hasil"
                            placeholder="Hasil Follow Up...">
                    </div>
                </div>
            </div>
        </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpanAsesmenKeperawatan" wire:loading.attr="disabled" wire:target="simpanAsesmenKeperawatan" class="btn btn-sm btn-success">
                    <span wire:loading.remove wire:target="simpanAsesmenKeperawatan"><i class="fas fa-save"></i> Simpan Asesmen Keperawatan IGD</span>
                    <span wire:loading wire:target="simpanAsesmenKeperawatan"><i class="fas fa-spinner fa-spin"></i> Menyimpan...</span>
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
