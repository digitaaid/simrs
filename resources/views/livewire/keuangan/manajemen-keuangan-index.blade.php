<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0 font-weight-bold text-primary">
                <i class="fas fa-book mr-1"></i> Manajemen Keuangan &amp; Akuntansi
            </h4>
            <small class="text-muted">Pencatatan Kas Masuk/Keluar, Beban Operasional, Jurnal Umum, Piutang Klaim &amp; Bagan Akun (COA)</small>
        </div>
        <div class="mt-2 mt-md-0">
            <button type="button" wire:click="bukaTambahTx('PEMASUKAN')" class="btn btn-success btn-sm">
                <i class="fas fa-plus-circle"></i> Kas Masuk
            </button>
            <button type="button" wire:click="bukaTambahTx('PENGELUARAN')" class="btn btn-danger btn-sm ml-1">
                <i class="fas fa-minus-circle"></i> Kas Keluar / Beban
            </button>
            <button type="button" wire:click="bukaTambahCoa()" class="btn btn-outline-primary btn-sm ml-1">
                <i class="fas fa-sitemap"></i> Tambah Akun COA
            </button>
        </div>
    </div>

    {{-- Ringkasan Kas --}}
    <div class="row">
        <div class="col-md-4">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-success"><i class="fas fa-arrow-down"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Kas Masuk (Periode)</span>
                    <span class="info-box-number">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-danger"><i class="fas fa-arrow-up"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Kas Keluar / Beban</span>
                    <span class="info-box-number">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box mb-2">
                <span class="info-box-icon {{ $saldoPeriode >= 0 ? 'bg-primary' : 'bg-dark' }}"><i class="fas fa-balance-scale"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Arus Kas Bersih (Net Cashflow)</span>
                    <span class="info-box-number">Rp {{ number_format($saldoPeriode, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <x-adminlte-card theme="primary" theme-mode="outline">
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'jurnal')"
                    class="nav-link {{ $activeTab === 'jurnal' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-exchange-alt mr-1"></i> Kas Masuk, Keluar &amp; Jurnal
                </a>
            </li>
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'piutang')"
                    class="nav-link {{ $activeTab === 'piutang' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-file-invoice-dollar mr-1"></i> Piutang Pasien &amp; Klaim BPJS/Asuransi
                </a>
            </li>
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'coa')"
                    class="nav-link {{ $activeTab === 'coa' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-sitemap mr-1"></i> Bagan Akun (COA)
                </a>
            </li>
        </ul>

        @if ($activeTab === 'jurnal')
            <div class="row mb-3">
                <div class="col-md-2">
                    <input type="date" wire:model.live="tgl_awal" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <input type="date" wire:model.live="tgl_akhir" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <select wire:model.live="filterJenis" class="form-control form-control-sm">
                        <option value="">Semua Jenis Transaksi</option>
                        <option value="PEMASUKAN">Pemasukan (Kas Masuk)</option>
                        <option value="PENGELUARAN">Pengeluaran (Kas Keluar / Beban)</option>
                        <option value="JURNAL">Jurnal Penyesuaian</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                        placeholder="Cari no bukti, deskripsi, atau pihak terkait...">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>No. Bukti</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Akun COA</th>
                            <th>Deskripsi &amp; Pihak Terkait</th>
                            <th>Metode</th>
                            <th class="text-right">Nominal</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $tx)
                            <tr wire:key="tx-{{ $tx->id }}">
                                <td class="text-nowrap"><b>{{ $tx->no_bukti }}</b></td>
                                <td class="text-nowrap">{{ $tx->tanggal?->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $tx->jenis === 'PEMASUKAN' ? 'badge-success' : ($tx->jenis === 'PENGELUARAN' ? 'badge-danger' : 'badge-info') }}">
                                        {{ $tx->jenis }}
                                    </span>
                                </td>
                                <td>
                                    <b>{{ $tx->akun?->kode }}</b> {{ $tx->akun?->nama }}
                                    @if ($tx->akunLawan)
                                        <br><small class="text-muted">Lawan: {{ $tx->akunLawan->kode }} {{ $tx->akunLawan->nama }}</small>
                                    @endif
                                </td>
                                <td>
                                    {{ $tx->deskripsi }}
                                    @if ($tx->pihak_terkait)
                                        <br><small class="text-muted">Pihak: {{ $tx->pihak_terkait }}</small>
                                    @endif
                                </td>
                                <td><span class="badge badge-light border">{{ $tx->metode_bayar }}</span></td>
                                <td class="text-right font-weight-bold {{ $tx->jenis === 'PEMASUKAN' ? 'text-success' : 'text-danger' }}">
                                    Rp {{ number_format($tx->nominal, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $tx->status === 'POSTED' ? 'badge-primary' : 'badge-secondary' }}">{{ $tx->status }}</span>
                                </td>
                                <td class="text-center">
                                    @if ($tx->status === 'POSTED' && empty($tx->referensi_type))
                                        <button type="button" wire:click="batalTx({{ $tx->id }})"
                                            wire:confirm="Batalkan transaksi {{ $tx->no_bukti }}?"
                                            class="btn btn-danger btn-xs" title="Batalkan">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    @else
                                        <span class="text-muted text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-3">Belum ada transaksi jurnal pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">{{ $transaksis->links() }}</div>
        @elseif ($activeTab === 'piutang')
            <div class="mb-3">
                <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                    placeholder="Cari nama pasien, no kwitansi, atau penjamin (BPJS/Asuransi)...">
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>No. Kwitansi</th>
                            <th>Tgl Tagihan</th>
                            <th>Umur Piutang</th>
                            <th>Pasien</th>
                            <th>Penjamin / Metode</th>
                            <th class="text-right">Total Tagihan</th>
                            <th class="text-right">Sisa Piutang</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($piutangs as $p)
                            @php $umur = $p->tanggal_bayar ? (int) $p->tanggal_bayar->diffInDays(now()) : 0; @endphp
                            <tr wire:key="piutang-{{ $p->id }}">
                                <td><b>{{ $p->no_kwitansi }}</b><br><small class="text-muted">{{ $p->no_referensi ?: $p->kode_kunjungan }}</small></td>
                                <td>{{ $p->tanggal_bayar?->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $umur > 60 ? 'badge-danger' : ($umur > 30 ? 'badge-warning' : 'badge-info') }}">
                                        {{ $umur }} hari
                                    </span>
                                </td>
                                <td><b>{{ $p->nama_pasien }}</b><br><small class="text-muted">RM: {{ $p->norm ?: '-' }}</small></td>
                                <td>{{ $p->nama_jaminan }} <span class="badge badge-light border">{{ $p->metode_bayar }}</span></td>
                                <td class="text-right">Rp {{ number_format($p->total_tagihan, 0, ',', '.') }}</td>
                                <td class="text-right text-danger font-weight-bold">Rp {{ number_format($p->sisa_piutang, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <button type="button" wire:click="bukaPelunasan({{ $p->id }})" class="btn btn-success btn-xs">
                                        <i class="fas fa-check-circle"></i> Catat Cair / Lunas
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-3">Tidak ada piutang aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">{{ $piutangs->links() }}</div>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 110px;">Kode Akun</th>
                            <th>Nama Akun</th>
                            <th>Tipe</th>
                            <th>Kategori</th>
                            <th class="text-right">Saldo Awal</th>
                            <th>Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($akuns as $a)
                            <tr>
                                <td><b>{{ $a->kode }}</b></td>
                                <td>{{ $a->nama }}</td>
                                <td><span class="badge badge-info text-uppercase">{{ $a->tipe }}</span></td>
                                <td>{{ $a->kategori ?: '-' }}</td>
                                <td class="text-right">Rp {{ number_format($a->saldo_awal, 0, ',', '.') }}</td>
                                <td><small class="text-muted">{{ $a->keterangan }}</small></td>
                                <td class="text-center">
                                    <button type="button" wire:click="bukaTambahCoa({{ $a->id }})" class="btn btn-warning btn-xs">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-adminlte-card>

    {{-- Modal Transaksi Jurnal --}}
    @if ($showModalTx)
        <x-modal size="lg" title="Catat Transaksi {{ $txJenis }}" icon="fas fa-exchange-alt"
            theme="{{ $txJenis === 'PEMASUKAN' ? 'success' : 'danger' }}" closeAction="$set('showModalTx', false)">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tanggal *</label>
                        <input type="date" wire:model="txTanggal" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Jenis Transaksi *</label>
                        <select wire:model="txJenis" class="form-control form-control-sm">
                            <option value="PEMASUKAN">PEMASUKAN (Kas Masuk)</option>
                            <option value="PENGELUARAN">PENGELUARAN (Beban / Kas Keluar)</option>
                            <option value="JURNAL">JURNAL UMUM</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Metode</label>
                        <select wire:model="txMetode" class="form-control form-control-sm">
                            <option value="TUNAI">TUNAI</option>
                            <option value="TRANSFER">TRANSFER BANK</option>
                            <option value="QRIS">QRIS</option>
                            <option value="DEBIT">DEBIT / EDC</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Akun Utama (COA) *</label>
                        <select wire:model="txAkunId" class="form-control form-control-sm">
                            <option value="">-- Pilih Akun COA --</option>
                            @foreach ($akuns as $a)
                                <option value="{{ $a->id }}">{{ $a->kode }} - {{ $a->nama }} ({{ strtoupper($a->tipe) }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Akun Lawan (Kas/Bank)</label>
                        <select wire:model="txAkunLawanId" class="form-control form-control-sm">
                            <option value="">-- Opsional --</option>
                            @foreach ($akuns as $a)
                                <option value="{{ $a->id }}">{{ $a->kode }} - {{ $a->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nominal (Rp) *</label>
                        <input type="number" min="1" wire:model="txNominal" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Pihak Terkait (Vendor / Supplier / Instansi)</label>
                        <input type="text" wire:model="txPihakTerkait" class="form-control form-control-sm" placeholder="Contoh: PLN, PBF Kimia Farma, BPJS">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group mb-0">
                        <label>Deskripsi / Uraian Transaksi *</label>
                        <input type="text" wire:model="txDeskripsi" class="form-control form-control-sm"
                            placeholder="Contoh: Pembayaran listrik bulan ini / Pembelian BMHP">
                    </div>
                </div>
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="$set('showModalTx', false)" class="btn btn-secondary btn-sm">Batal</button>
                <button type="button" wire:click="simpanTx" wire:loading.attr="disabled" class="btn btn-primary btn-sm">
                    <i class="fas fa-save"></i> Simpan &amp; Posting Jurnal
                </button>
            </x-slot>
        </x-modal>
    @endif

    {{-- Modal COA --}}
    @if ($showModalCoa)
        <x-modal size="md" title="{{ $coaId ? 'Edit Akun COA' : 'Tambah Akun COA' }}" icon="fas fa-sitemap" theme="primary"
            closeAction="$set('showModalCoa', false)">
            <div class="form-group">
                <label>Kode Akun *</label>
                <input type="text" wire:model="coaKode" class="form-control form-control-sm" placeholder="Contoh: 5-105">
            </div>
            <div class="form-group">
                <label>Nama Akun *</label>
                <input type="text" wire:model="coaNama" class="form-control form-control-sm" placeholder="Contoh: Beban Internet & Sistem IT">
            </div>
            <div class="form-group">
                <label>Tipe Akun *</label>
                <select wire:model="coaTipe" class="form-control form-control-sm">
                    @foreach ($tipeOptions as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" wire:model="coaKategori" class="form-control form-control-sm" placeholder="Contoh: Beban Operasional">
            </div>
            <div class="form-group">
                <label>Saldo Awal (Rp)</label>
                <input type="number" min="0" wire:model="coaSaldoAwal" class="form-control form-control-sm">
            </div>
            <div class="form-group mb-0">
                <label>Keterangan</label>
                <input type="text" wire:model="coaKeterangan" class="form-control form-control-sm">
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="$set('showModalCoa', false)" class="btn btn-secondary btn-sm">Batal</button>
                <button type="button" wire:click="simpanCoa" wire:loading.attr="disabled" class="btn btn-primary btn-sm">
                    <i class="fas fa-save"></i> Simpan Akun
                </button>
            </x-slot>
        </x-modal>
    @endif

    {{-- Modal Pelunasan --}}
    @if ($showModalLunas)
        <x-modal size="md" title="Catat Pelunasan Piutang ({{ $lunasKwitansi }})" icon="fas fa-check-circle" theme="success"
            closeAction="$set('showModalLunas', false)">
            <div class="form-group">
                <label>Sisa Piutang</label>
                <input type="text" class="form-control form-control-sm bg-light font-weight-bold text-danger"
                    value="Rp {{ number_format($lunasSisa, 0, ',', '.') }}" readonly>
            </div>
            <div class="form-group">
                <label>Nominal Cair / Pelunasan (Rp)</label>
                <input type="number" min="1" wire:model="lunasNominal" class="form-control form-control-sm">
            </div>
            <div class="form-group">
                <label>Metode Terima</label>
                <select wire:model="lunasMetode" class="form-control form-control-sm">
                    <option value="TRANSFER">Transfer Bank</option>
                    <option value="TUNAI">Tunai</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>
            <div class="form-group">
                <label>No. Referensi / Berita Acara Klaim</label>
                <input type="text" wire:model="lunasReferensi" class="form-control form-control-sm">
            </div>
            <div class="form-group mb-0">
                <label>Catatan</label>
                <input type="text" wire:model="lunasCatatan" class="form-control form-control-sm">
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="$set('showModalLunas', false)" class="btn btn-secondary btn-sm">Batal</button>
                <button type="button" wire:click="simpanPelunasan" wire:loading.attr="disabled" class="btn btn-success btn-sm">
                    <i class="fas fa-check"></i> Simpan Pelunasan
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
