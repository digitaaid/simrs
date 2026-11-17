<div class="row">
    <div class="col-md-3">
        <table>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <th>
                    @if ($kunjungan)
                        {{ $kunjungan->pasien?->nama ?? $kunjungan->nama }}
                        ({{ $kunjungan->pasien?->gender ?? ($kunjungan->gender ?? '-') }})
                    @else
                        Belum Didaftarkan
                    @endif
                </th>
            </tr>
            <tr>
                <td>RM</td>
                <td>:</td>
                <th>{{ $kunjungan->norm ?? 'Belum Didaftarkan' }}</th>
            </tr>
            <tr>
                <td>No BPJS</td>
                <td>:</td>
                <th>{{ $kunjungan->pasien?->nomorkartu ?? ($kunjungan->nomorkartu ?? 'Belum Didaftarkan') }}</th>
            </tr>
            <tr>
                <td>No HP</td>
                <td>:</td>
                <th>{{ $kunjungan->pasien?->nohp ?? 'Belum Didaftarkan' }}</th>
            </tr>
            <tr>
                <td>Tgl Lahir</td>
                <td>:</td>
                <th>
                    @if ($kunjungan && ($kunjungan->pasien?->tgl_lahir ?? $kunjungan->tgl_lahir))
                        @php $tglLahir = $kunjungan->pasien?->tgl_lahir ?? $kunjungan->tgl_lahir; @endphp
                        {{ $tglLahir }} ({{ \Carbon\Carbon::parse($tglLahir)->age }} tahun)
                    @else
                        Belum Didaftarkan
                    @endif
                </th>
            </tr>
        </table>
    </div>
    <div class="col-md-3">
        <table>
            <tr>
                <td>Counter</td>
                <td>:</td>
                <th>{{ $kunjungan->counter ?? 'Belum Didaftarkan' }}</th>
            </tr>
            <tr>
                <td>Tgl Masuk</td>
                <td>:</td>
                <th>{{ $kunjungan->tgl_masuk ?? 'Belum Didaftarkan' }}</th>
            </tr>
            <tr>
                <td>Tgl Pulang</td>
                <td>:</td>
                <th>{{ $kunjungan->tgl_pulang ?? '-' }}</th>
            </tr>
            <tr>
                <td>Jaminan</td>
                <td>:</td>
                <th>{{ $kunjungan->jaminans?->nama ?? ($kunjungan->penjamin ?? '-') }}</th>
            </tr>
        </table>
    </div>
    <div class="col-md-3">
        <table>
            <tr>
                <td>Unit</td>
                <td>:</td>
                <th>{{ $kunjungan->units?->nama ?? 'Belum Didaftarkan' }}</th>
            </tr>
            <tr>
                <td>Dokter</td>
                <td>:</td>
                <th>{{ $kunjungan->dokters?->nama ?? 'Belum Didaftarkan' }}</th>
            </tr>
            <tr>
                <td>No SEP</td>
                <td>:</td>
                <th>{{ $kunjungan?->sep ?: '-' }}</th>
            </tr>
        </table>
    </div>
    <div class="col-md-3">
        <table>
            <tr>
                <td>Pendaftaran</td>
                <td>:</td>
                <th>{{ $kunjungan->pic1?->name ?? 'Belum Didaftarkan' }}</th>
            </tr>
            <tr>
                <td>Perawat</td>
                <td>:</td>
                <th>{{ $kunjungan->pic2?->name ?? 'Belum Didaftarkan' }}</th>
            </tr>
            <tr>
                <td>Dokter PIC</td>
                <td>:</td>
                <th>{{ $kunjungan->pic3?->name ?? 'Belum Didaftarkan' }}</th>
            </tr>
        </table>
    </div>
</div>
