# Savory Bites Restaurant - Docker Quick Start Guide

## 🚀 Running with Docker

### Step 1: Build and Start the Container

Open your terminal in the project directory and run:

```bash
docker-compose up -d --build
```

This will:
- Build the Docker image with PHP 8.2 and Apache
- Start the container in the background
- Map port 8080 on your machine to port 80 in the container

### Step 2: Access the Website

Open your browser and go to:
```
http://localhost:8080/index.html
```

### Step 3: Test the Booking System

1. Scroll to the **Contact** section
2. Fill out the reservation form:
   - Full Name: Test User
   - Email: your-email@example.com
   - Phone: +254 712 345 678
   - Event Type: Select any
   - Date: Pick a future date
   - Time: Pick a time
   - Guests: 5
   - Message: Test booking

3. Click **"Send Event Inquiry"**
4. You should see a green success toast notification!

### Step 4: Verify the Booking

Check if the booking was saved:

```bash
# View the bookings file
docker exec savory-bites-web cat /var/www/html/data/bookings.json
```

Or on Windows PowerShell:
```powershell
docker exec savory-bites-web cat /var/www/html/data/bookings.json
```

### Step 5: Check Container Logs

To see what's happening in the container:

```bash
docker-compose logs -f web
```

Press `Ctrl+C` to stop viewing logs.

---

## 🛠️ Useful Docker Commands

### Stop the Container
```bash
docker-compose down
```

### Restart the Container
```bash
docker-compose restart
```

### View Running Containers
```bash
docker ps
```

### Access Container Shell
```bash
docker exec -it savory-bites-web bash
```

### View Apache Error Logs
```bash
docker exec savory-bites-web tail -f /var/log/apache2/error.log
```

### View PHP Errors
```bash
docker exec savory-bites-web tail -f /var/log/apache2/error.log | grep PHP
```

### Rebuild After Changes
```bash
docker-compose down
docker-compose up -d --build
```

---

## 📧 Email Configuration

**Note**: Docker containers can't send emails directly by default. For testing:

### Option 1: Check Logs (Current Setup)
The booking will be saved, but emails won't actually send. Check the logs to see if there are any email errors:

```bash
docker-compose logs web
```

### Option 2: Use MailHog (Recommended for Testing)

Add this to your `docker-compose.yml`:

```yaml
  mailhog:
    image: mailhog/mailhog
    container_name: savory-bites-mailhog
    ports:
      - "8025:8025"  # Web UI
      - "1025:1025"  # SMTP
    networks:
      - savory-network
```

Then update `booking-handler.php` to use MailHog's SMTP (I can help with this).

### Option 3: Use Real Email Service (Production)
For production, integrate with:
- SendGrid
- Mailgun
- Amazon SES
- Gmail SMTP

---

## 🐛 Troubleshooting

### Container Won't Start
```bash
# Check what's wrong
docker-compose logs web

# Remove old containers
docker-compose down -v
docker-compose up -d --build
```

### Port 8080 Already in Use
Change the port in `docker-compose.yml`:
```yaml
ports:
  - "3000:80"  # Use port 3000 instead
```

Then access at `http://localhost:3000/index.html`

### Permission Errors
```bash
# Fix data directory permissions
docker exec savory-bites-web chown -R www-data:www-data /var/www/html/data
docker exec savory-bites-web chmod -R 755 /var/www/html/data
```

### Bookings Not Saving
```bash
# Check if data directory exists
docker exec savory-bites-web ls -la /var/www/html/data

# Create it if missing
docker exec savory-bites-web mkdir -p /var/www/html/data
docker exec savory-bites-web chown www-data:www-data /var/www/html/data
```

---

## 🎯 Testing Checklist

- [ ] Container is running (`docker ps`)
- [ ] Website loads at `http://localhost:8080/index.html`
- [ ] Menu tabs work (Breakfast, Meals, etc.)
- [ ] Toast notification appears when clicking "View Full Menu"
- [ ] Booking form accepts input
- [ ] Success toast appears after submitting booking
- [ ] Booking is saved in `data/bookings.json`
- [ ] Date picker blocks past dates
- [ ] Fully booked dates are disabled (after 10 bookings on same date)

---

## 📝 Next Steps After Testing

1. **Configure Email**: Set up MailHog or a real email service
2. **Customize Settings**: Update restaurant email in `booking-handler.php`
3. **Add More Features**: Admin panel, calendar view, etc.
4. **Deploy to Production**: Use a hosting service with PHP support

---

## 🆘 Need Help?

If you encounter issues:
1. Check the container logs: `docker-compose logs -f web`
2. Verify the container is running: `docker ps`
3. Check file permissions in the data directory
4. Ensure port 8080 is not blocked by firewall

Happy testing! 🎉
