<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../config/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Step 1: Check if task ID is passed in URL
if (!isset($_GET['id'])) {
    die("Task ID not provided!");
}

$task_id = $_GET['id'];

// Step 2: Fetch the existing task details
$sql = "SELECT * FROM tasks WHERE id='$task_id' AND user_id='$user_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Task not found or you don’t have permission to edit it.");
}

$task = $result->fetch_assoc();

// Step 3: Handle form submission (update task)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_task_name = trim($_POST['task_name']);

    if (!empty($new_task_name)) {
        $update_sql = "UPDATE tasks SET task_name='$new_task_name' WHERE id='$task_id' AND user_id='$user_id'";
        if ($conn->query($update_sql)) {
            header('Location: view_tasks.php');
            exit;
        } else {
            echo "Error updating task: " . $conn->error;
        }
    } else {
        echo "<p style='color:red;'>Task name cannot be empty!</p>";
    }
}
?>

<h2>Edit Task</h2>

<form method="POST">
  <label>Task Name:</label><br>
  <input type="text" name="task_name" value="<?php echo htmlspecialchars($task['task_name']); ?>" required>
  <br><br>
  <button type="submit">Update Task</button>
  <a href="view_tasks.php">Cancel</a>
</form>
