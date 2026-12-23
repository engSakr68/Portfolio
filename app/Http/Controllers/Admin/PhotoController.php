<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioProfile;
use App\Rules\UploadableImage;
use App\Services\PortfolioUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PhotoController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile', ['profile' => PortfolioProfile::query()->firstOrFail()]);
    }

    public function store(Request $request, PortfolioUploads $uploads): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'bail', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', new UploadableImage],
        ], [
            'photo.max' => 'The photo can be up to 8 MB.',
        ]);

        $profile = PortfolioProfile::query()->firstOrFail();
        $replaced = [$profile->previous_photo, $profile->previous_avatar];
        $file = $request->file('photo');

        $profile->update([
            'previous_photo' => $profile->photo,
            'previous_avatar' => $profile->avatar,
            'photo' => $uploads->storeFitted($file, 1200, 1200),
            'avatar' => $uploads->storeSquare($file, 256),
        ]);

        $uploads->delete(...$replaced);

        return redirect()->route('admin.profile.edit')->with('status', 'Your new photo is on the site.');
    }

    /**
     * Swap the current photo with the one before it. Restoring twice brings the newer one back.
     */
    public function restore(): RedirectResponse
    {
        $profile = PortfolioProfile::query()->firstOrFail();

        if ($profile->previous_photo === null) {
            return redirect()->route('admin.profile.edit');
        }

        $profile->update([
            'photo' => $profile->previous_photo,
            'avatar' => $profile->previous_avatar,
            'previous_photo' => $profile->photo,
            'previous_avatar' => $profile->avatar,
        ]);

        return redirect()->route('admin.profile.edit')->with('status', 'The previous photo is back on the site.');
    }
}
