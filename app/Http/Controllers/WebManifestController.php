<?php

namespace App\Http\Controllers;

use App\Services\PortfolioContent;
use Illuminate\Http\JsonResponse;

class WebManifestController extends Controller
{
    /**
     * Describe the site to browsers, so it can be added to a home screen or installed.
     */
    public function __invoke(PortfolioContent $content): JsonResponse
    {
        $profile = $content->profile();

        return response()->json([
            'id' => '/',
            'name' => $profile['name'],
            'short_name' => $profile['name'],
            'description' => $profile['description'],
            'start_url' => '/',
            'scope' => '/',
            'display' => 'standalone',
            'background_color' => '#f5f7fb',
            'theme_color' => '#2456e6',
            'icons' => [
                ['src' => '/images/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => '/images/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png'],
                ['src' => '/images/icon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ], headers: ['Content-Type' => 'application/manifest+json'], options: JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
