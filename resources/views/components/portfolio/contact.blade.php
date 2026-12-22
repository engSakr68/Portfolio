@props(['profile', 'contactLinks'])

@php
    $iconStyles = [
        'email' => 'bg-white text-cta',
        'call' => 'bg-white text-cta',
        'whatsapp' => 'bg-whatsapp text-[#062b14]',
        'telegram' => 'bg-telegram text-white',
        'linkedin' => 'bg-white text-linkedin',
    ];
@endphp

<section id="contact" aria-labelledby="contact-heading" class="relative isolate overflow-hidden bg-cta py-24 text-white lg:py-32">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(to_right,rgb(255_255_255/0.07)_1px,transparent_1px),linear-gradient(to_bottom,rgb(255_255_255/0.07)_1px,transparent_1px)] mask-radial-from-10% mask-radial-to-70% bg-size-[44px_44px]"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -right-40 -bottom-56 -z-10 size-[40rem] rounded-full bg-[#7ea0ff]/25 blur-3xl"></div>

    <div class="wrap grid items-center gap-12 lg:grid-cols-[0.95fr_1.05fr] lg:gap-14">
        <div class="relative mx-auto w-full max-w-[26rem] lg:max-w-none" data-reveal>
            <div aria-hidden="true" class="absolute bottom-0 left-[41%] aspect-square w-[78%] -translate-x-1/2 rounded-full bg-white/8 inset-ring inset-ring-white/15"></div>
            <x-avatar pose="point" data-look-at="#contact-links" bubble-class="top-0 right-0 max-w-[15rem] rounded-br-md sm:max-w-[17rem]">Have an interesting project in mind? Let’s build something great together!</x-avatar>
        </div>

        <div class="flex flex-col gap-9">
            <div class="flex flex-col gap-5" data-reveal>
                <p class="eyebrow text-[#c7d6ff]">Contact</p>
                <h2 id="contact-heading" class="section-title">Let’s build something great together</h2>
                <p class="max-w-[52ch] text-lg leading-relaxed text-pretty text-[#dbe5ff]">Hiring for a senior Flutter, mobile or full-stack role, or planning a product? I’d like to hear about it. My working hours overlap with the Gulf and Europe.</p>
            </div>

            <ul id="contact-links" class="grid gap-3 sm:grid-cols-2">
                @foreach ($contactLinks as $key => $link)
                    <li @class(['sm:col-span-2' => $key === 'email']) data-reveal style="--reveal-order: {{ $loop->index }}">
                        <a href="{{ $link['href'] }}" @if ($link['external']) target="_blank" rel="noopener noreferrer" @endif class="contact-tile group">
                            <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-xl transition-transform duration-300 ease-spring group-hover:scale-110 motion-reduce:transition-none {{ $iconStyles[$key] }}">
                                <x-icon :name="$link['icon']" class="size-5.5" />
                            </span>
                            <span class="flex min-w-0 flex-col">
                                <span class="text-sm text-[#dbe5ff]">{{ $link['label'] }}</span>
                                <span class="font-semibold [overflow-wrap:anywhere]">{{ $link['detail'] }}</span>
                            </span>
                            <x-icon name="arrow-up-right" class="ml-auto size-4 opacity-60 transition duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:opacity-100" />
                            @if ($link['external'])
                                <x-new-tab />
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>

            <p class="flex items-center gap-2 text-sm text-[#dbe5ff]" data-reveal>
                <x-icon name="clock" class="size-4" />
                It’s <time data-clock data-timezone="{{ $profile['timezone'] }}" class="font-semibold tabular-nums">{{ now($profile['timezone'])->format('H:i') }}</time> in Cairo right now.
            </p>
        </div>
    </div>
</section>
