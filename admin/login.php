<?php
session_start();
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['role'] == 'admin') {
            $_SESSION['admin'] = $user['id'];
            header("Location: admin/dashboard.php");
        } else {
            echo "Access denied!";
        }
    } else {
        echo "Invalid credentials!";
    }
}
?>