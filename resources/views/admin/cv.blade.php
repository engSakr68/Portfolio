<x-admin-layout title="CV" lead="Visitors download the latest file you upload here.">
    <div class="flex flex-col gap-6">
        <x-admin.section title="{{ $cv ? 'Current CV' : 'No CV yet' }}">
            @if ($cv)
                <p class="leading-relaxed text-muted">
                    <span class="font-medium break-all text-ink">{{ $cv->original_name }}</span><br>
                    Uploaded {{ $cv->created_at->format('j M Y') }}@if ($cv->size) · {{ $cv->readableSize() }}@endif<br>
                    Visitors get it as {{ $cv->downloadName() }}.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.cv.preview') }}" target="_blank" class="btn btn-secondary px-4 py-2.5 text-sm"><x-icon name="eye" class="size-4" /> Preview<x-new-tab /></a>
                    <a href="{{ route('cv.download') }}" class="btn btn-secondary px-4 py-2.5 text-sm"><x-icon name="download" class="size-4" /> Download</a>
                    <button type="button" data-open-dialog="delete-cv" class="btn btn-secondary cursor-pointer px-4 py-2.5 text-sm"><x-icon name="trash" class="size-4" /> Delete</button>
                </div>
                <iframe src="{{ route('admin.cv.preview') }}" title="CV preview" loading="lazy" class="hidden h-[36rem] w-full rounded-2xl border border-line bg-surface-muted lg:block"></iframe>
                <x-admin.delete-dialog id="delete-cv" :action="route('admin.cv.destroy')" title="Delete your CV?" confirm="Delete CV">
                    The file is removed for good, and the “Download My CV” buttons disappear until you upload another.
                </x-admin.delete-dialog>
            @else
                <p class="leading-relaxed text-muted">The “Download My CV” buttons stay hidden until you upload one.</p>
            @endif
        </x-admin.section>

        <x-admin.section title="{{ $cv ? 'Replace it' : 'Upload a CV' }}">
            <form method="POST" action="{{ route('admin.cv.store') }}" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf
                <x-admin.field name="cv" label="PDF file" type="file" accept="application/pdf,.pdf" required hint="PDF only, up to 5 MB.{{ $cv ? ' The current file is deleted once the new one is saved.' : '' }}" />
                <button type="submit" data-busy-label="Uploading…" class="btn btn-primary cursor-pointer self-start">{{ $cv ? 'Replace CV' : 'Upload CV' }}</button>
            </form>
        </x-admin.section>
    </div>
</x-admin-layout>
