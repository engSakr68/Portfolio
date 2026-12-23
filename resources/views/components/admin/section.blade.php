@props(['title'])

<section class="card flex flex-col gap-5 p-6 sm:p-7">
    <h2 class="font-display text-xl font-semibold tracking-tight">{{ $title }}</h2>
    {{ $slot }}
</section>
