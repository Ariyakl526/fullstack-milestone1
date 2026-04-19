<?php
session_start();
include 'db.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// ✅ Define variables properly
$name   = $_SESSION['user_name'] ?? "User";
$email  = $_SESSION['user_email'] ?? "unknown@example.com";
$role   = $_SESSION['user_role'] ?? "attendee";
$user_id = $_SESSION['user_id'];

// Stats
$event_count   = 0;
$tickets_sold  = 0;
$my_tickets    = 0;

if($role === 'host'){
    $stmt = $conn->prepare("SELECT COUNT(*) AS total_events, SUM(tickets_sold) AS total_sold FROM events WHERE organizer_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stats = $stmt->get_result()->fetch_assoc();
    $event_count  = $stats['total_events'] ?? 0;
    $tickets_sold = $stats['total_sold'] ?? 0;
} else {
    // For attendees, you can query a tickets table if available
    $my_tickets = 0; // placeholder
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
        body{background:linear-gradient(to bottom right,#f5f7ff,#eef2ff);color:#1f2937;}
        nav{background:white;padding:15px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,0.05);}
        nav .right a{text-decoration:none;margin-left:15px;font-weight:600;}
        .container{max-width:1100px;margin:60px auto;text-align:center;padding:0 20px;}
        .badge{display:inline-block;background:#e0e7ff;color:#3b5bdb;padding:6px 16px;border-radius:20px;font-size:14px;margin-bottom:20px;}
        h1{font-size:38px;margin-bottom:15px;}
        .highlight{color:#3b5bdb;}
        .subtitle{max-width:650px;margin:0 auto 30px auto;color:#555;}
        .btn{padding:10px 22px;border-radius:25px;border:none;cursor:pointer;text-decoration:none;display:inline-block;font-size:14px;margin:5px;transition:0.3s;}
        .btn-primary{background:#3b5bdb;color:white;}
        .btn-primary:hover{background:#2f49b6;}
        .btn-secondary{background:#e5e7eb;color:#333;}
        .section-title{margin-top:70px;font-size:20px;font-weight:bold;}
        .cards{display:flex;justify-content:center;gap:25px;margin-top:30px;flex-wrap:wrap;}
        .card{background:white;padding:25px;border-radius:12px;width:260px;text-align:left;box-shadow:0 6px 18px rgba(0,0,0,0.05);transition:0.3s;}
        .card:hover{transform:translateY(-5px);}
        .card h4{margin-bottom:8px;color:#3b5bdb;}
        .card p{font-size:14px;color:#555;}
        .activity{margin:60px auto;width:80%;background:white;padding:30px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.05);}
        .stats{display:flex;gap:20px;margin-top:25px;flex-wrap:wrap;}
        .stat-box{flex:1;min-width:150px;padding:20px;border-radius:10px;background:#eef2ff;text-align:center;}
        .stat-box strong{font-size:22px;color:#3b5bdb;}
        @media(max-width:768px){.activity{width:100%;}}
    </style>
</head>
<body>

<nav>
    <div style="font-weight:bold;font-size:20px;color:#3b5bdb;">Event Ticketing</div>
    <div class="right">
        <span><?php echo htmlspecialchars($email); ?></span>
        <a href="logout.php" style="color:#ef4444;">Logout</a>
        <a href="index.php" style="color:#333;">Close</a>
    </div>
</nav>

<div class="container">

    <div class="badge">
        Welcome back, <?php echo htmlspecialchars($name); ?>!
    </div>

    <h1>Your Gateway to <span class="highlight">Unforgettable Events</span></h1>

    <?php if($role === 'host'): ?>
        <p class="subtitle">
            Create amazing events, sell tickets, and connect with your audience.
        </p>
        <a href="create.php" class="btn btn-primary">Create New Event</a>
        <a href="manage.php" class="btn btn-secondary">View My Events</a>
        <a href="browse.php" class="btn btn-primary">Browse Events</a>

    <?php else: ?>
        <p class="subtitle">
            Discover exciting events happening around you. Buy tickets securely and never miss out.
        </p>
        <a href="browse.php" class="btn btn-primary">Browse Events</a>
    <?php endif; ?>

    <div class="section-title">What You Can Do</div>

    <div class="cards">
        <?php if($role === 'host'): ?>
            <div class="card">
                <h4>Create Events</h4>
                <p>Set up events with custom details, venues and pricing in minutes.</p>
            </div>
            <div class="card">
                <h4>Sell Tickets</h4>
                <p>Manage inventory, track sales and control availability effortlessly.</p>
            </div>
            <div class="card">
                <h4>Reach Your Audience</h4>
                <p>Connect with participants and grow your event reach.</p>
            </div>
        <?php else: ?>
            <div class="card">
                <h4>Browse Events</h4>
                <p>Explore concerts and workshops happening near you.</p>
            </div>
            <div class="card">
                <h4>Easy Booking</h4>
                <p>Purchase tickets securely with just a few clicks.</p>
            </div>
            <div class="card">
                <h4>Never Miss Out</h4>
                <p>Keep track of your tickets and upcoming events.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="activity">
        <h3>Your Activity</h3>
        <div class="stats">
            <?php if($role === 'host'): ?>
                <div class="stat-box"><strong><?php echo $event_count; ?></strong><br>My Events</div>
                <div class="stat-box"><strong><?php echo $tickets_sold; ?></strong><br>Tickets Sold</div>
                <div class="stat-box"><strong>0</strong><br>My Tickets</div>
            <?php else: ?>
                <div class="stat-box"><strong>0</strong><br>My Events</div>
                <div class="stat-box"><strong>0</strong><br>Tickets Sold</div>
                <div class="stat-box"><strong><?php echo $my_tickets; ?></strong><br>My Tickets</div>
            <?php endif; ?>
        </div>
    </div>

</div>

</body>
</html>