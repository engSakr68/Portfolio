<?php

namespace App\Http\Controllers;

use App\Services\GitHub;
use App\Services\PortfolioContent;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    /**
     * Show the portfolio page.
     */
    public function __invoke(GitHub $github, PortfolioContent $content): View
    {
        $profile = $content->profile();
        $apps = collect($content->apps());

        // Apps with something to show get a card. The others only appear on the phone.
        [$publishedApps, $otherApps] = $apps->partition(
            fn (array $app): bool => $app['links'] !== [] || $app['screenshots'] !== [] || $app['is_featured'],
        );

        return view('portfolio', [
            'profile' => $profile,
            'contactLinks' => $this->contactLinks($profile),
            'stats' => config('portfolio.stats'),
            'apps' => $apps,
            'publishedApps' => $publishedApps->sortByDesc('is_featured'),
            'otherApps' => $otherApps,
            'industries' => config('portfolio.industries'),
            'expertise' => config('portfolio.expertise'),
            'stack' => config('portfolio.stack'),
            'experience' => $content->experience(),
            'education' => config('portfolio.education'),
            'github' => $github->profile($profile['github']['username']),
            'cv' => $content->cv(),
            'hasAdmin' => $content->usesDatabase,
        ]);
    }

    /**
     * Every way to get in touch, in the order the contact section shows them.
     *
     * @param  array<string, mixed>  $profile
     * @return array<string, array{label: string, detail: string, href: string, icon: string, external: bool}>
     */
    private function contactLinks(array $profile): array
    {
        $phoneDigits = Str::numbers($profile['phone']);

        return [
            'email' => [
                'label' => 'Email',
                'detail' => $profile['email'],
                'href' => "mailto:{$profile['email']}",
                'icon' => 'mail',
                'external' => false,
            ],
            'call' => [
                'label' => 'Phone',
                'detail' => $profile['phone'],
                'href' => "tel:+{$phoneDigits}",
                'icon' => 'call',
                'external' => false,
            ],
            'whatsapp' => [
                'label' => 'WhatsApp',
                'detail' => 'Start a chat',
                'href' => "https://wa.me/{$phoneDigits}",
                'icon' => 'whatsapp',
                'external' => true,
            ],
            'telegram' => [
                'label' => 'Telegram',
                'detail' => 'Send a message',
                'href' => "https://t.me/+{$phoneDigits}",
                'icon' => 'telegram',
                'external' => true,
            ],
            'linkedin' => [
                'label' => 'LinkedIn',
                'detail' => 'Connect with me',
                'href' => $profile['linkedin'],
                'icon' => 'linkedin',
                'external' => true,
            ],
        ];
    }
}
