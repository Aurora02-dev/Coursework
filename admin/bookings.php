<?php
include("../includes/auth.php");
include("../includes/db.php");

$result = $conn->query("SELECT * FROM bookings");
?>

<h2>Bookings</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Room</th>
    <th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['room_type']; ?></td>
    <td>
        <a href="edit_booking.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete_booking.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<a href="add_booking.php">Add Booking</a>