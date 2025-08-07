<?php
$conn = new mysqli("localhost", "root", "", "n!j!k0n");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="dashboard">
<h1>Admin Dashboard</h1>

<!-- Users Table -->
<h2>Users</h2>
<table>
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th></tr>
  <?php
  $users = $conn->query("SELECT * FROM users");
  while ($row = $users->fetch_assoc()) {
      echo "<tr><td>{$row['user_id']}</td><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['phone']}</td></tr>";
  }
  ?>
</table>

<!-- Bookings Table -->
<h2>Bookings</h2>
<table>
  <tr><th>ID</th><th>User ID</th><th>Concert ID</th><th>Tickets</th><th>Date</th></tr>
  <?php
  $bookings = $conn->query("SELECT * FROM bookings");
  while ($row = $bookings->fetch_assoc()) {
      echo "<tr><td>{$row['booking_id']}</td><td>{$row['user_id']}</td><td>{$row['concert_id']}</td><td>{$row['num_tickets']}</td><td>{$row['booking_date']}</td></tr>";
  }
  ?>
</table>

<!-- Payments Table -->
<h2>Payments</h2>
<table>
  <tr><th>ID</th><th>Booking ID</th><th>Name</th><th>Phone</th><th>Address</th><th>Card</th><th>Expiry</th><th>CVV</th></tr>
  <?php
  $payments = $conn->query("SELECT * FROM payments");
  while ($row = $payments->fetch_assoc()) {
      echo "<tr><td>{$row['payment_id']}</td><td>{$row['booking_id']}</td><td>{$row['name']}</td><td>{$row['phone']}</td><td>{$row['address']}</td><td>{$row['card_number']}</td><td>{$row['expiry_month']}/{$row['expiry_year']}</td><td>{$row['cvv']}</td></tr>";
  }
  ?>
</table>

<!-- Concerts Table -->
<h2>Concerts</h2>
<table>
  <tr><th>ID</th><th>Title</th><th>Artist</th><th>Date</th><th>Location</th><th>Price</th><th>Seats</th></tr>
  <?php
  $concerts = $conn->query("SELECT * FROM concerts");
  while ($row = $concerts->fetch_assoc()) {
      echo "<tr><td>{$row['concert_id']}</td><td>{$row['title']}</td><td>{$row['artist']}</td><td>{$row['date']}</td><td>{$row['location']}</td><td>{$row['price']}</td><td>{$row['available_seats']}</td></tr>";
  }
  ?>
</table>
</div>

</body>
</html>
