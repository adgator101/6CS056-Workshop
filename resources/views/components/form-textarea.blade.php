@props([
    'name',
    'label' => null,
    'value' => '',
    'rows' => 4,
    'id' => null,
])

@php
    $textareaId = $id ?? $name;
@endphp

<div>
    @if ($label)
        <label for="{{ $textareaId }}" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ $label }}
        </label>
    @endif

    <textarea
        id="{{ $textareaId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 ' . ($errors->has($name) ? 'border-red-500' : 'border-gray-300'),
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
