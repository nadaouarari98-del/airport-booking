<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use App\Models\Vehicle;
use App\Models\Review;

Route::get('/', function () {
    $vehicles = Vehicle::where('is_active', true)->take(3)->get();
    $reviews = Review::where('status', 'approved')
        ->with(['booking', 'user'])
        ->latest()
        ->take(6)
        ->get();
    return view('welcome', compact('vehicles', 'reviews'));
})->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/terms', 'terms')->name('terms');
Route::view('/privacy', 'privacy')->name('privacy');

Route::get('/reviews', function () {
    $reviews = Review::where('status', 'approved')
        ->with(['booking', 'user'])
        ->latest()
        ->paginate(12);
    return view('reviews', compact('reviews'));
})->name('reviews');

Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/step1', [BookingController::class, 'step1'])->name('step1');
    Route::post('/step1', [BookingController::class, 'postStep1'])->name('step1.post');

    Route::get('/step2', [BookingController::class, 'step2'])->name('step2');
    Route::post('/step2', [BookingController::class, 'postStep2'])->name('step2.post');

    Route::get('/step3', [BookingController::class, 'step3'])->name('step3');
    Route::post('/step3', [BookingController::class, 'postStep3'])->name('step3.post');

    Route::get('/step4', [BookingController::class, 'step4'])->name('step4');
    Route::post('/step4', [BookingController::class, 'postStep4'])->name('step4.post');

    Route::post('/calculate-fare', [BookingController::class, 'calculateFare'])->name('calculate-fare');
});

Route::prefix('payment')->name('payment.')->group(function () {
    Route::get('/stripe', [PaymentController::class, 'stripe'])->name('stripe');
    Route::get('/stripe/success', [PaymentController::class, 'stripeSuccess'])->name('stripe.success');

    Route::get('/paypal', [PaymentController::class, 'paypal'])->name('paypal');
    Route::post('/paypal/success', [PaymentController::class, 'paypalSuccess'])->name('paypal.success');
    Route::get('/paypal/cancel', [PaymentController::class, 'paypalCancel'])->name('paypal.cancel');

    Route::get('/test', [PaymentController::class, 'test'])->name('test');
});

Route::middleware('auth')->group(function () {
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.my-bookings');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    return redirect()->route('booking.my-bookings');
})->middleware(['auth', 'verified'])->name('dashboard');

// Quick test booking route
Route::get('/test-booking', function() {
    return view('test-booking');
});

Route::post('/test-booking/create', function(Illuminate\Http\Request $request) {
    $vehicle = App\Models\Vehicle::first();

    $booking = App\Models\Booking::create([
        'user_id' => auth()->id() ?? 1,
        'vehicle_id' => $vehicle->id,
        'pickup_location' => 'Test Pickup Location',
        'pickup_type' => 'airport',
        'dropoff_location' => 'Test Dropoff Location',
        'dropoff_type' => 'custom',
        'pickup_datetime' => now()->addDay(),
        'passengers' => 2,
        'luggage' => 2,
        'passenger_name' => $request->name,
        'passenger_email' => $request->email,
        'passenger_phone' => $request->phone,
        'distance_km' => 10,
        'subtotal' => 50,
        'tax' => 5,
        'total_amount' => 55,
        'payment_method' => 'test',
        'status' => 'confirmed',
    ]);

    App\Models\Payment::create([
        'booking_id' => $booking->id,
        'payment_method' => 'test',
        'transaction_id' => 'TEST-' . uniqid(),
        'payment_status' => 'completed',
        'amount' => 55,
    ]);

    return redirect('/test-booking')->with('success', 'Booking created! Reference: ' . $booking->booking_reference);
})->name('test.booking.create');

require __DIR__.'/auth.php';
