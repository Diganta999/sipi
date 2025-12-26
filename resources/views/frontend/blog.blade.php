@extends('frontend.layouts.app')

@section('title', 'University Blog')

@section('blog')

<!-- ================= HERO ================= -->
<section class="relative h-[420px] flex items-center text-white rounded-4xl">
    <img src="{{ asset('images/about.jpg') }}"
         class="absolute inset-0 w-full h-full object-cover">

    <div class="absolute inset-0 bg-gradient-to-r from-university-primary/90 to-university-secondary/70"></div>

    
</section>

<!-- ================= FEATURED BLOG ================= -->
<section class="py-20 bg-university-light">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-12 items-center">

            <img src="{{ asset('images/blog/featured.jpg') }}"
                 class="rounded-3xl shadow-xl">

            <div>
                <span class="text-sm uppercase tracking-wider text-university-accent font-semibold">
                    Featured Article
                </span>

                <h2 class="text-4xl font-bold mt-3 mb-4 text-university-primary">
                    The Future of Higher Education in a Digital World
                </h2>

                <p class="text-lg text-gray-600 mb-6">
                    Discover how innovation, technology, and research are shaping
                    the next generation of global education.
                </p>

                <a href="#"
                   class="inline-block bg-university-primary text-white px-6 py-3 rounded-full font-semibold hover:bg-blue-900 transition">
                    Read More →
                </a>
            </div>

        </div>
    </div>
</section>

<!-- ================= BLOG LIST + SIDEBAR ================= -->
<section class="py-20">
    <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-4 gap-12">

        <!-- BLOG CARDS (DYNAMIC AREA) -->
        <div class="lg:col-span-3">
            <h2 class="text-3xl font-bold mb-10">
                Latest Articles
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- Placeholder Blog Card -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="h-52 bg-gray-200 animate-pulse"></div>
                    <div class="p-6 space-y-3">
                        <div class="h-4 bg-gray-200 rounded w-2/3 animate-pulse"></div>
                        <div class="h-3 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-3 bg-gray-200 rounded w-5/6 animate-pulse"></div>
                        <div class="h-10 bg-gray-300 rounded mt-4 animate-pulse"></div>
                    </div>
                </div>

                <!-- Duplicate placeholder -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="h-52 bg-gray-200 animate-pulse"></div>
                    <div class="p-6 space-y-3">
                        <div class="h-4 bg-gray-200 rounded w-3/4 animate-pulse"></div>
                        <div class="h-3 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-10 bg-gray-300 rounded mt-4 animate-pulse"></div>
                    </div>
                </div>

            </div>

            <!-- Pagination Placeholder -->
            <div class="mt-16 flex justify-center">
                <div class="flex gap-3">
                    <span class="px-4 py-2 bg-university-primary text-white rounded-full">1</span>
                    <span class="px-4 py-2 bg-gray-200 rounded-full">2</span>
                    <span class="px-4 py-2 bg-gray-200 rounded-full">3</span>
                </div>
            </div>
        </div>

        <!-- SIDEBAR (STATIC) -->
        <aside class="space-y-10">

            <!-- Categories -->
            <div class="bg-university-light p-6 rounded-2xl">
                <h3 class="text-xl font-bold mb-4">
                    Categories
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li>🎓 Academics</li>
                    <li>🔬 Research</li>
                    <li>🏫 Campus Life</li>
                    <li>🌍 Global Education</li>
                </ul>
            </div>

            <!-- Recent Posts -->
            <div class="bg-university-light p-6 rounded-2xl">
                <h3 class="text-xl font-bold mb-4">
                    Recent Posts
                </h3>
                <ul class="space-y-4 text-sm">
                    <li class="hover:text-university-primary cursor-pointer">
                        AI in Modern Education
                    </li>
                    <li class="hover:text-university-primary cursor-pointer">
                        Student Research Achievements
                    </li>
                    <li class="hover:text-university-primary cursor-pointer">
                        Sustainable Campus Initiatives
                    </li>
                </ul>
            </div>

        </aside>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="py-20 bg-university-primary text-white text-center">
    <h2 class="text-4xl font-bold mb-4">
        Want to Stay Updated?
    </h2>
    <p class="text-lg mb-8">
        Subscribe to our university blog and never miss an update.
    </p>
    <a href="#"
       class="inline-block bg-university-accent px-8 py-4 rounded-full font-semibold hover:opacity-90">
        Subscribe Now
    </a>
</section>

@endsection
