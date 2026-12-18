<div>
    @php
        $pasien = $pasien ?? $kunjungan?->pasien ?? $antrian?->pasien;
    @endphp
    <x-adminlte-card theme="primary" title="Identitas Pasien" icon="fas fa-user-injured">
        <div class="row">
            <div class="col-md-4 mb-2">
                <h6>Identitas Pasien</h6>
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="pl-0" style="width: 42%;">Nama Lengkap</td>
                        <td>:</td>
                        <td><strong>{{ $pasien?->nama ?? $kunjungan?->nama ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="pl-0">No RM</td>
                        <td>:</td>
                        <td>{{ $pasien?->norm ?? $kunjungan?->norm ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">ID SatuSehat</td>
                        <td>:</td>
                        <td>
                            @if ($pasien?->idpatient)
                                <span class="badge badge-success">{{ $pasien->idpatient }}</span>
                            @else
                                <span class="badge badge-secondary">Belum Sync</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="pl-0">Identitas ({{ $pasien?->jenis_identitas ?? 'NIK' }})</td>
                        <td>:</td>
                        <td>{{ \App\Support\DataMasker::nik($pasien?->jenis_identitas === 'PASPOR' ? $pasien?->no_paspor : ($pasien?->nik ?? $kunjungan?->nik)) ?: '-' }}</td>
                    </tr>
                    @if ($pasien?->nik_ibu)
                        <tr>
                            <td class="pl-0">NIK Ibu (Bayi)</td>
                            <td>:</td>
                            <td>{{ \App\Support\DataMasker::nik($pasien->nik_ibu) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="pl-0">Kartu BPJS</td>
                        <td>:</td>
                        <td>{{ \App\Support\DataMasker::bpjs($pasien?->nomorkartu ?? $kunjungan?->nomorkartu) ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">Kelamin</td>
                        <td>:</td>
                        <td>{{ ($pasien?->gender ?? $kunjungan?->gender) == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">Tempat, Tgl Lahir</td>
                        <td>:</td>
                        <td>
                            {{ $pasien?->tempat_lahir ?? '-' }},
                            {{ $pasien?->tgl_lahir ? \Carbon\Carbon::parse($pasien->tgl_lahir)->format('d-m-Y') : '-' }}
                            @if ($pasien?->jam_lahir)
                                ({{ $pasien->jam_lahir }})
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-md-4 mb-2">
                <h6>Alamat & Kontak</h6>
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="pl-0" style="width: 38%;">Alamat</td>
                        <td>:</td>
                        <td>{{ $pasien?->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">RT / RW / Kode Pos</td>
                        <td>:</td>
                        <td>{{ $pasien?->rt ?? '-' }} / {{ $pasien?->rw ?? '-' }} ({{ $pasien?->kode_pos ?? '-' }})</td>
                    </tr>
                    <tr>
                        <td class="pl-0">No HP</td>
                        <td>:</td>
                        <td>{{ \App\Support\DataMasker::phone($pasien?->nohp) ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">Telp Rumah</td>
                        <td>:</td>
                        <td>{{ \App\Support\DataMasker::phone($pasien?->no_telp_rumah) ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">Email</td>
                        <td>:</td>
                        <td>{{ $pasien?->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">Bahasa / Negara</td>
                        <td>:</td>
                        <td>{{ $pasien?->bahasa ?? 'id-ID' }} / {{ $pasien?->negara ?? 'ID' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">Status Nikah</td>
                        <td>:</td>
                        <td>{{ $pasien?->status_pernikahan ?? '-' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-4 mb-2">
                <h6>Keluarga, Wali & Penjamin</h6>
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="pl-0" style="width: 42%;">Nama Ibu Kandung</td>
                        <td>:</td>
                        <td>{{ $pasien?->nama_ibu_kandung ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">Kontak Darurat</td>
                        <td>:</td>
                        <td>{{ $pasien?->nama_kontak ?? '-' }} ({{ $pasien?->hubungan_kontak ?? '-' }})</td>
                    </tr>
                    <tr>
                        <td class="pl-0">No HP Kontak</td>
                        <td>:</td>
                        <td>{{ $pasien?->no_hp_kontak ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="pl-0">Penjamin / Kelas</td>
                        <td>:</td>
                        <td>{{ $kunjungan?->jaminans?->nama ?? $kunjungan?->penjamin ?? '-' }} (Kelas {{ $kunjungan?->kelas ?? $pasien?->hakkelas ?? '-' }})</td>
                    </tr>
                    <tr>
                        <td class="pl-0">ID Encounter</td>
                        <td>:</td>
                        <td>
                            @if ($kunjungan?->idencounter)
                                <span class="badge badge-success">{{ $kunjungan->idencounter }}</span>
                            @else
                                <span class="badge badge-secondary">Belum Sync</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        @if ($antrian)
            <hr class="my-2">
            <h6>Informasi Antrian &amp; Kunjungan Rawat Jalan</h6>
            <div class="row">
                <div class="col-md-4">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="pl-0" style="width: 42%;">Antrian</td>
                            <td>:</td>
                            <td>
                                <b>{{ $antrian->nomorantrean ?? '-' }}</b>
                                <span class="badge badge-{{ $antrian->status ? 'success' : 'danger' }}">{{ $antrian->kodebooking }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="pl-0">Tgl Periksa</td>
                            <td>:</td>
                            <td>{{ $antrian->tanggalperiksa ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="pl-0">Penjamin / Jenis</td>
                            <td>:</td>
                            <td>{{ $antrian->jenispasien ?? '-' }} ({{ $antrian->pasienbaru ? 'Pasien Baru' : 'Pasien Lama' }})</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-4">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="pl-0" style="width: 38%;">Unit / Poli</td>
                            <td>:</td>
                            <td>{{ $kunjungan?->units?->nama ?? ($antrian->units?->nama ?? ($antrian->namapoli ?? '-')) }}</td>
                        </tr>
                        <tr>
                            <td class="pl-0">Dokter DPJP</td>
                            <td>:</td>
                            <td>{{ $kunjungan?->dokters?->nama ?? ($antrian->dokters?->nama ?? ($antrian->namadokter ?? '-')) }}</td>
                        </tr>
                        <tr>
                            <td class="pl-0">No SEP / Ref</td>
                            <td>:</td>
                            <td>{{ $kunjungan?->sep ?? $antrian->sep ?? '-' }} / {{ $antrian->nomorreferensi ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-4">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="pl-0" style="width: 42%;">Kunjungan</td>
                            <td>:</td>
                            <td>
                                <span class="badge badge-{{ $antrian->kodekunjungan ? 'success' : 'danger' }}">
                                    {{ $antrian->kodekunjungan ? ($kunjungan?->counter . ' / ' . $antrian->kodekunjungan) : 'Belum Kunjungan' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="pl-0">Perawat</td>
                            <td>:</td>
                            <td>{{ $antrian->asesmenrajal?->pic_perawat ?? 'Belum Asesmen' }}</td>
                        </tr>
                        <tr>
                            <td class="pl-0">Farmasi</td>
                            <td>:</td>
                            @php
                                $jmlFarmasi = $antrian->resepfarmasidetails_count ?? $antrian->resepfarmasidetails?->count() ?? 0;
                                $jmlResep = $antrian->resepobatdetails_count ?? $antrian->resepobatdetails?->count() ?? 0;
                            @endphp
                            <td>{{ $jmlFarmasi ? $jmlFarmasi . ' Obat' : ($jmlResep ? $jmlResep . ' Resep Dokter' : 'Belum Resep Obat') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        @endif
        @if ($kunjungan?->kode && !$antrian)
            <x-slot name="footerSlot">
                <a href="{{ route('print.berkas.igd', $kunjungan->kode) }}" target="_blank" class="btn btn-success btn-sm">
                    <i class="fas fa-print"></i> Cetak Berkas IGD
                </a>
            </x-slot>
        @endif
    </x-adminlte-card>
</div>
