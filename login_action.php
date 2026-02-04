<?php
require_once 'includes/db.php';
require_once 'includes/helpers.php';
$card = trim($_POST['card_number'] ?? '');
if(!preg_match('/^\d{10}$/',$card)){
  flash_set('danger','رقم الكرت يجب أن يكون 10 أرقام فقط.');
  header('Location: index.php');
  exit;
}

$card = preg_replace('/\D/','', $card);
$speed = trim($_POST['speed'] ?? '');
if($card === '' || $speed === '' || strlen($card) !== 10){
  flash_set('danger','رقم الكرت يجب أن يكون 10 أرقام.');
  header('Location: index.php'); exit;
}
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$session_key = $_SESSION['session_key'];
$stmt = $conn->prepare("INSERT INTO login_logs (session_key, card_number, speed, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("ssss", $session_key, $card, $speed, $ip);
$stmt->execute();
$_SESSION['card_number'] = $card;
$_SESSION['speed'] = $speed;
flash_set('ok', 'تم تسجيل الدخول بنجاح (تجريبي).');
header('Location: success.php');
exit;
?>