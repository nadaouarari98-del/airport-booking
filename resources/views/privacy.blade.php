<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Privacy Policy - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50">
    @include('layouts.public-nav')

    <div class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h1 class="text-4xl font-bold mb-6">Privacy Policy</h1>
                <div class="prose max-w-none text-gray-700 space-y-4">
                    <h2 class="text-2xl font-bold mt-6 mb-4">1. Information We Collect</h2>
                    <p>We collect personal information including name, email address, phone number, and pickup/dropoff locations when you make a booking. Payment information is processed securely through our payment partners.</p>

                    <h2 class="text-2xl font-bold mt-6 mb-4">2. How We Use Your Information</h2>
                    <p>Your information is used to process bookings, communicate with you about your transfer, and improve our services. We will never sell your personal information to third parties.</p>

                    <h2 class="text-2xl font-bold mt-6 mb-4">3. Data Security</h2>
                    <p>We implement industry-standard security measures to protect your personal information. All payment transactions are encrypted using SSL technology.</p>

                    <h2 class="text-2xl font-bold mt-6 mb-4">4. Cookies</h2>
                    <p>Our website uses cookies to enhance your browsing experience and remember your preferences. You can disable cookies in your browser settings.</p>

                    <h2 class="text-2xl font-bold mt-6 mb-4">5. Your Rights</h2>
                    <p>You have the right to access, modify, or delete your personal information. Contact us to exercise these rights.</p>

                    <p class="mt-8 text-sm text-gray-500">Last updated: {{ date('F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>
