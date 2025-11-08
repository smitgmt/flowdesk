<?php
include('../config/db_connect.php');


$pending = $progress = $review = $completed = $total = 0;


$sql = "SELECT status, COUNT(*) AS count FROM Tasks GROUP BY status";
$result = $conn->query($sql);

if ($result) {
  while ($row = $result->fetch_assoc()) {
    switch (strtolower($row['status'])) {
      case 'pending':
        $pending = $row['count'];
        break;
      case 'in progress':
        $progress = $row['count'];
        break;
      case 'review':
        $review = $row['count'];
        break;
      case 'completed':
        $completed = $row['count'];
        break;
    }
    $total += $row['count'];
  }
}

session_name("admin_session"); 
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: ../login/Admin_Login.php");
  exit();
}


$adminEmail = $_SESSION['user']['email'];
$adminFName = $_SESSION['user']['f_name'];
$adminLName = $_SESSION['user']['l_name'];


?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Manager</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="TaskBar_and_Navbar.css">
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


      <?php include('../include/TaskBar_and_Dashboard.php'); ?>

      <div class="p-4">
        <h1 class="text-primary">Dashboard</h1>
        
<div class="container shadow box-area rounded-4 mt-4 justify-content-between p-3">
          <div class="row mb-3">

            <div class="col-xl-4 col-md-4">
              <div class="card text-light border rounded-4 card1">
              
                <div class="card-header">Total Tasks</div>
                <div class="card-body">
                  <h1 class="card-title" style="font-size: 4.2rem;"><?= $total ?></h1>
                  <p class="card-text">Your total tasks</p>
               
            </div>
              </div>
            </div>



            <div class="col-xl-4 col-md-4">
              <div class="card text-white border rounded-4 card2">
                <div class="card-header">Pending Tasks</div>
                <div class="card-body">
                  <h1 class="card-title" style="font-size: 4.2rem;"><?= $pending ?></h1>
                  <p class="card-text">Tasks that are yet to be started.</p>
                </div>
              </div>
            </div>

            <div class="col-xl-4 col-md-4">
              <div class="card text-white border rounded-4 card2">
                <div class="card-header">Progress Tasks</div>
                <div class="card-body">
                  <h1 class="card-title" style="font-size: 4.2rem;"><?= $progress ?></h1>
                  <p class="card-text">Tasks currently being worked on.</p>
                </div>
              </div>
            </div>

          </div>

          <div class="row">

            <div class="col-xl-4 col-md-4">
              <div class="card text-white border rounded-4 card2">
                <div class="card-header">Review Tasks</div>
                <div class="card-body">
                  <h1 class="card-title" style="font-size: 4.2rem;"><?= $review ?></h1>
                  <p class="card-text">Tasks awaiting for review.</p>
                </div>
              </div>
            </div>


            <div class="col-xl-4 col-md-4">
              <div class="card text-white card3 border rounded-4">
                <div class="card-header">Completed Tasks</div>
                <div class="card-body">
                  <h1 class="card-title" style="font-size: 4.2rem;"><?= $completed ?></h1>
                  <p class="card-text">Tasks that have been finished successfully.</p>
                </div>
              </div>
            </div>


          </div>
        </div>
      </div>
    </div>


  </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  <script src="TaskBar_and_Navbar.js"></script>
</body>

</html>