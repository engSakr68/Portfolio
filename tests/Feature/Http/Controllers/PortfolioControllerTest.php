<?php

namespace Tests\Feature\Http\Controllers;

use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortfolioControllerTest extends TestCase
{
    public function test_home_page_shows_the_profile_and_ways_to_get_in_touch(): void
    {
        $this->fakeGitHub();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Mohamed Saber');
        $response->assertSeeTextInOrder(['Senior Full-Stack Developer', '/', 'AI-Powered']);
        $response->assertSee('href="mailto:mohamedsabersakr@gmail.com"', false);
        $response->assertSee('href="https://www.linkedin.com/in/mohamed-saber-10b646252/"', false);
        $response->assertSee('href="https://github.com/engSakr68"', false);
    }

    public function test_header_photo_links_back_to_the_top_of_the_page(): void
    {
        $this->fakeGitHub();

        $response = $this->get('/');

        $response->assertSee('<a href="#top" aria-label="Mohamed Saber, back to top"', false);
        $response->assertSee('src="'.asset('images/mohamed-saber-avatar.webp').'"', false);
        $response->assertSee('id="top"', false);
    }

    public function test_phone_number_can_be_called_or_messaged_on_whatsapp_and_telegram(): void
    {
        $this->fakeGitHub();
        config(['portfolio.profile.phone' => '+20 100 000 0000']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('+20 100 000 0000');
        $response->assertSee('href="tel:+201000000000"', false);
        $response->assertSee('href="https://wa.me/201000000000"', false);
        $response->assertSee('href="https://t.me/+201000000000"', false);
    }

    public function test_page_describes_itself_to_search_engines_and_link_previews(): void
    {
        $this->fakeGitHub();

        $response = $this->get('/');

        $response->assertSee('<link rel="canonical" href="'.route('home').'">', false);
        $response->assertSee('<meta property="og:image" content="'.asset('images/og-image.png').'">', false);
        $response->assertSee('"@type":"Person","name":"Mohamed Saber"', false);
    }

    public function test_page_loads_google_analytics_with_the_configured_id(): void
    {
        $this->fakeGitHub();
        config(['services.google_analytics.id' => 'G-TEST123456']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('src="https://www.googletagmanager.com/gtag/js?id=G-TEST123456"', false);
        $response->assertSeeInOrder([
            "ad_storage: 'denied'",
            "analytics_storage: 'denied', region:",
            "gtag('config', 'G-TEST123456')",
        ], false);
    }

    public function test_page_loads_no_analytics_without_an_id(): void
    {
        $this->fakeGitHub();
        config(['services.google_analytics.id' => null]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('googletagmanager.com', false);
        $response->assertDontSee('gtag(', false);
    }

    public function test_admin_login_is_never_tracked(): void
    {
        config(['services.google_analytics.id' => 'G-TEST123456']);

        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertDontSee('googletagmanager.com', false);
        $response->assertDontSee('G-TEST123456', false);
    }

    public function test_page_uses_one_headline_everywhere(): void
    {
        $this->fakeGitHub();
        config([
            'portfolio.profile.title' => 'Test Headline / Second Part',
            'portfolio.profile.description' => 'Test description.',
        ]);

        $response = $this->get('/');

        $response->assertSee('<title>Mohamed Saber | Test Headline / Second Part</title>', false);
        $response->assertSee('<meta property="og:title" content="Mohamed Saber | Test Headline / Second Part">', false);
        $response->assertSee('<meta property="og:image:alt" content="Mohamed Saber, Test Headline / Second Part">', false);
        $response->assertSee('"jobTitle":"Test Headline / Second Part"', false);
        $response->assertDontSee('Senior Full-Stack Developer');
    }

    public function test_only_apps_with_store_links_are_offered_for_download(): void
    {
        $this->fakeGitHub();
        config(['portfolio.apps' => [
            $this->appEntry('Published App', ['Google Play' => 'https://play.google.com/store/apps/details?id=test.published']),
            $this->appEntry('Private App', []),
        ]]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('aria-label="Published App on Google Play"', false);
        $response->assertDontSee('aria-label="Private App on Google Play"', false);
        $response->assertSee('Also shipped: Private App.');
    }

    public function test_every_app_on_the_phone_has_a_screen_to_open(): void
    {
        $this->fakeGitHub();
        config(['portfolio.apps' => [
            $this->appEntry('Published App', ['Google Play' => 'https://play.google.com/store/apps/details?id=test.published']),
            $this->appEntry('Private App', []),
        ]]);

        $response = $this->get('/');

        $response->assertSeeInOrder([
            'data-open-app="published-app"',
            'data-open-app="private-app"',
            'data-app-screen="published-app"',
            'data-app-screen="private-app"',
        ], false);
    }

    public function test_companies_show_their_logo_or_else_their_initials(): void
    {
        $this->fakeGitHub();
        config(['portfolio.experience' => [
            $this->job('Logo Company', logo: 'images/companies/logo-company.webp', initials: 'LC'),
            $this->job('Plain Company', logo: null, initials: 'PQ'),
        ]]);

        $response = $this->get('/');

        $response->assertSee('alt="Logo Company logo"', false);
        $response->assertDontSee('alt="Plain Company logo"', false);
        $response->assertSee('PQ');
    }

    public function test_public_github_repositories_are_listed(): void
    {
        $this->fakeGitHub([[
            'name' => 'flutter-showcase',
            'description' => 'A Flutter showcase app.',
            'language' => 'Dart',
            'stargazers_count' => 4,
            'html_url' => 'https://github.com/engSakr68/flutter-showcase',
            'fork' => false,
            'archived' => false,
            'pushed_at' => '2026-01-01T00:00:00Z',
        ]]);

        $response = $this->get('/');

        $response->assertSee('href="https://github.com/engSakr68/flutter-showcase"', false);
        $response->assertSee('A Flutter showcase app.');
    }

    public function test_page_still_loads_when_github_is_unavailable(): void
    {
        Exceptions::fake();
        Http::fake(['api.github.com/users/engSakr68' => Http::response(status: 500)]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('View GitHub profile');
        $response->assertSee('href="https://github.com/engSakr68"', false);
    }

    public function test_github_token_stays_on_the_server(): void
    {
        config(['services.github.token' => 'secret-test-token']);
        $this->fakeGitHub();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('secret-test-token');
    }

    /**
     * @param  list<array<string, mixed>>  $repositories
     */
    private function fakeGitHub(array $repositories = []): void
    {
        Http::fake([
            'api.github.com/users/engSakr68/repos*' => Http::response($repositories),
            'api.github.com/users/engSakr68' => Http::response([
                'login' => 'engSakr68',
                'name' => 'Mohamed Saber',
                'html_url' => 'https://github.com/engSakr68',
                'public_repos' => count($repositories),
            ]),
        ]);
    }

    /**
     * @param  array<string, string>  $links
     * @return array<string, mixed>
     */
    private function appEntry(string $name, array $links): array
    {
        return [
            'slug' => str($name)->slug()->toString(),
            'name' => $name,
            'label' => $name,
            'native_name' => null,
            'glyph' => 'A',
            'color' => '#000000',
            'icon' => null,
            'screenshots' => [],
            'company' => null,
            'role' => null,
            'category' => 'Test',
            'platforms' => ['Android'],
            'summary' => 'A test app.',
            'links' => $links,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function job(string $company, ?string $logo, string $initials): array
    {
        return [
            'period' => '2020 – 2021',
            'role' => 'Engineer',
            'company' => $company,
            'logo' => $logo,
            'initials' => $initials,
            'context' => 'Remote',
            'highlights' => ['Shipped an app.'],
            'tags' => ['Flutter'],
        ];
    }
}
