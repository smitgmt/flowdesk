<?php
require('db_connect.php');

if (isset($_GET['c_id'])) {
    $commentId = $_GET['c_id'];
   $task_id = $_GET['task_id'] ?? null;

    $sql = "DELETE FROM comments WHERE c_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $commentId);
    if (mysqli_stmt_execute($stmt)) {
       
        header("Location:../Manager_Dashboard/Edit_Tasks.php?task_id=" . urlencode($task_id));
        exit();
    } else {
        echo "Delete failed!";
    }
} else {
    echo "Invalid request.";
}
?>
