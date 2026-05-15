<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../user/login.php'); exit; }
$uid = intval($_SESSION['user_id']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $mobile = $_POST['mobile'];
  $stmt = $conn->prepare('INSERT INTO guardians (user_id, mobile) VALUES (?, ?)');
  $stmt->bind_param('is', $uid, $mobile);
  $stmt->execute();
}
header('Location: ../user/dashboard.php');
?>