<x-admin-layout title="Projects" lead="Listed in the order visitors see them. Featured projects get the first cards.">
    <x-slot:actions>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary px-4 py-2.5 text-sm"><x-icon name="plus" class="size-4" /> Add project</a>
    </x-slot:actions>

    @if ($projects->isEmpty())
        <p class="card p-7 leading-relaxed text-muted">No projects yet, so the site leaves the section out. Add one to bring it back.</p>
    @else
        <ul class="grid grid-cols-1 gap-3">
            @foreach ($projects as $project)
                <x-admin.entry :entry="$project" :name="$project->name" routes="admin.projects" :is-first="$loop->first" :is-last="$loop->last">
                    <x-slot:image><x-app-icon :app="$project" class="size-12 rounded-xl text-xl" /></x-slot:image>
                    @if ($project->is_featured)
                        <x-slot:badges><span class="tag">Featured</span></x-slot:badges>
                    @endif
                    {{ collect([$project->category, $project->role ?: 'Role not set', collect($project->links)->keys()->join(', ', ' and ')])->filter()->join(' · ') }}
                </x-admin.entry>
            @endforeach
        </ul>
    @endif
</x-admin-layout>
