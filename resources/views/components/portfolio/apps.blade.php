@props(['apps', 'publishedApps', 'otherApps', 'profile', 'contactLinks'])

<section id="apps" aria-labelledby="apps-heading" class="py-24 lg:py-32">
    <div class="wrap flex flex-col gap-14">
        <div class="grid gap-6 lg:grid-cols-[1.25fr_1fr] lg:items-end lg:gap-16" data-reveal>
            <x-section-heading eyebrow="Published apps" id="apps-heading" title="40+ apps shipped to Google Play and the App Store" />
            <p class="section-lead">Here are the ones I can link to today, with icons and screenshots from their official store listings. Tap the phone to browse the rest.</p>
        </div>

        <div class="grid items-start gap-14 lg:grid-cols-[1fr_19rem] lg:gap-10 xl:gap-14">
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                @foreach ($publishedApps as $app)
                    <li data-reveal style="--reveal-order: {{ $loop->index % 2 }}">
                        <x-portfolio.app-card :$app />
                    </li>
                @endforeach
            </ul>

            <div class="flex flex-col gap-5 lg:sticky lg:top-28" data-reveal>
                <x-portfolio.phone :$apps :$profile :$contactLinks />

                @if ($otherApps->isNotEmpty())
                    <p class="text-center text-sm leading-relaxed text-pretty text-muted">Also shipped: {{ $otherApps->pluck('name')->join(', ', ' and ') }}.</p>
                @endif
            </div>
        </div>
    </div>
</section>
