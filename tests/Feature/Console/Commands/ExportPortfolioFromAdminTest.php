<?php

namespace Tests\Feature\Console\Commands;

use App\Models\PortfolioCv;
use App\Models\PortfolioExperience;
use App\Models\PortfolioProfile;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ExportPortfolioFromAdminTest extends TestCase
{
    use RefreshDatabase;

    private string $workspace;

    private string $outputPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->workspace = sys_get_temp_dir().'/portfolio-export-test-'.Str::random(8);
        $this->outputPath = "{$this->workspace}/dist";

        File::ensureDirectoryExists("{$this->workspace}/public/build");
        File::put("{$this->workspace}/public/build/manifest.json", '{}');
        $this->app->usePublicPath("{$this->workspace}/public");

        Storage::fake('local');
        Storage::fake('public');
        Http::fake(['api.github.com/*' => Http::response([], 500)]);

        $this->seed();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->workspace);

        parent::tearDown();
    }

    public function test_export_publishes_what_the_admin_saved(): void
    {
        PortfolioProject::query()->where('slug', 'sakan')->update(['summary' => 'Edited in the admin.']);
        $hiddenProject = PortfolioProject::query()->where('slug', '!=', 'sakan')->firstOrFail();
        $hiddenProject->update(['is_published' => false]);
        PortfolioExperience::query()->firstOrFail()->update(['company' => 'Edited Company']);

        $this->artisan('portfolio:export', ['--output' => $this->outputPath, '--from-admin' => true])->assertSuccessful();

        $page = File::get("{$this->outputPath}/index.html");
        $this->assertStringContainsString('Edited in the admin.', $page);
        $this->assertStringContainsString('Edited Company', $page);
        $this->assertStringNotContainsString("data-open-app=\"{$hiddenProject->slug}\"", $page);
        $this->assertStringNotContainsString('/admin', $page);
    }

    public function test_export_copies_only_the_uploaded_images_visitors_can_see(): void
    {
        foreach (['photo', 'icon', 'screenshot', 'logo', 'hidden', 'previous'] as $name) {
            Storage::disk('public')->put("portfolio/{$name}.webp", $name);
        }

        PortfolioProfile::query()->firstOrFail()->update([
            'photo' => 'storage/portfolio/photo.webp',
            'previous_photo' => 'storage/portfolio/previous.webp',
        ]);
        [$visibleProject, $hiddenProject] = PortfolioProject::query()->inDisplayOrder()->take(2)->get();
        $visibleProject->update([
            'icon' => 'storage/portfolio/icon.webp',
            'screenshots' => ['storage/portfolio/screenshot.webp'],
        ]);
        $hiddenProject->update(['icon' => 'storage/portfolio/hidden.webp', 'is_published' => false]);
        PortfolioExperience::query()->firstOrFail()->update(['logo' => 'storage/portfolio/logo.webp']);

        $this->artisan('portfolio:export', ['--output' => $this->outputPath, '--from-admin' => true])->assertSuccessful();

        $exportedImages = array_map(
            fn ($file): string => $file->getFilename(),
            File::files("{$this->outputPath}/storage/portfolio"),
        );
        $this->assertEqualsCanonicalizing(['photo.webp', 'icon.webp', 'screenshot.webp', 'logo.webp'], $exportedImages);
        $this->assertSame('photo', File::get("{$this->outputPath}/storage/portfolio/photo.webp"));
        $this->assertStringContainsString('/storage/portfolio/photo.webp', File::get("{$this->outputPath}/index.html"));
    }

    public function test_export_includes_the_cv_and_links_to_it(): void
    {
        $this->storeCv('cv contents');

        $this->artisan('portfolio:export', ['--output' => $this->outputPath, '--from-admin' => true])->assertSuccessful();

        $this->assertSame('cv contents', File::get("{$this->outputPath}/cv.pdf"));
        $this->assertStringContainsString('Download My CV', File::get("{$this->outputPath}/index.html"));
    }

    public function test_static_host_serves_the_cv_under_the_name_visitors_expect(): void
    {
        $settings = File::json(base_path('vercel.json'));
        $cvHeaders = collect($settings['headers'])->firstWhere('source', '/cv')['headers'];

        $this->assertContains(['source' => '/cv', 'destination' => '/cv.pdf'], $settings['rewrites']);
        $this->assertContains([
            'key' => 'Content-Disposition',
            'value' => 'attachment; filename="'.$this->storeCv('cv contents')->downloadName().'"',
        ], $cvHeaders);
    }

    public function test_export_leaves_the_cv_and_edits_out_unless_asked(): void
    {
        $this->storeCv('cv contents');
        PortfolioProject::query()->where('slug', 'sakan')->update(['summary' => 'Edited in the admin.']);

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])->assertSuccessful();

        $page = File::get("{$this->outputPath}/index.html");
        $this->assertFileDoesNotExist("{$this->outputPath}/cv.pdf");
        $this->assertStringNotContainsString('Download My CV', $page);
        $this->assertStringNotContainsString('Edited in the admin.', $page);
    }

    public function test_missing_image_stops_the_export_and_keeps_the_earlier_one(): void
    {
        File::ensureDirectoryExists($this->outputPath);
        File::put("{$this->outputPath}/index.html", 'earlier export');
        PortfolioProfile::query()->firstOrFail()->update(['photo' => 'storage/portfolio/gone.webp']);

        $this->artisan('portfolio:export', ['--output' => $this->outputPath, '--from-admin' => true])
            ->expectsOutputToContain('portfolio/gone.webp')
            ->assertFailed();

        $this->assertSame('earlier export', File::get("{$this->outputPath}/index.html"));
    }

    private function storeCv(string $contents): PortfolioCv
    {
        Storage::disk('local')->put('cv/uploaded.pdf', $contents);

        return PortfolioCv::query()->create([
            'disk' => 'local',
            'path' => 'cv/uploaded.pdf',
            'original_name' => 'draft.pdf',
            'size' => strlen($contents),
        ]);
    }
}
