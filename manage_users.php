<?php
// manage_users.php

session_start();
include('db_connect.php'); 

// 0. ADMIN SECURITY CHECK
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$action = $_GET['action'] ?? 'view';

// --- DELETE USER LOGIC ---
if ($action == 'delete' && isset($_GET['id'])) {
    $user_id = (int)$_GET['id'];

    // SQL to delete the user. Due to FOREIGN KEY CASCADE on 'bookings', 
    // all their bookings will be automatically deleted as well.
    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        $message = '<p class="status-success">User ID #' . $user_id . ' and all associated bookings were successfully deleted.</p>';
    } else {
        $message = '<p class="error-message">Error deleting user: ' . $stmt->error . '</p>';
    }
    $stmt->close();
    // Redirect to clear the GET parameters and display the clean list
    header("Location: manage_users.php"); 
    exit();
}


// --- READ (Fetch all users) ---
$sql_users = "SELECT user_id, first_name, last_name, email, phone, registration_date FROM users ORDER BY registration_date DESC";
$users_result = $conn->query($sql_users);
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Garidekho Admin</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <div class="admin-wrapper">
        
        <div class="admin-sidebar">
            <h2>Garidekho Admin</h2>
            <nav>
                <a href="admin_dashboard.php">📊 Dashboard</a>
                <a href="manage_vehicles.php">🚗 Manage Vehicles</a>
                <a href="manage_bookings.php">📅 Manage Bookings</a>
                <a href="manage_users.php" class="active">👤 Manage Users</a>
                <a href="admin_logout.php" style="color: #dc3545; margin-top: 30px;">➡️ Logout</a>
            </nav>
        </div>

        <div class="admin-content">
            <h1>Manage Client Accounts</h1>
            
            <?php 
                if (!empty($message)) { 
                    echo '<div class="welcome-banner" style="margin-top: 10px;">' . $message . '</div>'; 
                } 
            ?>

            <p class="welcome-banner">
                Total registered users: **<?php echo $users_result->num_rows ?? 0; ?>**. Deleting a user will also delete all their associated bookings.
            </p>

            <h2 style="margin-top: 20px; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">Registered Clients</h2>
            
            <?php if ($users_result && $users_result->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name / Contact</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users_result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($user['user_id']); ?></td>
                        <td class="user-info">
                            <strong><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></strong>
                            <small>Email: <?php echo htmlspecialchars($user['email']); ?></small>
                            <small>Phone: <?php echo htmlspecialchars($user['phone'] ?: 'N/A'); ?></small>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($user['registration_date'])); ?></td>
                        <td class="action-buttons">
                            <a href="manage_bookings.php?filter_user=<?php echo $user['user_id']; ?>" class="btn-view-bookings">View Bookings</a> 
                            
                            <a href="manage_users.php?action=delete&id=<?php echo $user['user_id']; ?>" class="btn-delete" onclick="return confirm('WARNING: Are you sure you want to PERMANENTLY delete this user and ALL their bookings?');">Delete Account</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p style="text-align: center; margin-top: 50px;">No client accounts have been registered yet.</p>
            <?php endif; ?>

        </div>
        
    </div>
    
</body>
</html>