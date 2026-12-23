<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CvController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $file = $validated['cv'];
        $path = $file->store('cv', 'local');

        $previous = PortfolioCv::query()->latest('id')->first();

        PortfolioCv::query()->create([
            'disk' => 'local',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
        ]);

        if ($previous !== null) {
            Storage::disk($previous->disk)->delete($previous->path);
            $previous->delete();
        }

        return back()->with('status', 'CV updated.');
    }
}
