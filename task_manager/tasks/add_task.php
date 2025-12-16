<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: ../auth/login.php');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $title = $_POST['title'];
  $desc = $_POST['description'];
  $user_id = $_SESSION['user_id'];

  $sql = "INSERT INTO tasks (user_id, title, description) VALUES ('$user_id', '$title', '$desc')";

  if ($conn->query($sql)) {
    header('Location: view_tasks.php');
  } else {
    echo "Error: " . $conn->error;
  }
}
?>

<form method="POST">
  <h2>Add Task</h2>
  <input type="text" name="title" placeholder="Task Title" required><br>
  <textarea name="description" placeholder="Description"></textarea><br>
  <button type="submit">Add Task</button>
</form>
