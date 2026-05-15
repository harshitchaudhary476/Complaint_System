<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['police_id'])) { echo 'Not authorized'; exit; }
$id = intval($_POST['complaint_id'] ?? 0);
$status = $_POST['status'] ?? '';
$allowed = ['Pending','In Progress','Resolved'];
if (!in_array($status, $allowed)) { echo 'Invalid status'; exit; }
$stmt = $conn->prepare('UPDATE complaints SET status = ? WHERE id = ? AND assigned_police_id = ?');
$pid = intval($_SESSION['police_id']);
$stmt->bind_param('sii', $status, $id, $pid);
if ($stmt->execute()) {
  header('Location: ../police/dashboard.php');
} else {
  echo 'Error: '.$conn->error;
}
?>