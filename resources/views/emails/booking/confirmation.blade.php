<x-mail::message>
# Booking Confirmation

Thank you for your booking! Here are your trip details:

## Booking Information
**Booking Reference:** {{ $booking->booking_reference }}
**Status:** {{ ucfirst($booking->status) }}

## Trip Details
- **Pickup Location:** {{ $booking->pickup_location }}
- **Dropoff Location:** {{ $booking->dropoff_location }}
- **Date & Time:** {{ $booking->pickup_datetime->format('l, F j, Y \a\t g:i A') }}
- **Passengers:** {{ $booking->passengers }}
- **Luggage Items:** {{ $booking->luggage }}

## Vehicle
**{{ $booking->vehicle->name }}**
{{ $booking->vehicle->description }}

## Passenger Information
- **Name:** {{ $booking->passenger_name }}
- **Email:** {{ $booking->passenger_email }}
- **Phone:** {{ $booking->passenger_phone }}

@if($booking->special_requests)
**Special Requests:**
{{ $booking->special_requests }}
@endif

## Payment Summary
<x-mail::table>
| Description | Amount |
|:------------|-------:|
| Base Fare | ${{ number_format($booking->subtotal, 2) }} |
| Tax (10%) | ${{ number_format($booking->tax, 2) }} |
| **Total Paid** | **${{ number_format($booking->total_amount, 2) }}** |
</x-mail::table>

**Payment Method:** {{ ucfirst($booking->payment_method) }}

---

Please keep this email for your records. Our driver will meet you at the specified pickup location.

If you have any questions or need to modify your booking, please contact our support team.

<x-mail::button :url="url('/booking/my-bookings')">
View My Bookings
</x-mail::button>

Thank you for choosing our service!<br>
{{ config('app.name') }}
</x-mail::message>
