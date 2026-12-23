<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveProjectRequest;
use App\Models\PortfolioProject;
use App\Services\PortfolioUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private PortfolioUploads $uploads) {}

    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => PortfolioProject::query()->inDisplayOrder()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', ['project' => new PortfolioProject]);
    }

    public function store(SaveProjectRequest $request): RedirectResponse
    {
        $project = new PortfolioProject([
            'slug' => $this->uniqueSlug($request->validated('name')),
            'glyph' => Str::upper(Str::substr($request->validated('name'), 0, 1)),
        ]);

        $this->fill($project, $request);
        $project->saveFirst();

        return redirect()->route('admin.projects.index')->with('status', "{$project->name} was added at the top of the list.");
    }

    public function edit(PortfolioProject $project): View
    {
        return view('admin.projects.form', ['project' => $project]);
    }

    public function update(SaveProjectRequest $request, PortfolioProject $project): RedirectResponse
    {
        $before = $this->images($project);

        $this->fill($project, $request);
        $project->save();

        $this->uploads->delete(...array_diff($before, $this->images($project)));

        return redirect()->route('admin.projects.index')->with('status', "{$project->name} was saved.");
    }

    public function destroy(PortfolioProject $project): RedirectResponse
    {
        $project->delete();
        $this->uploads->delete(...$this->images($project));

        return redirect()->route('admin.projects.index')->with('status', "{$project->name} was deleted.");
    }

    public function move(Request $request, PortfolioProject $project): RedirectResponse
    {
        $project->move($request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction']);

        return redirect()->route('admin.projects.index');
    }

    public function publish(Request $request, PortfolioProject $project): RedirectResponse
    {
        $project->update(['is_published' => $request->boolean('is_published')]);

        return redirect()->route('admin.projects.index')
            ->with('status', $project->name.($project->is_published ? ' is on the site.' : ' is hidden from the site.'));
    }

    private function fill(PortfolioProject $project, SaveProjectRequest $request): void
    {
        $project->fill($request->details());

        if ($request->hasFile('icon')) {
            $project->icon = $this->uploads->storeSquare($request->file('icon'), 256);
        } elseif ($request->boolean('remove_icon')) {
            $project->icon = null;
        }

        $newScreenshots = $request->file('screenshots', []);

        if ($newScreenshots !== []) {
            $project->screenshot_shape = $this->uploads->isTabletShaped(head($newScreenshots)) ? 'tablet' : 'phone';
        }

        $project->screenshots = [
            ...$request->keptScreenshots(),
            ...array_map(fn ($file): string => $this->uploads->storeFitted($file, 1100, 1200), array_values($newScreenshots)),
        ];
    }

    /**
     * @return list<string>
     */
    private function images(PortfolioProject $project): array
    {
        return array_values(array_filter([$project->icon, ...($project->screenshots ?? [])]));
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'project';
        $slug = $base;

        for ($number = 2; PortfolioProject::query()->where('slug', $slug)->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }
}
