<x-admin-layout title="Edit experience">
    <div class="mx-auto max-w-2xl">
        <p class="eyebrow">Experience</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight">{{ $experience->company }}</h1>

        <form method="POST" action="{{ route('admin.experience.update', $experience) }}" class="card mt-8 flex flex-col gap-4 p-6">
            @csrf
            @method('PUT')

            <label class="flex flex-col gap-2 text-sm font-medium">Period <input class="field" name="period" value="{{ old('period', $experience->period) }}" required></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Role <input class="field" name="role" value="{{ old('role', $experience->role) }}" required></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Company <input class="field" name="company" value="{{ old('company', $experience->company) }}" required></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Context <input class="field" name="context" value="{{ old('context', $experience->context) }}"></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Initials <input class="field" name="initials" value="{{ old('initials', $experience->initials) }}" required></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Highlights, one per line <textarea class="field min-h-36" name="highlights" required>{{ old('highlights', implode("\n", $experience->highlights ?? [])) }}</textarea></label>
            <label class="flex flex-col gap-2 text-sm font-medium">Tags, comma separated <input class="field" name="tags" value="{{ old('tags', implode(', ', $experience->tags ?? [])) }}"></label>

            @if ($errors->any())
                <ul class="text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="btn btn-primary">Save experience</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
