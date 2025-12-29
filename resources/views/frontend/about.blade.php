@extends('frontend.layouts.app')
@section('title', 'University about')
@section('about')
@include('components.abouthero')
<div class="font-body text-gray-800">




    <!-- Stats Section -->
    <section class="py-16 bg-university-light">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold font-heading text-center text-university-primary mb-12">University at a Glance</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6 bg-white rounded-xl shadow-lg">
                    <div class="text-5xl font-bold text-university-primary mb-2">25,000+</div>
                    <div class="text-lg text-gray-600">Students Enrolled</div>
                    <i class="fas fa-users text-3xl text-university-secondary mt-4"></i>
                </div>
                <div class="text-center p-6 bg-white rounded-xl shadow-lg">
                    <div class="text-5xl font-bold text-university-primary mb-2">150+</div>
                    <div class="text-lg text-gray-600">Academic Programs</div>
                    <i class="fas fa-graduation-cap text-3xl text-university-secondary mt-4"></i>
                </div>
                <div class="text-center p-6 bg-white rounded-xl shadow-lg">
                    <div class="text-5xl font-bold text-university-primary mb-2">1,200+</div>
                    <div class="text-lg text-gray-600">Faculty Members</div>
                    <i class="fas fa-chalkboard-teacher text-3xl text-university-secondary mt-4"></i>
                </div>
                <div class="text-center p-6 bg-white rounded-xl shadow-lg">
                    <div class="text-5xl font-bold text-university-primary mb-2">#45</div>
                    <div class="text-lg text-gray-600">Global Ranking</div>
                    <i class="fas fa-trophy text-3xl text-university-secondary mt-4"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section id="mission" class="py-20">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0 lg:pr-12">
                    <h2 class="text-4xl font-bold font-heading text-university-primary mb-6">Our Mission & Vision</h2>
                    <p class="text-lg mb-6">To cultivate an inclusive community of learning, discovery, and engagement that prepares students to lead meaningful lives as responsible global citizens.</p>
                    <p class="text-lg mb-8">We envision a world where education transforms lives and empowers individuals to address the most pressing challenges of our time through innovation, collaboration, and ethical leadership.</p>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-university-accent text-2xl mr-3 mt-1"></i>
                            <span class="text-lg">Promote academic excellence and intellectual curiosity</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-university-accent text-2xl mr-3 mt-1"></i>
                            <span class="text-lg">Foster innovation and interdisciplinary research</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-university-accent text-2xl mr-3 mt-1"></i>
                            <span class="text-lg">Develop ethical leaders and engaged citizens</span>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <div class="bg-gradient-to-br from-university-primary to-university-secondary rounded-2xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                            alt="University Campus"
                            class="w-full h-64 object-cover opacity-90">
                        <div class="p-8 text-white">
                            <h3 class="text-2xl font-bold mb-4">Our Core Values</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex items-center">
                                    <i class="fas fa-balance-scale text-university-accent mr-3 text-xl"></i>
                                    <span>Integrity & Ethics</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-hands-helping text-university-accent mr-3 text-xl"></i>
                                    <span>Collaboration</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-lightbulb text-university-accent mr-3 text-xl"></i>
                                    <span>Innovation</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-globe-americas text-university-accent mr-3 text-xl"></i>
                                    <span>Global Perspective</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- History Timeline -->
    <section class="py-20 bg-university-light">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold font-heading text-center text-university-primary mb-16">Our History & Milestones</h2>

            <div class="relative">
                <!-- Timeline line -->
                <div class="hidden md:block absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-university-secondary"></div>

                <!-- Timeline items -->
                <div class="space-y-12">
                    <!-- Item 1 -->
                    <div class="relative flex flex-col md:flex-row items-center">
                        <div class="md:w-1/2 md:pr-12 md:text-right mb-6 md:mb-0">
                            <div class="bg-white p-6 rounded-xl shadow-lg">
                                <h3 class="text-2xl font-bold text-university-primary mb-2">1875</h3>
                                <p class="text-lg">University founded with 3 departments and 47 students</p>
                            </div>
                        </div>
                        <div class="absolute left-1/2 transform -translate-x-1/2 md:translate-x-0 w-8 h-8 rounded-full bg-university-accent border-4 border-white z-10"></div>
                        <div class="md:w-1/2 md:pl-12"></div>
                    </div>

                    <!-- Item 2 -->
                    <div class="relative flex flex-col md:flex-row items-center">
                        <div class="md:w-1/2 md:pr-12"></div>
                        <div class="absolute left-1/2 transform -translate-x-1/2 md:translate-x-0 w-8 h-8 rounded-full bg-university-accent border-4 border-white z-10"></div>
                        <div class="md:w-1/2 md:pl-12 mb-6 md:mb-0">
                            <div class="bg-white p-6 rounded-xl shadow-lg">
                                <h3 class="text-2xl font-bold text-university-primary mb-2">1920</h3>
                                <p class="text-lg">First graduate programs introduced. Student population exceeds 1,000</p>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="relative flex flex-col md:flex-row items-center">
                        <div class="md:w-1/2 md:pr-12 md:text-right mb-6 md:mb-0">
                            <div class="bg-white p-6 rounded-xl shadow-lg">
                                <h3 class="text-2xl font-bold text-university-primary mb-2">1965</h3>
                                <p class="text-lg">New science and engineering campus established. University gains research status</p>
                            </div>
                        </div>
                        <div class="absolute left-1/2 transform -translate-x-1/2 md:translate-x-0 w-8 h-8 rounded-full bg-university-accent border-4 border-white z-10"></div>
                        <div class="md:w-1/2 md:pl-12"></div>
                    </div>

                    <!-- Item 4 -->
                    <div class="relative flex flex-col md:flex-row items-center">
                        <div class="md:w-1/2 md:pr-12"></div>
                        <div class="absolute left-1/2 transform -translate-x-1/2 md:translate-x-0 w-8 h-8 rounded-full bg-university-accent border-4 border-white z-10"></div>
                        <div class="md:w-1/2 md:pl-12 mb-6 md:mb-0">
                            <div class="bg-white p-6 rounded-xl shadow-lg">
                                <h3 class="text-2xl font-bold text-university-primary mb-2">2020</h3>
                                <p class="text-lg">Ranked among top 50 global universities. Launched 10 new interdisciplinary programs</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership Section -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold font-heading text-center text-university-primary mb-4">
                University Leadership
            </h2>

            <p class="text-xl text-center text-gray-600 mb-16 max-w-3xl mx-auto">
                Meet the dedicated leaders guiding our institution toward a future of innovation and excellence.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Leader 1 -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transition transform hover:-translate-y-2 duration-300">
                    <div class="h-56 overflow-hidden">
                        <img
                            src="{{ asset('images/user1.jpg') }}"
                            alt="Dr. Eleanor Richardson"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-university-primary">
                            Dr. Eleanor Richardson
                        </h3>
                        <p class="text-university-secondary font-semibold mb-4">
                            University President
                        </p>
                        <p class="text-gray-600">
                            Leading Prestige University since 2018, Dr. Richardson is a renowned scholar in educational leadership.
                        </p>
                    </div>
                </div>

                <!-- Leader 2 -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transition transform hover:-translate-y-2 duration-300">
                    <div class="h-56 overflow-hidden">
                        <img
                            src="{{ asset('images/user2.jpg') }}"
                            alt="Dr. Marcus Johnson"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-university-primary">
                            Dr. Marcus Johnson
                        </h3>
                        <p class="text-university-secondary font-semibold mb-4">
                            Provost & Academic VP
                        </p>
                        <p class="text-gray-600">
                            With 25 years in academia, Dr. Johnson oversees all academic programs and faculty development.
                        </p>
                    </div>
                </div>

                <!-- Leader 3 -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transition transform hover:-translate-y-2 duration-300">
                    <div class="h-56 overflow-hidden">
                        <img
                            src="{{ asset('images/certificate.jpg') }}"
                            alt="Sarah Chen"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-university-primary">
                            Sarah Chen
                        </h3>
                        <p class="text-university-secondary font-semibold mb-4">
                            VP of Strategic Initiatives
                        </p>
                        <p class="text-gray-600">
                            Sarah leads university partnerships, innovation initiatives, and global outreach programs.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Campus Life Section -->
    <section id="virtual-tour" class="py-20 bg-university-light">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold font-heading text-center text-university-primary mb-16">Campus Life & Facilities</h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
                <div>
                    <h3 class="text-3xl font-bold text-university-primary mb-6">Experience Our Campus</h3>
                    <p class="text-lg mb-8">Our 350-acre campus blends historic architecture with state-of-the-art facilities, creating an inspiring environment for learning, research, and personal growth.</p>

                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="bg-university-accent text-white rounded-full p-3 mr-4">
                                <i class="fas fa-book text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-university-primary mb-1">Library & Learning Commons</h4>
                                <p>Over 2 million volumes, 24/7 study spaces, and cutting-edge digital resources.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-university-accent text-white rounded-full p-3 mr-4">
                                <i class="fas fa-flask text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-university-primary mb-1">Research Facilities</h4>
                                <p>50+ specialized labs and research centers across disciplines.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-university-accent text-white rounded-full p-3 mr-4">
                                <i class="fas fa-dumbbell text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-university-primary mb-1">Athletics & Recreation</h4>
                                <p>Olympic-size pool, fitness centers, sports fields, and intramural programs.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-university-primary to-university-secondary rounded-2xl p-1">
                    <div class="bg-white rounded-2xl p-6 h-full">
                        <h3 class="text-3xl font-bold text-university-primary mb-6">Virtual Campus Tour</h3>
                        <div class="bg-gray-200 rounded-xl h-64 flex items-center justify-center mb-6">
                            <div class="text-center">
                                <i class="fas fa-play-circle text-6xl text-university-secondary mb-4"></i>
                                <p class="text-xl font-semibold">Experience our campus from anywhere</p>
                            </div>
                        </div>
                        <p class="text-lg mb-6">Take a 360-degree virtual tour of our facilities, residence halls, classrooms, and green spaces.</p>
                        <button class="w-full bg-university-primary hover:bg-blue-900 text-white font-bold py-4 rounded-lg transition duration-300">
                            Start Virtual Tour <i class="fas fa-external-link-alt ml-2"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Photo Gallery -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Historic Main Building -->
                <div class="md:col-span-2">
                    <div class="rounded-2xl h-64 overflow-hidden">
                        <img
                            src="{{ asset('images/about.jpg') }}"
                            alt="Historic Main Building"
                            class="w-full h-full object-cover">
                    </div>
                    <p class="text-center mt-4 font-semibold">
                        Historic Main Building
                    </p>
                </div>

                <!-- Science Research Center -->
                <div>
                    <div class="rounded-2xl h-64 overflow-hidden">
                        <img
                            src="{{ asset('images/cafeteria.png') }}"
                            alt="Science Research Center"
                            class="w-full h-full object-cover">
                    </div>
                    <p class="text-center mt-4 font-semibold">
                        Science Research Center
                    </p>
                </div>

                <!-- Sustainable Campus Gardens -->
                <div>
                    <div class="rounded-2xl h-64 overflow-hidden">
                        <img
                            src="{{ asset('images/newyork.png') }}"
                            alt="Sustainable Campus Gardens"
                            class="w-full h-full object-cover">
                    </div>
                    <p class="text-center mt-4 font-semibold">
                        Sustainable Campus Gardens
                    </p>
                </div>

                <!-- Performing Arts Center -->
                <div class="md:col-span-2">
                    <div class="rounded-2xl h-64 overflow-hidden">
                        <img
                            src="{{ asset('images/london.png') }}"
                            alt="Performing Arts Center"
                            class="w-full h-full object-cover">
                    </div>
                    <p class="text-center mt-4 font-semibold">
                        Performing Arts Center
                    </p>
                </div>

            </div>

        </div>
    </section>




</div>
@endsection