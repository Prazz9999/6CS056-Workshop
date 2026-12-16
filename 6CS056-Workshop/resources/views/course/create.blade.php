<x-layouts.app title="Create Course">

    <div class="max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Create Course
        </h1>

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            @include('course._form')

            <div class="flex flex-wrap items-center gap-3 mt-4">

                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer">
                    Create Course
                </button>

                <a href="{{ route('courses.index') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
