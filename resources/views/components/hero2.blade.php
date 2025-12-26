<section class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 py-16 md:py-24 rounded-2xl">
    <div class="container mx-auto px-4 md:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            
            <!-- Left Images Section -->
            <div class="relative">
                <!-- Main Image -->
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('images/london.png') }}" alt="University Building" 
                         class="w-full h-72 md:h-96 object-cover transition-transform duration-700 hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/20 to-transparent"></div>
                </div>
                
                <!-- Experience Badge -->
                <div class="absolute -top-6 -right-6 md:-right-8 bg-gradient-to-r from-orange-500 to-orange-600 text-white p-5 md:p-6 rounded-2xl shadow-2xl z-10">
                    <div class="text-center">
                        <span class="block text-3xl md:text-4xl font-bold leading-none">25+</span>
                        <span class="block text-sm md:text-base font-medium mt-1">Years of<br>Experience</span>
                    </div>
                    <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-4 h-4 bg-orange-600 rotate-45"></div>
                </div>
                
                <!-- Second Image -->
                <div class="relative mt-10 md:mt-12 -ml-6 md:-ml-8">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white">
                        <img src="{{ asset('images/basketball.png') }}" alt="University Students" 
                             class="w-full h-64 md:h-80 object-cover transition-transform duration-700 hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/30 to-transparent"></div>
                    </div>
                    
                    <!-- Floating Student Icon -->
                    <div class="absolute -top-4 -right-4 bg-white p-3 rounded-full shadow-lg">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-10a3.5 3.5 0 01-5 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Content Section -->
            <div class="space-y-8">
                <!-- Header -->
                <div class="space-y-4">
                    <div class="inline-flex items-center gap-3 bg-orange-50 text-orange-600 font-semibold px-4 py-2 rounded-full">
                        <div class="bg-orange-100 p-2 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                        <span class="tracking-wide">About Our University</span>
                    </div>
                    
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
                        A Few Words About 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-700 to-blue-900">The University</span>
                    </h2>
                    
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Our community is being called to reimagine the future. As the only university where a renowned design school comes together with premier colleges, we are making learning more relevant and transformational.
                    </p>
                </div>
                
                <!-- Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Feature 1 -->
                    <div class="group bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-start gap-4">
                            <div class="relative">
                                <div class="absolute inset-0 bg-orange-400 rounded-full blur opacity-30 group-hover:opacity-50 transition-opacity"></div>
                                <div class="relative bg-gradient-to-br from-orange-500 to-orange-600 text-white font-bold rounded-full w-12 h-12 flex items-center justify-center text-lg shadow-md">
                                    01
                                </div>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-lg mb-2">Doctoral Degrees</h3>
                                <p class="text-gray-500 text-sm leading-relaxed">
                                    Consectetur adipiscing elit sed do eiusmod tem incid idunt ut labore et dolore magna aliqua.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Feature 2 -->
                    <div class="group bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-start gap-4">
                            <div class="relative">
                                <div class="absolute inset-0 bg-blue-400 rounded-full blur opacity-30 group-hover:opacity-50 transition-opacity"></div>
                                <div class="relative bg-gradient-to-br from-blue-600 to-blue-800 text-white font-bold rounded-full w-12 h-12 flex items-center justify-center text-lg shadow-md">
                                    02
                                </div>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-lg mb-2">Global Students</h3>
                                <p class="text-gray-500 text-sm leading-relaxed">
                                    Consectetur adipiscing elit sed do eiusmod tem incid idunt ut labore et dolore magna aliqua.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Stats & CTA -->
                <div class="pt-4">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-900">95%</div>
                                <div class="text-sm text-gray-500 mt-1">Graduation Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-900">50+</div>
                                <div class="text-sm text-gray-500 mt-1">Programs Offered</div>
                            </div>
                        </div>
                        
                        <button class="group bg-gradient-to-r from-blue-900 to-blue-800 text-white px-8 py-4 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:from-blue-800 hover:to-blue-700 transition-all duration-300 transform hover:-translate-y-1">
                            <span class="flex items-center gap-2">
                                Read More
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>