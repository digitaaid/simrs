<?php

namespace App\Livewire\Pendaftaran;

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
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class ModalAntrianRajal extends Component
{
    public $antrian;

    public $polikliniks;

    public $dokters;

    public $jaminans;

    public $antrianId;

    public $kodebooking;

    public $nomorkartu;

    public $nik;

    public $norm;

    public $nama;

    public $nohp;

    public $tanggalperiksa;

    public $kodepoli;

    public $kodedokter;

    public $jampraktek;

    public $namadokter;

    public $jenispasien;

    public $keterangan;

    public $perujuk;

    public $jeniskunjungan;

    public $gender;

    public $tgl_lahir;

    public $fktp;

    public $jenispeserta;

    public $hakkelas;

    public $pasienbaru;

    public $estimasidilayani;

    public $sisakuotajkn;

    public $kuotajkn;

    public $sisakuotanonjkn;

    public $kuotanonjkn;

    public $asalRujukan;

    public $nomorreferensi;

    public $noRujukan;

    public $noSurat;

    public string $sumberReferensi = 'rujukan';

    public $bridgingantrian;

    public $rujukans = [];

    public $suratkontrols = [];

    public $jadwals = [];

    public bool $searchingRujukan = false;

    public bool $searchingSuratKontrol = false;

    public mixed $pesertaBpjs = null;

    public bool $modalPesertaBpjs = false;

    public array $jadwalCheck = [];

    // Field Kunjungan
    public $searchingDiagnosa = false;

    public $diagnosas = [];

    public $kode;

    public $counter;

    public $jaminan;

    public $tgl_masuk;

    public $caramasuk;

    public $diagnosa;

    public $sep;

    public bool $frista = false;

    public bool $fingerprint = false;

    public bool $kessan = false;

    // Buat SEP baru dulu sebelum Kunjungan & sinkron ke Antrian
    public bool $buatSep = false;

    public string $sepTujuanKunj = '0';

    public string $sepFlagProcedure = '';

    public string $sepKdPenunjang = '';

    public string $sepAssesmentPel = '';

    public string $sepEksekutif = '0';

    public string $sepCatatan = 'Pembuatan SEP Rawat Jalan';

    protected function notify(string $type, string $title, string $message, ?string $flashClass = null): void
    {
        flash($message, $flashClass ?? ($type === 'error' ? 'danger' : $type));
        $this->dispatch('app-notify', type: $type, title: $title, message: $message);
    }

    public function updatedTglMasuk($value)
    {
        if ($value) {
            try {
                $this->tanggalperiksa = Carbon::parse($value)->format('Y-m-d');
            } catch (\Throwable $th) {
            }
        }
        $this->evaluasiJadwalDanKuota();
    }

    public function updatedKodepoli(): void
    {
        $this->jampraktek = null;
        $this->jadwals = [];
        $this->evaluasiJadwalDanKuota();
    }

    public function updatedKodedokter(): void
    {
        $this->jampraktek = null;
        $this->jadwals = [];
        $this->evaluasiJadwalDanKuota();
    }

    public function updatedJampraktek(): void
    {
        $this->evaluasiJadwalDanKuota();
    }

    public function updatedJenispasien($value)
    {
        if ($value === 'JKN') {
            $this->jaminan = '00003';
        } elseif ($value === 'NON-JKN') {
            $this->jaminan = '00001';
            $this->buatSep = false;
        }
        $this->evaluasiJadwalDanKuota();
    }

    protected function resolvePoliCandidates(): array
    {
        if (! $this->kodepoli) {
            return [];
        }

        $candidates = [(string) $this->kodepoli];
        $kodeJkn = Unit::where('kode', $this->kodepoli)->value('kodejkn');
        if ($kodeJkn && ! in_array((string) $kodeJkn, $candidates, true)) {
            $candidates[] = (string) $kodeJkn;
        }

        return $candidates;
    }

    protected function getJadwalDoktersByHari(int $hari, ?string $jampraktek = null)
    {
        $poliCandidates = $this->resolvePoliCandidates();
        if (empty($poliCandidates) || ! $this->kodedokter) {
            return collect();
        }

        $baseQuery = JadwalDokter::where('hari', $hari)
            ->where('kodedokter', $this->kodedokter);

        if (! empty($jampraktek)) {
            $baseQuery->where('jampraktek', $jampraktek);
        }

        // Prioritaskan kodesubspesialis (mis. 008 untuk Hemato-Onkologi, INT untuk Penyakit Dalam)
        $jadwals = (clone $baseQuery)
            ->whereIn('kodesubspesialis', $poliCandidates)
            ->get();

        if ($jadwals->isNotEmpty()) {
            return $jadwals;
        }

        // Fallback ke kodepoli jika jadwal lama/manual tidak mengisi kodesubspesialis
        return (clone $baseQuery)
            ->whereIn('kodepoli', $poliCandidates)
            ->get();
    }

    public function evaluasiJadwalDanKuota(): array
    {
        $result = [
            'checked' => false,
            'aman' => true,
            'status' => 'unknown',
            'pesan' => '',
            'libur' => false,
            'tutup' => false,
            'penuh' => false,
            'kapasitas' => 0,
            'terpakai' => 0,
            'sisa' => 0,
            'kuota_jkn' => 0,
            'terpakai_jkn' => 0,
            'sisa_jkn' => 0,
            'kuota_nonjkn' => 0,
            'terpakai_nonjkn' => 0,
            'sisa_nonjkn' => 0,
            'jampraktek' => $this->jampraktek,
        ];

        $tgl = $this->tanggalperiksa;
        if (! $tgl && $this->tgl_masuk) {
            try {
                $tgl = Carbon::parse($this->tgl_masuk)->format('Y-m-d');
                $this->tanggalperiksa = $tgl;
            } catch (\Throwable) {
                $tgl = null;
            }
        }

        if (! $tgl || ! $this->kodepoli || ! $this->kodedokter) {
            $this->jadwalCheck = $result;

            return $result;
        }

        $result['checked'] = true;
        $hari = Carbon::parse($tgl)->dayOfWeek;

        $jadwalsHariIni = $this->getJadwalDoktersByHari($hari);
        $this->jadwals = $jadwalsHariIni;

        $jadwal = ! empty($this->jampraktek)
            ? $jadwalsHariIni->firstWhere('jampraktek', $this->jampraktek)
            : $jadwalsHariIni->first();

        if (! $jadwal && ! empty($this->jampraktek)) {
            $jadwal = $this->getJadwalDoktersByHari($hari, $this->jampraktek)->first();
        }

        if (! $jadwal) {
            $result['aman'] = false;
            $result['status'] = 'tidak_ada';
            $result['pesan'] = 'Jadwal dokter tidak ditemukan pada hari/poliklinik yang dipilih.';
            $this->jadwalCheck = $result;

            return $result;
        }

        if (! $this->jampraktek && ! empty($jadwal->jampraktek)) {
            $this->jampraktek = $jadwal->jampraktek;
        }
        $result['jampraktek'] = $jadwal->jampraktek;

        if ((int) $jadwal->libur === 1) {
            $result['aman'] = false;
            $result['libur'] = true;
            $result['status'] = 'libur';
            $result['pesan'] = 'Jadwal dokter pada tanggal tersebut sedang LIBUR. SEP, Kunjungan, dan Antrian tidak dapat diproses.';
            $this->jadwalCheck = $result;

            return $result;
        }

        // Cek jam selesai praktek hari ini
        if (! empty($jadwal->jampraktek) && str_contains($jadwal->jampraktek, '-')) {
            $parts = explode('-', $jadwal->jampraktek);
            $jamSelesai = trim($parts[1] ?? '');
            if ($jamSelesai !== '' && Carbon::parse($tgl)->isToday()) {
                $jamSelesaiTs = strtotime($tgl.' '.$jamSelesai);
                if ($jamSelesaiTs !== false && time() > $jamSelesaiTs) {
                    $result['tutup'] = true;
                    $result['pesan'] = 'Jam praktek dokter sudah tutup pada pukul '.$jamSelesai.'.';
                }
            }
        }

        $kapasitas = $jadwal->getEffectiveKapasitas();
        $kuotaJkn = $jadwal->getEffectiveKuotaJkn();
        $kuotaNonJkn = $jadwal->getEffectiveKuotaNonJkn();

        $poliCandidates = $this->resolvePoliCandidates();
        $poliMatchCodes = array_values(array_unique(array_filter([
            $jadwal->kodesubspesialis ?: null,
            $jadwal->kodepoli ?: null,
            ...$poliCandidates,
        ])));
        $baseAntrianQuery = Antrian::whereDate('tanggalperiksa', $tgl)
            ->where('kodedokter', $this->kodedokter)
            ->where('jampraktek', $jadwal->jampraktek)
            ->where('taskid', '!=', 99)
            ->where(function ($q) use ($jadwal, $poliMatchCodes) {
                $q->where('jadwal_id', $jadwal->id)
                    ->orWhereIn('kodepoli', $poliMatchCodes);
            });

        if (! empty($this->kodebooking)) {
            $baseAntrianQuery->where('kodebooking', '!=', $this->kodebooking);
        }

        $terpakai = (clone $baseAntrianQuery)->count();
        $terpakaiJkn = (clone $baseAntrianQuery)->where('jenispasien', 'JKN')->count();
        $terpakaiNonJkn = (clone $baseAntrianQuery)->where('jenispasien', 'NON-JKN')->count();

        $sisa = max(0, $kapasitas - $terpakai);
        $sisaJkn = max(0, $kuotaJkn - $terpakaiJkn);
        $sisaNonJkn = max(0, $kuotaNonJkn - $terpakaiNonJkn);

        $result['kapasitas'] = $kapasitas;
        $result['terpakai'] = $terpakai;
        $result['sisa'] = $sisa;
        $result['kuota_jkn'] = $kuotaJkn;
        $result['terpakai_jkn'] = $terpakaiJkn;
        $result['sisa_jkn'] = $sisaJkn;
        $result['kuota_nonjkn'] = $kuotaNonJkn;
        $result['terpakai_nonjkn'] = $terpakaiNonJkn;
        $result['sisa_nonjkn'] = $sisaNonJkn;

        $isNewAntrian = empty($this->kodebooking) || ($this->antrian && ! $this->antrian->status);

        if ($isNewAntrian && $kapasitas > 0 && $terpakai >= $kapasitas) {
            $result['aman'] = false;
            $result['penuh'] = true;
            $result['status'] = 'penuh';
            $result['pesan'] = "Kuota total dokter sudah penuh ({$terpakai}/{$kapasitas}).";
        } elseif ($isNewAntrian && $this->jenispasien === 'JKN' && $kuotaJkn > 0 && $terpakaiJkn >= $kuotaJkn) {
            $result['aman'] = false;
            $result['penuh'] = true;
            $result['status'] = 'penuh_jkn';
            $result['pesan'] = "Kuota JKN dokter sudah penuh ({$terpakaiJkn}/{$kuotaJkn}).";
        } elseif ($isNewAntrian && $this->jenispasien === 'NON-JKN' && $kuotaNonJkn > 0 && $terpakaiNonJkn >= $kuotaNonJkn) {
            $result['aman'] = false;
            $result['penuh'] = true;
            $result['status'] = 'penuh_nonjkn';
            $result['pesan'] = "Kuota Non-JKN dokter sudah penuh ({$terpakaiNonJkn}/{$kuotaNonJkn}).";
        } elseif ($result['tutup']) {
            $result['status'] = 'tutup';
        } else {
            $result['status'] = 'tersedia';
            $result['pesan'] = 'Jadwal dokter aktif & kuota tersedia. Aman untuk pembuatan SEP, Kunjungan, dan Antrian.';
        }

        $this->jadwalCheck = $result;

        return $result;
    }

    public function updatedSumberReferensi(string $value): void
    {
        $this->searchingRujukan = false;
        $this->searchingSuratKontrol = false;
        if ($value === 'surat_kontrol') {
            $this->noRujukan = null;
        } else {
            $this->noSurat = null;
        }
    }

    public function updatedDiagnosa(): void
    {
        if (strlen(trim((string) $this->diagnosa)) < 3) {
            $this->diagnosas = [];
            $this->searchingDiagnosa = false;

            return;
        }

        $this->performDiagnosaSearch();
    }

    public function cariDiagnosa(): void
    {
        try {
            $this->validate([
                'diagnosa' => 'required|min:3',
            ], [
                'diagnosa.required' => 'Ketik minimal 3 huruf kode atau nama diagnosa terlebih dahulu.',
                'diagnosa.min' => 'Ketik minimal 3 huruf kode atau nama diagnosa terlebih dahulu.',
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Minimal 3 karakter untuk mencari diagnosa.';
            $this->notify('warning', 'Pencarian Diagnosa', $firstError, 'warning');
            throw $e;
        }

        $this->performDiagnosaSearch();
    }

    protected function performDiagnosaSearch(): void
    {
        $this->searchingDiagnosa = true;
        try {
            $api = new VclaimController;
            $request = new Request([
                'diagnosa' => trim((string) $this->diagnosa),
            ]);
            $res = $api->ref_diagnosa($request);
            if (($res->metadata->code ?? null) == 200 && ! empty($res->response->diagnosa)) {
                $this->diagnosas = [];
                foreach ($res->response->diagnosa as $value) {
                    $this->diagnosas[] = [
                        'kode' => $value->kode,
                        'nama' => $value->nama,
                    ];
                }
            } else {
                $this->diagnosas = [];
            }
        } catch (\Throwable $th) {
            $this->diagnosas = [];
        }
    }

    public function tutupPencarianDiagnosa(): void
    {
        $this->searchingDiagnosa = false;
    }

    public function selectDiagnosa($item)
    {
        $this->diagnosa = $item['kode'];
        $this->searchingDiagnosa = false;
    }

    public function getJadwalDokter()
    {
        if ($this->tgl_masuk) {
            $this->tanggalperiksa = Carbon::parse($this->tgl_masuk)->format('Y-m-d');
        }

        try {
            $this->validate([
                'tgl_masuk' => 'required|date',
                'kodepoli' => 'required',
                'kodedokter' => 'required',
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Lengkapi tanggal masuk, poliklinik, dan dokter terlebih dahulu.';
            $this->notify('error', 'Validasi Gagal', $firstError, 'danger');
            throw $e;
        }

        $hari = Carbon::parse($this->tanggalperiksa)->dayOfWeek;
        $this->jadwals = $this->getJadwalDoktersByHari($hari);
    }

    public function editAntrian()
    {
        $this->noRujukan = $this->noRujukan ?: null;
        $this->noSurat = $this->noSurat ?: null;

        try {
            $this->validate([
                'nomorkartu' => 'required',
                'nik' => 'required|digits:16',
                'norm' => 'required',
                'nama' => 'required',
                'nohp' => 'required|numeric',
                'tgl_lahir' => 'required|date',
                'gender' => 'required',
                'hakkelas' => 'required',
                'jenispeserta' => 'required',
                'tgl_masuk' => 'required|date',
                'jenispasien' => 'required',
                'jaminan' => 'required',
                'kodepoli' => 'required',
                'kodedokter' => 'required',
                'caramasuk' => 'required',
            ]);

            if ($this->jenispasien == 'JKN') {
                if ($this->sumberReferensi === 'surat_kontrol') {
                    $this->noRujukan = null;
                    $this->validate([
                        'noSurat' => 'required',
                    ], [
                        'noSurat.required' => 'Nomor Surat Kontrol / SPRI wajib dipilih atau diisi.',
                    ]);
                } else {
                    $this->noSurat = null;
                    $this->validate([
                        'noRujukan' => 'required',
                    ], [
                        'noRujukan.required' => 'Nomor Rujukan wajib dipilih atau diisi.',
                    ]);
                }
                if ($this->buatSep) {
                    $this->validate([
                        'diagnosa' => 'required|string',
                        'sepCatatan' => 'required|string',
                    ], [
                        'diagnosa.required' => 'Diagnosa Awal (ICD-10) wajib diisi untuk pembuatan SEP.',
                        'sepCatatan.required' => 'Catatan SEP wajib diisi untuk pembuatan SEP.',
                    ]);
                }
            }
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Periksa kembali input yang wajib diisi.';
            $this->notify('error', 'Validasi Gagal', $firstError, 'danger');
            throw $e;
        }

        $this->tanggalperiksa = Carbon::parse($this->tgl_masuk)->format('Y-m-d');
        $this->pasienbaru = $this->pasienbaru ? 1 : 0;
        $isNewBooking = empty($this->kodebooking);

        // Pre-check jadwal dokter libur, kuota dokter, dan antrian aktif ganda SEBELUM membuat SEP / Antrian
        $cekJadwal = $this->evaluasiJadwalDanKuota();
        if (! ($cekJadwal['aman'] ?? true)) {
            $this->notify('error', 'Jadwal / Kuota Dokter Tidak Aman', $cekJadwal['pesan'] ?: 'Jadwal dokter tidak tersedia atau kuota penuh.', 'danger');

            return;
        }

        $antrianAktifLain = Antrian::where('norm', $this->norm)
            ->whereDate('tanggalperiksa', $this->tanggalperiksa)
            ->where('taskid', '<=', 5)
            ->when(! $isNewBooking, fn ($q) => $q->where('kodebooking', '!=', $this->kodebooking))
            ->first();
        if ($antrianAktifLain && $antrianAktifLain->taskid >= 3 && $antrianAktifLain->taskid <= 5) {
            $this->notify('warning', 'Antrian Aktif Ditemukan', 'Pasien sudah memiliki antrian aktif yang sedang dilayani. Silakan batalkan terlebih dahulu.', 'danger');

            return;
        }

        try {
            $createdSep = null;

            // Proses referensi JKN / NON-JKN
            if ($this->jenispasien == 'JKN') {
                $vclaim = new VclaimController;
                $request = new Request;
                $kodePpk = Pengaturan::current()->kodeFaskes();
                $sepAsalRujukan = (string) ($this->asalRujukan ?: '1');
                $sepNoRujukan = trim((string) $this->noRujukan);
                $sepTglRujukan = $this->tanggalperiksa;
                $sepPpkRujukan = $kodePpk;
                $sepNoSurat = trim((string) $this->noSurat);
                $sepKodeDpjpSurat = null;

                if ($this->noSurat) {
                    $this->jeniskunjungan = 3;
                    $request['nomorsuratkontrol'] = $this->noSurat;
                    $request['noSuratKontrol'] = $this->noSurat;
                    $res = $vclaim->suratkontrol_nomor($request);
                    if ($res->metadata->code == 200) {
                        $this->perujuk = $res->response->sep->provPerujuk->nmProviderPerujuk ?? null;
                        $sepKodeDpjpSurat = (string) ($res->response->kodeDokter ?? '');
                        if (($res->response->jnsKontrol ?? null) == 1) {
                            $sepAsalRujukan = '2';
                            $sepNoRujukan = (string) ($res->response->noSuratKontrol ?? $sepNoSurat);
                            $sepTglRujukan = (string) ($res->response->tglRencanaKontrol ?? $this->tanggalperiksa);
                            $sepPpkRujukan = $kodePpk;
                        } else {
                            $provPerujuk = $res->response->sep->provPerujuk ?? null;
                            if ($provPerujuk) {
                                $sepAsalRujukan = (string) ($provPerujuk->asalRujukan ?? $sepAsalRujukan);
                                $sepNoRujukan = (string) ($provPerujuk->noRujukan ?? $sepNoRujukan);
                                $sepTglRujukan = (string) ($provPerujuk->tglRujukan ?? $sepTglRujukan);
                                $sepPpkRujukan = (string) ($provPerujuk->kdProviderPerujuk ?? $sepPpkRujukan);
                            }
                        }
                    } elseif ($this->buatSep) {
                        $this->notify('error', 'Surat Kontrol Tidak Valid', $res->metadata->message ?? 'Nomor Surat Kontrol/SPRI tidak valid.', 'danger');

                        return;
                    }
                    $this->nomorreferensi = $this->noSurat;
                } else {
                    $request['nomorrujukan'] = $this->noRujukan;
                    if ($this->asalRujukan == 2) {
                        $this->jeniskunjungan = 4;
                        $res = $vclaim->rujukan_rs_nomor($request);
                    } else {
                        $this->jeniskunjungan = 1;
                        $res = $vclaim->rujukan_nomor($request);
                    }
                    if ($res->metadata->code == 200) {
                        $ruj = $res->response->rujukan ?? null;
                        $this->perujuk = $ruj->provPerujuk->nama ?? null;
                        $sepNoRujukan = (string) ($ruj->noKunjungan ?? $sepNoRujukan);
                        $sepTglRujukan = (string) ($ruj->tglKunjungan ?? $this->tanggalperiksa);
                        $sepPpkRujukan = (string) ($ruj->provPerujuk->kode ?? $kodePpk);
                    } elseif ($this->buatSep) {
                        $this->notify('error', 'Rujukan Tidak Valid', $res->metadata->message ?? 'Nomor Rujukan tidak valid.', 'danger');

                        return;
                    }
                    $this->nomorreferensi = $this->noRujukan;
                }

                // Step 1: Buat SEP di VClaim terlebih dahulu sebelum membuat Kunjungan & sinkron ke Antrian
                if ($this->buatSep) {
                    if ($kodePpk === '') {
                        $this->notify('error', 'Kode Faskes Belum Diatur', 'Kode Faskes / PPK Pelayanan masih kosong. Silakan isi Kode Faskes pada menu Pengaturan Aplikasi atau BPJS_KODE_PPK di file .env.', 'danger');

                        return;
                    }
                    $poliJkn = Unit::where('kode', $this->kodepoli)->orWhere('kodejkn', $this->kodepoli)->value('kodejkn') ?: $this->kodepoli;
                    $dokterJkn = Dokter::where('kode', $this->kodedokter)->orWhere('kodejkn', $this->kodedokter)->value('kodejkn') ?: $this->kodedokter;
                    $klsHak = in_array((string) $this->hakkelas, ['1', '2', '3'], true) ? (string) $this->hakkelas : '3';

                    $resSep = $vclaim->sep_insert(new Request([
                        'noKartu' => $this->nomorkartu,
                        'tglSep' => $this->tanggalperiksa,
                        'nama' => $this->nama,
                        'noMR' => $this->norm,
                        'noTelp' => $this->nohp,
                        'noRujukan' => $sepNoRujukan ?: $sepNoSurat,
                        'asalRujukan' => $sepAsalRujukan,
                        'tglRujukan' => $sepTglRujukan ?: $this->tanggalperiksa,
                        'ppkRujukan' => $sepPpkRujukan ?: $kodePpk,
                        'noSurat' => $sepNoSurat,
                        'kodeDPJP' => $sepKodeDpjpSurat ?: $dokterJkn,
                        'jnsPelayanan' => '2',
                        'tujuan' => $poliJkn,
                        'dpjpLayan' => $dokterJkn,
                        'diagAwal' => trim((string) $this->diagnosa),
                        'catatan' => $this->sepCatatan,
                        'tujuanKunj' => $this->sepTujuanKunj,
                        'flagProcedure' => $this->sepFlagProcedure,
                        'kdPenunjang' => $this->sepKdPenunjang,
                        'assesmentPel' => $this->sepAssesmentPel,
                        'eksekutif' => $this->sepEksekutif,
                        'ppkPelayanan' => $kodePpk,
                        'klsRawatHak' => $klsHak,
                        'user' => auth()->user()->name ?? 'system',
                    ]));

                    if (($resSep->metadata->code ?? null) != '200' || empty($resSep->response->sep->noSep)) {
                        $sepErr = $resSep->metadata->message ?? 'Gagal membuat SEP di BPJS VClaim.';
                        $this->notify('error', 'Gagal Buat SEP', $sepErr, 'danger');

                        return;
                    }

                    $this->sep = $resSep->response->sep->noSep;
                    $createdSep = $this->sep;

                    activity('sep_insert')->log('Membuat SEP baru '.$createdSep.' sekaligus saat pendaftaran kunjungan & antrian.');
                }
            } else {
                $this->jeniskunjungan = 2;
            }

            $this->keterangan = 'Antrian proses di pendaftaran';

            if ($isNewBooking) {
                $request = new Request([
                    'nomorkartu' => $this->nomorkartu,
                    'nik' => $this->nik,
                    'nohp' => $this->nohp,
                    'kodepoli' => $this->kodepoli,
                    'norm' => $this->norm,
                    'tanggalperiksa' => $this->tanggalperiksa,
                    'kodedokter' => $this->kodedokter,
                    'jampraktek' => $this->jampraktek,
                    'jeniskunjungan' => $this->jeniskunjungan,
                    'nomorreferensi' => $this->nomorreferensi,
                ]);
                $api = new AntrianController;
                $res = $api->ambil_antrian($request);
                if ($res->metadata->code == 200) {
                    $this->kodebooking = $res->response->kodebooking;
                } else {
                    $msg = $res->metadata->message ?? 'Mohon maaf, pendaftaran antrean tidak dapat diproses.';
                    $this->notify('error', 'Gagal Ambil Antrian', $msg, 'danger');

                    return;
                }
            }

            $antrian = Antrian::where('kodebooking', $this->kodebooking)->first();
            if (! $antrian) {
                $this->notify('error', 'Data Tidak Ditemukan', 'Data antrian tidak ditemukan.', 'danger');

                return;
            }

            $isUpdate = ! $isNewBooking && ($antrian->status || $antrian->kunjungan_id);

            // Cek antrian aktif sebelumnya
            $antrianx = Antrian::where('norm', $this->norm)
                ->whereDate('tanggalperiksa', $this->tanggalperiksa)
                ->where('taskid', '<=', 5)
                ->first();
            if ($antrianx && $antrianx->taskid >= 3 && $antrianx->taskid <= 5 && $antrianx->id != $antrian->id) {
                $this->notify('warning', 'Antrian Aktif Ditemukan', 'Pasien sudah mendapatkan pelayanan. Silahkan batalkan terlebih dahulu.', 'danger');

                return;
            }

            $dokter = Dokter::where('kodejkn', $this->kodedokter)
                ->orWhere('kode', $this->kodedokter)
                ->first();

            // Update Antrian
            $antrian->update([
                'nomorkartu' => $this->nomorkartu,
                'nik' => $this->nik,
                'norm' => $this->norm,
                'nama' => $this->nama,
                'nohp' => $this->nohp,
                'tanggalperiksa' => $this->tanggalperiksa,
                'kodepoli' => $this->kodepoli,
                'kodedokter' => $this->kodedokter,
                'namadokter' => $dokter?->nama ?? $antrian->namadokter,
                'jenispasien' => $this->jenispasien,
                'jeniskunjungan' => $this->jeniskunjungan,
                'perujuk' => $this->perujuk,
                'nomorreferensi' => $this->nomorreferensi,
                'nomorrujukan' => $this->noRujukan,
                'nomorsuratkontrol' => $this->noSurat,
                'keterangan' => $this->keterangan,
                'pasienbaru' => $this->pasienbaru,
                'bridgingantrian' => $this->bridgingantrian,
                'user1' => auth()->user()->id,
            ]);

            // Update Pasien
            $pasien = Pasien::where('norm', $this->norm)->first();
            if ($pasien) {
                $pasien->update([
                    'nohp' => $this->nohp,
                    'nomorkartu' => $this->nomorkartu,
                    'nik' => $this->nik,
                    'nama' => $this->nama,
                    'tgl_lahir' => $this->tgl_lahir,
                    'gender' => $this->gender,
                    'hakkelas' => $this->hakkelas,
                    'jenispeserta' => $this->jenispeserta,
                ]);
            }

            // Hitung counter & simpan/update Kunjungan
            $normTarget = $this->norm ?: $antrian->norm;
            $existingKunjungan = Kunjungan::where('kode', $antrian->kodebooking)->first();
            if (! $existingKunjungan || ! $this->counter) {
                $this->counter = Kunjungan::nextCounter($normTarget);
            } elseif ((int) $this->counter === 1) {
                $hasOlderCounter1 = Kunjungan::where('norm', $normTarget)
                    ->where('id', '<', $existingKunjungan->id)
                    ->where('counter', 1)
                    ->exists();
                if ($hasOlderCounter1) {
                    $this->counter = Kunjungan::nextCounter($normTarget);
                }
            }

            $kunjungan = Kunjungan::updateOrCreate([
                'kode' => $antrian->kodebooking,
            ], [
                'counter' => $this->counter,
                'tgl_masuk' => Carbon::parse($this->tgl_masuk),
                'jaminan' => $this->jaminan,
                'nomorkartu' => $this->nomorkartu,
                'nik' => $this->nik,
                'norm' => $this->norm,
                'nama' => $this->nama,
                'tgl_lahir' => $this->tgl_lahir,
                'gender' => $this->gender,
                'kelas' => $this->hakkelas,
                'penjamin' => $this->jenispeserta,
                'unit' => $this->kodepoli,
                'dokter' => $this->kodedokter,
                'jeniskunjungan' => $this->jeniskunjungan,
                'nomorreferensi' => $this->nomorreferensi,
                'sep' => $this->sep,
                'frista' => $this->frista,
                'fingerprint' => $this->fingerprint,
                'kessan' => $this->kessan,
                'status' => 1,
                'diagnosa_awal' => $this->diagnosa,
                'cara_masuk' => $this->caramasuk,
                'user1' => auth()->user()->id,
            ]);

            $antrian->update([
                'kunjungan_id' => $kunjungan->id,
                'kodekunjungan' => $kunjungan->kode,
                'sep' => $this->sep,
                'user1' => auth()->user()->id,
            ]);

            if ($createdSep) {
                $this->buatSep = false;
            }

            // Status antrean & bridging BPJS (hanya kirim tambah_antrean jika belum terdaftar di BPJS)
            $api = new AntrianController;
            $alreadySentBpjs = $isUpdate && $antrian->status == 1;
            $bpjsMessage = null;

            if ($antrian->bridgingantrian && ! $alreadySentBpjs) {
                $statusReq = new Request([
                    'kodepoli' => $antrian->kodepoli,
                    'kodedokter' => $this->kodedokter,
                    'tanggalperiksa' => $this->tanggalperiksa,
                    'jampraktek' => $antrian->jampraktek,
                ]);
                $resStatus = $api->status_antrian($statusReq);
                if ($resStatus->metadata->code == 200) {
                    $this->estimasidilayani = Carbon::parse($this->tanggalperiksa.' '.explode('-', $antrian->jampraktek)[0])->addSeconds(300 + $resStatus->response->totalantrean * 300);
                    $this->sisakuotajkn = $resStatus->response->sisakuotajkn;
                    $this->kuotajkn = $resStatus->response->kuotajkn;
                    $this->sisakuotanonjkn = $resStatus->response->sisakuotanonjkn;
                    $this->kuotanonjkn = $resStatus->response->kuotanonjkn;

                    $tambahReq = new Request([
                        'kodebooking' => $this->kodebooking,
                        'jenispasien' => $this->jenispasien,
                        'nomorkartu' => $this->nomorkartu,
                        'nik' => $this->nik,
                        'nohp' => $this->nohp,
                        'kodepoli' => $this->kodepoli,
                        'namapoli' => $antrian->namapoli,
                        'pasienbaru' => $this->pasienbaru,
                        'norm' => $this->norm,
                        'tanggalperiksa' => $this->tanggalperiksa,
                        'kodedokter' => $this->kodedokter,
                        'namadokter' => $antrian->namadokter,
                        'jampraktek' => $antrian->jampraktek,
                        'jeniskunjungan' => $this->jeniskunjungan,
                        'nomorreferensi' => $this->nomorreferensi,
                        'nomorantrean' => $antrian->nomorantrean,
                        'angkaantrean' => $antrian->angkaantrean,
                        'estimasidilayani' => $this->estimasidilayani,
                        'sisakuotajkn' => $this->sisakuotajkn,
                        'kuotajkn' => $this->kuotajkn,
                        'sisakuotanonjkn' => $this->sisakuotanonjkn,
                        'kuotanonjkn' => $this->kuotanonjkn,
                        'keterangan' => $this->keterangan,
                        'nama' => $this->nama,
                    ]);
                    $resTambah = $api->tambah_antrean($tambahReq);
                    if ($resTambah->metadata->code == 200) {
                        $bpjsMessage = $resTambah->metadata->message;
                    } else {
                        $bpjsMessage = $resTambah->metadata->message;
                    }
                } else {
                    $bpjsMessage = $resStatus->metadata->message;
                }
            }

            $antrian->status = 1;
            $antrian->update();

            activity($isUpdate ? 'Update Antrian & Kunjungan Pasien' : 'Create Antrian & Kunjungan Pasien')->log(auth()->user()->name.' telah '.($isUpdate ? 'memperbarui' : 'membuat').' antrian dan kunjungan dengan kodebooking '.$antrian->kodebooking.' pada tanggal '.$antrian->tanggalperiksa.' dan nomorantrean '.$antrian->nomorantrean);

            $this->antrian = $antrian->fresh(['kunjungan', 'pasien']);
            $this->kode = $kunjungan->kode;
            $this->counter = $kunjungan->counter;

            $successMsg = $createdSep
                ? 'SEP '.$createdSep.' berhasil dibuat, Kunjungan disimpan & disinkronkan ke Antrian.'
                : ($isUpdate
                    ? 'Data antrian & kunjungan berhasil diperbarui.'
                    : ($bpjsMessage ? $bpjsMessage.' & Kunjungan berhasil disimpan.' : 'Antrian & Kunjungan berhasil disimpan.'));

            if ($isNewBooking) {
                Alert::success('Success', $successMsg);

                return redirect()->to(route('pendaftaran.rajal.proses', $this->kodebooking));
            }

            $this->notify('success', $isUpdate ? 'Berhasil Diperbarui' : 'Berhasil Disimpan', $successMsg);
            $this->dispatch('refreshPage');
        } catch (\Throwable $th) {
            $this->notify('error', 'Terjadi Kesalahan', 'Gagal menyimpan antrian & kunjungan: '.$th->getMessage(), 'danger');
        }
    }

    public function cariRujukan()
    {
        $this->asalRujukan = $this->asalRujukan ?: '1';

        try {
            $this->validate([
                'nomorkartu' => 'required',
                'asalRujukan' => 'required',
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Nomor kartu dan asal rujukan wajib diisi.';
            $this->notify('error', 'Validasi Gagal', $firstError, 'danger');
            throw $e;
        }

        $api = new VclaimController;
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
        ]);
        if ($this->asalRujukan == 1) {
            $res = $api->rujukan_peserta($request);
        } else {
            $res = $api->rujukan_rs_peserta($request);
        }
        if (($res->metadata->code ?? null) == 200) {
            $this->rujukans = [];
            foreach ($res->response->rujukan ?? [] as $key => $value) {
                $this->rujukans[] = [
                    'no' => $key + 1,
                    'noKunjungan' => $value->noKunjungan ?? '-',
                    'tglKunjungan' => $value->tglKunjungan ?? '-',
                    'perujuk' => $value->provPerujuk->nama ?? '-',
                    'namaPoli' => $value->poliRujukan->nama ?? '-',
                    'diagnosa' => ($value->diagnosa->kode ?? '-').' - '.($value->diagnosa->nama ?? '-'),
                    'jenisPelayanan' => $value->pelayanan->nama ?? '-',
                ];
            }
            $this->searchingRujukan = true;
            $this->notify('success', 'Rujukan Ditemukan', $res->metadata->message ?? 'Data rujukan ditemukan.');
        } else {
            $this->rujukans = [];
            $this->searchingRujukan = true;
            $this->notify('warning', 'Rujukan Tidak Ditemukan', $res->metadata->message ?? 'Data rujukan tidak ditemukan.', 'danger');
        }
    }

    public function tutupPencarianRujukan(): void
    {
        $this->searchingRujukan = false;
    }

    public function pilihRujukan($item): void
    {
        $this->noRujukan = is_array($item) ? ($item['noKunjungan'] ?? null) : ($item->noKunjungan ?? null);
        $this->searchingRujukan = false;
    }

    public function cariSuratKontrol()
    {
        if ($this->tgl_masuk) {
            $this->tanggalperiksa = Carbon::parse($this->tgl_masuk)->format('Y-m-d');
        }

        try {
            $this->validate([
                'nomorkartu' => 'required',
                'tgl_masuk' => 'required|date',
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Nomor kartu dan tanggal masuk wajib diisi.';
            $this->notify('error', 'Validasi Gagal', $firstError, 'danger');
            throw $e;
        }

        $api = new VclaimController;
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'formatfilter' => 2,
            'bulan' => Carbon::parse($this->tanggalperiksa)->format('m'),
            'tahun' => Carbon::parse($this->tanggalperiksa)->format('Y'),
        ]);
        $res = $api->suratkontrol_peserta($request);
        if (($res->metadata->code ?? null) == 200) {
            $this->suratkontrols = [];
            foreach ($res->response->list ?? [] as $key => $value) {
                $this->suratkontrols[] = [
                    'no' => $key + 1,
                    'noSuratKontrol' => $value->noSuratKontrol ?? '-',
                    'namaJnsKontrol' => $value->namaJnsKontrol ?? '-',
                    'tglRencanaKontrol' => $value->tglRencanaKontrol ?? '-',
                    'namaPoliTujuan' => $value->namaPoliTujuan ?? '-',
                    'namaDokter' => $value->namaDokter ?? '-',
                    'noSepAsalKontrol' => $value->noSepAsalKontrol ?? '-',
                    'terbitSEP' => $value->terbitSEP ?? '-',
                ];
            }
            $this->searchingSuratKontrol = true;
            $this->notify('success', 'Surat Kontrol Ditemukan', $res->metadata->message ?? 'Data surat kontrol ditemukan.');
        } else {
            $this->suratkontrols = [];
            $this->searchingSuratKontrol = true;
            $this->notify('warning', 'Surat Kontrol Tidak Ditemukan', $res->metadata->message ?? 'Data surat kontrol tidak ditemukan.', 'danger');
        }
    }

    public function tutupPencarianSuratKontrol(): void
    {
        $this->searchingSuratKontrol = false;
    }

    public function pilihSuratKontrol($item): void
    {
        $this->noSurat = is_array($item) ? ($item['noSuratKontrol'] ?? null) : ($item->noSuratKontrol ?? null);
        $this->searchingSuratKontrol = false;
    }

    public function cariNomorKartu()
    {
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'tanggal' => now()->format('Y-m-d'),
        ]);
        $pasien = Pasien::where('nomorkartu', $this->nomorkartu)->first();
        if ($pasien) {
            $this->norm = $pasien->norm;
            $this->nohp = $pasien->nohp;
        }
        $api = new VclaimController;
        $res = $api->peserta_nomorkartu($request);
        if (($res->metadata->code ?? null) == 200 && isset($res->response->peserta)) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik;
            $this->tgl_lahir = $peserta->tglLahir;
            $this->fktp = $peserta->provUmum->nmProvider ?? null;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan ?? null;
            $this->hakkelas = $peserta->hakKelas->kode ?? null;
            $this->gender = $peserta->sex;
            $this->pesertaBpjs = $peserta;
            $this->modalPesertaBpjs = true;
            $this->notify('success', 'Peserta Ditemukan', $res->metadata->message ?? 'Data peserta BPJS ditemukan.');
        } else {
            $this->pesertaBpjs = null;
            $this->modalPesertaBpjs = false;
            $this->notify('warning', 'Peserta Tidak Ditemukan', $res->metadata->message ?? 'Peserta tidak ditemukan.', 'danger');
        }
    }

    public function cariNIK()
    {
        $request = new Request([
            'nik' => $this->nik,
            'tanggal' => now()->format('Y-m-d'),
        ]);
        $pasien = Pasien::where('nik', $this->nik)->first();
        if ($pasien) {
            $this->norm = $pasien->norm;
            $this->nohp = $pasien->nohp;
        }
        $api = new VclaimController;
        $res = $api->peserta_nik($request);
        if (($res->metadata->code ?? null) == 200 && isset($res->response->peserta)) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik;
            $this->tgl_lahir = $peserta->tglLahir;
            $this->fktp = $peserta->provUmum->nmProvider ?? null;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan ?? null;
            $this->hakkelas = $peserta->hakKelas->kode ?? null;
            $this->gender = $peserta->sex;
            $this->pesertaBpjs = $peserta;
            $this->modalPesertaBpjs = true;
            $this->notify('success', 'Peserta Ditemukan', $res->metadata->message ?? 'Data peserta BPJS ditemukan.');
        } else {
            $this->pesertaBpjs = null;
            $this->modalPesertaBpjs = false;
            $this->notify('warning', 'Peserta Tidak Ditemukan', $res->metadata->message ?? 'Peserta tidak ditemukan.', 'danger');
        }
    }

    public function tutupModalPesertaBpjs(): void
    {
        $this->modalPesertaBpjs = false;
    }

    #[On('pilihPasien')]
    public function onPilihPasien($norm)
    {
        $this->norm = $norm;
        $this->cariNoRM();
    }

    public function cariNoRM()
    {
        $pasien = Pasien::where('norm', $this->norm)->first();
        if ($pasien) {
            $this->nomorkartu = $pasien->nomorkartu;
            $this->nik = $pasien->nik;
            $this->norm = $pasien->norm;
            $this->nama = $pasien->nama;
            $this->nohp = $pasien->nohp;
            $this->hakkelas = $pasien->hakkelas;
            $this->tgl_lahir = $pasien->tgl_lahir?->format('Y-m-d');
            $this->gender = $pasien->gender;
            $this->jenispeserta = $pasien->jenispeserta;
            $this->rujukans = [];
            $this->suratkontrols = [];
            $this->searchingRujukan = false;
            $this->searchingSuratKontrol = false;
            $this->pesertaBpjs = null;
            $this->modalPesertaBpjs = false;
            $this->notify('success', 'Pasien Ditemukan', 'Data pasien '.$pasien->nama.' ditemukan.');
        } else {
            $this->notify('error', 'Pasien Tidak Ditemukan', 'Pasien dengan No RM '.$this->norm.' tidak ditemukan.', 'danger');
        }
    }

    public function formAntrian()
    {
        $this->dispatch('formAntrian');
    }

    public function mount($antrian = null, $pasien = null)
    {
        $this->polikliniks = Unit::whereIn('jenis', ['Pelayanan Rawat Jalan', 'Rawat Jalan'])->pluck('nama', 'kode');
        $this->dokters = Dokter::pluck('nama', 'kode');
        $this->jaminans = Jaminan::pluck('nama', 'kode');

        if ($antrian) {
            $antrian->loadMissing(['kunjungan', 'pasien']);
            $this->antrian = $antrian;
            $this->antrianId = $antrian->id;
            $this->kodebooking = $antrian->kodebooking;
            $this->nomorkartu = $antrian->kunjungan?->nomorkartu ?? $antrian->nomorkartu;
            $this->nik = $antrian->kunjungan?->nik ?? $antrian->nik;
            $this->norm = $antrian->kunjungan?->norm ?? $antrian->norm;
            $this->bridgingantrian = $antrian->bridgingantrian ? true : false;
            $this->nama = $antrian->kunjungan?->nama ?? $antrian->nama;
            $this->nohp = $antrian->nohp ?? $antrian->pasien?->nohp;
            $rawTglLahir = $antrian->kunjungan?->tgl_lahir ?? $antrian->pasien?->tgl_lahir;
            $this->tgl_lahir = $rawTglLahir ? Carbon::parse($rawTglLahir)->format('Y-m-d') : null;
            $this->gender = $antrian->kunjungan?->gender ?? $antrian->pasien?->gender;
            $this->hakkelas = $antrian->kunjungan?->kelas ?? $antrian->pasien?->hakkelas;
            $this->jenispeserta = $antrian->kunjungan?->penjamin ?? $antrian->pasien?->jenispeserta;
            $this->tanggalperiksa = $antrian->tanggalperiksa;
            $kunjunganUnit = $antrian->kunjungan?->unit;
            if ($kunjunganUnit && $this->polikliniks->has($kunjunganUnit)) {
                $this->kodepoli = $kunjunganUnit;
            } else {
                $this->kodepoli = $antrian->kodesubspesialis ?: ($antrian->kodepoli ?: $kunjunganUnit);
            }
            $this->kodedokter = $antrian->kunjungan?->dokter ?? $antrian->kodedokter;
            $this->jampraktek = $antrian->jampraktek;
            $this->jenispasien = $antrian->jenispasien;
            $this->pasienbaru = $antrian->pasienbaru ? true : false;

            // Field Kunjungan
            $this->kode = $antrian->kunjungan?->kode;
            $this->counter = $antrian->kunjungan?->counter;
            $this->tgl_masuk = $antrian->kunjungan?->tgl_masuk
                ? Carbon::parse($antrian->kunjungan->tgl_masuk)->format('Y-m-d\TH:i')
                : ($antrian->tanggalperiksa
                    ? Carbon::parse($antrian->tanggalperiksa)->format('Y-m-d').'T'.now()->format('H:i')
                    : now()->format('Y-m-d\TH:i'));
            $this->tanggalperiksa = Carbon::parse($this->tgl_masuk)->format('Y-m-d');
            $defaultJaminan = $antrian->jenispasien == 'JKN' ? '00003' : '00001';
            $this->jaminan = $antrian->kunjungan?->jaminan ?? $defaultJaminan;
            $this->caramasuk = $antrian->kunjungan?->cara_masuk;
            $this->diagnosa = $antrian->kunjungan?->diagnosa_awal;
            $this->sep = $antrian->kunjungan?->sep ?? $antrian->sep;
            $this->frista = (bool) ($antrian->kunjungan?->frista ?? false);
            $this->fingerprint = (bool) ($antrian->kunjungan?->fingerprint ?? false);
            $this->kessan = (bool) ($antrian->kunjungan?->kessan ?? false);
            $this->jeniskunjungan = $antrian->kunjungan?->jeniskunjungan ?? $antrian->jeniskunjungan;
            $this->nomorreferensi = $antrian->kunjungan?->nomorreferensi ?? $antrian->nomorreferensi;

            if ($antrian->jeniskunjungan == 3) {
                $this->sumberReferensi = 'surat_kontrol';
                $this->noSurat = $antrian->nomorsuratkontrol;
            } else {
                $this->sumberReferensi = 'rujukan';
                $this->noRujukan = $antrian->nomorrujukan;
                switch ($antrian->jeniskunjungan) {
                    case 1:
                        $this->asalRujukan = 1;
                        break;
                    case 4:
                        $this->asalRujukan = 2;
                        break;
                    default:
                        break;
                }
            }

            if ($this->tanggalperiksa && $this->kodepoli && $this->kodedokter) {
                $hari = Carbon::parse($this->tanggalperiksa)->dayOfWeek;
                $this->jadwals = $this->getJadwalDoktersByHari($hari);
                $this->evaluasiJadwalDanKuota();
            }
        } else {
            $this->tgl_masuk = now()->format('Y-m-d\TH:i');
            $this->tanggalperiksa = now()->format('Y-m-d');
            $this->jaminan = '00001';
            $this->bridgingantrian = true;
        }

        if ($pasien) {
            $this->norm = $pasien->norm;
            $this->nama = $pasien->nama;
            $this->nik = $pasien->nik ?: $this->nik;
            $this->nomorkartu = $pasien->nomorkartu ?: $this->nomorkartu;
            $this->nohp = $pasien->nohp ?: $this->nohp;
            $this->hakkelas = $pasien->hakkelas ?: $this->hakkelas;
            $this->tgl_lahir = $pasien->tgl_lahir?->format('Y-m-d') ?: $this->tgl_lahir;
            $this->gender = $pasien->gender ?: $this->gender;
            $this->jenispeserta = $pasien->jenispeserta ?: $this->jenispeserta;
        }
    }

    public function render()
    {
        return view('livewire.pendaftaran.modal-antrian-rajal');
    }
}
