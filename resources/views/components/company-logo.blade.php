@props(['job'])

{{-- The company's own logo when we have it, otherwise its initials. --}}
<span {{ $attributes->merge(['class' => 'grid size-12 shrink-0 place-items-center overflow-hidden rounded-2xl bg-surface shadow-card inset-ring inset-ring-line']) }}>
    @if ($job['logo'])
        <img src="{{ \App\Support\PortfolioAsset::url($job['logo']) }}" alt="{{ $job['company'] }} logo" width="100" height="100" loading="lazy" decoding="async" referrerpolicy="no-referrer" class="size-3/4 object-contain">
    @else
        <span aria-hidden="true" class="font-display text-sm font-semibold tracking-tight text-accent-text">{{ $job['initials'] }}</span>
    @endif
</span>
