<?php

namespace App\Livewire\Igd;

use App\Http\Controllers\AplicaresController;
use App\Http\Controllers\VclaimController;
use App\Models\AsesmenIgd;
use App\Models\Bed;
use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Kamar;
use App\Models\Kunjungan;
use App\Models\KunjunganLokasiHistory;
use App\Models\Pasien;
use App\Models\Unit;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

#[Lazy(bundle: true)]
class ModalPemulanganIgd extends Component
{
    use WithActionNotification;
    public $form;
    public $status_pulang, $noSep, $tgl_masuk, $tgl_pulang, $noLPManual, $tgl_meninggal, $noSuratMeninggal;
    public $alasan_pulang, $catatan, $cara_masuk_igd, $kondisi_keluar_rs;
    public $kunjungan, $kunjunganranap;
    public $jaminans, $units, $dokters, $beds = [];
    public $bed, $norm, $nohp, $nomorkartu, $nama, $nik, $tgl_lahir, $jenispeserta, $fktp, $hakkelas, $gender;
    public $kode_transfer, $kode, $counter, $tgl_transfer, $unit, $dokter, $cara_masuk, $jeniskunjungan, $penjamin, $nomorreferensi, $sep;

    /**
     * Mapping status pulang SIMRS -> kode statusPulang BPJS VClaim (SEP/2.0/updtglplg).
     * VClaim hanya menerima: 1 (Persetujuan Dokter), 3 (APS), 4 (Meninggal), 5 (Lain-lain).
     */
    protected function mapStatusPulangVclaim(string $statusPulang): string
    {
        return match ($statusPulang) {
            '1' => '1',
            '3' => '3',
            '4' => '4',
            default => '5', // termasuk '2' (Dirujuk) & '5' (Lain-lain)
        };
    }

    /**
     * Mapping status pulang SIMRS -> kode discharge_status E-Klaim (1-5).
     */
    public function getEklaimDischargeStatusProperty(): ?string
    {
        return match ((string) $this->status_pulang) {
            '1', '2', '3', '4', '5' => (string) $this->status_pulang,
            default => null,
        };
    }

    /**
     * Mapping status pulang SIMRS -> kode dischargeDisposition SatuSehat FHIR R4.
     */
    public function getSatusehatDischargeDispositionProperty(): ?string
    {
        return match ((string) $this->status_pulang) {
            '1' => 'home',
            '2' => 'other-hcf',
            '3' => 'aadvice',
            '4' => 'exp',
            '5' => 'oth',
            '6' => 'hosp',
            default => null,
        };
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
        $api = new VclaimController();
        $res = $api->peserta_nomorkartu($request);
        if (($res->metadata->code ?? null) == 200) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik ?? $pasien?->nik;
            $this->tgl_lahir = $peserta->tglLahir;
            $this->fktp = $peserta->provUmum->nmProvider ?? null;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan ?? null;
            $this->hakkelas = $peserta->hakKelas->kode ?? null;
            $this->gender = $peserta->sex;
            flash($res->metadata->message, 'success');
        } else {
            flash($res->metadata->message ?? 'Gagal terhubung ke VClaim BPJS.', 'danger');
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
        $api = new VclaimController();
        $res = $api->peserta_nik($request);
        if (($res->metadata->code ?? null) == 200) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik;
            $this->tgl_lahir = $peserta->tglLahir;
            $this->fktp = $peserta->provUmum->nmProvider ?? null;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan ?? null;
            $this->hakkelas = $peserta->hakKelas->kode ?? null;
            $this->gender = $peserta->sex;
            flash($res->metadata->message, 'success');
        } else {
            flash($res->metadata->message ?? 'Gagal terhubung ke VClaim BPJS.', 'danger');
        }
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
            $this->tgl_lahir = $pasien->tgl_lahir;
            $this->gender = $pasien->gender;
            $this->jenispeserta = $pasien->jenispeserta;
            flash('Data pasien ' . $pasien->nama . ' ditemukan.', 'success');
        } else {
            flash('Pasien dengan No RM ' . $this->norm . ' tidak ditemukan.', 'danger');
        }
    }

    public function transfer()
    {
        $this->validateWithNotify([
            'norm' => 'required',
            'nomorkartu' => 'required',
            'nik' => 'required|digits:16',
            'nama' => 'required',
            'nohp' => 'required',
            'tgl_lahir' => 'required|date',
            'gender' => 'required',
            'hakkelas' => 'required',
            'jenispeserta' => 'required',
            'kode' => 'required',
            'counter' => 'required',
            'tgl_transfer' => 'required|date',
            'penjamin' => 'required',
            'unit' => 'required',
            'bed' => 'required',
            'dokter' => 'required',
            'cara_masuk' => 'required',
            'jeniskunjungan' => 'required',
        ]);

        // Update data master pasien
        $pasien = Pasien::firstWhere('norm', $this->norm);
        if ($pasien) {
            $pasien->update([
                'nomorkartu' => $this->nomorkartu,
                'nik' => $this->nik,
                'nama' => $this->nama,
                'nohp' => $this->nohp,
                'tgl_lahir' => $this->tgl_lahir,
                'gender' => $this->gender,
                'hakkelas' => $this->hakkelas,
                'jenispeserta' => $this->jenispeserta,
            ]);
        }

        $kunjunganigd = $this->kunjungan;
        $kodetf = !empty($kunjunganigd->kode_transfer)
            ? $kunjunganigd->kode_transfer
            : strtoupper(uniqid());

        $unit = Unit::firstWhere('kode', $this->unit);
        $kamar = $unit ? Kamar::firstWhere('unit_id', $unit->id) : null;
        $bed = Bed::find($this->bed);
        $oldBedId = $this->kunjunganranap?->bed_id;

        if (!$bed) {
            return $this->notifyError('Data bed tidak ditemukan.');
        }

        if (((int) $bed->status === 1 || $bed->terisi) && $bed->id != $oldBedId) {
            $this->beds = Bed::where('koderuang', $this->unit)->get();
            return $this->notifyError('BED ' . $bed->nomorbed . ' sudah terisi / dipakai pasien lain. Silakan pilih bed yang kosong.');
        }

        $kunjunganRanap = Kunjungan::updateOrCreate([
            'kode' => $kodetf,
        ], [
            'counter' => $this->counter,
            'tgl_masuk' => Carbon::parse($this->tgl_transfer),
            'jaminan' => $this->penjamin,
            'nomorkartu' => $this->nomorkartu,
            'norm' => $this->norm,
            'nama' => $this->nama,
            'tgl_lahir' => $this->tgl_lahir,
            'gender' => $this->gender,
            'kelas' => $this->hakkelas,
            'penjamin' => $this->jenispeserta,
            'unit' => $this->unit,
            'dokter' => $this->dokter,
            'kamar_id' => $kamar?->id ?? $bed?->kamar_id,
            'bed_id' => $bed?->id,
            'jeniskunjungan' => $this->jeniskunjungan,
            'nomorreferensi' => $this->nomorreferensi,
            'sep' => $this->sep,
            'cara_masuk' => $this->cara_masuk,
            'status' => 1,
            'user1' => auth()->user()->id,
        ]);

        // Sinkronisasi status bed dengan menu Kamar & Bed Rawat Inap (/kamar-bed)
        $bed->update([
            'status' => 1,
            'user' => auth()->user()->id,
            'pic' => auth()->user()->name,
        ]);

        if ($oldBedId && $oldBedId != $bed->id) {
            $oldBed = Bed::find($oldBedId);
            if ($oldBed && !Kunjungan::where('bed_id', $oldBed->id)->where('status', 1)->exists()) {
                $oldBed->update([
                    'status' => 0,
                    'user' => auth()->user()->id,
                    'pic' => auth()->user()->name,
                ]);
                $this->syncAplicaresBed($oldBed->kamar_id);
            }
        }

        $this->syncAplicaresBed($bed->kamar_id);

        if (Schema::hasTable('surat_perintah_rawat_inaps')) {
            \App\Models\SuratPerintahRawatInap::where('kunjungan_asal_id', $kunjunganigd->id)
                ->update([
                    'kunjungan_ranap_id' => $kunjunganRanap->id,
                    'kode_kunjungan_ranap' => $kunjunganRanap->kode,
                ]);
        }

        // Tandai kunjungan IGD selesai karena alih rawat ke Rawat Inap (status_pulang = 6)
        $waktuSelesai = Carbon::parse($this->tgl_transfer);
        $kunjunganigd->update([
            'kode_transfer' => $kodetf,
            'tgl_pulang' => $waktuSelesai,
            'status_pulang' => '6',
            'alasan_pulang' => 'Transfer Rawat Inap ke ' . ($unit->nama ?? $this->unit),
            'status' => 2,
            'keterangan' => 'Pasien ditransfer ke Rawat Inap pada ' . now(),
            'user1' => auth()->user()->id,
        ]);

        if (Schema::hasTable('kunjungan_lokasi_histories')) {
            KunjunganLokasiHistory::where('kunjungan_id', $kunjunganigd->id)
                ->whereNull('waktu_selesai')
                ->update(['waktu_selesai' => $waktuSelesai]);
        }

        Alert::success('Success', 'Kunjungan IGD berhasil ditransfer ke Rawat Inap');
        flash('Kunjungan IGD berhasil ditransfer ke Rawat Inap', 'success');
        $url = route('pendaftaran.igd.proses', $kunjunganigd->kode);
        return redirect()->to($url);
    }

    protected function syncAplicaresBed($kamarId): void
    {
        if (!$kamarId) {
            return;
        }

        try {
            $kamar = Kamar::with('beds')->find($kamarId);
            if (!$kamar) {
                return;
            }

            $tersedia = $kamar->beds
                ->filter(fn ($item) => (int) $item->status === 0 && !$item->terisi)
                ->count();

            $request = new Request([
                'data' => [
                    'kodekelas' => (string) $kamar->kodekelas,
                    'koderuang' => (string) $kamar->koderuang,
                    'namaruang' => 'RUANG ' . $kamar->namaruang,
                    'kapasitas' => (string) ($kamar->kapasitastotal ?? 0),
                    'tersedia' => (string) $tersedia,
                    'tersediapria' => (string) ($kamar->kapasitaspria ?? 0),
                    'tersediawanita' => (string) ($kamar->kapasitaswanita ?? 0),
                    'tersediapriawanita' => (string) ($kamar->kapasitaspriawanita ?? 0),
                ],
            ]);

            $api = new AplicaresController();
            $api->update_ketersediaan_kamar($request);
        } catch (\Throwable $th) {
            // Abaikan error bridging Aplicares agar proses transfer pasien tetap berjalan
        }
    }

    public function updatedUnit($value)
    {
        $this->beds = Bed::where('koderuang', $value)->get();
        $this->bed = null;
    }

    public function getKunjungan($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->kunjunganranap = Kunjungan::firstWhere('kode', $kunjungan->kode_transfer);

        if ($kunjungan) {
            $this->nomorkartu = $kunjungan->nomorkartu;
            $this->nik = $kunjungan->pasien?->nik;
            $this->nohp = $kunjungan->pasien?->nohp;
            $this->norm = $kunjungan->norm;
            $this->nama = $kunjungan->nama;
            $this->tgl_lahir = $kunjungan->tgl_lahir;
            $this->gender = $kunjungan->gender;
            $this->hakkelas = $kunjungan->kelas;
            $this->jenispeserta = $kunjungan->penjamin;
            $this->kode_transfer = $kunjungan->kode_transfer;
            $this->kode = $kunjungan->kode;
            $this->counter = $kunjungan->counter;
            $this->dokter = $kunjungan->dokter;
            // Default cara_masuk untuk kunjungan Ranap dari IGD adalah 'emd' (Dari Rawat Darurat)
            $this->cara_masuk = 'emd';
            $this->jeniskunjungan = '6';
            $this->penjamin = $kunjungan->jaminan;
            $this->nomorreferensi = $kunjungan->nomorreferensi;
            $this->sep = $kunjungan->sep;
            $this->tgl_transfer = now()->format('Y-m-d\TH:i');
        }

        if ($this->kunjunganranap) {
            $this->tgl_transfer = Carbon::parse($this->kunjunganranap->tgl_masuk)->format('Y-m-d\TH:i');
            $this->unit = $this->kunjunganranap->unit;
            if ($this->unit) {
                $this->beds = Bed::where('koderuang', $this->unit)->get();
            }
            $this->bed = $this->kunjunganranap->bed_id;
            $this->dokter = $this->kunjunganranap->dokter;
            $this->cara_masuk = $this->kunjunganranap->cara_masuk ?: 'emd';
            $this->jeniskunjungan = $this->kunjunganranap->jeniskunjungan ?: '6';
            $this->penjamin = $this->kunjunganranap->jaminan;
            $this->nomorreferensi = $this->kunjunganranap->nomorreferensi;
            $this->sep = $this->kunjunganranap->sep;
        }

        $this->jaminans = Jaminan::pluck('nama', 'kode');
        $this->units = Unit::where("jenis", "Pelayanan Rawat Inap")->pluck('nama', 'kode');
        $this->dokters = Dokter::where('status', 1)->pluck('nama', 'kode');
    }

    public function openForm()
    {
        $this->form = !$this->form;
        if ($this->form) {
            $this->getKunjungan($this->kunjungan);
        }
    }

    public function editKunjungan()
    {
        $now = now();
        $this->validateWithNotify([
            'tgl_masuk' => 'required|date',
            'tgl_pulang' => 'required|date|after_or_equal:tgl_masuk',
            'status_pulang' => 'required|in:1,2,3,4,5',
            'cara_masuk_igd' => 'required',
            'tgl_meninggal' => 'required_if:status_pulang,4|nullable|date',
            'noSuratMeninggal' => 'required_if:status_pulang,4|nullable|string',
            'alasan_pulang' => 'required_if:status_pulang,2|nullable|string',
        ], [
            'tgl_pulang.after_or_equal' => 'Tanggal pulang tidak boleh lebih awal dari tanggal masuk.',
            'tgl_meninggal.required_if' => 'Tanggal meninggal wajib diisi jika status pulang Meninggal.',
            'noSuratMeninggal.required_if' => 'No Surat Meninggal wajib diisi jika status pulang Meninggal.',
            'alasan_pulang.required_if' => 'Faskes tujuan / alasan rujuk wajib diisi jika status pulang Dirujuk.',
        ]);

        $tglMeninggalFormatted = ($this->status_pulang == '4' && $this->tgl_meninggal)
            ? Carbon::parse($this->tgl_meninggal)->format('Y-m-d')
            : null;
        $noSuratMeninggal = ($this->status_pulang == '4') ? $this->noSuratMeninggal : null;

        if ($this->noSep) {
            $api = new VclaimController();
            $request = new Request([
                'noSep' => $this->noSep,
                'statusPulang' => $this->mapStatusPulangVclaim((string) $this->status_pulang),
                'tglPulang' => Carbon::parse($this->tgl_pulang)->format('Y-m-d'),
                'user' => auth()->user()->name,
                'tglMeninggal' => $tglMeninggalFormatted,
                'noSuratMeninggal' => $noSuratMeninggal,
                'noLPManual' => $this->noLPManual,
            ]);
            $res = $api->sep_update_tanggal_pulang($request);
            if (($res->metadata->code ?? null) != 200) {
                $message = $res->metadata->message ?? 'Gagal update tanggal pulang SEP VClaim.';
                Alert::error('Error VClaim', $message);
                return $this->notifyError($message, 'Error VClaim');
            }
        }

        $waktuPulang = Carbon::parse($this->tgl_pulang);
        $this->kunjungan->update([
            'tgl_masuk' => Carbon::parse($this->tgl_masuk),
            'tgl_pulang' => $waktuPulang,
            'status_pulang' => $this->status_pulang,
            'cara_masuk' => $this->cara_masuk_igd,
            'alasan_pulang' => $this->alasan_pulang,
            'catatan' => $this->catatan,
            'tgl_meninggal' => $tglMeninggalFormatted,
            'noSuratMeninggal' => $noSuratMeninggal,
            'noLPManual' => $this->noLPManual,
            'user2' => auth()->user()->id,
            'status' => 2,
            'keterangan' => 'Pasien sudah dipulangkan pada ' . $now,
        ]);

        if (Schema::hasTable('asesmen_igds') && $this->kondisi_keluar_rs) {
            AsesmenIgd::updateOrCreate(
                ['kunjungan_id' => $this->kunjungan->id],
                [
                    'kodekunjungan' => $this->kunjungan->kode,
                    'kondisi_keluar_rs' => $this->kondisi_keluar_rs,
                ]
            );
        }

        if (Schema::hasTable('kunjungan_lokasi_histories')) {
            KunjunganLokasiHistory::where('kunjungan_id', $this->kunjungan->id)
                ->whereNull('waktu_selesai')
                ->update(['waktu_selesai' => $waktuPulang]);

            if (!KunjunganLokasiHistory::where('kunjungan_id', $this->kunjungan->id)->where('status_encounter', 'finished')->exists()) {
                $unit = $this->kunjungan->units;
                KunjunganLokasiHistory::create([
                    'kunjungan_id' => $this->kunjungan->id,
                    'kodekunjungan' => $this->kunjungan->kode,
                    'unit_id' => $unit?->id,
                    'id_location' => $unit?->idlocation,
                    'nama_lokasi' => $unit?->nama ?? 'Instalasi Gawat Darurat',
                    'status_encounter' => 'finished',
                    'waktu_mulai' => $waktuPulang,
                    'waktu_selesai' => $waktuPulang,
                    'user_id' => auth()->id(),
                ]);
            }
        }

        Alert::success('Success', 'Pemulangan pasien IGD berhasil disimpan');
        flash('Berhasil Pemulangan Pasien IGD', 'success');
        $url = route('pendaftaran.igd.proses', $this->kunjungan->kode);
        return redirect()->to($url);
    }

    public function mount(Kunjungan $kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->kode = $kunjungan->kode;
        $this->counter = $kunjungan->counter;
        $this->noSep = $kunjungan->sep;
        $this->tgl_masuk = $kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d\TH:i') : null;
        $this->tgl_pulang = $kunjungan->tgl_pulang
            ? Carbon::parse($kunjungan->tgl_pulang)->format('Y-m-d\TH:i')
            : now()->format('Y-m-d\TH:i');
        $this->status_pulang = $kunjungan->status_pulang;
        $this->cara_masuk_igd = $kunjungan->cara_masuk ?: 'other';
        $this->alasan_pulang = $kunjungan->alasan_pulang;
        $this->catatan = $kunjungan->catatan;
        $this->noLPManual = $kunjungan->noLPManual;
        $this->tgl_meninggal = $kunjungan->tgl_meninggal;
        $this->noSuratMeninggal = $kunjungan->noSuratMeninggal;
        $this->kondisi_keluar_rs = Schema::hasTable('asesmen_igds')
            ? AsesmenIgd::where('kunjungan_id', $kunjungan->id)->value('kondisi_keluar_rs')
            : null;
    }

    public function render()
    {
        return view('livewire.igd.modal-pemulangan-igd');
    }
}
