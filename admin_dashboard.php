<?php
// admin_dashboard.php

session_start();
include('db_connect.php'); 

// 0. ADMIN SECURITY CHECK: If not logged in as admin, redirect to admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// 1. Fetch Dashboard Statistics
// Query 1: Total Number of Users
$sql_users = "SELECT COUNT(user_id) AS total_users FROM users";
$total_users = $conn->query($sql_users)->fetch_assoc()['total_users'] ?? 0;

// Query 2: Total Number of Vehicles
$sql_vehicles = "SELECT COUNT(vehicle_id) AS total_vehicles FROM vehicles";
$total_vehicles = $conn->query($sql_vehicles)->fetch_assoc()['total_vehicles'] ?? 0;

// Query 3: Total Pending Bookings
$sql_pending = "SELECT COUNT(booking_id) AS total_pending FROM bookings WHERE status = 'Pending'";
$total_pending = $conn->query($sql_pending)->fetch_assoc()['total_pending'] ?? 0;

// Query 4: Total Confirmed Bookings
$sql_confirmed = "SELECT COUNT(booking_id) AS total_confirmed FROM bookings WHERE status = 'Confirmed'";
$total_confirmed = $conn->query($sql_confirmed)->fetch_assoc()['total_confirmed'] ?? 0;

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Garidekho Admin</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <div class="admin-wrapper">
        
        <div class="admin-sidebar">
            <h2>Garidekho Admin</h2>
            <nav>
                <a href="admin_dashboard.php" class="active">📊 Dashboard</a>
                <a href="manage_vehicles.php">🚗 Manage Vehicles</a>
                <a href="manage_bookings.php">📅 Manage Bookings</a>
                <a href="manage_users.php">👤 Manage Users</a>
                <a href="admin_logout.php" style="color: #dc3545; margin-top: 30px;">➡️ Logout</a>
            </nav>
        </div>

        <div class="admin-content">
            <h1>Dashboard Overview</h1>

            <div class="stat-grid">
                
                <div class="stat-card">
                    <div class="value" style="color: #28a745;"><?php echo $total_users; ?></div>
                    <div class="label">Total Registered Users</div>
                </div>

                <div class="stat-card">
                    <div class="value" style="color: #17a2b8;"><?php echo $total_vehicles; ?></div>
                    <div class="label">Total Vehicles in Inventory</div>
                </div>
                
                <div class="stat-card">
                    <div class="value" style="color: #ffc107;"><?php echo $total_pending; ?></div>
                    <div class="label">New/Pending Bookings</div>
                </div>
                
                <div class="stat-card">
                    <div class="value" style="color: #007bff;"><?php echo $total_confirmed; ?></div>
                    <div class="label">Confirmed Active Rentals</div>
                </div>

            </div>
            
            <h2 style="margin-top: 40px;">Quick Actions</h2>
            <p>Use the sidebar navigation to manage inventory, track bookings, and oversee user accounts.</p>

        </div>
        
    </div>
    
</body>
</html>