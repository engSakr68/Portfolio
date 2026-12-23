<?php

namespace Tests\Feature;

use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminProjectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->signInAsAdmin();
    }

    public function test_added_project_appears_first_on_the_site(): void
    {
        $this->post('/admin/projects', $this->details([
            'technologies' => 'Flutter, Bloc,, Flutter',
            'platforms' => ['Android', 'Web'],
            'google_play' => 'https://play.google.com/store/apps/details?id=com.example.app',
            'website' => 'https://example.com',
            'icon' => UploadedFile::fake()->image('icon.png', 512, 512),
            'screenshots' => [UploadedFile::fake()->image('one.png', 1080, 2400)],
        ]))->assertRedirect('/admin/projects');

        $project = PortfolioProject::query()->inDisplayOrder()->first();

        $this->assertSame('Test App', $project->name);
        $this->assertSame(['Flutter', 'Bloc'], $project->technologies);
        $this->assertSame('phone', $project->screenshot_shape);
        $this->assertSame(13, PortfolioProject::query()->count());

        $this->get('/')
            ->assertSeeInOrder(['Test App', 'Member360'])
            ->assertSee('Bloc')
            ->assertSee('https://play.google.com/store/apps/details?id=com.example.app', false)
            ->assertSee('Test App on Website')
            ->assertSee(basename($project->icon), false);
    }

    public function test_editing_a_project_keeps_what_was_not_changed(): void
    {
        $project = $this->project('sakan');
        $images = $project->only('icon', 'screenshots', 'slug', 'glyph', 'sort_order');

        $this->get("/admin/projects/{$project->id}")->assertOk()->assertSee($project->summary);
        $this->put("/admin/projects/{$project->id}", $this->details([
            'name' => 'Sakan',
            'native_name' => $project->native_name,
            'summary' => 'A new description.',
            'app_store' => $project->links['App Store'],
        ]))->assertSessionHasNoErrors();

        $project->refresh();
        $this->assertSame($images, $project->only('icon', 'screenshots', 'slug', 'glyph', 'sort_order'));
        $this->assertSame(['App Store'], array_keys($project->links));
        $this->get('/')->assertOk()->assertSee('A new description.')->assertSee('سكن');
    }

    public function test_screenshots_can_be_removed_and_added(): void
    {
        $project = $this->project('member360');
        [$first, $second, $third] = $project->screenshots;

        $this->put("/admin/projects/{$project->id}", $this->details([
            'remove_screenshots' => [$first, $third],
            'screenshots' => [UploadedFile::fake()->image('tablet.png', 2048, 1536)],
        ]))->assertSessionHasNoErrors();

        $project->refresh();
        $this->assertCount(2, $project->screenshots);
        $this->assertSame($second, $project->screenshots[0]);
        $this->assertSame('tablet', $project->screenshot_shape);
        $this->assertFileExists(public_path($first), 'Images that ship with the site must never be deleted.');
    }

    public function test_replaced_and_deleted_projects_leave_no_files_behind(): void
    {
        $this->post('/admin/projects', $this->details(['icon' => UploadedFile::fake()->image('a.png', 300, 300)]));
        $project = $this->project('test-app');
        $firstIcon = substr($project->icon, strlen('storage/'));

        $this->put("/admin/projects/{$project->id}", $this->details(['icon' => UploadedFile::fake()->image('b.png', 300, 300)]));
        Storage::disk('public')->assertMissing($firstIcon);
        $this->assertCount(1, Storage::disk('public')->allFiles());

        $this->delete("/admin/projects/{$project->id}")->assertRedirect('/admin/projects');
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertModelMissing($project);
    }

    public function test_project_holds_at_most_three_screenshots(): void
    {
        $project = $this->project('member360');

        $this->put("/admin/projects/{$project->id}", $this->details([
            'screenshots' => [UploadedFile::fake()->image('fourth.png', 100, 200)],
        ]))->assertSessionHasErrors('screenshots');

        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertSame('Member360', $project->refresh()->name);
    }

    public function test_only_a_projects_own_screenshots_can_be_removed(): void
    {
        $project = $this->project('member360');

        $this->put("/admin/projects/{$project->id}", $this->details([
            'remove_screenshots' => [$this->project('sakan')->screenshots[0]],
        ]))->assertSessionHasErrors('remove_screenshots.0');
    }

    /**
     * @param  array<string, mixed>  $input
     */
    #[DataProvider('invalidDetails')]
    public function test_invalid_details_are_refused(array $input, string $field): void
    {
        $this->post('/admin/projects', $this->details($input))->assertSessionHasErrors($field);

        $this->assertSame(12, PortfolioProject::query()->count());
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: string}>
     */
    public static function invalidDetails(): array
    {
        return [
            'no name' => [['name' => ''], 'name'],
            'no description' => [['summary' => ''], 'summary'],
            'google play link to another site' => [['google_play' => 'https://play.google.com.evil.example/store/apps/x'], 'google_play'],
            'app store link to another site' => [['app_store' => 'https://example.com/app'], 'app_store'],
            'script as a website' => [['website' => 'javascript:alert(1)'], 'website'],
            'website without https' => [['website' => 'http://example.com'], 'website'],
            'css in the color' => [['color' => 'red;background:url(//x)'], 'color'],
            'unknown platform' => [['platforms' => ['Fridge']], 'platforms.0'],
        ];
    }

    public function test_hidden_project_leaves_the_site_until_it_is_published_again(): void
    {
        $project = $this->project('sakan');

        $this->patch("/admin/projects/{$project->id}/publish", ['is_published' => 0])->assertRedirect('/admin/projects');
        $this->get('/')->assertDontSee('data-open-app="sakan"', false);
        $this->get('/admin/projects')->assertOk()->assertSee('Sakan')->assertSee('Hidden');

        $this->patch("/admin/projects/{$project->id}/publish", ['is_published' => 1]);
        $this->get('/')->assertOk()->assertSee('data-open-app="sakan"', false);
    }

    public function test_projects_can_be_moved_up_and_down(): void
    {
        $order = fn (): array => PortfolioProject::query()->inDisplayOrder()->limit(3)->pluck('slug')->all();
        $this->assertSame(['member360', 'm360-scanner', 'gymleads'], $order());

        $this->patch("/admin/projects/{$this->project('gymleads')->id}/move", ['direction' => 'up']);
        $this->assertSame(['member360', 'gymleads', 'm360-scanner'], $order());

        $this->patch("/admin/projects/{$this->project('member360')->id}/move", ['direction' => 'down']);
        $this->assertSame(['gymleads', 'member360', 'm360-scanner'], $order());

        $this->patch("/admin/projects/{$this->project('gymleads')->id}/move", ['direction' => 'up']);
        $this->assertSame(['gymleads', 'member360', 'm360-scanner'], $order());

        $this->patch("/admin/projects/{$this->project('gymleads')->id}/move", ['direction' => 'sideways'])->assertSessionHasErrors('direction');
    }

    public function test_featured_project_gets_the_first_card(): void
    {
        $this->project('sakan')->update(['is_featured' => true]);

        $this->get('/')->assertOk()->assertSeeInOrder(['Featured', 'Sakan on Google Play', 'Member360 on Google Play']);
    }

    public function test_links_keep_their_order_whatever_order_the_database_returns(): void
    {
        $project = $this->project('sakan');
        $project->update(['links' => ['Website' => 'https://example.com', 'App Store' => 'https://apps.apple.com/x', 'Google Play' => 'https://play.google.com/store/apps/x']]);

        $this->assertSame(['Google Play', 'App Store', 'Website'], array_keys($project->refresh()->links));
    }

    public function test_projects_with_the_same_name_can_live_side_by_side(): void
    {
        $this->post('/admin/projects', $this->details());
        $this->post('/admin/projects', $this->details())->assertSessionHasNoErrors();

        $this->assertSame(['test-app', 'test-app-2'], PortfolioProject::query()->where('name', 'Test App')->orderBy('slug')->pluck('slug')->all());
    }

    public function test_deleting_every_project_does_not_bring_the_starting_ones_back(): void
    {
        foreach (PortfolioProject::query()->pluck('id') as $id) {
            $this->delete("/admin/projects/{$id}");
        }

        $this->get('/')->assertOk()->assertDontSee('data-open-app', false);
        $this->get('/admin/projects')->assertOk()->assertSee('No projects yet');

        $this->seed();
        $this->assertSame(0, PortfolioProject::query()->count());
    }

    private function project(string $slug): PortfolioProject
    {
        return PortfolioProject::query()->where('slug', $slug)->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function details(array $overrides = []): array
    {
        return [...['name' => 'Test App', 'summary' => 'What the app does.', 'is_published' => 1, 'is_featured' => 0], ...$overrides];
    }
}
