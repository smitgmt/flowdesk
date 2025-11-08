<?php
session_name("admin_session");
session_start();
require('../config/db_connect.php');


if (!isset($_SESSION['user'])) {
    header("Location: ../login/Admin_Login.php");
    exit();
}


$user = $_SESSION['user'];
$session_id = $user['id'];
$session_email = $user['email'];


$comment = trim($_POST['comment'] ?? '');
$mention = $_POST['comment_employee_id'] ?? '';
$task_id = $_POST['task_id'] ?? null;



list($mention_type, $mention_id) = explode('_', $mention);


$isAdminCommentor = ($session_id == 1 && $session_email == "admin@gmail.com");
$commentor_id_admin = $isAdminCommentor ? $session_id : null;
$commentor_id_emp = !$isAdminCommentor ? $session_id : null;


$mention_id_admin = ($mention_type === 'admin') ? $mention_id : null;
$mention_id_emp = ($mention_type === 'emp') ? $mention_id : null;

date_default_timezone_set('Asia/Kolkata');
$comment_time_date = date('Y-m-d H:i:s');


$stmt = $conn->prepare("
    INSERT INTO comments (
        commentor_id_emp,
        commentor_id_admin,
        mention_id_emp,
        mention_id_admin,
        task_id,
        comment,
        comment_time_date
    ) VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "iiiisss",
    $commentor_id_emp,
    $commentor_id_admin,
    $mention_id_emp,
    $mention_id_admin,
    $task_id,
    $comment,
    $comment_time_date
);


if ($stmt->execute()) {
    header("Location:../Manager_Dashboard/Edit_Tasks.php?task_id=" . urlencode($task_id));
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>
