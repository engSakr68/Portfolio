@props(['profile', 'cv' => null])

@php
    $sections = [
        'apps' => 'Apps',
        'expertise' => 'Expertise',
        'experience' => 'Experience',
        'full-stack' => 'Full-stack',
        'contact' => 'Contact',
    ];
@endphp

<header data-site-header class="sticky top-0 z-40 border-b border-transparent transition-colors duration-300 data-scrolled:border-line data-scrolled:bg-canvas/85 data-scrolled:backdrop-blur-md">
    <div class="wrap flex h-16 items-center gap-3 sm:h-18">
        <a href="#top" aria-label="{{ $profile['name'] }}, back to top" class="group mr-auto flex items-center gap-2.5 rounded-full sm:gap-3">
            <span class="shrink-0 rounded-full bg-accent-line p-0.5 shadow-card transition duration-300 ease-out-soft group-hover:scale-106 group-hover:bg-accent group-focus-visible:bg-accent motion-reduce:transition-none motion-reduce:group-hover:scale-100">
                <img src="{{ \App\Support\PortfolioAsset::url($profile['avatar']) }}" alt="" width="128" height="128" decoding="async" class="size-9 rounded-full bg-[#e3eafb] object-cover sm:size-10">
            </span>
            <span class="font-display text-[1.0625rem] font-semibold tracking-tight whitespace-nowrap max-[22.5rem]:sr-only">{{ $profile['name'] }}</span>
        </a>

        <nav aria-label="Main" class="hidden lg:block">
            <ul class="flex items-center gap-1">
                @foreach ($sections as $id => $label)
                    <li><a href="#{{ $id }}" data-nav-link class="nav-link">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-0.5 lg:ml-4">
            <a href="{{ $profile['github']['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub profile" class="icon-btn"><x-icon name="github" class="size-5" /></a>
            <button type="button" data-theme-toggle aria-label="Switch theme" class="icon-btn cursor-pointer">
                <x-icon name="moon" class="size-5 dark:hidden" />
                <x-icon name="sun" class="hidden size-5 dark:block" />
            </button>
            @if ($cv)
                <a href="{{ route('cv.download') }}" class="btn btn-secondary ml-1 hidden px-3.5 py-2 text-sm md:inline-flex">
                    <x-icon name="download" class="size-4" />
                    <span><span class="lg:max-[72rem]:sr-only">Download My </span>CV</span>
                </a>
            @endif
            <a href="#contact" class="btn btn-primary ml-2 hidden px-4 py-2.5 text-sm sm:inline-flex">Let’s talk</a>
            <button type="button" popovertarget="mobile-menu" aria-label="Open menu" class="icon-btn cursor-pointer lg:hidden"><x-icon name="menu" class="size-5" /></button>
        </div>
    </div>

    <nav id="mobile-menu" popover aria-label="Main" class="mobile-menu fixed m-0 w-60 rounded-2xl bg-surface p-2 text-ink shadow-lift inset-ring inset-ring-line lg:hidden">
        <ul class="flex flex-col">
            @foreach ($sections as $id => $label)
                <li><a href="#{{ $id }}" data-nav-link class="flex rounded-xl px-4 py-3 font-medium hover:bg-surface-muted aria-[current=true]:text-accent-text">{{ $label }}</a></li>
            @endforeach
            @if ($cv)
                <li><a href="{{ route('cv.download') }}" class="flex rounded-xl px-4 py-3 font-medium hover:bg-surface-muted">Download My CV</a></li>
            @endif
        </ul>
    </nav>
</header>
