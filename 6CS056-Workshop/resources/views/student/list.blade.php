<x-layouts.app title="Students">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">

        <h1 class="text-2xl font-bold text-gray-800">Students</h1>

        <a href="{{ route('students.create') }}"
           class="inline-block w-fit px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            Create Student
        </a>

    </div>

    <div class="mb-6">
        <label for="student-search" class="block text-sm font-medium text-gray-700 mb-2">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="w-full sm:max-w-md px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
        >
    </div>

    <div class="overflow-x-auto bg-white rounded-lg border border-gray-200">

        <table class="w-full text-sm text-left text-gray-700">

            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200">
                {{-- Students will be loaded using Fetch API --}}
            </tbody>

        </table>

    </div>

    <div id="student-pagination" class="flex flex-wrap items-center justify-center gap-4 mt-6">

        <button type="button"
                id="student-previous"
                disabled
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed">
            Previous
        </button>

        <span id="student-page" class="text-sm font-medium text-gray-700">
            Page 1
        </span>

        <button type="button"
                id="student-next"
                disabled
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed">
            Next
        </button>

    </div>

    <script>
        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        const isAdmin = @json(auth()->user()->role === 'admin');

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        // Escape HTML to prevent HTML injection
        function escapeHTML(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        // Load students using Fetch API
        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();
            const currentController = studentController;

            const params = new URLSearchParams({
                search: studentSearch.value.trim(),
                page: page
            });

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params.toString()}`,
                    {
                        signal: currentController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                // Ignore outdated requests
                if (currentController !== studentController) {
                    return;
                }

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {
                if (
                    error.name === 'AbortError' ||
                    currentController.signal.aborted ||
                    currentController !== studentController
                ) {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-red-600">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Render student records
        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">${escapeHTML(student.id)}</td>
                        <td class="px-4 py-3">${escapeHTML(student.name)}</td>
                        <td class="px-4 py-3">${escapeHTML(student.email)}</td>
                        <td class="px-4 py-3">${escapeHTML(student.phone)}</td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="/students/${encodeURIComponent(student.id)}"
                               class="text-teal-700 hover:text-teal-900 font-medium mr-3">View</a>

                            <a href="/students/${encodeURIComponent(student.id)}/edit"
                               class="text-blue-700 hover:text-blue-900 font-medium mr-3">Edit</a>

                            ${isAdmin ? `
                                <form action="/students/${encodeURIComponent(student.id)}"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this student?')">

                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-medium">
                                        Delete
                                    </button>
                                </form>
                            ` : ''}
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Update pagination controls
        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage >= lastStudentPage;

            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Search students with debounce
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 400);
        });

        // Previous page
        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Next page
        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Load first page when Students page opens
        loadStudents();

    </script>

</x-layouts.app>
