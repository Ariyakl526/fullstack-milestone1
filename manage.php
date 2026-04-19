<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'host'){
    header("Location: index.php");
    exit;
}

$organizer_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM events WHERE organizer_id = ?");
$stmt->bind_param("i", $organizer_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Events</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family:'Segoe UI',sans-serif; background:#f9fafb; margin:0; }
        nav { background:white; padding:15px 40px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
        nav .right a { text-decoration:none; margin-left:15px; font-weight:600; }
        .container { max-width:1100px; margin:40px auto; padding:0 20px; }
        h2 { color:#3b5bdb; margin-bottom:10px; }
        p { color:#555; }
        .events-grid { display:flex; flex-wrap:wrap; gap:25px; margin-top:30px; }
        .event-card { background:white; padding:20px; border-radius:12px; width:300px; box-shadow:0 6px 18px rgba(0,0,0,0.05); transition:0.3s; }
        .event-card:hover { transform:translateY(-5px); }
        .event-card h3 { margin-bottom:8px; color:#3b5bdb; }
        .event-card p { font-size:14px; color:#555; margin:5px 0; }
        .event-actions { margin-top:15px; }
        .btn { padding:8px 16px; border-radius:20px; border:none; cursor:pointer; text-decoration:none; font-size:13px; margin:3px; transition:0.3s; }
        .btn-edit { background:#3b5bdb; color:white; }
        .btn-delete { background:#ef4444; color:white; }
        .empty { background:white; padding:30px; border-radius:12px; text-align:center; box-shadow:0 6px 18px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<nav>
    <div style="font-weight:bold;font-size:20px;color:#3b5bdb;">Event Ticketing</div>
    <div class="right">
        <a href="create.php" style="color:#3b5bdb;">+ Create Event</a>
        <a href="dashboard.php" style="color:#333;">Dashboard</a>
    </div>
</nav>

<div class="container">
    <h2>My Events</h2>
    <p>Manage and track all your events</p>

    <?php if($result->num_rows == 0): ?>
        <div class="empty">
            <h3>No events yet</h3>
            <p>Create your first event and start selling tickets to your audience.</p>
            <a href="create.php" class="btn btn-edit">+ Create Your First Event</a>
        </div>
    <?php else: ?>
        <div class="events-grid">
            <?php while($event = $result->fetch_assoc()): ?>
                <div class="event-card">
                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                    <p>📍 <?php echo htmlspecialchars($event['venue']); ?></p>
                    <p>📅 <?php echo htmlspecialchars($event['event_date']); ?> <?php echo htmlspecialchars($event['event_time']); ?></p>
                    <p>🎟 Tickets: <?php echo $event['tickets_sold'] . "/" . $event['total_tickets']; ?></p>
                    <p>💲 Price: $<?php echo number_format($event['ticket_price'],2); ?></p>
                    <div class="event-actions">
                        <a href="edit_event.php?id=<?php echo $event['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="delete_event.php?id=<?php echo $event['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this event?');">Delete</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>