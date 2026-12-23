@props(['entry', 'name', 'routes', 'isFirst', 'isLast'])

{{-- One row in the Projects or Experience list, with its order, visibility, edit and delete controls. --}}
<li class="card flex flex-wrap items-center gap-4 p-4 sm:flex-nowrap">
    <div class="flex shrink-0 flex-col">
        @foreach (['up' => $isFirst, 'down' => $isLast] as $direction => $isAtEnd)
            <form method="POST" action="{{ route("{$routes}.move", $entry) }}">
                @csrf
                @method('PATCH')
                <button type="submit" name="direction" value="{{ $direction }}" aria-label="Move {{ $name }} {{ $direction }}" @disabled($isAtEnd) class="grid h-7 w-9 cursor-pointer place-items-center rounded-lg text-muted hover:bg-surface-muted hover:text-ink disabled:cursor-default disabled:opacity-25 disabled:hover:bg-transparent">
                    <x-icon name="arrow-right" @class(['size-4', '-rotate-90' => $direction === 'up', 'rotate-90' => $direction === 'down']) />
                </button>
            </form>
        @endforeach
    </div>

    {{ $image }}

    <div class="min-w-0 flex-1 basis-40">
        <p class="flex flex-wrap items-center gap-2 font-medium">
            <a href="{{ route("{$routes}.edit", $entry) }}" class="hover:text-accent-text">{{ $name }}</a>
            @unless ($entry->is_published)
                <span class="rounded-md bg-surface-muted px-2 py-0.5 text-xs font-medium text-muted inset-ring inset-ring-line">Hidden</span>
            @endunless
            {{ $badges ?? '' }}
        </p>
        <p class="text-sm text-muted sm:truncate">{{ $slot }}</p>
    </div>

    <div class="flex shrink-0 items-center gap-1 max-sm:w-full max-sm:justify-end max-sm:border-t max-sm:border-line max-sm:pt-3">
        <form method="POST" action="{{ route("{$routes}.publish", $entry) }}">
            @csrf
            @method('PATCH')
            <button type="submit" name="is_published" value="{{ $entry->is_published ? 0 : 1 }}" class="btn btn-secondary cursor-pointer gap-2 px-3 py-2 text-sm">
                <x-icon :name="$entry->is_published ? 'eye-off' : 'eye'" class="size-4" />
                {{ $entry->is_published ? 'Hide' : 'Publish' }}<span class="sr-only"> {{ $name }}</span>
            </button>
        </form>
        <a href="{{ route("{$routes}.edit", $entry) }}" aria-label="Edit {{ $name }}" class="icon-btn"><x-icon name="pencil" class="size-4.5" /></a>
        <button type="button" data-open-dialog="delete-{{ $entry->id }}" aria-label="Delete {{ $name }}" class="icon-btn cursor-pointer hover:text-red-600 dark:hover:text-red-400"><x-icon name="trash" class="size-4.5" /></button>
    </div>

    <x-admin.delete-dialog id="delete-{{ $entry->id }}" :action="route($routes.'.destroy', $entry)" title="Delete {{ $name }}?">
        This removes it from the site for good, with the images you uploaded for it. To keep it for later, hide it instead.
    </x-admin.delete-dialog>
</li>
