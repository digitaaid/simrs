<?php

namespace App\Livewire\Aplikasi;

use App\Exports\PengaturanAplikasiExport;
use App\Imports\PengaturanAplikasiImport;
use App\Models\Pengaturan;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class PengaturanAplikasiIndex extends Component
{
    use WithFileUploads;

    public $pengaturan;
    public $formImport = false;
    public $fileImport;

    public $nama;
    public $nama_panjang;
    public $badan_hukum;
    public $kode_faskes;
    public $no_izin_sarana;
    public $tagline;
    public $alamat;
    public $alamat_baris_2;
    public $kota;
    public $telepon;
    public $whatsapp;
    public $email;
    public $website;
    public $kop_baris_kontak;
    public bool $landing_page_aktif = true;

    public $logo_icon;
    public $logo_kop;
    public $logo_karcis;
    public $auth_img;
    public $anjungan_color;
    public $anjungan_qr;
    public $anjungan_img_info;

    public function import()
    {
        try {
            $this->validate([
                'fileImport' => 'required|mimes:xlsx',
            ]);
            Excel::import(new PengaturanAplikasiImport, $this->fileImport->getRealPath());
            Pengaturan::clearCache();
            flash('Import pengaturan berhasil.', 'success');
            $this->dispatch('app-notify', type: 'success', message: 'Import pengaturan berhasil.');
            $this->formImport = false;
            $this->fileImport = null;

            return redirect()->route('pengaturan.aplikasi.index');
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?: 'File import tidak valid.';
            flash($msg, 'danger');
            $this->dispatch('app-notify', type: 'error', message: $msg);
            throw $e;
        } catch (\Throwable $th) {
            flash('Mohon maaf gagal import: ' . $th->getMessage(), 'danger');
            $this->dispatch('app-notify', type: 'error', message: 'Gagal import: ' . $th->getMessage());
        }
    }

    public function export()
    {
        try {
            $time = now()->format('Y-m-d');

            return Excel::download(new PengaturanAplikasiExport, 'pengaturanaplikasi_backup_' . $time . '.xlsx');
        } catch (\Throwable $th) {
            flash('Mohon maaf gagal export: ' . $th->getMessage(), 'danger');
            $this->dispatch('app-notify', type: 'error', message: 'Gagal export: ' . $th->getMessage());
        }
    }

    public function openFormImport()
    {
        $this->formImport = ! $this->formImport;
    }

    public function mount()
    {
        $this->pengaturan = Pengaturan::first();
        if ($this->pengaturan) {
            $this->nama = $this->pengaturan->nama;
            $this->nama_panjang = $this->pengaturan->nama_panjang;
            $this->badan_hukum = $this->pengaturan->badan_hukum;
            $this->kode_faskes = $this->pengaturan->kode_faskes;
            $this->no_izin_sarana = $this->pengaturan->no_izin_sarana;
            $this->tagline = $this->pengaturan->tagline;
            $this->alamat = $this->pengaturan->alamat;
            $this->alamat_baris_2 = $this->pengaturan->alamat_baris_2;
            $this->kota = $this->pengaturan->kota;
            $this->telepon = $this->pengaturan->telepon;
            $this->whatsapp = $this->pengaturan->whatsapp;
            $this->email = $this->pengaturan->email;
            $this->website = $this->pengaturan->website;
            $this->kop_baris_kontak = $this->pengaturan->kop_baris_kontak;
            $this->landing_page_aktif = (bool) ($this->pengaturan->landing_page_aktif ?? true);

            $this->logo_icon = $this->pengaturan->logo_icon;
            $this->logo_kop = $this->pengaturan->logo_kop;
            $this->logo_karcis = $this->pengaturan->logo_karcis;
            $this->auth_img = $this->pengaturan->auth_img;
            $this->anjungan_color = $this->pengaturan->anjungan_color;
            $this->anjungan_qr = $this->pengaturan->anjungan_qr;
            $this->anjungan_img_info = $this->pengaturan->anjungan_img_info;
        }
    }

    public function render()
    {
        return view('livewire.aplikasi.pengaturan-aplikasi-index')->title('Pengaturan Aplikasi & Profil Klinik');
    }

    public function getImageUrl(?string $filename): ?string
    {
        return Pengaturan::resolveImageUrl($filename);
    }

    public function getPreviewKopKontakProperty(): string
    {
        $override = trim((string) ($this->kop_baris_kontak ?? ''));
        if ($override !== '') {
            return $override;
        }

        $parts = [];
        $website = trim((string) ($this->website ?? ''));
        if ($website !== '') {
            $parts[] = preg_replace('#^https?://#i', '', $website);
        }

        $wa = trim((string) ($this->whatsapp ?? ''));
        $telp = trim((string) ($this->telepon ?? ''));
        if ($wa !== '') {
            $parts[] = $wa . ' (Whatsapp)';
        } elseif ($telp !== '') {
            $parts[] = 'Telp. ' . $telp;
        }

        $email = trim((string) ($this->email ?? ''));
        if ($email !== '' && count($parts) < 2) {
            $parts[] = $email;
        }

        return implode(' - ', $parts);
    }

    protected function uploadImage(string $field, string $prefix, ?string $oldFilename = null): ?string
    {
        $value = $this->{$field};
        if ($value instanceof TemporaryUploadedFile) {
            $ext = strtolower($value->getClientOriginalExtension() ?: 'png');
            $filename = $prefix . '_' . time() . '.' . $ext;
            $value->storeAs(Pengaturan::IMAGE_DIRECTORY, $filename, Pengaturan::IMAGE_DISK);

            if ($oldFilename && $oldFilename !== $filename) {
                Storage::disk(Pengaturan::IMAGE_DISK)->delete(Pengaturan::IMAGE_DIRECTORY . '/' . $oldFilename);
                $legacyPath = public_path(Pengaturan::IMAGE_DIRECTORY . DIRECTORY_SEPARATOR . $oldFilename);
                if (File::exists($legacyPath)) {
                    File::delete($legacyPath);
                }
            }

            return $filename;
        }

        return is_string($value) ? $value : $oldFilename;
    }

    public function store()
    {
        $rules = [
            'nama' => 'required|string|max:255',
            'nama_panjang' => 'nullable|string|max:255',
            'badan_hukum' => 'nullable|string|max:255',
            'kode_faskes' => 'nullable|string|max:50',
            'no_izin_sarana' => 'nullable|string|max:100',
            'tagline' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'alamat_baris_2' => 'nullable|string|max:255',
            'kota' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'kop_baris_kontak' => 'nullable|string|max:255',
            'landing_page_aktif' => 'boolean',
            'anjungan_color' => 'nullable|string|max:50',
        ];

        $imageFields = [
            'logo_icon' => 'logo_icon',
            'logo_kop' => 'logo_kop',
            'logo_karcis' => 'logo_karcis',
            'auth_img' => 'auth_img',
            'anjungan_qr' => 'anjungan_qr',
            'anjungan_img_info' => 'anjungan_img_info',
        ];

        foreach ($imageFields as $field => $prefix) {
            if ($this->{$field} instanceof TemporaryUploadedFile) {
                $rules[$field] = 'file|mimes:png,jpg,jpeg,webp,gif,svg|max:2048';
            }
        }

        try {
            $this->validate($rules);

            $pengaturan = Pengaturan::first();
            foreach ($imageFields as $field => $prefix) {
                $oldFilename = $pengaturan ? $pengaturan->{$field} : null;
                $this->{$field} = $this->uploadImage($field, $prefix, $oldFilename);
            }

            $data = [
                'nama' => $this->nama,
                'nama_panjang' => $this->nama_panjang,
                'badan_hukum' => $this->badan_hukum,
                'kode_faskes' => $this->kode_faskes,
                'no_izin_sarana' => $this->no_izin_sarana,
                'tagline' => $this->tagline,
                'alamat' => $this->alamat,
                'alamat_baris_2' => $this->alamat_baris_2,
                'kota' => $this->kota,
                'telepon' => $this->telepon,
                'whatsapp' => $this->whatsapp,
                'email' => $this->email,
                'website' => $this->website,
                'kop_baris_kontak' => $this->kop_baris_kontak,
                'landing_page_aktif' => (bool) $this->landing_page_aktif,
                'logo_icon' => $this->logo_icon,
                'logo_kop' => $this->logo_kop,
                'logo_karcis' => $this->logo_karcis,
                'auth_img' => $this->auth_img,
                'anjungan_color' => $this->anjungan_color,
                'anjungan_qr' => $this->anjungan_qr,
                'anjungan_img_info' => $this->anjungan_img_info,
            ];

            if ($pengaturan) {
                $pengaturan->update($data);
            } else {
                Pengaturan::create($data);
            }

            Pengaturan::clearCache();
            flash('Pengaturan aplikasi & profil klinik berhasil disimpan.', 'success');
            $this->dispatch('app-notify', type: 'success', message: 'Pengaturan aplikasi & profil klinik berhasil disimpan.');

            return redirect()->route('pengaturan.aplikasi.index');
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?: 'Periksa kembali input pengaturan yang belum valid.';
            flash($msg, 'danger');
            $this->dispatch('app-notify', type: 'error', message: $msg);
            throw $e;
        } catch (\Throwable $th) {
            flash('Gagal menyimpan pengaturan: ' . $th->getMessage(), 'danger');
            $this->dispatch('app-notify', type: 'error', message: 'Gagal menyimpan pengaturan: ' . $th->getMessage());
        }
    }
}
