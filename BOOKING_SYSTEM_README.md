# Savory Bites Restaurant - Booking System Setup Guide

## Overview
This booking system allows customers to make reservations online and automatically sends confirmation emails to both the customer and the restaurant. It also prevents double-booking by greying out fully booked dates.

## Features
✅ **Email Notifications**: Automatic emails sent to customers and restaurant staff  
✅ **Date Blocking**: Fully booked dates are automatically disabled  
✅ **Booking Management**: All bookings stored in JSON format  
✅ **User-Friendly**: Toast notifications and loading states  
✅ **Responsive**: Works on all devices  

---

## Files Created

### 1. `booking-handler.php`
- Handles form submissions
- Sends confirmation emails
- Manages booking availability
- Stores bookings in `data/bookings.json`

### 2. `assets/js/booking.js`
- Frontend JavaScript for form handling
- Fetches fully booked dates
- Displays toast notifications
- Validates user input

### 3. `data/bookings.json` (auto-created)
- Stores all booking data
- Created automatically when first booking is made

---

## Setup Instructions

### Step 1: Configure Email Settings

Open `booking-handler.php` and update line 11:

```php
define('RESTAURANT_EMAIL', 'your-email@example.com'); // Change this to your actual email
```

### Step 2: Set Up PHP Mail

The system uses PHP's built-in `mail()` function. You have several options:

#### Option A: Use a Local PHP Server (Development)
```bash
# Install PHP if not already installed
# Then run:
php -S localhost:8000
```

**Note**: Local PHP servers may not send actual emails. For testing, check the PHP error log.

#### Option B: Use XAMPP/WAMP (Recommended for Local Testing)
1. Install [XAMPP](https://www.apachefriends.org/) or [WAMP](https://www.wampserver.com/)
2. Copy your project to the `htdocs` folder
3. Configure `php.ini` for email:

```ini
[mail function]
SMTP = smtp.gmail.com
smtp_port = 587
sendmail_from = your-email@gmail.com
sendmail_path = "\"C:\xampp\sendmail\sendmail.exe\" -t"
```

4. Configure `sendmail.ini`:
```ini
[sendmail]
smtp_server=smtp.gmail.com
smtp_port=587
auth_username=your-email@gmail.com
auth_password=your-app-password
force_sender=your-email@gmail.com
```

#### Option C: Use a Third-Party Email Service (Production)
For production, replace the `mail()` function with a service like:
- **SendGrid**
- **Mailgun**
- **Amazon SES**
- **PHPMailer** with SMTP

Example with PHPMailer:
```bash
composer require phpmailer/phpmailer
```

Then update `booking-handler.php` to use PHPMailer instead of `mail()`.

### Step 3: Set Maximum Bookings Per Day

In `booking-handler.php`, line 12:
```php
define('MAX_BOOKINGS_PER_DAY', 10); // Change this number as needed
```

### Step 4: Test the System

1. **Start your server**:
   ```bash
   # If using PHP built-in server:
   php -S localhost:8000
   
   # If using XAMPP, just start Apache
   ```

2. **Open the website**:
   ```
   http://localhost:8000/index.html
   ```

3. **Test a booking**:
   - Scroll to the "Contact" section
   - Fill out the reservation form
   - Submit and check for:
     - Success toast notification
     - Email in your inbox (if configured)
     - Booking saved in `data/bookings.json`

---

## How It Works

### Booking Flow
1. **User fills form** → Clicks "Send Event Inquiry"
2. **JavaScript validates** → Checks if date is available
3. **Sends to PHP** → `booking-handler.php` processes request
4. **PHP checks availability** → Ensures date isn't fully booked
5. **Saves booking** → Adds to `data/bookings.json`
6. **Sends emails** → Confirmation to customer, notification to restaurant
7. **Returns response** → JavaScript shows success/error toast

### Date Blocking
- JavaScript fetches fully booked dates every 5 minutes
- When user selects a date, it checks if it's in the blocked list
- Fully booked dates show a tooltip warning
- Form submission is prevented for blocked dates

---

## Customization

### Change Email Templates

Edit the HTML email templates in `booking-handler.php`:

**Customer Email** (line 71-117):
```php
function sendCustomerEmail($data) {
    // Modify the HTML here
}
```

**Restaurant Email** (line 123-169):
```php
function sendRestaurantEmail($data) {
    // Modify the HTML here
}
```

### Change Toast Messages

Edit `assets/js/booking.js`:
```javascript
// Success message (line 142)
showToast(data.message, 'success');

// Error messages (lines 145, 151)
showToast(data.message || 'An error occurred...', 'error');
```

### Modify Booking Limits

In `booking-handler.php`:
```php
// Maximum bookings per day
define('MAX_BOOKINGS_PER_DAY', 10);

// Or add time-based limits, capacity limits, etc.
```

---

## Troubleshooting

### Emails Not Sending
1. Check PHP error log: `tail -f /var/log/php_errors.log`
2. Verify SMTP settings in `php.ini`
3. Check spam folder
4. Use a third-party email service for production

### Dates Not Blocking
1. Open browser console (F12)
2. Check for JavaScript errors
3. Verify `booking-handler.php` is accessible
4. Check `data/bookings.json` exists and is writable

### Form Not Submitting
1. Check browser console for errors
2. Verify `assets/js/booking.js` is loaded
3. Ensure PHP server is running
4. Check network tab in browser dev tools

### Permission Errors
```bash
# Make data directory writable
chmod 755 data/
chmod 644 data/bookings.json
```

---

## Production Deployment

### Security Checklist
- [ ] Change `RESTAURANT_EMAIL` to your actual email
- [ ] Remove `error_reporting` and `ini_set` from `booking-handler.php`
- [ ] Add CSRF protection
- [ ] Implement rate limiting
- [ ] Use HTTPS
- [ ] Sanitize all inputs (already done with `htmlspecialchars`)
- [ ] Set up proper email service (SendGrid, etc.)
- [ ] Add backup for `bookings.json`
- [ ] Implement admin panel to manage bookings

### Recommended Enhancements
1. **Admin Dashboard**: Create a page to view/manage bookings
2. **Database**: Move from JSON to MySQL/PostgreSQL
3. **Calendar View**: Show availability calendar
4. **SMS Notifications**: Add Twilio integration
5. **Payment Integration**: Add deposit/payment option
6. **Booking Confirmation**: Add confirmation link in email

---

## File Structure
```
Savory Bites Restaurant/
├── index.html                 # Main website
├── booking-handler.php        # Backend API
├── assets/
│   └── js/
│       └── booking.js         # Frontend booking logic
└── data/
    └── bookings.json          # Booking database (auto-created)
```

---

## Support

For issues or questions:
- Check the troubleshooting section above
- Review browser console for JavaScript errors
- Check PHP error logs for backend issues
- Ensure all file permissions are correct

---

## License
This booking system is part of the Savory Bites Restaurant website.
© 2024 Savory Bites. All Rights Reserved.
