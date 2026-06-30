<?php
class EncryptionHelper {
    private static $algorithm = 'aes-256-cbc';
    public static function getConversationKey($user1_id, $user2_id) {
        $user_min = min($user1_id, $user2_id);
        $user_max = max($user1_id, $user2_id);
        $conversation_id = $user_min . '_' . $user_max;
        $secret_salt = "YourSuperSecretSaltKey2024!@#";
        $key = hash('sha256', $conversation_id . $secret_salt, true);
        return $key;
    }
    public static function encrypt($message, $key) {
        $iv = random_bytes(openssl_cipher_iv_length(self::$algorithm));
        $encrypted = openssl_encrypt($message, self::$algorithm, $key, OPENSSL_RAW_DATA, $iv);
        return base64_encode($iv . $encrypted);
    }
    public static function decrypt($encryptedMessage, $key) {
        $data = base64_decode($encryptedMessage);
        $ivLength = openssl_cipher_iv_length(self::$algorithm);
        $iv = substr($data, 0, $ivLength);
        $encrypted = substr($data, $ivLength);
        return openssl_decrypt($encrypted, self::$algorithm, $key, OPENSSL_RAW_DATA, $iv);
    }
}
?>