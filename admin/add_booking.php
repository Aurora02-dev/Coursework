<?php
include("../includes/auth.php");
include("../includes/db.php");

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $room = $_POST['room'];

    $sql = "INSERT INTO bookings (name, email, room_type)
            VALUES ('$name', '$email', '$room')";

    $conn->query($sql);
    header("Location: bookings.php");
}
?>

<form method="POST">
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Room: <input type="text" name="room"><br>
    <button type="submit">Add</button>
</form>