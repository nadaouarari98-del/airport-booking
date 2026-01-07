# Airport Transfer Booking System - Complete Testing Guide

## 🚀 Quick Setup and Testing (5 Minutes)

### Step 1: Initial Setup
```bash
cd airport-transfer-booking

# Copy environment file
cp .env.example .env

# Install dependencies (if not done)
composer install
npm install
npm run build
```

### Step 2: Configure Database
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_DATABASE=airport_transfer
DB_USERNAME=root
DB_PASSWORD=your_password

# Use 'log' for email testing
MAIL_MAILER=log
```

Create database:
```bash
mysql -u root -p
CREATE DATABASE airport_transfer;
EXIT;
```

### Step 3: Run Migrations and Seeders
```bash
php artisan migrate
php artisan db:seed
```

### Step 4: Start Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🧪 Complete Testing Checklist

### Test 1: Homepage ✓
- [ ] Navigate to http://localhost:8000
- [ ] Verify navigation menu works
- [ ] See 3 featured vehicles
- [ ] Click "Book Now" buttons
- [ ] Test all footer links

### Test 2: User Registration ✓
- [ ] Click "Register" in navigation
- [ ] Fill in: Name, Email, Password
- [ ] Submit registration form
- [ ] Verify redirect to dashboard/my-bookings

### Test 3: User Login ✓
**Test Accounts (created by seeder):**
- Admin: `admin@example.com` / `password`
- Customer: `customer@example.com` / `password`

- [ ] Click "Login"
- [ ] Enter credentials
- [ ] Verify successful login
- [ ] Check "My Bookings" link appears

### Test 4: Complete Booking Flow ✓

#### Step 1: Trip Details
- [ ] Click "Book Your Transfer Now"
- [ ] Fill in:
  - Pickup Type: Airport
  - Pickup Location: "JFK International Airport"
  - Dropoff Type: Custom
  - Dropoff Location: "123 Main St, Manhattan"
  - Pickup Date/Time: Tomorrow at 2:00 PM
  - Passengers: 2
  - Luggage: 2
- [ ] Click "Continue to Vehicle Selection"

#### Step 2: Vehicle Selection
- [ ] See filtered vehicles (2+ passengers, 2+ luggage)
- [ ] Verify vehicle cards show:
  - Name and description
  - Passenger and luggage capacity
  - Base price
  - Visual icon
- [ ] Select "Standard Sedan"
- [ ] Check trip summary on right
- [ ] Click "Continue to Passenger Details"

#### Step 3: Passenger Details
- [ ] Verify form auto-fills if logged in
- [ ] Enter/verify:
  - Full Name: "John Doe"
  - Email: "john@example.com"
  - Phone: "+1 555 123 4567"
  - Special Requests: "Need child seat"
- [ ] Click "Continue to Payment"

#### Step 4: Payment Method
- [ ] See booking summary on right side
- [ ] Verify all details are correct
- [ ] See total amount calculated
- [ ] Select "Credit/Debit Card" (Stripe)
- [ ] Click "Proceed to Payment"

### Test 5: Stripe Payment (Test Mode) ✓

**IMPORTANT:** For testing, configure Stripe test keys in `.env`:
```env
STRIPE_KEY=pk_test_51...
STRIPE_SECRET=sk_test_51...
```

Get test keys from: https://dashboard.stripe.com/test/apikeys

#### Payment Testing:
- [ ] Redirected to Stripe Checkout
- [ ] Use test card: `4242 4242 4242 4242`
  - Expiry: Any future date (e.g., 12/25)
  - CVC: Any 3 digits (e.g., 123)
  - ZIP: Any 5 digits (e.g., 12345)
- [ ] Click "Pay"
- [ ] Redirected to confirmation page

### Test 6: Booking Confirmation ✓
- [ ] See green checkmark and "Booking Confirmed!"
- [ ] Booking reference displayed (format: BK-XXXXXXXXXX)
- [ ] All trip details shown
- [ ] Passenger information correct
- [ ] Payment summary correct
- [ ] See "What's Next" section
- [ ] Click "View My Bookings"

### Test 7: My Bookings Page ✓
- [ ] See list of all bookings
- [ ] Each booking shows:
  - Booking reference
  - Status badge (Confirmed/Pending/Completed)
  - Pickup and dropoff locations
  - Date and time
  - Vehicle type
  - Total amount paid
  - Payment method
- [ ] Future bookings marked as "Upcoming"

### Test 8: Email Confirmation ✓
Since `MAIL_MAILER=log`, emails go to storage/logs:

```bash
# View the email
tail -100 storage/logs/laravel.log
```

Verify email contains:
- [ ] Booking reference
- [ ] Trip details
- [ ] Passenger information
- [ ] Payment summary
- [ ] Professional formatting

### Test 9: Public Pages ✓
- [ ] **About Page**: http://localhost:8000/about
  - Mission statement
  - Why choose us section
  - Book now button

- [ ] **Reviews Page**: http://localhost:8000/reviews
  - Displays approved reviews (if any)
  - Star ratings
  - Customer names and dates

- [ ] **Contact Page**: http://localhost:8000/contact
  - Contact information
  - Contact form
  - Quick booking link

- [ ] **Terms**: http://localhost:8000/terms
  - All sections present
  - Readable formatting

- [ ] **Privacy**: http://localhost:8000/privacy
  - All sections present
  - Readable formatting

### Test 10: Responsive Design ✓
Test on different screen sizes:
- [ ] Desktop (1920x1080)
- [ ] Tablet (768px width)
- [ ] Mobile (375px width)

Verify:
- [ ] Navigation adapts
- [ ] Booking forms are usable
- [ ] Cards stack properly
- [ ] Text is readable
- [ ] Buttons are clickable

### Test 11: Navigation Flow ✓
- [ ] All navigation links work
- [ ] Breadcrumb/back buttons function
- [ ] Login/Logout works
- [ ] Registration redirects properly

### Test 12: Database Verification ✓
```bash
mysql -u root -p airport_transfer

# Check vehicles
SELECT * FROM vehicles;

# Check bookings
SELECT booking_reference, status, total_amount FROM bookings;

# Check payments
SELECT * FROM payments;

# Check users
SELECT name, email, is_admin FROM users;
```

Verify:
- [ ] 5 vehicles in database
- [ ] 2 users (admin and customer)
- [ ] New booking created
- [ ] Payment recorded

---

## 🔧 Common Issues and Solutions

### Issue: "Target class [BookingController] does not exist"
**Solution:** Run `composer dump-autoload`

### Issue: Stripe redirect fails
**Solution:**
1. Check Stripe keys in `.env`
2. Ensure `config/services.php` has Stripe configuration
3. Run `php artisan config:clear`

### Issue: Email not working
**Solution:** Check `storage/logs/laravel.log` when using `MAIL_MAILER=log`

### Issue: 419 Page Expired
**Solution:** Clear browser cookies and cache

### Issue: Vite assets not loading
**Solution:** Run `npm run build` again

### Issue: Database connection error
**Solution:**
1. Verify database exists
2. Check credentials in `.env`
3. Run `php artisan config:clear`

---

## 📊 Test Data Reference

### Seeded Vehicles
1. **Standard Sedan** - $45.00 base + $1.50/km
2. **Executive Sedan** - $75.00 base + $2.50/km
3. **SUV** - $90.00 base + $3.00/km
4. **Luxury Van** - $120.00 base + $3.50/km
5. **Minibus** - $180.00 base + $4.50/km

### Test Users
- **Admin**: admin@example.com / password
- **Customer**: customer@example.com / password

### Stripe Test Cards
- **Success**: 4242 4242 4242 4242
- **Decline**: 4000 0000 0000 0002
- **Insufficient Funds**: 4000 0000 0000 9995

---

## ✅ Success Criteria

Your installation is successful if:
- ✓ Homepage loads with vehicles and features
- ✓ User can register and login
- ✓ Complete booking flow works (all 4 steps)
- ✓ Stripe payment processes (test mode)
- ✓ Booking appears in "My Bookings"
- ✓ Email confirmation sent to logs
- ✓ All public pages accessible
- ✓ Database contains booking and payment records

---

## 🎯 Next Steps After Testing

1. **Configure Production Stripe Keys**
   - Get live keys from Stripe
   - Update `.env` with live credentials

2. **Setup Email Service**
   - Configure SMTP or use Mailgun/SendGrid
   - Test email delivery

3. **Add Real Images**
   - Replace SVG icons with actual vehicle photos
   - Optimize images for web

4. **Deploy to Production**
   - Follow DEPLOYMENT_GUIDE.md
   - Setup SSL certificate
   - Configure cron jobs

5. **Optional Enhancements**
   - Add Google Maps for real distance calculation
   - Implement review submission system
   - Build admin dashboard
   - Add live chat widget

---

## 📸 Expected Screenshots

### Homepage
- Hero section with gradient background
- 3 feature cards (24/7, Drivers, Pricing)
- 3 vehicle cards
- Reviews section (if reviews exist)
- CTA button
- Footer

### Booking Flow
- **Step 1**: Form with location and passenger inputs
- **Step 2**: Vehicle cards with radio selection
- **Step 3**: Passenger details form
- **Step 4**: Payment method selection + booking summary

### Confirmation
- Green checkmark
- Booking reference
- All details listed
- "What's Next" cards

### My Bookings
- List of booking cards
- Status badges
- Booking details

---

## 🆘 Getting Help

If you encounter issues:
1. Check `storage/logs/laravel.log`
2. Run `php artisan route:list` to see all routes
3. Verify database with `php artisan tinker` then `\App\Models\Vehicle::count()`
4. Clear all caches: `php artisan optimize:clear`

---

## 📞 Support Commands

```bash
# Clear all caches
php artisan optimize:clear

# View all routes
php artisan route:list

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo();

# Re-seed database
php artisan migrate:fresh --seed

# View logs in real-time
tail -f storage/logs/laravel.log
```

---

**Happy Testing! 🎉**

The system is fully functional and ready for testing. Follow this guide step-by-step to verify all features work correctly.
