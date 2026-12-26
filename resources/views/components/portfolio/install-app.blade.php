@props(['app'])

{{-- Hidden until resources/js/install.js finds a way to install that suits the visitor's device. --}}
<aside
    data-install-app
    hidden
    aria-labelledby="install-app-heading"
    class="install-app group fixed inset-x-4 bottom-4 z-30 rounded-3xl bg-surface p-5 text-ink shadow-lift inset-ring inset-ring-line-strong sm:right-6 sm:bottom-6 sm:left-auto sm:w-96"
>
    <div class="flex items-start gap-4">
        <img src="{{ asset('images/icon-192.png') }}" alt="" width="192" height="192" loading="lazy" decoding="async" class="size-13 shrink-0 rounded-2xl">

        <div class="flex min-w-0 flex-1 flex-col gap-1 pr-8">
            <h2 id="install-app-heading" class="font-display text-lg leading-tight font-semibold tracking-tight">Get my portfolio app</h2>

            <p class="hidden text-sm leading-relaxed text-muted group-data-[platform=android]:block">Built with Flutter. It’s a direct download, so Android will ask you to allow the install.</p>
            <p class="hidden text-sm leading-relaxed text-muted group-data-[platform=ios]:block">
                Tap <x-icon name="share" class="mx-0.5 inline size-4.5 align-[-0.2em] text-accent-text" /> <strong class="font-semibold text-ink">Share</strong>, then <strong class="font-semibold text-ink">Add to Home Screen</strong>.
            </p>
            <p class="hidden text-sm leading-relaxed text-muted group-data-[platform=browser]:block">Open it in its own window, straight from your apps.</p>
        </div>
    </div>

    <a href="{{ $app['android_url'] }}" data-install-done class="btn btn-primary mt-4 hidden w-full group-data-[platform=android]:inline-flex">
        <x-icon name="download" class="size-4.5" />
        Download for Android
    </a>
    <button type="button" data-install-prompt class="btn btn-primary mt-4 hidden w-full cursor-pointer group-data-[platform=browser]:inline-flex">
        <x-icon name="download" class="size-4.5" />
        Install
    </button>

    <button type="button" data-install-dismiss aria-label="Close the app suggestion" class="icon-btn absolute top-2 right-2 cursor-pointer">
        <x-icon name="close" class="size-5" />
    </button>
</aside>
