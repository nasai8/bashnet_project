<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
if(empty($_SESSION['session_key'])){ $_SESSION['session_key'] = bin2hex(random_bytes(16)); }
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function is_admin(){ return isset($_SESSION['admin_id']); }
function require_admin(){ if(!is_admin()){ header('Location: login.php'); exit; } }
function flash_set($type,$msg){ $_SESSION['flash']=['type'=>$type,'msg'=>$msg]; }
function flash_get(){ if(isset($_SESSION['flash'])){ $f=$_SESSION['flash']; unset($_SESSION['flash']); return $f; } return null; }
?>