<?php
include("../includes/auth.php");
include("../includes/db.php");

// Count bookings
$result = $conn->query("SELECT COUNT(*) AS total FROM bookings");
$data = $result->fetch_assoc();
$totalBookings = $data['total'];
?>

<h1>Admin Dashboard</h1>
<p>Total Bookings: <?php echo $totalBookings; ?></p>

<a href="bookings.php">Manage Bookings</a>
<a href="../logout.php">Logout</a>