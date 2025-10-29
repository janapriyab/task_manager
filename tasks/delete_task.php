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
echo '<pre>';
print_r($_GET); // <-- See all GET parameters
echo '</pre>';


// Check if task ID is provided
if (isset($_GET['id'])) {
    $task_id = $_GET['id'];
    print_r($task_id);
    $user_id = $_SESSION['user_id'];

    // Delete the task only if it belongs to the logged-in user
    $sql = "DELETE FROM tasks WHERE id='$task_id' AND user_id='$user_id'";
    if ($conn->query($sql)) {
        header('Location: view_tasks.php'); // redirect back to view tasks
        exit;
    } else {
        echo "Error deleting task: " . $conn->error;
    }
} else {
    echo "No task ID specified.";
}
?>
