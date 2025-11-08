<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id'])) {

    $task_id = intval($_POST['task_id']);
    $employee_id = $_POST['employee_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $deadline = $_POST['deadline'];
    $priority = $_POST['priority'];
    $status = $_POST['status'];
    $attachment = null;
    $attachment_name = null;
    $attachment_type = null;
    $assigned_by = $_POST['assigned_by'];

    $file_uploaded = isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK;

    if ($file_uploaded) {
        $attachment = file_get_contents($_FILES['file']['tmp_name']);
        $attachment_name = $_FILES['file']['name'];
        $attachment_type = $_FILES['file']['type'];
    }

    if ($file_uploaded) {
        $sql = "UPDATE Tasks SET 
                    employee_id = ?, 
                    task_title = ?, 
                    description = ?, 
                    attachment = ?, 
                    attachment_name = ?, 
                    attachment_type = ?, 
                    deadline = ?, 
                    priority = ?, 
                    status = ?,
                    assigned_by = ?
                WHERE task_id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param(
                "isssssssssi",
                $employee_id,
                $title,
                $description,
                $attachment,
                $attachment_name,
                $attachment_type,
                $deadline,
                $priority,
                $status,
                $assigned_by,
                $task_id
            );
            $stmt->send_long_data(3, $attachment);
        }
    } else {

        $sql = "UPDATE Tasks SET 
                    employee_id = ?, 
                    task_title = ?, 
                    description = ?, 
                    deadline = ?, 
                    priority = ?, 
                    status = ?,
                    assigned_by = ?
                WHERE task_id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param(
                "issssssi",
                $employee_id,
                $title,
                $description,
                $deadline,
                $priority,
                $status,
                $assigned_by,
                $task_id

            );
        }
    }
    session_name("user_session");
    session_start();

    if ($stmt && $stmt->execute()) {
        $_SESSION['message'] = "Task updated successfully!";
    } else {
        $_SESSION['message'] = "Update failed: " . ($stmt ? $stmt->error : $conn->error);
    }

    if ($stmt)
        $stmt->close();
    $conn->close();

    
     header("Location: ../employee/Employee_task_edit.php?task_id=$task_id");
    exit();

}
?>