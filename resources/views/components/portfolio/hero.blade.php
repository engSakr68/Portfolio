@props(['profile', 'stats', 'contactLinks', 'cv' => null])

<section id="top" aria-labelledby="hero-heading" class="relative isolate -mt-16 overflow-hidden pt-16 sm:-mt-18 sm:pt-18">
    <div aria-hidden="true" class="grid-backdrop pointer-events-none absolute inset-0 -z-10 opacity-80"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -top-48 right-[-12rem] -z-10 size-[44rem] rounded-full bg-accent/12 blur-3xl"></div>

    <div class="wrap grid items-center gap-14 pt-8 pb-20 lg:grid-cols-[1.08fr_0.92fr] lg:gap-10 lg:pt-12 lg:pb-28">
        <div class="flex flex-col items-start gap-7">
            <p class="chip animate-rise">
                <span aria-hidden="true" class="pulse-dot relative size-2 rounded-full bg-emerald-500"></span>
                {{ $profile['availability'] }}
            </p>

            <div class="flex flex-col gap-5">
                <h1 id="hero-heading" class="animate-rise font-display text-[clamp(3.25rem,9vw,6rem)] leading-[0.92] font-bold tracking-[-0.05em] [animation-delay:60ms]">{{ $profile['name'] }}</h1>
                <p class="animate-rise text-[clamp(0.875rem,4.45vw,1.125rem)] leading-snug font-medium text-pretty text-muted [animation-delay:120ms] sm:text-xl">
                    @foreach (explode(' / ', $profile['title']) as $part)
                        @if (! $loop->first)
                            <span class="text-muted/60 sm:px-1">/</span>
                        @endif
                        <span @class(['inline-block', 'text-accent-text' => $loop->first])>{{ $part }}</span>
                    @endforeach
                </p>
            </div>

            <p class="animate-rise max-w-[56ch] text-lg leading-relaxed text-pretty text-muted [animation-delay:180ms]">{{ $profile['summary'] }}</p>

            <div class="animate-rise flex flex-wrap items-center gap-3 [animation-delay:240ms]">
                <a href="#contact" id="hero-cta" class="btn btn-primary group">
                    Let’s work together
                    <x-icon name="arrow-right" class="size-4.5 transition-transform duration-300 group-hover:translate-x-0.5" />
                </a>
                <a href="#apps" class="btn btn-secondary">See published apps</a>
                @if ($cv)
                    <a href="{{ route('cv.download') }}" class="btn btn-secondary">
                        <x-icon name="download" class="size-4.5" />
                        Download My CV
                    </a>
                @endif
                <div class="flex items-center gap-0.5 sm:ml-1">
                    <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="icon-btn"><x-icon name="linkedin" class="size-5" /></a>
                    <a href="{{ $profile['github']['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="icon-btn"><x-icon name="github" class="size-5" /></a>
                    <a href="{{ $contactLinks['whatsapp']['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="icon-btn"><x-icon name="whatsapp" class="size-5" /></a>
                </div>
            </div>

            <dl class="animate-rise grid w-full max-w-xl grid-cols-3 gap-5 border-t border-line pt-7 [animation-delay:300ms]">
                @foreach ($stats as $stat)
                    <div class="flex flex-col gap-1.5">
                        <dt class="order-last text-sm leading-snug text-pretty text-muted">{{ $stat['label'] }}</dt>
                        <dd class="font-display text-3xl font-semibold tracking-tight sm:text-4xl">{{ $stat['value'] }}<span class="text-accent-text">{{ $stat['unit'] }}</span></dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="animate-rise relative mx-auto w-full max-w-[29rem] [animation-delay:150ms] lg:max-w-none">
            <div class="relative aspect-[1/1.04] overflow-hidden rounded-[2.5rem] bg-linear-to-b from-accent-soft to-surface shadow-lift inset-ring inset-ring-line">
                <div aria-hidden="true" class="absolute top-[13%] left-1/2 size-[80%] -translate-x-1/2 rounded-full bg-accent/10 inset-ring inset-ring-accent/15"></div>
                <div aria-hidden="true" class="absolute top-[24%] left-1/2 size-[58%] -translate-x-1/2 rounded-full inset-ring inset-ring-accent/15"></div>
                <x-avatar pose="wave" data-look-at="#hero-cta" bubble-class="top-[11%] left-[5%] rounded-bl-md" class="absolute inset-x-[9%] bottom-0">Hi, I’m {{ $profile['first_name'] }}!</x-avatar>
            </div>

            <div aria-hidden="true">
                <span class="chip absolute top-[34%] -left-3 animate-float sm:top-[20%] sm:-left-6"><x-icon name="flutter" class="size-4 text-[#2b8fd6] dark:text-[#5cc8ff]" />Flutter</span>
                <span class="chip absolute top-[44%] -right-3 animate-float [animation-delay:-2.3s] sm:-right-6"><span class="size-2.5 rounded-sm bg-[#ff2d20]"></span>Laravel</span>
                <span class="chip absolute bottom-[22%] -left-3 animate-float [animation-delay:-4.6s] sm:-left-8">
                    <svg viewBox="-12 -12 24 24" class="size-4 text-[#149eca] dark:text-[#61dafb]"><g fill="none" stroke="currentColor" stroke-width="1.4"><ellipse rx="11" ry="4.2" /><ellipse rx="11" ry="4.2" transform="rotate(60)" /><ellipse rx="11" ry="4.2" transform="rotate(120)" /></g><circle r="2" fill="currentColor" /></svg>
                    React
                </span>
                <span class="chip absolute -right-2 bottom-[7%] animate-float [animation-delay:-1.2s] sm:-right-5"><x-icon name="sparkles" class="size-4 text-accent-text" />AI-assisted</span>
            </div>
        </div>
    </div>
</section>
