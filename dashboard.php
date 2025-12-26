<?php
require_once 'config.php';
requireLogin();

$conn = connectDB();
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Simple Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>User Dashboard</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <span>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</span>
                <a href="logout.php" class="logout">Logout</a>
            </nav>
        </header>
        
        <main>
            <div class="dashboard">
                <h2>Your Dashboard</h2>
                
                <div class="cards">
                    <div class="card">
                        <h3>Account Info</h3>
                        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    
                    <div class="card">
                        <h3>Account Status</h3>
                        <p>Status: <span class="active">Active</span></p>
                        <p>Member Since: <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                    </div>
                    
                    <div class="card">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="logout.php">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
        
        <footer>
            <p>Simple PHP Website &copy; <?php echo date('Y'); ?></p>
        </footer>
    </div>
</body>
</html>