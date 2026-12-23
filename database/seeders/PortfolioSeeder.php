<?php

namespace Database\Seeders;

use App\Models\PortfolioExperience;
use App\Models\PortfolioProfile;
use App\Models\PortfolioProject;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        if (! PortfolioProfile::query()->exists()) {
            PortfolioProfile::query()->create([
                'photo' => config('portfolio.profile.photo'),
                'avatar' => config('portfolio.profile.avatar'),
            ]);
        }

        if (! PortfolioProject::query()->exists()) {
            foreach (array_values(config('portfolio.apps')) as $index => $app) {
                PortfolioProject::query()->create([
                    'slug' => $app['slug'],
                    'name' => $app['name'],
                    'label' => $app['label'],
                    'native_name' => $app['native_name'],
                    'glyph' => $app['glyph'],
                    'color' => $app['color'],
                    'icon' => $app['icon'],
                    'screenshots' => $app['screenshots'],
                    'screenshot_shape' => $app['screenshot_shape'] ?? 'phone',
                    'company' => $app['company'],
                    'role' => $app['role'],
                    'category' => $app['category'],
                    'platforms' => $app['platforms'],
                    'summary' => $app['summary'],
                    'links' => $app['links'],
                    'sort_order' => $index,
                ]);
            }
        }

        if (! PortfolioExperience::query()->exists()) {
            foreach (array_values(config('portfolio.experience')) as $index => $job) {
                PortfolioExperience::query()->create([
                    'period' => $job['period'],
                    'role' => $job['role'],
                    'company' => $job['company'],
                    'logo' => $job['logo'],
                    'initials' => $job['initials'],
                    'context' => $job['context'],
                    'highlights' => $job['highlights'],
                    'tags' => $job['tags'],
                    'sort_order' => $index,
                ]);
            }
        }
    }
}
