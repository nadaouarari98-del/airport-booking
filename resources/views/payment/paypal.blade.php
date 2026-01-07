<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold mb-2">PayPal Payment</h2>
                    <p class="text-gray-600">You will be redirected to PayPal to complete your payment</p>
                </div>

                <div class="border-t border-gray-200 pt-6">
                    <h3 class="font-semibold text-lg mb-4">Booking Summary</h3>

                    @if(session('booking_data'))
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Pickup Location:</span>
                                <span class="font-medium">{{ session('booking_data.pickup_location') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Dropoff Location:</span>
                                <span class="font-medium">{{ session('booking_data.dropoff_location') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Date & Time:</span>
                                <span class="font-medium">{{ session('booking_data.pickup_date') }} {{ session('booking_data.pickup_time') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Vehicle:</span>
                                <span class="font-medium">{{ session('vehicle.name') }}</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4 mb-6">
                            <div class="flex justify-between text-lg font-bold">
                                <span>Total Amount:</span>
                                <span class="text-blue-600">${{ number_format(session('booking_data.total_amount'), 2) }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <div class="flex">
                            <svg class="w-5 h-5 text-yellow-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="text-sm text-yellow-800">
                                <p class="font-semibold mb-1">PayPal Integration Notice</p>
                                <p>PayPal payment is currently in development. Please use Credit/Debit Card (Stripe) for payments.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <a href="{{ route('booking.step4') }}" class="block w-full bg-gray-600 text-white text-center py-3 rounded-lg hover:bg-gray-700 font-semibold">
                            Back to Payment Options
                        </a>

                        <p class="text-center text-sm text-gray-500">
                            For immediate booking, please use Stripe payment option
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
