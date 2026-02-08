<?php
// process_booking.php - Handles booking submission and inserts data into the 'bookings' table.

session_start();
include('db_connect.php'); 

// 1. Security Check: Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login if user session is not found
    header("Location: login.php?message=You must log in to complete a booking.");
    exit();
}

// 2. Data Validation and Collection
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: vehicles.php");
    exit();
}

// Data from form and session
$user_id = $_SESSION['user_id'];
$vehicle_id = $_POST['vehicle_id'] ?? null;
$pickup_date = $_POST['pickup_date'] ?? null;
$dropoff_date = $_POST['dropoff_date'] ?? null;
$pickup_location = $_POST['pickup_location'] ?? 'Office Pickup'; // Added based on your bookings table
$dropoff_location = $_POST['dropoff_location'] ?? 'Office Dropoff'; // Added based on your bookings table
// Note: name, email, phone are usually fetched from the 'users' table, not the booking form, but we'll include placeholders.
$name = $_SESSION['name'] ?? 'N/A';
$email = $_SESSION['email'] ?? 'N/A'; // Assuming email is stored in session after login
$phone = $_SESSION['phone'] ?? 'N/A'; // Assuming phone is stored in session after login


// 3. LOGIC STEP: Calculate Total Price
if (empty($vehicle_id) || empty($pickup_date) || empty($dropoff_date)) {
    header("Location: vehicle_details.php?id=" . $vehicle_id . "&error=missing_data");
    exit();
}

// a. Calculate number of days (+1 to include the drop-off day for daily rentals)
$date1 = new DateTime($pickup_date);
$date2 = new DateTime($dropoff_date);
$interval = $date1->diff($date2);
$days = $interval->days + 1; 

// b. Fetch price per day using the correct column name: 'price' from your vehicles table
$price_sql = "SELECT price FROM vehicles WHERE id = ?"; // Corrected 'price' and 'id'
$price_stmt = $conn->prepare($price_sql);
$price_stmt->bind_param("i", $vehicle_id);
$price_stmt->execute();
$price_result = $price_stmt->get_result();
$vehicle_data = $price_result->fetch_assoc();
$price_stmt->close();

$price_per_day = $vehicle_data['price'] ?? 0;
$total_price = $days * $price_per_day;


// 4. SAVE TO DATABASE (Using correct column names from bookings table)

$insert_sql = "INSERT INTO bookings (
    user_id, vehicle_id, name, email, phone, 
    pickup_date, dropoff_date, total_price, 
    pickup_location, dropoff_location, status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')"; // 'status' is set to 'Pending'

$insert_stmt = $conn->prepare($insert_sql);

// Parameter Types: i=int, i=int, s=string, s=string, s=string, s=string(date), s=string(date), d=double, s=string, s=string
$insert_stmt->bind_param("iississsdss", 
    $user_id, 
    $vehicle_id, 
    $name,
    $email,
    $phone,
    $pickup_date, 
    $dropoff_date, 
    $total_price,
    $pickup_location,
    $dropoff_location
); 

if ($insert_stmt->execute()) {
    // Success: Capture the ID and redirect to the success page
    $new_booking_id = $conn->insert_id; 
    $insert_stmt->close();
    $conn->close();
    header("Location: booking_success.php?booking_id=" . $new_booking_id);
    exit();
} else {
    // Failure: Display the error for debugging
    $error_message = "Booking failed: " . $insert_stmt->error;
    $insert_stmt->close();
    $conn->close();
    
    // In production, redirect with a generic error:
    // header("Location: vehicle_details.php?id=" . $vehicle_id . "&error=db_fail");
    
    // For now, display the error to you for immediate troubleshooting:
    die("Database INSERT Error: " . $error_message); 
}
?>