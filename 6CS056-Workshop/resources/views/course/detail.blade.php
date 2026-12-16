<x-layouts.app title="Course Details">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Course Details
    </h1>

    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm max-w-2xl">

        <div class="space-y-4">

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">ID:</strong>
                <span class="text-gray-600">{{ $course->id }}</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Name:</strong>
                <span class="text-gray-600">{{ $course->name }}</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Description:</strong>
                <span class="text-gray-600">{{ $course->description }}</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Duration:</strong>
                <span class="text-gray-600">{{ $course->duration }} weeks</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Fee:</strong>
                <span class="text-gray-600">{{ number_format($course->fee, 2) }}</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Difficulty:</strong>
                <span class="text-gray-600">{{ $course->difficulty }}</span>
            </p>

            <p>
                <strong class="text-gray-700">Active:</strong>
                <span class="text-gray-600">{{ $course->is_active ? 'Yes' : 'No' }}</span>
            </p>

        </div>

        <div class="flex flex-wrap items-center gap-3 mt-6">

            <a href="{{ route('courses.edit', $course) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>
