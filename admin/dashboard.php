<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['admin_id'])) {
  header('Location: login.php');
  exit;
}
// Fetch complaints
$complaints = $conn->query('SELECT c.*, u.username as user_name, p.officer_name as police_name FROM complaints c LEFT JOIN users u ON c.user_id = u.id LEFT JOIN police p ON c.assigned_police_id = p.id ORDER BY c.created_at DESC');
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin Dashboard</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="container">
  <h2>Admin Dashboard</h2>
  <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_user']); ?> — <a href="logout.php">Logout</a></p>
  <p><a class="btn" href="register_police.php">Register Police</a></p>
  <h3>Complaints</h3>
  <table>
    <tr><th>ID</th><th>User</th><th>Description</th><th>Status</th><th>Assigned Police</th><th>Action</th></tr>
    <?php while($row = $complaints->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id'];?></td>
      <td><?php echo htmlspecialchars($row['user_name']);?></td>
      <td><?php echo nl2br(htmlspecialchars($row['description']));?></td>
      <td><?php echo $row['status'];?></td>
      <td><?php echo htmlspecialchars($row['police_name']);?></td>
      <td><a class="btn" href="assign.php?id=<?php echo $row['id'];?>">Assign</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body></html>
