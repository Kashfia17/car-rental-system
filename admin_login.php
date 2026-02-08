<?php
// admin_login.php

session_start();
// CORRECTED PATH to include file
include('db_connect.php'); 

$error_message = "";

// Check if an admin is already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize input
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password']; 

    // 2. Query the 'admins' table
    $sql = "SELECT admin_id, password_hash FROM admins WHERE username = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password_hash'];

        // 3. Verify the password
        if (password_verify($password, $hashed_password)) {
            
            // Password correct! Establish the admin session.
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['admin_logged_in'] = true;
            
            // Redirect to the Admin Dashboard
            header("Location: admin_dashboard.php");
            exit();
            
        } else {
            // Password verification failed
            $error_message = "Invalid username or password.";
        }
    } else {
        // User not found
        $error_message = "Invalid username or password.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Garidekho</title>
    <!-- CORRECTED PATH to CSS file -->
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <!-- Simple Header for Auth Pages -->
    <header class="main-header">
        <a href="index.php" class="logo">Garidekho</a>
        <nav class="main-nav">
            <a href="login.php">User Login</a>
        </nav>
    </header>

    <main class="centered-container">
        
        <div class="auth-card">
            <h2>🔒 Administrator Sign In</h2>

            <?php
            // Display error message if set
            if (!empty($error_message)) {
                echo '<p class="error-message">' . htmlspecialchars($error_message) . '</p>';
            }
            ?>

            <!-- Login Form -->
            <form action="admin_login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="cta-button" style="background-color: #dc3545;">Log In</button>
            </form>

            <p class="switch-link">
                <a href="login.php">Return to User Login</a>
            </p>

            <hr style="margin: 20px 0;">

            <!-- ADDED LINK FOR ADMIN SIGNUP (DEVELOPMENT ONLY) -->
            <p class="admin-link" style="color: #dc3545; font-weight: bold;">
                🛠️ Setup: <a href="admin_signup.php" style="color: #dc3545; text-decoration: underline;">Register New Admin</a>
            </p>


        </div>

    </main>
    
</body>
</html>
