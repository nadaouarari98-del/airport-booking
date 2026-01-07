<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span class="ml-2 text-xl font-bold text-gray-800">{{ config('app.name') }}</span>
                </a>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium">Home</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 font-medium">About</a>
                <a href="{{ route('reviews') }}" class="text-gray-700 hover:text-blue-600 font-medium">Reviews</a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 font-medium">Contact</a>
                @auth
                    <a href="{{ route('booking.my-bookings') }}" class="text-gray-700 hover:text-blue-600 font-medium">My Bookings</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-700 hover:text-blue-600 font-medium">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Register</a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button type="button" class="text-gray-700 hover:text-blue-600" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
        <div class="px-4 py-3 space-y-2">
            <a href="{{ route('home') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Home</a>
            <a href="{{ route('about') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2">About</a>
            <a href="{{ route('reviews') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Reviews</a>
            <a href="{{ route('contact') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Contact</a>
            @auth
                <a href="{{ route('booking.my-bookings') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2">My Bookings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left text-gray-700 hover:text-blue-600 font-medium py-2">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2">Login</a>
                <a href="{{ route('register') }}" class="block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-center mt-2">Register</a>
            @endauth
        </div>
    </div>
</nav>
