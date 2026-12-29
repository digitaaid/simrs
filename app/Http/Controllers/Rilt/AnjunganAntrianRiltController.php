<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\VclaimController;
use App\Models\Antrian;
use App\Models\JadwalDokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Pengaturan;
use App\Support\DataMasker;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class AnjunganAntrianRiltController extends Controller
{
    /**
     * Halaman pilihan pasien BPJS (Baru / Lama).
     */
    public function bpjs(): Response
    {
        $today = now()->format('Y-m-d');

        return Inertia::render('portal/AnjunganAntrianBpjs', [
            ...$this->sharedShellProps(),
            'urls' => [
                'home' => route('rilt.anjunganantrian'),
                'baru' => route('rilt.anjunganantrian.create', [
                    'pasienbaru' => 1,
                    'jenispasien' => 'JKN',
                    'tanggalperiksa' => $today,
                ]),
                'lama' => route('rilt.anjunganantrian.create', [
                    'pasienbaru' => 0,
                    'jenispasien' => 'JKN',
                    'tanggalperiksa' => $today,
                ]),
            ],
        ]);
    }

    /**
     * Halaman pilihan pasien Umum / Non-JKN (Baru / Lama).
     */
    public function umum(): Response
    {
        $today = now()->format('Y-m-d');

        return Inertia::render('portal/AnjunganAntrianUmum', [
            ...$this->sharedShellProps(),
            'urls' => [
                'home' => route('rilt.anjunganantrian'),
                'baru' => route('rilt.anjunganantrian.create', [
                    'pasienbaru' => 1,
                    'jenispasien' => 'NON-JKN',
                    'tanggalperiksa' => $today,
                ]),
                'lama' => route('rilt.anjunganantrian.create', [
                    'pasienbaru' => 0,
                    'jenispasien' => 'NON-JKN',
                    'tanggalperiksa' => $today,
                ]),
            ],
        ]);
    }

    /**
     * Halaman pilih jadwal dokter untuk ambil karcis antrian baru.
     */
    public function create(Request $request): Response
    {
        $pasienbaru = (int) $request->query('pasienbaru', 0);
        $jenispasien = (string) $request->query('jenispasien', 'NON-JKN');
        $tanggalperiksa = (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $hari = Carbon::parse($tanggalperiksa)->dayOfWeek;

        $jadwals = Schema::hasTable('jadwal_dokters')
            ? JadwalDokter::where('hari', $hari)
                ->orderBy('namapoli')
                ->get(['id', 'namapoli', 'namadokter', 'jampraktek', 'libur', 'kapasitas', 'kuota_jkn', 'kuota_nonjkn'])
            : collect();

        return Inertia::render('portal/AnjunganAntrianCreate', [
            ...$this->sharedShellProps(),
            'pasienbaru' => $pasienbaru,
            'jenispasien' => $jenispasien,
            'tanggalperiksa' => $tanggalperiksa,
            'jadwals' => $jadwals,
            'urls' => [
                'home' => route('rilt.anjunganantrian'),
                'ambil' => route('rilt.anjunganantrian.ambil'),
            ],
        ]);
    }

    /**
     * Simpan antrian baru dari jadwal dokter yang dipilih (BPJS / Umum).
     */
    public function ambilAntrian(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jadwal_id' => ['required', 'integer', 'exists:jadwal_dokters,id'],
            'jenispasien' => ['required', 'string', 'in:JKN,NON-JKN'],
            'pasienbaru' => ['required', 'integer', 'in:0,1'],
            'tanggalperiksa' => ['required', 'date'],
        ]);

        $jadwal = JadwalDokter::findOrFail((int) $validated['jadwal_id']);

        if ($jadwal->libur) {
            return back()->with('error', 'Mohon maaf, jadwal dokter yang dipilih sedang libur.');
        }

        $estimasidilayani = null;
        $api = new AntrianController;
        $statusRequest = new Request([
            'kodepoli' => $jadwal->kodepoli,
            'kodedokter' => $jadwal->kodedokter,
            'tanggalperiksa' => $validated['tanggalperiksa'],
            'jampraktek' => $jadwal->jampraktek,
        ]);
        $res = $api->status_antrian($statusRequest);

        if (($res->metadata->code ?? null) == 200) {
            $jamMulai = explode('-', (string) $jadwal->jampraktek)[0].':00';
            $timestamp = $validated['tanggalperiksa'].' '.$jamMulai;
            if (Carbon::hasFormat($timestamp, 'Y-m-d H:i:s')) {
                $jadwalEstimasi = Carbon::createFromFormat('Y-m-d H:i:s', $timestamp, 'Asia/Jakarta')
                    ->addMinutes(6 * ((int) ($res->response->totalantrean ?? 0) + 1));
                $estimasidilayani = $jadwalEstimasi->timestamp * 1000;
            }
        }

        $antrian = Antrian::createWithNomorAntrean(
            $validated['tanggalperiksa'],
            $jadwal,
            function () use ($jadwal, $validated, $estimasidilayani): array {
                return [
                    'jadwal_id' => $jadwal->id,
                    'jenispasien' => $validated['jenispasien'],
                    'tanggalperiksa' => $validated['tanggalperiksa'],
                    'nomorkartu' => '',
                    'nik' => '',
                    'norm' => '',
                    'nohp' => '',
                    'nama' => '',
                    'jeniskunjungan' => '',
                    'pasienbaru' => (int) $validated['pasienbaru'],
                    'taskid' => 1,
                    'taskid1' => now(),
                    'method' => 'Offline',
                    'kodepoli' => $jadwal->kodepoli,
                    'namapoli' => $jadwal->namapoli,
                    'kodedokter' => $jadwal->kodedokter,
                    'namadokter' => $jadwal->namadokter,
                    'jampraktek' => $jadwal->jampraktek,
                    'estimasidilayani' => $estimasidilayani,
                    'kodebooking' => strtoupper(uniqid()),
                ];
            },
        );

        return redirect()->route('rilt.anjunganantrian.print', $antrian->kodebooking);
    }

    /**
     * Halaman Anjungan Pelayanan Mandiri (BPJS + Rujukan / Surat Kontrol).
     */
    public function mandiri(): Response
    {
        $polikliniks = Schema::hasTable('jadwal_dokters')
            ? JadwalDokter::where('hari', now()->dayOfWeek)
                ->select('kodesubspesialis', 'namasubspesialis')
                ->groupBy('kodesubspesialis', 'namasubspesialis')
                ->orderBy('namasubspesialis')
                ->get()
            : collect();

        return Inertia::render('portal/AnjunganAntrianMandiri', [
            ...$this->sharedShellProps(),
            'polikliniks' => $polikliniks,
            'urls' => [
                'home' => route('rilt.anjunganantrian'),
                'cari' => route('rilt.anjunganantrian.mandiri.cari'),
                'jadwal' => route('rilt.anjunganantrian.mandiri.jadwal'),
                'daftar' => route('rilt.anjunganantrian.mandiri.daftar'),
            ],
        ]);
    }

    /**
     * Cari data pasien lokal & BPJS beserta rujukan / surat kontrol aktif.
     */
    public function cariPasienMandiri(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'inputidentitas' => ['required', 'string', 'in:nik,nomorkartu'],
            'nilai' => ['required', 'string', 'max:32'],
        ]);

        $nilai = trim($validated['nilai']);
        $inputIdentitas = $validated['inputidentitas'];
        $today = now()->format('Y-m-d');
        $api = new VclaimController;

        if ($inputIdentitas === 'nik') {
            $pasien = Pasien::firstWhere('nik', $nilai);
            $resPeserta = $api->peserta_nik(new Request([
                'nik' => $nilai,
                'tanggal' => $today,
            ]));
        } else {
            $pasien = Pasien::firstWhere('nomorkartu', $nilai);
            $resPeserta = $api->peserta_nomorkartu(new Request([
                'nomorkartu' => $nilai,
                'tanggal' => $today,
            ]));
        }

        if (($resPeserta->metadata->code ?? null) != 200) {
            return response()->json([
                'ok' => false,
                'message' => (string) ($resPeserta->metadata->message ?? 'Peserta BPJS tidak ditemukan.'),
            ], 422);
        }

        $peserta = $resPeserta->response->peserta ?? null;
        if (! $peserta) {
            return response()->json([
                'ok' => false,
                'message' => 'Data peserta BPJS tidak lengkap.',
            ], 422);
        }

        $statusKode = (int) ($peserta->statusPeserta->kode ?? -1);
        if ($statusKode !== 0) {
            $keterangan = (string) ($peserta->statusPeserta->keterangan ?? 'Tidak Aktif');

            return response()->json([
                'ok' => false,
                'message' => "Mohon maaf, Status Peserta BPJS {$keterangan}",
            ], 422);
        }

        $noKartu = (string) ($peserta->noKartu ?? '');
        $refRequest = new Request([
            'nomorkartu' => $noKartu,
            'tanggal' => $today,
        ]);

        $suratKontrols = [];
        $resKontrol = $api->suratkontrol_peserta($refRequest);
        if (($resKontrol->metadata->code ?? null) == 200 && isset($resKontrol->response->list)) {
            $suratKontrols = collect($resKontrol->response->list)
                ->map(fn ($item) => [
                    'noSuratKontrol' => (string) ($item->noSuratKontrol ?? ''),
                    'poliTujuan' => (string) ($item->poliTujuan ?? ''),
                    'namaPoliTujuan' => (string) ($item->namaPoliTujuan ?? ''),
                    'tglRencanaKontrol' => (string) ($item->tglRencanaKontrol ?? ''),
                    'terbitSEP' => (string) ($item->terbitSEP ?? ''),
                ])
                ->values()
                ->all();
        }

        $threeMonthsAgo = Carbon::now()->subMonths(3);

        $rujukans = [];
        $resRujukan = $api->rujukan_peserta($refRequest);
        if (($resRujukan->metadata->code ?? null) == 200 && isset($resRujukan->response->rujukan)) {
            $rujukans = collect($resRujukan->response->rujukan)
                ->filter(fn ($r) => isset($r->tglKunjungan) && Carbon::parse($r->tglKunjungan)->greaterThanOrEqualTo($threeMonthsAgo))
                ->map(fn ($item) => [
                    'noKunjungan' => (string) ($item->noKunjungan ?? ''),
                    'tglKunjungan' => (string) ($item->tglKunjungan ?? ''),
                    'kodePoli' => (string) ($item->poliRujukan->kode ?? ''),
                    'namaPoli' => (string) ($item->poliRujukan->nama ?? ''),
                    'asalRujukan' => (string) ($item->provPerujuk->nama ?? ''),
                ])
                ->values()
                ->all();
        }

        $rujukanRs = [];
        $resRujukanRs = $api->rujukan_rs_peserta($refRequest);
        if (($resRujukanRs->metadata->code ?? null) == 200 && isset($resRujukanRs->response->rujukan)) {
            $rujukanRs = collect($resRujukanRs->response->rujukan)
                ->filter(fn ($r) => isset($r->tglKunjungan) && Carbon::parse($r->tglKunjungan)->greaterThanOrEqualTo($threeMonthsAgo))
                ->map(fn ($item) => [
                    'noKunjungan' => (string) ($item->noKunjungan ?? ''),
                    'tglKunjungan' => (string) ($item->tglKunjungan ?? ''),
                    'kodePoli' => (string) ($item->poliRujukan->kode ?? ''),
                    'namaPoli' => (string) ($item->poliRujukan->nama ?? ''),
                    'asalRujukan' => (string) ($item->provPerujuk->nama ?? ''),
                ])
                ->values()
                ->all();
        }

        $pasienData = [
            'pasienbaru' => $pasien ? 0 : 1,
            'nik' => $pasien ? (string) $pasien->nik : (string) ($peserta->nik ?? ''),
            'nomorkartu' => $pasien ? (string) $pasien->nomorkartu : $noKartu,
            'norm' => $pasien ? (string) $pasien->norm : '000000000',
            'nama' => $pasien ? (string) $pasien->nama : (string) ($peserta->nama ?? ''),
            'nohp' => (string) ($peserta->mr->noTelepon ?? ($pasien?->nohp ?: '0895299099036')),
            'tgl_lahir' => (string) ($peserta->tglLahir ?? ''),
            'gender' => (string) ($peserta->sex ?? ''),
            'hakkelas' => (string) ($peserta->hakKelas->kode ?? ''),
            'jenispeserta' => (string) ($peserta->jenisPeserta->keterangan ?? ''),
        ];

        return response()->json([
            'ok' => true,
            'message' => 'Pasien ditemukan atas nama '.$pasienData['nama'],
            'pasien' => $pasienData,
            'rujukans' => $rujukans,
            'rujukanrs' => $rujukanRs,
            'suratkontrols' => $suratKontrols,
        ]);
    }

    /**
     * Ambil daftar jadwal dokter hari ini berdasarkan kode subspesialis.
     */
    public function jadwalByPoli(Request $request): JsonResponse
    {
        $kodepoli = trim((string) $request->query('kodepoli', ''));
        if ($kodepoli === '' || ! Schema::hasTable('jadwal_dokters')) {
            return response()->json(['jadwals' => []]);
        }

        $jadwals = JadwalDokter::where('hari', now()->dayOfWeek)
            ->where('kodesubspesialis', $kodepoli)
            ->orderBy('jampraktek')
            ->get(['id', 'jampraktek', 'namadokter', 'namapoli', 'libur']);

        return response()->json(['jadwals' => $jadwals]);
    }

    /**
     * Daftarkan antrian mandiri BPJS, kirim ke Antrean BPJS, terbitkan SEP & Kunjungan.
     */
    public function daftarMandiri(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jadwal_id' => ['required', 'integer', 'exists:jadwal_dokters,id'],
            'pasienbaru' => ['required', 'integer', 'in:0,1'],
            'nik' => ['required', 'string', 'max:32'],
            'nomorkartu' => ['required', 'string', 'max:32'],
            'norm' => ['required', 'string', 'max:32'],
            'nama' => ['required', 'string', 'max:255'],
            'nohp' => ['nullable', 'string', 'max:32'],
            'tgl_lahir' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'string', 'max:5'],
            'hakkelas' => ['nullable', 'string', 'max:10'],
            'jenispeserta' => ['nullable', 'string', 'max:100'],
            'jeniskunjungan' => ['required', 'integer', 'in:1,2,3,4'],
            'nomorreferensi' => ['required', 'string', 'max:64'],
        ]);

        $tanggalperiksa = now()->format('Y-m-d');
        $antrianAktif = Antrian::where('nomorkartu', $validated['nomorkartu'])
            ->whereDate('tanggalperiksa', $tanggalperiksa)
            ->where('taskid', '<=', 5)
            ->first();

        if ($antrianAktif) {
            return back()->with('error', 'Pasien sudah mendapatkan pelayanan hari ini. Silahkan batalkan atau selesaikan terlebih dahulu.');
        }

        $jadwal = JadwalDokter::findOrFail((int) $validated['jadwal_id']);
        $antrianApi = new AntrianController;
        $statusRes = $antrianApi->status_antrian(new Request([
            'kodepoli' => $jadwal->kodepoli,
            'kodedokter' => $jadwal->kodedokter,
            'tanggalperiksa' => $tanggalperiksa,
            'jampraktek' => $jadwal->jampraktek,
        ]));

        if (($statusRes->metadata->code ?? null) != 200) {
            return back()->with('error', (string) ($statusRes->metadata->message ?? 'Gagal memeriksa status antrian BPJS.'));
        }

        $jamPraktek = explode('-', (string) $jadwal->jampraktek)[0].':00';
        $timestamp = $tanggalperiksa.' '.$jamPraktek;
        if (! Carbon::hasFormat($timestamp, 'Y-m-d H:i:s')) {
            return back()->with('error', "Format tanggal atau waktu salah: {$timestamp}");
        }

        $jenisKunjungan = (int) $validated['jeniskunjungan'];
        $nomorReferensi = $validated['nomorreferensi'];
        $noHp = $validated['nohp'] ?: '0895299099036';
        $pasienBaru = (int) $validated['pasienbaru'];

        $antrian = Antrian::createWithNomorAntrean(
            $tanggalperiksa,
            $jadwal,
            function (array $numbers) use ($jadwal, $timestamp, $validated, $tanggalperiksa, $jenisKunjungan, $nomorReferensi, $noHp, $pasienBaru): array {
                $jadwalEstimasi = Carbon::createFromFormat('Y-m-d H:i:s', $timestamp)
                    ->addMinutes(6 * $numbers['nomor_poli']);

                return [
                    'jadwal_id' => $jadwal->id,
                    'taskid' => 1,
                    'taskid1' => now(),
                    'kodebooking' => strtoupper(uniqid()),
                    'jenispasien' => 'JKN',
                    'nomorkartu' => $validated['nomorkartu'],
                    'nik' => $validated['nik'],
                    'nohp' => $noHp,
                    'kodepoli' => $jadwal->kodepoli,
                    'namapoli' => $jadwal->namapoli,
                    'pasienbaru' => $pasienBaru,
                    'norm' => $validated['norm'],
                    'tanggalperiksa' => $tanggalperiksa,
                    'kodedokter' => $jadwal->kodedokter,
                    'namadokter' => $jadwal->namadokter,
                    'jampraktek' => $jadwal->jampraktek,
                    'jeniskunjungan' => $jenisKunjungan,
                    'method' => 'Anjungan Pelayanan Mandiri',
                    'nomorreferensi' => $nomorReferensi,
                    'nomorsuratkontrol' => $jenisKunjungan === 3 ? $nomorReferensi : null,
                    'nomorrujukan' => $jenisKunjungan !== 3 ? $nomorReferensi : null,
                    'estimasidilayani' => $jadwalEstimasi->timestamp * 1000,
                    'keterangan' => 'Silahkan ke loket pendaftaran',
                    'nama' => $validated['nama'],
                    'status' => 0,
                ];
            },
        );

        $tambahRes = $antrianApi->tambah_antrean(new Request([
            'kodebooking' => $antrian->kodebooking,
            'jenispasien' => 'JKN',
            'nomorkartu' => $validated['nomorkartu'],
            'nik' => $validated['nik'],
            'nohp' => $noHp,
            'kodepoli' => $jadwal->kodepoli,
            'namapoli' => $jadwal->namasubspesialis,
            'pasienbaru' => $pasienBaru,
            'norm' => $validated['norm'],
            'tanggalperiksa' => $tanggalperiksa,
            'kodedokter' => $jadwal->kodedokter,
            'namadokter' => $jadwal->namadokter,
            'jampraktek' => $jadwal->jampraktek,
            'jeniskunjungan' => $jenisKunjungan,
            'method' => 'Anjungan Pelayanan Mandiri',
            'nomorreferensi' => $nomorReferensi,
            'nomorantrean' => $antrian->nomorantrean,
            'angkaantrean' => $antrian->angkaantrean,
            'estimasidilayani' => $antrian->estimasidilayani,
            'sisakuotajkn' => $statusRes->response->sisakuotajkn ?? 0,
            'kuotajkn' => $statusRes->response->kuotajkn ?? 0,
            'sisakuotanonjkn' => $statusRes->response->sisakuotanonjkn ?? 0,
            'kuotanonjkn' => $statusRes->response->kuotanonjkn ?? 0,
            'keterangan' => 'Silahkan untuk menunggu anamnesa perawat dan periksa dokter. Terimakasih.',
            'nama' => $validated['nama'],
        ]));

        if (($tambahRes->metadata->code ?? null) != 200) {
            $antrian->forceDelete();

            return back()->with('error', (string) ($tambahRes->metadata->message ?? 'Gagal menambahkan antrian BPJS.'));
        }

        $updateRes = $antrianApi->update_antrean(new Request([
            'kodebooking' => $antrian->kodebooking,
            'taskid' => $pasienBaru ? 1 : 3,
            'waktu' => now(),
        ]));

        if (($updateRes->metadata->code ?? null) != 200) {
            $antrian->forceDelete();

            return back()->with('error', (string) ($updateRes->metadata->message ?? 'Gagal memperbarui task antrian BPJS.'));
        }

        $antrian->status = 1;
        $antrian->save();

        // Ambil detail rujukan / surat kontrol untuk penerbitan SEP
        $vclaimApi = new VclaimController;
        $noSurat = null;

        if ($jenisKunjungan === 3) {
            $tujuanKunj = '2';
            $assesmentPel = '2';
            $resRef = $vclaimApi->suratkontrol_nomor(new Request(['noSuratKontrol' => $nomorReferensi]));
            if (($resRef->metadata->code ?? null) != 200) {
                return back()->with('error', (string) ($resRef->metadata->message ?? 'Gagal memuat detail surat kontrol.'));
            }
            $diagAwal = explode(' - ', (string) ($resRef->response->sep->diagnosa ?? ''))[0];
            $provPerujuk = $resRef->response->sep->provPerujuk ?? null;
            $asalRujukan = $provPerujuk->asalRujukan ?? 1;
            $noRujukan = $provPerujuk->noRujukan ?? '';
            $tglRujukan = $provPerujuk->tglRujukan ?? '';
            $ppkRujukan = $provPerujuk->kdProviderPerujuk ?? '';
            $noSurat = $nomorReferensi;
        } else {
            $tujuanKunj = '0';
            $assesmentPel = '';
            $refPayload = new Request(['nomorrujukan' => $nomorReferensi]);
            if ($jenisKunjungan === 1) {
                $resRef = $vclaimApi->rujukan_nomor($refPayload);
                $asalRujukan = 1;
            } else {
                $resRef = $vclaimApi->rujukan_rs_nomor($refPayload);
                $asalRujukan = 2;
            }
            if (($resRef->metadata->code ?? null) != 200) {
                return back()->with('error', (string) ($resRef->metadata->message ?? 'Gagal memuat detail rujukan BPJS.'));
            }
            $rujukan = $resRef->response->rujukan ?? null;
            $noRujukan = (string) ($rujukan->noKunjungan ?? '');
            $tglRujukan = (string) ($rujukan->tglKunjungan ?? '');
            $ppkRujukan = (string) ($rujukan->provPerujuk->kode ?? '');
            $diagAwal = (string) ($rujukan->diagnosa->kode ?? '');
        }

        $sepRes = $vclaimApi->sep_insert(new Request([
            'noKartu' => $validated['nomorkartu'],
            'tglSep' => $antrian->tanggalperiksa,
            'nama' => $validated['nama'],
            'noMR' => $validated['norm'],
            'noTelp' => $noHp,
            'noRujukan' => $noRujukan,
            'asalRujukan' => $asalRujukan,
            'tglRujukan' => $tglRujukan,
            'ppkRujukan' => $ppkRujukan,
            'noSurat' => $noSurat,
            'jnsPelayanan' => 2,
            'tujuan' => $antrian->kodepoli,
            'dpjpLayan' => $antrian->kodedokter,
            'diagAwal' => $diagAwal,
            'catatan' => 'SEP Anjungan Pelayanan Mandiri',
            'tujuanKunj' => $tujuanKunj,
            'flagProcedure' => '',
            'kdPenunjang' => '',
            'assesmentPel' => $assesmentPel,
            'eksekutif' => 0,
            'ppkPelayanan' => Pengaturan::current()->kodeFaskes(),
            'klsRawatHak' => '3',
            'user' => (string) ($request->user()?->name ?? 'Anjungan Mandiri'),
        ]));

        if (($sepRes->metadata->code ?? null) != 200) {
            return back()->with('error', (string) ($sepRes->metadata->message ?? 'Gagal menerbitkan SEP BPJS.'));
        }

        $sep = $sepRes->response->sep->noSep ?? null;
        $antrian->sep = $sep;

        $kunjungan = new Kunjungan;
        $kunjungan->kode = $antrian->kodebooking;
        $kunjungan->counter = Kunjungan::nextCounter($antrian->norm);
        $kunjungan->tgl_masuk = now();
        $kunjungan->jaminan = '00003';
        $kunjungan->nomorkartu = $validated['nomorkartu'];
        $kunjungan->norm = $validated['norm'];
        $kunjungan->nama = $validated['nama'];
        $kunjungan->tgl_lahir = $validated['tgl_lahir'] ?? null;
        $kunjungan->gender = $validated['gender'] ?? null;
        $kunjungan->kelas = $validated['hakkelas'] ?? null;
        $kunjungan->penjamin = $validated['jenispeserta'] ?? null;
        $kunjungan->unit = $jadwal->kodesubspesialis;
        $kunjungan->dokter = $jadwal->kodedokter;
        $kunjungan->jeniskunjungan = $jenisKunjungan;
        $kunjungan->nomorreferensi = $nomorReferensi;
        $kunjungan->sep = $sep;
        $kunjungan->diagnosa_awal = $diagAwal;
        $kunjungan->cara_masuk = 'gnp';
        $kunjungan->status = 1;
        $kunjungan->user1 = $request->user()?->id;
        $kunjungan->save();

        $antrian->kunjungan_id = $kunjungan->id;
        $antrian->kodekunjungan = $kunjungan->kode;
        if (! $pasienBaru) {
            $antrian->taskid = 3;
            $antrian->taskid3 = now();
            $antrian->user1 = 2;
        }
        $antrian->save();

        return redirect()->route('rilt.anjunganantrian.print', $antrian->kodebooking);
    }

    /**
     * Halaman Check-in Kode Booking / QR.
     */
    public function checkin(Request $request): Response
    {
        $kodebooking = trim((string) $request->query('kodebooking', ''));
        $antrian = null;
        $notFound = false;

        if ($kodebooking !== '') {
            $model = Antrian::firstWhere('kodebooking', $kodebooking);
            if ($model) {
                $antrian = $this->serializeAntrian($model);
            } else {
                $notFound = true;
            }
        }

        return Inertia::render('portal/AnjunganAntrianCheckin', [
            ...$this->sharedShellProps(),
            'kodebooking' => $kodebooking,
            'antrian' => $antrian,
            'notFound' => $notFound,
            'urls' => [
                'home' => route('rilt.anjunganantrian'),
                'checkin' => route('rilt.anjunganantrian.checkin'),
                'proses' => route('rilt.anjunganantrian.checkin.proses'),
            ],
        ]);
    }

    /**
     * Proses check-in untuk kode booking yang ditemukan (taskid 0/1 -> 3 bila diperlukan).
     */
    public function prosesCheckin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kodebooking' => ['required', 'string', 'max:64'],
        ]);

        $antrian = Antrian::firstWhere('kodebooking', trim($validated['kodebooking']));
        if (! $antrian) {
            return back()->with('error', 'Kode booking tidak ditemukan.');
        }

        if ((int) $antrian->taskid < 1) {
            $antrian->taskid = 1;
            $antrian->taskid1 = now();
            $antrian->save();
        }

        return redirect()->route('rilt.anjunganantrian.print', $antrian->kodebooking);
    }

    /**
     * Halaman cetak karcis thermal 80mm.
     */
    public function printKarcis(string $kodebooking): Response
    {
        $antrian = Antrian::firstWhere('kodebooking', $kodebooking);
        abort_if(! $antrian, 404, 'Karcis antrian tidak ditemukan.');

        $klinik = Pengaturan::current();

        return Inertia::render('portal/AnjunganAntrianKarcis', [
            'logoUrl' => asset((string) config('adminlte.logo_karcis', Pengaturan::resolveLogoWebPath())),
            'clinicTitle' => $klinik->namaSingkat(),
            'antrian' => $this->serializeAntrian($antrian),
            'printedAt' => now()->format('d-m-Y H:i:s'),
            'homeUrl' => route('rilt.anjunganantrian'),
        ]);
    }

    /**
     * Halaman test cetak karcis thermal 80mm.
     */
    public function testPrint(): Response
    {
        $klinik = Pengaturan::current();

        return Inertia::render('portal/AnjunganAntrianTest', [
            'logoUrl' => asset((string) config('adminlte.logo_karcis', Pengaturan::resolveLogoWebPath())),
            'clinicTitle' => $klinik->namaSingkat(),
            'printedAt' => now()->format('d-m-Y H:i:s'),
            'homeUrl' => route('rilt.anjunganantrian'),
        ]);
    }

    /**
     * Susun props shell bersama untuk semua sub-halaman anjungan RILT.
     *
     * @return array<string, mixed>
     */
    private function sharedShellProps(): array
    {
        $klinik = Pengaturan::current();

        return [
            'clinicTitle' => $klinik->namaSingkat(),
            'tagline' => $klinik->taglineText(),
            'logoUrl' => asset(Pengaturan::resolveLogoWebPath()),
            'qrImageUrl' => asset((string) config('adminlte.anjungan_qr', 'bpjs/qrantrian.png')),
            'infoImageUrl' => Pengaturan::resolveImageUrl(
                $klinik->anjungan_img_info ?: (string) config('adminlte.anjungan_img_info', 'img/image-placeholder.jpg'),
                'img/image-placeholder.jpg',
            ),
            'theme' => $klinik->anjunganTheme(),
            'tanggal' => now()->translatedFormat('l, d F Y'),
        ];
    }

    /**
     * Serialisasi aman data antrian untuk tampilan check-in & cetak karcis.
     *
     * @return array<string, mixed>
     */
    private function serializeAntrian(Antrian $antrian): array
    {
        $estimasi = null;
        if (! empty($antrian->estimasidilayani) && is_numeric($antrian->estimasidilayani)) {
            $estimasi = Carbon::createFromTimestamp(((int) $antrian->estimasidilayani) / 1000)
                ->timezone('Asia/Jakarta')
                ->format('d-m-Y H:i');
        }

        return [
            'kodebooking' => (string) $antrian->kodebooking,
            'nomorantrean' => (string) ($antrian->nomorantrean ?? '-'),
            'pasienbaru' => (bool) $antrian->pasienbaru,
            'jenispasien' => (string) ($antrian->jenispasien ?? 'NON-JKN'),
            'jeniskunjungan' => $antrian->jeniskunjungan !== null && $antrian->jeniskunjungan !== '' ? (int) $antrian->jeniskunjungan : null,
            'nomorreferensi' => $antrian->nomorreferensi ? (string) $antrian->nomorreferensi : null,
            'sep' => $antrian->sep ? (string) $antrian->sep : null,
            'nama' => $antrian->nama ? (string) $antrian->nama : null,
            'nomorkartu_masked' => $antrian->nomorkartu ? DataMasker::bpjs((string) $antrian->nomorkartu) : null,
            'namapoli' => (string) ($antrian->namapoli ?? '-'),
            'namadokter' => (string) ($antrian->namadokter ?? '-'),
            'jampraktek' => (string) ($antrian->jampraktek ?? '-'),
            'tanggalperiksa' => (string) ($antrian->tanggalperiksa ?? '-'),
            'taskid' => (int) ($antrian->taskid ?? 0),
            'estimasi' => $estimasi,
            'printUrl' => route('rilt.anjunganantrian.print', $antrian->kodebooking),
        ];
    }
}
