<?php
include 'db_connect.php';
session_name("admin_session");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $email = $_POST['email'];

    if (isset($_POST['password_']) && !empty(trim($_POST['password_']))) {
        $password = $_POST['password_'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE employee SET f_name=?, l_name=?, email=?, password=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $f_name, $l_name, $email, $hashed_password, $id);
    } else {
        $sql = "UPDATE employee SET f_name=?, l_name=?, email=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $f_name, $l_name, $email, $id);
    }

    if ($stmt->execute()) {
        $_SESSION['message_upd_emp'] = "Employee updated successfully!";
    } else {
        $_SESSION['message_upd_emp'] = "Error updating employee: " . $stmt->error;
    }

    $stmt->close();
    header("Location: ../Manager_Dashboard/All_Employee.php");
    exit();
}
?>
