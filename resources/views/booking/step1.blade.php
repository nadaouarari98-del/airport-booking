<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-blue-600">Step 1 of 4</span>
                    <span class="text-sm text-gray-600">Trip Details</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: 25%"></div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8">
                <h1 class="text-3xl font-bold mb-2">Trip Details</h1>
                <p class="text-gray-600 mb-8">Enter your pickup and dropoff information</p>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('booking.step1.post') }}" class="space-y-6">
                    @csrf

                    <!-- Pickup Information -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <circle cx="10" cy="10" r="8"/>
                            </svg>
                            Pickup Information
                        </h3>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pickup Type</label>
                                <select name="pickup_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">Select type...</option>
                                    <option value="airport" {{ old('pickup_type') == 'airport' ? 'selected' : '' }}>✈️ Airport</option>
                                    <option value="train_station" {{ old('pickup_type') == 'train_station' ? 'selected' : '' }}>🚆 Train Station</option>
                                    <option value="custom" {{ old('pickup_type') == 'custom' ? 'selected' : '' }}>📍 Custom Address</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pickup Location</label>
                                <input type="text" name="pickup_location" value="{{ old('pickup_location') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Enter pickup location" required>
                            </div>
                        </div>
                    </div>

                    <!-- Dropoff Information -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9v-2h2v2zm0-4H9V5h2v4z"/>
                            </svg>
                            Dropoff Information
                        </h3>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dropoff Type</label>
                                <select name="dropoff_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">Select type...</option>
                                    <option value="airport" {{ old('dropoff_type') == 'airport' ? 'selected' : '' }}>✈️ Airport</option>
                                    <option value="train_station" {{ old('dropoff_type') == 'train_station' ? 'selected' : '' }}>🚆 Train Station</option>
                                    <option value="custom" {{ old('dropoff_type') == 'custom' ? 'selected' : '' }}>📍 Custom Address</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dropoff Location</label>
                                <input type="text" name="dropoff_location" value="{{ old('dropoff_location') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Enter dropoff location" required>
                            </div>
                        </div>
                    </div>

                    <!-- Date & Time -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Pickup Date & Time
                        </h3>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">When do you need pickup?</label>
                            <input type="datetime-local" name="pickup_datetime" value="{{ old('pickup_datetime') }}"
                                   min="{{ now()->format('Y-m-d\TH:i') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                    </div>

                    <!-- Passengers & Luggage -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Passengers & Luggage
                        </h3>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Number of Passengers</label>
                                <input type="number" name="passengers" value="{{ old('passengers', 1) }}" min="1" max="14"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                <p class="text-sm text-gray-500 mt-1">Maximum 14 passengers</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Number of Luggage Items</label>
                                <input type="number" name="luggage" value="{{ old('luggage', 0) }}" min="0" max="20"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                <p class="text-sm text-gray-500 mt-1">Standard suitcases</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-6 border-t">
                        <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-800 font-medium">
                            ← Back to Home
                        </a>
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-semibold shadow-lg transform transition hover:scale-105">
                            Continue to Vehicle Selection →
                        </button>
                    </div>
                </form>
            </div>

            <!-- Info Box -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <div class="text-sm text-blue-800">
                        <p class="font-semibold mb-1">Booking Tips:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Book at least 24 hours in advance for guaranteed availability</li>
                            <li>Add extra time for flight delays or traffic</li>
                            <li>Contact us for group bookings (14+ passengers)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
