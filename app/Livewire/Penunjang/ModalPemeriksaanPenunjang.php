<?php

namespace App\Livewire\Penunjang;

use App\Models\Antrian;
use App\Models\AsesmenRajal;
use App\Models\FileUploadPasien;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Lazy;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Lazy(bundle: true)]
class ModalPemeriksaanPenunjang extends Component
{
    use WithFileUploads;

    public Antrian $antrian;
    public ?AsesmenRajal $asesmen = null;
    public string $activeTab = 'berkas';
    public $pemeriksaan_lab, $pemeriksaan_rad, $pemeriksaan_penunjang;
    public bool $terisiDariRiwayat = false;
    public ?int $lastAsesmenId = null;
    public ?string $riwayatSumberTanggal = null;
    public ?string $riwayatSumberPetugas = null;

    public string $uploadNama = '';
    public string $uploadLabel = '';
    public $uploadFile = null;

    public ?int $previewBerkasId = null;
    public ?string $previewBerkasNama = null;
    public ?string $previewBerkasUrl = null;
    public ?string $previewBerkasType = null;

    public function mount(Antrian $antrian): void
    {
        $antrian->loadMissing('kunjungan');
        $this->antrian = $antrian;

        $currentAsesmen = AsesmenRajal::where('antrian_id', (string) $antrian->id)->first();
        $this->asesmen = $currentAsesmen;

        $sudahDiisiSaatIni = filled($currentAsesmen?->pemeriksaan_lab)
            || filled($currentAsesmen?->pemeriksaan_rad)
            || filled($currentAsesmen?->pemeriksaan_penunjang)
            || !empty($currentAsesmen?->waktu_asesmen_penunjang);

        $lastAsesmen = $this->findLastPenunjangAsesmen();
        $this->lastAsesmenId = $lastAsesmen?->id;
        if ($lastAsesmen) {
            $waktuSumber = $lastAsesmen->waktu_asesmen_penunjang
                ?? $lastAsesmen->waktu_asesmen_dokter
                ?? $lastAsesmen->waktu_asesmen_perawat
                ?? $lastAsesmen->updated_at
                ?? $lastAsesmen->created_at;
            $this->riwayatSumberTanggal = $waktuSumber
                ? Carbon::parse($waktuSumber)->format('d-m-Y H:i') . ' WIB'
                : null;
            $this->riwayatSumberPetugas = $lastAsesmen->pic_penunjang
                ?: ($lastAsesmen->pic_dokter ?: ($lastAsesmen->pic_perawat ?: null));
        }

        if ($sudahDiisiSaatIni) {
            $this->pemeriksaan_lab = $currentAsesmen?->pemeriksaan_lab;
            $this->pemeriksaan_rad = $currentAsesmen?->pemeriksaan_rad;
            $this->pemeriksaan_penunjang = $currentAsesmen?->pemeriksaan_penunjang;
            $this->terisiDariRiwayat = false;
        } elseif ($lastAsesmen) {
            $this->pemeriksaan_lab = $lastAsesmen->pemeriksaan_lab;
            $this->pemeriksaan_rad = $lastAsesmen->pemeriksaan_rad;
            $this->pemeriksaan_penunjang = $lastAsesmen->pemeriksaan_penunjang;
            $this->terisiDariRiwayat = true;
        }
    }

    protected function resolvePatientNorm(): string
    {
        return trim((string) ($this->antrian->norm ?: $this->antrian->kunjungan?->norm ?: ''));
    }

    protected function findLastPenunjangAsesmen(): ?AsesmenRajal
    {
        $norm = $this->resolvePatientNorm();
        if ($norm === '') {
            return null;
        }

        return AsesmenRajal::where('norm', $norm)
            ->where('antrian_id', '!=', (string) $this->antrian->id)
            ->when($this->antrian->kodebooking, function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('kodebooking')
                        ->orWhere('kodebooking', '!=', $this->antrian->kodebooking);
                });
            })
            ->where(function ($query) {
                $query->where(fn ($q) => $q->whereNotNull('pemeriksaan_lab')->where('pemeriksaan_lab', '!=', ''))
                    ->orWhere(fn ($q) => $q->whereNotNull('pemeriksaan_rad')->where('pemeriksaan_rad', '!=', ''))
                    ->orWhere(fn ($q) => $q->whereNotNull('pemeriksaan_penunjang')->where('pemeriksaan_penunjang', '!=', ''));
            })
            ->orderByDesc('id')
            ->first();
    }

    public function switchTab(string $tab): void
    {
        if (in_array($tab, ['laboratorium', 'radiologi', 'penunjang', 'berkas'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function muatDariRiwayat(): void
    {
        $lastAsesmen = $this->findLastPenunjangAsesmen();
        if (!$lastAsesmen) {
            $this->dispatch('app-notify', type: 'warning', title: 'Riwayat Tidak Ditemukan', message: 'Pasien belum memiliki riwayat expertise penunjang sebelumnya.');
            return;
        }

        $this->pemeriksaan_lab = $lastAsesmen->pemeriksaan_lab;
        $this->pemeriksaan_rad = $lastAsesmen->pemeriksaan_rad;
        $this->pemeriksaan_penunjang = $lastAsesmen->pemeriksaan_penunjang;
        $this->terisiDariRiwayat = true;
        $this->dispatch('app-notify', type: 'info', title: 'Riwayat Dimuat', message: 'Expertise penunjang diisi dari riwayat kunjungan sebelumnya. Silakan sesuaikan lalu simpan.');
    }

    public function kosongkanForm(): void
    {
        $this->pemeriksaan_lab = null;
        $this->pemeriksaan_rad = null;
        $this->pemeriksaan_penunjang = null;
        $this->terisiDariRiwayat = false;
        $this->dispatch('app-notify', type: 'info', title: 'Form Dikosongkan', message: 'Isian expertise penunjang telah dikosongkan.');
    }

    public function simpanExpertise(): void
    {
        try {
            $this->antrian->loadMissing('kunjungan');
            $kunjungan = $this->antrian->kunjungan;
            if (!$kunjungan) {
                $pesan = 'Kunjungan pasien belum tersedia.';
                flash($pesan, 'danger');
                $this->dispatch('app-notify', type: 'error', title: 'Gagal Menyimpan', message: $pesan);
                return;
            }

            $user = auth()->user();
            $asesmen = AsesmenRajal::updateOrCreate([
                'antrian_id' => $this->antrian->id,
                'kodebooking' => $this->antrian->kodebooking,
                'kunjungan_id' => $kunjungan->id,
                'kodekunjungan' => $kunjungan->kode,
            ], [
                'pemeriksaan_lab' => filled($this->pemeriksaan_lab) ? trim((string) $this->pemeriksaan_lab) : null,
                'pemeriksaan_rad' => filled($this->pemeriksaan_rad) ? trim((string) $this->pemeriksaan_rad) : null,
                'pemeriksaan_penunjang' => filled($this->pemeriksaan_penunjang) ? trim((string) $this->pemeriksaan_penunjang) : null,
                'waktu_asesmen_penunjang' => now(),
                'pic_penunjang' => $user?->name,
                'user_penunjang' => $user?->id,
                'counter' => $kunjungan->counter,
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'tgl_lahir' => $kunjungan->tgl_lahir,
                'gender' => $kunjungan->gender,
            ]);

            $this->asesmen = $asesmen;
            $this->terisiDariRiwayat = false;

            $pesan = 'Expertise laboratorium, radiologi, & penunjang lainnya berhasil disimpan.';
            flash($pesan, 'success');
            $this->dispatch('app-notify', type: 'success', title: 'Berhasil', message: $pesan);
        } catch (\Throwable $th) {
            $pesan = 'Gagal menyimpan expertise penunjang: ' . $th->getMessage();
            flash($pesan, 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Menyimpan', message: $pesan);
        }
    }

    public function simpanBerkas(): void
    {
        try {
            $validated = $this->validate([
                'uploadNama' => ['required', 'string', 'max:255'],
                'uploadLabel' => ['nullable', 'string', 'max:100'],
                'uploadFile' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:10240'],
            ], [
                'uploadNama.required' => 'Nama berkas wajib diisi.',
                'uploadFile.required' => 'File berkas wajib dipilih.',
                'uploadFile.mimes' => 'Format file harus PDF, JPG, JPEG, PNG, WEBP, DOC, atau DOCX.',
                'uploadFile.max' => 'Ukuran file maksimal 10 MB.',
            ]);

            $this->antrian->loadMissing('kunjungan');
            $kunjungan = $this->antrian->kunjungan;
            $norm = $this->resolvePatientNorm();

            $ext = strtolower($this->uploadFile->getClientOriginalExtension() ?: 'file');
            $safeName = Str::slug(pathinfo($validated['uploadNama'], PATHINFO_FILENAME)) ?: 'berkas';
            $filename = now()->format('YmdHis') . '_' . Str::random(6) . '_' . $safeName . '.' . $ext;
            $storedPath = $this->uploadFile->storeAs('file-upload-pasien', $filename, 'public');

            FileUploadPasien::create([
                'kunjungan_id' => $kunjungan?->id,
                'kodekunjungan' => $kunjungan?->kode ?: null,
                'kodebooking' => $this->antrian->kodebooking ?: ($kunjungan?->kode ?: null),
                'antrian_id' => $this->antrian->id,
                'norm' => $norm !== '' ? $norm : null,
                'namapasien' => $kunjungan?->nama ?: ($this->antrian->nama ?: '-'),
                'nama' => $validated['uploadNama'],
                'label' => $validated['uploadLabel'] !== '' ? $validated['uploadLabel'] : null,
                'type' => $ext,
                'fileurl' => $storedPath,
            ]);

            $this->reset(['uploadNama', 'uploadLabel', 'uploadFile']);
            $this->resetValidation(['uploadNama', 'uploadLabel', 'uploadFile']);

            $pesan = 'Berkas penunjang pasien berhasil diunggah.';
            flash($pesan, 'success');
            $this->dispatch('app-notify', type: 'success', title: 'Berhasil', message: $pesan);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?: 'Periksa kembali isian unggah berkas.';
            $this->dispatch('app-notify', type: 'warning', title: 'Validasi Gagal', message: $firstError);
            throw $e;
        } catch (\Throwable $th) {
            $pesan = 'Gagal mengunggah berkas: ' . $th->getMessage();
            flash($pesan, 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Mengunggah', message: $pesan);
        }
    }

    public function hapusBerkas(int $id): void
    {
        try {
            $item = FileUploadPasien::findOrFail($id);
            if (! $this->berkasMilikPasien($item)) {
                $pesan = 'Anda tidak memiliki akses untuk menghapus berkas ini.';
                flash($pesan, 'danger');
                $this->dispatch('app-notify', type: 'error', title: 'Akses Ditolak', message: $pesan);
                return;
            }

            if ($item->fileurl && ! Str::startsWith((string) $item->fileurl, ['http://', 'https://'])) {
                Storage::disk('public')->delete($item->fileurl);
            }
            if ($this->previewBerkasId === $item->id) {
                $this->tutupPreviewBerkas();
            }
            $item->delete();

            $pesan = 'Berkas pasien berhasil dihapus.';
            flash($pesan, 'success');
            $this->dispatch('app-notify', type: 'success', title: 'Dihapus', message: $pesan);
        } catch (\Throwable $th) {
            $pesan = 'Gagal menghapus berkas: ' . $th->getMessage();
            flash($pesan, 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Menghapus', message: $pesan);
        }
    }

    public function lihatBerkas(int $id): void
    {
        $item = FileUploadPasien::findOrFail($id);
        if (! $this->berkasMilikPasien($item)) {
            $pesan = 'Anda tidak memiliki akses untuk melihat berkas ini.';
            flash($pesan, 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Akses Ditolak', message: $pesan);
            return;
        }

        if ($this->previewBerkasId === $item->id) {
            $this->tutupPreviewBerkas();
            return;
        }

        $this->previewBerkasId = $item->id;
        $this->previewBerkasNama = (string) $item->nama;
        $this->previewBerkasUrl = $item->resolvedFileUrl();
        $this->previewBerkasType = strtolower((string) ($item->type ?? ''));
    }

    public function tutupPreviewBerkas(): void
    {
        $this->reset(['previewBerkasId', 'previewBerkasNama', 'previewBerkasUrl', 'previewBerkasType']);
    }

    protected function berkasMilikPasien(FileUploadPasien $item): bool
    {
        $norm = $this->resolvePatientNorm();
        if ($norm !== '' && (string) $item->norm === $norm) {
            return true;
        }

        $kunjunganId = $this->antrian->kunjungan_id ?? $this->antrian->kunjungan?->id;
        if ($kunjunganId && (int) $item->kunjungan_id === (int) $kunjunganId) {
            return true;
        }

        if ($this->antrian->id && (int) $item->antrian_id === (int) $this->antrian->id) {
            return true;
        }

        return $this->antrian->kodebooking && (string) $item->kodebooking === (string) $this->antrian->kodebooking;
    }

    public function render()
    {
        $this->antrian->loadMissing('kunjungan');
        $norm = $this->resolvePatientNorm();
        $kunjunganId = $this->antrian->kunjungan_id ?? $this->antrian->kunjungan?->id;
        $kodeKunjungan = $this->antrian->kunjungan?->kode;
        $kodeBooking = $this->antrian->kodebooking;

        $berkasPasiens = FileUploadPasien::query()
            ->where(function ($q) use ($norm, $kunjunganId, $kodeKunjungan, $kodeBooking) {
                $hasCondition = false;
                if ($norm !== '') {
                    $q->where('norm', $norm);
                    $hasCondition = true;
                }
                if ($kunjunganId) {
                    $hasCondition ? $q->orWhere('kunjungan_id', $kunjunganId) : $q->where('kunjungan_id', $kunjunganId);
                    $hasCondition = true;
                }
                if ($kodeKunjungan) {
                    $hasCondition ? $q->orWhere('kodekunjungan', $kodeKunjungan) : $q->where('kodekunjungan', $kodeKunjungan);
                    $hasCondition = true;
                }
                if ($kodeBooking) {
                    $hasCondition ? $q->orWhere('kodebooking', $kodeBooking) : $q->where('kodebooking', $kodeBooking);
                    $hasCondition = true;
                }
                if (! $hasCondition) {
                    $q->whereRaw('1 = 0');
                }
            })
            ->orderByDesc('created_at')
            ->get();

        return view('livewire.penunjang.modal-pemeriksaan-penunjang', [
            'berkasPasiens' => $berkasPasiens,
        ]);
    }
}
