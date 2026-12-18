<?php

declare(strict_types=1);

namespace App\Services\Rilt;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\VclaimController;
use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Jaminan;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Pengaturan;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PendaftaranRajalService
{
    /**
     * Ambil data utama halaman daftar antrian Pendaftaran Rawat Jalan.
     *
     * @param  array{
     *     tanggalperiksa?: ?string,
     *     jadwal?: string|int|null,
     *     search?: ?string,
     *     filterJenis?: ?string,
     *     filterStatus?: ?string,
     *     sortBy?: ?string,
     *     sortDirection?: ?string,
     * }  $filters
     */
    public function getIndexData(array $filters): array
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $hasSearch = $search !== '';
        $tanggalInput = $filters['tanggalperiksa'] ?? null;

        // Jika pencarian lintas tanggal eksplisit mengirim tanggalperiksa='', biarkan null saat search ada.
        if ($tanggalInput === '' && $hasSearch) {
            $tanggalperiksa = null;
        } elseif ($tanggalInput === null || $tanggalInput === '') {
            $tanggalperiksa = now()->format('Y-m-d');
        } else {
            $tanggalperiksa = (string) $tanggalInput;
        }

        $jadwal = $filters['jadwal'] ?? null;
        $jadwal = ($jadwal !== null && $jadwal !== '') ? (string) $jadwal : null;
        $filterJenis = (string) ($filters['filterJenis'] ?? '');
        $filterStatus = (string) ($filters['filterStatus'] ?? '');
        $sortBy = in_array($filters['sortBy'] ?? 'taskid', ['nomorantrean', 'taskid'], true)
            ? (string) $filters['sortBy']
            : 'taskid';
        $sortDirection = ($filters['sortDirection'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
        $directionSql = $sortDirection === 'desc' ? 'DESC' : 'ASC';

        $baseAntrians = collect();
        $jadwals = collect();

        $applySort = static function ($query) use ($sortBy, $directionSql) {
            if ($sortBy === 'nomorantrean') {
                return $query->orderBy('angkaantrean', $directionSql)
                    ->orderBy('nomorantrean', $directionSql);
            }

            return $query->orderByRaw("CASE WHEN taskid = 0 THEN 98 WHEN taskid = 99 THEN 99 ELSE taskid END {$directionSql}")
                ->orderBy('angkaantrean', 'ASC');
        };

        if ($tanggalperiksa) {
            $jadwals = JadwalDokter::where('hari', Carbon::parse($tanggalperiksa)->dayOfWeek)
                ->with(['dokter', 'unit'])
                ->get();

            $query = Antrian::where('tanggalperiksa', $tanggalperiksa)
                ->when($jadwal, fn ($q) => $q->where('jadwal_id', $jadwal))
                ->filterSearchKeyword($search)
                ->with([
                    'kunjungan',
                    'kunjungan.units',
                    'kunjungan.dokters',
                    'kunjungan.suratKontrol',
                    'layanans',
                    'asesmenrajal',
                    'pic1',
                ]);

            $baseAntrians = $applySort($query)->get();
        } elseif ($hasSearch) {
            $baseAntrians = Antrian::query()
                ->with([
                    'kunjungan',
                    'kunjungan.units',
                    'kunjungan.dokters',
                    'kunjungan.suratKontrol',
                    'layanans',
                    'asesmenrajal',
                    'pic1',
                ])
                ->filterSearchKeyword($search)
                ->orderBy('tanggalperiksa', 'desc')
                ->orderBy('id', 'desc')
                ->limit(100)
                ->get();
        }

        $aktif = $baseAntrians->where('taskid', '!=', 99);
        $selesaiCount = $baseAntrians->where('taskid', 7)->count();
        $mjknSelesaiCount = $baseAntrians->where('taskid', 7)->where('method', 'Mobile JKN')->count();

        $stats = [
            'total' => $aktif->count(),
            'jkn' => $aktif->where('jenispasien', 'JKN')->count(),
            'non_jkn' => $aktif->where('jenispasien', 'NON-JKN')->count(),
            'mjkn_total' => $aktif->where('method', 'Mobile JKN')->count(),
            'mjkn_selesai' => $mjknSelesaiCount,
            'pemanfaatan' => $selesaiCount > 0 ? number_format(($mjknSelesaiCount / $selesaiCount) * 100, 1) : '0.0',
            'belum_proses' => $baseAntrians->whereIn('taskid', [1, 2])->count(),
            'belum_sep' => $aktif->where('taskid', '!=', 0)
                ->where('jenispasien', 'JKN')
                ->filter(fn (Antrian $item): bool => ! empty($item->nomorkartu) && empty($item->sep))
                ->count(),
        ];

        $antrians = $baseAntrians;

        if ($filterJenis === 'JKN') {
            $antrians = $antrians->where('taskid', '!=', 99)->where('jenispasien', 'JKN');
        } elseif ($filterJenis === 'NON-JKN') {
            $antrians = $antrians->where('taskid', '!=', 99)->where('jenispasien', 'NON-JKN');
        } elseif ($filterJenis === 'MJKN') {
            $antrians = $antrians->where('taskid', '!=', 99)->where('method', 'Mobile JKN');
        }

        if ($filterStatus === 'belum_proses') {
            $antrians = $antrians->whereIn('taskid', [1, 2]);
        } elseif ($filterStatus === 'poli') {
            $antrians = $antrians->whereIn('taskid', [3, 4]);
        } elseif ($filterStatus === 'farmasi') {
            $antrians = $antrians->whereIn('taskid', [5, 6]);
        } elseif ($filterStatus === 'selesai') {
            $antrians = $antrians->where('taskid', 7);
        } elseif ($filterStatus === 'batal') {
            $antrians = $antrians->where('taskid', 99);
        } elseif ($filterStatus === 'belum_sep') {
            $antrians = $antrians->whereNotIn('taskid', [0, 99])
                ->where('jenispasien', 'JKN')
                ->filter(fn (Antrian $item): bool => ! empty($item->nomorkartu) && empty($item->sep));
        }

        $tanggalLabel = null;
        if ($tanggalperiksa) {
            $tanggalLabel = Carbon::parse($tanggalperiksa)->locale('id')->translatedFormat('l, d F Y');
        }

        return [
            'filters' => [
                'tanggalperiksa' => $tanggalperiksa,
                'tanggalLabel' => $tanggalLabel,
                'jadwal' => $jadwal,
                'search' => $search,
                'filterJenis' => $filterJenis,
                'filterStatus' => $filterStatus,
                'sortBy' => $sortBy,
                'sortDirection' => $sortDirection,
            ],
            'stats' => $stats,
            'jadwals' => $jadwals->map(fn (JadwalDokter $item): array => [
                'id' => $item->id,
                'namapoli' => $item->namapoli ?: ($item->unit?->nama ?? $item->kodepoli),
                'namadokter' => $item->namadokter ?: ($item->dokter?->namadokter ?? $item->kodedokter),
                'jampraktek' => $item->jampraktek,
                'libur' => (bool) $item->libur,
            ])->values()->all(),
            'antrians' => $antrians->map(fn (Antrian $item): array => $this->formatAntrianRow($item))->values()->all(),
        ];
    }

    /**
     * Format satu baris antrian untuk tabel React.
     */
    protected function formatAntrianRow(Antrian $item): array
    {
        $kunjungan = $item->kunjungan;
        $sk = $kunjungan?->suratKontrol;
        $estimasiFormatted = is_numeric($item->estimasidilayani)
            ? Carbon::createFromTimestampMs((int) $item->estimasidilayani, 'Asia/Jakarta')->format('H:i')
            : null;

        $surkonStatus = null;
        if ($sk) {
            if ($sk->isDibuat()) {
                $surkonStatus = [
                    'type' => 'dibuat',
                    'label' => $sk->noSuratKontrol ?: 'Dibuat',
                    'tgl' => $sk->tglRencanaKontrol,
                ];
            } elseif ($sk->isTidakKontrol()) {
                $surkonStatus = [
                    'type' => 'tidak_kontrol',
                    'label' => $sk->alasan_tidak_kontrol ?: 'Tidak Kontrol',
                    'tgl' => null,
                ];
            }
        } elseif (! empty($item->nomorsuratkontrol)) {
            $surkonStatus = [
                'type' => 'antrian',
                'label' => $item->nomorsuratkontrol,
                'tgl' => null,
            ];
        }

        $totalLayanan = $item->layanans->sum(fn ($l): float => (float) ($l->subtotal ?? ($l->harga ?? 0) * ($l->jumlah ?? 1)));

        return [
            'id' => $item->id,
            'kodebooking' => $item->kodebooking,
            'nomorantrean' => $item->nomorantrean,
            'angkaantrean' => $item->angkaantrean,
            'method' => $item->method,
            'tanggalperiksa' => $item->tanggalperiksa,
            'tanggalperiksa_formatted' => $item->tanggalperiksa
                ? Carbon::parse($item->tanggalperiksa)->locale('id')->translatedFormat('d M Y')
                : null,
            'estimasidilayani_formatted' => $estimasiFormatted,
            'nama' => $item->nama,
            'norm' => $item->norm,
            'nik' => $item->nik,
            'nomorkartu' => $item->nomorkartu,
            'nohp' => $item->nohp,
            'poli_nama' => $kunjungan?->units?->nama ?? $item->namapoli,
            'dokter_nama' => $kunjungan?->dokters?->namadokter ?? $item->namadokter,
            'jampraktek' => $item->jampraktek,
            'jenispasien' => $item->jenispasien,
            'sep' => $item->sep ?: $kunjungan?->sep,
            'taskid' => (int) $item->taskid,
            'status' => (int) $item->status,
            'pic_name' => $item->pic1?->name,
            'kunjungan_id' => $kunjungan?->id,
            'kunjungan_kode' => $kunjungan?->kode,
            'frista' => (bool) ($kunjungan?->frista ?? false),
            'fingerprint' => (bool) ($kunjungan?->fingerprint ?? false),
            'kessan' => (bool) ($kunjungan?->kessan ?? false),
            'surkon' => $surkonStatus,
            'layanans_count' => $item->layanans->count(),
            'layanans_total' => $totalLayanan,
        ];
    }

    /**
     * Toggle flag Frista / Fingerprint / KESSAN pada Kunjungan.
     */
    public function toggleKunjunganFlag(Kunjungan $kunjungan, string $field): array
    {
        if (! in_array($field, ['frista', 'fingerprint', 'kessan'], true)) {
            throw new \InvalidArgumentException('Field flag kunjungan tidak valid.');
        }

        $newValue = ! (bool) $kunjungan->{$field};
        $kunjungan->update([$field => $newValue]);

        $labelMap = [
            'frista' => 'Frista',
            'fingerprint' => 'Fingerprint',
            'kessan' => 'KESSAN',
        ];
        $statusText = $newValue ? 'ditandai' : 'dibatalkan';

        return [
            'field' => $field,
            'value' => $newValue,
            'message' => ($labelMap[$field] ?? $field)." {$statusText}.",
        ];
    }

    /**
     * Siapkan data rekap Laporan WA Poli Rajal.
     */
    public function getLaporanWaData(?string $tanggal, ?string $jadwalId): array
    {
        $tgl = $tanggal ?: now()->format('Y-m-d');
        $antrians = Antrian::where('tanggalperiksa', $tgl)
            ->when($jadwalId, fn ($q) => $q->where('jadwal_id', $jadwalId))
            ->where('taskid', '!=', 99)
            ->with([
                'kunjungan.dokters',
                'kunjungan.units',
                'kunjungan.suratKontrol',
                'layanans',
                'asesmenrajal',
                'resepobat',
                'resepfarmasi',
                'pic1',
                'pic2',
            ])
            ->get();

        $tindakanKlasifikasi = [
            'Prosedur Non Bedah',
            'Prosedur Bedah',
            'Keperawatan',
            'Rehabilitasi',
            'Pelayanan Darah',
        ];

        $jadwalInfo = $jadwalId ? JadwalDokter::find($jadwalId) : null;
        $byDokter = [];

        foreach ($antrians as $item) {
            $dokterNama = $item->kunjungan?->dokters?->namadokter
                ?? $item->kunjungan?->dokters?->nama
                ?? $item->namadokter
                ?? 'Tanpa Dokter';
            $jamPraktek = trim((string) ($item->jampraktek ?? ''));
            $groupKey = $jamPraktek !== '' ? "{$dokterNama} ({$jamPraktek})" : $dokterNama;

            if (! isset($byDokter[$groupKey])) {
                $byDokter[$groupKey] = [
                    'key' => $groupKey,
                    'nama' => $dokterNama,
                    'jampraktek' => $jamPraktek,
                    'total' => 0,
                    'bpjs' => 0,
                    'umum' => 0,
                    'frista' => 0,
                    'finger' => 0,
                    'mjkn' => 0,
                    'prb' => 0,
                    'srb' => 0,
                    'skdp' => 0,
                    'rujuk_rs' => 0,
                    'rujuk_igd' => 0,
                    'rujuk_faskes' => 0,
                    'tindakan' => 0,
                    'post_ranap' => 0,
                    'iterasi' => 0,
                    'kessan' => 0,
                ];
            }

            $kunjungan = $item->kunjungan;
            $sk = $kunjungan?->suratKontrol;
            $asesmen = $item->asesmenrajal;
            $isBpjs = $item->jenispasien === 'JKN';

            $byDokter[$groupKey]['total']++;
            if ($isBpjs) {
                $byDokter[$groupKey]['bpjs']++;
            } else {
                $byDokter[$groupKey]['umum']++;
            }

            if ($kunjungan?->frista) {
                $byDokter[$groupKey]['frista']++;
            }
            if ($kunjungan?->fingerprint) {
                $byDokter[$groupKey]['finger']++;
            }
            if ($item->method === 'Mobile JKN') {
                $byDokter[$groupKey]['mjkn']++;
            }
            if ($sk && $sk->isTidakKontrol() && $sk->alasan_tidak_kontrol === 'Rujuk Balik (PRB)') {
                $byDokter[$groupKey]['prb']++;
            }
            if ($sk && $sk->isDibuat()) {
                $byDokter[$groupKey]['skdp']++;
            }
            if ($sk && $sk->isTidakKontrol() && $sk->alasan_tidak_kontrol === 'Dirujuk ke RS Lain') {
                $byDokter[$groupKey]['rujuk_rs']++;
            }
            if ($asesmen?->rujuk_igd) {
                $byDokter[$groupKey]['rujuk_igd']++;
            }
            if ($asesmen?->rujuk_faskes) {
                $byDokter[$groupKey]['rujuk_faskes']++;
            }

            $hasTindakan = $item->layanans->contains(fn ($l): bool => in_array($l->klasifikasi, $tindakanKlasifikasi, true))
                || trim((string) ($asesmen?->icd9 ?? '')) !== ''
                || trim((string) ($asesmen?->tindakan_medis ?? '')) !== '';
            if ($hasTindakan) {
                $byDokter[$groupKey]['tindakan']++;
            }
            if ($kunjungan?->cara_masuk === 'inp') {
                $byDokter[$groupKey]['post_ranap']++;
            }
            if ((int) ($item->resepobat?->iterasi ?? 0) > 0 || (int) ($item->resepfarmasi?->iterasi ?? 0) > 0) {
                $byDokter[$groupKey]['iterasi']++;
            }
            if ($kunjungan?->kessan) {
                $byDokter[$groupKey]['kessan']++;
            }
        }

        $admins = $antrians->pluck('pic1.name')->filter()->unique()->values()->all();
        $perawats = $antrians->map(fn (Antrian $a) => $a->asesmenrajal?->pic_perawat ?: $a->pic2?->name)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $carbonDate = Carbon::parse($tgl)->locale('id');

        return [
            'hari' => $carbonDate->translatedFormat('l'),
            'tanggal' => $carbonDate->format('d/m/Y'),
            'jadwal_label' => $jadwalInfo ? "{$jadwalInfo->namapoli} ({$jadwalInfo->jampraktek})" : null,
            'total' => $antrians->count(),
            'bpjs' => $antrians->where('jenispasien', 'JKN')->count(),
            'umum' => $antrians->where('jenispasien', '!=', 'JKN')->count(),
            'admin_jaga_default' => implode(', ', $admins),
            'perawat_jaga_default' => implode(', ', $perawats),
            'dokters' => array_values($byDokter),
        ];
    }

    /**
     * Ambil seluruh data untuk halaman proses pendaftaran Rajal.
     */
    public function getProsesData(string $kodebooking): array
    {
        $antrian = Antrian::with([
            'kunjungan.units',
            'kunjungan.dokters',
            'kunjungan.jaminans',
            'kunjungan.suratKontrol',
            'kunjungan.layanans',
            'kunjungan.asesmenrajal',
            'pasien',
            'asesmenrajal',
            'pic1',
        ])->firstWhere('kodebooking', $kodebooking);

        if (! $antrian) {
            abort(404, 'Data antrian tidak ditemukan.');
        }

        $kunjungan = $antrian->kunjungan;
        $pasien = $antrian->pasien
            ?? $kunjungan?->pasien
            ?? ($antrian->norm ? Pasien::where('norm', $antrian->norm)->first() : null);

        $riwayatKunjungans = collect();
        if ($pasien) {
            $riwayatKunjungans = Kunjungan::where('norm', $pasien->norm)
                ->with(['units', 'dokters', 'jaminans'])
                ->orderByDesc('tgl_masuk')
                ->limit(25)
                ->get();
        }

        $polikliniks = Unit::orderBy('nama')->get(['id', 'kode', 'kodejkn', 'nama']);
        $dokters = Dokter::orderBy('nama')->get(['id', 'kode', 'kodejkn', 'nama']);
        $jaminans = Jaminan::orderBy('nama')->get(['id', 'kode', 'nama']);

        $sk = $kunjungan?->suratKontrol;
        $noSep = $kunjungan?->sep ?: $antrian->sep;
        $noSurkon = ($sk && $sk->isDibuat()) ? $sk->noSuratKontrol : $antrian->nomorsuratkontrol;

        return [
            'antrian' => [
                'id' => $antrian->id,
                'kodebooking' => $antrian->kodebooking,
                'nomorantrean' => $antrian->nomorantrean,
                'angkaantrean' => $antrian->angkaantrean,
                'method' => $antrian->method,
                'tanggalperiksa' => $antrian->tanggalperiksa,
                'kodepoli' => $antrian->kodepoli,
                'namapoli' => $antrian->namapoli,
                'kodedokter' => $antrian->kodedokter,
                'namadokter' => $antrian->namadokter,
                'jampraktek' => $antrian->jampraktek,
                'jenispasien' => $antrian->jenispasien,
                'jeniskunjungan' => $antrian->jeniskunjungan,
                'nomorreferensi' => $antrian->nomorreferensi,
                'nomorrujukan' => $antrian->nomorrujukan,
                'nomorsuratkontrol' => $antrian->nomorsuratkontrol,
                'sep' => $antrian->sep,
                'taskid' => (int) $antrian->taskid,
                'status' => (int) $antrian->status,
                'bridgingantrian' => (bool) $antrian->bridgingantrian,
                'sync_antrian' => (bool) $antrian->sync_antrian,
                'pasienbaru' => (bool) $antrian->pasienbaru,
                'norm' => $antrian->norm,
                'nama' => $antrian->nama,
                'nik' => $antrian->nik,
                'nomorkartu' => $antrian->nomorkartu,
                'nohp' => $antrian->nohp,
                'keterangan' => $antrian->keterangan,
                'pic_name' => $antrian->pic1?->name,
            ],
            'pasien' => $pasien ? [
                'id' => $pasien->id,
                'norm' => $pasien->norm,
                'nama' => $pasien->nama,
                'nik' => $pasien->nik,
                'nomorkartu' => $pasien->nomorkartu,
                'nohp' => $pasien->nohp,
                'tgl_lahir' => $pasien->tgl_lahir,
                'tempat_lahir' => $pasien->tempat_lahir,
                'gender' => $pasien->gender,
                'hakkelas' => $pasien->hakkelas,
                'jenispeserta' => $pasien->jenispeserta,
                'alamat' => $pasien->alamat,
                'id_patient' => $pasien->id_patient,
                'status' => (int) $pasien->status,
            ] : null,
            'kunjungan' => $kunjungan ? [
                'id' => $kunjungan->id,
                'kode' => $kunjungan->kode,
                'counter' => $kunjungan->counter,
                'tgl_masuk' => $kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d') : null,
                'jaminan' => $kunjungan->jaminan,
                'jaminan_nama' => $kunjungan->jaminans?->nama,
                'unit' => $kunjungan->unit,
                'unit_nama' => $kunjungan->units?->nama,
                'dokter' => $kunjungan->dokter,
                'dokter_nama' => $kunjungan->dokters?->namadokter ?? $kunjungan->dokters?->nama,
                'diagnosa_awal' => $kunjungan->diagnosa_awal,
                'cara_masuk' => $kunjungan->cara_masuk,
                'sep' => $kunjungan->sep,
                'status' => (int) $kunjungan->status,
                'frista' => (bool) $kunjungan->frista,
                'fingerprint' => (bool) $kunjungan->fingerprint,
                'kessan' => (bool) $kunjungan->kessan,
                'nota_url' => route('print.notarajalf', $kunjungan->kode),
                'layanans' => $kunjungan->layanans->map(fn ($l): array => [
                    'id' => $l->id,
                    'nama' => $l->nama,
                    'klasifikasi' => $l->klasifikasi,
                    'jumlah' => (int) ($l->jumlah ?? 1),
                    'harga' => (float) ($l->harga ?? 0),
                    'subtotal' => (float) ($l->subtotal ?? ($l->harga ?? 0) * ($l->jumlah ?? 1)),
                ])->values()->all(),
            ] : null,
            'asesmenRajal' => $antrian->asesmenrajal ? [
                'id' => $antrian->asesmenrajal->id,
                'keluhan_utama' => $antrian->asesmenrajal->keluhan_utama ?? null,
                'diagnosa' => $antrian->asesmenrajal->diagnosa ?? null,
                'icd10' => $antrian->asesmenrajal->icd10 ?? null,
                'icd9' => $antrian->asesmenrajal->icd9 ?? null,
                'tindakan_medis' => $antrian->asesmenrajal->tindakan_medis ?? null,
                'pic_perawat' => $antrian->asesmenrajal->pic_perawat ?? null,
                'pic_dokter' => $antrian->asesmenrajal->pic_dokter ?? null,
            ] : null,
            'berkasBpjsSummary' => [
                'sep' => $noSep,
                'surkon' => $noSurkon,
                'surkon_tidak_kontrol' => $sk?->isTidakKontrol() ?? false,
                'surkon_alasan' => $sk?->alasan_tidak_kontrol,
            ],
            'riwayatKunjungans' => $riwayatKunjungans->map(fn (Kunjungan $k): array => [
                'id' => $k->id,
                'kode' => $k->kode,
                'counter' => $k->counter,
                'tgl_masuk' => $k->tgl_masuk ? Carbon::parse($k->tgl_masuk)->format('Y-m-d') : null,
                'unit_nama' => $k->units?->nama ?? $k->unit,
                'dokter_nama' => $k->dokters?->namadokter ?? $k->dokters?->nama ?? $k->dokter,
                'jaminan_nama' => $k->jaminans?->nama ?? $k->jaminan,
                'sep' => $k->sep,
                'diagnosa_awal' => $k->diagnosa_awal,
                'status' => (int) $k->status,
            ])->values()->all(),
            'master' => [
                'pasiencount' => Pasien::count(),
                'polikliniks' => $polikliniks->map(fn (Unit $u): array => [
                    'kode' => $u->kode,
                    'kodejkn' => $u->kodejkn,
                    'nama' => $u->nama,
                ])->values()->all(),
                'dokters' => $dokters->map(fn (Dokter $d): array => [
                    'kode' => $d->kode,
                    'kodejkn' => $d->kodejkn,
                    'nama' => $d->nama,
                ])->values()->all(),
                'jaminans' => $jaminans->map(fn (Jaminan $j): array => [
                    'kode' => $j->kode,
                    'nama' => $j->nama,
                ])->values()->all(),
            ],
        ];
    }

    /**
     * Check-in / Hadir antrian (Task ID -> 1).
     */
    public function checkinHadir(string $kodebooking, int $userId): array
    {
        $now = now();
        $antrian = Antrian::firstWhere('kodebooking', $kodebooking);
        if (! $antrian) {
            return ['ok' => false, 'type' => 'error', 'message' => 'Antrian tidak ditemukan.'];
        }

        if ((int) $antrian->taskid > 2) {
            return ['ok' => false, 'type' => 'warning', 'message' => "Nomor antrian {$antrian->nomorantrean} sudah mendapatkan pelayanan."];
        }

        $bpjsSynced = ! $antrian->bridgingantrian;
        $bpjsWarning = null;

        if ($antrian->bridgingantrian) {
            try {
                $api = new AntrianController;
                $res = $api->update_antrean(new Request([
                    'kodebooking' => $kodebooking,
                    'waktu' => $now,
                    'taskid' => 1,
                ]));
                $code = $res->metadata->code ?? 500;
                $msg = (string) ($res->metadata->message ?? '');
                if ($code == 200 || $msg === 'TaskId=1 sudah ada') {
                    $bpjsSynced = true;
                } else {
                    $bpjsWarning = $msg !== '' ? $msg : 'Gagal kirim TaskId 1 ke BPJS';
                }
            } catch (\Throwable $e) {
                $bpjsWarning = $e->getMessage();
            }
        }

        $antrian->taskid1 = $antrian->taskid1 ?? $now;
        $antrian->panggil = 0;
        $antrian->taskid = 1;
        $antrian->keterangan = 'Anda telah dicheckin oleh admin pendaftaran';
        $antrian->user1 = $userId;
        if ($antrian->bridgingantrian) {
            $antrian->sync_antrian = $bpjsSynced ? 1 : 0;
        }
        $antrian->save();

        if ($bpjsWarning !== null) {
            return [
                'ok' => true,
                'type' => 'warning',
                'message' => "Nomor antrian {$antrian->nomorantrean} disimpan ke TaskId 1 (BPJS tertunda: {$bpjsWarning}).",
            ];
        }

        return [
            'ok' => true,
            'type' => 'success',
            'message' => "Nomor antrian {$antrian->nomorantrean} berhasil checkin / hadir.",
        ];
    }

    /**
     * Panggil antrian di pendaftaran (Task ID -> 2).
     */
    public function panggilPendaftaran(string $kodebooking, int $userId): array
    {
        $now = now();
        $antrian = Antrian::firstWhere('kodebooking', $kodebooking);
        if (! $antrian) {
            return ['ok' => false, 'type' => 'error', 'message' => 'Antrian tidak ditemukan.'];
        }

        if ((int) $antrian->taskid > 2) {
            return ['ok' => false, 'type' => 'warning', 'message' => "Nomor antrian {$antrian->nomorantrean} sudah mendapatkan pelayanan."];
        }

        $bpjsSynced = ! $antrian->bridgingantrian;
        $bpjsWarning = null;

        if ($antrian->bridgingantrian) {
            try {
                $api = new AntrianController;
                $res = $api->update_antrean(new Request([
                    'kodebooking' => $kodebooking,
                    'waktu' => $now,
                    'taskid' => 2,
                ]));
                $code = $res->metadata->code ?? 500;
                $bpjsMsg = (string) ($res->metadata->message ?? 'Gagal mengirim TaskId 2 ke BPJS.');
                if ($code == 200 || $bpjsMsg === 'TaskId=2 sudah ada') {
                    $bpjsSynced = true;
                } else {
                    $bpjsWarning = $bpjsMsg;
                }
            } catch (\Throwable $e) {
                $bpjsWarning = $e->getMessage();
            }
        }

        $antrian->taskid2 = $antrian->taskid2 ?? $now;
        $antrian->panggil = 0;
        $antrian->taskid = 2;
        $antrian->user1 = $userId;
        if ($antrian->bridgingantrian) {
            $antrian->sync_antrian = $bpjsSynced ? 1 : 0;
        }
        $antrian->save();

        if ($bpjsWarning !== null) {
            return [
                'ok' => true,
                'type' => 'warning',
                'message' => "Nomor antrian {$antrian->nomorantrean} dipanggil & disimpan ke TaskId 2 (BPJS tertunda: {$bpjsWarning}).",
            ];
        }

        return [
            'ok' => true,
            'type' => 'success',
            'message' => "Nomor antrian {$antrian->nomorantrean} berhasil dipanggil ke pendaftaran.",
        ];
    }

    /**
     * Selesai pendaftaran antrian (Task ID -> 3).
     */
    public function selesaiPendaftaran(string $kodebooking, int $userId): array
    {
        $now = now();
        $antrian = Antrian::with('kunjungan')->firstWhere('kodebooking', $kodebooking);
        if (! $antrian) {
            return ['ok' => false, 'type' => 'error', 'message' => 'Antrian tidak ditemukan.'];
        }

        if (empty($antrian->kunjungan_id) || ! $antrian->kunjungan) {
            return ['ok' => false, 'type' => 'error', 'message' => 'Kunjungan pasien belum didaftarkan. Silakan daftarkan kunjungan terlebih dahulu sebelum menyelesaikan pendaftaran.'];
        }

        if ((int) $antrian->taskid > 2) {
            return ['ok' => false, 'type' => 'warning', 'message' => "Nomor antrian {$antrian->nomorantrean} sudah mendapatkan pelayanan."];
        }

        $t3 = $now->copy();
        if (! empty($antrian->taskid2) && $t3->lessThanOrEqualTo(Carbon::parse($antrian->taskid2, 'Asia/Jakarta'))) {
            $t3 = Carbon::parse($antrian->taskid2, 'Asia/Jakarta')->addSeconds(5);
        } elseif (! empty($antrian->taskid1) && $t3->lessThanOrEqualTo(Carbon::parse($antrian->taskid1, 'Asia/Jakarta'))) {
            $t3 = Carbon::parse($antrian->taskid1, 'Asia/Jakarta')->addSeconds(5);
        }

        $bpjsSynced = ! $antrian->bridgingantrian;
        $bpjsWarning = null;

        if ($antrian->bridgingantrian) {
            try {
                $api = new AntrianController;
                if (! empty($antrian->taskid1)) {
                    $t1 = Carbon::parse($antrian->taskid1, 'Asia/Jakarta');
                    $api->update_antrean(new Request([
                        'kodebooking' => $kodebooking,
                        'waktu' => $t1,
                        'taskid' => 1,
                    ]));
                }
                if (! empty($antrian->taskid2)) {
                    $t2 = Carbon::parse($antrian->taskid2, 'Asia/Jakarta');
                    if (! empty($antrian->taskid1) && $t2->lessThanOrEqualTo(Carbon::parse($antrian->taskid1, 'Asia/Jakarta'))) {
                        $t2 = Carbon::parse($antrian->taskid1, 'Asia/Jakarta')->addSeconds(5);
                        $antrian->taskid2 = $t2;
                    }
                    $api->update_antrean(new Request([
                        'kodebooking' => $kodebooking,
                        'waktu' => $t2,
                        'taskid' => 2,
                    ]));
                }

                $res = $api->update_antrean(new Request([
                    'kodebooking' => $kodebooking,
                    'waktu' => $t3,
                    'taskid' => 3,
                ]));

                $code = $res->metadata->code ?? 500;
                $msg = (string) ($res->metadata->message ?? '');
                if ($code == 200 || $msg === 'TaskId=3 sudah ada') {
                    $bpjsSynced = true;
                } else {
                    $bpjsWarning = $msg !== '' ? $msg : 'Gagal kirim TaskId 3 ke BPJS';
                }
            } catch (\Throwable $e) {
                $bpjsWarning = $e->getMessage();
            }
        }

        $antrian->taskid = 3;
        $antrian->taskid3 = $t3;
        $antrian->panggil = 0;
        $antrian->user1 = $userId;
        if ($antrian->bridgingantrian) {
            $antrian->sync_antrian = $bpjsSynced ? 1 : 0;
        }
        $antrian->save();

        if ($bpjsWarning !== null) {
            return [
                'ok' => true,
                'type' => 'warning',
                'tanggalperiksa' => $antrian->tanggalperiksa,
                'message' => "Nomor antrian {$antrian->nomorantrean} tetap disimpan ke TaskId 3 (BPJS tertunda: {$bpjsWarning}).",
            ];
        }

        return [
            'ok' => true,
            'type' => 'success',
            'tanggalperiksa' => $antrian->tanggalperiksa,
            'message' => "Nomor antrian {$antrian->nomorantrean} telah selesai pendaftaran.",
        ];
    }

    /**
     * Batalkan antrian & kunjungan terkait (status 99).
     */
    public function batalAntrian(string $kodebooking, string $alasan, int $userId): array
    {
        $antrian = Antrian::with('kunjungan')->firstWhere('kodebooking', $kodebooking);
        if (! $antrian) {
            return ['ok' => false, 'type' => 'error', 'message' => 'Antrian tidak ditemukan.'];
        }

        $keteranganBatal = trim($alasan) !== '' ? trim($alasan) : 'Dibatalkan admin pendaftaran';
        $bpjsWarning = null;

        if ($antrian->bridgingantrian) {
            try {
                $api = new AntrianController;
                $res = $api->batal_antrean(new Request([
                    'kodebooking' => $kodebooking,
                    'keterangan' => $keteranganBatal,
                ]));
                if (($res->metadata->code ?? 500) != 200) {
                    $bpjsWarning = $res->metadata->message ?? 'Gagal membatalkan antrean ke BPJS.';
                }
            } catch (\Throwable $e) {
                $bpjsWarning = $e->getMessage();
            }
        }

        $antrian->taskid = 99;
        $antrian->keterangan = $keteranganBatal;
        $antrian->user1 = $userId;
        $antrian->update();

        $kunjungan = $antrian->kunjungan;
        if ($kunjungan) {
            $kunjungan->update([
                'status' => 99,
                'user1' => $userId,
            ]);
        }

        activity('batal_pendaftaran_rajal')
            ->causedBy($userId)
            ->log('Membatalkan antrian '.$antrian->kodebooking.($kunjungan ? ' dan kunjungan '.$kunjungan->kode : '').' dengan alasan: '.$keteranganBatal);

        return [
            'ok' => true,
            'type' => $bpjsWarning ? 'warning' : 'success',
            'tanggalperiksa' => $antrian->tanggalperiksa,
            'message' => $bpjsWarning
                ? "Nomor antrian {$antrian->nomorantrean} dibatalkan (catatan BPJS: {$bpjsWarning})."
                : "Nomor antrian {$antrian->nomorantrean} telah dibatalkan pendaftaran.",
        ];
    }

    /**
     * Evaluasi jadwal dokter & sisa kuota untuk tanggal, poli, dan dokter tertentu.
     */
    public function evaluasiJadwalDanKuota(string $tanggalperiksa, string $kodepoli, string $kodedokter, ?string $jampraktek = null): array
    {
        $result = [
            'checked' => true,
            'aman' => true,
            'status' => 'aman',
            'pesan' => '',
            'libur' => false,
            'penuh' => false,
            'kapasitas' => 0,
            'terpakai' => 0,
            'sisa' => 0,
            'jampraktek' => $jampraktek,
            'jadwals' => [],
        ];

        $poliCandidates = [$kodepoli];
        $kodeJkn = Unit::where('kode', $kodepoli)->value('kodejkn');
        if ($kodeJkn && ! in_array((string) $kodeJkn, $poliCandidates, true)) {
            $poliCandidates[] = (string) $kodeJkn;
        }

        $hari = Carbon::parse($tanggalperiksa)->dayOfWeek;
        $baseQuery = JadwalDokter::where('hari', $hari)->where('kodedokter', $kodedokter);

        $jadwalsHariIni = (clone $baseQuery)->whereIn('kodesubspesialis', $poliCandidates)->get();
        if ($jadwalsHariIni->isEmpty()) {
            $jadwalsHariIni = (clone $baseQuery)->whereIn('kodepoli', $poliCandidates)->get();
        }

        $result['jadwals'] = $jadwalsHariIni->map(fn (JadwalDokter $j): array => [
            'id' => $j->id,
            'jampraktek' => $j->jampraktek,
            'kapasitaspasien' => (int) ($j->kapasitaspasien ?? 0),
            'libur' => (bool) $j->libur,
        ])->values()->all();

        $jadwal = ! empty($jampraktek)
            ? $jadwalsHariIni->firstWhere('jampraktek', $jampraktek)
            : $jadwalsHariIni->first();

        if (! $jadwal) {
            $result['aman'] = false;
            $result['status'] = 'tidak_ada';
            $result['pesan'] = 'Jadwal dokter tidak ditemukan pada hari/poliklinik yang dipilih.';

            return $result;
        }

        $result['jampraktek'] = $jadwal->jampraktek;
        if ((int) $jadwal->libur === 1) {
            $result['aman'] = false;
            $result['libur'] = true;
            $result['status'] = 'libur';
            $result['pesan'] = 'Jadwal dokter pada tanggal tersebut sedang LIBUR.';

            return $result;
        }

        $kapasitas = (int) ($jadwal->kapasitaspasien ?? 0);
        $terpakai = Antrian::whereDate('tanggalperiksa', $tanggalperiksa)
            ->where('kodedokter', $kodedokter)
            ->where('jampraktek', $jadwal->jampraktek)
            ->where('taskid', '!=', 99)
            ->count();

        $result['kapasitas'] = $kapasitas;
        $result['terpakai'] = $terpakai;
        $result['sisa'] = max(0, $kapasitas - $terpakai);

        if ($kapasitas > 0 && $terpakai >= $kapasitas) {
            $result['aman'] = false;
            $result['penuh'] = true;
            $result['status'] = 'penuh';
            $result['pesan'] = "Kuota jadwal dokter ({$terpakai}/{$kapasitas}) sudah penuh.";
        } else {
            $result['pesan'] = $kapasitas > 0
                ? "Jadwal tersedia. Terpakai {$terpakai}/{$kapasitas} pasien."
                : 'Jadwal tersedia (kuota tidak dibatasi).';
        }

        return $result;
    }

    /**
     * Simpan / perbarui Antrian & Kunjungan dari halaman proses RILT.
     */
    public function simpanAntrianKunjungan(string $kodebooking, array $data, int $userId): array
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->first();
        if (! $antrian) {
            return ['ok' => false, 'type' => 'error', 'message' => 'Data antrian tidak ditemukan.'];
        }

        $tanggalperiksa = Carbon::parse($data['tgl_masuk'])->format('Y-m-d');
        $isUpdate = (bool) ($antrian->status || $antrian->kunjungan_id);

        $antrianAktifLain = Antrian::where('norm', $data['norm'])
            ->whereDate('tanggalperiksa', $tanggalperiksa)
            ->where('taskid', '<=', 5)
            ->where('kodebooking', '!=', $kodebooking)
            ->first();

        if ($antrianAktifLain && $antrianAktifLain->taskid >= 3 && $antrianAktifLain->taskid <= 5) {
            return ['ok' => false, 'type' => 'warning', 'message' => 'Pasien sudah memiliki antrian aktif yang sedang dilayani.'];
        }

        $noRujukan = ! empty($data['no_rujukan']) ? trim((string) $data['no_rujukan']) : null;
        $noSurat = ! empty($data['no_surat']) ? trim((string) $data['no_surat']) : null;
        $sumberReferensi = (string) ($data['sumber_referensi'] ?? 'rujukan');
        $jeniskunjungan = 2;
        $nomorreferensi = null;
        $perujuk = $antrian->perujuk;
        $sep = ! empty($data['sep']) ? trim((string) $data['sep']) : null;
        $createdSep = null;

        if ($data['jenispasien'] === 'JKN') {
            $vclaim = new VclaimController;
            $kodePpk = Pengaturan::current()->kodeFaskes();
            $sepAsalRujukan = (string) ($data['asal_rujukan'] ?? '1');
            $sepNoRujukan = (string) ($noRujukan ?? '');
            $sepTglRujukan = $tanggalperiksa;
            $sepPpkRujukan = $kodePpk;
            $sepNoSurat = (string) ($noSurat ?? '');
            $sepKodeDpjpSurat = null;

            if ($sumberReferensi === 'surat_kontrol' && $noSurat) {
                $jeniskunjungan = 3;
                $nomorreferensi = $noSurat;
                $res = $vclaim->suratkontrol_nomor(new Request([
                    'nomorsuratkontrol' => $noSurat,
                    'noSuratKontrol' => $noSurat,
                ]));
                if (($res->metadata->code ?? null) == 200) {
                    $perujuk = $res->response->sep->provPerujuk->nmProviderPerujuk ?? $perujuk;
                    $sepKodeDpjpSurat = (string) ($res->response->kodeDokter ?? '');
                    if (($res->response->jnsKontrol ?? null) == 1) {
                        $sepAsalRujukan = '2';
                        $sepNoRujukan = (string) ($res->response->noSuratKontrol ?? $sepNoSurat);
                        $sepTglRujukan = (string) ($res->response->tglRencanaKontrol ?? $tanggalperiksa);
                        $sepPpkRujukan = $kodePpk;
                    } elseif (! empty($res->response->sep->provPerujuk)) {
                        $prov = $res->response->sep->provPerujuk;
                        $sepAsalRujukan = (string) ($prov->asalRujukan ?? $sepAsalRujukan);
                        $sepNoRujukan = (string) ($prov->noRujukan ?? $sepNoRujukan);
                        $sepTglRujukan = (string) ($prov->tglRujukan ?? $sepTglRujukan);
                        $sepPpkRujukan = (string) ($prov->kdProviderPerujuk ?? $sepPpkRujukan);
                    }
                } elseif (! empty($data['buat_sep'])) {
                    return ['ok' => false, 'type' => 'error', 'message' => $res->metadata->message ?? 'Nomor Surat Kontrol/SPRI tidak valid.'];
                }
            } elseif ($noRujukan) {
                $jeniskunjungan = ($data['asal_rujukan'] ?? '1') == '2' ? 4 : 1;
                $nomorreferensi = $noRujukan;
                $reqRuj = new Request(['nomorrujukan' => $noRujukan]);
                $res = ($data['asal_rujukan'] ?? '1') == '2'
                    ? $vclaim->rujukan_rs_nomor($reqRuj)
                    : $vclaim->rujukan_nomor($reqRuj);
                if (($res->metadata->code ?? null) == 200) {
                    $ruj = $res->response->rujukan ?? null;
                    $perujuk = $ruj->provPerujuk->nama ?? $perujuk;
                    $sepNoRujukan = (string) ($ruj->noKunjungan ?? $sepNoRujukan);
                    $sepTglRujukan = (string) ($ruj->tglKunjungan ?? $tanggalperiksa);
                    $sepPpkRujukan = (string) ($ruj->provPerujuk->kode ?? $kodePpk);
                } elseif (! empty($data['buat_sep'])) {
                    return ['ok' => false, 'type' => 'error', 'message' => $res->metadata->message ?? 'Nomor Rujukan tidak valid.'];
                }
            }

            if (! empty($data['buat_sep'])) {
                if ($kodePpk === '') {
                    return ['ok' => false, 'type' => 'error', 'message' => 'Kode Faskes / PPK Pelayanan masih kosong di Pengaturan Aplikasi.'];
                }
                $poliJkn = Unit::where('kode', $data['kodepoli'])->orWhere('kodejkn', $data['kodepoli'])->value('kodejkn') ?: $data['kodepoli'];
                $dokterJkn = Dokter::where('kode', $data['kodedokter'])->orWhere('kodejkn', $data['kodedokter'])->value('kodejkn') ?: $data['kodedokter'];
                $klsHak = in_array((string) $data['hakkelas'], ['1', '2', '3'], true) ? (string) $data['hakkelas'] : '3';

                $resSep = $vclaim->sep_insert(new Request([
                    'noKartu' => $data['nomorkartu'],
                    'tglSep' => $tanggalperiksa,
                    'nama' => $data['nama'],
                    'noMR' => $data['norm'],
                    'noTelp' => $data['nohp'],
                    'noRujukan' => $sepNoRujukan ?: $sepNoSurat,
                    'asalRujukan' => $sepAsalRujukan,
                    'tglRujukan' => $sepTglRujukan ?: $tanggalperiksa,
                    'ppkRujukan' => $sepPpkRujukan ?: $kodePpk,
                    'noSurat' => $sepNoSurat,
                    'kodeDPJP' => $sepKodeDpjpSurat ?: $dokterJkn,
                    'jnsPelayanan' => '2',
                    'tujuan' => $poliJkn,
                    'dpjpLayan' => $dokterJkn,
                    'diagAwal' => trim((string) ($data['diagnosa'] ?? '')),
                    'catatan' => $data['sep_catatan'] ?? 'Pembuatan SEP Rawat Jalan',
                    'tujuanKunj' => $data['sep_tujuan_kunj'] ?? '0',
                    'flagProcedure' => $data['sep_flag_procedure'] ?? '',
                    'kdPenunjang' => $data['sep_kd_penunjang'] ?? '',
                    'assesmentPel' => $data['sep_assesment_pel'] ?? '',
                    'eksekutif' => $data['sep_eksekutif'] ?? '0',
                    'ppkPelayanan' => $kodePpk,
                    'klsRawatHak' => $klsHak,
                    'user' => auth()->user()?->name ?? 'system',
                ]));

                if (($resSep->metadata->code ?? null) != '200' || empty($resSep->response->sep->noSep)) {
                    return ['ok' => false, 'type' => 'error', 'message' => $resSep->metadata->message ?? 'Gagal membuat SEP di BPJS VClaim.'];
                }

                $sep = $resSep->response->sep->noSep;
                $createdSep = $sep;
                activity('sep_insert')->causedBy($userId)->log("Membuat SEP baru {$createdSep} saat pendaftaran RILT.");
            }
        }

        $dokter = Dokter::where('kodejkn', $data['kodedokter'])
            ->orWhere('kode', $data['kodedokter'])
            ->first();

        $antrian->update([
            'nomorkartu' => $data['nomorkartu'],
            'nik' => $data['nik'],
            'norm' => $data['norm'],
            'nama' => $data['nama'],
            'nohp' => $data['nohp'],
            'tanggalperiksa' => $tanggalperiksa,
            'kodepoli' => $data['kodepoli'],
            'kodedokter' => $data['kodedokter'],
            'namadokter' => $dokter?->nama ?? $antrian->namadokter,
            'jampraktek' => $data['jampraktek'] ?? $antrian->jampraktek,
            'jenispasien' => $data['jenispasien'],
            'jeniskunjungan' => $jeniskunjungan,
            'perujuk' => $perujuk,
            'nomorreferensi' => $nomorreferensi,
            'nomorrujukan' => $noRujukan,
            'nomorsuratkontrol' => $noSurat,
            'keterangan' => 'Antrian proses di pendaftaran',
            'user1' => $userId,
        ]);

        $pasien = Pasien::where('norm', $data['norm'])->first();
        if ($pasien) {
            $pasien->update([
                'nohp' => $data['nohp'],
                'nomorkartu' => $data['nomorkartu'],
                'nik' => $data['nik'],
                'nama' => $data['nama'],
                'tgl_lahir' => $data['tgl_lahir'],
                'gender' => $data['gender'],
                'hakkelas' => $data['hakkelas'],
                'jenispeserta' => $data['jenispeserta'],
            ]);
        }

        $existingKunjungan = Kunjungan::where('kode', $antrian->kodebooking)->first();
        $counter = $existingKunjungan?->counter ?: Kunjungan::nextCounter($data['norm']);

        $kunjungan = Kunjungan::updateOrCreate([
            'kode' => $antrian->kodebooking,
        ], [
            'counter' => $counter,
            'tgl_masuk' => Carbon::parse($data['tgl_masuk']),
            'jaminan' => $data['jaminan'],
            'nomorkartu' => $data['nomorkartu'],
            'nik' => $data['nik'],
            'norm' => $data['norm'],
            'nama' => $data['nama'],
            'tgl_lahir' => $data['tgl_lahir'],
            'gender' => $data['gender'],
            'kelas' => $data['hakkelas'],
            'penjamin' => $data['jenispeserta'],
            'unit' => $data['kodepoli'],
            'dokter' => $data['kodedokter'],
            'jeniskunjungan' => $jeniskunjungan,
            'nomorreferensi' => $nomorreferensi,
            'sep' => $sep,
            'frista' => (bool) ($data['frista'] ?? false),
            'fingerprint' => (bool) ($data['fingerprint'] ?? false),
            'kessan' => (bool) ($data['kessan'] ?? false),
            'status' => 1,
            'diagnosa_awal' => $data['diagnosa'] ?? null,
            'cara_masuk' => $data['caramasuk'],
            'user1' => $userId,
        ]);

        $antrian->update([
            'kunjungan_id' => $kunjungan->id,
            'kodekunjungan' => $kunjungan->kode,
            'sep' => $sep,
            'status' => 1,
            'user1' => $userId,
        ]);

        $logTitle = $isUpdate ? 'Update Antrian & Kunjungan Pasien' : 'Create Antrian & Kunjungan Pasien';
        activity($logTitle)
            ->causedBy($userId)
            ->log((auth()->user()?->name ?? 'System').' telah '.($isUpdate ? 'memperbarui' : 'membuat').' antrian dan kunjungan '.$antrian->kodebooking);

        return [
            'ok' => true,
            'type' => 'success',
            'message' => $createdSep
                ? "SEP {$createdSep} berhasil dibuat, Kunjungan disimpan & disinkronkan ke Antrian."
                : ($isUpdate ? 'Data antrian & kunjungan berhasil diperbarui.' : 'Antrian & Kunjungan berhasil disimpan.'),
        ];
    }

    /**
     * Tautkan data pasien ke antrian berdasarkan No RM.
     */
    public function tautkanPasien(string $kodebooking, string $norm, int $userId): array
    {
        $antrian = Antrian::firstWhere('kodebooking', $kodebooking);
        $pasien = Pasien::where('norm', trim($norm))->first();

        if (! $antrian || ! $pasien) {
            return ['ok' => false, 'type' => 'error', 'message' => 'Data antrian atau pasien tidak ditemukan.'];
        }

        $antrian->update([
            'norm' => $pasien->norm,
            'nama' => $pasien->nama,
            'nik' => $pasien->nik ?: $antrian->nik,
            'nomorkartu' => $pasien->nomorkartu ?: $antrian->nomorkartu,
            'nohp' => $pasien->nohp ?: $antrian->nohp,
            'user1' => $userId,
        ]);

        return [
            'ok' => true,
            'type' => 'success',
            'message' => "Pasien {$pasien->nama} (RM: {$pasien->norm}) berhasil ditautkan.",
        ];
    }
}
