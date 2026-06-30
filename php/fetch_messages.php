<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/encryption_helper.php";

if(!isset($_SESSION['user_id'])) {
    echo '<div class="system-msg">Please login to view messages</div>';
    exit();
}

$current_user_id = $_SESSION['user_id'];
$receiver_id = isset($_GET['user']) ? (int)$_GET['user'] : 0;

if($receiver_id == 0) {
    echo '<div class="system-msg">Invalid user selected</div>';
    exit();
}

// Get the conversation key (SAME key that was used for encryption)
$key = EncryptionHelper::getConversationKey($current_user_id, $receiver_id);

// Get messages
$sql = "SELECT * FROM messages 
        WHERE (sender_id = ? AND receiver_id = ?) 
        OR (sender_id = ? AND receiver_id = ?) 
        ORDER BY sent_at ASC";

$stmt = mysqli_prepare($conn, $sql);
if($stmt) {
    mysqli_stmt_bind_param($stmt, "iiii", $current_user_id, $receiver_id, $receiver_id, $current_user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $class = ($row['sender_id'] == $current_user_id) ? "sent" : "received";
            
            // Decrypt the message using the SAME key
            try {
                $decrypted_message = EncryptionHelper::decrypt($row['encrypted_msg'], $key);
                $message_content = htmlspecialchars($decrypted_message);
            } catch (Exception $e) {
                $message_content = "[Encrypted message]";
            }
            
            $time = date('h:i A', strtotime($row['sent_at']));
            
            echo '
            <div class="message ' . $class . '">
                <div class="message-content">' . $message_content . '</div>
                <div class="message-time">' . $time . '</div>
            </div>
            ';
        }
    } else {
        echo '<div class="system-msg">
                <i class="fas fa-lock"></i> No messages yet. Start the conversation!
              </div>';
    }
    mysqli_stmt_close($stmt);
} else {
    echo '<div class="system-msg">Database error occurred</div>';
}
?>