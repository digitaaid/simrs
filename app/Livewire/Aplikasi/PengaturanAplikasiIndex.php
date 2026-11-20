<?php

namespace App\Livewire\Aplikasi;

use App\Exports\PengaturanAplikasiExport;
use App\Imports\PengaturanAplikasiImport;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Cache;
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
    public $nama, $nama_panjang, $logo_icon, $auth_img, $anjungan_color, $anjungan_qr, $anjungan_img_info, $logo_karcis;
    public function import()
    {
        try {
            $this->validate([
                'fileImport' => 'required|mimes:xlsx'
            ]);
            Excel::import(new PengaturanAplikasiImport, $this->fileImport->getRealPath());
            Cache::forget('pengaturan_aplikasi_boot');
            flash('Import successfully', 'success');
            $this->formImport = false;
            $this->fileImport = null;
            return redirect()->route('pengaturan.aplikasi.index');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }
    public function export()
    {
        try {
            $time = now()->format('Y-m-d');
            return Excel::download(new PengaturanAplikasiExport, 'pengaturanaplikasi_backup_' . $time . '.xlsx');
            flash('Export successfully', 'success');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }
    public function openFormImport()
    {
        $this->formImport =  $this->formImport ? false : true;
    }
    public function mount()
    {
        $this->pengaturan = Pengaturan::first();
        if ($this->pengaturan) {
            $this->nama = $this->pengaturan->nama;
            $this->nama_panjang = $this->pengaturan->nama_panjang;
            $this->logo_icon = $this->pengaturan->logo_icon;
            $this->auth_img = $this->pengaturan->auth_img;
            $this->anjungan_color = $this->pengaturan->anjungan_color;
            $this->anjungan_qr = $this->pengaturan->anjungan_qr;
            $this->anjungan_img_info = $this->pengaturan->anjungan_img_info;
            $this->logo_karcis = $this->pengaturan->logo_karcis;
        }
    }
    public function render()
    {
        return view('livewire.aplikasi.pengaturan-aplikasi-index')->title('Pengaturan Aplikasi');
    }
    public function getImageUrl(?string $filename): ?string
    {
        if (! $filename) {
            return null;
        }
        if (file_exists(public_path('pengaturan/' . $filename))) {
            return asset('pengaturan/' . $filename);
        }
        if (file_exists(public_path('storage/pengaturan/' . $filename))) {
            return asset('storage/pengaturan/' . $filename);
        }
        return null;
    }

    protected function uploadImage(string $field, string $prefix, ?string $oldFilename = null): ?string
    {
        $value = $this->{$field};
        if ($value instanceof TemporaryUploadedFile) {
            $ext = strtolower($value->getClientOriginalExtension() ?: 'png');
            $filename = $prefix . '_' . time() . '.' . $ext;
            $destinationDir = public_path('pengaturan');
            File::ensureDirectoryExists($destinationDir);
            File::copy($value->getRealPath(), $destinationDir . DIRECTORY_SEPARATOR . $filename);

            if ($oldFilename && $oldFilename !== $filename) {
                File::delete($destinationDir . DIRECTORY_SEPARATOR . $oldFilename);
                Storage::disk('public')->delete('pengaturan/' . $oldFilename);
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
            'anjungan_color' => 'nullable|string|max:50',
        ];
        $imageFields = [
            'logo_icon' => 'logo_icon',
            'auth_img' => 'auth_img',
            'logo_karcis' => 'logo_karcis',
            'anjungan_qr' => 'anjungan_qr',
            'anjungan_img_info' => 'anjungan_img_info',
        ];
        foreach ($imageFields as $field => $prefix) {
            if ($this->{$field} instanceof TemporaryUploadedFile) {
                $rules[$field] = 'file|mimes:png,jpg,jpeg,webp,gif,svg|max:2048';
            }
        }
        $this->validate($rules);

        $pengaturan = Pengaturan::first();
        foreach ($imageFields as $field => $prefix) {
            $oldFilename = $pengaturan ? $pengaturan->{$field} : null;
            $this->{$field} = $this->uploadImage($field, $prefix, $oldFilename);
        }

        $data = [
            'nama' => $this->nama,
            'nama_panjang' => $this->nama_panjang,
            'logo_icon' => $this->logo_icon,
            'auth_img' => $this->auth_img,
            'anjungan_color' => $this->anjungan_color,
            'anjungan_qr' => $this->anjungan_qr,
            'anjungan_img_info' => $this->anjungan_img_info,
            'logo_karcis' => $this->logo_karcis,
        ];

        if ($pengaturan) {
            $pengaturan->update($data);
        } else {
            Pengaturan::create($data);
        }

        Cache::forget('pengaturan_aplikasi_boot');
        flash('Data berhasil disimpan', 'success');
        return redirect()->route('pengaturan.aplikasi.index');
    }
}
