<?php

namespace App\Livewire\Rajal;

use App\Http\Controllers\AntrianController;
use App\Models\Antrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;

class PemeriksaanRajalProses extends Component
{
    use WithPagination;
    public $kunjungan;
    public $antrianId, $kodebooking, $nomorkartu, $nik, $norm, $nama, $nohp, $tanggalperiksa, $kodepoli, $kodedokter, $jenispasien;
    public $kunjunganId, $tgl_lahir, $gender, $hakkelas, $jenispeserta, $kodekunjungan, $counter, $jaminan, $unit, $dokter, $caramasuk, $diagAwal, $jenisKunjungan;
    public $antrian, $pasien;
    public $polikliniks, $dokters, $jaminans;
    public $openmodalCppt = false;
    public $openmodalLayanan = false;
    public $openmodalAsesmenRajal = false;
    public $openmodalPerawat = false;
    public $openmodalDokter = false;
    protected $listeners = ['modalCppt', 'modalAsesmenRajal',  'modalPemeriksaanPerawat', 'modalPemeriksaanDokter', 'refreshPage' => '$refresh'];

    public function render()
    {
        return view('livewire.rajal.pemeriksaan-rajal-proses')->title('Pemeriksaan Dokter ' . $this->antrian->nama);
    }

    protected function notify(string $message, string $flashClass = 'info', ?string $title = null): void
    {
        flash($message, $flashClass);

        $toastType = match ($flashClass) {
            'danger' => 'error',
            'warning' => 'warning',
            'success' => 'success',
            default => 'info',
        };

        $defaultTitle = match ($toastType) {
            'error' => 'Gagal',
            'warning' => 'Peringatan',
            'success' => 'Berhasil',
            default => 'Informasi',
        };

        $this->dispatch(
            'app-notify',
            type: $toastType,
            title: $title ?? $defaultTitle,
            message: $message,
        );
    }

    protected function ensureAuthorized(): bool
    {
        $user = auth()->user();
        if (!$user || !$user->hasAnyPermission(['rajal-pemeriksaan'])) {
            $this->notify('Anda tidak memiliki izin untuk melakukan aksi ini.', 'danger', 'Akses Ditolak');
            return false;
        }

        return true;
    }

    protected function panggilPemeriksaanDokter(int $panggil): void
    {
        if (!$this->ensureAuthorized()) {
            return;
        }

        try {
            $now = now();
            $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
            if (!$antrian) {
                $this->notify('Antrian tidak ditemukan.', 'danger');
                return;
            }

            if ((int) $antrian->taskid <= 4) {
                $needSendTask4 = empty($antrian->taskid4) || (int) $antrian->taskid < 4;

                if ($needSendTask4) {
                    if (!empty($antrian->taskid3)) {
                        $t3 = \Carbon\Carbon::parse($antrian->taskid3, 'Asia/Jakarta');
                        if ($now->lessThanOrEqualTo($t3)) {
                            $now = $t3->copy()->addSeconds(5);
                        }
                    }
                    $antrian->taskid = 4;
                    $antrian->taskid4 = $now;
                }

                $antrian->panggil = $panggil;
                $antrian->user3 = auth()->id();
                $antrian->update();

                $bpjsWarning = null;
                if ($antrian->bridgingantrian && $needSendTask4) {
                    try {
                        $request = new Request([
                            'kodebooking' => $this->kodebooking,
                            'waktu' => $antrian->taskid4,
                            'taskid' => 4,
                        ]);
                        $api = new AntrianController();
                        $res = $api->update_antrean($request);
                        $code = $res->metadata->code ?? 500;
                        $message = $res->metadata->message ?? 'Gagal update TaskId 4 ke BPJS';
                        if ($code != 200 && $message !== 'TaskId=4 sudah ada') {
                            $bpjsWarning = $message;
                        }
                    } catch (\Throwable $e) {
                        $bpjsWarning = 'Gagal menghubungi BPJS: ' . $e->getMessage();
                    }
                }

                $this->antrian = $antrian->fresh([
                    'pasien' => fn($q) => $q->withCount('kunjungans'),
                    'kunjungan' => fn($q) => $q->withCount('layanans')->with(['spriAsal', 'suratKontrol']),
                    'asesmenrajal',
                    'spri',
                ]);

                if ($bpjsWarning) {
                    $this->notify('Nomor antrian ' . $antrian->nomorantrean . ' dipanggil (lokal), namun BPJS merespons: ' . $bpjsWarning, 'warning', 'Peringatan BPJS');
                } else {
                    $this->notify('Nomor antrian ' . $antrian->nomorantrean . ' dipanggil.', 'success');
                }
            } else {
                $this->notify('Nomor antrian ' . $antrian->nomorantrean . ' sudah mendapatkan pelayanan.', 'danger');
            }
        } catch (\Throwable $e) {
            $this->notify('Gagal memanggil antrian: ' . $e->getMessage(), 'danger', 'Terjadi Kesalahan');
        }

        $this->dispatch('refreshPage');
    }

    public function panggilPemeriksaanMute()
    {
        $this->panggilPemeriksaanDokter(1);
    }

    public function panggilPemeriksaan()
    {
        $this->panggilPemeriksaanDokter(0);
    }
    protected function completeTask5AndCloseKunjungan(int $panggil, int $status, string $successMessage)
    {
        if (!$this->ensureAuthorized()) {
            return null;
        }

        try {
            $now = now();
            $antrian = Antrian::firstWhere('kodebooking', $this->kodebooking);
            if (!$antrian) {
                $this->notify('Antrian tidak ditemukan.', 'danger');
                return null;
            }

            if ((int) $antrian->taskid <= 4) {
                $hasResep = $antrian->resepobat()->exists() || $antrian->resepobatdetails()->exists();
                $hasRacikan = $antrian->resepobatdetails()->where('is_racikan', true)->exists();
                $jenisResepBpjs = !$hasResep
                    ? 'Tidak ada'
                    : ($hasRacikan ? 'Racikan' : 'Non racikan');

                // Pengaman: pastikan TaskId 4 sudah terisi secara kronologis sebelum TaskId 5
                $needSendTask4 = false;
                if (empty($antrian->taskid4) || (int) $antrian->taskid < 4) {
                    $t3 = !empty($antrian->taskid3) ? \Carbon\Carbon::parse($antrian->taskid3, 'Asia/Jakarta') : null;
                    $t4 = $now->copy()->subSeconds(30);
                    if ($t3 && $t4->lessThanOrEqualTo($t3)) {
                        $t4 = $t3->copy()->addSeconds(10);
                    }
                    if ($now->lessThanOrEqualTo($t4)) {
                        $now = $t4->copy()->addSeconds(10);
                    }
                    $antrian->taskid4 = $t4;
                    $needSendTask4 = true;
                } elseif ($now->lessThanOrEqualTo(\Carbon\Carbon::parse($antrian->taskid4, 'Asia/Jakarta'))) {
                    $now = \Carbon\Carbon::parse($antrian->taskid4, 'Asia/Jakarta')->addSeconds(5);
                }

                if ($antrian->bridgingantrian) {
                    $api = new AntrianController();
                    if ($needSendTask4) {
                        $api->update_antrean(new Request([
                            'kodebooking' => $this->kodebooking,
                            'waktu' => $antrian->taskid4,
                            'taskid' => 4,
                        ]));
                    }
                    $request = new Request([
                        'kodebooking' => $this->kodebooking,
                        'waktu' => $now,
                        'taskid' => 5,
                        'jenisresep' => $jenisResepBpjs,
                    ]);
                    $res = $api->update_antrean($request);
                    if (($res->metadata->code ?? 500) != 200 && ($res->metadata->message ?? '') != "TaskId=5 sudah ada") {
                        $this->notify($res->metadata->message ?? 'Gagal kirim TaskId 5 ke BPJS', 'danger', 'Gagal Update BPJS');
                        return null;
                    }
                }

                $antrian->taskid = 5;
                $antrian->taskid5 = $now;
                $antrian->jenisresep = $jenisResepBpjs;
                $antrian->panggil = $panggil;
                $antrian->status = $status;
                $antrian->user3 = auth()->id();
                $antrian->update();

                if ($antrian->kunjungan) {
                    $kunjunganData = [
                        'status' => 2,
                        'tgl_pulang' => $antrian->kunjungan->tgl_pulang ?? $now,
                        'user3' => auth()->id(),
                    ];
                    if (Schema::hasColumn('kunjungans', 'status_pulang')) {
                        $kunjunganData['status_pulang'] = $antrian->kunjungan->status_pulang ?? '1';
                    }
                    $antrian->kunjungan->update($kunjunganData);
                }

                $this->notify('Nomor antrian ' . $antrian->nomorantrean . ' ' . $successMessage, 'success');
                return redirect()->to(route('pemeriksaan.rajal.index') . "?tanggalperiksa=" . $antrian->tanggalperiksa . "&jadwal=" . $antrian->jadwal_id);
            }

            $this->notify('Nomor antrian ' . $antrian->nomorantrean . ' sudah mendapatkan obat.', 'warning', 'Sudah Diproses');
            $this->dispatch('refreshPage');
            return null;
        } catch (\Throwable $e) {
            $this->notify('Gagal memproses penyelesaian pelayanan: ' . $e->getMessage(), 'danger', 'Terjadi Kesalahan');
            return null;
        }
    }

    public function selesaiPelayanan()
    {
        return $this->completeTask5AndCloseKunjungan(1, 1, 'telah selesai pelayanan.');
    }

    public function lanjutFarmasi()
    {
        return $this->completeTask5AndCloseKunjungan(0, 0, 'telah dilanjutkan ke farmasi.');
    }
    public function modalCppt()
    {
        $this->openmodalCppt = $this->openmodalCppt ? false : true;
    }
    public function modalLayanan()
    {
        $this->openmodalLayanan = $this->openmodalLayanan ? false : true;
    }
    public function modalAsesmenRajal()
    {
        $this->openmodalAsesmenRajal = $this->openmodalAsesmenRajal ? false : true;
    }
    public function modalPemeriksaanPerawat()
    {
        $this->openmodalPerawat = $this->openmodalPerawat ? false : true;
    }
    public function modalPemeriksaanDokter()
    {
        $this->openmodalDokter =  $this->openmodalDokter ? false : true;
    }
    public function mount($kodebooking)
    {
        $antrian = Antrian::with([
            'pasien' => fn($q) => $q->withCount('kunjungans'),
            'kunjungan' => fn($q) => $q->withCount('layanans')->with(['spriAsal', 'suratKontrol']),
            'asesmenrajal',
            'spri',
        ])
            ->where('kodebooking', $kodebooking)
            ->first();
        if ($antrian) {
            $this->kunjungan = $antrian->kunjungan;
            $this->antrian = $antrian;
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
            $this->pasien =  $antrian->pasien;
            $this->openmodalCppt = true;
        } else {
            flash('Antrian tidak ditemukan.', 'danger');
            return redirect()->route('pendaftaran.rajal.index');
        }
    }
}
