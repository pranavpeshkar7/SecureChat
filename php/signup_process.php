<?php
session_start();
require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // Check if user exists
    $sql = "SELECT * FROM users WHERE email = ? OR username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $email, $username);
    mysqli_stmt_execute($stmt);
    $check = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($check) > 0) {
        header("Location: ../signup.php?error=User already exists!");
        exit();
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $sql = "INSERT INTO users(username, email, password, public_key, private_key) VALUES(?, ?, ?, '', '')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed_password);
    
    if (mysqli_stmt_execute($stmt)) {
        $user_id = mysqli_insert_id($conn);
        
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        
        header("Location: ../dashboard.php?success=Account created successfully!");
        exit();
    } else {
        header("Location: ../signup.php?error=Signup failed. Please try again.");
        exit();
    }
    
    mysqli_stmt_close($stmt);
} else {
    header("Location: ../signup.php");
    exit();
}

mysqli_close($conn);
?>