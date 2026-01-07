# Airport Transfer Booking System - Project Structure

## Overview
A professional airport transfer booking website built with Laravel 12 + Blade + TailwindCSS.

## Database Schema

### Tables Created
1. **users** - User accounts (customers and admins)
   - Added `is_admin` boolean field for admin access

2. **vehicles** - Available vehicles for booking
   - name, description, max_passengers, max_luggage
   - base_price, price_per_km, image, is_active

3. **bookings** - Customer bookings
   - booking_reference (unique)
   - pickup/dropoff locations with coordinates
   - passenger details, datetime, vehicle selection
   - pricing (subtotal, tax, total_amount)
   - payment_method (stripe/paypal/cash)
   - status (pending/confirmed/completed/cancelled/refunded)
   - created_by_admin flag for admin bookings

4. **payments** - Payment transactions
   - Links to bookings
   - transaction_id, payment_status, amount
   - payment_details (JSON), paid_at timestamp

5. **reviews** - Customer reviews
   - Links to bookings and users
   - rating (1-5 stars), comment
   - status (pending/approved/rejected) for moderation

## Models Created
- Vehicle.php - with bookings relationship
- Booking.php - with user, vehicle, payment, reviews relationships
- Review.php - with booking, user relationships
- Payment.php - with booking relationship
- User.php - updated with bookings, reviews relationships

## Seeders Created
- AdminUserSeeder - Creates admin and test customer accounts
- VehicleSeeder - Seeds 5 vehicle types with realistic pricing

## Controllers (Created, Need Implementation)
- BookingController - Multi-step booking flow
- PaymentController - Stripe/PayPal integration
- ReviewController - Submit and display reviews
- Admin/AdminController - Dashboard overview
- Admin/BookingManagementController - Manage bookings, refunds
- Admin/ReviewManagementController - Moderate reviews

## Features To Implement

### Core Booking System
- Multi-step form (location → vehicle → details → payment)
- Real-time fare calculation based on distance
- Support for airports, train stations, custom addresses
- Email confirmations with booking details

### Payment Integration
- Stripe credit/debit card processing
- PayPal payment option
- Cash payment for admin bookings
- Secure checkout with CSRF protection
- Refund handling

### Review System
- Only completed bookings can be reviewed
- 5-star rating + written feedback
- Admin moderation panel
- Display on homepage and reviews page
- Average rating calculation

### Admin Dashboard
- View all bookings (filter by status)
- Create manual bookings for cash payments
- Process refunds
- Moderate reviews (approve/reject/delete)
- Revenue reports and statistics
- Manage vehicles and pricing

### Live Chat
- Tawk.to or Crisp integration
- Widget on all pages
- Setup instructions included

## Pages Needed
1. Homepage - Booking widget, reviews, service highlights
2. Booking Flow - Multi-step booking pages
3. About/Services - Company information
4. Reviews Page - All approved reviews
5. Contact Page - Contact form
6. Admin Dashboard - Full admin interface
7. Terms & Privacy - Policy templates

## Technology Stack
- **Backend**: Laravel 12
- **Frontend**: Blade Templates + TailwindCSS
- **Auth**: Laravel Breeze
- **Payments**: Stripe PHP SDK + PayPal
- **Database**: MySQL/PostgreSQL compatible
- **Email**: Laravel Mail with templates

## Security Features
- CSRF protection (Laravel built-in)
- Input validation on all forms
- SQL injection prevention (Eloquent ORM)
- XSS protection
- Secure password hashing (bcrypt)
- SSL required for production
- PCI compliance via Stripe

## Next Steps
1. Implement BookingController with multi-step flow
2. Create booking views (Blade templates)
3. Integrate Stripe and PayPal
4. Build email notification system
5. Create admin dashboard
6. Implement review system
7. Add live chat widget
8. Create all public pages
9. Write comprehensive documentation
10. Create deployment guide

## Test Credentials (After Seeding)
- **Admin**: admin@example.com / password
- **Customer**: customer@example.com / password
