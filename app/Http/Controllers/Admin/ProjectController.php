<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function edit(PortfolioProject $project)
    {
        return view('admin.project', ['project' => $project]);
    }

    public function update(Request $request, PortfolioProject $project): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'label' => ['required', 'string', 'max:40'],
            'summary' => ['required', 'string', 'max:1000'],
            'category' => ['nullable', 'string', 'max:80'],
            'company' => ['nullable', 'string', 'max:80'],
            'role' => ['nullable', 'string', 'max:80'],
            'google_play' => ['nullable', 'url', 'max:255'],
            'app_store' => ['nullable', 'url', 'max:255'],
            'icon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'screenshots' => ['nullable', 'array', 'max:3'],
            'screenshots.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $links = array_filter([
            'Google Play' => $validated['google_play'] ?? null,
            'App Store' => $validated['app_store'] ?? null,
        ]);

        $project->fill([
            'name' => $validated['name'],
            'label' => $validated['label'],
            'summary' => $validated['summary'],
            'category' => $validated['category'] ?? null,
            'company' => $validated['company'] ?: null,
            'role' => $validated['role'] ?: null,
            'links' => $links,
            'slug' => $project->slug ?: Str::slug($validated['name']),
        ]);

        if ($request->hasFile('icon')) {
            $project->icon = 'storage/'.$request->file('icon')->store('portfolio', 'public');
        }

        if ($request->hasFile('screenshots')) {
            $paths = [];
            foreach ($request->file('screenshots') as $screenshot) {
                $paths[] = 'storage/'.$screenshot->store('portfolio', 'public');
            }
            $project->screenshots = $paths;
        }

        $project->save();

        return redirect()->route('admin.dashboard')->with('status', 'Project updated.');
    }
}
