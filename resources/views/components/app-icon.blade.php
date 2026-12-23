@props(['app'])

{{-- The store icon when the app has one, otherwise a lettered tile in the app's colour. --}}
@if ($app['icon'])
    <img
        src="{{ \App\Support\PortfolioAsset::url($app['icon']) }}"
        alt=""
        width="256"
        height="256"
        loading="lazy"
        decoding="async"
        {{ $attributes->merge(['class' => 'shrink-0 object-cover inset-ring inset-ring-black/5']) }}
    >
@else
    <span
        aria-hidden="true"
        style="background-color: {{ $app['color'] }}"
        {{ $attributes->merge(['class' => 'grid shrink-0 place-items-center font-display font-semibold text-white inset-ring inset-ring-white/20']) }}
    >{{ $app['glyph'] }}</span>
@endif
