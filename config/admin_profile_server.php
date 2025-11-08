<?php
include('db_connect.php');
session_name("admin_session");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../Manager_Dashboard/Admin_Profile.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];


    $stmt = $conn->prepare("UPDATE admin_table SET f_name = ?, l_name = ?, email = ?, password = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $f_name, $l_name, $email, $password, $admin_id);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "Profile updated successfully";
    } else {
        $_SESSION['msg'] = "Error updating profile";
    }
    
    $stmt->close();
    header("Location: ../Manager_Dashboard/Admin_Profile.php");
    exit();
}

$stmt = $conn->prepare("SELECT f_name, l_name, email, password FROM admin_table WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($f_name, $l_name, $email, $password);
$stmt->fetch();
$stmt->close();
?>