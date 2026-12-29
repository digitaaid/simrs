<?php

namespace Tests\Feature;

use App\Models\FileUploadPasien;
use App\Models\HasilLaboratorium;
use App\Models\ResepKemoterapi;
use App\Models\User;
use App\Support\UiMode;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PenunjangRiltTest extends TestCase
{
    use DatabaseTransactions;

    protected function createUserWithPermissions(array $permissions = []): User
    {
        $user = User::factory()->create([
            'username' => 'test_'.uniqid(),
            'phone' => '0812'.random_int(10000000, 99999999),
            'email_verified_at' => now(),
        ]);

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm, 'web');
            $user->givePermissionTo($perm);
        }

        return $user;
    }

    public function test_ui_mode_maps_penunjang_routes_to_rilt(): void
    {
        $this->assertSame('/rilt/laboratorium', UiMode::resolveTargetUrl(UiMode::MODE_RILT, '/laboratorium'));
        $this->assertSame('/rilt/radiologi', UiMode::resolveTargetUrl(UiMode::MODE_RILT, '/radiologi'));
        $this->assertSame('/rilt/penunjang-lainnya', UiMode::resolveTargetUrl(UiMode::MODE_RILT, '/penunjang-lainnya'));
        $this->assertSame('/rilt/upload-berkas', UiMode::resolveTargetUrl(UiMode::MODE_RILT, '/upload-berkas'));
        $this->assertSame('/rilt/kemoterapi', UiMode::resolveTargetUrl(UiMode::MODE_RILT, '/kemoterapi'));
    }

    public function test_permission_protected_penunjang_rilt_routes_enforce_authorization(): void
    {
        $userWithoutPerm = $this->createUserWithPermissions();

        $this->actingAs($userWithoutPerm)->get('/rilt/laboratorium')->assertForbidden();
        $this->actingAs($userWithoutPerm)->get('/rilt/radiologi')->assertForbidden();
        $this->actingAs($userWithoutPerm)->get('/rilt/kemoterapi')->assertForbidden();
    }

    public function test_all_five_penunjang_rilt_pages_render_inertia_components(): void
    {
        $user = $this->createUserWithPermissions(['laboratorium', 'radiologi', 'kemoterapi']);

        $this->actingAs($user)
            ->get('/rilt/laboratorium')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('penunjang/HasilPenunjangIndex')
                ->where('config.type', 'laboratorium')
            );

        $this->actingAs($user)
            ->get('/rilt/radiologi')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('penunjang/HasilPenunjangIndex')
                ->where('config.type', 'radiologi')
            );

        $this->actingAs($user)
            ->get('/rilt/penunjang-lainnya')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('penunjang/HasilPenunjangIndex')
                ->where('config.type', 'penunjang-lainnya')
            );

        $this->actingAs($user)
            ->get('/rilt/upload-berkas')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('penunjang/FileUploadPasienIndex'));

        $this->actingAs($user)
            ->get('/rilt/kemoterapi')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('penunjang/KemoterapiIndex'));
    }

    public function test_laboratorium_rilt_crud(): void
    {
        $user = $this->createUserWithPermissions(['laboratorium']);

        $this->actingAs($user)->post('/rilt/laboratorium', [
            'tanggal' => '2026-12-21',
            'norm' => '009988',
            'nama' => 'Pasien Uji Lab',
            'pemeriksaan' => 'Darah Lengkap',
            'hasil' => 'Hb 13.5 g/dL',
        ])->assertRedirect();

        $record = HasilLaboratorium::where('norm', '009988')->latest('id')->first();
        $this->assertNotNull($record);
        $this->assertSame('Darah Lengkap', $record->pemeriksaan);

        $this->actingAs($user)->post('/rilt/laboratorium/'.$record->id, [
            'tanggal' => '2026-12-21',
            'norm' => '009988',
            'nama' => 'Pasien Uji Lab',
            'pemeriksaan' => 'Darah Lengkap Revisi',
            'hasil' => 'Hb 14.0 g/dL',
        ])->assertRedirect();

        $this->assertSame('Darah Lengkap Revisi', $record->fresh()->pemeriksaan);

        $this->actingAs($user)->delete('/rilt/laboratorium/'.$record->id)->assertRedirect();
        $this->assertNull(HasilLaboratorium::find($record->id));
    }

    public function test_upload_berkas_rilt_store_and_destroy(): void
    {
        Storage::fake('public');
        $user = $this->createUserWithPermissions(['rekam-medis']);

        $this->actingAs($user)->post('/rilt/upload-berkas', [
            'norm' => '001122',
            'namapasien' => 'Pasien Uji Berkas',
            'nama' => 'Surat Rujukan Uji',
            'label' => 'Rujukan',
            'file' => UploadedFile::fake()->create('rujukan.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $record = FileUploadPasien::where('norm', '001122')->latest('id')->first();
        $this->assertNotNull($record);
        $this->assertSame('pdf', $record->type);
        Storage::disk('public')->assertExists($record->fileurl);

        $this->actingAs($user)->delete('/rilt/upload-berkas/'.$record->id)->assertRedirect();
        $this->assertNull(FileUploadPasien::find($record->id));
    }

    public function test_kemoterapi_rilt_store_status_and_destroy(): void
    {
        $user = $this->createUserWithPermissions(['kemoterapi']);

        $this->actingAs($user)->post('/rilt/kemoterapi', [
            'waktu' => '2026-12-21 10:00:00',
            'norm' => '007766',
            'nama' => 'Pasien Uji Kemo',
            'regimen' => 'R-CHOP',
            'siklus_ke' => '1',
            'berat_badan' => '60',
            'tinggi_badan' => '165',
            'status' => '1',
        ])->assertRedirect();

        $resep = ResepKemoterapi::where('norm', '007766')->latest('id')->first();
        $this->assertNotNull($resep);
        $this->assertSame('1.66', $resep->bsa);

        $this->actingAs($user)->patch('/rilt/kemoterapi/'.$resep->id.'/status', [
            'status' => '2',
        ])->assertRedirect();
        $this->assertSame('2', (string) $resep->fresh()->status);

        $this->actingAs($user)->delete('/rilt/kemoterapi/'.$resep->id)->assertRedirect();
        $this->assertSoftDeleted('resep_kemoterapis', ['id' => $resep->id]);
    }
}
