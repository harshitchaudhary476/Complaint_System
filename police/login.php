<?php
session_start();
require_once '../includes/db.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $username = $_POST['username']; $password = $_POST['password'];
  $stmt = $conn->prepare('SELECT id,password,officer_name FROM police WHERE username = ?');
  $stmt->bind_param('s', $username);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($res->num_rows) {
    $row = $res->fetch_assoc();
    if (password_verify($password, $row['password'])) {
      $_SESSION['police_id'] = $row['id'];
      $_SESSION['police_name'] = $row['officer_name'];
      header('Location: dashboard.php');
      exit;
    }
  }
  $error='Invalid credentials';
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Police Login</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="container">
  <h2>Police Login</h2>
  <?php if($error) echo "<div class='flash'>{$error}</div>"; ?>
  <form method="post">
    <label>Username</label><br><input name="username" required><br><br>
    <label>Password</label><br><input type="password" name="password" required><br><br>
    <button class="btn">Login</button>
  </form>
</div>
</body></html>
