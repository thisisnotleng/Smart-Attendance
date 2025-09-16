<?php
// Function to send a notification to the parent using Telegram Bot API
function sendTelegramNotification($chatId, $message, $botToken) {
    $url = "https://api.telegram.org/bot{$botToken}/sendMessage?chat_id={$chatId}&text=" . urlencode($message);
    $response = file_get_contents($url); // You can also use cURL if preferred.
    
    if ($response) {
        return true;
    }
    return false;
}

// Function to get the parent's chat ID based on the student ID
function getParentChatId($dbo, $studentId) {
    $query = "SELECT telegram_chat_id FROM parent_details WHERE student_id = :student_id";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([':student_id' => $studentId]);
    $parentDetails = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($parentDetails) {
        return $parentDetails['telegram_chat_id'];  // Parent's Telegram chat ID
    }
    
    return null;
}
?>
