<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <!-- Success Icon -->
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>

                <h1 class="text-4xl font-bold mb-4 text-gray-800">Booking Confirmed!</h1>
                <p class="text-xl text-gray-600 mb-8">Your transfer has been successfully booked</p>

                <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6 mb-8">
                    <p class="text-sm text-gray-600 mb-2">Your Booking Reference</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $booking->booking_reference }}</p>
                </div>

                <div class="text-left max-w-2xl mx-auto space-y-6">
                    <!-- Trip Details -->
                    <div class="border-b pb-4">
                        <h3 class="font-semibold text-lg mb-3">Trip Details</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Pickup:</span>
                                <span class="font-medium">{{ $booking->pickup_location }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Dropoff:</span>
                                <span class="font-medium">{{ $booking->dropoff_location }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Date & Time:</span>
                                <span class="font-medium">{{ $booking->pickup_datetime->format('M d, Y - g:i A') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Vehicle:</span>
                                <span class="font-medium">{{ $booking->vehicle->name }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Passenger Details -->
                    <div class="border-b pb-4">
                        <h3 class="font-semibold text-lg mb-3">Passenger Information</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Name:</span>
                                <span class="font-medium">{{ $booking->passenger_name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Email:</span>
                                <span class="font-medium">{{ $booking->passenger_email }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Phone:</span>
                                <span class="font-medium">{{ $booking->passenger_phone }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Summary -->
                    <div>
                        <h3 class="font-semibold text-lg mb-3">Payment Summary</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal:</span>
                                <span class="font-medium">${{ number_format($booking->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax (10%):</span>
                                <span class="font-medium">${{ number_format($booking->tax, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold pt-2 border-t">
                                <span>Total Paid:</span>
                                <span class="text-blue-600">${{ number_format($booking->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Payment Method:</span>
                                <span class="font-medium capitalize">{{ $booking->payment_method }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800 mb-2">
                        <strong>✓ Confirmation email sent to {{ $booking->passenger_email }}</strong>
                    </p>
                    <p class="text-sm text-blue-700">
                        Please check your email for full booking details and receipt. Our driver will contact you 30 minutes before pickup.
                    </p>
                </div>

                <!-- Actions -->
                <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('booking.my-bookings') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-semibold inline-block">
                        View My Bookings
                    </a>
                    <a href="{{ route('home') }}" class="bg-gray-200 text-gray-800 px-8 py-3 rounded-lg hover:bg-gray-300 font-semibold inline-block">
                        Back to Home
                    </a>
                </div>
            </div>

            <!-- What's Next -->
            <div class="mt-8 grid md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">📧</span>
                    </div>
                    <h4 class="font-semibold mb-2">Check Your Email</h4>
                    <p class="text-sm text-gray-600">You'll receive a confirmation with all details</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">📱</span>
                    </div>
                    <h4 class="font-semibold mb-2">Driver Will Call</h4>
                    <p class="text-sm text-gray-600">You'll be contacted 30 min before pickup</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">🚗</span>
                    </div>
                    <h4 class="font-semibold mb-2">Enjoy Your Ride</h4>
                    <p class="text-sm text-gray-600">Relax and enjoy your comfortable transfer</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
