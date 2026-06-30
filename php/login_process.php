<?php
session_start();
require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['encryption_salt'] = $row['salt']; // Store salt in session
            
            header("Location: ../dashboard.php");
            exit();
        } else {
            header("Location: ../index.php?error=invalid");
            exit();
        }
    } else {
        header("Location: ../index.php?error=notfound");
        exit();
    }
    
    mysqli_stmt_close($stmt);
} else {
    header("Location: ../index.php");
    exit();
}

mysqli_close($conn);
?>