<?php
session_start();
include 'db.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// Fetch all upcoming events
$stmt = $conn->prepare("SELECT * FROM events ORDER BY event_date ASC");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Browse Events</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family:'Segoe UI',sans-serif; background:#f9fafb; margin:0; }
        nav { background:white; padding:15px 40px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
        nav .right a { text-decoration:none; margin-left:15px; font-weight:600; }
        .container { max-width:1100px; margin:40px auto; padding:0 20px; }
        h2 { color:#3b5bdb; margin-bottom:10px; }
        .events-grid { display:flex; flex-wrap:wrap; gap:25px; margin-top:30px; }
        .event-card { background:white; padding:20px; border-radius:12px; width:300px; box-shadow:0 6px 18px rgba(0,0,0,0.05); transition:0.3s; }
        .event-card:hover { transform:translateY(-5px); }
        .event-card h3 { margin-bottom:8px; color:#3b5bdb; }
        .event-card p { font-size:14px; color:#555; margin:5px 0; }
        .event-actions { margin-top:15px; text-align:right; }
        .btn { padding:8px 16px; border-radius:20px; border:none; cursor:pointer; text-decoration:none; font-size:13px; margin:3px; transition:0.3s; }
        .btn-buy { background:#3b5bdb; color:white; }
        .empty { background:white; padding:30px; border-radius:12px; text-align:center; box-shadow:0 6px 18px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<nav>
    <div style="font-weight:bold;font-size:20px;color:#3b5bdb;">Event Ticketing</div>
    <div class="right">
        <a href="dashboard.php" style="color:#333;">Dashboard</a>
        <a href="logout.php" style="color:#ef4444;">Logout</a>
    </div>
</nav>

<div class="container">
    <h2>Upcoming Events</h2>
    <p>Discover and book tickets for exciting events happening near you.</p>

    <?php if($result->num_rows == 0): ?>
        <div class="empty">
            <h3>No events available</h3>
            <p>Check back later for new events.</p>
        </div>
    <?php else: ?>
        <div class="events-grid">
            <?php while($event = $result->fetch_assoc()): ?>
                <div class="event-card">
                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                    <?php if(!empty($event['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($event['image_url']); ?>" alt="Event Image" style="width:100%;border-radius:8px;margin-bottom:10px;">
                    <?php endif; ?>
                    <p>📍 <?php echo htmlspecialchars($event['venue']); ?></p>
                    <p>📅 <?php echo htmlspecialchars($event['event_date']); ?> <?php echo htmlspecialchars($event['event_time']); ?></p>
                    <p>💲 Price: $<?php echo number_format($event['ticket_price'],2); ?></p>
                    <p>🎟 Tickets Available: <?php echo ($event['total_tickets'] - $event['tickets_sold']); ?></p>
                    <div class="event-actions">
                        <a href="ticket.php?id=<?php echo $event['id']; ?>" class="btn btn-buy">Buy Ticket</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>