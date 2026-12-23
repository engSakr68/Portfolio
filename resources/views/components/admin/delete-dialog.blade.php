@props(['id', 'action', 'title', 'confirm' => 'Delete'])

{{-- Asks before deleting. Open it with a button that has data-open-dialog set to this id. --}}
<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-title" class="m-auto w-[min(26rem,calc(100%-2.5rem))] rounded-3xl bg-surface p-7 text-ink shadow-lift backdrop:bg-black/50">
    <h2 id="{{ $id }}-title" class="font-display text-xl font-semibold tracking-tight">{{ $title }}</h2>
    <p class="mt-2 leading-relaxed text-muted">{{ $slot }}</p>
    <form method="POST" action="{{ $action }}" class="mt-6 flex flex-wrap justify-end gap-3">
        @csrf
        @method('DELETE')
        <button type="button" data-close-dialog class="btn btn-secondary cursor-pointer px-4 py-2.5 text-sm">Cancel</button>
        <button type="submit" data-busy-label="Deleting…" class="btn cursor-pointer bg-red-600 px-4 py-2.5 text-sm text-white hover:bg-red-700">{{ $confirm }}</button>
    </form>
</dialog>
