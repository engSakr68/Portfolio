<x-admin-layout title="Edit project">
    <div class="mx-auto max-w-2xl">
        <p class="eyebrow">Project</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight">{{ $project->name }}</h1>
        <p class="mt-3 text-sm text-muted">Leave role empty if it is still unknown. Do not guess a role.</p>

        <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="card mt-8 flex flex-col gap-4 p-6">
            @csrf
            @method('PUT')

            <label class="flex flex-col gap-2 text-sm font-medium">Name <input class="field" name="name" value="{{ old('name', $project->name) }}" required></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Short label <input class="field" name="label" value="{{ old('label', $project->label) }}" required></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Summary <textarea class="field min-h-28" name="summary" required>{{ old('summary', $project->summary) }}</textarea></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Category <input class="field" name="category" value="{{ old('category', $project->category) }}"></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Company <input class="field" name="company" value="{{ old('company', $project->company) }}"></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Role <input class="field" name="role" value="{{ old('role', $project->role) }}"></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Google Play <input class="field" type="url" name="google_play" value="{{ old('google_play', $project->links['Google Play'] ?? '') }}"></label>
            <label class="flex flex-col gap-2 text-sm font-medium">App Store <input class="field" type="url" name="app_store" value="{{ old('app_store', $project->links['App Store'] ?? '') }}"></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Icon <input class="field" type="file" name="icon" accept="image/png,image/jpeg,image/webp"></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Screenshots (up to 3) <input class="field" type="file" name="screenshots[]" accept="image/png,image/jpeg,image/webp" multiple></label>

            @if ($errors->any())
                <ul class="text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="btn btn-primary">Save project</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
