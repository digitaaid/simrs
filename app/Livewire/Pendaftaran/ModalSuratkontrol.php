<?php

namespace App\Livewire\Pendaftaran;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\VclaimController;
use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\SuratKontrol;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalSuratkontrol extends Component
{
    public $daftarantrian = true;
    public $antrian, $kunjungan, $tanggal, $formatfilter;
    public $nomorkartu, $noSEP, $tglRencanaKontrol, $poliKontrol, $kodeDokter, $noSuratKontrol, $jampraktek, $nohp;
    public $noSPRI;
    public $seps = [], $polis = [], $dokters = [], $dokterss, $units, $suratkontrols = [];
    public $formSuratKontrol = false, $formSpri = false, $formTidakKontrol = false;
    public $alasanTidakKontrol = '';
    public $keteranganTidakKontrol = '';
    public $kategoriprb = false;
    public $kdStatusPRB, $HBA1C, $GDP, $GD2JPP, $eGFR, $TD_Sistolik, $TD_Diastolik, $LDL, $Rata_TD_Sistolik, $Rata_TD_Diastolik,
        $JantungKoroner, $Stroke, $VaskularPerifer, $Aritmia, $AtrialFibrilasi, $NadiIstirahat,
        $SesakNapas3Bulan, $NyeriDada3Bulan, $SesakNapasAktivitas, $NyeriDadaAktivitas,
        $Terkontrol, $Gejala2xMinggu, $BangunMalam, $KeterbatasanFisik, $FungsiParu, $SkorMMRC,
        $Eksaserbasi1Tahun, $MampuAktivitas, $Epileptik6Bulan, $EfekSampingOAB, $HamilMenyusui,
        $Remisi, $TerapiRumatan, $Usia, $AsamUrat, $RemisiSLE, $Hamil;

    public function render()
    {
        $suratKontrolLokal = $this->kunjungan
            ? SuratKontrol::where('kunjungan_id', $this->kunjungan->id)->latest('id')->first()
            : null;
        $alasanOptions = SuratKontrol::ALASAN_TIDAK_KONTROL_OPTIONS;

        return view('livewire.pendaftaran.modal-suratkontrol', compact('suratKontrolLokal', 'alasanOptions'));
    }
    public function mount(Kunjungan $kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->antrian = $kunjungan->antrian;
        $this->nomorkartu = $kunjungan->nomorkartu;
        $this->nohp = $kunjungan->pasien?->nohp;
        $this->dokterss = Dokter::where('status', 1)->where('kodejkn', '!=', null)->pluck('nama', 'kodejkn');
        $this->units = Unit::where('status', 1)->where('jenis', 'Pelayanan Rawat Jalan')->where('kodejkn', '!=', null)->pluck('nama', 'kodejkn');
    }

    public function updatedKategoriprb($value)
    {
        // Reset all PRB data when checkbox changes (either checked or unchecked)
        $this->reset([
            'kdStatusPRB', 'HBA1C', 'GDP', 'GD2JPP', 'eGFR', 'TD_Sistolik', 'TD_Diastolik', 'LDL',
            'Rata_TD_Sistolik', 'Rata_TD_Diastolik', 'JantungKoroner', 'Stroke', 'VaskularPerifer',
            'Aritmia', 'AtrialFibrilasi', 'NadiIstirahat', 'SesakNapas3Bulan', 'NyeriDada3Bulan',
            'SesakNapasAktivitas', 'NyeriDadaAktivitas', 'Terkontrol', 'Gejala2xMinggu', 'BangunMalam',
            'KeterbatasanFisik', 'FungsiParu', 'SkorMMRC', 'Eksaserbasi1Tahun', 'MampuAktivitas',
            'Epileptik6Bulan', 'EfekSampingOAB', 'HamilMenyusui', 'Remisi', 'TerapiRumatan', 'Usia',
            'AsamUrat', 'RemisiSLE', 'Hamil'
        ]);
    }

    public function updatedKdStatusPRB($value)
    {
        $this->reset([
            'HBA1C', 'GDP', 'GD2JPP', 'eGFR', 'TD_Sistolik', 'TD_Diastolik', 'LDL',
            'Rata_TD_Sistolik', 'Rata_TD_Diastolik', 'JantungKoroner', 'Stroke', 'VaskularPerifer',
            'Aritmia', 'AtrialFibrilasi', 'NadiIstirahat', 'SesakNapas3Bulan', 'NyeriDada3Bulan',
            'SesakNapasAktivitas', 'NyeriDadaAktivitas', 'Terkontrol', 'Gejala2xMinggu', 'BangunMalam',
            'KeterbatasanFisik', 'FungsiParu', 'SkorMMRC', 'Eksaserbasi1Tahun', 'MampuAktivitas',
            'Epileptik6Bulan', 'EfekSampingOAB', 'HamilMenyusui', 'Remisi', 'TerapiRumatan', 'Usia',
            'AsamUrat', 'RemisiSLE', 'Hamil'
        ]);
    }

    public function buatSuratKontrol()
    {
        $this->reset(['noSEP', 'seps', 'tglRencanaKontrol', 'poliKontrol', 'kodeDokter', 'noSuratKontrol']);
        $this->formSuratKontrol = $this->formSuratKontrol ? false : true;
        $this->formSpri = false;
        $this->formTidakKontrol = false;
    }
    public function buatSPRI()
    {
        $this->reset(['noSPRI', 'tglRencanaKontrol', 'poliKontrol', 'kodeDokter']);
        $this->formSpri = $this->formSpri ? false : true;
        $this->formSuratKontrol = false;
        $this->formTidakKontrol = false;
    }
    public function bukaFormTidakKontrol()
    {
        $this->formTidakKontrol = !$this->formTidakKontrol;
        $this->formSuratKontrol = false;
        $this->formSpri = false;

        if ($this->formTidakKontrol && $this->kunjungan) {
            $existing = SuratKontrol::where('kunjungan_id', $this->kunjungan->id)
                ->where('status', SuratKontrol::STATUS_TIDAK_KONTROL)
                ->latest('id')
                ->first();
            if ($existing && $existing->alasan_tidak_kontrol) {
                if (in_array($existing->alasan_tidak_kontrol, SuratKontrol::ALASAN_TIDAK_KONTROL_OPTIONS, true)
                    && $existing->alasan_tidak_kontrol !== 'Lainnya') {
                    $this->alasanTidakKontrol = $existing->alasan_tidak_kontrol;
                    $this->keteranganTidakKontrol = $existing->catatan ?? '';
                } else {
                    $this->alasanTidakKontrol = 'Lainnya';
                    $this->keteranganTidakKontrol = $existing->catatan ?: $existing->alasan_tidak_kontrol;
                }
            } else {
                $this->reset(['alasanTidakKontrol', 'keteranganTidakKontrol']);
            }
        }
    }
    public function simpanTidakKontrol()
    {
        if (!$this->kunjungan) {
            flash('Data kunjungan tidak ditemukan.', 'danger');
            $this->dispatch('swal', title: 'Gagal', text: 'Data kunjungan tidak ditemukan.', icon: 'error');
            return;
        }

        $sudahAdaSuratKontrol = SuratKontrol::where('kunjungan_id', $this->kunjungan->id)
            ->where('status', SuratKontrol::STATUS_DIBUAT)
            ->exists();
        if ($sudahAdaSuratKontrol) {
            $msg = 'Kunjungan ini sudah memiliki Surat Kontrol aktif. Hapus surat kontrol terlebih dahulu jika ingin menandai Tidak Kontrol.';
            flash($msg, 'warning');
            $this->dispatch('swal', title: 'Perhatian', text: $msg, icon: 'warning');
            return;
        }

        try {
            $rules = [
                'alasanTidakKontrol' => 'required|string|max:255',
                'keteranganTidakKontrol' => $this->alasanTidakKontrol === 'Lainnya'
                    ? 'required|string|min:3|max:500'
                    : 'nullable|string|max:500',
            ];
            $this->validate($rules, [
                'alasanTidakKontrol.required' => 'Alasan tidak kontrol wajib dipilih.',
                'keteranganTidakKontrol.required' => 'Keterangan wajib diisi jika memilih alasan Lainnya.',
                'keteranganTidakKontrol.min' => 'Keterangan minimal 3 karakter.',
            ]);
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?? 'Validasi gagal.';
            flash($msg, 'danger');
            $this->dispatch('swal', title: 'Validasi Gagal', text: $msg, icon: 'warning');
            throw $e;
        }

        try {
            $keterangan = trim((string) $this->keteranganTidakKontrol);
            $alasanFinal = $this->alasanTidakKontrol === 'Lainnya'
                ? $keterangan
                : $this->alasanTidakKontrol;

            $antrianId = $this->antrian?->id
                ?? $this->kunjungan->antrian?->id
                ?? Antrian::where('kunjungan_id', $this->kunjungan->id)->value('id');

            SuratKontrol::updateOrCreate(
                [
                    'kunjungan_id' => $this->kunjungan->id,
                    'status' => SuratKontrol::STATUS_TIDAK_KONTROL,
                ],
                [
                    'antrian_id' => $antrianId,
                    'nomorkartu' => $this->nomorkartu ?? $this->kunjungan->nomorkartu,
                    'norm' => $this->kunjungan->norm,
                    'nama' => $this->kunjungan->nama,
                    'nohp' => $this->nohp ?? $this->kunjungan->pasien?->nohp,
                    'kelamin' => $this->kunjungan->gender,
                    'tglLahir' => $this->kunjungan->tgl_lahir,
                    'alasan_tidak_kontrol' => $alasanFinal,
                    'catatan' => $keterangan !== '' ? $keterangan : null,
                    'user' => auth()->user()?->name ?? 'System',
                    'user_id' => auth()->id(),
                    'kodebooking' => $this->kunjungan->kode,
                ]
            );

            $this->formTidakKontrol = false;
            $this->dispatch('refreshPage');
            $msg = 'Status Tidak Kontrol berhasil disimpan.';
            flash($msg, 'success');
            $this->dispatch('swal', title: 'Berhasil', text: $msg, icon: 'success');
        } catch (\Throwable $th) {
            $msg = 'Gagal menyimpan status Tidak Kontrol: ' . $th->getMessage();
            flash($msg, 'danger');
            $this->dispatch('swal', title: 'Gagal', text: $msg, icon: 'error');
        }
    }
    public function hapusStatusTidakKontrol()
    {
        if (!$this->kunjungan) {
            return;
        }

        try {
            SuratKontrol::where('kunjungan_id', $this->kunjungan->id)
                ->where('status', SuratKontrol::STATUS_TIDAK_KONTROL)
                ->delete();

            $this->reset(['alasanTidakKontrol', 'keteranganTidakKontrol']);
            $this->formTidakKontrol = false;
            $this->dispatch('refreshPage');
            $msg = 'Status Tidak Kontrol berhasil dihapus.';
            flash($msg, 'success');
            $this->dispatch('swal', title: 'Berhasil', text: $msg, icon: 'success');
        } catch (\Throwable $th) {
            $msg = 'Gagal menghapus status Tidak Kontrol: ' . $th->getMessage();
            flash($msg, 'danger');
            $this->dispatch('swal', title: 'Gagal', text: $msg, icon: 'error');
        }
    }
    public function hubungkanSuratKontrol(string $noSuratKontrol)
    {
        if (!$this->kunjungan) {
            $msg = 'Data kunjungan tidak ditemukan.';
            flash($msg, 'danger');
            $this->dispatch('swal', title: 'Gagal', text: $msg, icon: 'error');
            return;
        }

        $item = collect($this->suratkontrols)->first(function ($row) use ($noSuratKontrol) {
            return data_get($row, 'noSuratKontrol') === $noSuratKontrol;
        });

        if (!$item) {
            $msg = 'Data surat kontrol tidak ditemukan di hasil pencarian BPJS.';
            flash($msg, 'danger');
            $this->dispatch('swal', title: 'Gagal', text: $msg, icon: 'error');
            return;
        }

        try {
            $antrianId = $this->antrian?->id
                ?? $this->kunjungan->antrian?->id
                ?? Antrian::where('kunjungan_id', $this->kunjungan->id)->value('id');

            SuratKontrol::where('kunjungan_id', $this->kunjungan->id)
                ->where('status', SuratKontrol::STATUS_TIDAK_KONTROL)
                ->delete();

            SuratKontrol::updateOrCreate(
                ['noSuratKontrol' => $noSuratKontrol],
                [
                    'kunjungan_id' => $this->kunjungan->id,
                    'antrian_id' => $antrianId,
                    'status' => SuratKontrol::STATUS_DIBUAT,
                    'alasan_tidak_kontrol' => null,
                    'noSepAsalKontrol' => data_get($item, 'noSepAsalKontrol'),
                    'tglRencanaKontrol' => data_get($item, 'tglRencanaKontrol'),
                    'tglTerbitKontrol' => data_get($item, 'tglTerbitKontrol'),
                    'nomorkartu' => data_get($item, 'noKartu', $this->nomorkartu ?? $this->kunjungan->nomorkartu),
                    'norm' => $this->kunjungan->norm,
                    'nama' => data_get($item, 'nama', $this->kunjungan->nama),
                    'nohp' => $this->nohp ?? $this->kunjungan->pasien?->nohp,
                    'kelamin' => $this->kunjungan->gender,
                    'tglLahir' => $this->kunjungan->tgl_lahir,
                    'poliKontrol' => data_get($item, 'poliTujuan'),
                    'namaPoliTujuan' => data_get($item, 'namaPoliTujuan'),
                    'kodeDokter' => data_get($item, 'kodeDokter'),
                    'namaDokter' => data_get($item, 'namaDokter'),
                    'user' => auth()->user()?->name ?? 'System',
                    'user_id' => auth()->id(),
                    'kodebooking' => $this->kunjungan->kode,
                ]
            );

            $this->dispatch('refreshPage');
            $msg = "Surat Kontrol {$noSuratKontrol} berhasil dihubungkan ke kunjungan.";
            flash($msg, 'success');
            $this->dispatch('swal', title: 'Berhasil', text: $msg, icon: 'success');
        } catch (\Throwable $th) {
            $msg = 'Gagal menghubungkan surat kontrol: ' . $th->getMessage();
            flash($msg, 'danger');
            $this->dispatch('swal', title: 'Gagal', text: $msg, icon: 'error');
        }
    }
    public function insertSuratKontrol()
    {
        $this->validate([
            'nomorkartu' => 'required',
            'noSEP' => 'required',
            'tglRencanaKontrol' => 'required',
            'poliKontrol' => 'required',
            'kodeDokter' => 'required',
        ]);
        $this->jampraktek = str_replace(' ', '', explode('|', $this->kodeDokter)[1]);
        $this->kodeDokter = explode('|', $this->kodeDokter)[0];
        $pasien = Pasien::firstWhere('nomorkartu', $this->nomorkartu);
        $jadwal = JadwalDokter::where("hari",  Carbon::parse($this->tglRencanaKontrol)->dayOfWeek)
            ->where("kodepoli", $this->poliKontrol)
            ->where('kodedokter', $this->kodeDokter)
            ->where("jampraktek", $this->jampraktek)
            ->first();
        if (!$jadwal || !$pasien) {
            return flash('Jadwal dokter / pasien tidak ditemukan', 'danger');
        }
        $api = new VclaimController();
        if ($this->noSuratKontrol) {
            $request = new Request([
                'noSuratKontrol' => $this->noSuratKontrol,
                'noSEP' => $this->noSEP,
                'kodeDokter' => $this->kodeDokter,
                'poliKontrol' => $this->poliKontrol,
                'tglRencanaKontrol' => $this->tglRencanaKontrol,
                'user' => auth()->user()->name,
                'formPRB' => [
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
                        'JantungKoroner' => $this->JantungKoroner ?? null,
                        'Stroke' => $this->Stroke ?? null,
                        'VaskularPerifer' => $this->VaskularPerifer ?? null,
                        'Aritmia' => $this->Aritmia ?? null,
                        'AtrialFibrilasi' => $this->AtrialFibrilasi ?? null,
                        'NadiIstirahat' => $this->NadiIstirahat ?? null,
                        'SesakNapas3Bulan' => $this->SesakNapas3Bulan ?? null,
                        'NyeriDada3Bulan' => $this->NyeriDada3Bulan ?? null,
                        'SesakNapasAktivitas' => $this->SesakNapasAktivitas ?? null,
                        'NyeriDadaAktivitas' => $this->NyeriDadaAktivitas ?? null,
                        'Terkontrol' => $this->Terkontrol ?? null,
                        'Gejala2xMinggu' => $this->Gejala2xMinggu ?? null,
                        'BangunMalam' => $this->BangunMalam ?? null,
                        'KeterbatasanFisik' => $this->KeterbatasanFisik ?? null,
                        'FungsiParu' => $this->FungsiParu ?? null,
                        'SkorMMRC' => $this->SkorMMRC ?? null,
                        'Eksaserbasi1Tahun' => $this->Eksaserbasi1Tahun ?? null,
                        'MampuAktivitas' => $this->MampuAktivitas ?? null,
                        'Epileptik6Bulan' => $this->Epileptik6Bulan ?? null,
                        'EfekSampingOAB' => $this->EfekSampingOAB ?? null,
                        'HamilMenyusui' => $this->HamilMenyusui ?? null,
                        'Remisi' => $this->Remisi ?? null,
                        'TerapiRumatan' => $this->TerapiRumatan ?? null,
                        'Usia' => $this->Usia ?? null,
                        'AsamUrat' => $this->AsamUrat ?? null,
                        'RemisiSLE' => $this->RemisiSLE ?? null,
                        'Hamil' => $this->Hamil ?? null,
                    ],
                ],

            ]);
            $res = $api->suratkontrol_update($request);
        } else {
            $request = new Request([
                'user' => auth()->user()->name,
                'noSEP' => $this->noSEP,
                'poliKontrol' => $this->poliKontrol,
                'tglRencanaKontrol' => $this->tglRencanaKontrol,
                'kodeDokter' => $this->kodeDokter,
                'formPRB' => [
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
                        'JantungKoroner' => $this->JantungKoroner ?? null,
                        'Stroke' => $this->Stroke ?? null,
                        'VaskularPerifer' => $this->VaskularPerifer ?? null,
                        'Aritmia' => $this->Aritmia ?? null,
                        'AtrialFibrilasi' => $this->AtrialFibrilasi ?? null,
                        'NadiIstirahat' => $this->NadiIstirahat ?? null,
                        'SesakNapas3Bulan' => $this->SesakNapas3Bulan ?? null,
                        'NyeriDada3Bulan' => $this->NyeriDada3Bulan ?? null,
                        'SesakNapasAktivitas' => $this->SesakNapasAktivitas ?? null,
                        'NyeriDadaAktivitas' => $this->NyeriDadaAktivitas ?? null,
                        'Terkontrol' => $this->Terkontrol ?? null,
                        'Gejala2xMinggu' => $this->Gejala2xMinggu ?? null,
                        'BangunMalam' => $this->BangunMalam ?? null,
                        'KeterbatasanFisik' => $this->KeterbatasanFisik ?? null,
                        'FungsiParu' => $this->FungsiParu ?? null,
                        'SkorMMRC' => $this->SkorMMRC ?? null,
                        'Eksaserbasi1Tahun' => $this->Eksaserbasi1Tahun ?? null,
                        'MampuAktivitas' => $this->MampuAktivitas ?? null,
                        'Epileptik6Bulan' => $this->Epileptik6Bulan ?? null,
                        'EfekSampingOAB' => $this->EfekSampingOAB ?? null,
                        'HamilMenyusui' => $this->HamilMenyusui ?? null,
                        'Remisi' => $this->Remisi ?? null,
                        'TerapiRumatan' => $this->TerapiRumatan ?? null,
                        'Usia' => $this->Usia ?? null,
                        'AsamUrat' => $this->AsamUrat ?? null,
                        'RemisiSLE' => $this->RemisiSLE ?? null,
                        'Hamil' => $this->Hamil ?? null,
                    ],
                ],
            ]);
            $res = $api->suratkontrol_insert($request);
        }
        if ($res->metadata->code == 200) {
            $kodebookingAntrian = null;
            $antrianWarning = null;
            if ($this->daftarantrian) {
                $antrian = new AntrianController();
                $request = new Request([
                    // data pasien
                    'nomorkartu' => $pasien->nomorkartu,
                    'nik' => $pasien->nik,
                    'nohp' => $this->nohp ?? $pasien->nohp,
                    'norm' => $pasien->norm,
                    // data jadwal
                    'tanggalperiksa' => $this->tglRencanaKontrol,
                    'kodepoli' => $jadwal->kodesubspesialis,
                    'kodedokter' => $jadwal->kodedokter,
                    'jampraktek' => $jadwal->jampraktek,
                    // data surat kontrol
                    'jeniskunjungan' => 3,
                    'method' => "Surat Kontrol",
                    'nomorreferensi' => $res->response->noSuratKontrol,
                ]);
                $resAntrian = $antrian->ambil_antrian($request);
                $kodebookingAntrian = $resAntrian->response->kodebooking ?? null;
                if (($resAntrian->metadata->code ?? null) != 200) {
                    $antrianWarning = $res->metadata->message . ' Namun pendaftaran antrean gagal: ' . ($resAntrian->metadata->message ?? 'Kuota penuh.');
                }
            }

            $this->simpanSuratKontrolKeDatabase($res->response ?? (object) [], $pasien, $kodebookingAntrian);

            $this->formSuratKontrol = false;
            $this->formatfilter = 2;
            $this->tanggal = now()->format('Y-m');
            try {
                $this->cariDataSuratKontrol();
            } catch (\Throwable $th) {
                // Abaikan error refresh list BPJS agar tidak menimpa status simpan lokal
            }
            $this->dispatch('refreshPage');

            if ($antrianWarning) {
                $this->dispatch('swal', title: 'Peringatan', text: $antrianWarning, icon: 'warning');
                return flash($antrianWarning, 'warning');
            }
            $this->dispatch('swal', title: 'Berhasil', text: $res->metadata->message, icon: 'success');
            return flash($res->metadata->message, 'success');
        } else {
            $this->dispatch('swal', title: 'Gagal', text: $res->metadata->message ?? 'Gagal menyimpan surat kontrol.', icon: 'error');
            return flash($res->metadata->message, 'danger');
        }
    }

    protected function simpanSuratKontrolKeDatabase(object $responseData, Pasien $pasien, ?string $kodebookingAntrian = null): SuratKontrol
    {
        $noSuratKontrol = $responseData->noSuratKontrol ?? $this->noSuratKontrol;
        $poliMatch = collect($this->polis)->firstWhere('kodePoli', $this->poliKontrol);
        $dokterMatch = collect($this->dokters)->firstWhere('kodeDokter', $this->kodeDokter);

        $namaPoliTujuan = $responseData->namaPoliTujuan
            ?? ($poliMatch['namaPoli'] ?? ($this->units[$this->poliKontrol] ?? null));
        $namaDokter = $responseData->namaDokter
            ?? ($dokterMatch['namaDokter'] ?? ($this->dokterss[$this->kodeDokter] ?? null));

        if ($this->kunjungan) {
            SuratKontrol::where('kunjungan_id', $this->kunjungan->id)
                ->where('status', SuratKontrol::STATUS_TIDAK_KONTROL)
                ->delete();
        }

        $antrianId = $this->antrian?->id
            ?? $this->kunjungan?->antrian?->id
            ?? ($this->kunjungan ? Antrian::where('kunjungan_id', $this->kunjungan->id)->value('id') : null);

        return SuratKontrol::updateOrCreate(
            ['noSuratKontrol' => $noSuratKontrol],
            [
                'kunjungan_id' => $this->kunjungan?->id,
                'antrian_id' => $antrianId,
                'status' => SuratKontrol::STATUS_DIBUAT,
                'alasan_tidak_kontrol' => null,
                'noSepAsalKontrol' => $this->noSEP,
                'tglRencanaKontrol' => $responseData->tglRencanaKontrol ?? $this->tglRencanaKontrol,
                'tglTerbitKontrol' => $responseData->tglTerbitKontrol ?? now()->toDateString(),
                'nomorkartu' => $this->nomorkartu,
                'norm' => $pasien->norm ?? $this->kunjungan?->norm,
                'nama' => $responseData->nama ?? $pasien->nama ?? $this->kunjungan?->nama,
                'nohp' => $this->nohp ?? $pasien->nohp,
                'kelamin' => $responseData->kelamin ?? $pasien->gender ?? $this->kunjungan?->gender,
                'tglLahir' => $responseData->tglLahir ?? $pasien->tgl_lahir ?? $this->kunjungan?->tgl_lahir,
                'poliKontrol' => $this->poliKontrol,
                'namaPoliTujuan' => $namaPoliTujuan,
                'kodeDokter' => $this->kodeDokter,
                'namaDokter' => $namaDokter,
                'user' => auth()->user()?->name ?? 'System',
                'user_id' => auth()->id(),
                'kodebooking' => $kodebookingAntrian ?? $this->kunjungan?->kode,
            ]
        );
    }
    public function insertSPRI()
    {
        $this->validate([
            'nomorkartu' => 'required',
            'kodeDokter' => 'required',
            'poliKontrol' => 'required',
            'tglRencanaKontrol' => 'required',
        ]);
        $api = new VclaimController();
        if ($this->noSPRI) {
            $request = new Request([
                'noSPRI' => $this->noSPRI,
                'noKartu' => $this->nomorkartu,
                'kodeDokter' => $this->kodeDokter,
                'poliKontrol' => $this->poliKontrol,
                'tglRencanaKontrol' => $this->tglRencanaKontrol,
                'user' => auth()->user()->name,
            ]);
            $res = $api->spri_update($request);
        } else {
            $request = new Request([
                'noKartu' => $this->nomorkartu,
                'kodeDokter' => $this->kodeDokter,
                'poliKontrol' => $this->poliKontrol,
                'tglRencanaKontrol' => $this->tglRencanaKontrol,
                'user' => auth()->user()->name,
            ]);
            $res = $api->spri_insert($request);
        }
        if ($res->metadata->code == 200) {
            $this->formSuratKontrol = false;
            $this->formSpri = false;
            $this->formatfilter = 2;
            $this->tanggal = now()->format('Y-m');
            $this->cariDataSuratKontrol();
            return flash($res->metadata->message, 'success');
        } else {
            return flash($res->metadata->message, 'danger');
        }
    }
    public function editSurat($noSuratKontrol, $noSepAsalKontrol)
    {
        $this->noSuratKontrol = $noSuratKontrol;
        $this->noSEP = $noSepAsalKontrol;
        $this->formSuratKontrol = true;
    }
    public function editSPRI($noSPRI)
    {
        $this->noSPRI = $noSPRI;
        $this->formSpri = true;
    }
    public function hapusSurat($noSuratKontrol)
    {
        $this->noSuratKontrol = $noSuratKontrol;
        $api = new VclaimController();
        $request = new Request([
            'noSuratKontrol' => $this->noSuratKontrol,
            'user' => auth()->user()->name,
        ]);
        $res = $api->suratkontrol_delete($request);
        if ($res->metadata->code == 200) {
            SuratKontrol::where('noSuratKontrol', $noSuratKontrol)->delete();
            try {
                $this->cariDataSuratKontrol();
            } catch (\Throwable $th) {
                // Abaikan error refresh list BPJS
            }
            $this->dispatch('refreshPage');
            $this->dispatch('swal', title: 'Berhasil', text: $res->metadata->message, icon: 'success');
            return flash($res->metadata->message, 'success');
        } else {
            $this->dispatch('swal', title: 'Gagal', text: $res->metadata->message ?? 'Gagal menghapus surat kontrol.', icon: 'error');
            return flash($res->metadata->message, 'danger');
        }
    }
    public function cariDokter()
    {
        $this->validate([
            'poliKontrol' => 'required',
            'tglRencanaKontrol' => 'required',
        ]);
        $api = new VclaimController();
        $request = new Request([
            'kodePoli' => $this->poliKontrol,
            'tglRencanaKontrol' => $this->tglRencanaKontrol
        ]);
        $res = $api->suratkontrol_dokter($request);
        if ($res->metadata->code == 200) {
            $this->dokters = [];
            foreach ($res->response->list as $key => $value) {
                $this->dokters[] = [
                    'no' => $key + 1,
                    'kodeDokter' => $value->kodeDokter,
                    'namaDokter' => $value->namaDokter,
                    'jadwalPraktek' => $value->jadwalPraktek,
                ];
            }
            return flash($res->metadata->message, 'success');
        } else {
            return flash($res->metadata->message, 'danger');
        }
    }
    public function cariPoli()
    {
        $this->validate([
            'noSEP' => 'required',
            'tglRencanaKontrol' => 'required',
        ]);
        $api = new VclaimController();
        $request = new Request([
            'nomor' => $this->noSEP,
            'jenisKontrol' => 2,
            'tglRencanaKontrol' => $this->tglRencanaKontrol
        ]);
        $res = $api->suratkontrol_poli($request);
        if ($res->metadata->code == 200) {
            $this->polis = [];
            foreach ($res->response->list as $key => $value) {
                $this->polis[] = [
                    'no' => $key + 1,
                    'kodePoli' => $value->kodePoli,
                    'namaPoli' => $value->namaPoli,
                    'persentase' => $value->persentase,
                ];
            }
            return flash($res->metadata->message, 'success');
        } else {
            return flash($res->metadata->message, 'danger');
        }
    }
    public function cariSEP()
    {
        $this->validate([
            'nomorkartu' => 'required',
        ]);
        $api = new VclaimController();
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'tanggalMulai' => now()->subDays(90)->format('Y-m-d'),
            'tanggalAkhir' => now()->format('Y-m-d'),
        ]);
        $res = $api->monitoring_pelayanan_peserta($request);
        if ($res->metadata->code == 200) {
            $this->seps = [];
            foreach ($res->response->histori as $key => $value) {
                $this->seps[] = [
                    'no' => $key + 1,
                    'noSep' => $value->noSep,
                    'tglSep' => $value->tglSep,
                    'poli' => $value->poli,
                    'ppkPelayanan' => $value->ppkPelayanan,
                ];
            }
            return flash($res->metadata->message, 'success');
        } else {
            return flash($res->metadata->message, 'danger');
        }
    }
    public function cariDataSuratKontrol()
    {
        $this->validate([
            'nomorkartu' => 'required',
            "tanggal" => "required",
            "formatfilter" => "required",
        ]);
        $api = new VclaimController();
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'tanggal' => $this->tanggal,
            'formatfilter' => $this->formatfilter,
        ]);
        $res = $api->suratkontrol_peserta($request);
        $this->suratkontrols = [];
        if ($res->metadata->code == 200) {
            $this->suratkontrols = $res->response->list;
            return flash($res->metadata->message, 'success');
        } else {
            return flash($res->metadata->message, 'danger');
        }
    }
}
