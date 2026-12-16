<x-layouts.app title="Student Details">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Student Details
    </h1>

    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm max-w-2xl">

        <div class="space-y-4">

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">ID:</strong>
                <span class="text-gray-600">{{ $student->id }}</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Name:</strong>
                <span class="text-gray-600">{{ $student->name }}</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Email:</strong>
                <span class="text-gray-600">{{ $student->email }}</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Phone:</strong>
                <span class="text-gray-600">{{ $student->phone }}</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Address:</strong>
                <span class="text-gray-600">{{ $student->address }}</span>
            </p>

            <p class="border-b border-gray-100 pb-3">
                <strong class="text-gray-700">Date of Birth:</strong>
                <span class="text-gray-600">{{ $student->date_of_birth?->format('d M Y') }}</span>
            </p>

            <p>
                <strong class="text-gray-700">Age:</strong>
                <span class="text-gray-600">{{ $student->age ?? 'Not available' }}</span>
            </p>

        </div>

        <div class="flex flex-wrap items-center gap-3 mt-6">

            <a href="{{ route('students.edit', $student) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>
