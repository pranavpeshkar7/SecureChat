<?php
// Start session at the beginning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

if (!isset($_SESSION['user_id'])) {
    echo '<div class="system-msg">Please login to see users</div>';
    exit();
}

$current_user = $_SESSION['user_id'];

// Check if connection is still valid
if(!$conn || !mysqli_ping($conn)) {
    // Reconnect if connection is closed
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "secure_chat";
    $conn = mysqli_connect($host, $user, $pass, $dbname);
    mysqli_set_charset($conn, "utf8mb4");
}

// Use prepared statement
$sql = "SELECT id, username FROM users WHERE id != ? ORDER BY username ASC";
$stmt = mysqli_prepare($conn, $sql);
if($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $current_user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Get first letter of username for avatar
            $initial = strtoupper(substr($row['username'], 0, 1));
            echo '
            <div class="user-card">
                <div class="user-info">
                    <div class="user-avatar">' . $initial . '</div>
                    <div class="user-name">' . htmlspecialchars($row['username']) . '</div>
                </div>
                <a href="chat.php?user=' . $row['id'] . '" class="chat-link">
                    <i class="fas fa-comment"></i> Chat
                </a>
            </div>
            ';
        }
    } else {
        echo '<div class="system-msg">No other users found.</div>';
    }
    mysqli_stmt_close($stmt);
} else {
    echo '<div class="system-msg">Database error occurred</div>';
}
?>