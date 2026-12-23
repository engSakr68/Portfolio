<x-admin-layout title="Overview" lead="Changes you save here show on the site right away.">
    <dl class="grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach ([
            ['label' => 'Projects', 'value' => $projectCount, 'note' => 'in total'],
            ['label' => 'Published projects', 'value' => $publishedProjectCount, 'note' => ($projectCount - $publishedProjectCount).' hidden'],
            ['label' => 'Experience entries', 'value' => $experienceCount, 'note' => ($experienceCount - $publishedExperienceCount).' hidden'],
            ['label' => 'CV', 'value' => $cv ? 'Live' : 'None', 'note' => $cv ? 'Updated '.$cv->created_at->format('j M Y') : 'Download button hidden'],
        ] as $stat)
            <div class="card flex flex-col gap-1 p-5">
                <dt class="text-sm text-muted">{{ $stat['label'] }}</dt>
                <dd class="font-display text-3xl font-semibold tracking-tight tabular-nums">{{ $stat['value'] }}</dd>
                <dd class="text-sm text-subtle">{{ $stat['note'] }}</dd>
            </div>
        @endforeach
    </dl>

    <h2 class="mt-10 mb-4 font-display text-xl font-semibold tracking-tight">What would you like to change?</h2>
    <ul class="grid gap-4 sm:grid-cols-2">
        @foreach ([
            ['route' => 'admin.projects.create', 'icon' => 'plus', 'title' => 'Add a project', 'text' => 'Name, description, store links, icon and screenshots.'],
            ['route' => 'admin.experience.create', 'icon' => 'briefcase', 'title' => 'Add a job', 'text' => 'Company, title, dates and what you achieved.'],
            ['route' => 'admin.cv.edit', 'icon' => 'document', 'title' => $cv ? 'Replace your CV' : 'Upload your CV', 'text' => 'One PDF. Visitors always get the latest.'],
            ['route' => 'admin.profile.edit', 'icon' => 'user', 'title' => 'Change your photo', 'text' => 'Shown in the site’s header and to search engines.'],
        ] as $link)
            <li>
                <a href="{{ route($link['route']) }}" class="card card-hover flex h-full items-start gap-4 p-5">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-accent-soft text-accent-text"><x-icon :name="$link['icon']" class="size-5" /></span>
                    <span class="flex flex-col gap-1">
                        <span class="font-medium">{{ $link['title'] }}</span>
                        <span class="text-sm leading-relaxed text-muted">{{ $link['text'] }}</span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
</x-admin-layout>
