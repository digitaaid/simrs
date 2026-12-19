<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Http\Controllers\VclaimController;
use App\Models\Pasien;
use App\Services\Rilt\PendaftaranRajalService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PendaftaranRajalProsesController extends Controller
{
    public function __construct(
        protected PendaftaranRajalService $service
    ) {}

    /**
     * Tampilkan halaman proses pendaftaran pasien Rajal (RILT).
     */
    public function show(string $kodebooking): Response
    {
        return Inertia::render(
            'rajal/PendaftaranRajalProses',
            $this->service->getProsesData($kodebooking)
        );
    }

    /**
     * Check-in / Hadir antrian (Task ID 1).
     */
    public function checkin(string $kodebooking): RedirectResponse
    {
        $res = $this->service->checkinHadir($kodebooking, (int) auth()->id());

        return back()->with($res['type'] === 'error' ? 'error' : ($res['type'] === 'warning' ? 'warning' : 'success'), $res['message']);
    }

    /**
     * Panggil antrian di pendaftaran (Task ID 2).
     */
    public function panggil(string $kodebooking): RedirectResponse
    {
        $res = $this->service->panggilPendaftaran($kodebooking, (int) auth()->id());

        return back()->with($res['type'] === 'error' ? 'error' : ($res['type'] === 'warning' ? 'warning' : 'success'), $res['message']);
    }

    /**
     * Selesai pendaftaran antrian (Task ID 3).
     */
    public function selesai(string $kodebooking): RedirectResponse
    {
        $res = $this->service->selesaiPendaftaran($kodebooking, (int) auth()->id());

        if (! $res['ok']) {
            return back()->with('error', $res['message']);
        }

        return redirect()
            ->route('rilt.pendaftaran.rajal.index', ['tanggalperiksa' => $res['tanggalperiksa'] ?? now()->format('Y-m-d')])
            ->with($res['type'] === 'warning' ? 'warning' : 'success', $res['message']);
    }

    /**
     * Batalkan antrian & kunjungan terkait (Task ID 99).
     */
    public function batal(Request $request, string $kodebooking): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_batal' => ['nullable', 'string', 'max:255'],
        ]);

        $res = $this->service->batalAntrian(
            $kodebooking,
            (string) ($validated['alasan_batal'] ?? 'Dibatalkan admin pendaftaran'),
            (int) auth()->id()
        );

        if (! $res['ok']) {
            return back()->with('error', $res['message']);
        }

        return redirect()
            ->route('rilt.pendaftaran.rajal.index', ['tanggalperiksa' => $res['tanggalperiksa'] ?? now()->format('Y-m-d')])
            ->with($res['type'] === 'warning' ? 'warning' : 'success', $res['message']);
    }

    /**
     * Simpan / perbarui data Antrian & Kunjungan (termasuk opsional Buat SEP).
     */
    public function simpanKunjungan(Request $request, string $kodebooking): RedirectResponse
    {
        $validated = $request->validate([
            'nomorkartu' => ['required', 'string'],
            'nik' => ['required', 'digits:16'],
            'norm' => ['required', 'string'],
            'nama' => ['required', 'string'],
            'nohp' => ['required', 'string'],
            'tgl_lahir' => ['required', 'date'],
            'gender' => ['required', 'string'],
            'hakkelas' => ['required', 'string'],
            'jenispeserta' => ['required', 'string'],
            'tgl_masuk' => ['required', 'date'],
            'jenispasien' => ['required', 'in:JKN,NON-JKN'],
            'jaminan' => ['required', 'string'],
            'kodepoli' => ['required', 'string'],
            'kodedokter' => ['required', 'string'],
            'jampraktek' => ['nullable', 'string'],
            'caramasuk' => ['required', 'string'],
            'diagnosa' => ['nullable', 'string'],
            'sep' => ['nullable', 'string'],
            'sumber_referensi' => ['nullable', 'in:rujukan,surat_kontrol'],
            'asal_rujukan' => ['nullable', 'string'],
            'no_rujukan' => ['nullable', 'string'],
            'no_surat' => ['nullable', 'string'],
            'frista' => ['boolean'],
            'fingerprint' => ['boolean'],
            'kessan' => ['boolean'],
            'buat_sep' => ['boolean'],
            'sep_tujuan_kunj' => ['nullable', 'string'],
            'sep_flag_procedure' => ['nullable', 'string'],
            'sep_kd_penunjang' => ['nullable', 'string'],
            'sep_assesment_pel' => ['nullable', 'string'],
            'sep_eksekutif' => ['nullable', 'string'],
            'sep_catatan' => ['nullable', 'string'],
        ], [
            'nik.digits' => 'NIK harus tepat 16 digit.',
            'nomorkartu.required' => 'Nomor kartu wajib diisi.',
            'norm.required' => 'No RM pasien wajib diisi.',
            'kodepoli.required' => 'Poliklinik wajib dipilih.',
            'kodedokter.required' => 'Dokter wajib dipilih.',
        ]);

        if ($validated['jenispasien'] === 'JKN') {
            $sumber = $validated['sumber_referensi'] ?? 'rujukan';
            if ($sumber === 'surat_kontrol' && empty($validated['no_surat'])) {
                return back()->withErrors(['no_surat' => 'Nomor Surat Kontrol / SPRI wajib diisi untuk pasien JKN.']);
            }
            if ($sumber === 'rujukan' && empty($validated['no_rujukan'])) {
                return back()->withErrors(['no_rujukan' => 'Nomor Rujukan wajib diisi untuk pasien JKN.']);
            }
            if (! empty($validated['buat_sep']) && empty($validated['diagnosa'])) {
                return back()->withErrors(['diagnosa' => 'Diagnosa Awal (ICD-10) wajib diisi untuk pembuatan SEP.']);
            }
        }

        $res = $this->service->simpanAntrianKunjungan($kodebooking, $validated, (int) auth()->id());

        return back()->with($res['type'] === 'error' ? 'error' : ($res['type'] === 'warning' ? 'warning' : 'success'), $res['message']);
    }

    /**
     * Tautkan pasien yang sudah ada ke antrian ini.
     */
    public function tautkanPasien(Request $request, string $kodebooking): RedirectResponse
    {
        $validated = $request->validate([
            'norm' => ['required', 'string'],
        ]);

        $res = $this->service->tautkanPasien($kodebooking, $validated['norm'], (int) auth()->id());

        return back()->with($res['type'] === 'error' ? 'error' : 'success', $res['message']);
    }

    /**
     * Cari pasien berdasarkan No RM, NIK, No Kartu, atau Nama (JSON).
     */
    public function cariPasien(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json(['items' => []]);
        }

        $items = Pasien::query()
            ->where(function ($query) use ($q): void {
                $query->where('norm', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%")
                    ->orWhere('nomorkartu', 'like', "%{$q}%");
            })
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get(['id', 'norm', 'nama', 'nik', 'nomorkartu', 'nohp', 'tgl_lahir', 'gender', 'hakkelas', 'jenispeserta', 'alamat']);

        return response()->json(['items' => $items]);
    }

    /**
     * Buat / update data pasien baru dari halaman proses pendaftaran.
     */
    public function simpanPasienBaru(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'norm' => ['nullable', 'string', 'max:20'],
            'nama' => ['required', 'string', 'max:150'],
            'nik' => ['nullable', 'digits:16'],
            'nomorkartu' => ['nullable', 'string', 'max:30'],
            'nohp' => ['nullable', 'string', 'max:20'],
            'tgl_lahir' => ['required', 'date'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:L,P'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'hakkelas' => ['nullable', 'string', 'max:10'],
            'jenispeserta' => ['nullable', 'string', 'max:100'],
            'kodebooking' => ['nullable', 'string'],
        ]);

        $norm = trim((string) ($validated['norm'] ?? ''));
        if ($norm === '') {
            $lastPasien = Pasien::orderByDesc('id')->first();
            $nextNumber = $lastPasien ? ((int) preg_replace('/\D+/', '', (string) $lastPasien->norm) + 1) : 1;
            $norm = str_pad((string) max(1, $nextNumber), 6, '0', STR_PAD_LEFT);
        }

        $pasien = Pasien::updateOrCreate(
            ['norm' => $norm],
            [
                'nama' => $validated['nama'],
                'nik' => $validated['nik'] ?? null,
                'nomorkartu' => $validated['nomorkartu'] ?? null,
                'nohp' => $validated['nohp'] ?? null,
                'tgl_lahir' => $validated['tgl_lahir'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'gender' => $validated['gender'],
                'alamat' => $validated['alamat'] ?? null,
                'hakkelas' => $validated['hakkelas'] ?? '3',
                'jenispeserta' => $validated['jenispeserta'] ?? 'NON-JKN',
                'status' => 1,
                'user1' => auth()->id(),
            ]
        );

        if (! empty($validated['kodebooking'])) {
            $this->service->tautkanPasien((string) $validated['kodebooking'], $pasien->norm, (int) auth()->id());
        }

        return back()->with('success', "Data pasien {$pasien->nama} (RM: {$pasien->norm}) berhasil disimpan.");
    }

    /**
     * Cek jadwal dokter & kuota (JSON).
     */
    public function cekJadwalKuota(Request $request): JsonResponse
    {
        $tanggal = (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $kodepoli = (string) $request->query('kodepoli', '');
        $kodedokter = (string) $request->query('kodedokter', '');
        $jampraktek = $request->query('jampraktek') ? (string) $request->query('jampraktek') : null;

        if ($kodepoli === '' || $kodedokter === '') {
            return response()->json(['checked' => false, 'aman' => true, 'jadwals' => []]);
        }

        return response()->json(
            $this->service->evaluasiJadwalDanKuota($tanggal, $kodepoli, $kodedokter, $jampraktek)
        );
    }

    /**
     * Cari diagnosa ICD-10 via VClaim (JSON).
     */
    public function cariDiagnosa(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 3) {
            return response()->json(['items' => [], 'message' => 'Minimal 3 karakter.']);
        }

        try {
            $vclaim = new VclaimController;
            $res = $vclaim->ref_diagnosa(new Request(['diagnosa' => $q]));
            $items = [];
            if (($res->metadata->code ?? null) == 200 && ! empty($res->response->diagnosa)) {
                foreach ($res->response->diagnosa as $item) {
                    $items[] = [
                        'kode' => $item->kode,
                        'nama' => $item->nama,
                    ];
                }
            }

            return response()->json(['items' => $items]);
        } catch (\Throwable $e) {
            return response()->json(['items' => [], 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Cari Rujukan BPJS peserta (JSON).
     */
    public function cariRujukan(Request $request): JsonResponse
    {
        $nomorkartu = trim((string) $request->query('nomorkartu', ''));
        $asal = (string) $request->query('asal', '1');
        if ($nomorkartu === '') {
            return response()->json(['items' => [], 'message' => 'Nomor kartu BPJS kosong.']);
        }

        try {
            $vclaim = new VclaimController;
            $req = new Request(['nomorkartu' => $nomorkartu]);
            $res = $asal === '2'
                ? $vclaim->rujukan_rs_peserta($req)
                : $vclaim->rujukan_peserta($req);

            $items = [];
            if (($res->metadata->code ?? null) == 200 && ! empty($res->response->rujukan)) {
                $list = is_array($res->response->rujukan) ? $res->response->rujukan : [$res->response->rujukan];
                foreach ($list as $r) {
                    $items[] = [
                        'noKunjungan' => $r->noKunjungan ?? '',
                        'tglKunjungan' => $r->tglKunjungan ?? '',
                        'poliKode' => $r->poliRujukan->kode ?? '',
                        'poliNama' => $r->poliRujukan->nama ?? '',
                        'ppkNama' => $r->provPerujuk->nama ?? '',
                        'diagnosaKode' => $r->diagnosa->kode ?? '',
                        'diagnosaNama' => $r->diagnosa->nama ?? '',
                    ];
                }
            }

            return response()->json([
                'items' => $items,
                'message' => $res->metadata->message ?? null,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['items' => [], 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Cari Surat Kontrol BPJS peserta (JSON).
     */
    public function cariSuratKontrol(Request $request): JsonResponse
    {
        $nomorkartu = trim((string) $request->query('nomorkartu', ''));
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        if ($nomorkartu === '') {
            return response()->json(['items' => [], 'message' => 'Nomor kartu BPJS kosong.']);
        }

        try {
            $date = Carbon::parse($tanggal);
            $vclaim = new VclaimController;
            $res = $vclaim->suratkontrol_peserta(new Request([
                'nomorkartu' => $nomorkartu,
                'bulan' => $date->format('m'),
                'tahun' => $date->format('Y'),
                'formatfilter' => '2',
            ]));

            $items = [];
            if (($res->metadata->code ?? null) == 200 && ! empty($res->response->list)) {
                foreach ($res->response->list as $s) {
                    $items[] = [
                        'noSuratKontrol' => $s->noSuratKontrol ?? '',
                        'tglRencanaKontrol' => $s->tglRencanaKontrol ?? '',
                        'namaPoliTujuan' => $s->namaPoliTujuan ?? '',
                        'poliTujuan' => $s->poliTujuan ?? '',
                        'namaDokter' => $s->namaDokter ?? '',
                        'kodeDokter' => $s->kodeDokter ?? '',
                        'jnsPelayanan' => $s->jnsPelayanan ?? '',
                        'terbitSEP' => $s->terbitSEP ?? '',
                    ];
                }
            }

            return response()->json([
                'items' => $items,
                'message' => $res->metadata->message ?? null,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['items' => [], 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Cek status kepesertaan BPJS berdasarkan No Kartu atau NIK (JSON).
     */
    public function cekPesertaBpjs(Request $request): JsonResponse
    {
        $nomorkartu = trim((string) $request->query('nomorkartu', ''));
        $nik = trim((string) $request->query('nik', ''));
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));

        try {
            $vclaim = new VclaimController;
            if ($nomorkartu !== '') {
                $res = $vclaim->peserta_nomorkartu(new Request([
                    'nomorkartu' => $nomorkartu,
                    'tanggal' => $tanggal,
                ]));
            } elseif ($nik !== '') {
                $res = $vclaim->peserta_nik(new Request([
                    'nik' => $nik,
                    'tanggal' => $tanggal,
                ]));
            } else {
                return response()->json(['ok' => false, 'message' => 'Isi No Kartu BPJS atau NIK terlebih dahulu.'], 422);
            }

            if (($res->metadata->code ?? null) == 200 && ! empty($res->response->peserta)) {
                $p = $res->response->peserta;

                return response()->json([
                    'ok' => true,
                    'peserta' => [
                        'nama' => $p->nama ?? '',
                        'noKartu' => $p->noKartu ?? '',
                        'nik' => $p->nik ?? '',
                        'mr' => $p->mr->noMR ?? '',
                        'noTelepon' => $p->mr->noTelepon ?? '',
                        'tglLahir' => $p->tglLahir ?? '',
                        'sex' => $p->sex ?? '',
                        'statusPeserta' => $p->statusPeserta->keterangan ?? '',
                        'hakKelasKode' => $p->hakKelas->kode ?? '3',
                        'hakKelasKet' => $p->hakKelas->keterangan ?? '',
                        'jenisPeserta' => $p->jenisPeserta->keterangan ?? '',
                        'faskes' => $p->provUmum->nmProvider ?? '',
                    ],
                ]);
            }

            return response()->json([
                'ok' => false,
                'message' => $res->metadata->message ?? 'Peserta tidak ditemukan di BPJS.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
