<?php
include('db_connect.php');

if (isset($_GET['task_id'])) {
    $task_id = intval($_GET['task_id']);

    $stmt = $conn->prepare("SELECT attachment, attachment_name, attachment_type FROM tasks WHERE task_id = ?");
    $stmt->bind_param("i", $task_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($attachment, $attachment_name, $attachment_type);
        $stmt->fetch();

        header("Content-Type: " . $attachment_type);
        header("Content-Disposition: attachment; filename=\"" . $attachment_name . "\"");
        header("Content-Length: " . mb_strlen($attachment, '8bit'));

        echo $attachment;
        exit;
    } else {
        echo "No file found.";
    }

    $stmt->close();
} else {
    echo "No task specified.";
}
?>
