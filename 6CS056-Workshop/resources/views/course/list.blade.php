<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group">
    <label for="course-search">Search Courses</label>
    <input type="search" id="course-search" placeholder="Search by course name...">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let searchController = null;

    async function searchCourses(search) {
        // Cancel the previous request
        if (searchController) {
            searchController.abort();
        }

        // Create a new controller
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
                        <td colspan="7">No courses found.</td>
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
                    <td colspan="7">Unable to load courses. Please try again.</td>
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
            <tr>
                <td>${course.id}</td>
                <td>${escapeHTML(course.name)}</td>
                <td>${course.duration} weeks</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${escapeHTML(course.difficulty)}</td>
                <td>${course.is_active ? 'Yes' : 'No'}</td>
                <td>
                    <a href="/courses/${course.id}">View</a>
                    <a href="/courses/${course.id}/edit">Edit</a>

                    <form action="/courses/${course.id}"
                          method="POST"
                          class="inline-form"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">

                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="btn">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }

    // Debounce search input
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(this.value.trim());
        }, 400);
    });
</script>
</x-layouts.app>