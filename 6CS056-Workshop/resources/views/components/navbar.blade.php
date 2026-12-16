<nav class="bg-white border-b border-gray-200">

    <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8">

        <div class="flex items-center justify-between">

            <h1 class="text-xl font-bold text-teal-800">
                Training Institute
            </h1>

            <!-- Mobile Menu Button -->
            <button
                type="button"
                id="menu-toggle"
                class="md:hidden text-gray-700 text-2xl cursor-pointer"
                aria-label="Toggle navigation"
                aria-expanded="false"
            >
                ☰
            </button>

            <!-- Navigation Links -->
            <div id="nav-links"
                 class="hidden md:flex flex-col md:flex-row md:items-center gap-3 absolute md:static top-16 left-0 w-full md:w-auto bg-white md:bg-transparent border-b md:border-0 border-gray-200 p-4 md:p-0 z-50">

                @guest
                    <a href="/register"
                       class="px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">
                        Register
                    </a>

                    <a href="/login"
                       class="px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="/courses"
                       class="px-3 py-2 rounded-md {{ request()->is('courses*') ? 'bg-teal-100 text-teal-800 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        Courses
                    </a>

                    <a href="/students"
                       class="px-3 py-2 rounded-md {{ request()->is('students*') ? 'bg-teal-100 text-teal-800 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        Students
                    </a>

                    <form action="/logout" method="POST">
                        @csrf

                        <button type="submit"
                                class="px-3 py-2 rounded-md text-gray-700 hover:bg-red-50 hover:text-red-600 cursor-pointer">
                            Log Out
                        </button>
                    </form>
                @endauth

            </div>

        </div>

    </div>

</nav>

<script>
    const menuToggle = document.querySelector('#menu-toggle');
    const navLinks = document.querySelector('#nav-links');

    menuToggle.addEventListener('click', function () {
        navLinks.classList.toggle('hidden');

        const isExpanded = !navLinks.classList.contains('hidden');

        menuToggle.setAttribute('aria-expanded', isExpanded);
        menuToggle.textContent = isExpanded ? '✕' : '☰';
    });
</script>
