<?php

namespace App\Http\Controllers;

use App\Services\PortfolioContent;
use App\Support\PortfolioAsset;
use Illuminate\Http\JsonResponse;

class PortfolioFeedController extends Controller
{
    /**
     * The shape of the feed. Raise it only for a change that installed apps can't read.
     */
    private const VERSION = 1;

    /**
     * The site's public content for the mobile app, which reads it on every start.
     */
    public function __invoke(PortfolioContent $content): JsonResponse
    {
        $profile = $content->profile();

        return response()->json([
            'version' => self::VERSION,
            'website_url' => route('home'),
            'cv_url' => $content->cv() ? route('cv.download') : null,
            'profile' => [
                'name' => $profile['name'],
                'title' => $profile['title'],
                'summary' => $profile['summary'],
                'availability' => $profile['availability'],
                'location' => $profile['location'],
                'photo_url' => PortfolioAsset::url($profile['photo']),
                'email' => $profile['email'],
                'phone' => $profile['phone'],
                'linkedin_url' => $profile['linkedin'],
                'github_url' => $profile['github']['url'],
            ],
            'stats' => config('portfolio.stats'),
            'apps' => array_map($this->app(...), $content->apps()),
            'expertise' => config('portfolio.expertise'),
            'stack' => config('portfolio.stack'),
            'experience' => array_map($this->job(...), $content->experience()),
            'education' => config('portfolio.education'),
        ], options: JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * @param  array<string, mixed>  $app
     * @return array<string, mixed>
     */
    private function app(array $app): array
    {
        return [
            'slug' => $app['slug'],
            'name' => $app['name'],
            'native_name' => $app['native_name'],
            'glyph' => $app['glyph'],
            'color' => $app['color'],
            'icon_url' => PortfolioAsset::url($app['icon']),
            'screenshot_urls' => array_map(PortfolioAsset::url(...), $app['screenshots']),
            'screenshot_shape' => $app['screenshot_shape'],
            'company' => $app['company'],
            'role' => $app['role'],
            'category' => $app['category'],
            'platforms' => $app['platforms'],
            'technologies' => $app['technologies'],
            'summary' => $app['summary'],
            'links' => collect($app['links'])
                ->map(fn (string $url, string $store): array => ['store' => $store, 'url' => $url])
                ->values()
                ->all(),
            'is_featured' => $app['is_featured'],
        ];
    }

    /**
     * @param  array<string, mixed>  $job
     * @return array<string, mixed>
     */
    private function job(array $job): array
    {
        return [
            'period' => $job['period'],
            'role' => $job['role'],
            'company' => $job['company'],
            'logo_url' => PortfolioAsset::url($job['logo']),
            'initials' => $job['initials'],
            'context' => $job['context'] ?: null,
            'description' => $job['description'],
            'highlights' => $job['highlights'],
            'tags' => $job['tags'],
        ];
    }
}
