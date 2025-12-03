<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers for CORS and JSON response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type');

// Configuration
define('RESTAURANT_EMAIL', 'reservations@savorybites.co.ke'); // Change this to your email
define('MAX_BOOKINGS_PER_DAY', 10); // Maximum number of bookings per day
define('BOOKINGS_FILE', __DIR__ . '/data/bookings.json');

// Ensure data directory exists
if (!file_exists(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0755, true);
}

// Initialize bookings file if it doesn't exist
if (!file_exists(BOOKINGS_FILE)) {
    file_put_contents(BOOKINGS_FILE, json_encode([]));
}

/**
 * Get all bookings from the JSON file
 */
function getBookings() {
    $content = file_get_contents(BOOKINGS_FILE);
    return json_decode($content, true) ?: [];
}

/**
 * Save bookings to the JSON file
 */
function saveBookings($bookings) {
    return file_put_contents(BOOKINGS_FILE, json_encode($bookings, JSON_PRETTY_PRINT));
}

/**
 * Check if a date is fully booked
 */
function isDateFullyBooked($date) {
    $bookings = getBookings();
    $count = 0;
    
    foreach ($bookings as $booking) {
        if ($booking['date'] === $date) {
            $count++;
        }
    }
    
    return $count >= MAX_BOOKINGS_PER_DAY;
}

/**
 * Get all fully booked dates
 */
function getFullyBookedDates() {
    $bookings = getBookings();
    $dateCounts = [];
    
    foreach ($bookings as $booking) {
        $date = $booking['date'];
        if (!isset($dateCounts[$date])) {
            $dateCounts[$date] = 0;
        }
        $dateCounts[$date]++;
    }
    
    $fullyBooked = [];
    foreach ($dateCounts as $date => $count) {
        if ($count >= MAX_BOOKINGS_PER_DAY) {
            $fullyBooked[] = $date;
        }
    }
    
    return $fullyBooked;
}

/**
 * Send confirmation email to customer
 */
function sendCustomerEmail($data) {
    $to = $data['email'];
    $subject = 'Reservation Confirmation - Savory Bites Restaurant';
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #047857; color: white; padding: 20px; text-align: center; }
            .content { background-color: #f9f9f9; padding: 20px; }
            .details { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #d9b44a; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Savory Bites Restaurant</h1>
                <p>Reservation Confirmation</p>
            </div>
            <div class='content'>
                <p>Dear {$data['name']},</p>
                <p>Thank you for choosing Savory Bites! We have received your reservation request.</p>
                
                <div class='details'>
                    <h3>Reservation Details:</h3>
                    <p><strong>Date:</strong> {$data['date']}</p>
                    <p><strong>Time:</strong> {$data['time']}</p>
                    <p><strong>Number of Guests:</strong> {$data['guests']}</p>
                    <p><strong>Event Type:</strong> {$data['event_type']}</p>
                    <p><strong>Phone:</strong> {$data['phone']}</p>
                    " . (!empty($data['message']) ? "<p><strong>Special Requests:</strong> {$data['message']}</p>" : "") . "
                </div>
                
                <p>Our event coordinator will contact you within 24 hours to confirm your reservation and discuss any special arrangements.</p>
                
                <p>If you have any questions, please don't hesitate to contact us at:</p>
                <p>📞 +254 712 345 678<br>
                📧 events@savorybites.co.ke</p>
                
                <p>We look forward to serving you!</p>
                <p>Best regards,<br>The Savory Bites Team</p>
            </div>
            <div class='footer'>
                <p>Savory Bites Restaurant | Nairobi, Kenya</p>
                <p>This is an automated confirmation email. Please do not reply directly to this message.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Savory Bites <noreply@savorybites.co.ke>" . "\r\n";
    
    return mail($to, $subject, $message, $headers);
}

/**
 * Send notification email to restaurant
 */
function sendRestaurantEmail($data) {
    $to = RESTAURANT_EMAIL;
    $subject = 'New Reservation Request - ' . $data['name'];
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #1f2937; color: white; padding: 20px; }
            .content { background-color: #f9f9f9; padding: 20px; }
            .details { background-color: white; padding: 15px; margin: 15px 0; }
            .highlight { background-color: #d9b44a; color: #1f2937; padding: 10px; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>🍽️ New Reservation Request</h2>
            </div>
            <div class='content'>
                <div class='highlight'>
                    Action Required: Please contact the customer within 24 hours
                </div>
                
                <div class='details'>
                    <h3>Customer Information:</h3>
                    <p><strong>Name:</strong> {$data['name']}</p>
                    <p><strong>Email:</strong> {$data['email']}</p>
                    <p><strong>Phone:</strong> {$data['phone']}</p>
                </div>
                
                <div class='details'>
                    <h3>Reservation Details:</h3>
                    <p><strong>Date:</strong> {$data['date']}</p>
                    <p><strong>Time:</strong> {$data['time']}</p>
                    <p><strong>Number of Guests:</strong> {$data['guests']}</p>
                    <p><strong>Event Type:</strong> {$data['event_type']}</p>
                    " . (!empty($data['message']) ? "<p><strong>Special Requests:</strong><br>{$data['message']}</p>" : "") . "
                </div>
                
                <p><strong>Submitted at:</strong> " . date('Y-m-d H:i:s') . "</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Savory Bites Website <noreply@savorybites.co.ke>" . "\r\n";
    $headers .= "Reply-To: {$data['email']}" . "\r\n";
    
    return mail($to, $subject, $message, $headers);
}

// Handle GET request for fully booked dates
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        'success' => true,
        'fullyBookedDates' => getFullyBookedDates()
    ]);
    exit;
}

// Handle POST request for new booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST data
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    // Validate required fields
    $required = ['name', 'email', 'phone', 'event_type', 'date', 'time', 'guests'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode([
                'success' => false,
                'message' => "Missing required field: $field"
            ]);
            exit;
        }
    }
    
    // Validate email
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email address'
        ]);
        exit;
    }
    
    // Check if date is fully booked
    if (isDateFullyBooked($data['date'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Sorry, this date is fully booked. Please select another date.'
        ]);
        exit;
    }
    
    // Add booking to database
    $bookings = getBookings();
    $booking = [
        'id' => uniqid('booking_'),
        'name' => htmlspecialchars($data['name']),
        'email' => htmlspecialchars($data['email']),
        'phone' => htmlspecialchars($data['phone']),
        'event_type' => htmlspecialchars($data['event_type']),
        'date' => htmlspecialchars($data['date']),
        'time' => htmlspecialchars($data['time']),
        'guests' => intval($data['guests']),
        'message' => htmlspecialchars($data['message'] ?? ''),
        'status' => 'pending',
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $bookings[] = $booking;
    saveBookings($bookings);
    
    // Send emails
    $customerEmailSent = sendCustomerEmail($booking);
    $restaurantEmailSent = sendRestaurantEmail($booking);
    
    // Return response
    echo json_encode([
        'success' => true,
        'message' => 'Reservation request submitted successfully! Check your email for confirmation.',
        'booking_id' => $booking['id'],
        'emails_sent' => [
            'customer' => $customerEmailSent,
            'restaurant' => $restaurantEmailSent
        ]
    ]);
    exit;
}

// Method not allowed
http_response_code(405);
echo json_encode([
    'success' => false,
    'message' => 'Method not allowed'
]);
