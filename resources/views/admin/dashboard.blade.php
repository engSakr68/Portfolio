<x-admin-layout title="Dashboard">
    <div class="flex flex-col gap-8">
        <div>
            <p class="eyebrow">Dashboard</p>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight">Portfolio content</h1>
            <p class="mt-3 max-w-2xl leading-relaxed text-muted">Upload a CV, replace the profile photo, and edit projects or experience. Public pages read the saved values.</p>
        </div>

        <section class="card grid gap-6 p-6 lg:grid-cols-[8rem_1fr]">
            <img src="{{ \App\Support\PortfolioAsset::url($profile['avatar']) }}" alt="" width="128" height="128" class="size-28 rounded-2xl object-cover inset-ring inset-ring-line">
            <div class="flex flex-col gap-4">
                <h2 class="font-display text-xl font-semibold">Profile photo</h2>
                <p class="text-sm text-muted">JPG, PNG, or WebP, up to 4 MB. This replaces the header avatar.</p>
                <form method="POST" action="{{ route('admin.photo.store') }}" enctype="multipart/form-data" class="flex flex-wrap items-end gap-3">
                    @csrf
                    <input class="field max-w-sm" type="file" name="photo" accept="image/png,image/jpeg,image/webp" required>
                    <button type="submit" class="btn btn-primary">Save photo</button>
                </form>
                @error('photo')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        <section class="card flex flex-col gap-4 p-6">
            <h2 class="font-display text-xl font-semibold">CV</h2>
            @if ($cv)
                <p class="text-sm text-muted">Current file: {{ $cv->original_name }}. <a href="{{ route('cv.download') }}" class="text-accent-text hover:underline">Download</a></p>
            @else
                <p class="text-sm text-muted">No CV is published. The public download stays hidden until you upload a PDF.</p>
            @endif
            <form method="POST" action="{{ route('admin.cv.store') }}" enctype="multipart/form-data" class="flex flex-wrap items-end gap-3">
                @csrf
                <input class="field max-w-sm" type="file" name="cv" accept="application/pdf" required>
                <button type="submit" class="btn btn-primary">Save CV</button>
            </form>
            @error('cv')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </section>

        <section class="flex flex-col gap-4">
            <h2 class="font-display text-xl font-semibold">Projects</h2>
            <ul class="grid gap-3">
                @foreach ($projects as $project)
                    <li class="card flex flex-wrap items-center justify-between gap-3 p-4">
                        <div>
                            <p class="font-medium">{{ $project->name }}</p>
                            <p class="text-sm text-muted">{{ $project->role ?: 'Role not set' }}</p>
                        </div>
                        <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-secondary px-3.5 py-2 text-sm">Edit</a>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="flex flex-col gap-4">
            <h2 class="font-display text-xl font-semibold">Experience</h2>
            <ul class="grid gap-3">
                @foreach ($experiences as $experience)
                    <li class="card flex flex-wrap items-center justify-between gap-3 p-4">
                        <div>
                            <p class="font-medium">{{ $experience->company }}</p>
                            <p class="text-sm text-muted">{{ $experience->role }} · {{ $experience->period }}</p>
                        </div>
                        <a href="{{ route('admin.experience.edit', $experience) }}" class="btn btn-secondary px-3.5 py-2 text-sm">Edit</a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-admin-layout>
