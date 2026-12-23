@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'options' => null, 'optional' => null])

{{-- One labelled form field with its hint and validation error. Extra attributes go on the input. --}}
@php
    $key = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $id = 'field-'.str_replace('.', '-', $key);
    $error = $errors->first($key) ?: $errors->first($key.'.*');
    $describedBy = trim(($hint ? "{$id}-hint " : '').($error ? "{$id}-error" : ''));
    $shared = $attributes->merge(array_filter([
        'id' => $id,
        'name' => $name,
        'class' => 'field'.($error ? ' inset-ring-red-500' : ''),
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => $describedBy ?: null,
    ]));
@endphp

<div class="flex flex-col gap-2">
    <label for="{{ $id }}" class="text-sm font-medium">
        {{ $label }}
        @if ($optional ?? ! $attributes->has('required'))
            <span class="font-normal text-subtle">(optional)</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea {{ $shared->merge(['rows' => 4]) }}>{{ old($key, $value) }}</textarea>
    @elseif ($type === 'select')
        <select {{ $shared }}>
            <option value="">Not set</option>
            @foreach ($options as $option)
                <option value="{{ $option }}" @selected(old($key, $value) === $option)>{{ $option }}</option>
            @endforeach
        </select>
    @elseif ($type === 'file')
        <input type="file" {{ $shared->merge(['class' => 'cursor-pointer text-sm text-muted file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-accent-soft file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-accent-text']) }}>
    @else
        <input type="{{ $type }}" {{ $shared }} value="{{ old($key, $value) }}">
    @endif

    @if ($hint)
        <p id="{{ $id }}-hint" class="text-sm leading-relaxed text-muted">{{ $hint }}</p>
    @endif

    @if ($error)
        <p id="{{ $id }}-error" class="text-sm font-medium text-red-600 dark:text-red-400">{{ $error }}</p>
    @endif
</div>
