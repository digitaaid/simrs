<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Exports\PengaturanAplikasiExport;
use App\Http\Controllers\Controller;
use App\Imports\PengaturanAplikasiImport;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionProperty;
use Spatie\LaravelSettings\Settings;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PengaturanAplikasiController extends Controller
{
    private const TEXT_FIELDS = [
        'nama', 'nama_panjang', 'badan_hukum', 'kode_faskes', 'no_izin_sarana', 'tagline',
        'alamat', 'alamat_baris_2', 'kota', 'telepon', 'whatsapp', 'email', 'website',
        'kop_baris_kontak', 'anjungan_color',
    ];

    private const IMAGE_FIELDS = ['logo_icon', 'logo_kop', 'logo_karcis', 'auth_img', 'anjungan_qr', 'anjungan_img_info'];

    public function index(): Response
    {
        $p = Pengaturan::first();
        $values = [];
        foreach (self::TEXT_FIELDS as $f) {
            $values[$f] = $p?->{$f} ?? '';
        }
        $values['landing_page_aktif'] = (bool) ($p?->landing_page_aktif ?? true);

        $images = [];
        foreach (self::IMAGE_FIELDS as $f) {
            $images[$f] = $p?->{$f} ? Pengaturan::resolveImageUrl($p->{$f}) : null;
        }

        return Inertia::render('admin/PengaturanAplikasiIndex', [
            'values' => $values,
            'images' => $images,
            'settingsGroups' => $this->settingsGroups(),
        ]);
    }

    /** @return array<string, array{title: string, fields: array<int, array<string, mixed>>, values: array<string, mixed>}> */
    private function settingsGroups(): array
    {
        $groups = [];
        foreach (config('settings.settings', []) as $class) {
            if (! is_string($class) || ! class_exists($class) || ! is_subclass_of($class, Settings::class)) {
                continue;
            }
            $group = $class::group();
            $instance = app($class);
            $fields = [];
            $values = [];
            foreach ((new ReflectionClass($class))->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
                if ($property->isStatic() || $property->getDeclaringClass()->getName() !== $class) {
                    continue;
                }
                $type = $property->getType();
                $typeName = $type instanceof ReflectionNamedType ? $type->getName() : 'string';
                $encrypted = in_array($property->getName(), $class::encrypted(), true);
                $fields[] = [
                    'name' => $property->getName(),
                    'label' => Str::headline($property->getName()),
                    'type' => $typeName,
                    'nullable' => $type?->allowsNull() ?? true,
                    'encrypted' => $encrypted,
                ];
                $value = $instance->{$property->getName()} ?? null;
                $values[$property->getName()] = $typeName === 'array'
                    ? json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                    : $value;
            }
            $groups[$group] = ['title' => Str::headline(class_basename($class)), 'fields' => $fields, 'values' => $values];
        }

        return $groups;
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $group = $request->validate(['group' => 'required|string'])['group'];
        $meta = collect($this->settingsGroups())->get($group);
        abort_unless(is_array($meta), 404);
        $class = collect(config('settings.settings', []))->first(fn ($candidate) => is_string($candidate)
            && class_exists($candidate) && is_subclass_of($candidate, Settings::class) && $candidate::group() === $group);
        abort_unless(is_string($class), 404);

        $data = $request->validate(['values' => 'required|array']);
        $instance = app($class);
        $payload = [];
        $changed = [];
        foreach ($meta['fields'] as $field) {
            $name = $field['name'];
            $raw = $data['values'][$name] ?? null;
            if ($field['encrypted'] && ($raw === null || $raw === '')) {
                continue;
            }
            $value = match ($field['type']) {
                'bool' => filter_var($raw, FILTER_VALIDATE_BOOLEAN),
                'int' => $field['nullable'] && ($raw === '' || $raw === null) ? null : filter_var($raw, FILTER_VALIDATE_INT),
                'float' => $field['nullable'] && ($raw === '' || $raw === null) ? null : filter_var($raw, FILTER_VALIDATE_FLOAT),
                'array' => is_array($raw) ? $raw : json_decode((string) $raw, true),
                default => $field['nullable'] && ($raw === '' || $raw === null) ? null : (string) ($raw ?? ''),
            };
            if (($field['type'] === 'int' || $field['type'] === 'float') && $value === false) {
                return back()->withErrors(["values.{$name}" => "Nilai {$field['label']} harus berupa angka."])->withInput();
            }
            if ($field['type'] === 'array' && ! is_array($value)) {
                return back()->withErrors(["values.{$name}" => "Nilai {$field['label']} harus berupa JSON array yang valid."])->withInput();
            }
            $payload[$name] = $value;
            if (! $field['encrypted'] && ($instance->{$name} ?? null) !== $value) {
                $changed[] = $name;
            }
        }
        $instance->fill($payload);
        $instance->save();
        activity('SETTINGS')->causedBy($request->user())->log(
            "Memperbarui Laravel Settings grup '{$group}'".($changed !== [] ? ' (field: '.implode(', ', $changed).')' : '')
        );

        return back()->with('success', "Pengaturan grup '{$meta['title']}' berhasil disimpan.");
    }

    public function update(Request $request): RedirectResponse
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
        foreach (self::IMAGE_FIELDS as $f) {
            $rules[$f] = 'nullable|file|mimes:png,jpg,jpeg,webp,gif,svg|max:2048';
        }
        $validated = $request->validate($rules);

        $pengaturan = Pengaturan::first();
        $data = collect($validated)->only(self::TEXT_FIELDS)->all();
        $data['landing_page_aktif'] = (bool) ($validated['landing_page_aktif'] ?? false);

        try {
            foreach (self::IMAGE_FIELDS as $field) {
                $file = $request->file($field);
                if (! $file) {
                    continue;
                }
                $old = $pengaturan?->{$field};
                $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
                $filename = $field.'_'.time().'.'.$ext;
                Storage::disk(Pengaturan::IMAGE_DISK)->makeDirectory(Pengaturan::IMAGE_DIRECTORY);
                $stored = $file->storeAs(Pengaturan::IMAGE_DIRECTORY, $filename, Pengaturan::IMAGE_DISK);
                if ($stored === false || $stored === '') {
                    throw new \RuntimeException("Gagal menyimpan file {$field} ke storage disk ".Pengaturan::IMAGE_DISK.'. Periksa izin direktori storage/app/public/pengaturan.');
                }
                if ($old && $old !== $filename) {
                    Storage::disk(Pengaturan::IMAGE_DISK)->delete(Pengaturan::IMAGE_DIRECTORY.'/'.$old);
                    $legacy = public_path(Pengaturan::IMAGE_DIRECTORY.DIRECTORY_SEPARATOR.$old);
                    if (File::exists($legacy)) {
                        File::delete($legacy);
                    }
                }
                $data[$field] = $filename;
            }

            if ($pengaturan) {
                $pengaturan->update($data);
            } else {
                Pengaturan::create($data);
            }
            Pengaturan::clearCache();
        } catch (\Throwable $th) {
            report($th);

            return back()->with('error', 'Gagal menyimpan pengaturan: '.$th->getMessage());
        }

        return back()->with('success', 'Pengaturan aplikasi & profil klinik berhasil disimpan.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['fileImport' => 'required|file|mimes:xlsx']);

        try {
            Excel::import(new PengaturanAplikasiImport, $request->file('fileImport')->getRealPath());
            Pengaturan::clearCache();
        } catch (\Throwable $th) {
            report($th);

            return back()->with('error', 'Mohon maaf gagal import: '.$th->getMessage());
        }

        return back()->with('success', 'Import pengaturan berhasil.');
    }

    public function export(): BinaryFileResponse|RedirectResponse
    {
        try {
            return Excel::download(new PengaturanAplikasiExport, 'pengaturanaplikasi_backup_'.now()->format('Y-m-d').'.xlsx');
        } catch (\Throwable $th) {
            report($th);

            return back()->with('error', 'Mohon maaf gagal export: '.$th->getMessage());
        }
    }
}
