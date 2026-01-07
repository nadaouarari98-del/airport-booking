<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Bookings
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($bookings->count() == 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">No Bookings Yet</h3>
                    <p class="text-gray-500 mb-6">You haven't made any bookings. Start by booking your first transfer!</p>
                    <a href="{{ route('booking.step1') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                        Book a Transfer
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($bookings as $booking)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-4">
                                            <h3 class="text-xl font-bold mr-4">{{ $booking->booking_reference }}</h3>
                                            <span class="px-3 py-1 text-sm font-semibold rounded-full
                                                {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $booking->status == 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $booking->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </div>

                                        <div class="grid md:grid-cols-2 gap-4 text-sm">
                                            <div>
                                                <p class="text-gray-600 mb-1">Pickup</p>
                                                <p class="font-semibold">{{ $booking->pickup_location }}</p>
                                            </div>
                                            <div>
                                                <p class="text-gray-600 mb-1">Dropoff</p>
                                                <p class="font-semibold">{{ $booking->dropoff_location }}</p>
                                            </div>
                                            <div>
                                                <p class="text-gray-600 mb-1">Date & Time</p>
                                                <p class="font-semibold">{{ $booking->pickup_datetime->format('M d, Y - g:i A') }}</p>
                                            </div>
                                            <div>
                                                <p class="text-gray-600 mb-1">Vehicle</p>
                                                <p class="font-semibold">{{ $booking->vehicle->name }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 lg:mt-0 lg:ml-6 text-right">
                                        <div class="text-3xl font-bold text-blue-600 mb-2">
                                            ${{ number_format($booking->total_amount, 2) }}
                                        </div>
                                        <p class="text-sm text-gray-600 mb-4">{{ ucfirst($booking->payment_method) }}</p>
                                        @if($booking->status == 'confirmed' && $booking->pickup_datetime->isFuture())
                                            <div class="bg-green-50 text-green-700 px-4 py-2 rounded text-sm">
                                                ✓ Upcoming
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
