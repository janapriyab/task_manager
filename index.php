<?php
session_start();
include 'config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get total tasks
$total_sql = "SELECT COUNT(*) AS total FROM tasks WHERE user_id='$user_id'";
$total = $conn->query($total_sql)->fetch_assoc()['total'];

// Get completed tasks
$completed_sql = "SELECT COUNT(*) AS completed FROM tasks WHERE user_id='$user_id' AND status='completed'";
$completed = $conn->query($completed_sql)->fetch_assoc()['completed'];

// Get pending tasks
$pending_sql = "SELECT COUNT(*) AS pending FROM tasks WHERE user_id='$user_id' AND status='pending'";
$pending = $conn->query($pending_sql)->fetch_assoc()['pending'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Task Manager</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f7f7f7; margin: 0; padding: 0; }
    .container { width: 60%; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h1 { color: #333; }
    .stats { display: flex; justify-content: space-between; margin: 20px 0; }
    .card { flex: 1; margin: 10px; padding: 20px; text-align: center; border-radius: 8px; color: white; font-weight: bold; }
    .total { background: #007bff; }
    .completed { background: #28a745; }
    .pending { background: #dc3545; }
    a { display: inline-block; margin-top: 20px; text-decoration: none; color: #007bff; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Welcome, <?php echo $_SESSION['username']; ?> 👋</h1>
    <div class="stats">
      <div class="card total">Total Tasks: <?php echo $total; ?></div>
      <div class="card completed">Completed: <?php echo $completed; ?></div>
      <div class="card pending">Pending: <?php echo $pending; ?></div>
    </div>

    <a href="tasks/view_tasks.php">📋 View All Tasks</a> |
    <a href="tasks/add_task.php">➕ Add Task</a> |
    <a href="auth/logout.php">🚪 Logout</a>
  </div>
</body>
</html>
