<?php

namespace App\Livewire\Rajal;

use App\Http\Controllers\AntrianController;
use App\Models\Antrian;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Attributes\On;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class PendaftaranRajalProses extends Component
{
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

    public $jenispasien;

    public $kunjungan;

    public $kunjunganId;

    public $tgl_lahir;

    public $gender;

    public $hakkelas;

    public $jenispeserta;

    public $kodekunjungan;

    public $counter;

    public $jaminan;

    public $unit;

    public $dokter;

    public $caramasuk;

    public $diagAwal;

    public $jenisKunjungan;

    public $antrian;

    public $pasien;

    public $polikliniks;

    public $dokters;

    public $jaminans;

    public bool $modalKonfirmasiBatal = false;

    public string $alasanBatal = 'Dibatalkan admin pendaftaran';

    #[On('refreshPage')]
    public function refreshPage(): void
    {
        if ($this->kodebooking) {
            $antrian = Antrian::with(['kunjungan', 'pasien'])->firstWhere('kodebooking', $this->kodebooking);
            if ($antrian) {
                $this->antrian = $antrian;
                $this->kunjungan = $antrian->kunjungan;
                if ($antrian->pasien || $antrian->kunjungan?->pasien) {
                    $this->pasien = $antrian->pasien ?? $antrian->kunjungan?->pasien;
                } elseif (! $this->pasien && $antrian->norm) {
                    $this->pasien = Pasien::where('norm', $antrian->norm)->first();
                }
            }
        }
    }

    #[On('pilihPasien')]
    public function onPilihPasien(string $norm): void
    {
        $pasien = Pasien::where('norm', trim($norm))->first();
        if ($pasien) {
            $this->pasien = $pasien;
            $this->norm = $pasien->norm;
            $this->nama = $pasien->nama;
            $this->nik = $pasien->nik;
            $this->nomorkartu = $pasien->nomorkartu ?: $this->nomorkartu;
            $this->nohp = $pasien->nohp ?: $this->nohp;
        }
    }

    public function render()
    {
        $pasiencount = Pasien::count();

        return view('livewire.rajal.pendaftaran-rajal-proses', compact('pasiencount'))->title('Pendaftaran Rajal');
    }

    public function konfirmasiBatal(): void
    {
        if ($this->kodebooking) {
            $antrian = Antrian::with(['kunjungan.suratKontrol', 'kunjungan.units', 'kunjungan.dokters', 'pasien'])
                ->firstWhere('kodebooking', $this->kodebooking);
            if ($antrian) {
                $this->antrian = $antrian;
                $this->kunjungan = $antrian->kunjungan;
            }
        }

        $this->modalKonfirmasiBatal = true;
    }

    public function batalKonfirmasiBatal(): void
    {
        $this->modalKonfirmasiBatal = false;
    }

    public function getWhatsappBatalNumberProperty(): string
    {
        $rawPhone = (string) ($this->nohp ?: $this->antrian?->nohp ?: $this->pasien?->nohp ?: '');
        $digits = preg_replace('/\D+/', '', $rawPhone) ?? '';
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public function getWhatsappBatalMessageProperty(): string
    {
        $namaPasien = trim((string) ($this->nama ?: $this->antrian?->nama ?: $this->pasien?->nama ?: 'Pasien'));
        $kodebooking = $this->kodebooking ?: ($this->antrian?->kodebooking ?? '-');
        $tanggal = $this->tanggalperiksa ?: ($this->antrian?->tanggalperiksa ?? '-');
        if ($tanggal !== '-' && $tanggal !== '') {
            try {
                $tanggal = Carbon::parse($tanggal)->translatedFormat('d F Y');
            } catch (\Throwable $e) {
            }
        }
        $poli = $this->antrian?->namapoli ?? ($this->antrian?->kodepoli ?? '-');
        $dokter = $this->antrian?->namadokter ?? ($this->antrian?->kodedokter ?? '-');
        $alasan = trim($this->alasanBatal) !== '' ? trim($this->alasanBatal) : 'Dibatalkan admin pendaftaran';
        $appName = config('app.name', 'SIMRS');

        return implode("\n", [
            "Halo Bapak/Ibu *{$namaPasien}*,",
            '',
            'Kami menginformasikan bahwa pendaftaran Anda *dibatalkan* dengan rincian berikut:',
            "• Kode Booking: {$kodebooking}",
            "• Tanggal Periksa: {$tanggal}",
            "• Poliklinik: {$poli}",
            "• Dokter: {$dokter}",
            "• Alasan Pembatalan: {$alasan}",
            '',
            'Terima kasih.',
            $appName,
        ]);
    }

    public function getWhatsappBatalUrlProperty(): string
    {
        $number = $this->whatsappBatalNumber;
        $text = rawurlencode($this->whatsappBatalMessage);

        return $number !== ''
            ? "https://wa.me/{$number}?text={$text}"
            : "https://wa.me/?text={$text}";
    }

    public function batal()
    {
        $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
        if (! $antrian) {
            $this->modalKonfirmasiBatal = false;

            return flash('Antrian tidak ditemukan.', 'danger');
        }

        $keteranganBatal = trim($this->alasanBatal) !== '' ? trim($this->alasanBatal) : 'Dibatalkan admin pendaftaran';

        if ($antrian->bridgingantrian) {
            $request = new Request([
                'kodebooking' => $this->kodebooking,
                'keterangan' => $keteranganBatal,
            ]);
            $api = new AntrianController;
            $res = $api->batal_antrean($request);
            if (($res->metadata->code ?? 500) != 200) {
                flash($res->metadata->message ?? 'Gagal membatalkan antrean ke BPJS.', 'danger');
            }
        }
        $antrian->taskid = 99;
        $antrian->keterangan = $keteranganBatal;
        $antrian->user1 = auth()->user()->id;
        $antrian->update();
        $kunjungan = $antrian->kunjungan;
        if ($kunjungan) {
            $kunjungan->update([
                'status' => 99,
                'user1' => auth()->user()->id,
            ]);
        }

        activity('batal_pendaftaran_rajal')->log('Membatalkan antrian '.$antrian->kodebooking.($kunjungan ? ' dan kunjungan '.$kunjungan->kode : '').' dengan alasan: '.$keteranganBatal);

        $this->modalKonfirmasiBatal = false;
        Alert::success('Success', 'Nomor antrian '.$antrian->nomorantrean.' telah dibatalakan pendaftaran.');

        return redirect()->to(route('pendaftaran.rajal.index').'?tanggalperiksa='.$antrian->tanggalperiksa);
    }

    public function selesaiPendaftaran()
    {
        $now = now();
        $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
        if (! $antrian) {
            return flash('Antrian tidak ditemukan.', 'danger');
        }
        if (empty($antrian->kunjungan_id) || ! $antrian->kunjungan) {
            return flash('Kunjungan pasien belum didaftarkan. Silakan daftarkan kunjungan terlebih dahulu sebelum menyelesaikan pendaftaran.', 'danger');
        }
        if ($antrian->taskid <= 2) {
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
                            'kodebooking' => $this->kodebooking,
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
                            'kodebooking' => $this->kodebooking,
                            'waktu' => $t2,
                            'taskid' => 2,
                        ]));
                    }

                    $res = $api->update_antrean(new Request([
                        'kodebooking' => $this->kodebooking,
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
            $antrian->user1 = auth()->user()->id;
            if ($antrian->bridgingantrian) {
                $antrian->sync_antrian = $bpjsSynced ? 1 : 0;
            }
            $antrian->save();

            if ($bpjsWarning !== null) {
                Alert::warning(
                    'Pendaftaran Selesai (BPJS Tertunda)',
                    'Nomor antrian '.$antrian->nomorantrean.' tetap disimpan ke TaskId 3. Pengiriman ke BPJS gagal ('.$bpjsWarning.') dan dapat dilanjutkan di berikutnya.'
                );
            } else {
                Alert::success('Success', 'Nomor antrian '.$antrian->nomorantrean.' telah selesai pendaftaran.');
            }

            return redirect()->to(route('pendaftaran.rajal.index').'?tanggalperiksa='.$antrian->tanggalperiksa);
        } else {
            flash('Nomor antrian '.$antrian->nomorantrean.' sudah mendapatkan pelayanan.', 'danger');
        }
    }

    public function checkinHadir()
    {
        $now = now();
        $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
        if (! $antrian) {
            return flash('Antrian tidak ditemukan.', 'danger');
        }
        if ($antrian->taskid <= 2) {
            $bpjsSynced = ! $antrian->bridgingantrian;
            $bpjsWarning = null;

            if ($antrian->bridgingantrian) {
                try {
                    $request = new Request([
                        'kodebooking' => $this->kodebooking,
                        'waktu' => $now,
                        'taskid' => 1,
                    ]);
                    $api = new AntrianController;
                    $res = $api->update_antrean($request);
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
            $antrian->user1 = auth()->user()->id;
            if ($antrian->bridgingantrian) {
                $antrian->sync_antrian = $bpjsSynced ? 1 : 0;
            }
            $antrian->save();
            $this->antrian = $antrian->fresh();

            if ($bpjsWarning !== null) {
                $warnMsg = 'Nomor antrian '.$antrian->nomorantrean.' disimpan ke TaskId 1 (BPJS tertunda: '.$bpjsWarning.').';
                flash($warnMsg, 'warning');
                $this->dispatch('app-notify', type: 'warning', title: 'Checkin Berhasil (BPJS Tertunda)', message: $warnMsg);
            } else {
                $okMsg = 'Nomor antrian '.$antrian->nomorantrean.' berhasil checkin / hadir.';
                flash($okMsg, 'success');
                $this->dispatch('app-notify', type: 'success', title: 'Checkin Berhasil', message: $okMsg);
            }
            $this->dispatch('refreshPage');
        } else {
            flash('Nomor antrian '.$antrian->nomorantrean.' sudah mendapatkan pelayanan.', 'danger');
        }
    }

    public function panggilPendaftaran()
    {
        try {
            $now = now();
            $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
            if (! $antrian) {
                $msg = 'Antrian tidak ditemukan.';
                flash($msg, 'danger');
                $this->dispatch('app-notify', type: 'error', title: 'Gagal Panggil', message: $msg);

                return;
            }

            if ((int) $antrian->taskid > 2) {
                $msg = 'Nomor antrian '.$antrian->nomorantrean.' sudah mendapatkan pelayanan.';
                flash($msg, 'danger');
                $this->dispatch('app-notify', type: 'warning', title: 'Tidak Dapat Dipanggil', message: $msg);

                return;
            }

            $bpjsSynced = ! $antrian->bridgingantrian;
            $bpjsWarning = null;

            if ($antrian->bridgingantrian) {
                try {
                    $request = new Request([
                        'kodebooking' => $this->kodebooking,
                        'waktu' => $now,
                        'taskid' => 2,
                    ]);
                    $api = new AntrianController;
                    $res = $api->update_antrean($request);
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
            $antrian->user1 = auth()->user()->id;
            if ($antrian->bridgingantrian) {
                $antrian->sync_antrian = $bpjsSynced ? 1 : 0;
            }
            $antrian->save();

            $this->antrian = $antrian->fresh();
            if ($bpjsWarning !== null) {
                $warnMsg = 'Nomor antrian '.$antrian->nomorantrean.' dipanggil & disimpan ke TaskId 2 (BPJS tertunda: '.$bpjsWarning.').';
                flash($warnMsg, 'warning');
                $this->dispatch('app-notify', type: 'warning', title: 'Dipanggil (BPJS Tertunda)', message: $warnMsg);
            } else {
                $successMsg = 'Nomor antrian '.$antrian->nomorantrean.' berhasil dipanggil ke pendaftaran.';
                flash($successMsg, 'success');
                $this->dispatch('app-notify', type: 'success', title: 'Berhasil Dipanggil', message: $successMsg);
            }
            $this->dispatch('refreshPage');
        } catch (\Throwable $th) {
            $errMsg = 'Gagal memanggil antrian: '.$th->getMessage();
            flash($errMsg, 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Panggil', message: $errMsg);
        }
    }

    public function mount($kodebooking)
    {
        $antrian = Antrian::with(['kunjungan', 'pasien'])->firstWhere('kodebooking', $kodebooking);
        if ($antrian) {
            $this->antrian = $antrian;
            $this->kunjungan = $antrian->kunjungan;
            $this->pasien = $antrian->pasien
                ?? $antrian->kunjungan?->pasien
                ?? ($antrian->norm ? Pasien::where('norm', $antrian->norm)->first() : null);
            $this->kodebooking = $kodebooking;
            $this->antrianId = $antrian->id;
            $this->nomorkartu = $antrian->nomorkartu;
            $this->nik = $antrian->nik;
            $this->norm = $antrian->norm;
            $this->nama = $antrian->nama;
            $this->nohp = $antrian->nohp;
            $this->tanggalperiksa = $antrian->tanggalperiksa;
            $this->jenispasien = $antrian->jenispasien;
            $this->kodepoli = $antrian->kodepoli;
            $this->kodedokter = $antrian->kodedokter;
        }
    }
}
