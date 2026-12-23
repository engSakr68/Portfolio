<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioExperience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function edit(PortfolioExperience $experience)
    {
        return view('admin.experience', ['experience' => $experience]);
    }

    public function update(Request $request, PortfolioExperience $experience): RedirectResponse
    {
        $validated = $request->validate([
            'period' => ['required', 'string', 'max:80'],
            'role' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:120'],
            'context' => ['nullable', 'string', 'max:80'],
            'initials' => ['required', 'string', 'max:8'],
            'highlights' => ['required', 'string', 'max:4000'],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);

        $experience->update([
            'period' => $validated['period'],
            'role' => $validated['role'],
            'company' => $validated['company'],
            'context' => $validated['context'] ?? null,
            'initials' => $validated['initials'],
            'highlights' => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $validated['highlights']) ?: []))),
            'tags' => array_values(array_filter(array_map('trim', explode(',', (string) ($validated['tags'] ?? ''))))),
        ]);

        return redirect()->route('admin.dashboard')->with('status', 'Experience updated.');
    }
}
