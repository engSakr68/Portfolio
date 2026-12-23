@props(['name', 'label', 'checked' => false, 'hint' => null])

{{-- The hidden 0 keeps an unticked box unticked when the form comes back with errors. --}}
<label class="flex cursor-pointer items-start gap-3">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked)) {{ $attributes->merge(['class' => 'mt-1 size-4.5 shrink-0 cursor-pointer accent-accent']) }}>
    <span class="flex flex-col gap-0.5">
        <span class="text-sm font-medium">{{ $label }}</span>
        @if ($hint)
            <span class="text-sm leading-relaxed text-muted">{{ $hint }}</span>
        @endif
    </span>
</label>
