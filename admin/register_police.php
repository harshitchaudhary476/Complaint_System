<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$msg='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $station = $_POST['stationNumber']; $area = $_POST['area']; $officer = $_POST['officerName'];
  $mobile = $_POST['mobileNumber']; $email = $_POST['email']; $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $stmt = $conn->prepare('INSERT INTO police (station_number, area, officer_name, mobile, email, username, password) VALUES (?,?,?,?,?,?,?)');
  $stmt->bind_param('sssssss', $station, $area, $officer, $mobile, $email, $username, $password);
  if ($stmt->execute()) $msg='Police registered successfully';
  else $msg='Error: '.$conn->error;
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Register Police</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="container">
  <h2>Register Police</h2>
  <?php if($msg) echo "<div class='flash'>{$msg}</div>"; ?>
  <form method="post">
    <label>Police Station Number</label><br><input name="stationNumber" required><br><br>
    <label>Area</label><br><input name="area" required><br><br>
    <label>Officer's Name</label><br><input name="officerName" required><br><br>
    <label>Mobile</label><br><input name="mobileNumber" required><br><br>
    <label>Email</label><br><input name="email" type="email" required><br><br>
    <label>Username</label><br><input name="username" required><br><br>
    <label>Password</label><br><input name="password" type="password" required><br><br>
    <button class="btn">Register</button>
  </form>
  <p><a href="dashboard.php">Back to dashboard</a></p>
</div>
</body></html>
