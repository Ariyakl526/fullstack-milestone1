<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Check if email exists using prepared statement
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $check = $stmt->get_result();

    if ($check->num_rows > 0) {
        $error = "Email already exists!";
    } else {
        // Insert new user securely
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);

        if ($stmt->execute()) {
            // Auto login after register
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = $role;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Registration failed: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>EventHub - Sign Up</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 15px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        .role-selector { display: flex; gap: 15px; margin: 15px 0; }
        .role-option { flex: 1; padding: 15px; border: 2px solid #e0e0e0; border-radius: 10px; text-align: center; cursor: pointer; transition: 0.3s; }
        .role-option:hover { border-color: #667eea; }
        .role-option input { display: none; }
        .role-option.active { border-color: #667eea; background: #f0f4ff; }
        .icon { font-size: 24px; margin-bottom: 5px; display: block; }
        .link { text-align: center; margin-top: 15px; display: block; color: #666; text-decoration: none; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Create Account</h2>
        <?php if($error) echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; ?>
        
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>

            <p style="margin: 10px 0 5px; font-weight: 600; color: #555;">I want to:</p>
            <div class="role-selector">
                <label class="role-option active" id="opt-attend">
                    <input type="radio" name="role" value="attendee" checked>
                    <span class="icon">🎉</span>
                    <strong>Attend Event</strong>
                    <p style="font-size: 12px; color: #777; margin: 5px 0 0;">Buy tickets</p>
                </label>
                <label class="role-option" id="opt-host">
                    <input type="radio" name="role" value="host">
                    <span class="icon">🎤</span>
                    <strong>Host Event</strong>
                    <p style="font-size: 12px; color: #777; margin: 5px 0 0;">Create & sell</p>
                </label>
            </div>

            <button type="submit">Sign Up</button>
        </form>
        <a href="index.php" class="link">Already have an account? Login</a>
    </div>

    <script>
        const opts = document.querySelectorAll('.role-option');
        opts.forEach(opt => {
            opt.querySelector('input').addEventListener('change', function(){
                opts.forEach(o => o.classList.remove('active'));
                this.parentElement.classList.add('active');
            });
        });
    </script>
</body>
</html>