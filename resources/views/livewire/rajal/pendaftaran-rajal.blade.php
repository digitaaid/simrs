<div class="row">
    <x-flash-message />

    {{-- Ringkasan KPI Interaktif (Klik untuk Filter Cepat) --}}
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6 mb-2" role="button" style="cursor: pointer;" wire:click="setFilterJenis('')">
                <div class="{{ $filterJenis === '' && $filterStatus === '' ? 'border border-primary rounded shadow-sm' : '' }}">
                    <x-adminlte-small-box
                        title="{{ $stats['total'] }}"
                        text="Total Pasien Aktif"
                        theme="primary"
                        icon="fas fa-users"
                        class="mb-0" />
                </div>
            </div>
            <div class="col-lg-3 col-6 mb-2" role="button" style="cursor: pointer;" wire:click="setFilterJenis('JKN')">
                <div class="{{ $filterJenis === 'JKN' ? 'border border-success rounded shadow-sm' : '' }}">
                    <x-adminlte-small-box
                        title="{{ $stats['jkn'] }}"
                        text="Pasien JKN"
                        theme="success"
                        icon="fas fa-id-card"
                        class="mb-0" />
                </div>
            </div>
            <div class="col-lg-3 col-6 mb-2" role="button" style="cursor: pointer;" wire:click="setFilterJenis('NON-JKN')">
                <div class="{{ $filterJenis === 'NON-JKN' ? 'border border-warning rounded shadow-sm' : '' }}">
                    <x-adminlte-small-box
                        title="{{ $stats['non_jkn'] }}"
                        text="Pasien NON-JKN"
                        theme="warning"
                        icon="fas fa-user-tag"
                        class="mb-0" />
                </div>
            </div>
            <div class="col-lg-3 col-6 mb-2" role="button" style="cursor: pointer;" wire:click="setFilterJenis('MJKN')">
                <div class="{{ $filterJenis === 'MJKN' ? 'border border-info rounded shadow-sm' : '' }}">
                    <x-adminlte-small-box
                        title="{{ $stats['mjkn_total'] }}"
                        text="Mobile JKN ({{ $stats['pemanfaatan'] }}% Selesai)"
                        theme="info"
                        icon="fas fa-mobile-alt"
                        class="mb-0" />
                </div>
            </div>
        </div>
    </div>

    {{-- Card Utama Data Antrian Pendaftaran --}}
    <div class="col-md-12">
        <x-adminlte-card title="Data Antrians Pendaftaran Rawat Jalan" theme="secondary" icon="fas fa-clipboard-list">
            <x-slot name="toolsSlot">
                <span wire:loading wire:target="search,tanggalperiksa,jadwal,caritanggal,filterJenis,filterStatus,setHariIni,prevTanggal,nextTanggal,resetFilter" class="badge badge-warning mr-2">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Memuat...
                </span>
                <span class="badge badge-light mr-2">
                    {{ $antrians->count() }} Antrian
                </span>
                <button type="button" wire:click="setHariIni" class="btn btn-xs btn-info mr-1" title="Tampilkan antrian hari ini">
                    <i class="fas fa-calendar-day mr-1"></i> Hari Ini
                </button>
                <button type="button" wire:click="resetFilter" class="btn btn-xs btn-default mr-1" title="Reset semua filter">
                    <i class="fas fa-undo mr-1"></i> Reset
                </button>
                <button type="button"
                    wire:click="bukaLaporanModal"
                    wire:loading.attr="disabled"
                    wire:target="bukaLaporanModal"
                    class="btn btn-xs btn-success mr-1"
                    title="Lihat laporan harian Poli Rajal & kirim ke WhatsApp">
                    <i class="fab fa-whatsapp mr-1"></i>
                    <span wire:loading.remove wire:target="bukaLaporanModal">Laporan WA</span>
                    <span wire:loading wire:target="bukaLaporanModal">Menyiapkan...</span>
                </button>
                <button type="button"
                    wire:click="laporanpendaftaran('{{ $tanggalperiksa }}')"
                    wire:loading.attr="disabled"
                    wire:target="laporanpendaftaran"
                    class="btn btn-xs btn-outline-success"
                    title="Unduh laporan kunjungan Excel">
                    <i class="fas fa-file-excel mr-1"></i>
                    <span wire:loading.remove wire:target="laporanpendaftaran">Export</span>
                    <span wire:loading wire:target="laporanpendaftaran">Mengunduh...</span>
                </button>
            </x-slot>

            {{-- Baris Filter & Pencarian --}}
            <div class="row mb-2">
                <div class="col-md-3 col-sm-6 mb-2">
                    <label class="small font-weight-bold mb-1">Tanggal Periksa</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <button type="button" wire:click="prevTanggal" class="btn btn-default" title="Hari sebelumnya">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                        </div>
                        <input type="date" wire:model.live="tanggalperiksa" name="tanggalperiksa" class="form-control form-control-sm">
                        <div class="input-group-append">
                            <button type="button" wire:click="nextTanggal" class="btn btn-default" title="Hari berikutnya">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                    @if ($tanggalperiksa)
                        <small class="text-muted d-block mt-1">
                            <i class="far fa-calendar-check mr-1"></i>{{ \Carbon\Carbon::parse($tanggalperiksa)->translatedFormat('l, d F Y') }}
                        </small>
                    @else
                        <small class="text-info d-block mt-1">
                            <i class="fas fa-globe mr-1"></i>Pencarian lintas tanggal (maks. 100 data)
                        </small>
                    @endif
                </div>

                <div class="col-md-3 col-sm-6 mb-2">
                    <label class="small font-weight-bold mb-1">Poliklinik &amp; Dokter</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-user-md"></i></span>
                        </div>
                        <select wire:model.live="jadwal" name="jadwal" class="form-control form-control-sm">
                            <option value="">Semua Jadwal ({{ $jadwals->count() }})</option>
                            @foreach ($jadwals as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->namapoli }} - {{ $item->namadokter }} ({{ $item->jampraktek }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-6 mb-2">
                    <label class="small font-weight-bold mb-1">Status Antrian</label>
                    <select wire:model.live="filterStatus" class="form-control form-control-sm">
                        <option value="">Semua Status</option>
                        <option value="belum_proses">Menunggu / Proses ({{ $stats['belum_proses'] }})</option>
                        <option value="poli">Poliklinik (3-4)</option>
                        <option value="farmasi">Farmasi (5-6)</option>
                        <option value="selesai">Selesai (7)</option>
                        <option value="batal">Batal (99)</option>
                        <option value="belum_sep">JKN Belum SEP ({{ $stats['belum_sep'] }})</option>
                    </select>
                </div>

                <div class="col-md-4 col-sm-6 mb-2">
                    <label class="small font-weight-bold mb-1">Cari Pasien / Antrian</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text"
                            wire:model.live.debounce.400ms="search"
                            wire:keydown.enter="caritanggal"
                            name="search"
                            class="form-control form-control-sm"
                            placeholder="Nama, No RM, Kodebooking, NIK, BPJS, SEP...">
                        <div class="input-group-append">
                            @if ($search !== '')
                                <button type="button" wire:click="$set('search', '')" class="btn btn-default" title="Hapus pencarian">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                            <button type="button" wire:click="caritanggal" wire:loading.attr="disabled"
                                wire:target="caritanggal,search,tanggalperiksa,jadwal,resetFilter"
                                class="btn btn-primary" title="Cari riwayat kunjungan semua waktu">
                                Cari
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            @if (!$tanggalperiksa && trim((string) $search) !== '')
                <div class="alert alert-info py-1 px-2 mb-2 d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-history mr-1"></i>
                        Menampilkan riwayat kunjungan pasien semua waktu (maks. 100 data terbaru) untuk pencarian:
                        <strong>{{ $search }}</strong>
                    </span>
                    <button type="button" wire:click="setHariIni" wire:loading.attr="disabled"
                        class="btn btn-xs btn-light border">
                        <i class="fas fa-calendar-day mr-1"></i> Kembali ke Hari Ini
                    </button>
                </div>
            @endif

            {{-- Tombol Daftar Rajal & Filter Cepat --}}
            <div class="d-flex flex-wrap align-items-center mb-2 pb-2 border-bottom">
                <a href="{{ route('pendaftaran.rajal.proses', 0) }}" class="btn btn-xs btn-success mr-3 mb-1" title="Daftarkan pasien rawat jalan baru">
                    <i class="fas fa-user-plus mr-1"></i> Daftar Rajal
                </a>
                @if ($stats['belum_proses'] > 0 || $stats['belum_sep'] > 0 || $filterJenis !== '' || $filterStatus !== '' || $jadwal || $search !== '')
                    <small class="text-muted font-weight-bold mr-2 mb-1">Filter Cepat:</small>
                    @if ($stats['belum_proses'] > 0)
                        <button type="button"
                            wire:click="setFilterStatus('belum_proses')"
                            class="btn btn-xs {{ $filterStatus === 'belum_proses' ? 'btn-warning' : 'btn-outline-warning' }} mr-1 mb-1">
                            <i class="fas fa-clock mr-1"></i> Belum Proses ({{ $stats['belum_proses'] }})
                        </button>
                    @endif
                    @if ($stats['belum_sep'] > 0)
                        <button type="button"
                            wire:click="setFilterStatus('belum_sep')"
                            class="btn btn-xs {{ $filterStatus === 'belum_sep' ? 'btn-danger' : 'btn-outline-danger' }} mr-1 mb-1">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Belum Input SEP ({{ $stats['belum_sep'] }})
                        </button>
                    @endif
                    @if ($filterJenis !== '' || $filterStatus !== '' || $jadwal || $search !== '')
                        <button type="button" wire:click="resetFilter" class="btn btn-xs btn-link text-secondary mb-1">
                            <i class="fas fa-times-circle mr-1"></i> Bersihkan Filter
                        </button>
                    @endif
                @endif
            </div>

            <x-footer-card-message />

            {{-- Loading Placeholder --}}
            <div wire:loading wire:target="search,tanggalperiksa,jadwal,caritanggal,filterJenis,filterStatus,sort,setHariIni,prevTanggal,nextTanggal,resetFilter" class="mb-2">
                <div class="alert alert-info py-2 px-3 mb-2 d-flex align-items-center">
                    <div class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></div>
                    <span>Sedang memuat data antrian pasien, mohon tunggu...</span>
                </div>
                @include('components.placeholder.placeholder-text')
            </div>

            {{-- Tabel Antrian Ringkas & Mudah Dipindai --}}
            <div wire:loading.remove wire:target="search,tanggalperiksa,jadwal,caritanggal,filterJenis,filterStatus,sort,setHariIni,prevTanggal,nextTanggal,resetFilter">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 95px; cursor: pointer;" wire:click="sort('nomorantrean')" title="Urutkan berdasarkan Nomor Antrean">
                                    Antrian
                                    @if ($sortBy === 'nomorantrean')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1 text-primary"></i>
                                    @else
                                        <i class="fas fa-sort ml-1 text-muted"></i>
                                    @endif
                                </th>
                                <th style="width: 145px;">Kodebooking</th>
                                <th class="text-center" style="width: 80px;">Aksi</th>
                                <th>Pasien</th>
                                <th>Poli &amp; Dokter</th>
                                <th>Penjamin &amp; SEP</th>
                                <th>Surat Kontrol</th>
                                <th style="cursor: pointer;" wire:click="sort('taskid')" title="Urutkan berdasarkan Status Task ID">
                                    Status &amp; PIC
                                    @if ($sortBy === 'taskid')
                                        <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1 text-primary"></i>
                                    @else
                                        <i class="fas fa-sort ml-1 text-muted"></i>
                                    @endif
                                </th>
                                <th class="text-right" style="width: 115px;">Layanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($antrians as $item)
                                @php
                                    $isMissingSep = $item->taskid != 99 && $item->jenispasien == 'JKN' && $item->nomorkartu && empty($item->sep);
                                    $isBatal = (int) $item->taskid === 99;
                                    $estimasiFormatted = is_numeric($item->estimasidilayani)
                                        ? \Carbon\Carbon::createFromTimestampMs($item->estimasidilayani, 'Asia/Jakarta')->format('H:i')
                                        : null;
                                @endphp
                                <tr wire:key="pendaftaran-rajal-{{ $item->id }}"
                                    class="{{ $isBatal ? 'table-secondary text-muted' : ($isMissingSep ? 'table-danger' : '') }}">
                                    <td class="text-nowrap align-middle">
                                        <div>
                                            <span class="badge badge-dark">{{ $item->nomorantrean }}</span>
                                            <small class="text-muted ml-1">#{{ $item->angkaantrean }}</small>
                                        </div>
                                        @if ($item->method)
                                            <small class="badge {{ $item->method === 'Mobile JKN' ? 'badge-info' : 'badge-light border' }} mt-1">
                                                {{ $item->method }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap align-middle">
                                        <span class="font-weight-bold text-dark">{{ $item->kodebooking }}</span>
                                        @if (!$tanggalperiksa && $item->tanggalperiksa)
                                            <div class="small text-primary font-weight-bold">
                                                <i class="far fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($item->tanggalperiksa)->translatedFormat('d M Y') }}
                                            </div>
                                        @endif
                                        @if ($estimasiFormatted)
                                            <div class="small text-muted">
                                                <i class="far fa-clock mr-1"></i>Est. {{ $estimasiFormatted }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center text-nowrap align-middle">
                                        <a href="{{ route('pendaftaran.rajal.proses', $item->kodebooking) }}"
                                            class="btn btn-xs {{ $isBatal ? 'btn-outline-secondary' : 'btn-primary' }}"
                                            title="Buka proses pendaftaran {{ $item->kodebooking }}">
                                            <i class="fas fa-edit mr-1"></i> Proses
                                        </a>
                                    </td>
                                    <td class="align-middle">
                                        <div class="font-weight-bold">{{ $item->nama }}</div>
                                        <div class="small text-muted">
                                            <span class="badge badge-light border mr-1">RM: {{ $item->norm ?: '-' }}</span>
                                            @if ($item->nik)
                                                <span class="mr-1">NIK: {{ $item->nik }}</span>
                                            @endif
                                            @if ($item->nomorkartu)
                                                <span>BPJS: {{ $item->nomorkartu }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <div class="font-weight-bold">{{ $item->kunjungan->units->nama ?? $item->namapoli }}</div>
                                        <small class="text-muted">{{ $item->kunjungan->dokters->namadokter ?? $item->namadokter }}</small>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge {{ $item->jenispasien == 'JKN' ? 'badge-success' : 'badge-warning' }}">
                                            {{ $item->jenispasien }}
                                        </span>
                                        @if ($item->jenispasien == 'JKN' && $item->nomorkartu)
                                            <div class="mt-1 small">
                                                @if ($item->sep)
                                                    <span class="text-success font-weight-bold">{{ $item->sep }}</span>
                                                @else
                                                    <span class="badge badge-danger">Belum Input SEP</span>
                                                @endif
                                            </div>
                                        @endif
                                        @if ($item->kunjungan)
                                            <div class="mt-1 d-flex flex-wrap" style="gap: 3px;">
                                                <button type="button"
                                                    wire:click="toggleKunjunganFlag({{ $item->kunjungan->id }}, 'frista')"
                                                    class="btn btn-xs {{ $item->kunjungan->frista ? 'btn-success' : 'btn-outline-secondary' }}"
                                                    style="font-size: 10px; padding: 1px 5px;"
                                                    title="Klik untuk toggle status Frista">
                                                    Frista
                                                </button>
                                                <button type="button"
                                                    wire:click="toggleKunjunganFlag({{ $item->kunjungan->id }}, 'fingerprint')"
                                                    class="btn btn-xs {{ $item->kunjungan->fingerprint ? 'btn-primary' : 'btn-outline-secondary' }}"
                                                    style="font-size: 10px; padding: 1px 5px;"
                                                    title="Klik untuk toggle status Fingerprint">
                                                    Finger
                                                </button>
                                                <button type="button"
                                                    wire:click="toggleKunjunganFlag({{ $item->kunjungan->id }}, 'kessan')"
                                                    class="btn btn-xs {{ $item->kunjungan->kessan ? 'btn-info' : 'btn-outline-secondary' }}"
                                                    style="font-size: 10px; padding: 1px 5px;"
                                                    title="Klik untuk toggle status KESSAN">
                                                    KESSAN
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        @php
                                            $sk = $item->kunjungan?->suratKontrol;
                                        @endphp
                                        @if ($sk && $sk->isDibuat())
                                            <span class="badge badge-success">Sudah</span>
                                            <br>
                                            <small class="text-muted">
                                                {{ $sk->noSuratKontrol }}
                                                @if ($sk->tglRencanaKontrol)
                                                    ({{ $sk->tglRencanaKontrol->format('d/m/Y') }})
                                                @endif
                                            </small>
                                        @elseif ($sk && $sk->isTidakKontrol())
                                            <span class="badge badge-info">Tidak Kontrol</span>
                                            <br>
                                            <small class="text-muted" title="{{ $sk->alasan_tidak_kontrol }}{{ $sk->catatan && $sk->catatan !== $sk->alasan_tidak_kontrol ? ' - ' . $sk->catatan : '' }}">
                                                {{ \Illuminate\Support\Str::limit($sk->alasan_tidak_kontrol, 45) }}
                                                @if ($sk->catatan && $sk->catatan !== $sk->alasan_tidak_kontrol)
                                                    <br>{{ \Illuminate\Support\Str::limit($sk->catatan, 45) }}
                                                @endif
                                            </small>
                                        @elseif ($item->kunjungan && $item->jenispasien == 'JKN')
                                            <span class="badge badge-danger">Belum</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <div>
                                            @switch($item->taskid)
                                                @case(0)
                                                    <span class="badge badge-secondary">98. Belum Checkin</span>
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
                                                    <span class="badge badge-primary">6. Racik Obat</span>
                                                @break
                                                @case(7)
                                                    <span class="badge badge-success">7. Selesai</span>
                                                @break
                                                @case(99)
                                                    <span class="badge badge-danger">99. Batal</span>
                                                @break
                                                @default
                                                    <span class="badge badge-secondary">{{ $item->taskid }}</span>
                                            @endswitch
                                        </div>
                                        <div class="small mt-1">
                                            @if ($item->kunjungan?->status)
                                                @switch($item->kunjungan->status)
                                                    @case(1)
                                                        <span class="badge badge-warning">Aktif</span>
                                                    @break
                                                    @case(2)
                                                        <span class="badge badge-success">Selesai</span>
                                                    @break
                                                    @case(99)
                                                        <span class="badge badge-danger">Batal</span>
                                                    @break
                                                    @default
                                                        <span class="badge badge-secondary">{{ $item->kunjungan->status }}</span>
                                                @endswitch
                                            @endif
                                            <span class="text-muted">{{ $item->pic1->name ?? 'Belum Didaftarkan' }}</span>
                                        </div>
                                    </td>
                                    <td class="text-right text-nowrap align-middle font-weight-bold">
                                        {{ money($item->layanans->sum('harga'), 'IDR') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block text-secondary"></i>
                                        <div class="font-weight-bold">Tidak ada data antrian pendaftaran yang sesuai.</div>
                                        @if ($filterJenis !== '' || $filterStatus !== '' || $jadwal || $search !== '')
                                            <button type="button" wire:click="resetFilter" class="btn btn-xs btn-outline-primary mt-2">
                                                <i class="fas fa-undo mr-1"></i> Reset Semua Filter
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-adminlte-card>
    </div>

    {{-- Modal Laporan Poli Rajal & Kirim WhatsApp --}}
    @if ($showLaporanModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5); overflow-y: auto;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white py-2">
                        <h6 class="modal-title mb-0">
                            <i class="fab fa-whatsapp mr-1"></i>
                            Laporan POLI RAJAL &mdash; {{ $laporanData['hari'] ?? '' }}, {{ $laporanData['tanggal'] ?? '' }}
                            @if (!empty($laporanData['jadwal_label']))
                                <span class="badge badge-light ml-2">{{ $laporanData['jadwal_label'] }}</span>
                            @endif
                        </h6>
                        <button type="button" class="close text-white" wire:click="tutupLaporanModal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="small-box bg-primary mb-2">
                                    <div class="inner py-2">
                                        <h4 class="mb-0">{{ $this->laporanSummary['total'] ?? 0 }}</h4>
                                        <p class="mb-0">Total Pasien</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="small-box bg-success mb-2">
                                    <div class="inner py-2">
                                        <h4 class="mb-0">{{ $this->laporanSummary['bpjs'] ?? 0 }}</h4>
                                        <p class="mb-0">Pasien BPJS</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="small-box bg-warning mb-2">
                                    <div class="inner py-2">
                                        <h4 class="mb-0">{{ $this->laporanSummary['umum'] ?? 0 }}</h4>
                                        <p class="mb-0">Pasien UMUM</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-7 mb-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                    <h6 class="font-weight-bold mb-0">Input Analisa &amp; Petugas Jaga</h6>
                                    @if (!empty($laporanData['dokters']))
                                        <div class="d-flex align-items-center">
                                            <span class="badge badge-info mr-2">
                                                {{ count($selectedDokters) }} / {{ count($laporanData['dokters']) }} jadwal dipilih
                                            </span>
                                            <div class="btn-group btn-group-xs">
                                                <button type="button" class="btn btn-xs btn-outline-success" wire:click="pilihSemuaDokter">
                                                    <i class="fas fa-check-double mr-1"></i> Pilih Semua
                                                </button>
                                                <button type="button" class="btn btn-xs btn-outline-secondary" wire:click="kosongkanPilihanDokter">
                                                    <i class="fas fa-times mr-1"></i> Kosongkan
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                @if (!empty($laporanData['dokters']) && empty($selectedDokters))
                                    <div class="alert alert-warning py-1 px-2 mb-2 small">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        Belum ada jadwal dokter yang dipilih. Centang minimal satu jadwal dokter untuk dimasukkan ke laporan.
                                    </div>
                                @endif

                                @forelse ($laporanData['dokters'] ?? [] as $dokterKey => $dok)
                                    @php
                                        $isSelected = in_array($dokterKey, $selectedDokters, true);
                                    @endphp
                                    <div class="border rounded p-2 mb-2 {{ $isSelected ? 'bg-light border-success' : 'bg-white text-muted' }}"
                                        style="{{ $isSelected ? '' : 'opacity: 0.65;' }}">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <div class="custom-control custom-checkbox mr-2">
                                                <input type="checkbox"
                                                    class="custom-control-input"
                                                    id="dokterCheck_{{ $loop->index }}"
                                                    value="{{ $dokterKey }}"
                                                    wire:model.live="selectedDokters">
                                                <label class="custom-control-label font-weight-bold {{ $isSelected ? 'text-dark' : 'text-muted' }}"
                                                    for="dokterCheck_{{ $loop->index }}"
                                                    style="cursor: pointer;">
                                                    {{ $dok['nama'] }}
                                                    @if (!empty($dok['jampraktek']))
                                                        <span class="badge badge-info ml-1">{{ $dok['jampraktek'] }}</span>
                                                    @endif
                                                </label>
                                            </div>
                                            <span class="badge {{ $isSelected ? 'badge-secondary' : 'badge-light border' }}">
                                                Total: {{ $dok['total'] }} | BPJS: {{ $dok['bpjs'] }} | UMUM: {{ $dok['umum'] }}
                                            </span>
                                        </div>
                                        <input type="text"
                                            class="form-control form-control-sm"
                                            wire:model.live.debounce.300ms="analisaDokter.{{ $dokterKey }}"
                                            @disabled(! $isSelected)
                                            placeholder="Masukkan analisa untuk {{ $dok['nama'] }} (misal: Beberapa pasien umum tidak jadi berobat...)">
                                    </div>
                                @empty
                                    <div class="alert alert-info py-2 mb-2">
                                        Belum ada data kunjungan dokter pada tanggal ini.
                                    </div>
                                @endforelse

                                <div class="row mt-2">
                                    <div class="col-md-6 mb-2">
                                        <label class="small font-weight-bold mb-1">1. Admin Jaga</label>
                                        <input type="text" class="form-control form-control-sm"
                                            wire:model.live.debounce.300ms="adminJaga"
                                            placeholder="Contoh: Emeli, Tri">
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="small font-weight-bold mb-1">2. Perawat Jaga</label>
                                        <input type="text" class="form-control form-control-sm"
                                            wire:model.live.debounce.300ms="perawatJaga"
                                            placeholder="Contoh: Riska, Mela, Sani">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <h6 class="font-weight-bold mb-2">Preview Pesan WhatsApp</h6>
                                <textarea id="waLaporanPreview" class="form-control form-control-sm font-monospace" rows="16" readonly>{{ $this->laporanText }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-2">
                        <button type="button" class="btn btn-secondary btn-sm" wire:click="tutupLaporanModal">Tutup</button>
                        <button type="button" class="btn btn-outline-primary btn-sm"
                            onclick="navigator.clipboard.writeText(document.getElementById('waLaporanPreview').value).then(() => { if (typeof Swal !== 'undefined') Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Laporan berhasil disalin', showConfirmButton: false, timer: 2000 }); })">
                            <i class="fas fa-copy mr-1"></i> Salin Teks
                        </button>
                        <a href="https://wa.me/?text={{ rawurlencode($this->laporanText) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="btn btn-success btn-sm">
                            <i class="fab fa-whatsapp mr-1"></i> Kirim ke WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
