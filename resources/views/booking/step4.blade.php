<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-blue-600">Step 4 of 4</span>
                    <span class="text-sm text-gray-600">Payment Method</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: 100%"></div>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Payment Method Selection -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <h1 class="text-3xl font-bold mb-2">Choose Payment Method</h1>
                        <p class="text-gray-600 mb-8">Select how you'd like to pay</p>

                        <form method="POST" action="{{ route('booking.step4.post') }}">
                            @csrf

                            <div class="space-y-4">
                                <!-- Stripe Payment -->
                                <label class="cursor-pointer block">
                                    <input type="radio" name="payment_method" value="stripe" class="peer hidden" required checked>
                                    <div class="border-2 border-gray-200 rounded-xl p-6 transition hover:border-blue-400 hover:shadow-md peer-checked:border-blue-600 peer-checked:bg-blue-50">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="font-bold text-lg">Credit / Debit Card</h3>
                                                    <p class="text-sm text-gray-600">Secure payment via Stripe</p>
                                                </div>
                                            </div>
                                            <div class="flex space-x-2">
                                                <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa" class="h-8">
                                                <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard" class="h-8">
                                            </div>
                                        </div>
                                    </div>
                                </label>

                                <!-- Test Mode Payment -->
                                <label class="cursor-pointer block">
                                    <input type="radio" name="payment_method" value="test" class="peer hidden">
                                    <div class="border-2 border-gray-200 rounded-xl p-6 transition hover:border-green-400 hover:shadow-md peer-checked:border-green-600 peer-checked:bg-green-50">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="font-bold text-lg">Test Mode</h3>
                                                    <p class="text-sm text-gray-600">Simulate successful payment (for testing)</p>
                                                </div>
                                            </div>
                                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">DEMO</span>
                                        </div>
                                    </div>
                                </label>

                                <!-- PayPal Payment -->
                                <label class="cursor-pointer block">
                                    <input type="radio" name="payment_method" value="paypal" class="peer hidden">
                                    <div class="border-2 border-gray-200 rounded-xl p-6 transition hover:border-blue-400 hover:shadow-md peer-checked:border-blue-600 peer-checked:bg-blue-50">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="font-bold text-lg">PayPal</h3>
                                                    <p class="text-sm text-gray-600">Pay with your PayPal account</p>
                                                </div>
                                            </div>
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal" class="h-8">
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-between pt-8 mt-8 border-t">
                                <a href="{{ route('booking.step3') }}" class="text-gray-600 hover:text-gray-800 font-medium">
                                    ← Back to Passenger Details
                                </a>
                                <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 font-semibold shadow-lg transform transition hover:scale-105">
                                    Proceed to Payment →
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Booking Summary -->
                <div>
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                        <h3 class="text-xl font-bold mb-6">Booking Summary</h3>

                        <div class="space-y-4 mb-6">
                            <div>
                                <p class="text-sm text-gray-600">Vehicle</p>
                                <p class="font-semibold">{{ $vehicle->name }}</p>
                            </div>

                            <div class="border-t pt-4">
                                <p class="text-sm text-gray-600 mb-2">Route</p>
                                <div class="flex items-start mb-2">
                                    <div class="w-3 h-3 rounded-full bg-green-500 mt-1 mr-2"></div>
                                    <p class="text-sm">{{ $step1['pickup_location'] }}</p>
                                </div>
                                <div class="flex items-start">
                                    <div class="w-3 h-3 rounded-full bg-red-500 mt-1 mr-2"></div>
                                    <p class="text-sm">{{ $step1['dropoff_location'] }}</p>
                                </div>
                            </div>

                            <div class="border-t pt-4">
                                <p class="text-sm text-gray-600">Date & Time</p>
                                <p class="font-medium">{{ \Carbon\Carbon::parse($step1['pickup_datetime'])->format('M d, Y') }}</p>
                                <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($step1['pickup_datetime'])->format('g:i A') }}</p>
                            </div>

                            <div class="border-t pt-4">
                                <p class="text-sm text-gray-600">Passenger</p>
                                <p class="font-medium">{{ $step3['passenger_name'] }}</p>
                                <p class="text-sm text-gray-600">{{ $step3['passenger_email'] }}</p>
                            </div>
                        </div>

                        <div class="border-t pt-4 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium">${{ number_format($step2['subtotal'], 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Tax (10%)</span>
                                <span class="font-medium">${{ number_format($step2['tax'], 2) }}</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold pt-2 border-t">
                                <span>Total</span>
                                <span class="text-blue-600">${{ number_format($step2['total_amount'], 2) }}</span>
                            </div>
                        </div>

                        <div class="mt-6 bg-green-50 border border-green-200 rounded-lg p-3">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <p class="text-sm text-green-800">Secure payment processing with SSL encryption</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
