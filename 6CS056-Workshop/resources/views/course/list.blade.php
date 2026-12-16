<x-layouts.app title="Courses">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">

        <h1 class="text-2xl font-bold text-gray-800">Courses</h1>

        <a href="{{ route('courses.create') }}"
           class="inline-block w-fit px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            Create Course
        </a>

    </div>

    <div class="mb-6">

        <label for="course-search" class="block text-sm font-medium text-gray-700 mb-2">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full sm:max-w-md px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
        >

    </div>

    <div class="overflow-x-auto bg-white rounded-lg border border-gray-200">

        <table class="w-full text-sm text-left text-gray-700">

            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Duration</th>
                    <th class="px-4 py-3">Fee</th>
                    <th class="px-4 py-3">Difficulty</th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200">

                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3">{{ $course->name }}</td>
                        <td class="px-4 py-3">{{ $course->duration }} weeks</td>
                        <td class="px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                        <td class="px-4 py-3 whitespace-nowrap">

                            <a href="{{ route('courses.show', $course) }}"
                               class="text-teal-700 hover:text-teal-900 font-medium mr-2">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="text-blue-700 hover:text-blue-900 font-medium mr-2">
                                Edit
                            </a>

                            <x-delete-form :action="route('courses.destroy', $course)" />

                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let searchController = null;

        async function searchCourses(search) {
            if (searchController) {
                searchController.abort();
            }

            searchController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?${params.toString()}`,
                    {
                        signal: searchController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load courses.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-red-600">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            const escapeHTML = (value) => {
                const element = document.createElement('span');
                element.textContent = value ?? '';
                return element.innerHTML;
            };

            return `
                <tr class="hover:bg-gray-50">

                    <td class="px-4 py-3">${course.id}</td>
                    <td class="px-4 py-3">${escapeHTML(course.name)}</td>
                    <td class="px-4 py-3">${course.duration} weeks</td>
                    <td class="px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">${escapeHTML(course.difficulty)}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

                    <td class="px-4 py-3 whitespace-nowrap">

                        <a href="/courses/${encodeURIComponent(course.id)}"
                           class="text-teal-700 hover:text-teal-900 font-medium mr-2">View</a>

                        <a href="/courses/${encodeURIComponent(course.id)}/edit"
                           class="text-blue-700 hover:text-blue-900 font-medium mr-2">Edit</a>

                        <form action="/courses/${encodeURIComponent(course.id)}"
                              method="POST"
                              class="inline-block"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 cursor-pointer">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>
            `;
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value.trim());
            }, 400);
        });
    </script>

</x-layouts.app>
