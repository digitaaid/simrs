<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicStorageFallbackTest extends TestCase
{
    public function test_serves_existing_public_storage_file_including_spaces(): void
    {
        Storage::fake('public');

        $relativePath = 'penunjang/006065_OOM KOMARIAH_FILE_2026-12-1717122026_163516.pdf';
        Storage::disk('public')->put($relativePath, '%PDF-1.4 test content');

        $response = $this->get('/storage/penunjang/006065_OOM%20KOMARIAH_FILE_2026-12-1717122026_163516.pdf');

        $response->assertOk();
    }

    public function test_returns_404_when_file_does_not_exist(): void
    {
        Storage::fake('public');

        $response = $this->get('/storage/penunjang/tidak-ada.pdf');

        $response->assertNotFound();
    }

    public function test_blocks_path_traversal_attempts(): void
    {
        Storage::fake('public');

        $response = $this->get('/storage/../.env');

        $response->assertNotFound();
    }
}
