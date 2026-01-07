<!DOCTYPE html>
<html>
<head>
    <title>Quick Test Booking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-6">Quick Test Booking</h1>

        <p class="mb-4 text-gray-600">This is a simplified test page to verify the booking system works.</p>

        <form action="{{ route('test.booking.create') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-semibold mb-2">Your Name</label>
                <input type="text" name="name" value="Test User" required class="w-full border rounded px-4 py-2">
            </div>

            <div>
                <label class="block font-semibold mb-2">Email</label>
                <input type="email" name="email" value="test@example.com" required class="w-full border rounded px-4 py-2">
            </div>

            <div>
                <label class="block font-semibold mb-2">Phone</label>
                <input type="text" name="phone" value="+1234567890" required class="w-full border rounded px-4 py-2">
            </div>

            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-semibold">
                Create Test Booking
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-blue-600 hover:underline">← Back to Home</a>
        </div>
    </div>
</body>
</html>
