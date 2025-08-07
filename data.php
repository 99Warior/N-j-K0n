<?php
$conn = new mysqli("localhost", "root", "", "n!j!k0n");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $concert = $_POST['concert'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $tickets = $_POST['tickets'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $card_number = $_POST['card_number'];
    $expiry_month = $_POST['expiry_month'];
    $expiry_year = $_POST['expiry_year'];
    $cvv = $_POST['cvv'];

    // 1. Insert user (if not exists)
    $user_sql = "SELECT user_id FROM users WHERE email='$email'";
    $user_result = $conn->query($user_sql);
    if ($user_result->num_rows > 0) {
        $user_row = $user_result->fetch_assoc();
        $user_id = $user_row['user_id'];
    } else {
        $conn->query("INSERT INTO users (name, email, phone) VALUES ('$name', '$email', '$phone')");
        $user_id = $conn->insert_id;
    }

    // 2. Get concert_id
    $concert_sql = "SELECT concert_id FROM concerts WHERE title='$concert'";
    $concert_result = $conn->query($concert_sql);
    if ($concert_result->num_rows > 0) {
        $concert_row = $concert_result->fetch_assoc();
        $concert_id = $concert_row['concert_id'];
    } else {
        $concert_id = null;
    }

    // 3. Insert booking
    $booking_date = date('Y-m-d');
    $conn->query("INSERT INTO bookings (user_id, concert_id, num_tickets, booking_date) VALUES ('$user_id', '$concert_id', '$tickets', '$booking_date')");
    $booking_id = $conn->insert_id;

    // 4. Insert payment
    $conn->query("INSERT INTO payments (booking_id, name, phone, address, card_number, expiry_month, expiry_year, cvv) VALUES ('$booking_id', '$name', '$phone', '$address', '$card_number', '$expiry_month', '$expiry_year', '$cvv')");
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