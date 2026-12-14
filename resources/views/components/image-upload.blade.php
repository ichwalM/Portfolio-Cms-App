@props([
    'name',
    'label',
    'current' => null,
    'maxMb' => 10,
    'multiple' => false,
    'required' => false,
])

@php($id = rtrim($name, '[]'))

<div data-image-upload data-max-mb="{{ $maxMb }}" {{ $attributes->class(['space-y-3']) }}>
    <label for="{{ $id }}" class="block text-sm font-bold text-[#0f172a]">{{ $label }}</label>
    @if($current)
        <figure class="space-y-1">
            <img src="{{ asset('storage/' . $current) }}" alt="{{ $label }} currently saved" class="max-h-40 max-w-full border border-[#0f172a] object-contain">
            <figcaption class="text-xs font-semibold text-gray-600">Current image</figcaption>
        </figure>
    @endif
    <input
        type="file"
        name="{{ $name }}"
        id="{{ $id }}"
        accept="image/jpeg,image/png,image/bmp,image/gif,image/webp"
        aria-describedby="{{ $id }}-hint {{ $id }}-status"
        @if($multiple) multiple @endif
        @if($required) required @endif
        class="block w-full cursor-pointer border-2 border-dashed border-[#0f172a] bg-gray-50 p-3 text-sm text-[#0f172a] file:mr-3 file:border-0 file:bg-indigo-100 file:px-3 file:py-2 file:font-semibold file:text-indigo-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563eb]"
    >
    <p id="{{ $id }}-hint" class="text-xs font-semibold text-gray-600">JPG, PNG, BMP, GIF or WebP up to {{ $maxMb }} MB{{ $multiple ? ' per image' : '' }}.</p>
    <p id="{{ $id }}-status" data-upload-status role="status" class="text-sm font-semibold text-[#0f172a] empty:hidden"></p>
    <div data-upload-previews @class(['grid gap-3 empty:hidden', 'grid-cols-2 sm:grid-cols-3' => $multiple])></div>
    <button type="button" data-upload-clear hidden class="border border-[#0f172a] px-3 py-2 text-sm font-semibold text-[#0f172a] hover:bg-gray-100">
        Clear selection
    </button>

    <template>
        <figure class="min-w-0 space-y-1">
            <img alt="" class="h-28 max-w-full border border-[#0f172a] object-contain" hidden>
            <figcaption class="break-all text-xs font-semibold text-[#0f172a]"></figcaption>
        </figure>
    </template>
</div>
