<?php

namespace App\Livewire\Concerns;

use App\Models\Antrian;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

trait HandlesHasilUploadModal
{
    use WithFileUploads;
    use WithPagination;

    public $pasien;

    public $id;

    public $nik;

    public $nama;

    public $nomorkartu;

    public $norm;

    public $tanggal;

    public $pemeriksaan;

    public $hasil;

    public $pic;

    public $user;

    public $file;

    public $fileurl;

    public $filename;

    public $form = false;

    public $lihat = false;

    public $idLihat = false;

    public bool $embedded = false;

    abstract protected function hasilModelClass(): string;

    abstract protected function hasilStorageFolder(): string;

    abstract protected function hasilFilePrefix(): string;

    public function lihatFile($id)
    {
        if ($this->lihat && (string) $this->idLihat === (string) $id) {
            $this->lihat = false;
            $this->idLihat = null;

            return;
        }

        $this->lihat = true;
        $this->idLihat = $id;
    }

    public function hapus($id)
    {
        $modelClass = $this->hasilModelClass();
        $record = $modelClass::find($id);
        if (! $record) {
            flash('Data tidak ditemukan.', 'danger');

            return;
        }

        $record->delete();
        if ((string) $this->idLihat === (string) $id) {
            $this->lihat = false;
            $this->idLihat = null;
        }
        flash('Data Berhasil Dihapus', 'success');
    }

    public function edit($id)
    {
        if ($this->form && (string) $this->id === (string) $id) {
            $this->form = false;

            return;
        }

        $modelClass = $this->hasilModelClass();
        $record = $modelClass::find($id);
        if (! $record) {
            flash('Data tidak ditemukan.', 'danger');

            return;
        }

        $this->form = true;
        $this->id = $record->id;
        $this->nik = $record->nik;
        $this->nama = $record->nama;
        $this->nomorkartu = $record->nomorkartu;
        $this->norm = $record->norm;
        $this->tanggal = $record->tanggal;
        $this->pemeriksaan = $record->pemeriksaan;
        $this->hasil = $record->hasil;
        $this->pic = $record->pic;
        $this->user = $record->user;
        $this->file = null;
        $this->filename = $record->filename;
        $this->fileurl = $record->fileurl;
    }

    public function store()
    {
        $this->validate([
            'tanggal' => 'required|date',
            'pemeriksaan' => 'required',
            'hasil' => 'required',
            'file' => 'nullable|file|max:10240',
        ]);

        try {
            $folder = $this->hasilStorageFolder();
            $prefix = $this->hasilFilePrefix();

            if ($this->file && is_object($this->file)) {
                $safeNama = str_replace(['/', '\\', '?', '#', '%'], '_', (string) $this->nama);
                $ext = $this->file->getClientOriginalExtension();
                $filename = $this->norm.'_'.$safeNama.'_'.$prefix.'_'.$this->tanggal.now()->format('dmY_His').($ext ? '.'.$ext : '');
                $this->file->storeAs($folder, $filename, 'public');
                $this->filename = $filename;
                $this->fileurl = asset('storage/'.$folder.'/'.rawurlencode($filename));
            }

            $payload = [
                'nama' => $this->nama,
                'norm' => $this->norm,
                'nik' => $this->nik,
                'nomorkartu' => $this->nomorkartu,
                'tanggal' => $this->tanggal,
                'filename' => $this->filename ?? '',
                'fileurl' => $this->fileurl ?? '',
                'pemeriksaan' => $this->pemeriksaan,
                'hasil' => $this->hasil,
                'user' => auth()->user()->id,
                'pic' => auth()->user()->name,
            ];

            $modelClass = $this->hasilModelClass();
            if (! $this->id) {
                $modelClass::create($payload);
            } else {
                $record = $modelClass::find($this->id);
                if (! $record) {
                    flash('Data tidak ditemukan.', 'danger');

                    return;
                }
                $record->update($payload);
            }

            $this->file = null;
            $this->form = false;
            flash('Data Berhasil Disimpan '.$this->fileurl, 'success');
        } catch (\Throwable $th) {
            flash('Mohon maaf ! '.$th->getMessage(), 'danger');
        }
    }

    public function tambahLab()
    {
        if ($this->form) {
            $this->form = false;

            return;
        }

        $this->reset(['id', 'tanggal', 'pemeriksaan', 'hasil', 'file', 'fileurl', 'filename']);
        $this->form = true;
    }

    public function mount(?Antrian $antrian = null, ?Kunjungan $kunjungan = null)
    {
        $kunjungan = $kunjungan ?? $antrian?->kunjungan;
        $source = $kunjungan ?? $antrian;
        $pasien = $source?->pasien ?? $antrian?->pasien;
        $this->pasien = $pasien;
        if ($pasien) {
            $this->norm = $pasien->norm;
            $this->nik = $pasien->nik;
            $this->nomorkartu = $pasien->nomorkartu;
            $this->nama = $pasien->nama;
        } elseif ($source) {
            $this->norm = $source->norm ?? $antrian?->norm;
            $this->nik = $source->nik ?? $antrian?->nik;
            $this->nomorkartu = $source->nomorkartu ?? $antrian?->nomorkartu;
            $this->nama = $source->nama ?? $antrian?->nama;
        }
    }

    public function resolveFileUrl($item): ?string
    {
        $folder = $this->hasilStorageFolder();
        $filename = ltrim(trim((string) ($item->filename ?? '')), '/');
        $rawFileUrl = trim((string) ($item->fileurl ?? ''));

        if ($filename !== '' && Storage::disk('public')->exists($folder.'/'.$filename)) {
            return asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        if ($filename !== '' && Storage::disk('public')->exists('public/'.$folder.'/'.$filename)) {
            return asset('storage/public/'.$folder.'/'.rawurlencode($filename));
        }

        if ($rawFileUrl !== '') {
            $normalizedUrl = str_replace('/public/storage/', '/storage/', $rawFileUrl);
            $normalizedUrl = str_replace(' ', '%20', $normalizedUrl);

            if (! app()->runningInConsole() && request()) {
                $parsed = parse_url($normalizedUrl);
                $reqHost = preg_replace('/^www\./i', '', (string) request()->getHost());
                $urlHost = preg_replace('/^www\./i', '', (string) ($parsed['host'] ?? ''));

                if ($urlHost !== '' && strcasecmp($reqHost, $urlHost) === 0) {
                    $path = $parsed['path'] ?? '';
                    $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';

                    return request()->getSchemeAndHttpHost().$path.$query;
                }
            }

            return $normalizedUrl;
        }

        if ($filename !== '') {
            return asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        return null;
    }

    public function isImageFile($item, ?string $url = null): bool
    {
        $source = (string) ($item->filename ?: parse_url((string) $url, PHP_URL_PATH));
        $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true);
    }

    protected function fetchPaginatedHasil()
    {
        $norm = trim((string) ($this->pasien?->norm ?? $this->norm ?? ''));
        $nik = trim((string) ($this->pasien?->nik ?? $this->nik ?? ''));
        $nomorkartu = trim((string) ($this->pasien?->nomorkartu ?? $this->nomorkartu ?? ''));

        $normVariants = [];
        if ($norm !== '' && $norm !== '-') {
            $normVariants[] = $norm;
            if (ctype_digit($norm)) {
                $unpadded = ltrim($norm, '0') ?: '0';
                $normVariants[] = $unpadded;
                $normVariants[] = str_pad($unpadded, 6, '0', STR_PAD_LEFT);
            }
            $normVariants = array_values(array_unique($normVariants));
        }

        if (empty($normVariants) && ($nik === '' || $nik === '-') && ($nomorkartu === '' || $nomorkartu === '-')) {
            return collect();
        }

        $modelClass = $this->hasilModelClass();

        return $modelClass::where(function ($query) use ($normVariants, $nik, $nomorkartu) {
            if (! empty($normVariants)) {
                $query->whereIn('norm', $normVariants);
            }
            if ($nik !== '' && $nik !== '-') {
                $query->orWhere('nik', $nik);
            }
            if ($nomorkartu !== '' && $nomorkartu !== '-') {
                $query->orWhere('nomorkartu', $nomorkartu);
            }
        })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10, ['*'], $this->hasilStorageFolder().'_page');
    }
}
