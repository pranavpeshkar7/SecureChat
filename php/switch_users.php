<?php
session_start();
require_once __DIR__ . "/db.php";

// This allows you to switch users for testing
if (isset($_GET['user_id'])) {
    $user_id = (int)$_GET['user_id'];
    
    // Verify user exists
    $sql = "SELECT id, username FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        echo "Switched to: " . $user['username'];
    } else {
        echo "User not found";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>