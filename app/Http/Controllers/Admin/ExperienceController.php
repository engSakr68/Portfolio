<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveExperienceRequest;
use App\Models\PortfolioExperience;
use App\Services\PortfolioUploads;
use App\Support\PortfolioAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function __construct(private PortfolioUploads $uploads) {}

    public function index(): View
    {
        return view('admin.experience.index', [
            'experiences' => PortfolioExperience::query()->inDisplayOrder()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.experience.form', ['experience' => new PortfolioExperience]);
    }

    public function store(SaveExperienceRequest $request): RedirectResponse
    {
        $experience = new PortfolioExperience($request->details());
        $experience->logo = $this->logo($request, null);
        $experience->saveFirst();

        return redirect()->route('admin.experience.index')->with('status', "{$experience->company} was added at the top of the list.");
    }

    public function edit(PortfolioExperience $experience): View
    {
        return view('admin.experience.form', ['experience' => $experience]);
    }

    public function update(SaveExperienceRequest $request, PortfolioExperience $experience): RedirectResponse
    {
        $previousLogo = $experience->logo;

        $experience->fill($request->details());
        $experience->logo = $this->logo($request, $previousLogo);
        $experience->save();

        if ($experience->logo !== $previousLogo) {
            $this->uploads->delete($previousLogo);
        }

        return redirect()->route('admin.experience.index')->with('status', "{$experience->company} was saved.");
    }

    public function destroy(PortfolioExperience $experience): RedirectResponse
    {
        $experience->delete();
        $this->uploads->delete($experience->logo);

        return redirect()->route('admin.experience.index')->with('status', "{$experience->company} was deleted.");
    }

    public function move(Request $request, PortfolioExperience $experience): RedirectResponse
    {
        $experience->move($request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction']);

        return redirect()->route('admin.experience.index');
    }

    public function publish(Request $request, PortfolioExperience $experience): RedirectResponse
    {
        $experience->update(['is_published' => $request->boolean('is_published')]);

        return redirect()->route('admin.experience.index')
            ->with('status', $experience->company.($experience->is_published ? ' is on the site.' : ' is hidden from the site.'));
    }

    /**
     * An uploaded logo wins over a logo address. An address the admin cleared is removed.
     */
    private function logo(SaveExperienceRequest $request, ?string $current): ?string
    {
        return match (true) {
            $request->hasFile('logo') => $this->uploads->storeFitted($request->file('logo'), 200, 200),
            $request->filled('logo_url') => $request->validated('logo_url'),
            $request->boolean('remove_logo'), PortfolioAsset::isRemote($current) => null,
            default => $current,
        };
    }
}
