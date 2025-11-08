<?php
include ('db_connect.php');

if (isset($_POST['signup_btn'])) {

    $fname = trim($_POST['f_name']);
    $lname = trim($_POST['l_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    
    $sql = "INSERT INTO employee (f_name, l_name, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssss", $fname, $lname, $email, $password);

        if ($stmt->execute()) {
            header("Location: ../login/Employee_Login.php"); 
            echo"success";
            exit();
          
        } else {
            echo "Signup failed: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing SQL: " . $conn->error;
    }
}
?>
