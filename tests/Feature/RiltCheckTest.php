<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RiltCheckTest extends TestCase
{
    public function test_rilt_check_page_renders_successfully(): void
    {
        $response = $this->get(route('rilt.check'));

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('RiltFeatureCheck')
            ->has('environment.phpVersion')
            ->has('environment.laravelVersion')
            ->has('pingTimestamp')
            ->missing('deferredStats')
        );
    }

    public function test_rilt_check_form_validates_required_nama(): void
    {
        $response = $this->from(route('rilt.check'))->post(route('rilt.check.submit'), [
            'nama' => '',
        ]);

        $response->assertRedirect(route('rilt.check'));
        $response->assertSessionHasErrors(['nama']);
    }

    public function test_rilt_check_form_submits_successfully(): void
    {
        $response = $this->from(route('rilt.check'))->post(route('rilt.check.submit'), [
            'nama' => 'Admin SIMRS',
            'catatan' => 'Verifikasi RILT',
        ]);

        $response->assertRedirect(route('rilt.check'));
        $response->assertSessionHas('success');
    }
}
