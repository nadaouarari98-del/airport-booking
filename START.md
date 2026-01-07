# 🚀 Quick Start - Airport Transfer Booking System

## Start Testing in 3 Steps!

### Step 1: Create Database
```bash
mysql -u root -p
CREATE DATABASE airport_transfer;
EXIT;
```

### Step 2: Setup Application
```bash
# Copy environment file (if not done)
cp .env.example .env

# Edit .env and set:
# DB_DATABASE=airport_transfer
# DB_USERNAME=root
# DB_PASSWORD=your_password
# MAIL_MAILER=log

# Run migrations and seed data
php artisan migrate
php artisan db:seed
```

### Step 3: Start Server
```bash
php artisan serve
```

**Visit: http://localhost:8000**

---

## 🧪 Quick Test

1. **View Homepage** - See vehicles and features
2. **Click "Book Now"** - Start booking
3. **Login** with test account:
   - Email: `customer@example.com`
   - Password: `password`
4. **Complete Booking** with test card: `4242 4242 4242 4242`
5. **Check My Bookings** - See your reservation

---

## 📧 View Email Confirmations
```bash
tail -100 storage/logs/laravel.log
```

---

## ✅ You're All Set!

For detailed testing, see **TESTING_GUIDE.md**

For setup help, see **QUICK_START_GUIDE.md**
