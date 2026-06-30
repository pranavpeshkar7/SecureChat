<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$receiver_id = isset($_GET['user']) ? (int)$_GET['user'] : 0;

if($receiver_id == 0){
    header("Location: dashboard.php");
    exit();
}

// Fetch receiver name
require_once "php/db.php";
$sql = "SELECT username FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $receiver_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$receiver = mysqli_fetch_assoc($result);
$receiver_name = $receiver ? $receiver['username'] : 'User';
mysqli_stmt_close($stmt);
// Don't close connection here
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureChat - Chat with <?php echo htmlspecialchars($receiver_name); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <h3>
                <i class="fas fa-lock"></i>
                Chat with <?php echo htmlspecialchars($receiver_name); ?>
            </h3>
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="chat-box" id="chat-box">
            <?php include "php/fetch_messages.php"; ?>
        </div>

        <form class="chat-form" action="php/send_message.php" method="POST" id="chat-form">
            <input type="hidden" name="receiver_id" value="<?php echo $receiver_id; ?>">
            <input type="text" name="message" placeholder="Type your secure message..." required autocomplete="off">
            <button type="submit">
                <i class="fas fa-paper-plane"></i> Send
            </button>
        </form>
    </div>

    <script>
        // Function to load messages
        function loadMessages() {
            const chatBox = document.getElementById('chat-box');
            const receiverId = <?php echo $receiver_id; ?>;
            
            fetch('php/fetch_messages.php?user=' + receiverId, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(data => {
                const oldScrollHeight = chatBox.scrollHeight;
                const oldScrollTop = chatBox.scrollTop;
                const wasAtBottom = (oldScrollHeight - oldScrollTop) < 100;
                
                chatBox.innerHTML = data;
                
                // Scroll to bottom if user was at bottom
                if (wasAtBottom) {
                    chatBox.scrollTop = chatBox.scrollHeight;
                }
            })
            .catch(error => console.error('Error fetching messages:', error));
        }

        // Auto-scroll to bottom initially
        const chatBox = document.getElementById('chat-box');
        if(chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Auto-refresh chat every 3 seconds
        let refreshInterval = setInterval(loadMessages, 3000);

        // Optional: Stop auto-refresh when page is hidden to save resources
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                clearInterval(refreshInterval);
            } else {
                refreshInterval = setInterval(loadMessages, 3000);
                loadMessages(); // Refresh immediately when page becomes visible
            }
        });

        // Submit form via AJAX to prevent page reload
        const chatForm = document.getElementById('chat-form');
        if (chatForm) {
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(chatForm);
                const messageInput = chatForm.querySelector('input[name="message"]');
                const message = messageInput.value.trim();
                
                if (message === '') return;
                
                fetch('php/send_message.php', {
                    method: 'POST',
                    body: formData
                })
                .then(() => {
                    messageInput.value = '';
                    loadMessages(); // Refresh messages immediately
                })
                .catch(error => console.error('Error sending message:', error));
            });
        }
    </script>
</body>
</html>
<?php 
// Close connection at the very end
if(isset($conn) && $conn) {
    mysqli_close($conn);
}
?>