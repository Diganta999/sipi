<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> @yield('title') </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen">

    {{-- Navbar --}}
    <header class="bg-gray-800 text-white p-4 shadow-md">
        @include('components.navbar')
    </header>

    {{-- Page Content --}}
    <main class="flex-1 p-6 md:p-12 gap-6">
        @yield('content')
        @yield('home')
        @yield('about')
        @yield('courses')
        @yield('blog')
        @yield('contact')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-white p-4 mt-auto">
        @include('components.footer')
    </footer>

</body>
</html>



