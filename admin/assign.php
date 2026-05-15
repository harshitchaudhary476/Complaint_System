<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: dashboard.php'); exit; }
// Fetch police list and complaint
$police = $conn->query('SELECT id, officer_name FROM police');
$complaintRes = $conn->query('SELECT * FROM complaints WHERE id='.$id);
$compl = $complaintRes->fetch_assoc();
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $pid = intval($_POST['police_id']);
  $stmt = $conn->prepare('UPDATE complaints SET assigned_police_id=?, status=? WHERE id=?');
  $status = 'In Progress';
  $stmt->bind_param('isi', $pid, $status, $id);
  if ($stmt->execute()) $msg='Assigned successfully';
  else $msg='Error: '.$conn->error;
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Assign</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="container">
  <h2>Assign Complaint #<?php echo $id;?></h2>
  <?php if($msg) echo "<div class='flash'>{$msg}</div>"; ?>
  <p><?php echo nl2br(htmlspecialchars($compl['description']));?></p>
  <form method="post">
    <label>Select Police</label><br>
    <select name="police_id">
      <?php while($p = $police->fetch_assoc()): ?>
        <option value="<?php echo $p['id'];?>"><?php echo htmlspecialchars($p['officer_name']);?></option>
      <?php endwhile; ?>
    </select><br><br>
    <button class="btn">Assign</button>
  </form>
  <p><a href="dashboard.php">Back</a></p>
</div>
</body></html>
