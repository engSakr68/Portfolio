<?php

namespace App\Services;

use App\Models\PortfolioCv;
use App\Models\PortfolioExperience;
use App\Models\PortfolioProfile;
use App\Models\PortfolioProject;
use App\Support\PortfolioAsset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The portfolio's content: what the admin saved in the database, or what
 * config/portfolio.php says until that content has been imported.
 */
class PortfolioContent
{
    private ?bool $isManaged = null;

    /**
     * @param  bool  $usesDatabase  Pass false to read config/portfolio.php only and never open a database connection.
     * @param  bool  $hasAdmin  Pass false for a static copy of the site, which has no admin to link to.
     */
    public function __construct(
        private readonly bool $usesDatabase = true,
        public readonly bool $hasAdmin = true,
    ) {}

    /**
     * Whether the database holds the content. From then on a list the admin emptied stays empty.
     */
    public function isManaged(): bool
    {
        return $this->isManaged ??= $this->usesDatabase
            && Schema::hasTable('portfolio_profiles')
            && PortfolioProfile::query()->exists();
    }

    /**
     * Copy config/portfolio.php into the database, once, so the admin can edit it.
     */
    public function importDefaults(): void
    {
        if ($this->isManaged()) {
            return;
        }

        DB::transaction(function (): void {
            PortfolioProfile::query()->create([
                'photo' => config('portfolio.profile.photo'),
                'avatar' => config('portfolio.profile.avatar'),
            ]);

            foreach (array_values(config('portfolio.apps')) as $position => $app) {
                PortfolioProject::query()->create([...$app, 'sort_order' => $position]);
            }

            foreach (array_values(config('portfolio.experience')) as $position => $job) {
                PortfolioExperience::query()->create([...$job, 'sort_order' => $position]);
            }
        });

        $this->isManaged = true;
    }

    /**
     * @return array<string, mixed>
     */
    public function profile(): array
    {
        $stored = $this->isManaged() ? PortfolioProfile::query()->first() : null;

        return [
            ...config('portfolio.profile'),
            ...array_filter(['photo' => $stored?->photo, 'avatar' => $stored?->avatar]),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function apps(): array
    {
        $projects = $this->isManaged()
            ? PortfolioProject::query()->published()->inDisplayOrder()->get()
            : collect(config('portfolio.apps'))->map(fn (array $app): PortfolioProject => new PortfolioProject($app));

        return $projects->map(fn (PortfolioProject $project): array => $project->toPortfolioArray())->values()->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function experience(): array
    {
        $jobs = $this->isManaged()
            ? PortfolioExperience::query()->published()->inDisplayOrder()->get()
            : collect(config('portfolio.experience'))->map(fn (array $job): PortfolioExperience => new PortfolioExperience($job));

        return $jobs->map(fn (PortfolioExperience $job): array => $job->toPortfolioArray())->values()->all();
    }

    /**
     * The uploaded images visitors can see, as paths on the upload disk. Hidden projects and jobs are left out.
     *
     * @return list<string>
     */
    public function uploadedImages(): array
    {
        $profile = $this->profile();

        return collect($this->apps())
            ->flatMap(fn (array $app): array => [$app['icon'], ...$app['screenshots']])
            ->push($profile['photo'], $profile['avatar'], ...array_column($this->experience(), 'logo'))
            ->filter(fn (?string $path): bool => str_starts_with((string) $path, PortfolioAsset::UPLOAD_PREFIX))
            ->map(fn (string $path): string => substr($path, strlen(PortfolioAsset::UPLOAD_PREFIX)))
            ->unique()
            ->values()
            ->all();
    }

    public function cv(): ?PortfolioCv
    {
        $cv = $this->isManaged() ? PortfolioCv::query()->latest('id')->first() : null;

        return $cv?->existsOnDisk() ? $cv : null;
    }
}
