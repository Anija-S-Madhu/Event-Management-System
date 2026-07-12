<?php
$conn = new mysqli("localhost", "root", "", "eventmanagement");

$id = $_GET['id'] ?? 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $event = $_POST['event'];
    $venue = $_POST['venue'];
    $user = $_POST['user'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $get = $conn->query("SELECT event_id FROM bookings WHERE booking_id='$id'")->fetch_assoc();
    $event_id = $get['event_id'];

    // update event
    $stmt = $conn->prepare("UPDATE events SET event_name=?, venue_id=?, event_date=? WHERE event_id=?");
    $stmt->bind_param("sisi", $event, $venue, $date, $event_id);
    $stmt->execute();

    // update booking
    $stmt2 = $conn->prepare("UPDATE bookings SET user_id=? WHERE booking_id=?");
    $stmt2->bind_param("ii", $user, $id);
    $stmt2->execute();

    // update payment
    $stmt3 = $conn->prepare("UPDATE payments SET amount=? WHERE booking_id=?");
    $stmt3->bind_param("ii", $amount, $id);
    $stmt3->execute();

    header("Location: index.php");
}

$q = "SELECT b.*, e.*, p.amount 
      FROM bookings b
      JOIN events e ON b.event_id = e.event_id
      JOIN payments p ON b.booking_id = p.booking_id
      WHERE b.booking_id='$id'";

$data = $conn->query($q)->fetch_assoc();
?>

<form method="POST">

Event:
<input type="text" name="event" value="<?= $data['event_name'] ?>"><br>

Date:
<input type="date" name="date" value="<?= $data['event_date'] ?>"><br>

Venue:
<select name="venue">
<?php
$res = $conn->query("SELECT * FROM venues");
while($row = $res->fetch_assoc()){
    $sel = ($row['venue_id'] == $data['venue_id']) ? "selected" : "";
    echo "<option value='{$row['venue_id']}' $sel>{$row['venue_name']}</option>";
}
?>
</select><br>

User:
<select name="user">
<?php
$res = $conn->query("SELECT * FROM users");
while($row = $res->fetch_assoc()){
    $sel = ($row['user_id'] == $data['user_id']) ? "selected" : "";
    echo "<option value='{$row['user_id']}' $sel>{$row['username']}</option>";
}
?>
</select><br>

Amount:
<input type="number" name="amount" value="<?= $data['amount'] ?>"><br>

<button type="submit">Update</button>

</form>