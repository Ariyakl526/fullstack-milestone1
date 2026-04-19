<?php
session_start();
include 'db.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$event_id = $_GET['id'] ?? null;

if(!$event_id){
    die("Invalid event.");
}

// Fetch event details
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if(!$event){
    die("Event not found.");
}

$error = "";
$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $quantity = (int)$_POST['quantity'];

    if($quantity <= 0){
        $error = "Please select at least 1 ticket.";
    } elseif($event['tickets_sold'] + $quantity > $event['total_tickets']){
        $error = "Not enough tickets available.";
    } else {
        // Insert into tickets table
        $stmt = $conn->prepare("INSERT INTO tickets (user_id, event_id, quantity) VALUES (?,?,?)");
        $stmt->bind_param("iii", $user_id, $event_id, $quantity);
        if($stmt->execute()){
            // Update tickets_sold in events
            $stmt2 = $conn->prepare("UPDATE events SET tickets_sold = tickets_sold + ? WHERE id = ?");
            $stmt2->bind_param("ii", $quantity, $event_id);
            $stmt2->execute();

            $success = "You successfully booked $quantity ticket(s)!";
        } else {
            $error = "Error booking ticket.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Ticket</title>
    <style>
        body { font-family:'Segoe UI',sans-serif; background:#f9fafb; margin:0; }
        .container { max-width:600px; margin:50px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.05); }
        h2 { color:#3b5bdb; margin-bottom:10px; }
        p { color:#555; }
        input { width:100%; padding:12px; margin-bottom:15px; border:1px solid #ddd; border-radius:8px; font-size:14px; }
        button { background:#3b5bdb; color:white; border:none; padding:12px 20px; border-radius:25px; cursor:pointer; font-weight:600; }
        button:hover { background:#2f49b6; }
        .success { background:#d1fae5; color:#065f46; padding:10px; border-radius:8px; margin-bottom:15px; }
        .error { background:#fee2e2; color:#991b1b; padding:10px; border-radius:8px; margin-bottom:15px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Book Ticket for <?php echo htmlspecialchars($event['title']); ?></h2>
    <p>📍 <?php echo htmlspecialchars($event['venue']); ?></p>
    <p>📅 <?php echo htmlspecialchars($event['event_date']); ?> <?php echo htmlspecialchars($event['event_time']); ?></p>
    <p>💲 Price: $<?php echo number_format($event['ticket_price'],2); ?></p>
    <p>🎟 Tickets Available: <?php echo ($event['total_tickets'] - $event['tickets_sold']); ?></p>

    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <?php if($success) echo "<div class='success'>$success</div>"; ?>

    <form method="POST">
        <input type="number" name="quantity" placeholder="Number of tickets" min="1" required>
        <button type="submit">Confirm Booking</button>
    </form>

    <p style="margin-top:15px;"><a href="browse.php">← Back to Browse Events</a></p>
</div>
</body>
</html>