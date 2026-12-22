<?php

namespace Tests\Feature\Http\Controllers;

use Tests\TestCase;

class SitemapControllerTest extends TestCase
{
    public function test_sitemap_lists_the_home_page_as_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('<loc>'.route('home').'</loc>', false);
    }
}
