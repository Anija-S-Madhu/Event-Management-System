<?php
$conn = new mysqli("localhost", "root", "", "eventmanagement");

if ($conn->connect_error) {
    die("Connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $event = $_POST['event'] ?? '';
    $venue = $_POST['venue'] ?? '';
    $user = $_POST['user'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $date = $_POST['date'] ?? '';

    if ($event && $venue && $user && $amount && $date) {

        // event
        $stmt = $conn->prepare("INSERT INTO events (event_name, venue_id, event_date) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $event, $venue, $date);
        $stmt->execute();
        $event_id = $conn->insert_id;

        // booking
        $stmt2 = $conn->prepare("INSERT INTO bookings (user_id, event_id, booking_date) VALUES (?, ?, CURDATE())");
        $stmt2->bind_param("ii", $user, $event_id);
        $stmt2->execute();
        $booking_id = $conn->insert_id;

        // payment
        $stmt3 = $conn->prepare("INSERT INTO payments (booking_id, amount) VALUES (?, ?)");
        $stmt3->bind_param("ii", $booking_id, $amount);
        $stmt3->execute();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking System</title>
</head>
<body>

<h2>Book Event</h2>

<form method="POST">
Event: <input type="text" name="event" required>
Date: <input type="date" name="date" required>

Venue:
<select name="venue" required>
<option value="">Select</option>
<?php
$res = $conn->query("SELECT * FROM venues");
while($row = $res->fetch_assoc()){
    echo "<option value='{$row['venue_id']}'>{$row['venue_name']}</option>";
}
?>
</select>

User:
<select name="user" required>
<option value="">Select</option>
<?php
$res = $conn->query("SELECT * FROM users");
while($row = $res->fetch_assoc()){
    echo "<option value='{$row['user_id']}'>{$row['username']}</option>";
}
?>
</select>

Amount: <input type="number" name="amount" required>

<button type="submit">Add</button>
</form>

<hr>

<h2>Booking List</h2>

<table border="1">
<tr>
<th>ID</th>
<th>User</th>
<th>Event</th>
<th>Venue</th>
<th>Date</th>
<th>Amount</th>
<th>Action</th>
</tr>

<?php
$q = "SELECT b.booking_id, u.username, e.event_name, v.venue_name, e.event_date, p.amount
      FROM bookings b
      JOIN users u ON b.user_id = u.user_id
      JOIN events e ON b.event_id = e.event_id
      JOIN venues v ON e.venue_id = v.venue_id
      JOIN payments p ON b.booking_id = p.booking_id";

$res = $conn->query($q);

while($row = $res->fetch_assoc()){
    echo "<tr>
        <td>{$row['booking_id']}</td>
        <td>{$row['username']}</td>
        <td>{$row['event_name']}</td>
        <td>{$row['venue_name']}</td>
        <td>{$row['event_date']}</td>
        <td>{$row['amount']}</td>
        <td>
            <a href='edit.php?id={$row['booking_id']}'>Edit</a> |
            <a href='delete.php?id={$row['booking_id']}'>Delete</a>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>