<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = $_POST['employee_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $deadline = $_POST['deadline'];
    $priority = $_POST['priority'];
    $status = $_POST['status'];
    $assigned_by = $_POST['assigned_by'];

    $attachment = null;
    $attachment_name = null;
    $attachment_type = null;

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $attachment = file_get_contents($_FILES['file']['tmp_name']);
        $attachment_name = $_FILES['file']['name'];
        $attachment_type = $_FILES['file']['type'];
    }

    $sql = "INSERT INTO Tasks 
            (employee_id, task_title, description, attachment, attachment_name, attachment_type, deadline, priority, status, assigned_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param(
            "isssssssss",
            $employee_id,
            $title,
            $description,
            $attachment,
            $attachment_name,
            $attachment_type,
            $deadline,
            $priority,
            $status,
            $assigned_by
        );

        if ($attachment !== null) {
            $stmt->send_long_data(3, $attachment);
        }

        session_name("admin_session");
        session_start();

        if ($stmt->execute()) {
            $_SESSION['message_add'] = "Task added successfully!";
        } else {
            $_SESSION['message_add'] = "Error adding task: " . $stmt->error;
        }
        $stmt->close();
        header("Location: ../Manager_Dashboard/Add_Task.php");
        exit();



    } else {
        echo "Prepare error: " . $conn->error;
    }
} else {
    echo "Invalid request method.";
}
?>