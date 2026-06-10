<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking - Resort</title>
<link rel="icon" type="image/x-icon" href="/images/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="app.css">
<link rel="stylesheet" href="Booking.css">
<link rel="stylesheet" href="queries.css">
</head>
<body>
<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
?>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container">
    <div class="logo">
        <a href="index.php">Micasa Resort</a>
    </div>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="About Us.php">About</a></li>
        <li><a href="Experience.php">Experience</a></li>
        <li><a href="booking.php" class="active">Booking</a></li>
    </ul>

    <div class="nav-cta">
        <?php if ($is_logged_in): ?>
            <span style="color: white; margin-right: 1rem;">Welcome, <?php echo htmlspecialchars($user_name); ?>!</span>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="booking.php" class="btn" href="auth-card">Book Now</a>
        <?php endif; ?>
    </div>
    </div>
</nav>

<!-- HERO -->
<section class="booking-hero">
    <div class="overlay">
    <h1>Book Your Stay</h1>
    <p>Reserve your experience in just a few steps</p>
    </div>
</section>

<!-- AUTH SECTION -->
<section class="auth">
    <div class="container auth-grid">
    
    <?php 
    // Display messages
    if (isset($_SESSION['login_error'])): ?>
        <div style="grid-column: 1/-1; color: red; text-align: center; font-size: 1.6rem; padding: 1rem; background: #ffe5e5; border-radius: 8px;">
            <?php echo htmlspecialchars($_SESSION['login_error']); unset($_SESSION['login_error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['login_success'])): ?>
        <div style="grid-column: 1/-1; color: green; text-align: center; font-size: 1.6rem; padding: 1rem; background: #e5ffe5; border-radius: 8px;">
            <?php echo htmlspecialchars($_SESSION['login_success']); unset($_SESSION['login_success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['register_error'])): ?>
        <div style="grid-column: 1/-1; color: red; text-align: center; font-size: 1.6rem; padding: 1rem; background: #ffe5e5; border-radius: 8px;">
            <?php echo htmlspecialchars($_SESSION['register_error']); unset($_SESSION['register_error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['register_success'])): ?>
        <div style="grid-column: 1/-1; color: green; text-align: center; font-size: 1.6rem; padding: 1rem; background: #e5ffe5; border-radius: 8px;">
            <?php echo htmlspecialchars($_SESSION['register_success']); unset($_SESSION['register_success']); ?>
        </div>
    <?php endif; ?>

    <?php if (!$is_logged_in): ?>
    <!-- LOGIN -->
    <div class="auth-card">
        <h2>Login</h2>
        <form action="login.php" method="POST">
        <input type="email" id="login_email" name="email" placeholder="Email" required>
        <input type="password" id="login_password" name="password" placeholder="Password" required>
        <button type="submit" class="btn">Login</button>
        </form>
    </div>

    <!-- REGISTER -->
    <div class="auth-card">
        <h2>Register</h2>
        <form action="validation.php" method="POST">
        <input type="text" id="fullname" name="fullname" placeholder="Full Name" required>
        <input type="email" id="email" name="email" placeholder="Email" required>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit" class="btn">Register</button>
        </form>
    </div>
    <?php else: ?>
    <div style="grid-column: 1/-1; text-align: center; padding: 2rem;">
        <h2>You are logged in!</h2>
        <p>Proceed to make your reservation below.</p>
    </div>
    <?php endif; ?>

    </div>
</section>

<!-- BOOKING FORM -->
<section class="booking-form-section">
    <div class="container booking-grid">

    <div class="booking-form">
        <h2>Make a Reservation</h2>
        <form id="bookingForm" action="Booking.php" method="POST">
        <label>Check-in Date</label>
        <input type="date" required>

        <label>Check-out Date</label>
        <input type="date" required>

        <label>Guests</label>
        <input type="number" min="1" required>

        <label>Room Type</label>
        <select>
            <option>Standard Room</option>
            <option>Deluxe Room</option>
            <option>Suite</option>
        </select>

        <label>Special Requests</label>
        <textarea placeholder="Any special requests..."></textarea>

        <button type="submit" class="btn">Confirm Booking</button>

        </form>
    </div>

    <!-- BOOKING SUMMARY -->
    <div class="booking-summary">
        <h2>Summary</h2>
        <p><strong>Room:</strong> Deluxe Room</p>
        <p><strong>Guests:</strong> 2</p>
        <p><strong>Nights:</strong> 3</p>
        <p><strong>Total:</strong> $450</p>
    </div>

    </div>
</section>
<script src="Booking.js"></script>
</body>
</html>