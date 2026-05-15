<?php
session_start();
require_once '../includes/db.php';
$msg='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
  $stmt->bind_param('ss', $username, $password);
  if ($stmt->execute()) $msg='Registered. You can now login.';
  else $msg='Error: '.$conn->error;
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>User Register</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="container">
  <h2>User Register</h2>
  <?php if($msg) echo "<div class='flash'>{$msg}</div>"; ?>
  <form method="post">
    <label>Username</label><br><input name="username" required><br><br>
    <label>Password</label><br><input name="password" type="password" required><br><br>
    <button class="btn">Register</button>
  </form>
  <p><a href="login.php">Already have account? Login</a></p>
</div>
</body></html>
