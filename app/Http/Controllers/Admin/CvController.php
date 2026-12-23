<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCv;
use App\Services\PortfolioContent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvController extends Controller
{
    public function edit(PortfolioContent $content): View
    {
        return view('admin.cv', ['cv' => $content->cv()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'cv' => ['required', 'bail', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120'],
        ], [
            'cv.mimes' => 'The CV must be a PDF file.',
            'cv.extensions' => 'The CV must be a PDF file.',
            'cv.max' => 'The CV can be up to 5 MB.',
        ]);

        $file = $request->file('cv');
        // The default disk must be private. Uploaded images go to the "public" one instead.
        $disk = config('filesystems.default');
        $path = $file->store('cv', $disk);

        if ($path === false) {
            throw new RuntimeException('The CV could not be saved.');
        }

        $previous = PortfolioCv::query()->get();

        PortfolioCv::query()->create([
            'disk' => $disk,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
        ]);

        $this->delete($previous);

        return redirect()->route('admin.cv.edit')->with('status', 'Your new CV is on the site.');
    }

    /**
     * Show the CV in the browser instead of downloading it.
     */
    public function preview(PortfolioContent $content): StreamedResponse
    {
        $cv = $content->cv();

        abort_if($cv === null, 404);

        return Storage::disk($cv->disk)->response($cv->path, $cv->downloadName(), ['Content-Type' => 'application/pdf']);
    }

    public function destroy(): RedirectResponse
    {
        $this->delete(PortfolioCv::query()->get());

        return redirect()->route('admin.cv.edit')->with('status', 'The CV was deleted. The download button is hidden until you upload another.');
    }

    /**
     * @param  Collection<int, PortfolioCv>  $cvs
     */
    private function delete(Collection $cvs): void
    {
        foreach ($cvs as $cv) {
            $cv->delete();
            Storage::disk($cv->disk)->delete($cv->path);
        }
    }
}
