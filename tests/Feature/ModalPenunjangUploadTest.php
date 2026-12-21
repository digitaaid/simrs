<?php

namespace Tests\Feature;

use App\Livewire\Penunjang\ModalPenunjang;
use App\Models\HasilPenunjang;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ModalPenunjangUploadTest extends TestCase
{
    use DatabaseTransactions;

    public function test_upload_penunjang_stores_on_public_disk_without_double_public_prefix(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $user = User::factory()->create([
            'username' => 'petugas_penunjang',
            'phone' => '081234567890',
        ]);

        $file = UploadedFile::fake()->create('usg-genu.pdf', 120, 'application/pdf');

        Livewire::withoutLazyLoading()
            ->actingAs($user)
            ->test(ModalPenunjang::class)
            ->set('norm', '021302')
            ->set('nama', 'TARDI')
            ->set('nik', '3209000000000001')
            ->set('nomorkartu', '0001234567890')
            ->set('tanggal', '2026-12-16')
            ->set('pemeriksaan', 'USG GENU')
            ->set('hasil', 'Normal')
            ->set('file', $file)
            ->call('store')
            ->assertHasNoErrors();

        $record = HasilPenunjang::first();
        $this->assertNotNull($record);
        $this->assertNotSame('', $record->filename);

        Storage::disk('public')->assertExists('penunjang/'.$record->filename);
        Storage::disk('public')->assertMissing('public/penunjang/'.$record->filename);
    }

    public function test_resolve_file_url_supports_public_disk_and_legacy_nested_public_path(): void
    {
        Storage::fake('public');

        $component = new ModalPenunjang;

        Storage::disk('public')->put('penunjang/baru.pdf', 'pdf-content');
        $baru = new HasilPenunjang([
            'filename' => 'baru.pdf',
            'fileurl' => '',
        ]);
        $this->assertSame(
            asset('storage/penunjang/baru.pdf'),
            $component->resolveFileUrl($baru)
        );

        Storage::disk('public')->put('public/penunjang/lama.pdf', 'pdf-content');
        $lama = new HasilPenunjang([
            'filename' => 'lama.pdf',
            'fileurl' => asset('storage/penunjang/lama.pdf'),
        ]);
        $this->assertSame(
            asset('storage/public/penunjang/lama.pdf'),
            $component->resolveFileUrl($lama)
        );
    }
}
