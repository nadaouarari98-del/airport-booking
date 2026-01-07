<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function stripe()
    {
        if (!session('booking_step1') || !session('booking_step2') || !session('booking_step3') || !session('booking_step4')) {
            return redirect()->route('booking.step1');
        }

        $step2 = session('booking_step2');

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $checkoutSession = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Airport Transfer Booking',
                            'description' => session('booking_step1.pickup_location') . ' → ' . session('booking_step1.dropoff_location'),
                        ],
                        'unit_amount' => $step2['total_amount'] * 100,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('payment.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('booking.step4'),
            ]);

            return redirect($checkoutSession->url);
        } catch (\Exception $e) {
            Log::error('Stripe payment error: ' . $e->getMessage());
            return redirect()->route('booking.step4')->with('error', 'Payment processing failed. Please try again.');
        }
    }

    public function stripeSuccess(Request $request)
    {
        $sessionId = $request->get('session_id');

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = Session::retrieve($sessionId);

            $request->merge(['transaction_id' => $session->payment_intent]);

            return app(BookingController::class)->complete($request);
        } catch (\Exception $e) {
            Log::error('Stripe success handling error: ' . $e->getMessage());
            return redirect()->route('booking.step1')->with('error', 'Booking completion failed.');
        }
    }

    public function paypal()
    {
        if (!session('booking_step1') || !session('booking_step2') || !session('booking_step3') || !session('booking_step4')) {
            return redirect()->route('booking.step1');
        }

        $step2 = session('booking_step2');
        $step3 = session('booking_step3');

        return view('payment.paypal', compact('step2', 'step3'));
    }

    public function paypalSuccess(Request $request)
    {
        $orderId = $request->get('orderID');

        $request->merge(['transaction_id' => $orderId]);

        return app(BookingController::class)->complete($request);
    }

    public function paypalCancel()
    {
        return redirect()->route('booking.step4')->with('error', 'Payment cancelled.');
    }

    public function test(Request $request)
    {
        if (!session('booking_step1') || !session('booking_step2') || !session('booking_step3') || !session('booking_step4')) {
            return redirect()->route('booking.step1');
        }

        $request->merge(['transaction_id' => 'TEST-' . uniqid()]);

        return app(BookingController::class)->complete($request);
    }
}
