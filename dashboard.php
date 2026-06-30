<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureChat - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
            <span>SecureChat</span>
        </div>
        <div class="nav-links">
            <a href="homepage.php">Home</a>
            <a href="logout.php" class="btn-signup">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="welcome-card">
            <i class="fas fa-user-circle" style="font-size: 64px; margin-bottom: 16px;"></i>
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>Your secure messaging dashboard. Start a private conversation with anyone below.</p>
        </div>

        <div class="section-title">
            <i class="fas fa-users"></i>
            Available Users
        </div>

        <div class="user-list" id="user-list">
            <?php include "php/fetch_users.php"; ?>
        </div>

        <div class="text-center">
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <footer>
        <p>Information Security Mini Project | Secure Chat Application</p>
    </footer>
</body>
</html>