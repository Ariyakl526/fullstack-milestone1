<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'host'){
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $venue = trim($_POST['venue']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $ticket_price = $_POST['ticket_price'];
    $total_tickets = $_POST['total_tickets'];
    $image_url = trim($_POST['image_url']);
    $organizer_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO events (organizer_id,title,description,venue,event_date,event_time,ticket_price,total_tickets,image_url) VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("isssssdis", $organizer_id, $title, $description, $venue, $event_date, $event_time, $ticket_price, $total_tickets, $image_url);

    if ($stmt->execute()) {
        $success = "Event created successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Event</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family:'Segoe UI',sans-serif; background:#f9fafb; margin:0; }
        .container { max-width:600px; margin:50px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.05); }
        h2 { color:#3b5bdb; margin-bottom:10px; }
        p { color:#555; margin-bottom:20px; }
        input, textarea { width:100%; padding:12px; margin-bottom:15px; border:1px solid #ddd; border-radius:8px; font-size:14px; }
        button { background:#3b5bdb; color:white; border:none; padding:12px 20px; border-radius:25px; cursor:pointer; font-weight:600; }
        button:hover { background:#2f49b6; }
        .success { background:#d1fae5; color:#065f46; padding:10px; border-radius:8px; margin-bottom:15px; }
        .error { background:#fee2e2; color:#991b1b; padding:10px; border-radius:8px; margin-bottom:15px; }
        a { color:#3b5bdb; text-decoration:none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Create New Event</h2>
        <p>Fill in the details to bring your event to life.</p>

        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <?php if($success) echo "<div class='success'>$success</div>"; ?>

        <form method="POST">
            <input type="text" name="title" placeholder="Give your event a catchy name *" required>
            <textarea name="description" placeholder="Tell people what your event is about..."></textarea>
            <input type="text" name="venue" placeholder="Where will this event take place?" required>
            <input type="date" name="event_date" required>
            <input type="time" name="event_time">
            <input type="number" step="0.01" name="ticket_price" placeholder="Ticket Price ($) — 0.00 for free events" required>
            <input type="number" name="total_tickets" placeholder="Total Tickets (e.g. 100)" required>
            <input type="text" name="image_url" placeholder="Cover Image URL (optional)">
            <button type="submit">Create Event</button>
        </form>

        <p style="margin-top:15px;"><a href="dashboard.php">← Back to Dashboard</a></p>
    </div>
</body>
</html>