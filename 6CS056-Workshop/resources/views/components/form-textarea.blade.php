@props(['name', 'label', 'value' => ''])

<div class="mb-5">

    <label for="{{ $name }}"
           class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="4"
        {{ $attributes }}
        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror

</div>
