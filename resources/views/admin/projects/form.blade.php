<x-admin-layout :title="$project->exists ? 'Edit '.$project->name : 'Add a project'">
    <form method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf
        @if ($project->exists)
            @method('PUT')
        @endif

        <x-admin.section title="About the project">
            <x-admin.field name="name" label="Name" :value="$project->name" required maxlength="120" />
            <x-admin.field name="summary" label="Description" type="textarea" :value="$project->summary" required maxlength="1000" hint="One or two sentences on what it does and for whom." />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="category" label="Category" :value="$project->category" maxlength="80" />
                <x-admin.field name="role" label="Your role" :value="$project->role" maxlength="120" />
                <x-admin.field name="company" label="Built at" :value="$project->company" maxlength="80" />
                <x-admin.field name="technologies" label="Technologies" :value="implode(', ', $project->technologies ?? [])" maxlength="500" hint="Separate them with commas." />
            </div>
            <fieldset>
                <legend class="text-sm font-medium">Platforms <span class="font-normal text-subtle">(optional)</span></legend>
                <div class="mt-3 flex flex-wrap gap-x-6 gap-y-3">
                    @foreach (\App\Models\PortfolioProject::PLATFORMS as $platform)
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm">
                            <input type="checkbox" name="platforms[]" value="{{ $platform }}" @checked(in_array($platform, session()->hasOldInput() ? old('platforms', []) : ($project->platforms ?? []), true)) class="size-4.5 cursor-pointer accent-accent">
                            {{ $platform }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        </x-admin.section>

        <x-admin.section title="Links">
            <x-admin.field name="google_play" label="Google Play" type="url" :value="$project->links['Google Play'] ?? null" placeholder="https://play.google.com/store/apps/details?id=…" />
            <x-admin.field name="app_store" label="App Store" type="url" :value="$project->links['App Store'] ?? null" placeholder="https://apps.apple.com/…" />
            <x-admin.field name="website" label="Website" type="url" :value="$project->links['Website'] ?? null" placeholder="https://…" />
        </x-admin.section>

        <x-admin.section title="Images">
            <div class="flex flex-col gap-4">
                @if ($project->icon)
                    <div class="flex items-center gap-4">
                        <x-app-icon :app="$project" class="size-16 rounded-2xl" />
                        <x-admin.checkbox name="remove_icon" label="Remove this icon" />
                    </div>
                @endif
                <x-admin.field name="icon" :label="$project->icon ? 'Replace the icon' : 'App icon'" type="file" accept="image/jpeg,image/png,image/webp" data-image-preview hint="Square works best. JPEG, PNG or WebP, up to 4 MB. Without one, the project shows its first letter." />
            </div>

            <div class="flex flex-col gap-4 border-t border-line pt-5">
                @if ($project->screenshots)
                    <ul class="flex flex-wrap gap-4">
                        @foreach ($project->screenshots as $screenshot)
                            <li class="flex flex-col items-center gap-2">
                                <img src="{{ \App\Support\PortfolioAsset::url($screenshot) }}" alt="Screenshot {{ $loop->iteration }}" loading="lazy" class="h-44 rounded-xl ring-1 ring-line">
                                <label class="flex cursor-pointer items-center gap-2 text-sm">
                                    <input type="checkbox" name="remove_screenshots[]" value="{{ $screenshot }}" @checked(in_array($screenshot, old('remove_screenshots', []), true)) class="size-4 cursor-pointer accent-accent">
                                    Remove<span class="sr-only"> screenshot {{ $loop->iteration }}</span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                @endif
                <x-admin.field name="screenshots[]" label="Add screenshots" type="file" accept="image/jpeg,image/png,image/webp" multiple data-image-preview hint="Up to {{ \App\Models\PortfolioProject::MAX_SCREENSHOTS }} in total, 4 MB each." />
            </div>
        </x-admin.section>

        <x-admin.section title="Visibility">
            <x-admin.checkbox name="is_published" label="Show on the site" :checked="$project->is_published" hint="Untick to keep it as a draft." />
            <x-admin.checkbox name="is_featured" label="Featured" :checked="$project->is_featured" hint="Its card comes first, with a “Featured” label." />
        </x-admin.section>

        <details class="card p-6 sm:p-7" @if ($errors->hasAny(['label', 'native_name', 'color'])) open @endif>
            <summary class="cursor-pointer font-display text-xl font-semibold tracking-tight">More options</summary>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <x-admin.field name="label" label="Short name" :value="$project->label" maxlength="40" hint="Shown under the icon on the phone. Leave empty to use the name." />
                <x-admin.field name="native_name" label="Arabic name" :value="$project->native_name" maxlength="120" dir="auto" />
                <x-admin.field name="color" label="Color" type="color" :value="$project->color ?? '#2456e6'" class="h-11 cursor-pointer p-1.5" hint="Behind the letter when there is no icon, and the card’s glow." />
            </div>
        </details>

        <div class="flex flex-wrap gap-3">
            <button type="submit" data-busy-label="Saving…" class="btn btn-primary cursor-pointer">{{ $project->exists ? 'Save changes' : 'Add project' }}</button>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</x-admin-layout>
