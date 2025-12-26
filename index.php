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
    <title>Homepage - Simple Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Welcome to Our Website</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <span>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</span>
                <a href="logout.php" class="logout">Logout</a>
            </nav>
        </header>
        
        <main>
            <div class="welcome-box">
                <h2>Hello, <?php echo htmlspecialchars($user['username']); ?>!</h2>
                <p>You have successfully logged in.</p>
                
                <div class="user-info">
                    <h3>Your Information:</h3>
                    <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>Member Since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                </div>
            </div>
        </main>
        
        <footer>
            <p>Simple PHP Website &copy; <?php echo date('Y'); ?></p>
        </footer>
    </div>
</body>
</html>