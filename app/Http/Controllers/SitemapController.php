<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * List the site's pages for search engines.
     */
    public function __invoke(): Response
    {
        return response()
            ->view('sitemap', ['lastModified' => filemtime(config_path('portfolio.php'))])
            ->header('Content-Type', 'application/xml');
    }
}
