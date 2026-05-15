<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['police_id'])) { header('Location: login.php'); exit; }
$id = intval($_SESSION['police_id']);
$stmt = $conn->prepare('SELECT * FROM complaints WHERE assigned_police_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Police Dashboard</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="container">
  <h2>Police Dashboard</h2>
  <p>Welcome, <?php echo htmlspecialchars($_SESSION['police_name']); ?> — <a href="logout.php">Logout</a></p>
  <h3>Assigned Complaints</h3>
  <table>
  <tr><th>ID</th><th>Description</th><th>Status</th><th>Action</th></tr>
  <?php while ($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id'];?></td>
      <td><?php echo nl2br(htmlspecialchars($row['description']));?></td>
      <td><?php echo $row['status'];?></td>
      <td>
        <form method="post" action="../api/update_status.php" style="display:inline-block">
          <input type="hidden" name="complaint_id" value="<?php echo $row['id'];?>">
          <select name="status">
            <option>Pending</option><option>In Progress</option><option>Resolved</option>
          </select>
          <button class="btn">Update</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
  </table>
</div>
</body></html>
