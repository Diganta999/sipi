@extends('frontend.layouts.app')

@section('title', 'University Courses')

@section('content')

<!-- ================= HERO SECTION ================= -->
<section class="relative h-[420px] flex items-center text-white ">
    <img src="{{ asset('images/banner2.jpg') }}"
         class="absolute inset-0 w-full h-full object-cover rounded-2xl">

    <div class="absolute inset-0 bg-university-primary/80"></div>

    <div class="relative z-10 container mx-auto px-6">
        <h1 class="text-5xl md:text-6xl font-bold mb-4">
            Our Courses
        </h1>
        <p class="text-xl max-w-2xl">
            Explore industry-ready courses designed to build skills, confidence,
            and a successful career.
        </p>
    </div>
</section>

<!-- ================= CATEGORIES (STATIC) ================= -->
<section class="py-16 bg-university-light">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12">
            Course Categories
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-xl text-center shadow">
                <p class="font-semibold">Web Development</p>
            </div>
            <div class="bg-white p-6 rounded-xl text-center shadow">
                <p class="font-semibold">Programming</p>
            </div>
            <div class="bg-white p-6 rounded-xl text-center shadow">
                <p class="font-semibold">Design</p>
            </div>
            <div class="bg-white p-6 rounded-xl text-center shadow">
                <p class="font-semibold">Business</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= COURSES GRID (DYNAMIC PLACEHOLDER) ================= -->
<section class="py-20">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-12">
            Available Courses
        </h2>

        <!-- 🔥 Dynamic cards will come here -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Placeholder Card -->
            <div class="border rounded-2xl overflow-hidden shadow">
                <div class="h-48 bg-gray-200 animate-pulse"></div>
                <div class="p-6 space-y-3">
                    <div class="h-4 bg-gray-200 rounded w-3/4 animate-pulse"></div>
                    <div class="h-3 bg-gray-200 rounded w-full animate-pulse"></div>
                    <div class="h-3 bg-gray-200 rounded w-5/6 animate-pulse"></div>
                    <div class="h-10 bg-gray-300 rounded mt-4 animate-pulse"></div>
                </div>
            </div>

            <!-- Copy this card as needed (placeholder) -->
            <div class="border rounded-2xl overflow-hidden shadow">
                <div class="h-48 bg-gray-200 animate-pulse"></div>
                <div class="p-6 space-y-3">
                    <div class="h-4 bg-gray-200 rounded w-3/4 animate-pulse"></div>
                    <div class="h-3 bg-gray-200 rounded w-full animate-pulse"></div>
                    <div class="h-10 bg-gray-300 rounded mt-4 animate-pulse"></div>
                </div>
            </div>

            <div class="border rounded-2xl overflow-hidden shadow">
                <div class="h-48 bg-gray-200 animate-pulse"></div>
                <div class="p-6 space-y-3">
                    <div class="h-4 bg-gray-200 rounded w-2/3 animate-pulse"></div>
                    <div class="h-3 bg-gray-200 rounded w-full animate-pulse"></div>
                    <div class="h-10 bg-gray-300 rounded mt-4 animate-pulse"></div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= WHY CHOOSE US (STATIC) ================= -->
<section class="py-20 bg-university-light">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-12">
            Why Choose Our Courses?
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="bg-white p-8 rounded-xl shadow">
                <h3 class="text-xl font-semibold mb-2">Expert Instructors</h3>
                <p>Learn from industry professionals with real-world experience.</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow">
                <h3 class="text-xl font-semibold mb-2">Practical Learning</h3>
                <p>Hands-on projects to build real skills.</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow">
                <h3 class="text-xl font-semibold mb-2">Career Focused</h3>
                <p>Courses designed to help you get job-ready.</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="py-20 bg-university-primary text-white text-center">
    <h2 class="text-4xl font-bold mb-4">
        Ready to Start Learning?
    </h2>
    <p class="mb-8 text-lg">
        Enroll today and take the first step toward your future.
    </p>
    <a href="#"
       class="inline-block bg-university-accent px-8 py-4 rounded-full font-semibold hover:opacity-90">
        Browse Courses
    </a>
</section>

@endsection

