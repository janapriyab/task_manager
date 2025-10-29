<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: ../auth/login.php');
  exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM tasks WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>

<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<a href="add_task.php">Add New Task</a> | 
<a href="../auth/logout.php">Logout</a>
<hr>

<table border="1" cellpadding="5">
  <tr style="background-color: <?php echo ($row['status'] === 'Completed') ? '#d4edda' : '#f8d7da'; ?>">
    <th>ID</th>
    <th>Task Name</th>
    <th>Status</th>
    <th>Created At</th>
    <th>Actions</th>
  </tr>

  <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td>
            <?php if ($row['status'] === 'Completed'): ?>
                <del><?php echo htmlspecialchars($row['task_name']); ?></del>
            <?php else: ?>
                <?php echo htmlspecialchars($row['task_name']); ?>
            <?php endif; ?>
          </td>
          <td>
  <span style="color: <?php echo ($row['status'] === 'Completed') ? 'green' : 'red'; ?>;">
    <?php echo ucfirst($row['status']); ?>
  </span>
  |
  <a href="update_status.php?id=<?php echo $row['id']; ?>">
    <?php echo (strtolower($row['status']) === 'pending') ? 'Mark Complete' : 'Mark Pending'; ?>
  </a>
</td>

          <td><?php echo $row['created_at']; ?></td>
          <td>
            <a href="edit_task.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="delete_task.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this task?');">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
  <?php else: ?>
      <tr><td colspan="5">No tasks yet!</td></tr>
  <?php endif; ?>
</table>

