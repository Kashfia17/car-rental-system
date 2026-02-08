<?php
// vehicle_details.php

session_start();
include('db_connect.php'); 

// Check if a vehicle ID was passed in the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // If no valid ID, redirect back to the vehicle listing
    header("Location: vehicles.php");
    exit();
}

$vehicle_id = (int)$_GET['id'];
$vehicle = null;
$error_message = "";

// 1. Fetch the specific vehicle details using a prepared statement
// NOTE: I'm keeping $conn open because I'll need it later if I were to add more DB logic, but
// since the initial file closed it, I'll close it at the end of the PHP block.
$sql = "SELECT vehicle_id, name, make, model, year, type, description, price_per_day, image_url 
        FROM vehicles 
        WHERE vehicle_id = ?";

$stmt = $conn->prepare($sql);
// Check for prepare error
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("i", $vehicle_id); // 'i' means the parameter is an integer
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $vehicle = $result->fetch_assoc();
} else {
    $error_message = "Vehicle not found or no longer available.";
}

$stmt->close();
$conn->close(); // Close the connection after fetching data

// Helper function for navigation status
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $vehicle ? htmlspecialchars($vehicle['name']) : 'Vehicle Not Found'; ?> - Garidekho</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <header class="main-header">
        <a href="index.php" class="logo">Garidekho</a>
        <nav class="main-nav">
            <a href="index.php#about">About Us</a>
            <a href="index.php#contact">Contact</a>
            
            <a href="vehicles.php" class="cta-button">Browse Vehicles</a> 

            <?php if ($is_logged_in): ?>
                <a href="my_bookings.php">My Bookings</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
            <?php endif; ?>
            
            <a href="admin_login.php">Admin</a>
        </nav>
    </header>

    <main class="details-container">
        <?php if ($vehicle): ?>
            
            <div class="details-header">
                <h1><?php echo htmlspecialchars($vehicle['name']); ?></h1>
                <p>— <?php echo htmlspecialchars($vehicle['make']) . ' ' . htmlspecialchars($vehicle['model']); ?></p>
            </div>

            <div class="details-layout">
                
                <div class="details-image-section">
                    <img src="<?php echo htmlspecialchars($vehicle['image_url'] ?? 'images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($vehicle['name']); ?>">
                    
                    <div class="description-box" style="margin-top: 30px;">
                        <h3>Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($vehicle['description'] ?? 'No detailed description provided for this vehicle.')); ?></p>
                    </div>
                </div>
                
                <div class="details-booking-section">
                    
                    <div class="specifications">
                        <h3>Vehicle Specifications</h3>
                        <ul class="spec-list">
                            <li><strong>Type:</strong> <?php echo htmlspecialchars($vehicle['type']); ?></li>
                            <li><strong>Year:</strong> <?php echo htmlspecialchars($vehicle['year']); ?></li>
                            <li><strong>Model:</strong> <?php echo htmlspecialchars($vehicle['model']); ?></li>
                            <li><strong>Engine:</strong> [Engine Type]</li>
                            <li><strong>Seats:</strong> [5]</li>
                        </ul>
                    </div>

                    <div class="booking-form-box">
                        <h3>Book This Ride!</h3>
                        <p class="price-display">$<?php echo number_format($vehicle['price_per_day'], 2); ?> / Day</p>

                        <?php if ($is_logged_in): // Only show the form if the user is logged in ?>
                            <form action="process_booking.php" method="POST"> <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['vehicle_id']; ?>">
                                
                                <div class="form-group">
                                    <label for="pickup_date">Pick-up Date</label>
                                    <input type="date" id="pickup_date" name="pickup_date" required min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="dropoff_date">Drop-off Date</label>
                                    <input type="date" id="dropoff_date" name="dropoff_date" required min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="pickup_time">Pick-up Time</label>
                                    <input type="time" id="pickup_time" name="pickup_time" value="09:00" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="dropoff_time">Drop-off Time</label>
                                    <input type="time" id="dropoff_time" name="dropoff_time" value="17:00" required>
                                </div>
                                
                                <button type="submit" class="cta-button" style="width: 100%;">
                                    **Confirm & Book Now** </button>
                            </form>
                        <?php else: // Display a message if not logged in ?>
                            <div class="booking-login-prompt" style="padding: 20px; border: 1px solid #ddd; border-radius: 5px; text-align: center;">
                                <p>You must be logged in to book this vehicle.</p>
                                <a href="login.php" class="cta-button" style="width: 100%;">Log In to Book</a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

        <?php else: ?>
            <div style="text-align: center; padding: 100px;">
                <h1 style="color: red;">Error 404: Vehicle Not Found</h1>
                <p><?php echo htmlspecialchars($error_message); ?></p>
                <a href="vehicles.php" class="cta-button" style="margin-top: 20px;">Return to Vehicle Listing</a>
            </div>
        <?php endif; ?>
        
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Garidekho. All rights reserved.</p>
    </footer>

</body>
</html>