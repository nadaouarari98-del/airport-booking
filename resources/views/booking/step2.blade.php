<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-blue-600">Step 2 of 4</span>
                    <span class="text-sm text-gray-600">Vehicle Selection</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: 50%"></div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8">
                <h1 class="text-3xl font-bold mb-2">Choose Your Vehicle</h1>
                <p class="text-gray-600 mb-8">Select the perfect vehicle for your journey</p>

                <form method="POST" action="{{ route('booking.step2.post') }}">
                    @csrf

                    @if($vehicles->count() == 0)
                        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg mb-6">
                            <p>No vehicles available for {{ session('booking_step1.passengers') }} passengers with {{ session('booking_step1.luggage') }} luggage items.</p>
                            <p class="mt-2">Please go back and adjust your requirements.</p>
                        </div>
                    @else
                        <div class="grid md:grid-cols-2 gap-6">
                            @foreach($vehicles as $vehicle)
                                <label class="cursor-pointer">
                                    <input type="radio" name="vehicle_id" value="{{ $vehicle->id }}" class="peer hidden" required>
                                    <div class="border-2 border-gray-200 rounded-xl p-6 transition hover:border-blue-400 hover:shadow-lg peer-checked:border-blue-600 peer-checked:bg-blue-50">
                                        <div class="flex items-start justify-between mb-4">
                                            <div>
                                                <h3 class="text-xl font-bold mb-1">{{ $vehicle->name }}</h3>
                                                <p class="text-sm text-gray-600">{{ $vehicle->description }}</p>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-2xl font-bold text-blue-600">${{ number_format($vehicle->base_price, 2) }}</div>
                                                <div class="text-xs text-gray-500">+ ${{ number_format($vehicle->price_per_km, 2) }}/km</div>
                                            </div>
                                        </div>

                                        <div class="bg-gradient-to-br from-blue-500 to-blue-700 h-32 rounded-lg flex items-center justify-center mb-4">
                                            <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                            </svg>
                                        </div>

                                        <div class="grid grid-cols-2 gap-4 text-sm">
                                            <div class="flex items-center text-gray-700">
                                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                </svg>
                                                Up to {{ $vehicle->max_passengers }} passengers
                                            </div>
                                            <div class="flex items-center text-gray-700">
                                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                </svg>
                                                Up to {{ $vehicle->max_luggage }} luggage
                                            </div>
                                        </div>

                                        <div class="mt-4 text-center">
                                            <span class="text-sm font-semibold text-blue-600 peer-checked:block hidden">✓ Selected</span>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-8 mt-8 border-t">
                        <a href="{{ route('booking.step1') }}" class="text-gray-600 hover:text-gray-800 font-medium">
                            ← Back to Trip Details
                        </a>
                        @if($vehicles->count() > 0)
                            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-semibold shadow-lg transform transition hover:scale-105">
                                Continue to Passenger Details →
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Trip Summary -->
            <div class="mt-6 bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold mb-4">Trip Summary</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Pickup:</span>
                        <span class="font-medium">{{ session('booking_step1.pickup_location') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Dropoff:</span>
                        <span class="font-medium">{{ session('booking_step1.dropoff_location') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Date & Time:</span>
                        <span class="font-medium">{{ \Carbon\Carbon::parse(session('booking_step1.pickup_datetime'))->format('M d, Y - g:i A') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Passengers:</span>
                        <span class="font-medium">{{ session('booking_step1.passengers') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Luggage:</span>
                        <span class="font-medium">{{ session('booking_step1.luggage') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
