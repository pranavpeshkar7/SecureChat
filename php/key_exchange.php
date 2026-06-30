<?php
session_start();
require_once __DIR__ . "/db.php";
function getConversationKey($my_id, $other_id, $my_private_key, $other_public_key) {
    $conversation_key_id = min($my_id, $other_id) . '_' . max($my_id, $other_id); 
    if (isset($_SESSION['conversation_keys'][$conversation_key_id])) {
        return $_SESSION['conversation_keys'][$conversation_key_id];
    }
    return null;
}
function storeConversationKeyInSession($my_id, $other_id, $aes_key) {
    $conversation_key_id = min($my_id, $other_id) . '_' . max($my_id, $other_id);
    $_SESSION['conversation_keys'][$conversation_key_id] = $aes_key;
}
?>