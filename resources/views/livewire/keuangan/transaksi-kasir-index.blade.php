<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0 font-weight-bold text-primary">
                <i class="fas fa-cash-register mr-1"></i> Transaksi Penjualan &amp; Kasir Terpadu
            </h4>
            <small class="text-muted">Pembayaran terpusat Rawat Jalan, IGD, Rawat Inap &amp; Apotek — otomatis terhubung ke Jurnal &amp; Piutang</small>
        </div>
    </div>

    {{-- Ringkasan Cepat --}}
    <div class="row">
        <div class="col-md-3 col-6">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-primary"><i class="fas fa-receipt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Tagihan</span>
                    <span class="info-box-number">Rp {{ number_format($ringkasanRiwayat['total_tagihan'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-success"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Kas Diterima</span>
                    <span class="info-box-number">Rp {{ number_format($ringkasanRiwayat['total_bayar'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Sisa Piutang / Klaim</span>
                    <span class="info-box-number">Rp {{ number_format($ringkasanRiwayat['total_piutang'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="info-box mb-2">
                <span class="info-box-icon bg-info"><i class="fas fa-check-double"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Kwitansi Lunas</span>
                    <span class="info-box-number">{{ number_format($ringkasanRiwayat['jumlah_lunas']) }}</span>
                </div>
            </div>
        </div>
    </div>

    <x-adminlte-card theme="primary" theme-mode="outline">
        {{-- Filter Bar --}}
        <div class="row mb-3">
            <div class="col-md-2">
                <label class="text-xs mb-1">Tanggal Awal</label>
                <input type="date" wire:model.live="tgl_awal" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="text-xs mb-1">Tanggal Akhir</label>
                <input type="date" wire:model.live="tgl_akhir" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="text-xs mb-1">Unit Layanan</label>
                <select wire:model.live="filterSumber" class="form-control form-control-sm">
                    <option value="">Semua Layanan</option>
                    <option value="rajal">Rawat Jalan</option>
                    <option value="igd">IGD</option>
                    <option value="ranap">Rawat Inap</option>
                    <option value="apotek">Apotek</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="text-xs mb-1">Metode Bayar</label>
                <select wire:model.live="filterMetode" class="form-control form-control-sm">
                    <option value="">Semua Metode</option>
                    @foreach ($metodeOptions as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="text-xs mb-1">Pencarian (Nama / No.RM / Kode / Kwitansi)</label>
                <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                    placeholder="Ketik nama pasien, No.RM, atau No.Kwitansi...">
            </div>
        </div>

        {{-- Tabs --}}
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'antrean')"
                    class="nav-link {{ $activeTab === 'antrean' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-hourglass-half mr-1"></i> Antrean Tagihan Belum Diproses
                </a>
            </li>
            <li class="nav-item">
                <a href="#" wire:click.prevent="$set('activeTab', 'riwayat')"
                    class="nav-link {{ $activeTab === 'riwayat' ? 'active font-weight-bold' : '' }}">
                    <i class="fas fa-history mr-1"></i> Riwayat Pembayaran &amp; Kwitansi
                </a>
            </li>
        </ul>

        @if ($activeTab === 'antrean')
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Pasien</th>
                            <th>Unit / Layanan</th>
                            <th>Penjamin</th>
                            <th class="text-right">Layanan</th>
                            <th class="text-right">Farmasi</th>
                            <th class="text-right">Total Tagihan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($antreanKunjungans as $k)
                            @php
                                $lay = (float) ($k->layanans_sum_subtotal ?? 0);
                                $far = (float) ($k->resepfarmasidetails_sum_subtotal ?? 0);
                                $tot = $lay + $far;
                                $jenisBadge = match ((string) $k->jeniskunjungan) {
                                    '5' => ['IGD', 'badge-danger'],
                                    '6' => ['Ranap', 'badge-warning'],
                                    default => ['Rajal', 'badge-primary'],
                                };
                            @endphp
                            <tr wire:key="antrean-kunj-{{ $k->id }}">
                                <td class="text-nowrap">{{ $k->tgl_masuk ? \Carbon\Carbon::parse($k->tgl_masuk)->format('d/m/Y H:i') : '-' }}</td>
                                <td class="text-nowrap"><b>{{ $k->kode }}</b></td>
                                <td>
                                    <b>{{ $k->nama }}</b>
                                    <br><small class="text-muted">RM: {{ $k->norm }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $jenisBadge[1] }}">{{ $jenisBadge[0] }}</span>
                                    {{ $k->units?->nama ?? '-' }}
                                </td>
                                <td>{{ $k->jaminans?->nama ?? $k->jaminan ?? 'Umum' }}</td>
                                <td class="text-right">Rp {{ number_format($lay, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($far, 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold text-primary">Rp {{ number_format($tot, 0, ',', '.') }}</td>
                                <td class="text-center text-nowrap">
                                    <button type="button" wire:click="bukaBayarKunjungan({{ $k->id }})"
                                        class="btn btn-success btn-xs">
                                        <i class="fas fa-cash-register"></i> Proses Bayar
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-3">Semua tagihan pada periode ini sudah diproses kasir.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">{{ $antreanKunjungans->links() }}</div>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>No. Kwitansi</th>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Layanan / Penjamin</th>
                            <th>Metode</th>
                            <th class="text-right">Tagihan</th>
                            <th class="text-right">Dibayar</th>
                            <th class="text-right">Piutang</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayats as $r)
                            @php
                                $stBadge = match ($r->status) {
                                    'LUNAS' => 'badge-success',
                                    'SEBAGIAN' => 'badge-info',
                                    'PIUTANG' => 'badge-warning',
                                    default => 'badge-danger',
                                };
                            @endphp
                            <tr wire:key="riwayat-kw-{{ $r->id }}">
                                <td class="text-nowrap">
                                    <b>{{ $r->no_kwitansi }}</b>
                                    <br><small class="text-muted">{{ $r->kode_kunjungan }}</small>
                                </td>
                                <td class="text-nowrap">{{ $r->tanggal_bayar?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <b>{{ $r->nama_pasien }}</b>
                                    <br><small class="text-muted">RM: {{ $r->norm ?: '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-secondary">{{ strtoupper($r->sumber) }}</span>
                                    {{ $r->unit_nama }}
                                    <br><small class="text-muted">{{ $r->nama_jaminan }}</small>
                                </td>
                                <td><span class="badge badge-light border">{{ $r->metode_bayar }}</span></td>
                                <td class="text-right">Rp {{ number_format($r->total_tagihan, 0, ',', '.') }}</td>
                                <td class="text-right text-success">Rp {{ number_format($r->jumlah_bayar, 0, ',', '.') }}</td>
                                <td class="text-right {{ $r->sisa_piutang > 0 ? 'text-danger font-weight-bold' : '' }}">
                                    Rp {{ number_format($r->sisa_piutang, 0, ',', '.') }}
                                </td>
                                <td class="text-center"><span class="badge {{ $stBadge }}">{{ $r->status }}</span></td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('keuangan.print.kwitansi', $r->id) }}" target="_blank"
                                        class="btn btn-primary btn-xs" title="Cetak Kwitansi PDF">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    @if (in_array($r->status, ['PIUTANG', 'SEBAGIAN']))
                                        <button type="button" wire:click="bukaPelunasan({{ $r->id }})"
                                            class="btn btn-success btn-xs" title="Catat Pelunasan">
                                            <i class="fas fa-check"></i> Lunasi
                                        </button>
                                    @endif
                                    @if ($r->status !== 'BATAL')
                                        <button type="button" wire:click="batalPembayaran({{ $r->id }})"
                                            wire:confirm="Yakin membatalkan kwitansi {{ $r->no_kwitansi }}?"
                                            class="btn btn-danger btn-xs" title="Batalkan">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted py-3">Belum ada transaksi pembayaran pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">{{ $riwayats->links() }}</div>
        @endif
    </x-adminlte-card>

    {{-- Modal Proses Pembayaran --}}
    @if ($showModalBayar)
        <x-modal size="lg" title="Proses Pembayaran Kasir ({{ $bayarKode }})" icon="fas fa-cash-register" theme="success"
            closeAction="$set('showModalBayar', false)">
            <div class="alert alert-light border py-2 mb-3">
                <div class="row text-sm">
                    <div class="col-md-6">
                        Pasien: <b>{{ $bayarNamaPasien }}</b> ({{ $bayarNorm ?: '-' }})<br>
                        Unit: <b>{{ $bayarUnitNama }}</b> ({{ strtoupper($bayarSumber) }})
                    </div>
                    <div class="col-md-6 text-md-right">
                        Penjamin: <b>{{ $bayarNamaJaminan }}</b><br>
                        Layanan: <b>Rp {{ number_format($bayarTotalLayanan, 0, ',', '.') }}</b> |
                        Farmasi: <b>Rp {{ number_format($bayarTotalFarmasi, 0, ',', '.') }}</b>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <select wire:model.live="bayarMetode" class="form-control form-control-sm">
                            @foreach ($metodeOptions as $k => $v)
                                <option value="{{ $k }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Diskon (Rp)</label>
                        <input type="number" min="0" wire:model.live="bayarDiskon" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Total Tagihan Akhir</label>
                        <input type="text" class="form-control form-control-sm font-weight-bold text-primary bg-light"
                            value="Rp {{ number_format($bayarTotalTagihan, 0, ',', '.') }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jumlah Dibayar Sekarang (Rp)</label>
                        <input type="number" min="0" wire:model.live="bayarJumlahBayar" class="form-control form-control-sm">
                        <small class="text-muted">Untuk BPJS / Piutang, biarkan 0 agar masuk ke daftar Piutang / Klaim.</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>No. Referensi / SEP / Trace EDC</label>
                        <input type="text" wire:model="bayarNoReferensi" class="form-control form-control-sm"
                            placeholder="Opsional (No. SEP, No. Ref QRIS/Transfer)">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group mb-0">
                        <label>Catatan Kasir</label>
                        <input type="text" wire:model="bayarCatatan" class="form-control form-control-sm"
                            placeholder="Catatan tambahan (opsional)">
                    </div>
                </div>
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="$set('showModalBayar', false)" class="btn btn-secondary btn-sm">Batal</button>
                <button type="button" wire:click="simpanPembayaran" wire:loading.attr="disabled" class="btn btn-success btn-sm">
                    <span wire:loading.remove wire:target="simpanPembayaran"><i class="fas fa-save"></i> Simpan &amp; Terbitkan Kwitansi</span>
                    <span wire:loading wire:target="simpanPembayaran"><span class="spinner-border spinner-border-sm"></span> Memproses...</span>
                </button>
            </x-slot>
        </x-modal>
    @endif

    {{-- Modal Pelunasan Piutang --}}
    @if ($showModalPelunasan)
        <x-modal size="md" title="Pelunasan Piutang ({{ $pelunasanKwitansi }})" icon="fas fa-check-circle" theme="primary"
            closeAction="$set('showModalPelunasan', false)">
            <div class="form-group">
                <label>Sisa Piutang</label>
                <input type="text" class="form-control form-control-sm bg-light font-weight-bold text-danger"
                    value="Rp {{ number_format($pelunasanSisa, 0, ',', '.') }}" readonly>
            </div>
            <div class="form-group">
                <label>Nominal Pelunasan (Rp)</label>
                <input type="number" min="1" wire:model="pelunasanNominal" class="form-control form-control-sm">
            </div>
            <div class="form-group">
                <label>Metode Terima</label>
                <select wire:model="pelunasanMetode" class="form-control form-control-sm">
                    <option value="TRANSFER">Transfer Bank</option>
                    <option value="TUNAI">Tunai</option>
                    <option value="QRIS">QRIS</option>
                    <option value="DEBIT">Kartu Debit</option>
                </select>
            </div>
            <div class="form-group">
                <label>No. Referensi / Bukti Cair</label>
                <input type="text" wire:model="pelunasanReferensi" class="form-control form-control-sm" placeholder="No. transfer / bukti cair klaim">
            </div>
            <div class="form-group mb-0">
                <label>Catatan</label>
                <input type="text" wire:model="pelunasanCatatan" class="form-control form-control-sm">
            </div>
            <x-slot name="footerSlot">
                <button type="button" wire:click="$set('showModalPelunasan', false)" class="btn btn-secondary btn-sm">Batal</button>
                <button type="button" wire:click="simpanPelunasan" wire:loading.attr="disabled" class="btn btn-primary btn-sm">
                    <i class="fas fa-check"></i> Simpan Pelunasan
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
