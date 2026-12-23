<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioExperience;
use App\Models\PortfolioProject;
use App\Services\PortfolioContent;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(PortfolioContent $content): View
    {
        return view('admin.dashboard', [
            'profile' => $content->profile(),
            'cv' => $content->cv(),
            'projectCount' => PortfolioProject::query()->count(),
            'publishedProjectCount' => PortfolioProject::query()->published()->count(),
            'experienceCount' => PortfolioExperience::query()->count(),
            'publishedExperienceCount' => PortfolioExperience::query()->published()->count(),
        ]);
    }
}
