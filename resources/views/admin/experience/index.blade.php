<x-admin-layout title="Experience" lead="Listed in the order visitors see them.">
    <x-slot:actions>
        <a href="{{ route('admin.experience.create') }}" class="btn btn-primary px-4 py-2.5 text-sm"><x-icon name="plus" class="size-4" /> Add job</a>
    </x-slot:actions>

    @if ($experiences->isEmpty())
        <p class="card p-7 leading-relaxed text-muted">No jobs yet. The site shows only your education until you add one.</p>
    @else
        <ul class="grid grid-cols-1 gap-3">
            @foreach ($experiences as $experience)
                <x-admin.entry :entry="$experience" :name="$experience->company" routes="admin.experience" :is-first="$loop->first" :is-last="$loop->last">
                    <x-slot:image><x-company-logo :job="$experience" /></x-slot:image>
                    @if ($experience->is_current)
                        <x-slot:badges><span class="tag">Current</span></x-slot:badges>
                    @endif
                    {{ $experience->role }} · {{ $experience->period }}
                </x-admin.entry>
            @endforeach
        </ul>
    @endif
</x-admin-layout>
