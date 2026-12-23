<?php

namespace App\Services;

use App\Models\PortfolioCv;
use App\Models\PortfolioExperience;
use App\Models\PortfolioProfile;
use App\Models\PortfolioProject;
use Illuminate\Support\Facades\Schema;

class PortfolioContent
{
    public function ready(): bool
    {
        return Schema::hasTable('portfolio_projects')
            && PortfolioProject::query()->exists();
    }

    /**
     * @return array<string, mixed>
     */
    public function profile(): array
    {
        $profile = config('portfolio.profile');

        if (! Schema::hasTable('portfolio_profiles')) {
            return $profile;
        }

        $stored = PortfolioProfile::query()->first();

        if ($stored?->photo) {
            $profile['photo'] = $stored->photo;
        }

        if ($stored?->avatar) {
            $profile['avatar'] = $stored->avatar;
        }

        return $profile;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function apps(): array
    {
        if (! $this->ready()) {
            return config('portfolio.apps');
        }

        return PortfolioProject::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (PortfolioProject $project): array => $project->toPortfolioArray())
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function experience(): array
    {
        if (! Schema::hasTable('portfolio_experiences') || ! PortfolioExperience::query()->exists()) {
            return config('portfolio.experience');
        }

        return PortfolioExperience::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (PortfolioExperience $experience): array => $experience->toPortfolioArray())
            ->all();
    }

    public function cv(): ?PortfolioCv
    {
        if (! Schema::hasTable('portfolio_cvs')) {
            return null;
        }

        $cv = PortfolioCv::query()->latest('id')->first();

        return $cv?->existsOnDisk() ? $cv : null;
    }
}
