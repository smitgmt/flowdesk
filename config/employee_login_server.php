<?php
session_name("user_session");
session_start();

include('db_connect.php');

if (isset($_POST['login_btn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);


    $stmt = $conn->prepare("SELECT * FROM employee WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();


    if ($user = $result->fetch_assoc()) {


        if (password_verify($password, $user['password'])) {

            $_SESSION['employee'] = [
                'employee_id' => $user['id'],
                'name' => $user['f_name'] . ' ' . $user['l_name'],
                'f_name' => $user['f_name'],
                'l_name' => $user['l_name'],
                'email' => $user['email']];
            
            $_SESSION['employee_logged_in'] = true;

            header("Location: ../employee/Employee_Dashboard.php");
            exit();
        } else {
            echo "Incorrect password.";
        }

    } else {
        echo "No account found with that email.";
    }

    $stmt->close();
}
?>