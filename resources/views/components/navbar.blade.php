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
                <a href="#" class="hover:text-indigo-600 transition">Contact</a>
            </div>

            <!-- Button -->
            <div class="hidden md:block">
                <a href="#" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Get Started
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="menu-btn" class="text-gray-700 focus:outline-none">
                    ☰
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 py-3 space-y-2">
            <a href="/" class="block hover:text-indigo-600">Home</a>
            <a href="#" class="block hover:text-indigo-600">About</a>
            <a href="#" class="block hover:text-indigo-600">Courses</a>
            <a href="#" class="block hover:text-indigo-600">Blog</a>
            <a href="#" class="block hover:text-indigo-600">Contact</a>
        </div>
    </div>
</nav>

<script>
    document.getElementById('menu-btn').addEventListener('click', function () {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
