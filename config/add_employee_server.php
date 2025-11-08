<?php
include('db_connect.php');
session_name("admin_session");
session_start();

if (isset($_POST['add_btn'])) {

    $fname = trim($_POST['f_name']);
    $lname = trim($_POST['l_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO employee (f_name, l_name, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssss", $fname, $lname, $email, $password);

        if ($stmt->execute()) {
            $_SESSION['message_add_emp'] = "Employee added successfully!";
        } else {
            $_SESSION['message_add_emp'] = "Failed to add employee: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $_SESSION['message_add_emp'] = "Error preparing SQL: " . $conn->error;
    }

    header("Location: ../Manager_Dashboard/Add_Employee.php");
    exit();
}
?>
