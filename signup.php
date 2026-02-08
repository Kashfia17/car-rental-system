<?php
// signup.php

session_start();
// NOTE: Make sure db_connect.php establishes $conn (mysqli object)
include('db_connect.php'); 

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize and validate input
    // NOTE: Using real_escape_string is redundant when using prepared statements, 
    // but harmless. The real sanitization is done by bind_param.
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $email = $conn->real_escape_string($_POST['email']);
    // Filter the phone number to be safe to store, even if optional
    $phone = isset($_POST['phone']) ? $conn->real_escape_string(preg_replace('/[^0-9+]/', '', $_POST['phone'])) : '';
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation checks
    if ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error_message = "Password must be at least 8 characters long.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Added basic email format validation for robustness
        $error_message = "Invalid email format.";
    } else {
        // 2. Hash the password securely
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // 3. Prepare and Execute SQL statement using prepared statements
        $sql = "INSERT INTO users (first_name, last_name, email, phone, password_hash) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        // 's' for string
        $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone, $password_hash);
        
        if ($stmt->execute()) {
            // Success: Set success message in session and REDIRECT
            $_SESSION['signup_success'] = "Account created successfully! You can now log in.";
            
            // **CRITICAL CHANGE: REDIRECT TO index.php**
            if (!headers_sent()) {
                header("Location: index.php");
                exit();
            } else {
                // Fallback if headers were already sent (e.g. whitespace before <?php)
                $success_message = "Account created successfully! You can now log in.";
                // In a real application, you would ensure headers aren't sent before this point.
            }
            
        } else {
            // Check for duplicate entry error (e.g., email already exists)
            if ($conn->errno == 1062) {
                $error_message = "This email address is already registered.";
            } else {
                error_log("Database error during signup: " . $conn->error); // Log the error
                $error_message = "Error creating account. Please try again.";
            }
        }
        
        $stmt->close();
    }
    
    // NOTE: Closing connection ONLY if POST request was processed and redirect didn't happen
    $conn->close();
}

// Check for success message from session after redirect (if using this pattern)
// In the current setup, the success message is stored in session and index.php should display it.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Garidekho</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <header class="main-header">
        <a href="index.php" class="logo">Garidekho</a>
        <nav class="main-nav">
            <a href="login.php" class="cta-button">Login</a>
        </nav>
    </header>

    <main class="centered-container">
        
        <div class="auth-card">
            <h2>Create Your Account</h2>

            <?php
            // Display error or success messages if redirect failed or on initial failure
            if (!empty($error_message)) {
                echo '<p class="error-message">' . htmlspecialchars($error_message) . '</p>';
            }
            // The success_message will usually only be seen if headers were already sent.
            if (!empty($success_message)) {
                echo '<p class="success-message" style="color: green; padding: 10px; border: 1px solid green; border-radius: 5px;">' . htmlspecialchars($success_message) . '</p>';
            }
            ?>

            <form action="signup.php" method="POST">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone (Optional)</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password (Min 8 chars)</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="cta-button">Sign Up</button>
            </form>

            <p class="switch-link">
                Already have an account? <a href="login.php">Log In Here</a>
            </p>

        </div>

    </main>
    
</body>
</html>