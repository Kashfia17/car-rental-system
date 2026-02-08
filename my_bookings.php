<?php
// my_bookings.php

session_start();
include('db_connect.php'); 

// 0. SECURITY CHECK: Ensure user is logged in!
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $_SESSION['message'] = "Please log in to view your bookings.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = "";

// 1. Fetch user name for a personalized welcome
$sql_user = "SELECT first_name FROM users WHERE user_id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
if ($result_user->num_rows == 1) {
    $user_name = $result_user->fetch_assoc()['first_name'];
}
$stmt_user->close();


// 2. Fetch all bookings for the logged-in user
$sql_bookings = "SELECT 
                    b.booking_id, b.pickup_date, b.dropoff_date, b.total_price, b.status,
                    v.name AS vehicle_name, v.type
                 FROM 
                    bookings b
                 JOIN 
                    vehicles v ON b.vehicle_id = v.vehicle_id
                 WHERE 
                    b.user_id = ?
                 ORDER BY 
                    b.booked_at DESC";

$stmt_bookings = $conn->prepare($sql_bookings);
$stmt_bookings->bind_param("i", $user_id);
$stmt_bookings->execute();
$bookings_result = $stmt_bookings->get_result();
$stmt_bookings->close();
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Garidekho</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <header class="main-header">
        <a href="index.php" class="logo">Garidekho</a>
        <nav class="main-nav">
            <a href="vehicles.php" class="cta-button">Browse Vehicles</a> 
            <a href="my_bookings.php">My Bookings</a>
            <a href="logout.php">Logout</a>
            <a href="admin_login.php">Admin</a>
        </nav>
    </header>

    <main class="dashboard-container">
        
        <h1 style="text-align: center; margin-bottom: 20px;">Your Rental Dashboard</h1>
        
        <div class="welcome-banner">
            Welcome back, **<?php echo htmlspecialchars($user_name); ?>**! Here is a list of your current and past rental reservations with Garidekho.
        </div>
        
        <h2>Booking History</h2>
        
        <?php if ($bookings_result->num_rows > 0): ?>
            <table class="bookings-table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Vehicle</th>
                        <th>Type</th>
                        <th>Pick-up Date</th>
                        <th>Drop-off Date</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($booking = $bookings_result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($booking['booking_id']); ?></td>
                        <td><?php echo htmlspecialchars($booking['vehicle_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['type']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($booking['pickup_date'])); ?></td>
                        <td><?php echo date('M d, Y', strtotime($booking['dropoff_date'])); ?></td>
                        <td>$<?php echo number_format($booking['total_price'], 2); ?></td>
                        <td><span class="status-badge status-<?php echo htmlspecialchars($booking['status']); ?>">
                            <?php echo htmlspecialchars($booking['status']); ?>
                        </span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; margin-top: 50px; font-size: 1.2em;">You have no active or past bookings. Ready to find your ride?</p>
            <p style="text-align: center;"><a href="vehicles.php" class="cta-button" style="margin-top: 15px;">Browse Vehicles Now</a></p>
        <?php endif; ?>
        
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Garidekho. All rights reserved.</p>
    </footer>

</body>
</html>