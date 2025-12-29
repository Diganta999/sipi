@extends('frontend.layouts.app')

@section('title', 'University Contact')

@section('contact')
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4 md:px-8">

        <!-- Heading -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800">Contact Us</h1>
            <p class="text-gray-600 mt-3">
                Feel free to reach out to us for any academic or administrative queries.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <!-- Contact Info -->
            <div class="bg-white rounded-2xl shadow-xl p-8 md:p-10">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6">
                    University Contact Information
                </h2>

                <div class="space-y-5 text-gray-600 text-sm">
                    <p>
                        📍 <span class="font-medium text-gray-800">Address:</span><br>
                        Your University Name,<br>
                        City, Country
                    </p>

                    <p>
                        📞 <span class="font-medium text-gray-800">Phone:</span><br>
                        +880 1XXXXXXXXX
                    </p>

                    <p>
                        ✉️ <span class="font-medium text-gray-800">Email:</span><br>
                        info@youruniversity.edu
                    </p>

                    <p>
                        🕒 <span class="font-medium text-gray-800">Office Hours:</span><br>
                        Sunday – Thursday (9:00 AM – 5:00 PM)
                    </p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-2xl shadow-xl p-8 md:p-10">
                <h2 class="text-2xl font-semibold text-gray-800 mb-2">
                    Send Us a Message
                </h2>
                <p class="text-gray-500 mb-6 text-sm">
                    We usually respond within 24 hours.
                </p>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="mb-4 rounded-lg bg-green-100 text-green-700 px-4 py-3">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Full Name
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="John Doe"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3
                            focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Email Address
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="john@example.com"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3
                            focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subject -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Subject
                        </label>
                        <input type="text" name="subject" value="{{ old('subject') }}"
                            placeholder="Admission / Academic Query"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3
                            focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                        @error('subject')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Message
                        </label>
                        <textarea name="message" rows="4"
                            placeholder="Write your message here..."
                            class="w-full rounded-xl border border-gray-300 px-4 py-3
                            focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition resize-none">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600
                        text-white py-3 rounded-xl font-semibold
                        hover:from-blue-700 hover:to-indigo-700
                        shadow-lg hover:shadow-xl transition-all duration-300">
                        Send Message
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>
@endsection
