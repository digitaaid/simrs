<?php

namespace App\Livewire\Pasien;

use App\Http\Controllers\VclaimController;
use App\Models\Antrian;
use App\Models\JadwalDokter;
use App\Models\SuratKontrol;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class SuratKontrolPasien extends Component
{
    public ?int $kunjungan_id = null;

    public ?int $antrian_id = null;

    public $kode_kunjungan;

    public $tanggal;

    public $formatfilter = 2;

    public $suratkontrols = [];

    public $alasan;

    public $keterangan;

    public $namapx;

    public $normPx;

    public $kelaminPx;

    public $tglLahirPx;

    public $noSepKunjungan;

    public ?string $defaultAlasanTidakKontrol = null;

    public ?string $defaultKeteranganTidakKontrol = null;

    public $formSuratKontrol = false;

    public $formTidakKontrol = false;

    public string $jenisKontrolForm = 'surkon';

    public ?string $confirmHapusSurkonNo = null;

    public $noSuratKontrol;

    public $tglRencanaKontrol;

    public $poliTujuan;

    public $kodeDokter;

    public $noSEP;

    public $nomorkartu;

    public $nohp;

    public $seps = [];

    public $sepResults = [];

    public $polis = [];

    public $dokters = [];

    public bool $searchingSep = false;

    public bool $initialLoaded = false;

    public $kategoriprb = false;

    public $kdStatusPRB;

    public $HBA1C;

    public $GDP;

    public $GD2JPP;

    public $eGFR;

    public $TD_Sistolik;

    public $TD_Diastolik;

    public $LDL;

    public $Rata_TD_Sistolik;

    public $Rata_TD_Diastolik;

    public $JantungKoroner;

    public $Stroke;

    public $VaskularPerifer;

    public $Aritmia;

    public $AtrialFibrilasi;

    public $NadiIstirahat;

    public $SesakNapas3Bulan;

    public $NyeriDada3Bulan;

    public $SesakNapasAktivitas;

    public $NyeriDadaAktivitas;

    public $Terkontrol;

    public $Gejala2xMinggu;

    public $BangunMalam;

    public $KeterbatasanFisik;

    public $FungsiParu;

    public $SkorMMRC;

    public $Eksaserbasi1Tahun;

    public $MampuAktivitas;

    public $Epileptik6Bulan;

    public $EfekSampingOAB;

    public $HamilMenyusui;

    public $Remisi;

    public $TerapiRumatan;

    public $Usia;

    public $AsamUrat;

    public $RemisiSLE;

    public $Hamil;

    public function render()
    {
        $alasanOptions = SuratKontrol::ALASAN_TIDAK_KONTROL_OPTIONS;

        return view('livewire.pasien.surat-kontrol-pasien', compact('alasanOptions'));
    }

    public function simpantidakkontrol()
    {
        try {
            $this->validate([
                'nomorkartu' => 'required',
                'alasan' => 'required',
                'kunjungan_id' => 'required',
                'keterangan' => $this->alasan === 'Lainnya' ? 'required|string' : 'nullable|string',
            ], [
                'alasan.required' => 'Alasan tidak kontrol wajib dipilih.',
                'keterangan.required' => 'Keterangan wajib diisi jika memilih Lainnya.',
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->validator->errors()->all())->first() ?? 'Periksa kembali input Tidak Kontrol.';
            $this->notify($firstError, 'danger');
            throw $e;
        }

        $alasanFinal = $this->alasan === 'Lainnya' && trim((string) $this->keterangan) !== ''
            ? trim((string) $this->keterangan)
            : $this->alasan;

        SuratKontrol::updateOrCreate(
            [
                'kunjungan_id' => $this->kunjungan_id,
                'status' => SuratKontrol::STATUS_TIDAK_KONTROL,
            ],
            [
                'antrian_id' => $this->antrian_id,
                'noSuratKontrol' => null,
                'nomorkartu' => $this->nomorkartu,
                'norm' => $this->normPx,
                'nama' => $this->namapx,
                'nohp' => $this->nohp,
                'kelamin' => $this->kelaminPx,
                'tglLahir' => $this->tglLahirPx,
                'alasan_tidak_kontrol' => $alasanFinal,
                'catatan' => trim((string) $this->keterangan) !== '' ? trim((string) $this->keterangan) : null,
                'tglTerbitKontrol' => now()->format('Y-m-d'),
                'kodebooking' => $this->kode_kunjungan,
                'user' => Auth::user()?->name ?? 'System',
                'user_id' => Auth::id(),
            ]
        );

        activity('surat_kontrol_tidak_kontrol')->log('Menyimpan status Tidak Kontrol pada modul berkas kunjungan.');
        $this->defaultAlasanTidakKontrol = $this->alasan;
        $this->defaultKeteranganTidakKontrol = $this->keterangan;
        $this->formTidakKontrol = false;
        $this->formSuratKontrol = false;
        $this->dispatch('refreshSurkon')->to(BerkasBpjsKunjungan::class);
        $this->dispatch('openSurkon')->to(BerkasBpjsKunjungan::class);

        return $this->notify('Data sudah disimpan dengan alasan '.$alasanFinal, 'success');
    }

    public function tidakKontrol()
    {
        $this->formTidakKontrol = ! $this->formTidakKontrol;
        if ($this->defaultAlasanTidakKontrol) {
            $this->alasan = $this->defaultAlasanTidakKontrol;
            $this->keterangan = $this->defaultKeteranganTidakKontrol;
        }
    }

    public function updatedKategoriprb($value)
    {
        $this->reset([
            'kdStatusPRB',
            'HBA1C',
            'GDP',
            'GD2JPP',
            'eGFR',
            'TD_Sistolik',
            'TD_Diastolik',
            'LDL',
            'Rata_TD_Sistolik',
            'Rata_TD_Diastolik',
            'JantungKoroner',
            'Stroke',
            'VaskularPerifer',
            'Aritmia',
            'AtrialFibrilasi',
            'NadiIstirahat',
            'SesakNapas3Bulan',
            'NyeriDada3Bulan',
            'SesakNapasAktivitas',
            'NyeriDadaAktivitas',
            'Terkontrol',
            'Gejala2xMinggu',
            'BangunMalam',
            'KeterbatasanFisik',
            'FungsiParu',
            'SkorMMRC',
            'Eksaserbasi1Tahun',
            'MampuAktivitas',
            'Epileptik6Bulan',
            'EfekSampingOAB',
            'HamilMenyusui',
            'Remisi',
            'TerapiRumatan',
            'Usia',
            'AsamUrat',
            'RemisiSLE',
            'Hamil',
        ]);
    }

    public function updatedKdStatusPRB($value)
    {
        $this->reset([
            'HBA1C',
            'GDP',
            'GD2JPP',
            'eGFR',
            'TD_Sistolik',
            'TD_Diastolik',
            'LDL',
            'Rata_TD_Sistolik',
            'Rata_TD_Diastolik',
            'JantungKoroner',
            'Stroke',
            'VaskularPerifer',
            'Aritmia',
            'AtrialFibrilasi',
            'NadiIstirahat',
            'SesakNapas3Bulan',
            'NyeriDada3Bulan',
            'SesakNapasAktivitas',
            'NyeriDadaAktivitas',
            'Terkontrol',
            'Gejala2xMinggu',
            'BangunMalam',
            'KeterbatasanFisik',
            'FungsiParu',
            'SkorMMRC',
            'Eksaserbasi1Tahun',
            'MampuAktivitas',
            'Epileptik6Bulan',
            'EfekSampingOAB',
            'HamilMenyusui',
            'Remisi',
            'TerapiRumatan',
            'Usia',
            'AsamUrat',
            'RemisiSLE',
            'Hamil',
        ]);
    }

    protected function buildFormPrbPayload(): ?array
    {
        if (! $this->kategoriprb || empty($this->kdStatusPRB)) {
            return null;
        }

        return [
            'kdStatusPRB' => $this->kdStatusPRB ?? null,
            'data' => [
                'HBA1C' => $this->HBA1C ?? null,
                'GDP' => $this->GDP ?? null,
                'GD2JPP' => $this->GD2JPP ?? null,
                'eGFR' => $this->eGFR ?? null,
                'TD_Sistolik' => $this->TD_Sistolik ?? null,
                'TD_Diastolik' => $this->TD_Diastolik ?? null,
                'LDL' => $this->LDL ?? null,
                'Rata_TD_Sistolik' => $this->Rata_TD_Sistolik ?? null,
                'Rata_TD_Diastolik' => $this->Rata_TD_Diastolik ?? null,
                'JantungKoroner' => $this->JantungKoroner ? 1 : 0,
                'Stroke' => $this->Stroke ? 1 : 0,
                'VaskularPerifer' => $this->VaskularPerifer ? 1 : 0,
                'Aritmia' => $this->Aritmia ? 1 : 0,
                'AtrialFibrilasi' => $this->AtrialFibrilasi ? 1 : 0,
                'NadiIstirahat' => $this->NadiIstirahat ?? null,
                'SesakNapas3Bulan' => $this->SesakNapas3Bulan ? 1 : 0,
                'NyeriDada3Bulan' => $this->NyeriDada3Bulan ? 1 : 0,
                'SesakNapasAktivitas' => $this->SesakNapasAktivitas ? 1 : 0,
                'NyeriDadaAktivitas' => $this->NyeriDadaAktivitas ? 1 : 0,
                'Terkontrol' => $this->Terkontrol ? 1 : 0,
                'Gejala2xMinggu' => $this->Gejala2xMinggu ? 1 : 0,
                'BangunMalam' => $this->BangunMalam ? 1 : 0,
                'KeterbatasanFisik' => $this->KeterbatasanFisik ? 1 : 0,
                'FungsiParu' => $this->FungsiParu ?? null,
                'SkorMMRC' => $this->SkorMMRC ?? null,
                'Eksaserbasi1Tahun' => $this->Eksaserbasi1Tahun ? 1 : 0,
                'MampuAktivitas' => $this->MampuAktivitas ? 1 : 0,
                'Epileptik6Bulan' => $this->Epileptik6Bulan ? 1 : 0,
                'EfekSampingOAB' => $this->EfekSampingOAB ? 1 : 0,
                'HamilMenyusui' => $this->HamilMenyusui ? 1 : 0,
                'Remisi' => $this->Remisi ?? null,
                'TerapiRumatan' => $this->TerapiRumatan ? 1 : 0,
                'Usia' => $this->Usia ?? null,
                'AsamUrat' => $this->AsamUrat ?? null,
                'RemisiSLE' => $this->RemisiSLE ?? null,
                'Hamil' => $this->Hamil ? 1 : 0,
            ],
        ];
    }

    protected function notify(string $message, string $type = 'success')
    {
        $swalIcon = match ($type) {
            'danger', 'error' => 'error',
            'warning' => 'warning',
            'info' => 'info',
            default => 'success',
        };
        $this->dispatch('surkon-toast', message: $message, type: $swalIcon);

        return flash($message, $type);
    }

    public function simpan()
    {
        $isSpri = $this->jenisKontrolForm === 'spri';

        try {
            $rules = [
                'nomorkartu' => 'required',
                'tglRencanaKontrol' => 'required|date|date_format:Y-m-d',
                'poliTujuan' => 'required|string',
                'kodeDokter' => 'required|string',
            ];
            if (! $isSpri) {
                $rules['noSEP'] = 'required|string';
            }

            $this->validate($rules, [
                'nomorkartu.required' => 'Nomor kartu BPJS wajib diisi.',
                'tglRencanaKontrol.required' => $isSpri ? 'Tanggal rencana SPRI wajib diisi.' : 'Tanggal rencana kontrol wajib diisi.',
                'tglRencanaKontrol.date' => 'Format tanggal rencana tidak valid.',
                'tglRencanaKontrol.date_format' => 'Format tanggal rencana harus YYYY-MM-DD.',
                'noSEP.required' => 'Nomor SEP asal wajib diisi.',
                'poliTujuan.required' => 'Poli tujuan wajib dipilih.',
                'kodeDokter.required' => 'Dokter wajib dipilih.',
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->validator->errors()->all())->first() ?? 'Periksa kembali input form.';
            $this->notify($firstError, 'danger');
            throw $e;
        }

        $noSep = trim((string) $this->noSEP);
        $poliTujuan = trim((string) $this->poliTujuan);
        $kodeDokter = trim((string) explode('|', (string) $this->kodeDokter)[0]);
        $userName = Auth::user()->name ?? 'system';
        $isUpdate = ! empty($this->noSuratKontrol);
        $formPRB = ! $isSpri ? $this->buildFormPrbPayload() : null;

        try {
            $api = new VclaimController;

            if ($isSpri) {
                if ($this->noSuratKontrol) {
                    $request = new Request([
                        'noSPRI' => $this->noSuratKontrol,
                        'tglRencanaKontrol' => $this->tglRencanaKontrol,
                        'poliKontrol' => $poliTujuan,
                        'kodeDokter' => $kodeDokter,
                        'user' => $userName,
                    ]);
                    $res = $api->spri_update($request);
                } else {
                    $request = new Request([
                        'noKartu' => $this->nomorkartu,
                        'tglRencanaKontrol' => $this->tglRencanaKontrol,
                        'poliKontrol' => $poliTujuan,
                        'kodeDokter' => $kodeDokter,
                        'user' => $userName,
                    ]);
                    $res = $api->spri_insert($request);
                }
            } else {
                if ($this->noSuratKontrol) {
                    $request = new Request([
                        'noSuratKontrol' => $this->noSuratKontrol,
                        'tglRencanaKontrol' => $this->tglRencanaKontrol,
                        'noSEP' => $noSep,
                        'poliKontrol' => $poliTujuan,
                        'kodeDokter' => $kodeDokter,
                        'user' => $userName,
                        'formPRB' => $formPRB,
                    ]);
                    $res = $api->suratkontrol_update($request);
                } else {
                    $request = new Request([
                        'tglRencanaKontrol' => $this->tglRencanaKontrol,
                        'noSEP' => $noSep,
                        'poliKontrol' => $poliTujuan,
                        'kodeDokter' => $kodeDokter,
                        'user' => $userName,
                        'formPRB' => $formPRB,
                    ]);
                    $res = $api->suratkontrol_insert($request);
                }
            }
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim surat kontrol/SPRI ke VClaim BPJS', ['error' => $e->getMessage()]);

            return $this->notify('Gagal menghubungi server BPJS VClaim: '.$e->getMessage(), 'danger');
        }

        $code = $res->metadata->code ?? null;
        $message = $res->metadata->message ?? ($isSpri ? 'Gagal menyimpan SPRI ke BPJS.' : 'Gagal menyimpan surat kontrol ke BPJS.');
        $suratkontrol = $res->response ?? null;
        $noSuratKontrol = is_object($suratkontrol)
            ? ($suratkontrol->noSPRI ?? $suratkontrol->noSuratKontrol ?? $this->noSuratKontrol)
            : (is_array($suratkontrol) ? ($suratkontrol['noSPRI'] ?? $suratkontrol['noSuratKontrol'] ?? $this->noSuratKontrol) : null);

        if ($code != 200 || empty($noSuratKontrol)) {
            return $this->notify($message ?: 'BPJS VClaim tidak mengembalikan nomor surat.', 'danger');
        }

        try {
            if ($this->kunjungan_id) {
                SuratKontrol::where('kunjungan_id', $this->kunjungan_id)
                    ->where('status', SuratKontrol::STATUS_TIDAK_KONTROL)
                    ->delete();
            }

            $poli = Unit::where('kodejkn', $poliTujuan)->first();
            $dokterTerpilih = collect($this->dokters)->firstWhere('kodeDokter', $kodeDokter);
            $attributes = [
                'kunjungan_id' => $this->kunjungan_id,
                'antrian_id' => $this->antrian_id,
                'status' => SuratKontrol::STATUS_DIBUAT,
                'alasan_tidak_kontrol' => null,
                'noSuratKontrol' => $noSuratKontrol,
                'tglRencanaKontrol' => $suratkontrol->tglRencanaKontrol ?? $this->tglRencanaKontrol,
                'namaDokter' => $suratkontrol->namaDokter ?? ($dokterTerpilih['namaDokter'] ?? null),
                'nomorkartu' => $suratkontrol->noKartu ?? $this->nomorkartu,
                'norm' => $this->normPx,
                'nama' => $suratkontrol->nama ?? $this->namapx,
                'nohp' => $this->nohp,
                'kelamin' => $suratkontrol->kelamin ?? $this->kelaminPx,
                'tglLahir' => $suratkontrol->tglLahir ?? $this->tglLahirPx,
                'noSepAsalKontrol' => $isSpri ? null : $noSep,
                'poliKontrol' => $poliTujuan,
                'namaPoliTujuan' => $poli->nama ?? $poliTujuan,
                'kodeDokter' => $kodeDokter,
                'tglTerbitKontrol' => now()->format('Y-m-d'),
                'kodebooking' => $this->kode_kunjungan,
                'user' => $userName,
                'user_id' => Auth::id(),
            ];

            SuratKontrol::updateOrCreate(
                ['noSuratKontrol' => $noSuratKontrol],
                $attributes
            );

            $logAction = $isSpri
                ? ($isUpdate ? 'spri_update' : 'spri_insert')
                : ($isUpdate ? 'surat_kontrol_update' : 'surat_kontrol_insert');
            activity($logAction)->log(($isUpdate ? 'Memperbarui ' : 'Membuat ').($isSpri ? 'SPRI' : 'Surat Kontrol').' pada modul berkas kunjungan.');
        } catch (\Throwable $e) {
            Log::error('Surat kontrol berhasil di BPJS tetapi gagal disimpan ke database lokal', [
                'noSuratKontrol' => $noSuratKontrol,
                'error' => $e->getMessage(),
            ]);

            return $this->notify(
                "Surat kontrol {$noSuratKontrol} berhasil dibuat di BPJS, tetapi gagal disimpan ke database lokal: {$e->getMessage()}",
                'danger'
            );
        }

        $this->noSuratKontrol = $noSuratKontrol;
        $this->formSuratKontrol = false;
        $this->formatfilter = 2;
        $this->tanggal = Carbon::parse($this->tglRencanaKontrol)->format('Y-m');
        $this->cari();
        $this->dispatch('refreshSurkon')->to(BerkasBpjsKunjungan::class);

        return $this->notify($message ?: "Surat kontrol {$noSuratKontrol} berhasil disimpan.", 'success');
    }

    public function konfirmasiHapusSurkon(string $noSuratKontrol): void
    {
        $this->confirmHapusSurkonNo = $noSuratKontrol;
    }

    public function batalHapusSurkon(): void
    {
        $this->confirmHapusSurkonNo = null;
    }

    public function hapusConfirmedSurkon(): void
    {
        if (! $this->confirmHapusSurkonNo) {
            return;
        }

        $noSuratKontrol = $this->confirmHapusSurkonNo;
        $this->confirmHapusSurkonNo = null;
        $this->hapus($noSuratKontrol);
    }

    public function hapus($noSuratKontrol)
    {
        try {
            $api = new VclaimController;
            $request = new Request([
                'noSuratKontrol' => $noSuratKontrol,
                'user' => auth()->user()->name ?? 'system',
            ]);
            $res = $api->suratkontrol_delete($request);
            if (($res->metadata->code ?? null) == 200) {
                SuratKontrol::where('noSuratKontrol', $noSuratKontrol)->delete();
                activity('surat_kontrol_delete')->log('Menghapus Surat Kontrol/SPRI pada modul berkas kunjungan.');
                $this->cari();
                $this->dispatch('refreshSurkon')->to(BerkasBpjsKunjungan::class);

                return $this->notify($res->metadata->message ?? 'Surat kontrol berhasil dihapus.', 'success');
            }

            return $this->notify($res->metadata->message ?? 'Gagal menghapus surat kontrol.', 'danger');
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus surat kontrol', ['error' => $e->getMessage()]);

            return $this->notify('Terjadi kesalahan saat menghapus surat kontrol: '.$e->getMessage(), 'danger');
        }
    }

    public function lihat($noSuratKontrol)
    {
        $this->formSuratKontrol = true;
        $this->searchingSep = false;
        $this->dokters = [];

        try {
            $api = new VclaimController;
            $request = new Request([
                'noSuratKontrol' => $noSuratKontrol,
            ]);
            $res = $api->suratkontrol_nomor($request);
            if (($res->metadata->code ?? null) == 200 && ! empty($res->response)) {
                $data = $res->response;
                $isSpri = (string) ($data->jnsKontrol ?? '') === '1'
                    || stripos((string) ($data->namaJnsKontrol ?? ''), 'SPRI') !== false;
                $this->jenisKontrolForm = $isSpri ? 'spri' : 'surkon';
                $this->noSuratKontrol = $data->noSuratKontrol ?? null;
                $this->tglRencanaKontrol = $data->tglRencanaKontrol ?? null;
                $this->noSEP = $isSpri ? null : ($data->noSepAsalKontrol ?? $data->sep?->noSep ?? $this->noSepKunjungan);
                $this->poliTujuan = $data->poliTujuan ?? null;
                $this->kodeDokter = $data->kodeDokter ?? null;
                if ($isSpri) {
                    $this->kategoriprb = false;
                }
                $this->cariPoli();
                if ($this->poliTujuan && $this->tglRencanaKontrol) {
                    $this->cariDokter(false);
                }
                if ($this->kodeDokter && ! collect($this->dokters)->contains('kodeDokter', (string) $this->kodeDokter)) {
                    $this->dokters[] = [
                        'no' => count($this->dokters) + 1,
                        'kodeDokter' => (string) $this->kodeDokter,
                        'namaDokter' => $data->namaDokter ?? (string) $this->kodeDokter,
                        'jadwalPraktek' => '',
                    ];
                }
            } else {
                return $this->notify($res->metadata->message ?? 'Gagal memuat detail surat kontrol.', 'danger');
            }
        } catch (\Throwable $e) {
            Log::error('Gagal memuat detail surat kontrol', ['error' => $e->getMessage()]);

            return $this->notify('Gagal memuat detail surat kontrol: '.$e->getMessage(), 'danger');
        }
    }

    public function updatedTglRencanaKontrol(): void
    {
        $this->kodeDokter = null;
        if ($this->poliTujuan && $this->tglRencanaKontrol) {
            $this->cariDokter();
        } else {
            $this->dokters = [];
        }
    }

    public function updatedPoliTujuan(): void
    {
        $this->kodeDokter = null;
        if ($this->poliTujuan && $this->tglRencanaKontrol) {
            $this->cariDokter();
        } else {
            $this->dokters = [];
        }
    }

    public function cariDokter(bool $dispatchEvent = true)
    {
        $this->validate([
            'poliTujuan' => 'required',
            'tglRencanaKontrol' => 'required|date',
        ]);
        $jadwals = JadwalDokter::where('kodesubspesialis', $this->poliTujuan)
            ->where('hari', Carbon::parse($this->tglRencanaKontrol)->dayOfWeek)
            ->get();
        $grouped = [];
        foreach ($jadwals as $value) {
            $kode = (string) $value->kodedokter;
            if (! isset($grouped[$kode])) {
                $grouped[$kode] = [
                    'no' => count($grouped) + 1,
                    'kodeDokter' => $kode,
                    'namaDokter' => $value->namadokter,
                    'jadwalPraktek' => $value->jampraktek ?? '',
                ];
            } elseif (! empty($value->jampraktek) && ! str_contains($grouped[$kode]['jadwalPraktek'], $value->jampraktek)) {
                $grouped[$kode]['jadwalPraktek'] = trim($grouped[$kode]['jadwalPraktek'].', '.$value->jampraktek, ', ');
            }
        }
        $this->dokters = array_values($grouped);

        if (count($this->dokters) === 0) {
            return $this->notify('Tidak ada jadwal dokter poliklinik di hari itu', 'warning');
        }
    }

    public function cariPoli()
    {
        $units = Unit::where('status', 1)
            ->whereNotNull('kodejkn')
            ->where('kodejkn', '!=', '')
            ->orderBy('nama')
            ->get();
        $this->polis = [];
        foreach ($units as $key => $value) {
            $this->polis[] = [
                'no' => $key + 1,
                'kodePoli' => $value->kodejkn,
                'namaPoli' => $value->nama,
            ];
        }
    }

    public function cariSEP()
    {
        if (! $this->nomorkartu) {
            $this->seps = [];
            $this->sepResults = [];

            return $this->notify('Nomor kartu BPJS tidak ditemukan.', 'danger');
        }
        $api = new VclaimController;
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'tanggalMulai' => now()->subDays(89)->format('Y-m-d'),
            'tanggalAkhir' => now()->format('Y-m-d'),
        ]);
        $res = $api->monitoring_pelayanan_peserta($request);
        if (($res->metadata->code ?? null) == 200) {
            $this->seps = [];
            foreach ($res->response->histori ?? [] as $key => $value) {
                $this->seps[] = [
                    'no' => $key + 1,
                    'noSep' => $value->noSep,
                    'tglSep' => $value->tglSep,
                    'poli' => $value->poli,
                    'poliTujSep' => $value->poliTujSep ?? '-',
                    'ppkPelayanan' => $value->ppkPelayanan,
                ];
            }
            $this->sepResults = $this->seps;
        } else {
            $this->seps = [];
            $this->sepResults = [];

            return $this->notify($res->metadata->message ?? 'Gagal memuat histori SEP.', 'danger');
        }
    }

    public function bukaPencarianSEP(): void
    {
        if (empty($this->seps)) {
            $this->cariSEP();
        }
        $this->sepResults = $this->seps;
        $this->searchingSep = true;
    }

    public function tutupPencarianSEP(): void
    {
        $this->searchingSep = false;
    }

    public function pilihSEP($item): void
    {
        $this->noSEP = is_array($item) ? ($item['noSep'] ?? null) : ($item->noSep ?? null);
        $poliSep = is_array($item)
            ? ($item['poliTujSep'] ?? ($item['poli'] ?? null))
            : ($item->poliTujSep ?? ($item->poli ?? null));
        $poliSep = trim((string) $poliSep);

        if (empty($this->polis)) {
            $this->cariPoli();
        }

        if ($poliSep !== '' && $poliSep !== '-') {
            $matchedPoli = collect($this->polis)->first(function ($poli) use ($poliSep) {
                return strcasecmp((string) ($poli['kodePoli'] ?? ''), $poliSep) === 0
                    || strcasecmp((string) ($poli['namaPoli'] ?? ''), $poliSep) === 0;
            });

            $this->poliTujuan = $matchedPoli['kodePoli'] ?? $poliSep;
            $this->kodeDokter = null;

            if ($this->tglRencanaKontrol) {
                $this->cariDokter();
            } else {
                $this->dokters = [];
                $this->notify('Poli kontrol dipilih otomatis dari SEP. Pilih Tanggal Rencana Kontrol untuk melihat jadwal dokter.', 'info');
            }
        }

        $this->searchingSep = false;
    }

    public function tambah()
    {
        $this->jenisKontrolForm = 'surkon';
        $this->formSuratKontrol = true;
        $this->searchingSep = false;
        $this->noSuratKontrol = null;
        $this->tglRencanaKontrol = null;
        $this->poliTujuan = null;
        $this->kodeDokter = null;
        $this->dokters = [];
        $this->noSEP = $this->noSepKunjungan;
        if (empty($this->polis)) {
            $this->cariPoli();
        }
    }

    public function tambahSpri(): void
    {
        $this->jenisKontrolForm = 'spri';
        $this->formSuratKontrol = true;
        $this->searchingSep = false;
        $this->noSuratKontrol = null;
        $this->tglRencanaKontrol = null;
        $this->poliTujuan = null;
        $this->kodeDokter = null;
        $this->dokters = [];
        $this->noSEP = null;
        $this->kategoriprb = false;
        if (empty($this->polis)) {
            $this->cariPoli();
        }
    }

    public function openSuratKontrol()
    {
        $this->formSuratKontrol = ! $this->formSuratKontrol;
        $this->searchingSep = false;
    }

    public function cari()
    {
        $this->validate([
            'tanggal' => 'required',
            'formatfilter' => 'required',
        ]);
        $api = new VclaimController;
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'tanggal' => $this->tanggal,
            'formatfilter' => $this->formatfilter,
        ]);
        $this->suratkontrols = [];
        try {
            $res = $api->suratkontrol_peserta($request);
            if (($res->metadata->code ?? null) == 200) {
                $this->suratkontrols = (array) ($res->response->list ?? []);
            } else {
                $message = $res->metadata->message ?? 'Data surat kontrol tidak ditemukan.';
                $isNoData = ($res->metadata->code ?? null) == '201' || stripos((string) $message, 'tidak') !== false;
                flash($message, $isNoData ? 'warning' : 'danger');
            }
        } catch (\Throwable $e) {
            flash('Gagal mengambil data surat kontrol: '.$e->getMessage(), 'danger');
        }
    }

    public function tutupForm()
    {
        $this->formSuratKontrol = false;
        $this->dispatch('openSurkon')->to(BerkasBpjsKunjungan::class);
    }

    public function initLoad(): void
    {
        if ($this->initialLoaded) {
            return;
        }

        $this->initialLoaded = true;

        if ($this->nomorkartu) {
            $this->cari();
        }
    }

    public function mount($nomorkartu, $kunjungan = null)
    {
        $this->nomorkartu = $nomorkartu;
        $this->kunjungan_id = $kunjungan?->id;
        $this->antrian_id = $kunjungan?->antrian?->id
            ?? ($kunjungan ? Antrian::where('kunjungan_id', $kunjungan->id)->value('id') : null);
        $this->normPx = $kunjungan?->norm ?? $kunjungan?->pasien?->norm;
        $this->namapx = $kunjungan?->nama ?? $kunjungan?->pasien?->nama;
        $this->nohp = $kunjungan?->pasien?->nohp ?? $kunjungan?->antrian?->nohp;
        $this->kelaminPx = $kunjungan?->gender ?? $kunjungan?->pasien?->gender;
        $rawTglLahir = $kunjungan?->tgl_lahir ?? $kunjungan?->pasien?->tgl_lahir;
        try {
            $this->tglLahirPx = $rawTglLahir ? Carbon::parse($rawTglLahir)->format('Y-m-d') : null;
        } catch (\Throwable) {
            $this->tglLahirPx = is_string($rawTglLahir) ? $rawTglLahir : null;
        }
        $this->kode_kunjungan = $kunjungan?->kode;
        $this->noSepKunjungan = $kunjungan?->sep;

        if ($kunjungan?->suratKontrol && $kunjungan->suratKontrol->isTidakKontrol()) {
            $this->defaultAlasanTidakKontrol = $kunjungan->suratKontrol->alasan_tidak_kontrol;
            $this->defaultKeteranganTidakKontrol = $kunjungan->suratKontrol->catatan;
        }

        $this->tanggal = now()->format('Y-m');
        $this->formatfilter = 2;
    }
}
