<x-admin-layout title="Profile photo" lead="The round version goes in the site’s header. Search engines get the full one.">
    <div class="flex flex-col gap-6">
        <x-admin.section title="Current photo">
            <div class="flex flex-wrap items-center gap-5">
                <img src="{{ \App\Support\PortfolioAsset::url($profile->photo) }}" alt="Your current photo" class="h-40 max-w-full rounded-2xl object-contain">
                <img src="{{ \App\Support\PortfolioAsset::url($profile->avatar) }}" alt="The round version shown in the header" width="96" height="96" class="size-24 rounded-full object-cover inset-ring inset-ring-line">
            </div>
        </x-admin.section>

        <x-admin.section title="Upload a new photo">
            <form method="POST" action="{{ route('admin.photo.store') }}" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf
                <x-admin.field name="photo" label="Photo" type="file" accept="image/jpeg,image/png,image/webp" data-image-preview required hint="JPEG, PNG or WebP, up to 8 MB. It is resized for the web, and hidden data such as the place it was taken is removed." />
                <button type="submit" data-busy-label="Uploading…" class="btn btn-primary cursor-pointer self-start">Save photo</button>
            </form>
        </x-admin.section>

        @if ($profile->previous_photo)
            <x-admin.section title="Previous photo">
                <div class="flex flex-wrap items-center gap-5">
                    <img src="{{ \App\Support\PortfolioAsset::url($profile->previous_photo) }}" alt="Your previous photo" class="h-28 max-w-full rounded-2xl object-contain">
                    <form method="POST" action="{{ route('admin.photo.restore') }}">
                        @csrf
                        <button type="submit" data-busy-label="Restoring…" class="btn btn-secondary cursor-pointer">Use this one again</button>
                    </form>
                </div>
            </x-admin.section>
        @endif
    </div>
</x-admin-layout>
