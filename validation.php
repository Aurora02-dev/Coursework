<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "booking_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data with isset checks
    $fullname = isset($_POST['fullname']) ? $conn->real_escape_string($_POST['fullname']) : '';
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Validate data
    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['register_error'] = "All fields are required!";
        header("Location: Booking.php");
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = "Invalid email format!";
        header("Location: Booking.php");
        exit();
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        $_SESSION['register_error'] = "Passwords do not match!";
        header("Location: Booking.php");
        exit();
    }

    // Check if password is strong enough (at least 6 characters)
    if (strlen($password) < 6) {
        $_SESSION['register_error'] = "Password must be at least 6 characters long!";
        header("Location: Booking.php");
        exit();
    }

    // Check if email already exists
    $check_sql = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
    $check_result = $conn->query($check_sql);

    if ($check_result && $check_result->num_rows > 0) {
        $_SESSION['register_error'] = "Email already registered!";
        header("Location: Booking.php");
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into users table
    $sql = "INSERT INTO users (fullname, email, password)
            VALUES ('$fullname', '$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['register_success'] = "Registration successful! You can now login.";
        header("Location: Booking.php");
        exit();
    } else {
        $_SESSION['register_error'] = "Error: " . $conn->error;
        header("Location: Booking.php");
        exit();
    }
}

$conn->close();
?>
