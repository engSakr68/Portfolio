@props(['eyebrow', 'id', 'title', 'inverted' => false])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-5']) }}>
    <p @class(['eyebrow', 'text-[#9db4f0]' => $inverted])>{{ $eyebrow }}</p>
    <h2 id="{{ $id }}" class="section-title">{{ $title }}</h2>
    @if ($slot->isNotEmpty())
        <p @class(['section-lead', 'text-[#b8c6e6]' => $inverted])>{{ $slot }}</p>
    @endif
</div>
