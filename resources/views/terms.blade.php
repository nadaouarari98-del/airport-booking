<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terms & Conditions - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50">
    @include('layouts.public-nav')

    <div class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h1 class="text-4xl font-bold mb-6">Terms & Conditions</h1>
                <div class="prose max-w-none text-gray-700 space-y-4">
                    <h2 class="text-2xl font-bold mt-6 mb-4">1. Booking and Reservations</h2>
                    <p>All bookings are subject to availability. We reserve the right to decline any booking request. By making a reservation, you agree to provide accurate information and arrive at the designated pickup location on time.</p>

                    <h2 class="text-2xl font-bold mt-6 mb-4">2. Payment Terms</h2>
                    <p>Payment can be made via credit card, debit card, or PayPal. All prices are in USD and include applicable taxes. Payment must be completed at the time of booking for online reservations.</p>

                    <h2 class="text-2xl font-bold mt-6 mb-4">3. Cancellation Policy</h2>
                    <p>Cancellations made at least 24 hours before the scheduled pickup time are eligible for a full refund. Cancellations made less than 24 hours in advance may be subject to a cancellation fee.</p>

                    <h2 class="text-2xl font-bold mt-6 mb-4">4. Liability</h2>
                    <p>We maintain comprehensive insurance coverage. However, we are not responsible for delays caused by traffic, weather, or other circumstances beyond our control.</p>

                    <h2 class="text-2xl font-bold mt-6 mb-4">5. Passenger Conduct</h2>
                    <p>Passengers are expected to behave respectfully towards drivers and other passengers. We reserve the right to refuse service to anyone who behaves inappropriately.</p>

                    <p class="mt-8 text-sm text-gray-500">Last updated: {{ date('F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>
