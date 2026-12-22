@props(['github', 'account'])

{{-- $github is the live data from the GitHub API, or null when GitHub can't be reached. --}}
<section id="github" aria-labelledby="github-heading" class="py-24 lg:py-28">
    <div class="wrap flex flex-col gap-8">
        <div class="card relative flex flex-col gap-8 overflow-hidden p-7 sm:p-10 lg:flex-row lg:items-center lg:justify-between" data-reveal>
            <div aria-hidden="true" class="grid-backdrop pointer-events-none absolute inset-0 opacity-60"></div>

            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-start">
                <span aria-hidden="true" class="grid size-14 shrink-0 place-items-center rounded-2xl bg-ink text-canvas"><x-icon name="github" class="size-7" /></span>
                <div class="flex flex-col gap-2">
                    <p class="eyebrow">Open source</p>
                    <h2 id="github-heading" class="font-display text-2xl leading-tight font-semibold tracking-tight sm:text-3xl">Code on GitHub</h2>
                    <p class="max-w-[54ch] leading-relaxed text-pretty text-muted">
                        @if ($github && $github['repositories'])
                            Public projects from my full-stack work, pulled live from GitHub.
                        @else
                            Follow my public work and new projects at <span class="font-mono text-ink">{{ '@'.$account['username'] }}</span>.
                        @endif
                    </p>
                </div>
            </div>

            <a href="{{ $account['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary relative self-start lg:self-center">
                <x-icon name="github" class="size-5" />
                View GitHub profile<x-new-tab />
            </a>
        </div>

        @if ($github && $github['repositories'])
            <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($github['repositories'] as $repository)
                    <li data-reveal style="--reveal-order: {{ $loop->index % 3 }}">
                        <a href="{{ $repository['url'] }}" target="_blank" rel="noopener noreferrer" class="group card card-hover flex h-full flex-col gap-3 p-6">
                            <span class="flex items-center justify-between gap-3">
                                <span class="truncate font-mono text-sm font-semibold text-accent-text">{{ $repository['name'] }}<x-new-tab /></span>
                                <x-icon name="arrow-up-right" class="size-4 text-subtle transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                            </span>
                            <span class="leading-relaxed text-pretty text-muted">{{ $repository['description'] }}</span>
                            <span class="mt-auto flex items-center gap-4 pt-2 text-sm text-subtle">
                                @if ($repository['language'])
                                    <span class="flex items-center gap-1.5"><span aria-hidden="true" class="size-2.5 rounded-full bg-accent"></span>{{ $repository['language'] }}</span>
                                @endif
                                <span class="flex items-center gap-1.5"><x-icon name="star" class="size-4" />{{ $repository['stars'] }}<span class="sr-only">{{ Str::plural('star', $repository['stars']) }}</span></span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
