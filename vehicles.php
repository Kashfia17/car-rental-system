<?php
// vehicles.php

session_start();
include('db_connect.php'); 

$sql_where = "WHERE is_available = 1";
$search_title = "All Available Vehicles";

// Initialize date variables (default to null)
$pickup_date_param = null;
$dropoff_date_param = null;

// 1. Check for search criteria from index.php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['pickup_date'], $_GET['dropoff_date'])) {
    
    // Sanitize and store dates for use in the title AND the links
    $pickup_date_param = htmlspecialchars($_GET['pickup_date']);
    $dropoff_date_param = htmlspecialchars($_GET['dropoff_date']);
    
    // You should also perform the availability check here against the booking table.
    // ...
    
    $search_title = "Vehicles available from " . $pickup_date_param . " to " . $dropoff_date_param;
}


// 2. Base SQL Query (No change needed here for this task)
$sql = "SELECT 
            v.vehicle_id, v.name, v.price_per_day, v.image_url, v.type 
        FROM 
            vehicles v 
        " . $sql_where . " 
        ORDER BY 
            v.type, v.price_per_day";

$result = $conn->query($sql);
$conn->close();

// Helper function for navigation status
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Vehicles - Garidekho</title>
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

    <main class="vehicle-listing-container">
        
        <h1 style="text-align: center; margin-bottom: 40px; color: var(--text-color);"><?php echo $search_title; ?></h1>

        <div class="vehicle-grid">
            
            <?php
            if ($result && $result->num_rows > 0) {
                // Loop through each vehicle found in the database
                while($row = $result->fetch_assoc()) {
                    
                    // --- Construct the link URL ---
                    $details_url = "vehicle_details.php?id=" . $row["vehicle_id"];
                    
                    // Append pickup/dropoff dates ONLY if they were provided in the initial search
                    if ($pickup_date_param && $dropoff_date_param) {
                        $details_url .= "&pickup_date=" . urlencode($pickup_date_param);
                        $details_url .= "&dropoff_date=" . urlencode($dropoff_date_param);
                    }
                    // -----------------------------
                    
                    // Start of the Vehicle Card (HTML)
                    echo '<div class="vehicle-card">';
                    
                    // Vehicle Image
                    echo '<img src="' . htmlspecialchars($row["image_url"] ?? 'images/placeholder.jpg') . '" alt="' . htmlspecialchars($row["name"]) . '">';
                    
                    // Vehicle Details
                    echo '<div class="card-details">';
                    echo '<h3>' . htmlspecialchars($row["name"]) . ' (' . htmlspecialchars($row["type"]) . ')</h3>';
                    echo '<p class="price">৳' . number_format($row["price_per_day"], 2) . ' / Day</p>';
                    
                    // Link to the details page, now using the dynamically constructed URL
                    echo '<a href="' . $details_url . '" class="details-button">View Details & Book</a>';
                    
                    echo '</div>'; // close card-details
                    
                    echo '</div>'; // close vehicle-card
                }
            } else {
                // Message if no vehicles are found
                echo '<p style="text-align: center; grid-column: 1 / -1;">Sorry, no vehicles match your criteria or are available at the moment.</p>';
            }
            ?>
            
        </div>
        
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Garidekho. All rights reserved.</p>
    </footer>

</body>
</html>