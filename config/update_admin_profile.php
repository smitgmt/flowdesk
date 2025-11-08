<?php
session_name("admin_session");
session_start();
require_once('db_connect.php'); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $currentEmail = $_SESSION['user']['email'];

    $f_name = trim($_POST['f_name']);
    $l_name = trim($_POST['l_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); 

    
    $query = "UPDATE admin_table SET f_name = ?, l_name = ?, email = ?";
    $params = [$f_name, $l_name, $email];
    $paramTypes = "sss";

    
    if (!empty($password)) {
        $query .= ", password = ?";
        $params[] = $password;
        $paramTypes .= "s";
    }

    $query .= " WHERE email = ?";
    $params[] = $currentEmail;
    $paramTypes .= "s";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($paramTypes, ...$params);

    if ($stmt->execute()) 
    {
        
        $_SESSION['user']['f_name'] = $f_name;
        $_SESSION['user']['l_name'] = $l_name;
        $_SESSION['user']['email'] = $email;


            if ($stmt->execute()) {
        $_SESSION['msg'] = "Profile updated successfully";
    } else {
        $_SESSION['msg'] = "Error updating profile";
    }
    
    $stmt->close();
    header("Location: ../Manager_Dashboard/Admin_Profile.php");
    exit();

    } 
    
    $stmt->close();
    $conn->close();
} else {
    header("Location: ../Manager_Dashboard/Admin_Profile.php");
    exit();
}
?>
