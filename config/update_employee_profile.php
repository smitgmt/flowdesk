<?php
session_name("user_session");
session_start();
require_once('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $currentEmail = $_SESSION['employee']['email'];


    $f_name = trim($_POST['f_name']);
    $l_name = trim($_POST['l_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    
    $query = "UPDATE employee SET f_name = ?, l_name = ?, email = ?";
    $params = [$f_name, $l_name, $email];
    $paramTypes = "sss";

    if (!empty($password)) {
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query .= ", password = ?";
        $params[] = $hashed_password;
        $paramTypes .= "s";
    }

    $query .= " WHERE email = ?";
    $params[] = $currentEmail;
    $paramTypes .= "s";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($paramTypes, ...$params);

    if ($stmt->execute()) {
        
        $_SESSION['employee']['f_name'] = $f_name;
        $_SESSION['employee']['l_name'] = $l_name;
        $_SESSION['employee']['email'] = $email;
        $_SESSION['employee']['name'] = $f_name . ' ' . $l_name;

        $_SESSION['msg'] = "Profile updated successfully.";
    } else {
        $_SESSION['msg'] = "Error updating profile.";
    }

    $stmt->close();
    $conn->close();
    header("Location: ../employee/Employee_Profile.php"); 
    exit();
} else {
    header("Location: ../employee/Employee_Profile.php");
    exit();
}
?>
