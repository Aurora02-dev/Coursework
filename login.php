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
    // Get form data with validation
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
    $password_input = isset($_POST['password']) ? $_POST['password'] : '';

    // Validate data
    if (empty($email) || empty($password_input)) {
        $_SESSION['login_error'] = "All fields are required!";
        header("Location: Booking.php");
        exit();
    }

    // Check if email exists in users table
    $sql = "SELECT id, fullname, password FROM users WHERE email = '$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password_input, $user['password'])) {
            // Password is correct, set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_email'] = $email;
            $_SESSION['login_success'] = "Login successful! Welcome " . $user['fullname'];
            
            // Redirect to booking page or home
            header("Location: Booking.php");
            exit();
        } else {
            // Incorrect password
            $_SESSION['login_error'] = "Incorrect password!";
            header("Location: Booking.php");
            exit();
        }
    } else {
        // Email not found
        $_SESSION['login_error'] = "Email not found. Please register first.";
        header("Location: Booking.php");
        exit();
    }
}

$conn->close();
?>
