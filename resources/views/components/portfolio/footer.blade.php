@props(['profile', 'contactLinks', 'hasAdmin' => false])

<footer class="border-t border-line bg-canvas py-10">
    <div class="wrap flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <span aria-hidden="true" class="grid size-8 place-items-center rounded-lg bg-accent font-display text-xs font-bold text-white">MS</span>
            <p class="text-sm text-muted">© {{ now()->year }} {{ $profile['name'] }}. Built with Laravel and Tailwind CSS.</p>
        </div>

        <ul class="-mx-2 flex flex-wrap items-center gap-0.5">
            <li><a href="{{ $contactLinks['email']['href'] }}" aria-label="Email" class="icon-btn"><x-icon name="mail" class="size-5" /></a></li>
            <li><a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="icon-btn"><x-icon name="linkedin" class="size-5" /></a></li>
            <li><a href="{{ $profile['github']['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="icon-btn"><x-icon name="github" class="size-5" /></a></li>
            <li><a href="{{ config('portfolio.mobile_app.source_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center gap-2 rounded-xl px-3 text-sm font-medium text-muted transition-colors hover:bg-surface-muted hover:text-ink"><x-icon name="device" class="size-4" /> Flutter app<x-new-tab /></a></li>
            @if ($hasAdmin)
                <li><a href="{{ route('admin.dashboard') }}" rel="nofollow" class="inline-flex h-11 items-center gap-2 rounded-xl px-3 text-sm font-medium text-muted transition-colors hover:bg-surface-muted hover:text-ink"><x-icon name="lock" class="size-4" /> Admin</a></li>
            @endif
            <li><a href="#top" class="inline-flex h-11 items-center gap-2 rounded-xl px-3 text-sm font-medium text-muted transition-colors hover:bg-surface-muted hover:text-ink">Back to top <x-icon name="arrow-right" class="size-4 -rotate-90" /></a></li>
        </ul>
    </div>
</footer>
