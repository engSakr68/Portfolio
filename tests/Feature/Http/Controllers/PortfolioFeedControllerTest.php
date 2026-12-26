<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\PortfolioCv;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioFeedControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_has_the_content_the_mobile_app_shows(): void
    {
        $response = $this->getJson('/portfolio.json');

        $response->assertOk();
        $response->assertJsonPath('version', 1);
        $response->assertJsonPath('website_url', route('home'));
        $response->assertJsonPath('profile.name', 'Mohamed Saber');
        $response->assertJsonPath('profile.title', config('portfolio.profile.title'));
        $response->assertJsonPath('profile.photo_url', asset('images/mohamed-saber.webp'));
        $response->assertJsonCount(count(config('portfolio.apps')), 'apps');
        $response->assertJsonCount(count(config('portfolio.experience')), 'experience');
        $response->assertJsonCount(count(config('portfolio.expertise')), 'expertise');
    }

    public function test_store_links_are_always_a_list(): void
    {
        config(['portfolio.apps' => [
            $this->appEntry('Published', ['Google Play' => 'https://play.google.com/store/apps/details?id=test.published']),
            $this->appEntry('Private', []),
        ]]);

        $response = $this->getJson('/portfolio.json');

        $response->assertJsonPath('apps.0.links', [
            ['store' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=test.published'],
        ]);
        $response->assertJsonPath('apps.1.links', []);
    }

    public function test_feed_follows_the_admin_and_leaves_out_hidden_projects(): void
    {
        $this->seed();
        PortfolioProject::query()->where('slug', 'sakan')->update(['is_published' => false]);
        PortfolioProject::query()->where('slug', 'member360')->update(['summary' => 'Edited in the admin.']);

        $response = $this->getJson('/portfolio.json');

        $response->assertJsonMissing(['slug' => 'sakan']);
        $response->assertJsonFragment(['summary' => 'Edited in the admin.']);
    }

    public function test_feed_links_to_the_cv_only_once_there_is_one(): void
    {
        Storage::fake('local');
        $this->seed();

        $this->getJson('/portfolio.json')->assertJsonPath('cv_url', null);

        Storage::disk('local')->put('cv/uploaded.pdf', 'cv contents');
        PortfolioCv::query()->create(['disk' => 'local', 'path' => 'cv/uploaded.pdf', 'original_name' => 'draft.pdf', 'size' => 11]);

        $response = $this->getJson('/portfolio.json');

        $response->assertJsonPath('cv_url', route('cv.download'));
        $response->assertDontSee('uploaded.pdf');
    }

    /**
     * @param  array<string, string>  $links
     * @return array<string, mixed>
     */
    private function appEntry(string $name, array $links): array
    {
        return [
            'slug' => strtolower($name),
            'name' => $name,
            'label' => $name,
            'glyph' => $name[0],
            'color' => '#112233',
            'summary' => 'An app.',
            'links' => $links,
        ];
    }
}
