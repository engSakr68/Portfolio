<?php

namespace Tests\Feature\Http\Controllers;

use Tests\TestCase;

class WebManifestControllerTest extends TestCase
{
    public function test_manifest_describes_the_site_as_an_installable_app(): void
    {
        config(['portfolio.profile.name' => 'Test Person']);

        $response = $this->get('/site.webmanifest');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/manifest+json');
        $response->assertJsonPath('name', 'Test Person');
        $response->assertJsonPath('display', 'standalone');
    }

    public function test_every_icon_in_the_manifest_exists_at_its_stated_size(): void
    {
        $icons = $this->get('/site.webmanifest')->json('icons');

        $this->assertNotEmpty($icons);

        foreach ($icons as $icon) {
            [$width, $height] = getimagesize(public_path($icon['src']));

            $this->assertSame($icon['sizes'], "{$width}x{$height}");
        }
    }
}
