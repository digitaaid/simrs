<?php

declare(strict_types=1);

namespace App\Services\Rilt;

use App\Models\Antrian;
use App\Models\AsesmenRajal;
use App\Models\JadwalDokter;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Support\Str;

class KeperawatanRajalService
{
    /**
     * Ambil data utama halaman daftar antrian Keperawatan Rawat Jalan.
     *
     * @param  array{tanggalperiksa?: ?string, jadwal?: string|int|null, search?: ?string}  $filters
     */
    public function getIndexData(array $filters): array
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $hasSearch = $search !== '';
        $tanggalInput = $filters['tanggalperiksa'] ?? null;

        // Pencarian lintas tanggal: tanggalperiksa dikirim kosong saat ada keyword.
        if (($tanggalInput === '' || $tanggalInput === null) && $hasSearch) {
            $tanggalperiksa = null;
        } elseif ($tanggalInput === null || $tanggalInput === '') {
            $tanggalperiksa = now()->format('Y-m-d');
        } else {
            $tanggalperiksa = (string) $tanggalInput;
        }

        $jadwal = $filters['jadwal'] ?? null;
        $jadwal = ($jadwal !== null && $jadwal !== '' && $tanggalperiksa) ? (string) $jadwal : null;

        $hasTanggal = (bool) $tanggalperiksa;
        $antrians = collect();
        $jadwals = collect();

        if ($hasTanggal) {
            $jadwals = JadwalDokter::where('hari', Carbon::parse($tanggalperiksa)->dayOfWeek)
                ->with(['dokter', 'unit'])
                ->get();
        }

        if ($hasTanggal || $hasSearch) {
            $query = Antrian::query()
                ->whereBetween('antrians.taskid', [0, 7])
                ->when($hasTanggal, fn ($q) => $q->where('antrians.tanggalperiksa', $tanggalperiksa))
                ->when($jadwal, fn ($q) => $q->where('antrians.jadwal_id', $jadwal))
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->leftJoin('kunjungans', function ($join): void {
                    $join->on('antrians.kodebooking', '=', 'kunjungans.kode')
                        ->whereNull('kunjungans.deleted_at');
                })
                ->with([
                    'kunjungan',
                    'kunjungan.units',
                    'kunjungan.dokters',
                    'kunjungan.suratKontrol',
                    'layanans',
                    'asesmenrajal',
                    'pic2',
                ])
                ->select('antrians.*')
                ->filterSearchKeyword($search);

            if ($hasTanggal) {
                // Antrian sudah kunjungan & taskid >= 3 di atas; sisanya (pantau) di bawah.
                $query->orderByRaw('CASE WHEN antrians.kunjungan_id IS NOT NULL AND kunjungans.id IS NOT NULL AND antrians.taskid >= 3 THEN 0 ELSE 1 END ASC')
                    ->orderByRaw('COALESCE(asesmen_rajals.status_asesmen_perawat, 0) ASC')
                    ->orderBy('antrians.taskid', 'desc')
                    ->orderBy('antrians.angkaantrean', 'asc');
            } else {
                $query->orderBy('antrians.tanggalperiksa', 'desc')
                    ->orderBy('antrians.id', 'desc')
                    ->limit(100);
            }

            $antrians = $query->get();
        }

        $rows = $antrians->map(fn (Antrian $item): array => $this->formatAntrianRow($item))->values();

        $stats = [
            'total' => $rows->where('taskid', '!=', 99)->count(),
            'sudah_asesmen' => $rows->where('sudah_asesmen', true)->count(),
            'belum_asesmen' => $rows->filter(fn (array $r): bool => $r['bisa_proses'] && ! $r['sudah_asesmen'])->count(),
            'belum_kunjungan' => $rows->where('bisa_proses', false)->count(),
        ];

        return [
            'filters' => [
                'tanggalperiksa' => $tanggalperiksa,
                'tanggalLabel' => $tanggalperiksa
                    ? Carbon::parse($tanggalperiksa)->locale('id')->translatedFormat('l, d F Y')
                    : null,
                'jadwal' => $jadwal,
                'search' => $search,
            ],
            'stats' => $stats,
            'jadwals' => $jadwals->map(fn (JadwalDokter $item): array => [
                'id' => $item->id,
                'namapoli' => $item->namapoli ?: ($item->unit?->nama ?? $item->kodepoli),
                'namadokter' => $item->namadokter ?: ($item->dokter?->nama ?? $item->kodedokter),
                'jampraktek' => $item->jampraktek,
                'libur' => (bool) $item->libur,
            ])->values()->all(),
            'antrians' => $rows->all(),
        ];
    }

    /**
     * Format satu baris antrian keperawatan untuk tabel React.
     */
    protected function formatAntrianRow(Antrian $item): array
    {
        $kunjungan = $item->kunjungan;
        $bisaProses = $item->kunjungan_id && $kunjungan && (int) $item->taskid >= 3;

        return [
            'id' => $item->id,
            'kodebooking' => $item->kodebooking,
            'nomorantrean' => $item->nomorantrean,
            'angkaantrean' => $item->angkaantrean,
            'tanggalperiksa' => $item->tanggalperiksa,
            'tanggalperiksa_formatted' => $item->tanggalperiksa
                ? Carbon::parse($item->tanggalperiksa)->locale('id')->translatedFormat('d M Y')
                : null,
            'method' => $item->method,
            'nama' => $item->nama,
            'norm' => $item->norm,
            'nik' => $item->nik,
            'nomorkartu' => $item->nomorkartu,
            'jenispasien' => $item->jenispasien,
            'poli_nama' => $kunjungan?->units?->nama ?? $item->namapoli,
            'dokter_nama' => $kunjungan?->dokters?->nama ?? $item->namadokter,
            'taskid' => (int) $item->taskid,
            'status' => (int) $item->status,
            'bisa_proses' => (bool) $bisaProses,
            'sudah_asesmen' => (bool) (int) ($item->asesmenrajal?->status_asesmen_perawat ?? 0),
            'pic_perawat' => $item->pic2?->name,
            'surkon' => $this->formatSurkon($kunjungan, $item->jenispasien === 'JKN'),
            'layanans_total' => (float) $item->layanans->sum('harga'),
            'layanans_count' => $item->layanans->count(),
        ];
    }

    /**
     * Status surat kontrol (padanan partial surat-kontrol-status-cell).
     *
     * @return array{type: string, label: string, detail: ?string}|null
     */
    protected function formatSurkon(?Kunjungan $kunjungan, bool $isJkn): ?array
    {
        $sk = $kunjungan?->suratKontrol;

        if ($sk && $sk->isDibuat()) {
            $tgl = $sk->tglRencanaKontrol ? Carbon::parse($sk->tglRencanaKontrol)->format('d/m/Y') : null;

            return [
                'type' => 'dibuat',
                'label' => 'Sudah',
                'detail' => trim(($sk->noSuratKontrol ?? '').($tgl ? " ({$tgl})" : '')) ?: null,
            ];
        }

        if ($sk && $sk->isTidakKontrol()) {
            return [
                'type' => 'tidak_kontrol',
                'label' => 'Tidak Kontrol',
                'detail' => $sk->alasan_tidak_kontrol ? Str::limit((string) $sk->alasan_tidak_kontrol, 45) : null,
            ];
        }

        if ($kunjungan && $isJkn) {
            return ['type' => 'belum', 'label' => 'Belum', 'detail' => null];
        }

        return null;
    }

    /**
     * Ambil data halaman proses pemeriksaan perawat Rajal.
     */
    public function getProsesData(string $kodebooking): array
    {
        $antrian = Antrian::with([
            'kunjungan.units',
            'kunjungan.dokters',
            'kunjungan.jaminans',
            'kunjungan.suratKontrol',
            'pasien',
            'pic2',
        ])->firstWhere('kodebooking', $kodebooking);

        if (! $antrian) {
            abort(404, 'Data antrian tidak ditemukan.');
        }

        $kunjungan = $antrian->kunjungan;
        $pasien = $antrian->pasien
            ?? ($antrian->norm ? Pasien::where('norm', $antrian->norm)->first() : null);
        $asesmen = AsesmenRajal::where('antrian_id', (string) $antrian->id)->first();
        $norm = $pasien?->norm ?? $antrian->norm;

        $riwayatKunjungans = $norm
            ? Kunjungan::where('norm', $norm)
                ->with(['units', 'dokters', 'jaminans'])
                ->orderByDesc('tgl_masuk')
                ->limit(25)
                ->get()
            : collect();

        $layanans = $kunjungan
            ? Layanan::where('kunjungan_id', (string) $kunjungan->id)->get()
            : collect();
        $bmhp = $layanans->where('klasifikasi', 'BMHP');

        $sk = $kunjungan?->suratKontrol;
        $livewireBase = route('keperawatan.rajal.proses', $antrian->kodebooking);
        $bisaProses = (bool) ($antrian->kunjungan_id && $kunjungan && (int) $antrian->taskid >= 3);

        $genderRaw = $pasien?->gender ?? $kunjungan?->gender;
        $genderLabel = match (strtoupper((string) $genderRaw)) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => $genderRaw ?: '-',
        };

        $rtrw = [];
        if (filled($pasien?->rt)) {
            $rtrw[] = 'RT '.$pasien->rt;
        }
        if (filled($pasien?->rw)) {
            $rtrw[] = 'RW '.$pasien->rw;
        }
        $alamatParts = array_filter([
            $pasien?->alamat,
            implode(' / ', $rtrw),
        ], fn ($item): bool => filled($item));
        $wilayahParts = array_filter([
            $pasien?->desa_id,
            $pasien?->kecamatan_id,
            $pasien?->kabupaten_id,
            $pasien?->provinsi_id,
        ], fn ($item): bool => filled($item));
        $alamatLengkap = implode(', ', array_filter([
            implode(', ', $alamatParts),
            implode(', ', $wilayahParts),
        ], fn (string $part): bool => $part !== '')) ?: null;

        return [
            'antrian' => [
                'id' => $antrian->id,
                'kodebooking' => $antrian->kodebooking,
                'nomorantrean' => $antrian->nomorantrean,
                'angkaantrean' => $antrian->angkaantrean,
                'tanggalperiksa' => $antrian->tanggalperiksa,
                'tanggalperiksa_formatted' => $antrian->tanggalperiksa
                    ? Carbon::parse($antrian->tanggalperiksa)->locale('id')->translatedFormat('d M Y')
                    : null,
                'jadwal_id' => $antrian->jadwal_id,
                'namapoli' => $kunjungan?->units?->nama ?? $antrian->namapoli,
                'namadokter' => $kunjungan?->dokters?->nama ?? $antrian->namadokter,
                'jenispasien' => $antrian->jenispasien,
                'method' => $antrian->method,
                'taskid' => (int) $antrian->taskid,
                'bisa_proses' => $bisaProses,
                'norm' => $antrian->norm,
                'nama' => $antrian->nama,
                'nik' => $antrian->nik,
                'nomorkartu' => $antrian->nomorkartu,
                'nohp' => $antrian->nohp,
                'pic_perawat' => $antrian->pic2?->name,
            ],
            'pasien' => $pasien ? [
                'norm' => $pasien->norm,
                'nama' => $pasien->nama,
                'nik' => $pasien->nik,
                'nomorkartu' => $pasien->nomorkartu,
                'nohp' => $pasien->nohp,
                'tgl_lahir' => $pasien->tgl_lahir
                    ? Carbon::parse($pasien->tgl_lahir)->locale('id')->translatedFormat('d M Y')
                    : null,
                'umur' => $pasien->tgl_lahir ? Carbon::parse($pasien->tgl_lahir)->age : null,
                'tempat_lahir' => $pasien->tempat_lahir,
                'gender' => $pasien->gender,
                'gender_label' => $genderLabel,
                'hakkelas' => $pasien->hakkelas,
                'jenispeserta' => $pasien->jenispeserta,
                'alamat' => $pasien->alamat,
                'alamat_lengkap' => $alamatLengkap,
            ] : null,
            'kunjungan' => $kunjungan ? [
                'id' => $kunjungan->id,
                'kode' => $kunjungan->kode,
                'counter' => $kunjungan->counter,
                'status' => (string) ($kunjungan->status ?? ''),
                'tgl_masuk' => $kunjungan->tgl_masuk
                    ? Carbon::parse($kunjungan->tgl_masuk)->locale('id')->translatedFormat('d M Y H:i')
                    : null,
                'unit_nama' => $kunjungan->units?->nama ?? $kunjungan->unit,
                'dokter_nama' => $kunjungan->dokters?->nama ?? $kunjungan->dokter,
                'jaminan_nama' => $kunjungan->jaminans?->nama ?? $kunjungan->jaminan,
                'cara_masuk' => $kunjungan->cara_masuk,
                'diagnosa_awal' => $kunjungan->diagnosa_awal,
            ] : null,
            'asesmen' => [
                'ada' => (bool) $asesmen,
                'sudah' => (bool) (int) ($asesmen?->status_asesmen_perawat ?? 0),
                'pic_perawat' => $asesmen?->pic_perawat,
                'waktu' => $asesmen?->waktu_asesmen_perawat
                    ? Carbon::parse($asesmen->waktu_asesmen_perawat)->locale('id')->translatedFormat('d M Y H:i')
                    : null,
                'keluhan_utama' => $asesmen?->keluhan_utama,
                'riwayat_alergi' => $asesmen?->riwayat_alergi,
                'sistole' => $asesmen?->sistole,
                'distole' => $asesmen?->distole,
                'denyut_jantung' => $asesmen?->denyut_jantung,
                'pernapasan' => $asesmen?->pernapasan,
                'suhu' => $asesmen?->suhu,
                'spo2' => $asesmen?->spo2,
                'berat_badan' => $asesmen?->berat_badan,
                'tinggi_badan' => $asesmen?->tinggi_badan,
                'tingkat_kesadaran' => $asesmen?->tingkat_kesadaran,
                'skala_nyeri' => $asesmen?->skala_nyeri,
                'resiko_jatuh' => $asesmen?->resiko_jatuh,
                'diagnosa_keperawatan' => $asesmen?->diagnosa_keperawatan,
            ],
            'berkasBpjs' => [
                'sep' => $kunjungan?->sep ?: $antrian->sep,
                'surkon' => $this->formatSurkon($kunjungan, $antrian->jenispasien === 'JKN'),
                'surkon_dibuat' => (bool) ($sk?->isDibuat()),
                'surkon_tidak_kontrol' => (bool) ($sk?->isTidakKontrol()),
            ],
            'riwayatKunjungans' => $riwayatKunjungans->map(fn (Kunjungan $k): array => [
                'id' => $k->id,
                'kode' => $k->kode,
                'counter' => $k->counter,
                'tgl_masuk' => $k->tgl_masuk
                    ? Carbon::parse($k->tgl_masuk)->locale('id')->translatedFormat('d M Y')
                    : null,
                'unit_nama' => $k->units?->nama ?? $k->unit,
                'dokter_nama' => $k->dokters?->nama ?? $k->dokter,
                'jaminan_nama' => $k->jaminans?->nama ?? $k->jaminan,
                'sep' => $k->sep,
                'diagnosa_awal' => $k->diagnosa_awal,
                'is_current' => $kunjungan && $k->id === $kunjungan->id,
            ])->values()->all(),
            'summary' => [
                'kunjungan_count' => $norm ? Kunjungan::where('norm', $norm)->count() : 0,
                'layanan_count' => $layanans->count(),
                'bmhp_count' => $bmhp->count(),
            ],
            'bmhp' => $bmhp->map(fn (Layanan $l): array => [
                'id' => $l->id,
                'nama' => $l->nama,
                'jumlah' => (int) ($l->jumlah ?? 1),
                'harga' => (float) ($l->harga ?? 0),
                'subtotal' => (float) ($l->subtotal ?? ($l->harga ?? 0) * ($l->jumlah ?? 1)),
            ])->values()->all(),
            'links' => [
                'livewire' => $livewireBase,
                'print_asesmen' => route('print.asesmen.keperawatan.rajal', $antrian->kodebooking),
            ],
        ];
    }

    /**
     * Tandai antrian selesai pemeriksaan perawat (padanan selesaiPerawat Livewire).
     *
     * @return array{ok: bool, message: string, tanggalperiksa: ?string, jadwal: mixed}
     */
    public function selesaiPerawat(string $kodebooking, int $userId): array
    {
        $antrian = Antrian::firstWhere('kodebooking', $kodebooking);

        if (! $antrian) {
            return ['ok' => false, 'message' => 'Antrian tidak ditemukan.', 'tanggalperiksa' => null, 'jadwal' => null];
        }

        $adaAsesmen = AsesmenRajal::where('antrian_id', (string) $antrian->id)->exists();
        if (! $adaAsesmen) {
            return [
                'ok' => false,
                'message' => 'Asesmen perawat belum diisi. Lengkapi asesmen sebelum menyelesaikan pemeriksaan.',
                'tanggalperiksa' => $antrian->tanggalperiksa,
                'jadwal' => $antrian->jadwal_id,
            ];
        }

        if ((int) $antrian->taskid > 4) {
            return [
                'ok' => false,
                'message' => 'Nomor antrian '.$antrian->nomorantrean.' sudah mendapatkan obat.',
                'tanggalperiksa' => $antrian->tanggalperiksa,
                'jadwal' => $antrian->jadwal_id,
            ];
        }

        // Antrian memakai LogsSimrsActivity sehingga perubahan tercatat di ActivityLog.
        $antrian->user2 = $userId;
        $antrian->save();

        return [
            'ok' => true,
            'message' => 'Nomor antrian '.$antrian->nomorantrean.' telah selesai pemeriksaan perawat.',
            'tanggalperiksa' => $antrian->tanggalperiksa,
            'jadwal' => $antrian->jadwal_id,
        ];
    }
}
