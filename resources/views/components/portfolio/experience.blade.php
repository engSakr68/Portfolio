@props(['experience', 'education', 'profile'])

<section id="experience" aria-labelledby="experience-heading" class="py-24 lg:py-32">
    <div class="wrap grid gap-12 lg:grid-cols-[17rem_1fr] lg:gap-16">
        <div class="flex flex-col items-start gap-6 lg:sticky lg:top-28 lg:self-start" data-reveal>
            <x-section-heading eyebrow="Experience" id="experience-heading" title="Where I’ve shipped" />
            <p class="leading-relaxed text-pretty text-muted">From an Australian fintech to an agency that published dozens of client apps.</p>
            <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary text-sm">
                <x-icon name="linkedin" class="size-4.5 text-linkedin dark:text-[#5aa2ec]" />
                Full history on LinkedIn<x-new-tab />
            </a>
        </div>

        <ol class="relative flex flex-col gap-6 before:absolute before:top-6 before:bottom-6 before:left-6 before:w-px before:bg-line-strong">
            @foreach ($experience as $job)
                <li class="relative grid grid-cols-[3rem_1fr] gap-4 sm:gap-6" data-reveal>
                    <x-company-logo :$job class="relative" />

                    <article class="card card-hover flex flex-col gap-4 p-6 sm:p-7">
                        <header class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                            <h3 class="font-display text-xl leading-snug font-semibold tracking-tight">
                                @if ($job['website'])
                                    <a href="{{ $job['website'] }}" target="_blank" rel="noopener noreferrer" class="underline decoration-line-strong decoration-2 underline-offset-4 hover:text-accent-text hover:decoration-current">{{ $job['company'] }}<x-new-tab /></a>
                                @else
                                    {{ $job['company'] }}
                                @endif
                                @if ($job['context'])
                                    <span class="font-sans text-base font-normal tracking-normal text-subtle">· {{ $job['context'] }}</span>
                                @endif
                            </h3>
                            <p class="font-mono text-xs text-subtle tabular-nums">{{ $job['period'] }}</p>
                            <p class="w-full font-medium text-accent-text">{{ $job['role'] }}</p>
                        </header>

                        @if ($job['description'])
                            <p class="leading-relaxed text-pretty whitespace-pre-line text-muted">{{ $job['description'] }}</p>
                        @endif

                        @if ($job['highlights'])
                            <ul class="flex list-disc flex-col gap-2 pl-5 leading-relaxed text-pretty text-muted marker:text-accent">
                                @foreach ($job['highlights'] as $highlight)
                                    <li>{{ $highlight }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($job['tags'])
                            <ul class="flex flex-wrap gap-1.5" aria-label="Technologies">
                                @foreach ($job['tags'] as $tag)
                                    <li class="tag">{{ $tag }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                </li>
            @endforeach

            <li class="relative grid grid-cols-[3rem_1fr] gap-4 sm:gap-6" data-reveal>
                <span aria-hidden="true" class="relative grid size-12 place-items-center rounded-2xl bg-surface text-accent-text shadow-card inset-ring inset-ring-line">
                    <x-icon name="graduation" class="size-5.5" />
                </span>
                <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 px-1 pt-2.5">
                    <h3 class="font-display text-xl leading-snug font-semibold tracking-tight">{{ $education['school'] }}</h3>
                    <p class="font-mono text-xs text-subtle tabular-nums">{{ $education['period'] }}</p>
                    <p class="w-full text-muted">{{ $education['degree'] }}</p>
                </div>
            </li>
        </ol>
    </div>
</section>
