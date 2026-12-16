@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input name="name" label="Name" :value="$course->name" />

<x-form-textarea name="description" label="Description" :value="$course->description" />

<x-form-input name="duration" label="Duration (weeks)" type="number" min="1"
              :value="$course->duration" />

<x-form-input name="fee" label="Fee" type="number" step="0.01" min="0"
              :value="$course->fee" />

<div class="mb-5">

    <label for="difficulty"
           class="block text-sm font-medium text-gray-700 mb-2">
        Difficulty
    </label>

    <select
        id="difficulty"
        name="difficulty"
        class="w-full px-3 py-2 border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
    >
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) == $level ? 'selected' : '' }}>
                {{ $level }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror

</div>

<div class="flex items-center gap-2 mb-5">

    <input type="hidden" name="is_active" value="0">

    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        {{ old('is_active', $course->is_active) ? 'checked' : '' }}
        class="w-4 h-4 accent-teal-700"
    >

    <label for="is_active" class="text-sm font-medium text-gray-700">
        Active
    </label>

</div>
