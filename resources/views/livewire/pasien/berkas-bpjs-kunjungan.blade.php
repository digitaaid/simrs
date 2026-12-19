<div>
    <style>
        .select2-container--open {
            z-index: 1060 !important;
        }
    </style>
    <x-loading-overlay
        target="cekPeserta,rujukanPeserta,sepPeserta,getsepinternal,hapus,hapusConfirmedSep,hapussepinternal,hapusConfirmedSepInternal,openRelasi,loadRelasiBerkas,openTambahSep,buatSep,updateSep,simpanSep,editSep,cariRujukanSep,bukaPencarianRujukanSep,cariSurkonSep,pilihSurkonSep" />
    <x-adminlte-card theme="primary" title="Berkas Kunjungan BPJS" icon="fas fa-user-injured">
        @if (!$pasien && !$nomorkartu && !$kunjungan)
            <div class="alert alert-info mb-2">
                <i class="fas fa-info-circle mr-1"></i>
                Pilih pasien terlebih dahulu pada modul <strong>Data Pasien</strong> untuk menghubungkan berkas BPJS pasien.
            </div>
        @endif
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div>
                @if ($pasien)
                    <span class="mr-2">
                        <strong>Pasien :</strong> {{ $pasien->nama }} ({{ $pasien->norm }})
                    </span>
                    <span class="mr-2">
                        <strong>No. Kartu :</strong> {{ $nomorkartu ?? ($pasien->nomorkartu ?? '-') }}
                    </span>
                @endif
                <strong>SEP :</strong> {{ $kunjungan?->sep ?? '-' }}
            </div>
            <div class="mt-1 mt-sm-0 d-flex flex-wrap" style="gap: 4px;">
                @if ($kunjungan?->sep)
                    <x-adminlte-button wire:click="toggleSepPreview" wire:loading.attr="disabled"
                        wire:target="toggleSepPreview" class="btn-xs"
                        theme="{{ $showSepPreview ? 'secondary' : 'info' }}"
                        icon="fas {{ $showSepPreview ? 'fa-eye-slash' : 'fa-eye' }}"
                        label="{{ $showSepPreview ? 'Tutup Preview SEP' : 'Lihat Preview SEP' }}" />
                    <x-adminlte-button class="btn-xs"
                        onclick="window.open('{{ route('vclaim.sep_print') }}?noSep={{ $kunjungan->sep }}', 'SEP Print', 'window settings');"
                        theme="primary" icon="fas fa-print" label="Cetak SEP" />
                @endif
            </div>
        </div>
        <div class="mt-2 p-2 rounded bg-light border d-flex align-items-center flex-wrap" style="gap: 6px;">
            <span class="badge badge-light border text-muted">
                <i class="fas fa-route mr-1"></i>Alur Kunjungan:
            </span>
            <span class="badge {{ $kunjungan?->sep ? 'badge-info' : 'badge-secondary' }}">
                <i class="fas fa-file-medical mr-1"></i>Rujukan / SPRI
            </span>
            <i class="fas fa-arrow-right text-muted small"></i>
            <span class="badge {{ $kunjungan?->sep ? 'badge-success' : 'badge-secondary' }}">
                <i class="fas fa-file-alt mr-1"></i>SEP
                {{ $kunjungan?->sep ? '(' . $kunjungan->sep . ')' : '(Belum Ada)' }}
            </span>
            <i class="fas fa-arrow-right text-muted small"></i>
            @php
                $sk = $kunjungan?->suratKontrol;
            @endphp
            @if ($sk && $sk->isDibuat())
                <span class="badge badge-warning">
                    <i class="fas fa-calendar-check mr-1"></i>Surat Kontrol
                    ({{ $sk->noSuratKontrol }})
                </span>
            @elseif ($sk && $sk->isTidakKontrol())
                <span class="badge badge-info">
                    <i class="fas fa-ban mr-1"></i>Tidak Kontrol
                    ({{ $sk->alasan_tidak_kontrol }})
                </span>
            @else
                <span class="badge badge-danger">
                    <i class="fas fa-exclamation-circle mr-1"></i>Belum Ada Surat Kontrol
                </span>
            @endif
        </div>
        @if ($kunjungan?->sep && $showSepPreview)
            <div class="mt-2" wire:ignore>
                <iframe src="{{ route('vclaim.sep_print') }}?noSep={{ $kunjungan->sep }}" frameborder="0" width="100%"
                    height="300px"></iframe>
            </div>
        @endif

        @php
            $hasValidSurkon =
                $kunjungan?->suratKontrol &&
                $kunjungan->suratKontrol->isDibuat() &&
                !empty($kunjungan->suratKontrol->noSuratKontrol);
            $canPreviewVclaim = !empty($kunjungan?->sep) || $hasValidSurkon;
        @endphp

        @if ($canPreviewVclaim)
            <div class="mt-2 pt-2 border-top" @if (!$detailBerkasLoaded) wire:init="loadDetailBerkasVclaim" @endif>
                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2" style="gap: 6px;">
                    <span class="small font-weight-bold text-primary">
                        <i class="fas fa-server mr-1"></i>Detail Berkas Terhubung di VClaim BPJS
                    </span>
                    <div class="d-flex align-items-center" style="gap: 4px;">
                        <span wire:loading wire:target="loadDetailBerkasVclaim" class="text-muted small mr-1">
                            <i class="fas fa-spinner fa-spin"></i> Memuat VClaim...
                        </span>
                        <x-adminlte-button wire:click="loadDetailBerkasVclaim(true)" wire:loading.attr="disabled"
                            wire:target="loadDetailBerkasVclaim" class="btn-xs" theme="outline-info"
                            icon="fas fa-sync-alt" label="Refresh VClaim" />
                    </div>
                </div>

                <div class="row">
                    {{-- KOLOM 1: DETAIL SEP (sep_nomor) --}}
                    <div class="col-lg-6 mb-2">
                        <div class="card card-outline card-success mb-0 h-100">
                            <div class="card-header py-1 px-2 d-flex align-items-center justify-content-between">
                                <span class="small font-weight-bold text-success">
                                    <i class="fas fa-file-alt mr-1"></i>Detail SEP (VClaim)
                                </span>
                                @if ($kunjungan?->sep)
                                    <div class="d-flex align-items-center" style="gap: 4px;">
                                        <span class="badge badge-success text-monospace">{{ $kunjungan->sep }}</span>
                                        <button type="button" class="btn btn-xs btn-outline-primary py-0 px-1"
                                            onclick="window.open('{{ route('vclaim.sep_print') }}?noSep={{ $kunjungan->sep }}', 'SEP Print', 'window settings');"
                                            title="Cetak SEP">
                                            <i class="fas fa-print"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body p-2">
                                @if (!$kunjungan?->sep)
                                    <div class="alert alert-info py-2 px-2 mb-0 small">
                                        <i class="fas fa-info-circle mr-1"></i>Kunjungan ini belum memiliki No. SEP.
                                    </div>
                                @elseif ($sepDetailError)
                                    <div class="alert alert-warning py-2 px-2 mb-0 small">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>{{ $sepDetailError }}
                                    </div>
                                @elseif (!empty($sepDetail))
                                    @php
                                        $sepPeserta = $sepDetail['peserta'] ?? [];
                                        $sepDpjp = $sepDetail['dpjp'] ?? [];
                                        $sepKontrol = $sepDetail['kontrol'] ?? [];
                                        $sepKlsRawat = $sepDetail['klsRawat'] ?? [];
                                        $sepLokasi = $sepDetail['lokasiKejadian'] ?? [];
                                        $sepTujuanKunj = $sepDetail['tujuanKunj'] ?? [];
                                        $sepFlagProc = $sepDetail['flagProcedure'] ?? [];
                                        $sepPenunjang = $sepDetail['kdPenunjang'] ?? [];
                                        $sepAssesment = $sepDetail['assestmentPel'] ?? ($sepDetail['assesmentPel'] ?? []);
                                        $isEksekutif = (string) ($sepDetail['poliEksekutif'] ?? '0') === '1';
                                        $isCob = (string) ($sepDetail['cob'] ?? '0') === '1';
                                        $isKatarak = (string) ($sepDetail['katarak'] ?? '0') === '1';
                                    @endphp
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered mb-0 small">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 36%;" class="bg-light">No. SEP / Tgl SEP</th>
                                                    <td>
                                                        <strong class="text-monospace">{{ $sepDetail['noSep'] ?? '-' }}</strong>
                                                        <span class="text-muted">({{ $sepDetail['tglSep'] ?? '-' }})</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Peserta</th>
                                                    <td>
                                                        <strong>{{ $sepPeserta['nama'] ?? '-' }}</strong>
                                                        ({{ $sepPeserta['kelamin'] ?? '-' }})<br>
                                                        <span class="text-muted">
                                                            Kartu: <span class="text-monospace">{{ $sepPeserta['noKartu'] ?? '-' }}</span>
                                                            | MR: <span class="text-monospace">{{ $sepPeserta['noMr'] ?? '-' }}</span>
                                                            | Tgl Lahir: {{ $sepPeserta['tglLahir'] ?? '-' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Jenis Peserta / Hak Kelas</th>
                                                    <td>
                                                        {{ $sepPeserta['jnsPeserta'] ?? '-' }}
                                                        @if (!empty($sepPeserta['hakKelas']))
                                                            | <span class="badge badge-info">{{ $sepPeserta['hakKelas'] }}</span>
                                                        @endif
                                                        @if (($sepPeserta['potensiPRB'] ?? '') === 'True')
                                                            <span class="badge badge-warning ml-1">Potensi PRB</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Asuransi / eSEP</th>
                                                    <td>
                                                        {{ $sepPeserta['asuransi'] ?: '-' }}
                                                        @if (!empty($sepDetail['eSEP']))
                                                            | eSEP: <span class="badge badge-light border">{{ $sepDetail['eSEP'] }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Jenis Pelayanan / Kelas</th>
                                                    <td>
                                                        <span class="badge badge-primary">{{ $sepDetail['jnsPelayanan'] ?? '-' }}</span>
                                                        | Kelas Rawat: <strong>{{ $sepDetail['kelasRawat'] ?? ($sepKlsRawat['klsRawatHak'] ?? '-') }}</strong>
                                                        @if (!empty($sepKlsRawat['klsRawatNaik']))
                                                            (Naik: {{ $sepKlsRawat['klsRawatNaik'] }}, Pembiayaan: {{ $sepKlsRawat['pembiayaan'] ?? '-' }}, PJ: {{ $sepKlsRawat['penanggungJawab'] ?? '-' }})
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Poli / Eksekutif</th>
                                                    <td>
                                                        <strong>{{ $sepDetail['poli'] ?? '-' }}</strong>
                                                        <span class="badge {{ $isEksekutif ? 'badge-warning' : 'badge-secondary' }} ml-1">
                                                            {{ $isEksekutif ? 'Eksekutif' : 'Reguler' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">DPJP Layanan</th>
                                                    <td>
                                                        {{ $sepDpjp['nmDPJP'] ?? '-' }}
                                                        @if (!empty($sepDpjp['kdDPJP']))
                                                            <span class="text-muted text-monospace">({{ $sepDpjp['kdDPJP'] }})</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Diagnosa Awal</th>
                                                    <td>{{ $sepDetail['diagnosa'] ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">No. Rujukan</th>
                                                    <td class="text-monospace">{{ $sepDetail['noRujukan'] ?: '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Kontrol / SPRI di SEP</th>
                                                    <td>
                                                        @if (!empty($sepKontrol['noSurat']))
                                                            <span class="text-monospace font-weight-bold">{{ $sepKontrol['noSurat'] }}</span>
                                                            @if (!empty($sepKontrol['nmDokter']))
                                                                — {{ $sepKontrol['nmDokter'] }}
                                                                ({{ $sepKontrol['kdDokter'] ?? '-' }})
                                                            @endif
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Tujuan Kunjungan</th>
                                                    <td>
                                                        {{ $sepTujuanKunj['nama'] ?? '-' }}
                                                        @if (!empty($sepFlagProc['nama']))
                                                            <br><span class="text-muted">Prosedur: {{ $sepFlagProc['nama'] }}</span>
                                                        @endif
                                                        @if (!empty($sepPenunjang['nama']))
                                                            <br><span class="text-muted">Penunjang: {{ $sepPenunjang['nama'] }}</span>
                                                        @endif
                                                        @if (!empty($sepAssesment['nama']))
                                                            <br><span class="text-muted">Asesmen: {{ $sepAssesment['nama'] }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">COB / Katarak / Penjamin</th>
                                                    <td>
                                                        COB: <span class="badge {{ $isCob ? 'badge-warning' : 'badge-light border' }}">{{ $isCob ? 'Ya' : 'Tidak' }}</span>
                                                        | Katarak: <span class="badge {{ $isKatarak ? 'badge-warning' : 'badge-light border' }}">{{ $isKatarak ? 'Ya' : 'Tidak' }}</span>
                                                        | Penjamin: {{ $sepDetail['penjamin'] ?: '-' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Status Kecelakaan</th>
                                                    <td>
                                                        {{ $sepDetail['nmstatusKecelakaan'] ?? ($sepDetail['kdStatusKecelakaan'] ?? 'Bukan Kecelakaan') }}
                                                        @if (!empty($sepLokasi['ketKejadian']) || !empty($sepLokasi['tglKejadian']))
                                                            <br><span class="text-muted">
                                                                Tgl: {{ $sepLokasi['tglKejadian'] ?? '-' }}
                                                                {{ !empty($sepLokasi['ketKejadian']) ? '— ' . $sepLokasi['ketKejadian'] : '' }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Catatan</th>
                                                    <td>{{ $sepDetail['catatan'] ?: '-' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-muted small py-2">
                                        <i class="fas fa-spinner fa-spin mr-1"></i>Memuat detail SEP...
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM 2: DETAIL SURAT KONTROL (suratkontrol_nomor) --}}
                    <div class="col-lg-6 mb-2">
                        <div class="card card-outline card-warning mb-0 h-100">
                            <div class="card-header py-1 px-2 d-flex align-items-center justify-content-between">
                                <span class="small font-weight-bold text-warning">
                                    <i class="fas fa-calendar-check mr-1"></i>Detail Surat Kontrol / SPRI (VClaim)
                                </span>
                                @if ($surkonDetailNomor)
                                    <div class="d-flex align-items-center" style="gap: 4px;">
                                        <span class="badge badge-warning text-monospace">{{ $surkonDetailNomor }}</span>
                                        <button type="button" class="btn btn-xs btn-outline-primary py-0 px-1"
                                            onclick="window.open('{{ route('vclaim.suratkontrol_print') }}?noSuratKontrol={{ $surkonDetailNomor }}', 'Surat Kontrol Print', 'window settings');"
                                            title="Cetak Surat Kontrol">
                                            <i class="fas fa-print"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body p-2">
                                @if (!$surkonDetailNomor)
                                    @if ($kunjungan?->suratKontrol && $kunjungan->suratKontrol->isTidakKontrol())
                                        <div class="alert alert-info py-2 px-2 mb-0 small">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Kunjungan ini ditandai <strong>Tidak Kontrol</strong>
                                            ({{ $kunjungan->suratKontrol->alasan_tidak_kontrol ?? '-' }}
                                            {{ $kunjungan->suratKontrol->catatan ? '— ' . $kunjungan->suratKontrol->catatan : '' }}).
                                        </div>
                                    @else
                                        <div class="alert alert-info py-2 px-2 mb-0 small">
                                            <i class="fas fa-info-circle mr-1"></i>Belum ada Surat Kontrol / SPRI yang terhubung dengan kunjungan ini.
                                        </div>
                                    @endif
                                @elseif ($surkonDetailError)
                                    <div class="alert alert-warning py-2 px-2 mb-0 small">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>{{ $surkonDetailError }}
                                    </div>
                                @elseif (!empty($surkonDetail))
                                    @php
                                        $skSep = $surkonDetail['sep'] ?? [];
                                        $skPeserta = $skSep['peserta'] ?? [];
                                        $skProvPerujuk = $skSep['provPerujuk'] ?? [];
                                        $skProvUmum = $skSep['provUmum'] ?? [];
                                        $isSpri = (string) ($surkonDetail['jnsKontrol'] ?? '') === '1'
                                            || stripos((string) ($surkonDetail['namaJnsKontrol'] ?? ''), 'SPRI') !== false;
                                    @endphp
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered mb-0 small">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 36%;" class="bg-light">No. Surat Kontrol</th>
                                                    <td>
                                                        <strong class="text-monospace">{{ $surkonDetail['noSuratKontrol'] ?? $surkonDetailNomor }}</strong>
                                                        @if ($surkonDetailSumber)
                                                            <span class="badge badge-light border ml-1">{{ $surkonDetailSumber }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Jenis Kontrol</th>
                                                    <td>
                                                        <span class="badge {{ $isSpri ? 'badge-primary' : 'badge-warning' }}">
                                                            {{ $surkonDetail['namaJnsKontrol'] ?? '-' }}
                                                        </span>
                                                        @if (!empty($surkonDetail['flagKontrol']))
                                                            | Flag: <span class="badge badge-info">{{ $surkonDetail['flagKontrol'] }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Tgl Rencana / Tgl Terbit</th>
                                                    <td>
                                                        <strong>{{ $surkonDetail['tglRencanaKontrol'] ?? '-' }}</strong>
                                                        <span class="text-muted">
                                                            (Terbit: {{ $surkonDetail['tglTerbit'] ?? ($surkonDetail['tglTerbitKontrol'] ?? '-') }})
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Poli Tujuan</th>
                                                    <td>
                                                        <strong>{{ $surkonDetail['namaPoliTujuan'] ?? '-' }}</strong>
                                                        @if (!empty($surkonDetail['poliTujuan']))
                                                            <span class="text-muted text-monospace">({{ $surkonDetail['poliTujuan'] }})</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Dokter Tujuan</th>
                                                    <td>
                                                        {{ $surkonDetail['namaDokter'] ?? '-' }}
                                                        @if (!empty($surkonDetail['kodeDokter']))
                                                            <span class="text-muted text-monospace">({{ $surkonDetail['kodeDokter'] }})</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @if (!empty($surkonDetail['namaDokterPembuat']) || !empty($surkonDetail['kodeDokterPembuat']))
                                                    <tr>
                                                        <th class="bg-light">Dokter Pembuat</th>
                                                        <td>
                                                            {{ $surkonDetail['namaDokterPembuat'] ?? '-' }}
                                                            @if (!empty($surkonDetail['kodeDokterPembuat']))
                                                                <span class="text-muted text-monospace">({{ $surkonDetail['kodeDokterPembuat'] }})</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                                <tr>
                                                    <th colspan="2" class="bg-secondary text-white py-1">
                                                        <i class="fas fa-link mr-1"></i>Data SEP Asal Kontrol
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">No. SEP Asal / Tgl SEP</th>
                                                    <td>
                                                        <strong class="text-monospace">{{ $skSep['noSep'] ?? '-' }}</strong>
                                                        <span class="text-muted">({{ $skSep['tglSep'] ?? '-' }})</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Pelayanan / Poli SEP</th>
                                                    <td>
                                                        {{ $skSep['jnsPelayanan'] ?? '-' }} — {{ $skSep['poli'] ?? '-' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Diagnosa SEP Asal</th>
                                                    <td>{{ $skSep['diagnosa'] ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Peserta (pada Surkon)</th>
                                                    <td>
                                                        <strong>{{ $skPeserta['nama'] ?? '-' }}</strong>
                                                        ({{ $skPeserta['kelamin'] ?? '-' }})<br>
                                                        <span class="text-muted">
                                                            Kartu: <span class="text-monospace">{{ $skPeserta['noKartu'] ?? '-' }}</span>
                                                            | Tgl Lahir: {{ $skPeserta['tglLahir'] ?? '-' }}
                                                            | Hak Kelas: {{ $skPeserta['hakKelas'] ?? '-' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Rujukan Asal</th>
                                                    <td>
                                                        @if (!empty($skProvPerujuk['noRujukan']))
                                                            <span class="text-monospace font-weight-bold">{{ $skProvPerujuk['noRujukan'] }}</span>
                                                            ({{ $skProvPerujuk['tglRujukan'] ?? '-' }})<br>
                                                            <span class="text-muted">
                                                                {{ $skProvPerujuk['nmProviderPerujuk'] ?? '-' }}
                                                                ({{ $skProvPerujuk['kdProviderPerujuk'] ?? '-' }},
                                                                Asal: {{ $skProvPerujuk['asalRujukan'] ?? '-' }})
                                                            </span>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>
                                                @if (!empty($skProvUmum['nmProvider']) || !empty($skProvUmum['kdProvider']))
                                                    <tr>
                                                        <th class="bg-light">Faskes Tingkat 1</th>
                                                        <td>
                                                            {{ $skProvUmum['kdProvider'] ?? '-' }} — {{ $skProvUmum['nmProvider'] ?? '-' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-muted small py-2">
                                        <i class="fas fa-spinner fa-spin mr-1"></i>Memuat detail Surat Kontrol...
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <x-slot name="footerSlot">
            <x-adminlte-button wire:click="cekPeserta" wire:loading.attr="disabled" wire:target="cekPeserta"
                class="btn-xs" theme="warning" icon="fas fa-id-card" label="Info Peserta" />
            <x-adminlte-button wire:click="rujukanPeserta" wire:loading.attr="disabled" wire:target="rujukanPeserta"
                class="btn-xs" theme="warning" icon="fas fa-file-medical" label="Rujukan" />
            <x-adminlte-button wire:click="sepPeserta" wire:loading.attr="disabled" wire:target="sepPeserta"
                class="btn-xs" theme="warning" icon="fas fa-file-alt" label="SEP" />
            <x-adminlte-button wire:click="openSurkon" wire:loading.attr="disabled" wire:target="openSurkon"
                class="btn-xs" theme="warning" icon="fas fa-calendar-check" label="Surkon / SPRI" />
            <x-adminlte-button wire:click="openRelasi" wire:loading.attr="disabled"
                wire:target="openRelasi,loadRelasiBerkas" class="btn-xs" theme="info" icon="fas fa-project-diagram"
                label="Visual Relasi" />
            <span wire:loading
                wire:target="cekPeserta,rujukanPeserta,sepPeserta,openSurkon,getsepinternal,hapus,hapussepinternal,openRelasi,loadRelasiBerkas"
                class="text-muted text-sm ml-2">
                <i class="fas fa-spinner fa-spin"></i> Memproses...
            </span>
            @if ($sk && $sk->isDibuat())
                <div class="text-success mt-1">
                    Surkon berikutnya no. {{ $sk->noSuratKontrol }} Tanggal
                    {{ $sk->tglRencanaKontrol?->format('Y-m-d') ?? '-' }}
                </div>
            @elseif ($sk && $sk->isTidakKontrol())
                <div class="text-info mt-1">
                    Tidak harus kontrol dengan alasan {{ $sk->alasan_tidak_kontrol }}
                    {{ $sk->catatan ? '- ' . $sk->catatan : '' }}
                </div>
            @else
                <div class="text-danger mt-1">
                    Belum dibuatkan surat kontrol !
                </div>
            @endif
            <x-footer-card-message />
        </x-slot>
    </x-adminlte-card>
    @if ($formPeserta && $peserta)
        @php
            $statusKet = (string) ($peserta->statusPeserta->keterangan ?? '-');
            $statusKode = (string) ($peserta->statusPeserta->kode ?? '');
            $isPesertaAktif = $statusKode === '0' || (stripos($statusKet, 'AKTIF') !== false && stripos($statusKet, 'TIDAK') === false && stripos($statusKet, 'NON') === false);
            $sexLabel = match (strtoupper((string) ($peserta->sex ?? ''))) {
                'L' => 'Laki-laki',
                'P' => 'Perempuan',
                default => $peserta->sex ?? '-',
            };
        @endphp
        <x-modal size="xl" title="Info Peserta BPJS — {{ $peserta->nama ?? '-' }}" icon="fas fa-id-card"
            theme="primary" closeAction="openPeserta">
            {{-- Banner Ringkasan Status Peserta --}}
            <div class="alert {{ $isPesertaAktif ? 'alert-success' : 'alert-danger' }} py-2 px-3 mb-3 d-flex flex-wrap align-items-center justify-content-between"
                style="gap: 8px;">
                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                    <i class="fas {{ $isPesertaAktif ? 'fa-check-circle' : 'fa-exclamation-triangle' }} fa-lg"></i>
                    <div>
                        <div class="font-weight-bold">
                            {{ $peserta->nama ?? '-' }}
                            <span class="badge badge-light text-dark ml-1 text-monospace">{{ $peserta->noKartu ?? '-' }}</span>
                        </div>
                        <div class="small">
                            NIK: <span class="text-monospace">{{ $peserta->nik ?? '-' }}</span>
                            | Faskes 1: <strong>{{ $peserta->provUmum->nmProvider ?? '-' }}</strong>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                    <span class="badge {{ $isPesertaAktif ? 'badge-light text-success' : 'badge-light text-danger' }} px-2 py-1">
                        Status: {{ $statusKet }}
                    </span>
                    <span class="badge badge-light text-dark px-2 py-1">
                        {{ $peserta->hakKelas->keterangan ?? '-' }}
                    </span>
                    <span class="badge badge-light text-dark px-2 py-1">
                        {{ $peserta->jenisPeserta->keterangan ?? '-' }}
                    </span>
                </div>
            </div>

            <div class="row">
                {{-- Kolom 1: Identitas Peserta --}}
                <div class="col-lg-4 mb-2">
                    <div class="card card-outline card-primary mb-0 h-100">
                        <div class="card-header py-1 px-2">
                            <span class="small font-weight-bold text-primary">
                                <i class="fas fa-user mr-1"></i>Identitas Peserta
                            </span>
                        </div>
                        <div class="card-body p-2">
                            <table class="table table-sm table-bordered mb-0 small">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" style="width: 42%;">No. Kartu BPJS</th>
                                        <td class="text-monospace font-weight-bold">{{ $peserta->noKartu ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">NIK</th>
                                        <td class="text-monospace">{{ $peserta->nik ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Nama Lengkap</th>
                                        <td class="font-weight-bold">{{ $peserta->nama ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">No. RM</th>
                                        <td class="text-monospace">{{ $peserta->mr->noMR ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Jenis Kelamin</th>
                                        <td>{{ $sexLabel }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Tanggal Lahir</th>
                                        <td>{{ $peserta->tglLahir ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Umur Sekarang</th>
                                        <td>{{ $peserta->umur->umurSekarang ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Umur Pelayanan</th>
                                        <td>{{ $peserta->umur->umurSaatPelayanan ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">No. Telepon</th>
                                        <td>{{ $peserta->mr->noTelepon ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">PISA</th>
                                        <td>{{ $peserta->pisa ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Kolom 2: Kepesertaan & Faskes --}}
                <div class="col-lg-4 mb-2">
                    <div class="card card-outline {{ $isPesertaAktif ? 'card-success' : 'card-danger' }} mb-0 h-100">
                        <div class="card-header py-1 px-2">
                            <span class="small font-weight-bold {{ $isPesertaAktif ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-shield-alt mr-1"></i>Kepesertaan &amp; Faskes
                            </span>
                        </div>
                        <div class="card-body p-2">
                            <table class="table table-sm table-bordered mb-0 small">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" style="width: 42%;">Status Peserta</th>
                                        <td>
                                            <span class="badge {{ $isPesertaAktif ? 'badge-success' : 'badge-danger' }}">
                                                {{ $statusKet }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Jenis Peserta</th>
                                        <td>
                                            {{ $peserta->jenisPeserta->keterangan ?? '-' }}
                                            @if (!empty($peserta->jenisPeserta->kode))
                                                <span class="text-muted">({{ $peserta->jenisPeserta->kode }})</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Hak Kelas</th>
                                        <td>
                                            <span class="badge badge-info">{{ $peserta->hakKelas->keterangan ?? '-' }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Faskes Tingkat 1</th>
                                        <td>
                                            <strong>{{ $peserta->provUmum->nmProvider ?? '-' }}</strong>
                                            @if (!empty($peserta->provUmum->kdProvider))
                                                <div class="text-muted text-monospace">Kode: {{ $peserta->provUmum->kdProvider }}</div>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Tgl Cetak Kartu</th>
                                        <td>{{ $peserta->tglCetakKartu ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Tanggal TMT</th>
                                        <td>{{ $peserta->tglTMT ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Tanggal TAT</th>
                                        <td>{{ $peserta->tglTAT ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Kolom 3: Informasi Tambahan & COB --}}
                <div class="col-lg-4 mb-2">
                    <div class="card card-outline card-info mb-0 h-100">
                        <div class="card-header py-1 px-2">
                            <span class="small font-weight-bold text-info">
                                <i class="fas fa-info-circle mr-1"></i>Informasi Tambahan &amp; COB
                            </span>
                        </div>
                        <div class="card-body p-2">
                            <table class="table table-sm table-bordered mb-0 small">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" style="width: 42%;">Prolanis PRB</th>
                                        <td>
                                            @if (!empty($peserta->informasi->prolanisPRB))
                                                <span class="badge badge-warning">{{ $peserta->informasi->prolanisPRB }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Dinsos</th>
                                        <td>{{ $peserta->informasi->dinsos ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">No. SKTM</th>
                                        <td>{{ $peserta->informasi->noSKTM ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">eSEP</th>
                                        <td>{{ $peserta->informasi->eSEP ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="bg-secondary text-white py-1">
                                            <i class="fas fa-briefcase-medical mr-1"></i>COB (Asuransi Tambahan)
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">No. Asuransi</th>
                                        <td>{{ $peserta->cob->noAsuransi ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Nama Asuransi</th>
                                        <td>{{ $peserta->cob->nmAsuransi ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Tgl TMT COB</th>
                                        <td>{{ $peserta->cob->tglTMT ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Tgl TAT COB</th>
                                        <td>{{ $peserta->cob->tglTAT ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click='openPeserta' class="btn-sm" label="Tutup" theme="secondary"
                    icon="fas fa-times" />
            </x-slot>
        </x-modal>
    @endif
    @if ($formRujukan)
        @php
            $allRujukans = collect($rujukans)->map(fn($item) => (object) ['jenis' => 'FKTP', 'data' => $item])
                ->merge(collect($rujukanrs)->map(fn($item) => (object) ['jenis' => 'Antar RS', 'data' => $item]))
                ->sortByDesc(fn($row) => $row->data->tglKunjungan ?? '')
                ->values();
        @endphp
        <x-modal size="xl" title="Rujukan Peserta (FKTP &amp; Antar RS)" icon="fas fa-file-medical" theme="primary"
            closeAction="openRujukan">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 6px;">
                <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                    <span class="badge badge-info px-2 py-1">
                        <i class="fas fa-clinic-medical mr-1"></i>FKTP: {{ count($rujukans) }}
                    </span>
                    <span class="badge badge-warning px-2 py-1">
                        <i class="fas fa-hospital mr-1"></i>Antar RS: {{ count($rujukanrs) }}
                    </span>
                </div>
                <x-adminlte-button wire:click="rujukanPeserta" wire:loading.attr="disabled" wire:target="rujukanPeserta"
                    class="btn-xs" theme="outline-primary" icon="fas fa-sync-alt" label="Refresh Rujukan" />
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm mb-0 small">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 110px;">Jenis &amp; Masa Berlaku</th>
                            <th>No. Rujukan &amp; Tgl</th>
                            <th>Faskes Perujuk</th>
                            <th>Poli Tujuan &amp; Pelayanan</th>
                            <th>Diagnosa &amp; Keluhan</th>
                            <th>Peserta</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($allRujukans as $row)
                            @php
                                $item = $row->data;
                                $isFktp = $row->jenis === 'FKTP';
                                $tglKunj = !empty($item->tglKunjungan) ? \Carbon\Carbon::parse($item->tglKunjungan) : null;
                                $tglExp = $tglKunj ? $tglKunj->copy()->addDays(90) : null;
                                $isExpired = $tglExp ? $tglExp->isPast() : false;
                            @endphp
                            <tr wire:key="rujukan-{{ $row->jenis }}-{{ $item->noKunjungan ?? $loop->index }}">
                                <td class="text-nowrap">
                                    <span class="badge {{ $isFktp ? 'badge-info' : 'badge-warning' }}">
                                        {{ $row->jenis }}
                                    </span>
                                    @if ($tglExp)
                                        <div class="mt-1">
                                            <span class="badge {{ $isExpired ? 'badge-danger' : 'badge-success' }}">
                                                {{ $isExpired ? 'Kadaluarsa' : 'Aktif' }}
                                            </span>
                                        </div>
                                        <div class="text-muted" style="font-size: 0.7rem;">
                                            s/d {{ $tglExp->format('d/m/Y') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <div class="font-weight-bold text-monospace">{{ $item->noKunjungan ?? '-' }}</div>
                                    <div class="text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i>{{ $tglKunj ? $tglKunj->format('d/m/Y') : '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="font-weight-bold">{{ $item->provPerujuk->nama ?? '-' }}</div>
                                    <div class="text-muted text-monospace">Kode: {{ $item->provPerujuk->kode ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-primary">
                                        {{ $item->poliRujukan->nama ?? '-' }}
                                        @if (!empty($item->poliRujukan->kode))
                                            <span class="text-muted text-monospace">({{ $item->poliRujukan->kode }})</span>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="badge badge-light border">
                                            {{ $item->pelayanan->nama ?? '-' }}
                                        </span>
                                    </div>
                                </td>
                                <td style="min-width: 200px;">
                                    <div>
                                        <strong>{{ $item->diagnosa->kode ?? '-' }}</strong> — {{ $item->diagnosa->nama ?? '-' }}
                                    </div>
                                    @if (!empty($item->keluhan))
                                        <div class="text-muted mt-1">
                                            <strong>Keluhan:</strong> {{ $item->keluhan }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <div class="font-weight-bold">{{ $item->peserta->nama ?? '-' }}</div>
                                    <div class="text-muted text-monospace">{{ $item->peserta->noKartu ?? '-' }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
                                    <i class="fas fa-inbox mr-1"></i>Tidak ada data rujukan FKTP maupun Antar RS.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click='openRujukan' class="btn-sm" label="Tutup" theme="secondary"
                    icon="fas fa-times" />
            </x-slot>
        </x-modal>
    @endif
    @if ($formSep)
        <x-modal size="xl" title="SEP Peserta" icon="fas fa-user-plus" theme="primary"
            closeAction="openSep">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 6px;">
                <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                    <x-adminlte-button wire:click="openTambahSep" wire:loading.attr="disabled"
                        wire:target="openTambahSep" class="btn-sm"
                        theme="{{ $formTambahSep ? 'secondary' : 'success' }}"
                        icon="fas {{ $formTambahSep ? 'fa-times' : 'fa-plus' }}"
                        label="{{ $formTambahSep ? 'Tutup Form Tambah SEP' : 'Tambah SEP' }}" />
                    <x-adminlte-button wire:click="sepPeserta" wire:loading.attr="disabled" wire:target="sepPeserta"
                        class="btn-sm" theme="outline-primary" icon="fas fa-sync-alt" label="Refresh" />
                </div>
                <span class="badge badge-light border">
                    <i class="fas fa-file-alt mr-1 text-primary"></i>Total SEP (90 Hari): {{ count($seps) }}
                </span>
            </div>

            @if ($formTambahSep)
                <x-adminlte-card theme="{{ $editingNoSep ? 'warning' : 'success' }}"
                    title="{{ $editingNoSep ? 'Edit SEP Peserta (' . $editingNoSep . ')' : 'Tambah SEP Peserta' }}"
                    icon="{{ $editingNoSep ? 'fas fa-edit' : 'fas fa-file-medical' }}" class="mb-3">
                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-input wire:model="sepTglSep" name="sepTglSep" type="date" label="Tgl SEP"
                                fgroup-class="row" label-class="text-left col-4 small font-weight-bold"
                                igroup-class="col-8" igroup-size="sm" :disabled="$editingNoSep !== null" />
                            <x-adminlte-input wire:model="sepNoKartu" name="sepNoKartu" label="No Kartu BPJS"
                                fgroup-class="row" label-class="text-left col-4 small font-weight-bold"
                                igroup-class="col-8" igroup-size="sm" :disabled="$editingNoSep !== null" />
                            <x-adminlte-input wire:model="sepNoMr" name="sepNoMr" label="No RM" fgroup-class="row"
                                label-class="text-left col-4 small font-weight-bold" igroup-class="col-8"
                                igroup-size="sm" />
                            <x-adminlte-input wire:model="sepNama" name="sepNama" label="Nama Pasien"
                                fgroup-class="row" label-class="text-left col-4 small font-weight-bold"
                                igroup-class="col-8" igroup-size="sm" :disabled="$editingNoSep !== null" />
                            <x-adminlte-input wire:model="sepNoTelp" name="sepNoTelp" label="No Telepon"
                                fgroup-class="row" label-class="text-left col-4 small font-weight-bold"
                                igroup-class="col-8" igroup-size="sm" />
                            <x-adminlte-select wire:model="sepKlsRawatHak" name="sepKlsRawatHak" label="Hak Kelas"
                                fgroup-class="row" label-class="text-left col-4 small font-weight-bold"
                                igroup-class="col-8" igroup-size="sm">
                                <option value="1">Kelas 1</option>
                                <option value="2">Kelas 2</option>
                                <option value="3">Kelas 3</option>
                            </x-adminlte-select>
                            <div class="form-group row mb-2">
                                <label class="text-left col-4 col-form-label col-form-label-sm small font-weight-bold">
                                    Asal Kunjungan
                                </label>
                                <div class="col-8 d-flex align-items-center">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="sepSumberRujukan"
                                            wire:model.live="sepSumberKunjungan" value="rujukan"
                                            @disabled($editingNoSep !== null)>
                                        <label class="custom-control-label small" for="sepSumberRujukan">Rujukan</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" type="radio" id="sepSumberSuratKontrol"
                                            wire:model.live="sepSumberKunjungan" value="surat_kontrol"
                                            @disabled($editingNoSep !== null)>
                                        <label class="custom-control-label small" for="sepSumberSuratKontrol">Surat
                                            Kontrol / SPRI</label>
                                    </div>
                                </div>
                            </div>
                            @if ($sepSumberKunjungan === 'rujukan')
                                <x-adminlte-select wire:model.live="sepAsalRujukan" name="sepAsalRujukan"
                                    label="Asal Rujukan" fgroup-class="row"
                                    label-class="text-left col-4 small font-weight-bold" igroup-class="col-8"
                                    igroup-size="sm" :disabled="$editingNoSep !== null">
                                    <option value="1">1 - Rujukan FKTP</option>
                                    <option value="2">2 - Rujukan Antar RS</option>
                                </x-adminlte-select>
                                <div class="position-relative">
                                    <x-adminlte-input wire:model="sepNoRujukan" name="sepNoRujukan" label="No Rujukan"
                                        wire:click="bukaPencarianRujukanSep" placeholder="Klik atau ketik No Rujukan..."
                                        autocomplete="off" fgroup-class="row"
                                        label-class="text-left col-4 small font-weight-bold" igroup-class="col-8"
                                        igroup-size="sm" :disabled="$editingNoSep !== null">
                                        @if ($editingNoSep === null)
                                            <x-slot name="appendSlot">
                                                @if ($searchingRujukanSep)
                                                    <x-adminlte-button wire:click="tutupPencarianRujukanSep"
                                                        theme="secondary" icon="fas fa-times" title="Tutup Pencarian" />
                                                @else
                                                    <x-adminlte-button wire:click="bukaPencarianRujukanSep(true)"
                                                        theme="info" icon="fas fa-search" title="Cari Rujukan"
                                                        wire:loading.attr="disabled"
                                                        wire:target="bukaPencarianRujukanSep,cariRujukanSep" />
                                                @endif
                                            </x-slot>
                                        @endif
                                    </x-adminlte-input>
                                    <x-search-table :isSearching="$searchingRujukanSep" :data="$sepRujukanTableData"
                                        :columns="['No', 'No Rujukan', 'Tgl Kunjungan', 'Poli', 'Diagnosa']"
                                        clickEvent="pilihRujukanSep" />
                                </div>
                            @else
                                <x-adminlte-input wire:model="sepNoSurat" name="sepNoSurat" label="No Surkon / SPRI"
                                    placeholder="Input / cari No Surkon atau SPRI" fgroup-class="row"
                                    label-class="text-left col-4 small font-weight-bold" igroup-class="col-8"
                                    igroup-size="sm" :disabled="$editingNoSep !== null">
                                    @if ($editingNoSep === null)
                                        <x-slot name="appendSlot">
                                            <x-adminlte-button wire:click="cariSurkonSep" wire:loading.attr="disabled"
                                                wire:target="cariSurkonSep" theme="primary" icon="fas fa-search"
                                                label="Cari" />
                                        </x-slot>
                                    @endif
                                </x-adminlte-input>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <x-adminlte-select wire:model="sepJnsPelayanan" name="sepJnsPelayanan"
                                label="Jenis Pelayanan" fgroup-class="row"
                                label-class="text-left col-4 small font-weight-bold" igroup-class="col-8"
                                igroup-size="sm" :disabled="$editingNoSep !== null">
                                <option value="2">2 - Rawat Jalan</option>
                                <option value="1">1 - Rawat Inap</option>
                            </x-adminlte-select>
                            <x-adminlte-select wire:model="sepTujuan" name="sepTujuan" label="Poliklinik"
                                fgroup-class="row" label-class="text-left col-4 small font-weight-bold"
                                igroup-class="col-8" igroup-size="sm">
                                <option value="">-- Pilih Poliklinik --</option>
                                @foreach ($sepPolikliniks as $kodePoli => $namaPoli)
                                    <option value="{{ $kodePoli }}">{{ $kodePoli }} - {{ $namaPoli }}
                                    </option>
                                @endforeach
                            </x-adminlte-select>
                            <x-adminlte-select wire:model="sepDpjpLayan" name="sepDpjpLayan" label="Dokter DPJP"
                                fgroup-class="row" label-class="text-left col-4 small font-weight-bold"
                                igroup-class="col-8" igroup-size="sm">
                                <option value="">-- Pilih Dokter DPJP --</option>
                                @foreach ($sepDokters as $kodeDokter => $namaDokter)
                                    <option value="{{ $kodeDokter }}">{{ $namaDokter }}</option>
                                @endforeach
                            </x-adminlte-select>
                            <x-adminlte-input wire:model.live.debounce.400ms="sepDiagAwal" list="berkasDiagAwalList"
                                name="sepDiagAwal" label="Diagnosa Awal (ICD-10)"
                                placeholder="Ketik min 3 huruf (mis. A00 / J06)" fgroup-class="row"
                                label-class="text-left col-4 small font-weight-bold" igroup-class="col-8"
                                igroup-size="sm" />
                            <datalist id="berkasDiagAwalList">
                                @foreach ($sepDiagnosas as $diag)
                                    <option value="{{ $diag['kode'] }}">{{ $diag['kode'] }} - {{ $diag['nama'] }}
                                    </option>
                                @endforeach
                            </datalist>
                            <x-adminlte-input wire:model="sepCatatan" name="sepCatatan" label="Catatan"
                                fgroup-class="row" label-class="text-left col-4 small font-weight-bold"
                                igroup-class="col-8" igroup-size="sm" />
                            <x-adminlte-select wire:model="sepTujuanKunj" name="sepTujuanKunj"
                                label="Tujuan Kunjungan" fgroup-class="row"
                                label-class="text-left col-4 small font-weight-bold" igroup-class="col-8"
                                igroup-size="sm">
                                <option value="0">0 - Normal</option>
                                <option value="1">1 - Prosedur</option>
                                <option value="2">2 - Konsul Dokter</option>
                            </x-adminlte-select>
                            <x-adminlte-select wire:model="sepFlagProcedure" name="sepFlagProcedure"
                                label="Flag Procedure" fgroup-class="row"
                                label-class="text-left col-4 small font-weight-bold" igroup-class="col-8"
                                igroup-size="sm">
                                <option value="">Normal</option>
                                <option value="0">0 - Prosedur Tidak Berkelanjutan</option>
                                <option value="1">1 - Prosedur dan Terapi Berkelanjutan</option>
                            </x-adminlte-select>
                            <x-adminlte-select wire:model="sepKdPenunjang" name="sepKdPenunjang" label="Penunjang"
                                fgroup-class="row" label-class="text-left col-4 small font-weight-bold"
                                igroup-class="col-8" igroup-size="sm">
                                <option value="">Normal</option>
                                <option value="1">1 - Radioterapi</option>
                                <option value="2">2 - Kemoterapi</option>
                                <option value="3">3 - Rehabilitasi Medik</option>
                                <option value="4">4 - Rehabilitasi Psikososial</option>
                                <option value="5">5 - Transfusi Darah</option>
                                <option value="6">6 - Pelayanan Gigi</option>
                                <option value="7">7 - Laboratorium</option>
                                <option value="8">8 - USG</option>
                                <option value="9">9 - Lain-Lain</option>
                                <option value="10">10 - Farmasi</option>
                                <option value="11">11 - MRI</option>
                                <option value="12">12 - Hemodialisa</option>
                            </x-adminlte-select>
                            <x-adminlte-select wire:model="sepAssesmentPel" name="sepAssesmentPel"
                                label="Assesment Pelayanan" fgroup-class="row"
                                label-class="text-left col-4 small font-weight-bold" igroup-class="col-8"
                                igroup-size="sm">
                                <option value="">Normal</option>
                                <option value="0">0 - Poli tujuan beda dengan poli rujukan dan hari beda</option>
                                <option value="1">1 - Poli spesialis tidak tersedia pada hari sebelumnya</option>
                                <option value="2">2 - Jam Poli telah berakhir pada hari sebelumnya</option>
                                <option value="3">3 - Dokter Spesialis tidak praktek pada hari sebelumnya</option>
                                <option value="4">4 - Atas Instruksi RS</option>
                                <option value="5">5 - Tujuan Kontrol</option>
                            </x-adminlte-select>
                        </div>
                    </div>

                    @if ($showSurkonSearchTable)
                        <div class="mt-2 p-2 border rounded bg-light">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="small font-weight-bold text-primary">
                                    <i class="fas fa-calendar-check mr-1"></i>Hasil Pencarian Surat Kontrol / SPRI
                                    <span class="badge badge-primary ml-1">{{ count($sepSurkonList) }}</span>
                                </span>
                                <x-adminlte-button wire:click="tutupSurkonSearchTable" class="btn-xs"
                                    theme="secondary" icon="fas fa-times" label="Tutup" />
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover bg-white text-nowrap mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Aksi</th>
                                            <th>No Surat Kontrol</th>
                                            <th>Jenis Kontrol</th>
                                            <th>Tgl Rencana Kontrol</th>
                                            <th>Terbit SEP</th>
                                            <th>No SEP Asal</th>
                                            <th>Poli Tujuan</th>
                                            <th>Dokter</th>
                                            <th>Poli Asal</th>
                                            <th>Tgl Terbit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($sepSurkonList as $skItem)
                                            <tr
                                                wire:key="sep-surkon-search-{{ $skItem['noSuratKontrol'] ?: $loop->index }}">
                                                <td>
                                                    <x-adminlte-button
                                                        wire:click="pilihSurkonSep('{{ $skItem['noSuratKontrol'] }}')"
                                                        class="btn-xs" theme="success" icon="fas fa-check"
                                                        label="Pilih" />
                                                </td>
                                                <td class="font-weight-bold">{{ $skItem['noSuratKontrol'] ?: '-' }}</td>
                                                <td>
                                                    <span
                                                        class="badge {{ stripos($skItem['namaJnsKontrol'], 'SPRI') !== false ? 'badge-info' : 'badge-warning' }}">
                                                        {{ $skItem['namaJnsKontrol'] ?: '-' }}
                                                    </span>
                                                </td>
                                                <td>{{ $skItem['tglRencanaKontrol'] ?: '-' }}</td>
                                                <td>
                                                    <span
                                                        class="badge {{ $skItem['terbitSEP'] === 'Belum' ? 'badge-success' : 'badge-secondary' }}">
                                                        {{ $skItem['terbitSEP'] ?: '-' }}
                                                    </span>
                                                </td>
                                                <td>{{ $skItem['noSepAsalKontrol'] ?: '-' }}</td>
                                                <td>{{ $skItem['poliTujuan'] ? $skItem['poliTujuan'] . ' - ' : '' }}{{ $skItem['namaPoliTujuan'] ?: '-' }}
                                                </td>
                                                <td>{{ $skItem['namaDokter'] ?: ($skItem['kodeDokter'] ?: '-') }}</td>
                                                <td>{{ $skItem['poliAsal'] ? $skItem['poliAsal'] . ' - ' : '' }}{{ $skItem['namaPoliAsal'] ?: '-' }}
                                                </td>
                                                <td>{{ $skItem['tglTerbitKontrol'] ?: '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center text-muted">
                                                    <i class="fas fa-inbox mr-1"></i>Tidak ada data Surat Kontrol /
                                                    SPRI ditemukan.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <x-slot name="footerSlot">
                        <x-adminlte-button wire:click="simpanSep" wire:loading.attr="disabled"
                            wire:target="simpanSep,buatSep,updateSep"
                            wire:confirm="{{ $editingNoSep ? 'Apakah anda yakin akan memperbarui SEP ini?' : 'Apakah anda yakin data pembuatan SEP sudah benar?' }}"
                            theme="{{ $editingNoSep ? 'warning' : 'success' }}" icon="fas fa-save" class="btn-sm"
                            label="{{ $editingNoSep ? 'Update SEP' : 'Simpan SEP' }}" />
                        <x-adminlte-button wire:click="openTambahSep" theme="secondary" icon="fas fa-times"
                            class="btn-sm" label="Batal" />
                        <span wire:loading wire:target="simpanSep,buatSep,updateSep,cariRujukanSep,cariSurkonSep"
                            class="text-muted small ml-2">
                            <i class="fas fa-spinner fa-spin"></i> Memproses VClaim...
                        </span>
                    </x-slot>
                </x-adminlte-card>
            @endif

            <div class="table-responsive">
                <table class="table table-sm table-hover table-bordered mb-0 small">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-nowrap">No. SEP</th>
                            <th class="text-nowrap">Tgl SEP &amp; Pulang</th>
                            <th class="text-nowrap">Aksi</th>
                            <th class="text-nowrap">Peserta</th>
                            <th class="text-nowrap">Pelayanan &amp; Kelas</th>
                            <th style="min-width: 170px;">Poli &amp; PPK Pelayanan</th>
                            <th style="min-width: 210px;">Diagnosa &amp; No. Rujukan</th>
                            <th class="text-nowrap">Flag &amp; Asuransi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($seps as $sep)
                            @php
                                $jnsRaw = (string) ($sep->jnsPelayanan ?? '');
                                $isRanap = $jnsRaw === '1' || stripos($jnsRaw, 'inap') !== false;
                                $isCurrentSep =
                                    ($kunjungan?->sep ?? null) && ($sep->noSep ?? null) === $kunjungan->sep;
                            @endphp
                            <tr wire:key="sep-{{ $sep->noSep ?? $loop->index }}"
                                class="{{ $isCurrentSep ? 'table-success' : '' }}">
                                <td class="text-nowrap">
                                    <div class="font-weight-bold text-monospace">{{ $sep->noSep ?? '-' }}</div>
                                    @if ($isCurrentSep)
                                        <span class="badge badge-success mt-1">SEP Kunjungan Aktif</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <div>
                                        <span class="text-muted">SEP:</span>
                                        <strong>{{ !empty($sep->tglSep) ? \Carbon\Carbon::parse($sep->tglSep)->format('d/m/Y') : '-' }}</strong>
                                    </div>
                                    <div>
                                        <span class="text-muted">Pulang:</span>
                                        {{ !empty($sep->tglPlgSep) ? \Carbon\Carbon::parse($sep->tglPlgSep)->format('d/m/Y') : '-' }}
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <div class="btn-group btn-group-xs">
                                        <x-adminlte-button class="btn-xs"
                                            onclick="window.open('{{ route('vclaim.sep_print') }}?noSep={{ $sep->noSep }}', 'SEP Print', 'window settings');"
                                            theme="primary" icon="fas fa-print" label="Print" />
                                        <x-adminlte-button wire:click="editSep('{{ $sep->noSep }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="editSep('{{ $sep->noSep }}')" class="btn-xs"
                                            label="Edit" theme="info" icon="fas fa-edit" />
                                        <x-adminlte-button wire:click="getsepinternal('{{ $sep->noSep }}')"
                                            class="btn-xs" label="SEP Internal" theme="warning" icon="fas fa-eye" />
                                        @can('rajal-pendaftaran')
                                            <x-adminlte-button wire:click="konfirmasiHapusSep('{{ $sep->noSep }}')"
                                                class="btn-xs" label="Hapus" theme="danger" icon="fas fa-trash" />
                                        @endcan
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <div class="font-weight-bold">{{ $sep->namaPeserta ?? '-' }}</div>
                                    <div class="text-muted text-monospace">Kartu: {{ $sep->noKartu ?? '-' }}</div>
                                </td>
                                <td class="text-nowrap">
                                    <div>
                                        @if ($jnsRaw !== '')
                                            <span class="badge {{ $isRanap ? 'badge-primary' : 'badge-info' }}">
                                                {{ $isRanap ? 'Rawat Inap' : 'Rawat Jalan' }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                    <div class="mt-1">
                                        <span class="badge badge-light border">Kelas: {{ $sep->kelasRawat ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <span class="text-muted">Poli:</span>
                                        <strong>{{ $sep->poli ?: '-' }}</strong>
                                    </div>
                                    <div>
                                        <span class="text-muted">Poli Tujuan:</span>
                                        {{ $sep->poliTujSep ?: '-' }}
                                    </div>
                                    <div>
                                        <span class="text-muted">PPK:</span>
                                        {{ $sep->ppkPelayanan ?: '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="font-weight-bold">{{ $sep->diagnosa ?: '-' }}</div>
                                    <div class="text-muted mt-1">
                                        Rujukan:
                                        <span class="text-monospace text-dark">{{ $sep->noRujukan ?: '-' }}</span>
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <div>
                                        <span class="text-muted">Flag:</span>
                                        @if (!empty($sep->flag))
                                            <span class="badge badge-light border">{{ $sep->flag }}</span>
                                        @else
                                            -
                                        @endif
                                    </div>
                                    <div class="mt-1">
                                        <span class="text-muted">Asuransi:</span>
                                        {{ $sep->asuransi ?: '-' }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">
                                    <i class="fas fa-inbox mr-1"></i>{{ $sepHistoryMessage ?: 'Tidak ada data SEP dalam 90 hari terakhir.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click='openSep' class="btn-sm" label="Tutup" theme="secondary"
                    icon="fas fa-times" />
            </x-slot>
        </x-modal>
    @endif
    @if ($formSepInternal)
        <x-modal size="xl" title="SEP Internal {{ $activeNoSep }}" icon="fas fa-file-medical"
            theme="dark" closeAction="openSepInternal">
            <table class="table table-bordered table-hover table-sm table-responsive text-nowrap">
                <tr>
                    <th>tujuanrujuk</th>
                    <th>nmtujuanrujuk</th>
                    <th>nmpoliasal</th>
                    <th>tglrujukinternal</th>
                    <th>nosep</th>
                    <th>nosepref</th>
                    <th>ppkpelsep</th>
                    <th>nokapst</th>
                    <th>tglsep</th>
                    <th>nosurat</th>
                    <th>Action</th>
                    <th>flaginternal</th>
                    <th>kdpoliasal</th>
                    <th>kdpolituj</th>
                    <th>kdpenunjang</th>
                    <th>nmpenunjang</th>
                    <th>diagppk</th>
                    <th>kddokter</th>
                    <th>nmdokter</th>
                    <th>flagprosedur</th>
                    <th>opsikonsul</th>
                    <th>flagsep</th>
                    <th>fuser</th>
                    <th>fdate</th>
                    <th>nmdiag</th>
                </tr>
                @forelse ($sepinternals as $sep)
                    <tr wire:key="sepinternal-{{ $sep->nosurat ?? $loop->index }}">
                        <td>{{ $sep->tujuanrujuk ?? '-' }}</td>
                        <td>{{ $sep->nmtujuanrujuk ?? '-' }}</td>
                        <td>{{ $sep->nmpoliasal ?? '-' }}</td>
                        <td>{{ $sep->tglrujukinternal ?? '-' }}</td>
                        <td>{{ $sep->nosep ?? '-' }}</td>
                        <td>{{ $sep->nosepref ?? '-' }}</td>
                        <td>{{ $sep->ppkpelsep ?? '-' }}</td>
                        <td>{{ $sep->nokapst ?? '-' }}</td>
                        <td>{{ $sep->tglsep ?? '-' }}</td>
                        <td>{{ $sep->nosurat ?? '-' }}</td>
                        <td>
                            <x-adminlte-button
                                wire:click="konfirmasiHapusSepInternal('{{ $sep->nosep }}','{{ $sep->nosurat }}','{{ $sep->tglrujukinternal }}','{{ $sep->tujuanrujuk }}')"
                                class="btn-xs" label="Hapus" theme="danger" icon="fas fa-trash" />
                        </td>
                        <td>{{ $sep->flaginternal ?? '-' }}</td>
                        <td>{{ $sep->kdpoliasal ?? '-' }}</td>
                        <td>{{ $sep->kdpolituj ?? '-' }}</td>
                        <td>{{ $sep->kdpenunjang ?? '-' }}</td>
                        <td>{{ $sep->nmpenunjang ?? '-' }}</td>
                        <td>{{ $sep->diagppk ?? '-' }}</td>
                        <td>{{ $sep->kddokter ?? '-' }}</td>
                        <td>{{ $sep->nmdokter ?? '-' }}</td>
                        <td>{{ $sep->flagprosedur ?? '-' }}</td>
                        <td>{{ $sep->opsikonsul ?? '-' }}</td>
                        <td>{{ $sep->flagsep ?? '-' }}</td>
                        <td>{{ $sep->fuser ?? '-' }}</td>
                        <td>{{ $sep->fdate ?? '-' }}</td>
                        <td>{{ $sep->nmdiag ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="25" class="text-center text-muted">Tidak ada data SEP Internal.</td>
                    </tr>
                @endforelse
            </table>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click='openSepInternal' class="btn-sm" label="Tutup" theme="secondary"
                    icon="fas fa-times" />
            </x-slot>
        </x-modal>
    @endif
    @if ($confirmHapusSepNo)
        <x-modal size="md" title="Peringatan Penghapusan SEP BPJS" icon="fas fa-exclamation-triangle"
            theme="danger" closeAction="batalHapusSep">
            <div class="alert alert-warning mb-2">
                <i class="fas fa-exclamation-circle mr-1"></i>
                <strong>Perhatian!</strong> Penghapusan SEP bersifat permanen pada server BPJS VClaim.
            </div>
            <p class="mb-1">Apakah Anda yakin ingin menghapus SEP berikut?</p>
            <div class="p-2 bg-light border rounded font-weight-bold text-monospace">
                {{ $confirmHapusSepNo }}
            </div>
            @if ($kunjungan?->sep === $confirmHapusSepNo)
                <small class="text-danger d-block mt-2">
                    <i class="fas fa-info-circle mr-1"></i>SEP ini sedang terhubung dengan kunjungan &amp; antrian aktif, dan akan dilepas setelah dihapus.
                </small>
            @endif
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="batalHapusSep" class="btn-sm" label="Batal" theme="secondary"
                    icon="fas fa-times" />
                <x-adminlte-button wire:click="hapusConfirmedSep" wire:loading.attr="disabled"
                    wire:target="hapusConfirmedSep,hapus" class="btn-sm" label="Ya, Hapus SEP" theme="danger"
                    icon="fas fa-trash" />
            </x-slot>
        </x-modal>
    @endif

    @if ($confirmHapusSepInternal)
        <x-modal size="md" title="Peringatan Penghapusan SEP Internal" icon="fas fa-exclamation-triangle"
            theme="danger" closeAction="batalHapusSepInternal">
            <div class="alert alert-warning mb-2">
                <i class="fas fa-exclamation-circle mr-1"></i>
                <strong>Perhatian!</strong> Data SEP Internal akan dihapus permanen dari BPJS VClaim.
            </div>
            <p class="mb-2">Apakah Anda yakin ingin menghapus SEP Internal berikut?</p>
            <table class="table table-sm table-bordered mb-0">
                <tr>
                    <th style="width: 40%;">No SEP</th>
                    <td class="text-monospace font-weight-bold">{{ $confirmHapusSepInternal['noSep'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>No Surat</th>
                    <td class="text-monospace">{{ $confirmHapusSepInternal['noSurat'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tgl Rujuk Internal</th>
                    <td>{{ $confirmHapusSepInternal['tglRujukanInternal'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kode Poli Tujuan</th>
                    <td>{{ $confirmHapusSepInternal['kdPoliTuj'] ?? '-' }}</td>
                </tr>
            </table>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="batalHapusSepInternal" class="btn-sm" label="Batal" theme="secondary"
                    icon="fas fa-times" />
                <x-adminlte-button wire:click="hapusConfirmedSepInternal" wire:loading.attr="disabled"
                    wire:target="hapusConfirmedSepInternal,hapussepinternal" class="btn-sm"
                    label="Ya, Hapus SEP Internal" theme="danger" icon="fas fa-trash" />
            </x-slot>
        </x-modal>
    @endif

    @if ($formSurkon)
        <livewire:pasien.surat-kontrol-pasien :nomorkartu="$nomorkartu ?: ($kunjungan?->nomorkartu ?: $pasien?->nomorkartu)" :kunjungan="$kunjungan"
            :wire:key="'surkon-' . ($kunjungan?->kode ?? ($nomorkartu ?: $pasien?->nomorkartu) ?? 'default')" />
    @endif

    @if ($formRelasi)
        <x-modal size="xl" title="Peta Relasi Berkas BPJS (Rujukan / SPRI → SEP → Surat Kontrol)"
            icon="fas fa-project-diagram" theme="info" closeAction="openRelasi">
            <style>
                .bpjs-relasi-canvas {
                    overflow-x: hidden;
                    padding: 4px 0;
                }

                .bpjs-chain-box {
                    background: #ffffff;
                    border: 1px solid #dee2e6;
                    border-radius: 6px;
                    padding: 10px 12px;
                    margin-bottom: 12px;
                }

                .bpjs-chain-box.has-active {
                    border-color: #28a745;
                    box-shadow: 0 0 0 1px rgba(40, 167, 69, 0.2);
                }

                .bpjs-tree-node {
                    display: flex;
                    flex-direction: column;
                    width: 100%;
                    min-width: 0;
                }

                .bpjs-doc-card {
                    width: 100%;
                    min-width: 0;
                    border: 1px solid #dee2e6;
                    border-radius: 6px;
                    padding: 8px 10px;
                    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
                }

                .bpjs-doc-card.is-active-sep {
                    border: 2px solid #28a745;
                    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
                }

                .bpjs-doc-number {
                    font-family: monospace;
                    font-size: 0.8rem;
                    font-weight: 700;
                    color: #212529;
                    word-break: break-all;
                }

                .bpjs-doc-meta {
                    font-size: 0.74rem;
                    line-height: 1.4;
                    color: #495057;
                    display: flex;
                    flex-wrap: wrap;
                    gap: 4px 14px;
                    margin-top: 5px;
                }

                .bpjs-doc-meta-item {
                    min-width: 0;
                    word-break: break-word;
                }

                .bpjs-tree-children {
                    position: relative;
                    display: flex;
                    flex-direction: column;
                    gap: 8px;
                    margin-top: 8px;
                    margin-left: 10px;
                    padding-left: 14px;
                    border-left: 2px dashed #adb5bd;
                }

                .bpjs-tree-child-wrap {
                    position: relative;
                    min-width: 0;
                }

                .bpjs-tree-child-wrap::before {
                    content: '';
                    position: absolute;
                    left: -14px;
                    top: 18px;
                    width: 12px;
                    border-top: 2px dashed #adb5bd;
                }

                @media (max-width: 575.98px) {
                    .bpjs-tree-children {
                        margin-left: 6px;
                        padding-left: 10px;
                    }

                    .bpjs-tree-child-wrap::before {
                        left: -10px;
                        width: 8px;
                    }
                }
            </style>

            @php
                $filteredChains = array_values(
                    array_filter($relasiChains, function ($chain) use ($relasiFilter) {
                        if ($relasiFilter === 'active') {
                            return !empty($chain['has_active']);
                        }
                        if ($relasiFilter === 'rajal') {
                            return ($chain['flow_type'] ?? '') === 'rajal';
                        }
                        if ($relasiFilter === 'ranap') {
                            return ($chain['flow_type'] ?? '') === 'ranap';
                        }
                        return true;
                    }),
                );
            @endphp

            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2 pb-2 border-bottom"
                style="gap: 8px;">
                <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                    <span class="badge badge-info px-2 py-1">
                        <i class="fas fa-clinic-medical mr-1"></i>Rujukan: {{ $relasiSummary['rujukan'] ?? 0 }}
                    </span>
                    <span class="badge px-2 py-1" style="background-color: #6f42c1; color: #fff;">
                        <i class="fas fa-bed mr-1"></i>SPRI: {{ $relasiSummary['spri'] ?? 0 }}
                    </span>
                    <span class="badge badge-success px-2 py-1">
                        <i class="fas fa-file-medical-alt mr-1"></i>SEP: {{ $relasiSummary['sep'] ?? 0 }}
                    </span>
                    <span class="badge badge-warning px-2 py-1">
                        <i class="fas fa-calendar-check mr-1"></i>Surat Kontrol: {{ $relasiSummary['surkon'] ?? 0 }}
                    </span>
                    <span class="badge badge-light border px-2 py-1">
                        <i class="fas fa-sitemap mr-1"></i>Total Alur: {{ $relasiSummary['chains'] ?? 0 }}
                    </span>
                </div>
                <div class="d-flex flex-wrap align-items-center" style="gap: 4px;">
                    <div class="btn-group btn-group-xs">
                        <button type="button" wire:click="setRelasiFilter('all')"
                            class="btn btn-xs {{ $relasiFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            Semua
                        </button>
                        <button type="button" wire:click="setRelasiFilter('active')"
                            class="btn btn-xs {{ $relasiFilter === 'active' ? 'btn-success' : 'btn-outline-secondary' }}">
                            Kunjungan Ini
                        </button>
                        <button type="button" wire:click="setRelasiFilter('rajal')"
                            class="btn btn-xs {{ $relasiFilter === 'rajal' ? 'btn-info' : 'btn-outline-secondary' }}">
                            Alur Rajal
                        </button>
                        <button type="button" wire:click="setRelasiFilter('ranap')"
                            class="btn btn-xs {{ $relasiFilter === 'ranap' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            Alur Ranap
                        </button>
                    </div>
                    <x-adminlte-button wire:click="loadRelasiBerkas" wire:loading.attr="disabled"
                        wire:target="loadRelasiBerkas" class="btn-xs" theme="outline-info" icon="fas fa-sync-alt"
                        label="Refresh VClaim" />
                </div>
            </div>

            <div class="bpjs-relasi-canvas">
                @forelse ($filteredChains as $chain)
                    <div class="bpjs-chain-box {{ !empty($chain['has_active']) ? 'has-active' : '' }}"
                        wire:key="relasi-chain-{{ $loop->index }}">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small font-weight-bold text-muted">
                                <i class="fas fa-stream mr-1"></i>
                                {{ ($chain['flow_type'] ?? '') === 'ranap' ? 'Alur Rawat Inap (SPRI → SEP → Kontrol)' : 'Alur Rawat Jalan (Rujukan → SEP → Kontrol)' }}
                            </span>
                            @if (!empty($chain['has_active']))
                                <span class="badge badge-success">
                                    <i class="fas fa-star mr-1"></i>Memuat SEP Kunjungan Ini
                                </span>
                            @endif
                        </div>
                        @include('livewire.pasien.partials.relasi-berkas-node', ['node' => $chain])
                    </div>
                @empty
                    <div class="alert alert-info mb-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Tidak ada alur berkas BPJS yang sesuai dengan filter saat ini.
                    </div>
                @endforelse
            </div>

            @if (count($relasiUnlinkedSurkons) > 0)
                <div class="mt-2 pt-2 border-top">
                    <div class="small font-weight-bold text-muted mb-2">
                        <i class="fas fa-unlink mr-1"></i>Surat Kontrol / SPRI dengan SEP Asal di Luar Rentang 90 Hari
                    </div>
                    <div class="row">
                        @foreach ($relasiUnlinkedSurkons as $skItem)
                            <div class="col-12 col-lg-6 mb-2">
                                @include('livewire.pasien.partials.relasi-berkas-node', [
                                    'node' => array_merge($skItem, ['children' => []]),
                                ])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-2 p-2 rounded bg-light border small text-muted">
                <i class="fas fa-book mr-1 text-info"></i>
                <strong>Referensi Relasi VClaim:</strong>
                <code>SEP.noRujukan</code> terhubung ke <code>Rujukan.noKunjungan</code> atau
                <code>SPRI/Surkon.noSuratKontrol</code>;
                <code>Surkon/SPRI.noSepAsalKontrol</code> terhubung ke <code>SEP.noSep</code> asal. Masa berlaku Rujukan
                FKTP maksimal 90 hari.
            </div>

            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="openRelasi" class="btn-sm" label="Tutup" theme="secondary"
                    icon="fas fa-times" />
            </x-slot>
        </x-modal>
    @endif

    @script
        <script>
            $wire.on('berkas-sep-toast', (payload) => {
                const data = Array.isArray(payload) ? payload[0] : payload;
                const message = data?.message ?? '';
                const icon = data?.type ?? 'info';
                if (!message) return;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: icon,
                        title: message,
                        showConfirmButton: false,
                        timer: 4000,
                        timerProgressBar: true,
                    });
                }
            });
        </script>
    @endscript
</div>
