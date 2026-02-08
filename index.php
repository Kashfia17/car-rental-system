<?php
// index.php

session_start();

// Helper function to check if a user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// Optional: PHP logic for processing a simple Contact Form submission (Email functionality requires mail server setup, so we'll simulate success)
$contact_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contact_submit'])) {
    // In a real application, you would send an email here.
    // For now, we simulate success
    $contact_message = '<p style="color: green; text-align: center;">Thank you for your message! We will get back to you soon.</p>';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garidekho - Find Your Perfect Ride</title>
    <link rel="stylesheet" href="style.css"> 
    </head>
<body>
    
    <header class="main-header">
        <a href="index.php" class="logo">Garidekho</a>
        <nav class="main-nav">
            <a href="#about">About Us</a>
            <a href="#contact">Contact</a>
            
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

    <section id="hero" class="hero-section">
        <h1>Book Your Next Adventure with Garidekho</h1>
        
        <form action="vehicles.php" method="GET" class="search-form">
            <input type="date" name="pickup_date" required>
            <input type="time" name="pickup_time" value="09:00" required>
            <input type="date" name="dropoff_date" required>
            <input type="time" name="dropoff_time" value="17:00" required>
            <button type="submit" class="cta-button">Search Vehicles</button>
        </form>
        <p style="margin-top: 15px; z-index: 3;">Select your dates above to see real-time availability!</p>
    </section>

    <section id="about" class="content-section">
        <h2>About Garidekho</h2>
        <p style="text-align: justify; margin-bottom: 20px;">Garidekho is committed to providing the best car and bike rental experience across the region. We offer a wide selection of well-maintained vehicles, from economical bikes for short commutes to luxury cars for special occasions. Our mission is to make renting simple, fast, and affordable, ensuring you can focus on enjoying your journey.</p>
        <p style="text-align: justify;">Founded in [Year], we pride ourselves on exceptional customer service and transparent pricing. Trust Garidekho for reliable, quality transportation every time.</p>
    </section>

    <section id="contact" class="content-section" style="background-color: white;">
        <h2>Contact Us</h2>
        <div class="contact-form-layout">
            <?php echo $contact_message; ?>

            <form action="index.php#contact" method="POST">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                
                <button type="submit" name="contact_submit" class="cta-button" style="width: 100%;">Send Message</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Garidekho. All rights reserved.</p>
    </footer>

</body>
</html>