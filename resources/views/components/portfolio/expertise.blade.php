@props(['expertise', 'industries'])

<section id="expertise" aria-labelledby="expertise-heading" class="border-y border-line bg-surface py-24 lg:py-32">
    <div class="wrap flex flex-col gap-14">
        <div class="grid gap-8 lg:grid-cols-2 lg:items-end lg:gap-16" data-reveal>
            <x-section-heading eyebrow="What I bring" id="expertise-heading" title="Senior Flutter engineering, from architecture to the store" />

            <div class="flex flex-col gap-6">
                <p class="section-lead">I’ve usually been the only or lead mobile engineer on a product, so I own the architecture, the integrations, the releases and the production issues.</p>
                <ul class="flex flex-wrap gap-2" aria-label="Industries">
                    @foreach ($industries as $industry)
                        <li class="chip">{{ $industry }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <ul class="grid gap-px overflow-hidden rounded-3xl bg-line inset-ring inset-ring-line sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($expertise as $skill)
                <li class="group flex flex-col gap-4 bg-surface p-7 transition-colors duration-300 hover:bg-surface-muted lg:p-8" data-reveal style="--reveal-order: {{ $loop->index % 3 }}">
                    <span aria-hidden="true" class="grid size-12 place-items-center rounded-2xl bg-accent-soft text-accent-text inset-ring inset-ring-accent-line transition-transform duration-300 ease-out-soft group-hover:-rotate-6 group-hover:scale-110 motion-reduce:transition-none">
                        <x-icon :name="$skill['icon']" class="size-5.5" />
                    </span>
                    <h3 class="font-display text-lg leading-snug font-semibold tracking-tight">{{ $skill['title'] }}</h3>
                    <p class="leading-relaxed text-pretty text-muted">{{ $skill['summary'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
