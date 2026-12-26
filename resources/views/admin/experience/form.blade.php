@php
    $remoteLogo = \App\Support\PortfolioAsset::isRemote($experience->logo) ? $experience->logo : null;
@endphp

<x-admin-layout :title="$experience->exists ? 'Edit '.$experience->company : 'Add a job'">
    <form method="POST" action="{{ $experience->exists ? route('admin.experience.update', $experience) : route('admin.experience.store') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf
        @if ($experience->exists)
            @method('PUT')
        @endif

        <x-admin.section title="The job">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="company" label="Company" :value="$experience->company" required maxlength="120" />
                <x-admin.field name="role" label="Job title" :value="$experience->role" required maxlength="120" />
                <x-admin.field name="employment_type" label="Employment type" type="select" :value="$experience->employment_type" :options="\App\Models\PortfolioExperience::EMPLOYMENT_TYPES" />
                <x-admin.field name="location" label="Location" :value="$experience->location" maxlength="80" hint="Such as “Cairo, Egypt”, “Remote” or “Hybrid”." />
                <x-admin.field name="context" label="About the company" :value="$experience->context" maxlength="80" hint="A few words next to its name, such as “Australian fintech”." />
                <x-admin.field name="website" label="Company website or LinkedIn" type="url" :value="$experience->website" placeholder="https://…" />
            </div>
        </x-admin.section>

        <x-admin.section title="Dates">
            @if ($experience->hasOnlyPeriod())
                <p class="text-sm leading-relaxed text-muted">The site shows “{{ $experience->period }}”. Leave both dates empty to keep it, or choose months to replace it.</p>
            @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="started_on" label="Start" type="month" :value="$experience->started_on?->format('Y-m')" :required="! $experience->hasOnlyPeriod()" placeholder="2023-03" pattern="[0-9]{4}-[0-9]{2}" />
                <div data-end-date>
                    <x-admin.field name="ended_on" label="End" :optional="false" type="month" :value="$experience->ended_on?->format('Y-m')" placeholder="2024-11" pattern="[0-9]{4}-[0-9]{2}" />
                </div>
            </div>
            <x-admin.checkbox name="is_current" label="I work here now" :checked="$experience->is_current" data-current-job />
        </x-admin.section>

        <x-admin.section title="What you did">
            <x-admin.field name="description" label="Description" type="textarea" :value="$experience->description" maxlength="2000" hint="A short introduction above the list." />
            <x-admin.field name="highlights" label="Responsibilities and achievements" type="textarea" :value="implode(PHP_EOL, $experience->highlights ?? [])" rows="7" maxlength="4000" hint="One per line." />
            <x-admin.field name="tags" label="Technologies" :value="implode(', ', $experience->tags ?? [])" maxlength="500" hint="Separate them with commas." />
        </x-admin.section>

        <x-admin.section title="Company logo">
            @if ($experience->logo)
                <div class="flex items-center gap-4">
                    <x-company-logo :job="$experience" class="size-16" />
                    @unless ($remoteLogo)
                        <x-admin.checkbox name="remove_logo" label="Remove this logo" />
                    @endunless
                </div>
            @endif
            <x-admin.field name="logo" label="Upload a logo" type="file" accept="image/jpeg,image/png,image/webp" data-image-preview hint="JPEG, PNG or WebP, up to 2 MB." />
            <x-admin.field name="logo_url" label="Or use the address of the official logo" type="url" :value="$remoteLogo" placeholder="https://…" hint="Visitors’ browsers load it from that site, so an upload is more reliable." />
            <div class="sm:max-w-48">
                <x-admin.field name="initials" label="Initials" :value="$experience->initials" maxlength="4" hint="Shown when there is no logo." />
            </div>
        </x-admin.section>

        <x-admin.section title="Visibility">
            <x-admin.checkbox name="is_published" label="Show on the site" :checked="$experience->is_published" hint="Untick to keep it as a draft." />
        </x-admin.section>

        <div class="flex flex-wrap gap-3">
            <button type="submit" data-busy-label="Saving…" class="btn btn-primary cursor-pointer">{{ $experience->exists ? 'Save changes' : 'Add job' }}</button>
            <a href="{{ route('admin.experience.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</x-admin-layout>
