<?php 
include('../config/db_connect.php');

session_name("user_session");
session_start();

if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    echo "<script>alert('$msg');</script>";
    unset($_SESSION['msg']);
}

if (!isset($_SESSION['employee_logged_in'])) {
    header("Location: ../login/Employee_Login.php");
    exit();
}
$employeeName = $_SESSION['employee']['name'];
$employeeEmail = $_SESSION['employee']['email'];
$employee_id = $_SESSION['employee']['employee_id'];
$employee_f_name = $_SESSION['employee']['f_name'];
$employee_l_name = $_SESSION['employee']['l_name'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Employee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../include/Employee_TaskBar_and_Navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="../favicon/favicon.svg" />
    <link rel="shortcut icon" href="../favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="Task Manager" />
    <link rel="manifest" href="../favicon/site.webmanifest" />

    <style>
        .slide .nav-link {
            border-radius: 8px;
            padding: 10px;
            transition: all 0.3s ease;
        }

        .slide .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 2px 8px rgba(255, 255, 255, 0.1) !important;
        }

        .slide .nav-link:hover i {
            color: #87CEEB !important;
        }

        .slide .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 2px 8px rgba(255, 255, 255, 0.1) !important;
            border-radius: 8px;
            padding: 10px;
            color: #87CEEB !important;
            transition: all 0.3s ease;
        }

        .slide .nav-link.active i {
            color: #87CEEB !important;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row flex-wrap">

            <?php include('../include/Employee_TaskBar_and_Dashboard.php'); ?>

            <div class="p-4">
                <h2 class="text-primary mb-5">Edit Profile</h2>

                <form action="../config/update_employee_profile.php" method="post" class="shadow box-area rounded-4 p-4">
                    <div class="row mb-3">
                        <div class="col-6">
                            <label for="f_name" class="form-label text-underline m-1">First Name</label>
                            <input name="f_name" type="text" class="form-control form-control-lg bg-light fs-6"
                                id="input1" placeholder="john" value="<?php echo $employee_f_name; ?>">
                        </div>
                        <div class="col-6">
                            <label for="l_name" class="form-label text-underline m-1">Last Name</label>
                            <input name="l_name" type="text" class="form-control form-control-lg bg-light fs-6"
                                id="input1" placeholder="smith" value="<?php echo $employee_l_name; ?>">
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <label for="email" class="form-label text-underline m-1">Email Address</label>
                        <input name="email" type="text" class="form-control form-control-lg bg-light fs-6"
                            placeholder="john@example.com" value="<?php echo $employeeEmail; ?>">
                    </div>
                    <div class="col-12 mb-3">
                        <label for="password" class="form-label text-underline m-1">Password</label>
                        <input name="password" type="password" class="form-control form-control-lg bg-light fs-6"
                            placeholder="">
                    </div>
                    <button type="submit" name="add_btn" class="btn btn-primary">Update</button>
                </form>


            </div>
        </div>


    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../include/Employee_TaskBar_and_Navbar.js"></script>
</body>

</html>