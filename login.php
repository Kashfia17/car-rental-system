<?php
// login.php

// Start the session at the very beginning
session_start();

// Include database connection
include('db_connect.php'); 

$error_message = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize input
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; // Raw password from the form

    // 2. Query the database for the user's email and password hash
    $sql = "SELECT user_id, password_hash FROM users WHERE email = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email); // 's' means the parameter is a string
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password_hash'];

        // 3. Verify the password using PHP's built-in function
        if (password_verify($password, $hashed_password)) {
            
            // Password correct! Establish the user session.
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['logged_in'] = true;
            
            // Redirect to the user's dashboard
            header("Location: my_bookings.php");
            exit();
            
        } else {
            // Password verification failed
            $error_message = "Invalid email or password.";
        }
    } else {
        // User not found
        $error_message = "Invalid email or password.";
    }

    // Close prepared statement and database connection
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Garidekho</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <header class="main-header">
        <a href="index.php" class="logo">Garidekho</a>
        <nav class="main-nav">
            <a href="signup.php" class="cta-button">Sign Up</a>
        </nav>
    </header>

    <main class="centered-container">
        
        <div class="auth-card">
            <h2>Welcome Back!</h2>

            <?php
            // Display error message if set
            if (!empty($error_message)) {
                echo '<p class="error-message">' . htmlspecialchars($error_message) . '</p>';
            }
            ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="cta-button">Log In</button>
            </form>

            <p class="switch-link">
                Don't have an account? <a href="signup.php">Sign Up Here</a>
            </p>

            <hr style="margin: 20px 0;">
            
            <p class="admin-link">
                Are you an administrator? <a href="admin_login.php">Admin Sign In</a>
            </p>

        </div>

    </main>
    
</body>
</html>