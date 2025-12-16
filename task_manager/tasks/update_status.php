<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

if (isset($_GET['id'])) {
    $task_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Fetch current status
    $sql = "SELECT status FROM tasks WHERE id='$task_id' AND user_id='$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $task = $result->fetch_assoc();
        $new_status = ($task['status'] === 'Pending') ? 'completed' : 'pending';

        // Update status
        $update_sql = "UPDATE tasks SET status='$new_status' WHERE id='$task_id' AND user_id='$user_id'";
        if ($conn->query($update_sql)) {
            header('Location: view_tasks.php');
            exit;
        } else {
            echo "Error updating status: " . $conn->error;
        }
    } else {
        echo "Task not found or unauthorized access.";
    }
} else {
    echo "Invalid task ID.";
}
?>
