<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50">
    @include('layouts.public-nav')

    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold mb-4">About {{ config('app.name') }}</h1>
                <p class="text-xl text-gray-600">Your trusted partner for airport transfers</p>
            </div>

            <div class="grid md:grid-cols-2 gap-12 mb-16">
                <div>
                    <h2 class="text-2xl font-bold mb-4">Our Mission</h2>
                    <p class="text-gray-700 mb-4">
                        We provide reliable, comfortable, and professional airport transfer services to make your journey stress-free. Our commitment is to deliver exceptional service with punctuality, safety, and customer satisfaction as our top priorities.
                    </p>
                    <p class="text-gray-700">
                        With years of experience in the transportation industry, we've built a reputation for excellence. Our modern fleet and professional drivers ensure every trip is smooth and enjoyable.
                    </p>
                </div>
                <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl p-12 text-white">
                    <h3 class="text-3xl font-bold mb-6">Why Choose Us?</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            24/7 availability
                        </li>
                        <li class="flex items-start">
                            <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Professional, licensed drivers
                        </li>
                        <li class="flex items-start">
                            <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Modern, well-maintained fleet
                        </li>
                        <li class="flex items-start">
                            <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Transparent pricing
                        </li>
                    </ul>
                </div>
            </div>

            <div class="text-center">
                <a href="{{ route('booking.step1') }}" class="inline-block bg-blue-600 text-white px-8 py-4 rounded-lg hover:bg-blue-700 font-semibold text-lg">
                    Book Your Transfer Now
                </a>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>
