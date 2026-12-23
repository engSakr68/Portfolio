@props(['app'])

<article class="group card card-hover flex h-full flex-col overflow-hidden">
    <div class="relative h-60 overflow-hidden bg-surface-muted">
        <div aria-hidden="true" class="absolute inset-0 opacity-25 transition-opacity duration-500 group-hover:opacity-40" style="background: radial-gradient(70% 90% at 50% 110%, {{ $app['color'] }}, transparent)"></div>

        @if ($app['screenshots'])
            <div class="screenshot-fan absolute inset-x-0 top-7 flex justify-center px-5">
                @foreach ($app['screenshots'] as $screenshot)
                    <img
                        src="{{ \App\Support\PortfolioAsset::url($screenshot) }}"
                        alt="{{ $app['name'] }} screen {{ $loop->iteration }}"
                        width="{{ ($app['screenshot_shape'] ?? 'phone') === 'tablet' ? 480 : 270 }}"
                        height="{{ ($app['screenshot_shape'] ?? 'phone') === 'tablet' ? 360 : 600 }}"
                        loading="lazy"
                        decoding="async"
                        @class([
                            'bg-surface shadow-lift ring-1 ring-black/10',
                            'w-[31%] rounded-[0.9rem]' => ($app['screenshot_shape'] ?? 'phone') !== 'tablet',
                            'w-[46%] rounded-xl' => ($app['screenshot_shape'] ?? 'phone') === 'tablet',
                            'relative z-10' => $loop->index === 1,
                        ])
                    >
                @endforeach
            </div>
        @else
            <div class="grid h-full place-items-center">
                <x-app-icon :$app class="size-28 rounded-[1.75rem] text-6xl shadow-lift" />
            </div>
        @endif

        @if ($app['is_featured'])
            <span class="absolute top-4 left-4 z-20 rounded-full bg-accent px-3 py-1 text-xs font-semibold text-white shadow-card">Featured</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-4 border-t border-line p-6">
        <div class="flex items-center gap-4">
            <x-app-icon :$app class="size-14 rounded-2xl text-2xl" />
            <div class="flex min-w-0 flex-col gap-0.5">
                <h3 class="font-display text-xl leading-tight font-semibold tracking-tight">
                    {{ $app['name'] }}
                    @if ($app['native_name'])
                        <span lang="ar" class="font-medium text-subtle">{{ $app['native_name'] }}</span>
                    @endif
                </h3>
                <p class="text-sm text-muted">
                    {{ collect([$app['category'], $app['company'] ? 'Built at '.$app['company'] : null])->filter()->join(' · ') }}
                </p>
            </div>
        </div>

        <p class="leading-relaxed text-pretty text-muted">{{ $app['summary'] }}</p>

        <ul class="flex flex-wrap gap-1.5" aria-label="Details">
            @if ($app['role'])
                <li class="tag">{{ $app['role'] }}</li>
            @endif
            @foreach ([...$app['platforms'], ...$app['technologies']] as $detail)
                <li class="tag">{{ $detail }}</li>
            @endforeach
        </ul>

        <div class="mt-auto flex flex-wrap gap-2 pt-2">
            @foreach ($app['links'] as $store => $url)
                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $app['name'] }} on {{ $store }}" class="btn btn-secondary gap-2 rounded-lg px-3.5 py-2 text-sm">
                    <x-store-icon :$store class="size-4" />
                    {{ $store }}
                </a>
            @endforeach
        </div>
    </div>
</article>
