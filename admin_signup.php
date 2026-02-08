<?php
// admin_signup.php - For DEVELOPMENT/TESTING ONLY!

session_start();
// CORRECTED PATH to include file
include( 'db_connect.php'); 

$error_message = "";
$success_message = "";

// Only allow new admins if no one is currently logged in to prevent session conflicts
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize and validate input
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation checks
    if ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error_message = "Password must be at least 8 characters long.";
    } else {
        // 2. Hash the password securely
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // 3. Insert into the 'admins' table
        $sql = "INSERT INTO admins (username, email, password_hash) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $password_hash);
        
        if ($stmt->execute()) {
            
            // --- LOGIC ADDED FOR AUTO-LOGIN AND REDIRECT ---
            
            // Get the ID of the newly created admin
            $new_admin_id = $conn->insert_id; 

            // Set the session variables to immediately log in the new admin
            $_SESSION['admin_id'] = $new_admin_id;
            $_SESSION['admin_logged_in'] = true;

            // Redirect directly to the dashboard
            $stmt->close();
            $conn->close();
            header("Location: admin_dashboard.php");
            exit();
            
        } else {
            // Check for duplicate entry error (e.g., username or email already exists)
            if ($conn->errno == 1062) {
                $error_message = "Username or email already in use by another administrator.";
            } else {
                $error_message = "Error creating admin account. Please try again: " . $stmt->error;
            }
        }
        
        $stmt->close();
    }
    
    // Only close connection if not redirected above
    if (isset($conn)) {
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign Up (DEV ONLY)</title>
    <!-- CORRECTED PATH to CSS file -->
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <header class="main-header">
        <a href="index.php" class="logo">Garidekho</a>
        <nav class="main-nav">
            <a href="admin_login.php" class="cta-button" style="background-color: #dc3545;">Admin Login</a>
        </nav>
    </header>

    <main class="centered-container">
        
        <div class="auth-card" style="border: 2px solid #dc3545;">
            <h2 style="color: #dc3545;">⚠️ Admin Self-Registration (DEV ONLY)</h2>
            <p style="margin-bottom: 20px; font-weight: bold;">This page should be DELETED from the live server!</p>

            <?php
            if (!empty($error_message)) {
                echo '<p class="error-message">' . htmlspecialchars($error_message) . '</p>';
            }
            // Note: The success message will now almost never be shown because of the redirect.
            if (!empty($success_message)) {
                echo '<p class="success-message" style="color: green; padding: 10px; border: 1px solid green; border-radius: 5px;">' . htmlspecialchars($success_message) . '</p>';
            }
            ?>

            <form action="admin_signup.php" method="POST">
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password (Min 8 chars)</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="cta-button" style="background-color: #dc3545;">Create Admin</button>
            </form>

            <p class="switch-link">
                Already an Admin? <a href="admin_login.php">Log In Here</a>
            </p>

        </div>

    </main>
    
</body>
</html>
