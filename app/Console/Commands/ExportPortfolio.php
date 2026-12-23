<?php

namespace App\Console\Commands;

use App\Services\PortfolioContent;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Symfony\Component\Finder\SplFileInfo;

/**
 * Renders the portfolio into plain files that a static host such as Vercel can serve.
 *
 * Pages go through the real HTTP kernel, so the output matches what the Laravel
 * server would send. A static host has no database, uploads or admin, so the
 * content always comes from config/portfolio.php. Only public assets are copied,
 * and the export fails rather than publish server files or a secret.
 */
#[Signature('portfolio:export {--output=dist : Folder to write the static site to}')]
#[Description('Render the portfolio into static files for hosting on Vercel')]
class ExportPortfolio extends Command
{
    /**
     * The pages to render: the file each is saved as, the path to request and the status it must return.
     *
     * @var array<string, array{0: string, 1: int}>
     */
    private const PAGES = [
        'index.html' => ['/', 200],
        'sitemap.xml' => ['/sitemap.xml', 200],
        '404.html' => ['/this-page-does-not-exist', 404],
    ];

    /**
     * Files in the public folder that only make sense on a PHP server.
     *
     * @var list<string>
     */
    private const SERVER_ONLY_FILES = ['index.php', '.htaccess', 'hot', 'storage', 'fonts-manifest.dev.json'];

    public function handle(Kernel $kernel, Filesystem $files): int
    {
        $output = $this->outputPath($files);

        if (! $files->exists(public_path('build/manifest.json'))) {
            $this->fail('The front-end assets are missing. Run "npm run build" first.');
        }

        $this->laravel->instance(PortfolioContent::class, new PortfolioContent(usesDatabase: false));

        // Render first, so a page that fails leaves the earlier export in place.
        $pages = array_map(fn (array $page): string => $this->render($kernel, ...$page), self::PAGES);

        $files->deleteDirectory($output);
        $files->ensureDirectoryExists($output);

        $this->copyPublicFiles($files, $output);

        foreach ($pages as $file => $content) {
            $files->put("{$output}/{$file}", $content);
        }

        $files->put("{$output}/robots.txt", $this->robots($files));

        $this->ensureNothingPrivateIsPublished($files, $output);

        $this->components->info(sprintf('Exported the content of config/portfolio.php for [%s] to [%s].', config('app.url'), $output));

        return self::SUCCESS;
    }

    /**
     * Resolve the output folder, refusing any folder whose contents this command didn't create.
     */
    private function outputPath(Filesystem $files): string
    {
        $option = (string) $this->option('output');

        if ($option === '' || in_array('..', explode('/', $option), true)) {
            $this->fail('Choose an output folder without ".." in its path.');
        }

        $output = rtrim(str_starts_with($option, '/') ? $option : base_path($option), '/');

        $isProjectOrAbove = str_starts_with(base_path().'/', $output.'/');
        $isInsidePublic = str_starts_with($output.'/', public_path().'/');
        $isSomethingElse = $files->isDirectory($output)
            && ! $files->isEmptyDirectory($output)
            && ! $files->exists("{$output}/index.html");

        if ($isProjectOrAbove || $isInsidePublic || $isSomethingElse) {
            $this->fail("Refusing to replace [{$output}]: it isn't an earlier export.");
        }

        return $output;
    }

    private function copyPublicFiles(Filesystem $files, string $output): void
    {
        foreach ($files->files(public_path(), true) as $file) {
            if (! in_array($file->getFilename(), self::SERVER_ONLY_FILES, true)) {
                $files->copy($file->getPathname(), "{$output}/{$file->getFilename()}");
            }
        }

        foreach ($files->directories(public_path()) as $directory) {
            if (! in_array(basename($directory), self::SERVER_ONLY_FILES, true)) {
                $files->copyDirectory($directory, "{$output}/".basename($directory));
            }
        }
    }

    private function render(Kernel $kernel, string $path, int $expectedStatus): string
    {
        $request = Request::create(rtrim(config('app.url'), '/').$path);
        $response = $kernel->handle($request);
        $kernel->terminate($request, $response);

        if ($response->getStatusCode() !== $expectedStatus) {
            $this->fail("[{$path}] returned status {$response->getStatusCode()} instead of {$expectedStatus}.");
        }

        return (string) $response->getContent();
    }

    private function robots(Filesystem $files): string
    {
        $rules = $files->exists(public_path('robots.txt'))
            ? rtrim($files->get(public_path('robots.txt')))
            : "User-agent: *\nDisallow:";

        return $rules."\n\nSitemap: ".route('sitemap')."\n";
    }

    /**
     * Fail, and remove the export, if it holds server code, environment files or a secret.
     */
    private function ensureNothingPrivateIsPublished(Filesystem $files, string $output): void
    {
        $exported = collect($files->allFiles($output, true));

        $serverFiles = $exported->filter(fn (SplFileInfo $file): bool => $file->getExtension() === 'php'
            || str_starts_with($file->getFilename(), '.env')
            || $file->getFilename() === '.htaccess');

        $secrets = array_filter([config('app.key'), config('services.github.token')]);

        $filesWithSecrets = $exported->filter(fn (SplFileInfo $file): bool => collect($secrets)
            ->contains(fn (string $secret): bool => str_contains($file->getContents(), $secret)));

        $problems = $serverFiles->merge($filesWithSecrets)
            ->map(fn (SplFileInfo $file): string => $file->getRelativePathname())
            ->unique()
            ->values();

        if ($problems->isNotEmpty()) {
            $files->deleteDirectory($output);

            $this->fail('Removed the export because these files must not be published: '.$problems->implode(', '));
        }
    }
}
