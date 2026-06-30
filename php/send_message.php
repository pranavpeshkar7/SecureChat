<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/encryption_helper.php";

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo "Unauthorized";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_id = $_SESSION['user_id'];
    $receiver_id = isset($_POST['receiver_id']) ? (int)$_POST['receiver_id'] : 0;
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    if ($message != "" && $receiver_id != 0) {
        // Get the conversation key (SAME for both users, NO storage needed)
        $key = EncryptionHelper::getConversationKey($sender_id, $receiver_id);
        
        // Encrypt the message
        $encrypted_message = EncryptionHelper::encrypt($message, $key);
        
        // Save encrypted message to database
        $sql = "INSERT INTO messages(sender_id, receiver_id, encrypted_msg, sent_at) 
                VALUES(?, ?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $sql);
        if($stmt) {
            mysqli_stmt_bind_param($stmt, "iis", $sender_id, $receiver_id, $encrypted_message);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            echo "Message sent";
        } else {
            echo "Error sending message";
        }
    } else {
        echo "Invalid message or receiver";
    }
}

mysqli_close($conn);
?>