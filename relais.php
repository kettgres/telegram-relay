<?php
$message = $_GET['message'] ?? '';
$botToken = "8450334103:AAHW4VtgXBRJA9R_hZ2_7dGk-nFZsDUNXZc";
$chatId = "-4833111926";

file_get_contents("https://api.telegram.org/bot{$botToken}/sendMessage?chat_id={$chatId}&text=" . urlencode($message));
echo "ok";
?>