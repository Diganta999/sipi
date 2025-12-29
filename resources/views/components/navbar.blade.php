<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <span class="text-2xl font-bold text-indigo-600">
                    SIPI
                </span>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-6 font-medium text-gray-700">
                <a href="/" class="hover:text-indigo-600 transition">Home</a>
                <a href="/about" class="hover:text-indigo-600 transition">About</a>
                <a href="/courses" class="hover:text-indigo-600 transition">Courses</a>
                <a href="/blog" class="hover:text-indigo-600 transition">Blog</a>
                <a href="/contact" class="hover:text-indigo-600 transition">Contact</a>
            </div>

            <!-- Button Dropdown -->
            <div class="hidden md:block relative group">
                <!-- Button -->
                <button
                    class="flex items-center gap-2 bg-indigo-600 text-white
                    px-5 py-2 rounded-lg font-medium
                    hover:bg-indigo-700 transition">
                    Account
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <ul
                    class="absolute right-0 mt-2 w-44 bg-white rounded-xl shadow-lg
                    opacity-0 invisible group-hover:opacity-100 group-hover:visible
                    transition-all duration-200 z-50">

                    <li>
                        <a href="#"
                            class="block px-4 py-2 text-gray-700 hover:bg-indigo-50">
                            Profile
                        </a>
                    </li>
                    <li>
                        <a href="#"
                            class="block px-4 py-2 text-gray-700 hover:bg-indigo-50">
                            Settings
                        </a>
                    </li>
                    <li>
                        <a href="#"
                            class="block px-4 py-2 text-red-600 hover:bg-red-50">
                            Logout
                        </a>
                    </li>
                    <li>
                        <a href="/admin"
                            class="block px-4 py-2 text-red-600 hover:bg-red-50">
                            Admin
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="menu-btn" class="text-2xl text-gray-700">
                    ☰
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 py-3 space-y-2 font-medium">
            <a href="/" class="block hover:text-indigo-600">Home</a>
            <a href="/about" class="block hover:text-indigo-600">About</a>
            <a href="/courses" class="block hover:text-indigo-600">Courses</a>
            <a href="/blog" class="block hover:text-indigo-600">Blog</a>
            <a href="/contact" class="block hover:text-indigo-600">Contact</a>
        </div>
    </div>
</nav>

<script>
    document.getElementById('menu-btn').addEventListener('click', function () {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
