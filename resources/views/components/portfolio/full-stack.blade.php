@props(['stack'])

@php
    $layers = [
        'ai' => ['icon' => 'sparkles', 'title' => 'AI', 'detail' => 'Assisted dev · AI APIs', 'cell' => 'col-start-2 row-start-1'],
        'mobile' => ['icon' => 'device', 'title' => 'Mobile', 'detail' => 'Flutter · Dart', 'cell' => 'col-start-1 row-start-2'],
        'api' => ['icon' => 'server', 'title' => 'API', 'detail' => 'Laravel · PHP', 'cell' => 'col-start-2 row-start-2'],
        'web' => ['icon' => 'window', 'title' => 'Web', 'detail' => 'React', 'cell' => 'col-start-3 row-start-2'],
        'data' => ['icon' => 'database', 'title' => 'Data', 'detail' => 'Schema design', 'cell' => 'col-start-2 row-start-3'],
    ];
@endphp

<section id="full-stack" aria-labelledby="full-stack-heading" class="relative isolate overflow-hidden bg-band py-24 text-white lg:py-32">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(to_right,rgb(255_255_255/0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgb(255_255_255/0.05)_1px,transparent_1px)] mask-radial-from-20% mask-radial-to-75% bg-size-[44px_44px]"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -top-40 -left-40 -z-10 size-[36rem] rounded-full bg-[#2456e6]/30 blur-3xl"></div>

    <div class="wrap flex flex-col gap-16">
        <div class="grid items-center gap-14 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16">
            <div class="flex flex-col gap-6" data-reveal>
                <x-section-heading eyebrow="Now expanding" id="full-stack-heading" title="AI-powered full‑stack development" :inverted="true">
                    Eight years of shipping mobile apps taught me how a whole product fits together. Now I build the other layers too: the Laravel API behind the app, the database under it and the React dashboard around it.
                </x-section-heading>
                <p class="max-w-[62ch] leading-relaxed text-pretty text-[#b8c6e6]">AI tools help me plan, write and review code faster. The engineering standards stay the same: clear architecture, readable code and tests before anything ships.</p>
                <p class="flex max-w-[62ch] items-start gap-3 rounded-2xl bg-white/6 p-4 text-sm leading-relaxed text-[#dbe5ff] inset-ring inset-ring-white/10">
                    <x-icon name="code" class="mt-0.5 size-5 text-[#9db4f0]" />
                    This site is an example: a Laravel app built with AI-assisted development, with a cached GitHub integration and automated tests.
                </p>
            </div>

            {{-- How the pieces connect: AI on top, the API in the middle, data underneath. --}}
            <div class="relative mx-auto grid w-full max-w-[30rem] grid-cols-3 grid-rows-3 gap-3 sm:gap-5" data-reveal>
                <svg aria-hidden="true" viewBox="0 0 300 300" preserveAspectRatio="none" class="pointer-events-none absolute inset-0 size-full text-[#6f93f5]">
                    <g stroke="currentColor" stroke-width="1.5" fill="none" vector-effect="non-scaling-stroke">
                        <path class="flow-line" d="M50 150H150" vector-effect="non-scaling-stroke" />
                        <path class="flow-line" d="M250 150H150" vector-effect="non-scaling-stroke" />
                        <path class="flow-line" d="M150 50V150" vector-effect="non-scaling-stroke" />
                        <path class="flow-line" d="M150 250V150" vector-effect="non-scaling-stroke" />
                    </g>
                </svg>

                @foreach ($layers as $key => $layer)
                    <div @class([
                        'relative flex aspect-square flex-col items-center justify-center gap-1.5 rounded-2xl p-2 text-center sm:gap-2',
                        $layer['cell'],
                        'bg-[#2456e6] shadow-[0_20px_50px_-20px_#2456e6] inset-ring inset-ring-white/25' => $key === 'api',
                        'bg-[#111f44] inset-ring inset-ring-white/12' => $key !== 'api',
                    ])>
                        <x-icon :name="$layer['icon']" class="size-6 sm:size-7" />
                        <span class="font-display text-sm font-semibold sm:text-base">{{ $layer['title'] }}</span>
                        <span class="text-[0.6875rem] leading-tight text-[#b8c6e6] sm:text-xs">{{ $layer['detail'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4" aria-label="Skills">
            @foreach ($stack as $skill)
                <li class="flex flex-col gap-3 rounded-2xl bg-white/5 p-5 inset-ring inset-ring-white/10 transition-colors duration-300 hover:bg-white/8" data-reveal style="--reveal-order: {{ $loop->index % 4 }}">
                    <div class="flex items-center justify-between gap-3">
                        <span class="font-mono text-xs tracking-wide text-[#9db4f0] uppercase">{{ $skill['area'] }}</span>
                        <span @class([
                            'rounded-full px-2.5 py-0.5 text-xs font-semibold',
                            'bg-[#2456e6] text-white' => $skill['level'] === 'Core',
                            'text-[#c7d6ff] inset-ring inset-ring-[#9db4f0]/40' => $skill['level'] !== 'Core',
                        ])>{{ $skill['level'] }}</span>
                    </div>
                    <h3 class="font-display text-lg leading-snug font-semibold">{{ $skill['name'] }}</h3>
                    <p class="text-sm leading-relaxed text-[#b8c6e6]">{{ $skill['detail'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
