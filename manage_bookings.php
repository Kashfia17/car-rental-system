<?php
// manage_bookings.php

session_start();
include('db_connect.php'); 

// 0. ADMIN SECURITY CHECK
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// --- STATUS UPDATE LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    
    $booking_id = (int)$_POST['booking_id'];
    $new_status = $conn->real_escape_string($_POST['new_status']);
    
    // Ensure the status is one of the allowed ENUM values
    if (in_array($new_status, ['Pending', 'Confirmed', 'Cancelled', 'Returned'])) {
        
        $sql = "UPDATE bookings SET status = ? WHERE booking_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $new_status, $booking_id);

        if ($stmt->execute()) {
            $message = '<p class="status-success">Booking #' . $booking_id . ' status updated to ' . htmlspecialchars($new_status) . ' successfully!</p>';
        } else {
            $message = '<p class="error-message">Error updating booking status: ' . $stmt->error . '</p>';
        }
        $stmt->close();
    } else {
         $message = '<p class="error-message">Invalid status submitted.</p>';
    }
}


// --- READ (Fetch all bookings with user and vehicle details) ---
$sql_bookings = "SELECT 
                    b.booking_id, b.pickup_date, b.dropoff_date, b.total_price, b.status, b.booked_at,
                    v.name AS vehicle_name, v.make, v.model,
                    u.first_name, u.last_name, u.email
                 FROM 
                    bookings b
                 JOIN 
                    vehicles v ON b.vehicle_id = v.vehicle_id
                 JOIN 
                    users u ON b.user_id = u.user_id
                 ORDER BY 
                    b.booked_at DESC";

$bookings_result = $conn->query($sql_bookings);
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Garidekho Admin</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <div class="admin-wrapper">
        
        <div class="admin-sidebar">
            <h2>Garidekho Admin</h2>
            <nav>
                <a href="admin_dashboard.php">📊 Dashboard</a>
                <a href="manage_vehicles.php">🚗 Manage Vehicles</a>
                <a href="manage_bookings.php" class="active">📅 Manage Bookings</a>
                <a href="manage_users.php">👤 Manage Users</a>
                <a href="admin_logout.php" style="color: #dc3545; margin-top: 30px;">➡️ Logout</a>
            </nav>
        </div>

        <div class="admin-content">
            <h1>Manage Client Bookings</h1>
            
            <?php 
                if (!empty($message)) { 
                    echo '<div class="welcome-banner" style="margin-top: 10px;">' . $message . '</div>'; 
                } 
            ?>

            <h2 style="margin-top: 20px; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">All Reservations (<?php echo $bookings_result->num_rows ?? 0; ?>)</h2>
            
            <?php if ($bookings_result && $bookings_result->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Vehicle</th>
                        <th>Dates</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($booking = $bookings_result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($booking['booking_id']); ?></td>
                        <td>
                            **<?php echo htmlspecialchars($booking['first_name'] . ' ' . $booking['last_name']); ?>**
                            <br><small><?php echo htmlspecialchars($booking['email']); ?></small>
                        </td>
                        <td>
                            **<?php echo htmlspecialchars($booking['vehicle_name']); ?>**
                            <br><small><?php echo htmlspecialchars($booking['make'] . ' ' . $booking['model']); ?></small>
                        </td>
                        <td>
                            **Pick-up:** <?php echo date('M d, Y', strtotime($booking['pickup_date'])); ?>
                            <br>**Drop-off:** <?php echo date('M d, Y', strtotime($booking['dropoff_date'])); ?>
                        </td>
                        <td>$<?php echo number_format($booking['total_price'], 2); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo htmlspecialchars($booking['status']); ?>">
                                <?php echo htmlspecialchars($booking['status']); ?>
                            </span>
                        </td>
                        <td>
                            <form action="manage_bookings.php" method="POST" class="booking-actions">
                                <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($booking['booking_id']); ?>">
                                <input type="hidden" name="update_status" value="1">
                                
                                <select name="new_status">
                                    <?php 
                                        $statuses = ['Pending', 'Confirmed', 'Cancelled', 'Returned'];
                                        foreach ($statuses as $s) {
                                            $selected = ($s == $booking['status']) ? 'selected' : '';
                                            echo '<option value="' . $s . '" ' . $selected . '>' . $s . '</option>';
                                        }
                                    ?>
                                </select>
                                <button type="submit" class="cta-button btn-confirm">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p style="text-align: center; margin-top: 50px;">There are no client bookings in the database yet.</p>
            <?php endif; ?>

        </div>
        
    </div>
    
</body>
</html>