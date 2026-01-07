<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::where('is_active', true)->get();
        return view('booking.index', compact('vehicles'));
    }

    public function step1()
    {
        return view('booking.step1');
    }

    public function postStep1(Request $request)
    {
        $validated = $request->validate([
            'pickup_location' => 'required|string|max:255',
            'pickup_type' => 'required|in:airport,train_station,custom',
            'dropoff_location' => 'required|string|max:255',
            'dropoff_type' => 'required|in:airport,train_station,custom',
            'pickup_datetime' => 'required|date|after:now',
            'passengers' => 'required|integer|min:1|max:14',
            'luggage' => 'required|integer|min:0|max:20',
        ]);

        session(['booking_step1' => $validated]);
        return redirect()->route('booking.step2');
    }

    public function step2()
    {
        if (!session('booking_step1')) {
            return redirect()->route('booking.step1');
        }

        $step1 = session('booking_step1');
        $vehicles = Vehicle::where('is_active', true)
            ->where('max_passengers', '>=', $step1['passengers'])
            ->where('max_luggage', '>=', $step1['luggage'])
            ->get();

        return view('booking.step2', compact('vehicles'));
    }

    public function postStep2(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

        $distance_km = $this->calculateDistance(
            session('booking_step1.pickup_location'),
            session('booking_step1.dropoff_location')
        );

        $subtotal = $vehicle->base_price + ($vehicle->price_per_km * $distance_km);
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        session([
            'booking_step2' => [
                'vehicle_id' => $vehicle->id,
                'distance_km' => $distance_km,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total_amount' => $total,
            ]
        ]);

        return redirect()->route('booking.step3');
    }

    public function step3()
    {
        if (!session('booking_step1') || !session('booking_step2')) {
            return redirect()->route('booking.step1');
        }

        $vehicle = Vehicle::find(session('booking_step2.vehicle_id'));
        return view('booking.step3', compact('vehicle'));
    }

    public function postStep3(Request $request)
    {
        $validated = $request->validate([
            'passenger_name' => 'required|string|max:255',
            'passenger_email' => 'required|email|max:255',
            'passenger_phone' => 'required|string|max:20',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        session(['booking_step3' => $validated]);
        return redirect()->route('booking.step4');
    }

    public function step4()
    {
        if (!session('booking_step1') || !session('booking_step2') || !session('booking_step3')) {
            return redirect()->route('booking.step1');
        }

        $vehicle = Vehicle::find(session('booking_step2.vehicle_id'));
        $step1 = session('booking_step1');
        $step2 = session('booking_step2');
        $step3 = session('booking_step3');

        return view('booking.step4', compact('vehicle', 'step1', 'step2', 'step3'));
    }

    public function postStep4(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:stripe,paypal,test',
        ]);

        session(['booking_step4' => $validated]);

        if ($validated['payment_method'] === 'stripe') {
            return redirect()->route('payment.stripe');
        } elseif ($validated['payment_method'] === 'test') {
            return redirect()->route('payment.test');
        } else {
            return redirect()->route('payment.paypal');
        }
    }

    public function complete(Request $request)
    {
        $step1 = session('booking_step1');
        $step2 = session('booking_step2');
        $step3 = session('booking_step3');
        $step4 = session('booking_step4');

        if (!$step1 || !$step2 || !$step3 || !$step4) {
            return redirect()->route('booking.step1');
        }

        try {
            DB::beginTransaction();

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'vehicle_id' => $step2['vehicle_id'],
                'pickup_location' => $step1['pickup_location'],
                'pickup_type' => $step1['pickup_type'],
                'dropoff_location' => $step1['dropoff_location'],
                'dropoff_type' => $step1['dropoff_type'],
                'pickup_datetime' => $step1['pickup_datetime'],
                'passengers' => $step1['passengers'],
                'luggage' => $step1['luggage'],
                'passenger_name' => $step3['passenger_name'],
                'passenger_email' => $step3['passenger_email'],
                'passenger_phone' => $step3['passenger_phone'],
                'special_requests' => $step3['special_requests'] ?? null,
                'distance_km' => $step2['distance_km'],
                'subtotal' => $step2['subtotal'],
                'tax' => $step2['tax'],
                'total_amount' => $step2['total_amount'],
                'payment_method' => $step4['payment_method'],
                'status' => 'confirmed',
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'payment_method' => $step4['payment_method'],
                'transaction_id' => $request->input('transaction_id'),
                'payment_status' => 'completed',
                'amount' => $step2['total_amount'],
                'paid_at' => now(),
            ]);

            Mail::to($step3['passenger_email'])->send(new BookingConfirmation($booking));

            DB::commit();

            session()->forget(['booking_step1', 'booking_step2', 'booking_step3', 'booking_step4']);

            return view('booking.confirmation', compact('booking'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Booking failed. Please try again.');
        }
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['vehicle', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('booking.my-bookings', compact('bookings'));
    }

    private function calculateDistance($origin, $destination)
    {
        return rand(10, 50);
    }

    public function calculateFare(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'pickup_location' => 'required|string',
            'dropoff_location' => 'required|string',
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        $distance_km = $this->calculateDistance(
            $validated['pickup_location'],
            $validated['dropoff_location']
        );

        $subtotal = $vehicle->base_price + ($vehicle->price_per_km * $distance_km);
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        return response()->json([
            'distance_km' => $distance_km,
            'base_price' => $vehicle->base_price,
            'distance_charge' => $vehicle->price_per_km * $distance_km,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
        ]);
    }
}
