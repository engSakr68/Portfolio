<?php

namespace Tests\Feature\Console\Commands;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class ExportPortfolioTest extends TestCase
{
    private string $publicPath;

    private string $outputPath;

    protected function setUp(): void
    {
        parent::setUp();

        $workspace = sys_get_temp_dir().'/portfolio-export-test-'.Str::random(8);
        $this->publicPath = "{$workspace}/public";
        $this->outputPath = "{$workspace}/dist";

        File::ensureDirectoryExists("{$this->publicPath}/build/assets");
        File::ensureDirectoryExists("{$this->publicPath}/images");
        File::put("{$this->publicPath}/build/manifest.json", '{}');
        File::put("{$this->publicPath}/build/assets/app.css", 'body {}');
        File::put("{$this->publicPath}/images/photo.webp", 'image');
        File::put("{$this->publicPath}/favicon.svg", '<svg></svg>');
        File::put("{$this->publicPath}/robots.txt", "User-agent: *\nDisallow:\n");
        File::put("{$this->publicPath}/index.php", '<?php');
        File::put("{$this->publicPath}/.htaccess", 'RewriteEngine On');
        File::put("{$this->publicPath}/hot", 'http://localhost:5173');

        $this->app->usePublicPath($this->publicPath);

        config(['app.url' => 'https://portfolio.test']);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(dirname($this->publicPath));

        parent::tearDown();
    }

    public function test_export_renders_the_pages_for_the_production_address(): void
    {
        $this->fakeGitHub();

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])->assertSuccessful();

        $this->assertStringContainsString('Mohamed Saber', File::get("{$this->outputPath}/index.html"));
        $this->assertStringContainsString('<link rel="canonical" href="https://portfolio.test">', File::get("{$this->outputPath}/index.html"));
        $this->assertStringContainsString('<loc>https://portfolio.test</loc>', File::get("{$this->outputPath}/sitemap.xml"));
        $this->assertSame('https://portfolio.test', File::json("{$this->outputPath}/portfolio.json")['website_url']);
        $this->assertFileExists("{$this->outputPath}/site.webmanifest");
        $this->assertFileExists("{$this->outputPath}/404.html");
        $this->assertStringEndsWith("Sitemap: https://portfolio.test/sitemap.xml\n", File::get("{$this->outputPath}/robots.txt"));
    }

    public function test_export_publishes_the_configured_content_without_a_database(): void
    {
        $this->fakeGitHub();
        config(['database.connections.sqlite.database' => dirname($this->publicPath).'/missing.sqlite']);
        DB::purge('sqlite');

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])->assertSuccessful();

        $page = File::get("{$this->outputPath}/index.html");

        foreach (config('portfolio.apps') as $app) {
            $this->assertStringContainsString("data-open-app=\"{$app['slug']}\"", $page);
        }

        $this->assertStringNotContainsString(route('cv.download'), $page);
    }

    public function test_export_leaves_out_links_that_need_a_server(): void
    {
        $this->fakeGitHub();

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])->assertSuccessful();

        foreach (['index.html', '404.html'] as $page) {
            $this->assertStringNotContainsString('/admin', File::get("{$this->outputPath}/{$page}"));
            $this->assertStringNotContainsString('Download My CV', File::get("{$this->outputPath}/{$page}"));
        }
    }

    public function test_export_copies_public_assets_but_not_server_files(): void
    {
        $this->fakeGitHub();

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])->assertSuccessful();

        $this->assertFileExists("{$this->outputPath}/build/assets/app.css");
        $this->assertFileExists("{$this->outputPath}/images/photo.webp");
        $this->assertFileExists("{$this->outputPath}/favicon.svg");
        $this->assertFileDoesNotExist("{$this->outputPath}/index.php");
        $this->assertFileDoesNotExist("{$this->outputPath}/.htaccess");
        $this->assertFileDoesNotExist("{$this->outputPath}/hot");
    }

    public function test_export_replaces_files_left_from_an_earlier_export(): void
    {
        $this->fakeGitHub();
        File::ensureDirectoryExists($this->outputPath);
        File::put("{$this->outputPath}/index.html", 'old');
        File::put("{$this->outputPath}/removed-page.html", 'old');

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])->assertSuccessful();

        $this->assertFileDoesNotExist("{$this->outputPath}/removed-page.html");
    }

    public function test_export_fails_before_the_assets_are_built(): void
    {
        File::delete("{$this->publicPath}/build/manifest.json");

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])
            ->expectsOutputToContain('Run "npm run build" first.')
            ->assertFailed();

        $this->assertDirectoryDoesNotExist($this->outputPath);
    }

    public function test_export_refuses_to_replace_a_folder_it_did_not_create(): void
    {
        File::ensureDirectoryExists($this->outputPath);
        File::put("{$this->outputPath}/notes.txt", 'keep me');

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])->assertFailed();

        $this->assertFileExists("{$this->outputPath}/notes.txt");
    }

    public function test_export_refuses_to_write_over_the_project(): void
    {
        $this->artisan('portfolio:export', ['--output' => base_path()])->assertFailed();
        $this->artisan('portfolio:export', ['--output' => 'dist/../app'])->assertFailed();

        $this->assertFileExists(base_path('composer.json'));
    }

    public function test_export_is_removed_when_it_would_publish_a_secret(): void
    {
        $this->fakeGitHub();
        config(['services.github.token' => 'secret-test-token']);
        File::put("{$this->publicPath}/images/notes.txt", 'token: secret-test-token');

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])
            ->expectsOutputToContain('images/notes.txt')
            ->assertFailed();

        $this->assertDirectoryDoesNotExist($this->outputPath);
    }

    public function test_export_fails_when_a_page_does_not_render(): void
    {
        Exceptions::fake();
        $this->fakeGitHub();
        config(['portfolio.profile' => null]);

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])
            ->expectsOutputToContain('[/] returned status 500 instead of 200.')
            ->assertFailed();
    }

    public function test_failed_export_keeps_the_earlier_export(): void
    {
        Exceptions::fake();
        $this->fakeGitHub();
        File::ensureDirectoryExists($this->outputPath);
        File::put("{$this->outputPath}/index.html", 'earlier export');
        config(['portfolio.profile' => null]);

        $this->artisan('portfolio:export', ['--output' => $this->outputPath])->assertFailed();

        $this->assertSame('earlier export', File::get("{$this->outputPath}/index.html"));
    }

    private function fakeGitHub(): void
    {
        Http::fake([
            'api.github.com/users/engSakr68/repos*' => Http::response([]),
            'api.github.com/users/engSakr68' => Http::response([
                'login' => 'engSakr68',
                'name' => 'Mohamed Saber',
                'html_url' => 'https://github.com/engSakr68',
                'public_repos' => 0,
            ]),
        ]);
    }
}
