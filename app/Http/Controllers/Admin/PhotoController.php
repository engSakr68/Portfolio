<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $validated['photo']->store('portfolio', 'public');
        $publicPath = 'storage/'.$path;

        $profile = PortfolioProfile::query()->first() ?? new PortfolioProfile;
        $previous = [$profile->photo, $profile->avatar];

        $profile->fill([
            'photo' => $publicPath,
            'avatar' => $publicPath,
        ])->save();

        foreach (array_unique(array_filter($previous)) as $old) {
            if (str_starts_with($old, 'storage/portfolio/')) {
                Storage::disk('public')->delete(substr($old, strlen('storage/')));
            }
        }

        return back()->with('status', 'Profile photo updated.');
    }
}
