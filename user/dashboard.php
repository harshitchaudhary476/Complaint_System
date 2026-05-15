<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = intval($_SESSION['user_id']);
// fetch user's complaints
$stmt = $conn->prepare('SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $uid);
$stmt->execute();
$complaints = $stmt->get_result();
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $desc = $_POST['description'];
  $ins = $conn->prepare('INSERT INTO complaints (user_id, description) VALUES (?, ?)');
  $ins->bind_param('is', $uid, $desc);
  if ($ins->execute()) $msg='Complaint submitted';
  else $msg='Error: '.$conn->error;
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>User Dashboard</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="container">
  <h2>User Dashboard</h2>
  <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> — <a href="logout.php">Logout</a></p>
  <?php if($msg) echo "<div class='flash'>{$msg}</div>"; ?>
  <h3>Submit Complaint</h3>
  <form method="post">
    <textarea name="description" rows="4" style="width:100%" required></textarea><br><br>
    <button class="btn">Submit</button>
  </form>
  <h3>Your Complaints</h3>
  <table>
  <tr><th>ID</th><th>Description</th><th>Status</th></tr>
  <?php while($c = $complaints->fetch_assoc()): ?>
    <tr><td><?php echo $c['id'];?></td><td><?php echo nl2br(htmlspecialchars($c['description']));?></td><td><?php echo $c['status'];?></td></tr>
  <?php endwhile; ?>
  </table>

  <h3>Guardians</h3>
  <?php
    $g = $conn->prepare('SELECT * FROM guardians WHERE user_id = ?');
    $g->bind_param('i', $uid); $g->execute(); $gr = $g->get_result();
  ?>
  <ul>
  <?php while($row = $gr->fetch_assoc()): ?>
    <li><?php echo htmlspecialchars($row['mobile']);?></li>
  <?php endwhile; ?>
  </ul>
  <form method="post" action="../api/add_guardian.php">
    <input type="text" name="mobile" placeholder="Guardian Mobile" required>
    <button class="btn">Add Guardian</button>
  </form>
</div>
</body></html>
